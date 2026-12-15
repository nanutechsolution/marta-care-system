@extends('public.layout')

@section('title', $page?->title ?? 'Profil')

@section('content')
  @if ($page)
    <article class="mx-auto max-w-3xl">
      <h1 class="text-3xl font-bold">{{ $page->title }}</h1>
      <div class="mt-6 whitespace-pre-line leading-relaxed text-neutral-800">{{ $page->body }}</div>
    </article>
  @else
    <h1 class="text-3xl font-bold">Profil Yayasan</h1>
    <p class="mt-6 max-w-3xl rounded-xl border border-dashed border-neutral-300 bg-white p-6 text-neutral-600">{{ $fallback }}</p>
  @endif
@endsection
