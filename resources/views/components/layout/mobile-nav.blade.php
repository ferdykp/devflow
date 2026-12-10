@php
    $taskActive = request()->routeIs('tasks.index', 'inbox.*', 'personal-tasks.show', 'tasks.show', 'tasks.store', 'tasks.update', 'tasks.destroy');
    $workspaceActive = request()->routeIs('projects.*', 'scope.*', 'github.*');
@endphp
<nav aria-label="Navigasi utama mobile" class="fixed inset-x-0 bottom-0 z-20 grid grid-cols-5 border-t border-hairline bg-surface-glass px-1.5 pt-1.5 pb-[max(0.45rem,env(safe-area-inset-bottom))] shadow-[0_-8px_28px_rgba(36,25,31,.06)] backdrop-blur-xl min-[851px]:hidden">
    <a href="{{ route('my-day.index') }}" class="flex min-h-13 flex-col items-center justify-center gap-1 rounded-xl px-1 text-[11px] font-semibold {{ request()->routeIs('my-day.*') ? 'text-accent' : 'text-subtle ' }}" @if(request()->routeIs('my-day.*')) aria-current="page" @endif>
        <i class="fa-solid fa-sun text-[15px]" aria-hidden="true"></i><span>Hari ini</span>
    </a>
    <a href="{{ route('tasks.index') }}" class="flex min-h-13 flex-col items-center justify-center gap-1 rounded-xl px-1 text-[11px] font-semibold {{ $taskActive ? 'text-accent' : 'text-subtle ' }}" @if($taskActive) aria-current="page" @endif>
        <i class="fa-solid fa-list-check text-[15px]" aria-hidden="true"></i><span>Tugas</span>
    </a>
    <a href="{{ route('tasks.index', ['quick_add' => 'task']) }}" data-create-open="task" aria-label="Buat tugas baru" class="grid place-items-center">
        <span class="grid size-12 place-items-center rounded-2xl bg-brand text-lg text-on-brand shadow-md shadow-[#651d32]/20 transition hover:-translate-y-0.5 hover:bg-brand-hover"><i class="fa-solid fa-plus" aria-hidden="true"></i></span>
    </a>
    <a href="{{ route('projects.index') }}" class="flex min-h-13 flex-col items-center justify-center gap-1 rounded-xl px-1 text-[11px] font-semibold {{ $workspaceActive ? 'text-accent' : 'text-subtle ' }}" @if($workspaceActive) aria-current="page" @endif>
        <i class="fa-solid fa-layer-group text-[15px]" aria-hidden="true"></i><span>Proyek</span>
    </a>
    <button type="button" data-sidebar-open aria-controls="app-sidebar" aria-expanded="false" aria-label="Buka menu lainnya" class="flex min-h-13 flex-col items-center justify-center gap-1 rounded-xl px-1 text-[11px] font-semibold text-subtle transition hover:bg-canvas ">
        <i class="fa-solid fa-ellipsis text-[15px]" aria-hidden="true"></i><span>Lainnya</span>
    </button>
</nav>
