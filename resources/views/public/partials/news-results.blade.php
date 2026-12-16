@php($featured = $showFeatured && $posts->isNotEmpty() ? $posts->first() : null)
@php($gridPosts = $featured ? $posts->skip(1) : $posts)

@if ($featured)
  <article class="lift group mb-8 overflow-hidden rounded-3xl bg-white ring-1 ring-stone-200/70" data-reveal>
    <div class="relative overflow-hidden" data-clip>
      @if ($featured->cover_path)
        <img src="{{ asset('storage/'.$featured->cover_path) }}" alt="Ilustrasi berita: {{ $featured->title }}" width="1400" height="800" fetchpriority="high" class="aspect-[16/8] w-full object-cover transition duration-700 group-hover:scale-105">
      @endif
      <span class="absolute left-4 top-4 inline-flex min-h-[36px] items-center gap-1.5 rounded-full bg-clay-600 px-3.5 text-xs font-extrabold uppercase tracking-wider text-white shadow-lg">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
        {{ $featured->published_at?->translatedFormat('d M Y') }}
      </span>
      <span class="absolute right-4 top-4 inline-flex min-h-[36px] items-center rounded-full bg-forest-900/85 px-3.5 text-xs font-extrabold uppercase tracking-wider text-white backdrop-blur">{{ $featured->categoryLabel() }}</span>
    </div>
    <div class="p-6 sm:p-8">
      <h2 class="text-balance text-2xl font-extrabold leading-snug tracking-tight sm:text-3xl"><a class="transition hover:text-forest-800" href="{{ url('/berita/'.$featured->slug) }}">{{ $featured->title }}</a></h2>
      <p class="mt-3 line-clamp-3 leading-relaxed text-stone-600">{{ $featured->excerptText(260) }}</p>
      <p class="mt-5"><a href="{{ url('/berita/'.$featured->slug) }}" class="btn-active inline-flex min-h-[48px] items-center gap-2 rounded-full bg-clay-600 px-6 font-bold text-white shadow-sm transition hover:bg-clay-500">Baca Selengkapnya
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a></p>
    </div>
  </article>
@endif

@if ($gridPosts->isNotEmpty())
  <div class="grid gap-6 sm:grid-cols-2">
    @foreach ($gridPosts as $i => $item)
      <article class="lift group flex flex-col overflow-hidden rounded-3xl bg-white ring-1 ring-stone-200/70" data-reveal data-delay="{{ ($i % 2) * 0.08 }}" data-tilt>
        @if ($item->cover_path)
          <div class="overflow-hidden">
            <img src="{{ asset('storage/'.$item->cover_path) }}" alt="Ilustrasi berita: {{ $item->title }}" width="1200" height="750" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">
          </div>
        @endif
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center justify-between gap-2">
            <p class="text-xs font-semibold text-stone-500">{{ $item->published_at?->translatedFormat('d M Y') }}</p>
            <span class="inline-flex min-h-[28px] items-center rounded-full bg-emerald-50 px-2.5 text-[11px] font-extrabold uppercase tracking-wide text-emerald-800 ring-1 ring-emerald-200">{{ $item->categoryLabel() }}</span>
          </div>
          <h3 class="mt-2 text-balance text-lg font-extrabold leading-snug"><a class="transition hover:text-forest-800" href="{{ url('/berita/'.$item->slug) }}">{{ $item->title }}</a></h3>
          <p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-stone-600">{{ $item->excerptText(180) }}</p>
          <p class="mt-4"><a class="inline-flex min-h-[44px] items-center gap-1.5 font-bold text-forest-800 hover:underline" href="{{ url('/berita/'.$item->slug) }}">Baca Selengkapnya
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a></p>
        </div>
      </article>
    @endforeach
  </div>
@elseif (! $featured)
  <div class="rounded-3xl border border-dashed border-stone-300 bg-white p-10 text-center">
    <p class="text-lg font-bold">Tidak ada berita yang cocok</p>
    <p class="mx-auto mt-2 max-w-md text-stone-600">Coba ubah kata pencarian atau pilih kategori lain.</p>
  </div>
@endif

@if ($posts->hasPages())
  <nav class="mt-10 flex justify-center" aria-label="Navigasi halaman berita">
    {{ $posts->links() }}
  </nav>
@endif
