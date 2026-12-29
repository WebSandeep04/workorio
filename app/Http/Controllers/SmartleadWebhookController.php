<?php

namespace App\Http\Controllers;

use App\Mail\IndiaMartLeadNotification as IndiaMartLeadMail;
use App\Models\Tenant;
use App\Models\User;
use App\Notifications\IndiaMartLeadNotification;
use App\Services\TenantDatabaseService;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SmartleadWebhookController extends Controller
{
    protected function resolveTenant($tenantIdentifier): ?Tenant
    {
        if (is_numeric($tenantIdentifier)) {
            return Tenant::on('mysql')->find($tenantIdentifier);
        }

        return Tenant::on('mysql')->where('tenant_code', $tenantIdentifier)->first();
    }

    public function handle(Request $request, $tenantIdentifier)
    {
        if ($request->isMethod('GET')) {
            return response()->json([
                'success' => true,
                'message' => 'Smartlead Webhook Ready',
                'tenant' => $tenantIdentifier,
            ]);
        }

        $tenant = $this->resolveTenant($tenantIdentifier);
        if (!$tenant) {
            Log::warning("Smartlead Webhook: Unknown tenant [{$tenantIdentifier}]");
            return response()->json(['success' => false, 'message' => 'tenant_not_found'], 404);
        }

        TenantDatabaseService::setDefaultConnection($tenant->id);

        $raw = $request->getContent();
        Log::info("Smartlead Webhook received for Tenant [{$tenant->id} - {$tenant->tenant_name}]:", [$raw]);

        $payload = json_decode($raw, true);
        if ($payload === null && json_last_error() !== JSON_ERROR_NONE) {
            $payload = $request->all();
        }

        if (empty($payload) || !is_array($payload)) {
            return response()->json(['success' => false, 'message' => 'empty_payload'], 400);
        }

        $eventType = strtoupper((string) ($payload['event_type'] ?? $payload['event'] ?? ''));
        $allowedEvents = ['EMAIL_REPLY', 'LEAD_CATEGORY_UPDATED'];
        if ($eventType !== '' && !in_array($eventType, $allowedEvents, true)) {
            return response()->json([
                'success' => true,
                'message' => 'event_ignored',
                'event_type' => $eventType,
            ]);
        }

        $mapped = $this->mapLead($payload, $eventType);
        if (empty($mapped['unique_query_id'])) {
            return response()->json(['success' => false, 'message' => 'invalid_lead_identifier'], 400);
        }

        $exists = DB::table('indiamartleads')
            ->where('unique_query_id', $mapped['unique_query_id'])
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => true,
                'message' => 'duplicate_skipped',
                'unique_query_id' => $mapped['unique_query_id'],
            ]);
        }

        DB::table('indiamartleads')->insert($mapped);
        $this->processPostLeadActions($mapped);

        return response()->json([
            'success' => true,
            'message' => 'lead_saved',
            'unique_query_id' => $mapped['unique_query_id'],
        ]);
    }

    protected function mapLead(array $payload, string $eventType): array
    {
        $now = now();
        $email = $payload['to_email'] ?? $payload['lead_email'] ?? $payload['email'] ?? null;
        $campaignId = (string) ($payload['campaign_id'] ?? '');
        $leadId = $payload['sl_email_lead_id'] ?? $payload['lead_id'] ?? null;

        $uniqueId = $leadId
            ? 'smartlead_' . $leadId
            : ($email ? 'smartlead_' . md5($email . '|' . $campaignId) : null);

        $firstName = trim((string) ($payload['first_name'] ?? ''));
        $lastName = trim((string) ($payload['last_name'] ?? ''));
        $fullName = trim($firstName . ' ' . $lastName);
        if ($fullName === '') {
            $fullName = $email ?: 'Smartlead Lead';
        }

        $queryTime = $now;
        $rawTime = $payload['event_timestamp'] ?? $payload['timestamp'] ?? null;
        if ($rawTime) {
            try {
                $queryTime = Carbon::parse($rawTime)->setTimezone('Asia/Kolkata');
            } catch (\Throwable $e) {
                $queryTime = $now;
            }
        }

        $replyMessage = $payload['reply_message']['text']
            ?? (is_string($payload['reply_message'] ?? null) ? $payload['reply_message'] : null)
            ?? $payload['preview_text']
            ?? ($eventType ?: 'Smartlead Event');

        return [
            'unique_query_id' => $uniqueId,
            'query_type' => $eventType ? "Smartlead - {$eventType}" : 'Smartlead',
            'query_time' => $queryTime,
            'sender_name' => $fullName,
            'sender_mobile' => $payload['phone_number'] ?? $payload['mobile'] ?? null,
            'sender_email' => $email,
            'sender_company' => $payload['company_name'] ?? null,
            'subject' => $payload['campaign_name'] ?? $payload['subject'] ?? 'Smartlead Lead',
            'query_message' => $replyMessage,
            'raw_data' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'fetched_at' => $now,
            'notes' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }

    protected function processPostLeadActions(array $leadData): void
    {
        try {
            $salesUsers = User::whereHas('employee', function ($q) {
                    $q->where('status', 'active');
                })
                ->where('is_sales', 1)
                ->whereNotNull('email')
                ->where('email', '!=', '')
                ->get();

            foreach ($salesUsers as $user) {
                try {
                    $user->notify(new IndiaMartLeadNotification($leadData));

                    if (filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                        Mail::to($user->email)->send(new IndiaMartLeadMail($leadData));
                    }
                } catch (\Throwable $e) {
                    Log::error("Smartlead Webhook: User notify error [{$user->email}]: " . $e->getMessage());
                }
            }
        } catch (\Throwable $e) {
            Log::error('Smartlead Webhook: Failed to notify sales users: ' . $e->getMessage());
        }

        try {
            if (!empty($leadData['sender_mobile'])) {
                app(WhatsAppService::class)->sendLeadGreeting($leadData);
            }
        } catch (\Throwable $e) {
            Log::error('Smartlead Webhook: WhatsApp greeting error: ' . $e->getMessage());
        }
    }
}
