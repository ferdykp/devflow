@extends('layouts.guest')
@section('title', 'Verifikasi email')
@section('content')
    <div class="w-full max-w-[440px] rounded-xl border border-hairline bg-surface px-6 py-8 shadow-xs sm:px-9 sm:py-10">
        <div class="mb-6 grid size-12 place-items-center rounded-xl bg-brand-soft text-accent" aria-hidden="true">
            <i class="fa-regular fa-envelope text-xl"></i>
        </div>
        <h1 class="text-[25px] font-semibold tracking-[-.04em]">Periksa email Anda</h1>
        <p class="mt-2 text-sm leading-6 text-subtle">
            Kami mengirim kode 6 digit ke <span class="font-semibold text-ink">{{ $user->email }}</span>.
            @if (session('pending_email_verification_purpose') === 'google_login')
                Masukkan kode untuk menyelesaikan login Google. Kode berlaku 10 menit.
            @else
                Masukkan kode untuk menyelesaikan verifikasi akun. Kode berlaku 10 menit.
            @endif
        </p>

        @if (session('status'))
            <p role="status" class="mt-5 rounded-lg border border-emerald-200 dark:border-success-edge bg-emerald-50 dark:bg-success-soft px-3 py-2.5 text-sm text-emerald-800 dark:text-success">{{ session('status') }}</p>
        @endif

        @error('email')
            <p role="alert" class="mt-5 rounded-lg border border-red-200 dark:border-danger-edge bg-red-50 dark:bg-danger-soft px-3 py-2.5 text-sm text-red-700 dark:text-danger">{{ $message }}</p>
        @enderror

        <form action="{{ route('verification.verify') }}" method="POST" class="mt-7 space-y-5">
            @csrf
            <div>
                <label for="code" class="mb-2 block text-sm font-medium">Kode verifikasi</label>
                <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" minlength="6" required autofocus
                    value="{{ old('code') }}" placeholder="000000"
                    class="w-full rounded-lg border border-hairline bg-surface px-4 py-3 text-center font-mono text-2xl tracking-[.45em] text-ink shadow-xs outline-none transition-[border-color,box-shadow] placeholder:text-zinc-300 focus:ring-3 focus:ring-[color-mix(in_srgb,var(--df-action)_12%,transparent)] @error('code') @enderror">
                @error('code')
                    <p role="alert" class="mt-2 text-xs text-red-600 dark:text-danger">{{ $message }}</p>
                @enderror
            </div>
            <x-ui.button class="w-full">Verifikasi email <span aria-hidden="true">→</span></x-ui.button>
        </form>

        <form action="{{ route('verification.send') }}" method="POST" class="mt-5 text-center">
            @csrf
            <p class="text-sm text-subtle">Belum menerima email?</p>
            <button type="submit" class="mt-1 text-sm font-semibold text-accent underline-offset-4 hover:underline">Kirim kode baru</button>
        </form>

        @if (session('pending_email_verification_can_cancel'))
            <form action="{{ route('verification.restart') }}" method="POST" class="mt-7 border-t border-hairline pt-6 text-center">
                @csrf
                <p class="text-sm text-subtle">Salah alamat email?</p>
                <button type="submit" class="mt-1 text-sm font-semibold text-accent underline-offset-4 hover:underline">Batalkan dan gunakan email lain</button>
            </form>
        @endif
    </div>
@endsection
