# Catatan Perbaikan

Entri terbaru di atas. Cari dengan `grep -n -i "<gejala>" CHANGELOG_FIXES.md`.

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
