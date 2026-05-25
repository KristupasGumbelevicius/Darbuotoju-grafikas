<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MonthlyScheduleNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $schedules;
    public $action;
    public $employeeName;

    public function __construct($schedules, $action, $employeeName)
    {
        $this->schedules = $schedules;
        $this->action = $action;
        $this->employeeName = $employeeName;
    }

    public function envelope(): Envelope
    {
        $subject = 'Darbo grafiko apžvalga';

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.monthly-schedule-notification',
            with: [
                'schedules' => $this->schedules,
                'action' => $this->action,
                'employeeName' => $this->employeeName,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
