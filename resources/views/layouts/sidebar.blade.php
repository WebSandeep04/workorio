<aside class="sidebar position-fixed" id="sidebar">
    <div class="sidebar-inner">
        <div class="sidebar-header-brand">
            <a href="{{ url('/dashboard') }}" class="brand-workspace-card text-decoration-none">
                <div class="brand-avatar-box">
                    <img src="{{ asset('img/w.png') }}" alt="Workorio" class="brand-avatar-img">
                </div>
                <div class="brand-workspace-info">
                    <span class="workspace-name">Workorio</span>
                    <span class="workspace-sub">CRM &amp; Workspace</span>
                </div>
            </a>
        </div>

        <div class="sidebar-search-wrap" id="sidebarSearchWrap">
            <button type="button" class="sidebar-search-collapsed-btn" id="sidebarSearchExpandBtn" title="Search menu" aria-label="Search menu">
                <i class="bi bi-search"></i>
            </button>
            <div class="sidebar-search-box">
                <i class="bi bi-search sidebar-search-icon" aria-hidden="true"></i>
                <input type="text"
                       id="sidebarMenuSearch"
                       class="sidebar-search-input"
                       placeholder="Search"
                       autocomplete="off"
                       aria-label="Search sidebar menu">
                <button type="button" class="sidebar-search-clear" id="sidebarSearchClear" aria-label="Clear search" style="display:none;">
                    <svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 4l8 8M12 4l-8 8"/></svg>
                </button>
            </div>
        </div>

        @php
            $connectionName = \Illuminate\Support\Facades\DB::getDefaultConnection();
            $isMasterConnection = $connectionName === 'mysql';
            $isLoggedIn = auth()->check();
            $user = auth()->user();
            $resolvedRole = null;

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

            if ($isLoggedIn && $user && !$isMasterConnection) {
                $resolvedRole = $user->role;

                if ($resolvedRole instanceof \Illuminate\Database\Eloquent\Relations\BelongsTo) {
                    $resolvedRole = $resolvedRole->getResults();
                }

                if (!$resolvedRole && $user->role_id) {
                    $resolvedRole = \App\Models\Role::find($user->role_id);
                }
            }

            $roleId = $isLoggedIn ? ($user->role_id ?? null) : null;
            $roleName = $resolvedRole->role_name ?? null;
            $displayName = $isLoggedIn ? ($user->name ?? ($user->email ?? 'User')) : 'Guest';
            $initials = strtoupper(
                \Illuminate\Support\Str::of($displayName)
                    ->replaceMatches('/[^A-Za-z]/', '')
                    ->substr(0, 1)
                    ->value() ?: 'U'
            );
            $roleLabel = $roleName ?: ($roleId == 3 ? 'Super Admin' : 'Team Member');

            $isSuperAdmin = $isLoggedIn &&
                           $roleId == 3 &&
                           $isMasterConnection;
        @endphp
        <div class="side-items" id="sidebarNavAccordion">
            @if($isLoggedIn && !$isSuperAdmin)
                <div class="menu-group sidebar-primary-group">
                    <a href="{{ url('/dashboard') }}" class="sidebar-nav-item {{ request()->is('dashboard') ? 'active' : '' }}" data-nav-label="Dashboard" title="Dashboard">
                        <i class="bi bi-grid-1x2 nav-icon"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </div>
            @endif

            @if($isSuperAdmin)
                <div class="menu-group sidebar-primary-group">
                    <div class="group-label">Super Admin</div>
                    <a href="{{ route('tenant') }}" class="sidebar-nav-item {{ request()->routeIs('tenant') ? 'active' : '' }}" data-nav-label="Tenant Management" title="Tenant Management">
                        <i class="bi bi-people nav-icon"></i>
                        <span class="nav-text">Tenant Management</span>
                    </a>
                </div>
            @endif

            @php
                $hubs = \App\Services\MenuBuilder::build();
                $hubIcons = [
                    'sales_hub' => 'bi-shop',
                    'workforce' => 'bi-people',
                    'whatsapp_management' => 'bi-whatsapp',
                    'software_setup' => 'bi-gear',
                ];
            @endphp
            @foreach($hubs as $hub)
                @php
                    $hubHasActive = collect($hub['sections'] ?? [])->contains(function ($section) {
                        return collect($section['items'] ?? [])->contains(function ($item) {
                            return isset($item['route']) && request()->routeIs($item['route']);
                        }) || (isset($section['route']) && request()->routeIs($section['route']));
                    });
                    $hubIconClass = $hubIcons[$hub['key'] ?? ''] ?? ($hub['icon'] ?? 'bi-folder');
                    if (!str_contains($hubIconClass, 'bi ')) {
                        $hubIconClass = 'bi ' . $hubIconClass;
                    }
                @endphp
                <div class="menu-group hub-group-accordion" data-hub-label="{{ $hub['title'] }}">
                    <button class="hub-header-trigger d-flex align-items-center justify-content-between w-100 {{ $hubHasActive ? '' : 'collapsed' }}"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#hub_{{ $hub['key'] }}"
                            aria-expanded="{{ $hubHasActive ? 'true' : 'false' }}"
                            aria-controls="hub_{{ $hub['key'] }}"
                            title="{{ $hub['title'] }}">
                        <span class="hub-trigger-left">
                            <i class="{{ $hubIconClass }} hub-icon"></i>
                            <span class="group-label">{{ $hub['title'] }}</span>
                        </span>
                        <i class="bi bi-chevron-right hub-chevron"></i>
                    </button>

                    <div class="collapse hub-collapse-body {{ $hubHasActive ? 'show' : '' }}"
                         id="hub_{{ $hub['key'] }}"
                         data-bs-parent="#sidebarNavAccordion">
                        <div class="hub-nav-list">
                            @foreach($hub['sections'] as $section)
                                @if(isset($section['route']))
                                    @php
                                        $secActive = request()->routeIs($section['route']);
                                    @endphp
                                    <a href="{{ route($section['route']) }}"
                                       class="sidebar-nav-item {{ $secActive ? 'active' : '' }}"
                                       data-nav-label="{{ $section['title'] }}"
                                       title="{{ $section['title'] }}">
                                        <i class="{{ $section['icon'] }} nav-icon"></i>
                                        <span class="nav-text">{{ $section['title'] }}</span>
                                    </a>
                                @else
                                    @php
                                        $sectionHasActive = collect($section['items'] ?? [])->contains(function ($item) {
                                            return isset($item['route']) && request()->routeIs($item['route']);
                                        });
                                    @endphp
                                    <div class="menu-subsection menu-accordion" data-section-label="{{ $section['title'] }}">
                                        <button class="sidebar-nav-item sidebar-collapse-trigger {{ $sectionHasActive ? 'active-parent' : 'collapsed' }}"
                                                type="button"
                                                data-section-key="{{ $section['key'] }}"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#menu_{{ $section['key'] }}"
                                                aria-expanded="{{ $sectionHasActive ? 'true' : 'false' }}"
                                                aria-controls="menu_{{ $section['key'] }}"
                                                title="{{ $section['title'] }}">
                                            <i class="{{ $section['icon'] }} nav-icon"></i>
                                            <span class="nav-text">{{ $section['title'] }}</span>
                                            <i class="bi bi-chevron-right chevron-icon"></i>
                                        </button>
                                        <div class="collapse sub-nav-collapse {{ $sectionHasActive ? 'show' : '' }}"
                                             id="menu_{{ $section['key'] }}">
                                            <div class="sub-nav-list">
                                                @foreach($section['items'] as $item)
                                                    @php
                                                        $itemActive = isset($item['route']) && request()->routeIs($item['route']);
                                                    @endphp
                                                    <a href="{{ route($item['route']) }}"
                                                       class="sub-nav-item {{ $itemActive ? 'active' : '' }}"
                                                       data-nav-label="{{ $item['title'] }}"
                                                       title="{{ $item['tooltip'] ?? $item['title'] }}">
                                                        <span class="sub-nav-dot"></span>
                                                        <span class="sub-nav-text">{{ $item['title'] }}</span>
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

            <div class="sidebar-search-empty" id="sidebarSearchEmpty" style="display:none;">
                <i class="bi bi-search"></i>
                <span>No menu items found</span>
            </div>
        </div>

        @if($isLoggedIn)
            @php
                $sidebarLogoutRoute = $isSuperAdmin ? 'superadmin.logout' : 'logout';
                $sidebarEmail = $user->email ?? ($roleLabel ?? '');
                $sidebarEmployee = null;
                if (!$isMasterConnection && $user) {
                    $sidebarEmployee = $user->employee;
                    if (!$sidebarEmployee && !empty($user->email)) {
                        $sidebarEmployee = \App\Models\Employee::where('email', $user->email)->first();
                    }
                }
            @endphp
            <div class="sidebar-footer-user position-relative dropend">
                <button class="user-profile-button"
                        type="button"
                        id="sidebarUserMenuBtn"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                    <div class="user-avatar-wrap">
                        @if($sidebarEmployee && $sidebarEmployee->profile_picture)
                            <img src="{{ route('profile.picture', $sidebarEmployee->id) }}?v={{ optional($sidebarEmployee->updated_at)->timestamp ?? 1 }}" alt="{{ $displayName }}" class="user-avatar-img">
                        @else
                            <img src="{{ asset('img/avatar.png') }}" alt="{{ $displayName }}" class="user-avatar-img">
                        @endif
                    </div>
                    <div class="user-info-meta">
                        <span class="user-display-name">{{ $displayName }}</span>
                        <span class="user-display-email">{{ $sidebarEmail }}</span>
                    </div>
                    <i class="bi bi-three-dots-vertical user-more-icon"></i>
                </button>
                <ul class="dropdown-menu modern-user-dropdown" aria-labelledby="sidebarUserMenuBtn">
                    <li class="dropdown-header-info">
                        <div class="fw-semibold text-dark" style="font-size: 13px;">{{ $displayName }}</div>
                        <div class="text-muted" style="font-size: 11.5px;">{{ $roleLabel }}</div>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    @if(!$isSuperAdmin)
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('profile.index') }}">
                                <i class="bi bi-person"></i>
                                <span>My Profile</span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('profile.change-password') }}">
                                <i class="bi bi-shield-lock"></i>
                                <span>Change Password</span>
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                    @endif
                    <li>
                        <form method="POST" action="{{ route($sidebarLogoutRoute) }}" class="m-0">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 w-100">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        @endif

    </div>
</aside>
<script>
(function () {
    try {
        var sb = document.getElementById('sidebar');
        if (sb && document.documentElement.classList.contains('wk-sb-collapsed')) {
            sb.classList.add('collapsed');
        }
        var nav = document.getElementById('sidebarNavAccordion');
        var saved = sessionStorage.getItem('wk_sb_scroll');
        if (nav && saved !== null) {
            nav.scrollTop = parseInt(saved, 10) || 0;
        }
    } catch (e) {}
})();
</script>

