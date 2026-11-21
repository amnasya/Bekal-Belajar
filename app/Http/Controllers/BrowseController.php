<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Subject;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BrowseController extends Controller
{
    public function grades(): View
    {
        return view('browse.grades', [
            'grades' => Subject::GRADES,
            'subjects' => Subject::orderBy('position')->get(),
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

        return view('browse.modules', [
            'grade' => $grade,
            'subject' => $subject,
            'modules' => Module::forGrade($grade, $subject)->get(),
        ]);
    }

    public function show(Module $module): View
    {
        $module->load('subject')->loadCount('questions');

        return view('browse.module', ['module' => $module]);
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
