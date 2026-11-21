<x-guest-layout title="Masuk">
    <div class="auth-head">
        <h1>Masuk</h1>
        <p class="t-small muted">Belum punya akun? <a class="link" href="{{ route('register') }}">Daftar gratis</a></p>
    </div>

    <x-auth-session-status :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="auth-form">
        @csrf

        <div class="field">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="field">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <label for="remember_me" class="check-row">
            <input id="remember_me" type="checkbox" name="remember">
            {{ __('Remember me') }}
        </label>

        <div class="btn-row">
            <x-primary-button>{{ __('Log in') }}</x-primary-button>
            @if (Route::has('password.request'))
                <a class="link" href="{{ route('password.request') }}">{{ __('Forgot your password?') }}</a>
            @endif
        </div>
    </form>
</x-guest-layout>
