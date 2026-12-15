<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fund extends Model
{
    use HasFactory;

    public const RESTRICTION_FREE = 'tanpa_pembatasan';

    public const RESTRICTION_RESTRICTED = 'dengan_pembatasan';

    protected $fillable = ['code', 'name', 'restriction', 'description', 'is_active'];

    public function accounts(): HasMany
    {
        return $this->hasMany(Account::class);
    }

    public function journalEntries(): HasMany
    {
        return $this->hasMany(JournalEntry::class);
    }

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
