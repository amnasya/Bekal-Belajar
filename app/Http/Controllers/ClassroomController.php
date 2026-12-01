<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Attempt;
use App\Models\Child;
use App\Models\Classroom;
use App\Models\Module;
use App\Models\Subject;
use App\Services\ClassroomInsights;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClassroomController extends Controller
{
    public function index(Request $request): View
    {
        return view('classrooms.index', [
            'classrooms' => Classroom::where('user_id', $request->user()->id)
                ->withCount(['children', 'assignments'])->orderBy('grade')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('classrooms.form', ['classroom' => new Classroom(['grade' => 1])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $room = new Classroom($this->validated($request));
        $room->user_id = $request->user()->id;
        $room->save();

        return redirect()->route('classrooms.show', $room)
            ->with('status', "Kelas dibuat. Bagikan kode {$room->code} ke orang tua murid.");
    }

    public function show(Classroom $classroom): View
    {
        Gate::authorize('manage', $classroom);

        $members = $classroom->children()->get();
        $ids = $members->pluck('id');
        $assignments = $classroom->assignments()->with('module.subject')->get();
        $results = $assignments->mapWithKeys(fn (Assignment $a) => [$a->id => $a->resultsFor($ids)]);
        $attempts = Attempt::whereIn('child_id', $ids)->where('is_retry', false)->get()->groupBy('child_id');

        $roster = $members->map(function (Child $child) use ($attempts, $results) {
            $mine = $attempts->get($child->id, collect());
            $total = $mine->sum('total');

            return (object) [
                'child' => $child,
                'quizCount' => $mine->count(),
                'average' => $total > 0 ? (int) round($mine->sum('correct') / $total * 100) : null,
                'lastActive' => $mine->max('created_at'),
                'assignmentsDone' => $results->filter(fn ($r) => Assignment::isDone($r[$child->id]->status))->count(),
            ];
        });

        return view('classrooms.show', [
            'classroom' => $classroom,
            'roster' => $roster,
            'assignments' => $assignments,
            'results' => $results,
            'hardQuestions' => ClassroomInsights::hardQuestions($classroom),
            'modules' => Module::with('subject')->where('grade', $classroom->grade)
                ->get()->sortBy(fn (Module $m) => [$m->subject->position, $m->position])->values(),
        ]);
    }

    public function edit(Classroom $classroom): View
    {
        Gate::authorize('manage', $classroom);

        return view('classrooms.form', compact('classroom'));
    }

    public function update(Request $request, Classroom $classroom): RedirectResponse
    {
        Gate::authorize('manage', $classroom);
        $classroom->update($this->validated($request));

        return redirect()->route('classrooms.show', $classroom)->with('status', 'Data kelas diperbarui.');
    }

    public function destroy(Classroom $classroom): RedirectResponse
    {
        Gate::authorize('manage', $classroom);
        $classroom->delete();

        return redirect()->route('classrooms.index')->with('status', "{$classroom->name} dihapus beserta tugasnya.");
    }

    public function removeChild(Classroom $classroom, Child $child): RedirectResponse
    {
        Gate::authorize('manage', $classroom);
        $classroom->children()->detach($child->id);

        return back()->with('status', "{$child->name} dikeluarkan dari {$classroom->name}.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'grade' => ['required', 'integer', Rule::in(Subject::GRADES)],
        ]);
    }
}
