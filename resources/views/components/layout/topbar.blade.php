@php
    $isProjectArea = request()->routeIs('workspaces.*', 'projects.*', 'scope.*', 'github.*', 'tasks.show', 'task-checklist.*', 'task-comments.*');
    $unreadNotificationsCount = auth()->user()->unreadNotifications()->count();
@endphp
<header class="df-toolbar sticky top-0 z-20 flex min-h-[72px] w-full min-w-0 items-center justify-between gap-2 border-b px-3 backdrop-blur-xl min-[481px]:gap-3 min-[481px]:px-5 lg:px-7">
    <div class="flex min-w-0 items-center gap-2.5 min-[481px]:gap-3">
        <button type="button" class="grid size-10 shrink-0 place-items-center rounded-xl text-subtle transition hover:bg-canvas min-[851px]:hidden" data-sidebar-open aria-label="Buka navigasi" aria-controls="app-sidebar" aria-expanded="false"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>
        <a href="{{ $isProjectArea ? route('projects.index') : route('dashboard') }}" class="hidden min-h-9 shrink-0 items-center gap-2 rounded-lg px-2 text-[11px] font-semibold {{ $isProjectArea ? 'bg-brand-soft text-accent' : 'text-subtle hover:bg-canvas' }} min-[851px]:inline-flex" aria-label="{{ $isProjectArea ? 'Area proyek' : 'Area pribadi' }}">
            <span class="grid size-6 place-items-center rounded-md {{ $isProjectArea ? 'bg-brand text-on-brand' : 'bg-surface-muted text-accent' }}"><i class="fa-solid {{ $isProjectArea ? 'fa-layer-group' : 'fa-user' }} text-[10px]" aria-hidden="true"></i></span>{{ $isProjectArea ? 'Proyek' : 'Pribadi' }}
        </a>
        <span class="hidden text-zinc-300 min-[851px]:block" aria-hidden="true">/</span>
        <span class="max-w-[30vw] truncate text-[13px] font-semibold text-ink min-[481px]:max-w-[34vw] min-[851px]:max-w-[28vw]">@yield('page-heading', 'Ikhtisar')</span>
    </div>

    <button type="button" class="flex min-h-10 min-w-0 max-w-[560px] flex-1 items-center justify-center gap-2 rounded-xl border border-hairline bg-sunken px-2 text-sm text-subtle transition min-[481px]:min-h-11 min-[481px]:justify-start min-[481px]:gap-3 min-[481px]:px-3 lg:mx-3 lg:flex-none lg:w-[min(38vw,560px)]" data-command-open aria-label="Cari fitur, tugas, proyek, dan aksi" aria-keyshortcuts="Control+k Meta+k">
        <i class="fa-solid fa-magnifying-glass shrink-0 text-subtle" aria-hidden="true"></i><span class="hidden min-w-0 flex-1 truncate text-left min-[481px]:block">Cari di DevFlow</span><kbd class="hidden shrink-0 rounded-md border border-hairline bg-surface px-2 py-1 font-mono text-[10px] text-subtle sm:block">⌘ K</kbd>
    </button>

    <div class="ml-auto flex shrink-0 items-center gap-1 min-[481px]:gap-2">
        <details class="group relative shrink-0">
            <summary aria-label="Buka menu pembuatan" class="flex min-h-10 cursor-pointer list-none items-center gap-1.5 rounded-xl bg-brand px-2.5 text-sm font-semibold text-on-brand shadow-sm transition hover:bg-brand-hover [&::-webkit-details-marker]:hidden min-[481px]:min-h-11 min-[481px]:gap-2 min-[481px]:px-3.5">
                <i class="fa-solid fa-plus" aria-hidden="true"></i><span class="hidden sm:inline">Buat baru</span><i class="fa-solid fa-chevron-down text-[9px]" aria-hidden="true"></i>
            </summary>
            <div class="absolute right-0 top-[calc(100%+9px)] z-30 w-56 rounded-2xl border border-hairline bg-surface p-1.5 shadow-xl">
                <p class="px-3 pb-1 pt-2 text-[10px] font-semibold uppercase tracking-[.12em] text-subtle">Mulai sesuatu</p>
                <a href="{{ route('tasks.index', ['quick_add' => 'task']) }}" data-create-open="task" class="flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm text-subtle hover:bg-brand-soft hover:text-brand"><i class="fa-solid fa-list-check w-4 text-center" aria-hidden="true"></i>Tugas baru</a>
                <a href="{{ route('projects.create') }}" class="flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm text-subtle hover:bg-brand-soft hover:text-brand"><i class="fa-solid fa-folder-plus w-4 text-center" aria-hidden="true"></i>Proyek baru</a>
                <a href="{{ route('calendar.index', ['quick_add' => 'event']) }}" data-create-open="event" class="flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm text-subtle hover:bg-brand-soft hover:text-brand"><i class="fa-solid fa-calendar-plus w-4 text-center" aria-hidden="true"></i>Agenda baru</a>
                <a href="{{ route('personal-notes.index', ['quick_add' => 'note']) }}" data-create-open="note" class="flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm text-subtle hover:bg-brand-soft hover:text-brand"><i class="fa-solid fa-note-sticky w-4 text-center" aria-hidden="true"></i>Catatan baru</a>
                <a href="{{ route('routines.index', ['create' => 'routine']) }}" data-create-open="routine" class="flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm text-subtle hover:bg-brand-soft hover:text-brand"><i class="fa-solid fa-repeat w-4 text-center" aria-hidden="true"></i>Rutinitas baru</a>
                <a href="{{ route('learning.topics.create') }}" class="flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm text-subtle hover:bg-brand-soft hover:text-brand"><i class="fa-solid fa-graduation-cap w-4 text-center" aria-hidden="true"></i>Topik belajar baru</a>
            </div>
        </details>

        <details class="group relative shrink-0" data-nav-actions-menu>
            <summary aria-label="Menu akun dan pengaturan" class="grid size-10 cursor-pointer list-none place-items-center rounded-full bg-brand-soft text-xs font-bold text-accent ring-2 ring-surface transition [&::-webkit-details-marker]:hidden min-[481px]:size-11">
                {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
            </summary>
            <div class="absolute right-0 top-[calc(100%+10px)] z-50 w-[min(18rem,calc(100vw-24px))] max-h-[calc(100dvh-96px)] overflow-y-auto rounded-2xl border border-hairline bg-surface p-2 shadow-xl">
                <div class="flex items-center gap-3 border-b border-hairline px-3 py-3">
                    <span aria-hidden="true" class="grid size-10 shrink-0 place-items-center rounded-full bg-brand-soft text-sm font-semibold text-accent">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                    <div class="min-w-0"><p class="truncate text-sm font-semibold text-ink">{{ auth()->user()->name }}</p><p class="truncate text-xs text-subtle">{{ auth()->user()->email }}</p></div>
                </div>
                <div class="space-y-1 py-2">
                    <button type="button" data-theme-toggle aria-label="Aktifkan tema terang" aria-pressed="true" class="flex min-h-11 w-full items-center gap-3 rounded-xl px-3 text-sm text-subtle transition hover:bg-canvas">
                        <i class="fa-solid fa-sun w-4 text-center" aria-hidden="true" data-theme-icon></i><span class="flex-1 text-left" data-theme-label>Tema terang</span><span class="text-[10px] text-subtle">Ubah</span>
                    </button>
                    <button type="button" data-command-open aria-label="Buka pencarian cepat" class="flex min-h-11 w-full items-center gap-3 rounded-xl px-3 text-sm text-subtle transition hover:bg-canvas">
                        <i class="fa-solid fa-magnifying-glass w-4 text-center" aria-hidden="true"></i><span class="flex-1 text-left">Pencarian cepat</span><kbd class="rounded border border-hairline bg-surface px-1.5 py-0.5 font-mono text-[10px] text-subtle">⌘ K</kbd>
                    </button>
                    <a href="{{ route('notifications.index') }}" @if(request()->routeIs('notifications.*')) aria-current="page" @endif class="flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm text-subtle transition hover:bg-canvas {{ request()->routeIs('notifications.*') ? 'bg-brand-soft dark:text-accent dark:hover:bg-brand-soft' : '' }}">
                        <i class="fa-regular fa-bell w-4 text-center" aria-hidden="true"></i><span class="flex-1">Notifikasi</span>@if($unreadNotificationsCount > 0)<span class="rounded-full bg-brand px-2 py-0.5 text-[10px] font-semibold text-on-brand">{{ $unreadNotificationsCount }}</span>@endif
                    </a>
                    <a href="{{ route('settings.index') }}" @if(request()->routeIs('settings.*')) aria-current="page" @endif class="flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm text-subtle transition hover:bg-canvas {{ request()->routeIs('settings.*') ? 'bg-brand-soft dark:text-accent dark:hover:bg-brand-soft' : '' }}">
                        <i class="fa-solid fa-gear w-4 text-center" aria-hidden="true"></i><span>Pengaturan</span>
                    </a>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="border-t border-hairline pt-2">
                    @csrf
                    <button type="submit" class="flex min-h-11 w-full items-center gap-3 rounded-xl px-3 text-sm text-subtle transition hover:bg-red-50 dark:hover:bg-danger-soft-hover "><i class="fa-solid fa-arrow-right-from-bracket w-4 text-center" aria-hidden="true"></i>Keluar dari DevFlow</button>
                </form>
            </div>
        </details>
    </div>
</header>
