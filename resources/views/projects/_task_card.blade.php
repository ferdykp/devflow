<article data-task-card data-task-id="{{ $task->id }}" data-task-status="{{ $task->status }}" data-task-update-url="{{ route('tasks.update', [$project, $task]) }}" draggable="true" tabindex="0" aria-label="Tugas {{ $task->title }}. Seret ke kolom status lain." class="group relative min-w-0 cursor-grab rounded-lg border border-hairline bg-surface p-3.5 transition hover:border-[color-mix(in_srgb,var(--df-ink)_16%,var(--df-edge))] active:cursor-grabbing [&.is-dragging]:z-20 [&.is-dragging]:opacity-95 [&.is-dragging]:shadow-xl">
    <div class="flex min-w-0 flex-wrap items-center gap-1.5 [&:has(>:not([hidden]))]:mb-2">
        <span data-task-status-label @if(!in_array($task->status, ['backlog', 'in_review', 'blocked'], true)) hidden @endif class="inline-flex items-center rounded-md bg-violet-50 px-1.5 py-0.5 text-[11px] font-medium text-violet-700 dark:bg-highlight-soft dark:text-highlight">{{ \App\Support\UiLabel::status($task->status) }}</span>
        @if($task->priority === 'high')
            <span class="inline-flex items-center gap-1 rounded-md bg-red-50 px-1.5 py-0.5 text-[11px] font-medium text-red-700 dark:bg-danger-soft dark:text-danger"><i class="fa-solid fa-flag text-[10px]" aria-hidden="true"></i>Prioritas tinggi</span>
        @elseif($task->priority === 'low')
            <span class="inline-flex items-center gap-1 rounded-md px-1 py-0.5 text-[11px] text-subtle"><i class="fa-regular fa-flag text-[10px]" aria-hidden="true"></i>Prioritas rendah</span>
        @endif
        @if($task->due_date && $task->due_date->isPast())
            <span data-task-overdue @if($task->status === 'done') hidden @endif class="rounded-md bg-amber-50 px-1.5 py-0.5 text-[11px] font-medium text-amber-700 dark:bg-warning-soft dark:text-warning">Terlambat</span>
        @endif
    </div>

    <h3 data-task-status-title class="min-w-0 break-words text-sm font-medium leading-5 {{ $task->status === 'done' ? 'text-subtle line-through' : 'text-ink' }}"><a draggable="false" href="{{ route('tasks.show', [$project, $task]) }}" class="rounded-sm hover:underline">{{ $task->title }}</a></h3>

    @if($task->description)
        <p class="mt-1 line-clamp-2 break-words text-xs leading-5 text-subtle">{{ $task->description }}</p>
    @endif

    <div class="mt-3 flex min-w-0 flex-wrap items-center gap-x-3 gap-y-1 text-xs text-subtle">
        @if($task->due_date)<span class="inline-flex items-center gap-1"><i class="fa-regular fa-calendar" aria-hidden="true"></i>{{ $task->due_date->format('d/m/Y') }}</span>@endif
        @if($task->comments_count)<span class="inline-flex items-center gap-1"><i class="fa-regular fa-comment" aria-hidden="true"></i>{{ $task->comments_count }}</span>@endif
        @if($task->checklist)<span>Checklist {{ collect($task->checklist)->where('done', true)->count() }}/{{ count($task->checklist) }}</span>@endif
    </div>

    @if($task->assignee || $task->milestone)
        <div class="mt-2 space-y-1 text-xs text-subtle">
            @if($task->assignee)<p class="truncate"><i class="fa-regular fa-user mr-1" aria-hidden="true"></i>{{ $task->assignee->name }}</p>@endif
            @if($task->milestone)<p class="truncate font-medium text-ink"><i class="fa-solid fa-flag-checkered mr-1 text-subtle" aria-hidden="true"></i>{{ $task->milestone->title }}</p>@endif
        </div>
    @endif

    @include('projects._task_actions', ['task' => $task, 'columns' => $columns])
</article>
