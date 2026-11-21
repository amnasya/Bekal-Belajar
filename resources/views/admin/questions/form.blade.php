@php
    $type = old('type', $question->type);
    $options = old('options', $question->type === 'mcq' ? (array) $question->options : []);
    $options = array_pad($options, 4, '');
    $answerIndex = old('answer_index', $question->type === 'mcq' ? $question->answer : null);
    $answerBool = old('answer_bool', $question->type === 'true_false' ? ($question->answer ? '1' : '0') : '1');
    $accepted = old('accepted', $question->type === 'short_answer' ? implode("\n", (array) $question->answer) : '');
    $pairs = old('pairs', $question->type === 'matching' ? (array) $question->answer : []);
    $pairs = array_pad($pairs, max(4, count($pairs)), ['left' => '', 'right' => '']);
@endphp
<x-admin-layout :title="$question->exists ? 'Ubah soal' : 'Tambah soal'">
    <form method="POST" action="{{ $question->exists ? route('admin.questions.update', $question) : route('admin.questions.store') }}"
          class="admin-form" x-data="{ type: @js($type) }">
        @csrf
        @if ($question->exists) @method('PUT') @endif

        <label>Modul
            <select name="module_id" required>
                <option value="">Pilih modul</option>
                @foreach ($modules as $m)
                    <option value="{{ $m->id }}" @selected((int) old('module_id', $question->module_id) === $m->id)>Kelas {{ $m->grade }} · {{ $m->subject->name }} · {{ $m->title }}</option>
                @endforeach
            </select>
        </label>
        <x-input-error :messages="$errors->get('module_id')" />

        <div class="grid grid-cols-2 gap-3">
            <label>Tipe soal
                <select name="type" x-model="type">
                    @foreach (\App\Models\Question::TYPES as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label>Kesulitan
                <select name="difficulty">
                    @foreach (\App\Models\Question::DIFFICULTIES as $value => $label)
                        <option value="{{ $value }}" @selected(old('difficulty', $question->difficulty) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
        </div>

        <label>Pertanyaan <textarea name="body" rows="3" required>{{ old('body', $question->body) }}</textarea></label>
        <x-input-error :messages="$errors->get('body')" />

        {{-- Pilihan ganda --}}
        <fieldset x-show="type === 'mcq'" class="grid gap-2" :disabled="type !== 'mcq'">
            <legend class="text-sm font-medium text-gray-700">Pilihan jawaban (tandai yang benar)</legend>
            @foreach ($options as $i => $text)
                <div class="flex items-center gap-2">
                    <input type="radio" name="answer_index" value="{{ $i }}" @checked((string) $answerIndex === (string) $i) aria-label="Pilihan {{ chr(65 + $i) }} benar">
                    <span class="w-5 text-sm text-gray-500">{{ chr(65 + $i) }}</span>
                    <input name="options[]" value="{{ $text }}" class="flex-1 rounded-md border-gray-300 text-sm" aria-label="Pilihan {{ chr(65 + $i) }}">
                </div>
            @endforeach
            <x-input-error :messages="$errors->get('answer_index')" />
            <x-input-error :messages="$errors->get('options')" />
        </fieldset>

        {{-- Benar/salah --}}
        <fieldset x-show="type === 'true_false'" class="flex gap-4 text-sm" :disabled="type !== 'true_false'">
            <legend class="mb-1 text-sm font-medium text-gray-700">Jawaban benar</legend>
            <label class="!flex items-center gap-2"><input type="radio" name="answer_bool" value="1" @checked($answerBool === '1')> Benar</label>
            <label class="!flex items-center gap-2"><input type="radio" name="answer_bool" value="0" @checked($answerBool === '0')> Salah</label>
            <x-input-error :messages="$errors->get('answer_bool')" />
        </fieldset>

        {{-- Isian singkat --}}
        <fieldset x-show="type === 'short_answer'" :disabled="type !== 'short_answer'">
            <label>Jawaban yang diterima (satu per baris; huruf besar/kecil dan spasi diabaikan)
                <textarea name="accepted" rows="3">{{ $accepted }}</textarea>
            </label>
            <x-input-error :messages="$errors->get('accepted')" />
        </fieldset>

        {{-- Mencocokkan --}}
        <fieldset x-show="type === 'matching'" class="grid gap-2" :disabled="type !== 'matching'">
            <legend class="text-sm font-medium text-gray-700">Pasangan (kiri cocok dengan kanan)</legend>
            @foreach ($pairs as $i => $pair)
                <div class="grid grid-cols-2 gap-2">
                    <input name="pairs[{{ $i }}][left]" value="{{ $pair['left'] ?? '' }}" class="rounded-md border-gray-300 text-sm" aria-label="Kiri {{ $i + 1 }}">
                    <input name="pairs[{{ $i }}][right]" value="{{ $pair['right'] ?? '' }}" class="rounded-md border-gray-300 text-sm" aria-label="Kanan {{ $i + 1 }}">
                </div>
            @endforeach
            <x-input-error :messages="$errors->get('pairs')" />
        </fieldset>

        <label>Penjelasan (ditampilkan setelah menjawab, boleh kosong)
            <textarea name="explanation" rows="2">{{ old('explanation', $question->explanation) }}</textarea>
        </label>

        <div class="flex gap-3">
            <button class="admin-btn">Simpan</button>
            <a href="{{ route('admin.questions.index', ['module_id' => $question->module_id]) }}" class="admin-link">Batal</a>
        </div>
    </form>
</x-admin-layout>
