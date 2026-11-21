<x-admin-layout :title="$user->exists ? 'Ubah pengguna' : 'Tambah pengguna'">
    <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="admin-form">
        @csrf
        @if ($user->exists) @method('PUT') @endif

        <label>Nama
            <input name="name" value="{{ old('name', $user->name) }}" required>
        </label>
        <x-input-error :messages="$errors->get('name')" />

        <label>Email
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
        </label>
        <x-input-error :messages="$errors->get('email')" />

        <label>Kata sandi @if ($user->exists)<span class="text-gray-500">(kosongkan bila tidak diubah)</span>@endif
            <input type="password" name="password" @required(! $user->exists) autocomplete="new-password">
        </label>
        <x-input-error :messages="$errors->get('password')" />

        <label>Peran
            <select name="role">
                @foreach (\App\Models\User::ROLE_LABELS as $value => $label)
                    <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <x-input-error :messages="$errors->get('role')" />

        <div class="flex gap-3">
            <button class="admin-btn">Simpan</button>
            <a href="{{ route('admin.users.index') }}" class="admin-link">Batal</a>
        </div>
    </form>
</x-admin-layout>
