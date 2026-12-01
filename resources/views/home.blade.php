{{--
  type: software (an app for learning; free, accounts for parents and teachers)
  deal: hero triptych, nav nav-mega, close close-word, footer footer-statement, rhythm dark-band, buttons pill, mark ring, ground sage
  palette teal-on-paper (2nd of 3: the 1st was a near-black page, against the approved brief "ramah anak, warna cerah"); type gabarito
  moments: letters-assemble in #cara (a statement of its own)
  screens: hero 1 · #kelas 1 · #cara 1 · #orang-tua 1 · #guru 1 · footer.closing 1
--}}
<x-site-layout ground="sage" description="Modul PDF SD kelas 1–6 untuk 5 mata pelajaran, kuis dengan nilai otomatis, dasbor progres anak, dan lembar kerja siap cetak untuk guru. Gratis.">
    <x-slot name="head">
        <link rel="stylesheet" href="{{ asset('assets/layout/layout.css') }}">
        @include('partials.tokens')
        <script>document.documentElement.classList.add('mo-js');setTimeout(()=>document.documentElement.classList.add('mo-safe'),2500)</script>
        <link rel="modulepreload" href="{{ asset('assets/moments/moments.js') }}">
        <link rel="modulepreload" href="{{ asset('assets/moments/lib.js') }}">
        <link rel="modulepreload" href="{{ asset('assets/moments/letters-assemble/moment.js') }}">
        <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    </x-slot>

    <section class="hero hero--triptych" data-enter aria-labelledby="hero-h">
        <div class="wrap"><div class="hero-text grid hero__grid">
            <div class="span-3">
                <h1 id="hero-h">Modul belajar SD kelas 1–6</h1>
                <p class="hero__lead">Modul PDF untuk 5 mata pelajaran, kuis dengan nilai otomatis, dan lembar kerja siap cetak. Gratis untuk orang tua dan guru.</p>
            </div>
            <div class="ly-collage span-6 start-4" role="img" aria-label="Potongan layar Bekal Belajar: sampul Matematika kelas 3, satu soal kuis dengan jawaban benar, dasbor progres anak, dan lembar kerja yang siap dicetak">
                <div class="ly-collage__set is-on">
                    <div class="ly-piece pc-cover" style="left: 4%; top: 6%; width: 36%">
                        @isset($covers['matematika'])<x-subject-cover :subject="$covers['matematika']" :grade="3" />@endisset
                    </div>
                    <div class="ly-piece pc-quiz" style="left: 34%; top: 30%; width: 62%">
                        <span class="pc-lbl">Soal 3 dari 10</span>
                        <p class="pc-q">Berapa 14 + 8?</p>
                        <div class="pc-opts"><span>A. 21</span><span class="on">B. 22</span><span>C. 23</span></div>
                        <p class="pc-ok">Benar. 14 + 8 = 22.</p>
                    </div>
                    <div class="ly-piece pc-stars" style="left: 8%; top: 76%; width: 34%">
                        <span aria-hidden="true">★★☆</span><b>8 dari 10 benar</b>
                    </div>
                </div>
                <div class="ly-collage__set" aria-hidden="true">
                    <div class="ly-piece pc-dash" style="left: 4%; top: 8%; width: 70%">
                        <b>Progres Rani, kelas 3</b>
                        <div class="ln"><span><i style="background:#1d6fd1"></i>Matematika</span><em>3/5 modul</em><strong>78</strong></div>
                        <div class="ln"><span><i style="background:#d4522a"></i>Bahasa Indonesia</span><em>2/4 modul</em><strong>85</strong></div>
                        <div class="ln"><span><i style="background:#2f855a"></i>IPAS</span><em>1/4 modul</em><strong>70</strong></div>
                    </div>
                    <div class="ly-piece pc-wrong" style="left: 42%; top: 58%; width: 54%">
                        <span class="pc-lbl">Sering salah</span>
                        <p>Pengurangan bersusun</p>
                        <span class="pc-btn">Latih 3 soal yang salah</span>
                    </div>
                    <div class="ly-piece pc-check" style="left: 6%; top: 70%; width: 32%">
                        <span class="box" aria-hidden="true">✓</span>Sudah dipelajari
                    </div>
                </div>
                <div class="ly-collage__set" aria-hidden="true">
                    <div class="ly-piece pc-paper" style="left: 4%; top: 6%; width: 52%; height: 86%">
                        <b>Latihan bilangan kelas 3</b>
                        <span class="nm">Nama: ____________</span>
                        <p>1. Angka 4 pada 742 menempati nilai tempat ...</p>
                        <p class="opt">A. Ratusan &nbsp; B. Puluhan &nbsp; C. Satuan</p>
                        <p>2. Bilangan 356 lebih besar daripada 365.</p>
                        <p class="opt">Benar / Salah</p>
                        <p>3. Tulis lambang bilangan: tiga ratus empat puluh tujuh.</p>
                        <p class="line"></p>
                    </div>
                    <div class="ly-piece pc-pick" style="left: 52%; top: 16%; width: 44%">
                        <span class="pc-lbl">Isi lembar kerja</span>
                        <div class="row"><em>1</em>Nilai tempat angka 4</div>
                        <div class="row"><em>2</em>356 atau 365</div>
                        <div class="row"><em>3</em>Lambang bilangan</div>
                    </div>
                    <div class="ly-piece pc-pdf" style="left: 60%; top: 66%; width: 30%">
                        <b>PDF</b><span>A4 · kunci jawaban</span>
                    </div>
                </div>
            </div>
            <div class="span-3 start-10 hero__cta"><a class="btn btn--primary" href="{{ route('register') }}">Daftar gratis</a></div>
        </div></div>
    </section>

    <section class="section" id="kelas" aria-labelledby="kelas-h">
        <div class="wrap">
            <div class="section-head">
                <h2 id="kelas-h">Modul kelas 1 sampai 6. <span class="muted">Pilih kelas, lalu mata pelajaran.</span></h2>
            </div>
            <div class="grade-grid home-grades">
                @foreach ($grades as $g)
                    <a class="grade-tile" href="{{ route('browse.subjects', $g) }}">
                        <span class="t-label muted">Kelas</span>
                        <span class="grade-tile__num">{{ $g }}</span>
                        <span class="grade-tile__covers">
                            @foreach ($subjects->filter(fn ($s) => $s->availableForGrade($g)) as $subject)
                                <x-subject-cover :subject="$subject" :grade="$g" />
                            @endforeach
                        </span>
                        <span class="grade-tile__meta">{{ $subjects->filter(fn ($s) => $s->availableForGrade($g))->count() }} mata pelajaran · {{ $moduleCounts[$g] ?? 0 }} modul</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section" id="cara" data-moment="letters-assemble" aria-labelledby="cara-h">
        <div class="wrap">
            <h2 id="cara-h" class="mo-la__type">Baca, kuis, ulangi</h2>
            <p class="mo-la__sub">Tiga langkah di setiap modul, dari kelas 1 sampai kelas 6.</p>
            <ol class="home-steps">
                <li><span class="home-steps__n">1</span><b>Baca modul PDF</b><span>Langsung di halaman atau diunduh.</span></li>
                <li><span class="home-steps__n">2</span><b>Kerjakan kuis</b><span>Sampai 10 soal, dinilai otomatis.</span></li>
                <li><span class="home-steps__n">3</span><b>Ulangi yang salah</b><span>Sampai semua jawaban benar.</span></li>
            </ol>
        </div>
    </section>

    <section class="section" id="orang-tua" aria-labelledby="ortu-h">
        <div class="wrap">
            <div class="grid home-split">
                <div class="span-5 home-split__text">
                    <h2 id="ortu-h">Dasbor progres untuk orang tua. <span class="muted">Satu akun untuk semua anak.</span></h2>
                    <ul class="home-points">
                        <li>Tandai modul yang sudah dipelajari tiap anak.</li>
                        <li>Lihat nilai rata-rata kuis per mata pelajaran.</li>
                        <li>Latih ulang soal yang jawaban terakhirnya salah.</li>
                    </ul>
                </div>
                <div class="span-6 start-7 app-frame home-shot" role="img" aria-label="Dasbor orang tua: progres Rani per mata pelajaran dan daftar soal yang sering salah">
                    <div class="home-shot__bar"><i></i><i></i><i></i><span>Dasbor</span></div>
                    <div class="home-shot__body">
                        <p class="home-shot__title">Progres Rani, kelas 3</p>
                        <div class="home-shot__row"><span><i style="background:#1d6fd1"></i>Matematika</span><span>3/5</span><span>78</span><span class="st">★★☆</span></div>
                        <div class="home-shot__row"><span><i style="background:#d4522a"></i>Bahasa Indonesia</span><span>2/4</span><span>85</span><span class="st">★★☆</span></div>
                        <div class="home-shot__row"><span><i style="background:#be185d"></i>Bahasa Inggris</span><span>1/4</span><span>90</span><span class="st">★★★</span></div>
                        <div class="home-shot__row"><span><i style="background:#2f855a"></i>IPAS</span><span>1/4</span><span>70</span><span class="st">★☆☆</span></div>
                        <div class="home-shot__row"><span><i style="background:#b7791f"></i>Pendidikan Pancasila</span><span>0/4</span><span>–</span><span class="st">☆☆☆</span></div>
                        <div class="home-shot__wrong"><b>Sering salah</b><span>Pengurangan bersusun · Pecahan senilai</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section ground-surface" id="guru" aria-labelledby="guru-h">
        <div class="wrap">
            <div class="grid home-split">
                <div class="span-5 home-split__text">
                    <h2 id="guru-h">Lembar kerja untuk guru. <span class="muted">Cetak atau unduh PDF.</span></h2>
                    <ul class="home-points">
                        <li>Pilih soal dari bank soal per kelas, modul, dan tingkat kesulitan.</li>
                        <li>Atur urutan dengan seret, lalu cetak di kertas A4.</li>
                        <li>Kunci jawaban ikut di halaman terakhir bila perlu.</li>
                    </ul>
                </div>
                <div class="span-6 start-7 home-paper" role="img" aria-label="Lembar kerja Latihan bilangan kelas 3 dengan soal pilihan ganda, benar atau salah, isian, dan mencocokkan">
                    <p class="home-paper__title">Latihan bilangan kelas 3</p>
                    <p class="home-paper__id">Nama: ________________ &nbsp; Kelas: ____</p>
                    <ol>
                        <li><b>Angka 4 pada bilangan 742 menempati nilai tempat ...</b><span>A. Ratusan &nbsp; B. Puluhan &nbsp; C. Satuan</span></li>
                        <li><b>Bilangan 356 lebih besar daripada 365.</b><span>Lingkari: Benar / Salah</span></li>
                        <li><b>Tulis lambang bilangan dari: tiga ratus empat puluh tujuh.</b><span class="ln"></span></li>
                        <li><b>Cocokkan bilangan dengan cara membacanya.</b>
                            <span class="mt"><span>1. 250</span><span>a. dua ratus lima</span><span>2. 205</span><span>b. lima ratus dua puluh</span><span>3. 520</span><span>c. dua ratus lima puluh</span></span>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <x-slot name="closing">
        <footer class="footer closing footer--statement" aria-labelledby="close-h">
            <div class="wrap">
                <div class="closing__cta close--word">
                    <div class="section-head section-head--row">
                        <h2 id="close-h">Akun gratis untuk orang tua dan guru</h2>
                        <a class="btn btn--primary" href="{{ route('register') }}">Daftar gratis</a>
                    </div>
                    <p class="close__word" aria-hidden="true">{{ config('app.name') }}</p>
                </div>
                <div class="closing__links">
                    <div class="grid">
                        <div class="span-6 stack-5">
                            <p class="footer__lede">Modul, kuis, dan lembar kerja SD kelas 1–6.</p>
                        </div>
                        <div class="span-3 start-7 footer__col"><h3>Kelas</h3><ul>
                            @foreach ($grades as $g)<li><a href="{{ route('browse.subjects', $g) }}">Kelas {{ $g }}</a></li>@endforeach
                        </ul></div>
                        <div class="span-3 footer__col"><h3>Akun</h3><ul>
                            <li><a href="{{ route('login') }}">Masuk</a></li>
                            <li><a href="#orang-tua">Untuk orang tua</a></li>
                            <li><a href="#guru">Untuk guru</a></li>
                        </ul></div>
                    </div>
                    <div class="footer__legal">
                        <span>&copy; {{ now()->year }} {{ config('app.name') }} · Proyek akhir Pemrograman Web</span>
                    </div>
                </div>
            </div>
        </footer>
    </x-slot>

    <x-slot name="scripts">
        <script type="module" src="{{ asset('assets/layout/layout.js') }}"></script>
    </x-slot>
</x-site-layout>
