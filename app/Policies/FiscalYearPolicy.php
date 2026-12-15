<?php

namespace App\Policies;

use App\Models\FiscalYear;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class FiscalYearPolicy
{
    public function viewAny(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'bendahara', 'ketua_yayasan', 'sekretaris', 'auditor', 'koordinator_program']);
    }

    public function view(User $user, FiscalYear $record): Response
    {
        return $this->allows($user, ['super_admin', 'bendahara', 'ketua_yayasan', 'sekretaris', 'auditor', 'koordinator_program']);
    }

    public function create(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'bendahara']);
    }

    public function update(User $user, FiscalYear $record): Response
    {
        return $this->allows($user, ['super_admin', 'bendahara']);
    }

    public function delete(User $user, FiscalYear $record): Response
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
