<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use App\Models\SalesRecord;
use App\Models\SalesStatus;
use App\Models\SalesLeadSource;
use App\Models\SalesProduct;
use App\Models\SalesBusinessType;
use App\Models\State;
use App\Models\City;
use App\Models\Remark;
use App\Models\User;
use App\Models\Tenant;
use App\Models\Quotation;

class LmsHubController extends Controller
{
    private function resolveCurrentUser(): ?User
    {
        if (Auth::check()) {
            return Auth::user();
        }
        if (session()->has('user_id')) {
            return User::find(session('user_id'));
        }
        return null;
    }

    private function userHasPermission(?User $user, string $perm): bool
    {
        if (!$user) {
            return false;
        }
        if ((int)($user->role_id ?? 0) === 1 || (int)($user->role_id ?? 0) === 3) {
            return true;
        }
        if (method_exists($user, 'hasPermission')) {
            return (bool)$user->hasPermission($perm);
        }
        return true;
    }

    public function index(Request $request)
    {
        $user = $this->resolveCurrentUser();
        $userId = $user ? $user->id : 0;
        $roleId = $user ? (int)($user->role_id ?? 0) : 0;
        $isAdmin = in_array($roleId, [1, 3], true);

        $hasSubordinates = false;
        if ($user && method_exists($user, 'subordinates')) {
            $hasSubordinates = $user->subordinates()->exists();
        }
        $isManager = $isAdmin || $hasSubordinates;

        $caps = [
            'all' => $isAdmin || $this->userHasPermission($user, 'sales.alldata'),
            'my' => $isAdmin || $this->userHasPermission($user, 'sales.myleads') || $this->userHasPermission($user, 'sales.followup'),
            'leadgen' => $isAdmin || $this->userHasPermission($user, 'leadgen.my'),
            'team' => ($isAdmin || $this->userHasPermission($user, 'sales.teamleads')) && ($hasSubordinates || $isAdmin),
            'assigned' => ($isAdmin || $this->userHasPermission($user, 'sales.assignedleads')) && $isManager,
            'external' => $isAdmin || $this->userHasPermission($user, 'sales.indiamart'),
            'external_junk' => $isAdmin || $this->userHasPermission($user, 'sales.indiamart.junk'),
            'quotation' => $isAdmin || $this->userHasPermission($user, 'sales.quotation'),
            'payment' => $isAdmin || $this->userHasPermission($user, 'sales.payment_followup'),
            'leadform' => $isAdmin || $this->userHasPermission($user, 'sales.leadform'),
            'can_reassign' => $isAdmin || $hasSubordinates,
        ];

        $defaultScope = 'my';
        if ($caps['all']) {
            $defaultScope = 'all';
        } elseif ($caps['my']) {
            $defaultScope = 'my';
        } elseif ($caps['team']) {
            $defaultScope = 'team';
        } elseif ($caps['assigned']) {
            $defaultScope = 'assigned';
        }

        $initialTab = $request->get('tab', 'leads');
        $allowedTabs = ['leads', 'external', 'quotations', 'payments'];
        if (!in_array($initialTab, $allowedTabs, true)) {
            $initialTab = 'leads';
        }

        $initialScope = $request->get('scope', $defaultScope);
        if (!in_array($initialScope, ['all', 'my', 'team', 'assigned', 'leadgen'], true) || empty($caps[$initialScope])) {
            $initialScope = $defaultScope;
        }

        $initialKpi = $request->get('kpi', '');

        $tenantId = session('tenant_id') ?? ($user ? $user->tenant_id : 1);
        $tenant = Tenant::on('mysql')->find($tenantId);
        $tenantSlug = $tenant ? ($tenant->tenant_code ?: $tenant->id) : 1;
        $indiamartWebhookUrl = url("/api/indiamart/webhook/{$tenantSlug}");

        return view('lms.hub', compact(
            'caps',
            'initialTab',
            'initialScope',
            'initialKpi',
            'indiamartWebhookUrl',
            'isAdmin',
            'userId'
        ));
    }

