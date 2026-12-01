<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\Classroom;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

/** A parent puts their own child into a teacher's classroom with its join code, or takes them out. */
class ChildClassroomController extends Controller
{
    public function store(Request $request, Child $child): RedirectResponse
    {
        Gate::authorize('manage', $child);
        $request->validate(['code' => ['required', 'string', 'max:20']], ['code.required' => 'Masukkan kode kelas dari guru.']);

        $room = Classroom::where('code', Classroom::normalizeCode($request->input('code')))->first();

        if (! $room) {
            throw ValidationException::withMessages(['code' => 'Kode kelas tidak ditemukan. Periksa lagi kode dari guru.']);
        }
        if ($room->grade !== $child->grade) {
            throw ValidationException::withMessages(['code' => "Kelas ini untuk kelas {$room->grade}, sedangkan {$child->name} kelas {$child->grade}."]);
        }

        $child->classrooms()->syncWithoutDetaching([$room->id]);

        return back()->with('status', "{$child->name} bergabung ke {$room->name}.");
    }

    public function destroy(Child $child, Classroom $classroom): RedirectResponse
    {
        Gate::authorize('manage', $child);
        $child->classrooms()->detach($classroom->id);

        return back()->with('status', "{$child->name} keluar dari {$classroom->name}.");
    }
}
