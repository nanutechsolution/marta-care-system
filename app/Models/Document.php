<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use SoftDeletes;

    public const CLASS_PUBLIC = 'public';

    public const CLASS_INTERNAL = 'internal';

    public const CLASS_CONFIDENTIAL = 'confidential';

    protected $fillable = ['title', 'category', 'file_path', 'mime', 'uploaded_by', 'classification', 'description'];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(DocumentVersion::class);
    }
}
