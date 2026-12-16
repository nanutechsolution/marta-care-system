@extends('public.layout')



@section('title', $post ? $post->title : 'Berita')



@section('content')

  @if ($post)

    @php($shareUrl = url('/berita/'.$post->slug))

    @php($shareTitle = $post->title)

    @push('head')
      <meta property="og:type" content="article">
      <meta property="og:title" content="{{ $post->seo_title ?: $post->title }}">
      <meta property="og:description" content="{{ $post->metaDescription() }}">
      <meta property="og:url" content="{{ url('/berita/'.$post->slug) }}">
      @if ($post->cover_path)
        <meta property="og:image" content="{{ asset('storage/'.$post->cover_path) }}">
      @endif
      <meta property="article:published_time" content="{{ $post->published_at?->toIso8601String() }}">
      @php($newsJsonLd = [
          '@'.'context' => 'https://schema.org',
          '@'.'type' => 'NewsArticle',
          'headline' => $post->title,
          'description' => $post->metaDescription(),
          'datePublished' => $post->published_at?->toIso8601String(),
          'author' => ['@'.'type' => 'Person', 'name' => $post->author?->name ?? 'Redaksi Yayasan Marta Peduli Sumba'],
          'publisher' => ['@'.'type' => 'Organization', 'name' => \App\Models\Setting::getString('org_name', 'Yayasan Marta Peduli Sumba')],
          'image' => $post->cover_path ? [asset('storage/'.$post->cover_path)] : [],
      ])
      <script type="application/ld+json">
      {!! json_encode($newsJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
      </script>
    @endpush

    @php($paragraphs = array_values(array_filter(array_map('trim', preg_split("/\n\s*\n/", trim($post->body ?? '')) ?: []))))



    {{-- Progress baca --}}

    <div class="fixed inset-x-0 top-0 z-50 h-1 bg-transparent" aria-hidden="true">

      <div id="readingProgress" class="h-full w-0 bg-clay-600"></div>

    </div>



    <article class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">

      {{-- Breadcrumb --}}

      <nav aria-label="Breadcrumb" class="text-sm text-stone-500" data-reveal>

        <ol class="flex items-center gap-1.5">

          <li class="shrink-0"><a class="inline-flex min-h-[44px] items-center hover:text-forest-800 hover:underline" href="{{ url('/') }}">Beranda</a></li>

          <li class="shrink-0" aria-hidden="true">/</li>

          <li class="shrink-0"><a class="inline-flex min-h-[44px] items-center hover:text-forest-800 hover:underline" href="{{ url('/berita') }}">Berita</a></li>

          <li class="shrink-0" aria-hidden="true">/</li>

          <li aria-current="page" class="min-w-0 flex-1 truncate font-semibold text-stone-800 sm:max-w-md sm:flex-none">{{ $post->title }}</li>

        </ol>

      </nav>



      <div class="mt-2 grid gap-10 lg:grid-cols-[minmax(0,1fr)_320px] lg:gap-14">

        <div class="min-w-0">

          {{-- Kepala artikel --}}

          <header>

            <p data-reveal>
              <a href="{{ url('/berita?kategori='.($post->category ?? 'artikel')) }}" class="btn-active inline-flex min-h-[44px] items-center rounded-full bg-clay-600 px-4 text-xs font-extrabold uppercase tracking-[0.18em] text-white shadow-sm transition hover:bg-clay-500">{{ $post->categoryLabel() }}</a>
            </p>

            <h1 id="articleTitle" class="mt-4 text-balance text-[1.75rem] font-extrabold leading-[1.15] tracking-tight sm:text-4xl sm:leading-[1.12] lg:text-[2.75rem]" data-reveal>{{ $post->title }}</h1>



            <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-3 border-y border-stone-200 py-4 text-sm text-stone-600" data-reveal>

              @if ($post->author)

                <span class="inline-flex min-h-[44px] w-full items-center gap-2.5 sm:w-auto">

                  <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-forest-800 text-sm font-extrabold text-white" aria-hidden="true">{{ strtoupper(substr($post->author->name, 0, 1)) }}</span>

                  <span><span class="block font-bold text-stone-900">{{ $post->author->name }}</span><span class="block text-xs">Pengelola Publikasi</span></span>

                </span>

              @endif

              <dl class="grid w-full grid-cols-3 divide-x divide-stone-200 sm:contents" aria-label="Metadata artikel">
                <div class="flex flex-col items-center gap-1 px-2 text-center sm:flex-row sm:items-center sm:gap-2 sm:px-0 sm:text-left">
                  <svg class="h-5 w-5 shrink-0 text-stone-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
                  <div class="flex min-w-0 flex-col">
                    <dt class="order-2 text-xs font-semibold uppercase tracking-wide text-stone-500 sm:sr-only">Tanggal</dt>
                    <dd class="order-1 text-[13px] font-bold leading-tight text-stone-800 sm:text-sm sm:font-normal sm:text-stone-600">
                      <time datetime="{{ $post->published_at?->toDateString() }}"><span class="sm:hidden">{{ $post->published_at?->translatedFormat('d M Y') }}</span><span class="hidden sm:inline">{{ $post->published_at?->translatedFormat('d F Y') }}</span></time>
                    </dd>
                  </div>
                </div>

                <div class="flex flex-col items-center gap-1 px-2 text-center sm:flex-row sm:items-center sm:gap-2 sm:px-0 sm:text-left">
                  <svg class="h-5 w-5 shrink-0 text-stone-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                  <div class="flex min-w-0 flex-col">
                    <dt class="order-2 text-xs font-semibold uppercase tracking-wide text-stone-500 sm:sr-only">Waktu baca</dt>
                    <dd class="order-1 text-[13px] font-bold leading-tight text-stone-800 sm:text-sm sm:font-normal sm:text-stone-600">{{ $readingMinutes }} menit<span class="hidden sm:inline"> membaca</span></dd>
                  </div>
                </div>

                <div class="flex flex-col items-center gap-1 px-2 text-center sm:flex-row sm:items-center sm:gap-2 sm:px-0 sm:text-left">
                  <svg class="h-5 w-5 shrink-0 text-stone-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                  <div class="flex min-w-0 flex-col">
                    <dt class="order-2 text-xs font-semibold uppercase tracking-wide text-stone-500 sm:sr-only">Dibaca</dt>
                    <dd class="order-1 text-[13px] font-bold leading-tight tabular-nums text-stone-800 sm:text-sm sm:font-normal sm:text-stone-600">{{ number_format($post->views_count, 0, ',', '.') }}×<span class="hidden sm:inline"> dibaca</span></dd>
                  </div>
                </div>
              </dl>

            </div>



            @if ($post->cover_path)

              <figure class="-mx-4 mt-8 sm:mx-0" data-reveal>

                <img src="{{ asset('storage/'.$post->cover_path) }}" alt="Ilustrasi berita: {{ $post->title }}" width="1200" height="675" fetchpriority="high" class="aspect-[16/9] w-full object-cover sm:rounded-3xl">

              </figure>

            @endif

          </header>



          @if ($post->excerpt)
            <p class="mt-8 max-w-[68ch] border-l-4 border-clay-600 pl-5 text-pretty text-lg font-medium leading-relaxed text-stone-800" data-reveal>{{ $post->excerpt }}</p>
          @endif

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



          @if (!empty($post->gallery))
            <section class="mt-14 max-w-[68ch]" aria-label="Galeri foto artikel">
              <h2 class="text-2xl font-extrabold tracking-tight text-forest-950" data-reveal>Galeri Kegiatan</h2>
              <span class="mt-3 block h-1.5 w-16 rounded-full bg-clay-600" aria-hidden="true"></span>
              <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-3">
                @foreach ($post->gallery as $galleryImage)
                  <figure class="overflow-hidden rounded-2xl ring-1 ring-stone-200" data-reveal>
                    <a href="{{ asset('storage/'.$galleryImage) }}" target="_blank" rel="noopener" aria-label="Lihat foto galeri ukuran penuh: {{ $post->title }}">
                      <img src="{{ asset('storage/'.$galleryImage) }}" alt="Dokumentasi kegiatan: {{ $post->title }}" width="600" height="450" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-500 hover:scale-105">
                    </a>
                  </figure>
                @endforeach
              </div>
            </section>
          @endif

          {{-- Bagikan (mobile/tablet: di akhir artikel; desktop juga ada di sidebar) --}}

          <div class="mt-12 border-t border-stone-200 pt-8 lg:hidden">

            <h2 class="text-base font-extrabold tracking-tight text-forest-950">Bagikan berita ini</h2>
            <p class="mt-1 text-sm leading-relaxed text-stone-500">Sebarkan kabar baik ini agar lebih banyak keluarga yang membutuhkan dapat menjangkaunya.</p>

            <div class="mt-4">
              @include('public.partials.share-buttons', ['shareUrl' => $shareUrl, 'shareTitle' => $shareTitle, 'variant' => 'grid'])
            </div>

          </div>



          {{-- Navigasi sebelum/sesudah --}}

          <nav aria-label="Navigasi berita" class="mt-12 grid gap-4 sm:grid-cols-2">

            @if ($previousPost)

              <a href="{{ url('/berita/'.$previousPost->slug) }}" class="btn-active group rounded-2xl bg-white p-5 ring-1 ring-stone-200 transition hover:ring-forest-600">

                <span class="text-xs font-extrabold uppercase tracking-wider text-stone-500">← Berita sebelumnya</span>

                <span class="mt-2 line-clamp-2 block font-bold leading-snug group-hover:text-forest-800">{{ $previousPost->title }}</span>

              </a>

            @else

              <span></span>

            @endif

            @if ($nextPost)

              <a href="{{ url('/berita/'.$nextPost->slug) }}" class="btn-active group rounded-2xl bg-white p-5 text-right ring-1 ring-stone-200 transition hover:ring-forest-600">

                <span class="text-xs font-extrabold uppercase tracking-wider text-stone-500">Berita berikutnya →</span>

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

                          <span class="block text-xs font-semibold text-stone-500">{{ $related->published_at?->translatedFormat('d F Y') }}</span>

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

          <h2 class="text-balance text-2xl font-extrabold tracking-tight text-forest-950" data-reveal>Baca juga</h2>
          <span class="mt-3 block h-1.5 w-16 rounded-full bg-clay-600" aria-hidden="true"></span>

          <ul class="mt-6 divide-y divide-stone-200 border-y border-stone-200/70">

            @foreach ($relatedPosts as $related)

              <li>
                <a href="{{ url('/berita/'.$related->slug) }}" class="group flex min-h-[44px] items-center gap-4 py-4">
                  @if ($related->cover_path)
                    <img src="{{ asset('storage/'.$related->cover_path) }}" alt="" width="192" height="128" loading="lazy" class="h-16 w-24 shrink-0 rounded-2xl object-cover ring-1 ring-stone-200/70">
                  @else
                    <span class="grid h-16 w-24 shrink-0 place-items-center rounded-2xl bg-forest-800 text-xl font-extrabold text-white/80" aria-hidden="true">{{ strtoupper(substr($related->title, 0, 1)) }}</span>
                  @endif
                  <span class="min-w-0">
                    <span class="block text-xs font-semibold text-stone-500">{{ $related->published_at?->translatedFormat('d F Y') }}</span>
                    <span class="mt-1 line-clamp-2 block font-bold leading-snug group-hover:text-forest-800">{{ $related->title }}</span>
                  </span>
                  <svg class="ml-auto h-5 w-5 shrink-0 text-stone-400 transition group-hover:translate-x-0.5 group-hover:text-forest-800" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 5 7 7-7 7" /></svg>
                </a>
              </li>

            @endforeach

          </ul>

        </section>

      @endif

      <div class="mt-12 border-t border-stone-200 pt-8">
        <a href="{{ url('/berita') }}" class="btn-active inline-flex min-h-[52px] w-full items-center justify-center gap-2 rounded-full bg-forest-800 px-6 font-bold text-white shadow-sm transition hover:bg-forest-700 sm:w-auto">
          <svg class="h-5 w-5 rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
          Kembali ke daftar berita
        </a>
      </div>

    </article>



    {{-- Bar mini mobile saat membaca --}}

    <div id="articleMiniBar" inert class="fixed inset-x-0 bottom-0 z-40 translate-y-full border-t border-stone-200 bg-white/95 px-4 pb-[calc(env(safe-area-inset-bottom)+0.5rem)] pt-2 backdrop-blur transition-transform duration-300 lg:hidden">

      <div class="mx-auto flex max-w-7xl items-center gap-3">

        <a href="{{ url('/berita') }}" class="btn-active inline-flex min-h-[44px] shrink-0 items-center rounded-full bg-forest-800 px-4 text-sm font-bold text-white">Semua Berita</a>

        <p class="min-w-0 flex-1 truncate text-sm font-bold">{{ $post->title }}</p>

        <a href="https://wa.me/?text={{ urlencode($shareTitle) }}%20{{ urlencode($shareUrl) }}" target="_blank" rel="noopener" aria-label="Bagikan berita ini lewat WhatsApp" class="btn-active grid h-11 w-11 shrink-0 place-items-center rounded-full bg-[#128C4E] text-white shadow-sm transition hover:brightness-110">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M21 11.5a8.5 8.5 0 0 1-12.4 7.5L3 21l2-5.4A8.5 8.5 0 1 1 21 11.5Z" /></svg>
        </a>

        <button type="button" data-copy-link data-share-url="{{ $shareUrl }}" class="btn-active grid h-11 w-11 shrink-0 place-items-center rounded-full border border-stone-300 text-stone-700" aria-label="Salin tautan berita">

          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M10 14a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 10a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/></svg>

        </button>

      </div>

    </div>

    <p id="shareFeedbackMobile" class="sr-only" aria-live="polite"></p>

  @else

    <section class="relative overflow-hidden bg-forest-950 text-white">

      @if (file_exists(public_path('storage/demo/real/tentang-rumah.jpg')))

        <img src="{{ asset('storage/demo/real/tentang-rumah.jpg') }}" alt="" width="1920" height="800" fetchpriority="high" class="absolute inset-0 h-full w-full object-cover opacity-50">

      @endif

      <div class="absolute inset-0 bg-gradient-to-r from-forest-950/95 via-forest-950/70 to-forest-900/30"></div>

      <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">

        <nav aria-label="Breadcrumb" class="text-sm text-emerald-100/80" data-reveal>

          <ol class="flex flex-wrap items-center gap-1.5">

            <li><a href="{{ url('/') }}" class="inline-flex min-h-[44px] items-center gap-1.5 hover:text-white hover:underline">

              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 11.5 12 4l9 7.5M5.5 10v9h13v-9"/></svg> Beranda</a></li>

            <li aria-hidden="true">›</li>

            <li aria-current="page" class="font-semibold text-white">Berita</li>

          </ol>

        </nav>

        <h1 class="mt-5 max-w-3xl text-balance text-4xl font-extrabold tracking-tight sm:text-5xl" data-reveal data-scramble>Berita &amp; Informasi</h1>

        <p class="mt-4 max-w-2xl text-pretty text-lg leading-relaxed text-emerald-50/90" data-reveal>Ikuti perkembangan kegiatan dan program Yayasan Marta Peduli Sumba.</p>

      </div>

      <svg class="absolute inset-x-0 bottom-0 h-10 w-full text-sand-50 sm:h-14" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true"><path d="M0,60 C360,120 720,0 1080,40 C1260,60 1380,70 1440,55 L1440,90 L0,90 Z" fill="currentColor"/></svg>

    </section>



    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
      {{-- Filter kategori, pencarian, tahun (AJAX tanpa reload) --}}
      <form id="newsFilterForm" method="GET" action="{{ url('/berita') }}" role="search">
        <div class="chip-scroller -mx-4 flex gap-2 overflow-x-auto px-4 pb-1 sm:mx-0 sm:px-0" role="group" aria-label="Filter kategori berita">
          @foreach (['' => 'Semua'] + \App\Models\Post::CATEGORIES as $key => $label)
            @php($isActive = ($key === '' && $activeCategory === null) || $activeCategory === $key)
            <a href="{{ url('/berita'.($key !== '' ? '?kategori='.$key : '')) }}" data-news-category="{{ $key }}"
               aria-current="{{ $isActive ? 'true' : 'false' }}"
               class="btn-active inline-flex min-h-[48px] shrink-0 items-center rounded-full px-5 text-sm font-bold transition {{ $isActive ? 'bg-forest-800 text-white shadow-md' : 'bg-white text-stone-700 ring-1 ring-stone-300 hover:ring-emerald-600' }}">{{ $label }}</a>
          @endforeach
        </div>
        <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center">
          <label class="relative flex-1">
            <span class="sr-only">Cari berita berdasarkan judul atau isi</span>
            <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-stone-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            <input type="search" name="q" id="newsSearchInput" value="{{ $searchQuery }}" placeholder="Cari berita…"
                   class="min-h-[52px] w-full rounded-full border-stone-300 bg-white py-3 pl-12 pr-4 text-[16px] shadow-sm focus:border-emerald-600 focus:ring-emerald-600" autocomplete="off">
          </label>
          <label class="sr-only" for="newsYearSelect">Filter tahun terbit</label>
          <select name="tahun" id="newsYearSelect" class="min-h-[52px] rounded-full border-stone-300 bg-white px-4 text-[16px] shadow-sm focus:border-emerald-600 focus:ring-emerald-600 sm:w-44">
            <option value="">Semua Tahun</option>
            @foreach ($years as $year)
              <option value="{{ $year }}" @selected($activeYear === $year)>{{ $year }}</option>
            @endforeach
          </select>
          <input type="hidden" name="kategori" id="newsKategoriHidden" value="{{ $activeCategory ?? '' }}">
          <button type="submit" class="btn-active inline-flex min-h-[52px] items-center justify-center rounded-full bg-forest-800 px-7 font-bold text-white transition hover:bg-forest-700">Cari</button>
        </div>
      </form>

      @if (session('newsletter_success'))
        <p class="mt-6 rounded-2xl bg-emerald-50 px-5 py-4 font-semibold text-emerald-900 ring-1 ring-emerald-200" role="status">{{ session('newsletter_success') }}</p>
      @endif
      @if (session('newsletter_error'))
        <p class="mt-6 rounded-2xl bg-red-50 px-5 py-4 font-semibold text-red-800 ring-1 ring-red-200" role="alert">{{ session('newsletter_error') }}</p>
      @endif

      <div class="mt-10 grid items-start gap-10 lg:grid-cols-[minmax(0,1fr)_340px]">
        <div id="newsResults" aria-live="polite" class="min-w-0 transition-opacity duration-200">
          @include('public.partials.news-results', ['posts' => $posts, 'showFeatured' => $showFeatured])
        </div>

        <aside class="space-y-8 lg:sticky lg:top-28" aria-label="Sidebar berita">
          @if ($popularPosts->isNotEmpty())
            <section class="rounded-3xl bg-white p-6 ring-1 ring-stone-200/70" aria-labelledby="berita-terpopuler">
              <h2 id="berita-terpopuler" class="flex items-center gap-2 text-lg font-extrabold tracking-tight text-forest-950">
                <svg class="h-5 w-5 text-clay-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 20v-6m6 6V9m6 11V5m4 15H2"/></svg>
                Berita Terpopuler
              </h2>
              <ol class="mt-5 space-y-5">
                @foreach ($popularPosts as $rank => $popular)
                  <li class="flex items-start gap-3">
                    <span class="ghost-word-dark select-none text-3xl font-extrabold leading-none" aria-hidden="true">{{ $rank + 1 }}</span>
                    @if ($popular->cover_path)
                      <img src="{{ asset('storage/'.$popular->cover_path) }}" alt="" width="96" height="64" loading="lazy" class="h-14 w-20 shrink-0 rounded-xl object-cover">
                    @endif
                    <span class="min-w-0">
                      <a href="{{ url('/berita/'.$popular->slug) }}" class="flex min-h-[44px] items-center text-sm font-bold leading-snug hover:text-forest-800"><span class="line-clamp-2">{{ $popular->title }}</span></a>
                      <span class="mt-1 block text-xs text-stone-500">{{ $popular->published_at?->translatedFormat('d M Y') }} · {{ number_format($popular->views_count, 0, ',', '.') }}× dibaca</span>
                    </span>
                  </li>
                @endforeach
              </ol>
            </section>
          @endif

          <section class="overflow-hidden rounded-3xl bg-forest-900 text-white" aria-labelledby="langganan-berita">
            <div class="p-6">
              <h2 id="langganan-berita" class="flex items-center gap-2 text-lg font-extrabold tracking-tight">
                <svg class="h-6 w-6 text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 7.5 12 13l9-5.5M4.5 5h15A1.5 1.5 0 0 1 21 6.5v11a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 17.5v-11A1.5 1.5 0 0 1 4.5 5Z"/></svg>
                Berlangganan Berita
              </h2>
              <p class="mt-2 text-sm leading-relaxed text-emerald-50/85">Dapatkan informasi terbaru tentang kegiatan dan program kami langsung di email Anda.</p>
              <form method="POST" action="{{ route('berita.langganan') }}" class="mt-4">
                @csrf
                <div class="absolute -left-[9999px]" aria-hidden="true">
                  <label>Biarkan kosong <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>
                <label class="sr-only" for="newsletterEmail">Alamat email Anda</label>
                <div class="flex gap-2">
                  <input id="newsletterEmail" type="email" name="email" required placeholder="Email Anda" autocomplete="email"
                         class="min-h-[52px] min-w-0 flex-1 rounded-full border-white/20 bg-white/10 px-4 text-white placeholder:text-emerald-100/60 focus:border-amber-300 focus:ring-amber-300">
                  <button type="submit" aria-label="Berlangganan berita"
                          class="btn-active grid h-[52px] w-[52px] shrink-0 place-items-center rounded-full bg-clay-600 text-white shadow-lg transition hover:bg-clay-500">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3.4 20.4 21.8 12 3.4 3.6l2.7 6.8L14 12 6.1 13.6l-2.7 6.8Z"/></svg>
                  </button>
                </div>
                @error('email')
                  <p class="mt-2 text-sm font-semibold text-red-200" role="alert">{{ $message }}</p>
                @enderror
              </form>
              <p class="mt-3 text-xs leading-relaxed text-emerald-100/60">Kami mengirim tautan konfirmasi ke email Anda. Tanpa spam — berhenti berlangganan kapan saja.</p>
            </div>
          </section>
        </aside>
      </div>
    </section>
  @endif

@endsection
