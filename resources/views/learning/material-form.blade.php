@extends('layouts.app')
@section('title', $lesson ? 'Ubah catatan materi' : 'Catat materi')
@section('page-heading', 'Belajar')
@section('content')
<x-ui.page-heading eyebrow="{{ $path->title }} · {{ $module->title }}" :title="$lesson?->title ?? 'Catat materi baru'" description="Tulis catatan materi dengan format yang nyaman dibaca.">
    <a href="{{ $lesson ? route('learning.materials.show', $lesson) : route('learning.modules.show', [$path, $module]) }}" class="inline-flex min-h-10 items-center text-sm font-medium text-blue-700">← Kembali</a>
</x-ui.page-heading>
<form method="POST" enctype="multipart/form-data" action="{{ $lesson ? route('learning.lessons.update', [$path, $lesson]) : route('learning.lessons.store', $path) }}" class="mx-auto max-w-4xl space-y-4">
    @csrf
    @if($lesson) @method('PATCH') @else <input type="hidden" name="learning_module_id" value="{{ $module->id }}"> @endif
    <x-ui.panel>
        <x-ui.field label="Judul materi" name="title" :value="old('title', $lesson?->title)" required autofocus placeholder="Contoh: Variabel dan tipe data" />
        <div class="mt-5" data-markdown-editor>
            <label for="materials_markdown" class="mb-2 block text-sm font-medium text-zinc-800">Isi catatan</label>
            <div class="mb-2 flex flex-wrap items-center gap-1 rounded-xl border border-zinc-200 bg-zinc-50 p-2" role="toolbar" aria-label="Format catatan">
                <button type="button" data-markdown-action="heading1" aria-label="Judul utama" title="Judul utama" class="grid size-10 place-items-center rounded-lg text-sm font-bold text-zinc-700 hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600">H1</button>
                <button type="button" data-markdown-action="heading2" aria-label="Judul bagian" title="Judul bagian" class="grid size-10 place-items-center rounded-lg text-sm font-bold text-zinc-700 hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600">H2</button>
                <button type="button" data-markdown-action="heading3" aria-label="Subjudul" title="Subjudul" class="grid size-10 place-items-center rounded-lg text-sm font-bold text-zinc-700 hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600">H3</button>
                <button type="button" data-markdown-action="bold" aria-label="Tebal" title="Tebal" class="grid size-10 place-items-center rounded-lg font-bold text-zinc-700 hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600">B</button>
                <button type="button" data-markdown-action="italic" aria-label="Miring" title="Miring" class="grid size-10 place-items-center rounded-lg italic text-zinc-700 hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600">I</button>
                <button type="button" data-markdown-action="strike" aria-label="Coret" title="Coret" class="grid size-10 place-items-center rounded-lg text-zinc-700 line-through hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600">S</button>
                <span class="mx-1 h-6 w-px bg-zinc-200" aria-hidden="true"></span>
                <button type="button" data-markdown-action="unordered-list" aria-label="Daftar" title="Daftar" class="grid size-10 place-items-center rounded-lg text-zinc-700 hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600"><i class="fa-solid fa-list-ul" aria-hidden="true"></i></button>
                <button type="button" data-markdown-action="ordered-list" aria-label="Daftar bernomor" title="Daftar bernomor" class="grid size-10 place-items-center rounded-lg text-zinc-700 hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600"><i class="fa-solid fa-list-ol" aria-hidden="true"></i></button>
                <button type="button" data-markdown-action="checklist" aria-label="Checklist" title="Checklist" class="grid size-10 place-items-center rounded-lg text-zinc-700 hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600"><i class="fa-regular fa-square-check" aria-hidden="true"></i></button>
                <button type="button" data-markdown-action="quote" aria-label="Kutipan" title="Kutipan" class="grid size-10 place-items-center rounded-lg text-zinc-700 hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600"><i class="fa-solid fa-quote-left" aria-hidden="true"></i></button>
                <span class="mx-1 h-6 w-px bg-zinc-200" aria-hidden="true"></span>
                <button type="button" data-markdown-action="inline-code" aria-label="Kode sebaris" title="Kode sebaris" class="grid size-10 place-items-center rounded-lg font-mono text-xs text-zinc-700 hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600">&lt;/&gt;</button>
                <button type="button" data-markdown-action="code-block" aria-label="Blok kode" title="Blok kode" class="grid size-10 place-items-center rounded-lg text-zinc-700 hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600"><i class="fa-solid fa-code" aria-hidden="true"></i></button>
                <button type="button" data-markdown-action="link" aria-label="Tautan" title="Tautan" class="grid size-10 place-items-center rounded-lg text-zinc-700 hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600"><i class="fa-solid fa-link" aria-hidden="true"></i></button>
                <button type="button" data-markdown-action="table" aria-label="Tabel" title="Tabel" class="grid size-10 place-items-center rounded-lg text-zinc-700 hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600"><i class="fa-solid fa-table" aria-hidden="true"></i></button>
                <button type="button" data-markdown-action="divider" aria-label="Garis pemisah" title="Garis pemisah" class="grid size-10 place-items-center rounded-lg text-zinc-700 hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600"><i class="fa-solid fa-minus" aria-hidden="true"></i></button>
                <span class="mx-1 h-6 w-px bg-zinc-200" aria-hidden="true"></span>
                <button type="button" data-markdown-action="undo" aria-label="Urungkan" title="Urungkan" class="grid size-10 place-items-center rounded-lg text-zinc-700 hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i></button>
                <button type="button" data-markdown-action="redo" aria-label="Ulangi" title="Ulangi" class="grid size-10 place-items-center rounded-lg text-zinc-700 hover:bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-600"><i class="fa-solid fa-rotate-right" aria-hidden="true"></i></button>
                <button type="button" data-markdown-action="preview" aria-pressed="false" aria-label="Pratinjau catatan" title="Pratinjau" class="ml-auto inline-flex min-h-10 items-center gap-2 rounded-lg px-3 text-xs font-semibold text-zinc-700 hover:bg-white"><i class="fa-regular fa-eye" aria-hidden="true"></i><span data-preview-label>Pratinjau</span></button>
            </div>
            <textarea id="materials_markdown" name="materials_markdown" rows="22" maxlength="50000" data-markdown-input class="block w-full resize-y rounded-xl border border-zinc-300 bg-white px-4 py-3 font-mono text-sm leading-6 text-zinc-900 shadow-sm placeholder:text-zinc-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" placeholder="Mulai menulis catatan…">{{ old('materials_markdown', $lesson?->materials_markdown) }}</textarea>
            <div data-markdown-preview hidden class="learning-markdown mt-3 min-h-80 max-w-none rounded-xl border border-zinc-200 bg-white px-4 py-3 text-sm leading-7"></div>
            <p class="mt-2 text-xs text-zinc-500">Format Markdown didukung. Gunakan blok kode untuk contoh program.</p>
        </div>
        <details class="mt-5 rounded-xl border border-zinc-200 p-4">
            <summary class="min-h-8 cursor-pointer text-sm font-medium text-zinc-700">Tambahkan referensi atau file <span class="font-normal text-zinc-400">(opsional)</span></summary>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <x-ui.field wrapper-class="sm:col-span-2" label="Tautan referensi" name="reference_url" type="url" :value="old('reference_url', $lesson?->reference_url)" placeholder="https://…" />
                @unless($lesson)
                    <div class="sm:col-span-2"><label for="learning-material-file" class="mb-2 block text-sm font-medium text-zinc-800">Lampirkan file</label><input id="learning-material-file" name="file" type="file" accept=".pdf,.txt,.md,.png,.jpg,.jpeg" class="block min-h-11 w-full rounded-lg border border-zinc-300 bg-white p-2 text-sm text-zinc-700 file:mr-3 file:rounded-md file:border-0 file:bg-zinc-100 file:px-3 file:py-1.5 file:text-sm file:font-medium" /><p class="mt-1 text-xs text-zinc-500">PDF, teks, Markdown, atau gambar · maksimal 10 MB.</p></div>
                @endunless
            </div>
        </details>
        <div class="flex flex-wrap justify-end gap-2 border-t border-zinc-100 pt-4"><a href="{{ $lesson ? route('learning.materials.show', $lesson) : route('learning.modules.show', [$path, $module]) }}" class="inline-flex min-h-11 items-center rounded-lg px-4 text-sm font-medium text-zinc-600 hover:bg-zinc-100">Batal</a><x-ui.button>{{ $lesson ? 'Simpan catatan' : 'Simpan materi' }}</x-ui.button></div>
    </x-ui.panel>
</form>
@endsection
