<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Volunteer extends Model
{
    use SoftDeletes;

    protected $fillable = ['full_name', 'phone', 'competencies', 'status'];

    protected function casts(): array
    {
        return ['competencies' => 'array'];
    }
}
