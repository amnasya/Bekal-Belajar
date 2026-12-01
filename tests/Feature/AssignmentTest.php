<?php

use App\Models\Assignment;
use App\Models\Attempt;
use App\Models\Child;
use App\Models\Classroom;
use App\Models\Module;
use App\Models\Subject;
use App\Models\User;
use Database\Seeders\SubjectSeeder;

beforeEach(function () {
    $this->seed(SubjectSeeder::class);
    $this->math = Subject::where('slug', 'matematika')->first();
    $this->module = Module::factory()->for($this->math)->create(['grade' => 3, 'title' => 'Pecahan sederhana']);
    $this->teacher = User::factory()->create(['role' => 'teacher']);
    $this->room = Classroom::factory()->for($this->teacher)->create(['grade' => 3]);
    $this->parent = User::factory()->create(['role' => 'parent']);
    $this->child = Child::factory()->for($this->parent)->create(['name' => 'Budi', 'grade' => 3]);
    $this->room->children()->attach($this->child);
});

function quizAttempt(Child $child, Module $module, int $correct = 8, bool $retry = false): Attempt
{
    return Attempt::create(['child_id' => $child->id, 'module_id' => $module->id, 'correct' => $correct, 'total' => 10, 'stars' => $correct >= 8 ? 2 : 0, 'is_retry' => $retry]);
}

test('teacher gives an assignment with a due date and note', function () {
    $this->actingAs($this->teacher)->post("/ruang-kelas/{$this->room->id}/tugas", [
        'module_id' => $this->module->id, 'due_on' => now()->addDays(3)->toDateString(), 'note' => 'Baca dulu halaman 1-5',
    ])->assertRedirect()->assertSessionHasNoErrors();

    $a = Assignment::sole();
    expect($a->classroom_id)->toBe($this->room->id);
    expect($a->note)->toBe('Baca dulu halaman 1-5');
});

test('assignment module must match the classroom grade and due date cannot be in the past', function () {
    $grade2 = Module::factory()->for($this->math)->create(['grade' => 2]);

    $this->actingAs($this->teacher)->post("/ruang-kelas/{$this->room->id}/tugas", ['module_id' => $grade2->id, 'due_on' => now()->addDay()->toDateString()])
        ->assertSessionHasErrors('module_id');
    $this->actingAs($this->teacher)->post("/ruang-kelas/{$this->room->id}/tugas", ['module_id' => $this->module->id, 'due_on' => now()->subDay()->toDateString()])
        ->assertSessionHasErrors('due_on');
    $this->actingAs($this->teacher)->post("/ruang-kelas/{$this->room->id}/tugas", ['module_id' => $this->module->id, 'due_on' => now()->addDay()->toDateString(), 'note' => str_repeat('a', 501)])
        ->assertSessionHasErrors('note');

    expect(Assignment::count())->toBe(0);
});

test('another teacher cannot give see or delete assignments of the classroom', function () {
    $other = User::factory()->create(['role' => 'teacher']);
    $a = Assignment::factory()->for($this->room)->for($this->module)->create();

    $this->actingAs($other)->post("/ruang-kelas/{$this->room->id}/tugas", ['module_id' => $this->module->id, 'due_on' => now()->addDay()->toDateString()])->assertForbidden();
    $this->actingAs($other)->get("/ruang-kelas/{$this->room->id}/tugas/{$a->id}")->assertForbidden();
    $this->actingAs($other)->delete("/ruang-kelas/{$this->room->id}/tugas/{$a->id}")->assertForbidden();
    expect(Assignment::count())->toBe(1);
});

test('assignment of another classroom is not reachable through this classroom url', function () {
    $otherRoom = Classroom::factory()->for($this->teacher)->create(['grade' => 3]);
    $a = Assignment::factory()->for($otherRoom)->for($this->module)->create();

    $this->actingAs($this->teacher)->get("/ruang-kelas/{$this->room->id}/tugas/{$a->id}")->assertNotFound();
});

