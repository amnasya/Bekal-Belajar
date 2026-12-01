@props(['subject', 'grade' => null])
{{-- Generated cover: one design per subject (colour + icon + name), grade label added. --}}
@php
    $c = $subject->color;
    $icons = [
        'book' => '<path d="M60 92c-14-8-30-10-44-8v62c14-2 30 0 44 8 14-8 30-10 44-8V84c-14-2-30 0-44 8zM60 92v62" fill="none" stroke="#fff" stroke-width="6" stroke-linejoin="round"/>',
        'calc' => '<g fill="none" stroke="#fff" stroke-width="6" stroke-linecap="round"><path d="M28 96h28M42 82v28"/><path d="M68 96h28"/><path d="M30 128l24 24M54 128l-24 24"/><path d="M68 134h28M68 146h28"/></g>',
        'globe' => '<g fill="none" stroke="#fff" stroke-width="6"><circle cx="60" cy="118" r="38"/><path d="M22 118h76M60 80c-14 12-14 64 0 76M60 80c14 12 14 64 0 76"/></g>',
        'leaf' => '<g fill="none" stroke="#fff" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"><path d="M28 150c0-46 30-70 70-70 0 44-26 70-70 70z"/><path d="M28 150l40-40"/></g>',
        'star' => '<path d="M60 80l11 24 26 3-19 18 5 26-23-13-23 13 5-26-19-18 26-3z" fill="none" stroke="#fff" stroke-width="6" stroke-linejoin="round"/>',
    ];
    $icon = $icons[$subject->icon] ?? $icons['book'];
    $label = $grade ? "Kelas {$grade}" : 'Kelas '.$subject->min_grade.'–'.\App\Models\Subject::LAST_GRADE;
    // wrap the name to lines of at most 12 characters, last line sits at y=128
    $lines = [];
    foreach (explode(' ', $subject->name) as $word) {
        $last = array_key_last($lines);
        if ($last !== null && mb_strlen($lines[$last].' '.$word) <= 12) {
            $lines[$last] .= ' '.$word;
        } else {
            $lines[] = $word;
        }
    }
    $lines = array_slice($lines, 0, 3);
@endphp
<span {{ $attributes->merge(['class' => 'cover']) }} role="img" aria-label="Sampul {{ $subject->name }} {{ $label }}">
    <svg viewBox="0 0 120 160" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
        <rect width="120" height="160" fill="{{ $c }}"/>
        <circle cx="104" cy="22" r="46" fill="#fff" fill-opacity=".12"/>
        <rect x="0" y="0" width="8" height="160" fill="#000" fill-opacity=".12"/>
        <g transform="translate(12,-36) scale(.8)">{!! $icon !!}</g>
        <text fill="#fff" font-family="Gabarito, system-ui, sans-serif" font-size="12.5" font-weight="600">
            @foreach ($lines as $i => $line)
                <tspan x="14" y="{{ 128 - (count($lines) - 1 - $i) * 14 }}">{{ $line }}</tspan>
            @endforeach
        </text>
        <rect x="14" y="138" width="{{ 8 + strlen($label) * 5.2 }}" height="14" rx="7" fill="#fff"/>
        <text x="18" y="148.5" fill="{{ $c }}" font-family="Figtree, system-ui, sans-serif" font-size="8.5" font-weight="600">{{ $label }}</text>
    </svg>
</span>
