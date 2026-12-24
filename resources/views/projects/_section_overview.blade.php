@php
    $doneTasksCount = max(0, $project->tasks_count - $project->open_tasks_count);
    $completionPercent = $project->tasks_count > 0 ? (int) round($doneTasksCount / $project->tasks_count * 100) : 0;
@endphp
<div class="df-project-overview grid min-w-0 gap-4 lg:grid-cols-[minmax(0,1.6fr)_minmax(260px,1fr)]">
    <section class="df-panel relative min-w-0 overflow-hidden border p-6 sm:p-7" aria-labelledby="overview-lead-heading">
        <div class="pointer-events-none absolute -right-24 -top-24 size-72 rounded-full bg-[radial-gradient(closest-side,var(--df-glow),transparent)] opacity-90" aria-hidden="true"></div>
        <p class="df-kicker text-xs font-medium text-accent">Kondisi saat ini</p>
        <h2 id="overview-lead-heading" class="df-section-title mt-2 font-display text-2xl font-semibold leading-tight tracking-[-.035em] text-ink sm:text-[28px]">Lanjutkan pekerjaanmu</h2>
        <p class="df-overview-copy mt-3 max-w-xl text-sm leading-7 text-subtle">{{ $project->goal ?: ($project->description ?: 'Atur pekerjaanmu dengan menambahkan tugas dan catatan sesuai kebutuhan.') }}</p>
        <div class="mt-6 flex flex-wrap items-center gap-2">
            <x-ui.button :href="route('projects.resume', $project)"><i class="fa-solid fa-arrow-rotate-left" aria-hidden="true"></i>Lihat kelanjutan pekerjaan</x-ui.button>
            <x-ui.button :href="route('projects.show', ['project' => $project, 'section' => 'tasks'])" variant="ghost">Buka papan tugas</x-ui.button>
        </div>
    </section>

    <section class="df-panel min-w-0 border p-6" aria-label="Statistik proyek">
        <div class="flex items-baseline justify-between gap-3">
            <p class="text-[13px] text-subtle">Progres</p>
            <p class="font-display text-[28px] font-semibold leading-none tracking-[-.04em] text-ink tabular-nums">{{ $completionPercent }}<span class="text-base text-subtle">%</span></p>
        </div>
        <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-sunken" role="progressbar" aria-label="Tugas selesai" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $completionPercent }}">
            <div class="h-full rounded-full bg-gradient-to-r from-brand to-[var(--df-highlight)]" style="width: {{ $completionPercent }}%"></div>
        </div>
        <dl class="mt-6 grid grid-cols-3 gap-3 border-t border-hairline pt-5">
            <div class="min-w-0"><dt class="df-overview-stat-label text-xs text-subtle">Belum selesai</dt><dd class="df-overview-number mt-1 font-display text-xl font-semibold tracking-[-.03em] text-ink tabular-nums">{{ $project->open_tasks_count }}</dd></div>
            <div class="min-w-0"><dt class="text-xs text-subtle">Selesai</dt><dd class="mt-1 font-display text-xl font-semibold tracking-[-.03em] text-success tabular-nums">{{ $doneTasksCount }}</dd></div>
            <div class="min-w-0"><dt class="df-overview-stat-label text-xs text-subtle">Aktivitas</dt><dd class="df-overview-number mt-1 font-display text-xl font-semibold tracking-[-.03em] text-ink tabular-nums">{{ $project->activities_count }}</dd></div>
        </dl>
    </section>
</div>

<div class="df-overview-sections mt-4 grid min-w-0 gap-4 md:grid-cols-2">
    <section class="df-panel min-w-0 border" aria-labelledby="overview-next-tasks">
        <x-ui.card-header id="overview-next-tasks" title="Tugas berikutnya" icon="fa-list-check">
            <a class="rounded-lg px-2 py-1 text-subtle hover:bg-hover hover:text-ink" href="{{ route('projects.show', ['project' => $project, 'section' => 'tasks']) }}">Lihat tugas <span aria-hidden="true">→</span></a>
        </x-ui.card-header>
        <ul class="divide-y divide-hairline border-t border-hairline">
            @forelse($tasks->take(5) as $task)
                <li><a href="{{ route('tasks.show', [$project, $task]) }}" class="flex items-start gap-3 px-5 py-3 hover:bg-hover">
                    <span class="mt-1.5 size-2.5 shrink-0 rounded-full border-2 {{ $task->status === 'in_progress' ? 'border-warning' : ($task->status === 'blocked' ? 'border-danger' : 'border-subtle') }}" aria-hidden="true"></span>
                    <span class="min-w-0"><span class="block text-sm font-medium text-ink [overflow-wrap:anywhere]">{{ $task->title }}</span><span class="mt-0.5 block text-xs text-subtle">{{ \App\Support\UiLabel::status($task->status) }} · {{ \App\Support\UiLabel::priority($task->priority) }}</span></span>
                </a></li>
            @empty
                <li class="px-5 py-6 text-sm text-subtle">Belum ada tugas. Tambahkan tugas untuk menentukan langkah selanjutnya.</li>
            @endforelse
        </ul>
    </section>
    <section class="df-panel min-w-0 border" aria-labelledby="overview-activity">
        <x-ui.card-header id="overview-activity" title="Aktivitas terbaru" icon="fa-code-commit" tone="highlight">
            <a class="rounded-lg px-2 py-1 text-subtle hover:bg-hover hover:text-ink" href="{{ route('projects.show', ['project' => $project, 'section' => 'activity']) }}">Lihat aktivitas <span aria-hidden="true">→</span></a>
        </x-ui.card-header>
        <ul class="divide-y divide-hairline border-t border-hairline">
            @forelse($project->activities->take(5) as $activity)
                <li class="flex items-start gap-3 px-5 py-3">
                    <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-md bg-surface-muted text-[10px] text-subtle" aria-hidden="true"><i class="fa-solid fa-code-commit"></i></span>
                    <div class="min-w-0"><p class="text-sm font-medium text-ink [overflow-wrap:anywhere]">{{ $activity->title }}</p><p class="mt-0.5 text-xs text-subtle">{{ $activity->occurred_at?->diffForHumans() ?? 'Tanggal tidak tersedia' }} · {{ $activity->source }}</p></div>
                </li>
            @empty
                <li class="px-5 py-6 text-sm text-subtle">Belum ada aktivitas yang tercatat.</li>
            @endforelse
        </ul>
    </section>
</div>
