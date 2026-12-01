<x-site-layout :title="$classroom->name">
    <div class="app-page">
        <div class="wrap">
            <div class="app-page__head">
                <nav class="crumbs" aria-label="Lokasi">
                    <a href="{{ route('classrooms.index') }}">Kelas saya</a>
                </nav>
                <h1>{{ $classroom->name }}</h1>
                <div class="join-banner">
                    <div>
                        <p class="t-label muted">Kode gabung untuk orang tua</p>
                        <p class="join-code join-code--lg">{{ $classroom->code }}</p>
                    </div>
                    <p class="t-small muted">Orang tua membuka halaman <strong>Anak</strong>, lalu memasukkan kode ini. Hanya anak kelas {{ $classroom->grade }} yang bisa bergabung.</p>
                    <a class="link" href="{{ route('classrooms.edit', $classroom) }}">Ubah kelas</a>
                </div>
            </div>

            @if (session('status'))
                <p class="flash" role="status">{{ session('status') }}</p>
            @endif

            <section aria-labelledby="murid-h">
                <h2 id="murid-h">Murid ({{ $roster->count() }})</h2>
                @if ($roster->isEmpty())
                    <p class="empty-note">Belum ada murid. Bagikan kode {{ $classroom->code }} ke orang tua.</p>
                @else
                    <div class="roster" role="table" aria-label="Hasil murid">
                        <div class="roster-row roster-row--head" role="row">
                            <span role="columnheader">Nama</span>
                            <span role="columnheader">Kuis</span>
                            <span role="columnheader">Rata-rata</span>
                            <span role="columnheader">Tugas selesai</span>
                            <span role="columnheader">Terakhir aktif</span>
                            <span role="columnheader"><span class="sr-only">Tindakan</span></span>
                        </div>
                        @foreach ($roster as $row)
                            <div class="roster-row" role="row">
                                <span role="cell" class="roster-row__name">{{ $row->child->name }}</span>
                                <span role="cell"><span class="roster-row__label">Kuis </span>{{ $row->quizCount }}</span>
                                <span role="cell"><span class="roster-row__label">Rata-rata </span>{{ $row->average === null ? '–' : $row->average }}</span>
                                <span role="cell"><span class="roster-row__label">Tugas </span>{{ $row->assignmentsDone }}/{{ $assignments->count() }}</span>
                                <span role="cell" class="muted"><span class="roster-row__label">Aktif </span>{{ $row->lastActive ? $row->lastActive->translatedFormat('j M Y') : 'Belum pernah' }}</span>
                                <span role="cell">
                                    <form method="POST" action="{{ route('classrooms.children.destroy', [$classroom, $row->child]) }}"
                                          onsubmit="return confirm({{ \Illuminate\Support\Js::from('Keluarkan '.$row->child->name.' dari kelas ini?') }})">
                                        @csrf @method('DELETE')
                                        <button class="link link--danger" type="submit">Keluarkan</button>
                                    </form>
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section aria-labelledby="sulit-h" class="dash-section">
                <h2 id="sulit-h">Soal paling sulit</h2>
                <p class="t-small muted section-note">Dari jawaban kuis murid kelas ini. Latihan ulang tidak dihitung.</p>
                @if ($hardQuestions->isEmpty())
                    <p class="empty-note">Belum ada soal yang dijawab salah oleh murid kelas ini.</p>
                @else
                    <ol class="child-list">
                        @foreach ($hardQuestions as $row)
                            @php $m = $row->question->module; @endphp
                            <li class="child-row">
                                <div class="hard-q">
                                    <p class="t-label muted">{{ $m->subject->name }} · {{ $m->title }}</p>
                                    <p class="child-row__name">{{ $row->question->body }}</p>
                                    <p class="t-small muted">{{ $row->wrong }} dari {{ $row->answers }} jawaban salah · {{ $row->childrenWrong }} murid</p>
                                    <span class="meter meter--warn" role="img" aria-label="{{ $row->percent }} persen jawaban salah"><span style="width: {{ $row->percent }}%"></span></span>
                                </div>
                                <div class="child-row__actions">
                                    <span class="state-pill">{{ $row->percent }}% salah</span>
                                    <a class="btn btn--secondary btn--sm" href="{{ route('classrooms.show', [$classroom, 'modul' => $m->id]) }}#tugas-baru">{{ $assignments->contains('module_id', $m->id) ? 'Tugaskan ulang' : 'Jadikan tugas' }}</a>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </section>

            <section aria-labelledby="tugas-h" class="dash-section">
                <h2 id="tugas-h">Tugas</h2>
                @if ($assignments->isEmpty())
                    <p class="empty-note">Belum ada tugas. Pilih modul di bawah supaya murid membaca dan mengerjakan kuisnya.</p>
                @else
                    <ul class="child-list">
                        @foreach ($assignments as $a)
                            @php $done = $results[$a->id]->filter(fn ($r) => \App\Models\Assignment::isDone($r->status))->count(); @endphp
                            <li class="child-row">
                                <div>
                                    <p class="t-label muted">{{ $a->module->subject->name }} · tenggat {{ $a->due_on->translatedFormat('j F Y') }}</p>
                                    <p class="child-row__name">{{ $a->module->title }}</p>
                                    @if ($a->note)<p class="t-small muted">{{ $a->note }}</p>@endif
                                </div>
                                <div class="child-row__actions">
                                    <span class="state-pill">{{ $done }}/{{ $roster->count() }} selesai</span>
                                    <a class="btn btn--secondary btn--sm" href="{{ route('assignments.show', [$classroom, $a]) }}">Lihat rincian</a>
                                    <form method="POST" action="{{ route('assignments.destroy', [$classroom, $a]) }}" onsubmit="return confirm('Hapus tugas ini?')">
                                        @csrf @method('DELETE')
                                        <button class="link link--danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <form method="POST" id="tugas-baru" class="form-card assign-form" action="{{ route('assignments.store', $classroom) }}" novalidate>
                    @csrf
                    <h3>Beri tugas baru</h3>
                    @if ($modules->isEmpty())
                        <p class="t-small muted">Belum ada modul untuk kelas {{ $classroom->grade }}.</p>
                    @else
                        <div class="field">
                            <label for="module_id">Modul</label>
                            <select id="module_id" name="module_id" @error('module_id') aria-invalid="true" aria-describedby="module-error" @enderror>
                                @foreach ($modules->groupBy(fn ($m) => $m->subject->name) as $subjectName => $group)
                                    <optgroup label="{{ $subjectName }}">
                                        @foreach ($group as $m)
                                            <option value="{{ $m->id }}" @selected((int) old('module_id', request('modul')) === $m->id)>{{ $m->title }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('module_id')<p class="field__error" id="module-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="field">
                            <label for="due_on">Tenggat</label>
                            <input id="due_on" type="date" name="due_on" min="{{ now()->toDateString() }}" value="{{ old('due_on', now()->addWeek()->toDateString()) }}"
                                   @error('due_on') aria-invalid="true" aria-describedby="due-error" @enderror>
                            @error('due_on')<p class="field__error" id="due-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="field">
                            <label for="note">Catatan untuk orang tua <span class="muted">(opsional)</span></label>
                            <textarea id="note" name="note" rows="3" maxlength="500" @error('note') aria-invalid="true" aria-describedby="note-error" @enderror>{{ old('note') }}</textarea>
                            @error('note')<p class="field__error" id="note-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="btn-row"><button class="btn btn--primary" type="submit">Beri tugas</button></div>
                    @endif
                </form>
            </section>
        </div>
    </div>
</x-site-layout>
