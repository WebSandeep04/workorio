<?php

namespace App\Console\Commands;

use App\Mail\DemoDailyScheduleMail;
use App\Models\DemoBooking;
use App\Models\Tenant;
use App\Services\EmailRecipientService;
use App\Services\TenantDatabaseService;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SendDemoDailyScheduleMail extends Command
{
    protected $signature = 'demo:send-daily-schedule {--alert=}';
    protected $description = "Send daily 9:30 AM schedule email to each demo presenter listing today's assigned demos.";

    public function handle()
    {
        $this->info('Starting Today\'s Demo Schedule mail generation...');

        $tenants = Tenant::on('mysql')->get();

        if ($tenants->isEmpty()) {
            $this->info('No tenants found.');
            return 0;
        }

        foreach ($tenants as $tenant) {
            $this->processTenant($tenant);
        }

        $this->info('Demo schedule email generation completed.');
        return 0;
    }

    private function processTenant(Tenant $tenant): void
    {
        $this->line("Processing Tenant: {$tenant->tenant_name} (ID: {$tenant->id})");

        try {
            TenantDatabaseService::setDefaultConnection($tenant->id);

            if (!Schema::hasTable('demo_bookings') || !Schema::hasTable('system_email_alerts')) {
                $this->info("  Skipping {$tenant->tenant_name} (demo/email tables not present).");
                return;
            }

            $recipientEmails = EmailRecipientService::getRecipients('DEMO_DAILY_SCHEDULE');
            if (empty($recipientEmails)) {
                $this->info("  No active recipients mapped for DEMO_DAILY_SCHEDULE in {$tenant->tenant_name}.");
                return;
            }

            $today = Carbon::today('Asia/Kolkata')->toDateString();
            $dateDisplay = Carbon::today('Asia/Kolkata')->format('d M, Y');

            $demos = DemoBooking::with(['slot', 'bookedBy:id,name', 'demoEmployee:id,name', 'demoEmployees:id,name'])
                ->whereDate('booking_date', $today)
                ->where('status', 'scheduled')
                ->get()
                ->sortBy(fn ($d) => optional($d->slot)->start_time ?? '23:59:59')
                ->values();

            if ($demos->isEmpty()) {
                $this->info("  No scheduled demos on {$today} for {$tenant->tenant_name}.");
                return;
            }

            $sent = EmailRecipientService::sendAndLog(
                'DEMO_DAILY_SCHEDULE',
                $recipientEmails,
                new DemoDailyScheduleMail($demos, $dateDisplay, $tenant->tenant_name, $this->option('alert')),
                ['demos_count' => $demos->count(), 'date' => $today]
            );

            if ($sent) {
                $this->info("  Sent {$demos->count()} demo(s) to: " . implode(', ', $recipientEmails));
            } else {
                $this->error('  Failed sending demo schedule (logged in system_email_logs).');
            }
        } catch (Exception $e) {
            $this->error("Failed processing tenant {$tenant->tenant_name}: " . $e->getMessage());
        } finally {
            DB::setDefaultConnection('mysql');
        }
    }
}
