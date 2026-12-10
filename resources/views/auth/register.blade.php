@extends('layouts.guest')
@section('title', 'Buat akun')
@section('content')
<div class="w-full max-w-[440px] rounded-xl border border-hairline bg-surface px-6 py-8 shadow-xs sm:px-9 sm:py-10">
    <h1 class="text-[25px] font-semibold tracking-[-.04em]">Buat akun baru</h1>
    <p class="mt-2 text-sm text-subtle">Mulai kelola proyekmu di sini.</p>
    @if (session('status'))
        <p role="status" class="mt-5 rounded-lg border border-emerald-200 dark:border-success-edge bg-emerald-50 dark:bg-success-soft px-3 py-2.5 text-sm text-emerald-800 dark:text-success">{{ session('status') }}</p>
    @endif
    @include('auth._google-button', ['intent' => 'register'])
    <form action="{{ route('register') }}" method="POST" class="mt-8 space-y-5">@csrf
        <div>
            <label for="name" class="mb-2 block text-sm font-medium">Nama lengkap</label>
            <input id="name" name="name" type="text" autocomplete="name" required value="{{ old('name') }}" placeholder="Nama lengkapmu" class="w-full min-w-0 rounded-lg border border-hairline bg-surface px-3 py-2.5 text-base leading-6 text-ink shadow-xs outline-none transition-[border-color,box-shadow] duration-150 placeholder:text-zinc-400 focus:ring-3 focus:ring-[color-mix(in_srgb,var(--df-action)_12%,transparent)] disabled:cursor-not-allowed sm:text-sm motion-reduce:transition-none">
            @error('name')<p role="alert" class="mt-1.5 text-xs text-red-600 dark:text-danger">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="email" class="mb-2 block text-sm font-medium">Alamat email</label>
            <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" placeholder="nama@contoh.com" class="w-full min-w-0 rounded-lg border border-hairline bg-surface px-3 py-2.5 text-base leading-6 text-ink shadow-xs outline-none transition-[border-color,box-shadow] duration-150 placeholder:text-zinc-400 focus:ring-3 focus:ring-[color-mix(in_srgb,var(--df-action)_12%,transparent)] disabled:cursor-not-allowed sm:text-sm motion-reduce:transition-none">
            @error('email')<p role="alert" class="mt-1.5 text-xs text-red-600 dark:text-danger">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password" class="mb-2 block text-sm font-medium">Kata sandi</label>
            <div class="relative">
                <input id="password" name="password" type="password" data-password-input autocomplete="new-password" minlength="8" required placeholder="Minimal 8 karakter" class="w-full min-w-0 rounded-lg border border-hairline bg-surface py-2.5 pl-3 pr-14 text-base leading-6 text-ink shadow-xs outline-none transition-[border-color,box-shadow] duration-150 placeholder:text-zinc-400 focus:ring-3 focus:ring-[color-mix(in_srgb,var(--df-action)_12%,transparent)] disabled:cursor-not-allowed sm:text-sm motion-reduce:transition-none">
                <button type="button" data-toggle-password aria-controls="password" aria-label="Tampilkan kata sandi" aria-pressed="false" title="Tampilkan kata sandi" class="absolute inset-y-0 right-0 grid size-11 place-items-center self-center rounded-lg text-subtle transition-colors focus-visible:outline-2 focus-visible:outline-offset-[-3px] focus-visible:outline-zinc-800">
                    <i data-password-icon class="fa-regular fa-eye" aria-hidden="true"></i>
                </button>
            </div>
            @error('password')<p role="alert" class="mt-1.5 text-xs text-red-600 dark:text-danger">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password_confirmation" class="mb-2 block text-sm font-medium">Ulangi kata sandi</label>
            <div class="relative">
                <input id="password_confirmation" name="password_confirmation" type="password" data-password-input autocomplete="new-password" minlength="8" required placeholder="Ulangi kata sandi" class="w-full min-w-0 rounded-lg border border-hairline bg-surface py-2.5 pl-3 pr-14 text-base leading-6 text-ink shadow-xs outline-none transition-[border-color,box-shadow] duration-150 placeholder:text-zinc-400 focus:ring-3 focus:ring-[color-mix(in_srgb,var(--df-action)_12%,transparent)] disabled:cursor-not-allowed sm:text-sm motion-reduce:transition-none">
                <button type="button" data-toggle-password aria-controls="password_confirmation" aria-label="Tampilkan kata sandi" aria-pressed="false" title="Tampilkan kata sandi" class="absolute inset-y-0 right-0 grid size-11 place-items-center self-center rounded-lg text-subtle transition-colors focus-visible:outline-2 focus-visible:outline-offset-[-3px] focus-visible:outline-zinc-800">
                    <i data-password-icon class="fa-regular fa-eye" aria-hidden="true"></i>
                </button>
            </div>
            <p data-password-match role="status" aria-live="polite" class="mt-1.5 text-xs text-subtle">Isi kedua kata sandi untuk memastikan kecocokannya.</p>
        </div>
        <x-ui.button class="w-full">Buat akun <span aria-hidden="true">→</span></x-ui.button>
    </form>
    <p class="mt-7 border-t border-hairline pt-6 text-center text-sm text-subtle">Sudah punya akun? <a class="font-semibold text-accent underline-offset-4 hover:underline" href="{{ route('login') }}">Masuk</a></p>
</div>
@endsection
