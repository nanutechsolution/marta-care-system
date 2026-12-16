@extends('public.layout')

@section('title', 'Program')
@section('meta_description', 'Program Yayasan Marta Peduli Sumba untuk Sumba Barat Daya yang lebih sehat dan berdaya — kesehatan, pendidikan, air bersih, dan pemberdayaan keluarga, dengan target terukur dan pendampingan kader setempat.')

@section('content')
  <section class="relative overflow-hidden bg-forest-950 text-white">
    @if (file_exists(public_path('storage/demo/real/hero.jpg')))
      <img src="{{ asset('storage/demo/real/hero.jpg') }}" alt="" width="1920" height="800" fetchpriority="high" class="absolute inset-0 h-full w-full object-cover opacity-50">
    @endif
    <div class="absolute inset-0 bg-gradient-to-r from-forest-950/95 via-forest-950/70 to-forest-900/30"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
      <nav aria-label="Breadcrumb" class="text-sm text-emerald-100/80" data-reveal>
        <ol class="flex flex-wrap items-center gap-1.5">
          <li><a href="{{ url('/') }}" class="inline-flex min-h-[44px] items-center gap-1.5 hover:text-white hover:underline">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 11.5 12 4l9 7.5M5.5 10v9h13v-9" /></svg> Beranda</a></li>
          <li aria-hidden="true">›</li>
          <li aria-current="page" class="font-semibold text-white">Program</li>
        </ol>
      </nav>
      <h1 class="mt-5 max-w-3xl text-balance text-4xl font-extrabold tracking-tight sm:text-5xl" data-reveal data-scramble>Program Kami</h1>
      <p class="mt-4 max-w-2xl text-pretty text-lg leading-relaxed text-emerald-50/90" data-reveal>Untuk Sumba Barat Daya yang lebih sehat dan berdaya — setiap program dirancang bersama masyarakat dan perangkat desa, dengan target terukur serta pendampingan kader setempat.</p>
    </div>
    <svg class="absolute inset-x-0 bottom-0 h-10 w-full text-sand-50 sm:h-14" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true"><path d="M0,60 C360,120 720,0 1080,40 C1260,60 1380,70 1440,55 L1440,90 L0,90 Z" fill="currentColor" /></svg>
  </section>

  <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8" aria-labelledby="daftar-program">
    <h2 id="daftar-program" class="sr-only">Daftar program</h2>

    @if (!empty($categoryChips) && count($categoryChips) > 1)
      <div class="chip-scroller -mx-4 flex gap-2 overflow-x-auto px-4 pb-1 sm:mx-0 sm:px-0" role="group" aria-label="Filter kategori program" data-reveal>
        @foreach ($categoryChips as $chip)
          <a href="{{ $chip['param'] !== '' ? url('/program?kategori='.urlencode($chip['param'])) : url('/program') }}"
             @if ($chip['active']) aria-current="true" @endif
             class="btn-active inline-flex min-h-[48px] shrink-0 items-center gap-1.5 rounded-full px-5 text-sm font-bold transition {{ $chip['active'] ? 'bg-forest-800 text-white shadow-md' : 'bg-white text-stone-700 ring-1 ring-stone-300 hover:ring-emerald-600' }}">
            {{ $chip['label'] }}
            <span class="tabular-nums text-xs {{ $chip['active'] ? 'text-emerald-100/80' : 'text-stone-500' }}">{{ $chip['count'] }}</span>
          </a>
        @endforeach
      </div>
    @endif

    @if (!empty($activeCategory))
      <p class="mt-6 flex flex-wrap items-center gap-3 rounded-2xl bg-emerald-50 px-5 py-4 font-semibold text-emerald-900 ring-1 ring-emerald-200" role="status" data-reveal>
        Menampilkan program kategori “{{ $activeCategory }}”.
        <a href="{{ url('/program') }}" class="btn-active inline-flex min-h-[44px] items-center rounded-full bg-white px-4 text-sm font-bold text-forest-900 ring-1 ring-emerald-300 transition hover:ring-emerald-600">Tampilkan Semua Program</a>
      </p>
    @endif

    <div class="mt-10">
    @forelse ($programs as $i => $program)
      <article class="lift stack-card mb-10 grid overflow-hidden rounded-3xl bg-white shadow-xl ring-1 ring-stone-200 md:grid-cols-5 {{ $i % 2 === 1 ? 'md:[&>*:first-child]:order-2' : '' }}" style="top: calc(5.5rem + {{ $i }} * 0.85rem)" data-reveal data-tilt>
        @if ($program->cover_path)
          <img data-clip src="{{ asset('storage/'.$program->cover_path) }}" alt="Program {{ $program->name }}" width="1200" height="800" loading="lazy" class="h-60 w-full object-cover md:col-span-2 md:h-full">
        @else
          <div class="grid h-60 place-items-center bg-forest-800 text-6xl font-extrabold text-white/30 md:col-span-2 md:h-full">{{ strtoupper(substr($program->name, 0, 1)) }}</div>
        @endif
        <div class="relative p-7 md:col-span-3 lg:p-10">
          <span class="ghost-word-dark pointer-events-none absolute right-4 top-2 select-none text-7xl font-extrabold leading-none" aria-hidden="true">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
          <p class="flex flex-wrap items-center gap-2">
            @if ($program->category)
              <span class="inline-flex min-h-[28px] items-center rounded-full bg-emerald-50 px-2.5 text-[11px] font-extrabold uppercase tracking-wide text-emerald-800 ring-1 ring-emerald-200">{{ $program->category->name }}</span>
            @endif
            <span class="text-xs font-bold tracking-wide text-stone-500 tabular-nums">{{ $program->code }}</span>
          </p>
          <h2 class="mt-3 text-balance text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $program->name }}</h2>
          <p class="mt-3 whitespace-pre-line leading-relaxed text-stone-600">{{ $program->description }}</p>
          <div class="mt-6 flex flex-wrap gap-x-8 gap-y-2 text-sm font-semibold text-stone-700">
            <span class="tabular-nums">Periode: {{ $program->period_start?->translatedFormat('d F Y') }} s.d. {{ $program->period_end?->translatedFormat('d F Y') }}</span>
            @if ($program->funding_source)
              <span>Sumber dana: {{ $program->funding_source }}</span>
            @endif
          </div>
          @if ($program->indicators->isNotEmpty())
            <ul class="mt-6 grid gap-3 sm:grid-cols-2">
              @foreach ($program->indicators as $indicator)
                <li class="rounded-xl bg-sand-100 px-4 py-3">
                  <span class="block text-sm font-bold tabular-nums text-forest-900">{{ number_format((float) $indicator->target_value, 0, ',', '.') }} {{ $indicator->unit }}</span>
                  <span class="text-sm text-stone-600">{{ $indicator->name }}</span>
                </li>
              @endforeach
            </ul>
          @endif
        </div>
      </article>
    @empty
      <div class="rounded-3xl border border-dashed border-stone-300 bg-white p-10 text-center" data-reveal>
        @if (!empty($activeCategory))
          <p class="text-lg font-bold">Belum ada program pada kategori ini</p>
          <p class="mx-auto mt-2 max-w-md text-stone-600">Program kategori “{{ $activeCategory }}” belum diterbitkan. Lihat seluruh program yang sedang berjalan.</p>
          <p class="mt-5"><a href="{{ url('/program') }}" class="btn-active inline-flex min-h-[48px] items-center rounded-full bg-forest-800 px-6 font-bold text-white transition hover:bg-forest-700">Tampilkan Semua Program</a></p>
        @else
          <p class="text-lg font-bold">Belum ada program yang dipublikasikan</p>
          <p class="mx-auto mt-2 max-w-md text-stone-600">Program aktif akan tampil di halaman ini setelah disetujui Ketua Yayasan dan pengelola menerbitkannya.</p>
        @endif
      </div>
    @endforelse
    </div>
  </section>

  {{-- CTA PENUTUP (konsisten dengan band penutup Profil) --}}
  <section class="relative overflow-hidden" aria-label="Ajakan menjelajahi kegiatan dan transparansi">
    @if (file_exists(public_path('storage/demo/real/hero.jpg')))
      <img src="{{ asset('storage/demo/real/hero.jpg') }}" alt="" width="1920" height="700" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
    @endif
    <div class="absolute inset-0 bg-gradient-to-r from-forest-950/90 via-forest-950/70 to-forest-900/30"></div>
    <div class="relative mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-8 px-4 py-20 sm:px-6 lg:px-8">
      <div class="max-w-2xl" data-reveal>
        <h2 class="text-balance text-3xl font-extrabold leading-snug tracking-tight text-white sm:text-4xl">Dari program menuju aksi nyata di desa-desa.</h2>
        <p class="mt-3 leading-relaxed text-emerald-50/85">Lihat jadwal kegiatan lapangan dan pertanggungjawaban dana yang terbuka untuk diperiksa.</p>
      </div>
      <div class="flex flex-wrap gap-3" data-reveal data-delay="0.1">
        <a href="{{ url('/kegiatan') }}" data-magnetic class="btn-active inline-flex min-h-[54px] items-center gap-2 rounded-full bg-amber-400 px-7 font-extrabold text-forest-950 shadow-xl transition hover:bg-amber-300">Lihat Kegiatan
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" /></svg></a>
        <a href="{{ url('/transparansi') }}" class="btn-active inline-flex min-h-[54px] items-center rounded-full bg-white/10 px-7 font-bold text-white ring-1 ring-white/35 backdrop-blur transition hover:bg-white/20">Transparansi Dana</a>
      </div>
    </div>
  </section>
@endsection
