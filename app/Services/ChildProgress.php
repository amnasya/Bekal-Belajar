<?php

namespace App\Services;

use App\Models\Assignment;
use App\Models\Child;
use App\Models\Module;
use App\Models\Subject;
use Illuminate\Support\Collection;

/** What the parent dashboard and the PDF report both say about one child. */
class ChildProgress
{
    /** One row per subject of the child's grade: studied X/Y, average % of normal attempts, best stars. */
    public static function subjectRows(Child $child): Collection
    {
        $modules = Module::where('grade', $child->grade)->get()->groupBy('subject_id');
        $studied = $child->studiedModules()->pluck('modules.id')->flip();
        $attempts = $child->attempts()->where('is_retry', false)->with('module:id,subject_id')->get()
            ->groupBy(fn ($a) => $a->module->subject_id);

        return Subject::forGrade($child->grade)->map(function (Subject $subject) use ($modules, $studied, $attempts) {
            $subjectModules = $modules->get($subject->id, collect());
            $subjectAttempts = $attempts->get($subject->id, collect());
            $total = $subjectAttempts->sum('total');

            return (object) [
                'subject' => $subject,
                'moduleCount' => $subjectModules->count(),
                'studiedCount' => $subjectModules->filter(fn ($m) => $studied->has($m->id))->count(),
                'quizCount' => $subjectAttempts->count(),
                'average' => $total > 0 ? (int) round($subjectAttempts->sum('correct') / $total * 100) : null,
                'bestStars' => (int) $subjectAttempts->max('stars'),
            ];
        });
    }

    /**
     * Assignments from the child's classrooms with their status, open ones first.
     *
     * @return Collection<int, object{assignment: Assignment, status: string, percent: ?int}>
     */
    public static function assignments(Child $child): Collection
    {
        return $child->assignments()->with(['module.subject', 'classroom'])->get()
            ->map(function (Assignment $a) use ($child) {
                $result = $a->resultsFor([$child->id])[$child->id];

                return (object) ['assignment' => $a, 'status' => $result->status, 'percent' => $result->percent];
            })
            ->sortBy(fn ($row) => [Assignment::isDone($row->status) ? 1 : 0, $row->assignment->due_on->timestamp])
            ->values();
    }
}
