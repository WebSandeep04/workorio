@php
  $user = auth()->user() ?? (session()->has('user_id') ? \App\Models\User::find(session('user_id')) : null);
  $roleName = ($user && isset($user->role)) ? ($user->role->role_name ?? '') : '';
  $isAdmin = ($roleName === 'admin' || (isset($user->role_id) && $user->role_id == 1));

  $canAccess = function($perm, $condition = null) use ($user, $isAdmin) {
    if (!$user) return true;
    if ($isAdmin) return true;
    if ($condition === 'has_subordinates') {
      if (!method_exists($user, 'subordinates') || $user->subordinates()->count() <= 0) return false;
    }
    if ($condition === 'is_manager') {
      if (!isset($user->is_manager) || $user->is_manager != 1) return false;
    }
    if (method_exists($user, 'hasPermission')) {
      return $user->hasPermission($perm);
    }
    return true;
  };
@endphp

<div class="lms-calling-header mb-3" style="font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;">
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
      <h2 style="font-size: 21px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span>Tele Calling</span>
        <span style="background: linear-gradient(135deg, #1D74F9, #A811F7); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Workspace</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Manage call outreach pipelines, customer interactions, followups, and team conversions.</p>
    </div>
  </div>

  <!-- Dashboard-Style Segmented Scope Switcher Bar -->
  <div class="lms-sub-bar" style="margin-bottom: 0;">
    <div class="dash-scope-tabs" style="display: inline-flex; align-items: center; gap: 3px; background: #EAEFF9; border: 1px solid #D6E0F5; border-radius: 12px; padding: 4px; flex-wrap: wrap;">
      @if($canAccess('sales.calling.all'))
      <a href="{{ route('calling.all') }}" class="dash-scope-tab {{ request()->routeIs('calling.all*') ? 'act' : '' }}">
        <i class="bi bi-collection"></i> All Calls
      </a>
      @endif

      @if($canAccess('sales.calling.list'))
      <a href="{{ route('calling.list.index') }}" class="dash-scope-tab {{ request()->routeIs('calling.list*') ? 'act' : '' }}">
        <i class="bi bi-list-task"></i> List
      </a>
      @endif

      @if($canAccess('sales.calling'))
      <a href="{{ route('calling') }}" class="dash-scope-tab {{ request()->routeIs('calling') && !request()->routeIs('calling.*') ? 'act' : '' }}">
        <i class="bi bi-megaphone"></i> Campaign
      </a>
      @endif

      @if($canAccess('sales.calling.lock'))
      <a href="{{ route('calling.lock') }}" class="dash-scope-tab {{ request()->routeIs('calling.lock*') ? 'act' : '' }}">
        <i class="bi bi-lock"></i> Lock Calling
      </a>
      @endif

      @if($canAccess('sales.calling.my'))
      <a href="{{ route('calling.my') }}" class="dash-scope-tab {{ request()->routeIs('calling.my*') ? 'act' : '' }}">
        <i class="bi bi-person"></i> My Calls
      </a>
      @endif

      @if($canAccess('sales.calling.todays'))
      <a href="{{ route('calling.todays') }}" class="dash-scope-tab {{ request()->routeIs('calling.todays*') || request()->routeIs('todays-calling') ? 'act' : '' }}">
        <i class="bi bi-calendar-date"></i> Today's Calls
      </a>
      @endif

      @if($canAccess('sales.calling.team', 'has_subordinates'))
      <a href="{{ route('calling.team') }}" class="dash-scope-tab {{ request()->routeIs('calling.team*') ? 'act' : '' }}">
        <i class="bi bi-people"></i> Team Calls
      </a>
      @endif

      @if($canAccess('sales.calling.assigned', 'is_manager'))
      <a href="{{ route('calling.assigned') }}" class="dash-scope-tab {{ request()->routeIs('calling.assigned*') ? 'act' : '' }}">
        <i class="bi bi-person-check"></i> Assigned Calls
      </a>
      @endif

      @if($canAccess('sales.calling.converted'))
      <a href="{{ route('calling.converted') }}" class="dash-scope-tab {{ request()->routeIs('calling.converted*') ? 'act' : '' }}">
        <i class="bi bi-stars"></i> Converted Calls
      </a>
      @endif

      @if($canAccess('sales.calling.junk'))
      <a href="{{ route('calling.junk') }}" class="dash-scope-tab {{ request()->routeIs('calling.junk*') ? 'act' : '' }}">
        <i class="bi bi-trash"></i> Junk Calls
      </a>
      @endif
    </div>
  </div>
</div>

<style>
.dash-scope-tab {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 7px 16px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  color: #525563;
  text-decoration: none !important;
  transition: all 0.2s ease;
  white-space: nowrap;
  line-height: 1.3;
}
.dash-scope-tab:hover:not(.act) {
  color: #0F172A;
  background: rgba(255, 255, 255, 0.7);
}
.dash-scope-tab.act {
  background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important;
  color: #FFFFFF !important;
  font-weight: 700 !important;
  box-shadow: 0 2px 8px rgba(29, 116, 249, 0.32) !important;
}
</style>
