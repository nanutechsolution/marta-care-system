<?php

namespace App\Services\Inventory;

use App\Models\AssistanceItem;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Warehouse;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockService
{
    /**
     * Saldo stok = agregasi seluruh movement (sumber kebenaran tunggal).
     * Movement 'penyesuaian' memakai qty bertanda (boleh negatif di input).
     */
    public function balance(AssistanceItem $item, Warehouse $warehouse): string
    {
        $in = StockMovement::query()
            ->where('assistance_item_id', $item->getKey())
            ->where('warehouse_id', $warehouse->getKey())
            ->where('type', StockMovement::TYPE_IN)
            ->sum('qty');

        $out = StockMovement::query()
            ->where('assistance_item_id', $item->getKey())
            ->where('warehouse_id', $warehouse->getKey())
            ->where('type', StockMovement::TYPE_OUT)
            ->sum('qty');

        $adjustments = StockMovement::query()
            ->where('assistance_item_id', $item->getKey())
            ->where('warehouse_id', $warehouse->getKey())
            ->where('type', StockMovement::TYPE_ADJUSTMENT)
            ->sum('qty');

        return bcadd(bcsub((string) $in, (string) $out, 4), (string) $adjustments, 4);
    }

    public function record(
        AssistanceItem $item,
        Warehouse $warehouse,
        string $type,
        string $qty,
        CarbonInterface $movedAt,
        User $actor,
        ?Model $reference = null,
        ?string $notes = null,
    ): StockMovement {
        return DB::transaction(function () use ($item, $warehouse, $type, $qty, $movedAt, $actor, $reference, $notes): StockMovement {
            if ($type === StockMovement::TYPE_OUT) {
                $available = $this->balance($item, $warehouse);

                if (bccomp($qty, $available, 4) > 0) {
                    throw ValidationException::withMessages([
                        'qty' => "Stok tidak mencukupi. Tersedia {$available} {$item->unit} di gudang {$warehouse->name}.",
                    ]);
                }
            }

            return StockMovement::create([
                'assistance_item_id' => $item->getKey(),
                'warehouse_id' => $warehouse->getKey(),
                'reference_type' => $reference?->getMorphClass(),
                'reference_id' => $reference?->getKey(),
                'type' => $type,
                'qty' => $qty,
                'moved_at' => $movedAt,
                'recorded_by' => $actor->getKey(),
                'notes' => $notes,
            ]);
        });
    }
}
