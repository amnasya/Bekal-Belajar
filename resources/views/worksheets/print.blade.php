<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $worksheet->title }} · Lembar kerja</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..700&family=Figtree:wght@400..600&display=swap" rel="stylesheet">
    <style>
        :root { --ink: #06525c; --line: #d5dfdc; --bg: #f7f9f8; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #e9eeec; color: #1b2a2c; font: 16px/1.6 "Figtree", system-ui, sans-serif; }
        .toolbar { position: sticky; top: 0; display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between;
            padding: 12px max(16px, calc(50% - 400px)); background: var(--bg); border-bottom: 1px solid var(--line); }
        .toolbar a, .toolbar button { display: inline-flex; align-items: center; min-height: 44px; padding: 0 20px; border-radius: 999px; border: 1px solid var(--line);
            background: #fff; color: var(--ink); font: 500 15px/1 "Figtree", sans-serif; text-decoration: none; cursor: pointer; }
        .toolbar .primary { background: var(--ink); color: #fff; border-color: var(--ink); }
        .toolbar__status { color: var(--ink); font-size: 14px; }
        .paper { width: min(100% - 32px, 794px); margin: 24px auto 64px; padding: 56px 64px; background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        @include('worksheets._sheet-css')
        @media print {
            body { background: #fff; }
            .toolbar { display: none; }
            .paper { width: auto; margin: 0; padding: 0; box-shadow: none; }
            @page { size: A4; margin: 18mm 16mm; }
        }
        @media (max-width: 639px) { .paper { padding: 28px 20px; } }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('worksheets.index') }}">← Semua lembar kerja</a>
        @if (session('status'))<span class="toolbar__status" role="status">{{ session('status') }}</span>@endif
        <span style="display:flex; gap:8px; flex-wrap:wrap">
            <a href="{{ route('worksheets.edit', $worksheet) }}">Ubah</a>
            <a href="{{ route('worksheets.pdf', $worksheet) }}">Unduh PDF</a>
            <button type="button" class="primary" onclick="window.print()">Cetak</button>
        </span>
    </div>
    <main class="paper">
        @include('worksheets._sheet')
    </main>
</body>
</html>
