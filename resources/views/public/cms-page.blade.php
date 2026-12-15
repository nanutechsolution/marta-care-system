@extends('public.layout')

@section('title', $page?->title ?? 'Profil')

@section('content')
  @if ($page)
    <article class="mx-auto max-w-3xl">
      <h1 class="text-3xl font-bold">{{ $page->title }}</h1>
      <div class="mt-6 whitespace-pre-line leading-relaxed text-neutral-800">{{ $page->body }}</div>
    </article>
  @elseif (!empty($profile))
    <article class="mx-auto max-w-3xl">
      <h1 class="text-3xl font-bold">{{ $profile['org_name'] ?? 'Profil Yayasan' }}</h1>

      @if (!empty($profile['org_established']))
        <p class="mt-2 text-neutral-500">{{ $profile['org_established'] }}</p>
      @endif

      @if (!empty($profile['org_vision']))
        <h2 class="mt-8 text-xl font-bold">Visi</h2>
        <p class="mt-2 whitespace-pre-line leading-relaxed text-neutral-800">{{ $profile['org_vision'] }}</p>
      @endif

      @if (!empty($profile['org_mission']))
        <h2 class="mt-8 text-xl font-bold">Misi</h2>
        <p class="mt-2 whitespace-pre-line leading-relaxed text-neutral-800">{{ $profile['org_mission'] }}</p>
      @endif

      @if (!empty($profile['org_history']))
        <h2 class="mt-8 text-xl font-bold">Sejarah</h2>
        <p class="mt-2 whitespace-pre-line leading-relaxed text-neutral-800">{{ $profile['org_history'] }}</p>
      @endif
    </article>
  @else
    <h1 class="text-3xl font-bold">Profil Yayasan</h1>
    <p class="mt-6 max-w-3xl rounded-xl border border-dashed border-neutral-300 bg-white p-6 text-neutral-600">{{ $fallback }}</p>
  @endif
@endsection
