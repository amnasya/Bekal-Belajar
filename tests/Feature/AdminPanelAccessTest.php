<?php

use App\Models\User;

test('only admin can open admin panel', function () {
    $parent = User::factory()->create(['role' => 'parent']);
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($parent)->get('/admin')->assertForbidden();
    $this->actingAs($admin)->get('/admin')->assertOk();
});

test('guest is redirected to login from admin panel', function () {
    $this->get('/admin')->assertRedirect('/login');
});

test('role middleware forbids wrong role', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);

    $this->actingAs($teacher)->get('/admin/users')->assertForbidden();
});

test('admin can manage users', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee($admin->email);

    $this->actingAs($admin)->post('/admin/users', [
        'name' => 'Pak Budi',
        'email' => 'budi@example.com',
        'password' => 'password123',
        'role' => 'teacher',
    ])->assertRedirect('/admin/users');
    $user = User::where('email', 'budi@example.com')->firstOrFail();
    expect($user->role)->toBe('teacher');

    $this->actingAs($admin)->put("/admin/users/{$user->id}", [
        'name' => 'Pak Budi',
        'email' => 'budi@example.com',
        'role' => 'parent',
    ])->assertRedirect('/admin/users');
    expect($user->fresh()->role)->toBe('parent');

    $this->actingAs($admin)->delete("/admin/users/{$user->id}")->assertRedirect('/admin/users');
    expect(User::find($user->id))->toBeNull();
});

test('admin cannot delete own account from user list', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->delete("/admin/users/{$admin->id}")->assertSessionHasErrors();
    expect(User::find($admin->id))->not->toBeNull();
});

test('is admin helper', function () {
    expect(User::factory()->make(['role' => 'admin'])->isAdmin())->toBeTrue();
    expect(User::factory()->make(['role' => 'parent'])->isAdmin())->toBeFalse();
});
