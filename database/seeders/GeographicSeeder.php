<?php

namespace Database\Seeders;

use App\Models\Province;
use App\Models\Regency;
use Illuminate\Database\Seeder;

class GeographicSeeder extends Seeder
{
    /**
     * Seed minimal wilayah yang terverifikasi.
     * Kecamatan/kelurahan ditambahkan lewat panel admin atau dataset resmi
     * (Kemendagri) — tidak mengarang nama wilayah di kode.
     */
    public function run(): void
    {
        $province = Province::firstOrCreate(
            ['name' => 'Nusa Tenggara Timur'],
        );

        Regency::firstOrCreate(
            ['name' => 'Sumba Barat Daya', 'province_id' => $province->id],
        );
    }
}
