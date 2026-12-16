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
    #mobileMenu { display: grid; grid-template-rows: 0fr; opacity: 0; transition: grid-template-rows .35s cubic-bezier(0.23, 1, 0.32, 1), opacity .3s ease; }
    #mobileMenu[data-open="true"] { grid-template-rows: 1fr; opacity: 1; }
    #mobileMenu > div { overflow: hidden; min-height: 0; }
    @media (min-width: 1024px) { #mobileMenu { display: none; } }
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

  <header id="siteHeader" class="sticky top-0 z-40 border-b border-stone-200/80 bg-white">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
      <a href="{{ url('/') }}" class="flex min-h-[44px] items-center gap-3" aria-label="MARTA CARE SYSTEM — Beranda">
        @if ($orgLogo)
          <img src="{{ asset('storage/'.$orgLogo) }}" alt="Logo {{ $orgName }}" width="44" height="44" class="h-11 w-11 rounded-xl object-contain">
        @else
          <span class="grid h-11 w-11 place-items-center rounded-xl bg-emerald-700 text-lg font-extrabold text-white" aria-hidden="true">M</span>
        @endif
        <span>
          <span class="block text-[15px] font-extrabold leading-tight tracking-tight" translate="no">MARTA CARE SYSTEM</span>
          <span class="block text-xs font-medium text-stone-500">{{ $orgName }}</span>
        </span>
      </a>

      <div class="flex items-center gap-2">
        <nav class="hidden items-center gap-x-1 text-sm font-medium text-stone-700 lg:flex" aria-label="Navigasi utama">
          @php($navItems = [['/', 'Beranda'], ['/profil', 'Profil Yayasan'], ['/program', 'Program'], ['/kegiatan', 'Kegiatan'], ['/berita', 'Berita'], ['/transparansi', 'Transparansi'], ['/kontak', 'Kontak']])
          @foreach ($navItems as [$path, $label])
            @php($active = ($path === '/' && trim(request()->path(), '/') === '') || ($path !== '/' && request()->is(trim($path, '/')) || request()->is(trim($path, '/').'/*')))
            <a class="inline-flex min-h-[44px] items-center rounded-lg px-3 transition-colors hover:text-emerald-800 {{ $active ? 'font-bold text-emerald-800 underline decoration-emerald-600 decoration-2 underline-offset-8' : '' }}"
               href="{{ url($path) }}" @if ($active) aria-current="page" @endif>{{ $label }}</a>
          @endforeach
        </nav>
        <a href="{{ url('/kontak') }}" data-magnetic class="btn-active inline-flex min-h-[44px] items-center gap-1.5 rounded-full bg-clay-600 px-4 font-bold text-white shadow-sm transition hover:bg-clay-500 sm:px-5">
          <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 21s-7.5-4.6-10-9C.4 8.9 2.3 5.5 5.6 5c1.9-.3 3.7.6 4.9 2l1.5 1.7L13.5 7c1.2-1.4 3-2.3 4.9-2 3.3.5 5.2 3.9 3.6 7-2.5 4.4-10 9-10 9Z" transform="scale(0.92) translate(1 1)"/></svg>
          Dukungan Kami
        </a>
        <button type="button" id="mobileMenuBtn" class="btn-active grid h-11 w-11 place-items-center rounded-full border border-stone-300 text-stone-800 transition hover:border-emerald-700 hover:text-emerald-800 lg:hidden"
                aria-expanded="false" aria-controls="mobileMenu" aria-label="Buka menu">
          <svg id="iconMenuOpen" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
          <svg id="iconMenuClose" class="hidden h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
      </div>
    </div>

    <div id="mobileMenu" data-open="false" class="border-t border-stone-200 lg:hidden">
      <div>
        <nav class="px-4 py-3 sm:px-6" aria-label="Navigasi mobile">
          @php($navItems = [['/', 'Beranda'], ['/profil', 'Profil Yayasan'], ['/program', 'Program'], ['/kegiatan', 'Kegiatan'], ['/berita', 'Berita'], ['/transparansi', 'Transparansi'], ['/kontak', 'Kontak']])
          <ul class="divide-y divide-stone-100">
            @foreach ($navItems as [$path, $label])
              @php($active = ($path === '/' && trim(request()->path(), '/') === '') || ($path !== '/' && request()->is(trim($path, '/')) || request()->is(trim($path, '/').'/*')))
              <li>
                <a class="flex min-h-[52px] items-center justify-between rounded-lg px-2 text-base font-semibold {{ $active ? 'text-emerald-800' : 'text-stone-800' }}"
                   href="{{ url($path) }}" @if ($active) aria-current="page" @endif>
                  {{ $label }}
                  @if ($active)
                    <span class="h-2 w-2 rounded-full bg-emerald-600" aria-hidden="true"></span>
                  @endif
                </a>
              </li>
            @endforeach
          </ul>
          @if ($contactEmail || $contactPhone)
            <div class="mt-3 flex flex-wrap gap-2 border-t border-stone-100 pt-4 text-sm">
              @if ($contactEmail)
                <a href="mailto:{{ $contactEmail }}" class="inline-flex min-h-[44px] items-center rounded-full bg-sand-100 px-4 font-semibold text-forest-900">{{ $contactEmail }}</a>
              @endif
              @if ($contactPhone)
                <a href="tel:{{ preg_replace('/[^+0-9]/', '', $contactPhone) }}" class="inline-flex min-h-[44px] items-center rounded-full bg-sand-100 px-4 font-semibold text-forest-900">{{ $contactPhone }}</a>
              @endif
            </div>
          @endif
        </nav>
      </div>
    </div>
  </header>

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
          <li><a class="inline-flex min-h-[44px] items-center hover:text-white" href="{{ url('/berita') }}">Berita Kegiatan</a></li>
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
