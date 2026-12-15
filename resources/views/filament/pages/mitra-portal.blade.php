<x-filament-panels::page>
    <p class="text-sm text-gray-500 dark:text-gray-400">
        Kerja sama yang terhubung dengan akun Anda. Hubungi pengelola yayasan bila ada kerja sama yang belum tampil.
    </p>

    @forelse ($this->cooperations as $item)
        <div class="rounded-xl bg-white p-5 shadow dark:bg-gray-900">
            <h3 class="font-bold">{{ $item->title }}</h3>
            <p class="mt-1 text-sm text-gray-500">
                Mitra: {{ $item->partner?->name }}
                @if ($item->program) · Program: {{ $item->program->name }} @endif
            </p>
            <p class="mt-2 text-sm">
                {{ $item->start_date?->format('d/m/Y') ?? '-' }} — {{ $item->end_date?->format('d/m/Y') ?? 'berlangsung' }}
            </p>
        </div>
    @empty
        <div class="rounded-xl border border-dashed border-gray-300 p-6 text-gray-500 dark:border-gray-700">
            Belum ada kerja sama yang terhubung dengan akun ini. Pengelola yayasan akan menautkan akun Anda ke profil mitra.
        </div>
    @endforelse
</x-filament-panels::page>
