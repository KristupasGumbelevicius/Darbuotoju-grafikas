<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ScheduleNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $schedule;
    public $action;
    public $employeeName;

    /**
     * Create a new message instance.
     */
    public function __construct($schedule, $action, $employeeName)
    {
        $this->schedule = $schedule;
        $this->action = $action; // 'created', 'updated', 'deleted'
        $this->employeeName = $employeeName;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = match($this->action) {
            'created' => 'Naujas darbo grafikas',
            'updated' => 'Darbo grafikas pakeistas',
            'deleted' => 'Darbo grafikas ištrintas',
            default => 'Darbo grafico pranešimas'
        };

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.schedule-notification',
            with: [
                'schedule' => $this->schedule,
                'action' => $this->action,
                'employeeName' => $this->employeeName,
            ],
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
