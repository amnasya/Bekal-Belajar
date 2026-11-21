<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Support\ActiveChild;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StudyController extends Controller
{
    /** Ticks or unticks "sudah dipelajari" for the active child. */
    public function toggle(Request $request, Module $module): RedirectResponse
    {
        $child = ActiveChild::from($request);

        if (! $child) {
            return back()->with('status', 'Pilih anak dulu di halaman Anak untuk mencatat modul yang sudah dipelajari.');
        }

        $result = $child->studiedModules()->toggle($module->id);
        $marked = ! empty($result['attached']);

        return back()->with('status', $marked
            ? "Ditandai sudah dipelajari oleh {$child->name}."
            : "Tanda dipelajari untuk {$child->name} dilepas.");
    }
}
