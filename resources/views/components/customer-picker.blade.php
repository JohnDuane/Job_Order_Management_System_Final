@props(['customers', 'id', 'selected' => null, 'editing' => false])

@php
    $owners = $customers->map(fn ($customer) => [
        'id' => $customer->cust_id,
        'name' => trim($customer->first_name.' '.($customer->middle_name ? $customer->middle_name.' ' : '').$customer->last_name),
    ]);
@endphp

<div class="relative" @click.outside="open = false" @keydown.escape.stop="open = false"
    x-data="{
        open: false,
        listPage: 1,
        query: '',
        owners: @js($owners),
        selectedId: {{ $editing ? 'editVehicle.cust_id' : 'null' }},
        get matches() {
            return this.owners.filter(owner => owner.name.toLowerCase().includes(this.query.trim().toLowerCase()));
        },
        get selectedName() {
            return this.owners.find(owner => owner.id === Number(this.selectedId))?.name;
        }
    }"
    @if (! $editing) x-init="selectedId = @js($selected)" @endif>
    <input type="hidden" name="cust_id" :value="selectedId">
    <button type="button" id="{{ $id }}" :aria-expanded="open" @click="open = !open; query = ''; listPage = 1"
        class="flex w-full items-center justify-between rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-left text-sm">
        <span x-text="selectedName || 'Select customer'"></span>
        <i class="ti ti-chevron-down" aria-hidden="true"></i>
    </button>
    <div x-show="open" x-cloak class="absolute z-20 mt-1 w-full rounded-xl border border-gray-200 bg-white shadow-lg">
        <input type="search" x-model="query" @input="listPage = 1" @keydown.enter.prevent
            aria-label="Search customers" placeholder="Search customers" class="w-full rounded-t-xl border-0 border-b border-gray-100 text-sm">
        <template x-for="owner in matches.slice((listPage - 1) * 5, listPage * 5)" :key="owner.id">
            <button type="button" @click="selectedId = owner.id; open = false" x-text="owner.name"
                :class="{ 'bg-gray-100': owner.id === Number(selectedId) }"
                class="block w-full px-3 py-2 text-left text-sm hover:bg-gray-50"></button>
        </template>
        <p x-show="!matches.length" class="p-3 text-sm">No customers found.</p>
        <x-list-pagination label="Customer pages" count="matches.length" />
    </div>
</div>
