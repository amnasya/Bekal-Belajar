<x-site-layout :title="'Kelas '.$grade">
    <div class="app-page">
        <div class="wrap">
            <div class="app-page__head">
                <nav class="crumbs" aria-label="Lokasi"><a href="{{ route('grades') }}">Beranda</a><span aria-hidden="true">/</span><span>Kelas {{ $grade }}</span></nav>
                <h1>Mata pelajaran kelas {{ $grade }}</h1>
            </div>

            <div class="cover-grid">
                @foreach ($subjects as $subject)
                    <a class="cover-card" href="{{ route('browse.modules', [$grade, $subject]) }}">
                        <x-subject-cover :subject="$subject" :grade="$grade" />
                        <span class="cover-card__name">{{ $subject->name }}</span>
                        <span class="cover-card__meta">{{ $subject->modules_count }} modul</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</x-site-layout>
