@extends('layouts.app')
@section('title', $lesson->title)
@section('page-heading', 'Materi')
@section('content')
<x-ui.page-heading eyebrow="{{ $lesson->module->path->title }} · {{ $lesson->module->title }}" :title="$lesson->title" description="Catatan materi pembelajaran.">
    <x-ui.button :href="route('learning.modules.show', [$lesson->module->path, $lesson->module])" variant="secondary"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i>Kembali ke modul</x-ui.button>
    <x-ui.button :href="route('learning.materials.edit', $lesson)"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>Ubah catatan</x-ui.button>
    <form method="POST" action="{{ route('learning.lessons.destroy', [$lesson->module->path, $lesson]) }}" data-confirm="Hapus materi ini beserta semua lampirannya?">
        @csrf @method('DELETE')
        <x-ui.button variant="danger"><i class="fa-regular fa-trash-can" aria-hidden="true"></i>Hapus materi</x-ui.button>
    </form>
</x-ui.page-heading>

<div class="grid min-h-[max(30rem,calc(100svh-20rem))] grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_minmax(19rem,0.34fr)]">
    <x-ui.panel class="flex min-h-80 flex-col">
        @if($lesson->materials_markdown)
            <article class="learning-markdown min-w-0 flex-1 break-words text-sm leading-7 text-[var(--df-ink)]">{!! \Illuminate\Support\Str::markdown($lesson->materials_markdown, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</article>
        @else
            <div class="grid flex-1 place-items-center py-12 text-center">
                <div class="max-w-sm">
                    <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-[var(--df-action-soft)] text-lg text-[var(--df-action)]"><i class="fa-regular fa-note-sticky" aria-hidden="true"></i></span>
                    <h2 class="mt-4 font-semibold text-[var(--df-ink)]">Catatan masih kosong</h2>
                    <p class="mt-2 text-sm leading-6 text-[var(--df-muted)]">Tambahkan ringkasan, konsep penting, atau contoh kode yang ingin kamu simpan.</p>
                    <x-ui.button :href="route('learning.materials.edit', $lesson)" class="mt-4"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>Tulis catatan</x-ui.button>
                </div>
            </div>
        @endif
        @if($lesson->reference_url)
            <a href="{{ $lesson->reference_url }}" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex min-h-11 items-center gap-2 border-t border-[var(--df-edge)] pt-3 text-sm font-semibold text-[var(--df-action)] underline-offset-4 hover:underline focus-visible:rounded focus-visible:outline-2">Buka tautan referensi <i class="fa-solid fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i></a>
        @endif
    </x-ui.panel>

    <x-ui.panel class="flex flex-col">
        <div class="flex items-start justify-between gap-3">
            <div><h2 class="font-semibold text-[var(--df-ink)]">Lampiran</h2><p class="mt-1 text-sm text-[var(--df-muted)]">File untuk materi ini.</p></div>
            <span class="rounded-full bg-[var(--df-surface-muted)] px-2.5 py-1 text-xs font-semibold text-[var(--df-muted)]">{{ $lesson->materials->count() }}</span>
        </div>
        <form method="POST" enctype="multipart/form-data" action="{{ route('learning.materials.store', [$lesson->module->path, $lesson]) }}" class="mt-4 grid gap-3 rounded-xl border border-[var(--df-edge)] bg-[var(--df-canvas)] p-4">
                @csrf
                <label for="material-attachment" class="text-sm font-medium text-[var(--df-ink)]">Pilih file</label>
                <input id="material-attachment" name="file" type="file" accept=".pdf,.txt,.md,.png,.jpg,.jpeg" required class="block min-h-11 w-full min-w-0 rounded-lg border border-[var(--df-edge)] bg-[var(--df-paper)] p-2 text-sm text-[var(--df-muted)] file:mr-3 file:min-h-8 file:cursor-pointer file:rounded-md file:border-0 file:bg-[var(--df-action-soft)] file:px-3 file:py-1 file:text-xs file:font-semibold file:text-[var(--df-action)] hover:border-[var(--df-action)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--df-focus)]">
                <p class="text-xs leading-5 text-[var(--df-muted)]">PDF, teks, Markdown, atau gambar · maksimal 10 MB.</p>
                <x-ui.button class="w-full"><i class="fa-solid fa-arrow-up-from-bracket" aria-hidden="true"></i>Unggah file</x-ui.button>
        </form>
        <ul class="mt-4 grid gap-2">
            @forelse($lesson->materials as $material)
                <li class="flex items-center gap-2 rounded-xl border border-[var(--df-edge)] bg-[var(--df-paper)] p-2">
                    <a href="{{ route('learning.materials.download', $material) }}" class="group flex min-h-12 min-w-0 flex-1 items-center justify-between gap-3 rounded-lg px-1 text-sm text-[var(--df-ink)] transition hover:bg-[var(--df-hover)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--df-focus)]"><span class="flex min-w-0 items-center gap-3"><span class="grid size-9 shrink-0 place-items-center rounded-lg bg-[var(--df-action-soft)] text-[var(--df-action)]"><i class="fa-regular fa-file-lines" aria-hidden="true"></i></span><span class="min-w-0"><span class="block break-words font-medium group-hover:text-[var(--df-action)]">{{ $material->original_name }}</span><span class="mt-0.5 block text-xs text-[var(--df-muted)]">{{ number_format($material->file_size / 1024, 0) }} KB</span></span></span><i class="fa-solid fa-download shrink-0 text-xs text-[var(--df-muted)] group-hover:text-[var(--df-action)]" aria-hidden="true"></i></a>
                    <form method="POST" action="{{ route('learning.materials.destroy', $material) }}" data-confirm="Hapus lampiran {{ $material->original_name }}?">
                        @csrf @method('DELETE')
                        <x-ui.button variant="danger" class="min-h-10 px-3" aria-label="Hapus lampiran {{ $material->original_name }}"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></x-ui.button>
                    </form>
                </li>
            @empty
                <li class="rounded-xl border border-dashed border-[var(--df-edge)] px-4 py-5 text-center text-sm text-[var(--df-muted)]">Belum ada lampiran.</li>
            @endforelse
        </ul>
    </x-ui.panel>
</div>
@endsection
