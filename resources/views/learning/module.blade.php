@extends('layouts.app')
@section('title', $module->title)
@section('page-heading', 'Modul pembelajaran')
@section('content')
<x-ui.page-heading eyebrow="{{ $path->title }}" :title="$module->title" description="Catatan materi dalam modul ini.">
    <x-ui.button :href="route('learning.paths.show', $path)" variant="secondary"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i>Kembali ke topik</x-ui.button>
    <x-ui.button :href="route('learning.modules.edit', [$path, $module])" variant="secondary"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>Ubah modul</x-ui.button>
    <x-ui.button :href="route('learning.materials.create', [$path, $module])"><i class="fa-solid fa-plus" aria-hidden="true"></i>Catat materi</x-ui.button>
    <form method="POST" action="{{ route('learning.modules.destroy', [$path, $module]) }}" data-confirm="Hapus modul ini beserta seluruh materi dan lampirannya?">
        @csrf @method('DELETE')
        <x-ui.button variant="danger"><i class="fa-regular fa-trash-can" aria-hidden="true"></i>Hapus modul</x-ui.button>
    </form>
</x-ui.page-heading>

<x-ui.panel>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div><h2 class="font-semibold">Materi</h2><p class="mt-1 text-sm text-zinc-500">{{ $module->lessons->count() }} catatan</p></div>
    </div>
    <ul class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2 2xl:grid-cols-3" aria-label="Daftar materi">
        @forelse($module->lessons as $lesson)
            <li class="min-w-0">
                <a href="{{ route('learning.materials.show', $lesson) }}" class="group flex min-h-44 h-full flex-col justify-between gap-5 rounded-xl border border-[var(--df-edge)] bg-[var(--df-paper)] p-5 text-[var(--df-ink)] shadow-sm transition duration-150 hover:-translate-y-0.5 hover:border-[var(--df-action)] hover:bg-[var(--df-hover)] hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--df-focus)] motion-reduce:transform-none">
                    <span class="flex min-w-0 items-start justify-between gap-4">
                        <span class="min-w-0">
                            <span class="block break-words text-base font-semibold leading-6 group-hover:text-[var(--df-action)]">{{ $lesson->title }}</span>
                            <span class="mt-2 block text-sm leading-6 text-[var(--df-muted)]">{{ $lesson->materials_markdown ? \Illuminate\Support\Str::limit(strip_tags($lesson->materials_markdown), 140) : 'Belum ada isi catatan.' }}</span>
                        </span>
                        <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-[var(--df-surface-muted)] text-[var(--df-muted)] transition group-hover:bg-[var(--df-action-soft)] group-hover:text-[var(--df-action)]" aria-hidden="true"><i class="fa-solid fa-arrow-up-right-from-square text-xs"></i></span>
                    </span>
                    <span class="flex items-center justify-between gap-3 border-t border-[var(--df-edge)] pt-3 text-xs text-[var(--df-muted)]">
                        <span>{{ $lesson->materials->count() }} lampiran</span>
                        <span class="font-semibold text-[var(--df-action)]">Buka catatan</span>
                    </span>
                </a>
            </li>
        @empty
            <li class="col-span-full rounded-xl border border-dashed border-[var(--df-edge)] bg-[var(--df-canvas)] px-5 py-10 text-center">
                <span class="mx-auto grid size-11 place-items-center rounded-xl bg-[var(--df-action-soft)] text-[var(--df-action)]"><i class="fa-regular fa-note-sticky" aria-hidden="true"></i></span>
                <h3 class="mt-3 font-semibold text-[var(--df-ink)]">Belum ada materi</h3>
                <p class="mt-1 text-sm text-[var(--df-muted)]">Mulai catat materi pertama untuk modul ini.</p>
                <x-ui.button :href="route('learning.materials.create', [$path, $module])" class="mt-4"><i class="fa-solid fa-plus" aria-hidden="true"></i>Catat materi</x-ui.button>
            </li>
        @endforelse
    </ul>
</x-ui.panel>
@endsection
