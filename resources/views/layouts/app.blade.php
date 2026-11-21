{{-- Breeze account pages (profile) inside the site's own layout. --}}
<x-site-layout title="Akun">
    <div class="app-page">
        <div class="wrap narrow-wrap">
            @isset($header)
                <div class="app-page__head">{{ $header }}</div>
            @endisset
            {{ $slot }}
        </div>
    </div>
</x-site-layout>
