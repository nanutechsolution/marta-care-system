<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Append;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Append('full_name')]
class Village extends Model
{
    use HasFactory;

    protected $fillable = ['district_id', 'name', 'postal_code', 'latitude', 'longitude'];

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function beneficiaries(): HasMany
    {
        return $this->hasMany(Beneficiary::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function warehouses(): HasMany
    {
        return $this->hasMany(Warehouse::class);
    }

    public function scopeWithCoordinates($query)
    {
        return $query->whereNotNull('latitude')->whereNotNull('longitude');
    }

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: fn (): string => collect([
                $this->name,
                $this->district?->name,
                $this->district?->regency?->name,
            ])->filter()->implode(', '),
        );
    }
}
