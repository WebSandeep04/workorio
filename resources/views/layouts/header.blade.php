@php
    $headerUser = auth()->user();
    if (!$headerUser && session()->has('user_id')) {
        $headerUser = \App\Models\User::find(session('user_id'));
    }

    $headerName = $headerUser->name ?? (session('user_name') ?? 'Guest');
    $headerRole = optional(optional($headerUser)->role)->role_name ?? (session('user_role') ?? 'Team Member');
    if (is_numeric($headerRole)) {
        $resolvedRole = \App\Models\Role::find((int)$headerRole);
        $headerRole = $resolvedRole->role_name ?? 'Team Member';
    }
    $headerInitial = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $headerName), 0, 1) ?: 'U');
    
    // Determine logout route and master connection status
    $isMasterConnection = \Illuminate\Support\Facades\DB::getDefaultConnection() === 'mysql';
    $isSuperAdmin = $headerUser && $headerUser->role_id == 3 && $isMasterConnection;
    $logoutRoute = $isSuperAdmin ? 'superadmin.logout' : 'logout';

    // Find Employee for Profile Picture - only if not on master connection
    $headerEmployee = null;
    if (!$isMasterConnection && $headerUser) {
        $headerEmployee = $headerUser->employee;
        if (!$headerEmployee) {
            $headerEmployee = \App\Models\Employee::where('email', $headerUser->email)->first();
        }
    }

    $displayDesignation = 'No Defined';
    if ($headerEmployee) {
        if ($headerEmployee->designationRelation) {
            $displayDesignation = $headerEmployee->designationRelation->title;
        } elseif ($headerEmployee->designation) {
            $displayDesignation = $headerEmployee->designation;
        }
    }
@endphp
<div class="app-header d-none d-md-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center gap-3">
        <button id="toggleSidebar" class="header-toggle-btn" title="Toggle Sidebar" type="button">
            <i class="bi bi-layout-sidebar"></i>
        </button>
        <div class="header-page-title">
            @yield('page_title', 'Dashboard')
        </div>
    </div>
    <div class="app-header-actions">
        @if($headerRole === 'admin')
        <a href="{{ route('role-master') }}" class="header-action-icon" title="Software Setup">
            <i class="bi bi-gear"></i>
        </a>
        @endif
        <div class="header-action-icon position-relative" id="notification-bell">
            <button id="bell-btn" type="button" class="border-0 bg-transparent p-0 w-100 h-100 d-flex align-items-center justify-content-center text-reset" style="cursor: pointer;" title="Notifications">
                <i class="bi bi-bell"></i>
            </button>
            <span id="notification-count" style="position: absolute; top: 2px; right: 2px; background: #EF4444; color: white; border-radius: 50%; min-width: 16px; height: 16px; padding: 0 4px; font-size: 10px; display: none; align-items: center; justify-content: center; font-weight: 600; border: 1.5px solid #FFFFFF;">0</span>
            <div id="notification-dropdown" style="position: absolute; top: 44px; right: 0; background: white; border: 1px solid #E2E8F0; border-radius: 12px; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12); width: 350px; max-height: 400px; display: none; z-index: 1000; overflow: hidden;">
                <div style="padding: 12px 16px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; background: #f8f9fa;">
                    <span style="font-weight: 600; font-size: 15px; color: #333;">Notifications</span>
                    <div>
                        <button id="mark-all-read-btn" class="btn btn-sm btn-link p-0 me-2" style="font-size: 12px; text-decoration: none; color: #5b59f7;" title="Mark all as read">Mark all read</button>
                        <button id="clear-all-btn" class="btn btn-sm btn-link p-0 text-danger" style="font-size: 12px; text-decoration: none;" title="Clear all">Clear all</button>
                    </div>
                </div>
                <div id="notification-list" style="max-height: 340px; overflow-y: auto;"></div>
            </div>
        </div>
        <form method="POST" action="{{ route($logoutRoute) }}" class="m-0">
            @csrf
            <button type="submit" class="header-action-icon header-logout-btn" title="Logout">
                <i class="bi bi-power"></i>
            </button>
        </form>
        <div class="header-profile minimal dropdown">
            <button class="btn dropdown-toggle d-flex align-items-center gap-2 p-0 border-0 bg-transparent" type="button" id="headerProfileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="profile-avatar">
                    @if($headerEmployee && $headerEmployee->profile_picture)
                        <img src="{{ route('profile.picture', $headerEmployee->id) }}?v={{ optional($headerEmployee->updated_at)->timestamp ?? 1 }}" alt="Avatar" onerror="this.onerror=null;this.src='{{ asset('img/avatar.png') }}';" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                    @else
                        <img src="{{ asset('img/avatar.png') }}" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                    @endif
                </div>
                <div class="profile-meta text-start">
                    <span class="profile-name">{{ $headerName }}</span>
                    <small class="profile-role">{{ $displayDesignation }}</small>
                </div>
                <i class="bi bi-chevron-down text-muted ms-1" style="font-size: 11px;"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end modern-action-dropdown" aria-labelledby="headerProfileDropdown">
                <li>
                    <a class="dropdown-item" href="{{ route('profile.index') }}">
                        <i class="bi bi-person nav-dropdown-icon"></i>
                        <span>My Profile</span>
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('profile.change-password') }}">
                        <i class="bi bi-shield-lock nav-dropdown-icon"></i>
                        <span>Change Password</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
