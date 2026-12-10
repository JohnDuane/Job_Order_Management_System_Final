<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Service;
use App\Models\Staff;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(UserSeeder::class);

        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $mechanics = User::where('role', 'mechanic')->get();

        foreach ($mechanics as $mechanic) {
            Staff::firstOrCreate(
                ['user_id' => $mechanic->id],
                [
                    'staff_first' => $mechanic->first_name,
                    'staff_middle' => $mechanic->middle_name,
                    'staff_last' => $mechanic->last_name,
                    'contact_number' => 9000000000,
                    'address' => 'Not provided',
                    'created_by' => $admin->id,
                ]
            );
        }

        if (Customer::count() === 0) {
            $customer = Customer::create([
                'first_name' => 'Juan',
                'middle_name' => null,
                'last_name' => 'Dela Cruz',
                'contact_number' => '09171234567',
                'address' => 'Davao City',
                'created_by' => $admin->id,
            ]);

            Vehicle::create([
                'cust_id' => $customer->cust_id,
                'plate_number' => 'ABC-1234',
                'make' => 'Toyota Vios 2022',
                'engine_model' => '2NR-FE',
            ]);
        }

        if (Service::count() === 0) {
            $services = [
                // Preventive Maintenance (PMS)
                ['Oil Change (Mineral)', 'Mineral engine oil and oil filter replacement', 1500],
                ['Oil Change (Fully Synthetic)', 'Fully synthetic engine oil and oil filter replacement', 3200],
                ['Basic PMS Package', 'Oil change, filter replacement, and 25-point safety inspection', 3800],
                ['Heavy PMS Package', 'Full fluid flush, spark plugs, filters, and comprehensive inspection', 8500],
                ['Air Filter Replacement', 'Engine air intake filter cleaning or replacement', 650],
                ['Cabin Filter Replacement', 'A/C cabin air filter replacement for interior air quality', 750],
                ['Fuel Filter Replacement', 'In-line or in-tank fuel filter replacement', 1800],
                ['Spark Plug Replacement', 'Replacement of standard or iridium spark plugs (set of 4)', 1600],

                // Brakes & Tires
                ['Brake Pad Replacement (Front)', 'Front disc brake pad replacement and caliper cleaning', 2200],
                ['Brake Shoe Replacement (Rear)', 'Rear drum brake shoe replacement and adjustment', 2400],
                ['Brake Rotor Resurfacing', 'Machining and leveling of warped brake discs', 1800],
                ['Brake Fluid Flush', 'Complete bleeding and replacement of DOT 3/DOT 4 brake fluid', 1200],
                ['Tire Rotation & Balancing', 'Four-wheel tire rotation and computerized wheel balancing', 1000],
                ['Wheel Alignment (Camber & Toe)', 'Computerized 4-wheel alignment adjustment', 1500],
                ['Vulcanizing / Tire Patching', 'Tubeless tire puncture repair and air pressure check', 250],

                // Engine & Cooling
                ['Engine Computer Diagnostics', 'OBD-II fault code scanning and sensor diagnostics', 1000],
                ['Engine Tune-Up', 'Throttle body cleaning, spark plug check, and idle adjustment', 2500],
                ['Timing Belt Replacement', 'Replacement of timing belt, tensioner, and idler bearings', 6500],
                ['Drive / Serpentine Belt Replacement', 'Replacement of worn alternator and A/C drive belts', 1400],
                ['Radiator Flushing & Coolant Refill', 'Cooling system flush and fresh long-life coolant refill', 1500],
                ['Water Pump Replacement', 'Replacement of leaking or failing engine water pump', 3500],
                ['Valve Cover Gasket Replacement', 'Replacement of leaking valve cover gasket and seals', 1800],

                // Suspension & Steering
                ['Underchassis Inspection', 'Full inspection of ball joints, bushings, shocks, and tie rods', 800],
                ['Shock Absorber Replacement', 'Replacement of worn front or rear shock absorbers (per pair)', 4500],
                ['Rack End & Tie Rod Replacement', 'Steering linkage replacement and alignment check', 2800],
                ['Wheel Bearing Replacement', 'Removal and press-fitting of noisy or worn wheel bearings', 2200],
                ['Power Steering Fluid Flush', 'Flushing and refilling of power steering hydraulic fluid', 1100],

                // Transmission & Electrical
                ['ATF / Transmission Fluid Change', 'Automatic or manual transmission fluid drain and refill', 2800],
                ['Clutch Assembly Replacement', 'Replacement of clutch disc, pressure plate, and release bearing', 7500],
                ['Battery Testing & Replacement', 'Alternator charging test and new automotive battery installation', 4800],
                ['Alternator Repair / Replacement', 'Charging system diagnostics and alternator rebuild or swap', 4200],

                // Air Conditioning
                ['Aircon Cleaning & Freon Recharge', 'A/C system vacuum, refrigerant recharge, and compressor oil top-up', 2000],
            ];

            foreach ($services as [$name, $desc, $price]) {
                Service::create([
                    'service_name' => $name,
                    'job_desc' => $desc,
                    'price' => $price,
                ]);
            }
        }
    }
}
