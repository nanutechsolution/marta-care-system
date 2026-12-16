@props([])

@php
    $orgName = \App\Models\Setting::getString('org_name', 'Yayasan Marta Peduli Sumba');
    $orgLogo = \App\Models\Setting::getString('org_logo');
    $orgTagline = \App\Models\Setting::getString('org_tagline', 'Bersama Peduli, Bersama Membangun');
    $contactAddress = \App\Models\Setting::getString('contact_address');
    $contactEmail = \App\Models\Setting::getString('contact_email');
    $contactPhone = \App\Models\Setting::getString('contact_phone');
    $contactHours = \App\Models\Setting::getString('contact_hours');

    $phoneDigits = $contactPhone ? preg_replace('/[^0-9]/', '', $contactPhone) : '';
    $whatsappUrl = '';
    if ($phoneDigits) {
        $international = str_starts_with($phoneDigits, '0') ? '62'.substr($phoneDigits, 1) : $phoneDigits;
        $whatsappUrl = 'https://wa.me/'.$international;
    }

    $socials = array_filter([
        'facebook' => \App\Models\Setting::getString('social_facebook'),
        'instagram' => \App\Models\Setting::getString('social_instagram'),
        'whatsapp' => $whatsappUrl,
        'youtube' => \App\Models\Setting::getString('social_youtube'),
        'tiktok' => \App\Models\Setting::getString('social_tiktok'),
        'x' => \App\Models\Setting::getString('social_x'),
    ]);

    // Satu sumber konfigurasi navigasi publik (desktop, mobile, dan footer memakai daftar yang sama).
    // Item: [path, label, children[[path,label]...], activePaths[]]
    $navItems = [
        ['/', 'Beranda', [], ['']],
        ['/profil', 'Profil Yayasan', [
            ['/profil#tentang-kami', 'Tentang Kami'],
            ['/profil#sejarah-singkat', 'Sejarah Yayasan'],
            ['/profil#visi-misi', 'Visi dan Misi'],
            ['/profil#struktur-organisasi', 'Struktur Organisasi'],
            ['/profil#legalitas', 'Legalitas Yayasan'],
        ], ['profil']],
        ['/program', 'Program', [
            ['/program', 'Semua Program'],
            ['/program?kategori=Pendidikan', 'Pendidikan'],
            ['/program?kategori=Kesehatan', 'Kesehatan'],
            ['/program?kategori=Pemberdayaan%20Masyarakat', 'Pemberdayaan Masyarakat'],
            ['/program?kategori=Kemanusiaan', 'Kemanusiaan'],
        ], ['program']],
        ['/kegiatan', 'Kegiatan', [
            ['/kegiatan', 'Dokumentasi Kegiatan'],
            ['/galeri', 'Galeri Foto'],
        ], ['kegiatan', 'galeri']],
        ['/berita', 'Berita', [
            ['/berita', 'Semua Berita'],
            ['/berita?kategori=kegiatan', 'Berita Kegiatan'],
            ['/berita?kategori=program', 'Berita Program'],
            ['/berita?kategori=pengumuman', 'Pengumuman'],
            ['/berita?kategori=artikel', 'Artikel'],
        ], ['berita']],
        ['/transparansi', 'Transparansi', [
            ['/transparansi#laporan-kegiatan', 'Laporan Kegiatan'],
            ['/transparansi#laporan-keuangan', 'Laporan Keuangan'],
            ['/transparansi#dokumen-publik', 'Dokumen Publik'],
        ], ['transparansi']],
        ['/kontak', 'Kontak', [], ['kontak']],
    ];

    $isActiveItem = function (array $item): bool {
        $path = trim(request()->path(), '/');
        foreach ($item[3] as $prefix) {
            if ($prefix === '' ? $path === '' : ($path === $prefix || str_starts_with($path, $prefix.'/'))) {
                return true;
            }
        }

        return false;
    };

    $shortName = preg_replace('/^Yayasan\s+/i', '', $orgName);
@endphp

