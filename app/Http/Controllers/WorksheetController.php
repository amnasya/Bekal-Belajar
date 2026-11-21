<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Question;
use App\Models\Subject;
use App\Models\Worksheet;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WorksheetController extends Controller
{
    public function index(Request $request): View
    {
        return view('worksheets.index', [
            'worksheets' => Worksheet::where('user_id', $request->user()->id)->withCount('questions')->latest('updated_at')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return $this->form($request, new Worksheet(['show_key' => true]));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $sheet = new Worksheet(['title' => $data['title'], 'show_key' => $request->boolean('show_key')]);
        $sheet->user_id = $request->user()->id;
        $sheet->save();
        $sheet->syncQuestions($data['question_ids']);

        return redirect()->route('worksheets.print', $sheet)->with('status', 'Lembar kerja dibuat. Cetak atau unduh PDF-nya.');
    }

    public function edit(Request $request, Worksheet $worksheet): View
    {
        Gate::authorize('manage', $worksheet);

        return $this->form($request, $worksheet);
    }

    public function update(Request $request, Worksheet $worksheet): RedirectResponse
    {
        Gate::authorize('manage', $worksheet);
        $data = $this->validated($request);
        $worksheet->update(['title' => $data['title'], 'show_key' => $request->boolean('show_key')]);
        $worksheet->syncQuestions($data['question_ids']);

        return redirect()->route('worksheets.print', $worksheet)->with('status', 'Lembar kerja diperbarui.');
    }

    public function destroy(Worksheet $worksheet): RedirectResponse
    {
        Gate::authorize('manage', $worksheet);
        $worksheet->delete();

        return redirect()->route('worksheets.index')->with('status', 'Lembar kerja dihapus.');
    }

    public function print(Worksheet $worksheet): View
    {
        Gate::authorize('manage', $worksheet);

        return view('worksheets.print', $this->printData($worksheet));
    }

    public function pdf(Worksheet $worksheet): Response
    {
        Gate::authorize('manage', $worksheet);

        return Pdf::loadView('worksheets.pdf', $this->printData($worksheet))
            ->setPaper('a4')
            ->download(str($worksheet->title)->slug()->append('.pdf')->toString());
    }

    private function printData(Worksheet $worksheet): array
    {
        $questions = $worksheet->questions()->with('module.subject')->get();

        return [
            'worksheet' => $worksheet,
            'questions' => $questions,
            // matching right column, shuffled once per sheet so print and PDF agree
            'rightColumns' => $questions->where('type', 'matching')->mapWithKeys(fn ($q) => [
                $q->id => collect($q->answer)->pluck('right')
                    ->sortBy(fn ($right) => crc32($worksheet->id.'|'.$q->id.'|'.$right))->values()->all(),
            ]),
        ];
    }

    private function form(Request $request, Worksheet $worksheet): View
    {
        $filters = $request->only(['grade', 'subject_id', 'module_id', 'difficulty']);

        $bank = Question::query()->with('module.subject')
            ->when($filters['grade'] ?? null, fn ($q, $g) => $q->whereHas('module', fn ($m) => $m->where('grade', $g)))
            ->when($filters['subject_id'] ?? null, fn ($q, $s) => $q->whereHas('module', fn ($m) => $m->where('subject_id', $s)))
            ->when($filters['module_id'] ?? null, fn ($q, $id) => $q->where('module_id', $id))
            ->when($filters['difficulty'] ?? null, fn ($q, $d) => $q->where('difficulty', $d))
            ->orderBy('module_id')->orderBy('id')
            ->limit(200)->get();

        // picked questions survive a validation error (old input) and a filter change (keep[])
        $pickedIds = old('question_ids') ?? $request->input('keep');
        $selected = is_array($pickedIds)
            ? Question::with('module.subject')->whereIn('id', $pickedIds)->get()->sortBy(fn ($q) => array_search($q->id, $pickedIds))->values()
            : ($worksheet->exists ? $worksheet->questions()->with('module.subject')->get() : collect());
        if ($request->filled('keep_title')) {
            $worksheet->title = $request->input('keep_title');
        }

        return view('worksheets.form', [
            'worksheet' => $worksheet,
            'bank' => $bank,
            'selected' => $selected,
            'filters' => $filters,
            'subjects' => Subject::orderBy('position')->get(),
            'modules' => Module::with('subject')->orderBy('grade')->orderBy('subject_id')->orderBy('position')->get(),
        ]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'question_ids' => ['required', 'array', 'min:1', 'max:50'],
            'question_ids.*' => ['integer', 'distinct', Rule::exists('questions', 'id')],
            'show_key' => ['nullable', 'boolean'],
        ], [
            'question_ids.required' => 'Pilih minimal satu soal.',
            'question_ids.min' => 'Pilih minimal satu soal.',
        ]);
    }
}
