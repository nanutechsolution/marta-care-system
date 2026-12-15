<?php

namespace App\Policies;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ActivityPolicy
{
    public function viewAny(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'ketua_yayasan', 'sekretaris', 'bendahara', 'koordinator_program', 'staf_program', 'tim_monitoring', 'pengelola_publikasi', 'auditor', 'petugas_lapangan']);
    }

    public function view(User $user, Activity $activity): bool
    {
        if ($user->hasAnyRole(['super_admin', 'ketua_yayasan', 'sekretaris', 'bendahara', 'koordinator_program', 'staf_program', 'tim_monitoring', 'pengelola_publikasi', 'auditor'])) {
            return true;
        }

        if (! $user->hasRole('petugas_lapangan')) {
            return false;
        }

        return $activity->assignments()->whereHas('employee', fn ($q) => $q->where('user_id', $user->getKey()))->exists();
    }

    public function create(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'koordinator_program', 'staf_program']);
    }

    public function update(User $user, Activity $record): Response
    {
        return $this->allows($user, ['super_admin', 'koordinator_program', 'staf_program', 'petugas_lapangan']);
    }

    public function delete(User $user, Activity $record): Response
    {
        return $this->allows($user, ['super_admin', 'koordinator_program']);
    }

    /**
     * @param  array<int, string>  $roles
     */
    private function allows(User $user, array $roles): Response
    {
        return $user->hasAnyRole($roles) ? Response::allow() : Response::deny('Tidak memiliki izin untuk tindakan ini.');
    }
}
