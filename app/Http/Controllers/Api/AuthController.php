<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\Tenant;
use App\Services\TenantDatabaseService;
use App\Services\MenuBuilder;

class AuthController extends Controller
{
    public function login(Request $request)
    {


        $data = $request->all();
        // Fallback: Manually parse JSON if body exists but inputs are empty (missing Header case)
        if (empty($data) && $content = $request->getContent()) {
            $data = json_decode($content, true) ?? [];
        }

        // Backward compatibility for mobile app sending 'email' instead of 'login_id'
        if (isset($data['email']) && !isset($data['login_id'])) {
            $data['login_id'] = $data['email'];
        }

        $validator = Validator::make($data, [
            'login_id' => 'required|string',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $this->findUserInTenantDatabases($data['login_id'], $data['password']);

        if ($user) {
            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'data' => $user
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'The provided credentials do not match our records.'
        ], 401);
    }

    public function getMenus(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.'
            ], 401);
        }

        // Standard filtering for currently authenticated user
        $menus = MenuBuilder::build($user);

        return response()->json([
            'success' => true,
            'data' => $menus
        ]);
    }

    /**
     * Find user in tenant databases
     */
    private function findUserInTenantDatabases($loginId, $password)
    {
        DB::setDefaultConnection('mysql');
        $mappings = DB::connection('mysql')
            ->table('user_tenant_map')
            ->where(function ($q) use ($loginId) {
                $q->where('email', $loginId)
                  ->orWhere('username', $loginId);
            })
            ->get();

        foreach ($mappings as $map) {
            try {
                $tenant = Tenant::find($map->tenant_id);
                if (!$tenant) {
                    continue;
                }

                // Create tenant connection if it doesn't exist
                if (!TenantDatabaseService::connectionExists($tenant->id)) {
                    TenantDatabaseService::createConnection($tenant);
                }
                
                // Set tenant connection
                TenantDatabaseService::setDefaultConnection($tenant->id);
                // We use Log logic similar to AuthController if needed, but for API maybe not required to spam logs
                
                // Try to find user in this tenant database
                $user = User::where(function($query) use ($loginId) {
                    $query->where('email', $loginId)
                          ->orWhere('username', $loginId);
                })->first();

                // If user is found, check if they are forced to use username only
                if ($user) {
                    $usernameOnly = $user->is_username_login ?? 0;
                    if ($usernameOnly && $user->username !== $loginId) {
                        // Deny login if they used something other than their username
                        $user = null;
                    }
                }

                $passwordOk = $user ? Hash::check($password, $user->password) : false;
                
                // Check if user has login permission (default is 1 if column exists, but treat null as true for backward compatibility if needed, though migration sets default 1)
                $isLoginAllowed = $user ? ($user->is_login ?? 1) : 0;
                
                if ($user && $passwordOk && $isLoginAllowed) {
                    // Generate API Token
                    $token = $user->createToken('API Token')->plainTextToken;
                    
                    // Load employee details with shift
                    $employee = $user->employee()->with('shiftHistory.shift')->first();
                    
                    $shiftDetails = null;
                    if ($employee && ($shift = $employee->getShiftForDate(today()))) {
                        // $shift is assigned in the if condition above
                        // Assuming times are stored as H:i:s and are in UTC (as per request)
                        // parsing them as today's time in UTC then converting to IST
                        try {
                            // Return native DB values as-is, avoiding implicit UTC-to-IST additions if they are already regional values.
                            $startTime = $shift->start_time ? \Carbon\Carbon::parse($shift->start_time)->format('H:i:s') : null;
                            $endTime = $shift->end_time ? \Carbon\Carbon::parse($shift->end_time)->format('H:i:s') : null;
                        } catch (\Exception $e) {
                            $startTime = $shift->start_time; // Fallback
                            $endTime = $shift->end_time;
                        }

                        $shiftDetails = [
                            'id' => $shift->id,
                            'name' => $shift->name,
                            'start_time' => $startTime,
                            'end_time' => $endTime,
                        ];
                    }

                    return [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role_id' => $user->role_id,
                        'is_attendace'=>$user->is_attendance,
                        'role_name' => $user->role ? $user->role->role_name : 'not found',
                        'is_manager' => $user->is_manager ?? 0,
                        'has_subordinates' => $user->subordinates()->exists(),
                        'permissions' => $user->rolePermissions(),
                        'tenant_id' => $tenant->id,
                        'token' => $token,
                        'version' => env('MOBILE_APP_VERSION'),
                        'employee_id' => $user->employee_id,
                        'image' => $employee && $employee->profile_picture ? url('storage/' . $employee->profile_picture) : null,
                        'is_field_attendance_enable' => $employee && $employee->is_field_attendance_enable ? 1 : 0,
                        'is_attendance_anywhere' => $employee && $employee->is_attendance_anywhere ? 1 : 0,
                        'employee_details' => $employee ? [
                            'date_of_birth' => $employee->date_of_birth,
                            'is_field_attendance_enable' => $employee->is_field_attendance_enable ? 1 : 0,
                            'is_attendance_anywhere' => $employee->is_attendance_anywhere ? 1 : 0,
                            'shift' => $shiftDetails
                        ] : null,
                        'feature_flags' => [
                            'is_sales_enabled' => $tenant->is_sales_enabled ?? 0,
                            'is_tally_calling_enabled' => $tenant->is_tally_calling_enabled ?? 0,
                            'is_leadgen_enabled' => $tenant->is_leadgen_enabled ?? 0,
                            'is_projects_enabled' => $tenant->is_projects_enabled ?? 0,
                            'is_subscription_enabled' => $tenant->is_subscription_enabled ?? 0,
                            'is_tracking_enabled' => $tenant->is_tracking_enabled ?? 0,
                            'is_worklog_enabled' => $tenant->is_worklog_enabled ?? 0,
                            'is_workflow_enabled' => $tenant->is_workflow_enabled ?? 0,
                            'is_social_media_calendar_enabled' => $tenant->is_social_media_calendar_enabled ?? 0,
                            'is_setup_enabled' => $tenant->is_setup_enabled ?? 0,
                            'is_task_reminders_enabled' => $tenant->is_task_reminders_enabled ?? 0,
                            'is_attendance_enabled' => $tenant->is_attendance_enabled ?? 0,
                            'is_reports_enabled' => $tenant->is_reports_enabled ?? 0,
                            'is_document_management_enabled' => $tenant->is_document_management_enabled ?? 0,
                            'is_petty_cash_enable' => $tenant->is_petty_cash_enable ?? 0,
                            'is_approval_enabled' => $tenant->is_approval_enabled ?? 0,
                            'is_contact_management' => $tenant->is_contact_management ?? 0,
                            'is_asset_management_enable' => $tenant->is_asset_management_enable ?? 0,
                            'is_email_marketing_enable' => $tenant->is_email_marketing_enable ?? 0,
                            'is_core_setup_enabled' => $tenant->is_core_setup_enabled ?? 0,
                            'is_user_setup_enabled' => $tenant->is_user_setup_enabled ?? 0,
                            'is_master_setup_enabled' => $tenant->is_master_setup_enabled ?? 0,
                            'is_sales_setup_enabled' => $tenant->is_sales_setup_enabled ?? 0,
                            'is_tally_calling_setup_enabled' => $tenant->is_tally_calling_setup_enabled ?? 0,
                            'is_petty_cash_setup_enabled' => $tenant->is_petty_cash_setup_enabled ?? 0,
                            'is_projects_setup_enabled' => $tenant->is_projects_setup_enabled ?? 0,
                            'is_work_setup_enabled' => $tenant->is_work_setup_enabled ?? 0,
                            'is_attendance_setup_enabled' => $tenant->is_attendance_setup_enabled ?? 0,
                            'is_task_setup_enabled' => $tenant->is_task_setup_enabled ?? 0,
                            'is_subscription_setup_enabled' => $tenant->is_subscription_setup_enabled ?? 0,
                            'is_calendar_setup_enabled' => $tenant->is_calendar_setup_enabled ?? 0,
                            'is_asset_management_setup_enabled' => $tenant->is_asset_management_setup_enabled ?? 0,
                        ],
                        'menus' => MenuBuilder::build($user)
                    ];
                }
            } catch (\Exception $e) {
                // Continue to next tenant if this one fails
                continue;
            }
        }
        
        return null;
    }
}
