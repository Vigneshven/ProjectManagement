<?php

namespace App\Mail;

use App\Models\Project;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProjectCreateMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;


    public $tries = 3;
    public $backoff = 10;
    /**
     * Create a new message instance.
     */
    public function __construct(
        public Project $project,
        public User $creator
    ) {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Project Create Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.project-created',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {

        if (!$this->project->document) {
            return [];
        }

        $attachment = Attachment::fromStorageDisk(
            'public',
            $this->project->document
        );


        return [$attachment];
    }
}
