<?php

namespace App\Services\Inventory;

use App\Models\Distribution;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DistributionService
{
    public function __construct(private StockService $stock) {}

    /**
     * Verifikasi distribusi: status menjadi terverifikasi dan stok gudang
     * dikurangi sebesar barang yang diserahkan — dalam satu transaksi.
     * Pemanggilan kedua ditolak (idempoten per distribusi via reference).
     */
    public function verify(User $actor, Distribution $distribution): Distribution
    {
        if (! $actor->hasAnyRole(['super_admin', 'koordinator_program', 'staf_program'])) {
            throw ValidationException::withMessages([
                'status' => 'Hanya Koordinator Program, Staf Program, atau Super Administrator yang dapat memverifikasi distribusi.',
            ]);
        }

        if ($distribution->status !== 'draft') {
            throw ValidationException::withMessages([
                'status' => 'Distribusi ini sudah diverifikasi.',
            ]);
        }

        if (! $distribution->warehouse_id) {
            throw ValidationException::withMessages([
                'warehouse_id' => 'Pilih gudang asal barang terlebih dahulu sebelum memverifikasi.',
            ]);
        }

        if ($distribution->items()->count() === 0) {
            throw ValidationException::withMessages([
                'items' => 'Distribusi belum memiliki barang yang diserahkan.',
            ]);
        }

        return DB::transaction(function () use ($actor, $distribution): Distribution {
            $locked = Distribution::whereKey($distribution->getKey())->lockForUpdate()->firstOrFail();

            $alreadyMoved = StockMovement::query()
                ->where('reference_type', $locked->getMorphClass())
                ->where('reference_id', $locked->getKey())
                ->where('type', StockMovement::TYPE_OUT)
                ->exists();

            if ($alreadyMoved) {
                throw ValidationException::withMessages([
                    'status' => 'Stok untuk distribusi ini sudah dikurangi sebelumnya.',
                ]);
            }

            foreach ($locked->items()->with('item')->get() as $item) {
                $this->stock->record(
                    item: $item->item,
                    warehouse: $locked->warehouse,
                    type: StockMovement::TYPE_OUT,
                    qty: (string) $item->qty,
                    movedAt: now(),
                    actor: $actor,
                    reference: $locked,
                    notes: 'Pengurangan stok dari distribusi terverifikasi.',
                );
            }

            $locked->update([
                'status' => 'terverifikasi',
                'distributed_by' => $actor->getKey(),
            ]);

            return $locked->refresh();
        });
    }
}
