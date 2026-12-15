<?php

namespace App\Filament\Resources\StockMovements\Pages;

use App\Filament\Resources\StockMovements\StockMovementResource;
use App\Models\AssistanceItem;
use App\Models\Warehouse;
use App\Services\Inventory\StockService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class CreateStockMovement extends CreateRecord
{
    protected static string $resource = StockMovementResource::class;

    /**
     * Semua mutasi stok wajib melewati StockService (validasi saldo & transaksi).
     *
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordCreation(array $data): Model
    {
        $item = AssistanceItem::findOrFail($data['assistance_item_id']);
        $warehouse = Warehouse::findOrFail($data['warehouse_id']);

        /** @var StockService $service */
        $service = app(StockService::class);

        return $service->record(
            item: $item,
            warehouse: $warehouse,
            type: (string) $data['type'],
            qty: (string) $data['qty'],
            movedAt: Carbon::parse($data['moved_at']),
            actor: auth()->user(),
            notes: $data['notes'] ?? null,
        );
    }
}
