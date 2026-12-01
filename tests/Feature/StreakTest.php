<?php

use App\Http\Controllers\ProgressReportController;
use App\Models\Attempt;
use App\Models\Child;
use App\Models\Module;
use App\Models\Subject;
use App\Models\User;
use App\Services\ChildBadges;
use App\Services\ChildStreak;
use Database\Seeders\SubjectSeeder;

beforeEach(function () {
    $this->seed(SubjectSeeder::class);
    $this->travelTo(now()->setDate(2026, 11, 25)->setTime(10, 0));
    $this->parent = User::factory()->create(['role' => 'parent']);
    $this->child = Child::factory()->for($this->parent)->create(['name' => 'Budi', 'grade' => 3]);
    $this->module = Module::factory()->for(Subject::where('slug', 'matematika')->first())->create(['grade' => 3]);
});

function quizOn(Child $child, Module $module, $when, bool $retry = false): Attempt
{
    $a = new Attempt(['child_id' => $child->id, 'module_id' => $module->id, 'correct' => 5, 'total' => 10, 'stars' => 1, 'is_retry' => $retry]);
    $a->created_at = $when;
    $a->save();

    return $a;
}

test('a child with no activity has no streak', function () {
    $streak = ChildStreak::for($this->child);

    expect($streak->current)->toBe(0);
    expect($streak->longest)->toBe(0);
    expect($streak->activeToday)->toBeFalse();
});

test('consecutive days up to today make the current streak and several quizzes a day count once', function () {
    quizOn($this->child, $this->module, now()->subDays(2));
    quizOn($this->child, $this->module, now()->subDay());
    quizOn($this->child, $this->module, now()->subDay()->addHour());
    quizOn($this->child, $this->module, now());

    $streak = ChildStreak::for($this->child);

    expect($streak->current)->toBe(3);
    expect($streak->longest)->toBe(3);
    expect($streak->activeToday)->toBeTrue();
});

test('the streak stays alive until today ends but breaks after a missed day', function () {
    quizOn($this->child, $this->module, now()->subDays(2));
    quizOn($this->child, $this->module, now()->subDay());
    expect(ChildStreak::for($this->child)->current)->toBe(2);
    expect(ChildStreak::for($this->child)->activeToday)->toBeFalse();

    $this->travel(1)->days();
    expect(ChildStreak::for($this->child)->current)->toBe(0);
    expect(ChildStreak::for($this->child)->longest)->toBe(2);
});

test('days are counted in the app timezone', function () {
    // 00.30 today and 23.30 yesterday are different days even though they are an hour apart
    $this->travelTo(now()->setTime(0, 30));
    quizOn($this->child, $this->module, now()->subHour());
    quizOn($this->child, $this->module, now());

    expect(ChildStreak::for($this->child)->current)->toBe(2);
});

test('retry quizzes and marking a module studied count as learning', function () {
    quizOn($this->child, $this->module, now()->subDay(), retry: true);
    $this->child->studiedModules()->attach($this->module->id);

    expect(ChildStreak::for($this->child)->current)->toBe(2);
});

test('the longest streak is remembered after it ends', function () {
    foreach (range(14, 11) as $daysAgo) {
        quizOn($this->child, $this->module, now()->subDays($daysAgo));
    }
    quizOn($this->child, $this->module, now());

    $streak = ChildStreak::for($this->child);
    expect($streak->current)->toBe(1);
    expect($streak->longest)->toBe(4);
});

test('the week strip shows the last seven days ending today', function () {
    quizOn($this->child, $this->module, now()->subDays(6));
    quizOn($this->child, $this->module, now()->subDays(7));
    quizOn($this->child, $this->module, now());

    $week = ChildStreak::for($this->child)->week;

    expect($week)->toHaveCount(7);
    expect($week->pluck('active')->all())->toBe([true, false, false, false, false, false, true]);
    expect($week->last()->isToday)->toBeTrue();
    expect($week->first()->date->toDateString())->toBe(now()->subDays(6)->toDateString());
});

test('seven days in a row earns the full week badge', function () {
    foreach (range(6, 1) as $daysAgo) {
        quizOn($this->child, $this->module, now()->subDays($daysAgo));
    }
    expect(ChildBadges::earnedKeys($this->child))->not->toContain('streak_week');

    quizOn($this->child, $this->module, now());
    expect(ChildBadges::earnedKeys($this->child))->toContain('streak_week');
});

test('the parent dashboard shows the streak', function () {
    quizOn($this->child, $this->module, now()->subDay());
    quizOn($this->child, $this->module, now());

    $this->actingAs($this->parent)->get('/dasbor')->assertOk()
        ->assertSee('2 hari berturut-turut')
        ->assertSee('Sudah belajar hari ini')
        ->assertSee('Terpanjang 2 hari');
});

test('the dashboard nudges when nothing was learned today yet', function () {
    quizOn($this->child, $this->module, now()->subDay());

    $this->actingAs($this->parent)->get('/dasbor')->assertOk()
        ->assertSee('Belum belajar hari ini');
});

test('the progress report includes the streak', function () {
    quizOn($this->child, $this->module, now());

    $html = view('reports.child', app(ProgressReportController::class)->data($this->child))->render();

    expect($html)->toContain('1 hari berturut-turut')->toContain('terpanjang 1 hari');
});
