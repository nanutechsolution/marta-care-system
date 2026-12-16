@extends('public.layout')

@section('title', $page?->title ?? 'Profil Yayasan')
@section('meta_description', 'Profil Yayasan Marta Peduli Sumba — organisasi sosial dan kemanusiaan di Sumba Barat Daya: visi, misi, nilai, sejarah, dan struktur organisasi.')

@section('content')
  @php($isProfil = ($page !== null && $page->slug === 'profil') || !empty($profile))
  @php($heroImage = file_exists(public_path('storage/demo/real/profil-hero.jpg')) ? 'demo/real/profil-hero.jpg' : (file_exists(public_path('storage/demo/real/hero.jpg')) ? 'demo/real/hero.jpg' : null))
  @php($houseImage = file_exists(public_path('storage/demo/real/tentang-rumah.jpg')) ? 'demo/real/tentang-rumah.jpg' : $heroImage)

  @if ($isProfil)
    @php($tentangHtml = $page !== null && str_contains($page->body ?? '', '<'))
    @php($tentangParagraphs = $page !== null && ! $tentangHtml
        ? array_values(array_filter(array_map('trim', preg_split("/\n\s*\n/", trim($page->body ?? '')) ?: [])))
        : (!empty($profile['org_history']) ? array_values(array_filter(array_map('trim', preg_split("/\n\s*\n/", trim($profile['org_history'])) ?: []))) : []))
    @php($historySentences = !empty($profile['org_history']) ? array_values(array_filter(array_map('trim', preg_split('/(?<=[.!?])\s+/', trim($profile['org_history'])) ?: []))) : [])
    @php($historyChunks = [])
    @if ($historySentences)
      @php($perChunk = max(1, (int) ceil(count($historySentences) / 3)))
      @for ($i = 0; $i < 3; $i++)
        @php($chunk = implode(' ', array_slice($historySentences, $i * $perChunk, $perChunk)))
        @if ($chunk !== '') @php($historyChunks[] = ['label' => ['Titik Awal', 'Perjalanan', 'Hingga Kini'][$i], 'text' => $chunk]) @endif
      @endfor
    @endif
    @php($leadershipSlots = ['Pembina', 'Pengawas', 'Ketua', 'Sekretaris', 'Bendahara'])
    @php($leadership = [])
    @foreach ($leadershipSlots as $slot)
      @php($leadership[$slot] = $divisions->flatMap(fn ($d) => $d->positions)->flatMap(fn ($p) => $p->employees->map(fn ($e) => ['person' => $e, 'position' => $p]))->filter(fn ($row) => stripos($row['position']->name, $slot) !== false)->values())
    @endforeach

    {{-- HERO PROFIL --}}
    <section class="relative overflow-hidden bg-forest-950 text-white">
      @if ($heroImage)
        <img src="{{ asset('storage/'.$heroImage) }}" alt="" width="1920" height="800" fetchpriority="high" class="absolute inset-0 h-full w-full object-cover opacity-70">
      @endif
      <div class="absolute inset-0 bg-gradient-to-r from-forest-950/95 via-forest-950/65 to-forest-900/25"></div>
      <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
        <nav aria-label="Breadcrumb" class="text-sm text-emerald-100/80" data-reveal>
          <ol class="flex flex-wrap items-center gap-1.5">
            <li><a href="{{ url('/') }}" class="inline-flex min-h-[44px] items-center gap-1.5 hover:text-white hover:underline">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 11.5 12 4l9 7.5M5.5 10v9h13v-9"/></svg> Beranda</a></li>
            <li aria-hidden="true">›</li>
            <li aria-current="page" class="font-semibold text-white">Profil Yayasan</li>
          </ol>
        </nav>
        <h1 class="mt-6 max-w-3xl text-balance text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl" data-reveal data-scramble>Profil Yayasan</h1>
        <p class="mt-4 max-w-xl text-pretty text-lg leading-relaxed text-emerald-50/90" data-reveal>Mengenal lebih dekat tentang Yayasan Marta Peduli Sumba</p>
        @if (!empty($profile['org_established']))
          <p class="mt-5 inline-flex min-h-[36px] items-center rounded-full bg-white/10 px-4 text-sm font-semibold ring-1 ring-white/25 backdrop-blur" data-reveal>{{ $profile['org_established'] }}</p>
        @endif
      </div>
      <svg class="absolute inset-x-0 bottom-0 h-10 w-full text-sand-50 sm:h-14" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true"><path d="M0,60 C360,120 720,0 1080,40 C1260,60 1380,70 1440,55 L1440,90 L0,90 Z" fill="currentColor"/></svg>
    </section>

    {{-- TENTANG KAMI + NILAI --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20" aria-labelledby="tentang-kami">
      <div class="grid items-start gap-10 lg:grid-cols-[minmax(0,1fr)_360px] lg:gap-14">
        <div>
          <h2 id="tentang-kami" class="text-balance text-3xl font-extrabold tracking-tight text-forest-950 sm:text-4xl" data-reveal data-scramble>Tentang Kami</h2>
          <span class="mt-3 block h-1.5 w-16 rounded-full bg-clay-600" aria-hidden="true"></span>

          @if ($tentangHtml)
            <div class="rich-body mt-6 max-w-[68ch]" data-reveal>{!! str($page->body)->sanitizeHtml() !!}</div>
          @elseif ($tentangParagraphs)
            <div class="mt-6 max-w-[68ch]" data-reveal>
              @foreach ($tentangParagraphs as $index => $paragraph)
                @if ($index === 0)
                  <p class="text-pretty text-lg leading-relaxed text-stone-800">{{ $paragraph }}</p>
                @else
                  <p class="mt-5 whitespace-pre-line text-pretty leading-relaxed text-stone-700">{{ $paragraph }}</p>
                @endif
              @endforeach
            </div>
          @else
            <p class="mt-6 max-w-[68ch] rounded-2xl border border-dashed border-stone-300 bg-white p-6 leading-relaxed text-stone-600" data-reveal>
              <strong class="text-stone-800">NEEDS CONTENT —</strong> Narasi tentang yayasan belum diisi. Pengelola dapat melengkapinya melalui panel admin (Halaman Profil atau Pengaturan Publik → Sejarah).
            </p>
          @endif

          @if ($houseImage)
            <figure class="mt-10 overflow-hidden rounded-3xl shadow-xl ring-1 ring-stone-200" data-reveal data-clip>
              <img src="{{ asset('storage/'.$houseImage) }}" alt="Rumah adat beratap tinggi khas Sumba di Ratenggaro" width="1200" height="800" loading="lazy" class="aspect-[3/2] w-full object-cover">
              <figcaption class="bg-white px-5 py-3 text-sm text-stone-500">Rumah adat beratap tinggi — warisan budaya yang hidup di desa-desa Sumba Barat Daya.</figcaption>
            </figure>
          @endif
        </div>

        <aside class="overflow-hidden rounded-3xl bg-forest-900 text-white shadow-xl lg:sticky lg:top-28" data-reveal data-delay="0.1" aria-labelledby="nilai-kami">
          <h2 id="nilai-kami" class="bg-forest-950 px-6 py-5 text-balance text-xl font-extrabold tracking-tight">Nilai-Nilai Yayasan</h2>
          <ul class="divide-y divide-white/10 px-6">
            @foreach ([
              ['Kepedulian', 'Peduli terhadap sesama', '<path d="M21 11.5a8.5 8.5 0 0 1-12.4 7.5L3 21l2-5.4A8.5 8.5 0 1 1 21 11.5Z"/>'],
              ['Kebersamaan', 'Bersatu untuk kebaikan', '<path d="M12 21s-7.5-4.6-10-9C.4 8.9 2.3 5.5 5.6 5c1.9-.3 3.7.6 4.9 2l1.5 1.7L13.5 7c1.2-1.4 3-2.3 4.9-2 3.3.5 5.2 3.9 3.6 7-2.5 4.4-10 9-10 9Z" transform="scale(0.92) translate(1 1)"/>'],
              ['Integritas', 'Transparan dan akuntabel', '<path d="M12 3c3 1.2 5.5 1.8 7 2v6c0 4.5-3 7.7-7 9-4-1.3-7-4.5-7-9V5c1.5-.2 4-.8 7-2Z"/>'],
              ['Transparansi', 'Terbuka dalam setiap pengelolaan', '<path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="3"/>'],
              ['Pemberdayaan Masyarakat', 'Menguatkan masyarakat', '<path d="M16 19v-1.5c0-2.2-1.8-4-4-4s-4 1.8-4 4V19M12 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z"/>'],
            ] as [$valueName, $valueDesc, $iconPath])
              <li class="flex items-center gap-4 py-4">
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-emerald-500/20 text-emerald-300 ring-1 ring-emerald-300/30" aria-hidden="true">
                  <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round">{!! $iconPath !!}</svg>
                </span>
                <span>
                  <span class="block font-extrabold">{{ $valueName }}</span>
                  <span class="block text-sm text-emerald-100/80">{{ $valueDesc }}</span>
                </span>
              </li>
            @endforeach
          </ul>
        </aside>
      </div>
    </section>

    {{-- VISI & MISI --}}
    <section class="bg-sand-100/70 py-16 lg:py-20" aria-labelledby="visi-misi">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 id="visi-misi" class="text-balance text-3xl font-extrabold tracking-tight text-forest-950 sm:text-4xl" data-reveal data-scramble>Visi &amp; Misi</h2>
        <span class="mt-3 block h-1.5 w-16 rounded-full bg-clay-600" aria-hidden="true"></span>

        <div class="mt-10 grid gap-6 lg:grid-cols-2">
          <div class="rounded-3xl bg-white p-8 shadow-sm ring-1 ring-stone-200/70 lg:p-10" data-reveal>
            <div class="flex items-center gap-4">
              <span class="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-forest-900 text-white" aria-hidden="true">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="3"/></svg>
              </span>
              <h3 class="text-2xl font-extrabold tracking-tight">Visi</h3>
            </div>
            @if (!empty($profile['org_vision']))
              <p class="mt-5 text-pretty text-lg leading-relaxed text-stone-800">{{ $profile['org_vision'] }}</p>
            @else
              <p class="mt-5 rounded-2xl border border-dashed border-stone-300 bg-sand-50 p-5 leading-relaxed text-stone-500"><strong>NEEDS CONTENT —</strong> Visi resmi yayasan menunggu konfirmasi pengurus (Pengaturan Publik → Visi).</p>
            @endif
          </div>

          <div class="rounded-3xl bg-white p-8 shadow-sm ring-1 ring-stone-200/70 lg:p-10" data-reveal data-delay="0.1">
            <div class="flex items-center gap-4">
              <span class="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-forest-900 text-white" aria-hidden="true">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1" fill="currentColor"/></svg>
              </span>
              <h3 class="text-2xl font-extrabold tracking-tight">Misi</h3>
            </div>
            @if (!empty($profile['org_mission']))
              @php($missionLines = array_values(array_filter(array_map('trim', preg_split("/\r?\n/", trim($profile['org_mission'])) ?: []))))
              <ol class="mt-5 grid gap-3">
                @foreach ($missionLines as $i => $line)
                  <li class="flex gap-3 leading-relaxed text-stone-800">
                    <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-emerald-700 text-sm font-extrabold text-white tabular-nums" aria-hidden="true">{{ $i + 1 }}</span>
                    <span>{{ preg_replace('/^\d+[.)]\s*/', '', $line) }}</span>
                  </li>
                @endforeach
              </ol>
            @else
              <p class="mt-5 rounded-2xl border border-dashed border-stone-300 bg-sand-50 p-5 leading-relaxed text-stone-500"><strong>NEEDS CONTENT —</strong> Misi resmi yayasan menunggu konfirmasi pengurus (Pengaturan Publik → Misi).</p>
            @endif
          </div>
        </div>
      </div>
    </section>

    {{-- SEJARAH --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20" aria-labelledby="sejarah-singkat">
      <h2 id="sejarah-singkat" class="text-balance text-3xl font-extrabold tracking-tight text-forest-950 sm:text-4xl" data-reveal data-scramble>Sejarah Singkat</h2>
      <span class="mt-3 block h-1.5 w-16 rounded-full bg-clay-600" aria-hidden="true"></span>

      @if ($historyChunks)
        <div class="relative mt-12 max-w-4xl pl-10 sm:pl-14">
          <div class="absolute bottom-1 left-[15px] top-1 w-0.5 bg-sand-200 sm:left-[23px]" aria-hidden="true"></div>
          <div data-timeline-line class="absolute bottom-1 left-[15px] top-1 w-0.5 origin-top bg-emerald-600 sm:left-[23px]" aria-hidden="true"></div>
          <ol class="space-y-10">
            @foreach ($historyChunks as $chunk)
              <li class="relative" data-reveal>
                <span class="absolute -left-10 top-1 grid h-8 w-8 place-items-center rounded-full bg-emerald-700 text-white ring-4 ring-emerald-100 sm:-left-14 sm:h-12 sm:w-12" aria-hidden="true">
                  <svg class="h-4 w-4 sm:h-5 sm:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                </span>
                <h3 class="text-lg font-extrabold text-forest-950">{{ $chunk['label'] }}</h3>
                <p class="mt-2 max-w-3xl text-pretty leading-relaxed text-stone-700">{{ $chunk['text'] }}</p>
              </li>
            @endforeach
          </ol>
        </div>
      @else
        <p class="mt-8 max-w-3xl rounded-3xl border border-dashed border-stone-300 bg-white p-8 leading-relaxed text-stone-600" data-reveal>
          <strong class="text-stone-800">NEEDS CONTENT —</strong> Sejarah perjalanan yayasan menunggu penulisan pengurus (Pengaturan Publik → Sejarah Singkat).
        </p>
      @endif
    </section>

    {{-- LEGALITAS --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20" aria-labelledby="legalitas">
      <h2 id="legalitas" class="scroll-mt-28 text-balance text-3xl font-extrabold tracking-tight text-forest-950 sm:text-4xl" data-reveal data-scramble>Legalitas Yayasan</h2>
      <span class="mt-3 block h-1.5 w-16 rounded-full bg-clay-600" aria-hidden="true"></span>
      @if (!empty($profile['org_established']))
        <p class="mt-8 max-w-3xl rounded-3xl bg-white p-8 leading-relaxed text-stone-800 ring-1 ring-stone-200/70" data-reveal>{{ $profile['org_established'] }}</p>
      @else
        <p class="mt-8 max-w-3xl rounded-3xl border border-dashed border-stone-300 bg-white p-8 leading-relaxed text-stone-600" data-reveal>
          <strong class="text-stone-800">NEEDS CONTENT —</strong> Keterangan legalitas resmi (tahun berdiri/dasar hukum) menunggu konfirmasi pengurus (Pengaturan Publik → Tahun Berdiri / Dasar Hukum Singkat).
        </p>
      @endif
    </section>

    {{-- STRUKTUR ORGANISASI --}}
    <section class="bg-sand-100/70 py-16 lg:py-20" aria-labelledby="struktur-organisasi">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 id="struktur-organisasi" class="text-balance text-3xl font-extrabold tracking-tight text-forest-950 sm:text-4xl" data-reveal data-scramble>Struktur Organisasi</h2>
        <span class="mt-3 block h-1.5 w-16 rounded-full bg-clay-600" aria-hidden="true"></span>
        <p class="mt-4 max-w-2xl leading-relaxed text-stone-600" data-reveal>Pengurus terisi otomatis dari data jabatan dan pegawai yang dikelola administrator melalui panel. Posisi yang belum terisi ditandai jelas dan menunggu konfirmasi.</p>

        <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
          @foreach ($leadershipSlots as $slot)
            @php($people = $leadership[$slot])
            <div class="rounded-3xl p-6 text-center ring-1 {{ $people->isNotEmpty() ? 'bg-white ring-stone-200/70 shadow-sm' : 'border-2 border-dashed border-stone-300 bg-white/50' }}" data-reveal>
              <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-clay-600">{{ $slot }}</p>
              @if ($people->isNotEmpty())
                @foreach ($people as $row)
                  <p class="mt-3 font-extrabold text-forest-950">{{ $row['person']->full_name }}</p>
                  <p class="text-sm text-stone-500">{{ $row['position']->name }}</p>
                @endforeach
              @else
                <p class="mt-3 text-sm font-semibold text-stone-400">NEEDS CONTENT</p>
                <p class="mt-1 text-xs text-stone-400">Menunggu konfirmasi pengurus</p>
              @endif
            </div>
          @endforeach
        </div>

        @if ($divisions->isNotEmpty())
          <h3 class="mt-14 text-xl font-extrabold tracking-tight" data-reveal>Bidang Kerja</h3>
          <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($divisions as $division)
              <div class="rounded-3xl bg-white p-6 ring-1 ring-stone-200/70" data-reveal>
                <h4 class="font-extrabold text-forest-950">{{ $division->name }}</h4>
                @if ($division->description)
                  <p class="mt-1 text-sm text-stone-500">{{ $division->description }}</p>
                @endif
                <ul class="mt-4 space-y-3">
                  @forelse ($division->positions as $position)
                    <li class="text-sm">
                      <span class="font-bold text-stone-800">{{ $position->name }}</span>
                      @forelse ($position->employees as $employee)
                        <span class="block text-stone-500">{{ $employee->full_name }}</span>
                      @empty
                        <span class="block italic text-stone-400">Belum terisi</span>
                      @endforelse
                    </li>
                  @empty
                    <li class="italic text-stone-400">Belum ada jabatan</li>
                  @endforelse
                </ul>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </section>

    {{-- CTA PENUTUP --}}
    <section class="relative overflow-hidden" aria-label="Ajakan bergabung">
      @if (file_exists(public_path('storage/demo/real/hero.jpg')))
        <img src="{{ asset('storage/demo/real/hero.jpg') }}" alt="" width="1920" height="700" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
      @endif
      <div class="absolute inset-0 bg-gradient-to-r from-forest-950/90 via-forest-950/70 to-forest-900/30"></div>
      <div class="relative mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-8 px-4 py-20 sm:px-6 lg:px-8">
        <blockquote class="max-w-2xl" data-reveal>
          <p class="text-balance text-3xl font-extrabold leading-snug tracking-tight text-white sm:text-4xl">“Bersama kita bisa membawa perubahan untuk Sumba yang lebih baik.”</p>
        </blockquote>
        <a href="{{ url('/program') }}" data-magnetic class="btn-active inline-flex min-h-[54px] items-center gap-2 rounded-full bg-clay-600 px-8 font-bold text-white shadow-xl transition hover:bg-clay-500" data-reveal>
          Lihat Program Kami
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
        </a>
      </div>
    </section>
  @elseif ($page)
    <article class="mx-auto max-w-3xl px-4 py-14 sm:px-6">
      <h1 class="text-balance text-4xl font-extrabold tracking-tight" data-reveal data-scramble>{{ $page->title }}</h1>
      @if (str_contains($page->body ?? '', '<'))
        <div class="rich-body mt-8" data-reveal>{!! str($page->body)->sanitizeHtml() !!}</div>
      @else
        @php($paragraphs = array_values(array_filter(array_map('trim', preg_split("/\n\s*\n/", trim($page->body ?? '')) ?: []))))
        @foreach ($paragraphs as $index => $paragraph)
          @if ($index === 0)
            <p class="mt-8 text-pretty text-lg leading-relaxed text-stone-800" data-reveal>{{ $paragraph }}</p>
          @else
            <p class="mt-6 whitespace-pre-line text-pretty break-words text-[17px] leading-relaxed text-stone-800" data-reveal>{{ $paragraph }}</p>
          @endif
        @endforeach
      @endif
    </article>
  @else
    <section class="mx-auto max-w-3xl px-4 py-20 sm:px-6">
      <h1 class="text-balance text-4xl font-extrabold tracking-tight">Profil Yayasan</h1>
      <p class="mt-6 rounded-3xl border border-dashed border-stone-300 bg-white p-8 leading-relaxed text-stone-600">{{ $fallback }}</p>
    </section>
  @endif
@endsection
