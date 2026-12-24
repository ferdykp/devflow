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

    <header class="mb-7 flex flex-wrap items-end justify-between gap-5">
        <div class="min-w-0">
            <p class="inline-flex items-center gap-2 text-[13px] font-medium text-subtle"><span class="size-1.5 rounded-full bg-brand shadow-[0_0_10px_var(--df-action)]" aria-hidden="true"></span>{{ $date->locale('id')->translatedFormat('l, d F Y') }}</p>
            <h1 class="df-page-title mt-2">
                {{ $isToday ? $greeting . ', ' . $firstName . '.' : 'Rencana ' . $date->locale('id')->translatedFormat('l') }}
            </h1>
            <p class="mt-2 text-[15px] text-subtle">Pilih tiga hal terpenting, jadwalkan, lalu tutup hari dengan tenang.</p>
        </div>
        <nav aria-label="Pilih tanggal" class="flex items-center gap-1 rounded-xl border border-hairline bg-surface p-1 shadow-[inset_0_1px_0_var(--df-highlight-edge)]">
            <a aria-label="Hari sebelumnya"
                href="{{ route('dashboard', ['date' => $date->copy()->subDay()->toDateString()]) }}"
                class="grid size-9 place-items-center rounded-lg text-subtle hover:bg-hover hover:text-ink"><i
                    class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i></a>
            @if ($isToday)
                <span class="px-2 text-[13px] font-medium text-ink">Hari ini</span>
            @else
                <a href="{{ route('dashboard') }}"
                    class="inline-flex min-h-9 items-center rounded-lg px-3 text-[13px] font-medium text-ink hover:bg-hover">Hari
                    ini</a>
            @endif
            <a aria-label="Hari selanjutnya"
                href="{{ route('dashboard', ['date' => $date->copy()->addDay()->toDateString()]) }}"
                class="grid size-9 place-items-center rounded-lg text-subtle hover:bg-hover hover:text-ink"><i
                    class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i></a>
        </nav>
    </header>

    <div class="mb-8 grid grid-cols-2 gap-3 lg:grid-cols-4" role="group" aria-label="Ringkasan hari ini">
        <div class="df-panel border p-4">
            <p class="flex items-center gap-2 text-[13px] text-subtle"><i class="fa-solid fa-circle-check text-success" aria-hidden="true"></i>Selesai</p>
            <p class="mt-2 font-display text-[28px] font-semibold leading-none tracking-[-.04em] text-ink tabular-nums"><span data-my-day-completed-count>{{ $completedToday }}</span><span class="ml-1.5 text-sm font-normal tracking-normal text-subtle">tugas</span></p>
        </div>
        <div class="df-panel border p-4">
            <p class="flex items-center gap-2 text-[13px] text-subtle"><i class="fa-solid fa-hourglass-half text-warning" aria-hidden="true"></i>Tersisa</p>
            <p class="mt-2 font-display text-[28px] font-semibold leading-none tracking-[-.04em] text-ink tabular-nums"><span data-my-day-remaining-count>{{ $tasks->count() }}</span><span class="ml-1.5 text-sm font-normal tracking-normal text-subtle">hari ini</span></p>
        </div>
        <a href="{{ route('calendar.index', ['date' => $localDate, 'view' => 'day']) }}" class="df-panel df-clickable-card block border p-4">
            <p class="flex items-center gap-2 text-[13px] text-subtle"><i class="fa-solid fa-calendar-day text-accent" aria-hidden="true"></i>Agenda</p>
            <p class="mt-2 font-display text-[28px] font-semibold leading-none tracking-[-.04em] text-ink tabular-nums">{{ $events->count() }}<span class="ml-1.5 text-sm font-normal tracking-normal text-subtle">agenda</span></p>
        </a>
        <a href="{{ route('tasks.index') }}" class="df-panel df-clickable-card block border p-4">
            <p class="flex items-center gap-2 text-[13px] text-subtle"><i class="fa-solid fa-layer-group text-highlight" aria-hidden="true"></i>Terbuka</p>
            <p class="mt-2 font-display text-[28px] font-semibold leading-none tracking-[-.04em] text-ink tabular-nums">{{ $openTasks }}<span class="ml-1.5 text-sm font-normal tracking-normal text-subtle">tugas terbuka</span></p>
        </a>
    </div>

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1.6fr)_minmax(320px,1fr)]">
        <div class="min-w-0 space-y-6">
            <section aria-labelledby="today-priorities" class="df-panel overflow-hidden border">
                <x-ui.card-header id="today-priorities" title="Prioritas hari ini" icon="fa-bullseye"
                    :meta="new \Illuminate\Support\HtmlString('<span data-my-day-priority-count>' . $priorityTasks->count() . '</span>/3')" />
                @if ($priorityTasks->isNotEmpty())
                    <ol class="divide-y divide-hairline border-t border-hairline"
                        @if ($isToday) data-focus-sortable data-focus-reorder-url="{{ route('focus.reorder') }}" @endif>
                        @foreach ($priorityTasks as $task)
                            <li data-priority-task data-my-day-row
                                @if ($isToday) draggable="true" data-focus-task="{{ $task->id }}" @endif
                                class="group flex items-center gap-3 px-3 py-3 transition hover:bg-hover [&.is-dragging]:opacity-50 sm:gap-4 sm:px-4">
                                <form class="df-card-action shrink-0" method="POST"
                                    action="{{ route('my-day.tasks.complete', $task) }}"
                                    data-my-day-task-id="{{ $task->id }}" data-async-form
                                    data-async-action="my-day-complete">@csrf
                                    <button
                                        class="grid size-11 place-items-center rounded-full text-transparent hover:text-success"
                                        aria-label="Tandai selesai: {{ $task->title }}"><span
                                            class="grid size-[22px] place-items-center rounded-full border-[1.5px] border-current text-subtle group-hover:border-success"><i
                                                class="fa-solid fa-check text-[10px] opacity-0 group-hover:opacity-100"
                                                aria-hidden="true"></i></span></button>
                                </form>
                                <div class="min-w-0 flex-1">
                                    <a href="{{ $taskUrl($task) }}"
                                        class="line-clamp-2 block text-[15px] font-medium text-ink hover:underline sm:truncate">{{ $task->title }}</a>
                                    <p class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-subtle">
                                        <span class="inline-flex min-w-0 max-w-[16rem] items-center gap-1.5"><i class="fa-solid {{ $task->project ? 'fa-layer-group' : 'fa-user' }} shrink-0 text-[10px]" aria-hidden="true"></i><span class="truncate">{{ $task->project?->name ?? 'Tugas pribadi' }}</span></span>
                                        @if ($task->due_date)
                                            <span class="inline-flex items-center gap-1.5"><i class="fa-regular fa-calendar text-[10px]" aria-hidden="true"></i>tenggat {{ $task->due_date->locale('id')->translatedFormat('D, d M') }}</span>
                                        @endif
                                    </p>
                                </div>
                                @if ($task->priority === 'high')
                                    <span
                                        class="hidden rounded-md bg-red-50 px-2 py-0.5 text-[11px] font-medium text-red-700 dark:bg-danger-soft dark:text-danger sm:inline">Tinggi</span>
                                @endif
                                @if ($task->estimated_minutes)
                                    <span class="hidden rounded-md bg-surface-muted px-2 py-0.5 font-mono text-[11px] text-subtle sm:inline">{{ $formatMinutes($task->estimated_minutes) }}</span>
                                @endif
                                @if ($isToday)
                                    <span
                                        class="hidden rounded-md border border-brand-edge bg-brand-soft px-1.5 py-0.5 font-mono text-[11px] font-medium text-accent sm:inline"
                                        data-focus-rank>P{{ $loop->iteration }}</span>
                                    <div class="flex transition [@media(hover:hover)]:opacity-0 [@media(hover:hover)]:group-hover:opacity-100 [@media(hover:hover)]:focus-within:opacity-100">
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
                    <p class="px-5 text-xs text-subtle empty:hidden" data-focus-order-feedback aria-live="polite"></p>
                @else
                    <div class="border-t border-hairline px-5 py-10 text-center">
                        <span class="mx-auto grid size-12 place-items-center rounded-2xl border border-hairline bg-sunken text-subtle" aria-hidden="true"><i class="fa-solid fa-bullseye"></i></span>
                        <p class="mt-4 text-sm font-medium text-ink">Belum ada prioritas untuk hari ini.</p>
                        <p class="mt-1 text-sm text-subtle">Pilih maksimal tiga tugas yang paling penting dari daftar di bawah.</p>
                    </div>
                @endif

                @if ($isToday)
                    <div id="fokus-hari-ini" class="scroll-mt-28 border-t border-hairline bg-sunken/60" aria-labelledby="focus-heading">
                        <details class="group" @if ($priorityTasks->isEmpty()) open @endif>
                            <summary
                                class="flex min-h-12 cursor-pointer list-none items-center justify-between gap-3 px-5 text-sm [&::-webkit-details-marker]:hidden">
                                <span class="flex items-center gap-2.5"><i
                                        class="fa-solid fa-plus text-xs text-subtle transition group-open:rotate-45"
                                        aria-hidden="true"></i><span id="focus-heading" class="font-medium text-ink">Pilih prioritas</span><span class="hidden text-subtle sm:inline">dari tugas terbuka</span></span>
                                <span class="rounded-full border border-hairline px-2 py-0.5 font-mono text-[11px] text-subtle">{{ count($focusSelectedIds) }}/3 dipilih</span>
                            </summary>
                            <div class="divide-y divide-hairline border-t border-hairline">
                                @forelse($focusCandidates as $task)
                                    @php($isSelected = in_array($task->id, $focusSelectedIds))
                                    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-2.5">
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
                                                :variant="$isSelected ? 'ghost' : 'secondary'" class="min-h-9 text-[13px]"><i class="fa-solid {{ $isSelected ? 'fa-xmark' : 'fa-bullseye' }}" aria-hidden="true"></i>{{ $isSelected ? 'Lepas prioritas' : 'Jadikan prioritas' }}</x-ui.button>
                                        </form>
                                    </div>
                                @empty
                                    <p class="px-5 py-8 text-center text-sm text-subtle">Belum ada tugas. Tambahkan lewat
                                        tombol Buat baru atau dari halaman proyek.</p>
                                @endforelse
                            </div>
                        </details>
                    </div>
                @endif
            </section>

            @if ($unscheduledList->isNotEmpty())
                <section aria-labelledby="unscheduled-heading" class="df-panel border">
                    <x-ui.card-header id="unscheduled-heading" title="Belum dijadwalkan" icon="fa-inbox" tone="warning" :meta="$unscheduledList->count()" />
                    <ul class="divide-y divide-hairline border-t border-hairline">
                        @foreach ($unscheduledList as $task)
                            <li class="relative flex min-h-12 items-center gap-3 px-5 py-1.5 hover:bg-hover">
                                <span class="size-4 shrink-0 rounded-full border-[1.5px] border-hairline"
                                    aria-hidden="true"></span>
                                <a href="{{ $taskUrl($task) }}"
                                    class="min-w-0 flex-1 truncate text-sm text-ink hover:underline">{{ $task->title }}</a>
                                <span class="hidden min-w-0 max-w-[40%] shrink truncate text-xs text-subtle sm:inline">{{ $task->project?->name ?? 'Pribadi' }}</span><span class="hidden shrink-0 font-mono text-xs text-subtle sm:inline">{{ $task->due_date?->format('d/m') ?? 'Tanpa tenggat' }}</span>
                                <details class="shrink-0">
                                    <summary
                                        class="grid size-9 cursor-pointer list-none place-items-center rounded-lg text-subtle hover:bg-hover [&::-webkit-details-marker]:hidden"
                                        aria-label="Jadwalkan ulang {{ $task->title }}"><i class="fa-solid fa-ellipsis"
                                            aria-hidden="true"></i></summary>
                                    <form method="POST" action="{{ route('my-day.tasks.defer', $task) }}"
                                        class="absolute right-3 z-10 mt-1 grid w-64 gap-2 rounded-xl border border-hairline bg-surface p-3 shadow-xl">
                                        @csrf<x-ui.field label="Jadwalkan ulang ke" name="due_date" type="date"
                                            :value="$date->copy()->addDay()->format('Y-m-d')" required /><x-ui.button variant="secondary"
                                            class="w-full">Simpan tanggal</x-ui.button></form>
                                </details>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            <section aria-labelledby="upcoming-work" class="df-panel border">
                <x-ui.card-header id="upcoming-work" title="Berikutnya" icon="fa-forward" tone="neutral">
                    <a href="{{ route('tasks.index', ['status' => 'open']) }}"
                        class="rounded-lg px-2 py-1 text-subtle hover:bg-hover hover:text-ink">Semua tugas <span aria-hidden="true">→</span></a>
                </x-ui.card-header>
                <ul class="divide-y divide-hairline border-t border-hairline">
                    @forelse($upcomingList as $task)
                        <li><a href="{{ $taskUrl($task) }}"
                                class="flex min-h-12 items-center gap-3 px-5 py-2 hover:bg-hover"><span
                                    class="size-4 shrink-0 rounded-full border-[1.5px] border-hairline"
                                    aria-hidden="true"></span><span
                                    class="min-w-0 flex-1 truncate text-sm text-ink">{{ $task->title }}</span><span class="hidden min-w-0 max-w-[40%] shrink truncate text-xs text-subtle sm:inline">{{ $task->project?->name ?? 'Pribadi' }}</span><span
                                    class="shrink-0 text-xs text-subtle"><span class="font-mono">{{ $task->due_date?->locale('id')->translatedFormat('D, d M') }}</span></span></a></li>
                    @empty
                        <li class="px-5 py-6 text-sm text-subtle">Tidak ada tenggat dalam tujuh hari ke depan.</li>
                    @endforelse
                </ul>
            </section>
        </div>

        <aside class="min-w-0 space-y-6 lg:sticky lg:top-24">
            <section aria-labelledby="today-agenda" class="df-panel border">
                <x-ui.card-header id="today-agenda" title="Jadwal" icon="fa-clock" tone="highlight">
                    <a href="{{ route('calendar.index', ['date' => $localDate, 'view' => 'day']) }}"
                        class="rounded-lg px-2 py-1 text-subtle hover:bg-hover hover:text-ink">Kalender <span aria-hidden="true">→</span></a>
                </x-ui.card-header>
                <div class="border-t border-hairline px-5 pb-5 pt-4">
                    <div class="mb-4" title="{{ $plannedLoadPercent }}% kapasitas terisi">
                        <div class="mb-2 flex justify-between text-xs text-subtle">
                            <span><span class="font-mono text-ink">{{ $formatMinutes($plannedMinutes) }}</span>
                                terencana</span><span><span class="font-mono text-ink">{{ $formatMinutes($availableMinutes) }}</span> tersedia</span>
                        </div>
                        <div class="h-1.5 overflow-hidden rounded-full bg-sunken">
                            <div class="h-full rounded-full {{ $plannedLoadPercent > 90 ? 'bg-amber-500' : 'bg-gradient-to-r from-brand to-[var(--df-highlight)]' }}"
                                style="width: {{ $plannedLoadPercent }}%"></div>
                        </div>
                    </div>
                    <ol class="relative space-y-2 before:absolute before:inset-y-2 before:left-[50px] before:w-px before:bg-hairline">
                        @forelse ($agendaItems as $agendaItem)
                            @php($item = $agendaItem['model'])
                            @php($isTask = $agendaItem['kind'] === 'task')
                            @php($tone = $isTask ? 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-success-edge dark:bg-success-soft dark:text-success' : ($item->is_flexible ? 'border-amber-200 bg-amber-50 text-amber-800 dark:border-warning-edge dark:bg-warning-soft dark:text-warning' : 'border-brand-edge bg-brand-soft text-accent'))
                            <li>
                                <article class="grid grid-cols-[44px_minmax(0,1fr)] gap-3">
                                    <time
                                        class="pt-2.5 font-mono text-xs tabular-nums text-subtle">{{ $agendaItem['starts_at']->format('H:i') }}</time>
                                    <div
                                        class="relative flex items-start justify-between gap-2 rounded-xl border px-3 py-2.5 {{ $tone }}">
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
                            <li class="relative rounded-xl border border-dashed border-hairline bg-stage px-4 py-6 text-center text-sm text-subtle">
                                Belum ada yang dijadwalkan.<br><a
                                    href="{{ route('calendar.index', ['date' => $localDate, 'view' => 'day']) }}"
                                    class="mt-1 inline-block font-medium text-accent hover:underline">Atur blok waktu</a></li>
                        @endforelse
                    </ol>
                </div>
            </section>

            <section aria-labelledby="routines-heading" class="df-panel border">
                <x-ui.card-header id="routines-heading" title="Rutinitas" icon="fa-repeat" tone="success"
                    :meta="$routines->where('checkIns.0.status', 'completed')->count() . '/' . $routines->count()">
                    <a href="{{ route('routines.index') }}" class="rounded-lg px-2 py-1 text-subtle hover:bg-hover hover:text-ink">Kelola</a>
                </x-ui.card-header>
                <ul class="divide-y divide-hairline border-t border-hairline">
                    @forelse ($routines as $routine)
                        @php($checkIn = $routine->checkIns->first())
                        <li class="flex min-h-12 items-center justify-between gap-2 px-5 py-2">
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
                                    class="inline-flex items-center gap-1.5 text-xs font-medium {{ $checkIn->status === 'completed' ? 'text-success' : 'text-subtle' }}"><i class="fa-solid {{ $checkIn->status === 'completed' ? 'fa-circle-check' : 'fa-forward' }}" aria-hidden="true"></i>{{ $checkIn->status === 'completed' ? 'Selesai' : 'Dilewati' }}</span>
                            @else
                                <form method="POST" action="{{ route('my-day.routines.check-in', $routine) }}"
                                    data-async-form data-async-action="routine-checkin">@csrf<input type="hidden"
                                        name="status" value="completed"><input type="hidden" name="activity_level"
                                        value="normal"><button
                                        class="df-button-secondary min-h-9 rounded-lg px-3 text-xs font-medium">Catat</button>
                                </form>
                            @endif
                        </li>
                    @empty
                        <li class="px-5 py-5 text-sm text-subtle">Tidak ada rutinitas terjadwal hari ini.</li>
                    @endforelse
                </ul>
            </section>

            <section aria-labelledby="reflection-heading" class="df-panel border">
                <x-ui.card-header id="reflection-heading" title="Catatan hari ini" icon="fa-pen-nib" tone="neutral" />
                <form method="POST" action="{{ route('my-day.reflection') }}" class="space-y-3 border-t border-hairline p-5">@csrf
                    <input type="hidden" name="reflection_date" value="{{ $localDate }}">
                    <label for="reflection" class="sr-only">Apa yang berjalan baik? Apa yang dibawa ke besok?</label>
                    <textarea id="reflection" name="reflection" rows="3"
                        placeholder="Apa yang berjalan baik? Apa yang dibawa ke besok?"
                        class="df-input block w-full resize-none rounded-lg border px-3 py-2 text-sm">{{ old('reflection', $reflection?->reflection) }}</textarea>
                    <x-ui.button variant="secondary" class="w-full">Simpan refleksi</x-ui.button>
                </form>
            </section>

            <section aria-labelledby="projects-to-resume" class="df-panel border">
                <x-ui.card-header id="projects-to-resume" title="Lanjutkan proyek" icon="fa-layer-group" tone="neutral">
                    <a href="{{ route('projects.index') }}" class="rounded-lg px-2 py-1 text-subtle hover:bg-hover hover:text-ink">Semua</a>
                </x-ui.card-header>
                <ul class="divide-y divide-hairline border-t border-hairline">
                    @forelse($projects as $project)
                        <li><a href="{{ route('projects.show', $project) }}"
                                class="group flex min-h-12 items-center justify-between gap-3 px-5 py-2 hover:bg-hover"><span
                                    class="flex min-w-0 items-center gap-3"><span
                                        class="grid size-7 shrink-0 place-items-center rounded-lg bg-brand-soft font-mono text-[11px] font-semibold uppercase text-accent" aria-hidden="true">{{ mb_substr($project->name, 0, 1) }}</span><span
                                        class="truncate text-sm font-medium text-ink">{{ $project->name }}</span></span><span
                                    class="min-w-0 max-w-[45%] shrink truncate text-xs text-subtle">{{ $project->workspace?->name }} <i class="fa-solid fa-arrow-right ml-1 text-[10px] opacity-0 transition group-hover:opacity-100" aria-hidden="true"></i></span></a>
                        </li>
                    @empty
                        <li class="px-5 py-5 text-sm text-subtle">Belum ada proyek aktif.</li>
                    @endforelse
                </ul>
                @if ($activities->isNotEmpty())
                    <details class="border-t border-hairline px-5 py-3">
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
