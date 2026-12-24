@php
    $sections = [
        'overview' => ['Ringkasan', 'fa-house'], 'tasks' => ['Tugas', 'fa-list-check'],
        'prd' => ['Dokumen', 'fa-file-lines'], 'resume' => ['Lanjutkan', 'fa-clock-rotate-left'],
        'activity' => ['Aktivitas', 'fa-code-commit'], 'notes' => ['Catatan', 'fa-note-sticky'],
        'backlog' => ['Ide nanti', 'fa-lightbulb'], 'milestones' => ['Tahapan', 'fa-flag'],
        'scope' => ['Cakupan', 'fa-shield-halved'], 'github' => ['GitHub', 'fa-code-branch'],
        'settings' => ['Pengaturan', 'fa-gear'],
    ];
    $section = isset($section) && is_string($section) && array_key_exists($section, $sections) ? $section : 'overview';
    $advanced = ['notes', 'activity', 'milestones', 'scope', 'backlog', 'github', 'settings'];
@endphp
<header class="df-page-heading mb-5 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
    <div class="min-w-0">
        <p class="mb-2 flex flex-wrap items-center gap-2 text-xs text-[var(--df-muted)]"><a href="{{ route('projects.index') }}" class="inline-flex items-center gap-1.5 hover:text-ink"><i class="fa-solid fa-layer-group text-[10px]" aria-hidden="true"></i>Proyek</a><span aria-hidden="true">/</span><span class="break-words">{{ $project->workspace->name }}</span></p>
        <div class="flex flex-wrap items-center gap-3"><span class="grid size-10 shrink-0 place-items-center rounded-xl border border-brand-edge bg-gradient-to-br from-brand-soft to-[var(--df-highlight-soft)] font-display text-lg font-semibold uppercase text-accent shadow-[inset_0_1px_0_var(--df-highlight-edge)]" aria-hidden="true">{{ mb_substr($project->name, 0, 1) }}</span><h1 class="df-page-title min-w-0 max-w-full [overflow-wrap:anywhere]">{{ $project->name }}</h1><x-ui.status :value="$project->status" /></div>
        <p class="mt-2 max-w-2xl break-words text-sm leading-6 text-subtle">{{ $project->description ?: 'Daftar pekerjaan sederhana untukmu dan tim.' }}</p>
    </div>
    <div class="flex flex-wrap items-center gap-2"><x-ui.button :href="route('projects.edit', $project)" variant="ghost"><i class="fa-solid fa-pen text-xs" aria-hidden="true"></i>Edit proyek</x-ui.button></div>
</header>
<div class="min-w-0">
    <div class="mb-6 flex min-w-0 items-center gap-1 border-b border-hairline">
    <nav class="flex min-w-0 flex-1 items-center gap-1 overflow-x-auto" aria-label="Bagian proyek">
        @foreach(['overview', 'tasks', 'prd'] as $key)
            <a href="{{ route('projects.show', ['project' => $project, 'section' => $key]) }}"
                class="-mb-px inline-flex min-h-11 shrink-0 items-center gap-2 whitespace-nowrap border-b-2 px-3 py-2.5 text-xs font-medium transition-colors duration-150 sm:text-sm motion-reduce:transition-none {{ $section === $key ? 'border-brand text-ink' : 'border-transparent text-subtle hover:text-ink' }}"
                @if($section === $key) aria-current="page" @endif><i class="fa-solid {{ $sections[$key][1] }} w-4 text-center" aria-hidden="true"></i>{{ $sections[$key][0] }}</a>
        @endforeach
        <a href="{{ route('projects.resume', $project) }}" class="-mb-px inline-flex min-h-11 shrink-0 items-center gap-2 whitespace-nowrap border-b-2 border-transparent px-3 py-2.5 text-xs font-medium text-subtle transition-colors hover:text-ink sm:text-sm"><i class="fa-solid {{ $sections['resume'][1] }} w-4 text-center" aria-hidden="true"></i>{{ $sections['resume'][0] }}</a>
    </nav>
        <details data-project-menu class="relative shrink-0" @if(in_array($section, $advanced, true)) data-current="true" @endif>
            <summary aria-label="Menu proyek lainnya{{ in_array($section, $advanced, true) ? ', '.$sections[$section][0].' dipilih' : '' }}" class="flex min-h-11 shrink-0 cursor-pointer list-none items-center gap-2 whitespace-nowrap rounded-lg px-3 py-2 text-sm font-medium transition-colors hover:bg-hover [&::-webkit-details-marker]:hidden {{ in_array($section, $advanced, true) ? 'text-ink' : 'text-subtle' }}">
                <i class="fa-solid fa-ellipsis w-4 text-center" aria-hidden="true"></i><span class="hidden sm:inline">{{ in_array($section, $advanced, true) ? $sections[$section][0] : 'Lainnya' }}</span><span class="hidden sm:inline"><i class="fa-solid fa-chevron-down text-[10px]" aria-hidden="true"></i></span>
            </summary>
            <div data-project-menu-panel class="absolute right-0 top-full z-50 mt-2 max-h-[40dvh] w-64 max-w-[calc(100vw-40px)] min-w-56 overflow-y-auto rounded-xl border border-hairline bg-surface p-2 shadow-lg sm:w-64 sm:max-h-[60dvh]">
                <div class="border-b border-hairline pb-2 sm:hidden">
                    <a href="{{ route('projects.show', ['project' => $project, 'section' => 'overview']) }}" class="flex min-h-11 items-center rounded-lg px-3 text-sm text-subtle hover:bg-canvas">Ringkasan</a>
                </div>
                <p class="px-3 py-2 text-xs font-medium text-subtle">Bagian proyek lainnya</p>
                @foreach($advanced as $key)
                    <a href="{{ route('projects.show', ['project' => $project, 'section' => $key]) }}" class="flex min-h-11 items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ $section === $key ? 'bg-brand-soft text-accent' : 'text-subtle hover:bg-canvas' }}" @if($section === $key) aria-current="page" @endif><span class="hidden sm:inline"><i class="fa-solid {{ $sections[$key][1] }} w-4 text-center" aria-hidden="true"></i></span>{{ $sections[$key][0] }}</a>
                @endforeach
                <a href="{{ route('workspaces.members.show', $project->workspace) }}" class="flex min-h-11 items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-subtle hover:bg-canvas"><i class="fa-solid fa-users w-4 text-center" aria-hidden="true"></i>Anggota ruang kerja</a>
                <a href="{{ route('projects.insights', $project) }}" class="flex min-h-11 items-center gap-3 rounded-lg border-t border-hairline px-3 py-2.5 text-sm font-medium text-subtle hover:bg-canvas"><i class="fa-solid fa-wand-magic-sparkles w-4 text-center" aria-hidden="true"></i>Analisis AI</a>
            </div>
        </details>
    </div>
