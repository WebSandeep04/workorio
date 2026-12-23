<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CallingAttemptDailyReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $summary;
    public array $userSummary;
    public string $dateDisplay;
    public string $tenantName;
    public ?string $alert_prefix;

    public function __construct(array $summary, array $userSummary, string $dateDisplay, string $tenantName, ?string $alert_prefix = null)
    {
        $this->summary = $summary;
        $this->userSummary = $userSummary;
        $this->dateDisplay = $dateDisplay;
        $this->tenantName = $tenantName;
        $this->alert_prefix = $alert_prefix;
    }

    public function envelope(): Envelope
    {
        $prefix = $this->alert_prefix ? "[Workorio Alert : {$this->alert_prefix}] " : '';
        return new Envelope(
            subject: "{$prefix}Daily Tele-Calling Report - {$this->tenantName} ({$this->dateDisplay})",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.calling_attempt_daily_report',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
