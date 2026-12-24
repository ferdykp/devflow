@extends('layouts.app')
@section('title',$project->name)
@section('page-heading',$project->name)
@section('content')

@include('projects._workspace_navigation', ['section' => $section])
<section class="relative min-w-0 w-full min-h-[400px]" aria-label="Proyek section" @if($section === 'github' && $repositories->isNotEmpty()) data-github-channel="projects.{{ $project->id }}.github" @endif>

 @if($section==='overview') @include('projects._section_overview')
 @else
  @if($section!=='tasks')<div class="df-section-header [display:flex] [align-items:end] [justify-content:space-between] [gap:20px] [margin-bottom:22px] max-[650px]:[align-items:start] max-[650px]:[flex-direction:column]"><div><p class="df-kicker mb-1.5 text-xs font-medium text-subtle">{{ $project->name }}</p><h2 class="df-section-title text-2xl font-semibold leading-tight tracking-[-.035em]" id="current-section-heading">{{ ['backlog'=>'Ide nanti', 'milestones'=>'Tahapan', 'scope'=>'Cakupan', 'prd'=>'Dokumen', 'github'=>'GitHub', 'settings'=>'Pengaturan', 'activity'=>'Aktivitas', 'notes'=>'Catatan', 'resume'=>'Lanjutkan'][$section] ?? ucfirst($section) }}</h2></div></div>@endif
  @include('projects._section_'.$section)
 @endif
 </section></div>
@endsection
