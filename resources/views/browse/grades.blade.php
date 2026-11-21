<x-site-layout>
    <div class="app-page">
        <div class="wrap">
            <div class="app-page__head" data-enter>
                <h1>Modul belajar SD kelas 1–4, siap dibuka di rumah atau di kelas.</h1>
                <p class="t-lead">Pilih kelas, lalu mata pelajaran. Setiap modul bisa dibaca langsung, diunduh, dan dilanjutkan dengan kuis singkat.</p>
            </div>

            <section id="kelas" aria-labelledby="kelas-h">
                <h2 id="kelas-h">Pilih kelas</h2>
                <div class="grade-grid">
                    @foreach ($grades as $g)
                        <a class="grade-tile" href="{{ route('browse.subjects', $g) }}">
                            <span class="t-label muted">Kelas</span>
                            <span class="grade-tile__num">{{ $g }}</span>
                            <span class="grade-tile__meta">{{ $subjects->filter(fn ($s) => $s->availableForGrade($g))->count() }} mata pelajaran</span>
                        </a>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
</x-site-layout>
