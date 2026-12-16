@extends('public.layout')

@section('title', 'Kegiatan')
@section('meta_description', 'Jadwal dan realisasi kegiatan lapangan Yayasan Marta Peduli Sumba di desa-desa wilayah kerja Sumba Barat Daya.')

@section('content')
  <section class="relative overflow-hidden bg-forest-950 text-white">
    <p class="ghost-word pointer-events-none absolute -right-4 top-6 select-none text-[24vw] font-extrabold leading-none lg:text-[12rem]" aria-hidden="true">KEGIATAN</p>
    <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
      <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-emerald-300" data-reveal>Jadwal &amp; realisasi</p>
      <h1 class="mt-4 max-w-3xl text-balance text-4xl font-extrabold tracking-tight sm:text-5xl" data-reveal data-scramble>Kegiatan lapangan yang sedang dan telah berjalan.</h1>
      <p class="mt-5 max-w-2xl text-pretty leading-relaxed text-stone-300" data-reveal>Dari kelas ibu hamil hingga perbaikan titik air — setiap kegiatan dijadwalkan, dilaksanakan bersama warga, dan dilaporkan realisasinya.</p>
    </div>
  </section>

  <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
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
    <div class="mt-10">{{ $activities->links() }}</div>
  </section>
@endsection
