<?php

namespace App\Policies;

use App\Models\Regency;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class RegencyPolicy
{
    public function viewAny(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'ketua_yayasan', 'sekretaris', 'bendahara', 'koordinator_program', 'staf_program', 'petugas_lapangan', 'tim_monitoring', 'pengelola_publikasi', 'auditor']);
    }

    public function view(User $user, Regency $regency): Response
    {
        return $this->allows($user, ['super_admin', 'ketua_yayasan', 'sekretaris', 'bendahara', 'koordinator_program', 'staf_program', 'petugas_lapangan', 'tim_monitoring', 'pengelola_publikasi', 'auditor']);
    }

    public function create(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'sekretaris']);
    }

    public function update(User $user, Regency $regency): Response
    {
        return $this->allows($user, ['super_admin', 'sekretaris']);
    }

    public function delete(User $user, Regency $regency): Response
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
