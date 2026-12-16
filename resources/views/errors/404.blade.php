@extends('public.layout')

@section('title', 'Halaman Tidak Ditemukan')

@section('content')
  <section class="relative overflow-hidden bg-forest-950 text-white">
    <p class="ghost-word pointer-events-none absolute -right-4 top-6 select-none text-[34vw] font-extrabold leading-none lg:text-[16rem]" aria-hidden="true">404</p>
    <div class="relative mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-24">
      <p class="inline-flex min-h-[36px] items-center rounded-full bg-amber-400 px-4 text-xs font-extrabold uppercase tracking-[0.18em] text-forest-950" data-reveal>Error 404</p>
      <h1 class="mt-6 max-w-2xl text-balance text-4xl font-extrabold tracking-tight sm:text-5xl" data-reveal data-scramble>Halaman tidak ditemukan</h1>
      <p class="mt-4 max-w-xl text-pretty text-lg leading-relaxed text-emerald-50/90" data-reveal>Maaf, alamat yang Anda buka tidak tersedia atau telah berpindah. Kembali ke beranda, atau cari konten yang Anda butuhkan.</p>
      <div class="mt-8 flex flex-wrap gap-3" data-reveal data-delay="0.1">
        <a href="{{ url('/') }}" data-magnetic class="btn-active inline-flex min-h-[52px] items-center gap-2 rounded-full bg-amber-400 px-7 font-extrabold text-forest-950 shadow-xl transition hover:bg-amber-300">Kembali ke Beranda</a>
        <a href="{{ url('/cari') }}" class="btn-active inline-flex min-h-[52px] items-center gap-2 rounded-full bg-white/10 px-7 font-bold text-white ring-1 ring-white/35 backdrop-blur transition hover:bg-white/20">Cari di Website</a>
        <a href="{{ url('/berita') }}" class="btn-active inline-flex min-h-[52px] items-center rounded-full bg-white/10 px-7 font-bold text-white ring-1 ring-white/35 backdrop-blur transition hover:bg-white/20">Baca Berita</a>
      </div>
    </div>
    <svg class="absolute inset-x-0 bottom-0 h-10 w-full text-sand-50 sm:h-14" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true"><path d="M0,60 C360,120 720,0 1080,40 C1260,60 1380,70 1440,55 L1440,90 L0,90 Z" fill="currentColor" /></svg>
  </section>

  <section class="mx-auto max-w-3xl px-4 py-16 text-center sm:px-6" aria-label="Tautan yang mungkin membantu">
    <h2 class="text-balance text-2xl font-extrabold tracking-tight text-forest-950" data-reveal>Mungkin yang Anda cari ada di sini</h2>
    <span class="mx-auto mt-3 block h-1.5 w-16 rounded-full bg-clay-600" aria-hidden="true"></span>
    <ul class="mt-8 flex flex-wrap justify-center gap-2" data-reveal>
      @foreach ([['/profil', 'Profil Yayasan'], ['/program', 'Program'], ['/kegiatan', 'Kegiatan'], ['/berita', 'Berita'], ['/transparansi', 'Transparansi'], ['/kontak', 'Kontak']] as [$path, $label])
        <li><a href="{{ url($path) }}" class="btn-active inline-flex min-h-[48px] items-center rounded-full bg-white px-5 font-bold text-forest-900 ring-1 ring-stone-300 transition hover:ring-emerald-600">{{ $label }}</a></li>
      @endforeach
    </ul>
  </section>
@endsection
