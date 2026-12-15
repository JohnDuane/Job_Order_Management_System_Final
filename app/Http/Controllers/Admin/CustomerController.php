<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\JobOrder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Display customers.
     */
    public function index(Request $request): View
    {
        $search = trim($request->input('search', ''));
        $sort = $request->input('sort', 'az');

        $query = Customer::with([
            'vehicles' => fn (HasMany $vehicles): HasMany => $vehicles->withExists('jobOrders'),
            'createdBy:id,name',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($search !== '') {
            $query->where(function ($q) use ($search) {

                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('contact_number', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");

            });
        }

        /*
        |--------------------------------------------------------------------------
        | Sort
        |--------------------------------------------------------------------------
        */

        if ($sort === 'za') {

            $query->orderBy('last_name', 'desc')
                ->orderBy('first_name', 'desc');

        } else {

            $sort = 'az';

            $query->orderBy('last_name', 'asc')
                ->orderBy('first_name', 'asc');
        }

        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */

        $customers = $query
            ->paginate(5)
            ->withQueryString();

        return view('admin.customers', [
            'customers' => $customers,
            'search' => $search,
            'sort' => $sort,
        ]);
    }

    /**
     * Show the add customer form.
     */
    public function create(): View
    {
        return view('admin.users.addcustomer');
    }

    /**
     * Store a new customer.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'contact_number' => [
                'required',
                'digits_between:10,15',
                'regex:/^09\d{9}$/',
            ],
            'address' => ['required', 'string', 'max:255'],
        ]);

        $customer = Customer::create([
            'first_name' => $validated['first_name'],
            'middle_name' => $validated['middle_name'],
            'last_name' => $validated['last_name'],
            'contact_number' => $validated['contact_number'],
            'address' => $validated['address'],
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.users.addcustomer')
            ->with('success', 'Customer added successfully.')
            ->with('customer_id', $customer->cust_id);
    }

    /**
     * Update an existing customer.
     */
    public function update(
        Request $request,
        Customer $customer
    ): RedirectResponse {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'contact_number' => [
                'required',
                'digits_between:10,15',
                'regex:/^09\d{9}$/',
            ],
            'address' => ['required', 'string', 'max:255'],
            'vehicles' => ['sometimes', 'array'],
            'vehicles.*' => ['array:vehicle_id,make,model,year,plate_number,engine_model'],
            'vehicles.*.vehicle_id' => ['required', 'integer', 'distinct'],
            'vehicles.*.make' => ['required', 'string', 'max:255'],
            'vehicles.*.model' => ['required', 'string', 'max:255'],
            'vehicles.*.year' => ['required', 'integer', 'min:1900', 'max:'.(date('Y') + 1)],
            'vehicles.*.plate_number' => ['required', 'string', 'max:50'],
            'vehicles.*.engine_model' => ['required', 'string', 'max:255'],
            'remove_vehicles' => ['sometimes', 'array'],
            'remove_vehicles.*' => ['required', 'integer', 'distinct'],
        ]);

        $edits = $validated['vehicles'] ?? [];
        $removals = $validated['remove_vehicles'] ?? [];
        unset($validated['vehicles'], $validated['remove_vehicles']);

        DB::transaction(function () use ($customer, $validated, $edits, $removals): void {
            $customer->update($validated);

            if (! $edits && ! $removals) {
                return;
            }

            $ids = array_merge(array_column($edits, 'vehicle_id'), $removals);
            $vehicles = $customer->vehicles()->whereKey($ids)->lockForUpdate()->get()->keyBy('vehicle_id');

            if ($vehicles->count() !== count($ids)) {
                throw ValidationException::withMessages([
                    'vehicles' => 'The vehicle selection is no longer valid. Refresh the customer and try again.',
                ]);
            }

            if ($removals && JobOrder::whereIn('vehicle_id', $removals)->exists()) {
                throw ValidationException::withMessages([
                    'remove_vehicles' => 'Vehicles linked to job orders cannot be removed. No changes were saved.',
                ]);
            }

            foreach ($edits as $edit) {
                $vehicle = $vehicles->get((int) $edit['vehicle_id']);
                unset($edit['vehicle_id']);
                $vehicle->update($edit);
            }

            foreach ($removals as $id) {
                $vehicles->get((int) $id)->delete();
            }
        });

        return redirect()
            ->route('admin.customers')
            ->with('success', 'Customer updated successfully.');
    }

    /**
     * Delete an existing customer.
     */
    public function destroy(Customer $customer): RedirectResponse
    {
        try {
            $customer->delete();
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.customers')
                ->with(
                    'error',
                    'Customer cannot be deleted because vehicles or job orders are linked to this record.'
                );
        }

        return redirect()
            ->route('admin.customers')
            ->with('success', 'Customer deleted successfully.');
    }
}
