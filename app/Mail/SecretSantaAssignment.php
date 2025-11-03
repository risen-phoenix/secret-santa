<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Person;
use App\Models\Assignment;

class SecretSantaAssignment extends Mailable
{
    use Queueable, SerializesModels;

    public $giver;
    public $receiver;
    public $assignment;

    /**
     * Create a new message instance.
     */
    public function __construct(Assignment $assignment)
    {
        $this->assignment = $assignment;
        $this->giver = $assignment->giver;
        $this->receiver = $assignment->receiver;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🎄 Your Secret Santa Assignment - ' . date('Y'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.secret-santa-assignment',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
