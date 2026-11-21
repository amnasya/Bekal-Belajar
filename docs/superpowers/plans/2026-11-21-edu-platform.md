# Platform Belajar SD (Kelas 1-4) Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Website Laravel berisi modul PDF SD kelas 1-4 (5 mapel) dengan kuis interaktif, akun orang tua (anak, progres, bookmark), dan akun guru (lembar kerja cetak), dikelola lewat panel admin.

**Architecture:** Monolit Laravel dengan tampilan Blade + Alpine.js. Panel admin memakai Filament (CRUD mapel, modul/PDF, soal, pengguna). Penilaian soal ada di satu service murni (`QuestionGrader`) yang dipakai kuis dan diuji sendiri. Fitur orang tua dan guru adalah controller Blade biasa di balik middleware peran.

**Tech Stack:** Laravel 12, PHP 8.3, MySQL (tes memakai SQLite in-memory), Pest, Breeze (Blade), Tailwind CSS, Alpine.js, Filament 3, barryvdh/laravel-dompdf, SortableJS.

**Spec:** `docs/superpowers/specs/2026-11-21-edu-platform-design.md`

## Global Constraints

- Antarmuka seluruhnya berbahasa Indonesia.
- Kelas 1-4 saja; mapel: Bahasa Indonesia, Matematika, Bahasa Inggris, Pendidikan Pancasila (kelas 1-4), IPAS (hanya kelas 3-4). URL kelas/mapel di luar itu → 404.
- Modul = satu file PDF (judul, kelas, mapel, urutan). Isi PDF tidak diolah.
- Satu akun satu peran: `parent`, `teacher`, `admin`; peran dipilih saat daftar, admin hanya lewat seeder.
- Pengunjung boleh membaca modul dan mengerjakan kuis tanpa login; hasil tidak disimpan.
- Empat tipe soal: `mcq`, `true_false`, `short_answer`, `matching`. Kuis maksimal 10 soal, diambil acak.
- Bintang: ≥60% = 1, ≥80% = 2, 100% = 3, di bawah 60% = 0.
- Isian singkat: tidak peka huruf besar/kecil, spasi pinggir (dan ganda di tengah) diabaikan, beberapa jawaban diterima.
- Data anak hanya nama panggilan dan kelas.
- Layout harus nyaman di ponsel.
- Folder proyek bukan repositori git saat ini; Task 1 menjalankan `git init`.

## Review Focus

1. Orang tua membuka/mengubah anak milik orang tua lain → 403/404 (Task 5).
2. Jawaban isian singkat dengan huruf besar, spasi berlebih, atau kosong (Task 3).
3. Modul tanpa soal: tombol kuis tidak muncul, membuka URL kuis langsung → 404 (Task 4).
4. Unggah berkas bukan PDF atau terlalu besar ke modul (Task 2).
5. Lembar kerja tanpa soal dan guru lain membuka lembar kerja milik guru lain (Task 6).

## File Structure

- `app/Models/`: `Subject`, `Module`, `Question`, `Child`, `Attempt`, `AnswerLog`, `Bookmark`, `Worksheet` (+ `User` dengan kolom `role`; pivot `child_module` dan `worksheet_question` tanpa model).
- `app/Services/QuestionGrader.php`, `app/Services/StarRating.php`: logika murni.
- `app/Http/Middleware/EnsureRole.php`: alias `role:parent,teacher`.
- `app/Http/Controllers/`: `BrowseController`, `QuizController`, `ChildController`, `DashboardController`, `StudyController`, `BookmarkController`, `WorksheetController`.
- `app/Filament/Resources/`: `SubjectResource`, `ModuleResource`, `QuestionResource`, `UserResource`.
- `resources/views/`: `browse/`, `quiz/`, `children/`, `dashboard/`, `worksheets/`, `components/subject-cover.blade.php`.
- `tests/Feature/`, `tests/Unit/`.

---

### Task 1: Scaffold, peran, panel admin

