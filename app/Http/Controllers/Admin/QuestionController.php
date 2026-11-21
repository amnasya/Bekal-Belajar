<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class QuestionController extends Controller
{
    public function index(Request $request): View
    {
        $questions = Question::with('module.subject')
            ->when($request->integer('module_id'), fn ($q, $id) => $q->where('module_id', $id))
            ->latest()->paginate(25)->withQueryString();

        return view('admin.questions.index', [
            'questions' => $questions,
            'modules' => $this->moduleOptions(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.questions.form', [
            'question' => new Question(['type' => 'mcq', 'difficulty' => 'easy', 'module_id' => $request->integer('module_id') ?: null]),
            'modules' => $this->moduleOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $question = Question::create($this->validated($request));

        return redirect()->route('admin.questions.index', ['module_id' => $question->module_id])->with('status', 'Soal ditambahkan.');
    }

    public function edit(Question $question): View
    {
        return view('admin.questions.form', ['question' => $question, 'modules' => $this->moduleOptions()]);
    }

    public function update(Request $request, Question $question): RedirectResponse
    {
        $question->update($this->validated($request));

        return redirect()->route('admin.questions.index', ['module_id' => $question->module_id])->with('status', 'Soal diperbarui.');
    }

    public function destroy(Question $question): RedirectResponse
    {
        $moduleId = $question->module_id;
        $question->delete();

        return redirect()->route('admin.questions.index', ['module_id' => $moduleId])->with('status', 'Soal dihapus.');
    }

    private function moduleOptions()
    {
        return Module::with('subject')->orderBy('grade')->orderBy('subject_id')->orderBy('position')->get();
    }

    /** Validates the shared fields, then turns the type-specific inputs into options/answer. */
    private function validated(Request $request): array
    {
        $base = $request->validate([
            'module_id' => ['required', 'exists:modules,id'],
            'type' => ['required', Rule::in(array_keys(Question::TYPES))],
            'body' => ['required', 'string', 'max:2000'],
            'explanation' => ['nullable', 'string', 'max:2000'],
            'difficulty' => ['required', Rule::in(array_keys(Question::DIFFICULTIES))],
        ]);

        [$options, $answer] = match ($base['type']) {
            'mcq' => $this->mcq($request),
            'true_false' => $this->trueFalse($request),
            'short_answer' => $this->shortAnswer($request),
            'matching' => $this->matching($request),
        };

        return $base + ['options' => $options, 'answer' => $answer, 'explanation' => $base['explanation'] ?? null];
    }

    private function mcq(Request $request): array
    {
        $request->validate([
            'options' => ['required', 'array'],
            'options.*' => ['nullable', 'string', 'max:255'],
            'answer_index' => ['required', 'integer', 'min:0'],
        ]);

        $raw = array_values((array) $request->input('options'));
        $index = (int) $request->input('answer_index');
        if (blank($raw[$index] ?? null)) {
            throw ValidationException::withMessages(['answer_index' => 'Jawaban benar harus pilihan yang terisi.']);
        }

        // drop empty options while keeping the chosen answer's new index
        $options = [];
        $answer = null;
        foreach ($raw as $i => $text) {
            if (filled($text)) {
                if ($i === $index) {
                    $answer = count($options);
                }
                $options[] = trim($text);
            }
        }

        if (count($options) < 2) {
            throw ValidationException::withMessages(['options' => 'Isi minimal dua pilihan.']);
        }

        return [$options, $answer];
    }

    private function trueFalse(Request $request): array
    {
        $request->validate(['answer_bool' => ['required', 'boolean']]);

        return [null, $request->boolean('answer_bool')];
    }

    private function shortAnswer(Request $request): array
    {
        $request->validate(['accepted' => ['required', 'string', 'max:1000']]);

        $accepted = collect(preg_split('/\r\n|\r|\n/', $request->input('accepted')))
            ->map(fn ($line) => trim($line))->filter()->unique()->values()->all();

        if ($accepted === []) {
            throw ValidationException::withMessages(['accepted' => 'Isi minimal satu jawaban yang diterima.']);
        }

        return [null, $accepted];
    }

    private function matching(Request $request): array
    {
        $request->validate([
            'pairs' => ['required', 'array'],
            'pairs.*.left' => ['nullable', 'string', 'max:255'],
            'pairs.*.right' => ['nullable', 'string', 'max:255'],
        ]);

        $pairs = collect($request->input('pairs'))
            ->map(fn ($p) => ['left' => trim($p['left'] ?? ''), 'right' => trim($p['right'] ?? '')])
            ->filter(fn ($p) => $p['left'] !== '' && $p['right'] !== '')
            ->values();

        if ($pairs->count() < 2) {
            throw ValidationException::withMessages(['pairs' => 'Isi minimal dua pasangan lengkap.']);
        }
        if ($pairs->pluck('left')->unique()->count() !== $pairs->count()) {
            throw ValidationException::withMessages(['pairs' => 'Sisi kiri setiap pasangan harus berbeda.']);
        }

        return [null, $pairs->all()];
    }
}
