<x-filament-panels::page>
    <form wire:submit="tampilkan">
        {{ $this->form }}

        <div class="mt-4">
            <x-filament::button type="submit" icon="heroicon-o-document-chart-bar">
                Tampilkan Neraca Saldo
            </x-filament::button>
        </div>
    </form>

    @if ($rows->isEmpty())
        <p class="text-sm text-gray-500 dark:text-gray-400">
            Belum ada jurnal terposting sampai tanggal tersebut. Neraca saldo akan tampil di sini setelah Bendahara memposting jurnal.
        </p>
    @else
        <div class="overflow-x-auto rounded-xl bg-white shadow dark:bg-gray-900">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-left dark:border-gray-700">
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Akun</th>
                        <th class="px-4 py-3">Golongan</th>
                        <th class="px-4 py-3 text-right">Debit (Rp)</th>
                        <th class="px-4 py-3 text-right">Kredit (Rp)</th>
                        <th class="px-4 py-3 text-right">Saldo (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr class="border-b border-gray-100 dark:border-gray-800">
                            <td class="px-4 py-2 font-medium">{{ $row['account']->code }}</td>
                            <td class="px-4 py-2">{{ $row['account']->name }}</td>
                            <td class="px-4 py-2 capitalize">{{ str_replace('_', ' ', $row['account']->type) }}</td>
                            <td class="px-4 py-2 text-right">{{ number_format((float) $row['debit'], 0, ',', '.') }}</td>
                            <td class="px-4 py-2 text-right">{{ number_format((float) $row['credit'], 0, ',', '.') }}</td>
                            <td class="px-4 py-2 text-right font-medium">{{ number_format((float) $row['balance'], 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="font-semibold">
                        <td colspan="3" class="px-4 py-3 text-right">Total</td>
                        <td class="px-4 py-3 text-right">{{ number_format((float) $totalDebit, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right">{{ number_format((float) $totalCredit, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right">
                            @if ($totalDebit === $totalCredit)
                                <span class="text-success-600">Seimbang ✓</span>
                            @else
                                <span class="text-danger-600">TIDAK SEIMBANG</span>
                            @endif
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    @endif
</x-filament-panels::page>
