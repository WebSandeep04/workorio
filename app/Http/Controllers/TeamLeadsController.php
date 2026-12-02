<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SalesRecord;
use App\Models\SalesStatus;
use App\Models\SalesLeadSource;
use App\Models\SalesProduct;
use App\Models\SalesBusinessType;
use App\Models\State;
use App\Models\City;
use App\Models\Prospectus;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TeamLeadsController extends Controller
{
    public function index(Request $request)
    {
        if ($request->wantsJson() || $request->ajax()) {
            return view('teamleads');
        }

        return redirect()->route('alldata', ['scope' => 'team']);
    }

    // Get team leads with pagination
    public function getTeamLeads(Request $request)
    {
        $userId = $this->getCurrentUserId();
        $perPage = $request->get('per_page', 7);

        // Simple query: Get only subordinates' leads, NOT manager's own leads
        $records = SalesRecord::with([
            'status',
            'prospectus', 
            'city',
            'state',
            'businessType',
            'leadSource',
            'product',
            'latestRemark',
            'user'
        ])
        ->whereHas('user.managers', function($query) use ($userId) {
            $query->where('manager_id', $userId); // Only leads created by subordinates
        })
        ->orderBy('createdat', 'desc')
        ->paginate($perPage);

        return response()->json($records);
    }

    // Get filtered team leads
    public function filterTeamLeads(Request $request)
    {
        $userId = $this->getCurrentUserId();
        $perPage = $request->get('per_page', 7);

        // Simple query: Get only subordinates' leads, NOT manager's own leads
        $query = SalesRecord::with([
            'status',
            'prospectus',
            'city',
            'state',
            'businessType',
            'leadSource',
            'product',
            'latestRemark',
            'user'
        ])
        ->whereHas('user.managers', function($q) use ($userId) {
            $q->where('manager_id', $userId); // Only leads created by subordinates
        });

        // Apply filters
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('status_id')) {
            $query->where('status_id', $request->status_id);
        }

        if ($request->filled('quick_filter')) {
            $qf = $request->quick_filter;
            if ($qf === 'today_followups') {
                $query->whereDate('next_follow_up_date', Carbon::today());
            } elseif ($qf === 'week_followups') {
                $query->whereBetween('next_follow_up_date', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek(),
                ]);
            } elseif ($qf === 'today_new') {
                $query->whereDate('createdat', Carbon::today());
            }
        }

        if ($request->filled('state_id')) {
            $query->whereHas('prospectus', function($q) use ($request) {
                $q->where('state_id', $request->state_id);
            });
        }

        if ($request->filled('city_id')) {
            $query->whereHas('prospectus', function($q) use ($request) {
                $q->where('city_id', $request->city_id);
            });
        }

        if ($request->filled('business_type_id')) {
            $query->whereHas('prospectus', function($q) use ($request) {
                $q->where('business_type_id', $request->business_type_id);
            });
        }

        if ($request->filled('lead_source_id')) {
            $query->where('lead_source_id', $request->lead_source_id);
        }

        if ($request->filled('products_id')) {
            $query->where('products_id', $request->products_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('leads_name', 'like', "%{$search}%")
                  ->orWhere('contact_person', 'like', "%{$search}%")
                  ->orWhere('contact_number', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('prospectus', function($pq) use ($search) {
                      $pq->where('prospectus_name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('createdat', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('createdat', '<=', $request->date_to);
        }

        if ($request->filled('follow_up_date_from')) {
            $query->whereDate('next_follow_up_date', '>=', $request->follow_up_date_from);
        }

        if ($request->filled('follow_up_date_to')) {
            $query->whereDate('next_follow_up_date', '<=', $request->follow_up_date_to);
        }

        $records = $query->orderBy('createdat', 'desc')->paginate($perPage);

        return response()->json($records);
    }



    // Get team lead statistics
    public function getTeamLeadStats()
    {
        $userId = $this->getCurrentUserId();

        // Base query: only subordinates' leads
        $subordinateQuery = SalesRecord::whereHas('user.managers', function($q) use ($userId) {
            $q->where('manager_id', $userId);
        });

        $statusRows = (clone $subordinateQuery)
            ->select('status_id', DB::raw('COUNT(*) as total'))
            ->groupBy('status_id')
            ->get();

        $statusNames = SalesStatus::whereIn('id', $statusRows->pluck('status_id')->filter())
            ->pluck('status_name', 'id');

        $statusCounts = [];
        $statusDistribution = [];
        foreach ($statusRows as $row) {
            if (!$row->status_id) {
                continue;
            }
            $name = $statusNames[$row->status_id] ?? 'Unknown';
            $cnt = (int) $row->total;
            $statusCounts[] = [
                'id' => $row->status_id,
                'status_name' => $name,
                'count' => $cnt,
            ];
            $statusDistribution[$name] = $cnt;
        }
        usort($statusCounts, function ($a, $b) {
            return $b['count'] <=> $a['count'];
        });

        $stats = [
            'total_leads' => (clone $subordinateQuery)->count(),

            'leads_this_month' => (clone $subordinateQuery)
                ->whereMonth('createdat', Carbon::now()->month)
                ->whereYear('createdat', Carbon::now()->year)
                ->count(),

            'leads_this_week' => (clone $subordinateQuery)
                ->whereBetween('createdat', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ])
                ->count(),

            'leads_today' => (clone $subordinateQuery)
                ->whereDate('createdat', Carbon::today())
                ->count(),

            'status_distribution' => $statusDistribution,
            'status_counts' => $statusCounts,

            'follow_ups_due_today' => (clone $subordinateQuery)
                ->whereDate('next_follow_up_date', Carbon::today())
                ->count(),

            'follow_ups_due_this_week' => (clone $subordinateQuery)
                ->whereBetween('next_follow_up_date', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ])
                ->count(),

            'team_members' => User::whereHas('managers', function($q) use ($userId) {
                $q->where('manager_id', $userId);
            })->where('users.id', '!=', $userId)->count()
        ];

        return response()->json($stats);
    }

    // Export team leads
    public function exportTeamLeads(Request $request)
    {
        $userId = $this->getCurrentUserId();

        // Get all subordinates (team members) of the current user
        $subordinateIds = User::whereHas('managers', function($q) use ($userId) {
            $q->where('manager_id', $userId);
        })->pluck('users.id');

        // If no subordinates, return empty result
        if ($subordinateIds->isEmpty()) {
            return response()->json([]);
        }

        $query = SalesRecord::with([
            'status',
            'prospectus',
            'city',
            'state',
            'businessType',
            'leadSource',
            'product',
            'latestRemark',
            'user'
        ])
        ->whereIn('user_id', $subordinateIds);

        // Apply same filters as filterTeamLeads method
        if ($request->filled('status_id')) {
            $query->where('status_id', $request->status_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('leads_name', 'like', "%{$search}%")
                  ->orWhere('contact_person', 'like', "%{$search}%")
                  ->orWhere('contact_number', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $leads = $query->orderBy('createdat', 'desc')->get();

        return response()->json($leads);
    }

    // Reassign lead to different team member
    public function reassignLead(Request $request)
    {
        $userId = $this->getCurrentUserId();
        $leadId = $request->lead_id;
        $newUserId = $request->new_user_id;

        // Verify the current user is a manager
        $subordinateIds = User::whereHas('managers', function($q) use ($userId) {
            $q->where('manager_id', $userId);
        })->pluck('users.id');

        if ($subordinateIds->isEmpty()) {
            return response()->json(['error' => 'You are not authorized to reassign leads'], 403);
        }

        // Verify the new user is a subordinate
        if (!$subordinateIds->contains($newUserId)) {
            return response()->json(['error' => 'Invalid team member selected'], 403);
        }

        // Find and update the lead
        $lead = SalesRecord::where('id', $leadId)
            ->whereIn('user_id', $subordinateIds)
            ->first();

        if (!$lead) {
            return response()->json(['error' => 'Lead not found or not accessible'], 404);
        }

        // Update the lead assignment
        $lead->user_id = $newUserId;
        $lead->updatedat = now();
        $lead->save();

        // Get the new user's name for response
        $newUser = User::find($newUserId);

        return response()->json([
            'success' => true,
            'message' => 'Lead reassigned successfully to ' . $newUser->name,
            'new_user_name' => $newUser->name
        ]);
    }

    // Get team members for reassignment dropdowns
    public function getTeamMembers()
    {
        $userId = $this->getCurrentUserId();

        $teamMembers = User::whereHas('managers', function($q) use ($userId) {
                $q->where('manager_id', $userId);
            })
            ->where('users.id', '!=', $userId) // Exclude self
            ->select('users.id', 'users.name')
            ->get();

        return response()->json($teamMembers);
    }

    // Get cities by state
    public function getCitiesByState($stateId)
    {
        $cities = City::where('state_id', $stateId)
            ->orderBy('city_name')
            ->get(['id', 'city_name']);

        return response()->json($cities);
    }
    
    /**
     * Get current user ID from Auth or session
     */
    private function getCurrentUserId()
    {
        // Check if user is authenticated via Auth facade (super admin)
        if (Auth::check()) {
            return Auth::id();
        }
        
        // Check if user is authenticated via session (tenant users)
        if (session()->has('user_id')) {
            return session('user_id');
        }
        
        return null;
    }
}
