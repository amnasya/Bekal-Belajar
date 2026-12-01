<?php

use App\Models\Attempt;
use App\Models\Child;
use App\Models\Module;
use App\Models\Question;
use App\Models\Subject;
use App\Models\User;
use App\Services\ChildBadges;
use Carbon\CarbonInterface;
use Database\Seeders\SubjectSeeder;

beforeEach(function () {
    $this->seed(SubjectSeeder::class);
    $this->parent = User::factory()->create(['role' => 'parent']);
    $this->child = Child::factory()->for($this->parent)->create(['name' => 'Budi', 'grade' => 3, 'weekly_goal' => 2]);
    $this->math = Subject::where('slug', 'matematika')->first();
    $this->module = Module::factory()->for($this->math)->create(['grade' => 3]);
});

function attemptAt(Child $child, Module $module, $when, int $stars = 1, bool $retry = false): Attempt
{
    $a = new Attempt(['child_id' => $child->id, 'module_id' => $module->id, 'correct' => 6, 'total' => 10, 'stars' => $stars, 'is_retry' => $retry]);
    $a->created_at = $when;
    $a->save();

    return $a;
}

function earned(Child $child): array
{
    return ChildBadges::for($child)->where('earned', true)->pluck('key')->sort()->values()->all();
}

test('weekly goal is set on the child form and must stay between one and twenty', function () {
    $this->actingAs($this->parent)->put("/anak/{$this->child->id}", ['name' => 'Budi', 'grade' => 3, 'weekly_goal' => 5])->assertRedirect();
    expect($this->child->fresh()->weekly_goal)->toBe(5);

    $this->actingAs($this->parent)->put("/anak/{$this->child->id}", ['name' => 'Budi', 'grade' => 3, 'weekly_goal' => 0])->assertSessionHasErrors('weekly_goal');
    $this->actingAs($this->parent)->put("/anak/{$this->child->id}", ['name' => 'Budi', 'grade' => 3, 'weekly_goal' => 21])->assertSessionHasErrors('weekly_goal');
});

test('a new child gets the default weekly goal', function () {
    $this->actingAs($this->parent)->post('/anak', ['name' => 'Ani', 'grade' => 1]);

    expect(Child::where('name', 'Ani')->sole()->weekly_goal)->toBe(Child::DEFAULT_WEEKLY_GOAL);
});

test('quizzes this week count normal quizzes from monday only', function () {
    $monday = now()->startOfWeek(CarbonInterface::MONDAY);
    $this->travelTo($monday->copy()->addDays(2)->setTime(10, 0));
    attemptAt($this->child, $this->module, $monday->copy()->subMinute());
    attemptAt($this->child, $this->module, $monday->copy()->addHour());
    attemptAt($this->child, $this->module, now(), retry: true);
    attemptAt($this->child, $this->module, now());

    expect($this->child->quizzesThisWeek())->toBe(2);
});

test('no badges before any quiz', function () {
    expect(earned($this->child))->toBe([]);
    expect(ChildBadges::for($this->child))->toHaveCount(count(ChildBadges::DEFINITIONS));
});

test('first quiz three stars persistence and weekly goal badges', function () {
    attemptAt($this->child, $this->module, now()->subWeeks(2), stars: 1);
    expect(earned($this->child))->toBe(['first_quiz']);

    attemptAt($this->child, $this->module, now()->subWeeks(2), stars: 3);
    attemptAt($this->child, $this->module, now(), stars: 0, retry: true);

    expect(earned($this->child))->toBe(['first_quiz', 'goal_met', 'never_give_up', 'three_stars']);
});

test('ten quizzes earns the diligent badge', function () {
    foreach (range(1, 10) as $i) {
        attemptAt($this->child, $this->module, now()->subWeeks($i));
    }

    expect(earned($this->child))->toContain('ten_quizzes');
    expect(earned($this->child))->not->toContain('goal_met');
});

test('quizzes in three subjects earns the explorer badge', function () {
    foreach (['matematika', 'bahasa-indonesia', 'ipas'] as $slug) {
        $m = Module::factory()->for(Subject::where('slug', $slug)->first())->create(['grade' => 3]);
        attemptAt($this->child, $m, now()->subWeeks(3));
    }

    expect(earned($this->child))->toContain('explorer');
});

test('studying every module of one subject in the childs grade earns the subject badge', function () {
    $second = Module::factory()->for($this->math)->create(['grade' => 3]);
    Module::factory()->for($this->math)->create(['grade' => 2]);

    $this->child->studiedModules()->attach($this->module->id);
    expect(earned($this->child))->not->toContain('subject_done');

    $this->child->studiedModules()->attach($second->id);
    expect(earned($this->child))->toContain('subject_done');
});

test('dashboard shows the weekly goal progress and badges', function () {
    attemptAt($this->child, $this->module, now(), stars: 3);

    $this->actingAs($this->parent)->withSession(['active_child_id' => $this->child->id])
        ->get('/dasbor')->assertOk()
        ->assertSee('Target minggu ini')
        ->assertSee('1 dari 2 kuis')
        ->assertSee('Kuis pertama')
        ->assertSee('Bintang tiga');
});

test('finishing a quiz reports badges earned by that quiz only', function () {
    $q = Question::factory()->for($this->module)->create(['type' => 'mcq', 'options' => ['a', 'b'], 'answer' => 1]);
    $this->actingAs($this->parent)->withSession(['active_child_id' => $this->child->id]);

    $first = $this->postJson(route('quiz.finish', $this->module), ['answers' => [['question_id' => $q->id, 'response' => 1]]])->assertOk();
    expect(collect($first->json('new_badges'))->pluck('key')->sort()->values()->all())->toBe(['first_quiz', 'three_stars']);

    $second = $this->postJson(route('quiz.finish', $this->module), ['answers' => [['question_id' => $q->id, 'response' => 1]]])->assertOk();
    expect(collect($second->json('new_badges'))->pluck('key')->all())->toBe(['goal_met']);
});

test('guest quiz reports no badges', function () {
    $q = Question::factory()->for($this->module)->create(['type' => 'mcq', 'options' => ['a', 'b'], 'answer' => 1]);

    $this->postJson(route('quiz.finish', $this->module), ['answers' => [['question_id' => $q->id, 'response' => 1]]])
        ->assertOk()->assertJsonPath('new_badges', []);
});
