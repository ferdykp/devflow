@extends('layouts.app')
@section('title', 'Belajar')
@section('page-heading', 'Belajar')
@section('content')
<x-ui.page-heading title="Catatan pembelajaran" description="Susun topik, kelompokkan modul, lalu catat materi yang ingin kamu pelajari.">
    <a href="{{ route('learning.topics.create') }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-blue-600 px-4 text-sm font-semibold text-white hover:bg-blue-700"><i class="fa-solid fa-plus" aria-hidden="true"></i>Buat topik</a>
</x-ui.page-heading>

<section class="space-y-4" aria-label="Daftar topik pembelajaran">
    @forelse($paths as $path)
        <x-ui.panel>
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="min-w-0">
                    <h2 class="text-lg font-semibold"><a href="{{ route('learning.paths.show', $path) }}" class="hover:text-blue-700">{{ $path->title }}</a></h2>
                    @if($path->description)<p class="mt-2 whitespace-pre-wrap text-sm text-zinc-600">{{ $path->description }}</p>@endif
                    <p class="mt-2 text-xs text-zinc-500">{{ $path->modules->count() }} modul · {{ $path->modules->sum(fn ($module) => $module->lessons->count()) }} materi</p>
                </div>
                <a href="{{ route('learning.paths.show', $path) }}" class="inline-flex min-h-10 items-center gap-2 rounded-lg px-3 text-sm font-semibold text-blue-700 hover:bg-blue-50">Buka topik <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
            </div>
        </x-ui.panel>
    @empty
        <x-ui.panel>
            <div class="max-w-xl">
                <span class="grid size-11 place-items-center rounded-xl bg-blue-50 text-blue-700"><i class="fa-solid fa-book-open" aria-hidden="true"></i></span>
                <h2 class="mt-4 font-semibold">Belum ada topik pembelajaran</h2>
                <p class="mt-2 text-sm leading-6 text-zinc-600">Mulai dari satu topik. Kamu bisa menambahkan modul dan beberapa materi di dalam setiap modul.</p>
                <a href="{{ route('learning.topics.create') }}" class="mt-4 inline-flex min-h-11 items-center gap-2 rounded-lg bg-blue-600 px-4 text-sm font-semibold text-white hover:bg-blue-700"><i class="fa-solid fa-plus" aria-hidden="true"></i>Buat topik pertama</a>
            </div>
        </x-ui.panel>
    @endforelse
</section>
@endsection
