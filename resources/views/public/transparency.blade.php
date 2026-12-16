@extends('public.layout')

@section('title', 'Transparansi')

@section('content')
  <section class="relative overflow-hidden bg-forest-950 text-white">
    <div class="pointer-events-none absolute -left-24 top-0 h-80 w-80 rounded-full bg-emerald-500/20 blur-3xl" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
      <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-emerald-300" data-reveal>Terbuka dan dapat diperiksa</p>
      <h1 class="mt-4 max-w-3xl text-balance text-4xl font-extrabold tracking-tight sm:text-5xl" data-reveal data-scramble>Transparansi adalah janji kami kepada para donatur dan masyarakat.</h1>
      <p class="mt-5 max-w-2xl text-pretty leading-relaxed text-stone-300" data-reveal>Ringkasan agregat berikut diambil langsung dari data yang telah disetujui pengurus. Halaman ini tidak menampilkan data pribadi penerima manfaat maupun rincian transaksi perorangan.</p>

      <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl bg-white/10 p-6 ring-1 ring-white/15 backdrop-blur" data-reveal>
          <p class="text-xs font-bold uppercase tracking-wider text-emerald-200">Program Aktif</p>
          <p class="mt-2 text-5xl font-extrabold tabular-nums" data-count="{{ $activePrograms }}">0</p>
        </div>
        <div class="rounded-2xl bg-white/10 p-6 ring-1 ring-white/15 backdrop-blur" data-reveal data-delay="0.08">
          <p class="text-xs font-bold uppercase tracking-wider text-emerald-200">Kegiatan Selesai</p>
          <p class="mt-2 text-5xl font-extrabold tabular-nums" data-count="{{ $finishedActivities }}">0</p>
        </div>
        <div class="rounded-2xl bg-white/10 p-6 ring-1 ring-white/15 backdrop-blur" data-reveal data-delay="0.16">
          <p class="text-xs font-bold uppercase tracking-wider text-emerald-200">Penerima Terverifikasi</p>
          <p class="mt-2 text-5xl font-extrabold tabular-nums" data-count="{{ $verifiedBeneficiaries }}">0</p>
        </div>
        <div class="rounded-2xl bg-white/10 p-6 ring-1 ring-white/15 backdrop-blur" data-reveal data-delay="0.24">
          <p class="text-xs font-bold uppercase tracking-wider text-emerald-200">Total Kontribusi Tercatat</p>
          <p class="mt-2 text-3xl font-extrabold tabular-nums sm:text-4xl">Rp {{ number_format((float) $totalContributions, 0, ',', '.') }}</p>
        </div>
      </div>
    </div>
  </section>

  <section id="laporan-kegiatan" class="mx-auto max-w-7xl scroll-mt-28 px-4 py-16 sm:px-6 lg:px-8">
    <h2 class="text-balance text-3xl font-extrabold tracking-tight" data-reveal>Program yang sedang berjalan</h2>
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
        <h3 class="text-xl font-extrabold">Kegiatan selesai per program</h3>
        <p class="mt-2 text-sm text-stone-500">Diukur dari kegiatan yang telah selesai dan terverifikasi laporannya.</p>
        <ul class="mt-6 space-y-5">
          @foreach ($programStats as $stat)
            @php($max = max(1, $programStats->max('finished_activities_count')))
            <li>
              <div class="flex items-baseline justify-between gap-4">
                <span class="font-bold">{{ $stat->name }}</span>
                <span class="tabular-nums text-sm font-bold text-forest-800">{{ $stat->finished_activities_count }} kegiatan</span>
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
      <h3 class="text-xl font-extrabold">Sebaran desa pendampingan</h3>
      <p class="mt-2 text-sm text-stone-500">Ilustrasi sebaran desa wilayah kerja — titik berdenyut menandai desa aktif.</p>
      <div class="mt-6">
        @include('public.partials.village-map', ['villages' => $villages])
      </div>
    </div>

    <div class="mt-12 grid gap-6 lg:grid-cols-2">
      <div id="laporan-keuangan" class="scroll-mt-28 rounded-3xl bg-white p-8 ring-1 ring-stone-200" data-reveal>
        <h3 class="text-xl font-extrabold">Bagaimana dana dicatat?</h3>
        <p class="mt-3 leading-relaxed text-stone-600">Setiap penerimaan dan pengeluaran dijurnalkan dengan sistem akuntansi ganda (double-entry): total debit wajib sama dengan kredit, jurnal yang terposting tidak dapat diubah, dan koreksi dilakukan melalui jurnal reversal. Laporan keuangan disusun mengikuti ISAK 35 untuk entitas berorientasi nonlaba.</p>
      </div>
      <div id="dokumen-publik" class="scroll-mt-28 rounded-3xl bg-forest-900 p-8 text-white" data-reveal data-delay="0.1">
        <h3 class="text-xl font-extrabold">Ingin memeriksa lebih jauh?</h3>
        <p class="mt-3 leading-relaxed text-emerald-100/90">Mitra dan donatur dapat meminta laporan program tertentu melalui halaman Kontak. Tim kami akan mengirimkannya setelah verifikasi kewenangan.</p>
        <a href="{{ url('/kontak') }}" class="btn-active mt-6 inline-flex min-h-[48px] items-center rounded-full bg-white px-6 font-bold text-forest-900 transition hover:bg-emerald-50">Hubungi Yayasan</a>
      </div>
    </div>
  </section>
@endsection
