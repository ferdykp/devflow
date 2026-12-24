@php
    $view = in_array(request('view'), ['list','board'], true) ? request('view') : 'board';
@endphp
<div class="df-task-page" data-tasks-root data-task-reorder-url="{{ route('task-board.reorder') }}" data-task-status-filter="{{ request('status') }}">
 <div class="mb-5 flex flex-wrap items-center justify-between gap-4">
  <div><h2 class="text-lg font-semibold tracking-tight">Tugas <span class="ml-1 text-sm font-normal text-subtle">{{ $taskPlan ? $tasks->total() : $project->tasks_count }}</span></h2><p class="mt-1 text-sm text-subtle">Tulis to-do, kerjakan bersama, lalu tandai selesai.</p></div>
  <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Tampilan tugas">
   <div class="inline-flex rounded-xl border border-hairline bg-sunken p-1">
    @foreach(['list' => ['Daftar', 'fa-list'], 'board' => ['Papan', 'fa-table-columns']] as $key => [$label, $icon])
     <a href="{{ route('projects.show', ['project' => $project, 'section' => 'tasks', 'view' => $key, 'plan' => $taskPlan?->id]) }}" class="inline-flex min-h-9 items-center gap-2 rounded-lg px-3 text-sm font-medium transition-colors {{ $view === $key ? 'bg-surface text-ink shadow-[inset_0_1px_0_var(--df-highlight-edge),0_1px_2px_rgb(0_0_0/20%)]' : 'text-subtle hover:text-ink' }}" @if($view === $key) aria-current="page" @endif><i class="fa-solid {{ $icon }} text-xs" aria-hidden="true"></i>{{ $label }}</a>
    @endforeach
   </div>
   <x-ui.button type="button" variant="secondary" data-task-form-toggle aria-controls="new-task-panel" aria-expanded="{{ $errors->any() ? 'true' : 'false' }}"><i class="fa-solid fa-plus" aria-hidden="true"></i>Tugas baru</x-ui.button>
  </div>
 </div>
 @if($taskPlan)
 <x-ui.panel class="mb-6"><div class="flex flex-wrap items-start justify-between gap-4"><div class="min-w-0"><p class="text-xs font-medium text-accent">To-do dari dokumen</p><h3 class="mt-1 break-words font-semibold">{{ $taskPlan->version?->document?->title ?? 'Rencana proyek' }}</h3><p class="mt-2 text-sm leading-6 text-subtle">{{ $taskPlan->created_count }} tugas disusun sesuai urutan dokumen. Buka tugas untuk mencentang checklist atau mengubah detailnya.</p></div><x-ui.button :href="route('projects.show', ['project' => $project, 'section' => 'tasks'])" variant="secondary">Semua tugas</x-ui.button></div></x-ui.panel>
 @endif
 <x-ui.panel class="mb-5" :padding="false">
  <form action="{{ route('tasks.store', $project) }}" method="POST" class="flex items-center gap-3 p-3 sm:p-4" aria-label="Tambah to-do cepat" data-busy-form>@csrf
   <span class="hidden text-subtle sm:block" aria-hidden="true"><i class="fa-solid fa-plus"></i></span>
   <label for="quick-task-title" class="sr-only">Tambah to-do</label>
   <input id="quick-task-title" name="title" required maxlength="200" autocomplete="off" @if(session('quick_task_added')) autofocus @endif placeholder="Apa yang perlu dikerjakan?" aria-describedby="quick-task-help" class="min-w-0 flex-1 rounded-lg border border-transparent bg-transparent px-2 py-2.5 text-base outline-none placeholder:text-zinc-400 focus:border-brand-edge sm:text-sm">
   <input type="hidden" name="status" value="todo"><input type="hidden" name="quick_add" value="1">
   <x-ui.button data-busy-label="Menambah…">Tambah</x-ui.button>
  </form>
  <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1 border-t border-hairline bg-sunken/50 px-4 py-1 sm:px-5"><p id="quick-task-help" class="text-xs text-subtle">Tekan <kbd class="rounded border border-hairline px-1 font-mono text-[10px]">Enter</kbd> untuk menambah. Detail bisa ditambahkan nanti.</p><a href="{{ route('task-imports.create', $project) }}" class="inline-flex min-h-10 items-center gap-2 text-xs font-medium text-accent hover:underline"><i class="fa-regular fa-file-lines" aria-hidden="true"></i>Buat tugas dari dokumen</a></div>
 </x-ui.panel>
 <div id="new-task-panel" class="df-panel df-composer mb-6 border p-5 sm:p-6 [&[hidden]]:hidden" @if(!$errors->any()) hidden @endif>
  <form action="{{ route('tasks.store',$project) }}" method="POST" class="space-y-4">@csrf
    <div class="df-form-grid max-[650px]:[grid-template-columns:1fr] [display:grid] [grid-template-columns:repeat(2,minmax(0,1fr))] [gap:15px]"><div class="df-form-span [grid-column:1/-1]"><label for="new-task-title" class="df-form-label mb-1.5 block text-xs font-semibold text-ink">Nama tugas</label><input id="new-task-title" name="title" class="df-input w-full min-w-0 rounded-lg border border-hairline bg-surface px-3 py-2.5 text-base leading-6 text-ink shadow-xs outline-none transition-[border-color,box-shadow] duration-150 placeholder:text-zinc-400 focus:ring-3 focus:ring-[color-mix(in_srgb,var(--df-action)_12%,transparent)] disabled:cursor-not-allowed sm:text-sm motion-reduce:transition-none" maxlength="200" required value="{{ old('title') }}" placeholder="Apa yang perlu dikerjakan?"></div>
    <div><label for="new-task-status" class="df-form-label mb-1.5 block text-xs font-semibold text-ink">Status</label><select id="new-task-status" name="status" class="df-input w-full min-w-0 rounded-lg border border-hairline bg-surface px-3 py-2.5 text-base leading-6 text-ink shadow-xs outline-none transition-[border-color,box-shadow] duration-150 placeholder:text-zinc-400 focus:ring-3 focus:ring-[color-mix(in_srgb,var(--df-action)_12%,transparent)] disabled:cursor-not-allowed sm:text-sm motion-reduce:transition-none">@foreach($columns as $key=>$name)<option value="{{ $key }}" @selected(old('status','todo')===$key)>{{ $name }}</option>@endforeach</select></div>
    <div><label for="new-task-priority" class="df-form-label mb-1.5 block text-xs font-semibold text-ink">Prioritas</label><select id="new-task-priority" name="priority" class="df-input w-full min-w-0 rounded-lg border border-hairline bg-surface px-3 py-2.5 text-base leading-6 text-ink shadow-xs outline-none transition-[border-color,box-shadow] duration-150 placeholder:text-zinc-400 focus:ring-3 focus:ring-[color-mix(in_srgb,var(--df-action)_12%,transparent)] disabled:cursor-not-allowed sm:text-sm motion-reduce:transition-none">@foreach(['normal'=>'Normal','high'=>'Tinggi','low'=>'Rendah'] as $key=>$name)<option value="{{ $key }}" @selected(old('priority','normal')===$key)>{{ $name }}</option>@endforeach</select></div></div>
    <div><label for="new-task-description" class="df-form-label mb-1.5 block text-xs font-semibold text-ink">Deskripsi <span class="df-optional text-[11px] font-normal text-subtle">opsional</span></label><textarea id="new-task-description" name="description" rows="2" maxlength="4000" class="df-input w-full min-w-0 rounded-lg border border-hairline bg-surface px-3 py-2.5 text-base leading-6 text-ink shadow-xs outline-none transition-[border-color,box-shadow] duration-150 placeholder:text-zinc-400 focus:ring-3 focus:ring-[color-mix(in_srgb,var(--df-action)_12%,transparent)] disabled:cursor-not-allowed sm:text-sm motion-reduce:transition-none" placeholder="Tambahkan informasi atau kriteria penyelesaian">{{ old('description') }}</textarea></div>
    <div class="df-form-grid max-[650px]:[grid-template-columns:1fr] [display:grid] [grid-template-columns:repeat(2,minmax(0,1fr))] [gap:15px]"><div><label for="new-task-due" class="df-form-label mb-1.5 block text-xs font-semibold text-ink">Tenggat <span class="df-optional text-[11px] font-normal text-subtle">opsional</span></label><input id="new-task-due" type="date" name="due_date" value="{{ old('due_date') }}" class="df-input w-full min-w-0 rounded-lg border border-hairline bg-surface px-3 py-2.5 text-base leading-6 text-ink shadow-xs outline-none transition-[border-color,box-shadow] duration-150 placeholder:text-zinc-400 focus:ring-3 focus:ring-[color-mix(in_srgb,var(--df-action)_12%,transparent)] disabled:cursor-not-allowed sm:text-sm motion-reduce:transition-none"></div><div><label for="new-task-milestone" class="df-form-label mb-1.5 block text-xs font-semibold text-ink">Tahapan <span class="df-optional text-[11px] font-normal text-subtle">opsional</span></label><select id="new-task-milestone" name="milestone_id" class="df-input w-full min-w-0 rounded-lg border border-hairline bg-surface px-3 py-2.5 text-base leading-6 text-ink shadow-xs outline-none transition-[border-color,box-shadow] duration-150 placeholder:text-zinc-400 focus:ring-3 focus:ring-[color-mix(in_srgb,var(--df-action)_12%,transparent)] disabled:cursor-not-allowed sm:text-sm motion-reduce:transition-none"><option value="">Belum ada tahapan</option>@foreach($milestones as $milestone)<option value="{{ $milestone->id }}" @selected(old('milestone_id')==$milestone->id)>{{ $milestone->title }}</option>@endforeach</select></div></div>
    <x-ui.select name="assignee_id" id="new-task-assignee" label="Penanggung jawab" :options="['' => 'Belum ditentukan'] + $participants->pluck('name', 'id')->all()" />
    <div class="flex items-center gap-3"><x-ui.button>Buat tugas</x-ui.button><x-ui.button type="button" variant="secondary" data-task-form-cancel>Batal</x-ui.button></div>
  </form>
 </div>
