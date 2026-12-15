<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramIndicator extends Model
{
    protected $fillable = ['program_id', 'name', 'target_value', 'unit', 'type'];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    protected function casts(): array
    {
        return ['target_value' => 'decimal:4'];
    }
}
