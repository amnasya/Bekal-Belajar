<x-admin-layout title="Mata pelajaran">
    <x-slot name="actions">
        <a href="{{ route('admin.subjects.create') }}" class="admin-btn">Tambah mata pelajaran</a>
    </x-slot>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="admin-table">
            <thead><tr><th>Urutan</th><th>Nama</th><th>Mulai kelas</th><th>Modul</th><th></th></tr></thead>
            <tbody>
                @foreach ($subjects as $subject)
                    <tr>
                        <td>{{ $subject->position }}</td>
                        <td><span class="inline-block h-3 w-3 rounded-full align-middle" style="background: {{ $subject->color }}"></span> {{ $subject->name }}</td>
                        <td>{{ $subject->min_grade }}</td>
                        <td>{{ $subject->modules_count }}</td>
                        <td class="text-right whitespace-nowrap">
                            <a href="{{ route('admin.subjects.edit', $subject) }}" class="admin-link">Ubah</a>
                            <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}" class="inline" onsubmit="return confirm('Hapus mata pelajaran ini beserta semua modulnya?')">
                                @csrf @method('DELETE')
                                <button class="admin-link text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-admin-layout>
