<?php

namespace App\Services;

use App\Models\CallingCallAttempt;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CallingAttemptReportService
{
    /**
     * SQL expression that evaluates to 1 when a call attempt counts as Connected.
     */
    public static function connectedSqlExpression(string $tableAlias = 'calling_call_attempts'): string
    {
        $t = $tableAlias;
        return "(
            {$t}.status = 'active'
            OR (
                {$t}.status NOT IN ('unanswered', 'failed', 'unknown')
                AND ({$t}.answered_at IS NOT NULL OR {$t}.duration_seconds > 0)
            )
        )";
    }

    /**
     * PHP equivalent of connectedSqlExpression() for single model evaluation.
     */
    public static function isConnected(CallingCallAttempt $attempt): bool
    {
        if ($attempt->status === 'active') {
            return true;
        }

        if (in_array($attempt->status, ['unanswered', 'failed', 'unknown'], true)) {
            return false;
        }

        return $attempt->answered_at !== null || (int) $attempt->duration_seconds > 0;
    }

    /**
     * Format seconds into a human-readable duration string (HH:MM:SS or Mm Ss).
     */
    public static function formatDuration(int $seconds): string
    {
        $seconds = max(0, $seconds);
        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $secs = $seconds % 60;

        if ($hours > 0) {
            return sprintf('%dh %02dm %02ds', $hours, $minutes, $secs);
        }

        if ($minutes > 0) {
            return sprintf('%dm %02ds', $minutes, $secs);
        }

        return sprintf('%ds', $secs);
    }

    /**
     * Build the full report payload: summary KPIs, per-agent matrix, daily trend, and paginated attempts.
     */
    public function buildReport(array $filters, bool $includeAttempts = true, int $perPage = 25): array
    {
        $dateFrom = $this->parseDate($filters['date_from'] ?? null) ?? Carbon::today();
        $dateTo = $this->parseDate($filters['date_to'] ?? null) ?? $dateFrom->copy();

        if ($dateTo->lt($dateFrom)) {
            [$dateFrom, $dateTo] = [$dateTo, $dateFrom];
        }

        $normalized = [
            'date_from' => $dateFrom->toDateString(),
            'date_to' => $dateTo->toDateString(),
            'user_id' => !empty($filters['user_id']) ? (int) $filters['user_id'] : null,
            'calling_campaign_id' => !empty($filters['calling_campaign_id']) ? (int) $filters['calling_campaign_id'] : null,
            'connection' => $filters['connection'] ?? 'all',
            'status' => $filters['status'] ?? null,
            'search' => isset($filters['search']) ? trim((string) $filters['search']) : null,
        ];

        if (!Schema::hasTable('calling_call_attempts')) {
            return [
                'filters' => $normalized,
                'summary' => $this->emptySummary(),
                'user_summary' => [],
                'daily_trend' => [],
                'attempts' => null,
            ];
        }

        $startAt = $dateFrom->copy()->startOfDay();
        $endAt = $dateTo->copy()->endOfDay();
        $connectedExpr = self::connectedSqlExpression('cca');

        // Base filtered query (respects date, user, campaign, connection, status, search)
        $summaryRow = $this->buildDbQuery($normalized, $startAt, $endAt)
            ->selectRaw("
                COUNT(*) as total_calls,
                SUM(CASE WHEN {$connectedExpr} THEN 1 ELSE 0 END) as connected_calls,
                SUM(CASE WHEN NOT {$connectedExpr} THEN 1 ELSE 0 END) as not_connected_calls,
                SUM(CASE WHEN cca.status IN ('initiated', 'dialing', 'active') THEN 1 ELSE 0 END) as in_progress_calls,
                SUM(CASE WHEN cca.verification_status = 'verified' THEN 1 ELSE 0 END) as verified_calls,
                COALESCE(SUM(cca.duration_seconds), 0) as total_duration_seconds,
                COALESCE(SUM(CASE WHEN {$connectedExpr} THEN cca.duration_seconds ELSE 0 END), 0) as connected_duration_seconds,
                COUNT(DISTINCT cca.calling_id) as unique_contacts,
                SUM(CASE WHEN cca.status = 'initiated' THEN 1 ELSE 0 END) as status_initiated,
                SUM(CASE WHEN cca.status = 'dialing' THEN 1 ELSE 0 END) as status_dialing,
                SUM(CASE WHEN cca.status = 'active' THEN 1 ELSE 0 END) as status_active,
                SUM(CASE WHEN cca.status = 'disconnected' THEN 1 ELSE 0 END) as status_disconnected,
                SUM(CASE WHEN cca.status = 'unanswered' THEN 1 ELSE 0 END) as status_unanswered,
                SUM(CASE WHEN cca.status = 'failed' THEN 1 ELSE 0 END) as status_failed,
                SUM(CASE WHEN cca.status = 'unknown' THEN 1 ELSE 0 END) as status_unknown
            ")
            ->first();

        $totalCalls = (int) ($summaryRow->total_calls ?? 0);
        $connectedCalls = (int) ($summaryRow->connected_calls ?? 0);
        $notConnectedCalls = (int) ($summaryRow->not_connected_calls ?? 0);
        $totalDuration = (int) ($summaryRow->total_duration_seconds ?? 0);
        $connectedDuration = (int) ($summaryRow->connected_duration_seconds ?? 0);
        $avgDuration = $connectedCalls > 0 ? (int) round($connectedDuration / $connectedCalls) : 0;

        $summary = [
            'total_calls' => $totalCalls,
            'connected_calls' => $connectedCalls,
            'not_connected_calls' => $notConnectedCalls,
            'in_progress_calls' => (int) ($summaryRow->in_progress_calls ?? 0),
            'verified_calls' => (int) ($summaryRow->verified_calls ?? 0),
            'unique_contacts' => (int) ($summaryRow->unique_contacts ?? 0),
            'connect_rate' => $totalCalls > 0 ? round(($connectedCalls / $totalCalls) * 100, 1) : 0.0,
            'total_duration_seconds' => $totalDuration,
            'total_duration_formatted' => self::formatDuration($totalDuration),
            'avg_duration_seconds' => $avgDuration,
            'avg_duration_formatted' => self::formatDuration($avgDuration),
            'status_breakdown' => [
                'initiated' => (int) ($summaryRow->status_initiated ?? 0),
                'dialing' => (int) ($summaryRow->status_dialing ?? 0),
                'active' => (int) ($summaryRow->status_active ?? 0),
                'disconnected' => (int) ($summaryRow->status_disconnected ?? 0),
                'unanswered' => (int) ($summaryRow->status_unanswered ?? 0),
                'failed' => (int) ($summaryRow->status_failed ?? 0),
                'unknown' => (int) ($summaryRow->status_unknown ?? 0),
            ],
        ];

        // Agent-wise summary (ordered by total calls desc)
        $userSummary = $this->buildDbQuery($normalized, $startAt, $endAt)
            ->leftJoin('users as u', 'cca.user_id', '=', 'u.id')
            ->selectRaw("
                cca.user_id,
                COALESCE(u.name, 'Unknown') as user_name,
                COUNT(*) as total_calls,
                SUM(CASE WHEN {$connectedExpr} THEN 1 ELSE 0 END) as connected_calls,
                SUM(CASE WHEN NOT {$connectedExpr} THEN 1 ELSE 0 END) as not_connected_calls,
                SUM(CASE WHEN cca.verification_status = 'verified' THEN 1 ELSE 0 END) as verified_calls,
                COALESCE(SUM(cca.duration_seconds), 0) as total_duration_seconds,
                COALESCE(SUM(CASE WHEN {$connectedExpr} THEN cca.duration_seconds ELSE 0 END), 0) as connected_duration_seconds,
                COUNT(DISTINCT cca.calling_id) as unique_contacts
            ")
            ->groupBy('cca.user_id', 'u.name')
            ->orderByDesc('total_calls')
            ->get()
            ->map(function ($row) {
                $total = (int) $row->total_calls;
                $connected = (int) $row->connected_calls;
                $notConnected = (int) $row->not_connected_calls;
                $duration = (int) $row->total_duration_seconds;
                $connectedDur = (int) $row->connected_duration_seconds;
                $avg = $connected > 0 ? (int) round($connectedDur / $connected) : 0;

                return [
                    'user_id' => (int) $row->user_id,
                    'user_name' => $row->user_name,
                    'total_calls' => $total,
                    'connected_calls' => $connected,
                    'not_connected_calls' => $notConnected,
                    'verified_calls' => (int) $row->verified_calls,
                    'unique_contacts' => (int) $row->unique_contacts,
                    'connect_rate' => $total > 0 ? round(($connected / $total) * 100, 1) : 0.0,
                    'total_duration_seconds' => $duration,
                    'total_duration_formatted' => self::formatDuration($duration),
                    'avg_duration_seconds' => $avg,
                    'avg_duration_formatted' => self::formatDuration($avg),
                ];
            })
            ->values()
            ->all();

        // Daily breakdown (useful for date ranges)
        $dailyTrend = $this->buildDbQuery($normalized, $startAt, $endAt)
            ->selectRaw("
                DATE(COALESCE(cca.initiated_at, cca.created_at)) as call_date,
                COUNT(*) as total_calls,
                SUM(CASE WHEN {$connectedExpr} THEN 1 ELSE 0 END) as connected_calls,
                SUM(CASE WHEN NOT {$connectedExpr} THEN 1 ELSE 0 END) as not_connected_calls,
                COALESCE(SUM(cca.duration_seconds), 0) as total_duration_seconds
            ")
            ->groupByRaw('DATE(COALESCE(cca.initiated_at, cca.created_at))')
            ->orderBy('call_date')
            ->get()
            ->map(fn ($r) => [
                'date' => $r->call_date,
                'total_calls' => (int) $r->total_calls,
                'connected_calls' => (int) $r->connected_calls,
                'not_connected_calls' => (int) $r->not_connected_calls,
                'total_duration_seconds' => (int) $r->total_duration_seconds,
                'total_duration_formatted' => self::formatDuration((int) $r->total_duration_seconds),
            ])
            ->values()
            ->all();

        $attempts = null;
        if ($includeAttempts) {
            $perPage = max(1, min(100, $perPage));
            $paginator = $this->buildEloquentQuery($normalized, $startAt, $endAt)
                ->with([
                    'calling:id,name,company_name,phone',
                    'campaign:id,name',
                    'user:id,name',
                ])
                ->orderByRaw('COALESCE(initiated_at, created_at) DESC')
                ->paginate($perPage);

            $paginator->getCollection()->transform(fn (CallingCallAttempt $attempt) => $this->transformAttempt($attempt));
            $attempts = $paginator;
        }

        return [
            'filters' => $normalized,
            'summary' => $summary,
            'user_summary' => $userSummary,
            'daily_trend' => $dailyTrend,
            'attempts' => $attempts,
        ];
    }

    /**
     * Build a DB query builder with alias `cca` and all filters applied (used for aggregations and CSV export).
     */
    public function buildDbQuery(array $filters, Carbon $startAt, Carbon $endAt)
    {
        $query = DB::table('calling_call_attempts as cca')
            ->where(function ($q) use ($startAt, $endAt) {
                $q->whereBetween('cca.initiated_at', [$startAt, $endAt])
                  ->orWhere(function ($sq) use ($startAt, $endAt) {
                      $sq->whereNull('cca.initiated_at')
                         ->whereBetween('cca.created_at', [$startAt, $endAt]);
                  });
            });

        if (!empty($filters['user_id'])) {
            $query->where('cca.user_id', (int) $filters['user_id']);
        }

        if (!empty($filters['calling_campaign_id'])) {
            $query->where('cca.calling_campaign_id', (int) $filters['calling_campaign_id']);
        }

        $connectedExpr = self::connectedSqlExpression('cca');
        if (($filters['connection'] ?? 'all') === 'connected') {
            $query->whereRaw($connectedExpr);
        } elseif (($filters['connection'] ?? 'all') === 'not_connected') {
            $query->whereRaw("NOT {$connectedExpr}");
        }

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('cca.status', $filters['status']);
        }

        if (!empty($filters['search'])) {
            $like = '%' . $filters['search'] . '%';
            $query->where(function ($q) use ($like) {
                $q->where('cca.phone_number', 'like', $like)
                  ->orWhereExists(function ($sub) use ($like) {
                      $sub->select(DB::raw(1))
                          ->from('callings')
                          ->whereColumn('callings.id', 'cca.calling_id')
                          ->where(function ($cq) use ($like) {
                              $cq->where('callings.name', 'like', $like)
                                 ->orWhere('callings.company_name', 'like', $like)
                                 ->orWhere('callings.phone', 'like', $like);
                          });
                  });
            });
        }

        return $query;
    }

    /**
     * Build an Eloquent query with the same filters as buildDbQuery().
     */
    protected function buildEloquentQuery(array $filters, Carbon $startAt, Carbon $endAt): Builder
    {
        $query = CallingCallAttempt::query()
            ->where(function ($q) use ($startAt, $endAt) {
                $q->whereBetween('initiated_at', [$startAt, $endAt])
                  ->orWhere(function ($sq) use ($startAt, $endAt) {
                      $sq->whereNull('initiated_at')
                         ->whereBetween('created_at', [$startAt, $endAt]);
                  });
            });

        if (!empty($filters['user_id'])) {
            $query->where('user_id', (int) $filters['user_id']);
        }

        if (!empty($filters['calling_campaign_id'])) {
            $query->where('calling_campaign_id', (int) $filters['calling_campaign_id']);
        }

        $connectedExpr = self::connectedSqlExpression('calling_call_attempts');
        if (($filters['connection'] ?? 'all') === 'connected') {
            $query->whereRaw($connectedExpr);
        } elseif (($filters['connection'] ?? 'all') === 'not_connected') {
            $query->whereRaw("NOT {$connectedExpr}");
        }

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['search'])) {
            $like = '%' . $filters['search'] . '%';
            $query->where(function ($q) use ($like) {
                $q->where('phone_number', 'like', $like)
                  ->orWhereHas('calling', function ($cq) use ($like) {
                      $cq->where('name', 'like', $like)
                         ->orWhere('company_name', 'like', $like)
                         ->orWhere('phone', 'like', $like);
                  });
            });
        }

        return $query;
    }

    /**
     * Transform a CallingCallAttempt model into a clean API/UI payload.
     */
    public function transformAttempt(CallingCallAttempt $attempt): array
    {
        $isConnected = self::isConnected($attempt);

        return [
            'id' => $attempt->id,
            'attempt_uuid' => $attempt->attempt_uuid,
            'calling_id' => $attempt->calling_id,
            'contact_name' => $attempt->calling?->name ?: ($attempt->calling?->company_name ?: 'Unknown'),
            'company_name' => $attempt->calling?->company_name,
            'phone_number' => $attempt->phone_number ?: ($attempt->calling?->phone ?? '-'),
            'campaign_id' => $attempt->calling_campaign_id,
            'campaign_name' => $attempt->campaign?->name ?? '-',
            'user_id' => $attempt->user_id,
            'user_name' => $attempt->user?->name ?? 'Unknown',
            'status' => $attempt->status,
            'is_connected' => $isConnected,
            'connection_label' => $isConnected ? 'Connected' : 'Not Connected',
            'tracking_source' => $attempt->tracking_source,
            'verification_status' => $attempt->verification_status,
            'disconnect_cause' => $attempt->disconnect_cause,
            'duration_seconds' => (int) $attempt->duration_seconds,
            'duration_formatted' => self::formatDuration((int) $attempt->duration_seconds),
            'initiated_at' => ($attempt->initiated_at ?? $attempt->created_at)?->format('d M Y, h:i:s A'),
            'dialing_at' => $attempt->dialing_at?->format('h:i:s A'),
            'answered_at' => $attempt->answered_at?->format('h:i:s A'),
            'disconnected_at' => $attempt->disconnected_at?->format('h:i:s A'),
        ];
    }

    public function parseDate(?string $value): ?Carbon
    {
        if (empty($value)) {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }

    private function emptySummary(): array
    {
        return [
            'total_calls' => 0,
            'connected_calls' => 0,
            'not_connected_calls' => 0,
            'in_progress_calls' => 0,
            'verified_calls' => 0,
            'unique_contacts' => 0,
            'connect_rate' => 0.0,
            'total_duration_seconds' => 0,
            'total_duration_formatted' => '0s',
            'avg_duration_seconds' => 0,
            'avg_duration_formatted' => '0s',
            'status_breakdown' => [
                'initiated' => 0,
                'dialing' => 0,
                'active' => 0,
                'disconnected' => 0,
                'unanswered' => 0,
                'failed' => 0,
                'unknown' => 0,
            ],
        ];
    }
}
