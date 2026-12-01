<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Services\ChildBadges;
use App\Services\ChildProgress;
use App\Services\ChildStreak;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class ProgressReportController extends Controller
{
    public const RECENT_ATTEMPTS = 10;

    public function __invoke(Child $child): Response
    {
        Gate::authorize('manage', $child);

        return Pdf::loadView('reports.child', $this->data($child))
            ->setPaper('a4')
            ->download(str('laporan '.$child->name.' '.now()->toDateString())->slug()->append('.pdf')->toString());
    }

    public function data(Child $child): array
    {
        return [
            'child' => $child,
            'generatedAt' => now(),
            'rows' => ChildProgress::subjectRows($child),
            'assignments' => ChildProgress::assignments($child),
            'badges' => ChildBadges::for($child),
            'weekCount' => $child->quizzesThisWeek(),
            'streak' => ChildStreak::for($child),
            'recent' => $child->attempts()->with('module.subject')->latest()->latest('id')->limit(self::RECENT_ATTEMPTS)->get(),
            'wrongCount' => $child->wrongQuestions()->count(),
        ];
    }
}