**Files:**
- Create: proyek Laravel di root folder (dibuat di subfolder sementara lalu isinya dipindah ke root; `docs/` dipertahankan), migrasi `add_role_to_users`, `app/Http/Middleware/EnsureRole.php`, `database/seeders/DatabaseSeeder.php`
- Modify: `app/Models/User.php` (implement `FilamentUser`), form registrasi Breeze, `bootstrap/app.php` (alias middleware), `phpunit.xml`
- Test: `tests/Feature/RoleRegistrationTest.php`, `tests/Feature/AdminPanelAccessTest.php`

**Interfaces:**
- Produces: `users.role` (`'parent'|'teacher'|'admin'`), `User::isAdmin(): bool`, middleware alias `role:<csv>` (403 bila peran tak cocok, redirect login bila tamu), panel Filament di `/admin`.

- [ ] **Step 1:** Pastikan `php -v` ≥ 8.3, `composer -V`, `node -v` tersedia; bila tidak, hentikan dan laporkan.
- [ ] **Step 2:** Buat proyek Laravel 12 dengan Breeze (Blade + Pest), pasang Filament 3, `barryvdh/laravel-dompdf`, `sortablejs`; setel tes ke SQLite `:memory:`; `git init` dan commit awal.
- [ ] **Step 3:** Tulis tes gagal:
  - `test_register_as_parent_stores_role`: POST `/register` dengan `role=parent` → `users.role == 'parent'`.
  - `test_register_as_admin_is_rejected`: `role=admin` → error validasi, tidak ada user baru.
  - `test_only_admin_can_open_admin_panel`: parent → 403 di `/admin`; admin → 200.
- [ ] **Step 4:** Jalankan `./vendor/bin/pest` → ketiganya gagal.
  - `test_admin_can_manage_users`: admin membuat, mengubah peran, dan menghapus user lewat `UserResource` Filament.
- [ ] **Step 5:** Implementasi: kolom `role` (default `parent`), pilihan peran (hanya `parent`/`teacher`) di form daftar, `User::canAccessPanel()` = `isAdmin()`, `EnsureRole`, seeder admin, `app/Filament/Resources/UserResource.php`.
- [ ] **Step 6:** `./vendor/bin/pest` → hijau. Commit `feat: scaffold, roles, admin panel`.

### Task 2: Mapel, modul, unggah PDF, penelusuran

**Files:**
- Create: migrasi `subjects`, `modules`; `app/Models/{Subject,Module}.php`; `database/seeders/SubjectSeeder.php`; `app/Filament/Resources/{SubjectResource,ModuleResource}.php`; `app/Http/Controllers/BrowseController.php`; views `browse/{grades,subjects,modules,module}.blade.php`; `components/subject-cover.blade.php`
- Test: `tests/Feature/BrowseTest.php`, `tests/Feature/ModuleUploadTest.php`

**Interfaces:**
- Produces: `subjects(id, name, slug, color, icon, min_grade)`; `modules(id, subject_id, grade 1-4, title, pdf_path, position)`; `Module::subject()`, `Module::scopeForGrade($q, int $grade, Subject $subject)` urut `position`; `Subject::availableForGrade(int $grade): bool` (`grade >= min_grade`); rute `GET /`, `/kelas/{grade}`, `/kelas/{grade}/{subject:slug}`, `/modul/{module}` bernama `grades`, `browse.subjects`, `browse.modules`, `modules.show`; `GET /modul/{module}/unduh` bernama `modules.download`.

