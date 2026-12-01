<?php

use App\Models\Assignment;
use App\Models\Child;
use App\Models\Classroom;
use App\Models\Module;
use App\Models\Question;
use App\Models\Subject;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoSeeder;

beforeEach(function () {
    Storage::fake('public');
    $this->seed(DatabaseSeeder::class);
    $this->seed(DemoSeeder::class);
});

test('demo has one admin one parent with two children and one teacher', function () {
    expect(User::where('role', 'admin')->count())->toBe(1);
    expect(User::where('role', 'teacher')->count())->toBe(1);
    $parent = User::where('role', 'parent')->sole();
    expect(Child::where('user_id', $parent->id)->count())->toBe(2);
});

test('every subject has at least ten questions covering all four types', function () {
    expect(Subject::count())->toBe(5);

    foreach (Subject::all() as $subject) {
        $questions = Question::whereHas('module', fn ($q) => $q->where('subject_id', $subject->id))->get();
        expect($questions->count())->toBeGreaterThanOrEqual(10, "{$subject->name} has too few questions");
        expect($questions->pluck('type')->unique()->sort()->values()->all())
            ->toBe(['matching', 'mcq', 'short_answer', 'true_false'], "{$subject->name} misses a type");
    }
});

test('every module has exactly five questions', function () {
    $counts = Module::withCount('questions')->get()->mapWithKeys(fn ($m) => ["kelas {$m->grade} · {$m->title}" => $m->questions_count]);

    expect($counts)->toHaveCount(56);
    expect($counts->reject(fn ($n) => $n === 5)->all())->toBe([]);
});

test('grades five and six have modules for every subject', function () {
    foreach ([5, 6] as $grade) {
        expect(Module::where('grade', $grade)->distinct()->count('subject_id'))->toBe(5, "kelas {$grade}");
    }
});

test('no ipas module exists in grade one or two', function () {
    $ipas = Subject::where('slug', 'ipas')->first();

    expect(Module::where('subject_id', $ipas->id)->whereIn('grade', [1, 2])->count())->toBe(0);
});

test('every grade and subject combination has a module with a stored pdf', function () {
    foreach (Subject::all() as $subject) {
        foreach (Subject::GRADES as $grade) {
            if (! $subject->availableForGrade($grade)) {
                continue;
            }
            $module = Module::where('subject_id', $subject->id)->where('grade', $grade)->first();
            expect($module)->not->toBeNull("{$subject->name} kelas {$grade} has no module");
            Storage::disk('public')->assertExists($module->pdf_path);
        }
    }
});

test('every seeded question is gradable with its own answer', function () {
    $grader = new App\Services\QuestionGrader;

    foreach (Question::all() as $q) {
        $response = match ($q->type) {
            'mcq' => $q->answer,
            'true_false' => $q->answer,
            'short_answer' => $q->answer[0],
            'matching' => collect($q->answer)->mapWithKeys(fn ($p) => [$p['left'] => $p['right']])->all(),
        };
        expect($grader->grade($q, $response))->toBeTrue("question {$q->id} is not gradable: {$q->body}");
        if ($q->type === 'mcq') {
            expect($q->options)->toHaveKey($q->answer);
        }
    }
});

test('demo seeder can run twice without duplicates', function () {
    $this->seed(DemoSeeder::class);

    expect(User::where('role', 'parent')->count())->toBe(1);
    expect(Child::count())->toBe(2);
    expect(Classroom::count())->toBe(1);
    expect(Assignment::count())->toBe(2);
});

test('demo teacher has a classroom with budi and two assignments one of them done', function () {
    $room = Classroom::where('code', 'GURU3A')->sole();
    $budi = Child::where('name', 'Budi')->sole();

    expect($room->user->email)->toBe('guru@belajar.test');
    expect($room->children->pluck('id')->all())->toBe([$budi->id]);

    $statuses = $room->assignments->map(fn ($a) => $a->resultsFor([$budi->id])[$budi->id]->status)->sort()->values()->all();
    expect($statuses)->toBe([Assignment::DONE, Assignment::PENDING]);
});

test('demo budi has a three day streak and the teacher sees his hardest question', function () {
    $budi = Child::where('name', 'Budi')->sole();
    $room = Classroom::where('code', 'GURU3A')->sole();

    expect(App\Services\ChildStreak::for($budi))->current->toBe(3)->activeToday->toBeTrue();

    $hardest = App\Services\ClassroomInsights::hardQuestions($room)->first();
    expect($hardest)->wrong->toBe(3)->answers->toBe(3)->percent->toBe(100);
});
