@extends('layouts.app')
@section('title', $path ? 'Ubah topik' : 'Buat topik')
@section('page-heading', 'Belajar')
@section('content')
<x-ui.page-heading eyebrow="{{ $path ? 'Ubah topik pembelajaran' : 'Topik pembelajaran baru' }}" :title="$path?->title ?? 'Buat topik pembelajaran'" description="Beri nama topik. Modul dan materi bisa ditambahkan setelahnya.">
    <a href="{{ $path ? route('learning.paths.show', $path) : route('learning.index') }}" class="inline-flex min-h-10 items-center text-sm font-medium text-blue-700">← Kembali</a>
</x-ui.page-heading>
<form method="POST" action="{{ $path ? route('learning.paths.update', $path) : route('learning.paths.store') }}" class="max-w-2xl">
    @csrf
    @if($path) @method('PATCH') @endif
    <x-ui.panel>
        <x-ui.field label="Nama topik" name="title" :value="old('title', $path?->title)" required autofocus placeholder="Contoh: Software Engineering Fundamentals" />
        <div class="mt-4"><x-ui.textarea label="Deskripsi (opsional)" name="description" rows="3" :value="old('description', $path?->description)" placeholder="Gambaran singkat topik ini" /></div>
        <div class="mt-5 flex flex-wrap justify-end gap-2"><a href="{{ $path ? route('learning.paths.show', $path) : route('learning.index') }}" class="inline-flex min-h-11 items-center rounded-lg px-4 text-sm font-medium text-zinc-600 hover:bg-zinc-100">Batal</a><x-ui.button>{{ $path ? 'Simpan perubahan' : 'Buat topik' }}</x-ui.button></div>
    </x-ui.panel>
</form>
@endsection
