@extends('public.layout')

@section('title', 'Kontak')
@section('meta_description', 'Hubungi Yayasan Marta Peduli Sumba — alamat kantor, email resmi, telepon/WhatsApp, jam operasional, peta lokasi, media sosial, dan informasi donasi.')

@section('content')
  {{-- HERO KONTAK (konsisten dengan hero Profil/Berita) --}}
  <section class="relative overflow-hidden bg-forest-950 text-white">
    @if (file_exists(public_path('storage/demo/real/tentang-rumah.jpg')))
      <img src="{{ asset('storage/demo/real/tentang-rumah.jpg') }}" alt="" width="1920" height="800" fetchpriority="high" class="absolute inset-0 h-full w-full object-cover opacity-50">
    @endif
    <div class="absolute inset-0 bg-gradient-to-r from-forest-950/95 via-forest-950/70 to-forest-900/30"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
      <nav aria-label="Breadcrumb" class="text-sm text-emerald-100/80" data-reveal>
        <ol class="flex flex-wrap items-center gap-1.5">
          <li><a href="{{ url('/') }}" class="inline-flex min-h-[44px] items-center gap-1.5 hover:text-white hover:underline">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 11.5 12 4l9 7.5M5.5 10v9h13v-9" /></svg> Beranda</a></li>
          <li aria-hidden="true">›</li>
          <li aria-current="page" class="font-semibold text-white">Kontak</li>
        </ol>
      </nav>
      <h1 class="mt-5 max-w-3xl text-balance text-4xl font-extrabold tracking-tight sm:text-5xl" data-reveal data-scramble>Kontak</h1>
      <p class="mt-4 max-w-2xl text-pretty text-lg leading-relaxed text-emerald-50/90" data-reveal>Mari terhubung dan bertumbuh bersama — untuk donasi, kemitraan, dan pertanyaan program, hubungi kami melalui kanal resmi berikut.</p>
    </div>
    <svg class="absolute inset-x-0 bottom-0 h-10 w-full text-sand-50 sm:h-14" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true"><path d="M0,60 C360,120 720,0 1080,40 C1260,60 1380,70 1440,55 L1440,90 L0,90 Z" fill="currentColor" /></svg>
  </section>

  {{-- KARTU KANAL RESMI --}}
  <section class="mx-auto max-w-7xl px-4 pt-12 sm:px-6 lg:px-8" aria-labelledby="kanal-resmi">
    <h2 id="kanal-resmi" class="text-balance text-3xl font-extrabold tracking-tight text-forest-950 sm:text-4xl" data-reveal data-scramble>Kanal Resmi Yayasan</h2>
    <span class="mt-3 block h-1.5 w-16 rounded-full bg-clay-600" aria-hidden="true"></span>

    @if ($address || $email || $phone)
      <div class="mt-10 grid gap-6 md:grid-cols-3">
        @if ($address)
          <article class="lift flex flex-col rounded-3xl bg-white p-7 ring-1 ring-stone-200/70" data-reveal data-tilt>
            <span class="grid h-13 w-13 shrink-0 place-items-center rounded-full bg-emerald-700 text-white" aria-hidden="true">
              <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11Z" /><circle cx="12" cy="10" r="2.5" /></svg>
            </span>
            <h3 class="mt-5 text-sm font-extrabold uppercase tracking-[0.16em] text-clay-600">Alamat Kantor</h3>
            <address class="mt-3 flex-1 leading-relaxed text-stone-800 not-italic">{{ $address }}</address>
            <p class="mt-5">
              <a href="#peta" class="btn-active inline-flex min-h-[44px] items-center gap-1.5 rounded-full bg-forest-800 px-5 text-sm font-bold text-white transition hover:bg-forest-700">Lihat di Peta
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14m0 0 6-6m-6 6-6-6" /></svg></a>
            </p>
          </article>
        @endif

        @if ($email)
          <article class="lift flex flex-col rounded-3xl bg-white p-7 ring-1 ring-stone-200/70" data-reveal data-delay="0.08" data-tilt>
            <span class="grid h-13 w-13 shrink-0 place-items-center rounded-full bg-emerald-700 text-white" aria-hidden="true">
              <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7.5 12 13l9-5.5M4.5 5h15A1.5 1.5 0 0 1 21 6.5v11a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 17.5v-11A1.5 1.5 0 0 1 4.5 5Z" /></svg>
            </span>
            <h3 class="mt-5 text-sm font-extrabold uppercase tracking-[0.16em] text-clay-600">Email Resmi</h3>
            <p class="mt-3 flex-1"><a class="inline-flex min-h-[44px] items-center break-all text-[17px] font-bold text-forest-900 hover:underline" href="mailto:{{ $email }}">{{ $email }}</a></p>
            <p class="mt-5">
              <a href="mailto:{{ $email }}" class="btn-active inline-flex min-h-[44px] items-center gap-1.5 rounded-full bg-forest-800 px-5 text-sm font-bold text-white transition hover:bg-forest-700">Kirim Email
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" /></svg></a>
            </p>
          </article>
        @endif

        @if ($phone)
          <article class="lift flex flex-col rounded-3xl bg-white p-7 ring-1 ring-stone-200/70" data-reveal data-delay="0.16" data-tilt>
            <span class="grid h-13 w-13 shrink-0 place-items-center rounded-full bg-emerald-700 text-white" aria-hidden="true">
              <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z" /></svg>
            </span>
            <h3 class="mt-5 text-sm font-extrabold uppercase tracking-[0.16em] text-clay-600">Telepon / WhatsApp</h3>
            <p class="mt-3 flex-1"><a class="inline-flex min-h-[44px] items-center text-[17px] font-bold tabular-nums text-forest-900 hover:underline" href="tel:{{ preg_replace('/[^+0-9]/', '', $phone) }}">{{ $phone }}</a></p>
            <p class="mt-5 flex flex-wrap gap-2">
              <a href="tel:{{ preg_replace('/[^+0-9]/', '', $phone) }}" class="btn-active inline-flex min-h-[44px] items-center rounded-full bg-forest-800 px-5 text-sm font-bold text-white transition hover:bg-forest-700">Hubungi</a>
              @if ($whatsappUrl)
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" aria-label="Chat WhatsApp yayasan (tab baru)" class="btn-active inline-flex min-h-[44px] items-center gap-1.5 rounded-full bg-[#128C4E] px-5 text-sm font-bold text-white shadow-sm transition hover:brightness-110">Chat WhatsApp</a>
              @endif
            </p>
          </article>
        @endif
      </div>
    @else
      <p class="mt-10 rounded-3xl border border-dashed border-stone-300 bg-white p-8 leading-relaxed text-stone-600" data-reveal>
        <strong class="text-stone-800">NEEDS CONTENT —</strong> Informasi kontak resmi (alamat, email, telepon) menunggu konfirmasi pengurus dan akan tampil di sini setelah diterbitkan melalui panel admin (Pengaturan Publik → Informasi Kontak).
      </p>
    @endif
  </section>

  {{-- PETA + SIDEBAR --}}
  <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8" aria-labelledby="lokasi-kami">
    <div class="grid items-start gap-10 lg:grid-cols-[minmax(0,1fr)_350px]">
      <div>
        <h2 id="lokasi-kami" class="text-balance text-3xl font-extrabold tracking-tight text-forest-950" data-reveal data-scramble>Lokasi Kami</h2>
        <span class="mt-3 block h-1.5 w-16 rounded-full bg-clay-600" aria-hidden="true"></span>

        @php($bbox = [(float) $longitude - 0.04, (float) $latitude - 0.03, (float) $longitude + 0.04, (float) $latitude + 0.03])
        <figure id="peta" class="mt-8 scroll-mt-28 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-stone-200/70" data-reveal>
          <div class="relative">
            <iframe title="Peta lokasi kantor Yayasan Marta Peduli Sumba" tabindex="0"
                    src="https://www.openstreetmap.org/export/embed.html?bbox={{ implode(',', $bbox) }}&layer=mapnik&marker={{ $latitude }},{{ $longitude }}"
                    class="pointer-events-none h-[340px] w-full border-0 sm:h-[420px]" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            <button type="button" data-map-activate aria-label="Aktifkan peta agar dapat digeser dan diperbesar"
                    class="btn-active absolute inset-0 grid cursor-pointer place-items-center bg-forest-950/20 transition hover:bg-forest-950/30">
              <span class="inline-flex min-h-[52px] items-center gap-2 rounded-full bg-white px-6 font-bold text-forest-950 shadow-xl">
                <svg class="h-5 w-5 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11Z" /><circle cx="12" cy="10" r="2.5" /></svg>
                Sentuh untuk Berinteraksi dengan Peta
              </span>
            </button>
          </div>
          <figcaption class="flex flex-wrap items-center justify-between gap-3 px-6 py-4">
            <span class="min-w-0">
              <span class="block font-bold text-stone-900">Kantor Yayasan</span>
              <span class="block line-clamp-2 leading-snug text-sm text-stone-500">{{ $address ?? 'Alamat kantor mengikuti pengaturan resmi yayasan.' }}</span>
            </span>
            <span class="flex flex-wrap gap-2">
              <a href="https://www.google.com/maps/search/?api=1&query={{ $latitude }},{{ $longitude }}" target="_blank" rel="noopener"
                 class="btn-active inline-flex min-h-[44px] items-center rounded-full bg-forest-800 px-5 text-sm font-bold text-white transition hover:bg-forest-700">Buka di Google Maps</a>
              <a href="https://www.openstreetmap.org/?mlat={{ $latitude }}&mlon={{ $longitude }}#map=14/{{ $latitude }}/{{ $longitude }}" target="_blank" rel="noopener"
                 class="btn-active inline-flex min-h-[44px] items-center rounded-full px-5 text-sm font-bold text-stone-800 ring-1 ring-stone-300 transition hover:ring-emerald-600">OpenStreetMap</a>
            </span>
          </figcaption>
        </figure>
      </div>

      <aside class="space-y-6 lg:sticky lg:top-28" aria-label="Informasi tambahan kontak">
        <section class="rounded-3xl bg-white p-6 ring-1 ring-stone-200/70" aria-labelledby="jam-operasional" data-reveal>
          <h2 id="jam-operasional" class="flex items-center gap-2.5 text-lg font-extrabold tracking-tight text-forest-950">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-emerald-700 text-white" aria-hidden="true">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
            </span>
            Jam Operasional
          </h2>
          @if ($hours)
            <p class="mt-4 leading-relaxed text-stone-800">{{ $hours }}</p>
            <p class="mt-2 text-sm leading-relaxed text-stone-500">Di luar jam tersebut, pesan melalui email atau WhatsApp akan kami balas pada hari kerja berikutnya.</p>
          @else
            <p class="mt-4 text-sm leading-relaxed text-stone-500">Jam operasional belum diterbitkan pengurus (Pengaturan Publik → Jam Operasional).</p>
          @endif
        </section>

        <section class="rounded-3xl bg-forest-900 p-6 text-white" aria-labelledby="ikuti-kami" data-reveal data-delay="0.08">
          <h2 id="ikuti-kami" class="flex items-center gap-2.5 text-lg font-extrabold tracking-tight">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-amber-400 text-forest-950" aria-hidden="true">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 11.5a8.5 8.5 0 0 1-12.4 7.5L3 21l2-5.4A8.5 8.5 0 1 1 21 11.5Z" /></svg>
            </span>
            Ikuti Kami
          </h2>
          @if (!empty($socials))
            <p class="mt-3 text-sm leading-relaxed text-emerald-50/85">Kabar kegiatan dan program terbaru juga kami bagikan melalui kanal resmi berikut.</p>
            <div class="mt-4">
              @include('public.partials.social-icons', ['socials' => $socials, 'variant' => 'footer'])
            </div>
          @else
            <p class="mt-3 text-sm leading-relaxed text-emerald-100/70">Akun media sosial resmi belum diterbitkan pengurus.</p>
          @endif
        </section>

        @if ($donationInfo)
          <section class="rounded-3xl bg-amber-50 p-6 ring-1 ring-amber-200" aria-labelledby="menuju-donasi" data-reveal data-delay="0.12">
            <h2 id="menuju-donasi" class="flex items-center gap-2.5 text-lg font-extrabold tracking-tight text-forest-950">
              <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-amber-400 text-forest-950" aria-hidden="true">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21s-7.5-4.6-10-9C.4 8.9 2.3 5.5 5.6 5c1.9-.3 3.7.6 4.9 2l1.5 1.7L13.5 7c2-1.4 3-2.3 4.9-2 3.3.5 5.2 3.9 3.6 7-2.5 4.4-10 9-10 9Z" transform="scale(0.92) translate(1 1)" /></svg>
              </span>
              Ingin Berdonasi?
            </h2>
            <p class="mt-3 text-sm leading-relaxed text-stone-700">Informasi cara berdonasi resmi yayasan tersedia pada bagian bawah halaman ini.</p>
            <p class="mt-4">
              <a href="#donasi" class="btn-active inline-flex min-h-[48px] items-center gap-1.5 rounded-full bg-clay-600 px-6 font-bold text-white shadow-sm transition hover:bg-clay-500">Lihat Informasi Donasi
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14m0 0 6-6m-6 6-6-6" /></svg></a>
            </p>
          </section>
        @endif
      </aside>
    </div>
  </section>

  {{-- INFORMASI DONASI --}}
  @if ($donationInfo)
    <section id="donasi" class="mx-auto max-w-7xl scroll-mt-28 px-4 pb-20 sm:px-6 lg:px-8" aria-labelledby="info-donasi">
      <div class="relative overflow-hidden rounded-[2rem] bg-forest-900 px-7 py-10 text-white shadow-xl sm:px-10" data-reveal>
        <span class="grid h-14 w-14 place-items-center rounded-full bg-amber-400 text-forest-950" aria-hidden="true">
          <svg class="h-7 w-7" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21s-7.5-4.6-10-9C.4 8.9 2.3 5.5 5.6 5c1.9-.3 3.7.6 4.9 2l1.5 1.7L13.5 7c2-1.4 3-2.3 4.9-2 3.3.5 5.2 3.9 3.6 7-2.5 4.4-10 9-10 9Z" transform="scale(0.92) translate(1 1)" /></svg>
        </span>
        <h2 id="info-donasi" class="mt-5 text-balance text-2xl font-extrabold tracking-tight sm:text-3xl">Informasi Donasi</h2>
        <p class="mt-3 max-w-3xl whitespace-pre-line leading-relaxed text-emerald-50/90">{{ $donationInfo }}</p>
        <p class="mt-5 max-w-3xl text-sm leading-relaxed text-emerald-100/70">Setiap donasi yang diterima yayasan dicatat dan dilaporkan secara berkala pada halaman Transparansi. Bila ragu atas kanal donasi, konfirmasi dulu melalui email atau WhatsApp resmi di atas.</p>
      </div>
    </section>
  @endif
@endsection
