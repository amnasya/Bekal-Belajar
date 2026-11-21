@php
    $toItem = fn ($q) => ['id' => $q->id, 'body' => $q->body, 'meta' => "Kelas {$q->module->grade} · {$q->module->subject->name} · {$q->typeLabel()} · {$q->difficultyLabel()}"];
@endphp
<x-site-layout :title="$worksheet->exists ? 'Ubah lembar kerja' : 'Buat lembar kerja'">
    <div class="app-page">
        <div class="wrap" x-data="worksheetBuilder({ selected: @js($selected->map($toItem)->values()) })">
            <div class="app-page__head">
                <nav class="crumbs" aria-label="Lokasi"><a href="{{ route('worksheets.index') }}">Lembar kerja</a></nav>
                <h1>{{ $worksheet->exists ? 'Ubah lembar kerja' : 'Buat lembar kerja' }}</h1>
            </div>

            <div class="builder">
                {{-- bank soal --}}
                <section class="builder__bank" aria-labelledby="bank-h">
                    <h2 id="bank-h">Bank soal</h2>
                    <form method="GET" class="builder__filters">
                        <template x-for="q in selected" :key="q.id"><input type="hidden" name="keep[]" :value="q.id"></template>
                        <input type="hidden" name="keep_title" :value="$refs.title?.value">
                        <label>Kelas
                            <select name="grade">
                                <option value="">Semua</option>
                                @foreach (\App\Models\Subject::GRADES as $g)
                                    <option value="{{ $g }}" @selected(($filters['grade'] ?? null) == $g)>Kelas {{ $g }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label>Mata pelajaran
                            <select name="subject_id">
                                <option value="">Semua</option>
                                @foreach ($subjects as $s)
                                    <option value="{{ $s->id }}" @selected(($filters['subject_id'] ?? null) == $s->id)>{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label>Modul
                            <select name="module_id">
                                <option value="">Semua</option>
                                @foreach ($modules as $m)
                                    <option value="{{ $m->id }}" @selected(($filters['module_id'] ?? null) == $m->id)>Kls {{ $m->grade }} · {{ $m->subject->name }} · {{ $m->title }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label>Kesulitan
                            <select name="difficulty">
                                <option value="">Semua</option>
                                @foreach (\App\Models\Question::DIFFICULTIES as $value => $label)
                                    <option value="{{ $value }}" @selected(($filters['difficulty'] ?? null) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                        <button class="btn btn--secondary btn--sm" type="submit">Saring soal</button>
                    </form>

                    @if ($bank->isEmpty())
                        <p class="empty-note">Tidak ada soal yang cocok dengan saringan ini.</p>
                    @else
                        <ul class="bank-list">
                            @foreach ($bank as $q)
                                @php $item = $toItem($q); @endphp
                                <li class="bank-item" :class="{ 'is-picked': has({{ $q->id }}) }">
                                    <div>
                                        <p class="bank-item__body">{{ $q->body }}</p>
                                        <p class="t-small muted">{{ $item['meta'] }}</p>
                                    </div>
                                    <button type="button" class="btn btn--secondary btn--sm" @click="toggle(@js($item))"
                                            x-text="has({{ $q->id }}) ? 'Lepas' : 'Tambah'" :aria-pressed="has({{ $q->id }})">Tambah</button>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                {{-- lembar kerja --}}
                <section class="builder__sheet" aria-labelledby="sheet-h">
                    <h2 id="sheet-h">Isi lembar kerja</h2>
                    <form method="POST" class="form-card" action="{{ $worksheet->exists ? route('worksheets.update', $worksheet) : route('worksheets.store') }}">
                        @csrf
                        @if ($worksheet->exists) @method('PUT') @endif

                        <div class="field">
                            <label for="title">Judul</label>
                            <input id="title" name="title" x-ref="title" value="{{ old('title', $worksheet->title) }}" maxlength="150" required
                                   placeholder="Latihan bilangan kelas 3" @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
                            @error('title')<p class="field__error" id="title-error">{{ $message }}</p>@enderror
                        </div>

                        <label class="check-row">
                            <input type="checkbox" name="show_key" value="1" @checked(old('show_key', $worksheet->show_key))>
                            Sertakan kunci jawaban di halaman terakhir
                        </label>

                        <div class="field">
                            <p class="field__label" id="picked-label"><span x-text="selected.length"></span> soal dipilih. Seret atau pakai panah untuk mengatur urutan.</p>
                            <ol class="picked-list" x-ref="selectedList" aria-labelledby="picked-label">
                                <template x-for="(q, i) in selected" :key="q.id">
                                    <li class="picked-item">
                                        <input type="hidden" name="question_ids[]" :value="q.id">
                                        <span class="quiz__grip" data-handle aria-hidden="true">⋮⋮</span>
                                        <span class="picked-item__num" x-text="i + 1"></span>
                                        <span class="picked-item__body" x-text="q.body"></span>
                                        <span class="quiz__moves">
                                            <button type="button" :aria-label="`Naikkan soal ${i + 1}`" @click="move(i, -1)" :disabled="i === 0">↑</button>
                                            <button type="button" :aria-label="`Turunkan soal ${i + 1}`" @click="move(i, 1)" :disabled="i === selected.length - 1">↓</button>
                                            <button type="button" :aria-label="`Lepas soal ${i + 1}`" @click="toggle(q)">✕</button>
                                        </span>
                                    </li>
                                </template>
                            </ol>
                            <p class="empty-note" x-show="selected.length === 0">Belum ada soal. Tekan "Tambah" di bank soal.</p>
                            @error('question_ids')<p class="field__error">{{ $message }}</p>@enderror
                            @error('question_ids.*')<p class="field__error">{{ $message }}</p>@enderror
                        </div>

                        <div class="btn-row">
                            <button class="btn btn--primary" type="submit" :disabled="selected.length === 0">{{ $worksheet->exists ? 'Simpan dan lihat cetakan' : 'Buat lembar kerja' }}</button>
                            <a class="btn btn--secondary" href="{{ route('worksheets.index') }}">Batal</a>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </div>
</x-site-layout>
