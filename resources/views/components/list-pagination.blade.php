@props([
    'label' => 'Pagination',
    'paginator' => null,
    'count' => null,
    'page' => 'listPage',
    'pages' => null,
    'previous' => null,
    'next' => null,
])

@php
    $buttonClass = 'inline-flex min-h-10 items-center justify-center rounded-lg bg-gray-900 px-3 py-2 text-sm font-medium text-white transition hover:bg-gray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-900 disabled:cursor-not-allowed disabled:bg-gray-500';
    $pages ??= "Math.ceil({$count} / 5)";
@endphp

@if (! $paginator || $paginator->hasPages())
    <nav aria-label="{{ $label }}"
        @unless ($paginator) x-show="{{ $pages }} > 1" x-cloak @endunless
        class="grid shrink-0 grid-cols-[1fr_auto_1fr] items-center gap-2 border-t border-gray-100 px-2 py-3 sm:px-4">
        @if ($paginator)
            @if ($paginator->onFirstPage())
                <button type="button" disabled class="{{ $buttonClass }} justify-self-start">Previous</button>
            @else
                <a rel="prev" href="{{ $paginator->previousPageUrl() }}" class="{{ $buttonClass }} justify-self-start">Previous</a>
            @endif
            <span class="text-center text-xs font-medium tabular-nums text-gray-700">
                Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}
            </span>
            @if ($paginator->hasMorePages())
                <a rel="next" href="{{ $paginator->nextPageUrl() }}" class="{{ $buttonClass }} justify-self-end">Next</a>
            @else
                <button type="button" disabled class="{{ $buttonClass }} justify-self-end">Next</button>
            @endif
        @else
            <button type="button" @click="{{ $previous ?? $page.'--' }}" :disabled="{{ $page }} <= 1"
                class="{{ $buttonClass }} justify-self-start">Previous</button>
            <span aria-live="polite" class="text-center text-xs font-medium tabular-nums text-gray-700">
                Page <span x-text="{{ $page }}"></span> of <span x-text="{{ $pages }}">{{ is_numeric($pages) ? $pages : '' }}</span>
            </span>
            <button type="button" @click="{{ $next ?? $page.'++' }}" :disabled="{{ $page }} >= {{ $pages }}"
                class="{{ $buttonClass }} justify-self-end">Next</button>
        @endif
    </nav>
@endif
