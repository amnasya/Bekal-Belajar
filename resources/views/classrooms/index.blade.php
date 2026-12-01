<x-site-layout title="Kelas saya">
    <div class="app-page">
        <div class="wrap">
            <div class="app-page__head">
                <h1>Kelas saya</h1>
                <p class="t-lead">Buat kelas, bagikan kodenya ke orang tua murid, lalu pantau hasil kuis dan beri tugas modul.</p>
            </div>

            @if (session('status'))
                <p class="flash" role="status">{{ session('status') }}</p>
            @endif

            @if ($classrooms->isEmpty())
                <p class="empty-note">Belum ada kelas. Buat kelas pertama, lalu orang tua memasukkan kodenya di halaman Anak.</p>
            @else
                <ul class="child-list">
                    @foreach ($classrooms as $room)
                        <li class="child-row">
                            <div>
                                <p class="child-row__name">{{ $room->name }}</p>
                                <p class="t-small muted">Kelas {{ $room->grade }} · {{ $room->children_count }} murid · {{ $room->assignments_count }} tugas</p>
                            </div>
                            <div class="child-row__actions">
                                <span class="join-code" aria-label="Kode kelas {{ $room->code }}">{{ $room->code }}</span>
                                <a class="btn btn--secondary btn--sm" href="{{ route('classrooms.show', $room) }}">Buka kelas</a>
                                <a class="link" href="{{ route('classrooms.edit', $room) }}">Ubah</a>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="btn-row" style="margin-top: var(--s-6)">
                <a class="btn btn--primary" href="{{ route('classrooms.create') }}">Buat kelas</a>
            </div>
        </div>
    </div>
</x-site-layout>
