@if($view === 'board')
    <div class="-mx-1 -mb-1 mt-3 flex items-center gap-1.5 border-t border-hairline pt-2.5">
        <form class="min-w-0 flex-1" action="{{ route('tasks.update', [$project, $task]) }}" method="POST" data-busy-form data-async-form data-async-action="task-status">
            @csrf @method('PATCH')
            <label class="sr-only" for="status-{{ $task->id }}">Status tugas {{ $task->title }}</label>
            <select id="status-{{ $task->id }}" name="status" class="min-h-9 w-full min-w-0 rounded-lg border border-hairline bg-sunken px-2 text-xs font-medium text-ink outline-none transition" data-task-status onchange="this.form.requestSubmit()">
                @foreach($statusGroups as $group => $statuses)
                    <optgroup label="{{ $group }}">
                        @foreach($statuses as $key => $name)
                            <option value="{{ $key }}" @selected($task->status === $key)>{{ $name }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </form>
        <details class="relative shrink-0" data-task-menu>
            <summary aria-label="Pilihan tugas {{ $task->title }}" class="grid size-9 cursor-pointer list-none place-items-center rounded-lg text-subtle hover:bg-hover hover:text-ink [&::-webkit-details-marker]:hidden"><i class="fa-solid fa-ellipsis" aria-hidden="true"></i></summary>
            <div data-task-menu-panel class="absolute right-0 top-full z-30 mt-1 w-56 max-w-[calc(100vw-40px)] overflow-y-auto rounded-xl border border-hairline bg-surface p-1.5 shadow-xl">
                @include('projects._task_action_items')
            </div>
        </details>
    </div>
@else
    <form class="mb-2" action="{{ route('tasks.update', [$project, $task]) }}" method="POST" data-busy-form data-async-form data-async-action="task-status">
        @csrf @method('PATCH')
        <p class="mb-1.5 px-1 text-xs font-medium text-subtle" aria-hidden="true">Status tugas</p>
        <select id="status-{{ $task->id }}" aria-label="Status tugas {{ $task->title }}" name="status" class="min-h-10 w-full min-w-0 rounded-lg border border-hairline bg-sunken px-2 text-sm font-medium text-ink outline-none transition" data-task-status onchange="this.form.requestSubmit()">
            @foreach($statusGroups as $group => $statuses)
                <optgroup label="{{ $group }}">
                    @foreach($statuses as $key => $name)
                        <option value="{{ $key }}" @selected($task->status === $key)>{{ $name }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
    </form>
    <div class="border-t border-hairline pt-1.5">@include('projects._task_action_items')</div>
@endif
