<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partner extends Model
{
    protected $fillable = ['name', 'type', 'contact_person', 'contact_info', 'description'];

    public function cooperations(): HasMany
    {
        return $this->hasMany(Cooperation::class);
    }
}
