<x-filament-panels::page>
    <div class="rounded-xl bg-white p-5 shadow dark:bg-gray-900">
        <p class="text-sm text-gray-500">Total kontribusi Anda yang tercatat</p>
        <p class="mt-1 text-2xl font-bold">Rp {{ number_format((float) $this->total, 0, ',', '.') }}</p>
        <p class="mt-2 text-xs text-gray-500">Terima kasih atas dukungan Anda bagi Yayasan Marta Peduli Sumba.</p>
    </div>

    @forelse ($this->contributions as $item)
        <div class="rounded-xl bg-white p-5 shadow dark:bg-gray-900">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h3 class="font-bold">{{ $item->donor?->name }}</h3>
                <span class="font-semibold">Rp {{ number_format((float) $item->amount, 0, ',', '.') }}</span>
            </div>
            <p class="mt-1 text-sm text-gray-500">
                Diterima {{ $item->received_at?->format('d/m/Y') }}
                @if ($item->fund) · Dana: {{ $item->fund->name }} @endif
            </p>
            @if ($item->notes)
                <p class="mt-2 text-sm text-gray-600">{{ $item->notes }}</p>
            @endif
        </div>
    @empty
        <div class="rounded-xl border border-dashed border-gray-300 p-6 text-gray-500 dark:border-gray-700">
            Belum ada kontribusi yang terhubung dengan akun ini.
        </div>
    @endforelse
</x-filament-panels::page>
