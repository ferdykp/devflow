@extends('layouts.app')
@section('title', $path->title)
@section('page-heading', 'Topik pembelajaran')
@section('content')
<x-ui.page-heading eyebrow="Belajar" :title="$path->title" :description="$path->description ?: 'Kumpulan modul dan materi untuk topik ini.'">
    <x-ui.button :href="route('learning.index')" variant="secondary"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i>Semua topik</x-ui.button>
    <x-ui.button :href="route('learning.topics.edit', $path)" variant="secondary"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>Ubah topik</x-ui.button>
    <x-ui.button :href="route('learning.modules.create', $path)"><i class="fa-solid fa-plus" aria-hidden="true"></i>Tambah modul</x-ui.button>
    <form method="POST" action="{{ route('learning.paths.destroy', $path) }}" data-confirm="Hapus topik ini beserta seluruh modul, materi, dan lampirannya?">
        @csrf @method('DELETE')
        <x-ui.button variant="danger"><i class="fa-regular fa-trash-can" aria-hidden="true"></i>Hapus topik</x-ui.button>
    </form>
</x-ui.page-heading>

<section class="grid grid-cols-1 gap-4 2xl:grid-cols-2" aria-label="Modul dalam topik">
    @forelse($path->modules as $module)
        <x-ui.panel class="df-clickable-card flex flex-col">
            <div class="relative z-10 flex justify-end gap-2">
                <x-ui.button :href="route('learning.modules.edit', [$path, $module])" variant="secondary" class="min-h-10"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>Ubah</x-ui.button>
                <form method="POST" action="{{ route('learning.modules.destroy', [$path, $module]) }}" data-confirm="Hapus modul ini beserta seluruh materi dan lampirannya?">
                    @csrf @method('DELETE')
                    <x-ui.button variant="danger" class="min-h-10"><i class="fa-regular fa-trash-can" aria-hidden="true"></i>Hapus</x-ui.button>
                </form>
            </div>
            <a href="{{ route('learning.modules.show', [$path, $module]) }}" class="df-stretched-link group flex min-h-16 items-start justify-between gap-3 rounded-lg focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--df-focus)]">
                <span class="min-w-0"><span class="block break-words text-lg font-semibold group-hover:text-[var(--df-action)]">{{ $loop->iteration }}. {{ $module->title }}</span><span class="mt-1 block text-sm text-[var(--df-muted)]">{{ $module->lessons->count() }} materi</span></span>
                <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-[var(--df-action-soft)] text-[var(--df-action)] transition group-hover:translate-x-0.5" aria-hidden="true"><i class="fa-solid fa-arrow-right text-sm"></i></span>
            </a>
            @if($module->lessons->isNotEmpty())
                <ul class="mt-4 grid grid-cols-1 gap-2 border-t border-[var(--df-edge)] pt-4 sm:grid-cols-2">
                    @foreach($module->lessons as $lesson)
                        <li><a href="{{ route('learning.materials.show', $lesson) }}" class="relative z-10 group flex min-h-16 items-center justify-between gap-3 rounded-xl border border-[var(--df-edge)] bg-[var(--df-canvas)] px-3 py-2.5 text-sm text-[var(--df-ink)] transition hover:border-[var(--df-action)] hover:bg-[var(--df-hover)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--df-focus)]"><span class="min-w-0 break-words font-medium group-hover:text-[var(--df-action)]">{{ $lesson->title }}</span><span class="grid size-8 shrink-0 place-items-center rounded-lg text-[var(--df-muted)] group-hover:bg-[var(--df-action-soft)] group-hover:text-[var(--df-action)]" aria-hidden="true"><i class="fa-solid fa-chevron-right text-xs"></i></span></a></li>
                    @endforeach
                </ul>
            @endif
        </x-ui.panel>
    @empty
        <x-ui.panel>
            <h2 class="font-semibold">Belum ada modul</h2>
            <p class="mt-2 text-sm text-zinc-600">Tambahkan modul pertama untuk mulai mengelompokkan materi.</p>
            <x-ui.button :href="route('learning.modules.create', $path)" class="mt-4"><i class="fa-solid fa-plus" aria-hidden="true"></i>Tambah modul</x-ui.button>
        </x-ui.panel>
    @endforelse
</section>
@endsection
