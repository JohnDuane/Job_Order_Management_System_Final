<?php

use App\Models\Customer;
use App\Models\Service;
use App\Models\User;

test('mechanics can submit services from different pages in one job order', function () {
    $mechanic = User::factory()->create(['first_name' => 'Sam', 'last_name' => 'Cruz', 'role' => 'mechanic']);
    $customer = Customer::create([
        'first_name' => 'Ana', 'last_name' => 'Reyes', 'contact_number' => '09123456789',
        'address' => 'Manila', 'created_by' => $mechanic->id,
    ]);
    $vehicle = $customer->vehicles()->create(['make' => 'Toyota', 'model' => 'Vios', 'year' => 2022, 'plate_number' => 'ABC123', 'engine_model' => '1NZ']);
    $services = collect(range(1, 11))->map(fn (int $index): Service => Service::create([
        'service_name' => sprintf('Service %02d', $index),
        'price' => $index * 100,
    ]));
    $selection = [$services->first()->getKey(), $services->last()->getKey()];

    $this->withoutVite()->actingAs($mechanic)->get(route('mechanic.CJO'))->assertOk()
        ->assertSee('Search services')->assertSee('Service 01')->assertSee('Service 11');

    $this->post(route('mechanic.job-orders.store'), [
        'cust_id' => $customer->getKey(),
        'vehicle_id' => $vehicle->getKey(),
        'service_ids' => $selection,
        'problem_description' => 'Inspect engine noise.',
    ])->assertRedirectToRoute('mechanic.MJO');

    $order = $vehicle->jobOrders()->sole();
    expect($order->services->modelKeys())->toEqualCanonicalizing($selection);
    expect($order->total_cost)->toBe('1200.00');
});
