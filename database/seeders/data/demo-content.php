<?php

/*
 | Demo content, written from general SD (Kurikulum Merdeka) topics: check it against the real module PDFs.
 |
 | modules:   subject slug => grade => module titles, in order
 | questions: subject slug => grade => module index (same order as modules) => exactly five questions
 |
 | The seeder matches a question by its module and body, so changing a body adds a new question
 | instead of editing the old one. Question formats: see App\Models\Question.
 */

return [
    'modules' => [
        'matematika' => [
            1 => ['Bilangan sampai 20', 'Penjumlahan dan pengurangan sampai 20'],
            2 => ['Bilangan sampai 100', 'Perkalian dasar'],
            3 => ['Bilangan sampai 1.000', 'Pecahan sederhana'],
            4 => ['Bilangan sampai 10.000', 'Keliling dan luas bangun datar'],
            5 => ['Pecahan, desimal, dan persen', 'Volume kubus dan balok'],
            6 => ['Bilangan bulat', 'Luas dan keliling lingkaran'],
        ],
        'bahasa-indonesia' => [
            1 => ['Mengenal huruf dan suku kata', 'Membaca kalimat sederhana'],
            2 => ['Membaca cerita pendek', 'Menulis kalimat'],
            3 => ['Kata benda, kata kerja, dan kata sifat', 'Menulis paragraf sederhana'],
            4 => ['Ide pokok paragraf', 'Menulis surat pribadi'],
            5 => ['Teks narasi dan unsur cerita', 'Kalimat efektif dan tanda baca'],
            6 => ['Teks laporan hasil pengamatan', 'Teks pidato persuasif'],
        ],
        'bahasa-inggris' => [
            1 => ['Greetings and introductions', 'Colors and numbers 1–10'],
            2 => ['My family', 'Animals around me'],
            3 => ['Days of the week', 'Things in the classroom'],
            4 => ['My daily routine', 'Telling the time'],
            5 => ['Describing people', 'Shopping and prices'],
            6 => ['Asking and giving directions', 'Past activities'],
        ],
        'ipas' => [
            3 => ['Bagian tubuh tumbuhan', 'Wujud zat dan perubahannya'],
            4 => ['Gaya di sekitar kita', 'Keragaman budaya Indonesia'],
            5 => ['Cahaya dan sifat-sifatnya', 'Ekosistem dan rantai makanan'],
            6 => ['Listrik dan rangkaian sederhana', 'Bumi dan tata surya'],
        ],
        'pendidikan-pancasila' => [
            1 => ['Mengenal simbol Pancasila', 'Aturan di rumah'],
            2 => ['Hidup rukun dengan teman', 'Aturan di sekolah'],
            3 => ['Makna sila-sila Pancasila', 'Hak dan kewajiban di rumah'],
            4 => ['Pancasila dalam kehidupan sehari-hari', 'Keberagaman di lingkungan sekitar'],
            5 => ['Sejarah kelahiran Pancasila', 'Hak dan kewajiban sebagai warga negara'],
            6 => ['Bhinneka Tunggal Ika di Indonesia', 'Musyawarah dan pengambilan keputusan'],
        ],
    ],

    'questions' => [
        'matematika' => [
            1 => [
                0 => [ // Bilangan sampai 20
                    ['type' => 'mcq', 'body' => 'Bilangan setelah 15 adalah ...', 'options' => ['14', '16', '17'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Bilangan yang paling besar adalah ...', 'options' => ['12', '19', '9'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => 'Bilangan 11 lebih kecil daripada 8.', 'answer' => false, 'explanation' => '11 lebih besar daripada 8.', 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Tulis lambang bilangan dari: tujuh belas.', 'answer' => ['17'], 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Cocokkan angka dengan namanya.', 'answer' => [['left' => '13', 'right' => 'tiga belas'], ['left' => '20', 'right' => 'dua puluh'], ['left' => '6', 'right' => 'enam']], 'difficulty' => 'easy'],
                ],
                1 => [ // Penjumlahan dan pengurangan sampai 20
                    ['type' => 'matching', 'body' => 'Cocokkan soal dengan hasilnya.', 'answer' => [['left' => '7 + 5', 'right' => '12'], ['left' => '9 + 4', 'right' => '13'], ['left' => '15 − 6', 'right' => '9']], 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => '8 + 6 = ...', 'options' => ['13', '14', '15'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => '17 − 9 = ...', 'options' => ['8', '9', '7'], 'answer' => 0, 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => 'Hasil 10 − 4 adalah 6.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Rina punya 5 kelereng, lalu diberi 7 kelereng lagi. Sekarang kelereng Rina ada ... butir.', 'answer' => ['12', 'dua belas'], 'explanation' => '5 + 7 = 12.', 'difficulty' => 'medium'],
                ],
            ],
            2 => [
                0 => [ // Bilangan sampai 100
                    ['type' => 'mcq', 'body' => 'Bilangan 74 terdiri atas ... puluhan dan 4 satuan.', 'options' => ['4', '7', '74'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Urutan bilangan dari yang terkecil adalah ...', 'options' => ['45, 54, 39', '39, 45, 54', '54, 45, 39'], 'answer' => 1, 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => 'Bilangan 90 dibaca sembilan puluh.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Bilangan sebelum 60 adalah ...', 'answer' => ['59'], 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Cocokkan bilangan dengan bentuk panjangnya.', 'answer' => [['left' => '36', 'right' => '30 + 6'], ['left' => '63', 'right' => '60 + 3'], ['left' => '81', 'right' => '80 + 1']], 'difficulty' => 'medium'],
                ],
                1 => [ // Perkalian dasar
                    ['type' => 'mcq', 'body' => '4 × 3 = ...', 'options' => ['7', '12', '34'], 'answer' => 1, 'explanation' => '4 × 3 artinya 3 + 3 + 3 + 3 = 12.', 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => '5 × 2 = ...', 'options' => ['7', '10', '25'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => '3 × 4 sama dengan 4 + 4 + 4.', 'answer' => true, 'explanation' => '3 × 4 artinya 4 dijumlahkan sebanyak 3 kali.', 'difficulty' => 'medium'],
                    ['type' => 'short_answer', 'body' => 'Ada 3 piring. Setiap piring berisi 5 kue. Jumlah semua kue ada ...', 'answer' => ['15', 'lima belas'], 'explanation' => '3 × 5 = 15.', 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Cocokkan perkalian dengan hasilnya.', 'answer' => [['left' => '2 × 6', 'right' => '12'], ['left' => '3 × 3', 'right' => '9'], ['left' => '5 × 4', 'right' => '20']], 'difficulty' => 'easy'],
                ],
            ],
            3 => [
                0 => [ // Bilangan sampai 1.000
                    ['type' => 'mcq', 'body' => 'Angka 4 pada bilangan 742 menempati nilai tempat ...', 'options' => ['Ratusan', 'Puluhan', 'Satuan'], 'answer' => 1, 'explanation' => '742 terdiri atas 7 ratusan, 4 puluhan, dan 2 satuan.', 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Bilangan 608 dibaca ...', 'options' => ['enam ratus delapan', 'enam ratus delapan puluh', 'enam puluh delapan'], 'answer' => 0, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => 'Bilangan 356 lebih besar daripada 365.', 'answer' => false, 'explanation' => 'Ratusannya sama, tetapi puluhan 5 lebih kecil dari 6, jadi 356 < 365.', 'difficulty' => 'medium'],
                    ['type' => 'short_answer', 'body' => 'Tulis lambang bilangan dari: tiga ratus empat puluh tujuh.', 'answer' => ['347'], 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Cocokkan bilangan dengan cara membacanya.', 'answer' => [['left' => '250', 'right' => 'dua ratus lima puluh'], ['left' => '205', 'right' => 'dua ratus lima'], ['left' => '520', 'right' => 'lima ratus dua puluh']], 'difficulty' => 'medium'],
                ],
                1 => [ // Pecahan sederhana
                    ['type' => 'mcq', 'body' => 'Sebuah kue dipotong menjadi 4 bagian sama besar. Satu potong kue adalah ... bagian.', 'options' => ['1/2', '1/3', '1/4'], 'answer' => 2, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => 'Pecahan 1/2 lebih besar daripada 1/4.', 'answer' => true, 'explanation' => 'Setengah kue lebih banyak daripada seperempat kue.', 'difficulty' => 'medium'],
                    ['type' => 'short_answer', 'body' => 'Pembilang pada pecahan 3/5 adalah ...', 'answer' => ['3', 'tiga'], 'explanation' => 'Pembilang adalah angka di atas garis pecahan.', 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Penyebut pada pecahan 2/7 adalah ...', 'options' => ['2', '7', '9'], 'answer' => 1, 'explanation' => 'Penyebut adalah angka di bawah garis pecahan.', 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Cocokkan pecahan dengan cara membacanya.', 'answer' => [['left' => '1/2', 'right' => 'satu per dua'], ['left' => '1/3', 'right' => 'satu per tiga'], ['left' => '3/4', 'right' => 'tiga per empat']], 'difficulty' => 'easy'],
                ],
            ],
            4 => [
                0 => [ // Bilangan sampai 10.000
                    ['type' => 'mcq', 'body' => 'Nilai tempat angka 6 pada bilangan 6.245 adalah ...', 'options' => ['ribuan', 'ratusan', 'puluhan'], 'answer' => 0, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Bilangan 3.050 dibaca ...', 'options' => ['tiga ribu lima ratus', 'tiga ribu lima puluh', 'tiga ratus lima puluh'], 'answer' => 1, 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => 'Bilangan 4.999 lebih besar daripada 5.001.', 'answer' => false, 'explanation' => '4.999 punya 4 ribuan, sedangkan 5.001 punya 5 ribuan.', 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Hasil pembulatan 2.480 ke ribuan terdekat adalah ...', 'answer' => ['2.000', '2000'], 'explanation' => 'Ratusannya 4 (kurang dari 5), jadi dibulatkan ke bawah.', 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Cocokkan bilangan dengan bentuk panjangnya.', 'answer' => [['left' => '7.302', 'right' => '7.000 + 300 + 2'], ['left' => '7.032', 'right' => '7.000 + 30 + 2'], ['left' => '7.320', 'right' => '7.000 + 300 + 20']], 'difficulty' => 'medium'],
                ],
                1 => [ // Keliling dan luas bangun datar
                    ['type' => 'mcq', 'body' => 'Keliling persegi dengan sisi 5 cm adalah ...', 'options' => ['10 cm', '20 cm', '25 cm'], 'answer' => 1, 'explanation' => 'Keliling persegi = 4 × sisi = 4 × 5 = 20 cm.', 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Luas persegi panjang dengan panjang 8 cm dan lebar 3 cm adalah ...', 'options' => ['11 cm²', '22 cm²', '24 cm²'], 'answer' => 2, 'explanation' => 'Luas = panjang × lebar = 8 × 3 = 24 cm².', 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => 'Persegi memiliki empat sisi yang sama panjang.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Luas persegi dengan sisi 6 cm adalah ... cm².', 'answer' => ['36'], 'explanation' => 'Luas persegi = sisi × sisi = 6 × 6 = 36 cm².', 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Cocokkan bangun datar dengan rumus kelilingnya.', 'answer' => [['left' => 'Persegi', 'right' => '4 × sisi'], ['left' => 'Persegi panjang', 'right' => '2 × (panjang + lebar)'], ['left' => 'Segitiga', 'right' => 'sisi + sisi + sisi']], 'difficulty' => 'medium'],
                ],
            ],
            5 => [
                0 => [ // Pecahan, desimal, dan persen
                    ['type' => 'mcq', 'body' => 'Pecahan 1/4 jika diubah ke bentuk desimal menjadi ...', 'options' => ['0,25', '0,4', '0,14'], 'answer' => 0, 'explanation' => '1/4 = 25/100 = 0,25.', 'difficulty' => 'medium'],
                    ['type' => 'mcq', 'body' => '1/2 + 1/4 = ...', 'options' => ['2/6', '3/4', '1/8'], 'answer' => 1, 'explanation' => '1/2 = 2/4, jadi 2/4 + 1/4 = 3/4.', 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => '50% sama dengan 1/2.', 'answer' => true, 'explanation' => '50% = 50/100 = 1/2.', 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Bentuk persen dari 3/4 adalah ...%.', 'answer' => ['75', '75%'], 'explanation' => '3/4 = 75/100 = 75%.', 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Cocokkan pecahan dengan bentuk persennya.', 'answer' => [['left' => '1/2', 'right' => '50%'], ['left' => '1/4', 'right' => '25%'], ['left' => '1/5', 'right' => '20%']], 'difficulty' => 'medium'],
                ],
                1 => [ // Volume kubus dan balok
                    ['type' => 'mcq', 'body' => 'Volume kubus dengan rusuk 3 cm adalah ...', 'options' => ['9 cm³', '18 cm³', '27 cm³'], 'answer' => 2, 'explanation' => 'Volume kubus = rusuk × rusuk × rusuk = 3 × 3 × 3 = 27 cm³.', 'difficulty' => 'medium'],
                    ['type' => 'mcq', 'body' => 'Banyak sisi pada kubus adalah ...', 'options' => ['4', '6', '8'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => 'Rumus volume balok adalah panjang × lebar × tinggi.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Sebuah balok berukuran panjang 5 cm, lebar 4 cm, dan tinggi 2 cm. Volumenya ... cm³.', 'answer' => ['40'], 'explanation' => '5 × 4 × 2 = 40 cm³.', 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Cocokkan bagian kubus dengan banyaknya.', 'answer' => [['left' => 'Sisi', 'right' => '6'], ['left' => 'Rusuk', 'right' => '12'], ['left' => 'Titik sudut', 'right' => '8']], 'difficulty' => 'medium'],
                ],
            ],
            6 => [
                0 => [ // Bilangan bulat
                    ['type' => 'mcq', 'body' => 'Bilangan bulat yang lebih kecil dari −2 adalah ...', 'options' => ['−1', '0', '−5'], 'answer' => 2, 'explanation' => 'Pada garis bilangan, −5 terletak di sebelah kiri −2.', 'difficulty' => 'medium'],
                    ['type' => 'mcq', 'body' => '−3 + 7 = ...', 'options' => ['4', '−4', '10'], 'answer' => 0, 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => 'Suhu −5 °C lebih dingin daripada suhu 2 °C.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => '8 − 12 = ...', 'answer' => ['−4', '-4'], 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Cocokkan kejadian dengan bilangan bulatnya.', 'answer' => [['left' => 'Naik 3 lantai', 'right' => '3'], ['left' => 'Turun 4 anak tangga', 'right' => '−4'], ['left' => 'Suhu 2 derajat di bawah nol', 'right' => '−2']], 'difficulty' => 'medium'],
                ],
                1 => [ // Luas dan keliling lingkaran
                    ['type' => 'mcq', 'body' => 'Jarak dari titik pusat ke tepi lingkaran disebut ...', 'options' => ['diameter', 'jari-jari', 'busur'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Jika jari-jari lingkaran 7 cm, diameternya adalah ...', 'options' => ['14 cm', '3,5 cm', '49 cm'], 'answer' => 0, 'explanation' => 'Diameter = 2 × jari-jari = 2 × 7 = 14 cm.', 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => 'Nilai π (pi) sering dibulatkan menjadi 22/7 atau 3,14.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Luas lingkaran dengan jari-jari 7 cm (π = 22/7) adalah ... cm².', 'answer' => ['154'], 'explanation' => 'Luas = π × r × r = 22/7 × 7 × 7 = 154 cm².', 'difficulty' => 'hard'],
                    ['type' => 'matching', 'body' => 'Cocokkan istilah lingkaran dengan artinya.', 'answer' => [['left' => 'Diameter', 'right' => 'Garis tengah lingkaran'], ['left' => 'Jari-jari', 'right' => 'Setengah dari diameter'], ['left' => 'Keliling', 'right' => 'Panjang garis tepi lingkaran']], 'difficulty' => 'medium'],
                ],
            ],
        ],

        'bahasa-indonesia' => [
            1 => [
                0 => [ // Mengenal huruf dan suku kata
                    ['type' => 'mcq', 'body' => 'Kata "buku" dipenggal menjadi suku kata ...', 'options' => ['bu-ku', 'b-uku', 'buk-u'], 'answer' => 0, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Huruf vokal adalah ...', 'options' => ['a', 'b', 'k'], 'answer' => 0, 'explanation' => 'Huruf vokal: a, i, u, e, o.', 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => 'Kata "sapu" terdiri atas dua suku kata.', 'answer' => true, 'explanation' => 'sa-pu.', 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Gabungkan suku kata: bo + la = ...', 'answer' => ['bola'], 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Gabungkan suku kata menjadi kata.', 'answer' => [['left' => 'ma + ta', 'right' => 'mata'], ['left' => 'ka + ki', 'right' => 'kaki'], ['left' => 'ro + ti', 'right' => 'roti']], 'difficulty' => 'easy'],
                ],
                1 => [ // Membaca kalimat sederhana
                    ['type' => 'true_false', 'body' => 'Kalimat diawali dengan huruf kapital.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Tanda baca di akhir kalimat berita adalah ...', 'options' => ['titik (.)', 'tanda tanya (?)', 'koma (,)'], 'answer' => 0, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Bacalah: "Adi minum susu." Siapa yang minum susu?', 'options' => ['Ibu', 'Adi', 'Susu'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Lengkapi kalimat: Saya ... nasi.', 'answer' => ['makan'], 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Cocokkan awal kalimat dengan akhirnya.', 'answer' => [['left' => 'Ayah membaca', 'right' => 'koran'], ['left' => 'Kakak menyiram', 'right' => 'bunga'], ['left' => 'Adik bermain', 'right' => 'bola']], 'difficulty' => 'easy'],
                ],
            ],
            2 => [
                0 => [ // Membaca cerita pendek
                    ['type' => 'mcq', 'body' => 'Orang atau hewan yang ada di dalam cerita disebut ...', 'options' => ['tokoh', 'judul', 'tempat'], 'answer' => 0, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Bacalah: "Pagi itu Dodi berangkat ke sekolah naik sepeda." Kapan Dodi berangkat ke sekolah?', 'options' => ['sore hari', 'pagi hari', 'malam hari'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => 'Judul cerita biasanya ditulis di bagian paling atas.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Bacalah: "Kucing Lala bernama Mimi. Mimi suka minum susu." Nama kucing Lala adalah ...', 'answer' => ['Mimi'], 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Cocokkan maksud pertanyaan dengan kata tanyanya.', 'answer' => [['left' => 'Menanyakan orang', 'right' => 'Siapa'], ['left' => 'Menanyakan tempat', 'right' => 'Di mana'], ['left' => 'Menanyakan waktu', 'right' => 'Kapan']], 'difficulty' => 'medium'],
                ],
                1 => [ // Menulis kalimat
                    ['type' => 'short_answer', 'body' => 'Lengkapi kalimat: Ibu pergi ke ... untuk membeli sayur.', 'answer' => ['pasar'], 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Penulisan kalimat yang benar adalah ...', 'options' => ['saya suka membaca.', 'Saya suka membaca.', 'Saya suka membaca'], 'answer' => 1, 'explanation' => 'Kalimat diawali huruf kapital dan diakhiri tanda titik.', 'difficulty' => 'medium'],
                    ['type' => 'mcq', 'body' => 'Susunan kata yang tepat adalah ...', 'options' => ['Bermain adik di taman.', 'Adik bermain di taman.', 'Di adik taman bermain.'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => 'Nama orang ditulis dengan huruf kapital di awal, misalnya "Rudi".', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Cocokkan kalimat dengan tanda baca akhirnya.', 'answer' => [['left' => 'Siapa namamu', 'right' => '?'], ['left' => 'Aku pergi ke sekolah', 'right' => '.'], ['left' => 'Wah, indah sekali', 'right' => '!']], 'difficulty' => 'medium'],
                ],
            ],
            3 => [
                0 => [ // Kata benda, kata kerja, dan kata sifat
                    ['type' => 'mcq', 'body' => 'Kata yang termasuk kata kerja adalah ...', 'options' => ['meja', 'berlari', 'cantik'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Kata sifat dalam kalimat "Bunga mawar itu harum" adalah ...', 'options' => ['bunga', 'mawar', 'harum'], 'answer' => 2, 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => 'Kata "buku" termasuk kata benda.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Lawan kata "tinggi" adalah ...', 'answer' => ['rendah', 'pendek'], 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Cocokkan kata dengan lawan katanya.', 'answer' => [['left' => 'besar', 'right' => 'kecil'], ['left' => 'panas', 'right' => 'dingin'], ['left' => 'siang', 'right' => 'malam']], 'difficulty' => 'easy'],
                ],
                1 => [ // Menulis paragraf sederhana
                    ['type' => 'mcq', 'body' => 'Paragraf terdiri atas beberapa ...', 'options' => ['huruf', 'kalimat', 'judul'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Kalimat yang berisi gagasan utama paragraf disebut kalimat ...', 'options' => ['utama', 'penjelas', 'tanya'], 'answer' => 0, 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => 'Awal paragraf biasanya ditulis agak menjorok ke dalam.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Kalimat yang menjelaskan kalimat utama disebut kalimat ...', 'answer' => ['penjelas'], 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Cocokkan kata hubung dengan kegunaannya.', 'answer' => [['left' => 'dan', 'right' => 'Menggabungkan'], ['left' => 'tetapi', 'right' => 'Mempertentangkan'], ['left' => 'karena', 'right' => 'Menyatakan sebab']], 'difficulty' => 'medium'],
                ],
            ],
            4 => [
                0 => [ // Ide pokok paragraf
                    ['type' => 'mcq', 'body' => 'Ide pokok paragraf biasanya terdapat pada ...', 'options' => ['kalimat utama', 'kalimat penjelas', 'judul bacaan'], 'answer' => 0, 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => 'Paragraf yang baik hanya memiliki satu ide pokok.', 'answer' => true, 'difficulty' => 'medium'],
                    ['type' => 'mcq', 'body' => 'Paragraf yang kalimat utamanya terletak di awal disebut paragraf ...', 'options' => ['deduktif', 'induktif', 'campuran'], 'answer' => 0, 'difficulty' => 'hard'],
                    ['type' => 'short_answer', 'body' => 'Bacalah: "Kucing adalah hewan peliharaan yang lucu. Bulunya lembut. Matanya bulat." Paragraf itu membicarakan tentang ...', 'answer' => ['kucing'], 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Cocokkan letak kalimat utama dengan jenis paragrafnya.', 'answer' => [['left' => 'Di awal paragraf', 'right' => 'Deduktif'], ['left' => 'Di akhir paragraf', 'right' => 'Induktif'], ['left' => 'Di awal dan akhir paragraf', 'right' => 'Campuran']], 'difficulty' => 'hard'],
                ],
                1 => [ // Menulis surat pribadi
                    ['type' => 'matching', 'body' => 'Cocokkan bagian surat dengan contohnya.', 'answer' => [['left' => 'Salam pembuka', 'right' => 'Halo Rina, apa kabar?'], ['left' => 'Isi surat', 'right' => 'Aku baru pulang dari rumah nenek.'], ['left' => 'Salam penutup', 'right' => 'Sampai jumpa lagi.']], 'difficulty' => 'medium'],
                    ['type' => 'mcq', 'body' => 'Surat pribadi ditujukan kepada ...', 'options' => ['kantor pemerintah', 'teman atau keluarga', 'perusahaan'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Salam pembuka yang tepat untuk surat kepada sahabat adalah ...', 'options' => ['Hormat kami,', 'Hai Dina, apa kabarmu?', 'Demikian surat ini kami buat.'], 'answer' => 1, 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => 'Bahasa dalam surat pribadi boleh lebih santai daripada surat resmi.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Surat yang ditulis untuk teman, sahabat, atau keluarga disebut surat ...', 'answer' => ['pribadi'], 'difficulty' => 'easy'],
                ],
            ],
            5 => [
                0 => [ // Teks narasi dan unsur cerita
                    ['type' => 'mcq', 'body' => 'Tempat, waktu, dan suasana terjadinya cerita disebut ...', 'options' => ['tokoh', 'latar', 'amanat'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Pesan yang ingin disampaikan pengarang kepada pembaca disebut ...', 'options' => ['alur', 'amanat', 'tema'], 'answer' => 1, 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => 'Alur adalah rangkaian peristiwa dalam cerita.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Gagasan pokok yang menjadi dasar sebuah cerita disebut ...', 'answer' => ['tema'], 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Cocokkan unsur cerita dengan contohnya.', 'answer' => [['left' => 'Tokoh', 'right' => 'Kancil yang cerdik'], ['left' => 'Latar', 'right' => 'Di tepi sungai pada siang hari'], ['left' => 'Amanat', 'right' => 'Jangan mudah tertipu']], 'difficulty' => 'medium'],
                ],
                1 => [ // Kalimat efektif dan tanda baca
                    ['type' => 'mcq', 'body' => 'Kalimat yang efektif adalah ...', 'options' => ['Para siswa-siswa berbaris di lapangan.', 'Para siswa berbaris di lapangan.', 'Siswa-siswa para berbaris di lapangan.'], 'answer' => 1, 'explanation' => 'Kata "para" sudah menunjukkan jumlah banyak, jadi kata "siswa" tidak perlu diulang.', 'difficulty' => 'medium'],
                    ['type' => 'mcq', 'body' => 'Tanda baca untuk memisahkan unsur dalam perincian, seperti "buku, pensil, dan penghapus", adalah ...', 'options' => ['titik', 'koma', 'tanda seru'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => 'Tanda tanya (?) dipakai di akhir kalimat perintah.', 'answer' => false, 'explanation' => 'Tanda tanya dipakai di akhir kalimat tanya. Kalimat perintah diakhiri tanda seru atau titik.', 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Tanda baca sebelum rincian, seperti pada "Ibu membeli: telur, gula, dan tepung", disebut tanda ...', 'answer' => ['titik dua', ':'], 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Cocokkan tanda baca dengan namanya.', 'answer' => [['left' => ',', 'right' => 'koma'], ['left' => '!', 'right' => 'tanda seru'], ['left' => '?', 'right' => 'tanda tanya']], 'difficulty' => 'easy'],
                ],
            ],
            6 => [
                0 => [ // Teks laporan hasil pengamatan
                    ['type' => 'mcq', 'body' => 'Teks laporan hasil pengamatan berisi ...', 'options' => ['khayalan penulis', 'fakta dari hasil mengamati', 'pendapat pribadi saja'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Bagian awal teks laporan yang berisi gambaran umum objek disebut ...', 'options' => ['pernyataan umum', 'penutup', 'amanat'], 'answer' => 0, 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => 'Teks laporan hasil pengamatan harus ditulis berdasarkan fakta.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Kegiatan melihat dan mencatat sesuatu secara cermat disebut ...', 'answer' => ['pengamatan', 'mengamati', 'observasi'], 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Cocokkan bagian teks laporan dengan isinya.', 'answer' => [['left' => 'Pernyataan umum', 'right' => 'Gambaran umum objek'], ['left' => 'Deskripsi bagian', 'right' => 'Rincian ciri-ciri objek'], ['left' => 'Penutup', 'right' => 'Simpulan laporan']], 'difficulty' => 'medium'],
                ],
                1 => [ // Teks pidato persuasif
                    ['type' => 'mcq', 'body' => 'Pidato persuasif bertujuan untuk ...', 'options' => ['menghibur pendengar', 'mengajak pendengar', 'menceritakan pengalaman'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Kalimat ajakan yang tepat dalam pidato adalah ...', 'options' => ['Saya sudah makan.', 'Mari kita jaga kebersihan sekolah!', 'Sekolah kami luas.'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => 'Pidato biasanya dibuka dengan salam pembuka.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Orang yang menyampaikan pidato disebut ...', 'answer' => ['pembicara', 'orator', 'penyaji'], 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Cocokkan bagian pidato dengan contohnya.', 'answer' => [['left' => 'Pembukaan', 'right' => 'Selamat pagi, Bapak dan Ibu guru.'], ['left' => 'Isi', 'right' => 'Sampah plastik sulit terurai.'], ['left' => 'Penutup', 'right' => 'Sekian dan terima kasih.']], 'difficulty' => 'medium'],
                ],
            ],
        ],

        'bahasa-inggris' => [
            1 => [
                0 => [ // Greetings and introductions
                    ['type' => 'mcq', 'body' => 'What do you say to greet someone in the morning?', 'options' => ['Good night', 'Good morning', 'Goodbye'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => '"Siapa namamu?" in English is ...', 'options' => ['How are you?', 'What is your name?', 'Where are you?'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => '"Goodbye" is said when we meet someone.', 'answer' => false, 'explanation' => '"Goodbye" diucapkan saat berpisah.', 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Complete: "My ... is Rani."', 'answer' => ['name'], 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Match the greetings with their meanings.', 'answer' => [['left' => 'Good morning', 'right' => 'Selamat pagi'], ['left' => 'Good night', 'right' => 'Selamat tidur'], ['left' => 'Thank you', 'right' => 'Terima kasih']], 'difficulty' => 'easy'],
                ],
                1 => [ // Colors and numbers 1–10
                    ['type' => 'true_false', 'body' => 'On a sunny day, the sky is blue.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => '"Merah" in English is ...', 'options' => ['blue', 'red', 'green'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Three + two = ...', 'options' => ['four', 'five', 'six'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'The number 8 in English is ...', 'answer' => ['eight'], 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Match the numbers with the words.', 'answer' => [['left' => '1', 'right' => 'one'], ['left' => '4', 'right' => 'four'], ['left' => '9', 'right' => 'nine']], 'difficulty' => 'easy'],
                ],
            ],
            2 => [
                0 => [ // My family
                    ['type' => 'matching', 'body' => 'Match the family members.', 'answer' => [['left' => 'father', 'right' => 'ayah'], ['left' => 'mother', 'right' => 'ibu'], ['left' => 'brother', 'right' => 'saudara laki-laki']], 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'My father\'s mother is my ...', 'options' => ['aunt', 'grandmother', 'sister'], 'answer' => 1, 'difficulty' => 'medium'],
                    ['type' => 'mcq', 'body' => 'Rudi is my mother\'s brother. Rudi is my ...', 'options' => ['uncle', 'cousin', 'grandfather'], 'answer' => 0, 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => '"Sister" means saudara perempuan.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => '"Ibu" in English is ...', 'answer' => ['mother', 'mom', 'mum'], 'difficulty' => 'easy'],
                ],
                1 => [ // Animals around me
                    ['type' => 'short_answer', 'body' => '"Kucing" in English is ...', 'answer' => ['cat'], 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Which animal can fly?', 'options' => ['fish', 'bird', 'cow'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => '"Anjing" in English is ...', 'options' => ['dog', 'duck', 'goat'], 'answer' => 0, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => 'A fish lives in the water.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Match the animals with their sounds.', 'answer' => [['left' => 'cat', 'right' => 'meow'], ['left' => 'dog', 'right' => 'woof'], ['left' => 'cow', 'right' => 'moo']], 'difficulty' => 'easy'],
                ],
            ],
            3 => [
                0 => [ // Days of the week
                    ['type' => 'mcq', 'body' => 'The day after Monday is ...', 'options' => ['Sunday', 'Tuesday', 'Friday'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => 'There are seven days in a week.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => '"Senin" in English is ...', 'answer' => ['Monday'], 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'The day before Saturday is ...', 'options' => ['Friday', 'Sunday', 'Thursday'], 'answer' => 0, 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Match the days with their meanings.', 'answer' => [['left' => 'Wednesday', 'right' => 'Rabu'], ['left' => 'Friday', 'right' => 'Jumat'], ['left' => 'Sunday', 'right' => 'Minggu']], 'difficulty' => 'easy'],
                ],
                1 => [ // Things in the classroom
                    ['type' => 'mcq', 'body' => '"Penghapus" in English is ...', 'options' => ['ruler', 'eraser', 'pencil'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Match the words with their meanings.', 'answer' => [['left' => 'book', 'right' => 'buku'], ['left' => 'chair', 'right' => 'kursi'], ['left' => 'bag', 'right' => 'tas']], 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'We sit on a ...', 'options' => ['chair', 'book', 'pen'], 'answer' => 0, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => 'We use a ruler to draw a straight line.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => '"Papan tulis" in English is ...', 'answer' => ['whiteboard', 'blackboard', 'board'], 'difficulty' => 'medium'],
                ],
            ],
            4 => [
                0 => [ // My daily routine
                    ['type' => 'mcq', 'body' => 'I ... my teeth every morning.', 'options' => ['brush', 'eat', 'sleep'], 'answer' => 0, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => '"Mandi" in English is ...', 'options' => ['take a bath', 'go to school', 'have lunch'], 'answer' => 0, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => '"Have breakfast" means sarapan.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Complete: I go to ... at seven o\'clock to study.', 'answer' => ['school'], 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Match the activities with their meanings.', 'answer' => [['left' => 'wake up', 'right' => 'bangun tidur'], ['left' => 'go to bed', 'right' => 'pergi tidur'], ['left' => 'do homework', 'right' => 'mengerjakan PR']], 'difficulty' => 'medium'],
                ],
                1 => [ // Telling the time
                    ['type' => 'mcq', 'body' => '"It is seven o\'clock." In Indonesian, it means ...', 'options' => ['Pukul tujuh', 'Pukul enam', 'Pukul sebelas'], 'answer' => 0, 'difficulty' => 'medium'],
                    ['type' => 'mcq', 'body' => '"Pukul setengah sembilan" in English is ...', 'options' => ['half past eight', 'half past nine', 'eight o\'clock'], 'answer' => 0, 'explanation' => 'Setengah sembilan = 08.30 = half past eight.', 'difficulty' => 'hard'],
                    ['type' => 'true_false', 'body' => 'There are 60 minutes in one hour.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => '"Pukul sebelas" in English is "... o\'clock".', 'answer' => ['eleven'], 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Match the times.', 'answer' => [['left' => '07.00', 'right' => 'seven o\'clock'], ['left' => '03.30', 'right' => 'half past three'], ['left' => '12.00', 'right' => 'twelve o\'clock']], 'difficulty' => 'medium'],
                ],
            ],
            5 => [
                0 => [ // Describing people
                    ['type' => 'mcq', 'body' => 'The opposite of "tall" is ...', 'options' => ['short', 'big', 'long'], 'answer' => 0, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Rina has long black ...', 'options' => ['eyes', 'hair', 'nose'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => '"Thin" means kurus.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => '"Cantik" in English is ...', 'answer' => ['beautiful', 'pretty'], 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Match the words with their meanings.', 'answer' => [['left' => 'curly', 'right' => 'keriting'], ['left' => 'straight', 'right' => 'lurus'], ['left' => 'fat', 'right' => 'gemuk']], 'difficulty' => 'medium'],
                ],
                1 => [ // Shopping and prices
                    ['type' => 'mcq', 'body' => '"How much is this book?" asks about the ...', 'options' => ['color', 'price', 'size'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'A pencil costs Rp2.000 and an eraser costs Rp3.000. The total is ...', 'options' => ['Rp4.000', 'Rp5.000', 'Rp6.000'], 'answer' => 1, 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => 'We can buy vegetables at the market.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => '"Toko" in English is ...', 'answer' => ['shop', 'store'], 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Match the questions with the answers.', 'answer' => [['left' => 'How much is it?', 'right' => 'It is ten thousand rupiah.'], ['left' => 'Can I help you?', 'right' => 'Yes, I want to buy a bag.'], ['left' => 'Here is your change.', 'right' => 'Thank you.']], 'difficulty' => 'medium'],
                ],
            ],
            6 => [
                0 => [ // Asking and giving directions
                    ['type' => 'mcq', 'body' => '"Belok kiri" in English is ...', 'options' => ['turn right', 'turn left', 'go straight'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => '"Where is the library?" asks about a ...', 'options' => ['time', 'place', 'price'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => '"Go straight" means jalan lurus.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => '"Di sebelah bank" in English is "next ... the bank".', 'answer' => ['to'], 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Match the directions with their meanings.', 'answer' => [['left' => 'turn right', 'right' => 'belok kanan'], ['left' => 'between', 'right' => 'di antara'], ['left' => 'opposite', 'right' => 'di seberang']], 'difficulty' => 'medium'],
                ],
                1 => [ // Past activities
                    ['type' => 'mcq', 'body' => 'Yesterday I ... football with my friends.', 'options' => ['play', 'played', 'playing'], 'answer' => 1, 'difficulty' => 'medium'],
                    ['type' => 'mcq', 'body' => 'The past form of "go" is ...', 'options' => ['goed', 'went', 'gone'], 'answer' => 1, 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => '"Last night" means tadi malam.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Complete: I ... (visit) my grandmother last Sunday.', 'answer' => ['visited'], 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Match the verbs with their past forms.', 'answer' => [['left' => 'eat', 'right' => 'ate'], ['left' => 'swim', 'right' => 'swam'], ['left' => 'buy', 'right' => 'bought']], 'difficulty' => 'hard'],
                ],
            ],
        ],

        'ipas' => [
            3 => [
                0 => [ // Bagian tubuh tumbuhan
                    ['type' => 'mcq', 'body' => 'Bagian tumbuhan yang menyerap air dari tanah adalah ...', 'options' => ['daun', 'akar', 'bunga'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Proses tumbuhan membuat makanannya sendiri disebut ...', 'options' => ['fotosintesis', 'pernapasan', 'penguapan'], 'answer' => 0, 'explanation' => 'Fotosintesis terjadi di daun dengan bantuan cahaya matahari.', 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Cocokkan bagian tumbuhan dengan fungsinya.', 'answer' => [['left' => 'Akar', 'right' => 'Menyerap air dari tanah'], ['left' => 'Daun', 'right' => 'Tempat membuat makanan'], ['left' => 'Batang', 'right' => 'Menyalurkan air ke daun']], 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => 'Bunga adalah bagian tumbuhan yang dapat berkembang menjadi buah.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Bagian tumbuhan yang biasanya berwarna hijau dan menjadi tempat fotosintesis adalah ...', 'answer' => ['daun'], 'difficulty' => 'easy'],
                ],
                1 => [ // Wujud zat dan perubahannya
                    ['type' => 'true_false', 'body' => 'Es batu yang mencair berubah dari wujud padat menjadi cair.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Perubahan wujud air menjadi uap air disebut ...', 'answer' => ['menguap', 'penguapan'], 'difficulty' => 'medium'],
                    ['type' => 'mcq', 'body' => 'Contoh benda cair adalah ...', 'options' => ['batu', 'susu', 'kayu'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Benda yang bentuknya tetap walaupun dipindah ke wadah lain adalah benda ...', 'options' => ['padat', 'cair', 'gas'], 'answer' => 0, 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Cocokkan peristiwa dengan perubahan wujudnya.', 'answer' => [['left' => 'Air dimasukkan ke freezer menjadi es', 'right' => 'Membeku'], ['left' => 'Lilin dipanaskan', 'right' => 'Mencair'], ['left' => 'Kapur barus lama-lama mengecil', 'right' => 'Menyublim']], 'difficulty' => 'medium'],
                ],
            ],
            4 => [
                0 => [ // Gaya di sekitar kita
                    ['type' => 'mcq', 'body' => 'Mendorong meja adalah contoh gaya ...', 'options' => ['tarikan', 'dorongan', 'magnet'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => 'Magnet dapat menarik benda yang terbuat dari kayu.', 'answer' => false, 'explanation' => 'Magnet hanya menarik benda dari logam tertentu, seperti besi.', 'difficulty' => 'medium'],
                    ['type' => 'mcq', 'body' => 'Gaya yang terjadi saat ban sepeda bergesekan dengan jalan disebut gaya ...', 'options' => ['gesek', 'magnet', 'pegas'], 'answer' => 0, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Gaya yang membuat benda jatuh ke bawah disebut gaya ...', 'answer' => ['gravitasi', 'gravitasi bumi', 'tarik bumi'], 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Cocokkan kegiatan dengan jenis gayanya.', 'answer' => [['left' => 'Menarik tali timba', 'right' => 'Tarikan'], ['left' => 'Menendang bola', 'right' => 'Dorongan'], ['left' => 'Buah jatuh dari pohon', 'right' => 'Gravitasi']], 'difficulty' => 'medium'],
                ],
                1 => [ // Keragaman budaya Indonesia
                    ['type' => 'short_answer', 'body' => 'Tari Kecak berasal dari provinsi ...', 'answer' => ['Bali'], 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Cocokkan rumah adat dengan daerah asalnya.', 'answer' => [['left' => 'Rumah Gadang', 'right' => 'Sumatera Barat'], ['left' => 'Joglo', 'right' => 'Jawa Tengah'], ['left' => 'Honai', 'right' => 'Papua']], 'difficulty' => 'medium'],
                    ['type' => 'mcq', 'body' => 'Angklung adalah alat musik tradisional dari ...', 'options' => ['Jawa Barat', 'Papua', 'Sumatera Utara'], 'answer' => 0, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Sikap yang tepat terhadap budaya daerah lain adalah ...', 'options' => ['menghargainya', 'mengejeknya', 'melarangnya'], 'answer' => 0, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => 'Indonesia hanya memiliki satu bahasa daerah.', 'answer' => false, 'explanation' => 'Indonesia memiliki ratusan bahasa daerah.', 'difficulty' => 'easy'],
                ],
            ],
            5 => [
                0 => [ // Cahaya dan sifat-sifatnya
                    ['type' => 'mcq', 'body' => 'Benda yang dapat memancarkan cahaya sendiri adalah ...', 'options' => ['bulan', 'matahari', 'cermin'], 'answer' => 1, 'explanation' => 'Bulan dan cermin hanya memantulkan cahaya.', 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Pembelokan cahaya saat melewati air disebut ...', 'options' => ['pemantulan', 'pembiasan', 'penyerapan'], 'answer' => 1, 'explanation' => 'Itulah sebabnya pensil di dalam gelas berisi air terlihat patah.', 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => 'Cahaya merambat lurus.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Kita dapat melihat bayangan diri di cermin karena cahaya dapat ...', 'answer' => ['dipantulkan', 'memantul'], 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Cocokkan peristiwa dengan sifat cahayanya.', 'answer' => [['left' => 'Pelangi setelah hujan', 'right' => 'Dapat diuraikan'], ['left' => 'Pensil terlihat patah di dalam air', 'right' => 'Dapat dibiaskan'], ['left' => 'Bayangan di cermin', 'right' => 'Dapat dipantulkan']], 'difficulty' => 'medium'],
                ],
                1 => [ // Ekosistem dan rantai makanan
                    ['type' => 'mcq', 'body' => 'Makhluk hidup yang dapat membuat makanannya sendiri disebut ...', 'options' => ['produsen', 'konsumen', 'pengurai'], 'answer' => 0, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Contoh pengurai adalah ...', 'options' => ['jamur', 'harimau', 'padi'], 'answer' => 0, 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => 'Dalam rantai makanan padi → tikus → ular, tikus adalah konsumen pertama.', 'answer' => true, 'difficulty' => 'medium'],
                    ['type' => 'short_answer', 'body' => 'Hewan yang hanya memakan tumbuhan disebut ...', 'answer' => ['herbivora'], 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Cocokkan hewan dengan jenis makanannya.', 'answer' => [['left' => 'Kambing', 'right' => 'Herbivora'], ['left' => 'Harimau', 'right' => 'Karnivora'], ['left' => 'Ayam', 'right' => 'Omnivora']], 'difficulty' => 'medium'],
                ],
            ],
            6 => [
                0 => [ // Listrik dan rangkaian sederhana
                    ['type' => 'mcq', 'body' => 'Benda yang dapat menghantarkan listrik dengan baik disebut ...', 'options' => ['isolator', 'konduktor', 'baterai'], 'answer' => 1, 'difficulty' => 'medium'],
                    ['type' => 'mcq', 'body' => 'Contoh isolator listrik adalah ...', 'options' => ['paku besi', 'kabel tembaga', 'karet'], 'answer' => 2, 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => 'Pada rangkaian seri, jika satu lampu padam maka lampu lainnya ikut padam.', 'answer' => true, 'explanation' => 'Pada rangkaian seri arus listrik hanya punya satu jalan.', 'difficulty' => 'medium'],
                    ['type' => 'short_answer', 'body' => 'Benda yang menyimpan energi listrik dan sering dipakai pada senter adalah ...', 'answer' => ['baterai', 'batu baterai'], 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Cocokkan alat dengan perubahan energinya.', 'answer' => [['left' => 'Lampu', 'right' => 'Listrik menjadi cahaya'], ['left' => 'Kipas angin', 'right' => 'Listrik menjadi gerak'], ['left' => 'Setrika', 'right' => 'Listrik menjadi panas']], 'difficulty' => 'medium'],
                ],
                1 => [ // Bumi dan tata surya
                    ['type' => 'mcq', 'body' => 'Pusat tata surya kita adalah ...', 'options' => ['Bumi', 'Matahari', 'Bulan'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Planet yang paling dekat dengan Matahari adalah ...', 'options' => ['Merkurius', 'Venus', 'Mars'], 'answer' => 0, 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => 'Bulan adalah satelit alami Bumi.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Perputaran Bumi pada porosnya disebut ...', 'answer' => ['rotasi', 'rotasi bumi'], 'explanation' => 'Rotasi Bumi menyebabkan terjadinya siang dan malam.', 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Cocokkan peristiwa dengan penyebabnya.', 'answer' => [['left' => 'Siang dan malam', 'right' => 'Rotasi Bumi'], ['left' => 'Pergantian tahun', 'right' => 'Revolusi Bumi'], ['left' => 'Gerhana matahari', 'right' => 'Bulan menutupi Matahari']], 'difficulty' => 'hard'],
                ],
            ],
        ],

        'pendidikan-pancasila' => [
            1 => [
                0 => [ // Mengenal simbol Pancasila
                    ['type' => 'mcq', 'body' => 'Lambang sila ketiga Pancasila adalah ...', 'options' => ['bintang', 'pohon beringin', 'rantai'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Lambang negara Indonesia adalah Garuda ...', 'answer' => ['Pancasila'], 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Lambang sila pertama Pancasila adalah ...', 'options' => ['bintang', 'rantai', 'padi dan kapas'], 'answer' => 0, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => 'Garuda Pancasila mencengkeram pita bertuliskan Bhinneka Tunggal Ika.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Cocokkan lambang dengan silanya.', 'answer' => [['left' => 'Kepala banteng', 'right' => 'Sila keempat'], ['left' => 'Padi dan kapas', 'right' => 'Sila kelima'], ['left' => 'Pohon beringin', 'right' => 'Sila ketiga']], 'difficulty' => 'medium'],
                ],
                1 => [ // Aturan di rumah
                    ['type' => 'mcq', 'body' => 'Contoh aturan di rumah adalah ...', 'options' => ['tidur larut malam', 'merapikan tempat tidur', 'bermain sampai lupa makan'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Jika kita lupa aturan di rumah lalu ditegur ibu, sebaiknya kita ...', 'options' => ['marah', 'meminta maaf', 'pergi diam-diam'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => 'Mencuci tangan sebelum makan adalah kebiasaan baik.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Setelah selesai bermain, mainan harus ... kembali.', 'answer' => ['dirapikan', 'dibereskan', 'disimpan'], 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Cocokkan aturan dengan alasannya.', 'answer' => [['left' => 'Membuang sampah di tempatnya', 'right' => 'Agar rumah bersih'], ['left' => 'Tidur tepat waktu', 'right' => 'Agar badan sehat'], ['left' => 'Mematikan lampu yang tidak dipakai', 'right' => 'Agar hemat listrik']], 'difficulty' => 'easy'],
                ],
            ],
            2 => [
                0 => [ // Hidup rukun dengan teman
                    ['type' => 'mcq', 'body' => 'Sikap yang baik saat teman yang berbeda agama sedang beribadah adalah ...', 'options' => ['mengganggunya', 'menghormatinya', 'mengejeknya'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Jika teman meminjam pensil, sebaiknya kita ...', 'options' => ['meminjamkannya', 'menyembunyikannya', 'memarahinya'], 'answer' => 0, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => 'Bermain bersama tanpa membeda-bedakan teman adalah sikap rukun.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Jika kita berbuat salah kepada teman, kita harus meminta ...', 'answer' => ['maaf'], 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Cocokkan keadaan dengan sikap yang tepat.', 'answer' => [['left' => 'Teman jatuh', 'right' => 'Menolongnya'], ['left' => 'Teman berulang tahun', 'right' => 'Mengucapkan selamat'], ['left' => 'Teman sedang sedih', 'right' => 'Menghiburnya']], 'difficulty' => 'easy'],
                ],
                1 => [ // Aturan di sekolah
                    ['type' => 'mcq', 'body' => 'Contoh mematuhi aturan di sekolah adalah ...', 'options' => ['datang terlambat', 'membuang sampah pada tempatnya', 'mencoret-coret meja'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Saat guru menjelaskan di kelas, kita sebaiknya ...', 'options' => ['mengobrol', 'memperhatikan', 'tidur'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => 'Datang ke sekolah tepat waktu adalah contoh mematuhi aturan.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Pakaian yang dikenakan siswa ke sekolah sesuai aturan disebut ...', 'answer' => ['seragam', 'seragam sekolah'], 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Cocokkan tempat di sekolah dengan aturannya.', 'answer' => [['left' => 'Perpustakaan', 'right' => 'Tidak boleh berisik'], ['left' => 'Kantin', 'right' => 'Antre saat membeli'], ['left' => 'Kelas', 'right' => 'Menjaga kebersihan meja']], 'difficulty' => 'easy'],
                ],
            ],
            3 => [
                0 => [ // Makna sila-sila Pancasila
                    ['type' => 'mcq', 'body' => 'Bunyi sila pertama Pancasila adalah ...', 'options' => ['Ketuhanan Yang Maha Esa', 'Persatuan Indonesia', 'Kemanusiaan yang adil dan beradab'], 'answer' => 0, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => 'Pancasila terdiri atas lima sila.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Cocokkan sila dengan lambangnya.', 'answer' => [['left' => 'Sila pertama', 'right' => 'Bintang'], ['left' => 'Sila kedua', 'right' => 'Rantai'], ['left' => 'Sila kelima', 'right' => 'Padi dan kapas']], 'difficulty' => 'medium'],
                    ['type' => 'mcq', 'body' => 'Bunyi sila ketiga Pancasila adalah ...', 'options' => ['Persatuan Indonesia', 'Keadilan sosial bagi seluruh rakyat Indonesia', 'Ketuhanan Yang Maha Esa'], 'answer' => 0, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Sila kedua Pancasila berbunyi: Kemanusiaan yang adil dan ...', 'answer' => ['beradab'], 'difficulty' => 'medium'],
                ],
                1 => [ // Hak dan kewajiban di rumah
                    ['type' => 'true_false', 'body' => 'Belajar adalah salah satu kewajiban anak di rumah.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Contoh hak anak di rumah adalah ...', 'options' => ['mencuci piring', 'mendapat kasih sayang', 'menyapu lantai'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Contoh kewajiban anak di rumah adalah ...', 'options' => ['mendapat makanan', 'membantu orang tua', 'mendapat mainan'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Hak dan kewajiban harus dilaksanakan secara ...', 'answer' => ['seimbang'], 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Cocokkan hak dengan kewajiban yang menyertainya.', 'answer' => [['left' => 'Mendapat makanan', 'right' => 'Tidak membuang-buang makanan'], ['left' => 'Mendapat mainan', 'right' => 'Merawat mainan'], ['left' => 'Mendapat waktu bermain', 'right' => 'Pulang tepat waktu']], 'difficulty' => 'medium'],
                ],
            ],
            4 => [
                0 => [ // Pancasila dalam kehidupan sehari-hari
                    ['type' => 'short_answer', 'body' => 'Musyawarah untuk mencapai mufakat sesuai dengan sila ke- ...', 'answer' => ['4', 'empat', 'keempat'], 'difficulty' => 'medium'],
                    ['type' => 'mcq', 'body' => 'Membantu korban bencana alam sesuai dengan sila ...', 'options' => ['pertama', 'kedua', 'keempat'], 'answer' => 1, 'explanation' => 'Sila kedua: Kemanusiaan yang adil dan beradab.', 'difficulty' => 'medium'],
                    ['type' => 'mcq', 'body' => 'Bangga memakai produk dalam negeri sesuai dengan sila ...', 'options' => ['Persatuan Indonesia', 'Ketuhanan Yang Maha Esa', 'Kemanusiaan yang adil dan beradab'], 'answer' => 0, 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => 'Menghargai hasil karya orang lain adalah pengamalan sila kelima.', 'answer' => true, 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Cocokkan perbuatan dengan silanya.', 'answer' => [['left' => 'Beribadah tepat waktu', 'right' => 'Sila pertama'], ['left' => 'Memilih ketua kelas dengan musyawarah', 'right' => 'Sila keempat'], ['left' => 'Bersikap adil kepada semua teman', 'right' => 'Sila kelima']], 'difficulty' => 'medium'],
                ],
                1 => [ // Keberagaman di lingkungan sekitar
                    ['type' => 'matching', 'body' => 'Cocokkan contoh sikap dengan silanya.', 'answer' => [['left' => 'Berdoa sebelum belajar', 'right' => 'Sila pertama'], ['left' => 'Menolong teman yang jatuh', 'right' => 'Sila kedua'], ['left' => 'Bangga memakai batik', 'right' => 'Sila ketiga']], 'difficulty' => 'medium'],
                    ['type' => 'mcq', 'body' => 'Semboyan bangsa Indonesia adalah ...', 'options' => ['Tut Wuri Handayani', 'Bhinneka Tunggal Ika', 'Gotong Royong'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Sikap yang tepat terhadap teman yang berbeda suku adalah ...', 'options' => ['menjauhinya', 'menghormatinya', 'mengejeknya'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => 'Teman yang berbeda suku atau agama tidak boleh menjadi sahabat kita.', 'answer' => false, 'explanation' => 'Perbedaan justru memperkaya. Kita tetap bersatu sebagai bangsa Indonesia.', 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Bhinneka Tunggal Ika artinya berbeda-beda tetapi tetap ...', 'answer' => ['satu', 'satu jua'], 'difficulty' => 'easy'],
                ],
            ],
            5 => [
                0 => [ // Sejarah kelahiran Pancasila
                    ['type' => 'mcq', 'body' => 'Hari Lahir Pancasila diperingati setiap tanggal ...', 'options' => ['1 Juni', '17 Agustus', '1 Oktober'], 'answer' => 0, 'explanation' => '1 Oktober adalah Hari Kesaktian Pancasila.', 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Badan yang dibentuk untuk menyelidiki persiapan kemerdekaan dan membahas dasar negara adalah ...', 'options' => ['BPUPKI', 'PBB', 'OSIS'], 'answer' => 0, 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => 'Pancasila disahkan sebagai dasar negara oleh PPKI pada 18 Agustus 1945.', 'answer' => true, 'difficulty' => 'medium'],
                    ['type' => 'short_answer', 'body' => 'Tokoh yang berpidato tentang Pancasila pada 1 Juni 1945 adalah Ir. ...', 'answer' => ['Soekarno', 'Sukarno'], 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Cocokkan tanggal dengan peristiwanya.', 'answer' => [['left' => '1 Juni 1945', 'right' => 'Pidato lahirnya Pancasila'], ['left' => '17 Agustus 1945', 'right' => 'Proklamasi kemerdekaan'], ['left' => '18 Agustus 1945', 'right' => 'Pengesahan UUD 1945']], 'difficulty' => 'hard'],
                ],
                1 => [ // Hak dan kewajiban sebagai warga negara
                    ['type' => 'mcq', 'body' => 'Contoh hak warga negara adalah ...', 'options' => ['membayar pajak', 'mendapat pendidikan', 'menaati hukum'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Contoh kewajiban warga negara adalah ...', 'options' => ['mendapat perlindungan hukum', 'menaati peraturan', 'mendapat pekerjaan'], 'answer' => 1, 'difficulty' => 'easy'],
                    ['type' => 'true_false', 'body' => 'Ikut membela negara adalah hak sekaligus kewajiban warga negara.', 'answer' => true, 'explanation' => 'UUD 1945 Pasal 27 ayat (3): setiap warga negara berhak dan wajib ikut serta dalam upaya pembelaan negara.', 'difficulty' => 'medium'],
                    ['type' => 'short_answer', 'body' => 'Hukum dasar tertulis negara Indonesia adalah UUD ...', 'answer' => ['1945', 'NRI 1945'], 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Cocokkan tempat dengan contoh kewajibannya.', 'answer' => [['left' => 'Di sekolah', 'right' => 'Mengikuti upacara bendera'], ['left' => 'Di jalan raya', 'right' => 'Menaati rambu lalu lintas'], ['left' => 'Di rumah ibadah', 'right' => 'Menjaga ketenangan']], 'difficulty' => 'easy'],
                ],
            ],
            6 => [
                0 => [ // Bhinneka Tunggal Ika di Indonesia
                    ['type' => 'mcq', 'body' => 'Semboyan Bhinneka Tunggal Ika berasal dari kitab ...', 'options' => ['Sutasoma', 'Negarakertagama', 'Arjunawiwaha'], 'answer' => 0, 'difficulty' => 'hard'],
                    ['type' => 'mcq', 'body' => 'Kitab Sutasoma ditulis oleh Mpu ...', 'options' => ['Prapanca', 'Tantular', 'Kanwa'], 'answer' => 1, 'difficulty' => 'hard'],
                    ['type' => 'true_false', 'body' => 'Bhinneka Tunggal Ika tertulis pada pita yang dicengkeram Garuda Pancasila.', 'answer' => true, 'difficulty' => 'easy'],
                    ['type' => 'short_answer', 'body' => 'Semboyan Bhinneka Tunggal Ika berasal dari bahasa Jawa ...', 'answer' => ['Kuno', 'Kawi'], 'difficulty' => 'medium'],
                    ['type' => 'matching', 'body' => 'Cocokkan keragaman dengan contohnya.', 'answer' => [['left' => 'Suku', 'right' => 'Batak, Dayak, Bugis'], ['left' => 'Rumah adat', 'right' => 'Joglo, Gadang, Honai'], ['left' => 'Alat musik daerah', 'right' => 'Angklung, Sasando, Tifa']], 'difficulty' => 'medium'],
                ],
                1 => [ // Musyawarah dan pengambilan keputusan
                    ['type' => 'mcq', 'body' => 'Musyawarah sesuai dengan sila ...', 'options' => ['kedua', 'ketiga', 'keempat'], 'answer' => 2, 'difficulty' => 'easy'],
                    ['type' => 'mcq', 'body' => 'Jika musyawarah tidak mencapai mufakat, keputusan dapat diambil dengan ...', 'options' => ['undian paksa', 'pemungutan suara', 'keputusan satu orang'], 'answer' => 1, 'difficulty' => 'medium'],
                    ['type' => 'true_false', 'body' => 'Hasil musyawarah wajib dijalankan semua peserta, termasuk yang usulnya tidak terpilih.', 'answer' => true, 'difficulty' => 'medium'],
                    ['type' => 'short_answer', 'body' => 'Kesepakatan bersama dalam musyawarah disebut ...', 'answer' => ['mufakat'], 'difficulty' => 'easy'],
                    ['type' => 'matching', 'body' => 'Cocokkan sikap dalam musyawarah dengan contohnya.', 'answer' => [['left' => 'Menghargai pendapat', 'right' => 'Mendengarkan teman sampai selesai'], ['left' => 'Tidak memaksakan kehendak', 'right' => 'Menerima usul yang lebih baik'], ['left' => 'Mengutamakan kepentingan bersama', 'right' => 'Memilih kegiatan untuk seluruh kelas']], 'difficulty' => 'medium'],
                ],
            ],
        ],
    ],
];
