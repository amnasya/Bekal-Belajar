<?php

use App\Models\Attempt;
use App\Models\AnswerLog;
use App\Models\Child;
use App\Models\Module;
use App\Models\Question;
use App\Models\User;
use Database\Seeders\SubjectSeeder;

beforeEach(function () {
    $this->seed(SubjectSeeder::class);
    $this->module = Module::factory()->create();
});

function quizQuestionIds($response): array
{
    return collect($response->viewData('questions'))->pluck('id')->all();
}

test('quiz takes at most ten random questions from the module', function () {
    Question::factory()->count(15)->for($this->module)->create();
    Question::factory()->count(3)->for(Module::factory()->create())->create();

    $ids = quizQuestionIds($this->get(route('quiz.show', $this->module))->assertOk());

    expect($ids)->toHaveCount(10);
    expect(Question::whereIn('id', $ids)->pluck('module_id')->unique()->all())->toBe([$this->module->id]);
});

test('quiz page never sends the answers to the browser', function () {
    Question::factory()->shortAnswer(['rahasia-jawaban'])->for($this->module)->create();

    $this->get(route('quiz.show', $this->module))->assertOk()->assertDontSee('rahasia-jawaban');
});

test('module without questions has no quiz', function () {
    $this->get(route('quiz.show', $this->module))->assertNotFound();
    $this->get(route('modules.show', $this->module))->assertOk()->assertDontSee(route('quiz.show', $this->module), false);
});

test('module with questions links to its quiz', function () {
    Question::factory()->for($this->module)->create();

    $this->get(route('modules.show', $this->module))->assertSee(route('quiz.show', $this->module), false);
});

test('answer endpoint returns correctness and explanation', function () {
    $question = Question::factory()->for($this->module)->create(['answer' => 1, 'explanation' => 'Karena 1 + 1 = 2.']);

    $this->postJson(route('quiz.answer', $this->module), ['question_id' => $question->id, 'response' => 1])
        ->assertOk()->assertJson(['correct' => true, 'explanation' => 'Karena 1 + 1 = 2.']);

    $this->postJson(route('quiz.answer', $this->module), ['question_id' => $question->id, 'response' => 0])
        ->assertOk()->assertJson(['correct' => false])->assertJsonStructure(['answer_text']);
});

test('answer endpoint rejects a question from another module', function () {
    $other = Question::factory()->for(Module::factory()->create())->create();

    $this->postJson(route('quiz.answer', $this->module), ['question_id' => $other->id, 'response' => 1])->assertNotFound();
});

test('guest finishing a quiz gets stars but nothing is saved', function () {
    $questions = Question::factory()->count(5)->for($this->module)->create(['answer' => 1]);

    $answers = $questions->map(fn ($q, $i) => ['question_id' => $q->id, 'response' => $i < 4 ? 1 : 0])->all();

    $this->postJson(route('quiz.finish', $this->module), ['answers' => $answers])
        ->assertOk()->assertJson(['correct' => 4, 'total' => 5, 'stars' => 2, 'saved' => false]);

    expect(Attempt::count())->toBe(0);
    expect(AnswerLog::count())->toBe(0);
});

test('parent with an active child saves one attempt and one log per question', function () {
    $parent = User::factory()->create(['role' => 'parent']);
    $child = Child::factory()->for($parent)->create();
    $questions = Question::factory()->count(3)->for($this->module)->create(['answer' => 1]);
    $answers = $questions->map(fn ($q, $i) => ['question_id' => $q->id, 'response' => $i === 0 ? 0 : 1])->all();

    $this->actingAs($parent)->withSession(['active_child_id' => $child->id])
        ->postJson(route('quiz.finish', $this->module), ['answers' => $answers])
        ->assertOk()->assertJson(['correct' => 2, 'total' => 3, 'stars' => 1, 'saved' => true]);

    $attempt = Attempt::sole();
    expect($attempt->child_id)->toBe($child->id);
    expect($attempt->module_id)->toBe($this->module->id);
    expect([$attempt->correct, $attempt->total, $attempt->stars])->toBe([2, 3, 1]);
    expect(AnswerLog::where('attempt_id', $attempt->id)->count())->toBe(3);
    expect(AnswerLog::where('question_id', $questions[0]->id)->value('correct'))->toBeFalse();
});

test('finishing twice saves two separate attempts', function () {
    $parent = User::factory()->create(['role' => 'parent']);
    $child = Child::factory()->for($parent)->create();
    $question = Question::factory()->for($this->module)->create(['answer' => 1]);
    $payload = ['answers' => [['question_id' => $question->id, 'response' => 1]]];

    $this->actingAs($parent)->withSession(['active_child_id' => $child->id]);
    $this->postJson(route('quiz.finish', $this->module), $payload)->assertOk();
    $this->postJson(route('quiz.finish', $this->module), $payload)->assertOk();

    expect(Attempt::count())->toBe(2);
});

test('active child of another parent is ignored', function () {
    $parent = User::factory()->create(['role' => 'parent']);
    $strangerChild = Child::factory()->for(User::factory()->create(['role' => 'parent']))->create();
    $question = Question::factory()->for($this->module)->create(['answer' => 1]);

    $this->actingAs($parent)->withSession(['active_child_id' => $strangerChild->id])
        ->postJson(route('quiz.finish', $this->module), ['answers' => [['question_id' => $question->id, 'response' => 1]]])
        ->assertOk()->assertJson(['saved' => false]);

    expect(Attempt::count())->toBe(0);
});

test('finish rejects empty answers and foreign questions', function () {
    $other = Question::factory()->for(Module::factory()->create())->create();

    $this->postJson(route('quiz.finish', $this->module), ['answers' => []])->assertUnprocessable();
    $this->postJson(route('quiz.finish', $this->module), ['answers' => [['question_id' => $other->id, 'response' => 1]]])->assertUnprocessable();
});

test('finish grades matching answers sent as left to right map', function () {
    $question = Question::factory()->matching()->for($this->module)->create();

    $this->postJson(route('quiz.finish', $this->module), ['answers' => [[
        'question_id' => $question->id,
        'response' => ['Kucing' => 'Mengeong', 'Ayam' => 'Berkokok'],
    ]]])->assertOk()->assertJson(['correct' => 1, 'stars' => 3]);
});
