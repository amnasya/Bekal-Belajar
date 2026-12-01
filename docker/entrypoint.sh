#!/bin/sh
set -e

# ─── 1. Tunggu MySQL siap ──────────────────────────────────────────────────────
if [ -n "$DB_HOST" ] && [ "$DB_CONNECTION" = "mysql" ]; then
    echo "[entrypoint] Menunggu database $DB_HOST:${DB_PORT:-3306} siap..."
    timeout=60
    elapsed=0
    until mysqladmin ping -h"$DB_HOST" -P"${DB_PORT:-3306}" -u"$DB_USERNAME" -p"$DB_PASSWORD" --silent 2>/dev/null; do
        if [ "$elapsed" -ge "$timeout" ]; then
            echo "[entrypoint] ERROR: Database tidak merespons setelah ${timeout}s. Keluar."
            exit 1
        fi
        sleep 2
        elapsed=$((elapsed + 2))
    done
    echo "[entrypoint] Database siap."
fi

# ─── 2. Bootstrap Laravel ─────────────────────────────────────────────────────
echo "[entrypoint] Membersihkan dan men-cache konfigurasi..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# ─── 3. Migrasi ───────────────────────────────────────────────────────────────
if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    echo "[entrypoint] Menjalankan migrasi..."
    php artisan migrate --force
fi

# ─── 4. Seed demo (hanya bila tabel users kosong) ─────────────────────────────
if [ "${RUN_SEED:-false}" = "true" ]; then
    USER_COUNT=$(php artisan tinker --execute="echo \App\Models\User::count();" 2>/dev/null | tail -1)
    if [ "$USER_COUNT" = "0" ] || [ -z "$USER_COUNT" ]; then
        echo "[entrypoint] Tabel users kosong, menjalankan seeder demo..."
        php artisan db:seed --force
    else
        echo "[entrypoint] Data sudah ada ($USER_COUNT users), seed dilewati."
    fi
fi

# ─── 5. Jalankan supervisord (Nginx + PHP-FPM) ────────────────────────────────
echo "[entrypoint] Memulai server (Nginx + PHP-FPM)..."
exec /usr/bin/supervisord -c /etc/supervisord.conf
