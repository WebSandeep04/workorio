<?php

namespace App\Console\Commands;

use App\Mail\DemoDailyScheduleMail;
use App\Models\DemoBooking;
use App\Models\Tenant;
use App\Models\User;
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

            $allowedEmails = EmailRecipientService::getRecipients('DEMO_DAILY_SCHEDULE');
            if (empty($allowedEmails)) {
                $this->info("  No active recipients mapped for DEMO_DAILY_SCHEDULE in {$tenant->tenant_name}.");
                return;
            }

            $today = Carbon::today('Asia/Kolkata')->toDateString();
            $dateDisplay = Carbon::today('Asia/Kolkata')->format('d M, Y');

            $users = User::with('employee')
                ->whereIn('email', $allowedEmails)
                ->whereHas('employee', function ($q) {
                    $q->where('status', 'active');
                })
                ->get();

            foreach ($users as $user) {
                $employee = $user->employee;
                if (!$employee) {
                    continue;
                }

                $demos = DemoBooking::with(['slot', 'bookedBy:id,name', 'demoEmployees:id,name'])
                    ->whereDate('booking_date', $today)
                    ->where('status', 'scheduled')
                    ->where(function ($q) use ($employee) {
                        $q->where('demo_employee_id', $employee->id)
                          ->orWhereHas('demoEmployees', function ($dq) use ($employee) {
                              $dq->where('employees.id', $employee->id);
                          });
                    })
                    ->get()
                    ->sortBy(fn ($d) => optional($d->slot)->start_time ?? '23:59:59')
                    ->values();

                if ($demos->isEmpty()) {
                    continue;
                }

                $sent = EmailRecipientService::sendAndLog(
                    'DEMO_DAILY_SCHEDULE',
                    $user->email,
                    new DemoDailyScheduleMail($user, $demos, $dateDisplay, $tenant->tenant_name, $this->option('alert')),
                    ['demos_count' => $demos->count(), 'date' => $today]
                );

                if ($sent) {
                    $this->info("  Sent {$demos->count()} demo(s) to {$user->name} ({$user->email})");
                } else {
                    $this->error("  Failed sending demo schedule to {$user->name} ({$user->email})");
                }
            }
        } catch (Exception $e) {
            $this->error("Failed processing tenant {$tenant->tenant_name}: " . $e->getMessage());
        } finally {
            DB::setDefaultConnection('mysql');
        }
    }
}
