<?php

namespace App\Console\Commands;

use App\Mail\SalesFunnelReportMail;
use App\Models\Tenant;
use App\Services\EmailRecipientService;
use App\Services\TenantDatabaseService;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SendSalesFunnelReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sales:send-funnel-report {--alert=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send daily 8:00 PM visual sales funnel report (all company leads) to mapped recipients across tenants.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Starting Daily Sales Funnel Report generation...');

        $tenants = Tenant::on('mysql')->where('is_sales_enabled', 1)->get();

        if ($tenants->isEmpty()) {
            $this->info('No tenants found with sales enabled.');
            return 0;
        }

        $this->info("Found {$tenants->count()} tenants. Processing...");

        foreach ($tenants as $tenant) {
            $this->processTenant($tenant);
        }

        $this->info('Daily Sales Funnel Report generation completed for all tenants.');
        return 0;
    }

    private function processTenant(Tenant $tenant): void
    {
        $this->line("Processing Tenant: {$tenant->tenant_name} (ID: {$tenant->id})");

        try {
            TenantDatabaseService::setDefaultConnection($tenant->id);

            if (!Schema::hasTable('sales_records') || !Schema::hasTable('sales_status')) {
                $this->info("  Skipping {$tenant->tenant_name} (sales_records/sales_status table missing).");
                return;
            }

            // Strictly fetch allowed recipients from database mapping via EmailRecipientService
            $recipientEmails = EmailRecipientService::getRecipients('SALES_FUNNEL_REPORT');

            if (empty($recipientEmails)) {
                $this->info("  No active recipients mapped for SALES_FUNNEL_REPORT in {$tenant->tenant_name}. Skipping.");
                return;
            }

            $funnelData = $this->buildFunnelData();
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
            $this->error("Failed to process tenant {$tenant->tenant_name}: " . $e->getMessage());
        } finally {
            DB::setDefaultConnection('mysql');
        }
    }

    /**
     * Fetch all company lead counts from sales_status + sales_records
     * and organize them into the ordered funnel stages and outcomes.
     */
    private function buildFunnelData(): array
    {
        $rows = DB::table('sales_status')
            ->leftJoin('sales_records', 'sales_status.id', '=', 'sales_records.status_id')
            ->select(
                'sales_status.id',
                'sales_status.status_name',
                DB::raw('COUNT(sales_records.id) as count')
            )
            ->groupBy('sales_status.id', 'sales_status.status_name')
            ->orderBy('sales_status.status_name')
            ->get();

        $stageDefinitions = [
            [
                'step' => 1,
                'label' => 'Reply Resources Shared',
                'width' => 100,
                'bg' => '#1e40af',
                'aliases' => ['reply resources shared', 'reply resource shared'],
            ],
            [
                'step' => 2,
                'label' => 'Interested / Qualified',
                'width' => 92,
                'bg' => '#2563eb',
                'aliases' => ['interested', 'qualified', 'interested qualified'],
            ],
            [
                'step' => 3,
                'label' => 'Meeting Scheduled',
                'width' => 84,
                'bg' => '#0284c7',
                'aliases' => ['meeting scheduled', 'meeting scheduled with technical team'],
            ],
            [
                'step' => 4,
                'label' => 'No Show / Reschedule',
                'width' => 76,
                'bg' => '#0891b2',
                'aliases' => ['reschedule meeting', 'no show reschedule', 'no show', 'reschedule'],
            ],
            [
                'step' => 5,
                'label' => 'Meeting Done',
                'width' => 68,
                'bg' => '#0d9488',
                'aliases' => ['meeting done'],
            ],
            [
                'step' => 6,
                'label' => 'Proposal / Quote Shared',
                'width' => 60,
                'bg' => '#059669',
                'aliases' => [
                    'proposal quotation shared',
                    'proposal quote shared',
                    'proposal shared',
                    'quotation shared',
                ],
            ],
            [
                'step' => 7,
                'label' => 'Closing Meeting / Follow Up',
                'width' => 52,
                'bg' => '#16a34a',
                'aliases' => ['closing meeting follow up', 'closing follow up', 'closing meeting'],
            ],
        ];

        $wonAliases = ['close won', 'closed won', 'deal won', 'won'];
        $lostPriority = ['close lost', 'closed lost', 'not interested', 'cold', 'engage later', 'lost', 'no reply'];

        $statusMap = [];
        foreach ($rows as $row) {
            $statusMap[$row->id] = [
                'id' => (int) $row->id,
                'name' => trim((string) $row->status_name),
                'norm' => $this->normalizeStatusName((string) $row->status_name),
                'count' => (int) $row->count,
                'assigned' => false,
            ];
        }

        // 1. Primary funnel stages
        $stages = [];
        $activePipelineTotal = 0;

        foreach ($stageDefinitions as $def) {
            $stageCount = 0;
            $subItems = [];

            foreach ($statusMap as &$item) {
                if (!$item['assigned'] && in_array($item['norm'], $def['aliases'], true)) {
                    $stageCount += $item['count'];
                    $subItems[] = [
                        'name' => $item['name'],
                        'count' => $item['count'],
                    ];
                    $item['assigned'] = true;
                }
            }
            unset($item);

            $activePipelineTotal += $stageCount;

            $stages[] = [
                'step' => $def['step'],
                'label' => $def['label'],
                'width' => $def['width'],
                'bg' => $def['bg'],
                'count' => $stageCount,
                'sub_items' => count($subItems) > 1 ? $subItems : [],
            ];
        }

        // 2. Deal Won
        $wonCount = 0;
        $wonItems = [];
        foreach ($statusMap as &$item) {
            if (!$item['assigned'] && in_array($item['norm'], $wonAliases, true)) {
                $wonCount += $item['count'];
                $wonItems[] = [
                    'name' => $item['name'],
                    'count' => $item['count'],
                ];
                $item['assigned'] = true;
            }
        }
        unset($item);

        // 3. Lost / No Reply / Nurture
        $lostCount = 0;
        $lostItems = [];
        foreach ($lostPriority as $alias) {
            foreach ($statusMap as &$item) {
                if (!$item['assigned'] && $item['norm'] === $alias) {
                    $lostCount += $item['count'];
                    $lostItems[] = [
                        'name' => $item['name'],
                        'count' => $item['count'],
                    ];
                    $item['assigned'] = true;
                }
            }
            unset($item);
        }

        // 4. Any remaining custom tenant statuses included cleanly inside the funnel
        $extraStatuses = array_values(array_filter($statusMap, fn ($item) => !$item['assigned']));
        if (!empty($extraStatuses)) {
            $stepNumber = count($stages) + 1;
            foreach ($extraStatuses as $extra) {
                $activePipelineTotal += $extra['count'];
                $stages[] = [
                    'step' => $stepNumber++,
                    'label' => $extra['name'],
                    'width' => 48,
                    'bg' => '#475569',
                    'count' => $extra['count'],
                    'sub_items' => [],
                ];
            }
        }

        $totalLeads = $activePipelineTotal + $wonCount + $lostCount;

        return [
            'stages' => $stages,
            'won' => [
                'label' => 'Won',
                'count' => $wonCount,
                'items' => $wonItems,
            ],
            'lost' => [
                'label' => 'Lost / No Reply',
                'count' => $lostCount,
                'items' => $lostItems,
            ],
            'totals' => [
                'total_leads' => $totalLeads,
                'active_pipeline' => $activePipelineTotal,
                'won' => $wonCount,
                'lost' => $lostCount,
                'deal_outcomes' => $wonCount + $lostCount,
            ],
        ];
    }

    private function normalizeStatusName(string $name): string
    {
        $normalized = strtolower(trim($name));
        $normalized = preg_replace('/[^a-z0-9]+/i', ' ', $normalized);
        return trim((string) $normalized);
    }
}
