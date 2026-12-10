@extends('layouts.guest')
@section('title', 'Sesi kedaluwarsa')
@section('content')
<section class="w-full max-w-md rounded-2xl border border-hairline bg-surface p-7 shadow-sm"><p class="font-mono text-sm font-semibold text-accent">419 · SESI BERAKHIR</p><h1 class="mt-3 text-2xl font-semibold tracking-tight">Sesi perlu dimuat ulang.</h1><p class="mt-2 text-sm leading-6 text-subtle">Untuk menjaga keamanan, formulir ini tidak dapat dikirim dengan sesi yang lama.</p><button onclick="location.reload()" class="mt-6 min-h-11 rounded-lg df-button-primary px-4 text-sm font-medium">Muat ulang halaman</button></section>
@endsection
