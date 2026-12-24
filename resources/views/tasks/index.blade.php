@extends('layouts.app')
@php($taskView = request('view') === 'list' ? 'list' : 'board')
@section('title', 'Tugas')
@section('page-heading', 'Tugas')
@section('content')
<x-ui.page-heading title="Tugas" description="Semua tugas pribadi dan proyek di satu tempat."><button type="button" data-create-open="task" class="df-button df-button-primary inline-flex min-h-10 items-center gap-2 rounded-lg px-3.5 text-sm font-medium"><i class="fa-solid fa-plus" aria-hidden="true"></i>Tambah tugas</button></x-ui.page-heading>
<div class="min-w-0" data-tasks-root data-task-reorder-url="{{ route('task-board.reorder') }}" data-task-status-filter="{{ $status }}">
    <section class="min-w-0 space-y-4">
        @php($advancedFilterCount = ($priority !== 'all' ? 1 : 0) + ($dueFilter !== 'any' ? 1 : 0) + ($projectId ? 1 : 0) + (! in_array($status, ['open', 'all'], true) ? 1 : 0))
        <div class="flex flex-wrap items-center gap-2">
            <nav aria-label="Filter cepat tugas" class="inline-flex items-center gap-0.5 rounded-xl border border-hairline bg-sunken p-1">
                <span class="sr-only">Tampilkan:</span>
                <a href="{{ route('tasks.index', array_merge(request()->except(['status', 'page']), ['status' => 'open'])) }}" @if($status === 'open') aria-current="page" @endif class="inline-flex min-h-9 items-center rounded-lg px-3 text-[13px] font-medium transition {{ $status === 'open' ? 'bg-surface text-ink shadow-[inset_0_1px_0_var(--df-highlight-edge),0_1px_2px_rgb(0_0_0/20%)]' : 'text-subtle hover:text-ink' }}">Belum selesai</a>
                <a href="{{ route('tasks.index', array_merge(request()->except(['status', 'page']), ['status' => 'all'])) }}" @if($status === 'all') aria-current="page" @endif class="inline-flex min-h-9 items-center rounded-lg px-3 text-[13px] font-medium transition {{ $status === 'all' ? 'bg-surface text-ink shadow-[inset_0_1px_0_var(--df-highlight-edge),0_1px_2px_rgb(0_0_0/20%)]' : 'text-subtle hover:text-ink' }}">Semua status</a>
            </nav>
            <form method="GET" action="{{ route('tasks.index') }}" class="order-last flex w-full min-w-0 items-center gap-2 lg:order-none lg:w-auto lg:flex-1" aria-label="Cari dan filter tugas">
                <input type="hidden" name="view" value="{{ $taskView }}">
                <div class="relative min-w-0 flex-1"><label for="task-search" class="sr-only">Cari tugas</label><i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs text-subtle" aria-hidden="true"></i><input id="task-search" type="search" name="q" value="{{ $search }}" placeholder="Cari judul atau deskripsi… (Enter)" class="df-input w-full rounded-xl border pl-9 pr-3 text-sm"></div>
                <details class="relative" data-task-menu @if($advancedFilterCount > 0 && $errors->any()) open @endif>
                    <summary class="df-button-secondary inline-flex min-h-11 cursor-pointer list-none items-center gap-2 whitespace-nowrap rounded-xl px-3.5 text-sm font-medium [&::-webkit-details-marker]:hidden"><i class="fa-solid fa-sliders text-xs text-subtle" aria-hidden="true"></i>Filter @if($advancedFilterCount > 0)<span class="grid size-5 place-items-center rounded-full bg-brand text-[10px] font-semibold text-on-brand">{{ $advancedFilterCount }}</span>@endif</summary>
                    <div data-task-menu-panel class="absolute right-0 top-full z-30 mt-2 grid w-[min(340px,calc(100vw-32px))] gap-3 overflow-y-auto rounded-2xl border border-hairline bg-surface p-4 shadow-xl">
                        <div class="min-w-0"><label for="filter-status" class="mb-1.5 block text-xs font-medium text-subtle">Status</label><select id="filter-status" name="status" class="df-input w-full rounded-lg border px-3 text-sm"><option value="open" @selected($status === 'open')>Belum selesai</option><option value="all" @selected($status === 'all')>Semua status</option>@foreach($statusGroups as $group => $statuses)<optgroup label="{{ $group }}">@foreach($statuses as $key => $label)<option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>@endforeach</optgroup>@endforeach</select></div>
                        <div class="min-w-0"><label for="filter-priority" class="mb-1.5 block text-xs font-medium text-subtle">Prioritas</label><select id="filter-priority" name="priority" class="df-input w-full rounded-lg border px-3 text-sm"><option value="all">Semua</option>@foreach(['high' => 'Tinggi', 'normal' => 'Normal', 'low' => 'Rendah'] as $key => $label)<option value="{{ $key }}" @selected($priority === $key)>{{ $label }}</option>@endforeach</select></div>
                        <div class="min-w-0"><label for="filter-due" class="mb-1.5 block text-xs font-medium text-subtle">Tenggat</label><select id="filter-due" name="due" class="df-input w-full rounded-lg border px-3 text-sm">@foreach(['any' => 'Kapan saja', 'today' => 'Hari ini', 'overdue' => 'Terlambat', 'next_7_days' => '7 hari ke depan', 'no_due' => 'Tanpa tenggat'] as $key => $label)<option value="{{ $key }}" @selected($dueFilter === $key)>{{ $label }}</option>@endforeach</select></div>
                        <div class="min-w-0"><label for="filter-project" class="mb-1.5 block text-xs font-medium text-subtle">Proyek</label><select id="filter-project" name="project_id" class="df-input w-full rounded-lg border px-3 text-sm"><option value="">Semua proyek</option>@foreach($projects as $project)<option value="{{ $project->id }}" @selected($projectId === $project->id)>{{ $project->name }}</option>@endforeach</select></div>
                        <div class="flex items-center justify-between gap-2 border-t border-hairline pt-3"><a href="{{ route('tasks.index', ['view' => request('view')]) }}" class="inline-flex min-h-10 items-center rounded-lg px-2 text-sm text-subtle hover:text-ink">Reset filter</a><x-ui.button><i class="fa-solid fa-check" aria-hidden="true"></i>Terapkan</x-ui.button></div>
                    </div>
                </details>
            </form>
            <button type="button" data-create-open="task-view" class="df-button-secondary grid size-11 place-items-center rounded-xl text-subtle hover:text-ink" aria-label="Simpan tampilan ini" title="Simpan tampilan ini"><i class="fa-regular fa-bookmark" aria-hidden="true"></i></button>
            <nav aria-label="Tampilan tugas" class="inline-flex items-center gap-0.5 rounded-xl border border-hairline bg-sunken p-1">
                @foreach(['list' => ['Daftar', 'fa-list'], 'board' => ['Papan', 'fa-table-columns']] as $key => [$label, $icon])
                    <a href="{{ route('tasks.index', array_merge(request()->except('view'), ['view' => $key])) }}" @if($taskView === $key) aria-current="page" @endif class="inline-flex min-h-9 items-center gap-2 rounded-lg px-3 text-[13px] font-medium transition {{ $taskView === $key ? 'bg-surface text-ink shadow-[inset_0_1px_0_var(--df-highlight-edge),0_1px_2px_rgb(0_0_0/20%)]' : 'text-subtle hover:text-ink' }}"><i class="fa-solid {{ $icon }} text-xs" aria-hidden="true"></i>{{ $label }}</a>
                @endforeach
            </nav>
        </div>
        @if(count($savedViews) > 0)
            <div class="flex flex-wrap items-center gap-2"><span class="mr-1 inline-flex items-center gap-1.5 text-xs font-medium text-subtle"><i class="fa-regular fa-bookmark" aria-hidden="true"></i>Tampilan tersimpan</span>@foreach($savedViews as $viewKey => $savedView)<div class="inline-flex items-center overflow-hidden rounded-full border border-hairline bg-surface"><a class="py-1.5 pl-3 pr-2 text-xs font-medium hover:text-accent" href="{{ route('tasks.index', array_merge($savedView['filters'] ?? [], ['view' => request('view')])) }}">{{ $savedView['name'] ?? 'Tampilan' }}</a><form method="POST" action="{{ route('task-views.destroy', $viewKey) }}">@csrf @method('DELETE')<button class="grid size-8 place-items-center text-subtle hover:text-danger" aria-label="Hapus tampilan {{ $savedView['name'] ?? '' }}"><i class="fa-solid fa-xmark text-[10px]" aria-hidden="true"></i></button></form></div>@endforeach</div>
        @endif
        <p class="text-xs text-subtle"><span class="font-mono text-ink">{{ $tasks->total() }}</span> tugas · {{ $taskView === 'board' ? 'Papan status' : 'Daftar tugas' }}</p>
        @if($tasks->isNotEmpty() && $taskView === 'list')<form id="bulk-update" method="POST" action="{{ route('inbox.bulk-update') }}" class="flex flex-wrap items-end gap-3 rounded-2xl border border-dashed border-hairline bg-sunken/50 px-4 py-3">@csrf<span class="mr-1 inline-flex min-h-11 items-center gap-2 self-end text-xs font-medium text-subtle"><i class="fa-regular fa-square-check" aria-hidden="true"></i>Ubah massal tugas terpilih</span><x-ui.select label="Status massal" name="status" :options="['' => 'Pertahankan status'] + $statusGroups" /><x-ui.select label="Prioritas massal" name="priority" :options="['high' => 'Tinggi', 'normal' => 'Normal', 'low' => 'Rendah']" /><button class="df-button df-button-secondary min-h-11 rounded-xl px-3.5 text-xs font-semibold">Perbarui yang dipilih</button></form>@endif
        @if($taskView === 'board')
            <p class="sr-only">Seret kartu untuk memperbarui status, atau ubah status lewat pilihan pada kartu. Kolom menyesuaikan lebar layar.</p>
            <div class="min-w-0 pb-3" aria-label="Papan tugas, kolom status menyesuaikan lebar layar">
                <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4 xl:grid-cols-3 2xl:grid-cols-4 min-[2200px]:grid-cols-6">
                @foreach($boardColumns as $columnKey => $column)
                    @php($statusTasks = $tasks->getCollection()->whereIn('status', $column['statuses']))
                    <section data-task-dropzone="{{ $column['drop_status'] }}" data-task-column="{{ $columnKey }}" class="min-h-52 space-y-2.5 rounded-2xl bg-sunken p-2.5 transition-colors" aria-label="{{ $column['label'] }}">
                        <header class="flex items-center justify-between gap-3 px-1.5 pb-1 pt-0.5"><h2 class="text-sm font-medium text-ink">{{ $column['label'] }}</h2><span data-task-column-count title="Tugas pada halaman ini" class="px-1 text-xs tabular-nums text-subtle">{{ $statusTasks->count() }}</span></header>
                        @foreach($statusTasks as $task)
                            @include('tasks._board-card', ['task' => $task])
                        @endforeach
                        <p data-task-column-empty @if($statusTasks->isNotEmpty()) hidden @endif class="rounded-xl border border-dashed border-hairline px-3 py-5 text-center text-xs text-subtle">Lepas tugas di sini</p>
                    </section>
                @endforeach
                </div>
            </div>
        @else
            <div class="df-panel divide-y divide-hairline border [&>:first-child]:rounded-t-[15px] [&>:last-child]:rounded-b-[15px]">
                @forelse($tasks as $task)
                    @include('tasks._card', ['task' => $task])
                @empty
                    <x-ui.panel><h2 class="font-semibold">{{ $search ? 'Tidak ada tugas yang cocok' : 'Belum ada tugas' }}</h2><p class="mt-2 text-sm text-subtle">{{ $search ? 'Coba kata kunci lain atau ubah filter status.' : 'Tambahkan tugas baru atau sesuaikan filter yang dipilih.' }}</p>@unless($search)<button type="button" data-create-open="task" class="mt-4 inline-flex min-h-10 items-center rounded-lg bg-brand-soft px-3 text-sm font-semibold text-accent hover:bg-hover dark:hover:bg-brand-soft-hover"><i class="fa-solid fa-plus mr-2" aria-hidden="true"></i>Tambah tugas</button>@endunless</x-ui.panel>
                @endforelse
            </div>
        @endif
        {{ $tasks->links() }}
    </section>
