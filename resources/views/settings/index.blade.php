@extends('layouts.app')
@section('title', 'Pengaturan')
@section('page-heading', 'Pengaturan')
@section('content')
<x-ui.page-heading title="Pengaturan akun dan ritme kerja." description="Atur profil, zona waktu, jam kerja, dan preferensi pengingat. Setiap bagian disimpan terpisah." ><a href="{{ route('settings.integrations') }}" class="min-h-10 inline-flex items-center rounded-lg border border-zinc-200 px-3 text-sm text-zinc-700">Integrasi <i class="fa-solid fa-arrow-right ml-2 text-xs" aria-hidden="true"></i></a></x-ui.page-heading>
<div class="space-y-5">
    <x-ui.panel><div class="flex items-start gap-3"><span class="grid size-10 shrink-0 place-items-center rounded-xl bg-blue-50 text-blue-700"><i class="fa-solid fa-user" aria-hidden="true"></i></span><div><h2 class="font-semibold">Profil</h2><p class="mt-1 text-sm text-zinc-500">Nama dan alamat email akun.</p></div></div><form method="POST" action="{{ route('settings.profile.update') }}" class="mt-5 space-y-4">@csrf @method('PATCH')<x-ui.field label="Nama" name="name" :value="auth()->user()->name" required autocomplete="name" /><x-ui.field label="Alamat email" name="email" type="email" :value="auth()->user()->email" required autocomplete="email" /><p class="text-xs text-zinc-500">Email baru dipakai setelah kamu memasukkan kode yang kami kirim ke alamat tersebut.</p><x-ui.button>Simpan profil</x-ui.button></form>
        @if (auth()->user()->pending_email)
            <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50/70 p-4" data-pending-email>
                <p class="text-sm font-semibold text-amber-900">Menunggu konfirmasi email baru</p>
                <p class="mt-1 text-sm text-amber-800">Kode 6 digit telah dikirim ke <span class="font-semibold">{{ auth()->user()->pending_email }}</span>. Sampai dikonfirmasi, akun tetap memakai {{ auth()->user()->email }}.</p>
                <form method="POST" action="{{ route('settings.email.confirm') }}" class="mt-3 flex flex-wrap items-end gap-3">@csrf<x-ui.field label="Kode konfirmasi" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="6" required wrapperClass="min-w-40 flex-1" /><x-ui.button>Konfirmasi email</x-ui.button></form>
                <form method="POST" action="{{ route('settings.email.cancel') }}" class="mt-2">@csrf @method('DELETE')<x-ui.button variant="ghost">Batalkan penggantian</x-ui.button></form>
            </div>
        @endif
    </x-ui.panel>
    <x-ui.panel><div class="flex items-start gap-3"><span class="grid size-10 shrink-0 place-items-center rounded-xl bg-violet-50 text-violet-700"><i class="fa-solid fa-globe" aria-hidden="true"></i></span><div><h2 class="font-semibold">Wilayah dan zona waktu</h2><p class="mt-1 text-sm text-zinc-500">Tanggal dan jam lokal di Kalender, Hari Ini, dan Review.</p></div></div><form method="POST" action="{{ route('settings.update') }}" class="mt-5 space-y-4">@csrf @method('PATCH')<x-ui.field label="Zona waktu IANA" name="timezone" :value="$timezone" placeholder="Asia/Jakarta" required /><p class="text-xs text-zinc-500">Contoh: Asia/Jakarta, Asia/Singapore, America/Los_Angeles.</p><x-ui.button>Simpan zona waktu</x-ui.button></form></x-ui.panel>
    <x-ui.panel><div class="flex items-start gap-3"><span class="grid size-10 shrink-0 place-items-center rounded-xl bg-emerald-50 text-emerald-700"><i class="fa-solid fa-clock" aria-hidden="true"></i></span><div><h2 class="font-semibold">Jam kerja dan hari aktif</h2><p class="mt-1 text-sm text-zinc-500">Atur kapasitas yang tampil di kalender dan Hari Ini.</p></div></div><form method="POST" action="{{ route('settings.work-schedule.update') }}" class="mt-5 space-y-4" data-work-schedule-preview>@csrf @method('PATCH')<fieldset><legend class="mb-2 text-sm font-medium">Hari kerja</legend><div class="grid grid-cols-4 gap-2 sm:grid-cols-7">@foreach([1=>'Sen',2=>'Sel',3=>'Rab',4=>'Kam',5=>'Jum',6=>'Sab',7=>'Min'] as $day => $label)<label class="flex min-h-10 items-center justify-center gap-1 rounded-lg border border-zinc-200 text-xs"><input type="checkbox" name="working_days[]" value="{{ $day }}" @checked(in_array($day, data_get($preferences, 'work_schedule.days', [1,2,3,4,5])))>{{ $label }}</label>@endforeach</div></fieldset><div class="grid grid-cols-2 gap-3"><x-ui.field label="Mulai" name="workday_start" type="time" :value="data_get($preferences, 'work_schedule.start', '09:00')" required /><x-ui.field label="Selesai" name="workday_end" type="time" :value="data_get($preferences, 'work_schedule.end', '17:00')" required /></div><div class="rounded-xl bg-blue-50/70 p-3"><p class="text-xs font-semibold text-blue-900">Pratinjau jadwal</p><p class="mt-1 text-sm text-blue-800" data-work-preview-text aria-live="polite"></p><div class="mt-2 flex gap-1" data-work-preview-days></div></div><x-ui.field label="Tujuan belajar opsional" name="learning_aim" :value="data_get($preferences, 'learning_aim')" placeholder="Misalnya memperkuat SQL" /><x-ui.button>Simpan jadwal</x-ui.button></form></x-ui.panel>
    @php($notifications = data_get($preferences, 'notifications', []))
    <x-ui.panel>
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3">
                <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-amber-50 text-amber-700"><i class="fa-solid fa-bell" aria-hidden="true"></i></span>
                <div>
                    <h2 class="font-semibold">Pengingat</h2>
                    <p class="mt-1 text-sm text-zinc-500">Pengingat dikirim setiap hari pada jam yang dipilih, meskipun kamu sudah commit. DevFlow tidak memeriksa repo.</p>
                </div>
            </div>
            <a href="{{ route('notifications.index') }}" class="shrink-0 text-xs font-semibold text-blue-700">Lihat notifikasi</a>
        </div>
        <form method="POST" action="{{ route('settings.notifications.update') }}" class="mt-5 space-y-3">
            @csrf @method('PATCH')
            @foreach(['daily_commit_reminder'=>'Pengingat commit harian','task_reminders'=>'Tugas dan tenggat','routine_reminders'=>'Rutinitas','learning_reminders'=>'Belajar dan review','weekly_review_reminder'=>'Review mingguan'] as $key=>$label)
                <label class="flex min-h-10 items-center justify-between gap-3 rounded-lg bg-zinc-50 px-3 text-sm">
                    <span>{{ $label }}</span>
                    <input type="checkbox" name="{{ $key }}" value="1" @checked(data_get($notifications, $key, false))>
                </label>
            @endforeach
            <div class="grid gap-3 sm:grid-cols-2">
                <x-ui.field label="Jam pengingat" name="reminder_time" type="time" :value="data_get($notifications, 'reminder_time', '09:00')" required />
                <x-ui.select label="Kanal notifikasi" name="reminder_channel" :options="['in_app'=>'Dalam aplikasi','email'=>'Email']" :value="data_get($notifications, 'reminder_channel', 'in_app')" />
            </div>
            <p class="text-xs text-zinc-500">Pilihan ini mengatur notifikasi di aplikasi atau email. Untuk menerima notifikasi di perangkat, aktifkan bagian berikutnya.</p>
            <x-ui.button>Simpan preferensi</x-ui.button>
        </form>
    </x-ui.panel>
    <x-ui.panel>
        <div class="flex items-start gap-3">
            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-rose-50 text-rose-700"><i class="fa-solid fa-mobile-screen-button" aria-hidden="true"></i></span>
            <div>
                <h2 class="font-semibold">Notifikasi ke perangkat ini</h2>
                <p class="mt-1 text-sm text-zinc-500">Kirim pengingat ke perangkat ini, termasuk saat DevFlow tidak sedang dibuka. Izinkan notifikasi di browser. Di iPhone, tambahkan DevFlow ke Layar Utama sebelum mengaktifkannya.</p>
            </div>
        </div>
        @if ($webPushEnabled)
            <div class="mt-4" data-webpush-controls
                data-public-key="{{ $webPushPublicKey }}"
                data-store-url="{{ route('settings.push-subscriptions.store', [], false) }}"
                data-delete-url="{{ route('settings.push-subscriptions.destroy', [], false) }}"
                data-test-url="{{ route('settings.push-subscriptions.test', [], false) }}">
                <div class="flex flex-wrap gap-2">
                    <button type="button" data-webpush-enable class="min-h-10 rounded-lg bg-blue-600 px-4 text-sm font-semibold text-white hover:bg-blue-700">Aktifkan di perangkat ini</button>
                    <button type="button" data-webpush-disable hidden class="min-h-10 rounded-lg border border-zinc-300 px-4 text-sm font-semibold text-zinc-700 hover:bg-zinc-50">Matikan di perangkat ini</button>
                    <button type="button" data-webpush-test hidden class="min-h-10 rounded-lg border border-zinc-300 px-4 text-sm font-semibold text-zinc-700 hover:bg-zinc-50">Kirim notifikasi tes</button>
                </div>
                <p class="mt-2 text-sm text-zinc-500" data-webpush-status aria-live="polite">Memeriksa status notifikasi perangkat ini…</p>
            </div>
        @else
            <p class="mt-4 rounded-lg bg-amber-50 p-3 text-sm text-amber-900">Notifikasi ke perangkat belum tersedia. Minta pengelola DevFlow untuk mengaktifkannya.</p>
        @endif
    </x-ui.panel>
</div>
<x-ui.panel class="mt-5"><div class="flex flex-wrap items-center justify-between gap-3"><div><h2 class="font-semibold">Akun dan sesi</h2><p class="mt-1 text-sm text-zinc-500">Masuk sebagai {{ auth()->user()->email }}.</p></div><form method="POST" action="{{ route('logout') }}">@csrf<button class="min-h-10 rounded-lg border border-zinc-200 px-3 text-sm font-medium text-zinc-700">Keluar dari DevFlow</button></form></div></x-ui.panel>
@endsection
