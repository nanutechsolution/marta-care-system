<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\ValidationException;

class Beneficiary extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'full_name',
        'nik_hash',
        'nik_encrypted',
        'birth_date',
        'gender',
        'village_id',
        'address_detail',
        'household_size',
        'verification_status',
    ];

    protected $hidden = ['nik_hash', 'nik_encrypted'];

    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
    }

    public function families(): HasMany
    {
        return $this->hasMany(BeneficiaryFamily::class);
    }

    public function participations(): HasMany
    {
        return $this->hasMany(ActivityParticipant::class);
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class);
    }

    protected static function booted(): void
    {
        static::saving(function (Beneficiary $beneficiary): void {
            $nik = $beneficiary->nik_encrypted;

            if ($nik === null || $nik === '') {
                $beneficiary->nik_hash = null;

                return;
            }

            $digits = preg_replace('/\D+/', '', (string) $nik);
            $hash = hash('sha256', $digits);

            $duplicate = static::query()
                ->where('nik_hash', $hash)
                ->whereKeyNot($beneficiary->getKey() ?? 0)
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'nik_encrypted' => 'NIK ini sudah terdaftar untuk penerima manfaat lain. Periksa kembali data yang dimasukkan.',
                ]);
            }

            $beneficiary->nik_hash = $hash;
        });
    }

    protected function casts(): array
    {
        return [
            'nik_encrypted' => 'encrypted',
            'birth_date' => 'date',
            'household_size' => 'integer',
        ];
    }
}
