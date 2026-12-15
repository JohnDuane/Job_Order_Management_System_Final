@props(['count', 'label'])

<div x-data="{ listPage: 1 }" class="contents">
    {{ $slot }}
    @if ($count > 5)
        <x-list-pagination :label="$label" :count="$count" />
    @endif
</div>
