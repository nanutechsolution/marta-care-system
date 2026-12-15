@extends('public.layout')

@section('title', $post ? $post->title : 'Berita')

@section('content')
  @if ($post)
    <article class="mx-auto max-w-3xl px-4 py-14 sm:px-6">
      <a href="{{ url('/berita') }}" class="btn-active inline-flex min-h-[44px] items-center font-semibold text-forest-800 hover:underline">← Kembali ke daftar berita</a>
      <p class="mt-6 text-sm font-semibold text-stone-500" data-reveal>{{ $post->published_at?->translatedFormat('d F Y') }}</p>
      <h1 class="mt-2 text-balance text-4xl font-extrabold leading-tight tracking-tight" data-reveal>{{ $post->title }}</h1>
      @if ($post->cover_path)
        <img src="{{ asset('storage/'.$post->cover_path) }}" alt="Ilustrasi berita: {{ $post->title }}" width="1200" height="675" fetchpriority="high" class="mt-8 aspect-video w-full rounded-3xl object-cover" data-reveal>
      @endif
      <div class="mt-8 whitespace-pre-line text-pretty text-[17px] leading-relaxed text-stone-800" data-reveal>{{ $post->body }}</div>
    </article>
  @else
    <section class="bg-forest-950 text-white">
      <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-emerald-300" data-reveal>Kabar terbaru</p>
        <h1 class="mt-4 text-balance text-4xl font-extrabold tracking-tight sm:text-5xl" data-reveal>Berita dari desa-desa mitra.</h1>
      </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
      <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($posts as $i => $item)
          <article class="lift group overflow-hidden rounded-2xl bg-white ring-1 ring-stone-200" data-reveal data-delay="{{ ($i % 3) * 0.08 }}">
            @if ($item->cover_path)
              <div class="overflow-hidden">
                <img src="{{ asset('storage/'.$item->cover_path) }}" alt="Ilustrasi berita: {{ $item->title }}" width="1200" height="750" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-105">
              </div>
            @endif
            <div class="p-6">
              <p class="text-xs font-semibold text-stone-500">{{ $item->published_at?->translatedFormat('d F Y') }}</p>
              <h2 class="mt-2 text-lg font-bold leading-snug"><a class="transition hover:text-forest-800" href="{{ url('/berita/'.$item->slug) }}">{{ $item->title }}</a></h2>
              <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-stone-600">{{ \Illuminate\Support\Str::limit(strip_tags($item->body ?? ''), 200) }}</p>
              <p class="mt-4"><a class="inline-flex min-h-[44px] items-center font-bold text-forest-800 hover:underline" href="{{ url('/berita/'.$item->slug) }}">Baca selengkapnya</a></p>
            </div>
          </article>
        @empty
          <p class="rounded-2xl border border-dashed border-stone-300 bg-white p-8 text-stone-600 md:col-span-3">Belum ada berita yang diterbitkan.</p>
        @endforelse
      </div>
      <div class="mt-10">{{ $posts->links() }}</div>
    </section>
  @endif
@endsection