test('teacher deletes an assignment', function () {
    $a = Assignment::factory()->for($this->room)->for($this->module)->create();

    $this->actingAs($this->teacher)->delete("/ruang-kelas/{$this->room->id}/tugas/{$a->id}")->assertRedirect();
    expect(Assignment::count())->toBe(0);
});

test('status counts only normal quizzes taken after the assignment was given', function () {
    $this->travelTo(now()->subDays(2));
    quizAttempt($this->child, $this->module);
    $this->travelBack();

    $a = Assignment::factory()->for($this->room)->for($this->module)->create(['due_on' => now()->addDays(2)->toDateString()]);
    expect($a->resultsFor([$this->child->id])[$this->child->id]->status)->toBe(Assignment::PENDING);

    $this->travel(1)->minutes();
    quizAttempt($this->child, $this->module, 10, retry: true);
    expect($a->resultsFor([$this->child->id])[$this->child->id]->status)->toBe(Assignment::PENDING);

    quizAttempt($this->child, $this->module, 9);
    $result = $a->resultsFor([$this->child->id])[$this->child->id];
    expect($result->status)->toBe(Assignment::DONE);
    expect($result->percent)->toBe(90);
});

test('status is overdue after the due day and late when done after it', function () {
    $a = Assignment::factory()->for($this->room)->for($this->module)->create(['due_on' => now()->toDateString()]);
    expect($a->resultsFor([$this->child->id])[$this->child->id]->status)->toBe(Assignment::PENDING);

    $this->travelTo(now()->addDay()->startOfDay()->addHour());
    expect($a->resultsFor([$this->child->id])[$this->child->id]->status)->toBe(Assignment::OVERDUE);

    quizAttempt($this->child, $this->module);
    expect($a->resultsFor([$this->child->id])[$this->child->id]->status)->toBe(Assignment::DONE_LATE);
});

test('assignment detail page shows each member status', function () {
    $ani = Child::factory()->for($this->parent)->create(['name' => 'Ani', 'grade' => 3]);
    $this->room->children()->attach($ani);
    $a = Assignment::factory()->for($this->room)->for($this->module)->create();
    $this->travel(1)->minutes();
    quizAttempt($this->child, $this->module);

    $this->actingAs($this->teacher)->get("/ruang-kelas/{$this->room->id}/tugas/{$a->id}")->assertOk()
        ->assertSee('Pecahan sederhana')
        ->assertSeeInOrder(['Ani', 'Belum'])
        ->assertSeeInOrder(['Budi', 'Selesai', '80']);
});

test('classroom page shows how many members finished each assignment', function () {
    Assignment::factory()->for($this->room)->for($this->module)->create();
    $this->travel(1)->minutes();
    quizAttempt($this->child, $this->module);

    $this->actingAs($this->teacher)->get("/ruang-kelas/{$this->room->id}")->assertOk()->assertSee('1/1 selesai');
});

test('parent dashboard lists assignments of the active childs classrooms', function () {
    Assignment::factory()->for($this->room)->for($this->module)->create(['note' => 'Kerjakan sebelum Jumat']);
    $outside = Classroom::factory()->create(['grade' => 3]);
    $otherModule = Module::factory()->for($this->math)->create(['grade' => 3, 'title' => 'Modul kelas lain']);
    Assignment::factory()->for($outside)->for($otherModule)->create();

    $this->actingAs($this->parent)->withSession(['active_child_id' => $this->child->id])
        ->get('/dasbor')->assertOk()
        ->assertSee('Tugas dari guru')
        ->assertSee('Pecahan sederhana')
        ->assertSee('Kerjakan sebelum Jumat')
        ->assertSee(route('modules.show', $this->module), false)
        ->assertDontSee('Modul kelas lain');
});

test('leaving the classroom hides its assignments from the parent', function () {
    Assignment::factory()->for($this->room)->for($this->module)->create();
    $this->room->children()->detach($this->child);

    $this->actingAs($this->parent)->withSession(['active_child_id' => $this->child->id])
        ->get('/dasbor')->assertOk()->assertDontSee('Pecahan sederhana');
});
