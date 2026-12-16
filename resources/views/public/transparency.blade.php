@extends('public.layout')

@section('title', 'Transparansi')
@section('meta_description', 'Transparansi Yayasan Marta Peduli Sumba — ringkasan agregat program aktif, kegiatan selesai, penerima terverifikasi, kontribusi tercatat, dan penjelasan pencatatan dana. Tanpa data pribadi penerima manfaat.')

@section('content')
  <section class="relative overflow-hidden bg-forest-950 text-white">
    @if (file_exists(public_path('storage/demo/real/hero.jpg')))
      <img src="{{ asset('storage/demo/real/hero.jpg') }}" alt="" width="1920" height="900" fetchpriority="high" class="absolute inset-0 h-full w-full object-cover opacity-40">
    @endif
    <div class="absolute inset-0 bg-gradient-to-b from-forest-950/70 via-forest-950/80 to-forest-950/95"></div>
    <div class="pointer-events-none absolute -left-24 top-0 h-80 w-80 rounded-full bg-emerald-500/20 blur-3xl" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
      <nav aria-label="Breadcrumb" class="text-sm text-emerald-100/80" data-reveal>
        <ol class="flex flex-wrap items-center gap-1.5">
          <li><a href="{{ url('/') }}" class="inline-flex min-h-[44px] items-center gap-1.5 hover:text-white hover:underline">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 11.5 12 4l9 7.5M5.5 10v9h13v-9" /></svg> Beranda</a></li>
          <li aria-hidden="true">›</li>
          <li aria-current="page" class="font-semibold text-white">Transparansi</li>
        </ol>
      </nav>
      <h1 class="mt-5 max-w-3xl text-balance text-4xl font-extrabold tracking-tight sm:text-5xl" data-reveal data-scramble>Transparansi</h1>
      <p class="mt-4 max-w-2xl text-pretty text-lg leading-relaxed text-emerald-50/90" data-reveal>Janji kami kepada para donatur dan masyarakat: terbuka dan dapat diperiksa. Ringkasan agregat berikut diambil langsung dari data yang telah disetujui pengurus — tanpa data pribadi penerima manfaat maupun rincian transaksi perorangan.</p>

      <div class="mt-12 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <div class="rounded-2xl bg-white/10 p-6 ring-1 ring-white/15 backdrop-blur" data-reveal>
          <p class="text-xs font-bold uppercase tracking-wider text-emerald-200">Program Aktif</p>
          <p class="mt-2 text-4xl font-extrabold tabular-nums sm:text-5xl" data-count="{{ $activePrograms }}">{{ number_format($activePrograms, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl bg-white/10 p-6 ring-1 ring-white/15 backdrop-blur" data-reveal data-delay="0.08">
          <p class="text-xs font-bold uppercase tracking-wider text-emerald-200">Kegiatan Selesai</p>
          <p class="mt-2 text-4xl font-extrabold tabular-nums sm:text-5xl" data-count="{{ $finishedActivities }}">{{ number_format($finishedActivities, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl bg-white/10 p-6 ring-1 ring-white/15 backdrop-blur" data-reveal data-delay="0.16">
          <p class="text-xs font-bold uppercase tracking-wider text-emerald-200">Penerima Terverifikasi</p>
          <p class="mt-2 text-4xl font-extrabold tabular-nums sm:text-5xl" data-count="{{ $verifiedBeneficiaries }}">{{ number_format($verifiedBeneficiaries, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl bg-white/10 p-6 ring-1 ring-white/15 backdrop-blur" data-reveal data-delay="0.24">
          <p class="text-xs font-bold uppercase tracking-wider text-emerald-200">Total Kontribusi Tercatat</p>
          <p class="mt-2 text-3xl font-extrabold tabular-nums sm:text-4xl">Rp {{ number_format((float) $totalContributions, 0, ',', '.') }}</p>
        </div>
      </div>
    </div>
    <svg class="absolute inset-x-0 bottom-0 h-10 w-full text-sand-50 sm:h-14" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true"><path d="M0,60 C360,120 720,0 1080,40 C1260,60 1380,70 1440,55 L1440,90 L0,90 Z" fill="currentColor" /></svg>
  </section>

  <section id="laporan-kegiatan" class="mx-auto max-w-7xl scroll-mt-28 px-4 py-14 sm:px-6 lg:px-8">
    <h2 class="text-balance text-3xl font-extrabold tracking-tight text-forest-950 sm:text-4xl" data-reveal data-scramble>Program yang sedang berjalan</h2>
    <span class="mt-3 block h-1.5 w-16 rounded-full bg-clay-600" aria-hidden="true"></span>
    @if ($programs->isNotEmpty())
      <ul class="mt-8 divide-y divide-stone-200 overflow-hidden rounded-3xl bg-white ring-1 ring-stone-200" data-reveal>
        @foreach ($programs as $program)
          <li class="flex flex-wrap items-center justify-between gap-3 px-6 py-5 transition hover:bg-sand-100">
            <div class="flex items-center gap-4">
              @if ($program->cover_path)
                <img src="{{ asset('storage/'.$program->cover_path) }}" alt="" width="96" height="64" loading="lazy" class="hidden h-14 w-20 rounded-xl object-cover sm:block">
              @endif
              <div>
                <p class="font-bold">{{ $program->name }}</p>
                <p class="text-sm text-stone-500">{{ $program->category?->name }}</p>
              </div>
            </div>
            <p class="text-sm font-semibold tabular-nums text-stone-600">{{ $program->period_start?->format('d/m/Y') }} — {{ $program->period_end?->format('d/m/Y') }}</p>
          </li>
        @endforeach
      </ul>
    @else
      <p class="mt-8 rounded-3xl border border-dashed border-stone-300 bg-white p-8 text-stone-600" data-reveal>Belum ada program aktif yang diterbitkan.</p>
    @endif

    @if ($programStats->isNotEmpty() && $programStats->max('finished_activities_count') > 0)
      <div class="mt-12 rounded-3xl bg-white p-8 ring-1 ring-stone-200 lg:p-10" data-reveal>
        <h3 class="text-xl font-extrabold text-forest-950">Kegiatan selesai per program</h3>
        <p class="mt-2 text-sm text-stone-500">Diukur dari kegiatan yang telah selesai dan terverifikasi laporannya.</p>
        <ul class="mt-6 space-y-5">
          @foreach ($programStats as $stat)
            @php($max = max(1, $programStats->max('finished_activities_count')))
            <li>
              <div class="flex items-baseline justify-between gap-4">
                <span class="min-w-0 font-bold">{{ $stat->name }}</span>
                <span class="shrink-0 whitespace-nowrap tabular-nums text-sm font-bold text-forest-800">{{ $stat->finished_activities_count }} kegiatan</span>
              </div>
              <div class="mt-2 h-2.5 overflow-hidden rounded-full bg-sand-200" role="img" aria-label="{{ $stat->finished_activities_count }} kegiatan selesai dari total tertinggi {{ $max }}">
                <div data-bar class="h-full rounded-full bg-emerald-600" style="width: {{ round($stat->finished_activities_count / $max * 100) }}%"></div>
              </div>
            </li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="mt-12 rounded-3xl bg-white p-8 ring-1 ring-stone-200 lg:p-10" data-reveal>
      <h3 class="text-xl font-extrabold text-forest-950">Sebaran desa pendampingan</h3>
      <p class="mt-2 text-sm text-stone-500">Ilustrasi sebaran desa wilayah kerja — titik berdenyut menandai desa aktif.</p>
      <div class="mt-6">
        @include('public.partials.village-map', ['villages' => $villages])
      </div>
    </div>

    <div class="mt-12 grid gap-6 lg:grid-cols-2">
      <div id="laporan-keuangan" class="scroll-mt-28 rounded-3xl bg-white p-8 ring-1 ring-stone-200" data-reveal>
        <h3 class="text-xl font-extrabold text-forest-950">Bagaimana dana dicatat?</h3>
        <p class="mt-3 leading-relaxed text-stone-600">Setiap penerimaan dan pengeluaran dijurnalkan dengan sistem akuntansi ganda (double-entry): total debit wajib sama dengan kredit, jurnal yang terposting tidak dapat diubah, dan koreksi dilakukan melalui jurnal reversal. Laporan keuangan disusun mengikuti ISAK 35 untuk entitas berorientasi nonlaba.</p>
      </div>
      <div id="dokumen-publik" class="scroll-mt-28 rounded-3xl bg-forest-900 p-8 text-white" data-reveal data-delay="0.1">
        <h3 class="text-xl font-extrabold text-white">Ingin memeriksa lebih jauh?</h3>
        <p class="mt-3 leading-relaxed text-emerald-100/90">Mitra dan donatur dapat meminta laporan program tertentu melalui halaman Kontak. Tim kami akan mengirimkannya setelah verifikasi kewenangan.</p>
        <a href="{{ url('/kontak') }}" class="btn-active mt-6 inline-flex min-h-[48px] items-center rounded-full bg-white px-6 font-bold text-forest-900 transition hover:bg-emerald-50">Hubungi Yayasan</a>
      </div>
    </div>
  </section>
@endsection
