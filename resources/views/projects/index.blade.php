@extends('layouts.app')
@section('title', 'Proyek')
@section('page-heading', 'Proyek')
@section('content')
@php($isFiltered = request()->filled('search') || request()->filled('workspace_id'))
<x-ui.page-heading eyebrow="Proyek & ruang kerja" title="Proyek" description="Rencana, dokumen, dan pekerjaan dari ruang pribadi maupun tim.">
    <x-ui.button :href="route('workspaces.create')" variant="secondary"><i class="fa-solid fa-users" aria-hidden="true"></i>Ruang kerja baru</x-ui.button>
    <x-ui.button :href="route('projects.create', request()->filled('workspace_id') ? ['workspace' => request('workspace_id')] : [])"><i class="fa-solid fa-plus" aria-hidden="true"></i>Proyek baru</x-ui.button>
</x-ui.page-heading>

<div class="mb-6 flex flex-wrap items-center gap-2">
    <form method="GET" action="{{ route('projects.index') }}" class="flex min-w-0 flex-1 flex-wrap items-center gap-2" aria-label="Cari proyek">
        <div class="relative min-w-0 flex-[2_1_220px]"><label for="project-search" class="sr-only">Cari proyek</label><i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs text-subtle" aria-hidden="true"></i><input id="project-search" type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama proyek… (Enter)" class="df-input w-full rounded-xl border pl-9 pr-3 text-sm"></div>
        <div class="min-w-0 flex-[1_1_180px]"><label for="project-workspace" class="sr-only">Ruang kerja</label><select id="project-workspace" name="workspace_id" onchange="this.form.requestSubmit()" class="df-input w-full rounded-xl border px-3 text-sm"><option value="">Semua ruang kerja</option>@foreach($workspaces as $workspace)<option value="{{ $workspace->id }}" @selected((string) request('workspace_id') === (string) $workspace->id)>{{ $workspace->name }}{{ $workspace->user_id !== auth()->id() ? ' · '.$workspace->user->name : '' }}</option>@endforeach</select></div>
        <button class="sr-only focus:not-sr-only focus:rounded-xl focus:px-3 focus:text-sm">Terapkan filter</button>
        @if($isFiltered)<a href="{{ route('projects.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl px-3 text-sm font-medium text-subtle hover:bg-hover hover:text-ink"><i class="fa-solid fa-xmark mr-2 text-xs" aria-hidden="true"></i>Reset</a>@endif
    </form>
</div>

<section class="mb-7" aria-labelledby="workspace-access-heading">
    <div class="mb-2.5 flex items-baseline justify-between gap-2"><h2 id="workspace-access-heading" class="text-xs font-medium uppercase tracking-[.06em] text-subtle">Ruang kerja &amp; anggota</h2><span class="text-xs text-subtle">Kelola undangan dan akses tim</span></div>
    <div class="flex flex-wrap gap-2">
        @foreach($workspaces as $workspace)
            <a href="{{ route('workspaces.members.show', $workspace) }}" class="group inline-flex min-h-10 items-center gap-2.5 rounded-full border border-hairline bg-surface py-1 pl-1 pr-3.5 text-sm font-medium shadow-[inset_0_1px_0_var(--df-highlight-edge)] hover:border-[color-mix(in_srgb,var(--df-ink)_18%,var(--df-edge))]"><span class="grid size-7 place-items-center rounded-full bg-surface-muted text-[11px] font-semibold uppercase text-subtle group-hover:text-ink" aria-hidden="true">{{ mb_substr($workspace->name, 0, 1) }}</span>{{ $workspace->name }}<i class="fa-solid fa-user-plus text-[10px] text-subtle" aria-hidden="true"></i></a>
        @endforeach
    </div>
</section>

<p class="mb-3 text-xs text-subtle"><span class="font-mono text-ink">{{ $projects->total() }}</span> proyek{{ request()->filled('workspace_id') ? ' di ruang kerja terpilih' : '' }}</p>
<section aria-label="Daftar proyek">
    @if($projects->isNotEmpty())
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3 min-[1920px]:grid-cols-4">
            @foreach($projects as $project)
                @php($doneCount = max(0, $project->tasks_count - $project->open_tasks_count))
                @php($progress = $project->tasks_count > 0 ? (int) round($doneCount / $project->tasks_count * 100) : 0)
                <article class="df-panel df-clickable-card flex min-w-0 flex-col border p-5">
                    <div class="flex items-start justify-between gap-3">
                        <span class="grid size-11 shrink-0 place-items-center rounded-xl border border-brand-edge bg-gradient-to-br from-brand-soft to-[var(--df-highlight-soft)] font-display text-lg font-semibold uppercase text-accent shadow-[inset_0_1px_0_var(--df-highlight-edge)]" aria-hidden="true">{{ mb_substr($project->name, 0, 1) }}</span>
                        <x-ui.status :value="$project->status" />
                    </div>
                    <h3 class="mt-4 min-w-0 text-base font-semibold tracking-[-.01em]"><a href="{{ route('projects.show', $project) }}" class="df-stretched-link block truncate">{{ $project->name }}</a></h3>
                    <p class="mt-1 truncate text-xs text-subtle"><i class="fa-solid fa-users mr-1 text-[10px]" aria-hidden="true"></i>{{ $project->workspace->name }}</p>
                    <div class="mt-5">
                        <div class="mb-1.5 flex items-baseline justify-between text-xs text-subtle"><span><span class="font-mono text-ink">{{ $project->open_tasks_count }}</span> terbuka · {{ $project->tasks_count }} tugas</span><span class="font-mono">{{ $progress }}%</span></div>
                        <div class="h-1 overflow-hidden rounded-full bg-sunken" aria-hidden="true"><div class="h-full rounded-full bg-gradient-to-r from-brand to-[var(--df-highlight)]" style="width: {{ $progress }}%"></div></div>
                    </div>
                    <div class="-mx-2 -mb-2 mt-4 flex items-center justify-between gap-2 border-t border-hairline pt-2">
                        <a href="{{ route('projects.show', ['project' => $project, 'section' => 'tasks']) }}" class="df-card-action inline-flex min-h-10 items-center gap-2 rounded-lg px-2 text-sm font-medium text-subtle hover:bg-hover hover:text-ink">Buka tugas <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
                        <a href="{{ route('projects.edit', $project) }}" aria-label="Edit proyek {{ $project->name }}" class="df-card-action grid size-10 shrink-0 place-items-center rounded-lg text-subtle hover:bg-hover hover:text-ink"><i class="fa-solid fa-pen text-xs" aria-hidden="true"></i></a>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="df-panel border px-5 py-14 text-center"><span class="mx-auto grid size-12 place-items-center rounded-2xl border border-brand-edge bg-brand-soft text-accent"><i class="fa-regular fa-folder-open" aria-hidden="true"></i></span><h2 class="mt-4 font-display text-lg font-semibold">{{ $isFiltered ? 'Tidak ada proyek yang cocok' : 'Mulai dengan satu proyek' }}</h2><p class="mx-auto mt-2 max-w-md text-sm leading-6 text-subtle">{{ $isFiltered ? 'Ubah kata kunci atau pilih ruang kerja lain.' : 'Buat ruang untuk menyusun rencana, tugas, dokumen, dan kolaborasi tim.' }}</p>@unless($isFiltered)<x-ui.button :href="route('projects.create')" class="mt-5"><i class="fa-solid fa-plus" aria-hidden="true"></i>Buat proyek pertama</x-ui.button>@endunless</div>
    @endif
</section>
<div class="mt-5">{{ $projects->links() }}</div>
@endsection
