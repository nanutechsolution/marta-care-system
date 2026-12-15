<?php

namespace App\Console\Commands;

use App\Models\FindingFollowup;
use App\Models\User;
use App\Notifications\FollowupReminderNotification;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

#[Signature('marta:remind-followups')]
#[Description('Kirim pengingat tindak lanjut temuan yang mencapai/melewati batas waktu.')]
class RemindOverdueFollowups extends Command
{
    public function handle(): int
    {
        $recipients = User::role(['tim_monitoring', 'super_admin'])->get();

        if ($recipients->isEmpty()) {
            $this->info('Tidak ada penerima pengingat.');

            return self::SUCCESS;
        }

        $overdue = FindingFollowup::query()
            ->whereNull('done_at')
            ->whereNotNull('due_at')
            ->whereDate('due_at', '<=', today())
            ->get();

        foreach ($overdue as $followup) {
            Notification::send($recipients, new FollowupReminderNotification($followup));
        }

        $this->info($overdue->count().' pengingat tindak lanjut terkirim.');

        return self::SUCCESS;
    }
}
