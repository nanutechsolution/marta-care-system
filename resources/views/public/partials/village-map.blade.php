@props(['villages', 'label' => 'Desa wilayah kerja'])

<figure class="relative mx-auto aspect-[16/10] w-full max-w-4xl" role="img" aria-label="Peta ilustrasi sebaran {{ $label }}: {{ $villages->pluck('name')->join(', ') }}">
  <svg viewBox="0 0 800 500" class="absolute inset-0 h-full w-full" aria-hidden="true">
    <path d="M90,310 C150,190 270,110 390,135 C500,85 650,150 705,245 C765,335 680,425 540,445 C400,475 235,430 165,380 C95,345 65,365 90,310 Z"
          fill="rgb(6 95 70 / 0.10)" stroke="rgb(4 120 87 / 0.45)" stroke-width="2.5" stroke-dasharray="10 7" />
    <path d="M210,330 C300,260 420,240 540,290 C630,325 620,400 500,415 C380,430 250,410 210,330 Z"
          fill="rgb(180 83 9 / 0.08)" stroke="rgb(180 83 9 / 0.35)" stroke-width="2" />
  </svg>

  @foreach ($villages as $i => $village)
    @php($x = 14 + (hexdec(substr(md5($village->name), 0, 2)) % 68))
    @php($y = 18 + (hexdec(substr(md5($village->name), 2, 2)) % 58))
    <span class="pulse-dot" style="left: {{ $x }}%; top: {{ $y }}%; animation-delay: {{ ($i % 5) * 0.35 }}s" title="{{ $village->name }}">
      <span class="sr-only">{{ $village->name }}</span>
    </span>
    @if ($i < 5)
      <span class="absolute hidden -translate-x-1/2 whitespace-nowrap rounded-full bg-white/90 px-2.5 py-1 text-[11px] font-bold text-forest-900 shadow-sm ring-1 ring-stone-200 lg:block" style="left: {{ $x }}%; top: calc({{ $y }}% - 26px)" aria-hidden="true">{{ $village->name }}</span>
    @endif
  @endforeach
</figure>
