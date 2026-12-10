@extends('layouts.guest')
@section('title', 'Masuk')
@section('content')
    <div
        class="w-full max-w-[440px] rounded-xl border border-hairline bg-surface px-6 py-8 shadow-xs sm:px-9 sm:py-10">
        <h1 class="text-[25px] font-semibold tracking-[-.04em]">Selamat datang kembali</h1>
        <p class="mt-2 text-sm text-subtle">Masuk untuk melanjutkan pekerjaan di DevFlow.</p>
        @include('auth._google-button', ['intent' => 'login'])
        <form action="{{ route('login') }}" method="POST" class="mt-8 space-y-5">@csrf
            <div>
                <label for="email" class="mb-2 block text-sm font-medium">Alamat email</label>
                <input id="email" name="email" type="email" autocomplete="email" autofocus required
                    value="{{ old('email') }}" placeholder="nama@contoh.com"
                    class="w-full min-w-0 rounded-lg border border-hairline bg-surface px-3 py-2.5 text-base leading-6 text-ink shadow-xs outline-none transition-[border-color,box-shadow] duration-150 placeholder:text-zinc-400 focus:ring-3 focus:ring-[color-mix(in_srgb,var(--df-action)_12%,transparent)] disabled:cursor-not-allowed sm:text-sm motion-reduce:transition-none @error('email') @enderror">
                @error('email')
                    <p role="alert" class="mt-1.5 text-xs text-red-600 dark:text-danger">{{ $message }}</p>
                @enderror
                @if (session('pending_email_verification_user_id'))
                    <a href="{{ route('verification.notice') }}" class="mt-2 inline-flex text-xs font-semibold text-accent underline-offset-4 hover:underline">
                        Masukkan kode OTP verifikasi
                    </a>
                @endif
            </div>
            <div>
                <div class="mb-2 flex items-center justify-between gap-3">
                    <label for="password" class="block text-sm font-medium">Kata sandi</label>
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-accent underline-offset-4 hover:underline">Lupa kata sandi?</a>
                </div>

                <div class="relative">
                    <input id="password" name="password" type="password" data-password-input autocomplete="current-password" required
                        placeholder="Masukkan kata sandi"
                        class="w-full min-w-0 rounded-lg border border-hairline bg-surface py-2.5 pl-3 pr-14 text-base leading-6 text-ink shadow-xs outline-none transition-[border-color,box-shadow] duration-150 placeholder:text-zinc-400 focus:ring-3 focus:ring-[color-mix(in_srgb,var(--df-action)_12%,transparent)] disabled:cursor-not-allowed sm:text-sm motion-reduce:transition-none">

                    <button type="button" id="toggle-password" data-toggle-password aria-controls="password" aria-label="Tampilkan kata sandi" aria-pressed="false"
                        title="Tampilkan kata sandi"
                        class="absolute inset-y-0 right-0 grid size-11 place-items-center self-center rounded-lg text-subtle transition-colors focus-visible:outline-2 focus-visible:outline-offset-[-3px] focus-visible:outline-zinc-800">
                        <i data-password-icon class="fa-regular fa-eye" aria-hidden="true"></i>
                    </button>
                </div>

                @error('password')
                    <p role="alert" class="mt-1.5 text-xs text-red-600 dark:text-danger">
                        {{ $message }}
                    </p>
                @enderror

            </div>
            <label class="flex items-center gap-2 text-sm text-subtle"><input name="remember" value="1"
                    type="checkbox" checked class="rounded border-hairline accent-[var(--df-action)]"> Ingat saya</label>
            <x-ui.button class="w-full">Masuk
                <span aria-hidden="true">→</span></x-ui.button>
        </form>
        <p class="mt-7 border-t border-hairline pt-6 text-center text-sm text-subtle">Belum punya akun? <a
                class="font-semibold text-accent underline-offset-4 hover:underline"
                href="{{ route('register') }}">Daftar sekarang</a></p>
    </div>
@endsection
