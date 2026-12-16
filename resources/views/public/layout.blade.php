<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#064e3b">
  <meta name="description" content="@yield('meta_description', 'MARTA CARE SYSTEM — Yayasan Marta Peduli Sumba, Sumba Barat Daya. Program kesehatan, pendidikan, air bersih dan pemberdayaan keluarga, dengan transparansi penuh.')">
  <title>@yield('title', 'MARTA CARE SYSTEM') — Yayasan Marta Peduli Sumba</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/public.js'])
  @stack('head')
  <style>
    :focus-visible { outline: 2px solid #059669; outline-offset: 2px; border-radius: 4px; }
    a, button, input, select, textarea, label { touch-action: manipulation; }
    * { -webkit-tap-highlight-color: transparent; }
    #siteHeader { transition: box-shadow .3s ease, background-color .3s ease; }
    #siteHeader.is-scrolled { box-shadow: 0 8px 30px rgb(6 78 59 / .12); background-color: rgb(255 255 255 / .92); backdrop-filter: blur(10px); }
    #mobileMenu { display: grid; grid-template-rows: 0fr; opacity: 0; visibility: hidden; pointer-events: none; transition: grid-template-rows .35s cubic-bezier(0.23, 1, 0.32, 1), opacity .3s ease, visibility 0s linear .35s; }
    #mobileMenu[data-open="true"] { grid-template-rows: 1fr; opacity: 1; visibility: visible; pointer-events: auto; transition: grid-template-rows .35s cubic-bezier(0.23, 1, 0.32, 1), opacity .3s ease, visibility 0s; }
    #mobileMenu > div { overflow: hidden; min-height: 0; }
    @media (min-width: 1280px) { #mobileMenu { display: none; } }
    [id] { scroll-margin-top: 104px; }
    /* Dropdown navigasi desktop: terbuka saat hover, fokus keyboard di dalamnya, atau tombol chevron */
    #siteHeader [data-dropdown] .dropdown-panel { opacity: 0; visibility: hidden; transform: translate(-50%, 6px); transition: opacity .18s ease, transform .18s ease, visibility .18s; }
    #siteHeader [data-dropdown]:hover .dropdown-panel,
    #siteHeader [data-dropdown]:focus-within .dropdown-panel,
    #siteHeader [data-dropdown][data-open="true"] .dropdown-panel { opacity: 1; visibility: visible; transform: translate(-50%, 0); }
    #siteHeader [data-dropdown]:hover [data-dropdown-chevron],
    #siteHeader [data-dropdown]:focus-within [data-dropdown-chevron],
    #siteHeader [data-dropdown][data-open="true"] [data-dropdown-chevron] { transform: rotate(180deg); }
    /* Topbar mobile: tampilkan maks. 3 ikon sosial prioritas (Facebook, Instagram, WhatsApp) */
    @media (max-width: 639px) { .topbar-socials li:nth-child(n+4) { display: none; } }
    @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; scroll-behavior: auto !important; } }
  </style>
</head>
<body class="bg-sand-50 font-sans text-stone-900 antialiased">
  <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-50 focus:rounded-lg focus:bg-emerald-700 focus:px-4 focus:py-2 focus:font-semibold focus:text-white">Lewati ke konten utama</a>
  <div class="fixed inset-x-0 top-0 z-[60] h-1 bg-transparent" aria-hidden="true"><div id="pageProgress" class="h-full w-0 bg-clay-600"></div></div>
  <div id="cursorGlow" class="cursor-glow" aria-hidden="true"></div>

  @php($orgName = \App\Models\Setting::getString('org_name', 'Yayasan Marta Peduli Sumba'))
  @php($orgLogo = \App\Models\Setting::getString('org_logo'))
  @php($contactEmail = \App\Models\Setting::getString('contact_email'))
  @php($contactPhone = \App\Models\Setting::getString('contact_phone'))
  @php($socials = array_filter([
      'instagram' => \App\Models\Setting::getString('social_instagram'),
      'facebook' => \App\Models\Setting::getString('social_facebook'),
      'youtube' => \App\Models\Setting::getString('social_youtube'),
      'tiktok' => \App\Models\Setting::getString('social_tiktok'),
      'x' => \App\Models\Setting::getString('social_x'),
  ]))

  <x-public-header />

  <main id="konten" class="scroll-mt-24">
    @yield('content')
  </main>

  <footer class="bg-forest-950 text-stone-300">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
      <div>
        <p class="text-lg font-extrabold text-white" translate="no">MARTA CARE SYSTEM</p>
        <p class="mt-1 text-sm text-stone-400">{{ $orgName }}</p>
        <p class="mt-4 max-w-xs text-sm leading-relaxed text-stone-400">Mendampingi keluarga Sumba Barat Daya melalui kesehatan, pendidikan, air bersih, dan pemberdayaan ekonomi — dengan keterbukaan penuh.</p>
        <div class="mt-5">
          @include('public.partials.social-icons', ['socials' => $socials, 'variant' => 'footer'])
        </div>
      </div>
      <nav aria-label="Navigasi footer">
        <p class="font-bold text-white">Jelajahi</p>
        <ul class="mt-4 space-y-1 text-sm">
          <li><a class="inline-flex min-h-[44px] items-center hover:text-white" href="{{ url('/profil') }}">Profil Yayasan</a></li>
          <li><a class="inline-flex min-h-[44px] items-center hover:text-white" href="{{ url('/program') }}">Program</a></li>
          <li><a class="inline-flex min-h-[44px] items-center hover:text-white" href="{{ url('/kegiatan') }}">Kegiatan</a></li>
          <li><a class="inline-flex min-h-[44px] items-center hover:text-white" href="{{ url('/berita') }}">Berita</a></li>
          <li><a class="inline-flex min-h-[44px] items-center hover:text-white" href="{{ url('/transparansi') }}">Transparansi</a></li>
        </ul>
      </nav>
      <div>
        <p class="font-bold text-white">Kontak</p>
        <ul class="mt-4 space-y-3 text-sm">
          @if ($contactEmail)
            <li><a class="inline-flex min-h-[44px] items-center hover:text-white" href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></li>
          @endif
          @if ($contactPhone)
            <li><a class="inline-flex min-h-[44px] items-center hover:text-white" href="tel:{{ preg_replace('/[^+0-9]/', '', $contactPhone) }}">{{ $contactPhone }}</a></li>
          @endif
          <li class="pt-1 text-stone-400">Sumba Barat Daya,<br>Nusa Tenggara Timur</li>
        </ul>
      </div>
      <div>
        <p class="font-bold text-white">Berdonasi</p>
        <p class="mt-4 text-sm leading-relaxed text-stone-400">Setiap kontribusi dicatat dan dilaporkan secara berkala pada halaman Transparansi.</p>
        <a href="{{ url('/kontak') }}" class="btn-active mt-5 inline-flex min-h-[48px] items-center rounded-full bg-clay-600 px-6 font-bold text-white transition hover:bg-clay-500">Cara Berdonasi</a>
      </div>
    </div>
    <div class="overflow-hidden px-4 pt-6" aria-hidden="true">
      <p class="ghost-word select-none text-center text-[19vw] font-extrabold leading-[0.8] tracking-tight lg:text-[15rem]" translate="no">MARTA CARE</p>
    </div>
    <div class="border-t border-white/10">
      <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-5 text-xs text-stone-500 sm:px-6 lg:px-8">
        <span>{{ $orgName }} · Sumba Barat Daya, Nusa Tenggara Timur</span>
        <span translate="no">MARTA CARE SYSTEM</span>
      </div>
    </div>
  </footer>
</body>
</html>
