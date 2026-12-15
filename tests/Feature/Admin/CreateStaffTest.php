<?php

use App\Models\User;

beforeEach(function () {
    $this->actingAs(User::factory()->create([
        'first_name' => 'Alex', 'last_name' => 'Reyes', 'role' => 'admin',
    ]));
});

test('staff passwords must meet the displayed requirements', function (string $password, string $message) {
    $this->post(route('admin.users.store'), [
        'first_name' => 'Sam',
        'last_name' => 'Cruz',
        'role' => 'supervisor',
        'email' => 'sam@example.com',
        'password' => $password,
        'password_confirmation' => $password,
    ])->assertSessionHasErrors(['password' => $message]);

    $this->assertDatabaseMissing('users', ['email' => 'sam@example.com']);
})->with([
    ['ServiceDesk1', 'Include at least one special character, such as !, @, or #.'],
    ['Service Desk1', 'Include at least one special character, such as !, @, or #.'],
    ['Short1!', 'The password field must be at least 12 characters.'],
    ['servicedesk1!', 'The password field must contain at least one uppercase and one lowercase letter.'],
    ['ServiceDesk!', 'The password field must contain at least one number.'],
]);

test('an admin can create staff with a compliant password', function () {
    $this->post(route('admin.users.store'), [
        'first_name' => 'Sam',
        'last_name' => 'Cruz',
        'role' => 'supervisor',
        'email' => 'sam@example.com',
        'password' => 'ServiceDesk1!',
        'password_confirmation' => 'ServiceDesk1!',
    ])->assertRedirectToRoute('admin.staff');

    $this->assertDatabaseHas('users', ['email' => 'sam@example.com', 'role' => 'supervisor']);
});
