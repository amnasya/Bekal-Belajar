<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Subject;
use App\Support\ActiveChild;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BrowseController extends Controller
{
    public function grades(): View
    {
        $subjects = Subject::orderBy('position')->get();

        return view('home', [
            'grades' => Subject::GRADES,
            'subjects' => $subjects,
            'covers' => $subjects->keyBy('slug'),
            'moduleCounts' => Module::selectRaw('grade, COUNT(*) as n')->groupBy('grade')->pluck('n', 'grade'),
        ]);
    }

    public function subjects(int $grade): View
    {
        abort_unless(in_array($grade, Subject::GRADES, true), 404);

        return view('browse.subjects', [
            'grade' => $grade,
            'subjects' => Subject::forGrade($grade)->loadCount(['modules' => fn ($q) => $q->where('grade', $grade)]),
        ]);
    }

    public function modules(int $grade, Subject $subject): View
    {
        abort_unless($subject->availableForGrade($grade), 404);

        $modules = Module::forGrade($grade, $subject)->get();
        $child = ActiveChild::from(request());
        $progress = [];

        if ($child) {
            $studied = $child->studiedModules()->whereIn('modules.id', $modules->pluck('id'))->pluck('modules.id')->flip();
            $stars = $child->attempts()->where('is_retry', false)->whereIn('module_id', $modules->pluck('id'))
                ->selectRaw('module_id, MAX(stars) as best')->groupBy('module_id')->pluck('best', 'module_id');
            foreach ($modules as $m) {
                $progress[$m->id] = ['studied' => $studied->has($m->id), 'stars' => $stars->has($m->id) ? (int) $stars[$m->id] : null];
            }
        }

        return view('browse.modules', compact('grade', 'subject', 'modules', 'child', 'progress'));
    }

    public function show(Module $module): View
    {
        $module->load('subject')->loadCount('questions');
        $user = request()->user();
        $child = ActiveChild::from(request());

        return view('browse.module', [
            'module' => $module,
            'child' => $child,
            'studied' => $child ? $child->studiedModules()->where('modules.id', $module->id)->exists() : false,
            'bookmarked' => $user ? $user->hasBookmarked($module) : false,
            'canBookmark' => $user && ($user->isParent() || $user->isTeacher()),
            'wrongCount' => $child ? $child->wrongQuestions($module->id)->count() : 0,
        ]);
    }

    public function file(Module $module): StreamedResponse
    {
        return $this->pdfResponse($module, 'inline');
    }

    public function download(Module $module): StreamedResponse
    {
        return $this->pdfResponse($module, 'attachment');
    }

    private function pdfResponse(Module $module, string $disposition): StreamedResponse
    {
        $disk = Storage::disk('public');
        abort_unless($disk->exists($module->pdf_path), 404);

        return $disk->response($module->pdf_path, $module->downloadName(), [
            'Content-Type' => 'application/pdf',
        ], $disposition);
    }
}
