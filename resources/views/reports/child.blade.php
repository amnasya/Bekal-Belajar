<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan belajar {{ $child->name }}</title>
    <style>
        @page { margin: 16mm 15mm; }
        body { margin: 0; color: #1b2a2c; font: 11px/1.5 "DejaVu Sans", sans-serif; }
        h1, h2 { font-family: "DejaVu Sans", sans-serif; font-weight: bold; margin: 0; }
        h1 { font-size: 20px; color: #06525c; }
        h2 { font-size: 13px; margin: 18px 0 6px; padding-bottom: 3px; border-bottom: 1.5px solid #06525c; color: #06525c; }
        .head { border-bottom: 1px solid #c9d6d8; padding-bottom: 8px; }
        .head p { margin: 2px 0 0; color: #51666a; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 9px; text-transform: uppercase; letter-spacing: .5px; color: #51666a; padding: 4px 6px; border-bottom: 1px solid #c9d6d8; }
        td { padding: 5px 6px; border-bottom: 1px solid #e3eaeb; vertical-align: top; }
        .num { text-align: right; }
        .muted { color: #6b7f83; }
        .star-on { color: #c48a00; }
        .star-off { color: #c9d6d8; }
        .goal { padding: 8px 10px; background: #eef5f5; }
        .goal b { font-size: 14px; }
        .badges td { width: 50%; }
        .badge-name { font-weight: bold; }
        .badge-off .badge-name { color: #8a9a9d; }
        .status { font-weight: bold; }
        .status-done { color: #17693a; }
        .status-late { color: #8a5a10; }
        .status-pending { color: #1b2a2c; }
        .status-overdue { color: #b42318; }
        .foot { margin-top: 16px; font-size: 9px; color: #6b7f83; }
    </style>
</head>
<body>
    <div class="head">
        <h1>Laporan belajar {{ $child->name }}</h1>
        <p>Kelas {{ $child->grade }} · dibuat {{ $generatedAt->translatedFormat('j F Y, H.i') }} · {{ config('app.name') }}</p>
    </div>

    <h2>Per mata pelajaran</h2>
    <table>
        <thead><tr><th>Mata pelajaran</th><th class="num">Modul dipelajari</th><th class="num">Kuis</th><th class="num">Rata-rata</th><th>Bintang terbaik</th></tr></thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td>{{ $row->subject->name }}</td>
                    <td class="num">{{ $row->studiedCount }}/{{ $row->moduleCount }}</td>
                    <td class="num">{{ $row->quizCount }}</td>
                    <td class="num">{{ $row->average === null ? '–' : $row->average }}</td>
                    <td>@for ($i = 1; $i <= 3; $i++)<span class="{{ $i <= $row->bestStars ? 'star-on' : 'star-off' }}">★</span>@endfor</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p class="muted">Rata-rata = persentase jawaban benar pada kuis biasa (latihan ulang tidak dihitung). {{ $wrongCount }} soal masih salah pada jawaban terakhir.</p>

    <h2>Target minggu ini</h2>
    <p class="goal"><b>{{ $weekCount }} dari {{ $child->weekly_goal }} kuis</b>
        <span class="muted"> · {{ $weekCount >= $child->weekly_goal ? 'target tercapai' : 'kurang '.($child->weekly_goal - $weekCount).' kuis lagi' }}</span></p>

    <h2>Hari belajar</h2>
    <p class="goal"><b>{{ $streak->current }} hari berturut-turut</b>
        <span class="muted"> · terpanjang {{ $streak->longest }} hari · {{ $streak->week->where('active', true)->count() }} dari 7 hari terakhir</span></p>

    <h2>Lencana ({{ $badges->where('earned', true)->count() }} dari {{ $badges->count() }})</h2>
    <table class="badges">
        @foreach ($badges->chunk(2) as $pair)
            <tr>
                @foreach ($pair as $badge)
                    <td class="{{ $badge->earned ? '' : 'badge-off' }}">
                        <span class="badge-name">{{ $badge->earned ? '✓ ' : '' }}{{ $badge->name }}</span><br>
                        <span class="muted">{{ $badge->earned ? $badge->description : 'Belum: '.lcfirst($badge->description) }}</span>
                    </td>
                @endforeach
                @if ($pair->count() === 1)<td></td>@endif
            </tr>
        @endforeach
    </table>

    @if ($assignments->isNotEmpty())
        <h2>Tugas dari guru</h2>
        <table>
            <thead><tr><th>Modul</th><th>Kelas</th><th>Tenggat</th><th>Status</th><th class="num">Nilai</th></tr></thead>
            <tbody>
                @foreach ($assignments as $row)
                    <tr>
                        <td>{{ $row->assignment->module->title }}<br><span class="muted">{{ $row->assignment->module->subject->name }}</span></td>
                        <td>{{ $row->assignment->classroom->name }}</td>
                        <td>{{ $row->assignment->due_on->translatedFormat('j M Y') }}</td>
                        <td class="status status-{{ $row->status }}">{{ \App\Models\Assignment::STATUS_LABELS[$row->status] }}</td>
                        <td class="num">{{ $row->percent ?? '–' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>Kuis terakhir</h2>
    @if ($recent->isEmpty())
        <p class="muted">Belum ada kuis.</p>
    @else
        <table>
            <thead><tr><th>Tanggal</th><th>Modul</th><th class="num">Benar</th><th class="num">Nilai</th><th>Jenis</th></tr></thead>
            <tbody>
                @foreach ($recent as $a)
                    <tr>
                        <td>{{ $a->created_at->translatedFormat('j M Y') }}</td>
                        <td>{{ $a->module->title }}<br><span class="muted">{{ $a->module->subject->name }}</span></td>
                        <td class="num">{{ $a->correct }}/{{ $a->total }}</td>
                        <td class="num">{{ $a->percent() }}</td>
                        <td>{{ $a->is_retry ? 'Latihan ulang' : 'Kuis' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <p class="foot">Laporan ini dibuat dari catatan di {{ config('app.name') }}. Data anak yang disimpan hanya nama panggilan dan kelas.</p>
</body>
</html>
