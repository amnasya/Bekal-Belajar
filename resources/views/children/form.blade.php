<x-site-layout :title="$child->exists ? 'Ubah data anak' : 'Tambah anak'">
    <div class="app-page">
        <div class="wrap narrow-wrap">
            <div class="app-page__head">
                <h1>{{ $child->exists ? 'Ubah data '.$child->name : 'Tambah anak' }}</h1>
                <p class="t-lead">Cukup nama panggilan dan kelas. Kami tidak meminta data pribadi lain.</p>
            </div>

            <form method="POST" class="form-card" action="{{ $child->exists ? route('children.update', $child) : route('children.store') }}" novalidate>
                @csrf
                @if ($child->exists) @method('PUT') @endif

                <div class="field">
                    <label for="name">Nama panggilan</label>
                    <input id="name" name="name" value="{{ old('name', $child->name) }}" maxlength="50" autocomplete="off" required
                           @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                    @error('name')<p class="field__error" id="name-error">{{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label for="grade">Kelas</label>
                    <select id="grade" name="grade" @error('grade') aria-invalid="true" aria-describedby="grade-error" @enderror>
                        @foreach (\App\Models\Subject::GRADES as $g)
                            <option value="{{ $g }}" @selected((int) old('grade', $child->grade) === $g)>Kelas {{ $g }}</option>
                        @endforeach
                    </select>
                    @error('grade')<p class="field__error" id="grade-error">{{ $message }}</p>@enderror
                </div>

                <div class="btn-row">
                    <button class="btn btn--primary" type="submit">{{ $child->exists ? 'Simpan perubahan' : 'Tambah anak' }}</button>
                    <a class="btn btn--secondary" href="{{ route('children.index') }}">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-site-layout>
