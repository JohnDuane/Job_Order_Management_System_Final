<?php

use App\Models\Customer;
use App\Models\User;

test('dashboard activity groups scoped job orders by issue date and keeps all statuses across period changes', function (string $role) {
    $this->travelTo(now()->setDate(2026, 3, 31)->startOfDay());
    $viewer = User::factory()->create(['first_name' => 'Sam', 'last_name' => 'Cruz', 'role' => $role]);
    $other = User::factory()->create(['first_name' => 'Alex', 'last_name' => 'Lee', 'role' => 'mechanic']);
    $customer = Customer::create([
        'first_name' => 'Ana', 'last_name' => 'Reyes', 'contact_number' => '09123456789',
        'address' => 'Manila', 'created_by' => $viewer->id,
    ]);
    $vehicle = $customer->vehicles()->create(['make' => 'Toyota', 'model' => 'Vios', 'year' => 2022, 'plate_number' => 'ABC123', 'engine_model' => '1NZ']);
    $orders = [
        ['2025-09-30', 'completed'],
        ['2025-10-01', 'completed'],
        ['2026-02-22', 'pending_approval'],
        ['2026-02-23', 'completed'],
        ['2026-03-24', 'needs_revision'],
        ['2026-03-25', 'rejected'],
        ['2026-03-29', 'completed'],
        ['2026-03-30', 'pending_approval'],
        ['2026-03-31', 'completed'],
        ['2026-03-31', 'assigned'],
    ];
    foreach ($orders as [$date, $status]) {
        $vehicle->jobOrders()->create([
            'cust_id' => $customer->getKey(), 'date_issued' => $date, 'status' => $status,
            'created_by' => $status === 'assigned' ? $other->id : $viewer->id,
            'problem_description' => 'Service',
        ]);
    }

    $response = $this->withoutVite()->actingAs($viewer)->get(route($role.'.dashboard'))->assertOk()
        ->assertSee('Last 7 days')->assertSee('Last 6 weeks')->assertSee('Last 6 months');
    $activity = $response->viewData('activity');
    $lastDay = $role === 'mechanic' ? 1 : 2;
    expect($response->viewData('jobCountWeek'))->toBe($lastDay + 1);
    expect($response->viewData('jobCountMonth'))->toBe($lastDay + 4);
    expect($activity['days']['total'])->toBe([1, 0, 0, 0, 1, 1, $lastDay]);
    expect($activity['weeks']['labels'])->toBe(['Feb 23', 'Mar 2', 'Mar 9', 'Mar 16', 'Mar 23', 'Mar 30']);
    expect($activity['weeks']['completed'])->toBe([1, 0, 0, 0, 1, 1]);
    expect($activity['weeks']['pending'])->toBe([0, 0, 0, 0, 0, 1]);
    expect($activity['weeks']['revision'])->toBe([0, 0, 0, 0, 2, 0]);
    expect($activity['months']['labels'])->toBe(['Oct 2025', 'Nov 2025', 'Dec 2025', 'Jan 2026', 'Feb 2026', 'Mar 2026']);
    expect($activity['months']['completed'])->toBe([1, 0, 0, 0, 1, 2]);
    expect($activity['months']['pending'])->toBe([0, 0, 0, 0, 1, 1]);
    expect($activity['months']['revision'])->toBe([0, 0, 0, 0, 0, 2]);
    expect($response->viewData('jobStatusData')['completed'])->toBe(5);
    expect($response->viewData('completedThisYear'))->toBe(3);
    expect(array_sum($response->viewData('jobStatusData')))->toBe($role === 'mechanic' ? 9 : 10);
})->with(['admin', 'supervisor', 'mechanic']);
