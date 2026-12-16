@props(['shareUrl', 'shareTitle', 'variant' => 'row'])

@php($encodedUrl = urlencode($shareUrl))
@php($encodedTitle = urlencode($shareTitle))
@php($waIcon = '<svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M21 11.5a8.5 8.5 0 0 1-12.4 7.5L3 21l2-5.4A8.5 8.5 0 1 1 21 11.5Z"/></svg>')
@php($fbIcon = '<svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 8h3V4.5h-3c-2.2 0-4 1.8-4 4V11H7v3.5h3V21h3.5v-6.5h3l.5-3.5h-3.5V8.7c0-.4.3-.7.5-.7Z"/></svg>')
@php($xIcon = '<svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.8 3h3l-6.7 7.7L22 21h-6.2l-4.8-6.3L5.4 21h-3l7.2-8.2L2.5 3h6.4l4.4 5.8L17.8 3Zm-1.1 16.1h1.7L7.7 4.8H5.9l10.8 14.3Z"/></svg>')
@php($copyIcon = '<svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M10 14a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 10a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/></svg>')
@php($arrowIcon = '<svg class="h-4 w-4 shrink-0 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>')

@if ($variant === 'stacked')
  <div class="grid gap-2.5">
    <a href="https://wa.me/?text={{ $encodedTitle }}%20{{ $encodedUrl }}" target="_blank" rel="noopener" aria-label="Bagikan berita ini lewat WhatsApp"
       class="btn-active group flex min-h-[52px] items-center justify-between gap-3 rounded-2xl bg-[#128C4E] px-5 font-bold text-white shadow-sm transition hover:brightness-110">
      <span class="inline-flex items-center gap-3">{!! $waIcon !!} WhatsApp</span>{!! $arrowIcon !!}
    </a>
    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $encodedUrl }}" target="_blank" rel="noopener" aria-label="Bagikan berita ini lewat Facebook"
       class="btn-active group flex min-h-[52px] items-center justify-between gap-3 rounded-2xl bg-[#1877F2] px-5 font-bold text-white shadow-sm transition hover:brightness-110">
      <span class="inline-flex items-center gap-3">{!! $fbIcon !!} Facebook</span>{!! $arrowIcon !!}
    </a>
    <a href="https://twitter.com/intent/tweet?text={{ $encodedTitle }}&url={{ $encodedUrl }}" target="_blank" rel="noopener" aria-label="Bagikan berita ini lewat X"
       class="btn-active group flex min-h-[52px] items-center justify-between gap-3 rounded-2xl bg-stone-900 px-5 font-bold text-white shadow-sm transition hover:bg-stone-800">
      <span class="inline-flex items-center gap-3">{!! $xIcon !!} X</span>{!! $arrowIcon !!}
    </a>
    <button type="button" data-copy-link data-share-url="{{ $shareUrl }}" aria-label="Salin tautan berita"
            class="btn-active flex min-h-[52px] items-center justify-between gap-3 rounded-2xl bg-white px-5 font-bold text-stone-800 ring-1 ring-stone-300 transition hover:ring-emerald-600">
      <span class="inline-flex items-center gap-3">{!! $copyIcon !!} Salin Tautan</span>{!! $arrowIcon !!}
    </button>
    <button type="button" data-native-share data-share-url="{{ $shareUrl }}" data-share-title="{{ $shareTitle }}" hidden aria-label="Bagikan lewat aplikasi lain"
            class="btn-active flex min-h-[52px] items-center justify-between gap-3 rounded-2xl bg-sand-100 px-5 font-bold text-forest-900 ring-1 ring-sand-200 transition hover:ring-emerald-600">
      <span class="inline-flex items-center gap-3">
        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3v13m0-13L8 7m4-4 4 4"/><path d="M5 13v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6"/></svg>
        Bagikan Lainnya
      </span>{!! $arrowIcon !!}
    </button>
    <p data-share-feedback class="min-h-[20px] text-sm font-semibold text-emerald-700" aria-live="polite"></p>
  </div>
