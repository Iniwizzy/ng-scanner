<?php
namespace App\Mail;

use App\Models\AuditUpload;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AuditApprovalRequest extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $url, public AuditUpload $upload)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Permohonan Persetujuan Log Audit',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.audit.approval',
        );
    }
}