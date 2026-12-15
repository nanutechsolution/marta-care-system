<?php

namespace App\Policies;

use App\Models\AssistanceItem;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AssistanceItemPolicy
{
    public function viewAny(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'ketua_yayasan', 'sekretaris', 'bendahara', 'koordinator_program', 'staf_program', 'tim_monitoring', 'pengelola_publikasi', 'auditor']);
    }

    public function view(User $user, AssistanceItem $record): Response
    {
        return isset($extraView) && $extraView !== '' ? Response::allow() : $this->allows($user, ['super_admin', 'ketua_yayasan', 'sekretaris', 'bendahara', 'koordinator_program', 'staf_program', 'tim_monitoring', 'pengelola_publikasi', 'auditor']);
    }

    public function create(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'sekretaris', 'koordinator_program', 'staf_program']);
    }

    public function update(User $user, AssistanceItem $record): Response
    {
        return $this->allows($user, ['super_admin', 'sekretaris', 'koordinator_program', 'staf_program']);
    }

    public function delete(User $user, AssistanceItem $record): Response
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
