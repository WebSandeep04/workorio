<?php

namespace App\Services;

use App\Models\Msg91Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected $authKey;
    protected $integratedNumber;
    protected $templateNamespace;
    protected $templateName;
    protected $apiUrl = 'https://api.msg91.com/api/v5/whatsapp/whatsapp-outbound-message/bulk/';

    public function __construct(?Msg91Setting $setting = null)
    {
        // Load from current tenant's msg91_settings table
        $setting = $setting ?? Msg91Setting::first();

        $this->authKey = $setting?->auth_key;
        $this->integratedNumber = $setting?->whatsapp_number;
        $this->templateNamespace = $setting?->whatsapp_namespace;
        $this->templateName = 'india_mart_leads_greeting';
    }

    /**
     * Send WhatsApp message to IndiaMART lead
     * 
     * @param array $leadData Lead data from IndiaMART
     * @return bool Success status
     */
    public function sendLeadGreeting($leadData)
    {
        // Skip if WhatsApp is not configured
        if (empty($this->authKey) || $this->authKey === 'YOUR_MSG91_AUTH_KEY') {
            Log::info('WhatsApp Service: Skipped - MSG91 credentials not configured');
            return false;
        }

        if (empty($this->integratedNumber) || empty($this->templateNamespace)) {
            Log::info('WhatsApp Service: Skipped - MSG91 integrated number or namespace not configured');
            return false;
        }

        // Get phone number - try sender_mobile first, then alternatives
        $phoneNumber = $leadData['sender_mobile'] 
            ?? $leadData['sender_mobile_alt'] 
            ?? $leadData['sender_other_mobile'] 
            ?? null;

        if (empty($phoneNumber)) {
            Log::info('WhatsApp Service: No phone number available for lead');
            return false;
        }

        // Format phone number
        $phoneNumber = $this->formatPhoneNumber($phoneNumber);

        if (!$phoneNumber) {
            Log::warning('WhatsApp Service: Invalid phone number format');
            return false;
        }

        // Get sender name and company for template variables
        $senderName = $leadData['sender_name'] ?? 'Customer';
        $companyName = $leadData['sender_company'] ?? $leadData['company_name'] ?? 'your company';

        return $this->sendTemplateMessage($phoneNumber, $senderName, $companyName);
    }

    /**
     * Format phone number for MSG91 API
     * 
     * @param string $phoneNumber Raw phone number
     * @return string|null Formatted phone number or null if invalid
     */
    protected function formatPhoneNumber($phoneNumber)
    {
        // Clean phone number (remove spaces, hyphens, etc.)
        $phoneNumber = preg_replace('/[^0-9+]/', '', $phoneNumber);

        if (empty($phoneNumber)) {
            return null;
        }

        // Ensure phone number starts with country code
        if (substr($phoneNumber, 0, 1) !== '+') {
            if (substr($phoneNumber, 0, 2) !== '91') {
                $phoneNumber = '91' . ltrim($phoneNumber, '0');
            }
        }

        // Remove + if present for API
        $phoneNumber = ltrim($phoneNumber, '+');

        // Validate length (Indian numbers should be 12 digits with country code)
        if (strlen($phoneNumber) < 10 || strlen($phoneNumber) > 15) {
            return null;
        }

        return $phoneNumber;
    }

    /**
     * Send template message via MSG91 WhatsApp API
     * 
     * @param string $phoneNumber Formatted phone number
     * @param string $body1 First template variable (sender name)
     * @param string $body2 Second template variable (company name)
     * @return bool Success status
     */
    protected function sendTemplateMessage($phoneNumber, $body1, $body2)
    {
        $payload = [
            'integrated_number' => $this->integratedNumber,
            'content_type' => 'template',
            'payload' => [
                'messaging_product' => 'whatsapp',
                'type' => 'template',
                'template' => [
                    'name' => $this->templateName,
                    'language' => [
                        'code' => 'en',
                        'policy' => 'deterministic'
                    ],
                    'namespace' => $this->templateNamespace,
                    'to_and_components' => [
                        [
                            'to' => [$phoneNumber],
                            'components' => [
                                'body_1' => [
                                    'type' => 'text',
                                    'value' => $body1
                                ],
                                'body_2' => [
                                    'type' => 'text',
                                    'value' => $body2
                                ]
                            ]
                        ]
                    ]
                ]
            ]
        ];

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'authkey' => $this->authKey
                ])
                ->post($this->apiUrl, $payload);

            if ($response->successful()) {
                Log::info("WhatsApp Service: Message sent successfully to {$phoneNumber}");
                return true;
            } else {
                Log::warning("WhatsApp Service: Failed to send message. Status: {$response->status()}, Response: {$response->body()}");
                return false;
            }
        } catch (\Exception $e) {
            Log::error("WhatsApp Service: Exception - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send WhatsApp confirmation message to client when a demo is booked
     */
    public function sendDemoBookingConfirmation(\App\Models\DemoBooking $booking, string $templateName = 'demo_booking_confirmation'): bool
    {
        if (empty($this->authKey) || $this->authKey === 'YOUR_MSG91_AUTH_KEY') {
            Log::info('WhatsApp Service (Demo): Skipped - MSG91 credentials not configured');
            return false;
        }

        if (empty($this->integratedNumber) || empty($this->templateNamespace)) {
            Log::info('WhatsApp Service (Demo): Skipped - MSG91 integrated number or namespace not configured');
            return false;
        }

        if (empty($booking->client_phone)) {
            Log::info('WhatsApp Service (Demo): Skipped - No client phone provided');
            return false;
        }

        $phoneNumber = $this->formatPhoneNumber($booking->client_phone);
        $booking->loadMissing(['slot']);

        $clientName = trim((string) ($booking->client_name ?: 'Customer'));
        $dateTime = ($booking->booking_date ? $booking->booking_date->format('d M Y') : '') . ($booking->slot ? ' (' . $booking->slot->label . ')' : '');
        $meetingLink = trim((string) ($booking->meeting_link ?: '-'));

        $payload = [
            'integrated_number' => $this->integratedNumber,
            'content_type' => 'template',
            'payload' => [
                'messaging_product' => 'whatsapp',
                'type' => 'template',
                'template' => [
                    'name' => $templateName,
                    'language' => [
                        'code' => 'en',
                        'policy' => 'deterministic',
                    ],
                    'namespace' => $this->templateNamespace,
                    'to_and_components' => [
                        [
                            'to' => [$phoneNumber],
                            'components' => [
                                'body_1' => ['type' => 'text', 'value' => $clientName],
                                'body_2' => ['type' => 'text', 'value' => trim($dateTime)],
                                'body_3' => ['type' => 'text', 'value' => $meetingLink],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'authkey' => $this->authKey,
                ])
                ->post($this->apiUrl, $payload);

            if ($response->successful()) {
                Log::info("WhatsApp Service (Demo): Confirmation sent to {$phoneNumber}");
                return true;
            }

            Log::warning("WhatsApp Service (Demo): Failed. Status: {$response->status()}, Response: {$response->body()}");
            return false;
        } catch (\Exception $e) {
            Log::error('WhatsApp Service (Demo): Exception - ' . $e->getMessage());
            return false;
        }
    }
}

