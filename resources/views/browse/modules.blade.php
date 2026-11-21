<x-site-layout :title="$subject->name.' kelas '.$grade">
    <div class="app-page">
        <div class="wrap">
            <div class="app-page__head">
                <nav class="crumbs" aria-label="Lokasi">
                    <a href="{{ route('grades') }}">Beranda</a><span aria-hidden="true">/</span>
                    <a href="{{ route('browse.subjects', $grade) }}">Kelas {{ $grade }}</a><span aria-hidden="true">/</span>
                    <span>{{ $subject->name }}</span>
                </nav>
                <h1>{{ $subject->name }} kelas {{ $grade }}</h1>
                <p class="t-lead">{{ $modules->count() }} modul. Buka satu, baca PDF-nya, lalu coba kuisnya.</p>
                @if ($child)
                    <p class="t-small muted">Progres yang tampil milik {{ $child->name }}.</p>
                @endif
            </div>

            @if ($modules->isEmpty())
                <p class="empty-note">Belum ada modul untuk {{ $subject->name }} kelas {{ $grade }}. Modul baru ditambahkan lewat panel admin.</p>
            @else
                <ol class="module-list">
                    @foreach ($modules as $module)
                        <li class="module-row">
                            <span class="module-row__num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <a class="module-row__title" href="{{ route('modules.show', $module) }}">{{ $module->title }}</a>
                            <span class="module-row__state">
                                @if ($child && isset($progress[$module->id]))
                                    @if ($progress[$module->id]['studied'])<span class="state-pill">Dipelajari</span>@endif
                                    @if ($progress[$module->id]['stars'] !== null)<span>{{ $progress[$module->id]['stars'] }} bintang</span>@endif
                                @endif
                            </span>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </div>
</x-site-layout>
