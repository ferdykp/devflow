@extends('layouts.app')
@section('title', 'Anggota ruang kerja')
@section('page-heading', 'Anggota ruang kerja')
@section('content')
<x-ui.page-heading :title="$workspace->name" description="Semua anggota dapat mengelola proyek, dokumen, dan tugas. Pemilik mengelola undangan dan keanggotaan." eyebrow="Ruang kerja">
    <x-ui.button :href="route('projects.index')" variant="secondary">Kembali ke proyek</x-ui.button>
</x-ui.page-heading>
<div class="space-y-6">
    <x-ui.panel>
        <h2 class="text-lg font-semibold">Anggota <span class="text-sm font-normal text-subtle">{{ $participants->count() }}</span></h2>
        <div class="mt-5 divide-y divide-zinc-100">
            @foreach($participants as $participant)
                <div class="flex flex-wrap items-center justify-between gap-3 py-4">
                    <div class="min-w-0"><p class="break-words font-medium">{{ $participant->name }} @if($participant->id === auth()->id())<span class="text-sm font-normal text-subtle">(kamu)</span>@endif</p><p class="mt-1 break-all text-sm text-subtle">{{ $participant->email }}</p><p class="mt-1 text-xs text-subtle">{{ $workspace->user_id === $participant->id ? 'Pemilik' : 'Anggota' }}</p></div>
                    @if($participant->id !== $workspace->user_id && ($workspace->user_id === auth()->id() || $participant->id === auth()->id()))
                        <form action="{{ route('workspaces.members.destroy', [$workspace, $participant]) }}" method="POST" data-confirm="Cabut akses anggota ini ke seluruh proyek dalam ruang kerja?">@csrf @method('DELETE')<x-ui.button variant="danger">{{ $participant->id === auth()->id() ? 'Keluar ruang kerja' : 'Keluarkan anggota' }}</x-ui.button></form>
                    @endif
                </div>
            @endforeach
        </div>
    </x-ui.panel>
    @if($workspace->user_id === auth()->id())
        <div class="min-w-0 space-y-6">
            <x-ui.panel>
                <h2 class="text-lg font-semibold">Pengaturan ruang kerja</h2>
                <form action="{{ route('workspaces.update', $workspace) }}" method="POST" class="mt-4 flex flex-wrap items-end gap-3">
                    @csrf @method('PATCH')
                    <div class="min-w-64 flex-1"><x-ui.field name="name" label="Nama ruang kerja" :value="$workspace->name" required maxlength="100" /></div>
                    <x-ui.button>Simpan nama</x-ui.button>
                </form>
                <form action="{{ route('workspaces.destroy', $workspace) }}" method="POST" class="mt-5 border-t border-hairline pt-4" data-confirm="Hapus ruang kerja ini beserta seluruh proyek, tugas, catatan, dan riwayat di dalamnya? Tindakan ini tidak dapat dibatalkan.">
                    @csrf @method('DELETE')
                    <x-ui.button variant="danger"><i class="fa-regular fa-trash-can" aria-hidden="true"></i>Hapus ruang kerja</x-ui.button>
                </form>
            </x-ui.panel>
            <x-ui.panel>
                <h2 class="text-lg font-semibold">Undang anggota</h2>
                <p class="mt-2 text-sm leading-6 text-subtle">Buat tautan untuk satu alamat email. Calon anggota perlu masuk atau mendaftar dengan email tersebut. Kalau belum punya akun, mereka otomatis bergabung begitu selesai mendaftar dan memverifikasi email itu. Berlaku tujuh hari.</p>
                <form action="{{ route('workspaces.invitations.store', $workspace) }}" method="POST" class="mt-5 space-y-4">@csrf
                    <x-ui.field name="email" label="Email anggota" type="email" required maxlength="255" placeholder="teman@contoh.com" />
                    <x-ui.button class="w-full">Buat undangan</x-ui.button>
                </form>
                @if(session('invitation_url'))
                    <div class="mt-5 rounded-lg border border-blue-100 dark:border-brand-edge bg-brand-soft p-4">
                        <label for="invitation-url" class="block text-sm font-medium text-accent">Tautan undangan</label>
                        <input id="invitation-url" readonly value="{{ session('invitation_url') }}" class="mt-2 w-full min-w-0 rounded-lg border border-brand-edge bg-surface p-3 text-sm" onclick="this.select()">
                        <p class="mt-2 text-xs leading-5 text-accent">Salin tautan ini dan bagikan langsung. DevFlow tidak mengirim email undangan.</p>
                    </div>
                @endif
            </x-ui.panel>
            @if($invitations->isNotEmpty())
                <x-ui.panel><h2 class="font-semibold">Menunggu bergabung</h2><div class="mt-3 divide-y divide-zinc-100">
                    @foreach($invitations as $invitation)
                        <div class="py-3"><p class="break-all text-sm font-medium">{{ $invitation->email }}</p><p class="mt-1 text-xs text-subtle">Berlaku hingga {{ $invitation->expires_at->format('d M Y') }}</p><form class="mt-3" action="{{ route('workspaces.invitations.destroy', [$workspace, $invitation]) }}" method="POST" data-confirm="Batalkan undangan ini?">@csrf @method('DELETE')<x-ui.button variant="secondary">Batalkan undangan</x-ui.button></form></div>
                    @endforeach
                </div></x-ui.panel>
            @endif
        </div>
    @endif
</div>
@endsection
