@extends('layouts.app')
@section('title', $module->title)
@section('page-heading', 'Modul pembelajaran')
@section('content')
<x-ui.page-heading eyebrow="{{ $path->title }}" :title="$module->title" description="Catatan materi dalam modul ini.">
    <a href="{{ route('learning.paths.show', $path) }}" class="inline-flex min-h-10 items-center text-sm font-medium text-blue-700">← Kembali ke topik</a>
    <a href="{{ route('learning.modules.edit', [$path, $module]) }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-zinc-200 bg-white px-4 text-sm font-semibold text-zinc-700 hover:bg-zinc-50"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>Ubah modul</a>
    <a href="{{ route('learning.materials.create', [$path, $module]) }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-blue-600 px-4 text-sm font-semibold text-white hover:bg-blue-700"><i class="fa-solid fa-plus" aria-hidden="true"></i>Catat materi</a>
</x-ui.page-heading>

<x-ui.panel>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div><h2 class="font-semibold">Materi</h2><p class="mt-1 text-sm text-zinc-500">{{ $module->lessons->count() }} catatan</p></div>
        @if($module->lessons->isNotEmpty())
            <a href="{{ route('learning.materials.create', [$path, $module]) }}" class="inline-flex min-h-10 items-center gap-2 rounded-lg px-3 text-sm font-semibold text-blue-700 hover:bg-blue-50"><i class="fa-solid fa-plus" aria-hidden="true"></i>Catat materi</a>
        @endif
    </div>
    <ul class="mt-3 divide-y divide-zinc-100">
        @forelse($module->lessons as $lesson)
            <li><a href="{{ route('learning.materials.show', $lesson) }}" class="flex min-h-14 items-center justify-between gap-3 py-3"><span class="min-w-0"><span class="block truncate font-medium text-zinc-900">{{ $lesson->title }}</span><span class="mt-1 block text-xs text-zinc-500">{{ $lesson->materials_markdown ? \Illuminate\Support\Str::limit(strip_tags($lesson->materials_markdown), 120) : 'Belum ada isi catatan' }}</span></span><i class="fa-solid fa-chevron-right shrink-0 text-xs text-zinc-400" aria-hidden="true"></i></a></li>
        @empty
            <li class="py-6 text-center"><p class="text-sm text-zinc-500">Belum ada materi di modul ini.</p><a href="{{ route('learning.materials.create', [$path, $module]) }}" class="mt-3 inline-flex min-h-10 items-center rounded-lg bg-blue-50 px-3 text-sm font-semibold text-blue-700 hover:bg-blue-100">Catat materi pertama</a></li>
        @endforelse
    </ul>
</x-ui.panel>
@endsection
