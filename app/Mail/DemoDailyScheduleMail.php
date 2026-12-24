<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class DemoDailyScheduleMail extends Mailable
{
    use Queueable, SerializesModels;

    public Collection $demos;
    public string $dateDisplay;
    public string $tenantName;
    public ?string $alert_prefix;

    public function __construct(Collection $demos, string $dateDisplay, string $tenantName, ?string $alert_prefix = null)
    {
        $this->demos = $demos;
        $this->dateDisplay = $dateDisplay;
        $this->tenantName = $tenantName;
        $this->alert_prefix = $alert_prefix;
    }

    public function envelope(): Envelope
    {
        $prefix = $this->alert_prefix ? "[Workorio Alert : {$this->alert_prefix}] " : '';
        return new Envelope(
            subject: "{$prefix}Today's Demo Schedule - {$this->tenantName} ({$this->dateDisplay})",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.demo_daily_schedule',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
