@props(['title', 'id' => null, 'icon' => null, 'meta' => null, 'tone' => 'brand'])
@php
    $iconTone = match ($tone) {
        'success' => 'bg-emerald-50 text-emerald-700 dark:bg-success-soft dark:text-success',
        'warning' => 'bg-amber-50 text-amber-700 dark:bg-warning-soft dark:text-warning',
        'highlight' => 'bg-violet-50 text-violet-700 dark:bg-highlight-soft dark:text-highlight',
        'neutral' => 'bg-surface-muted text-subtle',
        default => 'bg-brand-soft text-accent',
    };
@endphp
<div {{ $attributes->class(['flex min-h-14 items-center justify-between gap-3 px-5 py-3']) }}>
    <div class="flex min-w-0 items-center gap-3">
        @if ($icon)
            <span class="grid size-8 shrink-0 place-items-center rounded-[10px] {{ $iconTone }}" aria-hidden="true"><i class="fa-solid {{ $icon }} text-[13px]"></i></span>
        @endif
        <h2 @if ($id) id="{{ $id }}" @endif class="min-w-0 truncate text-[15px] font-semibold tracking-[-.01em] text-ink">{{ $title }}@if ($meta)<span class="ml-2 font-mono text-xs font-normal text-subtle">{{ $meta }}</span>@endif</h2>
    </div>
    @if ($slot->isNotEmpty())
        <div class="flex shrink-0 items-center gap-1 text-[13px]">{{ $slot }}</div>
    @endif
</div>
