<x-ui.panel id="section-backlog">
    <h2 class="mb-4 font-semibold">Antrean tugas mendatang</h2>
    <form action="{{ route('backlog.store', $project) }}" method="POST" class="space-y-3">
        @csrf
        <x-ui.field name="title" label="Judul ide" required />
        <select aria-label="Kategori ide" name="bucket" class="w-full min-w-0 rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-base leading-6 text-zinc-900 shadow-xs outline-none transition-[border-color,box-shadow] duration-150 hover:border-zinc-400 focus:border-blue-600 focus:ring-3 focus:ring-blue-600/10 sm:text-sm">
            <option value="future">Rilis mendatang</option><option value="research">Riset</option><option value="someday">Suatu saat nanti</option>
        </select>
        <x-ui.button>Simpan untuk nanti</x-ui.button>
    </form>
    <div class="mt-4 space-y-3">
        @forelse($backlog as $idea)
            <article class="rounded-xl border border-zinc-200 p-4">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <h3 class="text-sm font-medium">{{ $idea->title }}</h3>
                        <p class="text-xs capitalize text-[#747571]">{{ ['future' => 'Rilis mendatang', 'research' => 'Riset', 'someday' => 'Suatu saat nanti'][$idea->bucket] ?? $idea->bucket }} · belum dikerjakan</p>
                        @if($idea->description)<p class="mt-2 whitespace-pre-wrap text-sm text-[#60615e]">{{ $idea->description }}</p>@endif
                    </div>
                    <form method="POST" action="{{ route('backlog.destroy', [$project, $idea]) }}" data-confirm="Hapus ide ini dari antrean?">
                        @csrf @method('DELETE')
                        <x-ui.button variant="danger" class="min-h-10"><i class="fa-regular fa-trash-can" aria-hidden="true"></i>Hapus</x-ui.button>
                    </form>
                </div>
                <details class="mt-3 border-t border-zinc-100 pt-3">
                    <summary class="min-h-10 cursor-pointer rounded-lg px-3 py-2 text-sm font-medium text-blue-700 hover:bg-blue-50">Ubah ide</summary>
                    <form method="POST" action="{{ route('backlog.update', [$project, $idea]) }}" class="mt-3 space-y-3">
                        @csrf @method('PATCH')
                        <x-ui.field name="title" label="Judul ide" :value="$idea->title" required />
                        <x-ui.textarea name="description" label="Deskripsi" rows="2" :value="$idea->description" />
                        <label class="block space-y-1 text-sm font-medium">Kategori
                            <select name="bucket" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-sm">
                                <option value="future" @selected($idea->bucket === 'future')>Rilis mendatang</option>
                                <option value="research" @selected($idea->bucket === 'research')>Riset</option>
                                <option value="someday" @selected($idea->bucket === 'someday')>Suatu saat nanti</option>
                            </select>
                        </label>
                        <x-ui.button>Simpan perubahan</x-ui.button>
                    </form>
                </details>
            </article>
        @empty
            <p class="text-sm text-[#747571]">Belum ada ide yang disimpan.</p>
        @endforelse
    </div>
</x-ui.panel>