{{-- TOP INFORMATION BAR (ikut gulir pergi; main navigation yang sticky) --}}
@if ($contactAddress || $contactEmail || $contactPhone || $contactHours || $socials)
<div class="bg-forest-950 text-emerald-50">
  <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
    <ul class="flex min-w-0 items-center text-xs sm:text-[13px]">
      @if ($contactAddress)
        <li class="hidden lg:inline-flex">
          <a href="{{ url('/kontak') }}" class="inline-flex min-h-[44px] items-center gap-1.5 pr-4 font-medium transition hover:text-amber-300" title="{{ $contactAddress }}">
            <svg class="h-4 w-4 shrink-0 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11Z" /><circle cx="12" cy="10" r="2.5" /></svg>
            <span class="max-w-[150px] truncate xl:max-w-[240px]">{{ \Illuminate\Support\Str::limit($contactAddress, 40) }}</span>
          </a>
        </li>
      @endif
      @if ($contactEmail)
        <li class="{{ $contactAddress ? 'hidden border-l border-white/15 md:inline-flex' : 'inline-flex' }}">
          <a href="mailto:{{ $contactEmail }}" class="inline-flex min-h-[44px] items-center gap-1.5 px-4 font-medium transition hover:text-amber-300">
            <svg class="h-4 w-4 shrink-0 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 7.5 12 13l9-5.5M4.5 5h15A1.5 1.5 0 0 1 21 6.5v11a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 17.5v-11A1.5 1.5 0 0 1 4.5 5Z" /></svg>
            <span class="max-w-[170px] truncate xl:max-w-[230px]">{{ $contactEmail }}</span>
          </a>
        </li>
      @endif
      @if ($contactPhone)
        <li class="{{ ($contactAddress || $contactEmail) ? 'inline-flex border-l border-white/15' : 'inline-flex' }}">
          <a href="tel:{{ preg_replace('/[^+0-9]/', '', $contactPhone) }}" class="inline-flex min-h-[44px] items-center gap-1.5 px-4 font-medium transition hover:text-amber-300">
            <svg class="h-4 w-4 shrink-0 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z" /></svg>
            <span class="max-w-[150px] truncate sm:max-w-none">{{ $contactPhone }}</span>
          </a>
        </li>
      @endif
      @if ($contactHours)
        <li class="hidden border-l border-white/15 xl:inline-flex">
          <span class="inline-flex min-h-[44px] items-center gap-1.5 whitespace-nowrap px-4 font-medium text-emerald-100/90">
            <svg class="h-4 w-4 shrink-0 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
            {{ $contactHours }}
          </span>
        </li>
      @endif
    </ul>

    @if ($socials)
      <div class="topbar-socials shrink-0 border-l border-white/15 pl-1">
        @include('public.partials.social-icons', ['socials' => $socials, 'variant' => 'topbar'])
      </div>
    @endif
  </div>
</div>
@endif

