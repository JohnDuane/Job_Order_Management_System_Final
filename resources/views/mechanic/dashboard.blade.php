<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>


    <div class="min-h-screen text-gray-900">

        <div class="min-h-screen md:flex">

            {{-- Mechanic Sidebar --}}
            <x-mechanic-sidebar />


            {{-- Main Content --}}
            <main class="flex-1 min-w-0 p-6 sm:p-8">

                {{-- HEADER --}}
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">

                    <div>

                        <h1 class="text-2xl font-medium">
                            Mechanic dashboard
                        </h1>

                        <p class="text-sm text-gray-500 mt-1">
                            Welcome back, {{ auth()->user()->name }}
                        </p>

                    </div>


                    <a
                        href="{{ route('mechanic.CJO') }}"
                        class="inline-flex items-center justify-center gap-2
                               rounded-lg bg-gray-900 px-4 py-2.5
                               text-sm font-medium text-white
                               transition hover:bg-gray-800"
                    >

                        <i class="ti ti-plus"></i>

                        Create job order

                    </a>

                </div>



                {{-- ================================================= --}}
                {{-- STATISTICS --}}
                {{-- ================================================= --}}

                <div class="grid grid-cols-2 gap-3 lg:grid-cols-4 mb-6">


                    {{-- Assigned --}}
                    <div class="rounded-xl border border-gray-200 bg-white p-4">

                        <div class="flex items-center justify-between">

                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50">

                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                                </svg>


                            </div>

                            <span class="text-xs text-gray-400">
                                Current
                            </span>

                        </div>


                        <p class="mt-4 text-xs text-gray-500">
                            Assigned
                        </p>

                        <p class="mt-1 text-2xl font-medium">
                            {{ $jobStatusData['assigned'] }}
                        </p>

                    </div>



                    {{-- In Progress --}}
                    <div class="rounded-xl border border-gray-200 bg-white p-4">

                        <div class="flex items-center justify-between">

                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50">

                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 18.75 7.5-7.5 7.5 7.5" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 7.5-7.5 7.5 7.5" />
                                </svg>


                            </div>

                            <span class="text-xs text-gray-400">
                                Current
                            </span>

                        </div>


                        <p class="mt-4 text-xs text-gray-500">
                            In progress
                        </p>

                        <p class="mt-1 text-2xl font-medium">
                            {{ $jobStatusData['in_progress'] }}
                        </p>

                    </div>



                    {{-- Completed --}}
                    <div class="rounded-xl border border-gray-200 bg-white p-4">

                        <div class="flex items-center justify-between">

                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-green-50">

                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.633 10.25c.806 0 1.533-.446 2.031-1.08a9.041 9.041 0 0 1 2.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 0 0 .322-1.672V2.75a.75.75 0 0 1 .75-.75 2.25 2.25 0 0 1 2.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282m0 0h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 0 1-2.649 7.521c-.388.482-.987.729-1.605.729H13.48c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 0 0-1.423-.23H5.904m10.598-9.75H14.25M5.904 18.5c.083.205.173.405.27.602.197.4-.078.898-.523.898h-.908c-.889 0-1.713-.518-1.972-1.368a12 12 0 0 1-.521-3.507c0-1.553.295-3.036.831-4.398C3.387 9.953 4.167 9.5 5 9.5h1.053c.472 0 .745.556.5.96a8.958 8.958 0 0 0-1.302 4.665c0 1.194.232 2.333.654 3.375Z" />
                                </svg>


                            </div>

                            <span class="text-xs text-gray-400">
                                This year
                            </span>

                        </div>


                        <p class="mt-4 text-xs text-gray-500">
                            Completed
                        </p>

                        <p class="mt-1 text-2xl font-medium">
                            {{ $completedThisYear }}
                        </p>

                    </div>



                    {{-- Needs Revision --}}
                    <div class="rounded-xl border border-gray-200 bg-white p-4">

                        <div class="flex items-center justify-between">

                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50">

                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.182 16.318A4.486 4.486 0 0 0 12.016 15a4.486 4.486 0 0 0-3.198 1.318M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Z" />
                                </svg>


                            </div>

                            <span class="text-xs text-gray-400">
                                Attention
                            </span>

                        </div>


                        <p class="mt-4 text-xs text-gray-500">
                            Needs revision
                        </p>

                        <p class="mt-1 text-2xl font-medium">

                            {{ $jobStatusData['needs_revision'] }}

                        </p>

                    </div>

                </div>



                {{-- ================================================= --}}
                {{-- CHARTS --}}
                {{-- ================================================= --}}

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3 mb-6">


                    {{-- Job Status --}}
                    <div class="rounded-xl border border-gray-200 bg-white p-5 lg:col-span-1">

                        <div class="mb-4">

                            <p class="font-medium">
                                Job status
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                Current status of all your job orders
                            </p>

                        </div>


                        <div class="mx-auto h-64 max-w-[280px]">

                            <canvas id="jobStatusChart"></canvas>

                        </div>

                    </div>



                    {{-- Work Activity --}}
                    <div class="rounded-xl border border-gray-200 bg-white p-5 lg:col-span-2">

                        <div class="flex flex-wrap items-start justify-between gap-y-2 gap-4 mb-4">

                            <div>

                                <p class="font-medium">
                                    Work activity
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    Current status by issue date
                                </p>

                            </div>


                            @include('partials.activity-period')

                        </div>


                        <div class="h-64">

                            <canvas id="jobActivityChart"></canvas>

                        </div>

                    </div>

                </div>



                {{-- ================================================= --}}
                {{-- RECENT JOB ORDERS + QUICK ACTIONS --}}
                {{-- ================================================= --}}

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3 mb-6">


                    {{-- Recent Jobs --}}
                    <div class="rounded-xl border border-gray-200 bg-white overflow-hidden lg:col-span-2">

                        <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">

                            <div id="dashboard-orders">

                                <p class="font-medium">
                                    Recent job orders
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    Your latest assigned work
                                </p>

                            </div>


                            <a
                                href="{{ route('mechanic.CJO') }}"
                                class="text-xs text-gray-500 hover:text-gray-900"
                            >
                                View all
                            </a>

                        </div>


                        <div class="divide-y divide-gray-100">

                            @forelse($recentJobs as $job)

                                <div class="flex items-center justify-between gap-4 px-5 py-4 hover:bg-gray-50 transition">

                                    <div class="min-w-0">

                                        <div class="flex items-center gap-2">

                                            <p class="text-sm font-medium">
                                                JO-{{ $job->id }}
                                            </p>


                                            @if($job->status === 'assigned')

                                                <span class="rounded-md bg-blue-50 px-2 py-1 text-[11px] text-blue-700">
                                                    Assigned
                                                </span>

                                            @elseif($job->status === 'in_progress')

                                                <span class="rounded-md bg-amber-50 px-2 py-1 text-[11px] text-amber-700">
                                                    In progress
                                                </span>

                                            @elseif($job->status === 'completed')

                                                <span class="rounded-md bg-green-50 px-2 py-1 text-[11px] text-green-700">
                                                    Completed
                                                </span>

                                            @elseif($job->status === 'needs_revision')

                                                <span class="rounded-md bg-red-50 px-2 py-1 text-[11px] text-red-700">
                                                    Needs revision
                                                </span>

                                            @else

                                                <span class="rounded-md bg-gray-100 px-2 py-1 text-[11px] text-gray-600">
                                                    {{ ucfirst(str_replace('_', ' ', $job->status)) }}
                                                </span>

                                            @endif

                                        </div>


                                        <p class="mt-1 truncate text-sm text-gray-700">

                                            {{ $job->customer->name ?? 'Customer' }}

                                        </p>


                                        <p class="mt-0.5 truncate text-xs text-gray-500">

                                            {{ $job->vehicle->display_name ?? '' }}

                                            {{ $job->vehicle->model ?? '' }}

                                            @if(isset($job->service))
                                                · {{ $job->service->name }}
                                            @endif

                                        </p>

                                    </div>


                                    <div class="shrink-0 text-right">

                                        <p class="text-xs text-gray-400">

                                            {{ $job->created_at?->format('M d, Y') }}

                                        </p>


                                        <i class="ti ti-chevron-right mt-1 text-gray-400"></i>

                                    </div>

                                </div>

                            @empty

                                <div class="px-5 py-10 text-center">

                                    <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-lg bg-gray-50">

                                        <i class="ti ti-clipboard-off text-gray-400"></i>

                                    </div>


                                    <p class="mt-3 text-sm font-medium">
                                        No job orders yet
                                    </p>

                                    <p class="mt-1 text-xs text-gray-500">
                                        Assigned job orders will appear here.
                                    </p>

                                </div>

                            @endforelse

                        </div>

                    <x-list-pagination :paginator="$recentJobs" />

                    </div>



                    {{-- Quick Actions --}}
                    <div class="rounded-xl border border-gray-200 bg-white p-5">

                        <p class="font-medium">
                            Quick actions
                        </p>

                        <p class="mt-1 text-xs text-gray-500 mb-4">
                            Common mechanic tasks
                        </p>


                        <div class="flex flex-col gap-2">


                            <a
                                href="{{ route('mechanic.CJO') }}"
                                class="group flex items-center gap-3 rounded-lg border border-gray-200 p-3 transition hover:border-gray-300 hover:bg-gray-50"
                            >

                                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gray-900">

                                    <i class="ti ti-plus text-sm text-white"></i>

                                </div>


                                <div class="min-w-0 flex-1">

                                    <p class="text-sm font-medium">
                                        Create job order
                                    </p>

                                    <p class="text-xs text-gray-500">
                                        Record a new vehicle job
                                    </p>

                                </div>


                                <i class="ti ti-chevron-right text-gray-400"></i>

                            </a>



                            <a
                                href="#"
                                class="group flex items-center gap-3 rounded-lg border border-gray-200 p-3 transition hover:border-gray-300 hover:bg-gray-50"
                            >

                                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50">

                                    <i class="ti ti-clipboard-list text-sm text-blue-600"></i>

                                </div>


                                <div class="min-w-0 flex-1">

                                    <p class="text-sm font-medium">
                                        Assigned jobs
                                    </p>

                                    <p class="text-xs text-gray-500">
                                        View your current workload
                                    </p>

                                </div>


                                <i class="ti ti-chevron-right text-gray-400"></i>

                            </a>



                            <a
                                href="#"
                                class="group flex items-center gap-3 rounded-lg border border-gray-200 p-3 transition hover:border-gray-300 hover:bg-gray-50"
                            >

                                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-green-50">

                                    <i class="ti ti-circle-check text-sm text-green-600"></i>

                                </div>


                                <div class="min-w-0 flex-1">

                                    <p class="text-sm font-medium">
                                        Completed jobs
                                    </p>

                                    <p class="text-xs text-gray-500">
                                        Review completed work
                                    </p>

                                </div>


                                <i class="ti ti-chevron-right text-gray-400"></i>

                            </a>



                            <a
                                href="#"
                                class="group flex items-center gap-3 rounded-lg border border-gray-200 p-3 transition hover:border-gray-300 hover:bg-gray-50"
                            >

                                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50">

                                    <i class="ti ti-alert-circle text-sm text-red-600"></i>

                                </div>


                                <div class="min-w-0 flex-1">

                                    <p class="text-sm font-medium">
                                        Needs revision
                                    </p>

                                    <p class="text-xs text-gray-500">
                                        Review returned jobs
                                    </p>

                                </div>


                                <i class="ti ti-chevron-right text-gray-400"></i>

                            </a>

                        </div>

                    </div>

                </div>



                {{-- ================================================= --}}
                {{-- TODAY / WORK INFORMATION --}}
                {{-- ================================================= --}}

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">


                    @php
                        $workload = max(1, $jobStatusData['assigned'] + $jobStatusData['in_progress'] + $jobStatusData['needs_revision']);
                    @endphp
                    <div class="rounded-xl border border-gray-200 bg-white p-5">

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="font-medium">
                                    Current workload
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    Current job distribution
                                </p>

                            </div>


                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gray-50">

                                <i class="ti ti-calendar text-gray-500"></i>

                            </div>

                        </div>


                        <div class="mt-5 space-y-4">


                            {{-- Assigned --}}
                            <div>

                                <div class="flex items-center justify-between mb-1.5">

                                    <span class="text-xs text-gray-500">
                                        Assigned
                                    </span>

                                    <span class="text-xs font-medium">
                                        {{ $jobStatusData['assigned'] }}
                                    </span>

                                </div>


                                <div class="h-1.5 overflow-hidden rounded-full bg-gray-100">

                                    <div
                                        class="h-full rounded-full bg-blue-500"
                                        style="width: {{ round($jobStatusData['assigned'] * 100 / $workload, 1) }}%"
                                    ></div>

                                </div>

                            </div>



                            {{-- In Progress --}}
                            <div>

                                <div class="flex items-center justify-between mb-1.5">

                                    <span class="text-xs text-gray-500">
                                        In progress
                                    </span>

                                    <span class="text-xs font-medium">
                                        {{ $jobStatusData['in_progress'] }}
                                    </span>

                                </div>


                                <div class="h-1.5 overflow-hidden rounded-full bg-gray-100">

                                    <div
                                        class="h-full rounded-full bg-amber-500"
                                        style="width: {{ round($jobStatusData['in_progress'] * 100 / $workload, 1) }}%"
                                    ></div>

                                </div>

                            </div>



                            {{-- Needs Revision --}}
                            <div>

                                <div class="flex items-center justify-between mb-1.5">

                                    <span class="text-xs text-gray-500">
                                        Needs revision
                                    </span>

                                    <span class="text-xs font-medium">
                                        {{
                                            $jobStatusData['needs_revision']
                                        }}
                                    </span>

                                </div>


                                <div class="h-1.5 overflow-hidden rounded-full bg-gray-100">

                                    <div
                                        class="h-full rounded-full bg-red-500"
                                        style="width: {{ round($jobStatusData['needs_revision'] * 100 / $workload, 1) }}%"
                                    ></div>

                                </div>

                            </div>

                        </div>

                    </div>



                    {{-- Work reminder --}}
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">

                        <div class="flex items-start gap-4">

                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white border border-gray-200">

                                <i class="ti ti-info-circle text-gray-500"></i>

                            </div>


                            <div>

                                <p class="font-medium">
                                    Work reminder
                                </p>

                                <p class="mt-2 text-sm leading-6 text-gray-500">

                                    Make sure vehicle problems, performed services,
                                    and other relevant job details are recorded
                                    before submitting the job order.

                                </p>


                                <div class="mt-4 flex items-center gap-2 text-xs text-gray-500">

                                    <i class="ti ti-check"></i>

                                    Keep job order details updated

                                </div>


                                <div class="mt-2 flex items-center gap-2 text-xs text-gray-500">

                                    <i class="ti ti-check"></i>

                                    Review returned job orders

                                </div>


                                <div class="mt-2 flex items-center gap-2 text-xs text-gray-500">

                                    <i class="ti ti-check"></i>

                                    Submit completed work for review

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </main>

        </div>

    </div>

    @include('partials.dashboard-charts')
</x-app-layout>
