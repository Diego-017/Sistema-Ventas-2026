<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Correo de reenvío de documentos (cotizaciones / compras) con su PDF adjunto.
 */
class DocumentoPdfMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $pdfBinary,
        public string $pdfFilename,
        public string $asunto,
        public string $titulo,
        public string $mensaje,
        public string $negocio = '',
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->asunto,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.documento-pdf',
            with: [
                'titulo'  => $this->titulo,
                'mensaje' => $this->mensaje,
                'negocio' => $this->negocio,
                'archivo' => $this->pdfFilename,
            ],
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [
            Attachment::fromData(fn () => $this->pdfBinary, $this->pdfFilename)
                ->withMime('application/pdf'),
        ];
    }
}
