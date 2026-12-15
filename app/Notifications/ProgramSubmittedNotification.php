<?php

namespace App\Notifications;

use App\Models\Program;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProgramSubmittedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Program $program) {}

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
            ->subject('Program Menunggu Persetujuan: '.$this->program->name)
            ->line('Program '.$this->program->code.' telah diajukan dan menunggu persetujuan Ketua Yayasan.')
            ->action('Periksa di Panel Admin', url('/admin/programs'));
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Program menunggu persetujuan',
            'body' => $this->program->name.' ('.$this->program->code.') diajukan dan menunggu persetujuan.',
            'url' => '/admin/programs',
            'program_id' => $this->program->getKey(),
        ];
    }
}
