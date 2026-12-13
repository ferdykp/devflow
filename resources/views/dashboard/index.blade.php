@extends('layouts.app')
@section('title', 'Hari ini')
@section('page-heading', 'Hari ini')
@section('content')
    @php
        $isToday = $localDate === now($timezone)->toDateString();
        $hour = now($timezone)->hour;
        $greeting = match (true) {
            $hour < 11 => 'Selamat pagi',
            $hour < 15 => 'Selamat siang',
            $hour < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };
        $firstName = \Illuminate\Support\Str::of($user->name)->before(' ')->toString();
        $priorityIds = $priorityTasks->pluck('id');
        $unscheduledList = $unscheduledTasks->reject(fn($task) => $priorityIds->contains($task->id));
        $upcomingList = $upcomingTasks->reject(
            fn($task) => $priorityIds->contains($task->id) || $unscheduledList->contains('id', $task->id),
        );
        $taskUrl = fn($task) => $task->project
            ? route('tasks.show', [$task->project, $task])
            : route('personal-tasks.show', $task);
        $formatMinutes = fn(int $minutes) => $minutes >= 60
            ? intdiv($minutes, 60) . 'j' . ($minutes % 60 ? ' ' . $minutes % 60 . 'm' : '')
            : $minutes . 'm';
    @endphp

    <header class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div class="min-w-0">
            <p class="text-[13px] font-medium text-subtle">{{ $date->locale('id')->translatedFormat('l, d F Y') }}</p>
            <h1 class="df-page-title mt-1">
                {{ $isToday ? $greeting . ', ' . $firstName . '.' : 'Rencana ' . $date->locale('id')->translatedFormat('l') }}
            </h1>
            <p class="mt-2 text-[15px] text-subtle">
                <span class="font-medium text-ink"><span data-my-day-completed-count>{{ $completedToday }}</span>
                    selesai</span>
                · <span data-my-day-remaining-count>{{ $tasks->count() }}</span> tersisa
                · <a href="{{ route('calendar.index', ['date' => $localDate, 'view' => 'day']) }}"
                    class="hover:text-ink hover:underline">{{ $events->count() }} agenda</a>
                · <a href="{{ route('tasks.index') }}" class="hover:text-ink hover:underline">{{ $openTasks }} tugas
                    terbuka</a>
            </p>
        </div>
        <nav aria-label="Pilih tanggal" class="flex items-center gap-1.5">
            <a aria-label="Hari sebelumnya"
                href="{{ route('dashboard', ['date' => $date->copy()->subDay()->toDateString()]) }}"
                class="grid size-10 place-items-center rounded-lg border border-hairline bg-surface text-subtle hover:text-ink"><i
                    class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i></a>
            @unless ($isToday)
                <a href="{{ route('dashboard') }}"
                    class="inline-flex min-h-10 items-center rounded-lg border border-hairline bg-surface px-3 text-sm font-medium text-ink">Hari
                    ini</a>
            @endunless
            <a aria-label="Hari selanjutnya"
                href="{{ route('dashboard', ['date' => $date->copy()->addDay()->toDateString()]) }}"
                class="grid size-10 place-items-center rounded-lg border border-hairline bg-surface text-subtle hover:text-ink"><i
                    class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i></a>
        </nav>
    </header>

    <div class="grid items-start gap-x-10 gap-y-8 lg:grid-cols-[minmax(0,1.55fr)_minmax(300px,1fr)]">
        <div class="min-w-0 space-y-9">
            <section aria-labelledby="today-priorities">
                <div class="mb-3 flex items-baseline justify-between gap-3">
                    <h2 id="today-priorities" class="text-[13px] font-medium text-subtle">Prioritas hari ini · <span
                            data-my-day-priority-count>{{ $priorityTasks->count() }}</span>/3</h2>
                    @if ($isToday)
                        <a href="#fokus-hari-ini" class="text-[13px] text-subtle hover:text-ink">Atur prioritas</a>
                    @endif
                </div>
                @if ($priorityTasks->isNotEmpty())
                    <ol class="df-panel divide-y divide-hairline overflow-hidden border"
                        @if ($isToday) data-focus-sortable data-focus-reorder-url="{{ route('focus.reorder') }}" @endif>
                        @foreach ($priorityTasks as $task)
                            <li data-priority-task data-my-day-row
                                @if ($isToday) draggable="true" data-focus-task="{{ $task->id }}" @endif
                                class="group flex items-center gap-3 px-4 py-3.5 transition hover:bg-hover [&.is-dragging]:opacity-50 sm:gap-4 sm:px-5">
                                <form class="df-card-action shrink-0" method="POST"
                                    action="{{ route('my-day.tasks.complete', $task) }}"
                                    data-my-day-task-id="{{ $task->id }}" data-async-form
                                    data-async-action="my-day-complete">@csrf
                                    <button
                                        class="grid size-11 place-items-center rounded-full text-transparent hover:text-success"
                                        aria-label="Tandai selesai: {{ $task->title }}"><span
                                            class="grid size-5 place-items-center rounded-full border-[1.5px] border-current text-subtle group-hover:border-success"><i
                                                class="fa-solid fa-check text-[10px] opacity-0 group-hover:opacity-100"
                                                aria-hidden="true"></i></span></button>
                                </form>
                                <div class="min-w-0 flex-1">
                                    <a href="{{ $taskUrl($task) }}"
                                        class="line-clamp-2 block text-[15px] font-medium text-ink hover:underline sm:truncate">{{ $task->title }}</a>
                                    <p class="mt-0.5 truncate text-xs text-subtle">
                                        {{ $task->project?->name ?? 'Tugas pribadi' }}@if ($task->due_date)
                                            · tenggat {{ $task->due_date->locale('id')->translatedFormat('D, d M') }}
                                        @endif
                                    </p>
                                </div>
                                @if ($task->priority === 'high')
                                    <span
                                        class="hidden rounded-md bg-red-50 px-2 py-0.5 text-[11px] font-medium text-red-700 dark:bg-danger-soft dark:text-danger sm:inline">Tinggi</span>
                                @endif
                                <span
                                    class="hidden w-12 text-right font-mono text-xs text-subtle sm:inline">{{ $task->estimated_minutes ? $formatMinutes($task->estimated_minutes) : '—' }}</span>
                                @if ($isToday)
                                    <span
                                        class="hidden rounded-md px-1.5 py-0.5 font-mono text-[11px] text-subtle sm:inline"
                                        data-focus-rank>P{{ $loop->iteration }}</span>
                                    <div class="flex">
                                        <button type="button" data-focus-move="up"
                                            class="grid size-9 place-items-center rounded-md text-subtle hover:text-ink"
                                            aria-label="Naikkan {{ $task->title }}"><i
                                                class="fa-solid fa-chevron-up text-[10px]" aria-hidden="true"></i></button>
                                        <button type="button" data-focus-move="down"
                                            class="grid size-9 place-items-center rounded-md text-subtle hover:text-ink"
                                            aria-label="Turunkan {{ $task->title }}"><i
                                                class="fa-solid fa-chevron-down text-[10px]"
                                                aria-hidden="true"></i></button>
                                    </div>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                    <p class="mt-2 text-xs text-subtle" data-focus-order-feedback aria-live="polite"></p>
                @else
                    <div class="rounded-xl border border-dashed border-hairline px-5 py-8 text-center">
                        <p class="text-sm font-medium text-ink">Belum ada prioritas untuk hari ini. 123</p>
                        <p class="mt-1 text-sm text-subtle">Pilih maksimal tiga tugas yang paling penting.</p>
                    </div>
                @endif

                @if ($isToday)
                    <section id="fokus-hari-ini" class="mt-4 scroll-mt-28" aria-labelledby="focus-heading">
                        <details class="group rounded-xl border border-hairline bg-surface"
                            @if ($priorityTasks->isEmpty()) open @endif>
                            <summary
                                class="flex min-h-12 cursor-pointer list-none items-center justify-between gap-3 px-4 text-sm [&::-webkit-details-marker]:hidden sm:px-5">
                                <span class="flex items-center gap-2"><i
                                        class="fa-solid fa-plus text-xs text-subtle transition group-open:rotate-45"
                                        aria-hidden="true"></i><span id="focus-heading" class="font-medium text-ink">Fokus
                                        hari ini</span><span class="text-subtle">· pilih tugas fokus</span></span>
                                <span class="text-xs text-subtle">{{ count($focusSelectedIds) }}/3 dipilih</span>
                            </summary>
                            <div class="divide-y divide-hairline border-t border-hairline">
                                @forelse($focusCandidates as $task)
                                    <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-5">
                                        <div class="min-w-0 flex-1">
                                            @if ($task->project)
                                                <a href="{{ route('tasks.show', [$task->project, $task]) }}"
                                                    class="break-words text-sm font-medium text-ink hover:underline">{{ $task->title }}</a>
                                            @else
                                                <h3 class="break-words text-sm font-medium text-ink">{{ $task->title }}
                                                </h3>
                                            @endif
                                            <p class="mt-0.5 text-xs text-subtle">{{ $task->project?->name ?? 'Pribadi' }}
                                                · Prioritas {{ \App\Support\UiLabel::priority($task->priority) }}</p>
                                        </div>
                                        <form action="{{ route('focus.toggle', $task) }}" method="POST">@csrf<x-ui.button
                                                variant="secondary">{{ in_array($task->id, $focusSelectedIds) ? 'Lepas fokus' : 'Fokus hari ini' }}</x-ui.button>
                                        </form>
                                    </div>
                                @empty
                                    <p class="px-5 py-8 text-center text-sm text-subtle">Belum ada tugas. Tambahkan lewat
                                        tombol Buat baru atau dari halaman proyek.</p>
                                @endforelse
                            </div>
                        </details>
                    </section>
                @endif
            </section>

            @if ($unscheduledList->isNotEmpty())
                <section aria-labelledby="unscheduled-heading">
                    <div class="mb-1 flex items-baseline justify-between gap-3">
                        <h2 id="unscheduled-heading" class="text-[13px] font-medium text-subtle">Belum dijadwalkan ·
                            {{ $unscheduledList->count() }}</h2>
                    </div>
                    <ul class="divide-y divide-hairline">
                        @foreach ($unscheduledList as $task)
                            <li class="relative flex min-h-12 items-center gap-3 py-2">
                                <span class="size-4 shrink-0 rounded-full border-[1.5px] border-hairline"
                                    aria-hidden="true"></span>
                                <a href="{{ $taskUrl($task) }}"
                                    class="min-w-0 flex-1 truncate text-sm text-ink hover:underline">{{ $task->title }}</a>
                                <span
                                    class="hidden shrink-0 text-xs text-subtle sm:inline">{{ $task->project?->name ?? 'Pribadi' }}
                                    · {{ $task->due_date?->format('d/m') ?? 'Tanpa tenggat' }}</span>
                                <details class="shrink-0">
                                    <summary
                                        class="grid size-9 cursor-pointer list-none place-items-center rounded-lg text-subtle hover:bg-hover [&::-webkit-details-marker]:hidden"
                                        aria-label="Jadwalkan ulang {{ $task->title }}"><i class="fa-solid fa-ellipsis"
                                            aria-hidden="true"></i></summary>
                                    <form method="POST" action="{{ route('my-day.tasks.defer', $task) }}"
                                        class="absolute right-0 z-10 mt-1 grid w-64 gap-2 rounded-xl border border-hairline bg-surface p-3 shadow-lg">
                                        @csrf<x-ui.field label="Jadwalkan ulang ke" name="due_date" type="date"
                                            :value="$date->copy()->addDay()->format('Y-m-d')" required /><x-ui.button variant="secondary"
                                            class="w-full">Simpan tanggal</x-ui.button></form>
                                </details>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            <section aria-labelledby="upcoming-work">
                <div class="mb-1 flex items-baseline justify-between gap-3">
                    <h2 id="upcoming-work" class="text-[13px] font-medium text-subtle">Berikutnya</h2>
                    <a href="{{ route('tasks.index', ['status' => 'open']) }}"
                        class="text-[13px] text-subtle hover:text-ink">Semua tugas <span aria-hidden="true">→</span></a>
                </div>
                <ul class="divide-y divide-hairline">
                    @forelse($upcomingList as $task)
                        <li><a href="{{ $taskUrl($task) }}"
                                class="flex min-h-12 items-center gap-3 py-2 hover:text-ink"><span
                                    class="size-4 shrink-0 rounded-full border-[1.5px] border-hairline"
                                    aria-hidden="true"></span><span
                                    class="min-w-0 flex-1 truncate text-sm text-ink">{{ $task->title }}</span><span
                                    class="shrink-0 truncate text-xs text-subtle"><span
                                        class="hidden sm:inline">{{ $task->project?->name ?? 'Pribadi' }} ·
                                    </span>{{ $task->due_date?->locale('id')->translatedFormat('D, d M') }}</span></a></li>
                    @empty
                        <li class="py-4 text-sm text-subtle">Tidak ada tenggat dalam tujuh hari ke depan.</li>
                    @endforelse
                </ul>
            </section>
        </div>

        <aside class="min-w-0 space-y-8 lg:sticky lg:top-24">
            <section aria-labelledby="today-agenda">
                <div class="mb-3 flex items-baseline justify-between gap-3">
                    <h2 id="today-agenda" class="text-[13px] font-medium text-subtle">Jadwal</h2>
                    <a href="{{ route('calendar.index', ['date' => $localDate, 'view' => 'day']) }}"
                        class="text-[13px] text-subtle hover:text-ink">Buka kalender</a>
                </div>
                <div class="mb-4" title="{{ $plannedLoadPercent }}% kapasitas terisi">
                    <div class="mb-1.5 flex justify-between font-mono text-xs text-subtle">
                        <span>{{ $formatMinutes($plannedMinutes) }}
                            terencana</span><span>{{ $formatMinutes($availableMinutes) }} tersedia</span>
                    </div>
                    <div class="h-1 overflow-hidden rounded-full bg-sunken">
                        <div class="h-full rounded-full {{ $plannedLoadPercent > 90 ? 'bg-amber-500' : 'bg-brand' }}"
                            style="width: {{ $plannedLoadPercent }}%"></div>
                    </div>
                </div>
                <ol class="space-y-1.5">
                    @forelse ($agendaItems as $agendaItem)
                        @php($item = $agendaItem['model'])
                        @php($isTask = $agendaItem['kind'] === 'task')
                        @php($tone = $isTask ? 'bg-emerald-50 text-emerald-800 dark:bg-success-soft dark:text-success' : ($item->is_flexible ? 'bg-amber-50 text-amber-800 dark:bg-warning-soft dark:text-warning' : 'bg-brand-soft text-accent'))
                        <li>
                            <article class="grid grid-cols-[44px_minmax(0,1fr)] gap-3">
                                <time
                                    class="pt-2.5 font-mono text-xs tabular-nums text-subtle">{{ $agendaItem['starts_at']->format('H:i') }}</time>
                                <div
                                    class="relative flex items-start justify-between gap-2 rounded-lg px-3 py-2.5 {{ $tone }}">
                                    <div class="min-w-0">
                                        <h3 class="break-words text-sm font-medium">
                                            @if ($isTask)
                                                <a href="{{ $taskUrl($item) }}"
                                                    class="df-stretched-link">{{ $item->title }}</a>@else{{ $item->title }}
                                            @endif
                                        </h3>
                                        <p class="mt-0.5 text-xs opacity-80">
                                            {{ $agendaItem['starts_at']->format('H:i') }}–{{ $agendaItem['ends_at']->format('H:i') }}
                                            ·
                                            {{ $isTask ? $item->project?->name ?? 'Tugas pribadi' : ($item->is_flexible ? 'Fleksibel' : 'Agenda') }}
                                        </p>
                                    </div>
                                    @if ($isTask)
                                        <form class="df-card-action" method="POST"
                                            action="{{ route('my-day.tasks.complete', $item) }}"
                                            data-my-day-task-id="{{ $item->id }}" data-async-form
                                            data-async-action="my-day-complete">@csrf<button
                                                class="grid size-9 place-items-center rounded-md hover:bg-surface/60"
                                                aria-label="Tandai selesai: {{ $item->title }}"><i
                                                    class="fa-solid fa-check text-xs" aria-hidden="true"></i></button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('calendar.events.complete', $item) }}"
                                            data-async-form data-async-action="calendar-complete">@csrf<input
                                                type="hidden" name="original_start"
                                                value="{{ $item->starts_at->utc()->format('Y-m-d H:i:s') }}"><button
                                                class="grid size-9 place-items-center rounded-md hover:bg-surface/60"
                                                aria-label="Tandai selesai: {{ $item->title }}"><i
                                                    class="fa-solid fa-check text-xs" aria-hidden="true"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </article>
                        </li>
                    @empty
                        <li
                            class="rounded-lg border border-dashed border-hairline px-4 py-6 text-center text-sm text-subtle">
                            Belum ada yang dijadwalkan. <a
                                href="{{ route('calendar.index', ['date' => $localDate, 'view' => 'day']) }}"
                                class="font-medium text-ink hover:underline">Buka kalender</a></li>
                    @endforelse
                </ol>
            </section>

            <section aria-labelledby="routines-heading">
                <div class="mb-2 flex items-baseline justify-between gap-3">
                    <h2 id="routines-heading" class="text-[13px] font-medium text-subtle">Rutinitas ·
                        {{ $routines->where('checkIns.0.status', 'completed')->count() }}/{{ $routines->count() }}</h2>
                    <a href="{{ route('routines.index') }}" class="text-[13px] text-subtle hover:text-ink">Kelola</a>
                </div>
                <ul class="divide-y divide-hairline">
                    @forelse ($routines as $routine)
                        @php($checkIn = $routine->checkIns->first())
                        <li class="flex min-h-12 items-center justify-between gap-2 py-1.5">
                            <div class="min-w-0">
                                <p
                                    class="truncate text-sm {{ $checkIn?->status === 'completed' ? 'text-subtle line-through' : 'text-ink' }}">
                                    {{ $routine->title }}</p>
                                <p class="text-xs text-subtle">
                                    {{ $routine->preferred_time ? substr($routine->preferred_time, 0, 5) . ' · ' : '' }}{{ $routine->estimated_minutes }}
                                    menit</p>
                            </div>
                            @if ($checkIn)
                                <span
                                    class="text-xs font-medium {{ $checkIn->status === 'completed' ? 'text-success' : 'text-subtle' }}">{{ $checkIn->status === 'completed' ? 'Selesai' : 'Dilewati' }}</span>
                            @else
                                <form method="POST" action="{{ route('my-day.routines.check-in', $routine) }}"
                                    data-async-form data-async-action="routine-checkin">@csrf<input type="hidden"
                                        name="status" value="completed"><input type="hidden" name="activity_level"
                                        value="normal"><button
                                        class="min-h-9 rounded-lg border border-hairline bg-surface px-3 text-xs font-medium text-ink">Catat</button>
                                </form>
                            @endif
                        </li>
                    @empty
                        <li class="py-3 text-sm text-subtle">Tidak ada rutinitas terjadwal hari ini.</li>
                    @endforelse
                </ul>
            </section>

            <section aria-labelledby="reflection-heading" class="rounded-xl border border-hairline bg-surface p-4">
                <h2 id="reflection-heading" class="text-[13px] font-medium text-subtle">Catatan hari ini</h2>
                <form method="POST" action="{{ route('my-day.reflection') }}" class="mt-2 space-y-3">@csrf
                    <input type="hidden" name="reflection_date" value="{{ $localDate }}">
                    <label for="reflection" class="sr-only">Apa yang berjalan baik? Apa yang dibawa ke besok?</label>
                    <textarea id="reflection" name="reflection" rows="3"
                        placeholder="Apa yang berjalan baik? Apa yang dibawa ke besok?"
                        class="block w-full resize-none rounded-lg border border-hairline bg-surface px-3 py-2 text-sm">{{ old('reflection', $reflection?->reflection) }}</textarea>
                    <x-ui.button variant="secondary" class="w-full">Simpan refleksi</x-ui.button>
                </form>
            </section>

            <section aria-labelledby="projects-to-resume">
                <div class="mb-1 flex items-baseline justify-between gap-3">
                    <h2 id="projects-to-resume" class="text-[13px] font-medium text-subtle">Lanjutkan proyek</h2>
                    <a href="{{ route('projects.index') }}" class="text-[13px] text-subtle hover:text-ink">Semua</a>
                </div>
                <ul class="divide-y divide-hairline">
                    @forelse($projects as $project)
                        <li><a href="{{ route('projects.show', $project) }}"
                                class="flex min-h-11 items-center justify-between gap-3 py-2"><span
                                    class="flex min-w-0 items-center gap-2.5"><span
                                        class="size-2 shrink-0 rounded-[3px] bg-brand" aria-hidden="true"></span><span
                                        class="truncate text-sm text-ink">{{ $project->name }}</span></span><span
                                    class="shrink-0 truncate text-xs text-subtle">{{ $project->workspace?->name }}</span></a>
                        </li>
                    @empty
                        <li class="py-3 text-sm text-subtle">Belum ada proyek aktif.</li>
                    @endforelse
                </ul>
                @if ($activities->isNotEmpty())
                    <details class="mt-3">
                        <summary
                            class="cursor-pointer list-none text-xs font-medium text-subtle hover:text-ink [&::-webkit-details-marker]:hidden">
                            Aktivitas terbaru ({{ $activities->count() }})</summary>
                        <ul class="mt-2 space-y-2">
                            @foreach ($activities as $activity)
                                <li class="text-sm">
                                    <p class="text-ink">{{ $activity->title }}</p>
                                    <p class="mt-0.5 text-xs text-subtle">{{ $activity->project?->name }} ·
                                        {{ $activity->occurred_at?->diffForHumans() }}</p>
                                </li>
                            @endforeach
                        </ul>
                    </details>
                @endif
            </section>
        </aside>
    </div>
@endsection
