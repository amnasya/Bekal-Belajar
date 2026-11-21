<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(): View
    {
        return view('admin.subjects.index', [
            'subjects' => Subject::withCount('modules')->orderBy('position')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.subjects.form', ['subject' => new Subject(['color' => '#1d6fd1', 'icon' => 'book', 'min_grade' => 1])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Subject::create($this->validated($request));

        return redirect()->route('admin.subjects.index')->with('status', 'Mata pelajaran ditambahkan.');
    }

    public function edit(Subject $subject): View
    {
        return view('admin.subjects.form', compact('subject'));
    }

    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $subject->update($this->validated($request, $subject));

        return redirect()->route('admin.subjects.index')->with('status', 'Mata pelajaran diperbarui.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        $subject->delete();

        return redirect()->route('admin.subjects.index')->with('status', 'Mata pelajaran dihapus.');
    }

    private function validated(Request $request, ?Subject $subject = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'alpha_dash', 'max:100', Rule::unique('subjects', 'slug')->ignore($subject)],
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'icon' => ['required', Rule::in(Subject::ICONS)],
            'min_grade' => ['required', 'integer', Rule::in(Subject::GRADES)],
            'position' => ['nullable', 'integer', 'min:0', 'max:255'],
        ]);
        // a blank field arrives as null (ConvertEmptyStringsToNull); the column is NOT NULL
        $data['position'] ??= 0;

        return $data;
    }
}
