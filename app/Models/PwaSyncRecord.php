<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class PwaSyncRecord extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_SYNCING = 'syncing';

    public const STATUS_SYNCED = 'synced';

    public const STATUS_CONFLICT = 'conflict';

    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'client_id',
        'user_id',
        'entity_type',
        'entity_client_id',
        'payload_hash',
        'payload',
        'status',
        'server_record_type',
        'server_record_id',
        'error_message',
        'synced_at',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function serverRecord(): MorphTo
    {
        return $this->morphTo('server_record');
    }

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'synced_at' => 'datetime',
        ];
    }
}
