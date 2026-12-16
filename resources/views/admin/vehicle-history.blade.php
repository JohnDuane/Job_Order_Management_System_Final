<x-app-layout>
    <x-slot name="title">Vehicle history</x-slot>

    <div class="min-h-screen bg-white text-gray-900 lg:flex">
        <x-admin-sidebar />

        <main class="min-w-0 flex-1 p-4 sm:p-6 lg:p-8">
            <a href="{{ route('admin.vehicles') }}" class="inline-flex items-center gap-2 text-sm font-medium hover:underline">
                <i class="ti ti-arrow-left" aria-hidden="true"></i>
                Back to vehicles
            </a>

            <h1 class="mb-5 mt-4 text-2xl font-medium">Vehicle history</h1>
            <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-gray-200 p-5">
                <div class="flex min-w-0 items-center gap-3">
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-gray-100">
                        <i class="ti ti-car text-xl" aria-hidden="true"></i>
                    </div>
                    <div class="min-w-0 break-words">
                        <h2 class="text-lg font-semibold">{{ $vehicle->display_name }}</h2>
                        <p class="text-sm text-gray-600">{{ $vehicle->plate_number }} · Engine {{ $vehicle->engine_model }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 rounded-xl bg-gray-900 px-4 py-3 text-white">
                    <span class="text-2xl font-semibold tabular-nums">{{ $orders->total() }}</span>
                    <span class="text-sm">{{ $orders->total() === 1 ? 'job order' : 'job orders' }}</span>
                </div>
            </div>

            <div class="mt-6 space-y-4">
                @forelse ($orders as $order)
                    @php
                        $statusClass = match ($order->status) {
                            'completed' => 'bg-green-50 text-green-700',
                            'needs_revision', 'rejected' => 'bg-red-50 text-red-700',
                            'pending_approval' => 'bg-amber-50 text-amber-700',
                            default => 'bg-blue-50 text-blue-700',
                        };
                    @endphp
                    <article class="rounded-xl border border-gray-200 p-5">
                        <header class="flex flex-wrap items-center justify-between gap-2">
                            <h3 class="font-semibold">{{ $order->code }}</h3>
                            <span class="rounded-md px-2.5 py-1 text-xs font-medium {{ $statusClass }}">
                                {{ ucwords(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </header>
                        <p class="mt-1 text-sm text-gray-500">{{ $order->date_issued->format('M j, Y') }}</p>
                        <dl class="mt-4 grid gap-4 break-words border-t border-gray-100 pt-4 text-sm sm:grid-cols-[1fr_1fr_auto]">
                            <div>
                                <dt class="mb-1 text-xs text-gray-500">Reported problem</dt>
                                <dd>{{ $order->problem_description }}</dd>
                            </div>
                            <div>
                                <dt class="mb-1 text-xs text-gray-500">Services</dt>
                                <dd>{{ $order->services->pluck('service_name')->join(', ') ?: 'No services listed' }}</dd>
                            </div>
                            <div>
                                <dt class="mb-1 text-xs text-gray-500">Order total</dt>
                                <dd class="font-semibold">₱{{ number_format($order->total_cost, 2) }}</dd>
                            </div>
                        </dl>
                    </article>
                @empty
                    <div class="rounded-xl border border-dashed border-gray-200 p-10 text-center">
                        <i class="ti ti-clipboard-off text-2xl" aria-hidden="true"></i>
                        <p class="mt-2 text-sm">No job orders recorded for this vehicle yet.</p>
                    </div>
                @endforelse

                <x-list-pagination :paginator="$orders" />
            </div>
        </main>
    </div>
</x-app-layout>
