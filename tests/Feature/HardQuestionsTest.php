<?php

use App\Models\AnswerLog;
use App\Models\Attempt;
use App\Models\Child;
use App\Models\Classroom;
use App\Models\Module;
use App\Models\Question;
use App\Models\Subject;
use App\Models\User;
use App\Services\ClassroomInsights;
use Database\Seeders\SubjectSeeder;

beforeEach(function () {
    $this->seed(SubjectSeeder::class);
    $this->teacher = User::factory()->create(['role' => 'teacher']);
    $this->room = Classroom::factory()->for($this->teacher)->create(['grade' => 3]);
    $parent = User::factory()->create(['role' => 'parent']);
    $this->budi = Child::factory()->for($parent)->create(['name' => 'Budi', 'grade' => 3]);
    $this->sari = Child::factory()->for($parent)->create(['name' => 'Sari', 'grade' => 3]);
    $this->room->children()->attach([$this->budi->id, $this->sari->id]);

    $this->module = Module::factory()->for(Subject::where('slug', 'matematika')->first())->create(['grade' => 3, 'title' => 'Bilangan sampai 1.000']);
});

/** @param array<int, bool> $answers question id => correct */
function answered(Child $child, Module $module, array $answers, bool $retry = false): void
{
    $attempt = Attempt::create(['child_id' => $child->id, 'module_id' => $module->id, 'correct' => count(array_filter($answers)), 'total' => count($answers), 'stars' => 1, 'is_retry' => $retry]);
    foreach ($answers as $questionId => $correct) {
        AnswerLog::create(['child_id' => $child->id, 'question_id' => $questionId, 'attempt_id' => $attempt->id, 'correct' => $correct]);
    }
}

test('questions are ranked by how often the class answered them wrong and easy ones are left out', function () {
    [$a, $b, $c] = Question::factory()->count(3)->for($this->module)->create();
    answered($this->budi, $this->module, [$a->id => false, $b->id => false, $c->id => true]);
    answered($this->sari, $this->module, [$a->id => false, $b->id => true, $c->id => true]);

    $rows = ClassroomInsights::hardQuestions($this->room);

    expect($rows->map(fn ($r) => $r->question->id)->all())->toBe([$a->id, $b->id]);
    expect($rows->first())->wrong->toBe(2)->answers->toBe(2)->childrenWrong->toBe(2)->percent->toBe(100);
    expect($rows->last())->wrong->toBe(1)->answers->toBe(2)->childrenWrong->toBe(1)->percent->toBe(50);
});

test('retry answers, outsiders and other grades do not count', function () {
    $q = Question::factory()->for($this->module)->create();
    $grade1 = Module::factory()->for(Subject::where('slug', 'matematika')->first())->create(['grade' => 1]);
    $other = Question::factory()->for($grade1)->create();
    $outsider = Child::factory()->for(User::factory()->create(['role' => 'parent']))->create(['grade' => 3]);

    answered($this->budi, $this->module, [$q->id => true]);
    answered($this->budi, $this->module, [$q->id => false], retry: true);
    answered($outsider, $this->module, [$q->id => false]);
    answered($this->sari, $grade1, [$other->id => false]);

    expect(ClassroomInsights::hardQuestions($this->room))->toBeEmpty();
});

test('at most five questions are listed', function () {
    $questions = Question::factory()->count(7)->for($this->module)->create();
    answered($this->budi, $this->module, $questions->mapWithKeys(fn ($q) => [$q->id => false])->all());

    expect(ClassroomInsights::hardQuestions($this->room))->toHaveCount(ClassroomInsights::HARD_QUESTION_LIMIT);
});

test('a classroom without members has no hard questions', function () {
    $empty = Classroom::factory()->for($this->teacher)->create(['grade' => 3]);

    expect(ClassroomInsights::hardQuestions($empty))->toBeEmpty();
});

test('the classroom page lists hard questions with a shortcut to assign the module', function () {
    $q = Question::factory()->for($this->module)->create(['body' => 'Berapa 345 + 210?']);
    answered($this->budi, $this->module, [$q->id => false]);
    answered($this->sari, $this->module, [$q->id => true]);

    $this->actingAs($this->teacher)->get("/ruang-kelas/{$this->room->id}")->assertOk()
        ->assertSee('Soal paling sulit')
        ->assertSee('Berapa 345 + 210?')
        ->assertSee('1 dari 2 jawaban salah')
        ->assertSee("modul={$this->module->id}", false);
});

test('a module that is already a task offers to assign it again', function () {
    $q = Question::factory()->for($this->module)->create();
    answered($this->budi, $this->module, [$q->id => false]);
    $this->room->assignments()->create(['module_id' => $this->module->id, 'due_on' => now()->addWeek()->toDateString()]);

    $this->actingAs($this->teacher)->get("/ruang-kelas/{$this->room->id}")->assertOk()
        ->assertSee('Tugaskan ulang')->assertDontSee('Jadikan tugas');
});

test('the classroom page explains when there are no hard questions yet', function () {
    $this->actingAs($this->teacher)->get("/ruang-kelas/{$this->room->id}")->assertOk()
        ->assertSee('Belum ada soal yang dijawab salah');
});

test('the assign shortcut preselects the module in the new task form', function () {
    $this->actingAs($this->teacher)->get("/ruang-kelas/{$this->room->id}?modul={$this->module->id}")->assertOk()
        ->assertSee("<option value=\"{$this->module->id}\" selected", false);
});
