<x-ui.panel id="section-notes">
    <h2 class="mb-4 font-semibold">Catatan proyek</h2>
    <form action="{{ route('notes.store', $project) }}" method="POST" class="space-y-3">
        @csrf
        <x-ui.field name="title" label="Judul" required />
        <textarea aria-label="Isi catatan" name="content" rows="3" placeholder="Catat perkembangan atau hal penting..." class="w-full min-w-0 rounded-lg border border-hairline bg-surface px-3 py-2.5 text-base leading-6 text-ink shadow-xs outline-none transition-[border-color,box-shadow] duration-150 placeholder:text-zinc-400 focus:ring-3 focus:ring-[color-mix(in_srgb,var(--df-action)_12%,transparent)] disabled:cursor-not-allowed sm:text-sm motion-reduce:transition-none">{{ old('content') }}</textarea>
        <x-ui.button>Simpan catatan</x-ui.button>
    </form>
    <div class="mt-5 space-y-3">
        @forelse($project->notes as $note)
            <article class="rounded-xl border border-hairline p-4">
                <h3 class="font-semibold">{{ $note->title }}</h3>
                <p class="mt-1 whitespace-pre-wrap text-sm text-subtle">{{ $note->content }}</p>
                @if($note->user_id === auth()->id())
                    <details class="mt-3 border-t border-hairline pt-3">
                        <summary class="min-h-10 cursor-pointer rounded-lg px-3 py-2 text-sm font-medium text-accent hover:bg-brand-soft-hover">Ubah catatan</summary>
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
            <p class="border-t border-hairline pt-3 text-sm text-subtle">Belum ada catatan proyek.</p>
        @endforelse
    </div>
</x-ui.panel>
