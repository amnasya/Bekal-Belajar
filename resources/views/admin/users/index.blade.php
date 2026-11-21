<x-admin-layout title="Pengguna">
    <x-slot name="actions">
        <a href="{{ route('admin.users.create') }}" class="admin-btn">Tambah pengguna</a>
    </x-slot>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="admin-table">
            <thead>
                <tr><th>Nama</th><th>Email</th><th>Peran</th><th></th></tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->roleLabel() }}</td>
                        <td class="text-right whitespace-nowrap">
                            <a href="{{ route('admin.users.edit', $user) }}" class="admin-link">Ubah</a>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                @csrf @method('DELETE')
                                <button class="admin-link text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
</x-admin-layout>
