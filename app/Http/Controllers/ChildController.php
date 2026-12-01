<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\Subject;
use App\Support\ActiveChild;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ChildController extends Controller
{
    public function index(Request $request): View
    {
        return view('children.index', [
            'children' => $request->user()->children()->withCount('attempts')->with('classrooms.user')->get(),
            'activeId' => ActiveChild::from($request)?->id,
        ]);
    }

    public function create(): View
    {
        return view('children.form', ['child' => new Child(['grade' => 1])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $child = $request->user()->children()->create($this->validated($request));

        if (! ActiveChild::from($request)) {
            $request->session()->put(ActiveChild::SESSION_KEY, $child->id);
        }

        return redirect()->route('children.index')->with('status', "{$child->name} ditambahkan.");
    }

    public function edit(Child $child): View
    {
        Gate::authorize('manage', $child);

        return view('children.form', compact('child'));
    }

    public function update(Request $request, Child $child): RedirectResponse
    {
        Gate::authorize('manage', $child);
        $child->update($this->validated($request));

        return redirect()->route('children.index')->with('status', "Data {$child->name} diperbarui.");
    }

    public function destroy(Request $request, Child $child): RedirectResponse
    {
        Gate::authorize('manage', $child);

        if ($request->session()->get(ActiveChild::SESSION_KEY) === $child->id) {
            $request->session()->forget(ActiveChild::SESSION_KEY);
        }
        $child->delete();

        return redirect()->route('children.index')->with('status', "{$child->name} dihapus beserta progresnya.");
    }

    public function activate(Request $request, Child $child): RedirectResponse
    {
        Gate::authorize('manage', $child);
        $request->session()->put(ActiveChild::SESSION_KEY, $child->id);

        return back()->with('status', "Sekarang belajar bersama {$child->name}.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'grade' => ['required', 'integer', Rule::in(Subject::GRADES)],
            'weekly_goal' => ['sometimes', 'required', 'integer', 'min:1', 'max:'.Child::MAX_WEEKLY_GOAL],
        ], [
            'weekly_goal.min' => 'Target minimal 1 kuis per minggu.',
            'weekly_goal.max' => 'Target maksimal '.Child::MAX_WEEKLY_GOAL.' kuis per minggu.',
        ]);
    }
}
