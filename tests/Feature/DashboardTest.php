<?php

use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create(['first_name' => 'Ana', 'last_name' => 'Cruz', 'role' => 'supervisor']);

    $response = $this
        ->actingAs($user)
        ->get(route('dashboard'));

    $response->assertRedirectToRoute('supervisor.dashboard');
});

test('a mechanic returning to a previous admin page is redirected to their own dashboard', function () {
    $this->withoutVite();
    $admin = User::factory()->create(['first_name' => 'Alex', 'last_name' => 'Reyes', 'role' => 'admin']);
    $mechanic = User::factory()->create(['first_name' => 'Sam', 'last_name' => 'Cruz', 'role' => 'mechanic']);

    $page = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    expect($page->headers->hasCacheControlDirective('no-store'))->toBeTrue();

    $this->post(route('logout'))->assertRedirect();
    $this->assertGuest();

    $this->actingAs($mechanic)->get(route('admin.dashboard'))->assertRedirectToRoute('dashboard');
    $this->get(route('dashboard'))->assertRedirectToRoute('mechanic.dashboard');
});
