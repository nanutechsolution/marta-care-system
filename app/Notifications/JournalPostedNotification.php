<?php

namespace App\Notifications;

use App\Models\JournalEntry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class JournalPostedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public JournalEntry $entry) {}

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
            ->subject('Jurnal Terposting: '.$this->entry->journal_number)
            ->line('Jurnal '.$this->entry->journal_number.' telah diposting oleh Bendahara.')
            ->action('Periksa di Panel Admin', url('/admin/journal-entries'));
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Jurnal terposting',
            'body' => 'Jurnal '.$this->entry->journal_number.' telah diposting.',
            'url' => '/admin/journal-entries',
            'journal_entry_id' => $this->entry->getKey(),
        ];
    }
}
