<?php

use App\Models\Customer;
use App\Models\JobOrder;
use App\Models\User;

function editableCustomer(User $admin, string $name): Customer
{
    return Customer::create([
        'first_name' => $name,
        'last_name' => 'Reyes',
        'contact_number' => '09123456789',
        'address' => 'Manila',
        'created_by' => $admin->id,
    ]);
}

test('an admin can edit and remove selected vehicles while keeping other vehicles intact', function () {
    $admin = User::factory()->create(['first_name' => 'Alex', 'last_name' => 'Lee', 'role' => 'admin']);
    $customer = editableCustomer($admin, 'Sam');
    [$edit, $remove, $keep] = $customer->vehicles()->createMany([
        ['make' => 'Toyota', 'model' => 'Vios', 'year' => 2022, 'plate_number' => 'AAA123', 'engine_model' => '1NZ'],
        ['make' => 'Honda', 'model' => 'City', 'year' => 2022, 'plate_number' => 'BBB123', 'engine_model' => 'L15'],
        ['make' => 'Ford', 'model' => 'Ranger', 'year' => 2022, 'plate_number' => 'CCC123', 'engine_model' => 'P4AT'],
    ]);

    $this->actingAs($admin)->put(route('admin.customers.update', $customer), [
        ...$customer->only(['first_name', 'last_name', 'contact_number']),
        'address' => 'Cebu',
        'vehicles' => [['vehicle_id' => $edit->getKey(), 'make' => 'Toyota', 'model' => 'Vios', 'year' => 2020, 'plate_number' => 'DEF456', 'engine_model' => '1NZ-FE']],
        'remove_vehicles' => [$remove->getKey()],
    ])->assertSessionHasNoErrors()->assertRedirectToRoute('admin.customers');

    expect($customer->refresh()->address)->toBe('Cebu');
    expect($edit->refresh()->only(['make', 'model', 'year', 'plate_number', 'engine_model']))->toBe([
        'make' => 'Toyota', 'model' => 'Vios', 'year' => 2020, 'plate_number' => 'DEF456', 'engine_model' => '1NZ-FE',
    ]);
    $this->assertModelMissing($remove);
    $this->assertModelExists($keep);
});

test('invalid vehicle changes leave customer and vehicle records intact', function (string $scenario, string $error) {
    $admin = User::factory()->create(['first_name' => 'Alex', 'last_name' => 'Lee', 'role' => 'admin']);
    $customer = editableCustomer($admin, 'Sam');
    $owner = str_starts_with($scenario, 'foreign') ? editableCustomer($admin, 'Kim') : $customer;
    $vehicle = $owner->vehicles()->create(['make' => 'Honda', 'model' => 'City', 'year' => 2022, 'plate_number' => 'ABC123', 'engine_model' => 'L15']);

    if ($scenario === 'linked') {
        JobOrder::create([
            'cust_id' => $customer->getKey(), 'vehicle_id' => $vehicle->getKey(), 'created_by' => $admin->id,
            'problem_description' => 'Service', 'status' => 'completed', 'date_issued' => today(),
        ]);
    }

    $changes = match ($scenario) {
        'foreign edit', 'missing plate' => ['vehicles' => [[
            'vehicle_id' => $vehicle->getKey(), 'make' => 'Ford', 'model' => 'Ranger', 'year' => 2022, 'plate_number' => $scenario === 'missing plate' ? '' : 'DEF123', 'engine_model' => 'P4AT',
        ]]],
        default => ['remove_vehicles' => [$vehicle->getKey()]],
    };

    $this->actingAs($admin)->put(route('admin.customers.update', $customer), [
        ...$customer->only(['first_name', 'last_name', 'contact_number']),
        'address' => 'Cebu',
        ...$changes,
    ])->assertSessionHasErrors($error);

    expect($customer->refresh()->address)->toBe('Manila');
    expect($vehicle->refresh()->make)->toBe('Honda');
})->with([
    ['foreign edit', 'vehicles'],
    ['foreign removal', 'vehicles'],
    ['linked', 'remove_vehicles'],
    ['missing plate', 'vehicles.0.plate_number'],
]);
