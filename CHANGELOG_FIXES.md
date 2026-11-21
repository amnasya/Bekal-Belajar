# Catatan Perbaikan

Entri terbaru di atas. Cari dengan `grep -n -i "<gejala>" CHANGELOG_FIXES.md`.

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
