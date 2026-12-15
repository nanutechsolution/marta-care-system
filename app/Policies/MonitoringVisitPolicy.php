<?php

namespace App\Policies;

use App\Models\MonitoringVisit;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class MonitoringVisitPolicy
{
    public function viewAny(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'ketua_yayasan', 'sekretaris', 'bendahara', 'koordinator_program', 'staf_program', 'tim_monitoring', 'pengelola_publikasi', 'auditor', 'petugas_lapangan']);
    }

    public function view(User $user, MonitoringVisit $record): Response
    {
        return $this->allows($user, ['super_admin', 'ketua_yayasan', 'sekretaris', 'bendahara', 'koordinator_program', 'staf_program', 'tim_monitoring', 'pengelola_publikasi', 'auditor', 'petugas_lapangan']);
    }

    public function create(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'koordinator_program', 'tim_monitoring', 'petugas_lapangan']);
    }

    public function update(User $user, MonitoringVisit $record): Response
    {
        return $this->allows($user, ['super_admin', 'koordinator_program', 'tim_monitoring']);
    }

    public function delete(User $user, MonitoringVisit $record): Response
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
