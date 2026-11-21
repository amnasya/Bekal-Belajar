<x-guest-layout title="Daftar">
    <div class="auth-head">
        <h1>Daftar gratis</h1>
        <p class="t-small muted">Sudah punya akun? <a class="link" href="{{ route('login') }}">Masuk</a></p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="auth-form">
        @csrf

        <fieldset class="field role-pick">
            <legend class="auth-label">Saya mendaftar sebagai</legend>
            <div class="role-pick__grid">
                @foreach (['parent' => ['Orang tua', 'Catat progres dan hasil kuis anak'], 'teacher' => ['Guru', 'Susun dan cetak lembar kerja']] as $value => [$label, $hint])
                    <label class="role-pick__option">
                        <input type="radio" name="role" value="{{ $value }}" @checked(old('role', 'parent') === $value) required>
                        <span><strong>{{ $label }}</strong><span class="t-small muted">{{ $hint }}</span></span>
                    </label>
                @endforeach
            </div>
            <x-input-error :messages="$errors->get('role')" />
        </fieldset>

        <div class="field">
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="field">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="field">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="field">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <div class="btn-row">
            <x-primary-button>Buat akun</x-primary-button>
        </div>
    </form>
</x-guest-layout>
