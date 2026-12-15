<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="MARTA CARE SYSTEM — Yayasan Marta Peduli Sumba, Sumba Barat Daya. Program, kegiatan, berita, dan transparansi.">
  <title>@yield('title', 'MARTA CARE SYSTEM') — Yayasan Marta Peduli Sumba</title>
  @vite(['resources/css/app.css'])
  <style>
    :focus-visible { outline: 2px solid #059669; outline-offset: 2px; border-radius: 4px; }
    a, button, input, select, textarea, label { touch-action: manipulation; }
    * { -webkit-tap-highlight-color: transparent; }
    @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation-duration: .01ms !important; transition-duration: .01ms !important; scroll-behavior: auto !important; } }
  </style>
</head>
<body class="bg-stone-50 text-neutral-900 antialiased">
  <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-50 focus:rounded-lg focus:bg-emerald-700 focus:px-4 focus:py-2 focus:font-semibold focus:text-white">Lewati ke konten utama</a>
  <header class="border-b border-neutral-200 bg-white">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-4">
      @php($orgName = \App\Models\Setting::getString('org_name', 'Yayasan Marta Peduli Sumba'))
      @php($orgLogo = \App\Models\Setting::getString('org_logo'))
      <a href="{{ url('/') }}" class="flex min-h-[44px] items-center gap-3" aria-label="MARTA CARE SYSTEM — Beranda">
        @if ($orgLogo)
          <img src="{{ asset('storage/'.$orgLogo) }}" alt="Logo {{ $orgName }}" width="40" height="40" class="h-10 w-10 rounded-xl object-contain">
        @else
          <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-700 font-bold text-white" aria-hidden="true">M</span>
        @endif
        <span>
          <span class="block font-bold leading-tight" translate="no">MARTA CARE SYSTEM</span>
          <span class="block text-xs text-neutral-500">{{ $orgName }}</span>
        </span>
      </a>
      <nav class="flex flex-wrap items-center gap-x-1 text-sm font-medium text-neutral-700" aria-label="Navigasi utama">
        @php($navItems = [['/', 'Beranda'], ['/profil', 'Profil'], ['/program', 'Program'], ['/berita', 'Berita'], ['/transparansi', 'Transparansi'], ['/kontak', 'Kontak']])
        @foreach ($navItems as [$path, $label])
          @php($active = request()->path() === ltrim($path, '/') || ($path !== '/' && request()->is(ltrim($path, '/').'/*')))
          <a class="inline-flex min-h-[44px] items-center rounded-lg px-3 hover:text-emerald-700 {{ $active ? 'font-bold text-emerald-700 underline underline-offset-4' : '' }}"
             href="{{ url($path) }}" @if ($active) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
      </nav>
    </div>
  </header>

  <main id="konten" class="mx-auto max-w-6xl scroll-mt-24 px-4 py-10">
    @yield('content')
  </main>

  <footer class="border-t border-neutral-200 bg-white">
    <div class="mx-auto flex max-w-6xl flex-wrap justify-between gap-2 px-4 py-6 text-sm text-neutral-500">
      <span>{{ \App\Models\Setting::getString('org_name', 'Yayasan Marta Peduli Sumba') }} · Sumba Barat Daya, Nusa Tenggara Timur</span>
      <span translate="no">MARTA CARE SYSTEM</span>
    </div>
  </footer>
</body>
</html>
