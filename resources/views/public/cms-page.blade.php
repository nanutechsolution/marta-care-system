@extends('public.layout')

@section('title', $page?->title ?? 'Profil')

@section('content')
  @if ($page)
    <section class="bg-forest-950 text-white">
      <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <h1 class="max-w-3xl text-balance text-4xl font-extrabold tracking-tight sm:text-5xl" data-reveal>{{ $page->title }}</h1>
      </div>
    </section>
    <article class="mx-auto max-w-3xl px-4 py-14 sm:px-6">
      <div class="whitespace-pre-line text-pretty text-[17px] leading-relaxed text-stone-800" data-reveal>{{ $page->body }}</div>
    </article>
  @elseif (!empty($profile))
    <section class="relative overflow-hidden bg-forest-950 text-white">
      @if (file_exists(public_path('storage/demo/hero.png')))
        <img src="{{ asset('storage/demo/hero.png') }}" alt="" width="1920" height="1080" class="absolute inset-0 h-full w-full object-cover opacity-40">
        <div class="absolute inset-0 bg-gradient-to-r from-forest-950/95 via-forest-950/75 to-forest-900/40"></div>
      @endif
      <div class="relative mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-emerald-300" data-reveal>Profil Yayasan</p>
        <h1 class="mt-4 max-w-3xl text-balance text-4xl font-extrabold tracking-tight sm:text-5xl" data-reveal>{{ $profile['org_name'] ?? 'Yayasan Marta Peduli Sumba' }}</h1>
        @if (!empty($profile['org_established']))
          <p class="mt-4 text-stone-300" data-reveal>{{ $profile['org_established'] }}</p>
        @endif
      </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
      <div class="grid gap-6 lg:grid-cols-2">
        @if (!empty($profile['org_vision']))
          <div class="rounded-3xl bg-forest-900 p-8 text-white lg:p-10" data-reveal>
            <h2 class="text-sm font-extrabold uppercase tracking-[0.2em] text-emerald-300">Visi</h2>
            <p class="mt-4 text-pretty text-xl font-semibold leading-relaxed">{{ $profile['org_vision'] }}</p>
          </div>
        @endif
        @if (!empty($profile['org_mission']))
          <div class="rounded-3xl bg-white p-8 ring-1 ring-stone-200 lg:p-10" data-reveal data-delay="0.1">
            <h2 class="text-sm font-extrabold uppercase tracking-[0.2em] text-clay-600">Misi</h2>
            <div class="mt-4 whitespace-pre-line text-pretty leading-relaxed text-stone-700">{{ $profile['org_mission'] }}</div>
          </div>
        @endif
      </div>
      @if (!empty($profile['org_history']))
        <div class="mt-6 rounded-3xl bg-white p-8 ring-1 ring-stone-200 lg:p-10" data-reveal>
          <h2 class="text-sm font-extrabold uppercase tracking-[0.2em] text-clay-600">Sejarah dan Perjalanan</h2>
          <p class="mt-4 max-w-4xl whitespace-pre-line text-pretty leading-relaxed text-stone-700">{{ $profile['org_history'] }}</p>
        </div>
      @endif
    </section>
  @else
    <section class="mx-auto max-w-3xl px-4 py-20 sm:px-6">
      <h1 class="text-balance text-4xl font-extrabold tracking-tight">Profil Yayasan</h1>
      <p class="mt-6 rounded-3xl border border-dashed border-stone-300 bg-white p-8 leading-relaxed text-stone-600">{{ $fallback }}</p>
    </section>
  @endif
@endsection
