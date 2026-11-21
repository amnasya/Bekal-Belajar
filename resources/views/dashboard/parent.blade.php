<x-site-layout title="Dasbor">
    <div class="app-page">
        <div class="wrap">
            @if (session('status'))
                <p class="flash" role="status">{{ session('status') }}</p>
            @endif

            @if (! $child)
                <div class="app-page__head">
                    <h1>Dasbor progres belajar</h1>
                    <p class="t-lead">Tambahkan anak dulu. Setelah itu modul yang dipelajari dan hasil kuisnya tampil di sini.</p>
                </div>
                <div class="btn-row"><a class="btn btn--primary" href="{{ route('children.create') }}">Tambah anak</a></div>
            @else
                <div class="app-page__head">
                    <h1>Progres {{ $child->name }}, kelas {{ $child->grade }}</h1>
                    @if ($children->count() > 1)
                        <div class="child-switch" role="group" aria-label="Pilih anak">
                            @foreach ($children as $c)
                                <form method="POST" action="{{ route('children.activate', $c) }}">@csrf
                                    <button type="submit" class="child-switch__btn" aria-pressed="{{ $c->id === $child->id ? 'true' : 'false' }}">{{ $c->name }}</button>
                                </form>
                            @endforeach
                        </div>
                    @endif
                </div>

                <section aria-labelledby="mapel-h">
                    <h2 id="mapel-h">Per mata pelajaran</h2>
                    <div class="progress-table" role="table" aria-label="Progres per mata pelajaran">
                        <div class="progress-row progress-row--head" role="row">
                            <span role="columnheader">Mata pelajaran</span>
                            <span role="columnheader">Modul dipelajari</span>
                            <span role="columnheader">Nilai rata-rata kuis</span>
                            <span role="columnheader">Bintang terbaik</span>
                        </div>
                        @foreach ($rows as $row)
                            <div class="progress-row" role="row">
                                <a role="cell" class="progress-row__subject" href="{{ route('browse.modules', [$child->grade, $row->subject]) }}">
                                    <span class="dot" style="background: {{ $row->subject->color }}" aria-hidden="true"></span>{{ $row->subject->name }}
                                </a>
                                <span role="cell">
                                    <span class="progress-row__label">Dipelajari </span>{{ $row->studiedCount }}/{{ $row->moduleCount }}
                                    <span class="meter" aria-hidden="true"><span style="width: {{ $row->moduleCount ? round($row->studiedCount / $row->moduleCount * 100) : 0 }}%"></span></span>
                                </span>
                                <span role="cell"><span class="progress-row__label">Rata-rata </span>{{ $row->average === null ? 'Belum ada kuis' : $row->average }}</span>
                                <span role="cell" aria-label="{{ $row->bestStars }} bintang"><span class="stars-inline" aria-hidden="true">@for ($i = 1; $i <= 3; $i++)<span @class(['is-on' => $i <= $row->bestStars])>★</span>@endfor</span></span>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section aria-labelledby="salah-h" class="dash-section">
                    <h2 id="salah-h">Soal yang sering salah</h2>
                    @if ($wrong->isEmpty())
                        <p class="empty-note">Belum ada soal yang salah pada jawaban terakhir {{ $child->name }}.</p>
                    @else
                        <div class="wrong-groups">
                            @foreach ($wrong as $moduleId => $questions)
                                @php $m = $questions->first()->module; @endphp
                                <div class="card">
                                    <p class="t-label muted">{{ $m->subject->name }} · kelas {{ $m->grade }}</p>
                                    <h3>{{ $m->title }}</h3>
                                    <ul class="wrong-list">
                                        @foreach ($questions as $q)<li>{{ $q->body }}</li>@endforeach
                                    </ul>
                                    <a class="btn btn--secondary btn--sm" href="{{ route('quiz.show', [$m, 'ulang' => 1]) }}">Latih {{ $questions->count() }} soal yang salah</a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            @endif
        </div>
    </div>
</x-site-layout>
