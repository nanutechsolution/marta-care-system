@extends('public.layout')

@section('title', 'Transparansi')

@section('content')
  <h1 class="text-3xl font-bold tabular-nums">Transparansi</h1>
  <p class="mt-3 max-w-3xl text-neutral-600">
    Ringkasan agregat dari data yang telah disetujui pengurus. Halaman ini tidak menampilkan data pribadi penerima manfaat maupun rincian transaksi.
  </p>

  <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="rounded-xl border border-neutral-200 bg-white p-5">
      <p class="text-sm text-neutral-500">Program Aktif</p>
      <p class="mt-1 text-3xl font-bold tabular-nums">{{ $activePrograms }}</p>
    </div>
    <div class="rounded-xl border border-neutral-200 bg-white p-5">
      <p class="text-sm text-neutral-500">Kegiatan Selesai</p>
      <p class="mt-1 text-3xl font-bold tabular-nums">{{ $finishedActivities }}</p>
    </div>
    <div class="rounded-xl border border-neutral-200 bg-white p-5">
      <p class="text-sm text-neutral-500">Penerima Terverifikasi</p>
      <p class="mt-1 text-3xl font-bold tabular-nums">{{ $verifiedBeneficiaries }}</p>
    </div>
    <div class="rounded-xl border border-neutral-200 bg-white p-5">
      <p class="text-sm text-neutral-500">Total Kontribusi Tercatat</p>
      <p class="mt-1 text-2xl font-bold tabular-nums">Rp {{ number_format((float) $totalContributions, 0, ',', '.') }}</p>
    </div>
  </div>

  @if ($programs->isNotEmpty())
    <h2 class="mt-12 text-2xl font-bold">Program yang Berjalan</h2>
    <ul class="mt-4 divide-y divide-neutral-200 rounded-xl border border-neutral-200 bg-white">
      @foreach ($programs as $program)
        <li class="flex flex-wrap items-center justify-between gap-2 px-5 py-4">
          <span class="font-semibold">{{ $program->name }}</span>
          <span class="text-sm text-neutral-500">{{ $program->category?->name }} · {{ $program->period_start?->format('d/m/Y') }} — {{ $program->period_end?->format('d/m/Y') }}</span>
        </li>
      @endforeach
    </ul>
  @endif
@endsection
