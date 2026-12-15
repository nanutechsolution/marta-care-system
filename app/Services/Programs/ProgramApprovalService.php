<?php

namespace App\Services\Programs;

use App\Models\Program;
use App\Models\User;
use App\Notifications\ProgramSubmittedNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class ProgramApprovalService
{
    public function submit(Program $program): Program
    {
        $this->assertStatus($program, Program::STATUS_DRAFT, 'Hanya program draft yang dapat diajukan.');

        $program->update(['status' => Program::STATUS_PENDING]);

        $recipients = User::role(['ketua_yayasan', 'super_admin'])->get();
        if ($recipients->isNotEmpty()) {
            Notification::send($recipients, new ProgramSubmittedNotification($program));
        }

        return $program->refresh();
    }

    public function approve(User $actor, Program $program): Program
    {
        if (! $actor->hasAnyRole(['super_admin', 'ketua_yayasan'])) {
            throw ValidationException::withMessages([
                'status' => 'Hanya Ketua Yayasan atau Super Administrator yang dapat menyetujui program.',
            ]);
        }

        $this->assertStatus($program, Program::STATUS_PENDING, 'Hanya program yang menunggu persetujuan yang dapat disetujui.');

        $program->update(['status' => Program::STATUS_APPROVED]);

        return $program->refresh();
    }

    public function activate(Program $program): Program
    {
        $this->assertStatus($program, Program::STATUS_APPROVED, 'Hanya program yang disetujui yang dapat diaktifkan.');

        $program->update(['status' => Program::STATUS_ACTIVE]);

        return $program->refresh();
    }

    public function close(Program $program): Program
    {
        if ($program->status === Program::STATUS_CLOSED) {
            throw ValidationException::withMessages([
                'status' => 'Program ini sudah ditutup.',
            ]);
        }

        $program->update(['status' => Program::STATUS_CLOSED]);

        return $program->refresh();
    }

    private function assertStatus(Program $program, string $expected, string $message): void
    {
        if ($program->status !== $expected) {
            throw ValidationException::withMessages(['status' => $message]);
        }
    }
}
