@php($updateUrl = $task->project ? route('tasks.update', [$task->project, $task]) : route('inbox.update', $task))
@php($detailUrl = $task->project ? route('tasks.show', [$task->project, $task]) : route('personal-tasks.show', $task))
<article data-task-card draggable="true" data-task-id="{{ $task->id }}" data-task-status="{{ $task->status }}" data-task-update-url="{{ $updateUrl }}" aria-label="Tugas {{ $task->title }}. Seret ke kolom status lain." class="df-board-card group min-w-0 cursor-grab rounded-xl border border-hairline bg-surface p-3.5 transition hover:border-[color-mix(in_srgb,var(--df-ink)_16%,var(--df-edge))] active:cursor-grabbing [&.is-dragging]:z-20 [&.is-dragging]:opacity-95 [&.is-dragging]:shadow-xl">
    <div class="flex min-w-0 flex-wrap items-center gap-1.5 [&:has(>:not([hidden]))]:mb-2">
        <span data-task-status-label @if(!in_array($task->status, ['backlog', 'in_review', 'blocked'], true)) hidden @endif class="inline-flex items-center rounded-md bg-violet-50 px-1.5 py-0.5 text-[11px] font-medium text-violet-700 dark:bg-highlight-soft dark:text-highlight">{{ \App\Support\UiLabel::status($task->status) }}</span>
        @if($task->due_date && $task->due_date->isPast())
            <span data-task-overdue @if($task->status === 'done') hidden @endif class="inline-flex items-center rounded-md bg-amber-50 px-1.5 py-0.5 text-[11px] font-medium text-amber-700 dark:bg-warning-soft dark:text-warning">Terlambat</span>
        @endif
    </div>

    <h3 data-task-status-title class="min-w-0 break-words text-sm font-medium leading-5 [overflow-wrap:anywhere] {{ $task->status === 'done' ? 'text-subtle line-through' : 'text-ink' }}"><a draggable="false" href="{{ $detailUrl }}" class="rounded-sm hover:underline">{{ $task->title }}</a></h3>

    @if($task->description)
        <p class="mt-1 line-clamp-2 break-words text-xs leading-5 text-subtle [overflow-wrap:anywhere]">{{ $task->description }}</p>
    @endif

    <div class="mt-3 flex min-w-0 flex-wrap items-center gap-x-3 gap-y-1 text-xs text-subtle">
        <span class="inline-flex max-w-full items-center gap-1.5 truncate"><i class="fa-solid {{ $task->project ? 'fa-layer-group' : 'fa-user' }} text-[10px]" aria-hidden="true"></i>{{ $task->project?->name ?? 'Pribadi' }}</span>
        @if($task->due_date)<span class="inline-flex items-center gap-1"><i class="fa-regular fa-calendar text-[10px]" aria-hidden="true"></i>{{ $task->due_date->locale('id')->translatedFormat('d M') }}</span>@endif
        @if($task->priority === 'high')
            <span class="inline-flex items-center gap-1 font-medium text-red-700 dark:text-danger"><i class="fa-solid fa-flag text-[10px]" aria-hidden="true"></i>Prioritas tinggi</span>
        @elseif($task->priority === 'low')
            <span class="inline-flex items-center gap-1"><i class="fa-regular fa-flag text-[10px]" aria-hidden="true"></i>Rendah</span>
        @endif
    </div>

    <div class="-mx-1.5 -mb-1.5 mt-2.5 flex items-center justify-between gap-1">
        <form data-task-completion-action="complete" data-async-form data-async-action="task-status" @if($task->status === 'done') hidden @endif method="POST" action="{{ $updateUrl }}">@csrf @method('PATCH')<input type="hidden" name="status" value="done"><button class="inline-flex min-h-9 items-center gap-1.5 rounded-md px-2 text-xs font-medium text-subtle hover:bg-emerald-50 hover:text-emerald-700 dark:hover:bg-success-soft dark:hover:text-success"><i class="fa-regular fa-circle-check" aria-hidden="true"></i>Selesaikan</button></form>
        <form data-task-completion-action="reopen" data-async-form data-async-action="task-status" @if($task->status !== 'done') hidden @endif method="POST" action="{{ $updateUrl }}">@csrf @method('PATCH')<input type="hidden" name="status" value="todo"><button class="inline-flex min-h-9 items-center gap-1.5 rounded-md px-2 text-xs font-medium text-subtle hover:bg-hover hover:text-ink"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i>Buka kembali</button></form>
        <div class="flex items-center transition [@media(hover:hover)]:opacity-0 [@media(hover:hover)]:group-hover:opacity-100 [@media(hover:hover)]:group-focus-within:opacity-100">
            <div class="flex items-center" role="group" aria-label="Urutkan kartu">
                <button type="button" data-task-move="up" class="grid size-9 place-items-center rounded-md text-subtle hover:bg-hover hover:text-ink" aria-label="Pindahkan {{ $task->title }} ke atas" title="Pindahkan ke atas"><i class="fa-solid fa-chevron-up text-[10px]" aria-hidden="true"></i></button>
                <button type="button" data-task-move="down" class="grid size-9 place-items-center rounded-md text-subtle hover:bg-hover hover:text-ink" aria-label="Pindahkan {{ $task->title }} ke bawah" title="Pindahkan ke bawah"><i class="fa-solid fa-chevron-down text-[10px]" aria-hidden="true"></i></button>
            </div>
            <a href="{{ $detailUrl }}" class="grid size-9 place-items-center rounded-md text-subtle hover:bg-hover hover:text-ink" aria-label="Buka detail {{ $task->title }}" title="Detail"><i class="fa-solid fa-arrow-up-right-from-square text-[10px]" aria-hidden="true"></i></a>
        </div>
    </div>
</article>
