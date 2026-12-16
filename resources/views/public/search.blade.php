@extends('public.layout')

@section('title', 'Pencarian')
@section('meta_description', 'Cari berita, program, kegiatan, dan halaman informasi Yayasan Marta Peduli Sumba.')

@section('content')
  <section class="relative overflow-hidden bg-forest-950 text-white">
    <p class="ghost-word pointer-events-none absolute -right-4 top-6 select-none text-[26vw] font-extrabold leading-none lg:text-[13rem]" aria-hidden="true">CARI</p>
    <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
      <nav aria-label="Breadcrumb" class="text-sm text-emerald-100/80" data-reveal>
        <ol class="flex flex-wrap items-center gap-1.5">
          <li><a href="{{ url('/') }}" class="inline-flex min-h-[44px] items-center gap-1.5 hover:text-white hover:underline">Beranda</a></li>
          <li aria-hidden="true">›</li>
          <li aria-current="page" class="font-semibold text-white">Pencarian</li>
        </ol>
      </nav>
      <h1 class="mt-4 max-w-3xl text-balance text-4xl font-extrabold tracking-tight sm:text-5xl" data-reveal data-scramble>Pencarian</h1>
      <form method="GET" action="{{ url('/cari') }}" role="search" class="mt-6 max-w-2xl" data-reveal>
        <label class="relative block">
          <span class="sr-only">Kata kunci pencarian</span>
          <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-stone-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" /></svg>
          <input type="search" name="q" value="{{ $q }}" placeholder="Cari berita, program, kegiatan…"
                 class="min-h-[56px] w-full rounded-full border-white/20 bg-white py-3 pl-12 pr-28 text-[16px] text-stone-900 shadow-lg focus:border-amber-400 focus:ring-amber-400" autocomplete="off">
          <button type="submit" class="btn-active absolute right-1.5 top-1/2 inline-flex min-h-[44px] -translate-y-1/2 items-center rounded-full bg-clay-600 px-5 font-bold text-white transition hover:bg-clay-500">Cari</button>
        </label>
      </form>
    </div>
  </section>

  <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8" aria-live="polite">
    @if ($q === '')
      <p class="rounded-3xl border border-dashed border-stone-300 bg-white p-10 text-center text-stone-600" data-reveal>Ketik kata kunci di atas untuk mencari berita, program, kegiatan, dan halaman informasi.</p>
    @elseif ($total === 0)
      <div class="rounded-3xl border border-dashed border-stone-300 bg-white p-10 text-center" data-reveal>
        <p class="text-lg font-bold">Tidak ditemukan hasil untuk “{{ $q }}”</p>
        <p class="mx-auto mt-2 max-w-md text-stone-600">Coba kata kunci lain yang lebih umum, misalnya “kesehatan”, “beasiswa”, atau nama desa.</p>
      </div>
    @else
      <p class="font-semibold text-stone-700" data-reveal>{{ $total }} hasil untuk “<strong>{{ $q }}</strong>”</p>

      @if ($posts->isNotEmpty())
        <h2 class="mt-10 text-2xl font-extrabold tracking-tight" data-reveal>Berita</h2>
        <div class="mt-5 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          @foreach ($posts as $post)
            <article class="lift flex flex-col overflow-hidden rounded-3xl bg-white ring-1 ring-stone-200/70" data-reveal>
              @if ($post->cover_path)
                <img src="{{ asset('storage/'.$post->cover_path) }}" alt="" width="800" height="500" loading="lazy" class="aspect-[16/10] w-full object-cover">
              @endif
              <div class="flex flex-1 flex-col p-5">
                <p class="text-xs font-semibold text-stone-500">{{ $post->published_at?->translatedFormat('d M Y') }} · {{ $post->categoryLabel() }}</p>
                <h3 class="mt-2 text-balance font-extrabold leading-snug"><a class="inline-flex min-h-[44px] items-center hover:text-forest-800" href="{{ url('/berita/'.$post->slug) }}">{{ $post->title }}</a></h3>
                <p class="mt-2 line-clamp-2 flex-1 text-sm leading-relaxed text-stone-600">{{ $post->excerptText(160) }}</p>
              </div>
            </article>
          @endforeach
        </div>
      @endif

      @if ($programs->isNotEmpty())
        <h2 class="mt-12 text-2xl font-extrabold tracking-tight" data-reveal>Program</h2>
        <ul class="mt-5 divide-y divide-stone-200 overflow-hidden rounded-3xl bg-white ring-1 ring-stone-200" data-reveal>
          @foreach ($programs as $program)
            <li>
              <a href="{{ url('/program') }}" class="flex min-h-[64px] flex-wrap items-center justify-between gap-2 px-6 py-4 transition hover:bg-sand-100">
                <span><span class="font-bold">{{ $program->name }}</span><span class="block text-sm text-stone-500">{{ $program->category?->name }}</span></span>
                <span class="inline-flex min-h-[32px] items-center rounded-full bg-emerald-50 px-3 text-xs font-extrabold text-emerald-800 ring-1 ring-emerald-200">Program</span>
              </a>
            </li>
          @endforeach
        </ul>
      @endif

      @if ($activities->isNotEmpty())
        <h2 class="mt-12 text-2xl font-extrabold tracking-tight" data-reveal>Kegiatan</h2>
        <ul class="mt-5 divide-y divide-stone-200 overflow-hidden rounded-3xl bg-white ring-1 ring-stone-200" data-reveal>
          @foreach ($activities as $activity)
            <li>
              <a href="{{ url('/kegiatan') }}" class="flex min-h-[64px] flex-wrap items-center justify-between gap-2 px-6 py-4 transition hover:bg-sand-100">
                <span><span class="font-bold">{{ $activity->name }}</span><span class="block text-sm text-stone-500">{{ $activity->scheduled_at?->translatedFormat('d F Y') }}{{ $activity->village ? ' · '.$activity->village->name : '' }}</span></span>
                <span class="inline-flex min-h-[32px] items-center rounded-full bg-amber-100 px-3 text-xs font-extrabold text-amber-900 ring-1 ring-amber-200">Kegiatan</span>
              </a>
            </li>
          @endforeach
        </ul>
      @endif

      @if ($pages->isNotEmpty())
        <h2 class="mt-12 text-2xl font-extrabold tracking-tight" data-reveal>Halaman Informasi</h2>
        <ul class="mt-5 divide-y divide-stone-200 overflow-hidden rounded-3xl bg-white ring-1 ring-stone-200" data-reveal>
          @foreach ($pages as $page)
            <li>
              <a href="{{ url('/halaman/'.$page->slug) }}" class="flex min-h-[64px] flex-wrap items-center justify-between gap-2 px-6 py-4 transition hover:bg-sand-100">
                <span class="font-bold">{{ $page->title }}</span>
                <span class="inline-flex min-h-[32px] items-center rounded-full bg-sky-50 px-3 text-xs font-extrabold text-sky-900 ring-1 ring-sky-200">Halaman</span>
              </a>
            </li>
          @endforeach
        </ul>
      @endif
    @endif
  </section>
@endsection
