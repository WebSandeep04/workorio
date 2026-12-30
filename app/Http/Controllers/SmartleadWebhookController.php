<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use App\Jobs\ProcessSmartleadWebhookEvent;
use App\Models\ExternalLeadFollowup;
use App\Models\Tenant;
use App\Services\TenantDatabaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SmartleadWebhookController extends Controller
{
    private const TIMESTAMP_TOLERANCE_SECONDS = 300; // 5 minutes

    /**
     * Resolve the tenant context from route identifier (ID or tenant_code).
     */
=======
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
>>>>>>> 7305944ad06f6e2cadcdf219ba8bce063aeace92
    protected function resolveTenant($tenantIdentifier): ?Tenant
    {
        if (is_numeric($tenantIdentifier)) {
            return Tenant::on('mysql')->find($tenantIdentifier);
        }

        return Tenant::on('mysql')->where('tenant_code', $tenantIdentifier)->first();
    }

<<<<<<< HEAD
    /**
     * Decode Standard Webhooks signing secret (strips whsec_ prefix and base64-decodes).
     */
    protected function decodeSecret(string $secret): string
    {
        if (str_starts_with($secret, 'whsec_')) {
            $decoded = base64_decode(substr($secret, 6), true);
            if ($decoded !== false) {
                return $decoded;
            }
        }

        return $secret;
    }

    /**
     * Verify Smartlead Standard Webhooks signature & timestamp replay window.
     *
     * Spec:
     *   Headers: webhook-id, webhook-timestamp, webhook-signature
     *   Signed content: "{webhook-id}.{webhook-timestamp}.{raw_body}"
     *   Signature: "v1,<base64(hmac_sha256(signed_content, key))>"
     */
    protected function verifyStandardWebhook(Request $request, string $secret): array
    {
        $webhookId = trim((string) ($request->header('webhook-id') ?? $request->header('svix-id') ?? ''));
        $webhookTimestamp = trim((string) ($request->header('webhook-timestamp') ?? $request->header('svix-timestamp') ?? ''));
        $webhookSignature = trim((string) ($request->header('webhook-signature') ?? $request->header('svix-signature') ?? ''));

        if ($webhookId === '' || $webhookTimestamp === '' || $webhookSignature === '') {
            Log::warning('Smartlead Webhook: Missing signature headers', [
                'tenant_id' => $request->route('tenant'),
                'header_keys' => array_keys($request->headers->all()),
            ]);
            return [false, 'missing_signature_headers'];
        }

        if (!ctype_digit($webhookTimestamp)) {
            return [false, 'invalid_timestamp'];
        }

        $ts = (int) $webhookTimestamp;
        if (abs(time() - $ts) > self::TIMESTAMP_TOLERANCE_SECONDS) {
            return [false, 'timestamp_out_of_tolerance'];
        }

        $signedContent = "{$webhookId}.{$webhookTimestamp}." . $request->getContent();
        $expectedSignature = base64_encode(
            hash_hmac('sha256', $signedContent, $this->decodeSecret($secret), true)
        );

        foreach (preg_split('/\s+/', $webhookSignature) as $token) {
            if (!str_contains($token, ',')) {
                continue;
            }
            [$version, $sig] = explode(',', $token, 2);
            if ($version === 'v1' && hash_equals($expectedSignature, trim($sig))) {
                return [true, null];
            }
        }

        return [false, 'invalid_signature'];
    }

    /**
     * Handle Smartlead Webhook (private, tenant-specific, EMAIL_REPLY only).
     *
     * URL: POST /api/smartlead/webhook/{tenant}
     */
    public function handle(Request $request, $tenantIdentifier)
    {
        $tenant = $this->resolveTenant($tenantIdentifier);
        if (!$tenant) {
            return response()->json(['success' => false, 'message' => 'tenant_not_found'], 404);
        }

        if (!$tenant->is_smartlead_enabled || empty($tenant->smartlead_webhook_secret)) {
            return response()->json(['success' => false, 'message' => 'smartlead_disabled'], 403);
        }

        [$valid, $reason] = $this->verifyStandardWebhook($request, (string) $tenant->smartlead_webhook_secret);
        if (!$valid) {
            Log::warning("Smartlead Webhook: Verification failed ({$reason}) for Tenant [{$tenant->id}]");
            return response()->json(['success' => false, 'message' => $reason], 401);
        }

        $raw = $request->getContent();
=======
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

>>>>>>> 7305944ad06f6e2cadcdf219ba8bce063aeace92
        $payload = json_decode($raw, true);
        if ($payload === null && json_last_error() !== JSON_ERROR_NONE) {
            $payload = $request->all();
        }

<<<<<<< HEAD
        if (!is_array($payload) || empty($payload)) {
            return response()->json(['success' => false, 'message' => 'empty_payload'], 400);
        }

        $eventType = strtoupper(trim((string) ($payload['event_type'] ?? $payload['event'] ?? '')));
        if ($eventType !== 'EMAIL_REPLY') {
            return response()->json([
                'success' => true,
                'ignored' => true,
                'reason' => 'unsupported_event',
                'event_type' => $eventType ?: null,
            ]);
        }

        $webhookId = trim((string) ($request->header('webhook-id') ?? $request->header('svix-id')));
        $externalEventId = 'SL-WH-' . substr(hash('sha256', $webhookId), 0, 48) . ':' . substr($webhookId, 0, 120);

        TenantDatabaseService::setDefaultConnection($tenant->id);
        try {
            if (ExternalLeadFollowup::where('external_event_id', $externalEventId)->exists()) {
                return response()->json([
                    'success' => true,
                    'duplicate' => true,
                    'webhook_id' => $webhookId,
                ]);
            }
        } finally {
            DB::setDefaultConnection('mysql');
        }

        ProcessSmartleadWebhookEvent::dispatch((int) $tenant->id, $externalEventId, $payload, $raw);

        return response()->json([
            'success' => true,
            'queued' => true,
            'duplicate' => false,
            'webhook_id' => $webhookId,
        ]);
    }
=======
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
>>>>>>> 7305944ad06f6e2cadcdf219ba8bce063aeace92
}
