<?php

namespace Database\Seeders;

use App\Models\AnswerLog;
use App\Models\Attempt;
use App\Models\Module;
use App\Models\Question;
use App\Models\Subject;
use App\Models\User;
use App\Models\Worksheet;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Demo data. Safe to run again (updateOrCreate everywhere).
 *
 * Real module PDFs: put them in storage/app/seed-pdfs/<kelas>/<mapel-slug>/*.pdf
 * (e.g. storage/app/seed-pdfs/3/matematika/01 Bilangan sampai 1.000.pdf). Those folders replace
 * the demo titles for that grade and subject. Without them every module gets a placeholder PDF.
 */
class DemoSeeder extends Seeder
{
    private ?string $placeholder = null;

    public function run(): void
    {
        $this->call(SubjectSeeder::class);
        $content = require __DIR__.'/data/demo-content.php';

        $modules = $this->seedModules($content['modules']);
        $this->seedQuestions($content['questions'], $modules);
        $this->seedPeople();
    }

    /** @return array<string, array<int, list<Module>>> slug => grade => modules */
    private function seedModules(array $titles): array
    {
        $result = [];

        foreach (Subject::all() as $subject) {
            foreach (Subject::GRADES as $grade) {
                if (! $subject->availableForGrade($grade)) {
                    continue;
                }

                $realPdfs = File::glob(storage_path("app/seed-pdfs/{$grade}/{$subject->slug}/*.pdf"));
                $entries = $realPdfs
                    ? collect($realPdfs)->sort()->values()->map(fn ($file) => ['title' => $this->titleFromFile($file), 'file' => $file])->all()
                    : collect($titles[$subject->slug][$grade] ?? [])->map(fn ($t) => ['title' => $t, 'file' => null])->all();

                foreach ($entries as $i => $entry) {
                    $module = Module::firstOrNew(['subject_id' => $subject->id, 'grade' => $grade, 'title' => $entry['title']]);
                    $module->position = $i + 1;

                    if (! $module->exists || ! Storage::disk('public')->exists($module->pdf_path)) {
                        $module->pdf_path = "modules/demo-{$subject->slug}-{$grade}-".($i + 1).'.pdf';
                        Storage::disk('public')->put($module->pdf_path, $entry['file'] ? File::get($entry['file']) : $this->placeholderPdf());
                    }

                    $module->save();
                    $result[$subject->slug][$grade][] = $module;
                }
            }
        }

        return $result;
    }

    private function seedQuestions(array $questions, array $modules): void
    {
        foreach ($questions as $slug => $items) {
            foreach ($items as $q) {
                $module = $modules[$slug][$q['grade']][$q['m']] ?? $modules[$slug][$q['grade']][0] ?? null;
                if (! $module) {
                    continue;
                }

                Question::updateOrCreate(
                    ['module_id' => $module->id, 'body' => $q['body']],
                    [
                        'type' => $q['type'],
                        'options' => $q['options'] ?? null,
                        'answer' => $q['answer'],
                        'explanation' => $q['explanation'] ?? null,
                        'difficulty' => $q['difficulty'] ?? 'easy',
                    ],
                );
            }
        }
    }

    private function seedPeople(): void
    {
        $parent = User::updateOrCreate(['email' => 'ortu@belajar.test'], ['name' => 'Ibu Sari', 'password' => 'password', 'role' => User::ROLE_PARENT]);
        $budi = $parent->children()->firstOrCreate(['name' => 'Budi'], ['grade' => 3]);
        $parent->children()->firstOrCreate(['name' => 'Ani'], ['grade' => 1]);

        $teacher = User::updateOrCreate(['email' => 'guru@belajar.test'], ['name' => 'Pak Anton', 'password' => 'password', 'role' => User::ROLE_TEACHER]);

        // a little progress for Budi so the dashboard has something to show
        $math3 = Module::whereHas('subject', fn ($q) => $q->where('slug', 'matematika'))->where('grade', 3)->orderBy('position')->first();
        if ($math3 && $budi->attempts()->doesntExist()) {
            $budi->studiedModules()->syncWithoutDetaching([$math3->id]);
            $questions = $math3->questions()->orderBy('id')->get();
            $attempt = Attempt::create(['child_id' => $budi->id, 'module_id' => $math3->id, 'correct' => max(0, $questions->count() - 1), 'total' => $questions->count(), 'stars' => 2]);
            foreach ($questions as $i => $question) {
                AnswerLog::create(['child_id' => $budi->id, 'question_id' => $question->id, 'attempt_id' => $attempt->id, 'correct' => $i !== 2]);
            }
        }

        // one ready worksheet for the teacher
        if ($math3 && Worksheet::where('user_id', $teacher->id)->doesntExist()) {
            $sheet = new Worksheet(['title' => 'Latihan bilangan sampai 1.000', 'show_key' => true]);
            $sheet->user_id = $teacher->id;
            $sheet->save();
            $sheet->syncQuestions($math3->questions()->orderBy('id')->pluck('id')->all());
        }
    }

    private function titleFromFile(string $file): string
    {
        // "01 Bilangan sampai 1.000.pdf" -> "Bilangan sampai 1.000"
        return trim(preg_replace('/^\d+[\s._-]*/', '', pathinfo($file, PATHINFO_FILENAME))) ?: pathinfo($file, PATHINFO_FILENAME);
    }

    private function placeholderPdf(): string
    {
        return $this->placeholder ??= Pdf::loadHTML(
            '<div style="font-family: DejaVu Sans, sans-serif; text-align:center; padding-top:220px; color:#06525c">'
            .'<h1 style="font-size:26px">Contoh modul</h1>'
            .'<p style="font-size:14px">PDF sementara. Ganti dengan modul asli lewat Panel Admin, menu Modul.</p></div>'
        )->setPaper('a4')->output();
    }
}
