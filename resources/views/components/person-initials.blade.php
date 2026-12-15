@props(['person'])

@php
    $initials = $person instanceof \App\Models\User
        ? $person->initials()
        : mb_strtoupper(mb_substr(trim($person?->first_name ?? ''), 0, 1).mb_substr(trim($person?->last_name ?? ''), 0, 1));
@endphp

@if ($initials !== '')
    <span aria-hidden="true" class="text-xs font-semibold text-gray-700">{{ $initials }}</span>
@else
    <svg aria-hidden="true" class="size-5 text-gray-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
        <circle cx="12" cy="8" r="4" />
        <path stroke-linecap="round" d="M4 21a8 8 0 0 1 16 0" />
    </svg>
@endif
