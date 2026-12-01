@extends('layouts.app')
@section('title', $module ? 'Ubah modul' : 'Tambah modul')
@section('page-heading', 'Belajar')
@section('content')
<x-ui.page-heading eyebrow="{{ $path->title }}" :title="$module?->title ?? 'Tambah modul'" description="Modul mengelompokkan catatan materi dalam satu topik.">
    <x-ui.button :href="$module ? route('learning.modules.show', [$path, $module]) : route('learning.paths.show', $path)" variant="secondary"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i>Kembali</x-ui.button>
</x-ui.page-heading>
<form method="POST" action="{{ $module ? route('learning.modules.update', [$path, $module]) : route('learning.modules.store', $path) }}" class="max-w-2xl">
    @csrf
    @if($module) @method('PATCH') @endif
    <x-ui.panel>
        <x-ui.field label="Nama modul" name="title" :value="old('title', $module?->title)" required autofocus placeholder="Contoh: Programming Fundamentals" />
        <div class="mt-5 flex flex-wrap justify-end gap-2"><x-ui.button :href="$module ? route('learning.modules.show', [$path, $module]) : route('learning.paths.show', $path)" variant="secondary">Batal</x-ui.button><x-ui.button>{{ $module ? 'Simpan perubahan' : 'Tambah modul' }}</x-ui.button></div>
    </x-ui.panel>
</form>
@endsection
