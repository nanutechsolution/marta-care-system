<x-filament-panels::page>
    @php($partner = $this->partner)
    @php($activeCount = $this->cooperations->filter(fn ($c) => $c->end_date === null || $c->end_date->isFuture() || $c->end_date->isToday())->count())
    @php($programCount = $this->cooperations->pluck('program_id')->filter()->unique()->count())

    @if ($partner)
      <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-700 px-6 py-8 text-white sm:px-8">
        <span class="pointer-events-none absolute -right-2 top-0 select-none text-[9rem] font-extrabold leading-none text-white/10" aria-hidden="true">{{ strtoupper(substr($partner->name, 0, 1)) }}</span>
        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-emerald-300">Portal Mitra</p>
        <h2 class="mt-3 max-w-2xl text-balance text-3xl font-extrabold tracking-tight">{{ $partner->name }}</h2>
        <div class="mt-4 flex flex-wrap gap-2 text-sm">
          @if ($partner->type)
            <span class="inline-flex min-h-[36px] items-center rounded-full bg-white/15 px-3.5 font-semibold capitalize">{{ $partner->type }}</span>
          @endif
          @if ($partner->contact_person)
            <span class="inline-flex min-h-[36px] items-center rounded-full bg-white/15 px-3.5 font-semibold">Narahubung: {{ $partner->contact_person }}</span>
          @endif
          @if ($partner->contact_info)
            <span class="inline-flex min-h-[36px] items-center rounded-full bg-white/15 px-3.5 font-semibold">{{ $partner->contact_info }}</span>
          @endif
        </div>
        @if ($partner->description)
          <p class="mt-4 max-w-2xl leading-relaxed text-emerald-100/90">{{ $partner->description }}</p>
        @endif
      </section>

      <dl class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200/70 dark:bg-gray-900 dark:ring-white/10">
          <dt class="text-xs font-bold uppercase tracking-wider text-stone-500 dark:text-stone-400">Total Kerja Sama</dt>
          <dd class="mt-1 text-3xl font-extrabold tabular-nums">{{ $this->cooperations->count() }}</dd>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200/70 dark:bg-gray-900 dark:ring-white/10">
          <dt class="text-xs font-bold uppercase tracking-wider text-stone-500 dark:text-stone-400">Sedang Berjalan</dt>
          <dd class="mt-1 text-3xl font-extrabold tabular-nums text-emerald-700 dark:text-emerald-400">{{ $activeCount }}</dd>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200/70 dark:bg-gray-900 dark:ring-white/10">
          <dt class="text-xs font-bold uppercase tracking-wider text-stone-500 dark:text-stone-400">Program Terkait</dt>
          <dd class="mt-1 text-3xl font-extrabold tabular-nums">{{ $programCount }}</dd>
        </div>
      </dl>

      <h3 class="text-lg font-extrabold tracking-tight">Kerja sama Anda</h3>

      @forelse ($this->cooperations as $item)
        @php($running = $item->end_date === null || $item->end_date->isFuture() || $item->end_date->isToday())
        <article class="portal-card rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200/70 dark:bg-gray-900 dark:ring-white/10">
          <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
              <h4 class="text-lg font-bold">{{ $item->title }}</h4>
              <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">
                @if ($item->program) Program: {{ $item->program->name }} · @endif
                {{ $item->start_date?->translatedFormat('d F Y') ?? '—' }} s.d. {{ $item->end_date?->translatedFormat('d F Y') ?? 'berlangsung' }}
              </p>
            </div>
            <span class="inline-flex min-h-[32px] items-center rounded-full px-3 text-xs font-extrabold {{ $running ? 'bg-emerald-100 text-emerald-900 dark:bg-emerald-900/40 dark:text-emerald-200' : 'bg-stone-100 text-stone-600 dark:bg-white/10 dark:text-stone-300' }}">
              {{ $running ? '● Sedang berjalan' : 'Selesai' }}
            </span>
          </div>
          @if ($item->mou_document_id)
            <p class="mt-4">
              <a href="{{ url('/admin/documents/'.$item->mou_document_id.'/edit') }}" class="btn-active inline-flex min-h-[44px] items-center rounded-full bg-emerald-700 px-5 text-sm font-bold text-white transition hover:bg-emerald-600">Lihat Dokumen MoU</a>
            </p>
          @endif
        </article>
      @empty
        <div class="rounded-2xl border border-dashed border-stone-300 p-8 text-stone-500 dark:border-white/15 dark:text-stone-400">
          Belum ada kerja sama yang terhubung dengan akun ini. Pengelola yayasan akan menautkan akun Anda ke profil mitra.
        </div>
      @endforelse
    @else
      <div class="rounded-2xl border border-dashed border-stone-300 p-8 text-stone-600 dark:border-white/15 dark:text-stone-300" role="status">
        <h2 class="text-lg font-bold">Akun Anda belum tertaut ke profil mitra</h2>
        <p class="mt-2 leading-relaxed">Hubungi pengelola yayasan agar akun ini dihubungkan ke profil mitra Anda. Setelah tertaut, kerja sama yang berjalan akan tampil di halaman ini.</p>
      </div>
    @endif
</x-filament-panels::page>
