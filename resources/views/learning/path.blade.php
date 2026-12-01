@extends('layouts.app')
@section('title', $path->title)
@section('page-heading', 'Topik pembelajaran')
@section('content')
<x-ui.page-heading eyebrow="Belajar" :title="$path->title" :description="$path->description ?: 'Kumpulan modul dan materi untuk topik ini.'">
    <a href="{{ route('learning.index') }}" class="inline-flex min-h-10 items-center text-sm font-medium text-blue-700">← Semua topik</a>
    <a href="{{ route('learning.topics.edit', $path) }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-zinc-200 bg-white px-4 text-sm font-semibold text-zinc-700 hover:bg-zinc-50"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>Ubah topik</a>
    <a href="{{ route('learning.modules.create', $path) }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-blue-600 px-4 text-sm font-semibold text-white hover:bg-blue-700"><i class="fa-solid fa-plus" aria-hidden="true"></i>Tambah modul</a>
</x-ui.page-heading>

<section class="space-y-4" aria-label="Modul dalam topik">
    @forelse($path->modules as $module)
        <x-ui.panel>
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <h2 class="text-lg font-semibold"><a href="{{ route('learning.modules.show', [$path, $module]) }}" class="hover:text-blue-700">{{ $loop->iteration }}. {{ $module->title }}</a></h2>
                    <p class="mt-1 text-sm text-zinc-500">{{ $module->lessons->count() }} materi</p>
                </div>
                <a href="{{ route('learning.modules.show', [$path, $module]) }}" class="inline-flex min-h-10 items-center rounded-lg px-3 text-sm font-semibold text-blue-700 hover:bg-blue-50">Buka modul <i class="fa-solid fa-arrow-right ml-2 text-xs" aria-hidden="true"></i></a>
            </div>
            @if($module->lessons->isNotEmpty())
                <ul class="mt-3 divide-y divide-zinc-100 border-t border-zinc-100">
                    @foreach($module->lessons as $lesson)
                        <li><a href="{{ route('learning.materials.show', $lesson) }}" class="flex min-h-12 items-center justify-between gap-3 py-2 text-sm"><span class="truncate text-zinc-700">{{ $lesson->title }}</span><span class="shrink-0 text-xs text-zinc-400">Buka materi →</span></a></li>
                    @endforeach
                </ul>
            @endif
        </x-ui.panel>
    @empty
        <x-ui.panel>
            <h2 class="font-semibold">Belum ada modul</h2>
            <p class="mt-2 text-sm text-zinc-600">Tambahkan modul pertama untuk mulai mengelompokkan materi.</p>
            <a href="{{ route('learning.modules.create', $path) }}" class="mt-4 inline-flex min-h-11 items-center gap-2 rounded-lg bg-blue-600 px-4 text-sm font-semibold text-white hover:bg-blue-700"><i class="fa-solid fa-plus" aria-hidden="true"></i>Tambah modul</a>
        </x-ui.panel>
    @endforelse
</section>
@endsection