    private function applyScope($query, string $scope, ?User $user)
    {
        $userId = $user ? $user->id : 0;
        $roleId = $user ? (int)($user->role_id ?? 0) : 0;
        $isAdmin = in_array($roleId, [1, 3], true);

        if ($scope === 'all' && ($isAdmin || $this->userHasPermission($user, 'sales.alldata'))) {
            return $query;
        }

        if ($scope === 'team') {
            return $query->whereHas('user.managers', function ($q) use ($userId) {
                $q->where('manager_id', $userId);
            });
        }

        if ($scope === 'leadgen') {
            return $query->whereHas('assignmentLogs', function ($aq) use ($userId) {
                $aq->where('assigned_by', $userId);
            });
        }

        if ($scope === 'assigned') {
            return $query->whereHas('assignmentLogs', function ($aq) use ($userId) {
                $aq->where('assigned_by', $userId);
            })->where('user_id', '!=', $userId);
        }

        // Default: 'my'
        return $query->where('user_id', $userId);
    }

    private function applyKpiFilter($query, ?string $kpi)
    {
        if (!$kpi || $kpi === 'all') {
            return $query;
        }

        $today = Carbon::today()->toDateString();
        $closedStatuses = [1, 2, 15, 20];

        if ($kpi === 'today_followups') {
            return $query->whereNotIn('status_id', $closedStatuses)
                ->where(function ($q) use ($today) {
                    $q->whereDate('next_follow_up_date', '<=', $today)
                      ->orWhere(function ($q2) use ($today) {
                          $q2->whereDate('next_follow_up_date', '>', $today)
                             ->whereDate('updatedat', $today);
                      });
                });
        }

        if ($kpi === 'under_process') {
            return $query->whereNotIn('status_id', $closedStatuses)
                ->whereDate('updatedat', $today)
                ->whereDate('next_follow_up_date', $today);
        }

        if ($kpi === 'today_completed') {
            return $query->whereNotIn('status_id', $closedStatuses)
                ->whereDate('updatedat', $today)
                ->whereDate('next_follow_up_date', '>', $today);
        }

        if ($kpi === 'today_pending') {
            return $query->whereNotIn('status_id', $closedStatuses)
                ->where(function ($q) use ($today) {
                    $q->whereDate('next_follow_up_date', '<=', $today)
                      ->orWhereNull('next_follow_up_date');
                });
        }

        if ($kpi === 'today_new') {
            return $query->whereNotIn('status_id', $closedStatuses)
                ->whereDate('createdat', $today);
        }

        return $query;
    }

