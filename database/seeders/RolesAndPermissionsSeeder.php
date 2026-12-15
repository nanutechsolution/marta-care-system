<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Role awal MARTA CARE SYSTEM (master prompt §7).
     * Permission granular per Resource dihasilkan oleh `shield:generate`
     * ketika Resource dibuat (Fase 3+); seeder ini hanya menetapkan role.
     *
     * @var array<int, string>
     */
    public array $roles = [
        'super_admin',
        'ketua_yayasan',
        'sekretaris',
        'bendahara',
        'koordinator_program',
        'staf_program',
        'petugas_lapangan',
        'tim_monitoring',
        'pengelola_publikasi',
        'auditor',
        'mitra',
        'donor',
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach ($this->roles as $role) {
            Role::findOrCreate($role, 'web');
        }
    }
}
