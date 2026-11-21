<?php

/*
 | Demo content. Module titles per subject and grade; questions point at a module by grade and index (m).
 | Written from general SD (Kurikulum Merdeka) topics: check them against the real module PDFs.
 |
 | Question formats: see App\Models\Question.
 */

return [
    'modules' => [
        'matematika' => [
            1 => ['Bilangan sampai 20', 'Penjumlahan dan pengurangan sampai 20'],
            2 => ['Bilangan sampai 100', 'Perkalian dasar'],
            3 => ['Bilangan sampai 1.000', 'Pecahan sederhana'],
            4 => ['Bilangan sampai 10.000', 'Keliling dan luas bangun datar'],
        ],
        'bahasa-indonesia' => [
            1 => ['Mengenal huruf dan suku kata', 'Membaca kalimat sederhana'],
            2 => ['Membaca cerita pendek', 'Menulis kalimat'],
            3 => ['Kata benda, kata kerja, dan kata sifat', 'Menulis paragraf sederhana'],
            4 => ['Ide pokok paragraf', 'Menulis surat pribadi'],
        ],
        'bahasa-inggris' => [
            1 => ['Greetings and introductions', 'Colors and numbers 1–10'],
            2 => ['My family', 'Animals around me'],
            3 => ['Days of the week', 'Things in the classroom'],
            4 => ['My daily routine', 'Telling the time'],
        ],
        'ipas' => [
            3 => ['Bagian tubuh tumbuhan', 'Wujud zat dan perubahannya'],
            4 => ['Gaya di sekitar kita', 'Keragaman budaya Indonesia'],
        ],
        'pendidikan-pancasila' => [
            1 => ['Mengenal simbol Pancasila', 'Aturan di rumah'],
            2 => ['Hidup rukun dengan teman', 'Aturan di sekolah'],
            3 => ['Makna sila-sila Pancasila', 'Hak dan kewajiban di rumah'],
            4 => ['Pancasila dalam kehidupan sehari-hari', 'Keberagaman di lingkungan sekitar'],
        ],
    ],

    'questions' => [
        'matematika' => [
            ['grade' => 3, 'm' => 0, 'type' => 'mcq', 'body' => 'Angka 4 pada bilangan 742 menempati nilai tempat ...', 'options' => ['Ratusan', 'Puluhan', 'Satuan'], 'answer' => 1, 'explanation' => '742 terdiri atas 7 ratusan, 4 puluhan, dan 2 satuan.', 'difficulty' => 'easy'],
            ['grade' => 3, 'm' => 0, 'type' => 'mcq', 'body' => 'Bilangan 608 dibaca ...', 'options' => ['enam ratus delapan', 'enam ratus delapan puluh', 'enam puluh delapan'], 'answer' => 0, 'difficulty' => 'easy'],
            ['grade' => 3, 'm' => 0, 'type' => 'true_false', 'body' => 'Bilangan 356 lebih besar daripada 365.', 'answer' => false, 'explanation' => 'Ratusannya sama, tetapi puluhan 5 lebih kecil dari 6, jadi 356 < 365.', 'difficulty' => 'medium'],
            ['grade' => 3, 'm' => 0, 'type' => 'short_answer', 'body' => 'Tulis lambang bilangan dari: tiga ratus empat puluh tujuh.', 'answer' => ['347'], 'difficulty' => 'easy'],
            ['grade' => 3, 'm' => 0, 'type' => 'matching', 'body' => 'Cocokkan bilangan dengan cara membacanya.', 'answer' => [['left' => '250', 'right' => 'dua ratus lima puluh'], ['left' => '205', 'right' => 'dua ratus lima'], ['left' => '520', 'right' => 'lima ratus dua puluh']], 'difficulty' => 'medium'],
            ['grade' => 3, 'm' => 1, 'type' => 'mcq', 'body' => 'Sebuah kue dipotong menjadi 4 bagian sama besar. Satu potong kue adalah ... bagian.', 'options' => ['1/2', '1/3', '1/4'], 'answer' => 2, 'difficulty' => 'easy'],
            ['grade' => 3, 'm' => 1, 'type' => 'true_false', 'body' => 'Pecahan 1/2 lebih besar daripada 1/4.', 'answer' => true, 'explanation' => 'Setengah kue lebih banyak daripada seperempat kue.', 'difficulty' => 'medium'],
            ['grade' => 3, 'm' => 1, 'type' => 'short_answer', 'body' => 'Pembilang pada pecahan 3/5 adalah ...', 'answer' => ['3', 'tiga'], 'explanation' => 'Pembilang adalah angka di atas garis pecahan.', 'difficulty' => 'easy'],
            ['grade' => 2, 'm' => 1, 'type' => 'mcq', 'body' => '4 × 3 = ...', 'options' => ['7', '12', '34'], 'answer' => 1, 'explanation' => '4 × 3 artinya 3 + 3 + 3 + 3 = 12.', 'difficulty' => 'easy'],
            ['grade' => 1, 'm' => 1, 'type' => 'matching', 'body' => 'Cocokkan soal dengan hasilnya.', 'answer' => [['left' => '7 + 5', 'right' => '12'], ['left' => '9 + 4', 'right' => '13'], ['left' => '15 − 6', 'right' => '9']], 'difficulty' => 'easy'],
        ],
        'bahasa-indonesia' => [
            ['grade' => 3, 'm' => 0, 'type' => 'mcq', 'body' => 'Kata yang termasuk kata kerja adalah ...', 'options' => ['meja', 'berlari', 'cantik'], 'answer' => 1, 'difficulty' => 'easy'],
            ['grade' => 3, 'm' => 0, 'type' => 'mcq', 'body' => 'Kata sifat dalam kalimat "Bunga mawar itu harum" adalah ...', 'options' => ['bunga', 'mawar', 'harum'], 'answer' => 2, 'difficulty' => 'medium'],
            ['grade' => 3, 'm' => 0, 'type' => 'true_false', 'body' => 'Kata "buku" termasuk kata benda.', 'answer' => true, 'difficulty' => 'easy'],
            ['grade' => 3, 'm' => 0, 'type' => 'short_answer', 'body' => 'Lawan kata "tinggi" adalah ...', 'answer' => ['rendah', 'pendek'], 'difficulty' => 'easy'],
            ['grade' => 3, 'm' => 0, 'type' => 'matching', 'body' => 'Cocokkan kata dengan lawan katanya.', 'answer' => [['left' => 'besar', 'right' => 'kecil'], ['left' => 'panas', 'right' => 'dingin'], ['left' => 'siang', 'right' => 'malam']], 'difficulty' => 'easy'],
            ['grade' => 1, 'm' => 0, 'type' => 'mcq', 'body' => 'Kata "buku" dipenggal menjadi suku kata ...', 'options' => ['bu-ku', 'b-uku', 'buk-u'], 'answer' => 0, 'difficulty' => 'easy'],
            ['grade' => 1, 'm' => 1, 'type' => 'true_false', 'body' => 'Kalimat diawali dengan huruf kapital.', 'answer' => true, 'difficulty' => 'easy'],
            ['grade' => 2, 'm' => 1, 'type' => 'short_answer', 'body' => 'Lengkapi kalimat: Ibu pergi ke ... untuk membeli sayur.', 'answer' => ['pasar'], 'difficulty' => 'easy'],
            ['grade' => 4, 'm' => 0, 'type' => 'mcq', 'body' => 'Ide pokok paragraf biasanya terdapat pada ...', 'options' => ['kalimat utama', 'kalimat penjelas', 'judul bacaan'], 'answer' => 0, 'difficulty' => 'medium'],
            ['grade' => 4, 'm' => 1, 'type' => 'matching', 'body' => 'Cocokkan bagian surat dengan contohnya.', 'answer' => [['left' => 'Salam pembuka', 'right' => 'Halo Rina, apa kabar?'], ['left' => 'Isi surat', 'right' => 'Aku baru pulang dari rumah nenek.'], ['left' => 'Salam penutup', 'right' => 'Sampai jumpa lagi.']], 'difficulty' => 'medium'],
        ],
        'bahasa-inggris' => [
            ['grade' => 3, 'm' => 0, 'type' => 'mcq', 'body' => 'The day after Monday is ...', 'options' => ['Sunday', 'Tuesday', 'Friday'], 'answer' => 1, 'difficulty' => 'easy'],
            ['grade' => 3, 'm' => 1, 'type' => 'mcq', 'body' => '"Penghapus" in English is ...', 'options' => ['ruler', 'eraser', 'pencil'], 'answer' => 1, 'difficulty' => 'easy'],
            ['grade' => 3, 'm' => 0, 'type' => 'true_false', 'body' => 'There are seven days in a week.', 'answer' => true, 'difficulty' => 'easy'],
            ['grade' => 3, 'm' => 0, 'type' => 'short_answer', 'body' => '"Senin" in English is ...', 'answer' => ['Monday'], 'difficulty' => 'easy'],
            ['grade' => 3, 'm' => 1, 'type' => 'matching', 'body' => 'Match the words with their meanings.', 'answer' => [['left' => 'book', 'right' => 'buku'], ['left' => 'chair', 'right' => 'kursi'], ['left' => 'bag', 'right' => 'tas']], 'difficulty' => 'easy'],
            ['grade' => 1, 'm' => 0, 'type' => 'mcq', 'body' => 'What do you say to greet someone in the morning?', 'options' => ['Good night', 'Good morning', 'Goodbye'], 'answer' => 1, 'difficulty' => 'easy'],
            ['grade' => 1, 'm' => 1, 'type' => 'true_false', 'body' => 'On a sunny day, the sky is blue.', 'answer' => true, 'difficulty' => 'easy'],
            ['grade' => 2, 'm' => 1, 'type' => 'short_answer', 'body' => '"Kucing" in English is ...', 'answer' => ['cat'], 'difficulty' => 'easy'],
            ['grade' => 4, 'm' => 1, 'type' => 'mcq', 'body' => '"It is seven o\'clock." In Indonesian, it means ...', 'options' => ['Pukul tujuh', 'Pukul enam', 'Pukul sebelas'], 'answer' => 0, 'difficulty' => 'medium'],
            ['grade' => 2, 'm' => 0, 'type' => 'matching', 'body' => 'Match the family members.', 'answer' => [['left' => 'father', 'right' => 'ayah'], ['left' => 'mother', 'right' => 'ibu'], ['left' => 'brother', 'right' => 'saudara laki-laki']], 'difficulty' => 'easy'],
        ],
        'ipas' => [
            ['grade' => 3, 'm' => 0, 'type' => 'mcq', 'body' => 'Bagian tumbuhan yang menyerap air dari tanah adalah ...', 'options' => ['daun', 'akar', 'bunga'], 'answer' => 1, 'difficulty' => 'easy'],
            ['grade' => 3, 'm' => 0, 'type' => 'mcq', 'body' => 'Proses tumbuhan membuat makanannya sendiri disebut ...', 'options' => ['fotosintesis', 'pernapasan', 'penguapan'], 'answer' => 0, 'explanation' => 'Fotosintesis terjadi di daun dengan bantuan cahaya matahari.', 'difficulty' => 'medium'],
            ['grade' => 3, 'm' => 1, 'type' => 'true_false', 'body' => 'Es batu yang mencair berubah dari wujud padat menjadi cair.', 'answer' => true, 'difficulty' => 'easy'],
            ['grade' => 3, 'm' => 1, 'type' => 'short_answer', 'body' => 'Perubahan wujud air menjadi uap air disebut ...', 'answer' => ['menguap', 'penguapan'], 'difficulty' => 'medium'],
            ['grade' => 3, 'm' => 0, 'type' => 'matching', 'body' => 'Cocokkan bagian tumbuhan dengan fungsinya.', 'answer' => [['left' => 'Akar', 'right' => 'Menyerap air dari tanah'], ['left' => 'Daun', 'right' => 'Tempat membuat makanan'], ['left' => 'Batang', 'right' => 'Menyalurkan air ke daun']], 'difficulty' => 'medium'],
            ['grade' => 3, 'm' => 1, 'type' => 'mcq', 'body' => 'Contoh benda cair adalah ...', 'options' => ['batu', 'susu', 'kayu'], 'answer' => 1, 'difficulty' => 'easy'],
            ['grade' => 4, 'm' => 0, 'type' => 'mcq', 'body' => 'Mendorong meja adalah contoh gaya ...', 'options' => ['tarikan', 'dorongan', 'magnet'], 'answer' => 1, 'difficulty' => 'easy'],
            ['grade' => 4, 'm' => 0, 'type' => 'true_false', 'body' => 'Magnet dapat menarik benda yang terbuat dari kayu.', 'answer' => false, 'explanation' => 'Magnet hanya menarik benda dari logam tertentu, seperti besi.', 'difficulty' => 'medium'],
            ['grade' => 4, 'm' => 1, 'type' => 'short_answer', 'body' => 'Tari Kecak berasal dari provinsi ...', 'answer' => ['Bali'], 'difficulty' => 'easy'],
            ['grade' => 4, 'm' => 1, 'type' => 'matching', 'body' => 'Cocokkan rumah adat dengan daerah asalnya.', 'answer' => [['left' => 'Rumah Gadang', 'right' => 'Sumatera Barat'], ['left' => 'Joglo', 'right' => 'Jawa Tengah'], ['left' => 'Honai', 'right' => 'Papua']], 'difficulty' => 'medium'],
        ],
        'pendidikan-pancasila' => [
            ['grade' => 3, 'm' => 0, 'type' => 'mcq', 'body' => 'Bunyi sila pertama Pancasila adalah ...', 'options' => ['Ketuhanan Yang Maha Esa', 'Persatuan Indonesia', 'Kemanusiaan yang adil dan beradab'], 'answer' => 0, 'difficulty' => 'easy'],
            ['grade' => 1, 'm' => 0, 'type' => 'mcq', 'body' => 'Lambang sila ketiga Pancasila adalah ...', 'options' => ['bintang', 'pohon beringin', 'rantai'], 'answer' => 1, 'difficulty' => 'easy'],
            ['grade' => 3, 'm' => 0, 'type' => 'true_false', 'body' => 'Pancasila terdiri atas lima sila.', 'answer' => true, 'difficulty' => 'easy'],
            ['grade' => 1, 'm' => 0, 'type' => 'short_answer', 'body' => 'Lambang negara Indonesia adalah Garuda ...', 'answer' => ['Pancasila'], 'difficulty' => 'easy'],
            ['grade' => 3, 'm' => 0, 'type' => 'matching', 'body' => 'Cocokkan sila dengan lambangnya.', 'answer' => [['left' => 'Sila pertama', 'right' => 'Bintang'], ['left' => 'Sila kedua', 'right' => 'Rantai'], ['left' => 'Sila kelima', 'right' => 'Padi dan kapas']], 'difficulty' => 'medium'],
            ['grade' => 2, 'm' => 1, 'type' => 'mcq', 'body' => 'Contoh mematuhi aturan di sekolah adalah ...', 'options' => ['datang terlambat', 'membuang sampah pada tempatnya', 'mencoret-coret meja'], 'answer' => 1, 'difficulty' => 'easy'],
            ['grade' => 3, 'm' => 1, 'type' => 'true_false', 'body' => 'Belajar adalah salah satu kewajiban anak di rumah.', 'answer' => true, 'difficulty' => 'easy'],
            ['grade' => 4, 'm' => 0, 'type' => 'short_answer', 'body' => 'Musyawarah untuk mencapai mufakat sesuai dengan sila ke- ...', 'answer' => ['4', 'empat', 'keempat'], 'difficulty' => 'medium'],
            ['grade' => 2, 'm' => 0, 'type' => 'mcq', 'body' => 'Sikap yang baik saat teman yang berbeda agama sedang beribadah adalah ...', 'options' => ['mengganggunya', 'menghormatinya', 'mengejeknya'], 'answer' => 1, 'difficulty' => 'easy'],
            ['grade' => 4, 'm' => 1, 'type' => 'matching', 'body' => 'Cocokkan contoh sikap dengan silanya.', 'answer' => [['left' => 'Berdoa sebelum belajar', 'right' => 'Sila pertama'], ['left' => 'Menolong teman yang jatuh', 'right' => 'Sila kedua'], ['left' => 'Bangga memakai batik', 'right' => 'Sila ketiga']], 'difficulty' => 'medium'],
        ],
    ],
];
