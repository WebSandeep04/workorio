@php
    $lmsUser = auth()->check()
        ? auth()->user()
        : (session('user_id') ? \App\Models\User::find(session('user_id')) : null);

    $isFullAccess = $lmsUser && in_array((int) ($lmsUser->role_id ?? 0), [1, 3], true);
    $hasPerm = function (array $keys) use ($lmsUser, $isFullAccess): bool {
        if ($isFullAccess) {
            return true;
        }
        if (!$lmsUser || !method_exists($lmsUser, 'hasPermission')) {
            return true;
        }
        foreach ($keys as $key) {
            if ($lmsUser->hasPermission($key)) {
                return true;
            }
        }
        return false;
    };

    $lmsTabs = [
        [
            'label' => 'All Data',
            'route' => 'alldata',
            'icon'  => 'bi-collection',
            'show'  => $hasPerm(['sales.all_data', 'sales.alldata', 'alldata.view']),
        ],
        [
            'label' => 'My Leads',
            'route' => 'myleads',
            'icon'  => 'bi-person',
            'show'  => $hasPerm(['sales.my_leads', 'sales.myleads', 'myleads.view']),
        ],
        [
            'label' => 'Team Leads',
            'route' => 'teamleads',
            'icon'  => 'bi-people',
            'show'  => $hasPerm(['sales.team_leads', 'sales.teamleads', 'teamleads.view']),
        ],
        [
            'label' => 'Assigned Leads',
            'route' => 'assignedleads',
            'icon'  => 'bi-person-check',
            'show'  => $hasPerm(['sales.assigned_leads', 'sales.assignedleads', 'assignedleads.view']),
        ],
        [
            'label' => 'Follow Up',
            'route' => 'followup',
            'icon'  => 'bi-bell',
            'show'  => $hasPerm(['sales.followup', 'followup.view']),
        ],
    ];
@endphp

<div class="lms-ws-tabs">
    @foreach($lmsTabs as $tab)
        @if($tab['show'] && Route::has($tab['route']))
            @php $isActive = request()->routeIs($tab['route']); @endphp
            <a href="{{ route($tab['route']) }}"
               class="lms-ws-tab text-decoration-none {{ $isActive ? 'active' : '' }}">
                <i class="bi {{ $tab['icon'] }}"></i>
                <span>{{ $tab['label'] }}</span>
            </a>
        @endif
    @endforeach
</div>
