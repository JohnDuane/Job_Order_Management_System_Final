<?php

use App\Models\Customer;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;

test('the vehicle migration splits existing names without losing ownership or multiword makes and models', function () {
    $this->seed();
    $seeded = Vehicle::where('plate_number', 'ABC-1234')->sole();
    expect($seeded->only(['make', 'model', 'year']))->toBe(['make' => 'Toyota', 'model' => 'Vios', 'year' => 2022]);
    $migration = require database_path('migrations/2026_12_15_062325_add_model_and_year_to_vehicle_table.php');
    $migration->down();
    expect(DB::table('Vehicle')->where('vehicle_id', $seeded->getKey())->value('make'))->toBe('Toyota Vios 2022');

    foreach (['Rolls Royce Phantom 2020', 'Toyota Land Cruiser 2021', 'Unknown'] as $index => $description) {
        DB::table('Vehicle')->insert([
            'cust_id' => $seeded->cust_id, 'plate_number' => 'TEST'.$index,
            'make' => $description, 'engine_model' => 'V8',
        ]);
    }
    $migration->up();

    expect($seeded->refresh()->display_name)->toBe('Toyota Vios 2022');
    $vehicles = $seeded->customer->vehicles()->where('plate_number', 'like', 'TEST%')->orderBy('vehicle_id')->get();
    expect($vehicles)->toHaveCount(3);
    expect($vehicles[0]->only(['make', 'model', 'year']))->toBe(['make' => 'Rolls Royce', 'model' => 'Phantom', 'year' => 2020]);
    expect($vehicles[1]->model)->toBe('Land Cruiser');
    expect($vehicles[2]->make)->toBe('Unknown');
    expect($vehicles[2]->year)->toBeNull();
});

test('admins can create and edit separate vehicle fields', function () {
    $admin = User::factory()->create(['first_name' => 'Ana', 'last_name' => 'Lee', 'role' => 'admin']);
    $customer = Customer::create([
        'first_name' => 'Sam', 'last_name' => 'Cruz', 'contact_number' => '09123456789',
        'address' => 'Manila', 'created_by' => $admin->id,
    ]);
    $data = [
        'cust_id' => $customer->getKey(), 'make' => 'Toyota', 'model' => 'Vios', 'year' => 2022,
        'plate_number' => 'ABC123', 'engine_model' => '1NZ',
    ];

    $this->actingAs($admin)->post(route('admin.users.addvehicles.store'), $data)->assertRedirectToRoute('admin.vehicles');
    $vehicle = $customer->vehicles()->sole();
    expect($vehicle->only(array_keys($data)))->toBe($data);
    $url = route('admin.vehicles.update', $vehicle);
    $this->put($url, [...$data, 'year' => 1899, 'model' => ''])->assertSessionHasErrors(['year', 'model']);
    $this->put($url, [...$data, 'model' => 'Land Cruiser', 'year' => 2023])->assertRedirectToRoute('admin.vehicles');
    expect($vehicle->refresh()->display_name)->toBe('Toyota Land Cruiser 2023');
    $this->withoutVite()->get(route('admin.vehicles'))->assertOk()->assertSee('Toyota Land Cruiser 2023');
});
