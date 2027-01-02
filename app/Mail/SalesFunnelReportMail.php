<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SalesFunnelReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $funnelData;
    public string $dateDisplay;
    public string $tenantName;
    public ?string $alert_prefix;

    /**
     * Create a new message instance.
     */
    public function __construct(array $funnelData, string $dateDisplay, string $tenantName, ?string $alert_prefix = null)
    {
        $this->funnelData = $funnelData;
        $this->dateDisplay = $dateDisplay;
        $this->tenantName = $tenantName;
        $this->alert_prefix = $alert_prefix;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $prefix = $this->alert_prefix ? "[Workorio Alert : {$this->alert_prefix}] " : '';
        return new Envelope(
            subject: "{$prefix}Sales Funnel Report - {$this->tenantName} ({$this->dateDisplay})",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.sales_funnel_report',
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
