@props(['title' => null, 'description' => null, 'ground' => null])
@php
    $appName = config('app.name');
    $pageTitle = $title ? "{$title} · {$appName}" : "{$appName}: modul belajar SD kelas 1-6 untuk orang tua dan guru";
    $pageDescription = $description ?? 'Modul PDF, kuis interaktif, dan lembar kerja untuk SD kelas 1 sampai 6, dipakai orang tua di rumah dan guru di kelas.';
    $user = auth()->user();
@endphp
<!DOCTYPE html>
<html lang="id" data-type="software" data-radius="round" data-buttons="pill" data-motion="on" @if($ground) data-ground="{{ $ground }}" @endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="page-type" content="software">
    <meta name="site-kind" content="software">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('share.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#f7f9f8">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gabarito:wght@400..700&family=Figtree:wght@400..600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('assets/system.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/ui/cards.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/motion/motion.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/icons/icon.css') }}">
    @include('partials.tokens')
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <script>document.documentElement.classList.add('m-enter');setTimeout(()=>document.documentElement.classList.add('m-enter-done'),700)</script>
    {{ $head ?? '' }}
</head>
<body>
<header class="nav">
    <div class="wrap nav__bar">
        <a class="skip-link" href="#top">Langsung ke isi</a>
        <a class="nav__logo" href="{{ route('grades') }}"><span class="mark" data-mark="ring" aria-hidden="true"></span>{{ $appName }}</a>
        <nav class="nav__links" aria-label="Utama">
            <div class="nav__item">
                <a class="nav__link" href="{{ route('grades') }}#kelas">Kelas <svg class="chev" viewBox="0 0 12 12" aria-hidden="true"><path d="M3 4.5l3 3 3-3" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                <div class="nav__menu">
                    <div class="wrap grid">
                        @foreach (\App\Models\Subject::GRADES as $g)
                            <div class="menu-col span-3">
                                <p class="t-label">Kelas {{ $g }}</p>
                                <a href="{{ route('browse.subjects', $g) }}">Semua pelajaran<span>Pilih mata pelajaran kelas {{ $g }}</span></a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @if ($user?->isParent())
                <div class="nav__item"><a class="nav__link" href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>Dasbor</a></div>
                @if (Route::has('children.index'))
                    <div class="nav__item"><a class="nav__link" href="{{ route('children.index') }}" @if(request()->routeIs('children.*')) aria-current="page" @endif>Anak</a></div>
                @endif
            @endif
            @if ($user?->isTeacher())
                <div class="nav__item"><a class="nav__link" href="{{ route('classrooms.index') }}" @if(request()->routeIs('classrooms.*', 'assignments.*')) aria-current="page" @endif>Kelas saya</a></div>
            @endif
            @if ($user?->isTeacher() && Route::has('worksheets.index'))
                <div class="nav__item"><a class="nav__link" href="{{ route('worksheets.index') }}" @if(request()->routeIs('worksheets.*')) aria-current="page" @endif>Lembar kerja</a></div>
            @endif
            @if ($user && ! $user->isAdmin() && Route::has('bookmarks.index'))
                <div class="nav__item"><a class="nav__link" href="{{ route('bookmarks.index') }}" @if(request()->routeIs('bookmarks.*')) aria-current="page" @endif>Simpanan</a></div>
            @endif
            @if ($user?->isAdmin())
                <div class="nav__item"><a class="nav__link" href="{{ route('admin.dashboard') }}">Admin</a></div>
            @endif
        </nav>
        <div class="nav__actions">
            @auth
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="nav__link nav__link--button" type="submit">Keluar</button></form>
                <a class="btn btn--primary" href="{{ route('profile.edit') }}">Akun saya</a>
            @else
                <a class="nav__link" href="{{ route('login') }}">Masuk</a>
                <a class="btn btn--primary" href="{{ route('register') }}">Daftar gratis</a>
            @endauth
        </div>
        <button class="nav__toggle" type="button" aria-expanded="false" aria-label="Menu">
            <svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><path d="M2 5h14M2 13h14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
        </button>
    </div>
</header>

<main id="top">
    {{ $slot }}
</main>

@isset($closing)
    {{ $closing }}
@else
<footer class="app-footer">
    <div class="wrap app-footer__row">
        <a class="nav__logo" href="{{ route('grades') }}"><span class="mark" data-mark="ring" aria-hidden="true"></span>{{ $appName }}</a>
        <p class="t-small muted">© {{ now()->year }} {{ $appName }} · Proyek akhir Pemrograman Web</p>
    </div>
</footer>
@endisset

<script type="module" src="{{ asset('assets/system.js') }}"></script>
<script type="module" src="{{ asset('assets/motion/motion.js') }}"></script>
{{ $scripts ?? '' }}
</body>
</html>
