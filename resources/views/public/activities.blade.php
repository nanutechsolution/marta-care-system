@extends('public.layout')

@section('title', 'Kegiatan')
@section('meta_description', 'Jadwal dan realisasi kegiatan lapangan Yayasan Marta Peduli Sumba di desa-desa wilayah kerja Sumba Barat Daya.')

@section('content')
  <section class="relative overflow-hidden bg-forest-950 text-white">
    @if (file_exists(public_path('storage/demo/real/profil-hero.jpg')))
      <img src="{{ asset('storage/demo/real/profil-hero.jpg') }}" alt="" width="1920" height="800" fetchpriority="high" class="absolute inset-0 h-full w-full object-cover opacity-50">
    @endif
    <div class="absolute inset-0 bg-gradient-to-r from-forest-950/95 via-forest-950/70 to-forest-900/30"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
      <nav aria-label="Breadcrumb" class="text-sm text-emerald-100/80" data-reveal>
        <ol class="flex flex-wrap items-center gap-1.5">
          <li><a href="{{ url('/') }}" class="inline-flex min-h-[44px] items-center gap-1.5 hover:text-white hover:underline">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 11.5 12 4l9 7.5M5.5 10v9h13v-9" /></svg> Beranda</a></li>
          <li aria-hidden="true">›</li>
          <li aria-current="page" class="font-semibold text-white">Kegiatan</li>
        </ol>
      </nav>
      <h1 class="mt-5 max-w-3xl text-balance text-4xl font-extrabold tracking-tight sm:text-5xl" data-reveal data-scramble>Kegiatan</h1>
      <p class="mt-4 max-w-2xl text-pretty text-lg leading-relaxed text-emerald-50/90" data-reveal>Kegiatan lapangan yang sedang dan telah berjalan — dari kelas ibu hamil hingga perbaikan titik air, setiap kegiatan dijadwalkan, dilaksanakan bersama warga, dan dilaporkan realisasinya.</p>
      <p class="mt-6" data-reveal>
        <a href="{{ url('/galeri') }}" class="btn-active inline-flex min-h-[48px] items-center gap-1.5 rounded-full bg-white/10 px-6 font-bold text-white ring-1 ring-white/35 backdrop-blur transition hover:bg-white/20">Lihat Galeri Foto
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" /></svg></a>
      </p>
    </div>
    <svg class="absolute inset-x-0 bottom-0 h-10 w-full text-sand-50 sm:h-14" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true"><path d="M0,60 C360,120 720,0 1080,40 C1260,60 1380,70 1440,55 L1440,90 L0,90 Z" fill="currentColor" /></svg>
  </section>

  <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8" aria-labelledby="jadwal-kegiatan">
    <h2 id="jadwal-kegiatan" class="text-balance text-3xl font-extrabold tracking-tight text-forest-950 sm:text-4xl" data-reveal data-scramble>Jadwal &amp; Realisasi Kegiatan</h2>
    <span class="mt-3 block h-1.5 w-16 rounded-full bg-clay-600" aria-hidden="true"></span>
    <div class="mt-10">
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
      @forelse ($activities as $i => $activity)
        @php($statusMeta = [
            'terjadwal' => ['Terjadwal', 'bg-sky-100 text-sky-900'],
            'berlangsung' => ['Berlangsung', 'bg-amber-100 text-amber-900'],
            'selesai' => ['Selesai', 'bg-emerald-100 text-emerald-900'],
            'batal' => ['Batal', 'bg-red-100 text-red-800'],
        ][$activity->status] ?? [$activity->status, 'bg-stone-100 text-stone-700'])
        <article class="lift rounded-3xl bg-white p-6 ring-1 ring-stone-200/70" data-reveal data-delay="{{ ($i % 3) * 0.08 }}" data-tilt>
          <div class="flex items-start justify-between gap-3">
            <div class="text-center">
              <p class="text-3xl font-extrabold leading-none tabular-nums text-forest-900">{{ $activity->scheduled_at?->format('d') }}</p>
              <p class="mt-1 text-xs font-extrabold uppercase tracking-wider text-clay-600">{{ $activity->scheduled_at?->translatedFormat('M Y') }}</p>
            </div>
            <span class="inline-flex min-h-[32px] items-center rounded-full px-3 text-xs font-extrabold {{ $statusMeta[1] }}">{{ $statusMeta[0] }}</span>
          </div>
          <h2 class="mt-4 text-balance text-xl font-extrabold leading-snug tracking-tight">{{ $activity->name }}</h2>
          <dl class="mt-4 space-y-2 text-sm text-stone-600">
            @if ($activity->program)
              <div class="flex gap-2"><dt class="w-20 shrink-0 font-bold text-stone-800">Program</dt><dd>{{ $activity->program->name }}</dd></div>
            @endif
            <div class="flex gap-2">
              <dt class="w-20 shrink-0 font-bold text-stone-800">Waktu</dt>
              <dd>{{ $activity->scheduled_at?->translatedFormat('d F Y · H:i') }} WITA</dd>
            </div>
            @if ($activity->village)
              <div class="flex gap-2">
                <dt class="w-20 shrink-0 font-bold text-stone-800">Lokasi</dt>
                <dd>{{ $activity->village->name }}{{ $activity->village->district ? ' · '.$activity->village->district->name : '' }}{{ $activity->location_note ? ' — '.$activity->location_note : '' }}</dd>
              </div>
            @endif
          </dl>
        </article>
      @empty
        <p class="rounded-3xl border border-dashed border-stone-300 bg-white p-10 text-center text-stone-600 md:col-span-2 lg:col-span-3" data-reveal>Belum ada kegiatan yang diterbitkan.</p>
      @endforelse
    </div>
    </div>
    <div class="mt-10">{{ $activities->links() }}</div>
  </section>
@endsection
