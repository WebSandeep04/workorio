@extends('layouts.app')

@section('title', 'Employee Live Tracking')
@section('page_title', 'Employee Live Tracking')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ time() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  .tracking-workspace,
  .lms-top-bar,
  .modal {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
  }

  .tracking-workspace {
    padding: 0 1.25rem 1.5rem;
  }

  /* ── KPI Summary Cards ── */
  .sm-kpi-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 12px;
    margin-bottom: 14px;
  }
  .sm-kpi-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 13px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
  }
  .sm-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.05);
    border-color: #CBD5E1;
  }
  .sm-kpi-card.is-selected {
    border-color: #1D74F9;
    box-shadow: 0 0 0 2px rgba(29, 116, 249, 0.14);
  }
  .sm-kpi-icon {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
  }

  /* ── Sidebar Directory Panel ── */
  .tracking-sidebar {
    background: #FFFFFF;
    border-radius: 14px;
    border: 1px solid #E2E8F0;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    height: calc(100vh - 250px);
    min-height: 520px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
  }

  .tracking-sidebar-header {
    padding: 14px;
    border-bottom: 1px solid #E2E8F0;
    background: #FFFFFF;
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  .sidebar-date-label {
    font-size: 10.5px;
    font-weight: 700;
    color: #64748B;
    margin-bottom: 4px;
    display: block;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .sidebar-date-input {
    width: 100%;
    height: 36px;
    padding: 0 10px;
    border: 1px solid #E2E8F0;
    border-radius: 9px;
    font-size: 12.5px;
    font-weight: 600;
    color: #1E293B;
    background: #F8FAFD;
    outline: none;
    transition: border-color 0.15s ease, background 0.15s ease;
  }
  .sidebar-date-input:focus {
    background: #FFFFFF;
    border-color: #1D74F9;
    box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.12);
  }

  .sidebar-search-wrapper {
    position: relative;
    width: 100%;
  }
  .sidebar-search-wrapper i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #94A3B8;
    font-size: 13.5px;
    pointer-events: none;
  }
  .sidebar-search-input {
    width: 100%;
    height: 36px;
    padding: 0 12px 0 34px;
    border: 1px solid #E2E8F0;
    border-radius: 9px;
    font-size: 12.5px;
    color: #0F172A;
    background: #F8FAFD;
    outline: none;
    transition: all 0.15s ease;
  }
  .sidebar-search-input:focus {
    background: #FFFFFF;
    border-color: #1D74F9;
    box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.12);
  }

  /* Quick Status Filter Pills */
  .trk-filter-pills {
    display: flex;
    align-items: center;
    gap: 5px;
    flex-wrap: wrap;
  }
  .trk-filter-pill {
    border: 1px solid #E2E8F0;
    background: #F8FAFC;
    color: #64748B;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 999px;
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .trk-filter-pill:hover {
    border-color: #CBD5E1;
    color: #0F172A;
  }
  .trk-filter-pill.active {
    background: #EFF6FF;
    color: #1D74F9;
    border-color: #93C5FD;
  }

  /* Employee List */
  .employee-list {
    flex: 1;
    overflow-y: auto;
    padding: 10px;
    background: #F8FAFD;
  }
  .employee-list::-webkit-scrollbar {
    width: 5px;
  }
  .employee-list::-webkit-scrollbar-track {
    background: #F8FAFD;
  }
  .employee-list::-webkit-scrollbar-thumb {
    background: #CBD5E1;
    border-radius: 999px;
  }

  .employee-card {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 11px;
    border-radius: 10px;
    border: 1px solid #E2E8F0;
    cursor: pointer;
    margin-bottom: 8px;
    transition: all 0.18s ease;
    background: #FFFFFF;
  }
  .employee-card:hover {
    border-color: #CBD5E1;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
  }
  .employee-card.active {
    background: #EFF6FF;
    border-color: #93C5FD;
    box-shadow: 0 4px 12px rgba(29, 116, 249, 0.08);
  }

  .employee-avatar-wrapper {
    position: relative;
    width: 38px;
    height: 38px;
    flex-shrink: 0;
  }
  .employee-avatar {
    width: 100%;
    height: 100%;
    border-radius: 10px;
    object-fit: cover;
    background: linear-gradient(135deg, rgba(29, 116, 249, 0.12), rgba(168, 17, 247, 0.12));
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 13px;
    color: #1D74F9;
    border: 1px solid rgba(29, 116, 249, 0.2);
  }

  .status-indicator {
    position: absolute;
    bottom: -2px;
    right: -2px;
    width: 11px;
    height: 11px;
    border-radius: 50%;
    border: 2px solid #FFFFFF;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.15);
  }
  .status-dot-active { background-color: #10B981; }
  .status-dot-break { background-color: #F59E0B; }
  .status-dot-inactive { background-color: #94A3B8; }

  .employee-details {
    flex: 1;
    min-width: 0;
  }
  .employee-name {
    font-weight: 700;
    font-size: 13px;
    color: #0F172A;
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .employee-meta {
    font-size: 11px;
    color: #64748B;
    margin: 1px 0 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .employee-status-badge {
    font-size: 10px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 999px;
    text-transform: uppercase;
    display: inline-block;
    margin-top: 4px;
    letter-spacing: 0.3px;
  }
  .status-badge-active { background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0; }
  .status-badge-break { background: #FFFBEB; color: #B45309; border: 1px solid #FDE68A; }
  .status-badge-inactive { background: #F1F5F9; color: #475569; border: 1px solid #E2E8F0; }

  /* ── Map Workspace Card ── */
  .map-card {
    border-radius: 14px;
    border: 1px solid #E2E8F0;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    overflow: hidden;
    height: calc(100vh - 250px);
    min-height: 520px;
    position: relative;
    background: #FFFFFF;
  }

  .map-stats-overlay {
    position: absolute;
    top: 12px;
    right: 12px;
    background: rgba(255, 255, 255, 0.94);
    backdrop-filter: blur(10px);
    padding: 7px 14px;
    border-radius: 10px;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.1);
    z-index: 1050;
    border: 1px solid #E2E8F0;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    font-size: 11.5px;
    pointer-events: auto;
  }
  .map-stat-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-weight: 700;
    color: #334155;
  }
  .map-stat-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
  }

  /* Leaflet custom marker reset */
  .custom-tracking-leaflet-marker {
    background: transparent !important;
    border: none !important;
  }

  /* ── Details & Timeline Side Panel ── */
  #trackingDetailsPanel {
    width: 340px;
    min-width: 340px;
    overflow-y: auto;
    background: #F8FAFD;
    border-left: 1px solid #E2E8F0;
    z-index: 5;
    transition: all 0.3s ease;
  }
  .trk-metric-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
  }
  .trk-metric-box {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 9px;
    padding: 8px 10px;
  }
  .trk-metric-label {
    font-size: 10.5px;
    font-weight: 700;
    color: #64748B;
    text-transform: uppercase;
    letter-spacing: 0.4px;
  }
  .trk-metric-val {
    font-size: 15px;
    font-weight: 800;
    color: #0F172A;
    margin-top: 2px;
  }

  /* Vertical Timeline */
  .timeline-container {
    position: relative;
    padding-left: 22px;
    margin-top: 4px;
    border-left: 2px dashed #CBD5E1;
  }
  .timeline-item {
    position: relative;
    margin-bottom: 14px;
  }
  .timeline-item:last-child {
    margin-bottom: 0;
  }
  .timeline-dot {
    position: absolute;
    left: -29px;
    top: 4px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background-color: #1D74F9;
    border: 2px solid #FFFFFF;
    box-shadow: 0 0 0 4px rgba(29, 116, 249, 0.15);
  }
  .timeline-dot.stoppage {
    background-color: #F59E0B;
    box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.16);
  }
  .timeline-dot.start {
    background-color: #10B981;
    box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.16);
  }
  .timeline-dot.end {
    background-color: #EF4444;
    box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.16);
  }
  .timeline-content {
    background: #FFFFFF;
    padding: 10px 12px;
    border-radius: 10px;
    border: 1px solid #E2E8F0;
    box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03);
  }
  .timeline-time {
    font-size: 11px;
    font-weight: 700;
    color: #64748B;
    margin-bottom: 2px;
  }
  .timeline-title {
    font-size: 12.5px;
    font-weight: 700;
    color: #0F172A;
    margin: 0;
  }
  .timeline-meta {
    font-size: 10.5px;
    color: #64748B;
    margin-top: 3px;
  }

  /* ── Hostinger Modal Style ── */
  .proj-modal .modal-content {
    border-radius: 14px;
    border: 1px solid #E2E8F0;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.16);
  }
  .proj-modal .modal-header {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    color: #FFFFFF;
    padding: 14px 20px;
    border-bottom: none;
  }
  .proj-modal .modal-body {
    background: #F8FAFD;
    padding: 20px;
  }
  .proj-modal .modal-footer {
    background: #FFFFFF;
    border-top: 1px solid #E2E8F0;
    padding: 12px 20px;
  }
  .proj-modal .form-label {
    font-size: 12px;
    font-weight: 700;
    color: #475569;
    margin-bottom: 4px;
  }
  .proj-modal .form-control,
  .proj-modal .form-select {
    border-radius: 8px;
    border-color: #CBD5E1;
    font-size: 13px;
    padding: 7px 12px;
  }
  .proj-modal .form-control:focus,
  .proj-modal .form-select:focus {
    border-color: #1D74F9;
    box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.12);
  }

  @media (max-width: 991.98px) {
    .tracking-sidebar,
    .map-card {
      height: 540px;
      min-height: 460px;
    }
    #trackingDetailsPanel {
      position: absolute;
      right: 0;
      top: 0;
      bottom: 0;
      z-index: 1060;
      box-shadow: -8px 0 24px rgba(15, 23, 42, 0.12);
    }
  }
