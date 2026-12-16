<?php

namespace App\Mail;

use App\Models\NewsletterSubscription;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ConfirmSubscriptionMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public NewsletterSubscription $subscription) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Konfirmasi Berlangganan Berita — Yayasan Marta Peduli Sumba',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.confirm-subscription',
            with: [
                'confirmUrl' => url('/berita/langganan/konfirmasi/'.$this->subscription->token),
                'unsubscribeUrl' => url('/berita/langganan/berhenti/'.$this->subscription->token),
            ],
        );
    }
}
