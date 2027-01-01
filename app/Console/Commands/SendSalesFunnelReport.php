<?php

namespace App\Console\Commands;

use App\Mail\SalesFunnelReportMail;
use App\Models\Tenant;
use App\Services\EmailRecipientService;
use App\Services\SalesFunnelReportService;
use App\Services\TenantDatabaseService;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SendSalesFunnelReport extends Command
{
    protected $signature = 'sales:send-funnel-report {--alert=} {--tenant=}';
    protected $description = 'Send daily 8:00 PM visual sales funnel report (all company leads) to mapped recipients across tenants.';

    public function __construct(protected SalesFunnelReportService $funnelService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->info('Starting Daily Sales Funnel Report generation...');

        $query = Tenant::on('mysql')->where('is_sales_enabled', 1);

        if ($this->option('tenant')) {
            $query->where('id', (int) $this->option('tenant'));
        }

        $tenants = $query->get();

        if ($tenants->isEmpty()) {
            $this->info('No tenants found with sales enabled.');
            return 0;
        }

        foreach ($tenants as $tenant) {
            $this->processTenant($tenant);
        }

        $this->info('Daily Sales Funnel Report generation completed.');
        return 0;
    }

    private function processTenant(Tenant $tenant): void
    {
        $this->line("Processing Tenant: {$tenant->tenant_name} (ID: {$tenant->id})");

        try {
            TenantDatabaseService::setDefaultConnection($tenant->id);

            if (!Schema::hasTable('sales_records') || !Schema::hasTable('sales_status') || !Schema::hasTable('system_email_alerts')) {
                $this->info("  Skipping {$tenant->tenant_name} (required sales/alert tables missing).");
                return;
            }

            // Strictly fetch allowed recipients from the Email Alerts Matrix
            $recipientEmails = EmailRecipientService::getRecipients('SALES_FUNNEL_REPORT');

            if (empty($recipientEmails)) {
                $this->info("  No active recipients mapped for SALES_FUNNEL_REPORT in {$tenant->tenant_name}. Skipping.");
                return;
            }

            $funnelData = $this->funnelService->buildFunnel();
            $dateDisplay = Carbon::today('Asia/Kolkata')->format('d M, Y');

            $sent = EmailRecipientService::sendAndLog(
                'SALES_FUNNEL_REPORT',
                $recipientEmails,
                new SalesFunnelReportMail(
                    $funnelData,
                    $dateDisplay,
                    $tenant->tenant_name,
                    $this->option('alert')
                ),
                [
                    'total_leads' => $funnelData['totals']['total_leads'] ?? 0,
                    'active_pipeline' => $funnelData['totals']['active_pipeline'] ?? 0,
                    'won' => $funnelData['totals']['won'] ?? 0,
                    'lost' => $funnelData['totals']['lost'] ?? 0,
                ]
            );

            if ($sent) {
                $this->info('  Sales funnel report sent to: ' . implode(', ', $recipientEmails));
            } else {
                $this->error('  Failed to send sales funnel report (logged in system_email_logs).');
            }
        } catch (Exception $e) {
            $this->error("Failed processing tenant {$tenant->tenant_name}: " . $e->getMessage());
        } finally {
            DB::setDefaultConnection('mysql');
        }
    }
}
