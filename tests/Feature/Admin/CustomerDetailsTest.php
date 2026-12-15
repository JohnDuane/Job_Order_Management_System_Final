<?php

use App\Models\Customer;
use App\Models\User;
use Dom\HTMLDocument;

test('customer dialogs show complete contact information and only the vehicles registered to that customer', function () {
    $admin = User::factory()->create(['first_name' => 'Alex', 'last_name' => 'Reyes', 'role' => 'admin']);
    $details = [
        'first_name' => 'Sam',
        'middle_name' => 'Lee',
        'last_name' => 'Cruz',
        'contact_number' => '09123456789',
        'address' => '12 Main Street, Manila',
        'created_by' => $admin->id,
    ];
    $customer = Customer::create($details);
    $other = Customer::create([...$details, 'first_name' => 'Luis', 'middle_name' => null]);
    $empty = Customer::create([...$details, 'first_name' => 'Ana']);
    $customer->vehicles()->createMany([
        ['make' => 'Toyota', 'model' => 'Vios', 'year' => 2020, 'plate_number' => 'ABC123', 'engine_model' => '1NZ-FE'],
        ['make' => 'Honda', 'model' => 'City', 'year' => 2022, 'plate_number' => 'DEF456', 'engine_model' => 'L15'],
        ['make' => 'Honda', 'model' => 'Civic', 'year' => 2021, 'plate_number' => 'JKL321', 'engine_model' => 'K20'],
    ]);
    $other->vehicles()->create(['make' => 'Ford', 'model' => 'Ranger', 'year' => 2021, 'plate_number' => 'XYZ789', 'engine_model' => 'P4AT']);

    $response = $this->withoutVite()->actingAs($admin)->get(route('admin.customers'))->assertOk();
    $page = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR);
    $dialog = $page->getElementById('customer-details-'.$customer->cust_id);
    expect($dialog->querySelector('nav')->textContent)->toContain('Previous', 'of 2', 'Next');
    expect($page->getElementById('customer-details-'.$other->cust_id)->querySelector('nav'))->toBeNull();
    expect($dialog->textContent)
        ->toContain('Sam Lee Cruz', '09123456789', '12 Main Street, Manila', $admin->name, 'Toyota Vios 2020', 'ABC123', '1NZ-FE', 'Honda City 2022', 'DEF456', 'L15', 'JKL321')
        ->not->toContain('XYZ789');
    expect($page->getElementById('customer-details-'.$other->cust_id)->textContent)->toContain('Luis Cruz', 'XYZ789');
    expect($page->getElementById('customer-details-'.$empty->cust_id)->textContent)->toContain('No vehicles registered to this customer.');
});
