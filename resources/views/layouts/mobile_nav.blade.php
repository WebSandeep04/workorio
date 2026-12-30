@php
    $connectionName = \Illuminate\Support\Facades\DB::getDefaultConnection();
    $isMasterConnection = $connectionName === 'mysql';
    $isLoggedIn = auth()->check();
    $user = auth()->user();

    if (!$isLoggedIn && session()->has('user_id')) {
        $query = \App\Models\User::query();
        if (!$isMasterConnection) {
            $query->with('role');
        }
        $sessionUser = $query->find(session('user_id'));
        if ($sessionUser) {
            $user = $sessionUser;
            $isLoggedIn = true;
        }
    } elseif ($user && !$isMasterConnection) {
        $user->loadMissing('role');
    }

    $roleId = $isLoggedIn ? ($user->role_id ?? null) : null;
    $isSuperAdmin = $isLoggedIn &&
                   $roleId == 3 &&
                   $isMasterConnection;

    $roleName = null;
    if ($isLoggedIn && !$isMasterConnection) {
        $roleName = optional($user->role)->role_name;
    }

    $mobileDisplayName = $isLoggedIn ? ($user->name ?? ($user->email ?? 'User')) : 'Guest';
    $mobileRoleLabel = $roleName ?: ($roleId == 3 ? 'Super Admin' : 'Team Member');
    $mobileEmployee = null;
    if ($isLoggedIn && !$isMasterConnection && $user) {
        $mobileEmployee = $user->employee;
        if (!$mobileEmployee && !empty($user->email)) {
            $mobileEmployee = \App\Models\Employee::where('email', $user->email)->first();
        }
    }
@endphp
<!-- Mobile Header Bar -->
<div class="mobile-header-bar d-md-none">
    <div class="mobile-menu-button">
        <button class="mobile-toggle-btn" type="button" id="mobileMenuToggle" aria-label="Toggle navigation">
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
        </button>
    </div>
    
    <div class="mobile-header-logo">
        <img src="{{ asset('img/logoformenu.svg') }}" alt="Workorio Logo">
    </div>
    
    <!-- Mobile Header Actions (Bell + Logout) -->
    <div class="d-flex align-items-center gap-2">
        <!-- Mobile Notification Bell in Header -->
        <div id="mobile-notification-bell" style="position: relative;">
            <button id="mobile-bell-btn" class="btn btn-sm text-dark p-1" title="Notifications" style="background: transparent; border: none; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                <i class="bi bi-bell" style="font-size: 1.25rem;"></i>
                <span id="mobile-notification-count" style="position: absolute; top: 5px; right: 5px; background: #ff4444; color: white; border-radius: 50%; width: 16px; height: 16px; font-size: 10px; display: none; align-items: center; justify-content: center;">0</span>
            </button>
            <div id="mobile-notification-dropdown" style="position: absolute; top: 50px; right: 0; background: white; border: 1px solid #ddd; border-radius: 6px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); width: 280px; max-height: 300px; display: none; z-index: 1100; overflow: hidden;">
                <div style="padding: 10px 12px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-weight: bold; font-size: 14px; color: #333;">Notifications</span>
                    <div>
                        <button id="mobile-mark-all-read-btn" class="btn btn-sm btn-link p-0 me-2" style="font-size: 11px; text-decoration: none;" title="Mark all as read">Mark all read</button>
                        <button id="mobile-clear-all-btn" class="btn btn-sm btn-link p-0 text-danger" style="font-size: 11px; text-decoration: none;" title="Clear all">Clear all</button>
                    </div>
                </div>
                <div id="mobile-notification-list" style="max-height: 240px; overflow-y: auto;"></div>
            </div>
        </div>

        <!-- Mobile Logout Power Button -->
        <form method="POST" action="{{ route($isSuperAdmin ? 'superadmin.logout' : 'logout') }}" class="m-0">
            @csrf
            <button type="submit" class="btn btn-sm text-dark p-1" title="Logout" style="background: transparent; border: none; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                <i class="bi bi-power" style="font-size: 1.25rem;"></i>
            </button>
        </form>
    </div>
