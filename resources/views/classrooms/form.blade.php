<x-site-layout :title="$classroom->exists ? 'Ubah kelas' : 'Buat kelas'">
    <div class="app-page">
        <div class="wrap narrow-wrap">
            <div class="app-page__head">
                <h1>{{ $classroom->exists ? 'Ubah '.$classroom->name : 'Buat kelas' }}</h1>
                <p class="t-lead">Kode gabung dibuat otomatis. Orang tua hanya bisa memasukkan anak yang kelasnya sama.</p>
            </div>

            <form method="POST" class="form-card" action="{{ $classroom->exists ? route('classrooms.update', $classroom) : route('classrooms.store') }}" novalidate>
                @csrf
                @if ($classroom->exists) @method('PUT') @endif

                <div class="field">
                    <label for="name">Nama kelas</label>
                    <input id="name" name="name" value="{{ old('name', $classroom->name) }}" maxlength="60" placeholder="Contoh: Kelas 3A" autocomplete="off" required
                           @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                    @error('name')<p class="field__error" id="name-error">{{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label for="grade">Tingkat</label>
                    <select id="grade" name="grade" @error('grade') aria-invalid="true" aria-describedby="grade-error" @enderror>
                        @foreach (\App\Models\Subject::GRADES as $g)
                            <option value="{{ $g }}" @selected((int) old('grade', $classroom->grade) === $g)>Kelas {{ $g }}</option>
                        @endforeach
                    </select>
                    @error('grade')<p class="field__error" id="grade-error">{{ $message }}</p>@enderror
                </div>

                <div class="btn-row">
                    <button class="btn btn--primary" type="submit">{{ $classroom->exists ? 'Simpan perubahan' : 'Buat kelas' }}</button>
                    <a class="btn btn--secondary" href="{{ $classroom->exists ? route('classrooms.show', $classroom) : route('classrooms.index') }}">Batal</a>
                </div>
            </form>

            @if ($classroom->exists)
                <form method="POST" action="{{ route('classrooms.destroy', $classroom) }}" style="margin-top: var(--s-6)"
                      onsubmit="return confirm({{ \Illuminate\Support\Js::from('Hapus '.$classroom->name.' beserta semua tugasnya? Progres anak tidak ikut terhapus.') }})">
                    @csrf @method('DELETE')
                    <button class="link link--danger" type="submit">Hapus kelas ini</button>
                </form>
            @endif
        </div>
    </div>
</x-site-layout>
