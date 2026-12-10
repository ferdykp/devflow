<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111113">
    <meta name="description" content="DevFlow menyatukan tugas, proyek, kalender, rutinitas, dan belajar dalam satu ruang kerja yang tenang untuk developer.">
    <title>DevFlow — Kerja fokus, tumbuh konsisten</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('icons/devflow-mark.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Geist+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script>
        try {
            const theme = localStorage.getItem('devflow.theme');
            document.documentElement.dataset.theme = theme === 'light' ? 'light' : 'dark'
        } catch {
            document.documentElement.dataset.theme = 'dark'
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen overflow-x-hidden bg-canvas font-sans text-ink antialiased">
    <a href="#konten" class="absolute -top-24 left-4 z-50 rounded-lg bg-surface px-4 py-3 text-sm font-medium shadow-lg focus:top-4">Lewati ke konten</a>

    <header class="sticky top-0 z-40 border-b border-hairline bg-[color-mix(in_srgb,var(--df-canvas)_85%,transparent)] backdrop-blur-xl">
        <div class="mx-auto flex h-16 w-full max-w-6xl items-center justify-between gap-3 px-4 sm:px-6">
            <a href="{{ route('home') }}" aria-label="DevFlow, halaman utama" class="inline-flex min-h-11 shrink-0 items-center gap-2.5 font-semibold tracking-tight">
                <img src="{{ asset('icons/devflow-mark.svg') }}" alt="" class="size-7 rounded-lg bg-brand">
                <span>DevFlow</span>
            </a>
            <nav aria-label="Navigasi utama" class="hidden items-center gap-1 md:flex">
                <a href="#fitur" class="inline-flex min-h-10 items-center rounded-lg px-3 text-sm text-subtle hover:text-ink">Fitur</a>
                <a href="#alur" class="inline-flex min-h-10 items-center rounded-lg px-3 text-sm text-subtle hover:text-ink">Alur kerja</a>
                <a href="#tim" class="inline-flex min-h-10 items-center rounded-lg px-3 text-sm text-subtle hover:text-ink">Untuk tim</a>
            </nav>
            <nav aria-label="Akun" class="flex items-center gap-1.5 sm:gap-2">
                <button type="button" data-theme-toggle aria-label="Aktifkan tema terang" aria-pressed="true" title="Ubah tema" class="grid size-10 shrink-0 place-items-center rounded-lg text-subtle hover:bg-hover hover:text-ink"><i class="fa-solid fa-sun text-sm" aria-hidden="true" data-theme-icon></i><span class="sr-only" data-theme-label>Tema terang</span></button>
                @auth
                    <a href="{{ route('dashboard') }}" class="df-button df-button-primary inline-flex min-h-10 items-center gap-2 rounded-lg px-3.5 text-sm font-medium">Buka workspace <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
                @else
                    <a href="{{ route('login') }}" class="hidden min-h-10 items-center rounded-lg px-3 text-sm font-medium text-subtle hover:text-ink min-[420px]:inline-flex">Masuk</a>
                    <a href="{{ route('register') }}" class="df-button df-button-primary inline-flex min-h-10 items-center gap-2 rounded-lg px-3.5 text-sm font-medium">Mulai gratis</a>
                @endauth
            </nav>
        </div>
    </header>

    <main id="konten">
        {{-- Hero --}}
        <section aria-labelledby="hero-title" class="relative overflow-hidden">
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 -z-0 h-[560px] bg-[radial-gradient(60%_60%_at_50%_0%,color-mix(in_srgb,var(--df-action)_14%,transparent),transparent_70%)]"></div>
            <div class="relative mx-auto max-w-6xl px-4 pb-16 pt-16 text-center sm:px-6 sm:pt-24">
                <p class="mx-auto inline-flex items-center gap-2 rounded-full border border-hairline bg-surface px-3 py-1.5 text-xs font-medium text-subtle">
                    <span class="size-1.5 rounded-full bg-brand" aria-hidden="true"></span>Satu ruang kerja untuk developer dan timnya
                </p>
                <h1 id="hero-title" class="mx-auto mt-6 max-w-3xl text-[clamp(2.5rem,6vw,4.5rem)] font-semibold leading-[1.02] tracking-[-0.045em] text-balance">Kerja fokus.<br><span class="text-subtle">Tumbuh konsisten.</span></h1>
                <p class="mx-auto mt-6 max-w-xl text-lg leading-relaxed text-subtle">Tugas, proyek, kalender, rutinitas, dan belajar tersusun dalam satu tempat. Buka DevFlow, lihat tiga hal terpenting hari ini, lalu mulai.</p>
                <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="df-button df-button-primary inline-flex min-h-12 items-center gap-2 rounded-lg px-5 text-[15px] font-medium">Buka workspace <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
                    @else
                        <a href="{{ route('register') }}" class="df-button df-button-primary inline-flex min-h-12 items-center gap-2 rounded-lg px-5 text-[15px] font-medium">Mulai dengan DevFlow <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
                        <a href="{{ route('login') }}" class="df-button df-button-secondary inline-flex min-h-12 items-center rounded-lg px-5 text-[15px] font-medium">Saya sudah punya akun</a>
                    @endauth
                </div>
                <ul class="mt-6 flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-[13px] text-subtle">
                    <li class="inline-flex items-center gap-1.5"><i class="fa-solid fa-check text-[11px] text-success" aria-hidden="true"></i>Gratis untuk mulai</li>
                    <li class="inline-flex items-center gap-1.5"><i class="fa-solid fa-check text-[11px] text-success" aria-hidden="true"></i>Tema terang dan gelap</li>
                    <li class="inline-flex items-center gap-1.5"><i class="fa-solid fa-check text-[11px] text-success" aria-hidden="true"></i>Bahasa Indonesia</li>
                </ul>
            </div>

            {{-- Product preview --}}
            <div class="relative mx-auto max-w-6xl px-4 pb-20 sm:px-6">
                <figure class="overflow-hidden rounded-2xl border border-hairline bg-surface shadow-[0_1px_2px_rgb(var(--df-shadow)/6%),0_30px_80px_-20px_rgb(var(--df-shadow)/25%)]" aria-label="Contoh tampilan halaman Hari ini di DevFlow">
                    <div class="flex h-10 items-center gap-2 border-b border-hairline px-4" aria-hidden="true">
                        <span class="size-2.5 rounded-full bg-hairline"></span><span class="size-2.5 rounded-full bg-hairline"></span><span class="size-2.5 rounded-full bg-hairline"></span>
                        <span class="mx-auto hidden rounded-md bg-sunken px-3 py-1 text-[11px] text-subtle sm:block">DevFlow · Hari ini</span>
                    </div>
                    <div class="grid text-left md:grid-cols-[200px_minmax(0,1fr)]" aria-hidden="true">
                        <div class="hidden flex-col gap-0.5 border-r border-hairline bg-[var(--df-sidebar)] p-3 text-[13px] md:flex">
                            <span class="mb-2 flex items-center gap-2 px-2 py-1.5 font-semibold"><img src="{{ asset('icons/devflow-mark.svg') }}" alt="" class="size-5 rounded-md bg-brand">DevFlow</span>
                            <span class="flex items-center gap-2.5 rounded-md bg-surface px-2 py-1.5 font-medium shadow-xs ring-1 ring-hairline"><i class="fa-solid fa-sun w-4 text-center text-accent"></i>Hari ini</span>
                            <span class="flex items-center gap-2.5 px-2 py-1.5 text-subtle"><i class="fa-solid fa-list-check w-4 text-center"></i>Tugas</span>
                            <span class="flex items-center gap-2.5 px-2 py-1.5 text-subtle"><i class="fa-solid fa-layer-group w-4 text-center"></i>Proyek &amp; tim</span>
                            <span class="flex items-center gap-2.5 px-2 py-1.5 text-subtle"><i class="fa-solid fa-calendar-days w-4 text-center"></i>Kalender</span>
                            <span class="mt-3 px-2 text-[11px] text-subtle">Tumbuh &amp; tinjau</span>
                            <span class="flex items-center gap-2.5 px-2 py-1.5 text-subtle"><i class="fa-solid fa-repeat w-4 text-center"></i>Rutinitas</span>
                            <span class="flex items-center gap-2.5 px-2 py-1.5 text-subtle"><i class="fa-solid fa-graduation-cap w-4 text-center"></i>Belajar</span>
                            <span class="flex items-center gap-2.5 px-2 py-1.5 text-subtle"><i class="fa-solid fa-chart-simple w-4 text-center"></i>Review mingguan</span>
                        </div>
                        <div class="p-5 sm:p-8">
                            <p class="text-xs text-subtle">{{ now()->locale('id')->isoFormat('dddd, D MMMM') }}</p>
                            <p class="mt-1 text-2xl font-semibold tracking-tight">Selamat pagi.</p>
                            <p class="mt-1 text-sm text-subtle">3 fokus · 1 agenda · 2j 30m terencana</p>
                            <div class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1.5fr)_minmax(0,1fr)]">
                                <div>
                                    <p class="mb-2 text-xs font-medium text-subtle">Prioritas hari ini · 3/3</p>
                                    <div class="divide-y divide-hairline overflow-hidden rounded-xl border border-hairline">
                                        @foreach([['Rapikan alur deployment', 'DevFlow', '45m', true], ['Review pull request tim', 'Tim produk', '30m', true], ['Latihan relasi Eloquent', 'Belajar', '1j', false]] as [$title, $context, $estimate, $isHigh])
                                            <div class="flex items-center gap-3 px-4 py-3">
                                                <span class="size-4 shrink-0 rounded-full border-[1.5px] border-subtle/60"></span>
                                                <span class="min-w-0 flex-1"><span class="block truncate text-sm font-medium">{{ $title }}</span><span class="block text-xs text-subtle">{{ $context }}</span></span>
                                                @if($isHigh)<span class="hidden rounded-md bg-red-50 px-1.5 py-0.5 text-[11px] font-medium text-red-700 dark:bg-danger-soft dark:text-danger sm:inline">Tinggi</span>@endif
                                                <span class="w-8 text-right font-mono text-xs text-subtle">{{ $estimate }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div>
                                    <p class="mb-2 text-xs font-medium text-subtle">Jadwal</p>
                                    <div class="mb-3 h-1 rounded-full bg-sunken"><div class="h-1 w-1/3 rounded-full bg-brand"></div></div>
                                    <div class="space-y-1.5">
                                        <div class="grid grid-cols-[40px_1fr] gap-2"><span class="pt-2 font-mono text-[11px] text-subtle">09:00</span><span class="rounded-lg bg-brand-soft px-3 py-2 text-xs text-accent"><b class="font-medium">Blok fokus</b><br>Rapikan alur deployment</span></div>
                                        <div class="grid grid-cols-[40px_1fr] gap-2"><span class="pt-2 font-mono text-[11px] text-subtle">13:00</span><span class="rounded-lg bg-amber-50 px-3 py-2 text-xs text-amber-800 dark:bg-warning-soft dark:text-warning"><b class="font-medium">Sinkron tim</b><br>Agenda · 30 menit</span></div>
                                        <div class="grid grid-cols-[40px_1fr] gap-2"><span class="pt-2 font-mono text-[11px] text-subtle">19:00</span><span class="rounded-lg bg-emerald-50 px-3 py-2 text-xs text-emerald-800 dark:bg-success-soft dark:text-success"><b class="font-medium">Belajar backend</b><br>Rutinitas · 30 menit</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </figure>
            </div>
        </section>

        {{-- Daily flow --}}
        <section id="alur" aria-labelledby="flow-title" class="scroll-mt-20 border-t border-hairline">
            <div class="mx-auto max-w-6xl px-4 py-20 sm:px-6">
                <div class="max-w-2xl">
                    <p class="text-sm font-medium text-accent">Alur kerja</p>
                    <h2 id="flow-title" class="mt-2 text-[clamp(1.75rem,3.5vw,2.5rem)] font-semibold leading-tight tracking-[-0.035em]">Satu ritme yang sama, setiap hari.</h2>
                    <p class="mt-4 text-lg text-subtle">DevFlow tidak menambah daftar. Ia membantu memilih, menjadwalkan, lalu menutup hari dengan tenang.</p>
                </div>
                <ol class="mt-12 grid gap-px overflow-hidden rounded-2xl border border-hairline bg-hairline sm:grid-cols-2 lg:grid-cols-4">
                    @foreach([
                        ['fa-inbox', 'Tangkap', 'Catat tugas, ide, dan agenda dari mana saja lewat Buat baru atau ⌘K.'],
                        ['fa-star', 'Pilih tiga', 'Tentukan maksimal tiga prioritas. Sisanya menunggu tanpa mengganggu.'],
                        ['fa-calendar-check', 'Jadwalkan', 'Seret tugas ke kalender dan lihat kapasitas harimu secara jujur.'],
                        ['fa-chart-simple', 'Tinjau', 'Tulis refleksi singkat dan rangkum minggu lewat review mingguan.'],
                    ] as $step => [$icon, $title, $copy])
                        <li class="bg-surface p-6">
                            <div class="flex items-center justify-between">
                                <span class="grid size-10 place-items-center rounded-lg border border-hairline bg-sunken text-ink"><i class="fa-solid {{ $icon }} text-sm" aria-hidden="true"></i></span>
                                <span class="font-mono text-xs text-subtle">0{{ $step + 1 }}</span>
                            </div>
                            <h3 class="mt-5 font-semibold">{{ $title }}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-subtle">{{ $copy }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- Features --}}
        <section id="fitur" aria-labelledby="features-title" class="scroll-mt-20 border-t border-hairline bg-[var(--df-sidebar)]">
            <div class="mx-auto max-w-6xl px-4 py-20 sm:px-6">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <div class="max-w-2xl">
                        <p class="text-sm font-medium text-accent">Fitur</p>
                        <h2 id="features-title" class="mt-2 text-[clamp(1.75rem,3.5vw,2.5rem)] font-semibold leading-tight tracking-[-0.035em]">Semua yang penting, terhubung.</h2>
                    </div>
                    <p class="max-w-sm text-subtle">Pindah dari fokus pribadi ke proyek tim tanpa kehilangan konteks atau langkah berikutnya.</p>
                </div>

                <div class="mt-12 grid gap-4 md:grid-cols-6">
                    <article class="rounded-2xl border border-hairline bg-surface p-6 md:col-span-4">
                        <span class="grid size-10 place-items-center rounded-lg bg-brand-soft text-accent"><i class="fa-solid fa-sun text-sm" aria-hidden="true"></i></span>
                        <h3 class="mt-5 text-lg font-semibold">Hari ini</h3>
                        <p class="mt-1.5 max-w-md text-sm leading-relaxed text-subtle">Prioritas, jadwal, rutinitas, dan catatan harian dalam satu halaman. Tandai selesai dan susun ulang tanpa berpindah layar.</p>
                        <div class="mt-6 flex flex-wrap gap-2" aria-hidden="true">
                            <span class="inline-flex items-center gap-1.5 rounded-md border border-hairline px-2 py-1 text-xs text-subtle"><i class="fa-regular fa-circle-check"></i>Prioritas</span>
                            <span class="inline-flex items-center gap-1.5 rounded-md border border-hairline px-2 py-1 text-xs text-subtle"><i class="fa-regular fa-clock"></i>Kapasitas</span>
                            <span class="inline-flex items-center gap-1.5 rounded-md border border-hairline px-2 py-1 text-xs text-subtle"><i class="fa-regular fa-pen-to-square"></i>Refleksi</span>
                        </div>
                    </article>
                    <article class="flex flex-col justify-between rounded-2xl border border-hairline bg-surface p-6 md:col-span-2">
                        <div>
                            <span class="grid size-10 place-items-center rounded-lg border border-hairline bg-sunken"><i class="fa-solid fa-magnifying-glass text-sm" aria-hidden="true"></i></span>
                            <h3 class="mt-5 text-lg font-semibold">Keyboard dulu</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-subtle">Cari halaman, tugas, dan proyek, atau buat sesuatu yang baru dari mana saja.</p>
                        </div>
                        <p class="mt-6 flex gap-1.5 font-mono text-xs" aria-label="Pintasan Command K"><kbd class="rounded-md border border-hairline bg-sunken px-2 py-1">⌘</kbd><kbd class="rounded-md border border-hairline bg-sunken px-2 py-1">K</kbd></p>
                    </article>
                    @foreach([
                        ['fa-table-columns', 'Tugas & papan', 'Daftar atau papan status, filter tersimpan, dan seret untuk mengubah status.'],
                        ['fa-file-lines', 'Proyek dari dokumen', 'Turunkan PRD atau dokumen Markdown menjadi tugas, lalu jaga cakupan tetap terkendali.'],
                        ['fa-calendar-days', 'Kalender', 'Agenda, blok fokus, dan tenggat dalam tampilan hari, minggu, atau bulan.'],
                        ['fa-repeat', 'Rutinitas', 'Bangun kebiasaan dengan target mingguan dan riwayat 28 hari yang jujur.'],
                        ['fa-graduation-cap', 'Belajar', 'Susun topik, modul, dan materi, lalu hubungkan latihan dengan tugas nyata.'],
                        ['fa-code-branch', 'GitHub', 'Hubungkan repositori proyek dan lanjutkan dari konteks terakhir.'],
                    ] as [$icon, $title, $copy])
                        <article class="rounded-2xl border border-hairline bg-surface p-6 md:col-span-2">
                            <span class="grid size-10 place-items-center rounded-lg border border-hairline bg-sunken"><i class="fa-solid {{ $icon }} text-sm" aria-hidden="true"></i></span>
                            <h3 class="mt-5 font-semibold">{{ $title }}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-subtle">{{ $copy }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Team --}}
        <section id="tim" aria-labelledby="team-title" class="scroll-mt-20 border-t border-hairline">
            <div class="mx-auto grid max-w-6xl items-center gap-12 px-4 py-20 sm:px-6 lg:grid-cols-2">
                <div>
                    <p class="text-sm font-medium text-accent">Untuk tim</p>
                    <h2 id="team-title" class="mt-2 text-[clamp(1.75rem,3.5vw,2.5rem)] font-semibold leading-tight tracking-[-0.035em]">Ruang pribadi dan ruang tim, satu akun.</h2>
                    <p class="mt-4 text-lg text-subtle">Undang rekan ke ruang kerja, tetapkan penanggung jawab, dan diskusikan tugas di tempatnya. Prioritas pribadimu tetap milikmu.</p>
                    <ul class="mt-8 space-y-3 text-[15px]">
                        <li class="flex items-start gap-3"><i class="fa-solid fa-users mt-1 w-4 text-center text-subtle" aria-hidden="true"></i>Ruang kerja bersama dengan undangan anggota</li>
                        <li class="flex items-start gap-3"><i class="fa-regular fa-comment mt-1 w-4 text-center text-subtle" aria-hidden="true"></i>Komentar dan checklist di setiap tugas</li>
                        <li class="flex items-start gap-3"><i class="fa-solid fa-flag-checkered mt-1 w-4 text-center text-subtle" aria-hidden="true"></i>Tahapan proyek dan aktivitas yang mudah ditelusuri</li>
                    </ul>
                </div>
                <div class="rounded-2xl border border-hairline bg-surface p-5" aria-hidden="true">
                    <div class="flex items-center justify-between border-b border-hairline pb-3">
                        <span class="flex items-center gap-2 text-sm font-semibold"><i class="fa-solid fa-layer-group text-xs text-subtle"></i>Rilis Februari</span>
                        <span class="rounded-md bg-emerald-50 px-1.5 py-0.5 text-[11px] font-medium text-emerald-700 dark:bg-success-soft dark:text-success">Aktif</span>
                    </div>
                    <div class="mt-4 grid grid-cols-3 gap-2">
                        @foreach([['Belum dikerjakan', '#5b8def', ['Halaman harga', 'Email undangan']], ['Sedang dikerjakan', '#e0a03b', ['Alur checkout']], ['Selesai', '#3fae7a', ['Login Google', 'Mode gelap']]] as [$column, $dot, $cards])
                            <div class="rounded-xl bg-sunken p-2">
                                <p class="flex items-center gap-1.5 px-1 pb-2 text-[11px] font-medium"><span class="size-1.5 rounded-full" style="background: {{ $dot }}"></span>{{ $column }}</p>
                                <div class="space-y-1.5">
                                    @foreach($cards as $card)
                                        <div class="rounded-lg border border-hairline bg-surface p-2 text-[11px] font-medium leading-4">{{ $card }}</div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- Closing CTA --}}
        <section aria-labelledby="closing-title" class="px-4 pb-20 sm:px-6">
            <div class="mx-auto max-w-6xl overflow-hidden rounded-3xl bg-[#18181b] px-6 py-16 text-center text-white sm:px-12 dark:bg-[#1c1c20] dark:ring-1 dark:ring-white/10">
                <h2 id="closing-title" class="mx-auto max-w-2xl text-[clamp(1.75rem,4vw,2.75rem)] font-semibold leading-tight tracking-[-0.035em]">Buat ruang untuk pekerjaan yang berarti.</h2>
                <p class="mx-auto mt-4 max-w-lg text-white/70">Atur prioritas, kumpulkan konteks, lalu lanjutkan dengan ritme yang terasa pas.</p>
                <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex min-h-12 items-center gap-2 rounded-lg bg-white px-5 text-[15px] font-medium text-[#18181b] hover:bg-white/90">Buka workspace <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
                    @else
                        <a href="{{ route('register') }}" class="inline-flex min-h-12 items-center gap-2 rounded-lg bg-white px-5 text-[15px] font-medium text-[#18181b] hover:bg-white/90">Mulai gratis <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
                        <a href="{{ route('login') }}" class="inline-flex min-h-12 items-center rounded-lg px-5 text-[15px] font-medium text-white/80 ring-1 ring-white/20 hover:bg-white/10 hover:text-white">Masuk</a>
                    @endauth
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-hairline">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-8 text-sm text-subtle sm:px-6">
            <a href="{{ route('home') }}" aria-label="DevFlow, halaman utama" class="inline-flex items-center gap-2 font-semibold text-ink">
                <img src="{{ asset('icons/devflow-mark.svg') }}" alt="" class="size-6 rounded-md bg-brand">DevFlow
            </a>
            <nav aria-label="Informasi layanan" class="flex flex-wrap items-center gap-x-5 gap-y-2">
                <a href="{{ route('privacy') }}" class="hover:text-ink">Kebijakan privasi</a>
                <a href="{{ route('terms') }}" class="hover:text-ink">Syarat layanan</a>
                <a href="mailto:kpferdy@gmail.com" class="hover:text-ink">Hubungi DevFlow</a>
            </nav>
            <span>© {{ date('Y') }} DevFlow</span>
        </div>
    </footer>
</body>

</html>
