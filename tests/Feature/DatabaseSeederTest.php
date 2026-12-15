<?php

use App\Models\Customer;
use App\Models\Service;
use App\Models\Staff;
use App\Models\User;
use App\Models\Vehicle;

test('the demo fleet and staff can be seeded repeatedly without duplicates', function () {
    $this->seed();
    $services = Service::orderBy('service_id')->get()->toArray();

    $this->seed();

    expect(User::where('role', 'admin')->count())->toBe(1);
    expect(User::where('role', 'supervisor')->count())->toBe(2);
    $mechanics = User::where('role', 'mechanic')->pluck('id');
    expect($mechanics)->toHaveCount(7);
    expect(Staff::pluck('user_id')->all())->toEqualCanonicalizing($mechanics->all());
    expect(Customer::count())->toBe(15);
    expect(Customer::has('vehicles', '=', 5)->count())->toBe(15);
    expect(Vehicle::count())->toBe(75);
    expect(Vehicle::distinct()->count('plate_number'))->toBe(75);
    expect($services)->toHaveCount(32);
    expect(Service::orderBy('service_id')->get()->toArray())->toBe($services);
});