    public function leadsSummary(Request $request)
    {
        $user = $this->resolveCurrentUser();
        $scope = $request->get('scope', 'all');
        $today = Carbon::today()->toDateString();
        $closedStatuses = [1, 2, 15, 20];

        $base = function () use ($scope, $user) {
            return $this->applyScope(SalesRecord::query(), $scope, $user);
        };

        $todayFollowups = $base()->whereNotIn('status_id', $closedStatuses)
            ->where(function ($q) use ($today) {
                $q->whereDate('next_follow_up_date', '<=', $today)
                  ->orWhere(function ($q2) use ($today) {
                      $q2->whereDate('next_follow_up_date', '>', $today)
                         ->whereDate('updatedat', $today);
                  });
            })->count();

        $underProcess = $base()->whereNotIn('status_id', $closedStatuses)
            ->whereDate('updatedat', $today)
            ->whereDate('next_follow_up_date', $today)
            ->count();

        $todayCompleted = $base()->whereNotIn('status_id', $closedStatuses)
            ->whereDate('updatedat', $today)
            ->whereDate('next_follow_up_date', '>', $today)
            ->count();

        $todayPending = $base()->whereNotIn('status_id', $closedStatuses)
            ->where(function ($q) use ($today) {
                $q->whereDate('next_follow_up_date', '<=', $today)
                  ->orWhereNull('next_follow_up_date');
            })->count();

        $todayNew = $base()->whereNotIn('status_id', $closedStatuses)
            ->whereDate('createdat', $today)
            ->count();

        $totalLeads = $base()->count();

        // Status breakdown within current scope
        $rawCounts = $base()
            ->select('status_id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('status_id')
            ->pluck('cnt', 'status_id');

        $statuses = SalesStatus::orderBy('status_name')->get(['id', 'status_name']);
        $statusCounts = $statuses->map(function ($st) use ($rawCounts) {
            return [
                'id' => $st->id,
                'status_name' => $st->status_name,
                'count' => (int)($rawCounts[$st->id] ?? 0),
            ];
        })->values();

        return response()->json([
            'kpi' => [
                'today_followups' => $todayFollowups,
                'under_process' => $underProcess,
                'today_completed' => $todayCompleted,
                'today_pending' => $todayPending,
                'today_new' => $todayNew,
                'total_leads' => $totalLeads,
            ],
            'status_counts' => $statusCounts,
        ]);
    }

    public function leadsData(Request $request)
    {
        $user = $this->resolveCurrentUser();
        $scope = $request->get('scope', 'all');
        $kpi = $request->get('kpi', '');
        $perPage = min(max((int)$request->get('per_page', 20), 5), 100);

        $query = SalesRecord::with([
            'status',
            'prospectus',
            'city',
            'state',
            'businessType',
            'leadSource',
            'product',
            'latestRemark',
            'user',
        ]);

        $this->applyScope($query, $scope, $user);
        $this->applyKpiFilter($query, $kpi);

        if ($request->filled('status_id')) {
            $query->where('status_id', $request->status_id);
        }
        if ($request->filled('state_id')) {
            $query->where('state_id', $request->state_id);
        }
        if ($request->filled('city_id')) {
            $query->where('city_id', $request->city_id);
        }
        if ($request->filled('business_type_id')) {
            $query->where('business_type_id', $request->business_type_id);
        }
        if ($request->filled('lead_source_id')) {
            $query->where('lead_source_id', $request->lead_source_id);
        }
        if ($request->filled('products_id')) {
            $query->where('products_id', $request->products_id);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('next_follow_up_date', [$request->from_date, $request->to_date]);
        } elseif ($request->filled('from_date')) {
            $query->whereDate('next_follow_up_date', '>=', $request->from_date);
        } elseif ($request->filled('to_date')) {
            $query->whereDate('next_follow_up_date', '<=', $request->to_date);
        }

        if ($search = trim((string)$request->get('search', ''))) {
            $like = "%{$search}%";
            $query->where(function ($q) use ($like) {
                $q->where('leads_name', 'like', $like)
                  ->orWhere('contact_person', 'like', $like)
                  ->orWhere('contact_number', 'like', $like)
                  ->orWhere('email', 'like', $like)
                  ->orWhere('address', 'like', $like)
                  ->orWhereHas('prospectus', function ($pq) use ($like) {
                      $pq->where('prospectus_name', 'like', $like);
                  });
            });
        }

        $sortBy = $request->get('sort_by', '');
        $sortDir = strtolower($request->get('sort_dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        if ($sortBy === 'status') {
            $query->leftJoin('sales_status as ss_sort', 'sales_records.status_id', '=', 'ss_sort.id')
                  ->select('sales_records.*')
                  ->orderBy('ss_sort.status_name', $sortDir);
        }

        $records = $query
            ->orderByDesc('sales_records.updatedat')
            ->orderByDesc('sales_records.id')
            ->paginate($perPage);

        return response()->json($records);
    }

    public function filterOptions()
    {
        $user = $this->resolveCurrentUser();
        $userId = $user ? $user->id : 0;
        $roleId = $user ? (int)($user->role_id ?? 0) : 0;
        $isAdmin = in_array($roleId, [1, 3], true);

        if ($isAdmin) {
            $teamMembers = User::select('id', 'name')->orderBy('name')->get();
        } else {
            $teamMembers = User::whereHas('managers', function ($q) use ($userId) {
                $q->where('manager_id', $userId);
            })->select('id', 'name')->orderBy('name')->get();
        }

        return response()->json([
            'statuses' => SalesStatus::orderBy('status_name')->get(['id', 'status_name']),
            'states' => State::orderBy('state_name')->get(['id', 'state_name']),
            'business_types' => SalesBusinessType::orderBy('business_name')->get(['id', 'business_name']),
            'lead_sources' => SalesLeadSource::orderBy('source_name')->get(['id', 'source_name']),
            'products' => SalesProduct::orderBy('product_name')->get(['id', 'product_name']),
            'team_members' => $teamMembers,
        ]);
    }

    public function leadDetail($id)
    {
        $record = SalesRecord::with([
            'status',
            'prospectus',
            'city',
            'state',
            'businessType',
            'leadSource',
            'product',
            'user',
            'remarks' => function ($q) {
                $q->orderByDesc('remark_date')->orderByDesc('id');
            },
        ])->findOrFail($id);

        $quotations = collect();
        if (Schema::hasTable('quotations') && $record->prospectus_id) {
            $quotations = Quotation::where('prospectus_id', $record->prospectus_id)
                ->orderByDesc('id')
                ->limit(10)
                ->get(['id', 'quotation_number', 'total_amount', 'version', 'created_at']);
        }

        return response()->json([
            'record' => $record,
            'quotations' => $quotations,
        ]);
    }

    public function saveQuickFollowup(Request $request)
    {
        $validated = $request->validate([
            'sales_record_id' => 'required|integer|exists:sales_records,id',
            'remark' => 'required|string',
            'status_id' => 'required|integer|exists:sales_status,id',
            'next_follow_up_date' => 'nullable|string',
            'ticket_value' => 'nullable|numeric',
            'remark_date' => 'nullable|string',
        ]);

        $salesRecord = SalesRecord::findOrFail($validated['sales_record_id']);

        $remarkDate = Carbon::today()->format('Y-m-d');
        if (!empty($validated['remark_date'])) {
            $remarkDate = str_contains($validated['remark_date'], '/')
                ? Carbon::createFromFormat('d/m/Y', $validated['remark_date'])->format('Y-m-d')
                : Carbon::parse($validated['remark_date'])->format('Y-m-d');
        }

        $nextFollowDate = null;
        if (!empty($validated['next_follow_up_date'])) {
            $nextFollowDate = str_contains($validated['next_follow_up_date'], '/')
                ? Carbon::createFromFormat('d/m/Y', $validated['next_follow_up_date'])->format('Y-m-d')
                : Carbon::parse($validated['next_follow_up_date'])->format('Y-m-d');
        }

        Remark::updateOrCreate(
            [
                'sales_remark_id' => $salesRecord->id,
                'remark_date' => $remarkDate,
            ],
            [
                'remark' => $validated['remark'],
            ]
        );

        $updateData = [
            'status_id' => $validated['status_id'],
            'next_follow_up_date' => $nextFollowDate,
            'updatedat' => now(),
        ];
        if (array_key_exists('ticket_value', $validated) && $validated['ticket_value'] !== null && $validated['ticket_value'] !== '') {
            $updateData['ticket_value'] = (int)$validated['ticket_value'];
        }

        $salesRecord->update($updateData);

        $refreshed = SalesRecord::with([
            'status',
            'prospectus',
            'city',
            'state',
            'businessType',
            'leadSource',
            'product',
            'user',
            'remarks' => function ($q) {
                $q->orderByDesc('remark_date')->orderByDesc('id');
            },
        ])->find($salesRecord->id);

        return response()->json([
            'success' => true,
            'message' => 'Follow-up saved successfully.',
            'record' => $refreshed,
        ]);
    }

    public function bulkReassign(Request $request)
    {
        $request->validate([
            'lead_ids' => 'required|array|min:1',
            'lead_ids.*' => 'integer|exists:sales_records,id',
            'new_user_id' => 'required|integer|exists:users,id',
        ]);

        $user = $this->resolveCurrentUser();
        $userId = $user ? $user->id : 0;
        $roleId = $user ? (int)($user->role_id ?? 0) : 0;
        $isAdmin = in_array($roleId, [1, 3], true);

        if (!$isAdmin) {
            $subordinateIds = User::whereHas('managers', function ($q) use ($userId) {
                $q->where('manager_id', $userId);
            })->pluck('users.id');

            if (!$subordinateIds->contains((int)$request->new_user_id)) {
                return response()->json(['error' => 'You can only assign leads to your team members.'], 403);
            }
        }

        $newUser = User::findOrFail($request->new_user_id);
        $hasLogsTable = Schema::hasTable('lead_assignment_logs');

        $updated = 0;
        foreach ($request->lead_ids as $leadId) {
            $lead = SalesRecord::find($leadId);
            if (!$lead) {
                continue;
            }
            $lead->user_id = $newUser->id;
            $lead->updatedat = now();
            $lead->save();

            if ($hasLogsTable) {
                DB::table('lead_assignment_logs')->insert([
                    'sales_record_id' => $lead->id,
                    'assigned_by' => $userId,
                    'assigned_to' => $newUser->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            $updated++;
        }

        return response()->json([
            'success' => true,
            'message' => "{$updated} lead(s) assigned to {$newUser->name}.",
            'updated_count' => $updated,
        ]);
    }
}
