<?php

use App\Models\Attempt;
use App\Models\Child;
use App\Models\Classroom;
use App\Models\Module;
use App\Models\Subject;
use App\Models\User;
use Database\Seeders\SubjectSeeder;

beforeEach(function () {
    $this->teacher = User::factory()->create(['role' => 'teacher']);
    $this->otherTeacher = User::factory()->create(['role' => 'teacher']);
    $this->parent = User::factory()->create(['role' => 'parent']);
    $this->child = Child::factory()->for($this->parent)->create(['name' => 'Budi', 'grade' => 3]);
});

test('teacher creates a classroom with a generated join code', function () {
    $this->actingAs($this->teacher)->post('/ruang-kelas', ['name' => 'Kelas 3A', 'grade' => 3])->assertRedirect();

    $room = Classroom::sole();
    expect($room->user_id)->toBe($this->teacher->id);
    expect($room->code)->toMatch('/^[A-HJKMNP-Z2-9]{6}$/');
});

test('teacher updates and deletes own classroom', function () {
    $room = Classroom::factory()->for($this->teacher)->create(['grade' => 3]);

    $this->actingAs($this->teacher)->put("/ruang-kelas/{$room->id}", ['name' => 'Kelas 3B', 'grade' => 3])->assertRedirect();
    expect($room->fresh()->name)->toBe('Kelas 3B');

    $this->actingAs($this->teacher)->delete("/ruang-kelas/{$room->id}")->assertRedirect('/ruang-kelas');
    expect(Classroom::count())->toBe(0);
});

test('classroom list shows only own classrooms', function () {
    Classroom::factory()->for($this->teacher)->create(['name' => 'Kelasku']);
    Classroom::factory()->for($this->otherTeacher)->create(['name' => 'Kelas orang lain']);

    $this->actingAs($this->teacher)->get('/ruang-kelas')->assertOk()->assertSee('Kelasku')->assertDontSee('Kelas orang lain');
});

test('teacher cannot open or change another teachers classroom', function () {
    $room = Classroom::factory()->for($this->otherTeacher)->create(['grade' => 3]);

    $this->actingAs($this->teacher)->get("/ruang-kelas/{$room->id}")->assertForbidden();
    $this->actingAs($this->teacher)->get("/ruang-kelas/{$room->id}/edit")->assertForbidden();
    $this->actingAs($this->teacher)->put("/ruang-kelas/{$room->id}", ['name' => 'X', 'grade' => 3])->assertForbidden();
    $this->actingAs($this->teacher)->delete("/ruang-kelas/{$room->id}")->assertForbidden();
    expect(Classroom::find($room->id))->not->toBeNull();
});

test('parents and guests cannot open classroom pages', function () {
    $this->actingAs($this->parent)->get('/ruang-kelas')->assertForbidden();
    auth()->logout();
    $this->get('/ruang-kelas')->assertRedirect('/login');
});

test('classroom grade outside one to six is rejected', function () {
    $this->actingAs($this->teacher)->post('/ruang-kelas', ['name' => 'Kelas 7', 'grade' => 7])->assertSessionHasErrors('grade');
    expect(Classroom::count())->toBe(0);
});

test('parent joins a classroom for own child with the code in any case', function () {
    $room = Classroom::factory()->for($this->teacher)->create(['grade' => 3, 'code' => 'ABC234']);

    $this->actingAs($this->parent)->post("/anak/{$this->child->id}/kelas", ['code' => ' abc234 '])
        ->assertRedirect()->assertSessionHasNoErrors();

    expect($this->child->classrooms()->pluck('classrooms.id')->all())->toBe([$room->id]);
});

test('joining twice does not duplicate the membership', function () {
    $room = Classroom::factory()->for($this->teacher)->create(['grade' => 3, 'code' => 'ABC234']);

    $this->actingAs($this->parent)->post("/anak/{$this->child->id}/kelas", ['code' => 'ABC234']);
    $this->actingAs($this->parent)->post("/anak/{$this->child->id}/kelas", ['code' => 'ABC234']);

    expect($room->children()->count())->toBe(1);
});

test('unknown code and grade mismatch are rejected', function () {
    Classroom::factory()->for($this->teacher)->create(['grade' => 2, 'code' => 'GRADE2']);

    $this->actingAs($this->parent)->post("/anak/{$this->child->id}/kelas", ['code' => 'NOPE99'])->assertSessionHasErrors('code');
    $this->actingAs($this->parent)->post("/anak/{$this->child->id}/kelas", ['code' => 'GRADE2'])->assertSessionHasErrors('code');

    expect($this->child->classrooms()->count())->toBe(0);
});

test('parent cannot join or leave a classroom for another parents child', function () {
    $room = Classroom::factory()->for($this->teacher)->create(['grade' => 3, 'code' => 'ABC234']);
    $stranger = User::factory()->create(['role' => 'parent']);

    $this->actingAs($stranger)->post("/anak/{$this->child->id}/kelas", ['code' => 'ABC234'])->assertForbidden();

    $room->children()->attach($this->child);
    $this->actingAs($stranger)->delete("/anak/{$this->child->id}/kelas/{$room->id}")->assertForbidden();
    expect($room->children()->count())->toBe(1);
});

test('parent takes own child out of a classroom', function () {
    $room = Classroom::factory()->for($this->teacher)->create(['grade' => 3]);
    $room->children()->attach($this->child);

    $this->actingAs($this->parent)->delete("/anak/{$this->child->id}/kelas/{$room->id}")->assertRedirect();

    expect($room->children()->count())->toBe(0);
});

test('children page shows joined classrooms', function () {
    $room = Classroom::factory()->for($this->teacher)->create(['grade' => 3, 'name' => 'Kelas 3A Pak Guru']);
    $room->children()->attach($this->child);

    $this->actingAs($this->parent)->get('/anak')->assertOk()->assertSee('Kelas 3A Pak Guru');
});

test('classroom page lists members with their quiz results and no outsiders', function () {
    $this->seed(SubjectSeeder::class);
    $module = Module::factory()->for(Subject::where('slug', 'matematika')->first())->create(['grade' => 3]);
    $room = Classroom::factory()->for($this->teacher)->create(['grade' => 3]);
    $room->children()->attach($this->child);
    Child::factory()->create(['name' => 'Orang Luar', 'grade' => 3]);

    Attempt::create(['child_id' => $this->child->id, 'module_id' => $module->id, 'correct' => 7, 'total' => 10, 'stars' => 1]);
    Attempt::create(['child_id' => $this->child->id, 'module_id' => $module->id, 'correct' => 10, 'total' => 10, 'stars' => 0, 'is_retry' => true]);

    $this->actingAs($this->teacher)->get("/ruang-kelas/{$room->id}")->assertOk()
        ->assertSee('Budi')
        ->assertSee($room->code)
        ->assertSee('70')
        ->assertDontSee('Orang Luar');
});

test('teacher removes a member from own classroom only', function () {
    $room = Classroom::factory()->for($this->teacher)->create(['grade' => 3]);
    $room->children()->attach($this->child);

    $this->actingAs($this->otherTeacher)->delete("/ruang-kelas/{$room->id}/murid/{$this->child->id}")->assertForbidden();
    expect($room->children()->count())->toBe(1);

    $this->actingAs($this->teacher)->delete("/ruang-kelas/{$room->id}/murid/{$this->child->id}")->assertRedirect();
    expect($room->children()->count())->toBe(0);
    expect(Child::find($this->child->id))->not->toBeNull();
});

test('teacher dashboard goes to the classroom list', function () {
    $this->actingAs($this->teacher)->get('/dasbor')->assertRedirect(route('classrooms.index'));
});
