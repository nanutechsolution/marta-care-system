<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    public function viewAny(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'sekretaris']);
    }

    public function view(User $user, User $model): Response
    {
        return $this->allows($user, ['super_admin', 'sekretaris']);
    }

    public function create(User $user): Response
    {
        return $this->allows($user, ['super_admin']);
    }

    public function update(User $user, User $model): Response
    {
        return $this->allows($user, ['super_admin']);
    }

    public function delete(User $user, User $model): Response
    {
        if ($model->getKey() === $user->getKey()) {
            return Response::deny('Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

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
