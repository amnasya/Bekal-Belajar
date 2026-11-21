<x-site-layout title="Anak">
    <div class="app-page">
        <div class="wrap">
            <div class="app-page__head">
                <h1>Anak yang belajar di sini</h1>
                <p class="t-lead">Pilih satu anak sebelum belajar, supaya ceklis modul dan hasil kuis tercatat atas namanya.</p>
            </div>

            @if (session('status'))
                <p class="flash" role="status">{{ session('status') }}</p>
            @endif

            @if ($children->isEmpty())
                <p class="empty-note">Belum ada anak. Tambahkan nama panggilan dan kelasnya untuk mulai mencatat progres.</p>
            @else
                <ul class="child-list">
                    @foreach ($children as $child)
                        <li class="child-row @if ($child->id === $activeId) is-active @endif">
                            <div>
                                <p class="child-row__name">{{ $child->name }}</p>
                                <p class="t-small muted">Kelas {{ $child->grade }} · {{ $child->attempts_count }} kuis dikerjakan</p>
                            </div>
                            <div class="child-row__actions">
                                @if ($child->id === $activeId)
                                    <span class="state-pill">Sedang belajar</span>
                                @else
                                    <form method="POST" action="{{ route('children.activate', $child) }}">@csrf
                                        <button class="btn btn--secondary btn--sm" type="submit">Belajar bersama {{ $child->name }}</button>
                                    </form>
                                @endif
                                <a class="link" href="{{ route('children.edit', $child) }}">Ubah</a>
                                <form method="POST" action="{{ route('children.destroy', $child) }}" onsubmit="return confirm({{ \Illuminate\Support\Js::from('Hapus '.$child->name.' beserta semua progresnya?') }})">
                                    @csrf @method('DELETE')
                                    <button class="link link--danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="btn-row" style="margin-top: var(--s-6)">
                <a class="btn btn--primary" href="{{ route('children.create') }}">Tambah anak</a>
            </div>
        </div>
    </div>
</x-site-layout>
