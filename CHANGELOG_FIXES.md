# Catatan Perbaikan

Entri terbaru di atas. Cari dengan `grep -n -i "<gejala>" CHANGELOG_FIXES.md`.

### Fix #6 — Konfirmasi hapus anak hilang untuk nama berapostrof (Nur'aini)

| | |
|---|---|
| Tanggal | 2026-11-21 |
| File | `resources/views/children/index.blade.php` |
| Masalah | Untuk nama seperti "Nur'aini", tombol Hapus langsung menghapus anak beserta progresnya tanpa dialog konfirmasi. |
| Akar | `onsubmit="return confirm('Hapus {{ $child->name }} …')"`. Blade mengubah `'` menjadi `&#039;`, browser mengembalikannya menjadi kutip sebelum menjalankan JS, sehingga terjadi error sintaks dan form terkirim. |
| Fix | String dibuat dengan `Js::from(...)` (kutip di-escape menjadi `'`). |
| Verifikasi | Tes `delete confirmation survives an apostrophe in the name` RED lalu GREEN. Suite 138/138. |
| Pelajaran | Teks pengguna di dalam atribut `on*` harus lewat `@js`/`Js::from`, bukan `{{ }}`. |
| Log Keyword | confirm, apostrof, onsubmit, Js::from, final review I-5 |
| Deploy | Lokal |

### Fix #5 — Tambah mata pelajaran dengan "Urutan tampil" kosong: error 500

| | |
|---|---|
| Tanggal | 2026-11-21 |
| File | `app/Http/Controllers/Admin/SubjectController.php` |
| Masalah | Formulir tambah mapel (kolom urutan kosong secara bawaan) menghasilkan 500. |
| Akar | `$request->validate([...]) + ['position' => 0]`. Penggabungan array tidak menimpa kunci yang sudah ada, dan kolom kosong tiba sebagai `null` (ConvertEmptyStringsToNull), sehingga mengenai kolom NOT NULL. Tes lama mengirim tanpa kunci `position`, jadi lolos. |
| Fix | `$data['position'] ??= 0;` |
| Verifikasi | Tes `subject with empty position is created with position zero` RED lalu GREEN. |
| Pelajaran | `$a + $b` hanya mengisi kunci yang belum ada. Untuk default nilai null, pakai `??=`. Tes form sebaiknya mengirim field kosong seperti browser, bukan menghilangkannya. |
| Log Keyword | position null, SubjectController, array union, final review I-4 |
| Deploy | Lokal |

### Fix #4 — Unggah PDF 40–50 MB berakhir di halaman 413 mentah

| | |
|---|---|
| Tanggal | 2026-11-21 |
| File | `config/app.php`, `bootstrap/app.php`, `resources/views/errors/post-too-large.blade.php`, `README.md` |
| Masalah | Form menyebut "Maksimal 50 MB", tetapi PHP XAMPP hanya menerima 40 MB (`post_max_size`). Unggahan 45 MB ditolak PHP sebelum validasi, dan admin melihat halaman error 413 tanpa penjelasan. |
| Akar | `max_pdf_kb` default 51200 tidak memperhitungkan batas `php.ini`. `ValidatePostSize` melempar `PostTooLargeException` sebelum session berjalan, jadi tidak bisa kembali ke form dengan pesan error. |
| Fix | `max_pdf_kb` = min(env, batas PHP − 1 MB), kini 39 MB di XAMPP ini. Exception dirender sebagai halaman 413 berbahasa Indonesia dengan tautan kembali ke formulir. |
| Verifikasi | 2 tes RED lalu GREEN. Tes halaman 413 awalnya lolos palsu tanpa handler karena halaman debug memuat kode tes itu sendiri. Diperbaiki dengan `app.debug=false` di tes, lalu terbukti RED tanpa handler dan GREEN dengan handler. |
| Pelajaran | Batas unggah aplikasi harus ≤ batas PHP. Di mode debug, `assertSee` bisa cocok dengan potongan kode sumber di stack trace, jadi tes halaman error perlu `app.debug=false`. |
| Log Keyword | PostTooLargeException, 413, upload_max_filesize, max_pdf_kb, final review I-3 |
| Deploy | Lokal |

### Fix #3 — Kuis mencocokkan: seret setelah dinilai mengubah skor, dan dua soal mencocokkan berturut-turut saling tertukar

