<?php

use App\Models\Child;
use App\Models\User;

beforeEach(function () {
    $this->parent = User::factory()->create(['role' => 'parent']);
    $this->otherParent = User::factory()->create(['role' => 'parent']);
});

test('parent creates updates and deletes own child', function () {
    $this->actingAs($this->parent)->post('/anak', ['name' => 'Budi', 'grade' => 3])->assertRedirect('/anak');
    $child = Child::sole();
    expect($child->user_id)->toBe($this->parent->id);

    $this->actingAs($this->parent)->put("/anak/{$child->id}", ['name' => 'Budi Santoso', 'grade' => 4])->assertRedirect('/anak');
    expect($child->fresh()->only('name', 'grade'))->toBe(['name' => 'Budi Santoso', 'grade' => 4]);

    $this->actingAs($this->parent)->get('/anak')->assertOk()->assertSee('Budi Santoso');

    $this->actingAs($this->parent)->delete("/anak/{$child->id}")->assertRedirect('/anak');
    expect(Child::count())->toBe(0);
});

test('first child becomes the active child', function () {
    $this->actingAs($this->parent)->post('/anak', ['name' => 'Budi', 'grade' => 3]);

    expect(session('active_child_id'))->toBe(Child::sole()->id);
});

test('parent cannot touch another parents child', function () {
    $child = Child::factory()->for($this->otherParent)->create();

    $this->actingAs($this->parent)->get("/anak/{$child->id}/edit")->assertForbidden();
    $this->actingAs($this->parent)->put("/anak/{$child->id}", ['name' => 'X', 'grade' => 1])->assertForbidden();
    $this->actingAs($this->parent)->delete("/anak/{$child->id}")->assertForbidden();
    $this->actingAs($this->parent)->post("/anak/{$child->id}/aktif")->assertForbidden();
    expect(Child::find($child->id))->not->toBeNull();
});

test('parent activates own child', function () {
    $child = Child::factory()->for($this->parent)->create();

    $this->actingAs($this->parent)->post("/anak/{$child->id}/aktif")->assertRedirect();
    expect(session('active_child_id'))->toBe($child->id);
});

test('deleting the active child clears it', function () {
    $child = Child::factory()->for($this->parent)->create();

    $this->actingAs($this->parent)->withSession(['active_child_id' => $child->id])->delete("/anak/{$child->id}");
    expect(session('active_child_id'))->toBeNull();
});

test('teacher cannot open children pages', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);

    $this->actingAs($teacher)->get('/anak')->assertForbidden();
});

test('grade outside one to four and empty name are rejected', function () {
    $this->actingAs($this->parent)->post('/anak', ['name' => 'Budi', 'grade' => 5])->assertSessionHasErrors('grade');
    $this->actingAs($this->parent)->post('/anak', ['name' => '', 'grade' => 2])->assertSessionHasErrors('name');
    expect(Child::count())->toBe(0);
});
