@extends('layouts.app')
@section('title', $lesson ? 'Ubah catatan materi' : 'Catat materi')
@section('page-heading', 'Belajar')
@section('content')
<x-ui.page-heading eyebrow="{{ $path->title }} · {{ $module->title }}" :title="$lesson?->title ?? 'Catat materi baru'" description="Tulis catatan materi dengan format yang nyaman dibaca.">
    <x-ui.button :href="$lesson ? route('learning.materials.show', $lesson) : route('learning.modules.show', [$path, $module])" variant="secondary"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i>Kembali</x-ui.button>
</x-ui.page-heading>
<form method="POST" enctype="multipart/form-data" action="{{ $lesson ? route('learning.lessons.update', [$path, $lesson]) : route('learning.lessons.store', $path) }}" class="mx-auto max-w-4xl space-y-4">
    @csrf
    @if($lesson) @method('PATCH') @else <input type="hidden" name="learning_module_id" value="{{ $module->id }}"> @endif
    <x-ui.panel>
        <x-ui.field label="Judul materi" name="title" :value="old('title', $lesson?->title)" required autofocus placeholder="Contoh: Variabel dan tipe data" />
        <div class="mt-5" data-markdown-editor>
            <label for="materials_markdown" class="mb-2 block text-sm font-medium text-ink">Isi catatan</label>
            <div class="mb-2 flex flex-wrap items-center gap-1 rounded-xl border border-hairline bg-sunken p-2" role="toolbar" aria-label="Format catatan">
                <button type="button" data-markdown-action="heading1" aria-label="Judul utama" title="Judul utama" class="grid size-10 place-items-center rounded-lg text-sm font-bold text-subtle hover:bg-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--df-focus)]">H1</button>
                <button type="button" data-markdown-action="heading2" aria-label="Judul bagian" title="Judul bagian" class="grid size-10 place-items-center rounded-lg text-sm font-bold text-subtle hover:bg-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--df-focus)]">H2</button>
                <button type="button" data-markdown-action="heading3" aria-label="Subjudul" title="Subjudul" class="grid size-10 place-items-center rounded-lg text-sm font-bold text-subtle hover:bg-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--df-focus)]">H3</button>
                <button type="button" data-markdown-action="bold" aria-label="Tebal" title="Tebal" class="grid size-10 place-items-center rounded-lg font-bold text-subtle hover:bg-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--df-focus)]">B</button>
                <button type="button" data-markdown-action="italic" aria-label="Miring" title="Miring" class="grid size-10 place-items-center rounded-lg italic text-subtle hover:bg-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--df-focus)]">I</button>
                <button type="button" data-markdown-action="strike" aria-label="Coret" title="Coret" class="grid size-10 place-items-center rounded-lg text-subtle line-through hover:bg-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--df-focus)]">S</button>
                <span class="mx-1 h-6 w-px bg-surface-muted" aria-hidden="true"></span>
                <button type="button" data-markdown-action="unordered-list" aria-label="Daftar" title="Daftar" class="grid size-10 place-items-center rounded-lg text-subtle hover:bg-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--df-focus)]"><i class="fa-solid fa-list-ul" aria-hidden="true"></i></button>
                <button type="button" data-markdown-action="ordered-list" aria-label="Daftar bernomor" title="Daftar bernomor" class="grid size-10 place-items-center rounded-lg text-subtle hover:bg-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--df-focus)]"><i class="fa-solid fa-list-ol" aria-hidden="true"></i></button>
                <button type="button" data-markdown-action="checklist" aria-label="Checklist" title="Checklist" class="grid size-10 place-items-center rounded-lg text-subtle hover:bg-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--df-focus)]"><i class="fa-regular fa-square-check" aria-hidden="true"></i></button>
                <button type="button" data-markdown-action="quote" aria-label="Kutipan" title="Kutipan" class="grid size-10 place-items-center rounded-lg text-subtle hover:bg-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--df-focus)]"><i class="fa-solid fa-quote-left" aria-hidden="true"></i></button>
                <span class="mx-1 h-6 w-px bg-surface-muted" aria-hidden="true"></span>
                <button type="button" data-markdown-action="inline-code" aria-label="Kode sebaris" title="Kode sebaris" class="grid size-10 place-items-center rounded-lg font-mono text-xs text-subtle hover:bg-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--df-focus)]">&lt;/&gt;</button>
                <button type="button" data-markdown-action="code-block" aria-label="Blok kode" title="Blok kode" class="grid size-10 place-items-center rounded-lg text-subtle hover:bg-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--df-focus)]"><i class="fa-solid fa-code" aria-hidden="true"></i></button>
                <button type="button" data-markdown-action="link" aria-label="Tautan" title="Tautan" class="grid size-10 place-items-center rounded-lg text-subtle hover:bg-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--df-focus)]"><i class="fa-solid fa-link" aria-hidden="true"></i></button>
                <button type="button" data-markdown-action="table" aria-label="Tabel" title="Tabel" class="grid size-10 place-items-center rounded-lg text-subtle hover:bg-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--df-focus)]"><i class="fa-solid fa-table" aria-hidden="true"></i></button>
                <button type="button" data-markdown-action="divider" aria-label="Garis pemisah" title="Garis pemisah" class="grid size-10 place-items-center rounded-lg text-subtle hover:bg-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--df-focus)]"><i class="fa-solid fa-minus" aria-hidden="true"></i></button>
                <span class="mx-1 h-6 w-px bg-surface-muted" aria-hidden="true"></span>
                <button type="button" data-markdown-action="undo" aria-label="Urungkan" title="Urungkan" class="grid size-10 place-items-center rounded-lg text-subtle hover:bg-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--df-focus)]"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i></button>
                <button type="button" data-markdown-action="redo" aria-label="Ulangi" title="Ulangi" class="grid size-10 place-items-center rounded-lg text-subtle hover:bg-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--df-focus)]"><i class="fa-solid fa-rotate-right" aria-hidden="true"></i></button>
                <button type="button" data-markdown-action="preview" aria-pressed="false" aria-label="Pratinjau catatan" title="Pratinjau" class="ml-auto inline-flex min-h-10 items-center gap-2 rounded-lg px-3 text-xs font-semibold text-subtle hover:bg-hover"><i class="fa-regular fa-eye" aria-hidden="true"></i><span data-preview-label>Pratinjau</span></button>
            </div>
            <textarea id="materials_markdown" name="materials_markdown" rows="22" maxlength="50000" data-markdown-input class="block w-full resize-y rounded-xl border border-hairline bg-surface px-4 py-3 font-mono text-sm leading-6 text-ink shadow-sm placeholder:text-zinc-400 focus:border-brand focus:outline-none focus:ring-2 focus:ring-[color-mix(in_srgb,var(--df-action)_12%,transparent)]" placeholder="Mulai menulis catatan…">{{ old('materials_markdown', $lesson?->materials_markdown) }}</textarea>
            <div data-markdown-preview hidden class="learning-markdown mt-3 min-h-80 max-w-none rounded-xl border border-hairline bg-surface px-4 py-3 text-sm leading-7"></div>
            <p class="mt-2 text-xs text-subtle">Format Markdown didukung. Gunakan blok kode untuk contoh program.</p>
        </div>
        <details class="mt-5 rounded-xl border border-hairline p-4">
            <summary class="min-h-8 cursor-pointer text-sm font-medium text-subtle">Tambahkan referensi atau file <span class="font-normal text-subtle">(opsional)</span></summary>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <x-ui.field wrapper-class="sm:col-span-2" label="Tautan referensi" name="reference_url" type="url" :value="old('reference_url', $lesson?->reference_url)" placeholder="https://…" />
                @unless($lesson)
                    <div class="sm:col-span-2"><label for="learning-material-file" class="mb-2 block text-sm font-medium text-ink">Lampirkan file</label><input id="learning-material-file" name="file" type="file" accept=".pdf,.txt,.md,.png,.jpg,.jpeg" class="block min-h-11 w-full rounded-lg border border-hairline bg-surface p-2 text-sm text-subtle file:mr-3 file:rounded-md file:border-0 file:bg-surface-muted file:text-ink file:px-3 file:py-1.5 file:text-sm file:font-medium" /><p class="mt-1 text-xs text-subtle">PDF, teks, Markdown, atau gambar · maksimal 10 MB.</p></div>
                @endunless
            </div>
        </details>
        <div class="flex flex-wrap justify-end gap-2 border-t border-[var(--df-edge)] pt-4"><x-ui.button :href="$lesson ? route('learning.materials.show', $lesson) : route('learning.modules.show', [$path, $module])" variant="secondary">Batal</x-ui.button><x-ui.button>{{ $lesson ? 'Simpan catatan' : 'Simpan materi' }}</x-ui.button></div>
    </x-ui.panel>
</form>
@endsection
