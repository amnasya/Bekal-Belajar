# Bekal Belajar

Website belajar SD kelas 1–6 (proyek akhir Pemrograman Web). Modul berupa PDF untuk 5 mata pelajaran, kuis interaktif dengan nilai otomatis, dasbor progres untuk orang tua, dan lembar kerja siap cetak untuk guru.

## Fitur

- **Pengunjung:** pilih kelas → mata pelajaran → modul, baca/unduh PDF, kerjakan kuis (hasil tidak disimpan).
- **Orang tua:** kelola profil anak, tandai modul "sudah dipelajari", hasil kuis tersimpan, dasbor progres, latih ulang soal yang salah, simpan modul.
- **Guru:** susun lembar kerja dari bank soal (saring per kelas, mapel, modul, kesulitan), atur urutan, cetak atau unduh PDF dengan kunci jawaban.
- **Admin** (`/admin`): CRUD mata pelajaran, modul (unggah PDF), bank soal (4 tipe), dan pengguna.

Tipe soal: pilihan ganda, benar/salah, isian singkat, mencocokkan.

## Teknologi

Laravel 12 (PHP 8.2+), MySQL atau SQLite, Blade + Tailwind CSS + Alpine.js, Laravel Breeze (login), barryvdh/laravel-dompdf (PDF lembar kerja), SortableJS (seret urutan), Pest (tes).

## Menjalankan

```bash
composer install
npm install
cp .env.example .env        # sesuaikan DB_* bila memakai MySQL XAMPP
php artisan key:generate
php artisan migrate --seed  # tabel + data demo
npm run build
php artisan serve
```

Buka http://127.0.0.1:8000.

Untuk MySQL (XAMPP): buat database `bekal_belajar`, lalu di `.env` isi `DB_CONNECTION=mysql`, `DB_DATABASE=bekal_belajar`, `DB_USERNAME=root`, `DB_PASSWORD=`.

## Akun demo

Semua kata sandi: `password`

| Peran | Email |
|---|---|
| Admin | admin@belajar.test |
| Orang tua (anak: Budi kelas 3, Ani kelas 1) | ortu@belajar.test |
| Guru (punya "Kelas 3A", kode gabung `GURU3A`, Budi sudah jadi murid) | guru@belajar.test |

## Kelas, tugas, laporan, dan lencana

- **Guru** membuat kelas di menu *Kelas saya*, membagikan kode gabung 6 huruf ke orang tua, memantau hasil kuis murid, dan memberi tugas modul dengan tenggat.
- **Orang tua** memasukkan kode kelas di halaman *Anak* (kelas anak harus sama), melihat tugas di *Dasbor*, mengatur target kuis per minggu, dan mengunduh laporan progres PDF.
- **Lencana** dihitung otomatis dari kuis dan ceklis modul; hasil kuis memberi tahu lencana yang baru diraih.
- **Hari belajar (streak):** dasbor dan laporan PDF menampilkan berapa hari berturut-turut anak belajar (mengerjakan kuis apa pun atau menandai modul dipelajari), tujuh hari terakhir, dan rekor terpanjangnya. Streak baru putus bila sehari penuh terlewat. Belajar 7 hari berturut-turut memberi lencana *Seminggu penuh*.
- **Soal paling sulit:** halaman kelas guru menampilkan sampai 5 soal yang paling sering dijawab salah oleh murid kelas itu (kuis biasa, modul sesuai tingkat kelas), dengan tombol *Jadikan tugas* yang langsung memilih modulnya di formulir tugas.

## Memasukkan modul PDF asli

- **Lewat panel admin:** Admin → Modul → Tambah modul. Batas ukuran mengikuti PHP (`upload_max_filesize` dan `post_max_size` di `php.ini`; XAMPP bawaan 40 MB, jadi batasnya 39 MB). Untuk PDF lebih besar, naikkan kedua nilai itu di `php.ini` dan `MAX_PDF_KB` di `.env`.
- **Lewat seeder:** taruh file di `storage/app/seed-pdfs/<kelas>/<slug-mapel>/`, misalnya `storage/app/seed-pdfs/3/matematika/01 Bilangan sampai 1.000.pdf`, lalu jalankan `php artisan migrate:fresh --seed`. Nama file menjadi judul modul. Tanpa folder ini, setiap modul memakai PDF contoh.

Slug mapel: `bahasa-indonesia`, `matematika`, `bahasa-inggris`, `ipas` (kelas 3–6), `pendidikan-pancasila`.

Soal contoh ada di `database/seeders/data/demo-content.php`: 5 soal untuk setiap modul (56 modul, 280 soal), dikelompokkan per mata pelajaran → kelas → modul. Sebaiknya dicocokkan dengan isi PDF asli. Seeder mengenali soal dari teksnya, jadi mengubah teks soal menambah soal baru alih-alih mengganti yang lama.

## Tes

```bash
./vendor/bin/pest
```

## Dokumen

- Rancangan: `docs/superpowers/specs/2026-11-21-edu-platform-design.md`
- Rencana pembangunan: `docs/superpowers/plans/2026-11-21-edu-platform.md`
- Catatan perbaikan bug: `CHANGELOG_FIXES.md`
