<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\AssetAssignment;
use App\Models\Employee;
use App\Models\Supplier;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;

use App\Models\AssetStatus;

class AssetManagementController extends Controller
{
    public function index()
    {
        $categories = Schema::hasTable('asset_categories') ? AssetCategory::with('fields')->orderBy('name')->get() : collect();
        $employees = Schema::hasTable('employees') ? Employee::whereRaw('LOWER(status) = ?', ['active'])->orderBy('name')->get() : collect();
        $statuses = Schema::hasTable('asset_statuses') ? AssetStatus::orderBy('name')->get() : collect();
        $suppliers = Schema::hasTable('suppliers') ? Supplier::orderBy('name')->get() : collect();
        $assetTypes = Schema::hasTable('asset_types') ? \App\Models\AssetType::orderBy('name')->get() : collect();
        return view('admin.asset-management.index', compact('categories', 'employees', 'statuses', 'suppliers', 'assetTypes'));
    }

    public function fetch(Request $request)
    {
        if (!Schema::hasTable('asset_assignments')) {
             return response()->json([
                'current_page' => 1,
                'data' => [],
                'total' => 0,
                'last_page' => 1
             ]);
        }

        $perPage = min(max((int) $request->input('per_page', 10), 1), 100);

        // Group By User Logic
        if ($request->group_by === 'user') {
             $query = AssetAssignment::where('status', 'assigned')
                ->select('employee_id', \Illuminate\Support\Facades\DB::raw('count(*) as asset_count'))
                ->groupBy('employee_id')
                ->with('employee');

             if ($request->filled('search')) {
                 $search = $request->search;
                 $query->whereHas('employee', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('employee_code', 'like', "%{$search}%");
                 });
             }
             
             if ($request->filled('category_id')) {
                 $query->whereHas('asset', function($q) use ($request) {
                     $q->where('asset_category_id', $request->category_id);
                 });
             }
             if ($request->filled('employee_id')) {
                 $query->where('employee_id', $request->employee_id);
             }
             if ($request->filled('from_date')) {
                $query->whereDate('assigned_date', '>=', $request->from_date);
             }
             if ($request->filled('to_date')) {
                 $query->whereDate('assigned_date', '<=', $request->to_date);
             }

             return response()->json($query->paginate($perPage));
        }

        $query = AssetAssignment::with(['asset', 'employee', 'asset.category']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('asset', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('asset_id', 'like', "%{$search}%");
                })->orWhereHas('employee', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('employee_code', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('status')) {
            $status = strtolower($request->status);
            if ($status === 'overdue') {
                $query->where('status', 'assigned')
                      ->whereNotNull('return_date')
                      ->whereDate('return_date', '<', now()->toDateString());
            } elseif (in_array($status, ['assigned', 'returned'])) {
                $query->where('status', $status);
            }
        }

        if ($request->filled('from_date')) {
            $query->whereDate('assigned_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
             $query->whereDate('assigned_date', '<=', $request->to_date);
        }

        if ($request->filled('category_id')) {
             $query->whereHas('asset', function($q) use ($request) {
                 $q->where('asset_category_id', $request->category_id);
             });
        }

        if ($request->filled('employee_id')) {
             $query->where('employee_id', $request->employee_id);
        }

        $assignments = $query->latest()->paginate($perPage);
        return response()->json($assignments);
    }

    public function store(Request $request) 
    {
        $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'employee_id' => 'required|exists:employees,id',
            'assigned_date' => 'required|date',
            'return_date' => 'nullable|date',
            'description' => 'nullable|string'
        ]);

        // Close any existing active assignments for this asset
        AssetAssignment::where('asset_id', $request->asset_id)
            ->where('status', 'assigned')
            ->update(['status' => 'returned', 'return_date' => now()->toDateString()]);

        $assignment = AssetAssignment::create([
            'asset_id' => $request->asset_id,
            'employee_id' => $request->employee_id,
            'assigned_date' => $request->assigned_date,
            'return_date' => $request->return_date,
            'description' => $request->description,
            'status' => 'assigned'
        ]);

        // Update asset status
        Asset::where('id', $request->asset_id)->update(['status' => 'Assigned']);

