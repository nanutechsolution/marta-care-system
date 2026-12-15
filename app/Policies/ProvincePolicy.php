<?php

namespace App\Policies;

use App\Models\Province;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProvincePolicy
{
    public function viewAny(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'ketua_yayasan', 'sekretaris', 'bendahara', 'koordinator_program', 'staf_program', 'petugas_lapangan', 'tim_monitoring', 'pengelola_publikasi', 'auditor']);
    }

    public function view(User $user, Province $province): Response
    {
        return $this->allows($user, ['super_admin', 'ketua_yayasan', 'sekretaris', 'bendahara', 'koordinator_program', 'staf_program', 'petugas_lapangan', 'tim_monitoring', 'pengelola_publikasi', 'auditor']);
    }

    public function create(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'sekretaris']);
    }

    public function update(User $user, Province $province): Response
    {
        return $this->allows($user, ['super_admin', 'sekretaris']);
    }

    public function delete(User $user, Province $province): Response
    {
        return $this->allows($user, ['super_admin']);
    }

    /**
     * @param  array<int, string>  $roles
     */
    private function allows(User $user, array $roles): Response
    {
        return $user->hasAnyRole($roles) ? Response::allow() : Response::deny('Tidak memiliki izin untuk tindakan ini.');
    }
}