</div>

<!-- Mobile Sidebar Overlay -->
<div class="mobile-sidebar-overlay" id="mobileSidebarOverlay"></div>

<!-- Mobile Sidebar -->
<div class="mobile-sidebar" id="mobileSidebar">
    <div class="mobile-sidebar-header">
        <div class="d-flex justify-content-between align-items-center gap-2">
            <a href="{{ $isSuperAdmin ? route('tenant') : url('/dashboard') }}" class="mobile-brand-lockup text-decoration-none">
                <div class="mobile-brand-avatar">
                    <img src="{{ asset('img/w.png') }}" alt="Workorio Logo">
                </div>
                <div class="mobile-brand-meta">
                    <span class="mobile-brand-title">Workorio</span>
                    <span class="mobile-brand-sub">CRM &amp; Workspace</span>
                </div>
            </a>
            <button class="btn-close-mobile" id="closeMobileSidebar" type="button" aria-label="Close menu">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    </div>

    <div class="mobile-sidebar-content">
        @if($isLoggedIn)
        <div class="mobile-nav-group-label">Main Menu</div>

        <!-- Dashboard Link -->
        @if(!$isSuperAdmin)
        <a href="{{url('/dashboard')}}" class="mobile-menu-item {{ request()->is('dashboard') ? 'active' : '' }}" title="Dashboard">
            <i class="bi bi-grid-1x2"></i>
            <span>Dashboard</span>
        </a>
        @endif

        <!-- TENANT SECTION - Only Super Admin -->
        @if($isSuperAdmin)
        <a href="{{route('tenant')}}" class="mobile-menu-item {{ request()->routeIs('tenant') ? 'active' : '' }}" title="Tenant Management">
            <i class="bi bi-building"></i>
            <span>Tenant Management</span>
        </a>
        @endif

        <!-- Dynamic sections based on tenant features and role -->
        @php
            $hubs = \App\Services\MenuBuilder::build();
        @endphp
        @if(!empty($hubs))
            <div class="mobile-nav-group-label mt-2">Workspace</div>
        @endif
        @foreach($hubs as $hub)
            @php
                $mobileHubActive = collect($hub['sections'] ?? [])->contains(function ($section) {
                    return collect($section['items'] ?? [])->contains(function ($item) {
                        return isset($item['route']) && request()->routeIs($item['route']);
                    }) || (isset($section['route']) && request()->routeIs($section['route']));
                });
            @endphp
            <div class="mobile-menu-section">
                <a class="mobile-menu-toggle {{ $mobileHubActive ? '' : 'collapsed' }}" data-bs-toggle="collapse" href="#mobileHub_{{ $hub['key'] }}" role="button" aria-expanded="{{ $mobileHubActive ? 'true' : 'false' }}" aria-controls="mobileHub_{{ $hub['key'] }}" title="{{ $hub['title'] }}">
                    <i class="{{ $hub['icon'] }}"></i>
                    <span>{{ $hub['title'] }}</span>
                    <i class="bi bi-chevron-down ms-auto mobile-chevron"></i>
                </a>
                <div class="collapse {{ $mobileHubActive ? 'show' : '' }}" id="mobileHub_{{ $hub['key'] }}">
                    <div class="mobile-sub-wrap">
                        @foreach($hub['sections'] as $section)
                            @if(isset($section['route']))
                                <a href="{{ route($section['route']) }}" class="mobile-menu-subitem {{ request()->routeIs($section['route']) ? 'active' : '' }}" title="{{ $section['title'] }}">
                                    <i class="{{ $section['icon'] }}"></i>
                                    <span>{{ $section['title'] }}</span>
                                </a>
                            @else
                                @php
                                    $mobileSectionActive = collect($section['items'] ?? [])->contains(function ($item) {
                                        return isset($item['route']) && request()->routeIs($item['route']);
                                    });
                                @endphp
                                <div class="mobile-menu-subsection">
                                    <a class="mobile-menu-toggle mobile-sub-toggle {{ $mobileSectionActive ? '' : 'collapsed' }}" data-bs-toggle="collapse" href="#mobileMenu_{{ $section['key'] }}" role="button" aria-expanded="{{ $mobileSectionActive ? 'true' : 'false' }}" aria-controls="mobileMenu_{{ $section['key'] }}" title="{{ $section['title'] }}">
                                        <i class="{{ $section['icon'] }}"></i>
                                        <span>{{ $section['title'] }}</span>
                                        <i class="bi bi-chevron-down ms-auto mobile-chevron"></i>
                                    </a>
                                    <div class="collapse {{ $mobileSectionActive ? 'show' : '' }}" id="mobileMenu_{{ $section['key'] }}">
                                        <div class="mobile-leaf-wrap">
                                            @foreach($section['items'] as $item)
                                                <a href="{{ route($item['route']) }}" class="mobile-menu-subitem mobile-leaf-item {{ isset($item['route']) && request()->routeIs($item['route']) ? 'active' : '' }}" title="{{ $item['tooltip'] ?? $item['title'] }}">
                                                    <i class="{{ $item['icon'] }}"></i>
                                                    <span>{{ $item['title'] }}</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach

        @endif
    </div>

    @if($isLoggedIn)
    <div class="mobile-sidebar-footer">
        <form method="POST" action="{{ route($isSuperAdmin ? 'superadmin.logout' : 'logout') }}" class="m-0">
            @csrf
            <button type="submit" class="mobile-logout-row">
                <i class="bi bi-box-arrow-left"></i>
                <span>Logout</span>
            </button>
        </form>

        <div class="mobile-user-card">
            <div class="mobile-user-avatar">
                @if($mobileEmployee && $mobileEmployee->profile_picture)
                    <img src="{{ route('profile.picture', $mobileEmployee->id) }}?v={{ optional($mobileEmployee->updated_at)->timestamp ?? 1 }}" alt="{{ $mobileDisplayName }}" onerror="this.onerror=null;this.src='{{ asset('img/avatar.png') }}';">
                @else
                    <img src="{{ asset('img/avatar.png') }}" alt="{{ $mobileDisplayName }}">
                @endif
            </div>
            <div class="mobile-user-meta">
                <span class="mobile-user-name">{{ $mobileDisplayName }}</span>
                <span class="mobile-user-role">{{ $mobileRoleLabel }}</span>
            </div>
            @if(!$isSuperAdmin)
            <a href="{{ route('profile.index') }}" class="mobile-user-settings" title="My Profile">
                <i class="bi bi-gear"></i>
            </a>
            @endif
        </div>
    </div>
    @endif
