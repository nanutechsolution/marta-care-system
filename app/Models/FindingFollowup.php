<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FindingFollowup extends Model
{
    protected $fillable = ['finding_id', 'description', 'due_at', 'done_at', 'done_by'];

    public function finding(): BelongsTo
    {
        return $this->belongsTo(Finding::class);
    }

    public function doer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'done_by');
    }

    protected function casts(): array
    {
        return ['due_at' => 'date', 'done_at' => 'datetime'];
    }
}
