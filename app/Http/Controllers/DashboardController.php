<?php

namespace App\Http\Controllers;

use App\Services\ChildBadges;
use App\Services\ChildProgress;
use App\Services\ChildStreak;
use App\Support\ActiveChild;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
            return redirect()->route('classrooms.index');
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
            'rows' => $child ? ChildProgress::subjectRows($child) : collect(),
            'wrong' => $child ? $child->wrongQuestions()->with('module.subject')->get()->groupBy('module_id') : collect(),
            'assignments' => $child ? ChildProgress::assignments($child) : collect(),
            'badges' => $child ? ChildBadges::for($child) : collect(),
            'weekCount' => $child ? $child->quizzesThisWeek() : 0,
            'streak' => $child ? ChildStreak::for($child) : null,
        ]);
    }
}
