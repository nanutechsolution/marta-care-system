<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MonitoringVisit extends Model
{
    protected $fillable = ['monitoring_plan_id', 'visited_at', 'village_id', 'visited_by', 'notes', 'photo_document_ids'];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(MonitoringPlan::class, 'monitoring_plan_id');
    }

    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
    }

    public function visitor(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'visited_by');
    }

    public function findings(): HasMany
    {
        return $this->hasMany(Finding::class);
    }

    protected function casts(): array
    {
        return ['visited_at' => 'datetime', 'photo_document_ids' => 'array'];
    }
}
