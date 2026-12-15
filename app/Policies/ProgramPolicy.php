<?php

namespace App\Policies;

use App\Models\Program;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProgramPolicy
{
    public function viewAny(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'ketua_yayasan', 'sekretaris', 'bendahara', 'koordinator_program', 'staf_program', 'tim_monitoring', 'pengelola_publikasi', 'auditor']);
    }

    public function view(User $user, Program $record): Response
    {
        return isset($extraView) && $extraView !== '' ? Response::allow() : $this->allows($user, ['super_admin', 'ketua_yayasan', 'sekretaris', 'bendahara', 'koordinator_program', 'staf_program', 'tim_monitoring', 'pengelola_publikasi', 'auditor']);
    }

    public function create(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'sekretaris', 'koordinator_program', 'staf_program']);
    }

    public function update(User $user, Program $record): Response
    {
        return $this->allows($user, ['super_admin', 'sekretaris', 'koordinator_program', 'staf_program']);
    }

    public function delete(User $user, Program $record): Response
    {
        return $this->allows($user, ['super_admin', 'sekretaris']);
    }

    /**
     * @param  array<int, string>  $roles
     */
    private function allows(User $user, array $roles): Response
    {
        return $user->hasAnyRole($roles) ? Response::allow() : Response::deny('Tidak memiliki izin untuk tindakan ini.');
    }
}
