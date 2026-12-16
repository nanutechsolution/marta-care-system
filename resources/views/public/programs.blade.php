@extends('public.layout')

@section('title', 'Program')

@section('content')
  <section class="relative overflow-hidden bg-forest-950 text-white">
    <p class="ghost-word pointer-events-none absolute -right-4 top-6 select-none text-[26vw] font-extrabold leading-none lg:text-[13rem]" aria-hidden="true">PROGRAM</p>
    <div class="relative mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
      <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-emerald-300" data-reveal>Yang kami kerjakan</p>
      <h1 class="mt-4 max-w-3xl text-balance text-4xl font-extrabold tracking-tight sm:text-5xl" data-reveal data-scramble>Program untuk Sumba Barat Daya yang lebih sehat dan berdaya.</h1>
      <p class="mt-5 max-w-2xl text-pretty leading-relaxed text-stone-300" data-reveal>Setiap program dirancang bersama masyarakat dan perangkat desa, dengan target terukur serta pendampingan kader setempat. Berikut program yang telah disetujui dan sedang berjalan.</p>
    </div>
  </section>

  <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    @if (!empty($activeCategory))
      <p class="mb-10 flex flex-wrap items-center gap-3 rounded-2xl bg-emerald-50 px-5 py-4 font-semibold text-emerald-900 ring-1 ring-emerald-200" role="status" data-reveal>
        Menampilkan program kategori “{{ $activeCategory }}”.
        <a href="{{ url('/program') }}" class="btn-active inline-flex min-h-[40px] items-center rounded-full bg-white px-4 text-sm font-bold text-forest-900 ring-1 ring-emerald-300 transition hover:ring-emerald-600">Tampilkan Semua Program</a>
      </p>
    @endif
    @forelse ($programs as $i => $program)
      <article class="lift stack-card mb-10 grid overflow-hidden rounded-3xl bg-white shadow-xl ring-1 ring-stone-200 md:grid-cols-5 {{ $i % 2 === 1 ? 'md:[&>*:first-child]:order-2' : '' }}" style="top: calc(5.5rem + {{ $i }} * 0.85rem)" data-reveal data-tilt>
        @if ($program->cover_path)
          <img data-clip src="{{ asset('storage/'.$program->cover_path) }}" alt="Program {{ $program->name }}" width="1200" height="800" loading="lazy" class="h-60 w-full object-cover md:col-span-2 md:h-full">
        @else
          <div class="grid h-60 place-items-center bg-forest-800 text-6xl font-extrabold text-white/30 md:col-span-2 md:h-full">{{ strtoupper(substr($program->name, 0, 1)) }}</div>
        @endif
        <div class="relative p-7 md:col-span-3 lg:p-10">
          <span class="ghost-word-dark pointer-events-none absolute right-4 top-2 select-none text-7xl font-extrabold leading-none" aria-hidden="true">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
          <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-clay-600">{{ $program->category?->name }} · {{ $program->code }}</p>
          <h2 class="mt-3 text-balance text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $program->name }}</h2>
          <p class="mt-3 whitespace-pre-line leading-relaxed text-stone-600">{{ $program->description }}</p>
          <div class="mt-6 flex flex-wrap gap-x-8 gap-y-2 text-sm font-semibold text-stone-700">
            <span>Periode: {{ $program->period_start?->translatedFormat('d F Y') }} s.d. {{ $program->period_end?->translatedFormat('d F Y') }}</span>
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
        <p class="text-lg font-bold">Belum ada program yang dipublikasikan</p>
        <p class="mx-auto mt-2 max-w-md text-stone-600">Program aktif akan tampil di halaman ini setelah disetujui Ketua Yayasan dan pengelola menerbitkannya.</p>
      </div>
    @endforelse
  </section>

  <div class="marquee-reverse overflow-hidden bg-clay-600 py-3" tabindex="0" aria-label="Semangat kami: sehat, terdidik, berdaya, mandiri">
    <div class="marquee-reverse-track flex w-max items-center gap-10 pr-10 text-sm font-extrabold uppercase tracking-[0.22em] text-white">
      @for ($r = 0; $r < 2; $r++)
        @foreach (['Sehat', 'Terdidik', 'Berdaya', 'Mandiri', 'Terbuka'] as $word)
          <span @if ($r === 1) aria-hidden="true" @endif class="whitespace-nowrap">{{ $word }}</span>
          <span aria-hidden="true" class="text-white/50">·</span>
        @endforeach
      @endfor
    </div>
  </div>
@endsection
