<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class StockMovement extends Model
{
    use HasFactory;

    public const TYPE_IN = 'masuk';

    public const TYPE_OUT = 'keluar';

    public const TYPE_ADJUSTMENT = 'penyesuaian';

    protected $fillable = [
        'assistance_item_id',
        'warehouse_id',
        'reference_type',
        'reference_id',
        'type',
        'qty',
        'moved_at',
        'recorded_by',
        'notes',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(AssistanceItem::class, 'assistance_item_id');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function reference(): MorphTo
    {
        return $this->morphTo();
    }

    protected function casts(): array
    {
        return [
            'qty' => 'decimal:4',
            'moved_at' => 'datetime',
        ];
    }
}
