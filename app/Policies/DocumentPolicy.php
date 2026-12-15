<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DocumentPolicy
{
    /**
     * @var array<int, string>
     */
    private array $internalRoles = [
        'super_admin', 'ketua_yayasan', 'sekretaris', 'bendahara', 'koordinator_program',
        'staf_program', 'petugas_lapangan', 'tim_monitoring', 'pengelola_publikasi', 'auditor',
    ];

    /**
     * @var array<int, string>
     */
    private array $confidentialRoles = [
        'super_admin', 'ketua_yayasan', 'sekretaris', 'bendahara', 'auditor',
    ];

    public function viewAny(User $user): Response
    {
        return $this->allows($user, $this->internalRoles);
    }

    public function view(User $user, Document $document): Response
    {
        if ($document->classification === Document::CLASS_CONFIDENTIAL) {
            return $this->allows($user, $this->confidentialRoles);
        }

        return $this->allows($user, $this->internalRoles);
    }

    public function create(User $user): Response
    {
        return $this->allows($user, [
            'super_admin', 'sekretaris', 'bendahara', 'koordinator_program',
            'staf_program', 'petugas_lapangan', 'tim_monitoring', 'pengelola_publikasi',
        ]);
    }

    public function update(User $user, Document $document): Response
    {
        if ($document->classification === Document::CLASS_CONFIDENTIAL) {
            return $this->allows($user, $this->confidentialRoles);
        }

        return $this->allows($user, ['super_admin', 'sekretaris']);
    }

    public function delete(User $user, Document $document): Response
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
