<?php

use App\Models\User;

test('staff updates require confirmation only when the role changes', function (string $role, string $newRole, bool $confirmed, bool $allowed) {
    $admin = User::factory()->create(['first_name' => 'Alex', 'last_name' => 'Reyes', 'role' => 'admin']);
    $staff = User::factory()->create(['first_name' => 'Sam', 'last_name' => 'Cruz', 'role' => $role]);

    $data = [
        'first_name' => 'Samuel',
        'last_name' => $staff->last_name,
        'email' => $staff->email,
        'role' => $newRole,
    ];

    if ($confirmed) {
        $data['confirm_role_change'] = '1';
    }

    $response = $this->actingAs($admin)->put(route('admin.staff.update', $staff), $data);

    if (! $allowed) {
        $response->assertSessionHasErrors(['confirm_role_change' => 'Confirm the role change before saving.']);
        expect($staff->fresh()->only(['role', 'first_name']))->toBe(['role' => $role, 'first_name' => 'Sam']);

        return;
    }

    $response->assertSessionHasNoErrors()->assertRedirectToRoute('admin.staff');
    expect($staff->fresh()->only(['role', 'first_name']))->toBe(['role' => $newRole, 'first_name' => 'Samuel']);
})->with([
    'unchanged admin' => ['admin', 'admin', false, true],
    'unconfirmed admin to supervisor' => ['admin', 'supervisor', false, false],
    'confirmed admin to supervisor' => ['admin', 'supervisor', true, true],
    'unconfirmed admin to mechanic' => ['admin', 'mechanic', false, false],
    'confirmed admin to mechanic' => ['admin', 'mechanic', true, true],
    'unconfirmed supervisor to admin' => ['supervisor', 'admin', false, false],
    'confirmed supervisor to admin' => ['supervisor', 'admin', true, true],
    'unchanged supervisor' => ['supervisor', 'supervisor', false, true],
    'unconfirmed supervisor to mechanic' => ['supervisor', 'mechanic', false, false],
    'confirmed supervisor to mechanic' => ['supervisor', 'mechanic', true, true],
    'unconfirmed mechanic to admin' => ['mechanic', 'admin', false, false],
    'confirmed mechanic to admin' => ['mechanic', 'admin', true, true],
    'unconfirmed mechanic to supervisor' => ['mechanic', 'supervisor', false, false],
    'confirmed mechanic to supervisor' => ['mechanic', 'supervisor', true, true],
    'unchanged mechanic' => ['mechanic', 'mechanic', false, true],
]);
