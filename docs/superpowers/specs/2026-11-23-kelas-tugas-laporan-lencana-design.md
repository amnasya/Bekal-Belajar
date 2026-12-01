# Kelas guru, tugas, laporan PDF, lencana & target mingguan — Design

Tanggal: 2026-11-23 · Status: dibangun langsung atas permintaan pemilik ("buat saja semua fitur itu") · Proyek: Bekal Belajar

Pemilik memilih empat fitur dan meminta semuanya langsung dibuat tanpa sesi tanya-jawab. Semua keputusan di bawah adalah keputusan builder, ditandai **[keputusan builder]** bila bukan permintaan eksplisit.

## Intent
Menghubungkan peran guru dan orang tua (yang sebelumnya terpisah), memberi guru cara memantau dan memberi tugas, memberi orang tua laporan yang bisa disimpan/dibagikan, dan memberi anak alasan untuk kembali belajar.

## Perubahan terhadap spec awal
`2026-11-21-edu-platform-design.md` mencoret "lencana/streak" dan "sistem kelas virtual guru-murid". Keduanya kini **dibatalkan sebagai non-goal**. Konsekuensi privasi: guru dapat melihat nama panggilan, kelas, dan hasil kuis anak **hanya setelah orang tua sendiri memasukkan kode kelas** untuk anak itu. Orang tua dapat mengeluarkan anaknya dari kelas kapan saja.

## 1. Kelas guru
- Tabel `classrooms(id, user_id, name, grade 1-4, code unik 6 karakter)`, pivot `child_classroom(child_id, classroom_id)` unik.
- Guru: buat/ubah/hapus kelas di `/ruang-kelas` (`/kelas/...` sudah dipakai untuk penelusuran publik). Kode dibuat otomatis dari huruf/angka yang tidak membingungkan (tanpa 0/O/1/I/L).
- Orang tua: di halaman Anak, masukkan kode kelas untuk satu anak. **[keputusan builder]** Kelas anak harus sama dengan kelas di ruang kelas; bila beda, ditolak dengan pesan. Orang tua bisa keluar dari kelas.
- Guru melihat daftar murid: nama panggilan, jumlah kuis, nilai rata-rata (tanpa mode ulang), aktivitas terakhir, jumlah tugas selesai; guru bisa mengeluarkan murid.
- **[keputusan builder]** Setelah login, guru diarahkan ke "Kelas saya" (sebelumnya ke Lembar kerja).

## 2. Tugas dari guru
- Tabel `assignments(id, classroom_id, module_id, due_on date, note nullable)`.
- Guru menambah tugas dari halaman kelas: pilih modul (hanya modul kelas yang sama), tenggat (hari ini atau setelahnya), catatan opsional (≤500 karakter). Hapus tugas.
- **[keputusan builder]** Tugas dianggap selesai bila anak mengerjakan kuis modul itu (bukan mode ulang) **setelah tugas dibuat**. Status: `Selesai`, `Selesai terlambat` (kuis pertama setelah tanggal tenggat), `Belum`, `Lewat tenggat`.
- Guru melihat rekap per tugas (X/Y murid selesai) dan halaman rinci per tugas (status dan nilai terbaik tiap murid).
- Orang tua melihat bagian "Tugas dari guru" di dasbor anak aktif, dengan tautan ke modul.

## 3. Laporan progres PDF
- `GET /anak/{child}/laporan` mengunduh PDF (dompdf, A4) berisi: per mata pelajaran (dipelajari X/Y, rata-rata, bintang terbaik, jumlah kuis), target minggu ini, lencana yang diraih, status tugas, 10 kuis terakhir, jumlah soal yang masih salah.
- Hanya orang tua pemilik anak (ChildPolicy). Tombol di dasbor.

## 4. Lencana & target mingguan
- Kolom `children.weekly_goal` (1–20, bawaan 3) diisi di form anak. Kemajuan = jumlah kuis (bukan mode ulang) minggu ini, Senin–Minggu.
- **[keputusan builder]** Lencana dihitung dari data yang ada, tidak disimpan di tabel, sehingga tidak bisa tidak sinkron. Tujuh lencana: Kuis pertama, Bintang tiga, Rajin berlatih (10 kuis), Pantang menyerah (pernah mode ulang), Penjelajah (kuis di 3 mapel), Tuntas satu mapel (semua modul satu mapel di kelasnya ditandai dipelajari), Target tercapai (target mingguan pernah terpenuhi).
- Dasbor menampilkan target minggu ini dan semua lencana (yang diraih dan yang belum). Hasil kuis memberi tahu lencana baru yang baru saja diraih.

## Non-goals
- Notifikasi email/push, chat guru–orang tua, nilai rapor resmi, lencana yang disimpan beserta tanggal raih, akun untuk anak.

## Anti-goals
- Guru melihat anak yang tidak dimasukkan orang tuanya ke kelasnya.
- Guru melihat atau mengubah kelas/tugas milik guru lain.
- Fitur lama (tamu membaca & kuis, dasbor, lembar kerja) berubah perilaku.

## Demo
Seeder: Pak Anton punya "Kelas 3A" (kode `GURU3A`), Budi menjadi murid, dua tugas (satu sudah dikerjakan Budi, satu belum).
