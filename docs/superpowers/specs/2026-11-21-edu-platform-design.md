# Platform Belajar SD (Kelas 1-6) — Design

Tanggal: 2026-11-21 · Status: draf untuk persetujuan (revisi ke-2: modul berupa PDF) · Bahasa antarmuka: Indonesia

## Intent dan alasan
Final project mata kuliah Web Programming. Website pendidikan berbasis Laravel untuk dua kelompok pengguna:
- **Orang tua murid** yang ingin mengajari anaknya sendiri di rumah supaya anaknya lebih pintar.
- **Guru** yang bingung dengan buku dari sekolah, atau bukunya rusak, sehingga butuh pegangan pengganti.

Anak bisa memakai website sendiri, atau didampingi orang tua/guru. Isi belajar berasal dari **modul/buku PDF yang disediakan pemilik proyek** dan ditampilkan apa adanya. Supaya website tidak sekadar perpustakaan PDF, ada kuis interaktif, data per pengguna (progres), dan alat kerja guru (lembar kerja cetak). Syarat mata kuliah: wajib ada CRUD.

## Goals
- Alur: pilih kelas → pilih mata pelajaran → daftar modul → PDF modul terbuka.
- Kartu mata pelajaran bersampul (sampul dibuat oleh saya/builder).
- Pembaca PDF di halaman, plus unduh.
- Kuis interaktif per modul dengan nilai otomatis dan penjelasan jawaban.
- Akun orang tua: profil anak, ceklis "sudah dipelajari", hasil kuis, dasbor progres, bookmark.
- Akun guru: pembuat lembar kerja dari bank soal, cetak/PDF.
- Panel admin supaya PDF dan soal bisa ditambah/diperbarui kapan saja ("nanti bisa di-update").
- CRUD nyata di beberapa tempat, bukan hanya di admin.

## Non-goals
- ~~Kelas 5-6~~: ditambahkan pada 2026-12-01 (5 mapel × 2 modul per kelas, IPAS ikut karena `min_grade` 3).
- Mata pelajaran di luar lima yang dipilih.
- Membongkar atau mengubah isi PDF menjadi teks/halaman terstruktur; tidak ada tombol "Bacakan", Mode Anak/Orang Tua, atau panduan mengajar (butuh teks yang tidak kita punya).
- Peta belajar berurutan dengan bab terkunci (PDF tidak dipecah per bab).
- Forum, streak, chat, pembayaran, aplikasi mobile native.
- ~~Lencana~~ dan ~~sistem kelas virtual guru-murid~~: dibatalkan sebagai non-goal pada 2026-11-23, lihat `2026-11-23-kelas-tugas-laporan-lencana-design.md`.

## Anti-goals
- Gagal jika hanya terasa seperti folder PDF.
- Gagal jika orang tua/guru harus mendaftar hanya untuk membaca modul.
- Gagal jika halaman terlalu kekanak-kanakan sehingga orang dewasa enggan memakainya, atau terlalu serius sehingga anak tidak tertarik.
- Jangan membuat seluruh bank soal; cukup contoh (lihat Seed).

## Cakupan konten
- Kelas **1-6** (kelas 5-6 ditambahkan 2026-12-01).
- Mata pelajaran: Bahasa Indonesia, Matematika, Bahasa Inggris, Pendidikan Pancasila (kelas 1-6), dan IPAS (**hanya kelas 3-6**). Total 28 kombinasi kelas × mapel.
- **Modul = satu file PDF** (judul, kelas, mapel, urutan tampil). Satu kelas+mapel bisa punya banyak modul, ditampilkan sebagai daftar. PDF disediakan pemilik proyek; sistem tidak memecah isinya. Admin boleh menambah, mengganti, dan mengurutkan modul kapan saja.
- Catatan: PDF berasal dari buku pelajaran; status hak ciptanya tanggung jawab pemilik proyek. Cukup untuk demo/pemakaian kelas.

