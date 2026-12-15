<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DistributionItem extends Model
{
    protected $fillable = ['distribution_id', 'assistance_item_id', 'qty'];

    public function distribution(): BelongsTo
    {
        return $this->belongsTo(Distribution::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(AssistanceItem::class, 'assistance_item_id');
    }

    protected function casts(): array
    {
        return ['qty' => 'decimal:4'];
    }
}
