<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Tenant;
use App\Services\TenantDatabaseService;
use App\Mail\SignalPendingTasksReportMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use Exception;

class SendSignalPendingTasksReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'signal:send-pending-report 
                            {--email= : Send only to a specific email override for testing}
                            {--tenant_id= : Process a specific tenant ID}
                            {--alert= : Alert prefix for email subject}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send daily report of all pending/not-converted Signal tasks (AI + Manual) to Role ID 1 Admins.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting Signal Pending Tasks Report generation...');

        $tenantId = $this->option('tenant_id');
        $query = Tenant::on('mysql');
        if ($tenantId) {
            $query->where('id', $tenantId);
        }
        $tenants = $query->get();

        if ($tenants->isEmpty()) {
            $this->info("No matching tenants found.");
            return 0;
        }

        foreach ($tenants as $tenant) {
            $this->processTenant($tenant);
        }

        $this->info('Signal Pending Tasks Report processing finished.');
        return 0;
    }

    private function processTenant(Tenant $tenant)
    {
        $this->line("Processing Tenant: {$tenant->tenant_name} (ID: {$tenant->id})");

        try {
            TenantDatabaseService::setDefaultConnection($tenant->id);

            // Check if signal_ai_tasks table exists in this tenant DB
            if (!Schema::hasTable('signal_ai_tasks')) {
                $this->warn("  ⚠️ signal_ai_tasks table does not exist for tenant {$tenant->tenant_name}. Skipping.");
                return;
            }

            // Determine recipient list
            $overrideEmail = $this->option('email');
            $recipients = [];

            if ($overrideEmail) {
                $recipients[] = [
                    'email' => $overrideEmail,
                    'name' => 'Testing Admin'
                ];
            } else {
                // Fetch recipients strictly from database mapping via EmailRecipientService
                $emails = \App\Services\EmailRecipientService::getRecipients('TASK_SIGNAL_PENDING');

                if (!empty($emails)) {
                    $usersMap = User::whereIn('email', $emails)->get()->keyBy('email');
                    foreach ($emails as $em) {
                        $recipients[] = [
                            'email' => $em,
                            'name' => isset($usersMap[$em]) ? $usersMap[$em]->name : 'Admin'
                        ];
                    }
                }
            }

            if (empty($recipients)) {
                $this->warn("  ⚠️ No valid recipients with role_id = 1 found for tenant {$tenant->tenant_name}.");
                return;
            }

            // 1. Fetch AI pending tasks
            $hasMsgTable = Schema::hasTable('signal_whatsapp_msg');
            $aiQuery = DB::table('signal_ai_tasks');
            if ($hasMsgTable) {
                $aiQuery->leftJoin('signal_whatsapp_msg', 'signal_ai_tasks.message_id', '=', 'signal_whatsapp_msg.id')
                    ->select(
                        'signal_ai_tasks.*',
                        'signal_whatsapp_msg.chat as chat_name',
                        'signal_whatsapp_msg.sender as msg_sender',
                        'signal_whatsapp_msg.created_at as msg_created_at'
                    );
            } else {
                $aiQuery->select(
                    'signal_ai_tasks.*',
                    DB::raw('NULL as chat_name'),
                    DB::raw('NULL as msg_sender'),
                    DB::raw('NULL as msg_created_at')
                );
            }

            $aiTasks = $aiQuery->where(function ($q) {
                $q->where('signal_ai_tasks.status', 'pending')
                  ->orWhereNull('signal_ai_tasks.status');
            })->get()->map(function ($task) {
                $msgTime = $task->msg_created_at ?: $task->created_at;
                $parsedMsgTime = $this->parseSignalTimestamp($msgTime);
                $parsedCreated = $this->parseSignalTimestamp($task->created_at);
                return [
                    'id' => $task->id,
                    'task_type' => 'ai',
                    'title' => $task->title,
                    'description' => $task->description,
                    'chat_name' => $task->chat_name ?? 'N/A',
                    'assigned_to' => $task->ai_assigned_to ?? 'Unassigned',
                    'requested_by' => $task->ai_requested_by ?: ($task->msg_sender ?? '-'),
                    'status' => $task->status ?: 'pending',
                    'created_at' => $task->created_at,
                    'created_at_formatted' => $parsedCreated ? $parsedCreated->copy()->timezone('Asia/Kolkata')->format('d M Y') : 'N/A',
                    'last_msg_ago' => $parsedMsgTime ? $parsedMsgTime->copy()->timezone('Asia/Kolkata')->diffForHumans() : '-',
                ];
            });

            // 2. Fetch Manual / Immediate pending tasks
            $manualTasks = collect([]);
            if (Schema::hasTable('immediate_tasks')) {
                $manualTasks = DB::table('immediate_tasks')
                    ->where(function ($q) {
                        $q->where('status', 'pending')
                          ->orWhereNull('status');
                    })
                    ->get()
                    ->map(function ($task) {
                        return [
                            'id' => $task->id,
                            'task_type' => 'manual',
                            'title' => $task->title,
                            'description' => $task->description,
                            'chat_name' => 'Manual Entry',
                            'assigned_to' => 'Unassigned',
                            'requested_by' => '-',
                            'status' => $task->status ?: 'pending',
                            'created_at' => $task->created_at,
                            'created_at_formatted' => $task->created_at ? Carbon::parse($task->created_at)->timezone('Asia/Kolkata')->format('d M Y') : 'N/A',
                        ];
                    });
            }

            // Combine and sort by newest first
            $allTasks = $aiTasks->concat($manualTasks)->sortByDesc('created_at')->values();
            $latestCreatedAt = $allTasks->first()['created_at'] ?? null;
            $latestTaskTime = $latestCreatedAt ? $this->parseSignalTimestamp($latestCreatedAt) : null;
            $lastTaskAgo = $latestTaskTime
                ? $latestTaskTime->copy()->timezone('Asia/Kolkata')->diffForHumans()
                : 'N/A';

            $lastMsgInfo = $this->getLastSignalMessageInfo($hasMsgTable);

            $payload = [
                'tenant_name' => $tenant->tenant_name,
                'dateDisplay' => Carbon::now()->timezone('Asia/Kolkata')->format('d M Y, h:i A'),
                'alert_prefix' => $this->option('alert'),
                'total_pending' => $allTasks->count(),
                'ai_count' => $aiTasks->count(),
                'manual_count' => $manualTasks->count(),
                'last_task_ago' => $lastTaskAgo,
                'last_msg_ago' => $lastMsgInfo['last_msg_ago'],
                'last_msg_at' => $lastMsgInfo['last_msg_at'],
                'last_msg_chat' => $lastMsgInfo['last_msg_chat'],
                'last_msg_sender' => $lastMsgInfo['last_msg_sender'],
                'last_msg_preview' => $lastMsgInfo['last_msg_preview'],
                'signal_is_stale' => $lastMsgInfo['signal_is_stale'],
                'tasks' => $allTasks->toArray(),
                'app_url' => url('/signal-task'),
            ];

            // Send email to each recipient
            foreach ($recipients as $recipient) {
                $recipientPayload = array_merge($payload, [
                    'recipient_name' => $recipient['name'],
                ]);

                $sent = \App\Services\EmailRecipientService::sendAndLog(
                    'TASK_SIGNAL_PENDING',
                    $recipient['email'],
                    new SignalPendingTasksReportMail($recipientPayload),
                    [
                        'total_pending' => $allTasks->count(),
                        'last_msg_at' => $lastMsgInfo['last_msg_at'],
                    ]
                );

                if ($sent) {
                    $this->info("  ✓ Report sent successfully to: {$recipient['email']}");
                } else {
                    $this->error("  ✗ Failed to send to {$recipient['email']} (logged in audit table).");
                }
            }
        } catch (Exception $e) {
            $this->error("  ✗ Error processing tenant {$tenant->tenant_name}: " . $e->getMessage());
        } finally {
            DB::setDefaultConnection('mysql');
        }
    }

    /**
     * Get the most recent WhatsApp message received by the Signal app
     * so admins can verify whether Signal ingestion is active or down.
     */
    private function getLastSignalMessageInfo(bool $hasMsgTable): array
    {
        $default = [
            'last_msg_ago' => 'No messages found',
            'last_msg_at' => null,
            'last_msg_chat' => null,
            'last_msg_sender' => null,
            'last_msg_preview' => null,
            'signal_is_stale' => true,
        ];

        if (!$hasMsgTable) {
            $default['last_msg_ago'] = 'N/A';
            return $default;
        }

        $hasInsertedAt = Schema::hasColumn('signal_whatsapp_msg', 'inserted_at');

        $query = DB::table('signal_whatsapp_msg');
        if ($hasInsertedAt) {
            $query->selectRaw('*, TIMESTAMPDIFF(SECOND, inserted_at, NOW()) as age_seconds')
                ->orderByDesc('inserted_at');
        }
        $latestMsg = $query->orderByDesc('id')->first();

        if (!$latestMsg) {
            return $default;
        }

        $istTime = null;
        $nowIst = Carbon::now('Asia/Kolkata');

        if ($hasInsertedAt && $latestMsg->age_seconds !== null) {
            $istTime = $nowIst->copy()->subSeconds(max(0, (int) $latestMsg->age_seconds));
        } elseif (!empty($latestMsg->created_at)) {
            $parsed = $this->parseSignalTimestamp($latestMsg->created_at);
            if ($parsed) {
                $istTime = $parsed->copy()->timezone('Asia/Kolkata');
            }
        }

        $sender = !empty($latestMsg->sender)
            ? $latestMsg->sender
            : (!empty($latestMsg->sender_phone) ? $latestMsg->sender_phone : null);

        if (!$istTime) {
            return [
                'last_msg_ago' => !empty($latestMsg->created_at) ? (string) $latestMsg->created_at : 'Unknown',
                'last_msg_at' => !empty($latestMsg->created_at) ? (string) $latestMsg->created_at : null,
                'last_msg_chat' => $latestMsg->chat ?: null,
                'last_msg_sender' => $sender,
                'last_msg_preview' => $latestMsg->message_text ?: null,
                'signal_is_stale' => true,
            ];
        }

        return [
            'last_msg_ago' => $istTime->diffForHumans(),
            'last_msg_at' => $istTime->format('d M Y, h:i A'),
            'last_msg_chat' => $latestMsg->chat ?: null,
            'last_msg_sender' => $sender,
            'last_msg_preview' => $latestMsg->message_text ?: null,
            'signal_is_stale' => $istTime->diffInHours($nowIst) >= 12,
        ];
    }

    /**
     * Safely parse datetime strings or Unix timestamps (seconds or milliseconds).
     */
    private function parseSignalTimestamp($rawTime): ?Carbon
    {
        if (empty($rawTime)) {
            return null;
        }

        try {
            if (is_numeric($rawTime)) {
                $num = (int) $rawTime;
                if ($num > 9999999999) {
                    return Carbon::createFromTimestampMs($num, 'UTC');
                }
                if ($num > 1000000000) {
                    return Carbon::createFromTimestamp($num, 'UTC');
                }
            }

            return Carbon::parse((string) $rawTime);
        } catch (\Throwable $e) {
            return null;
        }
    }
}

