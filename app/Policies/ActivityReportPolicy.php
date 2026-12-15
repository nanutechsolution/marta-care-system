<?php

namespace App\Policies;

use App\Models\ActivityReport;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ActivityReportPolicy
{
    public function viewAny(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'ketua_yayasan', 'sekretaris', 'koordinator_program', 'staf_program', 'petugas_lapangan', 'tim_monitoring', 'auditor']);
    }

    public function view(User $user, ActivityReport $record): Response
    {
        return $this->allows($user, ['super_admin', 'ketua_yayasan', 'sekretaris', 'koordinator_program', 'staf_program', 'petugas_lapangan', 'tim_monitoring', 'auditor']);
    }

    public function create(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'koordinator_program', 'staf_program', 'petugas_lapangan']);
    }

    public function update(User $user, ActivityReport $record): Response
    {
        return $this->allows($user, ['super_admin', 'koordinator_program', 'staf_program', 'petugas_lapangan']);
    }

    public function delete(User $user, ActivityReport $record): Response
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
