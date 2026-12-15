<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssistanceCategory extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['name', 'unit'];

    public function items(): HasMany
    {
        return $this->hasMany(AssistanceItem::class);
    }
}
