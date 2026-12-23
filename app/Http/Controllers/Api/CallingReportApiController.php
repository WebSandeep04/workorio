<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CallingAttemptReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CallingReportApiController extends Controller
{
    public function __construct(protected CallingAttemptReportService $reportService)
    {
    }

    /**
     * Verify admin or Role Master permission (`calling.report`).
     */
    private function authorizeReportAccess(Request $request): ?JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $isAdmin = ($user->role && $user->role->role_name === 'admin') || (int) $user->role_id === 1;
        if (!$isAdmin && !$user->hasPermission('calling.report')) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden: You do not have permission to view the Tele Calling Report.',
            ], 403);
        }

        return null;
    }

    /**
     * Full telecalling report based on calling_call_attempts (summary + agent matrix + daily trend + paginated logs).
     */
    public function index(Request $request): JsonResponse
    {
        if ($denied = $this->authorizeReportAccess($request)) {
            return $denied;
        }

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

        $filters = $request->only(['date_from', 'date_to', 'user_id', 'calling_campaign_id', 'connection', 'status', 'search']);

        $report = $this->reportService->buildReport(
            $filters,
            includeAttempts: true,
            perPage: (int) $request->input('per_page', 25)
        );

        return response()->json([
            'success' => true,
            'data' => $report,
        ]);
    }

    /**
     * Lightweight summary (total, connected, not connected, duration) defaulting to today.
     */
    public function summary(Request $request): JsonResponse
    {
        if ($denied = $this->authorizeReportAccess($request)) {
            return $denied;
        }

        $request->validate([
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date',
            'user_id' => 'nullable|integer',
            'calling_campaign_id' => 'nullable|integer',
        ]);

        $filters = $request->only(['date_from', 'date_to', 'user_id', 'calling_campaign_id']);

        $report = $this->reportService->buildReport($filters, includeAttempts: false);

        return response()->json([
            'success' => true,
            'data' => [
                'filters' => $report['filters'],
                'summary' => $report['summary'],
                'user_summary' => $report['user_summary'],
                'daily_trend' => $report['daily_trend'],
            ],
        ]);
    }
}
