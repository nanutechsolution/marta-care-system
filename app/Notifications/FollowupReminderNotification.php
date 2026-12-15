<?php

namespace App\Notifications;

use App\Models\FindingFollowup;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class FollowupReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public FindingFollowup $followup) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Pengingat Tindak Lanjut Temuan Monitoring')
            ->line('Tindak lanjut berikut mencapai atau melewati batas waktu: '.$this->followup->description)
            ->action('Periksa di Panel Admin', url('/admin/findings'));
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Tindak lanjut mencapai batas waktu',
            'body' => $this->followup->description,
            'url' => '/admin/findings',
            'followup_id' => $this->followup->getKey(),
            'due_at' => $this->followup->due_at?->toDateString(),
        ];
    }
}
