@props(['title' => 'Panel Admin'])
@php
    $links = [
        'admin.dashboard' => 'Ringkasan',
        'admin.subjects.index' => 'Mata pelajaran',
        'admin.modules.index' => 'Modul',
        'admin.questions.index' => 'Bank soal',
        'admin.users.index' => 'Pengguna',
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · Admin {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 antialiased">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-6 gap-y-2 px-4 py-3">
            <a href="{{ route('admin.dashboard') }}" class="font-semibold">Admin</a>
            <nav class="flex flex-wrap gap-4 text-sm">
                @foreach ($links as $route => $label)
                    @if (Route::has($route))
                        <a href="{{ route($route) }}" @class(['font-semibold text-gray-900' => request()->routeIs(str_replace('.index', '.*', $route)), 'text-gray-600 hover:text-gray-900' => ! request()->routeIs(str_replace('.index', '.*', $route))])>{{ $label }}</a>
                    @endif
                @endforeach
            </nav>
            <div class="ms-auto flex items-center gap-4 text-sm">
                <a href="{{ url('/') }}" class="text-gray-600 hover:text-gray-900">Lihat situs</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-gray-600 hover:text-gray-900">Keluar</button></form>
            </div>
        </div>
    </header>
    <main class="mx-auto max-w-6xl px-4 py-6">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-xl font-semibold">{{ $title }}</h1>
            {{ $actions ?? '' }}
        </div>
        @if (session('status'))
            <div class="mb-4 rounded-md bg-green-50 px-4 py-2 text-sm text-green-800">{{ session('status') }}</div>
        @endif
        @if ($errors->has('user'))
            <div class="mb-4 rounded-md bg-red-50 px-4 py-2 text-sm text-red-800">{{ $errors->first('user') }}</div>
        @endif
        {{ $slot }}
    </main>
</body>
</html>
