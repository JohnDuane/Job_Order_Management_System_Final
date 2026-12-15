<div x-data="{ visible: false }" {{ $attributes->class(['relative']) }}>
    {{ $slot }}

    <button type="button" aria-label="Show password" :aria-label="visible ? 'Hide password' : 'Show password'"
        @click="visible = !visible"
        class="absolute inset-y-0 right-0 flex w-11 items-center justify-center rounded-r-lg text-gray-500 hover:text-gray-900 focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-gray-500">
        <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
            <circle cx="12" cy="12" r="3" />
            <path x-show="visible" style="display: none" d="M3 3l18 18" />
        </svg>
    </button>
</div>