- [ ] **Step 1:** Tulis tes gagal di `BrowseTest`: `kelas/3` menampilkan 5 kartu mapel, `kelas/2` hanya 4 (tanpa IPAS); `kelas/2/ipas` → 404; `kelas/5` → 404; daftar modul urut `position`; halaman modul memuat elemen PDF dan tautan unduh; tamu boleh mengakses semuanya.
- [ ] **Step 2:** Tulis tes gagal di `ModuleUploadTest` (Review Focus 4): admin mengunggah PDF valid → tersimpan di disk `public`, `pdf_path` terisi; berkas `.txt` ditolak; PDF > batas ukuran (`config('app.max_pdf_kb')`, default 51200) ditolak.
- [ ] **Step 3:** Jalankan tes → gagal.
- [ ] **Step 4:** Implementasi model, migrasi, seeder 5 mapel (IPAS `min_grade=3`, warna dan ikon berbeda), resource Filament (validasi `mimes:pdf` dan `max`), controller, view. Komponen `subject-cover` menggambar sampul SVG dari `color`+`icon`+label kelas. Tampilan PDF memakai `<iframe>` ditambah tautan "Buka/Unduh" sebagai cadangan ponsel.
- [ ] **Step 5:** Tes hijau; periksa manual di lebar 375px bahwa kartu mapel tidak meluber. Commit `feat: browse subjects and PDF modules`.

### Task 3: Soal dan penilaian

**Files:**
- Create: migrasi `questions`; `app/Models/Question.php`; `app/Services/QuestionGrader.php`; `app/Filament/Resources/QuestionResource.php`
- Test: `tests/Unit/QuestionGraderTest.php`, `tests/Feature/QuestionAdminTest.php`

**Interfaces:**
- Produces: `questions(id, module_id, type, body, options json, answer json, explanation, difficulty 'easy'|'medium'|'hard')`. Format: `mcq` → `options: string[]`, `answer: int` (indeks); `true_false` → `answer: bool`; `short_answer` → `answer: string[]` (jawaban yang diterima); `matching` → `answer: [{left:string,right:string}]`. `QuestionGrader::grade(Question $q, mixed $response): bool` dengan respons: `int`, `bool`, `string`, dan `matching` berupa `array<string,string>` (kiri → kanan). `Question::module()`.

- [ ] **Step 1:** Tulis tes unit gagal di `QuestionGraderTest` (nilai persis): mcq `1` benar bila `answer=1`; true_false `true`; short_answer `"  JAKARTA "` benar untuk `['jakarta']`; `"ja  karta"` salah; `""` dan `null` salah (Review Focus 2); jawaban diterima ganda `['4','empat']` menerima `"Empat"`; matching benar hanya bila semua pasangan cocok, pasangan kurang → salah; urutan kunci respons tidak berpengaruh.
- [ ] **Step 2:** Jalankan → gagal.
- [ ] **Step 3:** Implementasi `QuestionGrader` (normalisasi: `trim`, `mb_strtolower`, gabungkan spasi ganda).
- [ ] **Step 4:** Tes `QuestionAdminTest`: admin membuat soal tiap tipe lewat Filament dengan form yang berubah menurut tipe; soal tanpa penjelasan boleh; mcq tanpa `answer` ditolak. Implementasikan `QuestionResource`.
- [ ] **Step 5:** Tes hijau. Commit `feat: questions and grader`.

### Task 4: Kuis interaktif (tamu dan login)

**Files:**
- Create: `app/Services/StarRating.php`, `app/Http/Controllers/QuizController.php`, view `quiz/show.blade.php` + `resources/js/quiz.js` (komponen Alpine), migrasi `attempts`, `answer_logs`; `app/Models/{Attempt,AnswerLog}.php`
- Test: `tests/Unit/StarRatingTest.php`, `tests/Feature/QuizTest.php`

**Interfaces:**
- Consumes: `QuestionGrader::grade`, `Question`.
- Produces: `StarRating::stars(int $correct, int $total): int`; rute `GET /modul/{module}/kuis` (`quiz.show`), `POST /modul/{module}/kuis/jawab` (`quiz.answer`, JSON `{question_id, response}` → `{correct: bool, explanation: ?string}`), `POST /modul/{module}/kuis/selesai` (`quiz.finish`, JSON `{answers: [{question_id, response}]}` → `{correct, total, stars}`); `attempts(id, child_id, module_id, correct, total, stars)`; `answer_logs(id, child_id, question_id, attempt_id, correct)`. Anak aktif diambil dari `session('active_child_id')` (Task 5).

