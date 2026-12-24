@extends('layouts.app')
@section('title', 'Belajar')
@section('page-heading', 'Belajar')
@section('content')
<x-ui.page-heading title="Catatan pembelajaran" description="Susun topik, kelompokkan modul, lalu catat materi yang ingin kamu pelajari.">
    <x-ui.button :href="route('learning.topics.create')"><i class="fa-solid fa-plus" aria-hidden="true"></i>Buat topik</x-ui.button>
</x-ui.page-heading>

<section class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3" aria-label="Daftar topik pembelajaran">
    @forelse($paths as $path)
        <x-ui.panel class="df-clickable-card relative">
        <a href="{{ route('learning.paths.show', $path) }}" class="df-stretched-link group flex min-h-44 flex-col justify-between rounded-2xl text-[var(--df-ink)] transition duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--df-focus)]">
            <span class="flex items-start justify-between gap-4">
                <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-[var(--df-action-soft)] text-[var(--df-action)]"><i class="fa-solid fa-book-open" aria-hidden="true"></i></span>
                <span class="grid size-9 place-items-center rounded-lg bg-[var(--df-surface-muted)] text-[var(--df-muted)] transition group-hover:bg-[var(--df-action-soft)] group-hover:text-[var(--df-action)]" aria-hidden="true"><i class="fa-solid fa-arrow-up-right-from-square text-xs"></i></span>
            </span>
            <span class="mt-4 block min-w-0">
                <span class="block break-words text-lg font-semibold leading-6 group-hover:text-[var(--df-action)]">{{ $path->title }}</span>
                @if($path->description)<span class="mt-2 block line-clamp-2 whitespace-pre-wrap text-sm leading-6 text-[var(--df-muted)]">{{ $path->description }}</span>@endif
            </span>
            <span class="mt-5 flex items-center justify-between gap-3 border-t border-[var(--df-edge)] pt-3 text-xs text-[var(--df-muted)]"><span>{{ $path->modules->count() }} modul · {{ $path->modules->sum(fn ($module) => $module->lessons->count()) }} materi</span><span class="font-semibold text-[var(--df-action)]">Buka topik</span></span>
        </a>
        <div class="df-card-action relative z-10 -mx-2 -mb-2 mt-3 flex flex-wrap items-center gap-1 border-t border-[var(--df-edge)] pt-2">
            <x-ui.button :href="route('learning.topics.edit', $path)" variant="ghost" class="min-h-9 px-2.5 text-xs"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>Ubah topik</x-ui.button>
            <form method="POST" action="{{ route('learning.paths.destroy', $path) }}" class="ml-auto" data-confirm="Hapus topik ini beserta seluruh modul, materi, dan lampirannya?">
                @csrf @method('DELETE')
                <x-ui.button variant="ghost" class="min-h-9 px-2.5 text-xs hover:!text-danger"><i class="fa-regular fa-trash-can" aria-hidden="true"></i>Hapus topik</x-ui.button>
            </form>
        </div>
        </x-ui.panel>
    @empty
        <x-ui.panel>
            <div class="max-w-xl">
                <span class="grid size-11 place-items-center rounded-xl bg-[var(--df-action-soft)] text-[var(--df-action)]"><i class="fa-solid fa-book-open" aria-hidden="true"></i></span>
                <h2 class="mt-4 font-semibold">Belum ada topik pembelajaran</h2>
                <p class="mt-2 text-sm leading-6 text-subtle">Mulai dari satu topik. Kamu bisa menambahkan modul dan beberapa materi di dalam setiap modul.</p>
                <x-ui.button :href="route('learning.topics.create')" class="mt-4"><i class="fa-solid fa-plus" aria-hidden="true"></i>Buat topik pertama</x-ui.button>
            </div>
        </x-ui.panel>
    @endforelse
</section>
@endsection