{{-- MAIN NAVIGATION (sticky) --}}
<header id="siteHeader" class="sticky top-0 z-40 border-b border-stone-200/80 bg-white">
  <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-2.5 sm:px-6 lg:px-8">
    <a href="{{ url('/') }}" class="flex min-h-[52px] shrink-0 items-center gap-2.5" aria-label="{{ $orgName }} — Beranda">
      @if ($orgLogo)
        <img src="{{ asset('storage/'.$orgLogo) }}" alt="Logo {{ $orgName }}" width="48" height="48" class="h-12 w-12 rounded-xl object-contain">
      @else
        <svg class="h-11 w-11 shrink-0" viewBox="0 0 48 48" role="img" aria-label="Logo hati {{ $orgName }}">
          <path d="M24 38.5C12 29.8 5.5 22.8 5.5 15.9 5.5 10.4 9.6 6.5 14.4 6.5c3 0 5.9 1.6 7.6 4.1l2 2.9 2-2.9c1.7-2.5 4.6-4.1 7.6-4.1 4.8 0 8.9 3.9 8.9 9.4 0 6.9-6.5 13.9-18.5 22.6Z" fill="#047857" />
          <path d="M13.5 20.5c2.2-3.6 6-5.4 10.5-5.4s8.3 1.8 10.5 5.4c-2.9-2.4-6.5-3.6-10.5-3.6s-7.6 1.2-10.5 3.6Z" fill="#f59e0b" />
          <path d="M7 33.5c4.2 5.1 10.1 7.9 17 7.9s12.8-2.8 17-7.9c-1.6 6.4-7.8 10.4-17 10.4S8.6 39.9 7 33.5Z" fill="#f59e0b" />
        </svg>
      @endif
      <span class="min-w-0">
        <span class="block text-[17px] font-extrabold leading-[1.08] tracking-tight text-forest-900">
          @if ($shortName === 'Marta Peduli Sumba')
            Marta Peduli<br>Sumba
          @else
            {{ $shortName }}
          @endif
        </span>
        @if ($orgTagline)
          <span class="mt-0.5 block max-w-[210px] truncate text-xs font-medium text-stone-500">{{ $orgTagline }}</span>
        @endif
      </span>
    </a>

    <nav class="hidden min-w-0 flex-1 items-center justify-center xl:flex" aria-label="Navigasi utama">
      <ul class="flex items-center gap-0.5">
        @foreach ($navItems as $item)
          @php($active = $isActiveItem($item))
          <li class="relative" @if ($item[2]) data-dropdown @endif>
            <div class="flex items-center">
              <a href="{{ url($item[0]) }}" @if ($active) aria-current="page" @endif
                 class="relative inline-flex min-h-[48px] items-center gap-1.5 whitespace-nowrap rounded-lg px-2 text-sm transition hover:text-forest-900 {{ $active ? 'font-extrabold text-forest-900 after:absolute after:inset-x-2.5 after:bottom-1 after:h-[3px] after:rounded-full after:bg-amber-400 after:content-[\'\']' : 'font-semibold text-stone-600' }}">
                @if ($item[0] === '/')
                  <svg class="h-4 w-4 {{ $active ? 'text-emerald-700' : 'text-stone-500' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 11.5 12 4l9 7.5M5.5 10v9h13v-9" /></svg>
                @endif
                {{ $item[1] }}
              </a>
              @if ($item[2])
                <button type="button" data-dropdown-btn aria-expanded="false" aria-haspopup="true" aria-label="Buka submenu {{ $item[1] }}"
                        class="btn-active -ml-1 grid h-11 w-6 place-items-center rounded-lg text-stone-500 transition hover:text-forest-900">
                  <svg data-dropdown-chevron class="h-4 w-4 transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>
                </button>
              @endif
            </div>
            @if ($item[2])
              <div class="dropdown-panel absolute left-1/2 top-full z-50 w-64 -translate-x-1/2 pt-1">
                <ul class="overflow-hidden rounded-2xl bg-white py-2 shadow-xl ring-1 ring-stone-200/80" aria-label="Submenu {{ $item[1] }}">
                  @foreach ($item[2] as [$childPath, $childLabel])
                    <li>
                      <a href="{{ url($childPath) }}" class="flex min-h-[44px] items-center px-5 text-sm font-semibold text-stone-700 transition hover:bg-sand-100 hover:text-forest-900">{{ $childLabel }}</a>
                    </li>
                  @endforeach
                </ul>
              </div>
            @endif
          </li>
        @endforeach
      </ul>
    </nav>

    <div class="flex shrink-0 items-center gap-1.5 sm:gap-2">
      <button type="button" data-search-toggle aria-expanded="false" aria-controls="siteSearch" aria-label="Buka pencarian"
              class="btn-active grid h-11 w-11 place-items-center rounded-full text-forest-900 transition hover:bg-sand-100 hover:text-emerald-700">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" /></svg>
      </button>
      <a href="{{ url('/kontak') }}" data-magnetic class="btn-active hidden min-h-[48px] items-center gap-1.5 rounded-full bg-amber-400 px-5 font-extrabold text-forest-950 shadow-sm transition hover:bg-amber-300 md:inline-flex">
        <svg class="h-4.5 w-4.5 shrink-0 text-forest-900" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 21s-7.5-4.6-10-9C.4 8.9 2.3 5.5 5.6 5c1.9-.3 3.7.6 4.9 2l1.5 1.7L13.5 7c1.2-1.4 3-2.3 4.9-2 3.3.5 5.2 3.9 3.6 7-2.5 4.4-10 9-10 9Z" transform="scale(0.92) translate(1 1)" /></svg>
        Dukung Kami
      </a>
      <button type="button" id="mobileMenuBtn" class="btn-active grid h-11 w-11 place-items-center rounded-full border border-stone-300 text-stone-800 transition hover:border-emerald-700 hover:text-emerald-800 xl:hidden"
              aria-expanded="false" aria-controls="mobileMenu" aria-label="Buka menu">
        <svg id="iconMenuOpen" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" /></svg>
        <svg id="iconMenuClose" class="hidden h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" /></svg>
      </button>
    </div>
  </div>

  {{-- Panel pencarian publik --}}
  <div id="siteSearch" data-open="false" class="hidden border-t border-stone-200 bg-sand-50">
    <form method="GET" action="{{ url('/cari') }}" role="search" class="mx-auto flex max-w-7xl items-center gap-2 px-4 py-3 sm:px-6 lg:px-8">
      <label class="relative min-w-0 flex-1">
        <span class="sr-only">Cari berita, program, kegiatan, dan halaman</span>
        <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" /></svg>
        <input id="siteSearchInput" type="search" name="q" placeholder="Cari berita, program, kegiatan…" autocomplete="off"
               class="min-h-[52px] w-full rounded-full border-stone-300 bg-white py-3 pl-12 pr-4 text-[16px] shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
      </label>
      <button type="submit" class="btn-active inline-flex min-h-[52px] shrink-0 items-center rounded-full bg-forest-800 px-6 font-bold text-white transition hover:bg-forest-700">Cari</button>
    </form>
  </div>

