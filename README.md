# Bekal Belajar

Website belajar untuk siswa **SD kelas 1–6** yang dipakai bersama oleh **orang tua di rumah** dan **guru di sekolah**. Isinya modul belajar berbentuk PDF untuk 5 mata pelajaran, kuis interaktif yang dinilai otomatis, dasbor progres anak, kelas virtual guru, dan lembar kerja siap cetak.

Proyek akhir mata kuliah **Pemrograman Web**, dibangun dengan Laravel 12.

---

## Daftar isi

1. [Latar belakang](#latar-belakang)
2. [Fitur](#fitur)
3. [Detail proyek](#detail-proyek)
4. [Cara menjalankan](#cara-menjalankan)
5. [Akun demo](#akun-demo)
6. [Mengelola konten](#mengelola-konten)
7. [Pengujian](#pengujian)
8. [Dokumen pendukung](#dokumen-pendukung)

---

## Latar belakang

Modul belajar SD biasanya dibagikan sebagai kumpulan file PDF. Orang tua tidak tahu sejauh mana anaknya paham, dan guru tidak tahu soal mana yang paling sulit bagi muridnya. Bekal Belajar mengubah kumpulan PDF itu menjadi tempat belajar yang terhubung:

- **Anak** membaca modul lalu mengerjakan kuisnya.
- **Orang tua** melihat progres, nilai, soal yang masih salah, dan kebiasaan belajar anak.
- **Guru** memberi tugas, memantau hasil murid, dan menyiapkan lembar kerja cetak.

Tanpa mendaftar pun, siapa saja bisa membaca modul dan mencoba kuis.

---

## Fitur

### Untuk semua pengunjung (tanpa login)
- Menjelajah **kelas → mata pelajaran → modul**.
- Membaca PDF modul langsung di browser atau mengunduhnya.
- Mengerjakan kuis interaktif dengan umpan balik per soal. Hasilnya tidak disimpan.

### Untuk orang tua
- **Profil anak:** menambah beberapa anak (nama dan kelas), lalu memilih anak yang sedang belajar.
- **Progres otomatis:** hasil kuis tersimpan, dan modul bisa ditandai "sudah dipelajari".
- **Dasbor progres:** modul yang sudah dipelajari, nilai rata-rata, dan bintang terbaik untuk setiap mata pelajaran.
- **Latihan ulang:** mengerjakan lagi hanya soal-soal yang terakhir dijawab salah.
- **Target mingguan:** jumlah kuis per minggu yang bisa diatur (1–20).
- **Hari belajar (streak):** jumlah hari berturut-turut anak belajar, tampilan tujuh hari terakhir, dan rekor terpanjang.
- **Lencana:** 8 lencana yang diraih otomatis, misalnya *Kuis pertama*, *Bintang tiga*, dan *Seminggu penuh*.
- **Gabung kelas guru:** memasukkan kode kelas 6 huruf dari guru, lalu melihat tugas beserta tenggatnya di dasbor.
- **Laporan progres PDF:** satu dokumen ringkasan yang bisa diunduh, disimpan, atau dibagikan.
- **Simpanan:** menandai modul favorit.

### Untuk guru
- **Kelas saya:** membuat kelas, membagikan kode gabung, dan melihat daftar murid beserta jumlah kuis, nilai rata-rata, tugas selesai, dan terakhir aktif.
- **Tugas:** memberi tugas modul dengan tenggat. Statusnya otomatis: *Selesai*, *Selesai terlambat*, *Belum*, atau *Lewat tenggat*.
- **Soal paling sulit:** maksimal 5 soal yang paling sering dijawab salah oleh murid di kelas itu, dengan tombol *Jadikan tugas*.
- **Lembar kerja:** menyusun soal dari bank soal (bisa disaring per kelas, mata pelajaran, modul, dan tingkat kesulitan), mengatur urutan dengan seret dan lepas, lalu mencetak atau mengunduhnya sebagai PDF, dengan atau tanpa kunci jawaban.

### Untuk admin (`/admin`)
- Mengelola (CRUD) **mata pelajaran**, **modul** (termasuk unggah PDF), **bank soal**, dan **pengguna**.

### Tipe soal
| Tipe | Cara menjawab |
|---|---|
| Pilihan ganda | memilih satu dari beberapa pilihan |
| Benar/salah | memilih *Benar* atau *Salah* |
| Isian singkat | mengetik jawaban. Huruf besar/kecil dan spasi berlebih tidak dipermasalahkan, dan satu soal bisa punya beberapa jawaban benar |
| Mencocokkan | memasangkan kolom kiri dengan kolom kanan |

---

## Detail proyek

### Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 12, PHP 8.2+ |
| Database | SQLite (lokal) atau MySQL 8 (XAMPP / Docker) |
| Tampilan | Blade, Tailwind CSS, Alpine.js, Vite |
| Autentikasi | Laravel Breeze |
| PDF | barryvdh/laravel-dompdf (lembar kerja dan laporan progres) |
| Seret dan lepas | SortableJS |
| Pengujian | Pest |
| Container | Docker, Docker Compose (Nginx + PHP-FPM + MySQL) |

### Isi materi

- **6 kelas × 5 mata pelajaran:** Bahasa Indonesia, Matematika, Bahasa Inggris, Pendidikan Pancasila, dan IPAS (khusus kelas 3–6).
- **56 modul** demo (2 modul untuk setiap kelas dan mata pelajaran), masing-masing berisi **5 soal kuis**, sehingga totalnya **280 soal**.
- Topik disusun mengikuti Kurikulum Merdeka secara umum.

### Peran pengguna

| Peran | Hak akses |
|---|---|
| Tamu | membaca modul dan mencoba kuis |
| Orang tua | anak, progres, dasbor, kelas anak, laporan, simpanan |
| Guru | kelas, tugas, lembar kerja, simpanan |
| Admin | panel admin untuk semua data |

Akses dijaga oleh middleware `role` dan *policy* Laravel. Orang tua hanya bisa mengakses anaknya sendiri, dan guru hanya bisa mengakses kelas serta lembar kerjanya sendiri. **Guru baru bisa melihat data seorang anak setelah orang tuanya sendiri memasukkan kode kelas**, dan orang tua bisa mengeluarkan anaknya dari kelas kapan saja.

### Aturan penilaian

- **Bintang kuis:** 100% benar mendapat 3 bintang, minimal 80% mendapat 2 bintang, minimal 60% mendapat 1 bintang, dan di bawah itu 0 bintang.
- **Latihan ulang** tidak dihitung ke nilai rata-rata maupun target mingguan.
- **Hari belajar:** satu hari dihitung belajar kalau anak mengerjakan kuis apa pun atau menandai modul sudah dipelajari. Streak baru putus kalau satu hari penuh terlewat. Hari dihitung dalam zona waktu WIB.
- **Tugas** dianggap selesai kalau anak mengerjakan kuis modul tersebut setelah tugas diberikan.
- **Lencana dan streak** dihitung ulang dari data kuis setiap kali ditampilkan, tidak disimpan terpisah, sehingga selalu sesuai dengan riwayat belajar anak.

### Struktur database

```mermaid
erDiagram
    users ||--o{ children : "orang tua punya"
    users ||--o{ classrooms : "guru membuat"
    users ||--o{ worksheets : "guru menyusun"
    users ||--o{ bookmarks : menyimpan
    subjects ||--o{ modules : berisi
    modules ||--o{ questions : berisi
    children ||--o{ attempts : mengerjakan
    attempts ||--o{ answer_logs : mencatat
    questions ||--o{ answer_logs : dijawab
    children }o--o{ modules : "child_module (sudah dipelajari)"
    children }o--o{ classrooms : "child_classroom (murid)"
    classrooms ||--o{ assignments : memberi
    modules ||--o{ assignments : ditugaskan
    worksheets }o--o{ questions : "worksheet_question (urutan)"
```

| Tabel | Isi |
|---|---|
| `users` | akun beserta peran (`admin`, `parent`, `teacher`) |
| `subjects` | mata pelajaran, warna, ikon, dan kelas paling rendah (`min_grade`) |
| `modules` | modul per kelas dan mata pelajaran, beserta lokasi file PDF |
| `questions` | bank soal (tipe, pilihan, kunci jawaban, pembahasan, tingkat kesulitan) |
| `children` | anak milik orang tua (nama, kelas, target mingguan) |
| `attempts` | satu kali pengerjaan kuis (jumlah benar, total, bintang, latihan ulang atau bukan) |
| `answer_logs` | jawaban per soal pada setiap pengerjaan |
| `classrooms`, `child_classroom`, `assignments` | kelas guru, anggotanya, dan tugasnya |
| `worksheets`, `worksheet_question` | lembar kerja guru dan urutan soalnya |
| `bookmarks`, `child_module` | modul yang disimpan dan modul yang sudah dipelajari |

### Struktur folder

```
app/
├── Http/Controllers/        # halaman publik, orang tua, guru
│   └── Admin/               # panel admin
├── Models/                  # Subject, Module, Question, Child, Attempt, Classroom, ...
├── Policies/                # aturan kepemilikan data (anak, kelas, lembar kerja)
└── Services/                # logika inti
    ├── QuestionGrader.php       # menilai 4 tipe soal
    ├── StarRating.php           # menghitung bintang kuis
    ├── ChildProgress.php        # progres per mata pelajaran dan status tugas
    ├── ChildBadges.php          # lencana
    ├── ChildStreak.php          # hari belajar berturut-turut
    └── ClassroomInsights.php    # soal paling sulit di satu kelas
database/
├── migrations/
└── seeders/
    ├── DemoSeeder.php           # akun, modul, dan data demo
    └── data/demo-content.php    # judul modul dan 280 soal
resources/views/             # tampilan Blade, dikelompokkan per fitur
routes/web.php               # semua rute, dikelompokkan per peran
tests/                       # tes Pest (Feature dan Unit)
docker/, Dockerfile, docker-compose.yml   # konfigurasi Docker
docs/superpowers/            # dokumen rancangan dan rencana
```

---

## Cara menjalankan

Ada dua cara. Pilih salah satu.

### Cara A — Docker (paling mudah)

Tidak perlu memasang PHP, Composer, Node, atau MySQL. Cukup [Docker Desktop](https://www.docker.com/products/docker-desktop/) yang sedang berjalan.

```bash
git clone https://github.com/amnasya/BelajarYuk.git
cd BelajarYuk

# 1. Siapkan file environment, lalu isi APP_KEY, DB_PASSWORD, dan DB_ROOT_PASSWORD
cp .env.docker.example .env.docker        # Windows (CMD/PowerShell): copy .env.docker.example .env.docker

# 2. Build dan jalankan. Migrasi dan data demo berjalan otomatis.
docker compose up -d --build
```

Buka **http://localhost:8000**.

Untuk mendapatkan `APP_KEY`, jalankan `php artisan key:generate --show` di komputer yang ada PHP-nya, atau pakai nilai `APP_KEY` dari `.env` lokalmu. Perintah sehari-hari (menghentikan, melihat log, reset data) ada di **[README.docker.md](README.docker.md)**.

### Cara B — Lokal (PHP + Composer + Node)

**Prasyarat:** PHP 8.2 atau lebih baru (misalnya dari XAMPP), Composer 2, dan Node.js 20.19 atau 22.12 ke atas (syarat Vite 7).

```bash
git clone https://github.com/amnasya/BelajarYuk.git
cd BelajarYuk

composer install
npm install

cp .env.example .env             # Windows: copy .env.example .env
php artisan key:generate

# Database SQLite (bawaan): buat file kosong
touch database/database.sqlite   # Windows PowerShell: New-Item database/database.sqlite

php artisan migrate --seed       # membuat tabel dan mengisi data demo
npm run build                    # membangun CSS/JS
php artisan serve
```

Buka **http://127.0.0.1:8000**.

**Memakai MySQL (XAMPP) sebagai pengganti SQLite:**
1. Nyalakan MySQL di XAMPP, lalu buat database `bekal_belajar` di phpMyAdmin.
2. Ubah bagian database di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bekal_belajar
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Jalankan `php artisan migrate --seed`.

**Saat mengembangkan:** jalankan `npm run dev` di terminal kedua, supaya perubahan CSS/JS langsung terlihat tanpa `npm run build`.

**Mengisi ulang data demo:**
- `php artisan db:seed --class=DemoSeeder` hanya menambahkan modul dan soal baru. Data yang sudah ada tidak dihapus.
- `php artisan migrate:fresh --seed` **menghapus semua data**, lalu membuat ulang dari awal.

---

## Akun demo

Semua akun memakai kata sandi **`password`**.

| Peran | Email | Isi data demo |
|---|---|---|
| Admin | `admin@belajar.test` | akses panel `/admin` |
| Orang tua | `ortu@belajar.test` | dua anak: Budi (kelas 3) dan Ani (kelas 1). Budi sudah belajar 3 hari berturut-turut |
| Guru | `guru@belajar.test` | kelas "Kelas 3A" (kode gabung `GURU3A`) dengan Budi sebagai murid, dua tugas, dan satu lembar kerja |

Kamu juga bisa mendaftar akun baru sebagai **orang tua** atau **guru** lewat halaman *Daftar*.

---

## Mengelola konten

### Mengganti PDF contoh dengan modul asli
- **Lewat panel admin:** Admin → Modul → Tambah/Ubah modul, lalu unggah PDF. Batas ukurannya mengikuti `upload_max_filesize` dan `post_max_size` di `php.ini` (bawaan XAMPP 40 MB). Untuk file yang lebih besar, naikkan kedua nilai itu dan `MAX_PDF_KB` di `.env`.
- **Lewat seeder:** taruh file di `storage/app/seed-pdfs/<kelas>/<slug-mapel>/`, misalnya `storage/app/seed-pdfs/3/matematika/01 Bilangan sampai 1.000.pdf`, lalu jalankan `php artisan migrate:fresh --seed`. Nama file menjadi judul modul.

Slug mata pelajaran: `bahasa-indonesia`, `matematika`, `bahasa-inggris`, `ipas` (kelas 3–6), `pendidikan-pancasila`.

### Mengubah soal
- **Lewat panel admin:** Admin → Bank soal.
- **Lewat file:** `database/seeders/data/demo-content.php`, disusun per mata pelajaran → kelas → modul. Seeder mengenali soal dari teksnya, jadi **mengubah teks soal akan menambah soal baru**, bukan mengganti soal lama.

> Soal demo disusun dari topik umum Kurikulum Merdeka. Sebaiknya diperiksa guru dan dicocokkan dengan isi PDF modul asli.

---

## Pengujian

```bash
./vendor/bin/pest            # Windows: vendor\bin\pest
```

Ada lebih dari 200 tes otomatis. Tes-tes ini mencakup penilaian keempat tipe soal, hak akses setiap peran, progres, lencana, streak, kelas dan tugas, lembar kerja, laporan PDF, serta kelengkapan data demo (setiap modul berisi 5 soal, dan setiap soal bisa dinilai benar memakai kunci jawabannya sendiri).

---

## Dokumen pendukung

| Dokumen | Isi |
|---|---|
| [README.docker.md](README.docker.md) | panduan lengkap Docker |
| [docs/superpowers/specs/2026-11-21-edu-platform-design.md](docs/superpowers/specs/2026-11-21-edu-platform-design.md) | rancangan awal platform |
| [docs/superpowers/specs/2026-11-23-kelas-tugas-laporan-lencana-design.md](docs/superpowers/specs/2026-11-23-kelas-tugas-laporan-lencana-design.md) | rancangan fitur kelas, tugas, laporan, dan lencana |
| [docs/superpowers/specs/2026-11-21-devops-cicd-k3d-design.md](docs/superpowers/specs/2026-11-21-devops-cicd-k3d-design.md) | rancangan Docker |
| [docs/superpowers/plans/2026-11-21-edu-platform.md](docs/superpowers/plans/2026-11-21-edu-platform.md) | rencana pembangunan |
| [CHANGELOG_FIXES.md](CHANGELOG_FIXES.md) | catatan perbaikan bug |
