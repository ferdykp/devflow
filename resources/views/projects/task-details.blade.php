@extends('layouts.app')
@section('title', $task->title)
@section('page-heading', $project->name)
@section('content')
@include('projects._workspace_navigation', ['section' => 'tasks'])
<a href="{{ route('projects.show', ['project' => $project, 'section' => 'tasks', 'view' => 'list']) }}" class="mb-3 inline-flex min-h-9 items-center gap-2 rounded-lg text-sm text-subtle hover:text-ink"><i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i>Kembali ke tugas</a>
<x-ui.page-heading :title="$task->title" description="Detail tugas dan diskusi tim">
    <x-ui.button :href="route('projects.tasks.development-context', [$project, $task])" variant="secondary"><i class="fa-solid fa-wand-magic-sparkles" aria-hidden="true"></i>Siapkan konteks</x-ui.button>
    <x-ui.button :href="route('projects.show', ['project' => $project, 'section' => 'tasks', 'view' => 'list', 'edit' => $task->id])" variant="ghost"><i class="fa-solid fa-pen text-xs" aria-hidden="true"></i>Ubah tugas</x-ui.button>
</x-ui.page-heading>
<div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_340px]">
    <div class="min-w-0 space-y-6">
        <x-ui.panel><h2 class="text-[15px] font-semibold">Deskripsi</h2><p class="mt-4 whitespace-pre-wrap break-words text-sm leading-7 text-subtle">{{ $task->description ?: 'Belum ada deskripsi.' }}</p>
            @if($task->taskImport?->version)
                <div class="mt-5 border-t border-hairline pt-4 text-sm text-subtle">Sumber: <a href="{{ route('projects.show', ['project' => $project, 'section' => 'prd']) }}" class="text-accent hover:underline">{{ $task->taskImport->version->document->title }} · Versi {{ $task->taskImport->version->version_number }}</a></div>
            @endif
        </x-ui.panel>
        @if($task->checklist)
            <x-ui.panel aria-label="Checklist tugas">
                <div class="flex flex-wrap items-center justify-between gap-2"><h2 class="font-semibold">Checklist</h2><span class="text-sm text-subtle">{{ collect($task->checklist)->where('done', true)->count() }}/{{ count($task->checklist) }} selesai</span></div>
                <div class="mt-4 divide-y divide-hairline">
                    @foreach($task->checklist as $index => $check)
                        <form action="{{ route('task-checklist.update', [$project, $task, $index]) }}" method="POST" class="flex items-start gap-3 py-3" data-async-form data-async-action="checklist">@csrf @method('PATCH')
                            <input type="hidden" name="done" value="{{ $check['done'] ? '0' : '1' }}">
                            <button type="submit" role="checkbox" aria-checked="{{ $check['done'] ? 'true' : 'false' }}" aria-label="{{ $check['title'] }}" class="grid size-11 shrink-0 place-items-center rounded-lg border border-hairline text-accent hover:bg-brand-soft-hover"><i class="{{ $check['done'] ? 'fa-solid fa-square-check' : 'fa-regular fa-square' }}" aria-hidden="true"></i></button>
                            <span class="min-w-0 break-words pt-2.5 text-sm leading-6 {{ $check['done'] ? 'text-subtle line-through' : 'text-subtle' }}">{{ $check['title'] }}</span>
                        </form>
                    @endforeach
                </div>
                <p class="mt-3 text-xs leading-5 text-subtle">Checklist dan status tugas dapat diperbarui secara terpisah.</p>
            </x-ui.panel>
        @endif
        <x-ui.panel aria-label="Diskusi tugas"><h2 class="text-[15px] font-semibold">Diskusi <span class="ml-1 font-mono text-xs font-normal text-subtle">{{ $comments->total() }}</span></h2>
            <form action="{{ route('task-comments.store', [$project, $task]) }}" method="POST" class="mt-5 space-y-4" data-busy-form>@csrf
                <x-ui.textarea name="body" label="Tulis komentar" required maxlength="4000" rows="3" placeholder="Bagikan perkembangan atau pertanyaan tentang tugas ini…" />
                <x-ui.button data-busy-label="Mengirim…">Kirim komentar</x-ui.button>
            </form>
            <div class="mt-6 divide-y divide-hairline">
                @forelse($comments as $comment)
                    <article class="py-5"><div class="flex flex-wrap items-center justify-between gap-2"><p class="flex items-center gap-2.5 text-sm font-semibold"><span class="grid size-7 place-items-center rounded-full bg-brand-soft text-[11px] text-accent" aria-hidden="true">{{ mb_strtoupper(mb_substr($comment->user->name, 0, 1)) }}</span>{{ $comment->user->name }}</p><time datetime="{{ $comment->created_at->toIso8601String() }}" class="text-xs text-subtle">{{ $comment->created_at->format('d M Y H:i') }}</time></div><p class="mt-2 whitespace-pre-wrap break-words pl-[38px] text-sm leading-7 text-ink/85">{{ $comment->body }}</p>
                        @if($comment->user_id === auth()->id() || $project->workspace->user_id === auth()->id())
                            <form action="{{ route('task-comments.destroy', [$project, $task, $comment]) }}" method="POST" class="mt-3" data-confirm="Hapus komentar ini?">@csrf @method('DELETE')<x-ui.button variant="ghost" aria-label="Hapus komentar {{ $comment->id }}">Hapus komentar</x-ui.button></form>
                        @endif
                    </article>
                @empty<p class="py-5 text-sm text-subtle">Belum ada komentar. Mulai diskusi untuk menyamakan konteks tim.</p>@endforelse
            </div>
            {{ $comments->links() }}
        </x-ui.panel>
    </div>
    <x-ui.panel class="xl:sticky xl:top-24"><div class="flex items-center justify-between gap-3"><h2 class="text-[15px] font-semibold">Pengaturan tugas</h2><x-ui.status :value="$task->status" /></div>
        <form action="{{ route('tasks.update', [$project, $task]) }}" method="POST" class="mt-5 space-y-4">@csrf @method('PATCH')
            <x-ui.select name="status" label="Status" :value="$task->status" :options="$statusGroups" required />
            <x-ui.select name="priority" label="Prioritas" :value="$task->priority" :options="['low' => 'Rendah', 'normal' => 'Normal', 'high' => 'Tinggi']" required />
            <x-ui.select name="assignee_id" label="Penanggung jawab" :value="$task->assignee_id" :options="['' => 'Belum ditentukan'] + $participants->pluck('name', 'id')->all()" />
            <x-ui.select name="milestone_id" label="Kelompok pekerjaan" :value="$task->milestone_id" :options="['' => 'Tanpa kelompok'] + $milestones->pluck('title', 'id')->all()" />
            <x-ui.field name="due_date" label="Tenggat" type="date" :value="$task->due_date?->format('Y-m-d')" />
            <x-ui.button class="w-full">Simpan pengaturan tugas</x-ui.button>
        </form>
    </x-ui.panel>
</div>
</div>
@endsection
