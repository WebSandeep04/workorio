<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class SalesFunnelReportService
{
    /**
     * Build all-company sales funnel counts from sales_status + sales_records
     * (same underlying data source as AllDataController::getStatusCounts).
     *
     * @return array{
     *     stages: array<int, array<string, mixed>>,
     *     won: array<string, mixed>,
     *     lost: array<string, mixed>,
     *     totals: array<string, int>
     * }
     */
    public function buildFunnel(): array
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

        // Ordered 7-stage funnel hierarchy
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
        $lostAliases = ['close lost', 'closed lost', 'not interested', 'cold', 'engage later', 'lost', 'no reply'];

        // Build lookup map of normalized status_name -> row
        $statusMap = [];
        foreach ($rows as $row) {
            $norm = $this->normalizeName((string) $row->status_name);
            $statusMap[$row->id] = [
                'id' => (int) $row->id,
                'name' => trim((string) $row->status_name),
                'norm' => $norm,
                'count' => (int) $row->count,
                'assigned' => false,
            ];
        }

        // 1. Populate the 7 primary funnel stages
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

        // 2. Populate Won outcome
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

        // 3. Populate Lost / No Reply / Nurture outcome (in a clean display order)
        $lostPriority = ['close lost', 'closed lost', 'not interested', 'cold', 'engage later', 'lost', 'no reply'];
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

        // 4. Include any remaining custom tenant statuses cleanly inside the funnel so no status is missed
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

    private function normalizeName(string $name): string
    {
        $normalized = strtolower(trim($name));
        $normalized = preg_replace('/[^a-z0-9]+/i', ' ', $normalized);
        return trim((string) $normalized);
    }
}
