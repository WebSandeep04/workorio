<?php

namespace App\Http\Controllers;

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
    protected function resolveTenant($tenantIdentifier): ?Tenant
    {
        if (is_numeric($tenantIdentifier)) {
            return Tenant::on('mysql')->find($tenantIdentifier);
        }

        return Tenant::on('mysql')->where('tenant_code', $tenantIdentifier)->first();
    }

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
        $payload = json_decode($raw, true);
        if ($payload === null && json_last_error() !== JSON_ERROR_NONE) {
            $payload = $request->all();
        }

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
}
