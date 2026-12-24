<?php

namespace App\Mail;

use App\Models\DemoBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DemoBookingPresenterNotificationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public array $demoData;
    public string $tenantName;

    public function __construct(DemoBooking $booking, string $tenantName, ?string $clientEmail = null)
    {
        $presenters = $booking->demoEmployees->pluck('name')->filter()->unique()->values();
        if ($presenters->isEmpty() && $booking->demoEmployee && $booking->demoEmployee->name) {
            $presenters = collect([$booking->demoEmployee->name]);
        }

        $this->demoData = [
            'title' => (string) ($booking->title ?? 'Demo Session'),
            'date_display' => $booking->booking_date ? $booking->booking_date->format('d M Y') : 'N/A',
            'date_long' => $booking->booking_date ? $booking->booking_date->format('l, d M Y') : 'N/A',
            'slot_label' => (string) (optional($booking->slot)->label ?? 'N/A'),
            'presenters' => $presenters->isNotEmpty() ? $presenters->implode(', ') : 'N/A',
            'client_name' => (string) ($booking->client_name ?: 'N/A'),
            'client_phone' => (string) ($booking->client_phone ?: 'N/A'),
            'client_email' => (string) ($clientEmail ?: 'N/A'),
            'booked_by' => (string) (optional($booking->bookedBy)->name ?? 'Unknown User'),
            'meeting_link' => $booking->meeting_link ?: null,
            'notes' => $booking->notes ?: null,
        ];
        $this->tenantName = $tenantName;
    }

    public function envelope(): Envelope
    {
        $when = trim($this->demoData['date_display'] . ($this->demoData['slot_label'] !== 'N/A' ? " ({$this->demoData['slot_label']})" : ''));

        return new Envelope(
            subject: "New Appointment: {$this->demoData['title']}" . ($when ? " - {$when}" : ''),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.demo_booking_presenter',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
