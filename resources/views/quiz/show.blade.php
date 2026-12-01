<x-site-layout :title="'Kuis '.$module->title">
    <div class="app-page">
        <div class="wrap quiz-wrap">
            <div class="app-page__head">
                <nav class="crumbs" aria-label="Lokasi">
                    <a href="{{ route('browse.modules', [$module->grade, $module->subject]) }}">{{ $module->subject->name }} kelas {{ $module->grade }}</a><span aria-hidden="true">/</span>
                    <a href="{{ route('modules.show', $module) }}">{{ $module->title }}</a>
                </nav>
                <h1>{{ $isRetry ? 'Ulangi soal yang salah' : 'Kuis' }}: {{ $module->title }}</h1>
                @if ($child)
                    <p class="t-small muted">Mengerjakan sebagai <strong>{{ $child->name }}</strong> (kelas {{ $child->grade }}). Hasil disimpan di dasbor.</p>
                @elseif (auth()->user()?->isParent())
                    <p class="t-small muted">Belum memilih anak, jadi hasil tidak disimpan. <a class="link" href="{{ Route::has('children.index') ? route('children.index') : route('dashboard') }}">Pilih atau tambah anak</a>.</p>
                @else
                    <p class="t-small muted">Hasil kuis tidak disimpan. Orang tua yang masuk bisa menyimpan progres anak.</p>
                @endif
            </div>

            @if (empty($questions))
                <p class="empty-note">Tidak ada soal untuk diulang. Semua soal terakhir sudah dijawab benar.</p>
                <div class="btn-row"><a class="btn btn--secondary" href="{{ route('modules.show', $module) }}">Kembali ke modul</a></div>
            @else
            <div class="quiz" x-data="quiz({ questions: @js($questions), answerUrl: @js(route('quiz.answer', $module)), finishUrl: @js(route('quiz.finish', $module)), retry: @js($isRetry) })">

                {{-- playing --}}
                <template x-if="!summary">
                    <div class="quiz__card">
                        <div class="quiz__top">
                            <span class="t-label muted" x-text="`Soal ${index + 1} dari ${questions.length}`"></span>
                            <div class="quiz__bar" role="progressbar" aria-label="Kemajuan kuis" :aria-valuenow="progress" aria-valuemin="0" aria-valuemax="100"><span :style="`width:${progress}%`"></span></div>
                        </div>

                        <p class="quiz__question" tabindex="-1" x-ref="question" x-text="current.body"></p>

                        {{-- pilihan ganda --}}
                        <template x-if="current.type === 'mcq'">
                            <div class="quiz__choices" role="radiogroup" aria-label="Pilihan jawaban">
                                <template x-for="(option, i) in current.options" :key="i">
                                    <button type="button" class="quiz__choice" role="radio" :aria-checked="responses[current.id] === i"
                                            :class="{ 'is-picked': responses[current.id] === i }" :disabled="!!feedback" @click="choose(i)">
                                        <span class="quiz__key" x-text="String.fromCharCode(65 + i)"></span><span x-text="option"></span>
                                    </button>
                                </template>
                            </div>
                        </template>

                        {{-- benar / salah --}}
                        <template x-if="current.type === 'true_false'">
                            <div class="quiz__choices quiz__choices--two" role="radiogroup" aria-label="Benar atau salah">
                                <button type="button" class="quiz__choice" role="radio" :aria-checked="responses[current.id] === true" :class="{ 'is-picked': responses[current.id] === true }" :disabled="!!feedback" @click="choose(true)">Benar</button>
                                <button type="button" class="quiz__choice" role="radio" :aria-checked="responses[current.id] === false" :class="{ 'is-picked': responses[current.id] === false }" :disabled="!!feedback" @click="choose(false)">Salah</button>
                            </div>
                        </template>

                        {{-- isian singkat --}}
                        <template x-if="current.type === 'short_answer'">
                            <div class="field">
                                <label :for="`short-${current.id}`">Jawabanmu</label>
                                <input :id="`short-${current.id}`" type="text" autocomplete="off" class="quiz__input" :disabled="!!feedback"
                                       x-model="responses[current.id]" @keydown.enter.prevent="feedback ? next() : check()">
                            </div>
                        </template>

                        {{-- mencocokkan --}}
                        <template x-if="current.type === 'matching'">
                            <div class="quiz__match">
                                <p class="t-small muted">Geser kotak di kanan (atau pakai tombol panah) supaya sejajar dengan pasangannya di kiri.</p>
                                <div class="quiz__match-grid">
                                    <ol class="quiz__match-left">
                                        <template x-for="left in current.left" :key="left"><li x-text="left"></li></template>
                                    </ol>
                                    <ol class="quiz__match-right" :data-sortable="current.id">
                                        <template x-for="(right, i) in rightOrder[current.id]" :key="right">
                                            <li :data-value="right" :class="{ 'is-locked': !!feedback }">
                                                <span class="quiz__grip" aria-hidden="true">⋮⋮</span>
                                                <span class="quiz__match-text" x-text="right"></span>
                                                <span class="quiz__moves">
                                                    <button type="button" :aria-label="`Naikkan ${right}`" @click="move(current, i, -1)" :disabled="i === 0 || !!feedback">↑</button>
                                                    <button type="button" :aria-label="`Turunkan ${right}`" @click="move(current, i, 1)" :disabled="i === rightOrder[current.id].length - 1 || !!feedback">↓</button>
                                                </span>
                                            </li>
                                        </template>
                                    </ol>
                                </div>
                            </div>
                        </template>

                        {{-- umpan balik --}}
                        <div class="quiz__feedback" role="status" aria-live="polite">
                            <template x-if="feedback">
                                <div :class="feedback.correct ? 'is-right' : 'is-wrong'">
                                    <p class="quiz__verdict" x-text="feedback.correct ? 'Benar!' : 'Belum tepat.'"></p>
                                    <p x-show="!feedback.correct">Jawaban yang benar: <strong x-text="feedback.answer_text"></strong></p>
                                    <p x-show="feedback.explanation" x-text="feedback.explanation"></p>
                                </div>
                            </template>
                        </div>
                        <p class="field__error" x-show="error" x-text="error"></p>

                        <div class="btn-row">
                            <button type="button" class="btn btn--primary" x-show="!feedback" :disabled="!hasResponse() || checking" @click="check()">Periksa jawaban</button>
                            <button type="button" class="btn btn--primary" x-show="feedback" :disabled="checking" @click="next()" x-text="isLast ? 'Lihat hasil' : 'Soal berikutnya'"></button>
                        </div>
                    </div>
                </template>

                {{-- hasil --}}
                <template x-if="summary">
                    <div class="quiz__card quiz__result">
                        <p class="quiz__stars" :aria-label="`${summary.stars} dari 3 bintang`">
                            <template x-for="n in 3" :key="n"><span :class="{ 'is-on': n <= summary.stars }" aria-hidden="true">★</span></template>
                        </p>
                        <p class="quiz__score"><span x-text="summary.correct"></span> dari <span x-text="summary.total"></span> benar</p>
                        <p class="t-small muted" x-text="summary.saved ? 'Hasil sudah disimpan di dasbor.' : 'Hasil tidak disimpan.'"></p>
                        <template x-if="summary.new_badges && summary.new_badges.length">
                            <div class="quiz__badges" role="status">
                                <p class="t-label">Lencana baru!</p>
                                <template x-for="badge in summary.new_badges" :key="badge.key">
                                    <p><strong x-text="badge.name"></strong> · <span class="t-small" x-text="badge.description"></span></p>
                                </template>
                            </div>
                        </template>
                        <div class="btn-row">
                            <button type="button" class="btn btn--primary" @click="restart()">Coba lagi</button>
                            <a class="btn btn--secondary" href="{{ route('modules.show', $module) }}">Kembali ke modul</a>
                        </div>
                    </div>
                </template>
            </div>
            @endif
        </div>
    </div>
</x-site-layout>
