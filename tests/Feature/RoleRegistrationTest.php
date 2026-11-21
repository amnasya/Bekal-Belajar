<?php

use App\Models\User;

function registrationPayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Ibu Sari',
        'email' => 'sari@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'parent',
    ], $overrides);
}

test('register as parent stores role', function () {
    $this->post('/register', registrationPayload())->assertRedirect();

    expect(User::where('email', 'sari@example.com')->value('role'))->toBe('parent');
});

test('register as teacher stores role', function () {
    $this->post('/register', registrationPayload(['role' => 'teacher']))->assertRedirect();

    expect(User::where('email', 'sari@example.com')->value('role'))->toBe('teacher');
});

test('register as admin is rejected', function () {
    $this->post('/register', registrationPayload(['role' => 'admin']))->assertSessionHasErrors('role');

    expect(User::count())->toBe(0);
});

test('register without role is rejected', function () {
    $payload = registrationPayload();
    unset($payload['role']);

    $this->post('/register', $payload)->assertSessionHasErrors('role');
});