</header>

  {{-- Drawer mobile/tablet: SENGAJA di luar <header> — backdrop-filter pada
       header sticky akan mengurung posisi fixed di dalam kotak header. --}}
  <div id="mobileMenu" data-open="false" class="fixed inset-0 z-30 xl:hidden">
    <div class="h-full bg-white shadow-2xl">
      <nav class="h-full overflow-y-auto px-4 pb-3 pt-[calc(77px+env(safe-area-inset-top))] sm:px-6" aria-label="Navigasi mobile">
        <div class="flex justify-end pb-1">
          <button type="button" data-menu-close aria-label="Tutup menu navigasi"
                  class="btn-active inline-flex min-h-[44px] items-center gap-1.5 rounded-full px-4 text-sm font-bold text-forest-900 ring-1 ring-stone-300 transition hover:ring-emerald-600">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" /></svg>
            Tutup
          </button>
        </div>
        <form method="GET" action="{{ url('/cari') }}" role="search" class="relative pb-3">
          <label class="relative block">
            <span class="sr-only">Cari berita, program, kegiatan, dan halaman</span>
            <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" /></svg>
            <input type="search" name="q" placeholder="Cari di website…" autocomplete="off"
                   class="min-h-[52px] w-full rounded-full border-stone-300 bg-sand-50 py-3 pl-12 pr-4 text-[16px] focus:border-emerald-600 focus:ring-emerald-600">
          </label>
        </form>

        <ul class="divide-y divide-stone-100">
          @foreach ($navItems as $item)
            @php($active = $isActiveItem($item))
            <li>
              <div class="flex items-center">
                <a class="flex min-h-[52px] flex-1 items-center gap-2 rounded-lg px-2 text-base font-semibold {{ $active ? 'text-forest-900' : 'text-stone-800' }}"
                   href="{{ url($item[0]) }}" @if ($active) aria-current="page" @endif>
                  @if ($item[0] === '/')
                    <svg class="h-5 w-5 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 11.5 12 4l9 7.5M5.5 10v9h13v-9" /></svg>
                  @endif
                  {{ $item[1] }}
                  @if ($active)
                    <span class="ml-auto h-2 w-2 shrink-0 rounded-full bg-amber-400" aria-hidden="true"></span>
                  @endif
                </a>
                @if ($item[2])
                  <button type="button" data-mobile-submenu aria-expanded="false" aria-label="Buka submenu {{ $item[1] }} di menu mobile"
                          class="btn-active grid h-11 w-11 shrink-0 place-items-center rounded-full text-stone-600 transition hover:bg-sand-100 hover:text-forest-900">
                    <svg data-mobile-chevron class="h-5 w-5 transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>
                  </button>
                @endif
              </div>
              @if ($item[2])
                <ul class="mobile-submenu ml-4 hidden space-y-0.5 border-l-2 border-amber-400/70 pb-2 pl-4" aria-label="Submenu {{ $item[1] }}">
                  @foreach ($item[2] as [$childPath, $childLabel])
                    <li>
                      <a href="{{ url($childPath) }}" class="flex min-h-[48px] items-center text-[15px] font-medium text-stone-700 transition hover:text-forest-900">{{ $childLabel }}</a>
                    </li>
                  @endforeach
                </ul>
              @endif
            </li>
          @endforeach
        </ul>

        <a href="{{ url('/kontak') }}" class="btn-active mt-4 flex min-h-[52px] items-center justify-center gap-1.5 rounded-full bg-amber-400 px-5 font-extrabold text-forest-950 shadow-sm transition hover:bg-amber-300">
          <svg class="h-5 w-5 text-forest-900" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 21s-7.5-4.6-10-9C.4 8.9 2.3 5.5 5.6 5c1.9-.3 3.7.6 4.9 2l1.5 1.7L13.5 7c1.2-1.4 3-2.3 4.9-2 3.3.5 5.2 3.9 3.6 7-2.5 4.4-10 9-10 9Z" transform="scale(0.92) translate(1 1)" /></svg>
          Dukung Kami
        </a>

        @if ($contactEmail || $contactPhone)
          <div class="mt-3 flex flex-wrap gap-2 border-t border-stone-100 pt-4 text-sm">
            @if ($contactEmail)
              <a href="mailto:{{ $contactEmail }}" class="inline-flex min-h-[44px] items-center rounded-full bg-sand-100 px-4 font-semibold text-forest-900">{{ $contactEmail }}</a>
            @endif
            @if ($contactPhone)
              <a href="tel:{{ preg_replace('/[^+0-9]/', '', $contactPhone) }}" class="inline-flex min-h-[44px] items-center rounded-full bg-sand-100 px-4 font-semibold text-forest-900">{{ $contactPhone }}</a>
            @endif
            @if ($socials)
              @include('public.partials.social-icons', ['socials' => $socials, 'variant' => 'header'])
            @endif
          </div>
        @endif
      </nav>
    </div>
  </div>
