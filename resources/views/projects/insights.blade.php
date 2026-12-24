@extends('layouts.app')
@section('title', 'Analisis AI')
@section('page-heading', 'Analisis AI')
@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <header class="df-page-heading flex flex-wrap items-end justify-between gap-4"><div><p class="mb-2 inline-flex items-center gap-2 text-xs font-medium text-accent"><i class="fa-solid fa-wand-magic-sparkles" aria-hidden="true"></i>{{ $project->name }}</p><h1 class="df-page-title">Analisis AI</h1><p class="df-page-description mt-2">Saran opsional untuk ditinjau.</p></div><x-ui.button :href="route('projects.show', $project)" variant="secondary"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i>Kembali ke proyek</x-ui.button></header>
    <div class="df-panel border p-5 sm:p-6">
        @if(! $ready)
            <div role="status" class="flex items-start gap-3 rounded-xl border border-dashed border-hairline bg-sunken p-4 text-sm text-subtle"><i class="fa-solid fa-circle-info mt-0.5 text-highlight" aria-hidden="true"></i><span>Fitur AI belum aktif. Hubungi pengelola untuk mengaktifkannya. Tugas, peninjauan cakupan, dan ringkasan proyek tetap bisa digunakan.</span></div>
        @else
            <form action="{{ route('projects.insights.analyze', $project) }}" method="POST" class="space-y-4">@csrf
                <div><label for="mode" class="mb-1 block text-sm font-medium">Analisis</label><select id="mode" name="mode" class="w-full min-w-0 rounded-lg border border-hairline bg-surface px-3 py-2.5 text-base leading-6 text-ink shadow-xs outline-none transition-[border-color,box-shadow] duration-150 placeholder:text-zinc-400 focus:ring-3 focus:ring-[color-mix(in_srgb,var(--df-action)_12%,transparent)] disabled:cursor-not-allowed sm:text-sm motion-reduce:transition-none" required><option value="scope" @selected(old('mode') === 'scope')>Saran cakupan</option><option value="progress" @selected(old('mode') === 'progress')>Progres dan langkah berikutnya</option></select></div>
                <div><label for="proposal" class="mb-1 block text-sm font-medium">Usulan perubahan (wajib untuk analisis cakupan)</label><textarea id="proposal" name="proposal" maxlength="3000" rows="3" class="w-full min-w-0 rounded-lg border border-hairline bg-surface px-3 py-2.5 text-base leading-6 text-ink shadow-xs outline-none transition-[border-color,box-shadow] duration-150 placeholder:text-zinc-400 focus:ring-3 focus:ring-[color-mix(in_srgb,var(--df-action)_12%,transparent)] disabled:cursor-not-allowed sm:text-sm motion-reduce:transition-none" placeholder="Jelaskan ide atau perubahan yang ingin ditinjau">{{ old('proposal') }}</textarea>@error('proposal')<p role="alert" class="mt-1 text-sm text-red-700 dark:text-danger">{{ $message }}</p>@enderror</div>
                <label class="flex items-start gap-3 text-sm text-subtle"><input type="checkbox" name="consent" value="1" class="mt-1" required>Kirim ringkasan proyek, sebagian PRD, dan usulanmu ke penyedia AI untuk analisis ini saja.</label>
                @error('consent')<p role="alert" class="text-sm text-red-700 dark:text-danger">{{ $message }}</p>@enderror
                @error('ai')<p role="alert" class="text-sm text-red-700 dark:text-danger">{{ $message }}</p>@enderror
                <button type="submit" class="df-button-primary rounded-lg px-4 py-2.5 text-sm font-medium">Analisis</button>
            </form>
        @endif
    </div>
    @if($result)
        <section class="space-y-3 rounded-lg border border-hairline bg-surface p-5 sm:p-6" aria-live="polite">
            <div class="flex items-center justify-between gap-3"><h2 class="font-semibold">Saran</h2><span class="rounded-lg bg-sunken px-2.5 py-1 text-xs text-subtle">{{ ['in_scope' => 'Dalam cakupan', 'out_of_scope' => 'Di luar cakupan', 'uncertain' => 'Belum jelas', 'not_assessable' => 'Belum bisa dinilai'][$result['classification']] ?? $result['classification'] }}</span></div>
            <p class="whitespace-pre-wrap text-sm text-subtle">{{ $result['summary'] }}</p>
            @if($result['evidence'])<h3 class="text-sm font-semibold">Bukti dari informasi yang tersedia</h3><ul class="list-disc space-y-1 pl-5 text-sm text-subtle">@foreach($result['evidence'] as $e)<li>{{ $e }}</li>@endforeach</ul>@endif
            <h3 class="text-sm font-semibold">Langkah berikutnya yang disarankan</h3><p class="whitespace-pre-wrap text-sm text-subtle">{{ $result['suggested_next_step'] }}</p>
            <p class="border-t border-hairline pt-3 text-xs text-subtle">Saran AI perlu diperiksa kembali. PRD, keputusan cakupan, dan tugas tidak diubah. Gunakan alur peninjauan cakupan untuk mengambil keputusan.</p>
        </section>
    @endif
</div>
@endsection