## Peran
| Peran | Bisa |
|---|---|
| Pengunjung | Membaca/mengunduh modul, mengerjakan kuis tanpa login (hasil tidak tersimpan) |
| Orang tua | Semua pengunjung + profil anak (CRUD), ceklis "sudah dipelajari", hasil kuis tersimpan, dasbor progres, bookmark |
| Guru | Semua pengunjung + membaca bank soal, lembar kerja (CRUD), cetak/PDF, bookmark |
| Admin | Kelola mapel, modul (unggah PDF), soal, dan pengguna (CRUD) |

Satu akun satu peran, dipilih saat mendaftar (admin dibuat lewat seeder).

## Fitur utama
1. **Penelusuran:** pilih kelas → pilih mata pelajaran (kartu bersampul) → daftar modul mapel itu.
2. **Halaman modul:** pembaca PDF tertanam (penampil bawaan browser), tombol unduh, tombol bookmark, tombol "Mulai kuis" bila modul punya soal.
3. **Kuis interaktif per modul**, empat tipe soal: pilihan ganda, benar/salah, isian singkat, mencocokkan (drag-and-drop). Umpan balik dan penjelasan langsung setelah menjawab. Hasil 1-3 bintang.
4. **Ulangi soal yang salah:** soal yang jawaban terakhirnya salah dikumpulkan menjadi sesi latihan.
5. **Profil anak (CRUD):** nama panggilan, kelas; orang tua memilih anak aktif saat belajar.
6. **Ceklis "sudah dipelajari"** per modul per anak (diisi orang tua).
7. **Dasbor orang tua:** per anak per mapel — modul dipelajari (mis. 3/5), nilai kuis rata-rata, soal yang sering salah.
8. **Bookmark modul** untuk orang tua dan guru.
9. **Lembar kerja guru (CRUD):** guru memilih soal dari bank (filter kelas/mapel/modul/kesulitan), mengatur judul dan urutan, lalu cetak atau unduh PDF (dengan kunci jawaban opsional).
10. **Panel admin (CRUD):** mapel, modul (unggah PDF), soal (semua tipe, jawaban yang diterima, penjelasan), pengguna.

## Sketsa tampilan
```
Kelas 3
┌────────┐ ┌────────┐ ┌────────┐ ┌────────┐ ┌────────┐
│ [sampul]│ │ [sampul]│ │ [sampul]│ │ [sampul]│ │ [sampul]│
│ B.Indo │ │ Matem. │ │ B.Ing  │ │ IPAS   │ │Pancasila│
└────────┘ └────────┘ └────────┘ └────────┘ └────────┘

Matematika · Kelas 3 — daftar modul
 1. Bilangan sampai 1.000        ☑ dipelajari   ★★☆
 2. Penjumlahan & Pengurangan    ☐              —
 3. Pecahan                      ☐              —

Matematika · Kelas 3 · Pecahan               [🔖] [⬇ Unduh]
┌──────────── pembaca PDF ───────────┐
│                                    │
└────────────────────────────────────┘
[ Mulai kuis (8 soal) ]   ☑ Sudah dipelajari (Budi)

Dasbor orang tua — Budi (Kelas 3)
Matematika   Dipelajari 3/5   Kuis rata-rata 78   ★★☆
Sering salah: pengurangan bersusun   [ Latih soal yang salah ]
```
Gaya visual: ramah anak tapi bersih (warna cerah terbatas, huruf besar, banyak ruang kosong).

## Constraints
- Wajib Laravel. Wajib ada CRUD.
- Proyek kuliah satu orang: harus selesai dengan wajar dan bisa didemokan, jadi lingkup dijaga ketat.
- Antarmuka mudah dipakai orang awam dan layar ponsel (orang tua sering memakai HP); pembaca PDF harus tetap usable di ponsel (mis. tautan buka/unduh sebagai cadangan).
- Tidak mengumpulkan data pribadi anak selain nama panggilan dan kelas.
- PDF bisa besar; batas ukuran unggah perlu disetel.

