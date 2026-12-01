# DevOps: Docker + docker-compose — Design

Tanggal: 2026-11-22 · Status: disetujui · Proyek: Bekal Belajar (Laravel 12)

## Intent dan alasan
Pemilik ingin website berjalan di container lokal di laptop sebagai bagian proyek akhir Pemrograman Web. Cukup Docker + docker-compose: satu perintah untuk menjalankan aplikasi lengkap dengan database, tanpa Kubernetes, tanpa CI/CD pipeline.

## Goals
- `Dockerfile` multi-stage yang menghasilkan satu image website siap jalan.
- `docker-compose.yml`: service `app` (Laravel) + service `db` (MySQL) berjalan dengan `docker compose up -d --build`.
- Migrasi dan seed demo berjalan otomatis saat container pertama kali dijalankan.
- PDF unggahan tidak hilang saat container direstart (via volume).
- `.env.docker.example`: template variabel lingkungan untuk Docker tanpa rahasia.
- README bagian DevOps: langkah dari nol sampai website terbuka di `http://localhost:8000`.

## Non-goals (tidak dikerjakan)
- Kubernetes, k3d, Helm, GitLab CI/CD, GitLab Runner.
- Monitoring stack (Prometheus, Grafana, Loki).
- TLS/HTTPS.
- Lebih dari satu lingkungan (staging/production).
- Deploy ke server publik / cloud.

## Anti-goals
- Rahasia (APP_KEY, password database) masuk ke repositori atau ke image.
- PDF unggahan atau isi database hilang saat container direstart.
- Merusak cara kerja lama: `php artisan serve` dengan XAMPP/SQLite dan `./vendor/bin/pest` harus tetap jalan.
- Bentrok port dengan XAMPP (Apache 80/443, MySQL 3306).

## Constraints
- Windows 11, Docker Desktop (WSL2).
- Laravel 12, PHP ^8.2, Vite, dompdf.
- Session, cache, queue memakai driver `database`.
- PDF modul di `storage/app/public/modules`, disajikan lewat route aplikasi.
- Database di Docker memakai MySQL; lokal tetap SQLite.

## Rancangan

### 1. Image (`Dockerfile`, `.dockerignore`)
- **Stage 1 — node**: install npm, jalankan `vite build`, hasilkan `public/build/`.
- **Stage 2 — composer**: install dependensi Composer `--no-dev`, autoloader teroptimasi.
- **Stage 3 — runtime**: base `php:8.2-fpm-alpine` + Nginx dalam satu container, dijalankan supervisord.
  - Ekstensi PHP: `pdo_mysql`, `mbstring`, `zip`, `gd`, `intl`, `opcache`.
  - Container mendengarkan port **8080**, berjalan sebagai user non-root.
  - Log aplikasi ke stderr (`LOG_CHANNEL=stderr`) supaya terbaca `docker logs`.
- **Entrypoint** (`docker/entrypoint.sh`):
  1. Tunggu MySQL siap (loop `mysqladmin ping` dengan batas waktu 60 detik).
  2. Jalankan `config:cache`, `route:cache`, `view:cache`.
  3. Bila `RUN_MIGRATIONS=true`: jalankan `migrate --force`.
  4. Bila `RUN_SEED=true` **dan** tabel `users` kosong: jalankan `db:seed`.
  5. Start supervisord (Nginx + PHP-FPM).
- `.dockerignore` membuang: `vendor/`, `node_modules/`, `.env*`, `storage/app/` (isi runtime), `.git/`, `.taste-skill/`, `docs/`.

### 2. Perubahan kecil di aplikasi
- Route `GET /health` → 200 `{"status":"ok"}` bila koneksi database berhasil, 503 bila tidak. Dipakai healthcheck docker-compose.
- Percaya proxy (`TRUSTED_PROXIES=*` atau nilai spesifik) supaya URL yang dibangun Laravel benar di balik Nginx.

### 3. docker-compose (`docker-compose.yml`, `.env.docker.example`)

**Service `db`** (MySQL 8.4):
- Tidak memapar port ke laptop (hindari bentrok XAMPP 3306).
- Volume bernama `db-data` untuk data MySQL.
- Healthcheck: `mysqladmin ping`.

**Service `app`** (image dari Dockerfile):
- Port laptop **8000 → 8080**.
- `depends_on: db` dengan kondisi `service_healthy`.
- Variabel: `APP_ENV=local`, `DB_HOST=db`, `DB_PORT=3306`, `RUN_MIGRATIONS=true`, `RUN_SEED=true`.
- Rahasia (`APP_KEY`, `DB_PASSWORD`, dll.) dibaca dari file `.env.docker` (di-gitignore).
- Volume bernama `storage-data` dipasang di `storage/app` (PDF unggahan tidak hilang).

**Hasil:** `docker compose up -d --build` → website + data demo di `http://localhost:8000`.

### 4. Konfigurasi Docker (`docker/`)
```
docker/
├── nginx.conf         ← server block: root /app/public, fastcgi ke php-fpm:9000
├── supervisord.conf   ← program nginx + php-fpm
└── entrypoint.sh      ← tunggu DB, cache, migrate/seed, lalu exec supervisord
```

### 5. README bagian DevOps
Langkah-langkah:
1. Salin `.env.docker.example` ke `.env.docker`, isi `APP_KEY` dan password DB.
2. `docker compose up -d --build`
3. Buka `http://localhost:8000` — login `ortu@belajar.test` / `password`.
4. Untuk stop: `docker compose down` (data tetap ada di volume). Hapus volume: `docker compose down -v`.

## Urutan pengerjaan
1. Tambah route `/health` + tes Pest (ok dan gagal DB).
2. Tulis `Dockerfile` + `docker/` (nginx, supervisord, entrypoint).
3. Tulis `docker-compose.yml` + `.env.docker.example`.
4. Verifikasi: `docker compose up -d --build` → `http://localhost:8000` tampil data demo.
5. Verifikasi: restart container → PDF dan data DB tetap ada.
6. Tulis README bagian DevOps.
7. Pastikan `php artisan serve` lokal dan `./vendor/bin/pest` tetap jalan.

## Kriteria selesai
- `docker compose up -d --build` → `http://localhost:8000` menampilkan beranda dengan data demo.
- Login `ortu@belajar.test` berhasil, PDF modul terbuka.
- Setelah `docker compose down` lalu `docker compose up -d` (tanpa `--build`): data DB dan PDF tetap ada.
- `./vendor/bin/pest` dan `php artisan serve` lokal tetap jalan.

## Struktur file yang akan dibuat
```
root/
├── Dockerfile
├── .dockerignore
├── docker-compose.yml
├── .env.docker.example
└── docker/
    ├── nginx.conf
    ├── supervisord.conf
    └── entrypoint.sh
```
