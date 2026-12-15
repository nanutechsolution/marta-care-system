<?php

namespace App\Policies;

use App\Models\Cooperation;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CooperationPolicy
{
    public function viewAny(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'ketua_yayasan', 'sekretaris', 'bendahara', 'auditor', 'pengelola_publikasi', 'koordinator_program', 'mitra']);
    }

    public function view(User $user, Cooperation $record): Response
    {
        if ($user->hasRole('mitra') && ! $user->hasAnyRole(['super_admin', 'ketua_yayasan', 'sekretaris', 'bendahara', 'auditor', 'pengelola_publikasi', 'koordinator_program'])) {
            return $record->partner?->user_id === $user->getKey()
                ? Response::allow()
                : Response::deny('Mitra hanya dapat melihat kerja samanya sendiri.');
        }

        return $this->allows($user, ['super_admin', 'ketua_yayasan', 'sekretaris', 'bendahara', 'auditor', 'pengelola_publikasi', 'koordinator_program']);
    }

    public function create(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'sekretaris']);
    }

    public function update(User $user, Cooperation $record): Response
    {
        return $this->allows($user, ['super_admin', 'sekretaris']);
    }

    public function delete(User $user, Cooperation $record): Response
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
