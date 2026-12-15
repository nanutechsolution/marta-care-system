<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FiscalYear extends Model
{
    use HasFactory;

    protected $fillable = ['year', 'start_date', 'end_date'];

    public function periods(): HasMany
    {
        return $this->hasMany(AccountingPeriod::class);
    }

    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class);
    }

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date', 'year' => 'integer'];
    }
}
