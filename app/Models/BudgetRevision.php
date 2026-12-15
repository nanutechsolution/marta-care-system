<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BudgetRevision extends Model
{
    protected $fillable = ['budget_id', 'notes', 'snapshot', 'revised_by'];

    public function budget(): BelongsTo
    {
        return $this->belongsTo(Budget::class);
    }

    public function reviser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'revised_by');
    }

    protected function casts(): array
    {
        return ['snapshot' => 'array'];
    }
}
