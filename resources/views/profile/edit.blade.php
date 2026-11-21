<x-app-layout>
    <x-slot name="header">
        <h1>Akun saya</h1>
        <p class="t-small muted">Masuk sebagai {{ auth()->user()->roleLabel() }}.</p>
    </x-slot>

    <div class="account-sections">
        <section class="form-card">
            @include('profile.partials.update-profile-information-form')
        </section>

        <section class="form-card">
            @include('profile.partials.update-password-form')
        </section>

        <section class="form-card">
            @include('profile.partials.delete-user-form')
        </section>
    </div>
</x-app-layout>
