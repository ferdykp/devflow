@extends('layouts.app')
@section('title', $lesson->title)
@section('page-heading', 'Materi')
@section('content')
<x-ui.page-heading eyebrow="{{ $lesson->module->path->title }} · {{ $lesson->module->title }}" :title="$lesson->title" description="Catatan materi pembelajaran.">
    <a href="{{ route('learning.modules.show', [$lesson->module->path, $lesson->module]) }}" class="inline-flex min-h-10 items-center text-sm font-medium text-blue-700">← Kembali ke modul</a>
    <a href="{{ route('learning.materials.edit', $lesson) }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-blue-600 px-4 text-sm font-semibold text-white hover:bg-blue-700"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>Ubah catatan</a>
</x-ui.page-heading>

<div class="mx-auto max-w-4xl space-y-5">
    <x-ui.panel>
        @if($lesson->materials_markdown)
            <article class="learning-markdown break-words text-sm leading-7 text-zinc-700">{!! \Illuminate\Support\Str::markdown($lesson->materials_markdown, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</article>
        @else
            <p class="text-sm text-zinc-500">Catatan ini belum memiliki isi.</p>
        @endif
        @if($lesson->reference_url)
            <a href="{{ $lesson->reference_url }}" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex min-h-10 items-center gap-2 border-t border-zinc-100 pt-3 text-sm font-medium text-blue-700">Buka tautan referensi <i class="fa-solid fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i></a>
        @endif
    </x-ui.panel>

    <x-ui.panel>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div><h2 class="font-semibold">Lampiran</h2><p class="mt-1 text-xs text-zinc-500">File yang berkaitan dengan materi ini.</p></div>
            <form method="POST" enctype="multipart/form-data" action="{{ route('learning.materials.store', [$lesson->module->path, $lesson]) }}" class="flex flex-wrap items-center gap-2">
                @csrf
                <label class="sr-only" for="material-attachment">Pilih file lampiran</label>
                <input id="material-attachment" name="file" type="file" accept=".pdf,.txt,.md,.png,.jpg,.jpeg" required class="max-w-56 text-xs">
                <button class="min-h-10 rounded-lg bg-zinc-100 px-3 text-xs font-semibold text-zinc-700 hover:bg-zinc-200">Unggah file</button>
            </form>
        </div>
        <ul class="mt-3 divide-y divide-zinc-100">
            @forelse($lesson->materials as $material)
                <li><a href="{{ route('learning.materials.download', $material) }}" class="flex min-h-12 items-center justify-between gap-3 py-2 text-sm text-blue-700"><span class="truncate">{{ $material->original_name }}</span><span class="shrink-0 text-xs text-zinc-500">{{ number_format($material->file_size / 1024, 0) }} KB · Unduh</span></a></li>
            @empty
                <li class="py-3 text-sm text-zinc-500">Belum ada lampiran.</li>
            @endforelse
        </ul>
    </x-ui.panel>
</div>
@endsection
