{{-- Shared worksheet body for the print page and the PDF. Needs $worksheet, $questions, $rightColumns. --}}
<header class="sheet-head">
    <h1>{{ $worksheet->title }}</h1>
    <table class="sheet-id"><tr><td>Nama: ____________________</td><td>Kelas: ______</td><td>Tanggal: ____________</td></tr></table>
</header>

<ol class="sheet-questions">
    @foreach ($questions as $q)
        <li class="sheet-q">
            <p class="sheet-q__body">{{ $q->body }}</p>
            @switch($q->type)
                @case('mcq')
                    <ol class="choices">
                        @foreach ($q->options as $i => $option)
                            <li><span class="choice-key">{{ chr(65 + $i) }}.</span> {{ $option }}</li>
                        @endforeach
                    </ol>
                    @break
                @case('true_false')
                    <p class="tf">Lingkari: <span class="tf-box">Benar / Salah</span></p>
                    @break
                @case('short_answer')
                    <p class="answer-line">Jawab: </p>
                    @break
                @case('matching')
                    <p class="hint">Tarik garis dari kiri ke pasangannya di kanan.</p>
                    <table class="match">
                        @php $rights = $rightColumns[$q->id] ?? []; @endphp
                        @foreach (collect($q->answer)->pluck('left') as $i => $left)
                            <tr>
                                <td class="match-left">{{ $i + 1 }}. {{ $left }}</td>
                                <td class="match-gap"></td>
                                <td class="match-right">{{ chr(97 + $i) }}. {{ $rights[$i] ?? '' }}</td>
                            </tr>
                        @endforeach
                    </table>
                    @break
            @endswitch
        </li>
    @endforeach
</ol>

@if ($worksheet->show_key)
    <section class="sheet-key">
        <h2>Kunci jawaban</h2>
        <ol>
            @foreach ($questions as $q)
                <li>
                    @if ($q->type === 'matching')
                        @php $rights = $rightColumns[$q->id] ?? []; @endphp
                        {{ collect($q->answer)->map(fn ($p, $i) => ($i + 1).'–'.chr(97 + (int) array_search($p['right'], $rights)))->implode(', ') }}
                        ({{ $q->answerText() }})
                    @else
                        {{ $q->answerText() }}
                    @endif
                </li>
            @endforeach
        </ol>
    </section>
@endif
