<?php

use App\Models\User;
use App\Models\Vehicle;

test('reassignment removes creator access and shows one notice at the next login', function () {
    $this->seed();
    $this->withoutVite();
    [$creator, $replacement] = User::where('role', 'mechanic')->limit(2)->get();
    $supervisor = User::where('role', 'supervisor')->firstOrFail();
    $vehicle = Vehicle::firstOrFail();
    $order = $vehicle->jobOrders()->create([
        'cust_id' => $vehicle->cust_id, 'created_by' => $creator->id, 'date_issued' => today(),
        'status' => 'pending_approval', 'problem_description' => 'Check the transmission',
    ]);

    $this->actingAs($supervisor)->post(route('supervisor.job-orders.approve', $order))->assertSessionHasNoErrors();
    $assign = route('supervisor.job-orders.assign', $order);
    $this->post($assign, ['staff_ids' => [$creator->staff->getKey(), $replacement->staff->getKey()]])->assertSessionHasNoErrors();
    expect($creator->unreadNotifications()->count())->toBe(0);
    $this->post($assign, ['staff_ids' => [$replacement->staff->getKey()]])->assertSessionHasNoErrors();
    expect($creator->unreadNotifications()->count())->toBe(1);
    $this->actingAs($replacement)->get(route('mechanic.MJO'))->assertOk()->assertSee($order->code);
    $this->post(route('logout'));
    $this->get(route('admin.job-orders.pdf', $order))->assertRedirect(route('login'));

    $credentials = ['email' => $creator->email, 'password' => '03132006'];
    $this->post(route('login'), $credentials)->assertSessionHasNoErrors();
    $notice = 'You are no longer involved in this job order.';
    $this->get(route('mechanic.dashboard'))->assertOk()->assertSee($notice)->assertSee($order->code)
        ->assertViewHas('recentJobs', fn ($jobs) => $jobs->isEmpty());
    $this->get(route('mechanic.dashboard'))->assertDontSee($order->code);
    $this->get(route('mechanic.MJO'))->assertOk()->assertDontSee($order->code);
    $this->get(route('admin.job-orders.pdf', $order))->assertForbidden();
    $this->post(route('mechanic.job-orders.start', $order))->assertForbidden();
    $this->post(route('logout'));
    $this->post(route('login'), $credentials)->assertSessionHasNoErrors();
    $this->get(route('mechanic.dashboard'))->assertOk()->assertDontSee($notice);
});
