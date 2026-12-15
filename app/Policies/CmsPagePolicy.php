<?php

namespace App\Policies;

use App\Models\CmsPage;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CmsPagePolicy
{
    public function viewAny(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'ketua_yayasan', 'sekretaris', 'bendahara', 'auditor', 'pengelola_publikasi', 'koordinator_program']);
    }

    public function view(User $user, CmsPage $record): Response
    {
        return $this->allows($user, ['super_admin', 'ketua_yayasan', 'sekretaris', 'bendahara', 'auditor', 'pengelola_publikasi', 'koordinator_program']);
    }

    public function create(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'sekretaris', 'pengelola_publikasi']);
    }

    public function update(User $user, CmsPage $record): Response
    {
        return $this->allows($user, ['super_admin', 'sekretaris', 'pengelola_publikasi']);
    }

    public function delete(User $user, CmsPage $record): Response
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
