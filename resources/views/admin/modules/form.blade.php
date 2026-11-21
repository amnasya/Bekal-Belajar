<x-admin-layout :title="$module->exists ? 'Ubah modul' : 'Tambah modul'">
    <form method="POST" enctype="multipart/form-data" action="{{ $module->exists ? route('admin.modules.update', $module) : route('admin.modules.store') }}" class="admin-form">
        @csrf
        @if ($module->exists) @method('PUT') @endif

        <label>Judul modul <input name="title" value="{{ old('title', $module->title) }}" required></label>
        <x-input-error :messages="$errors->get('title')" />

        <label>Mata pelajaran
            <select name="subject_id" required>
                @foreach ($subjects as $s)
                    <option value="{{ $s->id }}" @selected((int) old('subject_id', $module->subject_id) === $s->id)>{{ $s->name }}</option>
                @endforeach
            </select>
        </label>
        <x-input-error :messages="$errors->get('subject_id')" />

        <label>Kelas
            <select name="grade">
                @foreach (\App\Models\Subject::GRADES as $g)
                    <option value="{{ $g }}" @selected((int) old('grade', $module->grade) === $g)>Kelas {{ $g }}</option>
                @endforeach
            </select>
        </label>
        <x-input-error :messages="$errors->get('grade')" />

        <label>Urutan dalam daftar <input type="number" name="position" min="1" max="999" value="{{ old('position', $module->position) }}" required></label>
        <x-input-error :messages="$errors->get('position')" />

        <label>File PDF @if ($module->exists)<span class="text-gray-500">(kosongkan bila tidak diganti)</span>@endif
            <input type="file" name="pdf" accept="application/pdf" @required(! $module->exists)>
            <span class="text-xs text-gray-500">Maksimal {{ number_format(config('app.max_pdf_kb') / 1024) }} MB.</span>
        </label>
        <x-input-error :messages="$errors->get('pdf')" />

        <div class="flex gap-3">
            <button class="admin-btn">Simpan</button>
            <a href="{{ route('admin.modules.index') }}" class="admin-link">Batal</a>
        </div>
    </form>
</x-admin-layout>
