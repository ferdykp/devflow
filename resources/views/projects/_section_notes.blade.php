<x-ui.panel id="section-notes">
    <h2 class="mb-4 font-semibold">Catatan proyek</h2>
    <form action="{{ route('notes.store', $project) }}" method="POST" class="space-y-3">
        @csrf
        <x-ui.field name="title" label="Judul" required />
        <textarea aria-label="Isi catatan" name="content" rows="3" placeholder="Catat perkembangan atau hal penting..." class="w-full min-w-0 rounded-lg border border-zinc-300 bg-white px-3 py-2.5 text-base leading-6 text-zinc-900 shadow-xs outline-none transition-[border-color,box-shadow] duration-150 placeholder:text-zinc-400 hover:border-zinc-400 focus:border-blue-600 focus:ring-3 focus:ring-blue-600/10 disabled:cursor-not-allowed disabled:bg-zinc-100 disabled:text-zinc-500 aria-invalid:border-red-500 sm:text-sm motion-reduce:transition-none">{{ old('content') }}</textarea>
        <x-ui.button>Simpan catatan</x-ui.button>
    </form>
    <div class="mt-5 space-y-3">
        @forelse($project->notes as $note)
            <article class="rounded-xl border border-zinc-200 p-4">
                <h3 class="font-semibold">{{ $note->title }}</h3>
                <p class="mt-1 whitespace-pre-wrap text-sm text-[#60615e]">{{ $note->content }}</p>
                @if($note->user_id === auth()->id())
                    <details class="mt-3 border-t border-zinc-100 pt-3">
                        <summary class="min-h-10 cursor-pointer rounded-lg px-3 py-2 text-sm font-medium text-blue-700 hover:bg-blue-50">Ubah catatan</summary>
                        <form method="POST" action="{{ route('project-notes.update', [$project, $note]) }}" class="mt-3 space-y-3">
                            @csrf @method('PATCH')
                            <x-ui.field name="title" label="Judul" :value="$note->title" required />
                            <x-ui.textarea name="content" label="Isi catatan" rows="4" :value="$note->content" />
                            <x-ui.button>Simpan perubahan</x-ui.button>
                        </form>
                    </details>
                    <form method="POST" action="{{ route('project-notes.destroy', [$project, $note]) }}" class="mt-2" data-confirm="Hapus catatan proyek ini?">
                        @csrf @method('DELETE')
                        <x-ui.button variant="danger" class="min-h-10"><i class="fa-regular fa-trash-can" aria-hidden="true"></i>Hapus catatan</x-ui.button>
                    </form>
                @endif
            </article>
        @empty
            <p class="border-t border-zinc-100 pt-3 text-sm text-[#747571]">Belum ada catatan proyek.</p>
        @endforelse
    </div>
</x-ui.panel>
