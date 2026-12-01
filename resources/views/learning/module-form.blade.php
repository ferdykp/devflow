@extends('layouts.app')
@section('title', $module ? 'Ubah modul' : 'Tambah modul')
@section('page-heading', 'Belajar')
@section('content')
<x-ui.page-heading eyebrow="{{ $path->title }}" :title="$module?->title ?? 'Tambah modul'" description="Modul mengelompokkan catatan materi dalam satu topik.">
    <a href="{{ $module ? route('learning.modules.show', [$path, $module]) : route('learning.paths.show', $path) }}" class="inline-flex min-h-10 items-center text-sm font-medium text-blue-700">← Kembali</a>
</x-ui.page-heading>
<form method="POST" action="{{ $module ? route('learning.modules.update', [$path, $module]) : route('learning.modules.store', $path) }}" class="max-w-2xl">
    @csrf
    @if($module) @method('PATCH') @endif
    <x-ui.panel>
        <x-ui.field label="Nama modul" name="title" :value="old('title', $module?->title)" required autofocus placeholder="Contoh: Programming Fundamentals" />
        <div class="mt-5 flex flex-wrap justify-end gap-2"><a href="{{ $module ? route('learning.modules.show', [$path, $module]) : route('learning.paths.show', $path) }}" class="inline-flex min-h-11 items-center rounded-lg px-4 text-sm font-medium text-zinc-600 hover:bg-zinc-100">Batal</a><x-ui.button>{{ $module ? 'Simpan perubahan' : 'Tambah modul' }}</x-ui.button></div>
    </x-ui.panel>
</form>
@endsection
