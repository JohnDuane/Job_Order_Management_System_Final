@props(['disabled' => false])

@if ($attributes->get('type') === 'password')
    <x-password-toggle class="mt-1">
        <input @disabled($disabled) x-bind:type="visible ? 'text' : 'password'"
            {{ $attributes->class(['pr-12 border-gray-500 bg-white-900 dark:text-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm']) }}>
    </x-password-toggle>
@else
    <input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-500 bg-white-900 dark:text-gray-300 focus:border-green-500 focus:ring-green-500 rounded-md shadow-sm']) }}>
@endif
