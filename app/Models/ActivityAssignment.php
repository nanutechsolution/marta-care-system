<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityAssignment extends Model
{
    protected $fillable = ['activity_id', 'employee_id', 'role'];

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
