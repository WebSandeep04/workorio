<?php

namespace App\Console\Commands;

use App\Models\DemoAgenda;
use App\Models\DemoBooking;
use App\Models\Tenant;
use App\Services\TenantDatabaseService;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SendDemoReminders extends Command
{
    protected $signature = 'demo:send-reminders';
    protected $description = 'Send WhatsApp reminders 30 minutes before scheduled demo slots across all tenants';

    public function handle(): int
    {
        DB::setDefaultConnection('mysql');
        $tenants = Tenant::all();
        $now = Carbon::now('Asia/Kolkata');
        $today = $now->toDateString();

        foreach ($tenants as $tenant) {
            try {
                if (!TenantDatabaseService::connectionExists($tenant->id)) {
                    TenantDatabaseService::createConnection($tenant);
                }
                TenantDatabaseService::setDefaultConnection($tenant->id);

                if (!Schema::hasTable('demo_bookings') || !Schema::hasTable('demo_slots') || !Schema::hasColumn('demo_bookings', 'reminder_sent_at')) {
                    continue;
                }

                $bookings = DemoBooking::with(['slot'])
                    ->whereDate('booking_date', $today)
                    ->where('status', 'scheduled')
                    ->whereNull('reminder_sent_at')
                    ->whereNotNull('client_phone')
                    ->where('client_phone', '!=', '')
                    ->get();

                foreach ($bookings as $booking) {
                    if (!$booking->slot || !$booking->slot->start_time) {
                        continue;
                    }

                    $slotStart = Carbon::parse($booking->booking_date->format('Y-m-d') . ' ' . $booking->slot->start_time, 'Asia/Kolkata');
                    $minutesUntil = $now->diffInMinutes($slotStart, false);

                    if ($minutesUntil > 0 && $minutesUntil <= 30) {
                        $templateName = DemoAgenda::where('title', $booking->title)->value('whatsapp_template_name');
                        if (empty($templateName)) {
                            continue;
                        }

                        $sent = app(WhatsAppService::class)->sendDemoBookingConfirmation($booking, $templateName);
                        if ($sent) {
                            $booking->update(['reminder_sent_at' => now()]);
                            $this->info("Reminder sent for booking #{$booking->id} (Tenant {$tenant->id})");
                        }
                    }
                }
            } catch (\Throwable $e) {
                $this->warn("Tenant {$tenant->id} skipped: {$e->getMessage()}");
            } finally {
                DB::setDefaultConnection('mysql');
            }
        }

        return self::SUCCESS;
    }
}