@elseif ($variant === 'grid')
  {{-- Grid 2 kolom untuk layar ponsel: target jempol penuh selebar sel. --}}
  <div class="grid grid-cols-2 gap-2.5">
    <a href="https://wa.me/?text={{ $encodedTitle }}%20{{ $encodedUrl }}" target="_blank" rel="noopener" aria-label="Bagikan berita ini lewat WhatsApp"
       class="btn-active inline-flex min-h-[52px] items-center justify-center gap-2 rounded-2xl bg-[#128C4E] px-4 text-sm font-bold text-white shadow-sm transition hover:brightness-110">{!! $waIcon !!} WhatsApp</a>
    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $encodedUrl }}" target="_blank" rel="noopener" aria-label="Bagikan berita ini lewat Facebook"
       class="btn-active inline-flex min-h-[52px] items-center justify-center gap-2 rounded-2xl bg-[#1877F2] px-4 text-sm font-bold text-white shadow-sm transition hover:brightness-110">{!! $fbIcon !!} Facebook</a>
    <a href="https://twitter.com/intent/tweet?text={{ $encodedTitle }}&url={{ $encodedUrl }}" target="_blank" rel="noopener" aria-label="Bagikan berita ini lewat X"
       class="btn-active inline-flex min-h-[52px] items-center justify-center gap-2 rounded-2xl bg-stone-900 px-4 text-sm font-bold text-white shadow-sm transition hover:bg-stone-800">{!! $xIcon !!} X</a>
    <button type="button" data-copy-link data-share-url="{{ $shareUrl }}" aria-label="Salin tautan berita"
            class="btn-active inline-flex min-h-[52px] items-center justify-center gap-2 rounded-2xl bg-white px-4 text-sm font-bold text-stone-800 ring-1 ring-stone-300 transition hover:ring-emerald-600">{!! $copyIcon !!} Salin Tautan</button>
    <button type="button" data-native-share data-share-url="{{ $shareUrl }}" data-share-title="{{ $shareTitle }}" hidden aria-label="Bagikan lewat aplikasi lain"
            class="btn-active inline-flex min-h-[52px] items-center justify-center gap-2 rounded-2xl bg-sand-100 px-4 text-sm font-bold text-forest-900 ring-1 ring-sand-200 transition hover:ring-emerald-600 col-span-2">Bagikan Lainnya</button>
    <p data-share-feedback class="col-span-2 min-h-[20px] text-sm font-semibold text-emerald-700" aria-live="polite"></p>
  </div>
@else
  <div class="flex flex-wrap items-center gap-2">
    <a href="https://wa.me/?text={{ $encodedTitle }}%20{{ $encodedUrl }}" target="_blank" rel="noopener" aria-label="Bagikan berita ini lewat WhatsApp"
       class="btn-active inline-flex min-h-[48px] items-center gap-2 rounded-full bg-[#128C4E] px-5 text-sm font-bold text-white shadow-sm transition hover:brightness-110">{!! $waIcon !!} WhatsApp</a>
    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $encodedUrl }}" target="_blank" rel="noopener" aria-label="Bagikan berita ini lewat Facebook"
       class="btn-active inline-flex min-h-[48px] items-center gap-2 rounded-full bg-[#1877F2] px-5 text-sm font-bold text-white shadow-sm transition hover:brightness-110">{!! $fbIcon !!} Facebook</a>
    <a href="https://twitter.com/intent/tweet?text={{ $encodedTitle }}&url={{ $encodedUrl }}" target="_blank" rel="noopener" aria-label="Bagikan berita ini lewat X"
       class="btn-active inline-flex min-h-[48px] items-center gap-2 rounded-full bg-stone-900 px-5 text-sm font-bold text-white shadow-sm transition hover:bg-stone-800">{!! $xIcon !!} X</a>
    <button type="button" data-copy-link data-share-url="{{ $shareUrl }}" aria-label="Salin tautan berita"
            class="btn-active inline-flex min-h-[48px] items-center gap-2 rounded-full bg-white px-5 text-sm font-bold text-stone-800 ring-1 ring-stone-300 transition hover:ring-emerald-600">{!! $copyIcon !!} Salin Tautan</button>
    <button type="button" data-native-share data-share-url="{{ $shareUrl }}" data-share-title="{{ $shareTitle }}" hidden aria-label="Bagikan lewat aplikasi lain"
            class="btn-active inline-flex min-h-[48px] items-center gap-2 rounded-full bg-sand-100 px-5 text-sm font-bold text-forest-900 ring-1 ring-sand-200 transition hover:ring-emerald-600">Bagikan Lainnya</button>
    <p data-share-feedback class="w-full text-sm font-semibold text-emerald-700" aria-live="polite"></p>
  </div>
@endif
