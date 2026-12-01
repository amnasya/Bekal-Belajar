# Panduan Docker — Bekal Belajar

Jalankan aplikasi lengkap (Laravel + MySQL) di laptop dengan satu perintah, tanpa perlu menginstal PHP, Composer, atau MySQL secara global.

---

## Prasyarat

| Software | Versi minimum | Unduh |
|---|---|---|
| Docker Desktop | 4.x | https://www.docker.com/products/docker-desktop/ |
| (Opsional) Git | 2.x | sudah ada |

**Pastikan Docker Desktop sedang berjalan** sebelum menjalankan perintah apapun.

---

## Langkah pertama kali (setup)

### 1. Salin dan isi file environment

```powershell
copy .env.docker.example .env.docker
```

Buka `.env.docker` di teks editor, lalu isi:

```env
# Dapatkan APP_KEY dari terminal lokal Anda:
#   php artisan key:generate --show
APP_KEY=base64:HASIL_DARI_PERINTAH_DI_ATAS

DB_PASSWORD=bebas_pilih_sendiri
DB_ROOT_PASSWORD=bebas_pilih_sendiri_juga
```

> **Catatan:** `.env.docker` tidak di-commit ke Git karena berisi rahasia.

### 2. Jalankan aplikasi

```powershell
docker compose up -d --build
```

Perintah ini:
- Build image Docker dari `Dockerfile` (perlu beberapa menit pertama kali)
- Jalankan container `app` (Laravel) dan `db` (MySQL)
- Jalankan migrasi database otomatis
- Isi data demo otomatis (hanya jika database masih kosong)

### 3. Buka di browser

```
http://localhost:8000
```

---

## Akun demo

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@belajar.test` | `password` |
| Orang tua | `ortu@belajar.test` | `password` |
| Guru | `guru@belajar.test` | `password` |

---

## Perintah sehari-hari

### Menjalankan ulang (setelah laptop restart)

```powershell
docker compose up -d
```

Tidak perlu `--build` lagi kecuali ada perubahan kode.

### Menghentikan tanpa menghapus data

```powershell
docker compose down
```

Data database dan file PDF yang diunggah tetap tersimpan di volume Docker.

### Melihat log aplikasi secara live

```powershell
docker compose logs -f app
```

Tekan `Ctrl+C` untuk berhenti memantau.

### Melihat log database

```powershell
docker compose logs -f db
```

### Masuk ke dalam container (untuk debug)

```powershell
docker compose exec app sh
```

Di dalam container, Anda bisa jalankan `php artisan` seperti biasa.

### Jalankan perintah artisan dari luar container

```powershell
docker compose exec app php artisan migrate:status
docker compose exec app php artisan db:seed
docker compose exec app php artisan cache:clear
```

---

## Reset data (mulai dari nol)

```powershell
# Hentikan container DAN hapus volume (data terhapus permanen)
docker compose down -v

# Jalankan ulang — data demo akan diisi kembali otomatis
docker compose up -d
```

---

## Panduan Docker Desktop (GUI)

Setelah `docker compose up -d`, buka Docker Desktop dan Anda akan melihat:

### Tab "Containers"

```
bekal-belajar
  ├── app    ● Running   0.0.0.0:8000→8080/tcp
  └── db     ● Running
```

- Klik nama container untuk melihat log
- Tombol ▶ ■ ↻ untuk start/stop/restart
- Tombol terminal `>_` untuk masuk ke dalam container

### Tab "Images"

Menampilkan image yang sudah di-build. Setelah `--build` pertama, image tersimpan di sini dan build berikutnya lebih cepat (memanfaatkan cache).

### Tab "Volumes"

Dua volume otomatis dibuat:
- `bekal-belajar_db-data` — isi database MySQL
- `bekal-belajar_storage-data` — file PDF yang diunggah admin

Volume ini **tidak terhapus** saat `docker compose down`. Hanya hilang dengan `docker compose down -v`.

---

## Troubleshooting

### Container `app` langsung berhenti

Lihat log untuk melihat error:
```powershell
docker compose logs app
```

Penyebab umum:
- `APP_KEY` di `.env.docker` kosong atau salah format → generate ulang
- Database belum siap → tunggu beberapa detik, lalu `docker compose up -d`

### Port 8000 sudah dipakai

Edit `docker-compose.yml`, ganti `"8000:8080"` menjadi port lain, misalnya `"8080:8080"`:
```yaml
ports:
  - "8080:8080"
```

### Ingin reset password akun demo

```powershell
docker compose exec app php artisan tinker --execute="App\Models\User::where('email','ortu@belajar.test')->update(['password'=>bcrypt('password')]);"
```

---

## Cara kerja singkat

```
Browser :8000
    ↓
Nginx (dalam container, port 8080)
    ↓
PHP-FPM (dalam container, port 9000)
    ↓
Laravel 12 (app/)
    ↓
MySQL (container db, port 3306 — hanya di dalam jaringan Docker)
```

Supervisord menjalankan Nginx dan PHP-FPM bersamaan dalam satu container.

---

## Perbedaan dari mode lokal (XAMPP)

| | Mode lokal (XAMPP) | Mode Docker |
|---|---|---|
| Database | SQLite | MySQL 8.4 |
| PHP | dari XAMPP | PHP 8.2 Alpine |
| Port web | 8000 (artisan serve) | 8000 (Nginx) |
| Port MySQL | 3306 (XAMPP) | Tidak dipetakan ke laptop |
| Data persisten | File lokal | Docker volume |

Kedua mode bisa dipakai bersamaan — Docker tidak mengganggu instalasi XAMPP.
