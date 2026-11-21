<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\Module;
use App\Models\Subject;
use App\Support\ActiveChild;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        if ($user->isTeacher()) {
            return redirect()->route(Route::has('worksheets.index') ? 'worksheets.index' : 'grades');
        }

        $children = $user->children;
        $child = ActiveChild::from($request);
        if (! $child && $children->isNotEmpty()) {
            // what the dashboard shows is who the rest of the site records progress for
            $child = $children->first();
            $request->session()->put(ActiveChild::SESSION_KEY, $child->id);
        }

        return view('dashboard.parent', [
            'children' => $children,
            'child' => $child,
            'rows' => $child ? $this->subjectRows($child) : collect(),
            'wrong' => $child ? $child->wrongQuestions()->with('module.subject')->get()->groupBy('module_id') : collect(),
        ]);
    }

    /** One row per subject of the child's grade: studied X/Y, average % of normal attempts, best stars. */
    private function subjectRows(Child $child)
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
}
