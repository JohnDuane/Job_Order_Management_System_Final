<?php

use App\Models\Service;
use App\Models\User;
use App\Models\Vehicle;

test('service pages contain five results and preserve sorting', function () {
    $this->seed();
    $this->withoutVite()->actingAs(User::where('role', 'admin')->firstOrFail());
    $response = $this->get(route('admin.services', ['sort' => 'name-desc', 'page' => 2]))->assertOk();
    $services = $response->viewData('services');

    expect($services->count())->toBe(5);
    expect($services->firstItem())->toBe(6);
    expect($services->nextPageUrl())->toContain('sort=name-desc');
    $response->assertSeeInOrder(['Previous', 'Page 2 of 7', 'Next'])
        ->assertSee($services->previousPageUrl())
        ->assertSee($services->nextPageUrl());
});

test('vehicle forms offer a paged owner list with the original selection available', function () {
    $this->seed();
    $vehicle = Vehicle::latest('vehicle_id')->firstOrFail();
    $this->withoutVite()->actingAs(User::where('role', 'admin')->firstOrFail());

    $this->get(route('admin.vehicles'))->assertOk()->assertSee('Vehicle pages')->assertSee('Customer pages');
    $this->get(route('admin.users.addvehicles', ['customer' => $vehicle->cust_id]))
        ->assertOk()->assertSee('Search customers')->assertSee($vehicle->customer->last_name);
});

test('job lists show the sixth matching order on the second page', function (string $route, string $status) {
    $this->seed();
    $viewer = User::where('role', explode('.', $route)[0])->firstOrFail();
    $mechanic = User::where('role', 'mechanic')->firstOrFail();
    $vehicle = Vehicle::firstOrFail();
    $services = Service::limit(6)->pluck('service_id');

    foreach (range(1, 6) as $number) {
        $job = $vehicle->jobOrders()->create([
            'cust_id' => $vehicle->cust_id, 'created_by' => $mechanic->id, 'date_issued' => today(),
            'status' => $status, 'problem_description' => "Order $number",
        ]);
        $job->services()->attach($services);
    }

    $this->withoutVite()->actingAs($viewer);
    $key = str_ends_with($route, '.dashboard') ? 'recentJobs' : 'jobs';
    $first = $this->get(route($route))->assertOk()->viewData($key);
    $second = $this->get(route($route, ['page' => 2]))->assertOk()->viewData($key);

    expect($first->count())->toBe(5);
    expect($second->count())->toBe(1);
    expect($first->pluck('job_order_id'))->not->toContain($second->first()->job_order_id);
})->with([
    ['admin.dashboard', 'completed'],
    ['mechanic.dashboard', 'completed'],
    ['supervisor.dashboard', 'pending_approval'],
    ['admin.job-orders', 'completed'],
    ['supervisor.AJO', 'completed'],
    ['supervisor.pending-approvals', 'pending_approval'],
    ['supervisor.assign-mechanic', 'approved'],
    ['mechanic.MJO', 'completed'],
    ['mechanic.needs-revision', 'needs_revision'],
]);
