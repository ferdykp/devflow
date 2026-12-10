@extends('layouts.app')
@section('title', 'Hari ini')
@section('page-heading', 'Hari ini')
@section('content')
<x-ui.page-heading title="Selamat datang, {{ $user->name }}." description="Prioritas, agenda, dan tugas untuk {{ $date->locale('id')->translatedFormat('l, d F Y') }} · {{ $timezone }}." />

<div class="mb-7 flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-2">
        <div class="flex items-center gap-1 rounded-xl border border-hairline bg-surface p-1 shadow-sm">
            <a aria-label="Hari sebelumnya" href="{{ route('dashboard', ['date' => $date->copy()->subDay()->toDateString()]) }}" class="grid size-10 place-items-center rounded-lg text-subtle hover:bg-brand-soft"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></a>
            <span class="px-2 text-sm font-semibold text-ink">{{ $date->locale('id')->translatedFormat('D, d F Y') }}</span>
            <a aria-label="Hari selanjutnya" href="{{ route('dashboard', ['date' => $date->copy()->addDay()->toDateString()]) }}" class="grid size-10 place-items-center rounded-lg text-subtle hover:bg-brand-soft"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></a>
        </div>
        <a href="{{ route('dashboard') }}" class="inline-flex min-h-11 items-center rounded-xl border border-hairline bg-surface px-3 text-sm font-medium text-subtle ">Hari ini</a>
    </div>
    <div class="flex flex-wrap items-center gap-2 rounded-xl border border-hairline bg-surface px-3 py-2 text-xs shadow-sm">
        <span class="inline-flex items-center gap-1.5 font-semibold text-emerald-700 dark:text-success"><span class="size-2 rounded-full bg-emerald-600"></span><span data-my-day-completed-count>{{ $completedToday }}</span> selesai</span>
        <span class="h-4 w-px bg-surface-muted" aria-hidden="true"></span>
        <span class="inline-flex items-center gap-1.5 text-subtle"><span class="size-2 rounded-full bg-brand"></span><span data-my-day-remaining-count>{{ $tasks->count() }}</span> tersisa</span>
        <span class="h-4 w-px bg-surface-muted" aria-hidden="true"></span>
        <a href="{{ route('calendar.index', ['date' => $localDate, 'view' => 'day']) }}" class="font-medium text-accent hover:underline">{{ $events->count() }} agenda</a>
        <span class="h-4 w-px bg-surface-muted" aria-hidden="true"></span>
        <a href="{{ route('tasks.index') }}" class="font-medium text-accent hover:underline">{{ $openTasks }} tugas terbuka</a>
    </div>
</div>

<x-ui.panel class="mb-7 overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3"><span class="grid size-10 place-items-center rounded-xl bg-brand-soft text-accent"><i class="fa-solid fa-chart-simple" aria-hidden="true"></i></span><div><h2 class="text-sm font-semibold">Kapasitas hari ini</h2><p class="mt-1 text-xs text-subtle">{{ intdiv($plannedMinutes, 60) }}j {{ $plannedMinutes % 60 }}m terencana dari {{ intdiv($availableMinutes, 60) }}j tersedia</p></div></div>
        <span class="rounded-full bg-sunken px-3 py-1.5 text-xs font-semibold text-subtle">{{ $plannedLoadPercent }}% terisi</span>
    </div>
    <div class="mt-4 h-2 overflow-hidden rounded-full bg-sunken"><div class="h-full rounded-full {{ $plannedLoadPercent > 90 ? 'bg-amber-500' : 'bg-brand' }} transition-all" style="width: {{ $plannedLoadPercent }}%"></div></div>
</x-ui.panel>

