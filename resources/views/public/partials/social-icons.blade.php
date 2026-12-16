@props(['socials' => [], 'variant' => 'footer'])

@php($whatsappPath = 'M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z')
@php($icons = [
    'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17.2" cy="6.8" r="1.1" fill="currentColor"/>',
    'whatsapp' => '<path fill="currentColor" d="'.$whatsappPath.'"/>',
    'facebook' => '<path fill="currentColor" d="M14 8h3V4.5h-3c-2.2 0-4 1.8-4 4V11H7v3.5h3V21h3.5v-6.5h3l.5-3.5h-3.5V8.7c0-.4.3-.7.5-.7Z"/>',
    'youtube' => '<rect x="2.5" y="6" width="19" height="12" rx="3.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path fill="currentColor" d="M10.2 9.3v5.4l4.8-2.7-4.8-2.7Z"/>',
    'tiktok' => '<path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" d="M14.5 4v9.8a3.8 3.8 0 1 1-3.8-3.8c.3 0 .6 0 .9.1"/><path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" d="M14.5 4c.4 2.3 2 3.8 4.5 4"/>',
    'x' => '<path fill="currentColor" d="M17.8 3h3l-6.7 7.7L22 21h-6.2l-4.8-6.3L5.4 21h-3l7.2-8.2L2.5 3h6.4l4.4 5.8L17.8 3Zm-1.1 16.1h1.7L7.7 4.8H5.9l10.8 14.3Z"/>',
])
@php($labels = ['instagram' => 'Instagram', 'facebook' => 'Facebook', 'youtube' => 'YouTube', 'whatsapp' => 'WhatsApp', 'tiktok' => 'TikTok', 'x' => 'X'])
@php($variantClasses = match ($variant) {
    'topbar' => 'text-emerald-50/90 transition hover:text-amber-300',
    'footer' => 'text-stone-300 ring-1 ring-white/25 hover:bg-white hover:text-forest-900',
    default => 'bg-white text-forest-900 ring-1 ring-stone-300 hover:ring-emerald-600',
})

@if ($socials)
  <ul class="flex flex-wrap gap-2" aria-label="Sosial media resmi yayasan">
    @foreach ($socials as $key => $url)
      @if (isset($icons[$key]))
        <li>
          <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $labels[$key] ?? '' }} yayasan (tab baru)"
             class="btn-active grid place-items-center rounded-full transition {{ $variant === 'topbar' ? 'h-10 w-10' : 'h-11 w-11 ring-1' }} {{ $variantClasses }}">
            <svg class="{{ $variant === 'topbar' ? 'h-[18px] w-[18px]' : 'h-5 w-5' }}" viewBox="{{ $key === 'whatsapp' ? '0 0 512 512' : '0 0 24 24' }}" aria-hidden="true">{!! $icons[$key] !!}</svg>
          </a>
        </li>
      @endif
    @endforeach
  </ul>
@endif