</div>

<style>
/* Mobile Header Bar */
.mobile-header-bar {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 60px;
    background: white;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 15px;
    z-index: 1045;
}

.mobile-header-logo img {
    height: 28px;
    max-width: 150px;
    object-fit: contain;
}

/* Push content down on mobile */
@media (max-width: 768px) {
    .main {
        padding-top: 75px !important;
    }
}

/* Mobile Menu Button Styles - Adapted for Header */
.mobile-menu-button {
    /* Previously fixed, now static/relative within flex container */
    position: relative;
    z-index: auto;
    transition: opacity 0.3s ease;
}

.mobile-menu-button.hidden {
    opacity: 0;
    pointer-events: none;
}

.mobile-toggle-btn {
    background: none;
    border: none;
    padding: 10px;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.mobile-toggle-btn:hover {
    transform: scale(1.1);
}

/* Hamburger Lines */
.hamburger-line {
    width: 20px;
    height: 2px;
    background-color: black;
    margin: 2px 0;
    transition: all 0.3s ease;
    border-radius: 1px;
}

/* Toggle Animation */
.mobile-toggle-btn.active .hamburger-line:nth-child(1) {
    transform: rotate(45deg) translate(3px, 3px);
}

.mobile-toggle-btn.active .hamburger-line:nth-child(2) {
    opacity: 0;
    transform: scaleX(0);
}

.mobile-toggle-btn.active .hamburger-line:nth-child(3) {
    transform: rotate(-45deg) translate(3px, -3px);
}

/* Mobile Floating Glass Sidebar Styles */
.mobile-sidebar {
    position: fixed;
    top: 12px;
    bottom: 12px;
    left: -340px;
    width: calc(100vw - 56px);
    max-width: 300px;
    height: calc(100dvh - 24px);
    display: flex;
    flex-direction: column;
    background: rgba(244, 245, 252, 0.88);
    -webkit-backdrop-filter: blur(22px) saturate(160%);
    backdrop-filter: blur(22px) saturate(160%);
    border: 1.5px solid rgba(255, 255, 255, 0.8);
    border-radius: 26px;
    z-index: 1055;
    transition: left 0.32s cubic-bezier(0.22, 1, 0.36, 1);
    box-shadow: 0 24px 50px rgba(15, 23, 42, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.95);
    overflow: hidden;
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
}

.mobile-sidebar.show {
    left: 12px;
}

.mobile-sidebar-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 23, 42, 0.38);
    -webkit-backdrop-filter: blur(4px);
    backdrop-filter: blur(4px);
    z-index: 1050;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.28s ease-in-out, visibility 0.28s ease-in-out;
}

