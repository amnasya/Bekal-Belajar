<?php

namespace App\Http\Controllers;

use App\Models\Module;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookmarkController extends Controller
{
    public function index(Request $request): View
    {
        return view('bookmarks.index', [
            'bookmarks' => $request->user()->bookmarks()->with('module.subject')->latest()->get(),
        ]);
    }

    public function toggle(Request $request, Module $module): RedirectResponse
    {
        $existing = $request->user()->bookmarks()->where('module_id', $module->id)->first();

        if ($existing) {
            $existing->delete();

            return back()->with('status', 'Dihapus dari simpanan.');
        }

        $request->user()->bookmarks()->create(['module_id' => $module->id]);

        return back()->with('status', 'Disimpan. Buka lagi kapan saja dari menu Simpanan.');
    }
}
