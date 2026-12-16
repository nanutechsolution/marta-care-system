@props(['villages', 'label' => 'Desa wilayah kerja'])

@if ($villages->isNotEmpty())
  <figure>
    <div id="villageMap" class="z-0 h-[360px] w-full overflow-hidden rounded-3xl ring-1 ring-stone-200 sm:h-[420px]" role="application"
         aria-label="Peta interaktif {{ $label }}: {{ $villages->pluck('name')->join(', ') }}. Gunakan tombol tambah dan kurang pada peta untuk memperbesar.">
    </div>
    @php($mapData = $villages->map(fn ($v) => ['name' => $v->name, 'district' => $v->district?->name, 'regency' => $v->district?->regency?->name, 'lat' => (float) $v->latitude, 'lng' => (float) $v->longitude]))
    <script type="application/json" id="villageMapData">@json($mapData)</script>
    <figcaption class="mt-3 text-xs text-stone-500">
      Peta © kontributor <a class="underline hover:text-forest-800" href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>.
      Pin menandai desa pendampingan aktif — klik pin untuk detail desa.
      <noscript>Daftar desa: {{ $villages->pluck('name')->join(', ') }}.</noscript>
    </figcaption>
  </figure>
@else
  <p class="rounded-3xl border border-dashed border-stone-300 bg-white p-8 text-stone-600">
    Peta sebaran desa akan tampil setelah koordinat desa diisi melalui panel admin (menu Wilayah → Desa/Kelurahan).
  </p>
@endif
