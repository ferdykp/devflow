<x-ui.panel>
    <h2 class="mb-3 font-semibold">Tahapan</h2>
    <form class="space-y-3" method="POST" action="{{ route('milestones.store', $project) }}">
        @csrf
        <x-ui.field name="title" label="Nama tahapan" required />
        <x-ui.button>Buat tahapan</x-ui.button>
    </form>
    <div class="mt-4 space-y-3">
        @forelse($milestones as $milestone)
            <article class="rounded-xl border border-zinc-200 p-4">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <h3 class="font-medium">{{ $milestone->title }}</h3>
                        <p class="text-xs text-[#747571]">{{ $milestone->tasks->count() }} tugas @if($milestone->due_date) · target {{ \Illuminate\Support\Carbon::parse($milestone->due_date)->format('d M Y') }} @endif</p>
                        @if($milestone->description)<p class="mt-2 whitespace-pre-wrap text-sm text-[#60615e]">{{ $milestone->description }}</p>@endif
                    </div>
                    <form method="POST" action="{{ route('milestones.destroy', [$project, $milestone]) }}" data-confirm="Hapus tahapan ini? Tugas terkait tetap ada tanpa tahapan.">
                        @csrf @method('DELETE')
                        <x-ui.button variant="danger" class="min-h-10"><i class="fa-regular fa-trash-can" aria-hidden="true"></i>Hapus</x-ui.button>
                    </form>
                </div>
                <details class="mt-3 border-t border-zinc-100 pt-3">
                    <summary class="min-h-10 cursor-pointer rounded-lg px-3 py-2 text-sm font-medium text-blue-700 hover:bg-blue-50">Ubah tahapan</summary>
                    <form method="POST" action="{{ route('milestones.update', [$project, $milestone]) }}" class="mt-3 space-y-3">
                        @csrf @method('PATCH')
                        <x-ui.field name="title" label="Nama tahapan" :value="$milestone->title" required />
                        <x-ui.textarea name="description" label="Deskripsi" rows="2" :value="$milestone->description" />
                        <x-ui.field name="due_date" label="Tanggal target" type="date" :value="$milestone->due_date" />
                        <x-ui.button>Simpan perubahan</x-ui.button>
                    </form>
                </details>
            </article>
        @empty
            <p class="border-t border-zinc-100 pt-3 text-sm text-[#747571]">Belum ada tahapan.</p>
        @endforelse
    </div>
</x-ui.panel>