        return response()->json(['success' => true, 'message' => 'Asset assigned successfully']);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
             'employee_id' => 'nullable|exists:employees,id',
             'return_date' => 'nullable|date',
             'status' => 'required|string',
             'description' => 'nullable|string'
        ]);

        $assignment = AssetAssignment::findOrFail($id);

        if (empty($request->employee_id)) {
            $assignment->update([
                 'status' => 'returned',
                 'return_date' => $request->return_date ?? now(),
                 'description' => $request->description
            ]);
            Asset::where('id', $assignment->asset_id)->update(['status' => 'Available']);
            return response()->json(['success' => true, 'message' => 'Asset unassigned successfully']);
        }

        if ($assignment->employee_id != $request->employee_id) {
            \App\Models\AssetAssignmentLog::create([
                'asset_assignment_id' => $assignment->id,
                'previous_employee_id' => $assignment->employee_id,
                'new_employee_id' => $request->employee_id,
                'updated_by' => auth()->id() ?? null,
            ]);
        }

        $assignment->update([
             'employee_id' => $request->employee_id,
             'return_date' => $request->return_date,
             'status' => $request->status,
             'description' => $request->description
        ]);

        if($request->status == 'returned') {
             Asset::where('id', $assignment->asset_id)->update(['status' => 'Available']);
        }

        return response()->json(['success' => true, 'message' => 'Assignment updated successfully']);
    }

    public function destroy($id)
    {
        $assignment = AssetAssignment::findOrFail($id);
        // Revert asset status to available
        Asset::where('id', $assignment->asset_id)->update(['status' => 'Available']);
        $assignment->delete();
        return response()->json(['success' => true, 'message' => 'Assignment deleted successfully']);
    }

    public function getAssetsByCategory(Request $request)
    {
        $categoryId = $request->category_id;
        $assets = Asset::with('category:id,name')
                       ->where('asset_category_id', $categoryId)
                       ->whereRaw("LOWER(COALESCE(status, 'available')) NOT IN ('retired', 'disposed', 'scrapped', 'lost')")
                       ->orderBy('asset_id')
                       ->get(['id', 'name', 'asset_id', 'status', 'asset_category_id']);
        return response()->json($assets);
    }

    public function show($id)
    {
        $assignment = AssetAssignment::with(['asset.category', 'employee'])->findOrFail($id);
        return response()->json($assignment);
    }

    public function getSummaryStats(Request $request)
    {
        if (!Schema::hasTable('assets')) {
            return response()->json([
                'total_assets' => 0,
                'available_assets' => 0,
                'assigned_assets' => 0,
                'return_due' => 0,
            ]);
        }

        // 1. Total Assets
        $totalQuery = Asset::query();
        if($request->filled('category_id')) {
            $totalQuery->where('asset_category_id', $request->category_id);
        }
        $totalAssets = $totalQuery->count();

        // 2. Available Assets
        $availableQuery = Asset::whereRaw("LOWER(COALESCE(status, '')) = 'available'");
        if($request->filled('category_id')) {
            $availableQuery->where('asset_category_id', $request->category_id);
        }
        $availableAssets = $availableQuery->count();

        if (!Schema::hasTable('asset_assignments')) {
            return response()->json([
                'total_assets' => $totalAssets,
                'available_assets' => $availableAssets,
                'assigned_assets' => 0,
                'return_due' => 0,
            ]);
        }

        // 3. Assigned Assets (Active Assignments)
        $assignedQuery = AssetAssignment::where('status', 'assigned');
        
        if($request->filled('category_id')) {
             $assignedQuery->whereHas('asset', function($q) use ($request){
                 $q->where('asset_category_id', $request->category_id);
             });
        }
        if($request->filled('employee_id')) {
             $assignedQuery->where('employee_id', $request->employee_id);
        }
        if ($request->filled('from_date')) {
            $assignedQuery->whereDate('assigned_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
             $assignedQuery->whereDate('assigned_date', '<=', $request->to_date);
        }
        
        $assignedAssets = $assignedQuery->count();

        // 4. Return Due
        $returnDueQuery = AssetAssignment::where('status', 'assigned')
                                    ->whereNotNull('return_date')
                                    ->whereDate('return_date', '<', now()->toDateString());

        if($request->filled('category_id')) {
             $returnDueQuery->whereHas('asset', function($q) use ($request){
                 $q->where('asset_category_id', $request->category_id);
             });
        }
        if($request->filled('employee_id')) {
             $returnDueQuery->where('employee_id', $request->employee_id);
        }
        if ($request->filled('from_date')) {
            $returnDueQuery->whereDate('assigned_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
             $returnDueQuery->whereDate('assigned_date', '<=', $request->to_date);
        }

        $returnDue = $returnDueQuery->count();

        return response()->json([
            'total_assets' => $totalAssets,
            'available_assets' => $availableAssets,
            'assigned_assets' => $assignedAssets,
            'return_due' => $returnDue
        ]);
    }
}
