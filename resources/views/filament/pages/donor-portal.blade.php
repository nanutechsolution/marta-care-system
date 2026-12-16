<x-filament-panels::page>
    @php($donor = $this->donor)
    @php($donationInfo = \App\Models\Setting::getString('donation_info'))

    @if ($donor)
      <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-amber-800 via-amber-700 to-emerald-800 px-6 py-8 text-white sm:px-8">
        <span class="pointer-events-none absolute -right-2 top-0 select-none text-[9rem] font-extrabold leading-none text-white/10" aria-hidden="true">{{ strtoupper(substr($donor->name, 0, 1)) }}</span>
        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-amber-200">Portal Donor</p>
        <h2 class="mt-3 max-w-2xl text-balance text-3xl font-extrabold tracking-tight">Terima kasih, {{ $donor->name }}.</h2>
        <p class="mt-2 max-w-xl leading-relaxed text-amber-50/90">Setiap kontribusi Anda tercatat dan menjadi bagian dari layanan nyata bagi keluarga di Sumba Barat Daya.</p>

        <div class="mt-6 flex flex-wrap gap-6">
          <div>
            <p class="text-xs font-bold uppercase tracking-wider text-amber-200">Total Kontribusi</p>
            <p class="mt-1 text-4xl font-extrabold tabular-nums" data-counter-value="{{ (float) $this->total }}">Rp 0</p>
          </div>
          <div>
            <p class="text-xs font-bold uppercase tracking-wider text-amber-200">Jumlah Kontribusi</p>
            <p class="mt-1 text-4xl font-extrabold tabular-nums">{{ $this->contributions->count() }}×</p>
          </div>
          @if ($this->contributions->first())
            <div>
              <p class="text-xs font-bold uppercase tracking-wider text-amber-200">Terakhir</p>
              <p class="mt-1 text-xl font-bold">{{ $this->contributions->first()->received_at?->translatedFormat('d F Y') }}</p>
            </div>
          @endif
        </div>
      </section>

      <h3 class="text-lg font-extrabold tracking-tight">Riwayat kontribusi Anda</h3>

      @forelse ($this->contributions as $item)
        <article class="portal-card flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200/70 dark:bg-gray-900 dark:ring-white/10">
          <div>
            <p class="font-bold">{{ $item->donor?->name }}</p>
            <p class="mt-0.5 text-sm text-stone-500 dark:text-stone-400">
              Diterima {{ $item->received_at?->translatedFormat('d F Y') }}
              @if ($item->fund) · Dana: {{ $item->fund->name }} @endif
            </p>
            @if ($item->notes)
              <p class="mt-1 text-sm text-stone-500 dark:text-stone-400">{{ $item->notes }}</p>
            @endif
          </div>
          <p class="text-xl font-extrabold tabular-nums text-emerald-800 dark:text-emerald-300">Rp {{ number_format((float) $item->amount, 0, ',', '.') }}</p>
        </article>
      @empty
        <div class="rounded-2xl border border-dashed border-stone-300 p-8 text-stone-500 dark:border-white/15 dark:text-stone-400">
          Belum ada kontribusi yang terhubung dengan akun ini.
        </div>
      @endforelse

      @if ($donationInfo)
        <div class="rounded-2xl bg-emerald-900/5 p-6 ring-1 ring-emerald-700/20 dark:bg-white/5">
          <h3 class="font-extrabold">Informasi donasi berikutnya</h3>
          <p class="mt-2 whitespace-pre-line leading-relaxed text-stone-600 dark:text-stone-300">{{ $donationInfo }}</p>
        </div>
      @endif
    @else
      <div class="rounded-2xl border border-dashed border-stone-300 p-8 text-stone-600 dark:border-white/15 dark:text-stone-300" role="status">
        <h2 class="text-lg font-bold">Akun Anda belum tertaut ke profil donor</h2>
        <p class="mt-2 leading-relaxed">Hubungi pengelola yayasan agar akun ini dihubungkan ke profil donor Anda, sehingga riwayat kontribusi tampil di halaman ini.</p>
      </div>
    @endif

    <script>
      (function () {
        var el = document.querySelector('[data-counter-value]');
        if (!el) return;
        var target = parseFloat(el.dataset.counterValue || '0');
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
          el.textContent = 'Rp ' + target.toLocaleString('id-ID');
          return;
        }
        var start = null;
        function tick(ts) {
          if (!start) start = ts;
          var t = Math.min((ts - start) / 1200, 1);
          var eased = 1 - Math.pow(1 - t, 3);
          el.textContent = 'Rp ' + Math.round(target * eased).toLocaleString('id-ID');
          if (t < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
      })();
    </script>
</x-filament-panels::page>
