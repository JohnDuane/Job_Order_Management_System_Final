<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Vehicle;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleController extends Controller
{
    /**
     * Display all registered vehicles.
     */
    public function index(): View
    {
        $vehicles = Vehicle::with('customer')
            ->withCount('jobOrders')
            ->orderBy('make')
            ->get();

        $customers = Customer::orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        return view('admin.vehicles', [
            'vehicles' => $vehicles,
            'customers' => $customers,
        ]);
    }

    public function history(Vehicle $vehicle): View
    {
        $orders = $vehicle->jobOrders()
            ->with('services')
            ->orderByDesc('date_issued')
            ->orderByDesc('job_order_id')
            ->paginate(5);

        return view('admin.vehicle-history', [
            'vehicle' => $vehicle,
            'orders' => $orders,
        ]);
    }

    /**
     * Show the add vehicle form.
     */
    public function create(Request $request): View
    {
        $customers = Customer::orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $selectedCustomer = $request->query('customer');

        return view('admin.users.addvehicles', [
            'customers' => $customers,
            'selectedCustomer' => $selectedCustomer,
        ]);
    }

    /**
     * Store a new vehicle.
     */
    public function store(Request $request): RedirectResponse
    {
        Vehicle::create($this->validatedVehicle($request));

        return redirect()
            ->route('admin.vehicles')
            ->with('success', 'Vehicle added successfully.');
    }

    /**
     * Update an existing vehicle.
     */
    public function update(
        Request $request,
        Vehicle $vehicle
    ): RedirectResponse {
        $vehicle->update($this->validatedVehicle($request));

        return redirect()
            ->route('admin.vehicles')
            ->with('success', 'Vehicle updated successfully.');
    }

    /**
     * Delete an existing vehicle.
     */
    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        try {
            $vehicle->delete();
        } catch (QueryException $e) {
            return redirect()->route('admin.vehicles')->with('error', 'Vehicle cannot be deleted because it is linked to a job order.');
        }

        return redirect()
            ->route('admin.vehicles')
            ->with('success', 'Vehicle deleted successfully.');
    }

    /**
     * @return array{cust_id: int|string, make: string, model: string, year: int|string, plate_number: string, engine_model: string}
     */
    private function validatedVehicle(Request $request): array
    {
        return $request->validate([
            'cust_id' => ['required', 'exists:Customer,cust_id'],
            'make' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'year' => [
                'required',
                'integer',
                'min:1900',
                'max:'.(date('Y') + 1),
            ],
            'plate_number' => ['required', 'string', 'max:50'],
            'engine_model' => ['required', 'string', 'max:255'],
        ]);
    }
}