| | |
|---|---|
| Tanggal | 2026-11-21 |
| File | `resources/js/quiz.js`, `resources/js/worksheet.js` |
| Masalah | (a) Setelah "Belum tepat", anak bisa menyeret ke urutan benar, dan hasil yang tersimpan menjadi benar. (b) Pada soal mencocokkan kedua, seretan mengubah data soal pertama, dan tampilan tidak sama dengan data. |
| Akar | (a) `finish()` mengirim `rightOrder` terkini, bukan jawaban yang dinilai, dan `onEnd` Sortable tidak mengecek `feedback`. (b) `<ol>` yang sama dipakai ulang, Sortable sudah terpasang sehingga closure masih memegang `q` lama. Pengembalian DOM menghitung `<template>` x-for sehingga meleset satu posisi. |
| Fix | Jawaban dibekukan di `submitted[id]` saat diperiksa dan dipakai `finish()`. `onEnd` membaca id soal dari `data-sortable` dan mengabaikan seretan setelah umpan balik. Pengembalian DOM menghitung tanpa `<template>` (juga di worksheet.js). |
| Verifikasi | Reproduksi CDP (scratchpad `match-steps.mjs`, modul dengan 2 soal mencocokkan): sebelum fix gagal 3 cek, sesudah lulus 2× berturut-turut. Penyelesaian kuis: jawab salah, seret setelah dinilai, jawab benar → "1 dari 2 benar". 0 error JS. |
| Pelajaran | Jawaban yang dinilai harus sama dengan jawaban yang disimpan, jadi bekukan saat diperiksa. Handler library yang hidup lebih lama dari satu soal tidak boleh menutup variabel soal. |
| Log Keyword | SortableJS, matching, rightOrder, submitted, data-sortable, final review I-1 I-2 |
| Deploy | Lokal |

### Fix #2 — Halaman Akun error 500 untuk user baru: `role` bernilai null di objek User

| | |
|---|---|
| Tanggal | 2026-11-21 |
| File | `app/Models/User.php` |
| Masalah | `/profile` mengembalikan 500 (`roleLabel(): Return value must be of type string, null returned`) untuk user yang dibuat tanpa peran eksplisit. |
| Akar | Kolom `users.role` punya default `parent` di database, tetapi objek Eloquent yang baru di-`create()` tidak membaca ulang default itu, sehingga `$user->role` tetap null sampai dimuat ulang. |
| Fix | `protected $attributes = ['role' => 'parent']` di model User, menyamakan default kolom. |
| Verifikasi | Tes bawaan Breeze `profile page is displayed` gagal (1 failed, 133 passed) lalu lulus. Suite 134/134. |
| Pelajaran | Default kolom database tidak otomatis muncul di model yang baru dibuat. Kalau kode membaca kolom itu sebelum model dimuat ulang, samakan default-nya di `$attributes`. |
| Log Keyword | roleLabel, role null, $attributes, default kolom |
| Deploy | Lokal |

### Fix #1 — Dasbor menampilkan anak A, halaman modul tidak bisa mencatat progres: anak aktif tidak disimpan

| | |
|---|---|
| Tanggal | 2026-11-21 |
| File | `app/Http/Controllers/DashboardController.php`, `resources/views/browse/module.blade.php`, `tests/Feature/ParentDashboardTest.php` |
| Masalah | Orang tua login → dasbor menampilkan "Progres Ani", tetapi halaman modul tidak menampilkan ceklis "Sudah dipelajari" dan hasil kuis tidak tersimpan. |
| Akar | Dasbor memakai anak pertama sebagai cadangan (`ActiveChild::from() ?? $children->first()`) tanpa menyimpannya ke session `active_child_id`. Halaman lain membaca session itu → kosong. |
| Fix | Dasbor menyimpan anak cadangan ke session. Halaman modul menampilkan ajakan "Pilih anak untuk mencatat progres" bila orang tua belum punya anak aktif. |
| Verifikasi | 2 tes baru gagal dulu (RED: 2 failed, 11 passed), lalu lulus (GREEN). Suite penuh 116/116. Dicek di Chrome headless: login → /dasbor → /modul/1 menampilkan "Sudah dipelajari Ani". |
| Pelajaran | Bila satu halaman memilih nilai default untuk "konteks aktif", simpan default itu ke tempat yang dibaca halaman lain. Jangan biarkan dua halaman punya pendapat berbeda soal siapa yang aktif. |
| Log Keyword | active_child_id, ActiveChild, dasbor, ceklis dipelajari |
| Deploy | Lokal (belum ada server produksi) |
