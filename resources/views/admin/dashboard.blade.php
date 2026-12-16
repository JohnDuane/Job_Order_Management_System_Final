<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>


    <div class="min-h-screen bg-white text-gray-900">

    <div class="min-h-screen lg:flex">

        <x-admin-sidebar />

        <main class="min-w-0 flex-1 flex-col gap-6 p-4 space-y-4 sm:p-6 lg:p-8">

                {{-- Header --}}
                <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">

                    <div>
                        <h1 class="text-2xl font-medium">
                            Admin dashboard
                        </h1>

                        <p class="mt-1 text-sm text-gray-500">
                            Welcome back, {{ auth()->user()->name }}
                        </p>
                    </div>


                </div>


                {{-- Main Statistics --}}
                <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">

                    {{-- Customers --}}
                    <div class="rounded-xl border border-gray-200 bg-white p-5">

                        <div class="flex items-center justify-between">

                            <p class="text-sm text-gray-500">
                                Customers
                            </p>

                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-50">
                                <i class="ti ti-users text-gray-500"></i>
                            </div>

                        </div>

                        <p class="mt-3 text-2xl font-medium">
                            {{ $customerCount }}
                        </p>

                        <p class="mt-1 text-xs text-gray-400">
                            Registered customers
                        </p>

                    </div>


                    {{-- Vehicles --}}
                    <div class="rounded-xl border border-gray-200 bg-white p-5">

                        <div class="flex items-center justify-between">

                            <p class="text-sm text-gray-500">
                                Vehicles
                            </p>

                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-50">
                                <i class="ti ti-car text-gray-500"></i>
                            </div>

                        </div>

                        <p class="mt-3 text-2xl font-medium">
                            {{ $vehicleCount }}
                        </p>

                        <p class="mt-1 text-xs text-gray-400">
                            Registered vehicles
                        </p>

                    </div>


                    {{-- Staff --}}
                    <div class="rounded-xl border border-gray-200 bg-white p-5">

                        <div class="flex items-center justify-between">

                            <p class="text-sm text-gray-500">
                                Active staff
                            </p>

                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-50">
                                <i class="ti ti-users-group text-gray-500"></i>
                            </div>

                        </div>

                        <p class="mt-3 text-2xl font-medium">
                            {{ $staffCount }}
                        </p>

                        <p class="mt-1 text-xs text-gray-400">
                            Active staff accounts
                        </p>

                    </div>


                    {{-- Jobs --}}
                    <div class="rounded-xl border border-gray-200 bg-white p-5">

                        <div class="flex items-center justify-between">

                            <p class="text-sm text-gray-500">
                                Jobs this month
                            </p>

                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gray-50">
                                <i class="ti ti-clipboard-list text-gray-500"></i>
                            </div>

                        </div>

                        <p class="mt-3 text-2xl font-medium">
                            {{ $jobCountMonth }}
                        </p>

                        <p class="mt-1 text-xs text-gray-400">
                            {{ $jobCountWeek }} created this week
                        </p>

                    </div>

                </div>


                {{-- Quick Actions --}}
                <div>

                    <div class="mb-3">

                        <p class="font-medium">
                            Quick actions
                        </p>

                        <p class="mt-1 text-xs text-gray-500">
                            Common administrative tasks
                        </p>

                    </div>


                    <div class="grid grid-cols-2 gap-2 lg:grid-cols-4">

                        <a
                            href="{{ route('admin.users.addcustomer') }}"
                            class="group flex items-center gap-3 rounded-xl border border-gray-200 bg-white px-4 py-3.5 transition hover:border-gray-300 hover:bg-gray-50"
                        >

                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gray-50">
                                <i class="ti ti-user-plus text-gray-600"></i>
                            </div>

                            <div>
                                <p class="text-sm font-medium">
                                    Add customer
                                </p>

                                <p class="text-xs text-gray-400">
                                    Create a customer
                                </p>
                            </div>

                        </a>


                        <a
                            href="{{ route('admin.users.addvehicles') }}"
                            class="group flex items-center gap-3 rounded-xl border border-gray-200 bg-white px-4 py-3.5 transition hover:border-gray-300 hover:bg-gray-50"
                        >

                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gray-50">
                                <i class="ti ti-car text-gray-600"></i>
                            </div>

                            <div>
                                <p class="text-sm font-medium">
                                    Add vehicle
                                </p>

                                <p class="text-xs text-gray-400">
                                    Register a vehicle
                                </p>
                            </div>

                        </a>


                        <a
                            href="{{ route('admin.users.create') }}"
                            class="group flex items-center gap-3 rounded-xl border border-gray-200 bg-white px-4 py-3.5 transition hover:border-gray-300 hover:bg-gray-50"
                        >

                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gray-50">
                                <i class="ti ti-user-check text-gray-600"></i>
                            </div>

                            <div>
                                <p class="text-sm font-medium">
                                    Add staff
                                </p>

                                <p class="text-xs text-gray-400">
                                    Create staff account
                                </p>
                            </div>

                        </a>


                        <a
                            href="{{ route('admin.users.addservices') }}"
                            class="group flex items-center gap-3 rounded-xl border border-gray-200 bg-white px-4 py-3.5 transition hover:border-gray-300 hover:bg-gray-50"
                        >

                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gray-50">
                                <i class="ti ti-tool text-gray-600"></i>
                            </div>

                            <div>
                                <p class="text-sm font-medium">
                                    Add service
                                </p>

                                <p class="text-xs text-gray-400">
                                    Create a service
                                </p>
                            </div>

                        </a>

                    </div>

                </div>


                {{-- Dashboard Analytics --}}
                <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">


                    {{-- Job Activity --}}
                    <div class="rounded-xl border border-gray-200 bg-white p-5 xl:col-span-2">

                        <div class="flex flex-wrap items-start justify-between gap-y-2">

                            <div>

                                <p class="font-medium">
                                    Job order activity
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    Job orders by issue date
                                </p>

                            </div>

                            @include('partials.activity-period')

                        </div>


                        <div class="mt-6 h-64">

                            <canvas id="jobActivityChart"></canvas>

                        </div>

                    </div>


                    {{-- Job Status --}}
                    <div class="rounded-xl border border-gray-200 bg-white p-5">

                        <div>

                            <p class="font-medium">
                                Job order status
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                Current status of all job orders
                            </p>

                        </div>


                        <div class="mt-6 flex h-48 items-center justify-center">

                            <div class="relative h-40 w-40">

                                <canvas id="jobStatusChart"></canvas>

                            </div>

                        </div>


                        <div class="mt-5 space-y-2">
                            @foreach ($jobStatusData as $status => $count)
                                @php
                                    $dot = match ($status) {
                                        'pending_approval' => 'bg-amber-400',
                                        'approved' => 'bg-indigo-500',
                                        'assigned' => 'bg-violet-500',
                                        'in_progress' => 'bg-blue-500',
                                        'completed' => 'bg-green-500',
                                        'needs_revision' => 'bg-orange-500',
                                        'rejected' => 'bg-red-500',
                                    };
                                @endphp
                                <div class="flex items-center justify-between text-xs">
                                    <span class="flex items-center gap-2">
                                        <span class="size-2 rounded-full {{ $dot }}"></span>
                                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                                    </span>
                                    <span class="font-medium">{{ $count }}</span>
                                </div>
                            @endforeach
                        </div>

                    </div>

                </div>


                {{-- Recent Job Orders --}}
                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">

                    <div class="flex flex-col gap-3 border-b border-gray-100 p-5 sm:flex-row sm:items-center sm:justify-between">

                        <div id="dashboard-orders">

                            <p class="font-medium">
                                Recent job orders
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                {{ $jobCountWeek }} this week
                                ·
                                {{ $jobCountMonth }} this month
                                ·
                                {{ $jobCountYear }} this year
                            </p>

                        </div>


                        <a
                            href="#"
                            class="inline-flex items-center gap-1 text-xs text-gray-500 hover:text-gray-900"
                        >
                            View all
                            <i class="ti ti-arrow-right"></i>
                        </a>

                    </div>


                    <div class="overflow-x-auto">

                        <table class="w-full text-sm">

                            <thead>

                                <tr class="border-b border-gray-100 text-left text-gray-500">

                                    <th class="px-5 py-3 font-normal">
                                        JO
                                    </th>

                                    <th class="px-5 py-3 font-normal">
                                        Customer
                                    </th>

                                    <th class="px-5 py-3 font-normal">
                                        Vehicle
                                    </th>

                                    <th class="px-5 py-3 font-normal">
                                        Date
                                    </th>

                                    <th class="px-5 py-3 font-normal">
                                        Status
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse ($recentJobs as $job)

                                    <tr class="border-b border-gray-100 last:border-0 hover:bg-gray-50">

                                        <td class="px-5 py-3.5 font-medium">
                                            {{ $job->code }}
                                        </td>

                                        <td class="px-5 py-3.5">
                                            {{ $job->customer->first_name }}
                                            {{ $job->customer->last_name }}
                                        </td>

                                        <td class="px-5 py-3.5">
                                            {{ $job->vehicle->display_name }}
                                        </td>

                                        <td class="px-5 py-3.5 text-gray-600">
                                            {{ $job->date_issued->format('M d, Y') }}
                                        </td>

                                        <td class="px-5 py-3.5">

                                            @php

                                                $statusClasses = [

                                                    'pending_approval'
                                                        => 'bg-amber-50 text-amber-700',

                                                    'approved'
                                                        => 'bg-green-50 text-green-700',

                                                    'assigned'
                                                        => 'bg-blue-50 text-blue-700',

                                                    'in_progress'
                                                        => 'bg-blue-50 text-blue-700',

                                                    'completed'
                                                        => 'bg-green-50 text-green-700',

                                                    'rejected'
                                                        => 'bg-red-50 text-red-700',

                                                    'needs_revision'
                                                        => 'bg-orange-50 text-orange-700',

                                                ];

                                                $statusClass =
                                                    $statusClasses[$job->status]
                                                    ?? 'bg-gray-100 text-gray-600';

                                            @endphp


                                            <span
                                                class="{{ $statusClass }} inline-flex rounded-md px-2.5 py-1 text-xs"
                                            >
                                                {{ str_replace('_', ' ', ucwords($job->status)) }}
                                            </span>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="5"
                                            class="p-8 text-center text-sm text-gray-500"
                                        >
                                            No job orders yet.
                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <x-list-pagination :paginator="$recentJobs" />

                </div>


                {{-- System Summary --}}
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">

                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">

                        <div class="flex items-center gap-2">

                            <i class="ti ti-users text-gray-500"></i>

                            <p class="text-sm font-medium">
                                Customer records
                            </p>

                        </div>

                        <p class="mt-2 text-xs text-gray-500">
                            {{ $customerCount }} registered customers are currently in the system.
                        </p>

                    </div>


                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">

                        <div class="flex items-center gap-2">

                            <i class="ti ti-car text-gray-500"></i>

                            <p class="text-sm font-medium">
                                Vehicle records
                            </p>

                        </div>

                        <p class="mt-2 text-xs text-gray-500">
                            {{ $vehicleCount }} vehicles are currently registered.
                        </p>

                    </div>


                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">

                        <div class="flex items-center gap-2">

                            <i class="ti ti-user-cog text-gray-500"></i>

                            <p class="text-sm font-medium">
                                Staff accounts
                            </p>

                        </div>

                        <p class="mt-2 text-xs text-gray-500">
                            {{ $staffCount }} active staff members are currently registered.
                        </p>

                    </div>

                </div>

            </main>

        </div>

    </div>

    @include('partials.dashboard-charts')
</x-app-layout>
