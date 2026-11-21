<x-site-layout :title="$module->title">
    <div class="app-page">
        <div class="wrap">
            <div class="app-page__head">
                <nav class="crumbs" aria-label="Lokasi">
                    <a href="{{ route('grades') }}">Beranda</a><span aria-hidden="true">/</span>
                    <a href="{{ route('browse.subjects', $module->grade) }}">Kelas {{ $module->grade }}</a><span aria-hidden="true">/</span>
                    <a href="{{ route('browse.modules', [$module->grade, $module->subject]) }}">{{ $module->subject->name }}</a>
                </nav>
                <h1>{{ $module->title }}</h1>
            </div>

            @if (session('status'))
                <p class="flash" role="status">{{ session('status') }}</p>
            @endif

            <div class="reader">
                <iframe class="reader__frame" src="{{ route('modules.file', $module) }}#view=FitH" title="PDF {{ $module->title }}"></iframe>

                <aside class="reader__side" aria-label="Tindakan modul">
                    <div class="card">
                        @if ($module->questions_count > 0)
                            <h3>Selesai membaca?</h3>
                            <p>Coba kuis singkat ({{ min($module->questions_count, \App\Http\Controllers\QuizController::MAX_QUESTIONS) }} soal) untuk melihat bagian mana yang sudah dipahami.</p>
                            <div class="btn-row"><a class="btn btn--primary" href="{{ route('quiz.show', $module) }}">Mulai kuis</a></div>
                            @if ($wrongCount > 0)
                                <a class="link" href="{{ route('quiz.show', [$module, 'ulang' => 1]) }}">Ulangi {{ $wrongCount }} soal yang salah</a>
                            @endif
                        @else
                            <h3>Kuis belum tersedia</h3>
                            <p>Modul ini belum punya soal. Baca PDF-nya dulu, kuis menyusul.</p>
                        @endif
                    </div>
                    @if (! $child && auth()->user()?->isParent())
                        <p class="t-small muted">Pilih anak untuk mencatat progres modul ini. <a class="link" href="{{ route('children.index') }}">Buka halaman Anak</a></p>
                    @endif
                    @if ($child)
                        <form method="POST" action="{{ route('study.toggle', $module) }}" class="study-toggle">
                            @csrf
                            <button type="submit" class="study-toggle__btn" aria-pressed="{{ $studied ? 'true' : 'false' }}">
                                <span class="study-toggle__box" aria-hidden="true">{{ $studied ? '✓' : '' }}</span>
                                Sudah dipelajari {{ $child->name }}
                            </button>
                        </form>
                    @endif
                    <div class="btn-row">
                        <a class="btn btn--secondary" href="{{ route('modules.download', $module) }}">Unduh PDF</a>
                        @if ($canBookmark)
                            <form method="POST" action="{{ route('bookmarks.toggle', $module) }}">
                                @csrf
                                <button type="submit" class="btn btn--secondary">{{ $bookmarked ? 'Hapus dari simpanan' : 'Simpan modul' }}</button>
                            </form>
                        @endif
                    </div>
                    <p class="reader__fallback">PDF tidak tampil di ponsel? <a class="link" href="{{ route('modules.file', $module) }}" target="_blank" rel="noopener">Buka di tab baru</a>.</p>
                </aside>
            </div>
        </div>
    </div>
</x-site-layout>
