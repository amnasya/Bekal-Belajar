# ─── Stage 1: Build aset frontend ────────────────────────────────────────────
FROM node:22-alpine AS node-builder

WORKDIR /app

COPY package.json package-lock.json* ./
RUN npm ci --no-audit --prefer-offline

COPY resources/ resources/
COPY vite.config.js ./
COPY public/ public/

RUN npm run build

# ─── Stage 2: Install dependensi PHP (tanpa dev) ──────────────────────────────
FROM composer:2.8 AS composer-builder

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-scripts \
    --no-interaction \
    --optimize-autoloader \
    --prefer-dist

COPY . .
COPY --from=node-builder /app/public/build public/build

RUN composer run-script post-autoload-dump --no-interaction 2>/dev/null || true

# ─── Stage 3: Runtime PHP-FPM + Nginx ─────────────────────────────────────────
FROM php:8.2-fpm-alpine AS runtime

# Install ekstensi PHP dan tools
RUN apk add --no-cache \
    nginx \
    supervisor \
    mysql-client \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev \
    icu-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        mbstring \
        zip \
        gd \
        intl \
        opcache \
        pcntl \
    && rm -rf /var/cache/apk/*

# Konfigurasi opcache untuk produksi
RUN { \
    echo 'opcache.enable=1'; \
    echo 'opcache.memory_consumption=128'; \
    echo 'opcache.interned_strings_buffer=8'; \
    echo 'opcache.max_accelerated_files=10000'; \
    echo 'opcache.revalidate_freq=60'; \
    echo 'opcache.fast_shutdown=1'; \
} > /usr/local/etc/php/conf.d/opcache.ini

# Upload size untuk PDF modul
RUN { \
    echo 'upload_max_filesize=64M'; \
    echo 'post_max_size=64M'; \
    echo 'memory_limit=256M'; \
    echo 'max_execution_time=60'; \
} > /usr/local/etc/php/conf.d/laravel.ini

# Buat user non-root
RUN addgroup -g 1000 -S www && adduser -u 1000 -S www -G www

WORKDIR /app

# Salin aplikasi dari builder
COPY --from=composer-builder --chown=www:www /app .

# Pastikan direktori storage dan cache ada dengan permission benar
RUN mkdir -p storage/logs storage/framework/{cache,sessions,views} \
        storage/app/public bootstrap/cache \
    && chown -R www:www storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Salin konfigurasi Docker
COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/supervisord.conf /etc/supervisord.conf
COPY docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

# Nginx perlu tulis pid file
RUN mkdir -p /run/nginx && chown www:www /run/nginx

# Log ke stdout/stderr supaya terbaca docker logs
RUN ln -sf /dev/stdout /var/log/nginx/access.log \
    && ln -sf /dev/stderr /var/log/nginx/error.log

EXPOSE 8080

USER www

ENTRYPOINT ["/entrypoint.sh"]