</div>

<x-ui.create-dialog type="task-view" size="compact" title="Simpan tampilan" description="Gunakan lagi filter ini kapan saja." :errors="$errors->hasAny(['name', 'return_to', 'status', 'priority', 'due'])"><form method="POST" action="{{ route('task-views.store') }}" class="space-y-4">@csrf<input type="hidden" name="return_to" value="tasks"><input type="hidden" name="q" value="{{ $filterState['q'] }}"><input type="hidden" name="status" value="{{ $filterState['status'] }}"><input type="hidden" name="priority" value="{{ $filterState['priority'] }}"><input type="hidden" name="project_id" value="{{ $filterState['project_id'] }}"><input type="hidden" name="due" value="{{ $filterState['due'] }}"><x-ui.field label="Nama tampilan" name="name" required placeholder="Contoh: Tugas minggu ini" /><x-ui.button class="w-full"><i class="fa-solid fa-bookmark" aria-hidden="true"></i>Simpan tampilan</x-ui.button></form></x-ui.create-dialog>

<x-ui.create-dialog type="task" title="Tambah tugas" description="Tugas baru akan muncul di daftar ini. Atur status, jadwal, atau proyeknya kapan saja." :errors="$errors->hasAny(['title', 'description', 'priority', 'due_date', 'scheduled_at', 'estimated_minutes', 'category', 'tags', 'checklist_text', 'learning_lesson_id', 'recurrence_frequency', 'recurrence_interval', 'recurrence_days', 'recurrence_until'])"><form method="POST" action="{{ route('inbox.store') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2" data-modal-form>@csrf
            <x-ui.field label="Judul" name="title" required placeholder="Apa yang perlu dilakukan?" wrapper-class="sm:col-span-2" />
            <x-ui.textarea label="Catatan" name="description" rows="3" wrapper-class="sm:col-span-2" />
            <x-ui.select label="Prioritas" name="priority" :options="['normal' => 'Normal', 'high' => 'Tinggi', 'low' => 'Rendah']" value="normal" />
            <x-ui.field label="Tenggat" name="due_date" type="date" />
            <x-ui.field label="Waktu rencana" name="scheduled_at" type="datetime-local" />
            <x-ui.field label="Estimasi waktu (menit)" name="estimated_minutes" type="number" min="1" max="1440" />
            <x-ui.field label="Kategori" name="category" placeholder="Contoh: belajar, kerja" />
            <x-ui.field label="Tag, pisahkan dengan koma" name="tags" placeholder="ide, penting" />
            <x-ui.textarea wrapper-class="sm:col-span-2" label="Checklist, satu poin per baris" name="checklist_text" rows="3" placeholder="Contoh:\nTinjau kebutuhan\nTulis langkah berikutnya" />
            <x-ui.select label="Tautkan ke materi belajar" name="learning_lesson_id" :options="['' => 'Tanpa materi'] + $lessons->mapWithKeys(fn ($lesson) => [$lesson->id => $lesson->title])->all()" />
            <x-ui.select wrapper-class="sm:col-span-2" label="Tambahkan ke proyek (opsional)" name="project_id" :options="['' => 'Tugas pribadi'] + $projects->mapWithKeys(fn ($project) => [$project->id => $project->name])->all()" />
            <details class="rounded-xl border border-hairline bg-sunken p-4 sm:col-span-2"><summary class="min-h-10 cursor-pointer py-2 text-sm font-medium">Ulangi tugas</summary><div class="mt-3 space-y-3"><x-ui.select label="Frekuensi" name="recurrence_frequency" :options="['none' => 'Tidak berulang', 'daily' => 'Harian', 'weekly' => 'Mingguan', 'monthly' => 'Bulanan']" value="none" /><x-ui.field label="Setiap (interval)" name="recurrence_interval" type="number" min="1" max="12" value="1" /><x-ui.field label="Sampai tanggal" name="recurrence_until" type="date" /><div class="grid grid-cols-4 gap-2 text-xs">@foreach([1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab', 7 => 'Min'] as $number => $label)<label class="flex min-h-10 items-center gap-1 rounded-lg border border-hairline px-2"><input type="checkbox" name="recurrence_days[]" value="{{ $number }}">{{ $label }}</label>@endforeach</div></div></details>
            <x-ui.button class="w-full sm:col-span-2"><i class="fa-solid fa-plus" aria-hidden="true"></i> Simpan tugas</x-ui.button>
        </form></x-ui.create-dialog>
@endsection
