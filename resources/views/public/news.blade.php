@extends('public.layout')

@section('title', $post ? $post->title : 'Berita')

@section('content')
  @if ($post)
    @php($shareUrl = url('/berita/'.$post->slug))
    @php($shareTitle = $post->title)
    @php($paragraphs = array_values(array_filter(array_map('trim', preg_split("/\n\s*\n/", trim($post->body ?? '')) ?: []))))

    {{-- Progress baca --}}
    <div class="fixed inset-x-0 top-0 z-50 h-1 bg-transparent" aria-hidden="true">
      <div id="readingProgress" class="h-full w-0 bg-clay-600"></div>
    </div>

    <article class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">
      {{-- Breadcrumb --}}
      <nav aria-label="Breadcrumb" class="text-sm text-stone-500" data-reveal>
        <ol class="flex flex-wrap items-center gap-1.5">
          <li><a class="inline-flex min-h-[44px] items-center hover:text-forest-800 hover:underline" href="{{ url('/') }}">Beranda</a></li>
          <li aria-hidden="true">/</li>
          <li><a class="inline-flex min-h-[44px] items-center hover:text-forest-800 hover:underline" href="{{ url('/berita') }}">Berita</a></li>
          <li aria-hidden="true">/</li>
          <li aria-current="page" class="max-w-[14rem] truncate font-semibold text-stone-800 sm:max-w-md">{{ $post->title }}</li>
        </ol>
      </nav>

      <div class="mt-2 grid gap-10 lg:grid-cols-[minmax(0,1fr)_320px] lg:gap-14">
        <div class="min-w-0">
          {{-- Kepala artikel --}}
          <header>
            <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-clay-600" data-reveal>Berita Kegiatan</p>
            <h1 id="articleTitle" class="mt-4 text-balance text-3xl font-extrabold leading-[1.12] tracking-tight sm:text-4xl lg:text-[2.75rem]" data-reveal>{{ $post->title }}</h1>

            <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-3 border-y border-stone-200 py-4 text-sm text-stone-600" data-reveal>
              @if ($post->author)
                <span class="inline-flex min-h-[44px] items-center gap-2.5">
                  <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-forest-800 text-sm font-extrabold text-white" aria-hidden="true">{{ strtoupper(substr($post->author->name, 0, 1)) }}</span>
                  <span><span class="block font-bold text-stone-900">{{ $post->author->name }}</span><span class="block text-xs">Pengelola Publikasi</span></span>
                </span>
              @endif
              <span class="inline-flex min-h-[44px] items-center gap-2">
                <svg class="h-5 w-5 shrink-0 text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
                <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->translatedFormat('d F Y') }}</time>
              </span>
              <span class="inline-flex min-h-[44px] items-center gap-2">
                <svg class="h-5 w-5 shrink-0 text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                {{ $readingMinutes }} menit membaca
              </span>
            </div>

            @if ($post->cover_path)
              <figure class="mt-8" data-reveal>
                <img src="{{ asset('storage/'.$post->cover_path) }}" alt="Ilustrasi berita: {{ $post->title }}" width="1200" height="675" fetchpriority="high" class="aspect-[16/9] w-full rounded-3xl object-cover">
              </figure>
            @endif
          </header>

          {{-- Isi artikel --}}
          <div data-article-body class="mt-10 max-w-[68ch]">
            @if (str_contains($post->body ?? '', '<'))
              <div class="rich-body">{!! str($post->body)->sanitizeHtml() !!}</div>
            @else
              @foreach ($paragraphs as $index => $paragraph)
                @if ($index === 0)
                  <p class="text-pretty text-lg leading-relaxed text-stone-800 sm:text-xl sm:leading-relaxed">{{ $paragraph }}</p>
                @else
                  <p class="mt-6 whitespace-pre-line text-pretty break-words text-[17px] leading-relaxed text-stone-800">{{ $paragraph }}</p>
                @endif
              @endforeach
            @endif
          </div>

          {{-- Bagikan (mobile/tablet: di akhir artikel; desktop juga ada di sidebar) --}}
          <div class="mt-12 flex flex-wrap items-center gap-3 border-t border-stone-200 pt-8 lg:hidden">
            <span class="text-sm font-bold text-stone-700">Bagikan berita ini</span>
            @include('public.partials.share-buttons', ['shareUrl' => $shareUrl, 'shareTitle' => $shareTitle])
          </div>

          {{-- Navigasi sebelum/sesudah --}}
          <nav aria-label="Navigasi berita" class="mt-12 grid gap-4 sm:grid-cols-2">
            @if ($previousPost)
              <a href="{{ url('/berita/'.$previousPost->slug) }}" class="btn-active group rounded-2xl bg-white p-5 ring-1 ring-stone-200 transition hover:ring-forest-600">
                <span class="text-xs font-extrabold uppercase tracking-wider text-stone-400">← Berita sebelumnya</span>
                <span class="mt-2 line-clamp-2 block font-bold leading-snug group-hover:text-forest-800">{{ $previousPost->title }}</span>
              </a>
            @else
              <span></span>
            @endif
            @if ($nextPost)
              <a href="{{ url('/berita/'.$nextPost->slug) }}" class="btn-active group rounded-2xl bg-white p-5 text-right ring-1 ring-stone-200 transition hover:ring-forest-600">
                <span class="text-xs font-extrabold uppercase tracking-wider text-stone-400">Berita berikutnya →</span>
                <span class="mt-2 line-clamp-2 block font-bold leading-snug group-hover:text-forest-800">{{ $nextPost->title }}</span>
              </a>
            @endif
          </nav>
        </div>

        {{-- Sidebar desktop --}}
        <aside class="hidden lg:block" aria-label="Ringkasan dan berita terkait">
          <div class="sticky top-28 space-y-8">
            <div class="rounded-3xl bg-white p-6 ring-1 ring-stone-200">
              <h2 class="text-sm font-extrabold uppercase tracking-[0.16em] text-clay-600">Bagikan Berita Ini</h2>
              <p class="mt-2 text-sm leading-relaxed text-stone-500">Sebarkan kabar baik ini agar lebih banyak keluarga yang membutuhkan dapat menjangkaunya.</p>
              <div class="mt-5">
                @include('public.partials.share-buttons', ['shareUrl' => $shareUrl, 'shareTitle' => $shareTitle, 'variant' => 'stacked'])
              </div>
            </div>

            @if ($relatedPosts->isNotEmpty())
              <div class="rounded-3xl bg-white p-6 ring-1 ring-stone-200">
                <h2 class="text-sm font-extrabold uppercase tracking-[0.16em] text-clay-600">Baca juga</h2>
                <ul class="mt-4 space-y-4">
                  @foreach ($relatedPosts as $related)
                    <li>
                      <a href="{{ url('/berita/'.$related->slug) }}" class="group flex min-h-[44px] items-start gap-3">
                        @if ($related->cover_path)
                          <img src="{{ asset('storage/'.$related->cover_path) }}" alt="" width="96" height="64" loading="lazy" class="h-14 w-20 shrink-0 rounded-xl object-cover">
                        @endif
                        <span>
                          <span class="block text-xs font-semibold text-stone-400">{{ $related->published_at?->translatedFormat('d F Y') }}</span>
                          <span class="mt-0.5 line-clamp-2 block text-sm font-bold leading-snug group-hover:text-forest-800">{{ $related->title }}</span>
                        </span>
                      </a>
                    </li>
                  @endforeach
                </ul>
              </div>
            @endif
          </div>
        </aside>
      </div>

      {{-- Berita terkait (mobile/tablet) --}}
      @if ($relatedPosts->isNotEmpty())
        <section class="mt-16 lg:hidden" aria-label="Berita terkait">
          <h2 class="text-balance text-2xl font-extrabold tracking-tight" data-reveal>Baca juga</h2>
          <div class="mt-6 grid gap-5 sm:grid-cols-3">
            @foreach ($relatedPosts as $related)
              <article class="lift overflow-hidden rounded-2xl bg-white ring-1 ring-stone-200">
                @if ($related->cover_path)
                  <img src="{{ asset('storage/'.$related->cover_path) }}" alt="" width="600" height="375" loading="lazy" class="aspect-[16/10] w-full object-cover">
                @endif
                <div class="p-5">
                  <p class="text-xs font-semibold text-stone-500">{{ $related->published_at?->translatedFormat('d F Y') }}</p>
                  <h3 class="mt-1.5 font-bold leading-snug"><a class="hover:text-forest-800" href="{{ url('/berita/'.$related->slug) }}">{{ $related->title }}</a></h3>
                </div>
              </article>
            @endforeach
          </div>
        </section>
      @endif
    </article>

    {{-- Bar mini mobile saat membaca --}}
    <div id="articleMiniBar" inert class="fixed inset-x-0 bottom-0 z-40 translate-y-full border-t border-stone-200 bg-white/95 px-4 pb-[calc(env(safe-area-inset-bottom)+0.5rem)] pt-2 backdrop-blur transition-transform duration-300 lg:hidden">
      <div class="mx-auto flex max-w-7xl items-center gap-3">
        <a href="{{ url('/berita') }}" class="btn-active inline-flex min-h-[44px] shrink-0 items-center rounded-full bg-forest-800 px-4 text-sm font-bold text-white">Semua Berita</a>
        <p class="min-w-0 flex-1 truncate text-sm font-bold">{{ $post->title }}</p>
        <button type="button" data-copy-link data-share-url="{{ $shareUrl }}" class="btn-active grid h-11 w-11 shrink-0 place-items-center rounded-full border border-stone-300 text-stone-700" aria-label="Salin tautan berita">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M10 14a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 10a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/></svg>
        </button>
      </div>
    </div>
    <p id="shareFeedbackMobile" class="sr-only" aria-live="polite"></p>
  @else
    <section class="relative overflow-hidden bg-forest-950 text-white">
      <p class="ghost-word pointer-events-none absolute -right-4 top-6 select-none text-[26vw] font-extrabold leading-none lg:text-[13rem]" aria-hidden="true">BERITA</p>
      <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-emerald-300" data-reveal>Kabar terbaru</p>
        <h1 class="mt-4 max-w-3xl text-balance text-4xl font-extrabold tracking-tight sm:text-5xl" data-reveal data-scramble>Berita dari desa-desa mitra.</h1>
      </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
      @if ($posts->isNotEmpty())
        @php($featured = $posts->first())
        <article class="lift group mb-10 grid overflow-hidden rounded-3xl bg-white ring-1 ring-stone-200 lg:grid-cols-2" data-reveal data-tilt>
          @if ($featured->cover_path)
            <div class="overflow-hidden" data-clip>
              <img src="{{ asset('storage/'.$featured->cover_path) }}" alt="Ilustrasi berita: {{ $featured->title }}" width="1200" height="750" loading="lazy" class="aspect-[16/10] h-full w-full object-cover transition duration-500 group-hover:scale-105 lg:aspect-auto">
            </div>
          @endif
          <div class="flex flex-col justify-center p-7 lg:p-10">
            <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-clay-600">Sorotan utama · {{ $featured->published_at?->translatedFormat('d F Y') }}</p>
            <h2 class="mt-3 text-balance text-2xl font-extrabold leading-snug tracking-tight sm:text-3xl"><a class="transition hover:text-forest-800" href="{{ url('/berita/'.$featured->slug) }}">{{ $featured->title }}</a></h2>
            <p class="mt-3 line-clamp-4 leading-relaxed text-stone-600">{{ \Illuminate\Support\Str::limit(strip_tags($featured->body ?? ''), 320) }}</p>
            <p class="mt-6"><a href="{{ url('/berita/'.$featured->slug) }}" class="btn-active inline-flex min-h-[48px] items-center rounded-full bg-forest-800 px-6 font-bold text-white transition hover:bg-forest-700">Baca Sorotan Ini</a></p>
          </div>
        </article>
      @endif
      <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($posts->skip(1) as $i => $item)
          <article class="lift group overflow-hidden rounded-2xl bg-white ring-1 ring-stone-200" data-reveal data-delay="{{ ($i % 3) * 0.08 }}">
            @if ($item->cover_path)
              <div class="overflow-hidden" data-clip>
                <img src="{{ asset('storage/'.$item->cover_path) }}" alt="Ilustrasi berita: {{ $item->title }}" width="1200" height="750" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">
              </div>
            @endif
            <div class="p-6">
              <p class="text-xs font-semibold text-stone-500">{{ $item->published_at?->translatedFormat('d F Y') }}</p>
              <h2 class="mt-2 text-lg font-bold leading-snug"><a class="transition hover:text-forest-800" href="{{ url('/berita/'.$item->slug) }}">{{ $item->title }}</a></h2>
              <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-stone-600">{{ \Illuminate\Support\Str::limit(strip_tags($item->body ?? ''), 200) }}</p>
              <p class="mt-4"><a class="inline-flex min-h-[44px] items-center font-bold text-forest-800 hover:underline" href="{{ url('/berita/'.$item->slug) }}">Baca selengkapnya</a></p>
            </div>
          </article>
        @empty
          <p class="rounded-2xl border border-dashed border-stone-300 bg-white p-8 text-stone-600 md:col-span-3">Belum ada berita yang diterbitkan.</p>
        @endforelse
      </div>
      <div class="mt-10">{{ $posts->links() }}</div>
    </section>
  @endif
@endsection
