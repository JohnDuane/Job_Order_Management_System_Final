<?php

use App\Models\Customer;
use App\Models\Service;
use App\Models\User;

test('vehicle history counts all statuses and pages only the selected vehicle’s orders newest first', function () {
    $admin = User::factory()->create(['first_name' => 'Alex', 'last_name' => 'Lee', 'role' => 'admin']);
    $customer = Customer::create([
        'first_name' => 'Sam', 'last_name' => 'Cruz', 'contact_number' => '09123456789',
        'address' => 'Manila', 'created_by' => $admin->id,
    ]);
    [$vehicle, $other] = $customer->vehicles()->createMany([
        ['make' => 'Toyota', 'model' => 'Vios', 'year' => 2020, 'plate_number' => 'ABC123', 'engine_model' => '1NZ'],
        ['make' => 'Honda', 'model' => 'City', 'year' => 2022, 'plate_number' => 'XYZ789', 'engine_model' => 'L15'],
    ]);

    $this->withoutVite()->actingAs($admin);
    $url = route('admin.vehicles.history', $vehicle);
    $this->get($url)->assertOk()->assertSee('No job orders recorded for this vehicle yet.');

    $details = [
        'cust_id' => $customer->getKey(), 'created_by' => $admin->id,
        'status' => 'completed', 'total_cost' => 1250,
    ];
    $other->jobOrders()->create([...$details, 'problem_description' => 'Other car', 'date_issued' => '2026-06-10']);
    foreach (range(6, 1) as $day) {
        $order = $vehicle->jobOrders()->create([
            ...$details, 'problem_description' => "Visit $day", 'date_issued' => "2026-06-0$day",
            'status' => $day === 6 ? 'pending_approval' : 'completed',
        ]);
        if ($day === 6) {
            $order->services()->attach(Service::create(['service_name' => 'Oil change', 'price' => 1250]));
        }
    }

    $this->get(route('admin.vehicles'))->assertOk()->assertSee('View history')->assertSee('ABC123');
    $this->get($url)->assertOk()->assertSeeInOrder(['ABC123', '6', 'job orders', 'Pending Approval', 'Visit 6', 'Oil change', '₱1,250.00', 'Visit 5', 'Visit 2'])
        ->assertDontSee('Visit 1')->assertDontSee('Other car');
    $this->get($url.'?page=2')->assertOk()->assertSee('Visit 1')->assertDontSee('Visit 2')->assertDontSee('Other car');

    $mechanic = User::factory()->create(['first_name' => 'Kim', 'last_name' => 'Reyes', 'role' => 'mechanic']);
    $this->actingAs($mechanic)->get($url)->assertRedirectToRoute('dashboard');
});
