@props(['type' => 'submit', 'href' => null, 'variant' => 'primary'])
@php
    $base = 'df-button inline-flex min-h-10 shrink-0 items-center justify-center gap-2 rounded-lg px-3.5 py-2 text-sm font-semibold leading-5 transition-[color,background-color,border-color,box-shadow,transform] duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--df-focus)] disabled:cursor-not-allowed disabled:opacity-50 motion-reduce:transition-none';
    $tone = match ($variant) {
        'secondary' => 'df-button-secondary shadow-xs',
        'danger' => 'border border-red-200 dark:border-danger-edge bg-red-50 dark:bg-danger-soft text-red-700 dark:text-danger hover:border-red-300 dark:hover:border-danger-edge hover:bg-red-100 dark:hover:bg-danger-soft-hover',
        'ghost' => 'df-button-ghost',
        default => 'df-button-primary shadow-sm',
    };
@endphp
@if($href)
    <a href="{{ $href }}" {{ $attributes->class([$base, $tone]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class([$base, $tone]) }}>{{ $slot }}</button>
@endif
