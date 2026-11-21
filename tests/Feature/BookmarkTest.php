<?php

use App\Models\Bookmark;
use App\Models\Module;
use App\Models\User;
use Database\Seeders\SubjectSeeder;

beforeEach(function () {
    $this->seed(SubjectSeeder::class);
    $this->module = Module::factory()->create(['title' => 'Pecahan']);
});

test('toggle adds then removes a bookmark', function () {
    $user = User::factory()->create(['role' => 'teacher']);

    $this->actingAs($user)->post(route('bookmarks.toggle', $this->module))->assertRedirect();
    expect(Bookmark::where('user_id', $user->id)->count())->toBe(1);

    $this->actingAs($user)->post(route('bookmarks.toggle', $this->module))->assertRedirect();
    expect(Bookmark::count())->toBe(0);
});

test('bookmark list shows only own bookmarks', function () {
    $me = User::factory()->create(['role' => 'parent']);
    $other = User::factory()->create(['role' => 'parent']);
    $mine = Module::factory()->create(['title' => 'Modul milikku']);
    Bookmark::create(['user_id' => $me->id, 'module_id' => $mine->id]);
    Bookmark::create(['user_id' => $other->id, 'module_id' => $this->module->id]);

    $this->actingAs($me)->get(route('bookmarks.index'))->assertOk()->assertSee('Modul milikku')->assertDontSee('Pecahan');
});

test('guest is sent to login', function () {
    $this->post(route('bookmarks.toggle', $this->module))->assertRedirect('/login');
    $this->get(route('bookmarks.index'))->assertRedirect('/login');
});

test('module page shows bookmark state for logged in user', function () {
    $user = User::factory()->create(['role' => 'parent']);
    Bookmark::create(['user_id' => $user->id, 'module_id' => $this->module->id]);

    $this->actingAs($user)->get(route('modules.show', $this->module))->assertSee('Hapus dari simpanan');
});
