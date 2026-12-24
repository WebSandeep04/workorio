<?php

namespace App\Console\Commands;

use App\Mail\CallingAttemptDailyReportMail;
use App\Models\Tenant;
use App\Services\CallingAttemptReportService;
use App\Services\EmailRecipientService;
use App\Services\TenantDatabaseService;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SendCallingAttemptDailyReport extends Command
{
    protected $signature = 'calling:send-attempts-daily-report {--alert=} {--date=}';
    protected $description = 'Send daily 8:00 PM tele-calling attempts report (connected vs not connected) to allowed recipients.';

    public function __construct(protected CallingAttemptReportService $reportService)
    {
        parent::__construct();
    }

    public function handle()
    {
        $this->info('Starting Daily Tele-Calling Attempts Report generation...');

        $tenants = Tenant::on('mysql')->get();

        if ($tenants->isEmpty()) {
            $this->info('No tenants found.');
            return 0;
        }

        foreach ($tenants as $tenant) {
            $this->processTenant($tenant);
        }

        $this->info('Daily Tele-Calling Attempts Report generation completed.');
        return 0;
    }

    private function processTenant(Tenant $tenant): void
    {
        $this->line("Processing Tenant: {$tenant->tenant_name} (ID: {$tenant->id})");

        try {
            TenantDatabaseService::setDefaultConnection($tenant->id);

            if (!Schema::hasTable('calling_call_attempts') || !Schema::hasTable('system_email_alerts')) {
                $this->info("  Skipping {$tenant->tenant_name} (calling_call_attempts/system_email_alerts table missing).");
                return;
            }

            // Strictly fetch allowed recipients from the Email Alerts Matrix
            $recipientEmails = EmailRecipientService::getRecipients('CALLING_ATTEMPTS_DAILY');

            if (empty($recipientEmails)) {
                $this->info("  No active recipients mapped for CALLING_ATTEMPTS_DAILY in {$tenant->tenant_name}.");
                return;
            }

            $targetDate = $this->option('date')
                ? Carbon::parse($this->option('date'))->toDateString()
                : Carbon::today('Asia/Kolkata')->toDateString();
            $dateDisplay = Carbon::parse($targetDate)->format('d M, Y');

            $report = $this->reportService->buildReport([
                'date_from' => $targetDate,
                'date_to' => $targetDate,
            ], includeAttempts: false);

            $summary = $report['summary'];
            $userSummary = $report['user_summary'];

            if (($summary['total_calls'] ?? 0) === 0) {
                $this->info("  No calling attempts on {$targetDate} for {$tenant->tenant_name}.");
                return;
            }

            $sent = EmailRecipientService::sendAndLog(
                'CALLING_ATTEMPTS_DAILY',
                $recipientEmails,
                new CallingAttemptDailyReportMail(
                    $summary,
                    $userSummary,
                    $dateDisplay,
                    $tenant->tenant_name,
                    $this->option('alert')
                ),
                [
                    'date' => $targetDate,
                    'total_calls' => $summary['total_calls'],
                    'connected_calls' => $summary['connected_calls'],
                    'not_connected_calls' => $summary['not_connected_calls'],
                ]
            );

            if ($sent) {
                $this->info('  Report sent to: ' . implode(', ', $recipientEmails));
            } else {
                $this->error('  Failed to send report (logged in system_email_logs).');
            }
        } catch (Exception $e) {
            $this->error("Failed processing tenant {$tenant->tenant_name}: " . $e->getMessage());
        } finally {
            DB::setDefaultConnection('mysql');
        }
    }
}