.mobile-sidebar-overlay.show {
    opacity: 1;
    visibility: visible;
}

.mobile-sidebar-header {
    padding: 18px 16px 12px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.55);
    background: transparent;
    flex-shrink: 0;
}

.mobile-brand-lockup {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
}

.mobile-brand-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 3px 10px rgba(15, 23, 42, 0.08);
    flex-shrink: 0;
}

.mobile-brand-avatar img {
    width: 24px;
    height: 24px;
    object-fit: contain;
}

.mobile-brand-meta {
    display: flex;
    flex-direction: column;
    line-height: 1.2;
}

.mobile-brand-title {
    font-size: 15px;
    font-weight: 700;
    color: #1D1E20;
    letter-spacing: -0.02em;
}

.mobile-brand-sub {
    font-size: 12.5px;
    font-weight: 600;
    color: #1D74F9;
}

.btn-close-mobile {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.92);
    border: 1px solid rgba(226, 232, 240, 0.8);
    color: #4A4D5A;
    font-size: 0.85rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
    transition: transform 0.15s ease, background-color 0.15s ease;
    flex-shrink: 0;
}

.btn-close-mobile:hover {
    background: #FFFFFF;
    color: #1D1E20;
}

.mobile-sidebar-content {
    padding: 8px 14px 12px;
    flex: 1;
    overflow-y: auto;
    scrollbar-width: none;
}

.mobile-sidebar-content::-webkit-scrollbar {
    display: none;
}

.mobile-nav-group-label {
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #7E8494;
    padding: 8px 10px 4px;
}

.mobile-menu-item,
.mobile-menu-toggle {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 10px 14px;
    color: #272932;
    text-decoration: none;
    border: none;
    background: transparent;
    border-radius: 14px;
    width: 100%;
    text-align: left;
    font-size: 14px;
    font-weight: 500;
    transition: background-color 0.18s ease, color 0.18s ease, box-shadow 0.18s ease;
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
}

.mobile-menu-item i,
.mobile-menu-toggle i:first-child {
    font-size: 16px;
    color: #4A4D5A;
    width: 19px;
    text-align: center;
    flex-shrink: 0;
}

.mobile-chevron {
    font-size: 11px;
    color: #6D7081;
    transition: transform 0.2s ease;
}

.mobile-menu-toggle[aria-expanded="true"] .mobile-chevron {
    transform: rotate(180deg);
}

.mobile-menu-item:hover,
.mobile-menu-toggle:hover,
.mobile-menu-toggle[aria-expanded="true"] {
    background-color: rgba(255, 255, 255, 0.65);
    color: #1D1E20;
    text-decoration: none;
}

.mobile-menu-item.active,
.mobile-menu-item.active:hover,
.mobile-menu-subitem.active,
.mobile-menu-subitem.active:hover {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important;
    color: #FFFFFF !important;
    font-weight: 600 !important;
    box-shadow: 0 8px 20px rgba(29, 116, 249, 0.26);
}

.mobile-menu-item.active i,
.mobile-menu-subitem.active i {
    color: #FFFFFF !important;
}

