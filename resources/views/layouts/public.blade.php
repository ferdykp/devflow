<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'Informasi layanan DevFlow.')">
    <meta name="theme-color" content="#111113">
    <title>@yield('title') · DevFlow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Geist+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script>try{const theme=localStorage.getItem('devflow.theme');document.documentElement.dataset.theme=theme==='light'?'light':'dark'}catch{document.documentElement.dataset.theme='dark'}</script>
    <link rel="icon" type="image/svg+xml" href="{{ asset('icons/devflow-mark.svg') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="alternate icon" type="image/png" sizes="192x192" href="{{ asset('icons/icon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-canvas font-sans text-ink antialiased">
    <a href="#konten" class="absolute -top-24 left-4 z-50 rounded-lg bg-surface px-4 py-3 text-sm font-medium shadow-lg focus:top-3">Lewati ke konten</a>
    <header class="sticky top-0 z-40 border-b border-hairline bg-[color-mix(in_srgb,var(--df-canvas)_85%,transparent)] backdrop-blur-xl">
        <div class="mx-auto flex h-16 w-full max-w-6xl items-center justify-between gap-4 px-4 sm:px-6">
            <a href="{{ route('home') }}" aria-label="DevFlow, halaman utama" class="inline-flex min-h-11 items-center gap-2.5 font-semibold tracking-tight text-ink">
                <img src="{{ asset('icons/devflow-mark.svg') }}" alt="" class="size-7 rounded-lg bg-brand">
                <span>DevFlow</span>
            </a>
            <nav aria-label="Navigasi utama" class="flex items-center gap-2 sm:gap-3">
                <button type="button" data-theme-toggle aria-label="Aktifkan tema terang" aria-pressed="true" class="grid size-10 place-items-center rounded-lg text-subtle transition hover:bg-hover hover:text-ink" title="Ubah tema"><i class="fa-solid fa-sun" aria-hidden="true" data-theme-icon></i><span class="sr-only" data-theme-label>Tema terang</span></button>
                <a href="{{ route('home') }}" class="hidden min-h-11 items-center rounded-lg px-3 text-sm font-medium text-subtle hover:text-ink sm:inline-flex">Beranda</a>
                <a href="{{ route('login') }}" class="df-button df-button-primary inline-flex min-h-10 items-center rounded-lg px-3.5 text-sm font-medium">Masuk</a>
            </nav>
        </div>
    </header>

    <main id="konten" class="mx-auto w-full max-w-[900px] px-5 py-12 sm:px-8 sm:py-16">
        @yield('content')
    </main>

    <footer class="border-t border-hairline">
        <div class="mx-auto flex w-full max-w-6xl flex-col gap-4 px-4 py-8 text-sm text-subtle sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <span>© {{ date('Y') }} DevFlow</span>
            <nav aria-label="Informasi layanan" class="flex flex-wrap gap-x-5 gap-y-2">
                <a href="{{ route('privacy') }}" class="hover:text-ink">Kebijakan privasi</a>
                <a href="{{ route('terms') }}" class="hover:text-ink">Syarat layanan</a>
                <a href="mailto:kpferdy@gmail.com" class="hover:text-ink">Hubungi DevFlow</a>
            </nav>
        </div>
    </footer>
</body>

</html>
