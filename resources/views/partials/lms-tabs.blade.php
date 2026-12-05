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
            'show'  => $hasPerm(['sales.all_data', 'sales.alldata', 'alldata.view']),
        ],
        [
            'label' => 'My Leads',
            'route' => 'myleads',
            'show'  => $hasPerm(['sales.my_leads', 'sales.myleads', 'myleads.view']),
        ],
        [
            'label' => 'Team Leads',
            'route' => 'teamleads',
            'show'  => $hasPerm(['sales.team_leads', 'sales.teamleads', 'teamleads.view']),
        ],
        [
            'label' => 'Assigned Leads',
            'route' => 'assignedleads',
            'show'  => $hasPerm(['sales.assigned_leads', 'sales.assignedleads', 'assignedleads.view']),
        ],
        [
            'label' => 'Follow Up',
            'route' => 'followup',
            'show'  => $hasPerm(['sales.followup', 'followup.view']),
        ],
    ];
@endphp

<div class="d-flex flex-wrap gap-2 mb-3 pb-2 border-bottom" style="border-color: #e2e8f0 !important;">
    @foreach($lmsTabs as $tab)
        @if($tab['show'] && Route::has($tab['route']))
            @php $isActive = request()->routeIs($tab['route']); @endphp
            <a href="{{ route($tab['route']) }}"
               class="btn btn-sm {{ $isActive ? 'btn-primary' : 'btn-outline-secondary bg-white text-dark border' }}"
               style="border-radius: 6px; font-weight: 600; font-size: 12px; {{ $isActive ? 'background:#434AFA;border-color:#434AFA;' : '' }}">
                {{ $tab['label'] }}
            </a>
        @endif
    @endforeach
</div>
