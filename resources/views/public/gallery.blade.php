@extends('public.layout')

@section('title', 'Galeri Foto')
@section('meta_description', 'Galeri dokumentasi kegiatan Yayasan Marta Peduli Sumba di desa-desa wilayah kerja Sumba Barat Daya.')

@section('content')
  <section class="relative overflow-hidden bg-forest-950 text-white">
    @if (file_exists(public_path('storage/demo/real/tentang-rumah.jpg')))
      <img src="{{ asset('storage/demo/real/tentang-rumah.jpg') }}" alt="" width="1920" height="800" fetchpriority="high" class="absolute inset-0 h-full w-full object-cover opacity-40">
    @endif
    <div class="absolute inset-0 bg-gradient-to-r from-forest-950/95 via-forest-950/70 to-forest-900/30"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
      <nav aria-label="Breadcrumb" class="text-sm text-emerald-100/80" data-reveal>
        <ol class="flex flex-wrap items-center gap-1.5">
          <li><a href="{{ url('/') }}" class="inline-flex min-h-[44px] items-center gap-1.5 hover:text-white hover:underline">Beranda</a></li>
          <li aria-hidden="true">›</li>
          <li><a href="{{ url('/kegiatan') }}" class="inline-flex min-h-[44px] items-center hover:text-white hover:underline">Kegiatan</a></li>
          <li aria-hidden="true">›</li>
          <li aria-current="page" class="font-semibold text-white">Galeri Foto</li>
        </ol>
      </nav>
      <h1 class="mt-4 max-w-3xl text-balance text-4xl font-extrabold tracking-tight sm:text-5xl" data-reveal data-scramble>Galeri Foto</h1>
      <p class="mt-4 max-w-2xl text-pretty text-lg leading-relaxed text-emerald-50/90" data-reveal>Dokumentasi kegiatan pendampingan masyarakat di desa-desa wilayah kerja kami.</p>
    </div>
    <svg class="absolute inset-x-0 bottom-0 h-10 w-full text-sand-50 sm:h-14" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true"><path d="M0,60 C360,120 720,0 1080,40 C1260,60 1380,70 1440,55 L1440,90 L0,90 Z" fill="currentColor" /></svg>
  </section>

  <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    @forelse ($galleries as $gallery)
      <div class="mb-14">
        <h2 class="text-balance text-2xl font-extrabold tracking-tight sm:text-3xl" data-reveal>{{ $gallery->title }}</h2>
        @if ($gallery->description)
          <p class="mt-2 max-w-2xl leading-relaxed text-stone-600" data-reveal>{{ $gallery->description }}</p>
        @endif
        <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
          @foreach ($gallery->items as $item)
            <figure class="group overflow-hidden rounded-3xl bg-white ring-1 ring-stone-200/70" data-reveal>
              <a href="{{ asset('storage/'.$item->image_path) }}" target="_blank" rel="noopener" aria-label="Lihat foto ukuran penuh{{ $item->caption ? ': '.$item->caption : '' }}">
                <img src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->caption ?? 'Foto kegiatan Yayasan Marta Peduli Sumba' }}" width="800" height="600" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-105">
              </a>
              @if ($item->caption)
                <figcaption class="px-4 py-3 text-sm font-medium text-stone-600">{{ $item->caption }}</figcaption>
              @endif
            </figure>
          @endforeach
        </div>
      </div>
    @empty
      <p class="rounded-3xl border border-dashed border-stone-300 bg-white p-10 text-center text-stone-600" data-reveal>Galeri foto belum diterbitkan.</p>
    @endforelse
  </section>
@endsection
