@extends('layouts.app')
@section('title', 'Notifikasi')
@section('page-heading', 'Pusat notifikasi')
@section('content')
<x-ui.page-heading title="Pusat notifikasi." description="Pengingat commit harian dan pembaruan proyek yang kamu ikuti."><a href="{{ route('settings.index') }}" class="text-sm font-medium text-accent">Atur pengingat</a></x-ui.page-heading>

<x-ui.panel>
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-subtle"><span class="font-semibold text-ink" data-unread-count>{{ $unreadCount }}</span> belum dibaca</p>
        @if($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}" data-async-form data-async-action="notification-read-all">@csrf @method('PATCH')<button class="min-h-10 rounded-lg border border-hairline px-3 text-sm font-medium text-subtle hover:bg-canvas">Tandai semua dibaca</button></form>
        @endif
    </div>

    @forelse($notifications as $notification)
        @php($data = $notification->data)
        <article data-notification-row data-unread="{{ $notification->read_at ? 'false' : 'true' }}" class="flex flex-wrap items-start justify-between gap-3 border-t border-hairline py-4 {{ $notification->read_at ? '' : 'bg-brand-soft' }}">
            <div class="min-w-0 flex-1">
                <p class="text-sm font-semibold text-ink">{{ data_get($data, 'title', 'Pembaruan proyek') }} @unless($notification->read_at)<span class="ml-1 inline-block size-2 rounded-full bg-brand" aria-label="Belum dibaca"></span>@endunless</p>
                <p class="mt-1 whitespace-pre-wrap text-sm leading-6 text-subtle">{{ data_get($data, 'message', '') }}</p>
                <p class="mt-1 text-xs text-subtle">{{ $notification->created_at->timezone($timezone)->locale('id')->translatedFormat('d M Y, H:i') }}</p>
            </div>
            <div class="flex shrink-0 items-center gap-2">
                <form method="POST" action="{{ route('notifications.read', $notification->id) }}">@csrf @method('PATCH')<button class="min-h-10 rounded-lg px-3 text-sm font-semibold text-accent hover:bg-brand-soft-hover">Buka</button></form>
                <form method="POST" action="{{ route('notifications.dismiss', $notification->id) }}" data-async-form data-async-action="notification-dismiss">@csrf @method('DELETE')<button aria-label="Hapus notifikasi" class="grid size-10 place-items-center rounded-lg text-subtle hover:bg-canvas"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button></form>
            </div>
        </article>
    @empty
        <div class="border-t border-hairline py-10 text-center">
            <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-sunken text-xl text-subtle"><i class="fa-regular fa-bell-slash" aria-hidden="true"></i></span>
            <h2 class="mt-4 font-semibold">Belum ada notifikasi</h2>
            <p class="mt-1 text-sm leading-6 text-subtle">Pengingat commit dan pembaruan proyek akan muncul di sini.</p>
            <x-ui.button :href="route('projects.index')" class="mt-4">Buka proyek</x-ui.button>
        </div>
    @endforelse
    @if($notifications->hasPages())<div class="mt-4 border-t border-hairline pt-4">{{ $notifications->links() }}</div>@endif
</x-ui.panel>
@endsection
