<?php

use App\Models\User;

test('validation messages are in indonesian', function () {
    $parent = User::factory()->create(['role' => 'parent']);

    $this->actingAs($parent)->from('/anak/create')->post('/anak', ['name' => '', 'grade' => 2])
        ->assertSessionHasErrors(['name' => 'Nama wajib diisi.']);
});

test('login page speaks indonesian', function () {
    $this->get('/login')->assertOk()->assertSee('Masuk')->assertSee('Lupa kata sandi?')->assertDontSee('Forgot your password?');
});

test('wrong login shows indonesian error', function () {
    User::factory()->create(['email' => 'a@b.test']);

    $this->post('/login', ['email' => 'a@b.test', 'password' => 'salah-sekali'])
        ->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);
});
