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
                    <div class="dash-head-actions">
                        <a class="btn btn--secondary btn--sm" href="{{ route('children.report', $child) }}">Unduh laporan PDF</a>
                    </div>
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

                <section aria-labelledby="streak-h" style="margin-bottom: var(--s-8)">
                    <h2 id="streak-h">Hari belajar</h2>
                    <div class="goal-card">
                        <p class="goal-card__count">{{ $streak->current }} hari berturut-turut</p>
                        <ol class="streak-week" aria-label="Tujuh hari terakhir">
                            @foreach ($streak->week as $day)
                                <li @class(['streak-day', 'is-on' => $day->active, 'is-today' => $day->isToday])>
                                    <span class="streak-day__dot" aria-hidden="true">{{ $day->active ? '✓' : '' }}</span>
                                    <span class="streak-day__name">{{ $day->isToday ? 'Hari ini' : $day->date->translatedFormat('D') }}</span>
                                    <span class="sr-only">{{ $day->date->translatedFormat('l j F') }}: {{ $day->active ? 'belajar' : 'tidak belajar' }}</span>
                                </li>
                            @endforeach
                        </ol>
                        <p class="t-small muted">
                            @if ($streak->activeToday)
                                Sudah belajar hari ini.
                            @elseif ($streak->current > 0)
                                Belum belajar hari ini. Kerjakan satu kuis atau tandai modul yang sudah dipelajari supaya tidak putus.
                            @else
                                Belum belajar hari ini. Satu kuis atau satu modul yang ditandai dipelajari sudah memulai hitungan.
                            @endif
                            Terpanjang {{ $streak->longest }} hari.
                        </p>
                    </div>
                </section>

                @php $goalPercent =$child->weekly_goal > 0 ? min(100, round($weekCount / $child->weekly_goal * 100)) : 0; @endphp
                <section aria-labelledby="target-h" style="margin-bottom: var(--s-8)">
                    <h2 id="target-h">Target minggu ini</h2>
                    <div class="goal-card">
                        <p class="goal-card__count">{{ $weekCount }} dari {{ $child->weekly_goal }} kuis</p>
                        <span class="meter" role="progressbar" aria-valuemin="0" aria-valuemax="{{ $child->weekly_goal }}" aria-valuenow="{{ min($weekCount, $child->weekly_goal) }}" aria-label="Kuis minggu ini"><span style="width: {{ $goalPercent }}%"></span></span>
                        <p class="t-small muted">
                            @if ($weekCount >= $child->weekly_goal)
                                Target tercapai. Hebat, {{ $child->name }}!
                            @else
                                Kurang {{ $child->weekly_goal - $weekCount }} kuis lagi sampai Minggu. Latihan ulang tidak dihitung.
                            @endif
                            <a class="link" href="{{ route('children.edit', $child) }}">Ubah target</a>
                        </p>
                    </div>
                </section>

                @if ($assignments->isNotEmpty())
                    <section aria-labelledby="tugas-h" style="margin-bottom: var(--s-8)">
                        <h2 id="tugas-h">Tugas dari guru</h2>
                        <ul class="task-list">
                            @foreach ($assignments as $row)
                                <li class="task-item">
                                    <div class="task-item__main">
                                        <p class="t-label muted">{{ $row->assignment->module->subject->name }} · {{ $row->assignment->classroom->name }} · tenggat {{ $row->assignment->due_on->translatedFormat('j F Y') }}</p>
                                        <p class="child-row__name">{{ $row->assignment->module->title }}</p>
                                        @if ($row->assignment->note)<p class="t-small muted">{{ $row->assignment->note }}</p>@endif
                                    </div>
                                    <div class="task-item__side">
                                        <span class="status-pill status-pill--{{ $row->status }}">{{ \App\Models\Assignment::STATUS_LABELS[$row->status] }}{{ $row->percent !== null ? ' · '.$row->percent : '' }}</span>
                                        <a class="btn btn--secondary btn--sm" href="{{ route('modules.show', $row->assignment->module) }}">{{ \App\Models\Assignment::isDone($row->status) ? 'Buka modul' : 'Kerjakan' }}</a>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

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

                <section aria-labelledby="lencana-h" class="dash-section">
                    <h2 id="lencana-h">Lencana {{ $child->name }} ({{ $badges->where('earned', true)->count() }} dari {{ $badges->count() }})</h2>
                    <ul class="badge-grid">
                        @foreach ($badges as $badge)
                            <li @class(['badge', 'is-locked' => ! $badge->earned])>
                                <span class="badge__mark" aria-hidden="true">{{ $badge->mark }}</span>
                                <div>
                                    <p class="badge__name">{{ $badge->name }}<span class="sr-only">{{ $badge->earned ? ', sudah diraih' : ', belum diraih' }}</span></p>
                                    <p class="t-small muted">{{ $badge->description }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>
    </div>
</x-site-layout>
