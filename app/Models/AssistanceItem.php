<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssistanceItem extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['assistance_category_id', 'code', 'name', 'unit'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(AssistanceCategory::class, 'assistance_category_id');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function distributionItems(): HasMany
    {
        return $this->hasMany(DistributionItem::class);
    }
}
