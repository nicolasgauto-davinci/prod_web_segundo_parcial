<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Comentario;

class ComentarioPendienteMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Comentario $comentario)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Recibimos tu comentario en City Farmac',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.comentario-pendiente',
        );
    }
}
