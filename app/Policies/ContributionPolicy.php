<?php

namespace App\Policies;

use App\Models\Contribution;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ContributionPolicy
{
    public function viewAny(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'ketua_yayasan', 'sekretaris', 'bendahara', 'auditor', 'pengelola_publikasi', 'donor']);
    }

    public function view(User $user, Contribution $record): Response
    {
        if ($user->hasRole('donor') && ! $user->hasAnyRole(['super_admin', 'ketua_yayasan', 'sekretaris', 'bendahara', 'auditor', 'pengelola_publikasi'])) {
            return $record->donor?->user_id === $user->getKey()
                ? Response::allow()
                : Response::deny('Donor hanya dapat melihat kontribusinya sendiri.');
        }

        return $this->allows($user, ['super_admin', 'ketua_yayasan', 'sekretaris', 'bendahara', 'auditor', 'pengelola_publikasi']);
    }

    public function create(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'bendahara', 'sekretaris']);
    }

    public function update(User $user, Contribution $record): Response
    {
        return $this->allows($user, ['super_admin', 'bendahara']);
    }

    public function delete(User $user, Contribution $record): Response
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
