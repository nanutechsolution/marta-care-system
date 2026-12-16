@php($encodedUrl = urlencode($shareUrl))
@php($encodedTitle = urlencode($shareTitle))
<a href="https://wa.me/?text={{ $encodedTitle }}%20{{ $encodedUrl }}" target="_blank" rel="noopener" aria-label="Bagikan berita ini lewat WhatsApp"
   class="btn-active inline-flex min-h-[44px] items-center gap-2 rounded-full border border-stone-300 bg-white px-4 text-sm font-bold text-stone-800 transition hover:border-emerald-600 hover:text-emerald-800">
  <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M21 11.5a8.5 8.5 0 0 1-12.4 7.5L3 21l2-5.4A8.5 8.5 0 1 1 21 11.5Z"/></svg>
  WhatsApp
</a>
<a href="https://www.facebook.com/sharer/sharer.php?u={{ $encodedUrl }}" target="_blank" rel="noopener" aria-label="Bagikan berita ini lewat Facebook"
   class="btn-active inline-flex min-h-[44px] items-center gap-2 rounded-full border border-stone-300 bg-white px-4 text-sm font-bold text-stone-800 transition hover:border-emerald-600 hover:text-emerald-800">
  <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 8h3V4.5h-3c-2.2 0-4 1.8-4 4V11H7v3.5h3V21h3.5v-6.5h3l.5-3.5h-3.5V8.7c0-.4.3-.7.5-.7Z"/></svg>
  Facebook
</a>
<a href="https://twitter.com/intent/tweet?text={{ $encodedTitle }}&url={{ $encodedUrl }}" target="_blank" rel="noopener" aria-label="Bagikan berita ini lewat X"
   class="btn-active inline-flex min-h-[44px] items-center gap-2 rounded-full border border-stone-300 bg-white px-4 text-sm font-bold text-stone-800 transition hover:border-emerald-600 hover:text-emerald-800">
  <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.8 3h3l-6.7 7.7L22 21h-6.2l-4.8-6.3L5.4 21h-3l7.2-8.2L2.5 3h6.4l4.4 5.8L17.8 3Zm-1.1 16.1h1.7L7.7 4.8H5.9l10.8 14.3Z"/></svg>
  X
</a>
<button type="button" data-copy-link data-share-url="{{ $shareUrl }}" aria-label="Salin tautan berita"
        class="btn-active inline-flex min-h-[44px] items-center gap-2 rounded-full border border-stone-300 bg-white px-4 text-sm font-bold text-stone-800 transition hover:border-emerald-600 hover:text-emerald-800">
  <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M10 14a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 10a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/></svg>
  Salin Tautan
</button>
