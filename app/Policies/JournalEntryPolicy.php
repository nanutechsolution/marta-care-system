<?php

namespace App\Policies;

use App\Models\JournalEntry;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class JournalEntryPolicy
{
    public function viewAny(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'bendahara', 'ketua_yayasan', 'sekretaris', 'koordinator_program', 'auditor']);
    }

    public function view(User $user, JournalEntry $journalEntry): Response
    {
        return $this->allows($user, ['super_admin', 'bendahara', 'ketua_yayasan', 'sekretaris', 'koordinator_program', 'auditor']);
    }

    public function create(User $user): Response
    {
        return $this->allows($user, ['super_admin', 'bendahara']);
    }

    public function update(User $user, JournalEntry $journalEntry): Response
    {
        if ($journalEntry->status !== JournalEntry::STATUS_DRAFT) {
            return Response::deny('Jurnal yang sudah diposting tidak dapat diubah. Gunakan reversal untuk koreksi.');
        }

        return $this->allows($user, ['super_admin', 'bendahara']);
    }

    /**
     * @param  array<int, string>  $roles
     */
    private function allows(User $user, array $roles): Response
    {
        return $user->hasAnyRole($roles) ? Response::allow() : Response::deny('Tidak memiliki izin untuk tindakan ini.');
    }

    public function delete(User $user, JournalEntry $journalEntry): Response
    {
        if ($journalEntry->status !== JournalEntry::STATUS_DRAFT) {
            return Response::deny('Jurnal yang sudah diposting tidak dapat dihapus.');
        }

        return $this->allows($user, ['super_admin']);
    }
}
