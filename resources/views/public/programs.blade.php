@extends('public.layout')

@section('title', 'Program')

@section('content')
  <h1 class="text-3xl font-bold">Program Yayasan</h1>
  <p class="mt-3 max-w-3xl text-neutral-600">Program yang telah disetujui dan sedang berjalan. Program lain ditampilkan setelah pengesahan pengurus.</p>

  @forelse ($programs as $program)
    <article class="mt-6 rounded-xl border border-neutral-200 bg-white p-6">
      <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">{{ $program->category?->name }} · {{ $program->code }}</p>
      <h2 class="mt-2 text-xl font-bold">{{ $program->name }}</h2>
      <p class="mt-1 text-sm text-neutral-500">Periode {{ $program->period_start?->format('d/m/Y') }} — {{ $program->period_end?->format('d/m/Y') }}</p>
      @if ($program->description)
        <p class="mt-3 whitespace-pre-line text-neutral-700">{{ $program->description }}</p>
      @endif
    </article>
  @empty
    <p class="mt-8 rounded-xl border border-dashed border-neutral-300 bg-white p-6 text-neutral-600">
      Belum ada program yang dipublikasikan. Program aktif akan tampil di halaman ini setelah disetujui Ketua Yayasan.
    </p>
  @endforelse
@endsection
