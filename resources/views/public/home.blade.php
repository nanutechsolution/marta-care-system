@extends('public.layout')

@section('title', 'Beranda')

@section('content')
  <section class="max-w-3xl">
    <h1 class="text-4xl font-bold leading-tight">Melayani masyarakat Sumba Barat Daya dengan kepedulian dan keterbukaan.</h1>
    <p class="mt-4 text-lg text-neutral-600">
      Yayasan Marta Peduli Sumba bekerja melalui program sosial dan kegiatan lapangan.
      Halaman ini menampilkan program aktif, berita terbaru, dan ringkasan transparansi yang telah disetujui pengurus.
    </p>
    <div class="mt-6 flex flex-wrap gap-3">
      <a href="{{ url('/program') }}" class="rounded-lg bg-emerald-700 px-5 py-3 font-semibold text-white hover:bg-emerald-800">Lihat Program</a>
      <a href="{{ url('/transparansi') }}" class="rounded-lg border border-neutral-300 bg-white px-5 py-3 font-semibold hover:border-emerald-600 hover:text-emerald-700">Transparansi</a>
    </div>
  </section>

  @if ($programs->isNotEmpty())
    <section class="mt-14">
      <div class="flex items-end justify-between">
        <h2 class="text-2xl font-bold">Program Aktif</h2>
        <a href="{{ url('/program') }}" class="text-sm font-semibold text-emerald-700 hover:underline">Semua program</a>
      </div>
      <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($programs as $program)
          <article class="rounded-xl border border-neutral-200 bg-white p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">{{ $program->category?->name }}</p>
            <h3 class="mt-2 font-bold">{{ $program->name }}</h3>
            <p class="mt-2 text-sm text-neutral-500">{{ $program->period_start?->format('d/m/Y') }} — {{ $program->period_end?->format('d/m/Y') }}</p>
          </article>
        @endforeach
      </div>
    </section>
  @endif

  @if ($posts->isNotEmpty())
    <section class="mt-14">
      <div class="flex items-end justify-between">
        <h2 class="text-2xl font-bold">Berita Terbaru</h2>
        <a href="{{ url('/berita') }}" class="text-sm font-semibold text-emerald-700 hover:underline">Semua berita</a>
      </div>
      <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($posts as $post)
          <article class="rounded-xl border border-neutral-200 bg-white p-5">
            <p class="text-xs text-neutral-500">{{ $post->published_at?->format('d F Y') }}</p>
            <h3 class="mt-2 font-bold"><a class="hover:text-emerald-700" href="{{ url('/berita/'.$post->slug) }}">{{ $post->title }}</a></h3>
            <p class="mt-2 line-clamp-3 text-sm text-neutral-600">{{ \Illuminate\Support\Str::limit(strip_tags($post->body ?? ''), 160) }}</p>
          </article>
        @endforeach
      </div>
    </section>
  @endif
@endsection
