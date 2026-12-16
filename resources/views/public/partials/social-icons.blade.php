@props(['socials' => [], 'variant' => 'footer'])

@php($icons = [
    'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17.2" cy="6.8" r="1.1" fill="currentColor"/>',
    'facebook' => '<path fill="currentColor" d="M14 8h3V4.5h-3c-2.2 0-4 1.8-4 4V11H7v3.5h3V21h3.5v-6.5h3l.5-3.5h-3.5V8.7c0-.4.3-.7.5-.7Z"/>',
    'youtube' => '<rect x="2.5" y="6" width="19" height="12" rx="3.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path fill="currentColor" d="M10.2 9.3v5.4l4.8-2.7-4.8-2.7Z"/>',
    'tiktok' => '<path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" d="M14.5 4v9.8a3.8 3.8 0 1 1-3.8-3.8c.3 0 .6 0 .9.1"/><path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" d="M14.5 4c.4 2.3 2 3.8 4.5 4"/>',
    'x' => '<path fill="currentColor" d="M17.8 3h3l-6.7 7.7L22 21h-6.2l-4.8-6.3L5.4 21h-3l7.2-8.2L2.5 3h6.4l4.4 5.8L17.8 3Zm-1.1 16.1h1.7L7.7 4.8H5.9l10.8 14.3Z"/>',
])
@php($labels = ['instagram' => 'Instagram', 'facebook' => 'Facebook', 'youtube' => 'YouTube', 'tiktok' => 'TikTok', 'x' => 'X'])

@if ($socials)
  <ul class="flex flex-wrap gap-2" aria-label="Sosial media resmi yayasan">
    @foreach ($socials as $key => $url)
      @if (isset($icons[$key]))
        <li>
          <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $labels[$key] ?? '' }} yayasan (tab baru)"
             class="btn-active grid h-11 w-11 place-items-center rounded-full ring-1 transition {{ $variant === 'footer' ? 'text-stone-300 ring-white/25 hover:bg-white hover:text-forest-900' : 'bg-white text-forest-900 ring-stone-300 hover:ring-emerald-600' }}">
            <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">{!! $icons[$key] !!}</svg>
          </a>
        </li>
      @endif
    @endforeach
  </ul>
@endif
