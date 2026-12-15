<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cooperation extends Model
{
    protected $fillable = ['partner_id', 'program_id', 'title', 'start_date', 'end_date', 'mou_document_id'];

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function mouDocument(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'mou_document_id');
    }

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date'];
    }
}
