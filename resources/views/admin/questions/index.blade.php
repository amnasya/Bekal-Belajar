<x-admin-layout title="Bank soal">
    <x-slot name="actions">
        <a href="{{ route('admin.questions.create', ['module_id' => request('module_id')]) }}" class="admin-btn">Tambah soal</a>
    </x-slot>

    <form method="GET" class="mb-4 flex flex-wrap items-end gap-3 text-sm">
        <label class="grid gap-1">Modul
            <select name="module_id" class="rounded-md border-gray-300 text-sm">
                <option value="">Semua modul</option>
                @foreach ($modules as $m)
                    <option value="{{ $m->id }}" @selected(request('module_id') == $m->id)>Kelas {{ $m->grade }} · {{ $m->subject->name }} · {{ $m->title }}</option>
                @endforeach
            </select>
        </label>
        <button class="admin-btn">Saring</button>
    </form>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="admin-table">
            <thead><tr><th>Soal</th><th>Tipe</th><th>Kesulitan</th><th>Modul</th><th></th></tr></thead>
            <tbody>
                @forelse ($questions as $question)
                    <tr>
                        <td class="max-w-md">{{ \Illuminate\Support\Str::limit($question->body, 90) }}</td>
                        <td>{{ $question->typeLabel() }}</td>
                        <td>{{ $question->difficultyLabel() }}</td>
                        <td>Kelas {{ $question->module->grade }} · {{ $question->module->subject->name }} · {{ $question->module->title }}</td>
                        <td class="text-right whitespace-nowrap">
                            <a href="{{ route('admin.questions.edit', $question) }}" class="admin-link">Ubah</a>
                            <form method="POST" action="{{ route('admin.questions.destroy', $question) }}" class="inline" onsubmit="return confirm('Hapus soal ini?')">
                                @csrf @method('DELETE')
                                <button class="admin-link text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-gray-500">Belum ada soal.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $questions->links() }}</div>
</x-admin-layout>
