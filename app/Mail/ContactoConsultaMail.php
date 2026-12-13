<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactoConsultaMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $datos, public string $nombreArea)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->datos['email'], $this->datos['nombre'])],
            subject: "Nueva consulta para {$this->nombreArea} - City Farmac",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contacto-consulta',
        );
    }
}
