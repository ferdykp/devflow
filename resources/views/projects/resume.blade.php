@extends('layouts.app')
@section('title', 'Lanjutkan Proyek — '.$project->name)
@section('page-heading', $project->name)
@section('content')
@include('projects._workspace_navigation', ['section' => 'resume'])
<section class="relative min-w-0 w-full min-h-[400px]" aria-label="Lanjutkan Proyek">
<div class="space-y-6">
    <header class="df-section-header [display:flex] [align-items:end] [justify-content:space-between] [gap:20px] [margin-bottom:22px] max-[650px]:[align-items:start] max-[650px]:[flex-direction:column]">
        <div>
            <p class="df-kicker mb-1.5 text-xs font-medium text-accent">Lanjutkan proyek</p>
            <h2 class="df-section-title text-2xl font-semibold leading-tight tracking-[-.035em]">Terakhir sampai mana?</h2>
            <p class="mt-2 text-sm text-subtle">Berdasarkan aktivitas, tugas, dan catatan yang tersedia di DevFlow.</p>
        </div>
    </header>
    <div class="grid gap-4 sm:grid-cols-3">
        <x-ui.panel><p class="text-xs text-subtle">Tugas belum selesai</p><p class="mt-2 df-heading [font-size:clamp(1.65rem,2.8vw,2.15rem)] [font-weight:650] [letter-spacing:-.045em] [line-height:1.18]">{{ $resume['task_count'] - $resume['done_count'] }}</p></x-ui.panel>
        <x-ui.panel><p class="text-xs text-subtle">Penyelesaian tugas</p><p class="mt-2 df-heading [font-size:clamp(1.65rem,2.8vw,2.15rem)] [font-weight:650] [letter-spacing:-.045em] [line-height:1.18]">{{ $resume['progress'] === null ? 'Belum bisa dihitung' : $resume['progress'].'%' }}</p></x-ui.panel>
        <x-ui.panel><p class="text-xs text-subtle">Aktivitas terakhir yang tercatat</p><p class="mt-2 text-sm font-semibold">{{ $resume['last_activity']?->occurred_at?->diffForHumans() ?? 'Belum ada aktivitas' }}</p></x-ui.panel>
    </div>
    <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,1.2fr)_minmax(280px,.8fr)]">
        <div class="space-y-5">
            <x-ui.panel>
                <h2 class="flex items-center gap-3 text-[15px] font-semibold"><span class="grid size-8 shrink-0 place-items-center rounded-[10px] bg-brand-soft text-accent" aria-hidden="true"><i class="fa-solid fa-play text-[13px]"></i></span>Lanjutkan pekerjaan</h2>
                @if($resume['next_task'])
                    <p class="mt-3 text-sm font-medium">{{ $resume['next_task']->title }}</p>
                    <p class="mt-1 text-xs text-subtle">{{ \App\Support\UiLabel::status($resume['next_task']->status) }} · {{ \App\Support\UiLabel::priority($resume['next_task']->priority) }}</p>
                    <p class="mt-3 text-xs text-subtle">Dipilih dari tugas yang belum selesai; bukan laporan kemajuan otomatis.</p>
                @else
                    <p class="mt-3 text-sm text-subtle">Belum ada tugas yang bisa dikerjakan. Tambahkan tugas atau lihat catatan proyek.</p>
                @endif
            </x-ui.panel>
            <x-ui.panel>
                <h2 class="flex items-center gap-3 text-[15px] font-semibold"><span class="grid size-8 shrink-0 place-items-center rounded-[10px] bg-violet-50 text-violet-700 dark:bg-highlight-soft dark:text-highlight" aria-hidden="true"><i class="fa-solid fa-code-commit text-[13px]"></i></span>Aktivitas terbaru</h2>
                <div class="mt-3 divide-y divide-hairline">
                    @forelse($resume['activities'] as $activity)
                        <div class="py-3"><p class="text-sm font-medium">{{ $activity->title }}</p><p class="mt-1 text-xs text-subtle">{{ ucfirst($activity->source) }} · {{ $activity->occurred_at->diffForHumans() }}</p></div>
                    @empty
                        <p class="py-3 text-sm text-subtle">Belum ada aktivitas tersinkron. Perubahan lokal yang belum dikirim ke GitHub tidak akan muncul di sini.</p>
                    @endforelse
                </div>
            </x-ui.panel>
            <x-ui.panel>
                <h2 class="flex items-center gap-3 text-[15px] font-semibold"><span class="grid size-8 shrink-0 place-items-center rounded-[10px] bg-amber-50 text-amber-700 dark:bg-warning-soft dark:text-warning" aria-hidden="true"><i class="fa-solid fa-note-sticky text-[13px]"></i></span>Catatan terbaru</h2>
                <div class="mt-3 divide-y divide-hairline">
                    @forelse($resume['notes'] as $note)
                        <div class="py-3"><p class="text-sm font-medium">{{ $note->title }}</p><p class="mt-1 whitespace-pre-wrap text-sm text-subtle">{{ $note->content }}</p></div>
                    @empty<p class="py-3 text-sm text-subtle">Belum ada catatan.</p>@endforelse
                </div>
            </x-ui.panel>
        </div>
        <div class="space-y-5">
            <x-ui.panel>
                <h2 class="flex items-center gap-3 text-[15px] font-semibold"><span class="grid size-8 shrink-0 place-items-center rounded-[10px] bg-emerald-50 text-emerald-700 dark:bg-success-soft dark:text-success" aria-hidden="true"><i class="fa-solid fa-list-check text-[13px]"></i></span>Pekerjaan berjalan</h2>
                <div class="mt-3 divide-y divide-hairline">
                    @forelse($resume['open_tasks'] as $task)
                        <div class="py-3"><p class="text-sm font-medium">{{ $task->title }}</p><p class="mt-1 text-xs text-subtle">{{ \App\Support\UiLabel::status($task->status) }} · {{ \App\Support\UiLabel::priority($task->priority) }}</p></div>
                    @empty<p class="py-3 text-sm text-subtle">Tidak ada tugas aktif.</p>@endforelse
                </div>
            </x-ui.panel>
            <x-ui.panel>
                <h2 class="flex items-center gap-3 text-[15px] font-semibold"><span class="grid size-8 shrink-0 place-items-center rounded-[10px] bg-surface-muted text-subtle" aria-hidden="true"><i class="fa-solid fa-flag text-[13px]"></i></span>Tahapan</h2>
                <div class="mt-3 divide-y divide-hairline">
                    @forelse($resume['milestones'] as $milestone)
                        <div class="py-3"><p class="text-sm font-medium">{{ $milestone->title }}</p><p class="mt-1 text-xs text-subtle">{{ $milestone->completed_tasks_count }} dari {{ $milestone->tasks_count }} tugas selesai</p></div>
                    @empty<p class="py-3 text-sm text-subtle">Belum ada tahapan. Bagian ini tidak wajib diisi.</p>@endforelse
                </div>
            </x-ui.panel>
            <x-ui.panel>
                <h2 class="flex items-center gap-3 text-[15px] font-semibold"><span class="grid size-8 shrink-0 place-items-center rounded-[10px] bg-surface-muted text-subtle" aria-hidden="true"><i class="fa-solid fa-database text-[13px]"></i></span>Sumber data</h2>
                <dl class="mt-3 space-y-2 text-sm">
                    <div class="flex justify-between gap-3"><dt class="text-subtle">GitHub</dt><dd>{{ $resume['github_connected'] ? 'Terhubung' : 'Belum terhubung' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-subtle">Sinkronisasi terakhir</dt><dd>{{ $resume['last_sync'] ? \Illuminate\Support\Carbon::parse($resume['last_sync'])->diffForHumans() : 'Belum tersedia' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-subtle">PRD</dt><dd>{{ $resume['has_prd'] ? 'Tersedia' : 'Belum ditambahkan' }}</dd></div>
                </dl>
                <p class="mt-3 text-xs leading-5 text-subtle">Ringkasan ini dibuat dari data yang tersimpan, tanpa analisis AI atau pemindaian Git lokal.</p>
            </x-ui.panel>
        </div>
    </div>
</div>
</section>
</div>
@endsection
