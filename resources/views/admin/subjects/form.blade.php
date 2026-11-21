<x-admin-layout :title="$subject->exists ? 'Ubah mata pelajaran' : 'Tambah mata pelajaran'">
    <form method="POST" action="{{ $subject->exists ? route('admin.subjects.update', $subject) : route('admin.subjects.store') }}" class="admin-form">
        @csrf
        @if ($subject->exists) @method('PUT') @endif

        <label>Nama <input name="name" value="{{ old('name', $subject->name) }}" required></label>
        <x-input-error :messages="$errors->get('name')" />

        <label>Slug (untuk alamat web) <input name="slug" value="{{ old('slug', $subject->slug) }}" required></label>
        <x-input-error :messages="$errors->get('slug')" />

        <label>Warna sampul <input type="color" name="color" value="{{ old('color', $subject->color) }}" class="h-10 w-20"></label>
        <x-input-error :messages="$errors->get('color')" />

        <label>Ikon sampul
            <select name="icon">
                @foreach (\App\Models\Subject::ICONS as $icon)
                    <option value="{{ $icon }}" @selected(old('icon', $subject->icon) === $icon)>{{ $icon }}</option>
                @endforeach
            </select>
        </label>
        <x-input-error :messages="$errors->get('icon')" />

        <label>Mulai dari kelas
            <select name="min_grade">
                @foreach (\App\Models\Subject::GRADES as $g)
                    <option value="{{ $g }}" @selected((int) old('min_grade', $subject->min_grade) === $g)>Kelas {{ $g }}</option>
                @endforeach
            </select>
        </label>
        <x-input-error :messages="$errors->get('min_grade')" />

        <label>Urutan tampil <input type="number" name="position" min="0" max="255" value="{{ old('position', $subject->position) }}"></label>

        <div class="flex gap-3">
            <button class="admin-btn">Simpan</button>
            <a href="{{ route('admin.subjects.index') }}" class="admin-link">Batal</a>
        </div>
    </form>
</x-admin-layout>
