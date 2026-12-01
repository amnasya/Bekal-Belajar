<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Classroom;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function store(Request $request, Classroom $classroom): RedirectResponse
    {
        Gate::authorize('manage', $classroom);

        $data = $request->validate([
            'module_id' => ['required', 'integer', Rule::exists('modules', 'id')->where('grade', $classroom->grade)],
            'due_on' => ['required', 'date', 'after_or_equal:today'],
            'note' => ['nullable', 'string', 'max:500'],
        ], [
            'module_id.exists' => "Pilih modul kelas {$classroom->grade}.",
            'due_on.after_or_equal' => 'Tenggat tidak boleh sebelum hari ini.',
        ]);

        $assignment = $classroom->assignments()->create($data);

        return redirect()->route('classrooms.show', $classroom)
            ->with('status', "Tugas \"{$assignment->module->title}\" diberikan ke {$classroom->name}.");
    }

    public function show(Classroom $classroom, Assignment $assignment): View
    {
        Gate::authorize('manage', $classroom);

        $members = $classroom->children()->get();
        $results = $assignment->resultsFor($members->pluck('id'));

        return view('assignments.show', [
            'classroom' => $classroom,
            'assignment' => $assignment->load('module.subject'),
            'rows' => $members->map(fn ($child) => (object) (['child' => $child] + (array) $results[$child->id])),
        ]);
    }

    public function destroy(Classroom $classroom, Assignment $assignment): RedirectResponse
    {
        Gate::authorize('manage', $classroom);
        $assignment->delete();

        return redirect()->route('classrooms.show', $classroom)->with('status', 'Tugas dihapus.');
    }
}