- [ ] **Step 1:** Tes unit `StarRatingTest`: (5,10)→0, (6,10)→1, (8,10)→2, (10,10)→3, (0,0)→0.
- [ ] **Step 2:** Tes fitur `QuizTest`: kuis mengambil maksimal 10 soal acak dari modul (modul 15 soal → 10); modul tanpa soal → `quiz.show` 404 dan tombol kuis tidak tampil di halaman modul (Review Focus 3); `quiz.answer` mengembalikan `correct` dan penjelasan; tamu yang `finish` mendapat bintang tetapi tidak ada baris `attempts`/`answer_logs`; user parent dengan anak aktif yang `finish` menyimpan satu `Attempt` dan satu `AnswerLog` per soal; mengirim `finish` dua kali menyimpan dua attempt terpisah tanpa error.
- [ ] **Step 3:** Jalankan → gagal.
- [ ] **Step 4:** Implementasi. Komponen Alpine menampilkan satu soal per layar, umpan balik langsung, bintang di akhir; soal mencocokkan memakai SortableJS (urutkan kolom kanan agar sejajar kolom kiri). Respons dikirim sekali di akhir; `answer` hanya memberi umpan balik.
- [ ] **Step 5:** Tes hijau; coba satu kuis tiap tipe di browser. Commit `feat: interactive quiz`.

### Task 5: Orang tua — anak, ceklis, dasbor, bookmark, ulangi yang salah

**Files:**
- Create: migrasi `children`, `child_module`, `bookmarks`; `app/Models/{Child,Bookmark}.php`; `app/Http/Controllers/{ChildController,StudyController,DashboardController,BookmarkController}.php`; views `children/*`, `dashboard/parent.blade.php`
- Modify: `routes/web.php` (grup `role:parent` untuk anak/ceklis/dasbor; `role:parent,teacher` untuk bookmark), `QuizController` (mode ulangi)
- Test: `tests/Feature/ChildTest.php`, `tests/Feature/ParentDashboardTest.php`, `tests/Feature/BookmarkTest.php`

**Interfaces:**
- Consumes: `Attempt`, `AnswerLog`, `Module`.
- Produces: `children(id, user_id, name, grade 1-4)`; `Child::wrongQuestions(): Collection<Question>` (soal yang `AnswerLog` terakhirnya salah); `Child::studiedModules(): BelongsToMany`; rute resource `children` (CRUD), `POST /anak/{child}/aktif` (`children.activate`, mengisi `session('active_child_id')`), `POST /modul/{module}/dipelajari` (`study.toggle`), `GET /dasbor` (`dashboard`), `GET /modul/{module}/kuis?ulang=1` (kuis hanya dari `wrongQuestions()` anak aktif di modul itu), `POST /modul/{module}/bookmark` (`bookmarks.toggle`), `GET /bookmark` (`bookmarks.index`). Kebijakan: `ChildPolicy` — hanya pemilik.

- [ ] **Step 1:** Tes `ChildTest`: parent membuat/mengubah/menghapus anak miliknya; parent B yang membuka, mengubah, menghapus, atau mengaktifkan anak milik parent A → 403 (Review Focus 1); guru → 403 di rute anak; `grade` di luar 1-4 ditolak.
- [ ] **Step 2:** Tes `ParentDashboardTest`: ceklis `study.toggle` menyimpan lalu melepas untuk anak aktif; dasbor menampilkan "dipelajari X/Y" per mapel sesuai kelas anak, nilai rata-rata, dan daftar soal sering salah; `Child::wrongQuestions()` tidak memuat soal yang jawaban terakhirnya benar; `?ulang=1` hanya berisi soal salah dan tidak membuat bintang baru; tanpa soal salah → pesan "tidak ada soal untuk diulang".
- [ ] **Step 3:** Tes `BookmarkTest`: toggle menambah lalu menghapus; daftar hanya milik user; tamu → redirect login.
- [ ] **Step 4:** Jalankan → gagal. Implementasi (pemilih anak aktif di header; bila belum ada anak aktif, kuis berjalan seperti tamu dengan ajakan menambah anak).
- [ ] **Step 5:** Tes hijau. Commit `feat: parent children, progress, bookmarks`.

