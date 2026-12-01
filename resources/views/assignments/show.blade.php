<x-site-layout :title="'Tugas '.$assignment->module->title">
    <div class="app-page">
        <div class="wrap">
            <div class="app-page__head">
                <nav class="crumbs" aria-label="Lokasi">
                    <a href="{{ route('classrooms.index') }}">Kelas saya</a><span aria-hidden="true">/</span>
                    <a href="{{ route('classrooms.show', $classroom) }}">{{ $classroom->name }}</a>
                </nav>
                <p class="t-label muted">{{ $assignment->module->subject->name }} · kelas {{ $assignment->module->grade }}</p>
                <h1>{{ $assignment->module->title }}</h1>
                <p class="t-lead">Tenggat {{ $assignment->due_on->translatedFormat('l, j F Y') }}. Diberikan {{ $assignment->created_at->translatedFormat('j F Y') }}.</p>
                @if ($assignment->note)<p class="t-small muted">Catatan: {{ $assignment->note }}</p>@endif
            </div>

            @if ($rows->isEmpty())
                <p class="empty-note">Kelas ini belum punya murid.</p>
            @else
                @php $done = $rows->filter(fn ($r) => \App\Models\Assignment::isDone($r->status))->count(); @endphp
                <p class="t-small muted" style="margin-bottom: var(--s-4)">{{ $done }} dari {{ $rows->count() }} murid sudah mengerjakan kuis modul ini.</p>
                <div class="roster" role="table" aria-label="Status tugas per murid">
                    <div class="roster-row roster-row--head" role="row" style="grid-template-columns: 2fr 1.4fr 1fr 1fr">
                        <span role="columnheader">Nama</span>
                        <span role="columnheader">Status</span>
                        <span role="columnheader">Nilai terbaik</span>
                        <span role="columnheader">Bintang</span>
                    </div>
                    @foreach ($rows as $row)
                        <div class="roster-row" role="row" style="grid-template-columns: 2fr 1.4fr 1fr 1fr">
                            <span role="cell" class="roster-row__name">{{ $row->child->name }}</span>
                            <span role="cell"><span class="status-pill status-pill--{{ $row->status }}">{{ \App\Models\Assignment::STATUS_LABELS[$row->status] }}</span></span>
                            <span role="cell"><span class="roster-row__label">Nilai </span>{{ $row->percent ?? '–' }}</span>
                            <span role="cell" aria-label="{{ (int) $row->stars }} bintang">
                                @if ($row->stars !== null)
                                    <span class="stars-inline" aria-hidden="true">@for ($i = 1; $i <= 3; $i++)<span @class(['is-on' => $i <= $row->stars])>★</span>@endfor</span>
                                @else
                                    <span class="muted">–</span>
                                @endif
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="btn-row" style="margin-top: var(--s-6)">
                <a class="btn btn--secondary" href="{{ route('classrooms.show', $classroom) }}">Kembali ke kelas</a>
                <a class="link" href="{{ route('modules.show', $assignment->module) }}">Buka modul</a>
            </div>
        </div>
    </div>
</x-site-layout>
