<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactMail extends Mailable
{
    /**
     * @param  array{type: string, name: string, phone: string, email?: ?string, city?: ?string, service?: ?string, message?: ?string}  $data
     */
    public function __construct(public array $data, public ?string $serviceName = null) {}

    public function envelope(): Envelope
    {
        $labels = [
            'urgence' => 'URGENCE',
            'devis' => 'Demande de devis',
            'rappel' => 'Demande de rappel',
        ];

        $label = $labels[$this->data['type']] ?? 'Demande';
        $where = filled($this->data['city'] ?? null) ? ' - '.$this->data['city'] : '';

        return new Envelope(
            replyTo: filled($this->data['email'] ?? null)
                ? [new Address($this->data['email'], $this->data['name'])]
                : [],
            subject: "[{$label}] {$this->data['name']}{$where}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact',
            with: [
                'data' => $this->data,
                'serviceName' => $this->serviceName,
            ],
        );
    }
}
