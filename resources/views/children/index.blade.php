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
                                <p class="t-small muted">Kelas {{ $child->grade }} · {{ $child->attempts_count }} kuis dikerjakan · target {{ $child->weekly_goal }} kuis per minggu</p>
                                @if ($child->classrooms->isNotEmpty())
                                    <div class="child-row__rooms">
                                        <span class="t-small muted">Ikut kelas:</span>
                                        @foreach ($child->classrooms as $room)
                                            <span class="room-chip">{{ $room->name }} · {{ $room->user->name ?? 'Guru' }}
                                                <form method="POST" action="{{ route('children.classrooms.destroy', [$child, $room]) }}" style="display:inline"
                                                      onsubmit="return confirm({{ \Illuminate\Support\Js::from('Keluarkan '.$child->name.' dari '.$room->name.'? Guru tidak lagi melihat hasil kuisnya.') }})">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" aria-label="Keluar dari {{ $room->name }}">✕</button>
                                                </form>
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                                @php $joinErrors = (int) old('join_child') === $child->id; @endphp
                                <form method="POST" class="join-form" action="{{ route('children.classrooms.store', $child) }}" novalidate>
                                    @csrf
                                    <input type="hidden" name="join_child" value="{{ $child->id }}">
                                    <label class="sr-only" for="code-{{ $child->id }}">Kode kelas untuk {{ $child->name }}</label>
                                    <input id="code-{{ $child->id }}" name="code" maxlength="20" placeholder="Kode kelas" autocomplete="off"
                                           value="{{ $joinErrors ? old('code') : '' }}"
                                           @if ($joinErrors && $errors->has('code')) aria-invalid="true" aria-describedby="code-error-{{ $child->id }}" @endif>
                                    <button class="btn btn--secondary btn--sm" type="submit">Gabung kelas</button>
                                    @if ($joinErrors && $errors->has('code'))
                                        <p class="field__error" id="code-error-{{ $child->id }}">{{ $errors->first('code') }}</p>
                                    @endif
                                </form>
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