## Approaches yang dipertimbangkan
- **A. Perpustakaan + kuis tanpa akun:** paling ringan, tetapi tidak ada data per pengguna.
- **B. A + akun orang tua dan guru (dipilih oleh pengguna):** progres anak dan lembar kerja guru memberi alasan nyata untuk membuat akun, serta CRUD di banyak tempat.
- **C. B + forum dan gamifikasi:** terlalu mahal untuk nilai tambahnya.

Soal modul: **PDF apa adanya** (dipilih pengguna) vs dipecah menjadi teks per bab. Dipilih PDF apa adanya; konsekuensinya fitur Bacakan, Mode Anak/Orang Tua, dan peta belajar dilepas. Kuis dan lembar kerja **tetap ada** (dipilih pengguna), dengan soal menempel ke modul.

## Tech stack (pilihan saya, bukan keputusan pengguna)
Alasan umum: umum dipakai di mata kuliah web programming, dokumentasi luas, cukup untuk seluruh fitur.
- Laravel 12, PHP 8.3
- MySQL
- Blade + Tailwind CSS + Alpine.js untuk interaksi
- Laravel Breeze untuk registrasi/login (pilihan peran saat daftar)
- Filament untuk panel admin (termasuk unggah PDF)
- barryvdh/laravel-dompdf untuk PDF lembar kerja
- Library drag-and-drop (mis. SortableJS) untuk soal mencocokkan
- Penyimpanan PDF modul lewat Laravel Storage (disk lokal)

## Keputusan tambahan (pilihan saya, boleh diubah)
- **Satu akun satu peran.** Orang tua yang ingin membuat lembar kerja memakai akun guru terpisah.
- **Bank soal = satu tabel soal.** Tiap soal menempel ke satu modul (sehingga punya kelas dan mapel) dan punya tingkat kesulitan (mudah/sedang/sulit). Kuis sebuah modul = kumpulan soal modul itu; satu kuis diambil acak maksimal sekitar 10 soal.
- **Penilaian isian singkat:** tidak peka huruf besar/kecil, spasi pinggir diabaikan, admin boleh mengisi beberapa jawaban yang diterima.
- **Cetak lembar kerja:** pilihan ganda dan benar/salah dicetak apa adanya; isian singkat jadi garis kosong; mencocokkan jadi dua kolom bernomor dan berhuruf.
- **Ceklis "sudah dipelajari" dan hasil kuis dipisah.** Ceklis manual oleh orang tua; kuis memberi bintang (≥60% = 1★, ≥80% = 2★, 100% = 3★). Tidak ada pengunci modul.
- **Riwayat jawaban disimpan per soal per anak.** Soal masuk "sering salah" bila jawaban terakhirnya salah. Sesi "Ulangi soal yang salah" tidak mengubah bintang; jawaban benar mengeluarkan soal itu dari daftar.
- **Pengunjung tanpa login:** kuis berjalan, hasil tidak tersimpan, tanpa ceklis dan tanpa "Ulangi soal yang salah".
- **Sampul:** satu desain per mata pelajaran (5 desain; warna + ikon + judul) dengan label kelas ditambahkan otomatis, bukan 18 gambar terpisah.

## Seed dan isi awal
- Pemilik proyek menyerahkan PDF modul; admin/builder mengunggahnya per kelas dan mapel. Judul modul diambil dari nama file atau isi PDF.
- Soal contoh: sekitar **10 soal per mata pelajaran** (±50 total), ditulis dari isi PDF yang diberikan, mencakup keempat tipe soal. Sisanya diisi admin kemudian.
- Data demo: 1 admin, 1 orang tua dengan 2 anak, 1 guru.

## Diserahkan ke builder
- Skema database, penamaan, dan struktur folder.
- Cara menampilkan PDF yang andal (tag `iframe/embed`, atau PDF.js bila perlu).
- Tampilan dan palet warna detail serta desain sampul.
- Strategi pengujian dan deployment (cukup berjalan lokal untuk demo kecuali ditentukan lain).
