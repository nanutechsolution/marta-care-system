@extends('public.layout')

@section('title', $post ? $post->title : 'Berita')

@section('content')
  @if ($post)
    <article class="mx-auto max-w-3xl">
      <p class="text-sm text-neutral-500">{{ $post->published_at?->format('d F Y') }}</p>
      <h1 class="mt-2 text-3xl font-bold">{{ $post->title }}</h1>
      @if ($post->cover_path)
        <img src="{{ asset('storage/'.$post->cover_path) }}" alt="{{ $post->title }}" width="1200" height="675" fetchpriority="high" class="mt-6 aspect-video w-full rounded-xl object-cover">
      @endif
      <div class="mt-6 whitespace-pre-line leading-relaxed text-neutral-800">{{ $post->body }}</div>
      <p class="mt-10"><a href="{{ url('/berita') }}" class="font-semibold text-emerald-700 hover:underline">← Kembali ke daftar berita</a></p>
    </article>
  @else
    <h1 class="text-3xl font-bold">Berita Kegiatan</h1>
    @forelse ($posts as $item)
      <article class="mt-6 rounded-xl border border-neutral-200 bg-white p-6">
        <p class="text-xs text-neutral-500">{{ $item->published_at?->format('d F Y') }}</p>
        <h2 class="mt-2 text-xl font-bold"><a class="hover:text-emerald-700" href="{{ url('/berita/'.$item->slug) }}">{{ $item->title }}</a></h2>
        <p class="mt-2 line-clamp-3 text-neutral-600">{{ \Illuminate\Support\Str::limit(strip_tags($item->body ?? ''), 220) }}</p>
      </article>
    @empty
      <p class="mt-8 rounded-xl border border-dashed border-neutral-300 bg-white p-6 text-neutral-600">Belum ada berita yang diterbitkan.</p>
    @endforelse
    <div class="mt-8">{{ $posts->links() }}</div>
  @endif
@endsection