@if($editingTask) @include('projects._task_editor') @endif
 @include('projects._task_filters')
 @if($view==='board')
 <p class="sr-only">Seret kartu ke kolom lain atau ubah status lewat pilihan pada kartu.</p>
 <div class="min-w-0 pb-3" aria-label="Papan tugas, kolom status menyesuaikan lebar layar"><div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4 xl:grid-cols-3 2xl:grid-cols-4 min-[2200px]:grid-cols-6">
  @foreach($boardColumns as $columnKey => $column)
   @php($items = $tasks->getCollection()->whereIn('status', $column['statuses']))
   <section data-task-dropzone="{{ $column['drop_status'] }}" data-task-column="{{ $columnKey }}" class="min-h-52 space-y-2.5 rounded-2xl border border-dashed border-hairline bg-sunken p-2.5 transition-colors [&.is-over]:outline-2 [&.is-over]:outline-dashed [&.is-over]:outline-brand-edge" aria-label="{{ $column['label'] }}">
    <header class="flex items-center justify-between gap-3 px-1 py-1"><h2 class="text-sm font-semibold text-ink">{{ $column['label'] }}</h2><span data-task-column-count title="Tugas pada halaman ini" class="rounded-full bg-surface px-2 py-0.5 text-xs font-medium tabular-nums text-subtle">{{ $items->count() }}</span></header>
     @foreach($items as $task)
      @include('projects._task_card',['task'=>$task,'columns'=>$columns,'statusGroups'=>$statusGroups])
     @endforeach
     <p data-task-column-empty @if($items->isNotEmpty()) hidden @endif class="rounded-xl border border-dashed border-hairline px-3 py-5 text-center text-xs text-subtle">Lepas tugas di sini</p>
   </section>
  @endforeach
 </div></div>
 @else
 <div class="df-task-list df-panel border [&>:first-child]:rounded-t-[15px] [&>:last-child]:rounded-b-[15px]" aria-label="Daftar tugas">
  @php($previousGroup = null)
  @forelse($tasks as $task)
   @if(($loop->first || $previousGroup !== $task->milestone_id) && $task->milestone_id !== null)
    <h3 class="border-b border-hairline bg-sunken px-4 py-2.5 text-xs font-semibold uppercase tracking-[.06em] text-subtle">{{ $task->milestone?->title ?? 'Tanpa kelompok' }}</h3>
   @endif
   @php($previousGroup = $task->milestone_id)
   <article class="df-task-row flex items-start gap-3 border-b border-hairline px-2 py-2 transition last:border-b-0 hover:bg-hover sm:px-3">
    @if($task->source_index !== null)<span class="grid size-7 shrink-0 place-items-center rounded-lg border border-hairline bg-surface text-xs font-medium text-subtle" aria-label="Langkah {{ $task->source_index + 1 }}">{{ $task->source_index + 1 }}</span>@endif
    <form action="{{ route('tasks.update', [$project, $task]) }}" method="POST" class="shrink-0" data-busy-form>@csrf @method('PATCH')
     <input type="hidden" name="status" value="{{ $task->status === 'done' ? 'todo' : 'done' }}">
     <button type="submit" role="checkbox" aria-checked="{{ $task->status === 'done' ? 'true' : 'false' }}" aria-label="Selesai: {{ $task->title }}" class="grid size-11 place-items-center rounded-lg text-xl text-subtle hover:bg-brand-soft-hover hover:text-accent "><i class="{{ $task->status === 'done' ? 'fa-solid fa-circle-check' : 'fa-regular fa-circle' }}" aria-hidden="true"></i></button>
    </form>
    <div class="min-w-0 flex-1"><a href="{{ route('tasks.show', [$project, $task]) }}" draggable="false" class="block df-task-title pt-2.5 text-sm font-medium leading-6 [overflow-wrap:anywhere] {{ $task->status==='done'?'line-through text-subtle':'' }} hover:text-accent">{{ $task->title }}</a><p class="df-task-meta mt-0.5 text-xs text-subtle">{{ $columns[$task->status] ?? $task->status }} · {{ \App\Support\UiLabel::priority($task->priority) }}@if($task->assignee) · {{ $task->assignee->name }}@endif @if($task->checklist) · Checklist {{ collect($task->checklist)->where('done', true)->count() }}/{{ count($task->checklist) }} @endif @if($task->comments_count) · {{ $task->comments_count }} komentar @endif @if($task->due_date) · Tenggat {{ $task->due_date->format('M j') }}@endif</p>@if($task->description)<p class="df-task-description mt-1 line-clamp-2 max-w-2xl whitespace-pre-line text-xs leading-5 text-subtle [overflow-wrap:anywhere]">{{ $task->description }}</p>@endif</div>
    <details class="relative shrink-0" data-task-menu>
     <summary aria-label="Pilihan tugas {{ $task->title }}" class="grid size-11 cursor-pointer list-none place-items-center rounded-lg text-subtle hover:bg-canvas [&::-webkit-details-marker]:hidden"><i class="fa-solid fa-ellipsis" aria-hidden="true"></i></summary>
     <div data-task-menu-panel class="absolute right-0 top-full z-30 w-64 max-w-[calc(100vw-40px)] overflow-y-auto rounded-xl border border-hairline bg-surface p-2 shadow-xl">
      @include('projects._task_actions',['task'=>$task,'columns'=>$columns])
     </div>
    </details>
   </article>
  @empty <div class="df-section-empty px-5 py-16 text-center [&_p]:mt-2 [&_p]:text-sm [&_p]:text-subtle"><span class="mx-auto mb-4 grid size-12 place-items-center rounded-2xl border border-hairline bg-sunken text-subtle" aria-hidden="true"><i class="fa-solid fa-list-check"></i></span><strong class="font-semibold text-ink">Belum ada tugas</strong><p>{{ request()->filled('search') || request()->filled('status') || request()->filled('priority') || request()->filled('assignee') ? 'Tidak ada tugas yang cocok. Coba ubah atau reset filter.' : 'Buat tugas pertama untuk mulai merencanakan pekerjaan.' }}</p></div> @endforelse
 </div>
 @endif
 @if($tasks->hasPages())<div class="mt-5">{{ $tasks->links() }}<p class="mt-2 text-xs text-subtle">Tugas ditampilkan per halaman. Buka halaman berikutnya untuk melihat tugas lainnya.</p></div>@endif

</div>
