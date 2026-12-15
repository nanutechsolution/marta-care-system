<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="MARTA CARE SYSTEM — Yayasan Marta Peduli Sumba, Sumba Barat Daya. Program, kegiatan, berita, dan transparansi.">
  <title>@yield('title', 'MARTA CARE SYSTEM') — Yayasan Marta Peduli Sumba</title>
  @vite(['resources/css/app.css'])
</head>
<body class="bg-stone-50 text-neutral-900 antialiased">
  <header class="border-b border-neutral-200 bg-white">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-4">
      @php($orgName = \App\Models\Setting::getString('org_name', 'Yayasan Marta Peduli Sumba'))
      @php($orgLogo = \App\Models\Setting::getString('org_logo'))
      <a href="{{ url('/') }}" class="flex items-center gap-3">
        @if ($orgLogo)
          <img src="{{ asset('storage/'.$orgLogo) }}" alt="Logo {{ $orgName }}" class="h-10 w-10 rounded-xl object-contain">
        @else
          <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-700 font-bold text-white">M</span>
        @endif
        <span>
          <span class="block font-bold leading-tight">MARTA CARE SYSTEM</span>
          <span class="block text-xs text-neutral-500">{{ $orgName }}</span>
        </span>
      </a>
      <nav class="flex flex-wrap gap-x-5 gap-y-2 text-sm font-medium text-neutral-700">
        <a class="hover:text-emerald-700" href="{{ url('/') }}">Beranda</a>
        <a class="hover:text-emerald-700" href="{{ url('/profil') }}">Profil</a>
        <a class="hover:text-emerald-700" href="{{ url('/program') }}">Program</a>
        <a class="hover:text-emerald-700" href="{{ url('/berita') }}">Berita</a>
        <a class="hover:text-emerald-700" href="{{ url('/transparansi') }}">Transparansi</a>
        <a class="hover:text-emerald-700" href="{{ url('/kontak') }}">Kontak</a>
      </nav>
    </div>
  </header>

  <main class="mx-auto max-w-6xl px-4 py-10">
    @yield('content')
  </main>

  <footer class="border-t border-neutral-200 bg-white">
    <div class="mx-auto flex max-w-6xl flex-wrap justify-between gap-2 px-4 py-6 text-sm text-neutral-500">
      <span>{{ \App\Models\Setting::getString('org_name', 'Yayasan Marta Peduli Sumba') }} · Sumba Barat Daya, Nusa Tenggara Timur</span>
      <span>MARTA CARE SYSTEM</span>
    </div>
  </footer>
</body>
</html>
