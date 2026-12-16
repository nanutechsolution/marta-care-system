@extends('public.layout')

@section('title', 'Kontak')

@section('content')
  <section class="bg-forest-950 text-white">
    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
      <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-emerald-300" data-reveal>Hubungi kami</p>
      <h1 class="mt-4 max-w-3xl text-balance text-4xl font-extrabold tracking-tight sm:text-5xl" data-reveal data-scramble>Mari terhubung dan bertumbuh bersama.</h1>
      <p class="mt-5 max-w-2xl text-pretty leading-relaxed text-stone-300" data-reveal>Untuk donasi, kemitraan, dan laporan program, yayasan dapat dihubungi melalui kanal resmi berikut.</p>
    </div>
  </section>

  <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    @if ($address || $email || $phone)
      <div class="grid gap-6 md:grid-cols-3">
        @if ($address)
          <div class="rounded-3xl bg-white p-8 ring-1 ring-stone-200" data-reveal data-tilt>
            <h2 class="text-sm font-extrabold uppercase tracking-[0.18em] text-clay-600">Alamat</h2>
            <p class="mt-4 leading-relaxed text-stone-700">{{ is_array($address) ? ($address['value'] ?? '') : $address }}</p>
          </div>
        @endif
        @if ($email)
          <div class="rounded-3xl bg-white p-8 ring-1 ring-stone-200" data-reveal data-delay="0.08" data-tilt>
            <h2 class="text-sm font-extrabold uppercase tracking-[0.18em] text-clay-600">Email</h2>
            <p class="mt-4"><a class="break-all font-semibold text-forest-800 hover:underline" href="mailto:{{ is_array($email) ? ($email['value'] ?? '') : $email }}">{{ is_array($email) ? ($email['value'] ?? '') : $email }}</a></p>
          </div>
        @endif
        @if ($phone)
          <div class="rounded-3xl bg-white p-8 ring-1 ring-stone-200" data-reveal data-delay="0.16" data-tilt>
            <h2 class="text-sm font-extrabold uppercase tracking-[0.18em] text-clay-600">Telepon / WhatsApp</h2>
            <p class="mt-4"><a class="font-semibold text-forest-800 hover:underline" href="tel:{{ preg_replace('/[^+0-9]/', '', is_array($phone) ? ($phone['value'] ?? '') : $phone) }}">{{ is_array($phone) ? ($phone['value'] ?? '') : $phone }}</a></p>
          </div>
        @endif
      </div>
    @else
      <p class="rounded-3xl border border-dashed border-stone-300 bg-white p-8 leading-relaxed text-stone-600" data-reveal>Informasi kontak resmi (alamat, email, telepon) menunggu konfirmasi pengurus yayasan dan akan ditampilkan di sini setelah diterbitkan melalui panel admin.</p>
    @endif

    @php($bbox = [(float) $longitude - 0.04, (float) $latitude - 0.03, (float) $longitude + 0.04, (float) $latitude + 0.03])
    <figure class="mt-10 overflow-hidden rounded-3xl bg-white ring-1 ring-stone-200" data-reveal>
      <iframe title="Peta lokasi kantor Yayasan Marta Peduli Sumba di Tambolaka, Sumba Barat Daya"
              src="https://www.openstreetmap.org/export/embed.html?bbox={{ implode(',', $bbox) }}&layer=mapnik&marker={{ $latitude }},{{ $longitude }}"
              class="h-[380px] w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      <figcaption class="flex flex-wrap items-center justify-between gap-3 px-6 py-4 text-sm">
        <span class="font-semibold text-stone-700">Kantor Yayasan — Tambolaka, Sumba Barat Daya</span>
        <span class="flex flex-wrap gap-2">
          <a href="https://www.google.com/maps/search/?api=1&query={{ $latitude }},{{ $longitude }}" target="_blank" rel="noopener"
             class="btn-active inline-flex min-h-[44px] items-center rounded-full bg-forest-800 px-5 font-bold text-white transition hover:bg-forest-700">Buka di Google Maps</a>
          <a href="https://www.openstreetmap.org/?mlat={{ $latitude }}&mlon={{ $longitude }}#map=14/{{ $latitude }}/{{ $longitude }}" target="_blank" rel="noopener"
             class="btn-active inline-flex min-h-[44px] items-center rounded-full border border-stone-300 px-5 font-bold text-stone-800 transition hover:border-emerald-600">OpenStreetMap</a>
        </span>
      </figcaption>
    </figure>

    @if (!empty($socials))
      <div class="mt-8 flex flex-wrap items-center gap-4" data-reveal>
        <h2 class="text-sm font-extrabold uppercase tracking-[0.18em] text-clay-600">Ikuti kami</h2>
        @include('public.partials.social-icons', ['socials' => $socials, 'variant' => 'light'])
      </div>
    @endif

    @php($donationInfo = \App\Models\Setting::getString('donation_info'))
    @if ($donationInfo)
      <div class="mt-8 rounded-3xl bg-forest-900 p-8 text-white lg:p-10" data-reveal>
        <h2 class="text-xl font-extrabold">Informasi Donasi</h2>
        <p class="mt-3 max-w-3xl whitespace-pre-line leading-relaxed text-emerald-100/90">{{ $donationInfo }}</p>
      </div>
    @endif
  </section>
@endsection
