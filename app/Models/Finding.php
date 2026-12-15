<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Finding extends Model
{
    protected $fillable = ['monitoring_visit_id', 'description', 'severity', 'status'];

    public function visit(): BelongsTo
    {
        return $this->belongsTo(MonitoringVisit::class, 'monitoring_visit_id');
    }

    public function followups(): HasMany
    {
        return $this->hasMany(FindingFollowup::class);
    }
}