### Task 6: Guru — lembar kerja

**Files:**
- Create: migrasi `worksheets`, `worksheet_question`; `app/Models/Worksheet.php`; `app/Policies/WorksheetPolicy.php`; `app/Http/Controllers/WorksheetController.php`; views `worksheets/{index,form,print}.blade.php`, `worksheets/pdf.blade.php`
- Test: `tests/Feature/WorksheetTest.php`

**Interfaces:**
- Consumes: `Question`, `Module`.
- Produces: `worksheets(id, user_id, title, show_key bool)`, pivot `worksheet_question(worksheet_id, question_id, position)`; rute resource `worksheets` (grup `role:teacher`), `GET /lembar-kerja/{worksheet}/cetak` (`worksheets.print`), `GET /lembar-kerja/{worksheet}/pdf` (`worksheets.pdf`); pemilih soal menerima filter `grade`, `subject_id`, `module_id`, `difficulty`.

- [ ] **Step 1:** Tes `WorksheetTest`: guru CRUD lembar kerja miliknya dengan soal terpilih dan urutan; filter soal per kelas/mapel/modul/kesulitan menyaring benar; guru lain → 403 untuk lihat/ubah/hapus/cetak (Review Focus 5); parent → 403; lembar kerja tanpa soal tidak bisa disimpan (validasi `min:1`) (Review Focus 5); halaman cetak: mcq tampil dengan pilihan A-D, true_false dengan "Benar/Salah", isian singkat dengan garis kosong, matching dua kolom bernomor dan berhuruf; kunci jawaban hanya muncul bila `show_key`; `worksheets.pdf` mengembalikan `application/pdf`.
- [ ] **Step 2:** Jalankan → gagal. Implementasi; urutan soal diatur dengan SortableJS dan disimpan sebagai `position`. Tampilan cetak memakai CSS `@media print`; PDF memakai dompdf dari view `worksheets/pdf`.
- [ ] **Step 3:** Tes hijau; cetak satu lembar kerja ke PDF dan periksa matching terbaca. Commit `feat: teacher worksheets`.

### Task 7: Isi demo, poles, dokumentasi

**Files:**
- Create: `database/seeders/DemoSeeder.php`, `README.md`
- Modify: `DatabaseSeeder.php`, view layout, halaman beranda
- Test: `tests/Feature/DemoSeedTest.php`

**Interfaces:** Consumes semua model; PDF dan isi soal berasal dari pemilik proyek (lihat spec, bagian Seed).

- [ ] **Step 1:** Minta pemilik proyek menaruh PDF modul di folder `storage/app/seed-pdfs/<kelas>/<mapel>/` (bila belum ada, hentikan langkah ini dan laporkan; sisanya tetap bisa jalan dengan PDF contoh).
- [ ] **Step 2:** Tes `DemoSeedTest`: setelah seeding ada 1 admin, 1 parent dengan 2 anak, 1 guru, 5 mapel, dan setiap mapel punya ≥10 soal yang mencakup keempat tipe; tidak ada modul IPAS di kelas 1-2.
- [ ] **Step 3:** Implementasi `DemoSeeder`: impor PDF dari `seed-pdfs`, tulis ±10 soal per mapel dari isi PDF tersebut (bahasa Indonesia, mencakup 4 tipe, dengan penjelasan).
- [ ] **Step 4:** Beranda dengan pilihan kelas 1-4, nav sesuai peran, gaya ramah anak tapi bersih; README berisi cara menjalankan (`php artisan migrate --seed`, `npm run build`, akun demo).
- [ ] **Step 5:** `./vendor/bin/pest` seluruhnya hijau; jalankan situs lokal dan telusuri satu alur lengkap per peran (tamu, parent, guru, admin). Commit `feat: demo data and polish`.
