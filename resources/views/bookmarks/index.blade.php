<x-site-layout title="Simpanan">
    <div class="app-page">
        <div class="wrap">
            <div class="app-page__head">
                <h1>Modul yang disimpan</h1>
            </div>

            @if (session('status'))
                <p class="flash" role="status">{{ session('status') }}</p>
            @endif

            @if ($bookmarks->isEmpty())
                <p class="empty-note">Belum ada modul yang disimpan. Tekan "Simpan modul" di halaman modul mana pun.</p>
            @else
                <ol class="module-list">
                    @foreach ($bookmarks as $bookmark)
                        <li class="module-row">
                            <span class="module-row__num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <a class="module-row__title" href="{{ route('modules.show', $bookmark->module) }}">{{ $bookmark->module->title }}</a>
                            <span class="module-row__state">{{ $bookmark->module->subject->name }} · kelas {{ $bookmark->module->grade }}</span>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </div>
</x-site-layout>
