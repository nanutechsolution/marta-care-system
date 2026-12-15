<?php

namespace App\Notifications;

use App\Models\Finding;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class FindingCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Finding $finding) {}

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
            ->subject('Temuan Monitoring Baru')
            ->line('Temuan monitoring baru tercatat: '.$this->finding->description)
            ->action('Periksa di Panel Admin', url('/admin/findings'));
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Temuan monitoring baru',
            'body' => $this->finding->description,
            'url' => '/admin/findings',
            'finding_id' => $this->finding->getKey(),
        ];
    }
}