<section aria-labelledby="today-priorities" class="mb-8">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2.5"><span class="grid size-8 place-items-center rounded-lg bg-[#e9efff] dark:bg-brand-soft text-accent"><i class="fa-solid fa-star" aria-hidden="true"></i></span><div><h2 id="today-priorities" class="text-lg font-semibold tracking-tight">Prioritas hari ini <span class="text-sm font-medium text-subtle">(<span data-my-day-priority-count>{{ $priorityTasks->count() }}</span>/3)</span></h2><p class="text-xs text-subtle">Pilihan fokusmu hari ini, maksimal tiga tugas.</p></div></div>
        <x-ui.button href="#fokus-hari-ini" variant="secondary"><i class="fa-solid fa-arrow-up-wide-short" aria-hidden="true"></i>Atur prioritas</x-ui.button>
    </div>
    @if ($priorityTasks->isNotEmpty())
        <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($priorityTasks as $index => $task)
                <article data-priority-task class="df-panel df-clickable-card relative overflow-hidden p-4 pl-5">
                    <span class="absolute inset-y-0 left-0 w-1 {{ $task->priority === 'high' ? 'bg-red-500' : ($task->priority === 'low' ? 'bg-brand' : 'bg-amber-500') }}" aria-hidden="true"></span>
                    <div class="mb-3 flex items-center justify-between gap-2"><span class="rounded-md px-2 py-1 text-[11px] font-semibold {{ $task->priority === 'high' ? 'bg-red-50 dark:bg-danger-soft text-red-700 dark:text-danger' : ($task->priority === 'low' ? 'bg-brand-soft text-accent' : 'bg-amber-50 dark:bg-warning-soft text-amber-800 dark:text-warning') }}">P{{ $index + 1 }} · {{ $task->priority === 'high' ? 'Tinggi' : ($task->priority === 'low' ? 'Rendah' : 'Normal') }}</span>@if ($task->estimated_minutes)<span class="inline-flex items-center gap-1 text-xs text-subtle"><i class="fa-regular fa-clock" aria-hidden="true"></i>{{ $task->estimated_minutes }} mnt</span>@endif</div>
                    <div class="flex items-start gap-3"><form class="df-card-action" method="POST" action="{{ route('my-day.tasks.complete', $task) }}" data-my-day-task-id="{{ $task->id }}" data-async-form data-async-action="my-day-complete">@csrf<button class="mt-0.5 grid size-5 place-items-center rounded border border-hairline text-transparent hover:bg-emerald-50 dark:hover:bg-success-soft-hover hover:text-emerald-700" aria-label="Tandai selesai: {{ $task->title }}"><i class="fa-solid fa-check text-xs" aria-hidden="true"></i></button></form><div class="min-w-0 flex-1"><h3 class="font-semibold leading-5 text-ink"><a href="{{ $task->project ? route('tasks.show', [$task->project, $task]) : route('personal-tasks.show', $task) }}" class="df-stretched-link hover:text-[var(--df-action)]">{{ $task->title }}</a></h3><p class="mt-1 line-clamp-2 text-xs leading-5 text-subtle">{{ $task->project?->name ?? 'Tugas pribadi' }}</p></div></div>
                </article>
            @endforeach
        </div>
    @else
        <div class="df-panel flex flex-wrap items-center justify-between gap-3 p-4"><p class="text-sm text-subtle">Belum ada prioritas yang dipilih.</p><a href="#fokus-hari-ini" class="text-sm font-semibold text-accent">Pilih fokus hari ini <span aria-hidden="true">→</span></a></div>
    @endif
</section>

@if($localDate === now($timezone)->toDateString())
<x-ui.panel id="fokus-hari-ini" class="mb-8 scroll-mt-40" aria-labelledby="focus-heading">
<div class="mb-3"><h2 id="focus-heading" class="font-semibold">Fokus hari ini</h2><p class="mt-1 text-xs text-subtle">Pilih maksimal tiga tugas personal atau proyek. Tugas terhambat dan selesai tidak ditampilkan.</p></div>
@if($priorityTasks->isNotEmpty())<div class="mb-4 border-b border-hairline pb-4"><div class="flex items-center justify-between gap-3"><div><h3 class="text-sm font-semibold">Urutan prioritas</h3><p class="mt-1 text-xs text-subtle">Seret atau gunakan panah untuk menyusun fokus.</p></div><span class="text-xs text-subtle">{{ $priorityTasks->count() }}/3</span></div><ol class="mt-3 space-y-2" data-focus-sortable data-focus-reorder-url="{{ route('focus.reorder') }}">@foreach($priorityTasks as $task)<li draggable="true" data-focus-task="{{ $task->id }}" class="flex cursor-grab items-center gap-3 rounded-xl border border-hairline bg-sunken p-3 transition [&.is-dragging]:opacity-50"><i class="fa-solid fa-grip-vertical text-subtle" aria-hidden="true"></i><span class="min-w-0 flex-1 truncate text-sm font-medium">{{ $task->title }}</span><span class="rounded-full bg-surface px-2 py-1 text-[10px] text-subtle" data-focus-rank>P{{ $loop->iteration }}</span><div class="flex"><button type="button" data-focus-move="up" class="grid size-8 place-items-center rounded text-subtle hover:bg-surface hover:text-accent" aria-label="Naikkan {{ $task->title }}"><i class="fa-solid fa-chevron-up text-[10px]" aria-hidden="true"></i></button><button type="button" data-focus-move="down" class="grid size-8 place-items-center rounded text-subtle hover:bg-surface hover:text-accent" aria-label="Turunkan {{ $task->title }}"><i class="fa-solid fa-chevron-down text-[10px]" aria-hidden="true"></i></button></div></li>@endforeach</ol><p class="mt-2 text-xs text-subtle" data-focus-order-feedback aria-live="polite"></p></div>@endif
<details @if($priorityTasks->isEmpty()) open @endif><summary class="flex min-h-11 cursor-pointer list-none items-center justify-between gap-3 rounded-lg text-sm font-semibold text-accent [&::-webkit-details-marker]:hidden"><span>Pilih tugas fokus</span><span class="text-xs font-normal text-subtle">{{ count($focusSelectedIds) }}/3 dipilih</span></summary><div class="divide-y divide-zinc-100">@forelse($focusCandidates as $task)<div class="flex flex-wrap items-center justify-between gap-3 py-4"><div class="min-w-0 flex-1">@if($task->project)<a href="{{ route('tasks.show', [$task->project, $task]) }}" class="break-words text-sm font-medium text-ink hover:text-accent hover:underline">{{ $task->title }}</a>@else<h3 class="break-words text-sm font-medium text-ink">{{ $task->title }}</h3>@endif<p class="mt-1 text-xs text-subtle">{{ $task->project?->name ?? 'Pribadi' }} · Prioritas {{ \App\Support\UiLabel::priority($task->priority) }}</p></div><form action="{{ route('focus.toggle',$task) }}" method="POST">@csrf<x-ui.button variant="secondary">{{ in_array($task->id,$focusSelectedIds)?'Lepas fokus':'Fokus hari ini' }}</x-ui.button></form></div>@empty<p class="py-8 text-center text-sm text-subtle">Belum ada tugas. Tambahkan tugas melalui halaman Tugas atau dari halaman proyek.</p>@endforelse</div></details></x-ui.panel>
@endif

<div class="space-y-5">
    <section class="min-w-0 space-y-4" aria-labelledby="today-agenda">
        <div class="flex flex-wrap items-end justify-between gap-3"><div><h2 id="today-agenda" class="text-xl font-semibold tracking-tight">Agenda dan tugas terjadwal</h2><p class="mt-1 text-sm text-subtle">Urutan waktu berdasarkan zona {{ $timezone }}.</p></div><div class="flex gap-2"><x-ui.button :href="route('calendar.index', ['date' => $localDate, 'view' => 'day'])" variant="ghost">Buka kalender</x-ui.button></div></div>
        <div class="space-y-2">
            @forelse ($agendaItems as $agendaItem)
                @php($item = $agendaItem['model'])
                <article @class(['df-panel flex min-w-0 gap-3 p-4 sm:gap-4', 'df-clickable-card' => $agendaItem['kind'] === 'task'])>
                    <div class="w-[76px] shrink-0 pt-0.5"><time class="block text-xs font-semibold tabular-nums text-accent">{{ $agendaItem['starts_at']->format('H:i') }}</time><span class="mt-1 block text-[10px] text-subtle">{{ $agendaItem['ends_at']->format('H:i') }}</span></div>
                    <span class="mt-1 h-10 w-1 shrink-0 rounded-full {{ $agendaItem['kind'] === 'event' ? ($item->is_flexible ? 'bg-amber-500' : 'bg-brand') : 'bg-emerald-600' }}" aria-hidden="true"></span>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-start justify-between gap-2"><div class="min-w-0"><div class="mb-1 flex flex-wrap items-center gap-2"><span class="rounded px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide {{ $agendaItem['kind'] === 'event' ? ($item->is_flexible ? 'bg-amber-50 dark:bg-warning-soft text-amber-800 dark:text-warning' : 'bg-brand-soft text-accent') : 'bg-emerald-50 dark:bg-success-soft text-emerald-700 dark:text-success' }}">{{ $agendaItem['kind'] === 'event' ? ($item->is_flexible ? 'Fleksibel' : 'Agenda') : 'Tugas' }}</span>@if ($agendaItem['kind'] === 'task' && $item->priority === 'high')<span class="text-[10px] font-semibold text-red-700 dark:text-danger">Prioritas tinggi</span>@endif</div><h3 class="break-words text-sm font-semibold text-ink">@if($agendaItem['kind'] === 'task')<a href="{{ $item->project ? route('tasks.show', [$item->project, $item]) : route('personal-tasks.show', $item) }}" class="df-stretched-link hover:text-[var(--df-action)]">{{ $item->title }}</a>@else{{ $item->title }}@endif</h3><p class="mt-1 text-xs leading-5 text-subtle">{{ $agendaItem['kind'] === 'task' ? ($item->project?->name ?? 'Tugas pribadi') : ($item->description ?: 'Agenda personal') }}</p></div>
                            @if ($agendaItem['kind'] === 'task')<form class="df-card-action" method="POST" action="{{ route('my-day.tasks.complete', $item) }}" data-my-day-task-id="{{ $item->id }}" data-async-form data-async-action="my-day-complete">@csrf<button class="min-h-11 rounded-lg px-3 text-xs font-semibold text-emerald-700 dark:text-success hover:bg-emerald-50 dark:hover:bg-success-soft-hover">Tandai selesai</button></form>@else<form method="POST" action="{{ route('calendar.events.complete', $item) }}" data-async-form data-async-action="calendar-complete">@csrf<input type="hidden" name="original_start" value="{{ $item->starts_at->utc()->format('Y-m-d H:i:s') }}"><button class="min-h-11 rounded-lg px-3 text-xs font-semibold text-emerald-700 dark:text-success hover:bg-emerald-50 dark:hover:bg-success-soft-hover">Tandai selesai</button></form>@endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="df-panel px-5 py-10 text-center"><span class="mx-auto grid size-11 place-items-center rounded-full bg-brand-soft text-accent"><i class="fa-regular fa-calendar" aria-hidden="true"></i></span><h3 class="mt-3 font-semibold">Belum ada yang dijadwalkan</h3><p class="mt-1 text-sm text-subtle">Tambahkan agenda atau jadwalkan tugas dari Inbox.</p><x-ui.button :href="route('calendar.index', ['date' => $localDate, 'view' => 'day'])" variant="secondary" class="mt-3">Buka kalender</x-ui.button></div>
            @endforelse
        </div>
    </section>

    <aside class="space-y-4">
        <x-ui.panel>
            <div class="flex items-center justify-between gap-3"><div><h2 class="font-semibold">Belum dijadwalkan</h2><p class="mt-1 text-xs text-subtle">Tugas hari ini yang belum punya waktu.</p></div><span class="rounded-full bg-brand-soft px-2.5 py-1 text-xs font-semibold text-accent">{{ $unscheduledTasks->count() }}</span></div>
            <ul class="mt-3 divide-y divide-zinc-100">
                @forelse ($unscheduledTasks as $task)
                    <li class="py-3"><div class="flex items-start justify-between gap-2"><div class="min-w-0"><p class="break-words text-sm font-medium">{{ $task->title }}</p><p class="mt-1 text-xs text-subtle">{{ $task->project?->name ?? 'Pribadi' }} · {{ $task->due_date?->format('d/m') ?? 'Tanpa tenggat' }}</p></div><details class="shrink-0"><summary class="grid size-9 cursor-pointer list-none place-items-center rounded-lg text-subtle hover:bg-canvas [&::-webkit-details-marker]:hidden" aria-label="Jadwalkan ulang {{ $task->title }}"><i class="fa-solid fa-ellipsis" aria-hidden="true"></i></summary><form method="POST" action="{{ route('my-day.tasks.defer', $task) }}" class="absolute right-4 z-10 mt-1 grid w-64 gap-2 rounded-xl border border-hairline bg-surface p-3 shadow-lg">@csrf<x-ui.field label="Jadwalkan ulang ke" name="due_date" type="date" :value="$date->copy()->addDay()->format('Y-m-d')" required /><x-ui.button variant="secondary" class="w-full">Simpan tanggal</x-ui.button></form></details></div></li>
                @empty
                    <li class="py-4 text-sm text-subtle">Semua tugas hari ini sudah memiliki waktu atau sudah masuk agenda.</li>
                @endforelse
            </ul>
            <a href="{{ route('tasks.index') }}" class="mt-2 inline-flex min-h-10 items-center text-sm font-semibold text-accent">Lihat semua tugas <span class="ml-1" aria-hidden="true">→</span></a>
        </x-ui.panel>

        <x-ui.panel>
            <div class="flex items-center justify-between gap-3"><div><h2 class="font-semibold">Rutinitas</h2><p class="mt-1 text-xs text-subtle">{{ $routines->where('checkIns.0.status', 'completed')->count() }} dari {{ $routines->count() }} selesai hari ini</p></div><a href="{{ route('routines.index') }}" class="text-xs font-semibold text-accent">Kelola</a></div>
            <ul class="mt-3 space-y-2">
                @forelse ($routines as $routine)
                    @php($checkIn = $routine->checkIns->first())
                    <li class="flex items-center justify-between gap-2 rounded-xl bg-surface-muted p-3"><div class="min-w-0"><p class="truncate text-sm font-medium">{{ $routine->title }}</p><p class="mt-1 text-xs text-subtle">{{ $routine->preferred_time ? substr($routine->preferred_time, 0, 5).' · ' : '' }}{{ $routine->estimated_minutes }} menit</p></div>
                        @if ($checkIn)<span class="rounded-full px-2 py-1 text-[10px] font-semibold {{ $checkIn->status === 'completed' ? 'bg-emerald-50 dark:bg-success-soft text-emerald-700 dark:text-success' : 'bg-sunken text-subtle' }}">{{ $checkIn->status === 'completed' ? 'Selesai' : 'Dilewati' }}</span>@else<form method="POST" action="{{ route('my-day.routines.check-in', $routine) }}" data-async-form data-async-action="routine-checkin">@csrf<input type="hidden" name="status" value="completed"><input type="hidden" name="activity_level" value="normal"><button class="min-h-9 rounded-lg bg-surface px-3 text-xs font-semibold text-accent shadow-sm">Catat</button></form>@endif
                    </li>
                @empty<li class="py-3 text-sm text-subtle">Tidak ada rutinitas terjadwal hari ini.</li>@endforelse
            </ul>
        </x-ui.panel>

        <x-ui.panel><h2 class="font-semibold">Catatan hari ini</h2><p class="mt-1 text-xs text-subtle">Simpan refleksi singkat untuk review mingguan.</p><details class="mt-3"><summary class="flex min-h-10 cursor-pointer items-center rounded-lg px-2 text-sm font-semibold text-accent hover:bg-brand-soft">{{ $reflection?->reflection ? 'Edit refleksi' : 'Tulis refleksi' }}</summary><form method="POST" action="{{ route('my-day.reflection') }}" class="mt-3 space-y-3">@csrf<input type="hidden" name="reflection_date" value="{{ $localDate }}"><x-ui.textarea label="Apa yang berjalan baik? Apa yang dibawa ke besok?" name="reflection" rows="4" :value="$reflection?->reflection" /><x-ui.button variant="secondary" class="w-full">Simpan refleksi</x-ui.button></form></details></x-ui.panel>

        <x-ui.panel aria-labelledby="upcoming-work">
            <div class="flex items-center justify-between gap-3"><h2 id="upcoming-work" class="font-semibold">Tugas mendatang</h2><a href="{{ route('tasks.index', ['status' => 'open']) }}" class="text-xs font-semibold text-accent">Lihat semua</a></div>
            <div class="mt-3 divide-y divide-zinc-100">
                @forelse($upcomingTasks as $task)
                    <a href="{{ $task->project ? route('tasks.show', [$task->project, $task]) : route('personal-tasks.show', $task) }}" class="flex min-h-12 items-center justify-between gap-3 py-3"><span class="min-w-0"><span class="block truncate text-sm font-medium">{{ $task->title }}</span><span class="mt-1 block truncate text-xs text-subtle">{{ $task->project?->name ?? 'Pribadi' }}</span></span><span class="shrink-0 text-xs text-subtle">{{ $task->due_date?->locale('id')->translatedFormat('D, d M') }}</span></a>
                @empty
                    <p class="py-3 text-sm text-subtle">Tidak ada tenggat dalam tujuh hari ke depan.</p>
                @endforelse
            </div>
        </x-ui.panel>

        <x-ui.panel aria-labelledby="projects-to-resume">
            <div class="flex items-center justify-between gap-3"><h2 id="projects-to-resume" class="font-semibold">Lanjutkan proyek</h2><a href="{{ route('projects.index') }}" class="text-xs font-semibold text-accent">Semua</a></div>
            <div class="mt-3 divide-y divide-zinc-100">
                @forelse($projects as $project)
                    <a href="{{ route('projects.show', $project) }}" class="flex min-h-11 items-center justify-between gap-3 py-2.5"><span class="min-w-0 truncate text-sm font-medium">{{ $project->name }}</span><span class="shrink-0 truncate text-xs text-subtle">{{ $project->workspace?->name }}</span></a>
                @empty
                    <p class="py-3 text-sm text-subtle">Belum ada proyek aktif.</p>
                @endforelse
            </div>
            @if($activities->isNotEmpty())
                <h3 class="mt-4 text-xs font-semibold uppercase tracking-wide text-subtle">Aktivitas terbaru</h3>
                <ul class="mt-2 space-y-2">
                    @foreach($activities as $activity)
                        <li class="text-sm"><p class="font-medium">{{ $activity->title }}</p><p class="mt-0.5 text-xs text-subtle">{{ $activity->project?->name }} · {{ $activity->occurred_at?->diffForHumans() }}</p></li>
                    @endforeach
                </ul>
            @endif
        </x-ui.panel>
    </aside>
</div>
@endsection
