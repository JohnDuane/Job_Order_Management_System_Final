<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

function passwordTestUser(string $role): User
{
    return User::factory()->create([
        'first_name' => fake()->firstName(),
        'last_name' => fake()->lastName(),
        'role' => $role,
        'password' => $role === 'admin' ? 'AdminAccess1!' : 'StaffAccess1!',
    ]);
}

test('admins can change a staff password without changing account details', function () {
    $admin = passwordTestUser('admin');
    $staff = passwordTestUser('mechanic');
    $original = $staff->only(['email', 'role', 'name']);
    $token = $staff->getRememberToken();

    $this->withoutVite()->actingAs($admin)->get(route('admin.staff'))->assertOk()->assertSee('Change password');
    $this->put(route('admin.staff.password.update', $staff), [
        'current_password' => 'StaffAccess1!',
        'password' => 'ServiceDesk1!',
        'password_confirmation' => 'ServiceDesk1!',
    ])->assertRedirectToRoute('admin.staff')->assertSessionHas('success');

    $staff->refresh();
    expect(Hash::check('ServiceDesk1!', $staff->password))->toBeTrue();
    expect($staff->getRememberToken())->not->toBe($token);
    expect($staff->only(['email', 'role', 'name']))->toBe($original);
});

test('invalid password changes leave the previous password intact', function (string $password, string $confirmation) {
    $staff = passwordTestUser('supervisor');

    $this->actingAs(passwordTestUser('admin'))->put(route('admin.staff.password.update', $staff), [
        'current_password' => 'StaffAccess1!',
        'password' => $password,
        'password_confirmation' => $confirmation,
    ])->assertSessionHasErrors('password');

    expect($staff->fresh()->password)->toBe($staff->password);
})->with([
    'missing symbol' => ['ServiceDesk1', 'ServiceDesk1'],
    'confirmation mismatch' => ['ServiceDesk1!', 'ServiceDesk2!'],
    'empty password' => ['', ''],
]);

test('non-admins cannot change staff passwords', function () {
    $staff = passwordTestUser('mechanic');

    $this->actingAs(passwordTestUser('supervisor'))->put(route('admin.staff.password.update', $staff), [
        'current_password' => 'StaffAccess1!',
        'password' => 'ServiceDesk1!',
        'password_confirmation' => 'ServiceDesk1!',
    ])->assertRedirectToRoute('dashboard');

    expect($staff->fresh()->password)->toBe($staff->password);
});

test('admins cannot bypass profile verification for their own password', function () {
    $admin = passwordTestUser('admin');

    $this->actingAs($admin)->put(route('admin.staff.password.update', $admin), [
        'current_password' => 'AdminAccess1!',
        'password' => 'ServiceDesk1!',
        'password_confirmation' => 'ServiceDesk1!',
    ])->assertForbidden();

    expect($admin->fresh()->password)->toBe($admin->password);
});

test('the selected staff member’s current password is required before a change', function (array $credentials) {
    $staff = passwordTestUser('mechanic');

    $this->actingAs(passwordTestUser('admin'))->put(route('admin.staff.password.update', $staff), [
        ...$credentials,
        'password' => 'ServiceDesk1!',
        'password_confirmation' => 'ServiceDesk1!',
    ])->assertSessionHasErrors('current_password');

    expect($staff->fresh()->password)->toBe($staff->password);
    expect($staff->fresh()->getRememberToken())->toBe($staff->getRememberToken());
})->with([
    'missing current password' => [[]],
    'admin password instead of staff password' => [['current_password' => 'AdminAccess1!']],
]);
