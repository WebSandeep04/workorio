<?php

namespace App\Jobs;

use App\Models\ExternalLeadFollowup;
use App\Services\TenantDatabaseService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProcessSmartleadWebhookEvent implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tenantId;
    public string $externalEventId;
    public array $payload;
    public string $rawPayload;

    public function __construct(int $tenantId, string $externalEventId, array $payload, string $rawPayload)
    {
        $this->tenantId = $tenantId;
        $this->externalEventId = $externalEventId;
        $this->payload = $payload;
        $this->rawPayload = $rawPayload;
    }

    public function handle(): void
    {
        TenantDatabaseService::setDefaultConnection($this->tenantId);

        try {
            $payload = $this->payload;
            $leadData = is_array($payload['lead_data'] ?? null) ? $payload['lead_data'] : [];

            $prospectEmail = trim((string) (
                $payload['to_email']
                ?? $payload['lead_email']
                ?? $payload['sl_lead_email']
                ?? $payload['email']
                ?? ($leadData['email'] ?? '')
            ));

            $firstName = trim((string) ($payload['first_name'] ?? ($leadData['first_name'] ?? '')));
            $lastName = trim((string) ($payload['last_name'] ?? ($leadData['last_name'] ?? '')));
            $fullName = trim("{$firstName} {$lastName}");
            $prospectName = trim((string) (
                $payload['to_name']
                ?? $payload['lead_name']
                ?? ($fullName ?: ($leadData['name'] ?? ''))
            ));

            $companyName = trim((string) (
                $payload['company_name']
                ?? ($leadData['company_name'] ?? '')
            ));

            $phone = trim((string) (
                $payload['phone_number']
                ?? $payload['mobile']
                ?? ($leadData['phone_number'] ?? '')
            ));

            $campaignName = trim((string) ($payload['campaign_name'] ?? $payload['campaign'] ?? ''));
            $subject = trim((string) ($payload['subject'] ?? $payload['email_subject'] ?? ''));
            $replyText = trim((string) (
                $payload['reply_message']['text']
                ?? $payload['reply_message']['html']
                ?? (is_string($payload['reply_message'] ?? null) ? $payload['reply_message'] : '')
                ?? $payload['preview_text']
                ?? $payload['message']
                ?? $payload['body']
                ?? ''
            ));
            if ($replyText !== '') {
                $replyText = trim(strip_tags($replyText));
            }

            $slLeadId = $payload['sl_email_lead_id'] ?? $payload['lead_id'] ?? ($leadData['id'] ?? null);
            if ($prospectEmail === '' && empty($slLeadId)) {
                Log::warning('Smartlead queued job skipped: missing prospect identifier', [
                    'tenant_id' => $this->tenantId,
                    'external_event_id' => $this->externalEventId,
                ]);
                return;
            }

            // Prospect deduplication across campaigns by email
            $uniqueQueryId = $prospectEmail !== ''
                ? 'SL-' . sha1(strtolower($prospectEmail))
                : 'SL-ID-' . $slLeadId;

            $eventTimeUtc = $this->parseTimestampUtc($payload['time_replied'] ?? $payload['event_timestamp'] ?? null);
            $nowUtc = gmdate('Y-m-d H:i:s');

            DB::transaction(function () use (
                $uniqueQueryId,
                $prospectName,
                $prospectEmail,
                $phone,
                $companyName,
                $campaignName,
                $subject,
                $replyText,
                $eventTimeUtc,
                $nowUtc
            ) {
                if (ExternalLeadFollowup::where('external_event_id', $this->externalEventId)->exists()) {
                    return;
                }

                $existingLead = DB::table('indiamartleads')->where('unique_query_id', $uniqueQueryId)->first();

                if ($existingLead) {
                    $leadId = $existingLead->id;
                    DB::table('indiamartleads')->where('id', $leadId)->update([
                        'query_time' => $eventTimeUtc ?? $existingLead->query_time,
                        'raw_data' => $this->rawPayload,
                        'updated_at' => $nowUtc,
                    ]);
                } else {
                    $leadId = DB::table('indiamartleads')->insertGetId([
                        'unique_query_id' => $uniqueQueryId,
                        'query_type' => 'EMAIL_REPLY',
                        'lead_source' => 'Smartlead',
                        'query_time' => $eventTimeUtc ?? $nowUtc,
                        'query_product_name' => $campaignName ?: null,
                        'query_message' => $replyText ?: ($subject ?: null),
                        'sender_name' => $prospectName ?: ($prospectEmail ?: null),
                        'sender_mobile' => $phone ?: null,
                        'sender_email' => $prospectEmail ?: null,
                        'sender_company' => $companyName ?: null,
                        'subject' => $subject ?: null,
                        'company_name' => $companyName ?: null,
                        'product_name' => $campaignName ?: null,
                        'status' => 'new',
                        'is_processed' => 0,
                        'raw_data' => $this->rawPayload,
                        'fetched_at' => $nowUtc,
                        'created_at' => $nowUtc,
                        'updated_at' => $nowUtc,
                    ]);
                }

                $commentParts = [];
                if ($campaignName !== '') {
                    $commentParts[] = "[{$campaignName}]";
                }
                if ($subject !== '') {
                    $commentParts[] = "Subject: {$subject}";
                }
                if ($replyText !== '') {
                    $commentParts[] = $replyText;
                }
                $comment = !empty($commentParts) ? implode("\n", $commentParts) : 'Smartlead email reply received.';

                $followup = new ExternalLeadFollowup();
                $followup->lead_id = $leadId;
                $followup->user_id = null;
                $followup->comment = $comment;
                $followup->external_event_id = $this->externalEventId;
                $followup->save();
            });
        } finally {
            DB::setDefaultConnection('mysql');
        }
    }

    protected function parseTimestampUtc($value): ?string
    {
        if (empty($value)) {
            return null;
        }

        try {
            return Carbon::parse($value)->setTimezone('UTC')->format('Y-m-d H:i:s');
        } catch (\Throwable $e) {
            return null;
        }
    }
}
