@extends('public.layout')

@section('title', 'Beranda')

@section('content')
  {{-- HERO --}}
  <section data-hero class="relative overflow-hidden bg-forest-950 text-white">
    @if (file_exists(public_path('storage/demo/real/hero.jpg')))
      <img data-hero-image src="{{ asset('storage/demo/real/hero.jpg') }}" alt="" width="1920" height="1080" fetchpriority="high" class="absolute inset-0 h-[120%] w-full object-cover opacity-70">
    @elseif (file_exists(public_path('storage/demo/hero.png')))
      <img data-hero-image src="{{ asset('storage/demo/hero.png') }}" alt="" width="1920" height="1080" fetchpriority="high" class="absolute inset-0 h-[120%] w-full object-cover opacity-70">
    @endif
    <div class="absolute inset-0 bg-gradient-to-r from-forest-950/95 via-forest-950/70 to-forest-900/30"></div>
    <div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-forest-950 to-transparent"></div>

    <p class="absolute bottom-44 left-6 hidden rotate-180 text-[11px] font-bold tracking-[0.35em] text-white/50 [writing-mode:vertical-rl] xl:block" aria-hidden="true">SUMBA BARAT DAYA — NUSA TENGGARA TIMUR</p>

    <div class="absolute right-10 top-36 hidden lg:block" aria-hidden="true">
      <div class="relative h-36 w-36">
        <svg class="spin-slow h-full w-full text-emerald-200/80" viewBox="0 0 100 100">
          <defs><path id="badgeCircle" d="M50,50 m-38,0 a38,38 0 1,1 76,0 a38,38 0 1,1 -76,0" /></defs>
          <text font-size="8" letter-spacing="2.6" fill="currentColor" font-weight="700"><textPath href="#badgeCircle">YAYASAN MARTA PEDULI SUMBA • SEJAK 2015 •</textPath></text>
        </svg>
        <svg class="absolute left-1/2 top-1/2 h-7 w-7 -translate-x-1/2 -translate-y-1/2 text-emerald-200/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 4v16m0 0 6-6m-6 6-6-6"/></svg>
      </div>
    </div>

    <div class="relative mx-auto max-w-7xl px-4 pb-28 pt-16 sm:px-6 md:pt-24 lg:px-8">
      <p data-hero-eyebrow class="inline-flex min-h-[44px] items-center gap-2 rounded-full border border-white/30 bg-white/10 px-4 text-xs font-bold uppercase tracking-[0.18em] text-emerald-100 backdrop-blur">
        Yayasan Marta Peduli Sumba · NTT
      </p>
      @php($heroWords = array_values(array_filter(explode(' ', $headline))))
      @php($heroChunk = max(1, (int) ceil(count($heroWords) / 3)))
      <h1 data-hero-title class="mt-6 max-w-4xl text-balance text-4xl font-extrabold leading-[1.05] tracking-tight sm:text-5xl lg:text-7xl">
        @for ($i = 0; $i < 3; $i++)
          @php($line = implode(' ', array_slice($heroWords, $i * $heroChunk, $heroChunk)))
          @if ($line !== '')
            <span class="hero-line block {{ $i === 1 ? 'text-emerald-300' : '' }}">{{ $line }}</span>
          @endif
        @endfor
      </h1>
      <p data-hero-sub class="mt-6 max-w-2xl text-pretty text-base leading-relaxed text-stone-200 sm:text-lg">{{ $subheadline }}</p>
      <div class="mt-9 flex flex-wrap gap-3">
        <a data-hero-cta data-magnetic href="{{ url('/program') }}" class="btn-active inline-flex min-h-[52px] items-center rounded-full bg-clay-600 px-7 font-bold text-white shadow-lg shadow-clay-600/30 transition hover:bg-clay-500">Lihat Program Kami</a>
        <a data-hero-cta data-magnetic href="{{ url('/transparansi') }}" class="btn-active inline-flex min-h-[52px] items-center rounded-full border border-white/40 bg-white/10 px-7 font-semibold backdrop-blur transition hover:bg-white/20">Transparansi Dana</a>
      </div>
    </div>

  </section>

  <div class="relative z-10 mx-auto -mt-16 max-w-7xl px-4 sm:px-6 lg:px-8">
      <dl data-hero-stats class="grid grid-cols-2 gap-px overflow-hidden rounded-2xl bg-stone-950/80 shadow-2xl ring-1 ring-white/20 backdrop-blur lg:grid-cols-4">
        <div class="bg-forest-900/90 px-6 py-6">
          <dt class="text-xs font-bold uppercase tracking-wider text-emerald-200">Program Aktif</dt>
          <dd class="mt-1 text-4xl font-extrabold tabular-nums text-white" data-count="{{ $stats['programs'] }}">{{ number_format($stats['programs'], 0, ',', '.') }}</dd>
        </div>
        <div class="bg-forest-900/90 px-6 py-6">
          <dt class="text-xs font-bold uppercase tracking-wider text-emerald-200">Penerima Terverifikasi</dt>
          <dd class="mt-1 text-4xl font-extrabold tabular-nums text-white" data-count="{{ $stats['beneficiaries'] }}">{{ number_format($stats['beneficiaries'], 0, ',', '.') }}</dd>
        </div>
        <div class="bg-forest-900/90 px-6 py-6">
          <dt class="text-xs font-bold uppercase tracking-wider text-emerald-200">Kegiatan Terlaksana</dt>
          <dd class="mt-1 text-4xl font-extrabold tabular-nums text-white" data-count="{{ $stats['activities'] }}">{{ number_format($stats['activities'], 0, ',', '.') }}</dd>
        </div>
        <div class="bg-forest-900/90 px-6 py-6">
          <dt class="text-xs font-bold uppercase tracking-wider text-emerald-200">Desa Terlayani</dt>
          <dd class="mt-1 text-4xl font-extrabold tabular-nums text-white" data-count="{{ $stats['villages'] }}">{{ number_format($stats['villages'], 0, ',', '.') }}</dd>
        </div>
      </dl>
  </div>

  {{-- MARQUEE MITRA --}}
  @if ($partnerNames->isNotEmpty())
    <section class="border-b border-stone-200 bg-white pt-10" aria-label="Mitra kami">
      <div class="marquee overflow-hidden py-6" tabindex="0" aria-label="Daftar mitra (berhenti saat diarahkan atau difokuskan)">
        <div class="marquee-track flex w-max items-center gap-14 pr-14">
          @foreach (array_merge($partnerNames->all(), $partnerNames->all()) as $i => $partner)
            <span @if ($i >= $partnerNames->count()) aria-hidden="true" @endif class="whitespace-nowrap text-lg font-extrabold tracking-tight text-stone-500">{{ $partner }}</span>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  {{-- PROGRAM UNGGULAN + GRID --}}
  @if ($programs->isNotEmpty())
    <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
      <div class="flex flex-wrap items-end justify-between gap-4" data-reveal>
        <div>
          <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-clay-600">Apa yang kami kerjakan</p>
          <h2 class="mt-3 max-w-xl text-balance text-3xl font-extrabold tracking-tight sm:text-4xl" data-scramble>Program yang lahir dari kebutuhan desa, dijalankan bersama warga.</h2>
        </div>
        <a href="{{ url('/program') }}" class="btn-active inline-flex min-h-[48px] items-center rounded-full border-2 border-forest-800 px-6 font-bold text-forest-800 transition hover:bg-forest-800 hover:text-white">Semua Program</a>
      </div>

      @php($featured = $programs->first())
      <article class="lift mt-10 grid overflow-hidden rounded-3xl bg-white shadow-xl ring-1 ring-stone-200 lg:grid-cols-2" data-reveal>
        @if ($featured->cover_path)
          <img src="{{ asset('storage/'.$featured->cover_path) }}" alt="Program {{ $featured->name }}" width="1200" height="800" loading="lazy" class="h-64 w-full object-cover lg:h-full">
        @else
          <div class="grid h-64 place-items-center bg-forest-800 text-6xl font-extrabold text-white/30 lg:h-full">{{ strtoupper(substr($featured->name, 0, 1)) }}</div>
        @endif
        <div class="flex flex-col justify-center p-8 lg:p-12">
          <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-clay-600">{{ $featured->category?->name }} · Unggulan</p>
          <h3 class="mt-3 text-balance text-3xl font-extrabold tracking-tight">{{ $featured->name }}</h3>
          <p class="mt-4 leading-relaxed text-stone-600">{{ $featured->description }}</p>
          <p class="mt-5 text-sm font-semibold text-stone-500">Periode {{ $featured->period_start?->translatedFormat('d F Y') }} s.d. {{ $featured->period_end?->translatedFormat('d F Y') }}</p>
          <a href="{{ url('/program') }}" class="btn-active mt-8 inline-flex min-h-[48px] w-fit items-center rounded-full bg-forest-800 px-6 font-bold text-white transition hover:bg-forest-700">Pelajari Program Ini</a>
        </div>
      </article>

      @if ($programs->count() > 1)
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
          @foreach ($programs->skip(1) as $i => $program)
            <article class="lift group overflow-hidden rounded-2xl bg-white ring-1 ring-stone-200" data-reveal data-tilt data-delay="{{ $i * 0.08 }}">
              @if ($program->cover_path)
                <div class="overflow-hidden">
                  <img src="{{ asset('storage/'.$program->cover_path) }}" alt="Program {{ $program->name }}" width="1200" height="800" loading="lazy" class="aspect-[3/2] w-full object-cover transition duration-500 group-hover:scale-105">
                </div>
              @else
                <div class="grid aspect-[3/2] place-items-center bg-forest-800 text-5xl font-extrabold text-white/30">{{ strtoupper(substr($program->name, 0, 1)) }}</div>
              @endif
              <div class="p-5">
                <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-clay-600">{{ $program->category?->name }}</p>
                <h3 class="mt-2 text-lg font-bold leading-snug">{{ $program->name }}</h3>
                <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-stone-600">{{ $program->description }}</p>
              </div>
            </article>
          @endforeach
        </div>
      @endif
    </section>
  @endif

  {{-- STRIP SEMANGAT --}}
  <div class="marquee-reverse -rotate-1 scale-[1.02] overflow-hidden bg-clay-600 py-3 shadow-lg" tabindex="0" aria-label="Semangat kami: sehat, terdidik, berdaya, mandiri">
    <div class="marquee-reverse-track flex w-max items-center gap-10 pr-10 text-sm font-extrabold uppercase tracking-[0.22em] text-white">
      @for ($r = 0; $r < 2; $r++)
        @foreach (['Sehat', 'Terdidik', 'Berdaya', 'Mandiri', 'Terbuka'] as $word)
          <span @if ($r === 1) aria-hidden="true" @endif class="whitespace-nowrap">{{ $word }}</span>
          <span aria-hidden="true" class="text-white/50">·</span>
        @endforeach
      @endfor
    </div>
  </div>

  {{-- GALERI --}}
  @if ($galleryItems->isNotEmpty())
    <section class="bg-white py-20" aria-label="Galeri kegiatan">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" data-reveal>
        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-clay-600">Dari lapangan</p>
        <h2 class="mt-3 text-balance text-3xl font-extrabold tracking-tight sm:text-4xl" data-scramble>Cerita yang kami dampingi, setiap pekan.</h2>
      </div>
      <div class="chip-scroller mt-10 flex snap-x snap-mandatory gap-5 overflow-x-auto px-4 pb-4 sm:px-6 lg:px-8" data-reveal>
        @foreach ($galleryItems as $item)
          <figure class="lift w-[82vw] max-w-sm shrink-0 snap-start overflow-hidden rounded-2xl bg-stone-100 ring-1 ring-stone-200 sm:w-[380px]">
            <img src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->caption ?? 'Dokumentasi kegiatan yayasan' }}" width="900" height="650" loading="lazy" class="aspect-[3/2] w-full object-cover">
            <figcaption class="px-5 py-4 text-sm font-medium text-stone-600">{{ $item->caption ?? $item->gallery?->title }}</figcaption>
          </figure>
        @endforeach
      </div>
    </section>
  @endif

  {{-- PETA SEBARAN DESA --}}
  <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8" aria-label="Peta sebaran desa wilayah kerja">
    <div class="flex flex-wrap items-end justify-between gap-4" data-reveal>
      <div>
        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-clay-600">Peta sebaran</p>
        <h2 class="mt-3 max-w-xl text-balance text-3xl font-extrabold tracking-tight sm:text-4xl" data-scramble>Hadir di desa-desa Sumba Barat Daya.</h2>
      </div>
      <p class="max-w-sm text-sm leading-relaxed text-stone-600">Titik-titik berdenyut menandai desa-desa pendampingan aktif — dari pesisir Kodi hingga perbukitan Wewewa.</p>
    </div>
    <div class="mt-10" data-reveal>
      @include('public.partials.village-map', ['villages' => $villages])
      <ul class="mt-6 flex flex-wrap justify-center gap-2" aria-label="Daftar desa">
        @foreach ($villages as $village)
          <li class="inline-flex min-h-[36px] items-center gap-2 rounded-full bg-white px-3.5 text-xs font-bold text-forest-900 ring-1 ring-stone-200">
            <span class="h-2 w-2 rounded-full bg-emerald-600" aria-hidden="true"></span>{{ $village->name }}
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- BERITA --}}
  @if ($posts->isNotEmpty())
    <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
      <div class="flex flex-wrap items-end justify-between gap-4" data-reveal>
        <div>
          <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-clay-600">Kabar terbaru</p>
          <h2 class="mt-3 text-balance text-3xl font-extrabold tracking-tight sm:text-4xl" data-scramble>Berita dari desa-desa mitra.</h2>
        </div>
        <a href="{{ url('/berita') }}" class="btn-active inline-flex min-h-[48px] items-center rounded-full border-2 border-forest-800 px-6 font-bold text-forest-800 transition hover:bg-forest-800 hover:text-white">Semua Berita</a>
      </div>
      <div class="mt-10 grid gap-6 md:grid-cols-3">
        @foreach ($posts as $i => $post)
          <article class="lift group overflow-hidden rounded-2xl bg-white ring-1 ring-stone-200" data-reveal data-tilt data-delay="{{ $i * 0.08 }}">
            @if ($post->cover_path)
              <div class="overflow-hidden">
                <img src="{{ asset('storage/'.$post->cover_path) }}" alt="Ilustrasi berita: {{ $post->title }}" width="1200" height="750" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">
              </div>
            @endif
            <div class="p-6">
              <p class="text-xs font-semibold text-stone-500">{{ $post->published_at?->translatedFormat('d F Y') }}</p>
              <h3 class="mt-2 text-lg font-bold leading-snug"><a class="transition hover:text-forest-800" href="{{ url('/berita/'.$post->slug) }}">{{ $post->title }}</a></h3>
              <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-stone-600">{{ \Illuminate\Support\Str::limit(strip_tags($post->body ?? ''), 170) }}</p>
            </div>
          </article>
        @endforeach
      </div>
    </section>
  @endif

  {{-- CTA DONASI --}}
  <section class="mx-auto max-w-7xl px-4 pb-24 sm:px-6 lg:px-8">
    <div class="relative overflow-hidden rounded-3xl bg-forest-900 px-6 py-14 text-center text-white sm:px-12" data-reveal>
      <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-emerald-500/20 blur-3xl" aria-hidden="true"></div>
      <div class="pointer-events-none absolute -bottom-24 -left-16 h-72 w-72 rounded-full bg-clay-600/25 blur-3xl" aria-hidden="true"></div>
      <div class="relative mx-auto max-w-2xl">
        <h2 class="text-balance text-3xl font-extrabold tracking-tight sm:text-4xl">Kebaikan Anda menjadi layanan nyata di desa.</h2>
        <p class="mt-4 leading-relaxed text-emerald-100/90">Setiap donasi dicatat, dijurnalkan, dan dilaporkan pada halaman Transparansi. Kecil atau besar, kontribusi Anda menggerakkan kader, guru, dan bidan desa.</p>
        @php($donationInfo = \App\Models\Setting::getString('donation_info'))
        @if ($donationInfo)
          <p class="mx-auto mt-6 max-w-xl rounded-2xl bg-white/10 px-5 py-4 text-sm leading-relaxed ring-1 ring-white/20">{{ $donationInfo }}</p>
        @endif
        <a href="{{ url('/kontak') }}" class="btn-active mt-8 inline-flex min-h-[52px] items-center rounded-full bg-clay-600 px-8 font-bold text-white shadow-lg transition hover:bg-clay-500">Hubungi Kami untuk Berdonasi</a>
      </div>
    </div>
  </section>
@endsection
