{{-- Breeze auth pages (login, register, password) inside the site's own layout. --}}
<x-site-layout :title="$attributes->get('title')">
    <div class="app-page">
        <div class="wrap auth-wrap">
            <div class="form-card auth-card">
                {{ $slot }}
            </div>
        </div>
    </div>
</x-site-layout>
