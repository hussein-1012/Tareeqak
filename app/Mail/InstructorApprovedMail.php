<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InstructorApprovedMail extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public function __construct(public readonly User $instructor) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Tareeqak Instructor Account is Approved!',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.instructor-approved',
        );
    }
}