</style>
@endpush

@section('content')
<div class="container-fluid tracking-workspace">
  <!-- Hidden Compatible Fields for Backend Integration -->
  <input type="hidden" id="employee_id" value="">
  <input type="hidden" id="date" value="{{ date('Y-m-d') }}">

  <!-- Workspace Breadcrumb & Header Bar -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / Workforce</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #64748B; font-size: 12px; font-weight: 600;">Tracking</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Live</span>
        <span>Tracking</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Monitor real-time employee GPS positions, field routes, stoppages, and live punch status.</p>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <!-- Segmented Scope Switcher -->
      <div class="lms-ws-tabs">
        <a href="{{ route('tracking.index') }}" class="lms-ws-tab active" style="text-decoration: none;">
          <i class="bi bi-geo-alt-fill"></i>
          <span>Live Map</span>
        </a>
        <a href="{{ route('tracking.report') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-file-earmark-bar-graph"></i>
          <span>Tracking Report</span>
        </a>
      </div>

      <button type="button" id="btnRefreshTracking" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" style="height: 36px; border-radius: 9px; font-weight: 600; font-size: 12.5px; padding: 0 12px;">
        <i class="bi bi-arrow-clockwise"></i> Refresh
      </button>

      <button type="button" data-bs-toggle="modal" data-bs-target="#mapSettingsModal" class="btn btn-sm text-white fw-bold d-inline-flex align-items-center gap-1" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px; height: 36px; padding: 0 14px; font-size: 12.5px; box-shadow: 0 4px 12px rgba(29, 116, 249, 0.28); white-space: nowrap;">
        <i class="bi bi-sliders2"></i> Map API
      </button>
    </div>
  </div>

  <!-- Live KPI Summary Row -->
  <div class="sm-kpi-row">
    <div class="sm-kpi-card is-selected" data-status-filter="all" title="Show all tracked staff">
      <div class="sm-kpi-icon" style="background: #EFF6FF; color: #1D74F9;">
        <i class="bi bi-people-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Tracked Staff</div>
        <div style="font-size: 22px; font-weight: 800; color: #1D74F9; line-height: 1.2;">{{ $employees->count() }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">GPS tracking enabled</div>
      </div>
    </div>

    <div class="sm-kpi-card" data-status-filter="active" title="Filter active field staff">
      <div class="sm-kpi-icon" style="background: #ECFDF5; color: #059669;">
        <i class="bi bi-broadcast"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Active / Field</div>
        <div style="font-size: 22px; font-weight: 800; color: #059669; line-height: 1.2;" id="kpi-active-count">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Currently punched in</div>
      </div>
    </div>

    <div class="sm-kpi-card" data-status-filter="break" title="Filter staff on break">
      <div class="sm-kpi-icon" style="background: #FFFBEB; color: #D97706;">
        <i class="bi bi-cup-hot-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">On Break</div>
        <div style="font-size: 22px; font-weight: 800; color: #D97706; line-height: 1.2;" id="kpi-break-count">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Temporarily paused</div>
      </div>
    </div>

    <div class="sm-kpi-card" data-status-filter="inactive" title="Filter offline staff">
      <div class="sm-kpi-icon" style="background: #F1F5F9; color: #64748B;">
        <i class="bi bi-slash-circle"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Offline</div>
        <div style="font-size: 22px; font-weight: 800; color: #475569; line-height: 1.2;" id="kpi-inactive-count">{{ $employees->count() }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">No active session</div>
      </div>
    </div>
  </div>

  <!-- Split Workspace: Directory Sidebar + Map & Route Drawer -->
  <div class="row g-3">
    <!-- Vertical Employee Sidebar Panel -->
    <div class="col-12 col-md-4 col-lg-3">
      <div class="tracking-sidebar">
        <div class="tracking-sidebar-header">
          <div>
            <label for="sidebarDate" class="sidebar-date-label">Select Track Date</label>
            <input type="date" id="sidebarDate" class="sidebar-date-input" value="{{ date('Y-m-d') }}">
          </div>

          <div class="sidebar-search-wrapper">
            <i class="bi bi-search"></i>
            <input type="text" id="sidebarSearch" class="sidebar-search-input" placeholder="Search employee or role..." autocomplete="off">
          </div>

          <div class="trk-filter-pills">
            <button type="button" class="trk-filter-pill active" data-status-filter="all">All</button>
            <button type="button" class="trk-filter-pill" data-status-filter="active">Active</button>
            <button type="button" class="trk-filter-pill" data-status-filter="break">Break</button>
            <button type="button" class="trk-filter-pill" data-status-filter="inactive">Offline</button>
          </div>
        </div>

        <div class="employee-list" id="employeeListContainer">
          <!-- Reset Option (All Employees) -->
          <div class="employee-card active" data-emp-id="">
            <div class="employee-avatar-wrapper">
              <div class="employee-avatar" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); color: #FFFFFF; border: none;">
                <i class="bi bi-people-fill"></i>
              </div>
            </div>
            <div class="employee-details">
              <h6 class="employee-name">All Employees</h6>
              <p class="employee-meta">Display all active positions</p>
            </div>
          </div>

          <!-- Directory List -->
          @forelse($employees as $employee)
            @if(!empty($employee->is_tracking))
              @php
                $initials = collect(explode(' ', $employee->name))->map(fn($n) => mb_substr($n, 0, 1))->take(2)->join('') ?: 'E';
              @endphp
              <div class="employee-card" data-emp-id="{{ $employee->id }}" data-emp-status="inactive">
                <div class="employee-avatar-wrapper">
                  @if($employee->profile_picture)
                    <img src="{{ asset('storage/' . $employee->profile_picture) }}" class="employee-avatar" alt="{{ $employee->name }}" onerror="this.style.display='none'; document.getElementById('initials-{{ $employee->id }}').style.display='flex';">
                    <div class="employee-avatar" id="initials-{{ $employee->id }}" style="display: none;">{{ strtoupper($initials) }}</div>
                  @else
                    <div class="employee-avatar">{{ strtoupper($initials) }}</div>
                  @endif
                  <div class="status-indicator status-dot-inactive" id="dot-{{ $employee->id }}"></div>
                </div>
                <div class="employee-details">
                  <h6 class="employee-name" title="{{ $employee->name }}">{{ $employee->name }}</h6>
                  <p class="employee-meta" title="{{ $employee->designation ?? 'Employee' }}">{{ $employee->designation ?? 'Employee' }}</p>
                  <span class="employee-status-badge status-badge-inactive" id="badge-{{ $employee->id }}">Offline</span>
                </div>
              </div>
            @endif
          @empty
            <div class="text-center py-4 text-muted small">
              <i class="bi bi-person-slash fs-4 d-block mb-1"></i>
              No tracking-enabled employees found.
            </div>
          @endforelse
        </div>
      </div>
    </div>

    <!-- Live Map Interface Panel -->
    <div class="col-12 col-md-8 col-lg-9">
      <div class="map-card position-relative">
        <div class="d-flex flex-row w-100 h-100" style="overflow: hidden;">
          <!-- Map Container -->
          <div id="mapContainer" class="position-relative" style="flex: 1; height: 100%; transition: all 0.3s ease;">
            <!-- Map Canvas Container -->
            <div id="map" style="height: 100%; width: 100%; position: relative; z-index: 1;"></div>

            <!-- Map Header Overlay Stats -->
            <div class="map-stats-overlay">
              <div class="map-stat-item">
                <span class="map-stat-dot" style="background-color: #10B981;"></span>
                <span>Active: <span id="stat-active-count">0</span></span>
              </div>
              <div class="map-stat-item">
                <span class="map-stat-dot" style="background-color: #F59E0B;"></span>
                <span>On Break: <span id="stat-break-count">0</span></span>
              </div>
              <div class="map-stat-item">
                <span class="map-stat-dot" style="background-color: #94A3B8;"></span>
                <span>Offline: <span id="stat-inactive-count">0</span></span>
              </div>
              <div class="map-stat-item border-start ps-2">
                <span id="providerModeBadge" class="badge rounded-pill" style="font-size: 10.5px; font-weight: 700; background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0;">
                  <i class="bi bi-shield-check text-success"></i> Free Overview (0 Quota)
                </span>
              </div>
            </div>

            <!-- Spinner Overlay -->
            <div id="loadingOverlay" class="position-absolute w-100 h-100 justify-content-center align-items-center bg-white bg-opacity-75" style="z-index: 1100; display: none !important;">
              <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading map data...</span>
              </div>
            </div>
          </div>

          <!-- Tracking Details Sidebar Panel -->
          <div id="trackingDetailsPanel" class="d-none h-100">
            <div class="p-3 bg-white border-bottom sticky-top d-flex justify-content-between align-items-start gap-2">
              <div class="min-w-0">
                <h6 class="m-0 fw-bold text-dark d-flex align-items-center gap-2 text-truncate" style="font-size: 14px;">
                  <i class="bi bi-geo-alt-fill text-primary flex-shrink-0"></i>
                  <span id="panelEmpName" class="text-truncate">Employee Details</span>
                </h6>
                <span class="employee-status-badge status-badge-inactive mt-1" id="panelEmpStatusBadge">Offline</span>
              </div>
              <button type="button" class="btn-close btn-sm" id="btnCloseDetailsPanel" aria-label="Close" style="font-size: 10px;"></button>
            </div>

            <!-- Action Buttons for Route -->
            <div class="p-3 bg-white border-bottom d-flex flex-column gap-2">
              @php
                $quotaProviderName = ($mapConfig['provider'] ?? '') === 'google' ? 'Google Maps' : (($mapConfig['provider'] ?? '') === 'ola' ? 'Ola Maps' : 'Detailed Map');
                $isByoActive = !empty($mapConfig['is_byo']);
              @endphp
              <button id="btnLoadQuotaRoute" type="button" class="btn btn-sm text-white d-flex align-items-center justify-content-center gap-2 fw-bold shadow-sm" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; font-size: 12px; padding: 8px 12px; border-radius: 8px;">
                <i class="bi bi-map-fill"></i>
                <span id="quotaRouteBtnText">View Full Route on {{ $quotaProviderName }}{{ $isByoActive ? ' (Custom API)' : '' }}</span>
              </button>

              <button id="btnReturnToFree" type="button" class="btn btn-sm btn-light border d-none align-items-center justify-content-center gap-2 text-secondary fw-semibold" style="font-size: 12px; padding: 7px 12px; border-radius: 8px;">
                <i class="bi bi-arrow-left"></i> Return to Overview
              </button>

              <!-- Compact Metrics Cards -->
              <div class="trk-metric-grid mt-1">
                <div class="trk-metric-box">
                  <div class="trk-metric-label"><i class="bi bi-speedometer2 text-primary me-1"></i>Distance</div>
                  <div class="trk-metric-val" id="metricsDistance">0.00 km</div>
                </div>
                <div class="trk-metric-box">
                  <div class="trk-metric-label"><i class="bi bi-pause-circle text-warning me-1"></i>Stays</div>
                  <div class="trk-metric-val" id="metricsStays">0</div>
                </div>
              </div>
            </div>

            <div class="p-3" id="trackingTimelineContent">
              <!-- Timeline logs rendered dynamically in JS -->
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Map API Settings Modal (BYO-API) -->
<div class="modal fade proj-modal" id="mapSettingsModal" tabindex="-1" aria-labelledby="mapSettingsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title fw-bold mb-0" id="mapSettingsModalLabel" style="font-size: 15.5px;">
            <i class="bi bi-key-fill me-1"></i> Tenant Map API Settings
          </h5>
          <p class="mb-0 opacity-75" style="font-size: 11.5px;">Configure Bring Your Own API (BYO-API)</p>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="mapSettingsForm">
        <div class="modal-body">
          <div class="bg-white border rounded-3 p-3 d-flex gap-2 align-items-start mb-3" style="font-size: 12px; color: #475569;">
            <i class="bi bi-info-circle-fill text-primary mt-1"></i>
            <div>
              When <strong>Bring Your Own API</strong> is enabled, this organization will use its own API key for routes and <strong>will not consume the product's global quota</strong>.
            </div>
          </div>

          <div class="form-check form-switch mb-3 p-3 bg-white border rounded-3 d-flex align-items-center justify-content-between ps-3">
            <label class="form-check-label fw-bold mb-0 text-dark" for="byoToggle" style="font-size: 13px;">
              Enable Bring Your Own API (BYO)
            </label>
            <input class="form-check-input ms-0" type="checkbox" role="switch" id="byoToggle" {{ !empty(optional($mapSetting)->is_byo_enabled) ? 'checked' : '' }} style="cursor: pointer; transform: scale(1.15);">
          </div>

          <div id="byoFieldsWrapper" class="bg-white border rounded-3 p-3 {{ !empty(optional($mapSetting)->is_byo_enabled) ? '' : 'd-none' }}">
            <div class="mb-3">
              <label for="byoPreferredProvider" class="form-label">Preferred Provider</label>
              <select id="byoPreferredProvider" class="form-select form-select-sm no-nx-select">
                <option value="google" {{ (optional($mapSetting)->preferred_provider ?? 'google') === 'google' ? 'selected' : '' }}>Google Maps JavaScript API</option>
                <option value="ola" {{ (optional($mapSetting)->preferred_provider ?? '') === 'ola' ? 'selected' : '' }}>Ola Maps SDK</option>
              </select>
            </div>

            <div class="mb-3">
              <label for="byoGoogleKey" class="form-label">Google Maps API Key</label>
              <input type="password" id="byoGoogleKey" class="form-control form-control-sm" placeholder="AIzaSy..." value="{{ optional($mapSetting)->google_api_key ?? '' }}">
              <div class="form-text text-muted" style="font-size: 11px;">Used when Google Maps is chosen.</div>
            </div>

            <div>
              <label for="byoOlaKey" class="form-label">Ola Maps API Key</label>
              <input type="password" id="byoOlaKey" class="form-control form-control-sm" placeholder="Enter Ola Maps Key..." value="{{ optional($mapSetting)->ola_api_key ?? '' }}">
              <div class="form-text text-muted" style="font-size: 11px;">Used when Ola Maps is chosen.</div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" id="btnSaveMapSettings" class="btn btn-sm text-white fw-bold px-4" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">
            <span id="btnSaveMapSettingsSpinner" class="spinner-border spinner-border-sm d-none me-1" role="status"></span>
            Save Settings
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- 100% Free OpenStreetMap Engine (Always loaded for Free Overview) -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Quota Provider SDK (Ola or Google) -->
@if(($mapConfig['provider'] ?? '') === 'google')
  <script src="https://maps.googleapis.com/maps/api/js?key={{ $mapConfig['api_key'] }}&libraries=marker"></script>
@elseif(($mapConfig['provider'] ?? '') === 'ola')
  <script src="https://www.unpkg.com/olamaps-web-sdk@latest/dist/olamaps-web-sdk.umd.js"></script>
  <link href="https://www.unpkg.com/olamaps-web-sdk@latest/dist/style.css" rel="stylesheet" />
@endif

<!-- Unified TrackingMap Adapter -->
<script src="{{ asset('js/tracking-map.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', async function() {
    const quotaMapConfig = @json($mapConfig ?? ['provider' => 'osm', 'api_key' => '', 'usage_id' => null]);
    const freeMapConfig = { provider: 'osm', api_key: '', usage_id: null, container_id: 'map' };

    let currentMode = 'free'; // 'free' (OpenStreetMap) or 'quota' (Ola / Google)
    let quotaRecorded = false;
    let trackingMap = null;
    let rawLocations = [];
    let isSingleEmpActive = false;
    let showFullRoute = false;
    let currentStatusFilter = 'all';

    // Helper: Update Provider Badge & Button states in UI
    function updateProviderBadge() {
        const badge = document.getElementById('providerModeBadge');
        const btnReturn = document.getElementById('btnReturnToFree');
        const btnQuota = document.getElementById('btnLoadQuotaRoute');

        if (!badge) return;

        if (currentMode === 'quota') {
            const providerName = quotaMapConfig.provider === 'google' ? 'Google Maps' : (quotaMapConfig.provider === 'ola' ? 'Ola Maps' : 'OpenStreetMap');
            const isByo = !!quotaMapConfig.is_byo;

            if (isByo) {
                badge.style.background = '#FAF5FF';
                badge.style.color = '#7C3AED';
                badge.style.border = '1px solid #DDD6FE';
                badge.innerHTML = `<i class="bi bi-key-fill"></i> ${providerName} (Custom BYO API)`;
            } else {
                badge.style.background = '#EFF6FF';
                badge.style.color = '#1D74F9';
                badge.style.border = '1px solid #BFDBFE';
                badge.innerHTML = `<i class="bi bi-gem"></i> ${providerName} (Product Quota)`;
            }

            if (btnReturn) {
                btnReturn.classList.remove('d-none');
                btnReturn.classList.add('d-flex');
            }
            if (btnQuota) {
                btnQuota.classList.add('d-none');
            }
        } else {
            badge.style.background = '#ECFDF5';
            badge.style.color = '#047857';
            badge.style.border = '1px solid #A7F3D0';
            badge.innerHTML = `<i class="bi bi-shield-check text-success"></i> Free Overview (0 Quota)`;

            if (btnReturn) {
                btnReturn.classList.remove('d-flex');
                btnReturn.classList.add('d-none');
            }
            if (btnQuota) {
                btnQuota.classList.remove('d-none');
            }
        }
    }

    // Initialize Map in 100% FREE mode (OpenStreetMap) on page load
    try {
        trackingMap = new TrackingMap(freeMapConfig);
        await trackingMap.init(26.4983, 80.3429, 12);
        updateProviderBadge();
        fetchLocations();
    } catch (error) {
        console.error("Map Init Error:", error);
        document.getElementById('map').innerHTML = `<div class="alert alert-danger m-3">Map Initialization Failed: ${error.message}</div>`;
    }

    // --- Loading Spinner Control ---
    function showLoading() {
        const overlay = document.getElementById('loadingOverlay');
        if (overlay) {
            overlay.style.setProperty('display', 'flex', 'important');
        }
    }

    function hideLoading() {
        const overlay = document.getElementById('loadingOverlay');
        if (overlay) {
            overlay.style.setProperty('display', 'none', 'important');
        }
    }

    // --- Fetch and Render Locations ---
    async function fetchLocations() {
        if (!trackingMap || !trackingMap.isReady()) return;
        showLoading();

        const employeeId = document.getElementById('employee_id').value;
        const date = document.getElementById('date').value;
        isSingleEmpActive = !!employeeId;

        try {
            const response = await fetch(`{{ route('tracking.fetch-locations') }}?employee_id=${employeeId}&date=${date}`);
            const data = await response.json();

            if (data.success) {
                rawLocations = data.data || [];
                updateMapMarkers(rawLocations, isSingleEmpActive);
                updateSidebarStatuses(data.employee_details);
            }
        } catch (error) {
            console.error("Error fetching locations:", error);
        } finally {
            hideLoading();
        }
    }

    // --- Combined Sidebar Search + Status Filter ---
    function applySidebarFilters() {
        const query = (document.getElementById('sidebarSearch')?.value || '').toLowerCase().trim();
        document.querySelectorAll('.employee-card[data-emp-id]').forEach(card => {
            const empId = card.getAttribute('data-emp-id');
            if (empId === '') {
                card.style.setProperty('display', 'flex', 'important');
                return;
            }

            const name = (card.querySelector('.employee-name')?.textContent || '').toLowerCase();
            const meta = (card.querySelector('.employee-meta')?.textContent || '').toLowerCase();
            const empStatus = card.dataset.empStatus || 'inactive';

            const matchesQuery = !query || name.includes(query) || meta.includes(query);
            const matchesStatus = currentStatusFilter === 'all' || empStatus === currentStatusFilter;

            card.style.setProperty('display', (matchesQuery && matchesStatus) ? 'flex' : 'none', 'important');
        });
    }

    function setStatusFilter(filterVal) {
        currentStatusFilter = filterVal || 'all';
        document.querySelectorAll('.trk-filter-pill').forEach(p => {
            p.classList.toggle('active', p.dataset.statusFilter === currentStatusFilter);
        });
        document.querySelectorAll('.sm-kpi-card[data-status-filter]').forEach(c => {
            c.classList.toggle('is-selected', c.dataset.statusFilter === currentStatusFilter);
        });
        applySidebarFilters();
    }

    // --- Sidebar Real-time Status Synchronization ---
    function updateSidebarStatuses(details) {
        if (!details) return;

        let activeCount = 0;
        let breakCount = 0;
        let inactiveCount = 0;

        document.querySelectorAll('.employee-card[data-emp-id]').forEach(card => {
            const empId = Number(card.getAttribute('data-emp-id'));
            if (!empId) return;

            const dot = document.getElementById(`dot-${empId}`);
            const badge = document.getElementById(`badge-${empId}`);

            if (dot && badge) {
                dot.className = 'status-indicator';
                badge.className = 'employee-status-badge';

                if (details[empId]) {
                    const info = details[empId];
                    const currentStatus = (info.details && info.details.current_status) ? info.details.current_status : 'Punched In';

                    if (info.color === '#28a745') {
                        dot.classList.add('status-dot-active');
                        badge.classList.add('status-badge-active');
                        badge.textContent = currentStatus;
                        card.dataset.empStatus = 'active';
                        activeCount++;
                    } else if (info.color === '#ffc107') {
                        dot.classList.add('status-dot-break');
                        badge.classList.add('status-badge-break');
                        badge.textContent = currentStatus;
                        card.dataset.empStatus = 'break';
                        breakCount++;
                    } else {
                        dot.classList.add('status-dot-inactive');
                        badge.classList.add('status-badge-inactive');
                        badge.textContent = currentStatus;
                        card.dataset.empStatus = 'inactive';
                        inactiveCount++;
                    }
                } else {
                    dot.classList.add('status-dot-inactive');
                    badge.classList.add('status-badge-inactive');
                    badge.textContent = 'Offline';
                    card.dataset.empStatus = 'inactive';
                    inactiveCount++;
                }
            }
        });

        const statActive = document.getElementById('stat-active-count');
        const statBreak = document.getElementById('stat-break-count');
        const statInactive = document.getElementById('stat-inactive-count');
        if (statActive) statActive.textContent = activeCount;
        if (statBreak) statBreak.textContent = breakCount;
        if (statInactive) statInactive.textContent = inactiveCount;

        const kpiActive = document.getElementById('kpi-active-count');
        const kpiBreak = document.getElementById('kpi-break-count');
        const kpiInactive = document.getElementById('kpi-inactive-count');
        if (kpiActive) kpiActive.textContent = activeCount;
        if (kpiBreak) kpiBreak.textContent = breakCount;
        if (kpiInactive) kpiInactive.textContent = inactiveCount;

        applySidebarFilters();
    }

    // --- GPS Filtering, Clustering, and Path Smoothing Helpers ---
    function getDistanceInMeters(lat1, lon1, lat2, lon2) {
        const R = 6371e3;
        const phi1 = lat1 * Math.PI / 180;
        const phi2 = lat2 * Math.PI / 180;
        const deltaPhi = (lat2 - lat1) * Math.PI / 180;
        const deltaLambda = (lon2 - lon1) * Math.PI / 180;

        const a = Math.sin(deltaPhi / 2) * Math.sin(deltaPhi / 2) +
                  Math.cos(phi1) * Math.cos(phi2) *
                  Math.sin(deltaLambda / 2) * Math.sin(deltaLambda / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

        return R * c;
    }

    function simplifyPath(points, epsilon) {
        if (points.length <= 2) return points;

        let dmax = 0;
        let index = 0;
        const end = points.length - 1;

        for (let i = 1; i < end; i++) {
            const d = getOrthogonalDistance(points[i], points[0], points[end]);
            if (d > dmax) {
                index = i;
                dmax = d;
            }
        }

        if (dmax > epsilon) {
            const results1 = simplifyPath(points.slice(0, index + 1), epsilon);
            const results2 = simplifyPath(points.slice(index), epsilon);
            return results1.slice(0, results1.length - 1).concat(results2);
        } else {
            return [points[0], points[end]];
        }
    }

    function getOrthogonalDistance(p, lineStart, lineEnd) {
        const x = p[0], y = p[1];
        const x1 = lineStart[0], y1 = lineStart[1];
        const x2 = lineEnd[0], y2 = lineEnd[1];

        const num = Math.abs((y2 - y1) * x - (x2 - x1) * y + x2 * y1 - y2 * x1);
        const den = Math.sqrt(Math.pow(y2 - y1, 2) + Math.pow(x2 - x1, 2));
        return den === 0 ? 0 : num / den;
    }

    function filterAndSmoothRoute(locations, isSingleEmployee) {
        if (!locations || locations.length === 0) return [];
        if (!isSingleEmployee) return locations;

        const sorted = [...locations].sort((a, b) => new Date(a.tracked_at) - new Date(b.tracked_at));
        const filtered = [];
        let prevValid = null;

        sorted.forEach(loc => {
            const lat = parseFloat(loc.latitude);
            const lng = parseFloat(loc.longitude);
            if (isNaN(lat) || isNaN(lng)) return;

            if (prevValid) {
                const prevLat = parseFloat(prevValid.latitude);
                const prevLng = parseFloat(prevValid.longitude);
                const dist = getDistanceInMeters(prevLat, prevLng, lat, lng);
                const timeDiff = (new Date(loc.tracked_at) - new Date(prevValid.tracked_at)) / 1000;

                if (dist < 50 && timeDiff < 300) {
                    return;
                }

                if (timeDiff > 0) {
                    const speed = dist / timeDiff;
                    if (speed > 25 && dist > 150) {
                        return;
                    }
                }
            }

            filtered.push(loc);
            prevValid = loc;
        });

        if (filtered.length <= 2) return filtered;

        const clustered = [];
        let i = 0;
        while (i < filtered.length) {
            const startPoint = filtered[i];
            let j = i + 1;
            let clusterSumLat = parseFloat(startPoint.latitude);
            let clusterSumLng = parseFloat(startPoint.longitude);
            let clusterCount = 1;

            while (j < filtered.length) {
                const nextPoint = filtered[j];
                const dist = getDistanceInMeters(
                    parseFloat(startPoint.latitude),
                    parseFloat(startPoint.longitude),
                    parseFloat(nextPoint.latitude),
                    parseFloat(nextPoint.longitude)
                );

                if (dist < 50) {
                    clusterSumLat += parseFloat(nextPoint.latitude);
                    clusterSumLng += parseFloat(nextPoint.longitude);
                    clusterCount++;
                    j++;
                } else {
                    break;
                }
            }

            if (clusterCount > 1) {
                clustered.push({
                    ...startPoint,
                    latitude: (clusterSumLat / clusterCount).toFixed(8),
                    longitude: (clusterSumLng / clusterCount).toFixed(8),
                    tracked_at: filtered[j - 1].tracked_at,
                    isClusterCentroid: true
                });
            } else {
                clustered.push(startPoint);
            }
            i = j;
        }

        return clustered;
    }

    // --- Render Map Markers & Route Paths ---
    function updateMapMarkers(locations, isSingleEmployee) {
        trackingMap.clearMarkers();
        trackingMap.clearRoute();

        const detailsPanel = document.getElementById('trackingDetailsPanel');

        if (!locations || locations.length === 0) {
            if (isSingleEmployee && detailsPanel) {
                detailsPanel.classList.remove('d-none');
                const empId = document.getElementById('employee_id').value;
                const activeCard = document.querySelector(`.employee-card[data-emp-id="${empId}"]`);
                if (activeCard) {
                    document.getElementById('panelEmpName').textContent = activeCard.querySelector('.employee-name')?.textContent || 'Employee';
                    const empBadge = activeCard.querySelector('.employee-status-badge');
                    const panelBadge = document.getElementById('panelEmpStatusBadge');
                    if (panelBadge && empBadge) {
                        panelBadge.className = empBadge.className;
                        panelBadge.textContent = empBadge.textContent;
                    }
                }
                const distEl = document.getElementById('metricsDistance');
                const staysEl = document.getElementById('metricsStays');
                if (distEl) distEl.textContent = '0.00 km';
                if (staysEl) staysEl.textContent = '0';

                const timelineContainer = document.getElementById('trackingTimelineContent');
                if (timelineContainer) {
                    timelineContainer.innerHTML = `
                      <div class="text-center py-5 text-muted">
                        <i class="bi bi-geo-alt-fill fs-3 d-block mb-2 text-secondary"></i>
                        <span style="font-size:12px; font-weight:600;">No GPS entries recorded for selected date</span>
                      </div>`;
                }
            } else if (detailsPanel) {
                detailsPanel.classList.add('d-none');
            }
            return;
        }

        const cleanedLocations = filterAndSmoothRoute(locations, isSingleEmployee);
        if (cleanedLocations.length === 0) {
            if (detailsPanel && !isSingleEmployee) detailsPanel.classList.add('d-none');
            return;
        }

        let pointsToRender = [];

        if (!isSingleEmployee) {
            const latestByEmployee = {};
            cleanedLocations.forEach(loc => {
                if (!latestByEmployee[loc.employee_id] || new Date(loc.tracked_at) > new Date(latestByEmployee[loc.employee_id].tracked_at)) {
                    latestByEmployee[loc.employee_id] = loc;
                }
            });
            pointsToRender = Object.values(latestByEmployee);
        } else {
            if (!showFullRoute) {
                const latestLoc = cleanedLocations[cleanedLocations.length - 1];
                pointsToRender = [latestLoc];
            } else {
                pointsToRender = cleanedLocations;
            }
        }

        let minLng = 180, maxLng = -180, minLat = 90, maxLat = -90;
        let hasValidPoints = false;

        pointsToRender.forEach((loc, index) => {
            const lat = parseFloat(loc.latitude);
            const lng = parseFloat(loc.longitude);
            if (isNaN(lat) || isNaN(lng)) return;

            if (lng < minLng) minLng = lng;
            if (lng > maxLng) maxLng = lng;
            if (lat < minLat) minLat = lat;
            if (lat > maxLat) maxLat = lat;
            hasValidPoints = true;

            const isLatest = !isSingleEmployee || !showFullRoute || (index === pointsToRender.length - 1);

            const container = document.createElement('div');
            container.style.display = 'flex';
            container.style.flexDirection = 'column';
            container.style.alignItems = 'center';
            container.style.transform = 'translate(-50%, -100%)';
            container.style.cursor = 'pointer';

            container.addEventListener('click', (e) => {
                e.stopPropagation();
                const targetCard = document.querySelector(`.employee-card[data-emp-id="${loc.employee_id}"]`);
                if (targetCard) targetCard.click();
            });

            const dot = document.createElement('div');
            dot.style.width = isLatest ? '16px' : '10px';
            dot.style.height = isLatest ? '16px' : '10px';
            dot.style.backgroundColor = isLatest ? '#1D74F9' : '#7C3AED';
            dot.style.borderRadius = '50%';
            dot.style.border = '2.5px solid #FFFFFF';
            dot.style.boxShadow = '0 2px 8px rgba(29, 116, 249, 0.38)';

            const label = document.createElement('div');
            const timeStr = new Date(loc.tracked_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
            const empDisplayName = (loc.employee && loc.employee.name) ? loc.employee.name : 'Employee';

            label.innerHTML = `
              <div style="background: #FFFFFF; padding: 6px 10px; border-radius: 9px; border: 1px solid #E2E8F0; font-size: 11px; white-space: nowrap; margin-bottom: 5px; font-family: 'Plus Jakarta Sans', sans-serif; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.1);">
                <div style="font-weight: 700; color: #0F172A; margin-bottom: 1px;">${empDisplayName}</div>
                <div style="color: #64748B; font-size: 10px;">Updated: <span style="color: #1D74F9; font-weight: 700;">${timeStr}</span></div>
              </div>
            `;

            if (isLatest) {
                container.appendChild(label);
                container.appendChild(dot);
                container.style.zIndex = '1000';
            } else {
                label.style.display = 'none';
                container.appendChild(label);
                container.appendChild(dot);
                container.onmouseenter = () => label.style.display = 'block';
                container.onmouseleave = () => label.style.display = 'none';
            }

            trackingMap.addCustomMarker(lat, lng, container);
        });

        if (isSingleEmployee) {
            if (detailsPanel) detailsPanel.classList.remove('d-none');

            const empId = document.getElementById('employee_id').value;
            const activeCard = document.querySelector(`.employee-card[data-emp-id="${empId}"]`);
            if (activeCard) {
                const empName = activeCard.querySelector('.employee-name')?.textContent || 'Employee';
                const empBadge = activeCard.querySelector('.employee-status-badge');
                document.getElementById('panelEmpName').textContent = empName;
                const panelBadge = document.getElementById('panelEmpStatusBadge');
                if (panelBadge && empBadge) {
                    panelBadge.className = empBadge.className;
                    panelBadge.textContent = empBadge.textContent;
                }
            }

            if (pointsToRender.length > 0) {
                if (!showFullRoute) {
                    const latestLoc = pointsToRender[pointsToRender.length - 1];
                    const lat = parseFloat(latestLoc.latitude);
                    const lng = parseFloat(latestLoc.longitude);
                    if (!isNaN(lat) && !isNaN(lng)) {
                        trackingMap.flyTo(lat, lng, 16);
                    }
                } else {
                    if (cleanedLocations.length > 1) {
                        let rMinLng = 180, rMaxLng = -180, rMinLat = 90, rMaxLat = -90;
                        cleanedLocations.forEach(l => {
                            const lat = parseFloat(l.latitude);
                            const lng = parseFloat(l.longitude);
                            if (!isNaN(lat) && !isNaN(lng)) {
                                if (lng < rMinLng) rMinLng = lng;
                                if (lng > rMaxLng) rMaxLng = lng;
                                if (lat < rMinLat) rMinLat = lat;
                                if (lat > rMaxLat) rMaxLat = lat;
                            }
                        });
                        trackingMap.fitBounds(rMinLng, rMinLat, rMaxLng, rMaxLat, 90, 15);
                    } else if (cleanedLocations.length === 1) {
                        trackingMap.flyTo(parseFloat(cleanedLocations[0].latitude), parseFloat(cleanedLocations[0].longitude), 15);
                    }
                }
            }

            if (showFullRoute && cleanedLocations.length > 1) {
                let coordinates = cleanedLocations
                    .map(loc => [parseFloat(loc.longitude), parseFloat(loc.latitude)])
                    .filter(coord => !isNaN(coord[0]) && !isNaN(coord[1]));

                if (coordinates.length > 5) {
                    coordinates = simplifyPath(coordinates, 0.00012);
                }

                if (coordinates.length > 1) {
                    trackingMap.drawRoute(coordinates);
                }
            } else {
                trackingMap.clearRoute();
            }

            let totalDistanceMeters = 0;
            let totalStaysCount = 0;

            for (let idx = 1; idx < cleanedLocations.length; idx++) {
                const p1 = cleanedLocations[idx - 1];
                const p2 = cleanedLocations[idx];
                totalDistanceMeters += getDistanceInMeters(
                    parseFloat(p1.latitude), parseFloat(p1.longitude),
                    parseFloat(p2.latitude), parseFloat(p2.longitude)
                );
            }

            cleanedLocations.forEach(loc => {
                if (loc.isClusterCentroid) totalStaysCount++;
            });

            const totalKM = (totalDistanceMeters / 1000).toFixed(2);
            const distanceEl = document.getElementById('metricsDistance');
            const staysEl = document.getElementById('metricsStays');
            if (distanceEl) distanceEl.textContent = `${totalKM} km`;
            if (staysEl) staysEl.textContent = totalStaysCount;

            let timelineHtml = '<div class="timeline-container">';
            if (cleanedLocations.length === 0) {
                timelineHtml += `
                  <div class="text-center py-5 text-muted">
                    <i class="bi bi-geo-alt-fill fs-3 d-block mb-2"></i>
                    <span style="font-size:12px;">No logs recorded for selected date</span>
                  </div>`;
            } else {
                const firstLoc = cleanedLocations[0];
                const startTimeStr = new Date(firstLoc.tracked_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                timelineHtml += `
                  <div class="timeline-item">
                    <div class="timeline-dot start"></div>
                    <div class="timeline-content">
                      <div class="timeline-time">${startTimeStr}</div>
                      <h6 class="timeline-title">Track Started</h6>
                      <div class="timeline-meta">Initial GPS signal recorded</div>
                    </div>
                  </div>`;

                cleanedLocations.slice(1, -1).forEach(loc => {
                    const timeStr = new Date(loc.tracked_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                    const isStop = loc.isClusterCentroid || false;
                    timelineHtml += `
                      <div class="timeline-item">
                        <div class="timeline-dot ${isStop ? 'stoppage' : ''}"></div>
                        <div class="timeline-content">
                          <div class="timeline-time">${timeStr}</div>
                          <h6 class="timeline-title">${isStop ? '<span class="text-warning"><i class="bi bi-pause-circle-fill me-1"></i>Stoppage / Stay</span>' : '<span class="text-primary"><i class="bi bi-arrow-right-circle-fill me-1"></i>Location Logged</span>'}</h6>
                          <div class="timeline-meta">Lat: ${parseFloat(loc.latitude).toFixed(5)}, Lng: ${parseFloat(loc.longitude).toFixed(5)}</div>
                        </div>
                      </div>`;
                });

                if (cleanedLocations.length > 1) {
                    const lastLoc = cleanedLocations[cleanedLocations.length - 1];
                    const endTimeStr = new Date(lastLoc.tracked_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                    timelineHtml += `
                      <div class="timeline-item">
                        <div class="timeline-dot end"></div>
                        <div class="timeline-content">
                          <div class="timeline-time">${endTimeStr}</div>
                          <h6 class="timeline-title">Latest Location</h6>
                          <div class="timeline-meta">Last active GPS coordinate</div>
                        </div>
                      </div>`;
                }
            }

            timelineHtml += '</div>';
            const containerEl = document.getElementById('trackingTimelineContent');
            if (containerEl) containerEl.innerHTML = timelineHtml;
        } else {
            if (detailsPanel) detailsPanel.classList.add('d-none');
        }

        if (hasValidPoints && !isSingleEmployee) {
            trackingMap.fitBounds(minLng, minLat, maxLng, maxLat, 60);
        }

        if (trackingMap) {
            setTimeout(() => trackingMap.invalidateSize(), 50);
            setTimeout(() => trackingMap.invalidateSize(), 350);
        }
    }

    // --- Button Handlers for On-Demand Quota Route & Navigation ---
    document.getElementById('btnLoadQuotaRoute').addEventListener('click', async function() {
        showLoading();

        try {
            showFullRoute = true;

            if (currentMode !== 'quota') {
                currentMode = 'quota';

                let centerLat = 26.4983, centerLng = 80.3429;
                if (rawLocations.length > 0) {
                    const latest = rawLocations[rawLocations.length - 1];
                    if (latest.latitude && latest.longitude) {
                        centerLat = parseFloat(latest.latitude);
                        centerLng = parseFloat(latest.longitude);
                    }
                }

                await trackingMap.switchProvider(quotaMapConfig, centerLat, centerLng, 15);

                if (!quotaRecorded) {
                    trackingMap.recordUsage("{{ route('tracking.map-loaded') }}", "{{ csrf_token() }}", quotaMapConfig.is_byo);
                    quotaRecorded = true;
                }
            }

            updateProviderBadge();
            updateMapMarkers(rawLocations, isSingleEmpActive);

            setTimeout(() => {
                if (trackingMap) trackingMap.invalidateSize();
            }, 100);
        } catch (err) {
            console.error("Failed to switch to quota map:", err);
            alert("Could not load " + (quotaMapConfig.provider || 'quota map') + ": " + err.message);
        } finally {
            hideLoading();
        }
    });

    document.getElementById('btnReturnToFree').addEventListener('click', async function() {
        showLoading();

        try {
            showFullRoute = false;
            if (currentMode !== 'free') {
                currentMode = 'free';
                await trackingMap.switchProvider(freeMapConfig, 26.4983, 80.3429, 12);
                updateProviderBadge();
            }

            const resetCard = document.querySelector('.employee-card[data-emp-id=""]');
            if (resetCard) {
                resetCard.click();
            } else {
                document.getElementById('employee_id').value = '';
                fetchLocations();
            }

            setTimeout(() => {
                if (trackingMap) trackingMap.invalidateSize();
            }, 100);
            setTimeout(() => {
                if (trackingMap) trackingMap.invalidateSize();
            }, 350);
        } catch (err) {
            console.error("Failed to switch back to free map:", err);
        } finally {
            hideLoading();
        }
    });

    document.getElementById('btnCloseDetailsPanel').addEventListener('click', function() {
        showFullRoute = false;
        const resetCard = document.querySelector('.employee-card[data-emp-id=""]');
        if (resetCard) resetCard.click();
    });

    // --- Sidebar & KPI Filter Interactions ---
    document.getElementById('sidebarSearch').addEventListener('keyup', applySidebarFilters);

    document.querySelectorAll('.trk-filter-pill, .sm-kpi-card[data-status-filter]').forEach(el => {
        el.addEventListener('click', function() {
            setStatusFilter(this.dataset.statusFilter);
        });
    });

    document.getElementById('btnRefreshTracking').addEventListener('click', fetchLocations);

    document.getElementById('sidebarDate').addEventListener('change', function() {
        document.getElementById('date').value = this.value;
        fetchLocations();
    });

    document.querySelectorAll('.employee-card').forEach(card => {
        card.addEventListener('click', async function() {
            document.querySelectorAll('.employee-card').forEach(c => c.classList.remove('active'));
            this.classList.add('active');

            const empId = this.getAttribute('data-emp-id');
            document.getElementById('employee_id').value = empId;

            showFullRoute = false;

            if (currentMode === 'quota') {
                currentMode = 'free';
                await trackingMap.switchProvider(freeMapConfig, 26.4983, 80.3429, 12);
                updateProviderBadge();
            }

            fetchLocations();

            if (trackingMap) {
                setTimeout(() => trackingMap.invalidateSize(), 50);
                setTimeout(() => trackingMap.invalidateSize(), 350);
            }
        });
    });

    // Auto-detect container resizing
    if (window.ResizeObserver) {
        const resizeObs = new ResizeObserver(() => {
            if (trackingMap && trackingMap.isReady()) {
                trackingMap.invalidateSize();
            }
        });
        const mapContainerEl = document.getElementById('mapContainer');
        if (mapContainerEl) resizeObs.observe(mapContainerEl);
    }

    // Auto Refresh map positions every 30 seconds
    setInterval(fetchLocations, 30000);

    // BYO Toggle show/hide inputs in modal
    const byoToggle = document.getElementById('byoToggle');
    const byoFieldsWrapper = document.getElementById('byoFieldsWrapper');
    if (byoToggle && byoFieldsWrapper) {
        byoToggle.addEventListener('change', function() {
            if (this.checked) {
                byoFieldsWrapper.classList.remove('d-none');
            } else {
                byoFieldsWrapper.classList.add('d-none');
            }
        });
    }

    // Save Map Settings Form AJAX
    const mapSettingsForm = document.getElementById('mapSettingsForm');
    if (mapSettingsForm) {
        mapSettingsForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const btnSave = document.getElementById('btnSaveMapSettings');
            const spinner = document.getElementById('btnSaveMapSettingsSpinner');

            btnSave.disabled = true;
            if (spinner) spinner.classList.remove('d-none');

            try {
                const payload = {
                    _token: "{{ csrf_token() }}",
                    is_byo_enabled: byoToggle ? byoToggle.checked : false,
                    preferred_provider: document.getElementById('byoPreferredProvider').value,
                    google_api_key: document.getElementById('byoGoogleKey').value,
                    ola_api_key: document.getElementById('byoOlaKey').value
                };

                const resp = await fetch("{{ route('tracking.settings.save') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const data = await resp.json();
                if (data.success) {
                    alert('Map settings saved successfully. Reloading page...');
                    window.location.reload();
                } else {
                    alert(data.message || 'Failed to save settings.');
                }
            } catch (err) {
                alert('Error saving settings: ' + err.message);
            } finally {
                btnSave.disabled = false;
                if (spinner) spinner.classList.add('d-none');
            }
        });
    }
});
</script>
@endsection
