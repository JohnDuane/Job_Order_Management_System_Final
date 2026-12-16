<x-app-layout>
    <x-slot name="title">Customers</x-slot>


    <div
        class="min-h-screen bg-white text-gray-900"
        x-data="customerTable()"
    >

        <div class="min-h-screen lg:flex">

            {{-- Admin Sidebar --}}
            <x-admin-sidebar />


            {{-- Main Content --}}
            <main class="min-w-0 flex-1 flex-col gap-6 p-4 sm:p-6 lg:p-8">

                {{-- Header --}}
                <div class="mb-6 flex items-start justify-between gap-4">

                    <div>
                        <h1 class="text-2xl font-medium">
                            Customers
                        </h1>

                        <p class="mt-1 text-sm text-gray-500">
                            Select a customer to view their details and vehicles.
                        </p>
                    </div>


                    {{-- Add Customer --}}
                    <a
                        href="{{ route('admin.users.addcustomer') }}"
                        class="inline-flex shrink-0 items-center gap-2
                               rounded-lg bg-gray-900 px-4 py-2.5
                               text-sm font-medium text-white
                               transition hover:bg-gray-800"
                    >
                        <i class="ti ti-user-plus"></i>
                        Add customer
                    </a>

                </div>


                {{-- Search + Filter --}}
                <form
                    method="GET"
                    action="{{ route('admin.customers') }}"
                    class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center"
                >

                    {{-- Search Input --}}
                    <div class="relative w-full sm:max-w-md">

                        <i
                            class="ti ti-search absolute left-3 top-1/2
                                -translate-y-1/2 text-gray-400"
                        ></i>

                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Search customers..."
                            class="w-full rounded-lg border border-gray-200
                                bg-white py-2.5 pl-9 pr-3 text-sm
                                text-gray-900 placeholder:text-gray-400
                                focus:border-gray-300 focus:outline-none
                                focus:ring-2 focus:ring-gray-100"
                        >

                    </div>


                    {{-- Search Button --}}
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2
                            rounded-lg bg-gray-900 px-4 py-2.5
                            text-sm font-medium text-white
                            transition hover:bg-gray-800"
                    >

                        <i class="ti ti-search"></i>

                        Search

                    </button>


                    {{-- Filter --}}
                    <div
                        class="relative"
                        x-data="{ open: false }"
                    >

                        <button
                            type="button"
                            @click="open = !open"
                            class="inline-flex w-full items-center justify-center
                                gap-2 rounded-lg border border-gray-200
                                bg-white px-3 py-2.5 text-sm text-gray-600
                                transition hover:bg-gray-50
                                sm:w-auto"
                        >

                            <i class="ti ti-filter text-base"></i>

                            <span>
                                Filter
                            </span>

                            <i
                                class="ti ti-chevron-down text-xs transition-transform"
                                :class="{ 'rotate-180': open }"
                            ></i>

                        </button>


                        {{-- Filter Dropdown --}}
                        <div
                            x-show="open"
                            x-cloak
                            x-transition
                            @click.outside="open = false"
                            class="absolute left-0 z-30 mt-2 w-52
                                rounded-xl border border-gray-200
                                bg-white p-2 shadow-lg
                                sm:left-auto sm:right-0"
                        >

                            <p
                                class="px-3 py-2 text-xs font-medium
                                    uppercase tracking-wide text-gray-400"
                            >
                                Sort customers
                            </p>


                            {{-- A-Z --}}
                            <button
                                type="submit"
                                name="sort"
                                value="az"
                                class="flex w-full items-center gap-3
                                    rounded-lg px-3 py-2 text-sm
                                    text-gray-700 transition hover:bg-gray-50"
                            >

                                <i
                                    class="ti ti-sort-ascending text-base text-gray-400"
                                ></i>

                                <span>
                                    A–Z
                                </span>

                                @if ($sort === 'az')
                                    <i
                                        class="ti ti-check ml-auto text-sm text-gray-700"
                                    ></i>
                                @endif

                            </button>


                            {{-- Z-A --}}
                            <button
                                type="submit"
                                name="sort"
                                value="za"
                                class="flex w-full items-center gap-3
                                    rounded-lg px-3 py-2 text-sm
                                    text-gray-700 transition hover:bg-gray-50"
                            >

                                <i
                                    class="ti ti-sort-descending text-base text-gray-400"
                                ></i>

                                <span>
                                    Z–A
                                </span>

                                @if ($sort === 'za')
                                    <i
                                        class="ti ti-check ml-auto text-sm text-gray-700"
                                    ></i>
                                @endif

                            </button>


                            <div class="my-1 border-t border-gray-100"></div>


                            {{-- Reset --}}
                            <a
                                href="{{ route('admin.customers') }}"
                                class="flex w-full items-center gap-3
                                    rounded-lg px-3 py-2 text-sm
                                    text-gray-500 transition hover:bg-gray-50"
                            >

                                <i
                                    class="ti ti-refresh text-base text-gray-400"
                                ></i>

                                Reset

                            </a>

                        </div>

                    </div>

                </form>


                {{-- Customer Table --}}
                <div
                    class="overflow-hidden rounded-xl border
                        border-gray-200 bg-white"
                >

                    {{-- Table Header --}}
                    <div
                        class="flex items-center justify-between
                            border-b border-gray-100 px-5 py-4"
                    >

                        <div>

                            <p class="font-medium">
                                Customer records
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                Showing
                                <span>{{ $customers->firstItem() ?? 0 }}</span>
                                –
                                <span>{{ $customers->lastItem() ?? 0 }}</span>
                                of
                                <span>{{ $customers->total() }}</span>

                                <span>
                                    {{ $customers->total() === 1 ? 'customer' : 'customers' }}
                                </span>
                            </p>

                        </div>


                        {{-- Active Search Indicator --}}
                        <div
                            x-show="search.trim() !== ''"
                            x-transition
                            class="hidden items-center gap-2 text-xs text-gray-500 sm:flex"
                        >

                            <span>
                                Searching for
                            </span>

                            <span
                                class="rounded-md bg-gray-100 px-2 py-1
                                    font-medium text-gray-700"
                                x-text="`'${search}'`"
                            ></span>

                        </div>

                    </div>


                    {{-- Table --}}
                    <div class="overflow-x-auto">

                        <table class="w-full text-sm">

                            <thead>

                                <tr
                                    class="border-b border-gray-100
                                        text-left text-gray-500"
                                >

                                    <th
                                        class="whitespace-nowrap px-5 py-3
                                            font-normal"
                                    >
                                        Customer
                                    </th>

                                    <th
                                        class="whitespace-nowrap px-5 py-3
                                            font-normal"
                                    >
                                        Contact
                                    </th>

                                    <th
                                        class="whitespace-nowrap px-5 py-3
                                            font-normal"
                                    >
                                        Vehicles
                                    </th>

                                    <th
                                        class="whitespace-nowrap px-5 py-3
                                            font-normal"
                                    >
                                        Address
                                    </th>

                                    <th
                                        class="whitespace-nowrap px-5 py-3
                                            text-right font-normal"
                                    >
                                        Action
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse ($customers as $customer)

                                    <tr
                                        @click="$dispatch('open-modal', 'customer-{{ $customer->cust_id }}')"
                                        class="cursor-pointer border-b border-gray-100 transition hover:bg-gray-50"
                                    >

                                        {{-- Customer --}}
                                        <td class="px-5 py-3">

                                            <button type="button" aria-haspopup="dialog"
                                                aria-controls="customer-details-{{ $customer->cust_id }}"
                                                class="text-left font-medium text-gray-900 hover:underline focus-visible:underline">
                                                {{ trim($customer->first_name.' '.($customer->middle_name ? $customer->middle_name.' ' : '').$customer->last_name) }}
                                            </button>

                                            <p class="text-xs text-gray-500">
                                                Customer #{{ str_pad($customer->cust_id, 3, '0', STR_PAD_LEFT) }}
                                            </p>

                                        </td>


                                        {{-- Contact --}}
                                        <td
                                            class="whitespace-nowrap px-5 py-3
                                                text-gray-600"
                                        >
                                            {{ $customer->contact_number }}
                                        </td>


                                        {{-- Vehicles --}}
                                        <td
                                            class="whitespace-nowrap px-5 py-3
                                                text-gray-600"
                                        >

                                            {{ $customer->vehicles->count() }}

                                            {{ $customer->vehicles->count() === 1
                                                ? 'vehicle'
                                                : 'vehicles'
                                            }}

                                        </td>


                                        {{-- Address --}}
                                        <td
                                            class="max-w-xs px-5 py-3
                                                text-gray-600"
                                        >

                                            <p
                                                class="truncate"
                                                title="{{ $customer->address }}"
                                            >
                                                {{ $customer->address }}
                                            </p>

                                        </td>


                                        {{-- Actions --}}
                                        <td class="px-5 py-3">

                                            <div
                                                class="flex items-center
                                                    justify-end gap-2"
                                            >

                                                {{-- Edit --}}
                                                <button
                                                    type="button"
                                                    @click.stop="openEditModal({
                                                        cust_id: {{ $customer->cust_id }},
                                                        first_name: @js($customer->first_name),
                                                        middle_name: @js($customer->middle_name ?? ''),
                                                        last_name: @js($customer->last_name),
                                                        contact_number: @js($customer->contact_number),
                                                        address: @js($customer->address),
                                                        vehicles: @js($customer->vehicles)
                                                    })"
                                                    class="inline-flex items-center gap-1.5
                                                        rounded-lg border border-gray-200
                                                        px-2.5 py-1.5 text-xs font-medium
                                                        text-gray-600 transition
                                                        hover:bg-gray-50 hover:text-gray-900"
                                                >

                                                    <i class="ti ti-edit text-sm"></i>

                                                    Edit

                                                </button>


                                                {{-- Delete --}}
                                                <button
                                                    type="button"
                                                    @click.stop="openDeleteModal({
                                                        cust_id: {{ $customer->cust_id }},
                                                        full_name: @js(
                                                            trim(
                                                                $customer->first_name . ' ' .
                                                                ($customer->middle_name
                                                                    ? $customer->middle_name . ' '
                                                                    : '') .
                                                                $customer->last_name
                                                            )
                                                        )
                                                    })"
                                                    class="inline-flex items-center gap-1.5
                                                        rounded-lg border border-gray-200
                                                        px-2.5 py-1.5 text-xs font-medium
                                                        text-red-600 transition
                                                        hover:border-red-200 hover:bg-red-50"
                                                >
                                                    <i class="ti ti-trash text-sm"></i>
                                                    Delete
                                                </button>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="5"
                                            class="px-5 py-14 text-center"
                                        >

                                            <div
                                                class="flex flex-col items-center"
                                            >

                                                <div
                                                    class="flex h-12 w-12
                                                        items-center justify-center
                                                        rounded-full bg-gray-100"
                                                >

                                                    <i
                                                        class="ti ti-users
                                                            text-xl text-gray-400"
                                                    ></i>

                                                </div>


                                                <p
                                                    class="mt-3 text-sm
                                                        font-medium text-gray-800"
                                                >
                                                    No customers found
                                                </p>


                                                <p
                                                    class="mt-1 max-w-sm text-xs
                                                        text-gray-500"
                                                >
                                                    There are currently no customer records.
                                                </p>

                                            </div>

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>


                    {{-- Pagination --}}
                    <x-list-pagination :paginator="$customers" />

                </div>

            </main>


            @foreach ($customers as $customer)
                @php($vehiclePages = $customer->vehicles->chunk(2))
                <x-modal :name="'customer-'.$customer->cust_id" maxWidth="2xl" centered focusable>
                    <section id="customer-details-{{ $customer->cust_id }}" role="dialog" aria-modal="true"
                        x-data="{ vehiclePage: 1 }"
                        x-effect="if (!show) { vehiclePage = 1 }"
                        aria-labelledby="customer-name-{{ $customer->cust_id }}" class="flex max-h-[85dvh] flex-col">
                        <header class="flex items-center gap-3 border-b border-gray-100 px-5 py-4">
                            <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-gray-100">
                                <x-person-initials :person="$customer" />
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs text-gray-500">Customer #{{ str_pad($customer->cust_id, 3, '0', STR_PAD_LEFT) }}</p>
                                <h2 id="customer-name-{{ $customer->cust_id }}" class="break-words text-lg font-semibold text-gray-900">
                                    {{ trim($customer->first_name.' '.($customer->middle_name ? $customer->middle_name.' ' : '').$customer->last_name) }}
                                </h2>
                            </div>
                            <button type="button" @click="$dispatch('close')" aria-label="Close customer details"
                                class="flex size-9 shrink-0 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100">
                                <i class="ti ti-x text-xl" aria-hidden="true"></i>
                            </button>
                        </header>

                        <div x-ref="customerBody" class="min-h-0 overflow-y-auto p-5">
                            <dl class="grid gap-4 break-words text-sm text-gray-900 sm:grid-cols-2">
                                <div>
                                    <dt class="mb-1 text-xs text-gray-500">Contact number</dt>
                                    <dd>{{ $customer->contact_number }}</dd>
                                </div>
                                <div>
                                    <dt class="mb-1 text-xs text-gray-500">Added by</dt>
                                    <dd>{{ $customer->createdBy?->name ?? 'Unknown' }}</dd>
                                </div>
                                <div class="sm:col-span-2">
                                    <dt class="mb-1 text-xs text-gray-500">Address</dt>
                                    <dd>{{ $customer->address }}</dd>
                                </div>
                            </dl>

                            <h3 class="mb-3 mt-6 border-t border-gray-100 pt-5 text-sm font-semibold text-gray-900">
                                Vehicles ({{ $customer->vehicles->count() }})
                            </h3>
                            @forelse ($vehiclePages as $vehicles)
                                <div x-show="vehiclePage === {{ $loop->iteration }}" class="grid gap-3 sm:grid-cols-2">
                                    @foreach ($vehicles as $vehicle)
                                        <article class="min-w-0 break-words rounded-xl border border-gray-200 p-4">
                                            <div class="flex items-center gap-2">
                                                <i class="ti ti-car text-lg text-gray-500" aria-hidden="true"></i>
                                                <h4 class="min-w-0 text-sm font-semibold text-gray-900">{{ $vehicle->display_name }}</h4>
                                            </div>
                                            <dl class="mt-3 space-y-2 text-sm text-gray-900">
                                                <div>
                                                    <dt class="text-xs text-gray-500">Plate number</dt>
                                                    <dd>{{ $vehicle->plate_number }}</dd>
                                                </div>
                                                <div>
                                                    <dt class="text-xs text-gray-500">Engine model</dt>
                                                    <dd>{{ $vehicle->engine_model }}</dd>
                                                </div>
                                            </dl>
                                        </article>
                                    @endforeach
                                </div>
                            @empty
                                <p class="rounded-xl bg-gray-50 p-4 text-sm text-gray-600">
                                    No vehicles registered to this customer.
                                </p>
                            @endforelse
                        </div>

                        @if ($vehiclePages->count() > 1)
                            <x-list-pagination label="Customer vehicles" page="vehiclePage" :pages="$vehiclePages->count()"
                                previous="vehiclePage--; $refs.customerBody.scrollTop = 0"
                                next="vehiclePage++; $refs.customerBody.scrollTop = 0" />
                        @endif
                    </section>
                </x-modal>
            @endforeach

            {{-- EDIT CUSTOMER MODAL --}}
            <div
                x-show="editModal"
                x-cloak
                x-transition.opacity
                class="fixed inset-0 z-50 flex items-center justify-center
                    bg-black/40 px-4"
                @keydown.escape.window="closeEditModal()"
            >

                <div
                    x-show="editModal"
                    x-transition
                    @click.outside="closeEditModal()"
                    class="flex max-h-[90dvh] w-full max-w-lg flex-col overflow-hidden
                        rounded-2xl bg-white shadow-xl"
                >

                    {{-- Header --}}
                    <div class="flex items-center justify-between
                                border-b border-gray-100 px-6 py-4">

                        <div>

                            <h2 class="text-lg font-medium text-gray-900">
                                Edit customer
                            </h2>

                            <p class="mt-1 text-xs text-gray-500">
                                Update this customer's information.
                            </p>

                        </div>

                        <button
                            type="button"
                            @click="closeEditModal()"
                            class="flex h-8 w-8 items-center justify-center
                                rounded-lg text-gray-400
                                transition hover:bg-gray-100
                                hover:text-gray-700"
                        >
                            <i class="ti ti-x text-lg"></i>
                        </button>

                    </div>


                    {{-- Form --}}
                    <form
                        class="flex min-h-0 flex-col"
                        :action="'{{ url('/admin/customers') }}/' + editCustomer.id"
                        method="POST"
                    >

                        @csrf
                        @method('PUT')

                        <div x-ref="editBody" class="space-y-4 overflow-y-auto px-6 py-5">

                            {{-- First Name --}}
                            <div>

                                <label
                                    for="edit_first_name"
                                    class="mb-1.5 block text-sm font-medium
                                        text-gray-700"
                                >
                                    First name
                                </label>

                                <input
                                    id="edit_first_name"
                                    type="text"
                                    name="first_name"
                                    x-model="editCustomer.first_name"
                                    required
                                    class="w-full rounded-lg border border-gray-200
                                        px-3 py-2 text-sm
                                        focus:border-gray-300
                                        focus:outline-none
                                        focus:ring-2 focus:ring-gray-100"
                                >

                            </div>


                            {{-- Middle Name --}}
                            <div>

                                <label
                                    for="edit_middle_name"
                                    class="mb-1.5 block text-sm font-medium
                                        text-gray-700"
                                >
                                    Middle name
                                    <span class="font-normal text-gray-400">
                                        (optional)
                                    </span>
                                </label>

                                <input
                                    id="edit_middle_name"
                                    type="text"
                                    name="middle_name"
                                    x-model="editCustomer.middle_name"
                                    class="w-full rounded-lg border border-gray-200
                                        px-3 py-2 text-sm
                                        focus:border-gray-300
                                        focus:outline-none
                                        focus:ring-2 focus:ring-gray-100"
                                >

                            </div>


                            {{-- Last Name --}}
                            <div>

                                <label
                                    for="edit_last_name"
                                    class="mb-1.5 block text-sm font-medium
                                        text-gray-700"
                                >
                                    Last name
                                </label>

                                <input
                                    id="edit_last_name"
                                    type="text"
                                    name="last_name"
                                    x-model="editCustomer.last_name"
                                    required
                                    class="w-full rounded-lg border border-gray-200
                                        px-3 py-2 text-sm
                                        focus:border-gray-300
                                        focus:outline-none
                                        focus:ring-2 focus:ring-gray-100"
                                >

                            </div>


                            {{-- Contact --}}
                            <div>

                                <label
                                    for="edit_contact_number"
                                    class="mb-1.5 block text-sm font-medium
                                        text-gray-700"
                                >
                                    Contact number
                                </label>

                                <input
                                    id="edit_contact_number"
                                    type="text"
                                    name="contact_number"
                                    x-model="editCustomer.contact_number"
                                    maxlength="11"
                                    required
                                    class="w-full rounded-lg border border-gray-200
                                        px-3 py-2 text-sm
                                        focus:border-gray-300
                                        focus:outline-none
                                        focus:ring-2 focus:ring-gray-100"
                                >

                            </div>


                            {{-- Address --}}
                            <div>

                                <label
                                    for="edit_address"
                                    class="mb-1.5 block text-sm font-medium
                                        text-gray-700"
                                >
                                    Address
                                </label>

                                <textarea
                                    id="edit_address"
                                    name="address"
                                    rows="3"
                                    x-model="editCustomer.address"
                                    required
                                    class="w-full resize-none rounded-lg
                                        border border-gray-200 px-3 py-2
                                        text-sm
                                        focus:border-gray-300
                                        focus:outline-none
                                        focus:ring-2 focus:ring-gray-100"
                                ></textarea>

                            </div>

                            <section x-ref="editVehicles" class="space-y-3 border-t border-gray-100 pt-4">
                                <h3 class="font-semibold text-gray-900">
                                    Vehicles (<span x-text="editCustomer.vehicles.length"></span>)
                                </h3>
                                <p x-show="!editCustomer.vehicles.length" class="text-sm text-gray-500">
                                    No vehicles registered to this customer.
                                </p>
                                <x-list-pagination label="Edit customer vehicles" page="editVehiclePage" pages="editVehiclePages"
                                    previous="changeVehiclePage(editVehiclePage - 1)" next="changeVehiclePage(editVehiclePage + 1)" />
                                <template x-for="(vehicle, index) in editCustomer.vehicles" :key="vehicle.vehicle_id">
                                    <article x-show="Math.floor(index / vehiclesPerPage) + 1 === editVehiclePage"
                                        class="space-y-3 rounded-xl border border-gray-200 p-4">
                                        <div class="flex items-start gap-3">
                                            <i aria-hidden="true" class="ti ti-car text-lg text-gray-500"></i>
                                            <div class="min-w-0 break-words text-sm">
                                                <p class="font-medium text-gray-900" x-text="[vehicle.make, vehicle.model, vehicle.year].filter(Boolean).join(' ')"></p>
                                                <p class="text-gray-500" x-text="vehicle.plate_number"></p>
                                            </div>
                                        </div>
                                        <div class="flex flex-wrap gap-3 text-sm font-medium">
                                            <button type="button" x-show="!vehicle.removing" @click="vehicle.editing = !vehicle.editing"
                                                class="text-gray-700 hover:underline" :aria-expanded="vehicle.editing"
                                                x-text="vehicle.editing ? 'Cancel edit' : 'Edit vehicle'"></button>
                                            <button type="button" x-show="!vehicle.job_orders_exists" @click="vehicle.removing = !vehicle.removing"
                                                class="text-red-600 hover:underline"
                                                x-text="vehicle.removing ? 'Undo removal' : 'Remove vehicle'"></button>
                                        </div>
                                        <p x-show="vehicle.job_orders_exists" class="text-xs text-gray-500">
                                            This vehicle is linked to a job order and cannot be removed.
                                        </p>
                                        <div x-show="vehicle.removing" class="rounded-lg bg-red-50 p-3 text-sm text-red-700">
                                            Saving will permanently delete this vehicle.
                                            <input type="hidden" name="remove_vehicles[]" :value="vehicle.vehicle_id" :disabled="!vehicle.removing">
                                        </div>
                                        <template x-if="vehicle.editing">
                                            <fieldset :disabled="vehicle.removing" x-show="!vehicle.removing" class="space-y-3">
                                                <input type="hidden" :name="'vehicles[' + vehicle.vehicle_id + '][vehicle_id]'" :value="vehicle.vehicle_id">
                                                @foreach (['make' => 'Make', 'model' => 'Model', 'year' => 'Year', 'plate_number' => 'Plate number', 'engine_model' => 'Engine model'] as $field => $label)
                                                    <label class="block text-sm font-medium text-gray-700">
                                                        {{ $label }}
                                                        <input required
                                                            @if ($field === 'year')
                                                                type="number" min="1900" max="{{ date('Y') + 1 }}"
                                                            @else
                                                                type="text" maxlength="{{ $field === 'plate_number' ? 50 : 255 }}"
                                                            @endif
                                                            :name="'vehicles[' + vehicle.vehicle_id + '][{{ $field }}]'"
                                                            :value="vehicle.{{ $field }}"
                                                            class="mt-1 block w-full rounded-lg border-gray-200 text-sm focus:border-gray-400 focus:ring-gray-100">
                                                    </label>
                                                @endforeach
                                            </fieldset>
                                        </template>
                                    </article>
                                </template>
                            </section>
                        </div>


                        {{-- Footer --}}
                        <div
                            class="flex items-center justify-end gap-2
                                border-t border-gray-100
                                bg-gray-50/50 px-6 py-4"
                        >

                            <button
                                type="button"
                                @click="closeEditModal()"
                                class="rounded-lg border border-gray-200
                                    bg-white px-4 py-2 text-sm
                                    font-medium text-gray-600
                                    transition hover:bg-gray-50"
                            >
                                Cancel
                            </button>

                            <button
                                type="submit"
                                class="inline-flex items-center gap-2
                                    rounded-lg bg-gray-900
                                    px-4 py-2 text-sm font-medium
                                    text-white transition
                                    hover:bg-gray-800"
                            >
                                <i class="ti ti-device-floppy"></i>
                                Save changes
                            </button>

                        </div>

                    </form>

                </div>

            </div>





            {{-- DELETE CUSTOMER MODAL --}}
            <div
                x-show="deleteModal"
                x-cloak
                x-transition.opacity
                class="fixed inset-0 z-50 flex items-center justify-center
                    bg-black/40 px-4"
                @keydown.escape.window="closeDeleteModal()"
            >

                <div
                    x-show="deleteModal"
                    x-transition
                    @click.outside="closeDeleteModal()"
                    class="w-full max-w-md overflow-hidden
                        rounded-2xl bg-white shadow-xl"
                >

                    <div class="px-6 py-6">

                        {{-- Warning Icon --}}
                        <div
                            class="flex h-11 w-11 items-center justify-center
                                rounded-full bg-red-50"
                        >
                            <i
                                class="ti ti-trash text-xl text-red-600"
                            ></i>
                        </div>


                        <h2
                            class="mt-4 text-lg font-medium text-gray-900"
                        >
                            Delete customer?
                        </h2>


                        <p class="mt-2 text-sm leading-6 text-gray-500">

                            Are you sure you want to delete

                            <span
                                class="font-medium text-gray-800"
                                x-text="deleteCustomer.name"
                            ></span>

                            ?

                            This action cannot be undone.

                        </p>

                    </div>


                    {{-- Footer --}}
                    <div
                        class="flex items-center justify-end gap-2
                            border-t border-gray-100
                            bg-gray-50/50 px-6 py-4"
                    >

                        <button
                            type="button"
                            @click="closeDeleteModal()"
                            class="rounded-lg border border-gray-200
                                bg-white px-4 py-2 text-sm
                                font-medium text-gray-600
                                transition hover:bg-gray-50"
                        >
                            Cancel
                        </button>


                        <form
                            method="POST"
                            :action="'{{ url('/admin/customers') }}/' + deleteCustomer.id"
                        >

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="inline-flex items-center gap-2
                                    rounded-lg bg-red-600 px-4 py-2
                                    text-sm font-medium text-white
                                    transition hover:bg-red-700"
                            >
                                <i class="ti ti-trash"></i>
                                Delete customer
                            </button>

                        </form>

                    </div>

                </div>

            </div>







        </div>

    </div>


    {{-- Alpine Customer Table --}}
    <script>
        function customerTable() {
            return {
                search: '',
                sort: 'az',

                editModal: false,
                deleteModal: false,

                editCustomer: {
                    id: null,
                    first_name: '',
                    middle_name: '',
                    last_name: '',
                    contact_number: '',
                    address: '',
                    vehicles: []
                },

                deleteCustomer: {
                    id: null,
                    name: ''
                },

                vehiclesPerPage: 2,
                editVehiclePage: 1,

                get editVehiclePages() {
                    return Math.ceil(this.editCustomer.vehicles.length / this.vehiclesPerPage);
                },

                changeVehiclePage(page) {
                    if (page < 1 || page > this.editVehiclePages) {
                        return;
                    }

                    const invalid = this.$refs.editVehicles.querySelector('input:invalid');
                    if (invalid) {
                        invalid.reportValidity();
                        return;
                    }

                    this.editVehiclePage = page;
                    this.$nextTick(() => this.$refs.editVehicles.scrollIntoView({ block: 'start' }));
                },

                openEditModal(customer) {
                    this.editVehiclePage = 1;
                    this.editCustomer = {
                        id: customer.cust_id,
                        first_name: customer.first_name || '',
                        middle_name: customer.middle_name || '',
                        last_name: customer.last_name || '',
                        contact_number: customer.contact_number || '',
                        address: customer.address || '',
                        vehicles: customer.vehicles.map(vehicle => ({ ...vehicle, editing: false, removing: false }))
                    };

                    this.editModal = true;
                    this.$refs.editBody.scrollTop = 0;

                    document.body.classList.add('overflow-hidden');
                },

                closeEditModal() {
                    this.editModal = false;

                    document.body.classList.remove('overflow-hidden');
                },

                openDeleteModal(customer) {
                    this.deleteCustomer = {
                        id: customer.cust_id,
                        name: customer.full_name
                    };

                    this.deleteModal = true;

                    document.body.classList.add('overflow-hidden');
                },

                closeDeleteModal() {
                    this.deleteModal = false;

                    document.body.classList.remove('overflow-hidden');
                }
            }
        }
    </script>

</x-app-layout>