.mobile-menu-section {
    margin-bottom: 3px;
}

.mobile-sub-wrap {
    margin: 4px 0 6px 14px;
    padding-left: 10px;
    border-left: 1.5px solid rgba(148, 163, 184, 0.35);
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.mobile-leaf-wrap {
    margin: 2px 0 4px 12px;
    padding-left: 10px;
    border-left: 1.5px solid rgba(148, 163, 184, 0.28);
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.mobile-menu-subitem {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 12px;
    color: #363840;
    text-decoration: none;
    border-radius: 12px;
    font-size: 13.5px;
    font-weight: 500;
    transition: background-color 0.16s ease, color 0.16s ease;
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
}

.mobile-sub-toggle {
    padding: 8px 12px;
    font-size: 13.5px;
}

.mobile-menu-subitem:hover {
    background-color: rgba(255, 255, 255, 0.65);
    color: #1D1E20;
    text-decoration: none;
}

.mobile-sidebar-footer {
    padding: 6px 14px 14px;
    border-top: 1px solid rgba(255, 255, 255, 0.55);
    flex-shrink: 0;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.mobile-logout-row {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 12px;
    border: none;
    background: transparent;
    border-radius: 12px;
    color: #4A4D5A;
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.15s ease, color 0.15s ease;
}

.mobile-logout-row:hover {
    background: rgba(254, 242, 242, 0.85);
    color: #DC2626;
}

.mobile-user-card {
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(255, 255, 255, 0.92);
    border: 1px solid rgba(255, 255, 255, 0.95);
    border-radius: 18px;
    padding: 9px 12px;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
}

.mobile-user-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    overflow: hidden;
    flex-shrink: 0;
    background: #EFF6FF;
}

.mobile-user-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.mobile-user-meta {
    display: flex;
    flex-direction: column;
    min-width: 0;
    flex: 1;
    line-height: 1.25;
}

.mobile-user-name {
    font-size: 13px;
    font-weight: 700;
    color: #1D1E20;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.mobile-user-role {
    font-size: 11px;
    font-weight: 600;
    color: #1D74F9;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.mobile-user-settings {
    width: 32px;
    height: 32px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #6D7081;
    text-decoration: none;
    transition: background-color 0.15s ease, color 0.15s ease;
    flex-shrink: 0;
}

.mobile-user-settings:hover {
    background: #F1F2F8;
    color: #1D1E20;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const closeMobileSidebar = document.getElementById('closeMobileSidebar');
    const mobileSidebar = document.getElementById('mobileSidebar');
    const mobileSidebarOverlay = document.getElementById('mobileSidebarOverlay');

    // Toggle sidebar
    mobileMenuToggle.addEventListener('click', function() {
        if (mobileSidebar.classList.contains('show')) {
            // Close sidebar
            closeSidebar();
        } else {
            // Open sidebar
            openSidebar();
        }
    });

    // Open sidebar
    function openSidebar() {
        mobileSidebar.classList.add('show');
        mobileSidebarOverlay.classList.add('show');
        mobileMenuToggle.classList.add('active');
        mobileMenuToggle.parentElement.classList.add('hidden'); // Hide button
        document.body.style.overflow = 'hidden'; // Prevent body scroll
    }

    // Close sidebar
    function closeSidebar() {
        mobileSidebar.classList.remove('show');
        mobileSidebarOverlay.classList.remove('show');
        mobileMenuToggle.classList.remove('active');
        mobileMenuToggle.parentElement.classList.remove('hidden'); // Show button
        document.body.style.overflow = ''; // Restore body scroll
    }

    closeMobileSidebar.addEventListener('click', closeSidebar);
    mobileSidebarOverlay.addEventListener('click', closeSidebar);

    // Close sidebar when clicking on menu items (optional)
    document.querySelectorAll('.mobile-menu-item, .mobile-menu-subitem').forEach(item => {
        item.addEventListener('click', function() {
            setTimeout(closeSidebar, 150); // Small delay for better UX
        });
    });

    // Close sidebar on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && mobileSidebar.classList.contains('show')) {
            closeSidebar();
        }
    });
});
</script>
