<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ModuleController extends Controller
{
    public function index(Request $request): View
    {
        $modules = Module::with('subject')
            ->when($request->integer('grade'), fn ($q, $g) => $q->where('grade', $g))
            ->when($request->integer('subject_id'), fn ($q, $s) => $q->where('subject_id', $s))
            ->orderBy('grade')->orderBy('subject_id')->orderBy('position')
            ->paginate(25)->withQueryString();

        return view('admin.modules.index', [
            'modules' => $modules,
            'subjects' => Subject::orderBy('position')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.modules.form', [
            'module' => new Module(['grade' => 1, 'position' => 1]),
            'subjects' => Subject::orderBy('position')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, requirePdf: true);
        $data['pdf_path'] = $request->file('pdf')->store('modules', 'public');
        unset($data['pdf']);

        Module::create($data);

        return redirect()->route('admin.modules.index')->with('status', 'Modul ditambahkan.');
    }

    public function edit(Module $module): View
    {
        return view('admin.modules.form', [
            'module' => $module,
            'subjects' => Subject::orderBy('position')->get(),
        ]);
    }

    public function update(Request $request, Module $module): RedirectResponse
    {
        $data = $this->validated($request, requirePdf: false);
        unset($data['pdf']);

        if ($request->hasFile('pdf')) {
            $old = $module->pdf_path;
            $data['pdf_path'] = $request->file('pdf')->store('modules', 'public');
            Storage::disk('public')->delete($old);
        }

        $module->update($data);

        return redirect()->route('admin.modules.index')->with('status', 'Modul diperbarui.');
    }

    public function destroy(Module $module): RedirectResponse
    {
        Storage::disk('public')->delete($module->pdf_path);
        $module->delete();

        return redirect()->route('admin.modules.index')->with('status', 'Modul dihapus.');
    }

    private function validated(Request $request, bool $requirePdf): array
    {
        $data = $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'grade' => ['required', 'integer', Rule::in(Subject::GRADES)],
            'title' => ['required', 'string', 'max:150'],
            'position' => ['required', 'integer', 'min:1', 'max:999'],
            'pdf' => [$requirePdf ? 'required' : 'nullable', 'file', 'mimes:pdf', 'max:'.config('app.max_pdf_kb')],
        ]);

        $subject = Subject::find($data['subject_id']);
        if (! $subject->availableForGrade((int) $data['grade'])) {
            throw ValidationException::withMessages([
                'grade' => "{$subject->name} hanya tersedia mulai kelas {$subject->min_grade}.",
            ]);
        }

        return $data;
    }
}
