<x-admin-layout title="Modul">
    <x-slot name="actions">
        <a href="{{ route('admin.modules.create') }}" class="admin-btn">Tambah modul</a>
    </x-slot>

    <form method="GET" class="mb-4 flex flex-wrap items-end gap-3 text-sm">
        <label class="grid gap-1">Kelas
            <select name="grade" class="rounded-md border-gray-300 text-sm">
                <option value="">Semua</option>
                @foreach (\App\Models\Subject::GRADES as $g)
                    <option value="{{ $g }}" @selected(request('grade') == $g)>Kelas {{ $g }}</option>
                @endforeach
            </select>
        </label>
        <label class="grid gap-1">Mata pelajaran
            <select name="subject_id" class="rounded-md border-gray-300 text-sm">
                <option value="">Semua</option>
                @foreach ($subjects as $s)
                    <option value="{{ $s->id }}" @selected(request('subject_id') == $s->id)>{{ $s->name }}</option>
                @endforeach
            </select>
        </label>
        <button class="admin-btn">Saring</button>
    </form>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="admin-table">
            <thead><tr><th>Kelas</th><th>Mata pelajaran</th><th>Urutan</th><th>Judul</th><th></th></tr></thead>
            <tbody>
                @forelse ($modules as $module)
                    <tr>
                        <td>{{ $module->grade }}</td>
                        <td>{{ $module->subject->name }}</td>
                        <td>{{ $module->position }}</td>
                        <td><a class="admin-link" href="{{ route('modules.show', $module) }}" target="_blank">{{ $module->title }}</a></td>
                        <td class="text-right whitespace-nowrap">
                            <a href="{{ route('admin.modules.edit', $module) }}" class="admin-link">Ubah</a>
                            <form method="POST" action="{{ route('admin.modules.destroy', $module) }}" class="inline" onsubmit="return confirm('Hapus modul ini beserta PDF dan soalnya?')">
                                @csrf @method('DELETE')
                                <button class="admin-link text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-gray-500">Belum ada modul.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $modules->links() }}</div>
</x-admin-layout>
