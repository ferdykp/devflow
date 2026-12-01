@extends('layouts.app')
@section('title', $path ? 'Ubah topik' : 'Buat topik')
@section('page-heading', 'Belajar')
@section('content')
<x-ui.page-heading eyebrow="{{ $path ? 'Ubah topik pembelajaran' : 'Topik pembelajaran baru' }}" :title="$path?->title ?? 'Buat topik pembelajaran'" description="Beri nama topik. Modul dan materi bisa ditambahkan setelahnya.">
    <x-ui.button :href="$path ? route('learning.paths.show', $path) : route('learning.index')" variant="secondary"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i>Kembali</x-ui.button>
</x-ui.page-heading>
<form method="POST" action="{{ $path ? route('learning.paths.update', $path) : route('learning.paths.store') }}" class="max-w-2xl">
    @csrf
    @if($path) @method('PATCH') @endif
    <x-ui.panel>
        <x-ui.field label="Nama topik" name="title" :value="old('title', $path?->title)" required autofocus placeholder="Contoh: Software Engineering Fundamentals" />
        <div class="mt-4"><x-ui.textarea label="Deskripsi (opsional)" name="description" rows="3" :value="old('description', $path?->description)" placeholder="Gambaran singkat topik ini" /></div>
        <div class="mt-5 flex flex-wrap justify-end gap-2"><x-ui.button :href="$path ? route('learning.paths.show', $path) : route('learning.index')" variant="secondary">Batal</x-ui.button><x-ui.button>{{ $path ? 'Simpan perubahan' : 'Buat topik' }}</x-ui.button></div>
    </x-ui.panel>
</form>
@endsection
