<?php

use App\Models\AnswerLog;
use App\Models\Attempt;
use App\Models\Child;
use App\Models\Module;
use App\Models\Question;
use App\Models\Subject;
use App\Models\User;
use Database\Seeders\SubjectSeeder;

beforeEach(function () {
    $this->seed(SubjectSeeder::class);
    $this->parent = User::factory()->create(['role' => 'parent']);
    $this->child = Child::factory()->for($this->parent)->create(['name' => 'Budi', 'grade' => 3]);
    $this->math = Subject::where('slug', 'matematika')->first();
    $this->module = Module::factory()->for($this->math)->create(['grade' => 3, 'title' => 'Pecahan']);
});

function logAnswer(Child $child, Question $question, bool $correct): void
{
    $attempt = Attempt::create(['child_id' => $child->id, 'module_id' => $question->module_id, 'correct' => (int) $correct, 'total' => 1, 'stars' => $correct ? 3 : 0]);
    AnswerLog::create(['child_id' => $child->id, 'question_id' => $question->id, 'attempt_id' => $attempt->id, 'correct' => $correct]);
}

test('study toggle marks then unmarks the module for the active child', function () {
    $this->actingAs($this->parent)->withSession(['active_child_id' => $this->child->id]);

    $this->post(route('study.toggle', $this->module))->assertRedirect();
    expect($this->child->studiedModules()->pluck('modules.id')->all())->toBe([$this->module->id]);

    $this->post(route('study.toggle', $this->module))->assertRedirect();
    expect($this->child->studiedModules()->count())->toBe(0);
});

test('study toggle without an active child does nothing', function () {
    $this->actingAs($this->parent)->post(route('study.toggle', $this->module))->assertRedirect()->assertSessionHas('status');
    expect($this->child->studiedModules()->count())->toBe(0);
});

test('guest cannot toggle study', function () {
    $this->post(route('study.toggle', $this->module))->assertRedirect('/login');
});

test('wrong questions use only the latest answer', function () {
    $fixed = Question::factory()->for($this->module)->create();
    $stillWrong = Question::factory()->for($this->module)->create();
    $alwaysRight = Question::factory()->for($this->module)->create();

    logAnswer($this->child, $fixed, false);
    logAnswer($this->child, $fixed, true);
    logAnswer($this->child, $stillWrong, true);
    logAnswer($this->child, $stillWrong, false);
    logAnswer($this->child, $alwaysRight, true);

    expect($this->child->wrongQuestions()->pluck('id')->all())->toBe([$stillWrong->id]);
});

test('dashboard shows studied count average and wrong questions per subject', function () {
    Module::factory()->for($this->math)->create(['grade' => 3, 'title' => 'Bangun datar']);
    $this->child->studiedModules()->attach($this->module->id);
    Attempt::create(['child_id' => $this->child->id, 'module_id' => $this->module->id, 'correct' => 8, 'total' => 10, 'stars' => 2]);
    Attempt::create(['child_id' => $this->child->id, 'module_id' => $this->module->id, 'correct' => 6, 'total' => 10, 'stars' => 1]);
    $wrong = Question::factory()->for($this->module)->create(['body' => 'Soal pecahan yang salah']);
    logAnswer($this->child, $wrong, false);

    $this->actingAs($this->parent)->withSession(['active_child_id' => $this->child->id])
        ->get('/dasbor')->assertOk()
        ->assertSee('Budi')
        ->assertSee('1/2')
        ->assertSee('Soal pecahan yang salah')
        ->assertSee(route('quiz.show', [$this->module, 'ulang' => 1]), false);
});

test('dashboard average ignores retry attempts', function () {
    Attempt::create(['child_id' => $this->child->id, 'module_id' => $this->module->id, 'correct' => 5, 'total' => 10, 'stars' => 0]);
    Attempt::create(['child_id' => $this->child->id, 'module_id' => $this->module->id, 'correct' => 10, 'total' => 10, 'stars' => 0, 'is_retry' => true]);

    $this->actingAs($this->parent)->withSession(['active_child_id' => $this->child->id])
        ->get('/dasbor')->assertOk()->assertSee('50');
});

test('dashboard fallback child becomes the active child', function () {
    $this->actingAs($this->parent)->get('/dasbor')->assertOk()->assertSee('Budi');

    expect(session('active_child_id'))->toBe($this->child->id);
});

test('module page asks a parent without active child to pick one', function () {
    $this->actingAs($this->parent)->get(route('modules.show', $this->module))
        ->assertOk()->assertSee('Pilih anak untuk mencatat progres')->assertDontSee(route('study.toggle', $this->module), false);
});

test('dashboard without children invites to add one', function () {
    $lonely = User::factory()->create(['role' => 'parent']);

    $this->actingAs($lonely)->get('/dasbor')->assertOk()->assertSee(route('children.create'), false);
});

test('dashboard sends teacher and admin to their own pages', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/dasbor')->assertRedirect(route('admin.dashboard'));
    $this->actingAs(User::factory()->create(['role' => 'teacher']))->get('/dasbor')->assertRedirect();
});

test('retry quiz contains only wrong questions and gives no new stars', function () {
    $wrong = Question::factory()->for($this->module)->create(['answer' => 1]);
    $right = Question::factory()->for($this->module)->create(['answer' => 1]);
    logAnswer($this->child, $wrong, false);
    logAnswer($this->child, $right, true);

    $this->actingAs($this->parent)->withSession(['active_child_id' => $this->child->id]);
    $ids = collect($this->get(route('quiz.show', [$this->module, 'ulang' => 1]))->assertOk()->viewData('questions'))->pluck('id')->all();
    expect($ids)->toBe([$wrong->id]);

    $this->postJson(route('quiz.finish', $this->module), ['answers' => [['question_id' => $wrong->id, 'response' => 1]], 'retry' => true])
        ->assertOk();
    $retry = Attempt::where('is_retry', true)->sole();
    expect($retry->stars)->toBe(0);
    expect($this->child->wrongQuestions()->count())->toBe(0);
});

test('retry with nothing wrong shows a message', function () {
    Question::factory()->for($this->module)->create();

    $this->actingAs($this->parent)->withSession(['active_child_id' => $this->child->id])
        ->get(route('quiz.show', [$this->module, 'ulang' => 1]))->assertOk()->assertSee('Tidak ada soal untuk diulang');
});

test('module list shows studied mark and best stars for the active child', function () {
    $this->child->studiedModules()->attach($this->module->id);
    Attempt::create(['child_id' => $this->child->id, 'module_id' => $this->module->id, 'correct' => 10, 'total' => 10, 'stars' => 3]);

    $this->actingAs($this->parent)->withSession(['active_child_id' => $this->child->id])
        ->get('/kelas/3/matematika')->assertOk()->assertSee('Dipelajari')->assertSee('3 bintang');
});
