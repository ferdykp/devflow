@props(['value'])
@php
    $tone = match ($value) {
        'active', 'in_progress' => 'border-brand-edge bg-brand-soft text-accent',
        'done' => 'border-emerald-200 dark:border-success-edge bg-emerald-50 dark:bg-success-soft text-emerald-700 dark:text-success',
        'blocked' => 'border-red-200 dark:border-danger-edge bg-red-50 dark:bg-danger-soft text-red-700 dark:text-danger',
        'in_review' => 'border-amber-200 dark:border-warning-edge bg-amber-50 dark:bg-warning-soft text-amber-800 dark:text-warning',
        default => 'border-hairline bg-sunken text-subtle',
    };
@endphp
<span {{ $attributes->class(['inline-flex shrink-0 items-center gap-1.5 rounded-md border px-2 py-1 text-xs font-medium leading-4', $tone]) }}>
    <span aria-hidden="true" class="size-1.5 rounded-full bg-current"></span>
    {{ \App\Support\UiLabel::status($value) }}
</span>
