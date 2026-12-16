@if ($paginator->hasPages())
  <nav aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-center gap-2">
    {{-- Previous Page Link --}}
    @if ($paginator->onFirstPage())
      <span class="inline-flex min-h-[44px] cursor-not-allowed items-center rounded-full bg-white px-4 text-sm font-bold text-stone-400 ring-1 ring-stone-200" aria-disabled="true">{!! __('pagination.previous') !!}</span>
    @else
      <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn-active inline-flex min-h-[44px] items-center rounded-full bg-white px-4 text-sm font-bold text-forest-900 ring-1 ring-stone-300 transition hover:ring-emerald-600" aria-label="Halaman sebelumnya">{!! __('pagination.previous') !!}</a>
    @endif

    {{-- Pagination Elements --}}
    @foreach ($elements as $element)
      {{-- "Three Dots" Separator --}}
      @if (is_string($element))
        <span class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center text-stone-400" aria-hidden="true">{{ $element }}</span>
      @endif

      {{-- Array Of Links --}}
      @if (is_array($element))
        @foreach ($element as $page => $url)
          @if ($page == $paginator->currentPage())
            <span aria-current="page" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-full bg-forest-800 px-3 text-sm font-extrabold text-white shadow-sm tabular-nums">{{ $page }}</span>
          @else
            <a href="{{ $url }}" class="btn-active inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-full bg-white px-3 text-sm font-bold text-forest-900 ring-1 ring-stone-300 transition hover:ring-emerald-600 tabular-nums" aria-label="Ke halaman {{ $page }}">{{ $page }}</a>
          @endif
        @endforeach
      @endif
    @endforeach

    {{-- Next Page Link --}}
    @if ($paginator->hasMorePages())
      <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn-active inline-flex min-h-[44px] items-center rounded-full bg-white px-4 text-sm font-bold text-forest-900 ring-1 ring-stone-300 transition hover:ring-emerald-600" aria-label="Halaman berikutnya">{!! __('pagination.next') !!}</a>
    @else
      <span class="inline-flex min-h-[44px] cursor-not-allowed items-center rounded-full bg-white px-4 text-sm font-bold text-stone-400 ring-1 ring-stone-200" aria-disabled="true">{!! __('pagination.next') !!}</span>
    @endif
  </nav>
@endif
