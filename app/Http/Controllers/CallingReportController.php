<?php

namespace App\Http\Controllers;

use App\Models\CallingCampaign;
use App\Models\User;
use App\Services\CallingAttemptReportService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CallingReportController extends Controller
{
    public function __construct(protected CallingAttemptReportService $reportService)
    {
    }

    /**
     * Resolve current tenant user from Auth or session and verify Role Master permission.
     */
    private function authorizeReportAccess(): User
    {
        $userId = Auth::id() ?? (session()->has('user_id') ? (int) session('user_id') : null);
        $user = $userId ? User::with('role')->find($userId) : null;

        if (!$user) {
            abort(403, 'Unauthorized');
        }

        $isAdmin = ($user->role && $user->role->role_name === 'admin') || (int) $user->role_id === 1;
        if (!$isAdmin && !$user->hasPermission('calling.report')) {
            abort(403, 'You do not have permission to view the Tele Calling Report.');
        }

        return $user;
    }

    /**
     * Display the Tele Calling report page based on calling_call_attempts.
     */
    public function index()
    {
        $this->authorizeReportAccess();

        $users = User::select('id', 'name')->orderBy('name')->get();
        $campaigns = Schema::hasTable('calling_campaigns')
            ? CallingCampaign::select('id', 'name')->orderBy('name')->get()
            : collect();
        $today = Carbon::today()->toDateString();

        return view('calling.report', compact('users', 'campaigns', 'today'));
    }

    /**
     * Fetch report summary, agent-wise matrix, daily trend, and paginated call attempts.
     */
    public function fetchData(Request $request): JsonResponse
    {
        $this->authorizeReportAccess();

        $request->validate([
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date',
            'user_id' => 'nullable|integer',
            'calling_campaign_id' => 'nullable|integer',
            'connection' => 'nullable|in:all,connected,not_connected',
            'status' => 'nullable|string|max:30',
            'search' => 'nullable|string|max:100',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        $report = $this->reportService->buildReport(
            $request->only(['date_from', 'date_to', 'user_id', 'calling_campaign_id', 'connection', 'status', 'search']),
            includeAttempts: true,
            perPage: (int) $request->input('per_page', 25)
        );

        return response()->json([
            'success' => true,
            'data' => $report,
        ]);
    }

    /**
     * Stream a CSV export of matching call attempts.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $this->authorizeReportAccess();

        $dateFrom = $this->reportService->parseDate($request->input('date_from')) ?? Carbon::today();
        $dateTo = $this->reportService->parseDate($request->input('date_to')) ?? $dateFrom->copy();

        if ($dateTo->lt($dateFrom)) {
            [$dateFrom, $dateTo] = [$dateTo, $dateFrom];
        }

        $filters = [
            'date_from' => $dateFrom->toDateString(),
            'date_to' => $dateTo->toDateString(),
            'user_id' => $request->input('user_id'),
            'calling_campaign_id' => $request->input('calling_campaign_id'),
            'connection' => $request->input('connection', 'all'),
            'status' => $request->input('status'),
            'search' => trim((string) $request->input('search', '')),
        ];

        $filename = 'telecalling_report_' . $dateFrom->toDateString() . '_to_' . $dateTo->toDateString() . '.csv';
        $connectedExpr = CallingAttemptReportService::connectedSqlExpression('cca');

        return response()->streamDownload(function () use ($filters, $dateFrom, $dateTo, $connectedExpr) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'Attempt ID',
                'Date / Time',
                'Agent',
                'Contact Name',
                'Company',
                'Phone Number',
                'Campaign',
                'Connection',
                'Lifecycle Status',
                'Verification',
                'Tracking Source',
                'Duration (sec)',
                'Duration',
                'Dialing At',
                'Answered At',
                'Disconnected At',
                'Disconnect Cause',
            ]);

            if (Schema::hasTable('calling_call_attempts')) {
                $query = $this->reportService
                    ->buildDbQuery($filters, $dateFrom->copy()->startOfDay(), $dateTo->copy()->endOfDay())
                    ->leftJoin('callings as c', 'cca.calling_id', '=', 'c.id')
                    ->leftJoin('calling_campaigns as cc', 'cca.calling_campaign_id', '=', 'cc.id')
                    ->leftJoin('users as u', 'cca.user_id', '=', 'u.id')
                    ->selectRaw("
                        cca.id,
                        COALESCE(cca.initiated_at, cca.created_at) as call_time,
                        COALESCE(u.name, 'Unknown') as user_name,
                        COALESCE(NULLIF(c.name, ''), NULLIF(c.company_name, ''), 'Unknown') as contact_name,
                        c.company_name,
                        cca.phone_number,
                        cc.name as campaign_name,
                        CASE WHEN {$connectedExpr} THEN 'Connected' ELSE 'Not Connected' END as connection_label,
                        cca.status,
                        cca.verification_status,
                        cca.tracking_source,
                        cca.duration_seconds,
                        cca.dialing_at,
                        cca.answered_at,
                        cca.disconnected_at,
                        cca.disconnect_cause
                    ")
                    ->orderByRaw('COALESCE(cca.initiated_at, cca.created_at) DESC');

                $sanitize = static function ($value): string {
                    $str = (string) ($value ?? '');
                    if ($str !== '' && in_array($str[0], ['=', '+', '-', '@'], true)) {
                        return "'" . $str;
                    }
                    return $str;
                };

                foreach ($query->cursor() as $row) {
                    fputcsv($out, [
                        $row->id,
                        $row->call_time,
                        $sanitize($row->user_name),
                        $sanitize($row->contact_name),
                        $sanitize($row->company_name),
                        $sanitize($row->phone_number),
                        $sanitize($row->campaign_name),
                        $row->connection_label,
                        $row->status,
                        $row->verification_status,
                        $row->tracking_source,
                        (int) $row->duration_seconds,
                        CallingAttemptReportService::formatDuration((int) $row->duration_seconds),
                        $row->dialing_at,
                        $row->answered_at,
                        $row->disconnected_at,
                        $sanitize($row->disconnect_cause),
                    ]);
                }
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
