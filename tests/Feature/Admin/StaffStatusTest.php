<?php

use App\Models\User;

function staffStatusUser(string $role): User
{
    return User::factory()->create([
        'first_name' => fake()->firstName(),
        'last_name' => fake()->lastName(),
        'role' => $role,
    ])->refresh();
}

test('admins can disable and reactivate staff and only active staff can log in', function () {
    $admin = staffStatusUser('admin');
    $staff = staffStatusUser('mechanic');
    $credentials = ['email' => $staff->email, 'password' => 'password'];
    $url = route('admin.staff.status.update', $staff);
    $token = $staff->getRememberToken();

    expect($staff->status)->toBe('active');
    $this->withoutVite()->actingAs($admin)->get(route('admin.staff'))->assertOk()->assertSee('Disable account');
    $this->patch($url, ['status' => 'disabled'])->assertRedirectToRoute('admin.staff');
    expect($staff->refresh()->status)->toBe('disabled');
    expect($staff->getRememberToken())->not->toBe($token);
    $this->actingAs($admin)->patch($url, ['status' => 'active'])->assertRedirectToRoute('admin.staff');
    expect($staff->refresh()->status)->toBe('active');
    $this->post(route('logout'));
    $this->post(route('login'), $credentials)->assertRedirectToRoute('dashboard');
    $this->assertAuthenticatedAs($staff);
});

test('disabled staff see the activation instructions after entering the correct password', function () {
    $user = staffStatusUser('mechanic');
    $user->status = 'disabled';
    $user->save();

    $response = $this->withoutVite()->from(route('login'))->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirectToRoute('login')->assertSessionHasErrors(['email' => 'Your account is currently disabled. Please contact an administrator to reactivate it.']);
    $this->assertGuest();
    $cookie = $response->getCookie(config('session.cookie'));
    $this->withCookie($cookie->getName(), $cookie->getValue())->get(route('login'))->assertSee('Please contact an administrator to reactivate it.');
});

test('an incorrect password does not disclose disabled status', function () {
    $user = staffStatusUser('supervisor');
    $user->status = 'disabled';
    $user->save();

    $this->post(route('login'), ['email' => $user->email, 'password' => 'wrong'])
        ->assertSessionHasErrors(['email' => trans('auth.failed')]);
    $this->assertGuest();
});

test('a disabled account loses access on its next authenticated request', function () {
    $user = staffStatusUser('admin');
    $user->status = 'disabled';
    $user->save();

    $this->actingAs($user)->get(route('admin.staff'))->assertRedirectToRoute('login')
        ->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('admins cannot disable themselves', function () {
    $admin = staffStatusUser('admin');
    $this->actingAs($admin)->patch(route('admin.staff.status.update', $admin), ['status' => 'disabled'])->assertForbidden();
    expect($admin->refresh()->status)->toBe('active');
});

test('non-admins cannot disable staff', function () {
    $staff = staffStatusUser('mechanic');
    $this->actingAs(staffStatusUser('supervisor'))->patch(route('admin.staff.status.update', $staff), ['status' => 'disabled'])
        ->assertRedirectToRoute('dashboard');
    expect($staff->refresh()->status)->toBe('active');
});

test('invalid statuses are rejected', function () {
    $staff = staffStatusUser('mechanic');
    $this->actingAs(staffStatusUser('admin'))->patch(route('admin.staff.status.update', $staff), ['status' => 'invalid'])
        ->assertSessionHasErrors('status');
    expect($staff->refresh()->status)->toBe('active');
});
