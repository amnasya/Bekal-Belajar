<x-site-layout title="Lembar kerja">
    <div class="app-page">
        <div class="wrap">
            <div class="app-page__head">
                <h1>Lembar kerja</h1>
                <p class="t-lead">Susun soal dari bank soal, atur urutannya, lalu cetak atau unduh sebagai PDF untuk kelas Anda.</p>
            </div>

            @if (session('status'))
                <p class="flash" role="status">{{ session('status') }}</p>
            @endif

            @if ($worksheets->isEmpty())
                <p class="empty-note">Belum ada lembar kerja. Buat yang pertama dari soal-soal yang sudah ada.</p>
            @else
                <ul class="child-list">
                    @foreach ($worksheets as $sheet)
                        <li class="child-row">
                            <div>
                                <p class="child-row__name">{{ $sheet->title }}</p>
                                <p class="t-small muted">{{ $sheet->questions_count }} soal · diperbarui {{ $sheet->updated_at->translatedFormat('j F Y') }}{{ $sheet->show_key ? ' · dengan kunci jawaban' : '' }}</p>
                            </div>
                            <div class="child-row__actions">
                                <a class="btn btn--secondary btn--sm" href="{{ route('worksheets.print', $sheet) }}">Cetak</a>
                                <a class="link" href="{{ route('worksheets.pdf', $sheet) }}">Unduh PDF</a>
                                <a class="link" href="{{ route('worksheets.edit', $sheet) }}">Ubah</a>
                                <form method="POST" action="{{ route('worksheets.destroy', $sheet) }}" onsubmit="return confirm('Hapus lembar kerja ini?')">
                                    @csrf @method('DELETE')
                                    <button class="link link--danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="btn-row" style="margin-top: var(--s-6)">
                <a class="btn btn--primary" href="{{ route('worksheets.create') }}">Buat lembar kerja</a>
            </div>
        </div>
    </div>
</x-site-layout>
