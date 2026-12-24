@php($rowAction = 'flex min-h-10 w-full items-center gap-3 rounded-lg px-2.5 text-left text-sm text-ink hover:bg-hover')
@if($view === 'board')
    <button type="button" data-task-move="up" aria-label="Pindahkan {{ $task->title }} ke atas" class="{{ $rowAction }}"><i class="fa-solid fa-arrow-up w-4 text-center text-xs text-subtle" aria-hidden="true"></i>Pindahkan ke atas</button>
    <button type="button" data-task-move="down" aria-label="Pindahkan {{ $task->title }} ke bawah" class="{{ $rowAction }}"><i class="fa-solid fa-arrow-down w-4 text-center text-xs text-subtle" aria-hidden="true"></i>Pindahkan ke bawah</button>
    <div class="my-1 border-t border-hairline" aria-hidden="true"></div>
@endif
<a href="{{ route('tasks.show', [$project, $task]) }}" aria-label="Diskusi {{ $task->title }}" class="{{ $rowAction }}"><i class="fa-regular fa-comment w-4 text-center text-xs text-subtle" aria-hidden="true"></i>Diskusi</a>
<a href="{{ route('projects.show', ['project' => $project, 'section' => 'tasks', 'view' => 'list', 'edit' => $task->id]) }}" aria-label="Ubah {{ $task->title }}" class="{{ $rowAction }}"><i class="fa-solid fa-pen w-4 text-center text-xs text-subtle" aria-hidden="true"></i>Ubah</a>
<form action="{{ route('tasks.destroy', [$project, $task]) }}" method="POST" data-confirm="Hapus tugas ini? Tindakan ini tidak dapat dibatalkan.">
    @csrf @method('DELETE')
    <button type="submit" aria-label="Hapus {{ $task->title }}" class="{{ $rowAction }} !text-red-700 hover:!bg-red-50 dark:!text-danger dark:hover:!bg-danger-soft"><i class="fa-regular fa-trash-can w-4 text-center text-xs" aria-hidden="true"></i>Hapus</button>
</form>
