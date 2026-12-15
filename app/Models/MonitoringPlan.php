<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MonitoringPlan extends Model
{
    protected $fillable = ['program_id', 'scheduled_at', 'assigned_to', 'status'];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'assigned_to');
    }

    public function visits(): HasMany
    {
        return $this->hasMany(MonitoringVisit::class);
    }

    protected function casts(): array
    {
        return ['scheduled_at' => 'datetime'];
    }
}
