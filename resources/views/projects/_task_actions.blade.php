<div class="-mx-1 -mb-1 mt-3 flex flex-wrap items-center gap-1">
    <form class="min-w-0 flex-1" action="{{ route('tasks.update', [$project, $task]) }}" method="POST" data-busy-form data-async-form data-async-action="task-status">
        @csrf @method('PATCH')
        <label class="sr-only" for="status-{{ $task->id }}">Status tugas {{ $task->title }}</label>
        <select id="status-{{ $task->id }}" name="status" class="min-h-9 w-full min-w-0 rounded-md border border-hairline bg-sunken px-2 text-xs font-medium text-ink outline-none transition" data-task-status onchange="this.form.requestSubmit()">
            @foreach($statusGroups as $group => $statuses)
                <optgroup label="{{ $group }}">
                    @foreach($statuses as $key => $name)
                        <option value="{{ $key }}" @selected($task->status === $key)>{{ $name }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
    </form>
    <div class="flex items-center justify-end opacity-70 transition group-hover:opacity-100 group-focus-within:opacity-100">
        @if($view === 'board')
            <button type="button" data-task-move="up" class="grid size-9 shrink-0 place-items-center rounded-md text-subtle hover:bg-hover hover:text-ink" aria-label="Pindahkan {{ $task->title }} ke atas" title="Pindahkan ke atas"><i class="fa-solid fa-chevron-up text-[10px]" aria-hidden="true"></i></button>
            <button type="button" data-task-move="down" class="grid size-9 shrink-0 place-items-center rounded-md text-subtle hover:bg-hover hover:text-ink" aria-label="Pindahkan {{ $task->title }} ke bawah" title="Pindahkan ke bawah"><i class="fa-solid fa-chevron-down text-[10px]" aria-hidden="true"></i></button>
        @endif
        <a href="{{ route('tasks.show', [$project, $task]) }}" aria-label="Diskusi {{ $task->title }}" title="Detail dan diskusi" class="grid size-9 shrink-0 place-items-center rounded-md text-subtle hover:bg-hover hover:text-ink"><i class="fa-regular fa-comment" aria-hidden="true"></i></a>
        <a href="{{ route('projects.show', ['project' => $project, 'section' => 'tasks', 'view' => 'list', 'edit' => $task->id]) }}" aria-label="Ubah {{ $task->title }}" title="Ubah tugas" class="grid size-9 shrink-0 place-items-center rounded-md text-subtle hover:bg-hover hover:text-ink"><i class="fa-solid fa-pen text-xs" aria-hidden="true"></i></a>
        <form action="{{ route('tasks.destroy', [$project, $task]) }}" method="POST" data-confirm="Hapus tugas ini? Tindakan ini tidak dapat dibatalkan.">
            @csrf @method('DELETE')
            <button type="submit" class="grid size-9 shrink-0 place-items-center rounded-lg text-subtle hover:bg-red-50 dark:hover:bg-danger-soft-hover " aria-label="Hapus {{ $task->title }}" title="Hapus tugas"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
        </form>
    </div>
</div>
