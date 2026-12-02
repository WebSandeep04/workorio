@extends('layouts.app')

@section('title', $project->project_name)
@section('page_title', $project->project_name . ' (' . (optional($project->customer)->company_name ?? optional($project->customer)->name ?? 'No Customer') . ')')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ time() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  body, .container-fluid, .lms-top-bar, .modal {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
  }
  .container-fluid {
    padding: 0 1.25rem 2rem;
  }

  /* ── Header Status Pill & Favourite Star ── */
  .proj-status-select {
    font-size: 11.5px;
    font-weight: 700;
    border-radius: 999px;
    padding: 3px 10px;
    border: 1px solid transparent;
    outline: none;
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .proj-status-select.is-ongoing {
    background: #EFF6FF;
    color: #1D4ED8;
    border-color: #BFDBFE;
  }
  .proj-status-select.is-completed {
    background: #ECFDF5;
    color: #047857;
    border-color: #A7F3D0;
  }
  .proj-status-select.is-closed {
    background: #FFFBEB;
    color: #B45309;
    border-color: #FDE68A;
  }

  .header-fav-btn {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    width: 30px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    color: #94A3B8;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .header-fav-btn:hover,
  .header-fav-btn.active {
    color: #F59E0B;
    background: #FFFBEB;
    border-color: #FDE68A;
  }
  @keyframes star-pop {
    0% { transform: scale(1); }
    50% { transform: scale(1.35) rotate(10deg); }
    100% { transform: scale(1.05) rotate(0deg); }
  }
  .header-fav-btn.pop {
    animation: star-pop 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  }

  /* ── Project Overview Strip ── */
  .proj-overview-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 14px 18px;
    margin-bottom: 14px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
  }
  .proj-meta-grid {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
  }
  .proj-meta-item {
    display: flex;
    flex-direction: column;
    gap: 3px;
    min-width: 0;
  }
  .proj-meta-label {
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #64748B;
    display: flex;
    align-items: center;
    gap: 5px;
  }
  .proj-meta-value {
    font-size: 13px;
    font-weight: 700;
    color: #0F172A;
  }
  .proj-progress-bar {
    height: 7px;
    background: #F1F5F9;
    border-radius: 999px;
    overflow: hidden;
  }
  .proj-progress-fill {
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(90deg, #1D74F9 0%, #10B981 100%);
    transition: width 0.3s ease;
  }
  .proj-remark-strip {
    border-top: 1px dashed #E2E8F0;
    margin-top: 12px;
    padding-top: 10px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
  }

  /* ── KPI / Resource Cards ── */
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
    padding: 13px 15px;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
  }
  .sm-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.05);
  }
  .sm-kpi-card.is-on-track {
    border-left: 3px solid #10B981;
  }
  .sm-kpi-card.is-over {
    border-left: 3px solid #EF4444;
  }
  .sm-kpi-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    font-weight: 700;
    flex-shrink: 0;
  }

  /* ── Table Elements & Action Buttons ── */
  .row-overdue {
    background-color: #FEF2F2 !important;
  }
  .row-overdue:hover {
    background-color: #FEE2E2 !important;
  }
  .proj-act-btn {
    width: 28px;
    height: 28px;
    border-radius: 7px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    border: 1px solid transparent;
    transition: all 0.15s ease;
    cursor: pointer;
    background: #FFFFFF;
  }
  .proj-act-btn.is-edit {
    color: #1D74F9;
    background: #EFF6FF;
    border-color: #DBEAFE;
  }
  .proj-act-btn.is-edit:hover {
    background: #1D74F9;
    color: #FFFFFF;
  }
  .proj-act-btn.is-done {
    color: #059669;
    background: #ECFDF5;
    border-color: #A7F3D0;
  }
  .proj-act-btn.is-done:hover {
    background: #059669;
    color: #FFFFFF;
  }
  .proj-act-btn.is-undo {
    color: #64748B;
    background: #F1F5F9;
    border-color: #CBD5E1;
  }
  .proj-act-btn.is-undo:hover {
    background: #475569;
    color: #FFFFFF;
  }
  .proj-act-btn.is-poke {
    color: #D97706;
    background: #FFFBEB;
    border-color: #FDE68A;
  }
  .proj-act-btn.is-poke:hover {
    background: #D97706;
    color: #FFFFFF;
  }
  .proj-act-btn.is-delete {
    color: #DC2626;
    background: #FEF2F2;
    border-color: #FEE2E2;
  }
  .proj-act-btn.is-delete:hover {
    background: #DC2626;
    color: #FFFFFF;
  }

  /* ── Modals (Hostinger SaaS Style) ── */
  .proj-modal .modal-content {
    border-radius: 14px;
    border: 1px solid #E2E8F0;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.16);
  }
  .proj-modal .modal-header {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    color: #FFFFFF;
    padding: 13px 18px;
    border-bottom: none;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }
  .proj-modal .modal-body {
    background: #F8FAFD;
    padding: 16px 20px;
  }
  .proj-modal .modal-footer {
    background: #FFFFFF;
    border-top: 1px solid #E2E8F0;
    padding: 11px 20px;
  }
  .proj-modal .form-label {
    font-size: 11.5px;
    font-weight: 700;
    color: #475569;
    margin-bottom: 4px;
  }
  .proj-modal .form-control,
  .proj-modal .form-select {
    border-radius: 8px;
    border-color: #CBD5E1;
    font-size: 12.5px;
    padding: 6px 10px;
  }
  .proj-modal .form-control:focus,
  .proj-modal .form-select:focus {
    border-color: #1D74F9;
    box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.12);
  }

  /* Modal Task Type Segmented Control */
  .modal-type-pills {
    display: inline-flex;
    align-items: center;
    background: rgba(255, 255, 255, 0.18);
    border: 1px solid rgba(255, 255, 255, 0.32);
    border-radius: 8px;
    padding: 2px;
    gap: 2px;
  }
  .modal-type-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 10px;
    border-radius: 6px;
    font-size: 11.5px;
    font-weight: 700;
    color: rgba(255, 255, 255, 0.9);
    cursor: pointer;
    margin: 0;
    transition: all 0.15s ease;
  }
  .modal-type-pill input {
    display: none;
  }
  .modal-type-pill:has(input:checked) {
    background: #FFFFFF;
    color: #1D74F9;
    box-shadow: 0 1px 4px rgba(15, 23, 42, 0.15);
  }

  /* Assign Users Grid */
  .assign-users-grid {
    max-height: 118px;
    overflow-y: auto;
    border: 1px solid #CBD5E1;
    border-radius: 8px;
    padding: 8px 10px;
    background: #FFFFFF;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
    gap: 4px 8px;
  }
  .assign-users-grid .form-check {
    margin-bottom: 0;
  }
  .assign-users-grid .form-check-label {
    font-size: 12px;
    font-weight: 500;
    color: #334155;
    cursor: pointer;
  }
  .assign-users-grid .form-check-input {
    width: 14px;
    height: 14px;
    cursor: pointer;
  }

  /* Compact Recurrence Accent */
  .form-accent {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    padding: 10px 14px;
    margin-bottom: 12px;
  }
  .chip-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .chip-title {
    font-size: 12px;
    font-weight: 700;
    color: #1D74F9;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }
  .chip-toggle {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    font-weight: 600;
    color: #475569;
    cursor: pointer;
    margin: 0;
  }

  /* Compact Dropzone */
  .compact-dropzone {
    border: 1.5px dashed #93C5FD;
    border-radius: 10px;
    background: #F8FAFC;
    height: 112px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 10px;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .compact-dropzone:hover,
  .compact-dropzone.is-dragover {
    border-color: #1D74F9;
    background: #EFF6FF;
  }

  .cursor-pointer { cursor: pointer; }
</style>
@endpush

@section('content')
<div class="container-fluid p-0">

  <!-- Workspace Header & Navigation Bar -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / Projects</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <a href="{{ route('projects.index') }}" style="color: #64748B; text-decoration: none; font-weight: 600; font-size: 12px;">Tracking</a>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #0F172A; font-size: 12px; font-weight: 700;">Project Details</span>
      </div>

      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; flex-wrap: wrap; gap: 10px;">
        <span class="lms-grad-word">{{ $project->project_name }}</span>

        @php
          $statusStr = $project->status ?? 'Ongoing';
          $statusSelectClass = $statusStr === 'Completed' ? 'is-completed' : ($statusStr === 'Closed' ? 'is-closed' : 'is-ongoing');
        @endphp
        <select id="headerProjectStatus" class="proj-status-select {{ $statusSelectClass }} no-nx-select" title="Change Project Status">
          <option value="Ongoing" {{ $statusStr === 'Ongoing' ? 'selected' : '' }}>Ongoing</option>
          <option value="Completed" {{ $statusStr === 'Completed' ? 'selected' : '' }}>Completed</option>
          <option value="Closed" {{ $statusStr === 'Closed' ? 'selected' : '' }}>Closed</option>
        </select>

        <button type="button" id="headerFavBtn" class="header-fav-btn {{ $project->is_favourite ? 'active' : '' }}" title="Toggle Starred">
          <i class="bi {{ $project->is_favourite ? 'bi-star-fill' : 'bi-star' }}"></i>
        </button>
      </h2>

      <p style="font-size: 13px; color: #64748B; margin: 4px 0 0;">
        {{ $project->description ?: 'Track project deliverables, assigned team efforts, tasks, QC items, and daily worklogs.' }}
      </p>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <a href="{{ route('projects.index') }}" class="btn btn-sm btn-light border d-inline-flex align-items-center gap-1" style="height: 36px; border-radius: 9px; font-weight: 600; font-size: 12.5px; color: #475569; padding: 0 12px;">
        <i class="bi bi-arrow-left"></i> Back
      </a>

      <!-- Segmented Tab Switcher -->
      <div class="lms-ws-tabs">
        <button type="button" class="lms-ws-tab active proj-tab-btn" data-target="#tasksPane">
          <i class="bi bi-check2-square"></i>
          <span>Tasks</span>
          <span class="tab-badge" id="tasksCountBadge">0</span>
        </button>
        <button type="button" class="lms-ws-tab proj-tab-btn" data-target="#worklogsPane">
          <i class="bi bi-clock-history"></i>
          <span>Worklogs</span>
          <span class="tab-badge" id="worklogsCountBadge">{{ $worklogs->count() }}</span>
        </button>
      </div>

      <button type="button" id="addTaskBtn" class="btn btn-sm text-white fw-bold d-inline-flex align-items-center gap-1" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px; height: 36px; padding: 0 16px; font-size: 12.5px; box-shadow: 0 4px 12px rgba(29, 116, 249, 0.28); white-space: nowrap;">
        <i class="bi bi-plus-lg"></i> Add Task
      </button>
    </div>
  </div>

  <!-- Compact Project Overview & Latest Remark Strip -->
  <div class="proj-overview-card">
    <div class="proj-meta-grid">
      <div class="proj-meta-item">
        <span class="proj-meta-label"><i class="bi bi-building text-primary"></i> Customer</span>
        <span class="proj-meta-value text-truncate" style="max-width: 220px;" title="{{ optional($project->customer)->company_name ?? optional($project->customer)->name ?? 'No Customer' }}">
          {{ optional($project->customer)->company_name ?? optional($project->customer)->name ?? 'No Customer' }}
        </span>
      </div>

      <div class="proj-meta-item">
        <span class="proj-meta-label"><i class="bi bi-gear text-primary"></i> Service Package</span>
        <span class="proj-meta-value text-truncate" style="max-width: 210px;" title="{{ optional($project->service)->name ?? 'General Service' }}">
          {{ optional($project->service)->name ?? 'General Service' }}
        </span>
      </div>

      <div class="proj-meta-item">
        <span class="proj-meta-label"><i class="bi bi-calendar-event text-primary"></i> Timeline</span>
        <span class="proj-meta-value">
          {{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('d M Y') : 'N/A' }}
          <span class="text-muted mx-1">→</span>
          {{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('d M Y') : 'N/A' }}
        </span>
      </div>

      <div class="proj-meta-item" style="min-width: 220px;">
        <div class="d-flex justify-content-between align-items-center mb-1">
          <span class="proj-meta-label m-0"><i class="bi bi-pie-chart text-primary"></i> Completion</span>
          <div class="d-inline-flex align-items-center gap-1">
            <span class="fw-bold text-primary" style="font-size: 12.5px;" id="details-progress-text">{{ $project->completed_percentage ?? 0 }}%</span>
            <i class="bi bi-pencil-square text-muted cursor-pointer" data-bs-toggle="modal" data-bs-target="#updateProjectProgressModal" title="Update Progress" style="font-size: 12px;"></i>
          </div>
        </div>
        <div class="proj-progress-bar">
          <div id="details-progress-bar" class="proj-progress-fill" role="progressbar" style="width: {{ $project->completed_percentage ?? 0 }}%;" aria-valuenow="{{ $project->completed_percentage ?? 0 }}" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
      </div>

      <div class="proj-meta-item">
        <span class="proj-meta-label"><i class="bi bi-file-earmark-text text-primary"></i> SOW Document</span>
        <div>
          @if($project->sow_path)
            <a href="{{ asset('storage/' . $project->sow_path) }}" target="_blank" class="badge text-decoration-none" style="background: #EFF6FF; color: #1D74F9; border: 1px solid #BFDBFE; padding: 5px 10px; border-radius: 7px; font-weight: 700; font-size: 11.5px;">
              <i class="bi bi-file-earmark-arrow-down me-1"></i> View SOW
            </a>
          @else
            <span class="badge" style="background: #F1F5F9; color: #64748B; border: 1px solid #E2E8F0; padding: 4px 9px; border-radius: 7px; font-weight: 600; font-size: 11.5px;">No SOW</span>
          @endif
        </div>
      </div>
    </div>

    <div class="proj-remark-strip">
      <div class="d-flex align-items-center flex-wrap gap-2 flex-grow-1" style="min-width: 240px;">
        <span class="badge" style="background: #F5F3FF; color: #7C3AED; border: 1px solid #EDE9FE; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px;">
          <i class="bi bi-chat-left-text me-1"></i> Latest Remark
        </span>
        <div id="latest-remark-container" class="d-flex align-items-center flex-wrap gap-2" style="font-size: 12.5px;">
          @if($project->latestRemark)
            <span class="fw-semibold text-dark">{{ $project->latestRemark->remark }}</span>
            <span class="text-muted" style="font-size: 11.5px;">
              — {{ optional($project->latestRemark->user)->name ?? 'System' }} • {{ $project->latestRemark->created_at->format('d M Y, h:i A') }}
            </span>
          @else
            <span id="no-remarks-msg" class="text-muted fst-italic" style="font-size: 12px;">No remarks recorded yet.</span>
          @endif
        </div>
      </div>

      <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-xs btn-light border fw-semibold" data-bs-toggle="modal" data-bs-target="#viewRemarksHistoryModal" style="border-radius: 7px; font-size: 11.5px; color: #475569; padding: 4px 10px;">
          <i class="bi bi-clock-history me-1"></i> History
        </button>
        <button type="button" class="btn btn-xs fw-semibold" data-bs-toggle="modal" data-bs-target="#addRemarkModal" style="border-radius: 7px; font-size: 11.5px; background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; padding: 4px 10px;">
          <i class="bi bi-plus-circle me-1"></i> Add Remark
        </button>
      </div>
    </div>
  </div>

  <!-- ── TAB PANE 1: TASKS ── -->
  <div id="tasksPane" class="proj-tab-pane">
    @php
      $userWorkTotalsTotal = [];
      foreach($worklogs as $log) {
          if (!isset($userWorkTotalsTotal[$log->user_id])) {
              $userWorkTotalsTotal[$log->user_id] = 0;
          }
          $userWorkTotalsTotal[$log->user_id] += ($log->hours * 60) + $log->minutes;
      }
      $palette = [
          ['bg' => '#EFF6FF', 'color' => '#1D74F9'],
          ['bg' => '#ECFDF5', 'color' => '#059669'],
          ['bg' => '#FAF5FF', 'color' => '#7C3AED'],
          ['bg' => '#FFFBEB', 'color' => '#D97706'],
          ['bg' => '#FEF2F2', 'color' => '#DC2626'],
      ];
    @endphp

    @if($project->assignedUsers->count() > 0)
      <div class="sm-kpi-row">
        @foreach($project->assignedUsers as $index => $u)
          @php
            $actualMin = $userWorkTotalsTotal[$u->id] ?? 0;
            $actualDisplay = floor($actualMin / 60) + (($actualMin % 60) / 60);
            $estimatedHours = ($u->pivot->days_allocated ?? 0) * 8;
            $tone = $palette[$index % count($palette)];
            $isOver = $estimatedHours > 0 && $actualDisplay > $estimatedHours;
            $initials = strtoupper(substr($u->name ?? 'U', 0, 1));
          @endphp
          <div class="sm-kpi-card resource-card cursor-pointer {{ $isOver ? 'is-over' : 'is-on-track' }}" data-user-id="{{ $u->id }}" title="Click to inspect {{ $u->name }}'s worklogs">
            <div class="sm-kpi-icon" style="background: {{ $tone['bg'] }}; color: {{ $tone['color'] }};">
              {{ $initials }}
            </div>
            <div class="flex-grow-1 min-w-0">
              <div class="d-flex justify-content-between align-items-center gap-1">
                <div class="text-truncate" style="font-size: 12px; font-weight: 700; color: #0F172A;">{{ $u->name }}</div>
                <span class="badge" style="font-size: 9.5px; padding: 2px 6px; border-radius: 999px; background: {{ $isOver ? '#FEF2F2' : '#ECFDF5' }}; color: {{ $isOver ? '#DC2626' : '#059669' }};">
                  {{ $isOver ? 'Over' : 'On Track' }}
                </span>
              </div>
              <div style="font-size: 16px; font-weight: 800; color: {{ $tone['color'] }}; line-height: 1.25; margin-top: 2px;">
                {{ number_format(round($actualDisplay), 0) }} <span class="text-muted fw-semibold" style="font-size: 12px;">/ {{ number_format(round($estimatedHours), 0) }} HRS</span>
              </div>
              <div style="font-size: 11px; color: #64748B;">
                {{ number_format(round($actualDisplay / 8), 0) }} / {{ number_format(round($estimatedHours / 8), 0) }} Days Allocated
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif

    <!-- Tasks Search & Control Bar -->
    <div class="lms-sub-bar">
      <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
        <div class="lms-table-search flex-grow-1" style="position: relative;">
          <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
          <input type="text" id="taskSearch" placeholder="Search tasks by name, description, assignee, creator..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none; transition: border-color 0.15s ease;">
        </div>
      </div>

      <div class="d-flex align-items-center gap-2">
        <button type="button" id="toggleTaskFilterBtn" class="lms-btn-filter" style="display: inline-flex; align-items: center; gap: 6px; height: 38px; padding: 0 14px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.15s ease;">
          <i class="bi bi-sliders2"></i> Filters
          <span id="taskFilterCountBadge" style="display: none; padding: 1px 6px; font-size: 10px; border-radius: 10px; background: #1D74F9; color: #fff; font-weight: 700;">0</span>
        </button>
        <button type="button" id="resetTaskFiltersBtn" class="btn btn-sm btn-light border" style="height: 38px; border-radius: 9px; font-size: 12px; font-weight: 600; color: #64748B; padding: 0 12px;">
          <i class="bi bi-arrow-counterclockwise"></i> Reset
        </button>
        <button type="button" id="btnRefreshTasks" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" style="height: 38px; border-radius: 9px; font-weight: 600; font-size: 12px; padding: 0 12px;">
          <i class="bi bi-arrow-clockwise"></i> Refresh
        </button>
      </div>
    </div>

    <!-- Collapsible Task Filter Drawer -->
    <div id="taskFilterDrawer" class="lms-filter-drawer" style="display: none; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 14px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);">
      <div class="row g-3">
        <div class="col-md-3">
          <label for="filter_user" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-person me-1 text-primary"></i> Assigned To</label>
          <select id="filter_user" class="form-select form-select-sm no-nx-select" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
            <option value="">All Users</option>
          </select>
        </div>
        <div class="col-md-3">
          <label for="filter_status" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-tag me-1 text-primary"></i> Status</label>
          <select id="filter_status" class="form-select form-select-sm no-nx-select" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
            <option value="">All Statuses</option>
            <option value="done">Done</option>
          </select>
        </div>
        <div class="col-md-3">
          <label for="filter_priority" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-exclamation-circle me-1 text-primary"></i> Priority</label>
          <select id="filter_priority" class="form-select form-select-sm no-nx-select" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
            <option value="">All Priorities</option>
          </select>
        </div>
        <div class="col-md-3">
          <label for="filter_type" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-list-task me-1 text-primary"></i> Type</label>
          <select id="filter_type" class="form-select form-select-sm no-nx-select" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
            <option value="">All Types</option>
            <option value="task">Task</option>
            <option value="qc">QC</option>
            <option value="cp">Critical Path</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Modern Tasks Table -->
    <div class="lms-table-wrap">
      <div class="table-responsive" style="max-height: calc(100vh - 280px); overflow-y: auto;">
        <table class="table lms-table align-middle m-0" id="projectTasksTable">
          <thead>
            <tr>
              <th class="ps-3" style="min-width: 190px;">Task Name</th>
              <th style="min-width: 150px;">Assigned To</th>
              <th style="width: 110px;">Est. Efforts</th>
              <th style="width: 85px;">Type</th>
              <th style="width: 105px;">Priority</th>
              <th style="width: 110px;">Status</th>
              <th style="width: 115px;">Due Date</th>
              <th style="min-width: 110px;">Created By</th>
              <th style="width: 105px;">Created</th>
              <th class="text-end pe-3" style="min-width: 145px;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td colspan="10" class="text-center py-5 text-muted">
                <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading project tasks...
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ── TAB PANE 2: WORKLOGS ── -->
  <div id="worklogsPane" class="proj-tab-pane" style="display: none;">
    <!-- Worklog Summary Cards -->
    <div id="worklogSummaryCards" class="sm-kpi-row"></div>

    <!-- Worklogs Search & Control Bar -->
    <div class="lms-sub-bar">
      <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
        <div class="lms-table-search flex-grow-1" style="position: relative;">
          <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
          <input type="text" id="worklogSearch" placeholder="Search worklogs by member, module, entry type, description..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none; transition: border-color 0.15s ease;">
        </div>
      </div>

      <div class="d-flex align-items-center gap-2">
        <button type="button" id="toggleWorklogFilterBtn" class="lms-btn-filter" style="display: inline-flex; align-items: center; gap: 6px; height: 38px; padding: 0 14px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.15s ease;">
          <i class="bi bi-sliders2"></i> Filters
          <span id="worklogFilterCountBadge" style="display: none; padding: 1px 6px; font-size: 10px; border-radius: 10px; background: #1D74F9; color: #fff; font-weight: 700;">0</span>
        </button>
        <button type="button" id="resetWorklogFiltersBtn" class="btn btn-sm btn-light border" style="height: 38px; border-radius: 9px; font-size: 12px; font-weight: 600; color: #64748B; padding: 0 12px;">
          <i class="bi bi-arrow-counterclockwise"></i> Reset
        </button>
        <button type="button" id="btnRefreshWorklogs" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" style="height: 38px; border-radius: 9px; font-weight: 600; font-size: 12px; padding: 0 12px;">
          <i class="bi bi-arrow-clockwise"></i> Refresh
        </button>
      </div>
    </div>

    <!-- Collapsible Worklog Filter Drawer -->
    <div id="worklogFilterDrawer" class="lms-filter-drawer" style="display: none; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 14px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);">
      <div class="row g-3">
        <div class="col-md-3">
          <label for="filter_worklog_user" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-person me-1 text-primary"></i> Team Member</label>
          <select id="filter_worklog_user" class="form-select form-select-sm no-nx-select" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
            <option value="">All Users</option>
          </select>
        </div>
        <div class="col-md-3">
          <label for="filter_worklog_module" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-box me-1 text-primary"></i> Module</label>
          <select id="filter_worklog_module" class="form-select form-select-sm no-nx-select" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
            <option value="">All Modules</option>
            @foreach($modules as $module)
              <option value="{{ $module->id }}">{{ $module->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label for="filter_start_date" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-calendar me-1 text-primary"></i> From Date</label>
          <input type="date" id="filter_start_date" class="form-control form-control-sm" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
        </div>
        <div class="col-md-3">
          <label for="filter_end_date" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-calendar-check me-1 text-primary"></i> To Date</label>
          <input type="date" id="filter_end_date" class="form-control form-control-sm" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
        </div>
      </div>
    </div>

    <!-- Modern Worklogs Table -->
    <div class="lms-table-wrap">
      <div class="table-responsive" style="max-height: calc(100vh - 280px); overflow-y: auto;">
        <table class="table lms-table align-middle m-0">
          <thead>
            <tr>
              <th class="ps-3" style="width: 130px;">Date</th>
              <th style="min-width: 160px;">Team Member</th>
              <th style="width: 140px;">Entry Type</th>
              <th style="width: 150px;">Module</th>
              <th style="min-width: 240px;">Description</th>
              <th class="text-end pe-3" style="width: 120px;">Logged Time</th>
            </tr>
          </thead>
          <tbody id="worklogsTableBody">
            <tr>
              <td colspan="6" class="text-center py-5 text-muted">
                <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading worklogs...
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<!-- ── Update Progress Modal ── -->
<div class="modal fade proj-modal" id="updateProjectProgressModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" style="font-size: 15px;"><i class="bi bi-speedometer2 me-1"></i> Update Progress</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="updateProjectProgressForm">
          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <label for="details_new_percentage" class="form-label m-0">Completion</label>
              <span id="details_quick_progress_val" class="fw-bold text-primary" style="font-size: 16px;">{{ $project->completed_percentage ?? 0 }}%</span>
            </div>
            <input type="range" class="form-range" id="details_new_percentage" min="0" max="100" value="{{ $project->completed_percentage ?? 0 }}" oninput="$('#details_quick_progress_val').text(this.value + '%')">
          </div>
          <div class="d-flex gap-1 mb-3">
            <button type="button" class="btn btn-xs btn-light border flex-grow-1" onclick="$('#details_new_percentage').val(0).trigger('input')">0%</button>
            <button type="button" class="btn btn-xs btn-light border flex-grow-1" onclick="$('#details_new_percentage').val(25).trigger('input')">25%</button>
            <button type="button" class="btn btn-xs btn-light border flex-grow-1" onclick="$('#details_new_percentage').val(50).trigger('input')">50%</button>
            <button type="button" class="btn btn-xs btn-light border flex-grow-1" onclick="$('#details_new_percentage').val(75).trigger('input')">75%</button>
            <button type="button" class="btn btn-xs btn-light border flex-grow-1" onclick="$('#details_new_percentage').val(100).trigger('input')">100%</button>
          </div>
          <button type="submit" class="btn btn-sm text-white fw-bold w-100" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; height: 34px; border-radius: 8px;">Save Progress</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- ── Add Remark Modal ── -->
<div class="modal fade proj-modal" id="addRemarkModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" style="font-size: 15px;"><i class="bi bi-chat-left-dots me-1"></i> Add Project Remark</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="addRemarkForm">
          <div class="mb-3">
            <label for="new_remark" class="form-label">Remark Note <span class="text-danger">*</span></label>
            <textarea class="form-control" id="new_remark" rows="3" required placeholder="Write an update, client feedback, or milestone note..."></textarea>
          </div>
          <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-sm text-white fw-bold px-4" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">Save Remark</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- ── View Remarks History Modal ── -->
<div class="modal fade proj-modal" id="viewRemarksHistoryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" style="font-size: 15px;"><i class="bi bi-clock-history me-1"></i> Project Remarks History</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="modal-remarks-history-container" style="max-height: 400px; overflow-y: auto;">
          @forelse($project->remarks as $remark)
            <div class="remark-item bg-white border rounded-3 p-3 mb-2">
              <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 11.5px;">
                <span class="fw-bold text-dark"><i class="bi bi-person-circle text-primary me-1"></i> {{ optional($remark->user)->name ?? 'System' }}</span>
                <span class="text-muted">{{ $remark->created_at->format('d M Y, h:i A') }}</span>
              </div>
              <div class="text-secondary" style="font-size: 13px; line-height: 1.45;">{{ $remark->remark }}</div>
            </div>
          @empty
            <div class="text-center py-4 text-muted fst-italic">No remarks recorded yet.</div>
          @endforelse
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- ── Create Task Modal ── -->
<div class="modal fade proj-modal" id="createTaskModal" tabindex="-1" aria-labelledby="createTaskModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="createTaskModalLabel" style="font-size: 15px;">Create Task</h5>
        <div class="d-flex align-items-center gap-2 ms-auto">
          <div class="modal-type-pills">
            <label class="modal-type-pill">
              <input type="radio" name="task_type" value="task" checked> Task
            </label>
            <label class="modal-type-pill">
              <input type="radio" name="task_type" value="qc"> QC
            </label>
            <label class="modal-type-pill">
              <input type="radio" name="task_type" value="cp"> CP
            </label>
          </div>
          <button type="button" class="btn-close btn-close-white ms-1" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
      </div>

      <div class="modal-body">
        <form id="createTaskForm">
          @csrf
          <input type="hidden" name="customer_id" value="{{ $project->customer_id }}">
          <input type="hidden" name="customer_project_id" value="{{ $project->id }}">

          <!-- Recurring Toggle -->
          <div class="form-accent" id="recurrenceSection">
            <div class="chip-row">
              <div class="chip-title"><i class="bi bi-arrow-repeat"></i> Recurring Schedule</div>
              <label class="chip-toggle">
                <span>Enable</span>
                <input class="form-check-input m-0" type="checkbox" id="is_recurring" name="is_recurring">
              </label>
            </div>
            <div id="recurrencePanel" class="mt-2 pt-2 border-top" style="display:none;">
              <div class="row g-2">
                <div class="col-6 col-md-4">
                  <label class="form-label">Repeat</label>
                  <select id="recurrence_type" name="recurrence_type" class="form-select form-select-sm no-nx-select">
                    <option value="daily">Daily</option>
                    <option value="weekly">Weekly</option>
                    <option value="monthly">Monthly</option>
                    <option value="yearly">Yearly</option>
                  </select>
                </div>
                <div class="col-6 col-md-4">
                  <label class="form-label">Every (Interval)</label>
                  <input type="number" min="1" value="1" id="recurrence_interval" name="recurrence_interval" class="form-control form-control-sm">
                </div>
                <div class="col-12 col-md-4">
                  <label class="form-label">End Date</label>
                  <input type="date" id="recurrence_end_date" name="recurrence_end_date" class="form-control form-control-sm">
                </div>
              </div>
              <div id="recurrence_weekly" class="mt-2" style="display:none;">
                <label class="form-label">On Days</label>
                <div class="d-flex flex-wrap gap-2">
                  @foreach(['mon' => 'Mon', 'tue' => 'Tue', 'wed' => 'Wed', 'thu' => 'Thu', 'fri' => 'Fri', 'sat' => 'Sat', 'sun' => 'Sun'] as $dKey => $dLabel)
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="recurrence_days_of_week[]" value="{{ $dKey }}" id="dow_{{ $dKey }}">
                      <label class="form-check-label small" for="dow_{{ $dKey }}">{{ $dLabel }}</label>
                    </div>
                  @endforeach
                </div>
              </div>
              <div id="recurrence_monthly" class="mt-2" style="display:none;">
                <label class="form-label">On Day of Month</label>
                <input type="number" id="recurrence_day_of_month" name="recurrence_day_of_month" class="form-control form-control-sm" min="1" max="31" placeholder="1-31">
              </div>
              <div id="recurrence_yearly" class="mt-2" style="display:none;">
                <label class="form-label">In Months</label>
                <div class="row g-1">
                  @foreach([1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'May',6=>'Jun',7=>'Jul',8=>'Aug',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dec'] as $mNum => $mName)
                    <div class="col-4 col-md-2">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="recurrence_months[]" value="{{ $mNum }}" id="m_{{ $mNum }}">
                        <label class="form-check-label small" for="m_{{ $mNum }}">{{ $mName }}</label>
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>
            </div>
          </div>

          <div class="row g-2 mb-2">
            <div class="col-md-5">
              <div class="mb-2">
                <label class="form-label" id="label_customer">Client</label>
                <input type="text" class="form-control form-control-sm bg-light" value="{{ optional($project->customer)->company_name ?? optional($project->customer)->name ?? 'N/A' }}" readonly>
              </div>
              <div>
                <label class="form-label">Project</label>
                <input type="text" class="form-control form-control-sm bg-light" value="{{ $project->project_name }}" readonly>
              </div>
            </div>
            <div class="col-md-7">
              <label class="form-label" id="label_user">Assign To <span class="text-danger">*</span></label>
              <div id="assignUsersGrid" class="assign-users-grid" data-input-name="user_ids[]"></div>
            </div>
          </div>

          <div class="row g-2 mb-2">
            <div class="col-md-6">
              <label for="task_name" class="form-label" id="label_task_name">Task Name <span class="text-danger">*</span></label>
              <input type="text" name="task_name" id="task_name" class="form-control form-control-sm" required placeholder="Enter task title...">
            </div>
            <div class="col-md-3">
              <label for="task_estimated_efforts" class="form-label">Estimated Efforts</label>
              <input type="text" name="estimated_efforts" id="task_estimated_efforts" class="form-control form-control-sm" placeholder="e.g. 2h, 3 days">
            </div>
            <div class="col-md-3">
              <label for="task_due_date" class="form-label" id="label_due_date">Due Date</label>
              <input type="date" name="due_date" id="task_due_date" class="form-control form-control-sm">
            </div>
          </div>

          <div class="row g-2">
            <div class="col-12 col-md-8">
              <div class="mb-2">
                <label for="task_description" class="form-label" id="label_task_desc">Description <span class="text-danger">*</span></label>
                <textarea name="task" id="task_description" class="form-control form-control-sm" rows="3" required placeholder="Describe task requirements..."></textarea>
              </div>
              <div class="row g-2">
                <div class="col-6">
                  <label for="task_status_id" class="form-label" id="label_task_status">Status <span class="text-danger">*</span></label>
                  <select name="task_status_id" id="task_status_id" class="form-select form-select-sm no-nx-select" required>
                    <option value="">Select Status</option>
                  </select>
                </div>
                <div class="col-6">
                  <label for="task_priority_id" class="form-label" id="label_task_priority">Priority</label>
                  <select name="task_priority_id" id="task_priority_id" class="form-select form-select-sm no-nx-select">
                    <option value="">Select Priority</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="col-12 col-md-4">
              <label class="form-label">Attachments</label>
              <div class="compact-dropzone" data-target="task_images" onclick="document.getElementById('task_images').click()">
                <i class="bi bi-cloud-arrow-up text-primary mb-1" style="font-size: 22px;"></i>
                <span class="fw-bold text-dark" style="font-size: 12px;">Click or Drop Images</span>
                <span class="text-muted" style="font-size: 11px;">Supports PNG, JPG, Paste</span>
                <input type="file" name="images[]" id="task_images" class="d-none" multiple accept="image/*">
              </div>
              <div id="imagePreview" class="mt-2 d-flex gap-2 flex-wrap"></div>
              <div id="selectedImagesList" class="mt-1"></div>
            </div>
          </div>

          <div class="modal-footer border-0 px-0 pb-0 mt-3">
            <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-sm text-white fw-bold px-4" id="createTaskSubmitBtn" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">Submit Task</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- ── Edit Task Modal ── -->
<div class="modal fade proj-modal" id="editTaskModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" style="font-size: 15px;"><i class="bi bi-pencil-square me-1"></i> Edit Task</h5>
        <div class="d-flex align-items-center gap-2 ms-auto">
          <div class="modal-type-pills">
            <label class="modal-type-pill" for="edit_task_type_task">
              <input type="radio" name="edit_task_type" id="edit_task_type_task" value="task" checked> Task
            </label>
            <label class="modal-type-pill" for="edit_task_type_qc">
              <input type="radio" name="edit_task_type" id="edit_task_type_qc" value="qc"> QC
            </label>
            <label class="modal-type-pill" for="edit_task_type_cp">
              <input type="radio" name="edit_task_type" id="edit_task_type_cp" value="cp"> CP
            </label>
          </div>
          <button type="button" class="btn-close btn-close-white ms-1" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
      </div>

      <div class="modal-body">
        <form id="editTaskForm">
          @csrf
          <input type="hidden" id="edit_task_id" name="task_id">

          <!-- Recurring (Edit) -->
          <div class="form-accent" id="edit_recurrenceSection">
            <div class="chip-row">
              <div class="chip-title"><i class="bi bi-arrow-repeat"></i> Recurring Schedule</div>
              <label class="chip-toggle">
                <span>Enable</span>
                <input class="form-check-input m-0" type="checkbox" id="edit_is_recurring" name="is_recurring">
              </label>
            </div>
            <div id="edit_recurrencePanel" class="mt-2 pt-2 border-top" style="display:none;">
              <div class="row g-2">
                <div class="col-6 col-md-4">
                  <label class="form-label">Repeat</label>
                  <select id="edit_recurrence_type" name="recurrence_type" class="form-select form-select-sm no-nx-select">
                    <option value="daily">Daily</option>
                    <option value="weekly">Weekly</option>
                    <option value="monthly">Monthly</option>
                    <option value="yearly">Yearly</option>
                  </select>
                </div>
                <div class="col-6 col-md-4">
                  <label class="form-label">Every (Interval)</label>
                  <input type="number" min="1" value="1" id="edit_recurrence_interval" name="recurrence_interval" class="form-control form-control-sm">
                </div>
                <div class="col-12 col-md-4">
                  <label class="form-label">End Date</label>
                  <input type="date" id="edit_recurrence_end_date" name="recurrence_end_date" class="form-control form-control-sm">
                </div>
              </div>
              <div id="edit_recurrence_weekly" class="mt-2" style="display:none;">
                <label class="form-label">On Days</label>
                <div class="d-flex flex-wrap gap-2">
                  @foreach(['mon' => 'Mon', 'tue' => 'Tue', 'wed' => 'Wed', 'thu' => 'Thu', 'fri' => 'Fri', 'sat' => 'Sat', 'sun' => 'Sun'] as $dKey => $dLabel)
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="recurrence_days_of_week[]" value="{{ $dKey }}" id="edit_dow_{{ $dKey }}">
                      <label class="form-check-label small" for="edit_dow_{{ $dKey }}">{{ $dLabel }}</label>
                    </div>
                  @endforeach
                </div>
              </div>
              <div id="edit_recurrence_monthly" class="mt-2" style="display:none;">
                <label class="form-label">On Day of Month</label>
                <input type="number" id="edit_recurrence_day_of_month" name="recurrence_day_of_month" class="form-control form-control-sm" min="1" max="31" placeholder="1-31">
              </div>
              <div id="edit_recurrence_yearly" class="mt-2" style="display:none;">
                <label class="form-label">In Months</label>
                <div class="row g-1">
                  @foreach([1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'May',6=>'Jun',7=>'Jul',8=>'Aug',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dec'] as $mNum => $mName)
                    <div class="col-4 col-md-2">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="recurrence_months[]" value="{{ $mNum }}" id="edit_m_{{ $mNum }}">
                        <label class="form-check-label small" for="edit_m_{{ $mNum }}">{{ $mName }}</label>
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>
            </div>
          </div>

          <div class="row g-2 mb-2">
            <div class="col-md-5">
              <div class="mb-2">
                <label class="form-label">Client</label>
                <input type="text" class="form-control form-control-sm bg-light" value="{{ optional($project->customer)->company_name ?? optional($project->customer)->name ?? 'N/A' }}" readonly>
              </div>
              <div>
                <label class="form-label">Project</label>
                <input type="text" class="form-control form-control-sm bg-light" value="{{ $project->project_name }}" readonly>
              </div>
            </div>
            <div class="col-md-7">
              <label class="form-label">Assign To <span class="text-danger">*</span></label>
              <div id="editAssignUsersGrid" class="assign-users-grid" data-input-name="user_ids[]"></div>
            </div>
          </div>

          <div class="row g-2 mb-2">
            <div class="col-md-6">
              <label for="edit_task_name" class="form-label">Task Name <span class="text-danger">*</span></label>
              <input type="text" name="task_name" id="edit_task_name" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-3">
              <label for="edit_estimated_efforts" class="form-label">Estimated Efforts</label>
              <input type="text" name="estimated_efforts" id="edit_estimated_efforts" class="form-control form-control-sm" placeholder="e.g. 2h, 3 days">
            </div>
            <div class="col-md-3">
              <label for="edit_due_date" class="form-label">Due Date</label>
              <input type="date" name="due_date" id="edit_due_date" class="form-control form-control-sm">
            </div>
          </div>

          <div class="row g-2">
            <div class="col-12 col-md-8">
              <div class="mb-2">
                <label for="edit_task_description" class="form-label">Description <span class="text-danger">*</span></label>
                <textarea name="task" id="edit_task_description" class="form-control form-control-sm" rows="3" required></textarea>
              </div>
              <div class="row g-2">
                <div class="col-6">
                  <label for="edit_task_status_id" class="form-label">Status <span class="text-danger">*</span></label>
                  <select name="task_status_id" id="edit_task_status_id" class="form-select form-select-sm no-nx-select" required></select>
                </div>
                <div class="col-6">
                  <label for="edit_task_priority_id" class="form-label">Priority</label>
                  <select name="task_priority_id" id="edit_task_priority_id" class="form-select form-select-sm no-nx-select"></select>
                </div>
              </div>
            </div>

            <div class="col-12 col-md-4">
              <label class="form-label">Add Images</label>
              <div class="compact-dropzone" data-target="edit_task_images" onclick="document.getElementById('edit_task_images').click()">
                <i class="bi bi-cloud-arrow-up text-primary mb-1" style="font-size: 22px;"></i>
                <span class="fw-bold text-dark" style="font-size: 12px;">Click or Drop Images</span>
                <input type="file" name="images[]" id="edit_task_images" class="d-none" multiple accept="image/*">
              </div>
              <div id="editImagePreview" class="mt-2 d-flex gap-2 flex-wrap"></div>
              <div class="mt-2 pt-2 border-top">
                <label class="form-label mb-1">Existing Images</label>
                <div id="existingImagesList" class="d-flex flex-wrap gap-2"></div>
              </div>
            </div>
          </div>

          <div class="modal-footer border-0 px-0 pb-0 mt-3">
            <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-sm text-white fw-bold px-4" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">Update Task</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- ── View Task Modal ── -->
<div class="modal fade proj-modal" id="viewTaskModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" style="font-size: 15px;"><i class="bi bi-card-text me-1"></i> Task Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="bg-white border rounded-3 p-3 mb-3">
          <h6 class="fw-bold text-dark mb-3" id="view_task_name" style="font-size: 16px;"></h6>
          <div class="row g-2" style="font-size: 12.5px;">
            <div class="col-md-6"><span class="text-muted fw-semibold">Customer:</span> <span class="fw-bold text-dark" id="view_customer"></span></div>
            <div class="col-md-6"><span class="text-muted fw-semibold">Project:</span> <span class="fw-bold text-dark" id="view_project_name"></span></div>
            <div class="col-md-6"><span class="text-muted fw-semibold">Assigned To:</span> <span class="fw-bold text-dark" id="view_assigned_to"></span></div>
            <div class="col-md-6"><span class="text-muted fw-semibold">Created By:</span> <span class="fw-bold text-dark" id="view_created_by"></span></div>
            <div class="col-md-6"><span class="text-muted fw-semibold">Due Date:</span> <span class="fw-bold text-dark" id="view_due_date"></span></div>
            <div class="col-md-6"><span class="text-muted fw-semibold">Est. Efforts:</span> <span class="fw-bold text-dark" id="view_efforts"></span></div>
          </div>
        </div>

        <div class="bg-white border rounded-3 p-3 mb-3">
          <div class="text-muted fw-bold text-uppercase mb-1" style="font-size: 11px;">Description</div>
          <p id="view_task_description" class="mb-0 text-dark" style="font-size: 13px; white-space: pre-wrap; line-height: 1.5;"></p>
        </div>

        <div class="bg-white border rounded-3 p-3">
          <div class="text-muted fw-bold text-uppercase mb-2" style="font-size: 11px;">Attachments</div>
          <div id="view_task_images" class="d-flex flex-wrap gap-2"></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const projectId = {{ $project->id }};
    let projectTasks = [];
    let allProjectWorklogs = [];
    let globalUsers = [];
    let taskOptionsLoaded = false;

    // ── Escape HTML Helper ──
    function esc(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    // Initial Load
    loadTaskOptions();
    fetchProjectTasks();
    fetchProjectWorklogs();

    // ── Header Tab Switcher (Tasks vs Worklogs) ──
    $(document).on('click', '.proj-tab-btn', function() {
        $('.proj-tab-btn').removeClass('active');
        $(this).addClass('active');
        let target = $(this).data('target');
        $('.proj-tab-pane').hide();
        $(target).fadeIn(140);
    });

    // ── Header Inline Status & Favourite Toggle ──
    $('#headerProjectStatus').on('change', function() {
        let $sel = $(this);
        let newStatus = $sel.val();

        $sel.removeClass('is-ongoing is-completed is-closed');
        if (newStatus === 'Completed') $sel.addClass('is-completed');
        else if (newStatus === 'Closed') $sel.addClass('is-closed');
        else $sel.addClass('is-ongoing');

        $.ajax({
            url: `/projects/${projectId}/update-status`,
            type: 'PUT',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                status: newStatus
            },
            success: function(response) {
                if (!response.success) {
                    alert(response.message || 'Failed to update status');
                }
            },
            error: function() {
                alert('Error updating project status');
            }
        });
    });

    $('#headerFavBtn').on('click', function() {
        let $btn = $(this);
        $.ajax({
            url: `/projects/${projectId}/toggle-favourite`,
            type: 'POST',
            data: { _token: $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                if (response.success) {
                    if (response.is_favourite) {
                        $btn.addClass('active pop').find('i').removeClass('bi-star').addClass('bi-star-fill');
                    } else {
                        $btn.removeClass('active pop').find('i').removeClass('bi-star-fill').addClass('bi-star');
                    }
                    setTimeout(() => $btn.removeClass('pop'), 350);
                }
            }
        });
    });

    // ── Tasks Filter Drawer & Reset ──
    $('#toggleTaskFilterBtn').on('click', function() {
        $('#taskFilterDrawer').slideToggle(200);
        $(this).toggleClass('active');
    });

    function updateTaskFilterBadge() {
        const count = [
            $('#filter_user').val(),
            $('#filter_status').val(),
            $('#filter_priority').val(),
            $('#filter_type').val()
        ].filter(Boolean).length;

        if (count > 0) {
            $('#taskFilterCountBadge').text(count).show();
            $('#toggleTaskFilterBtn').css({'border-color': '#1D74F9', 'color': '#1D74F9'});
        } else {
            $('#taskFilterCountBadge').hide();
            $('#toggleTaskFilterBtn').css({'border-color': '#E2E8F0', 'color': '#475569'});
        }
    }

    $('#resetTaskFiltersBtn').on('click', function() {
        $('#filter_user, #filter_status, #filter_priority, #filter_type, #taskSearch').val('');
        updateTaskFilterBadge();
        filterAndRenderTasks();
    });

    $('#filter_user, #filter_status, #filter_priority, #filter_type').on('change', function() {
        updateTaskFilterBadge();
        filterAndRenderTasks();
    });

    $('#taskSearch').on('keyup', function() {
        filterAndRenderTasks();
    });

    $('#btnRefreshTasks').on('click', function() {
        fetchProjectTasks();
    });

    $('#addTaskBtn').on('click', function() {
        $('#createTaskModal').modal('show');
    });

    // ── Worklogs Filter Drawer & Reset ──
    $('#toggleWorklogFilterBtn').on('click', function() {
        $('#worklogFilterDrawer').slideToggle(200);
        $(this).toggleClass('active');
    });

    function updateWorklogFilterBadge() {
        const count = [
            $('#filter_worklog_user').val(),
            $('#filter_worklog_module').val(),
            $('#filter_start_date').val(),
            $('#filter_end_date').val()
        ].filter(Boolean).length;

        if (count > 0) {
            $('#worklogFilterCountBadge').text(count).show();
            $('#toggleWorklogFilterBtn').css({'border-color': '#1D74F9', 'color': '#1D74F9'});
        } else {
            $('#worklogFilterCountBadge').hide();
            $('#toggleWorklogFilterBtn').css({'border-color': '#E2E8F0', 'color': '#475569'});
        }
    }

    $('#resetWorklogFiltersBtn').on('click', function() {
        $('#filter_worklog_user, #filter_worklog_module, #filter_start_date, #filter_end_date, #worklogSearch').val('');
        updateWorklogFilterBadge();
        fetchProjectWorklogs();
    });

    $('#filter_worklog_user, #filter_worklog_module, #filter_start_date, #filter_end_date').on('change', function() {
        updateWorklogFilterBadge();
        fetchProjectWorklogs();
    });

    $('#worklogSearch').on('keyup', function() {
        filterAndRenderWorklogs();
    });

    $('#btnRefreshWorklogs').on('click', function() {
        fetchProjectWorklogs();
    });

    // ── Load Task & Filter Options ──
    function loadTaskOptions() {
        if (taskOptionsLoaded) return;

        $.get("{{ route('task.users') }}", function(data) {
            globalUsers = Array.isArray(data) ? data : [];
            renderUserCheckboxes();

            let filterOptions = '<option value="">All Users</option>';
            globalUsers.forEach(u => {
                filterOptions += `<option value="${u.id}">${esc(u.name)}</option>`;
            });
            $('#filter_user').html(filterOptions);

            let prevWorklogUser = $('#filter_worklog_user').val();
            $('#filter_worklog_user').html(filterOptions);
            if (prevWorklogUser) $('#filter_worklog_user').val(prevWorklogUser);
        });

        $.get("{{ route('task.statuses') }}", function(data) {
            let options = '<option value="">Select Status</option>';
            let filterOptions = '<option value="">All Statuses</option><option value="done">Done</option>';

            (data || []).forEach(s => {
                options += `<option value="${s.id}">${esc(s.name)}</option>`;
                filterOptions += `<option value="${s.id}">${esc(s.name)}</option>`;
            });
            $('#task_status_id, #edit_task_status_id').html(options);
            $('#filter_status').html(filterOptions);

            const pending = (data || []).find(s => s.name.toLowerCase() === 'pending');
            if (pending) $('#task_status_id').val(pending.id);
        });

        $.get("{{ route('task.priorities') }}", function(data) {
            let options = '<option value="">Select Priority</option>';
            let filterOptions = '<option value="">All Priorities</option>';
            (data || []).forEach(p => {
                options += `<option value="${p.id}">${esc(p.name)}</option>`;
                filterOptions += `<option value="${p.id}">${esc(p.name)}</option>`;
            });
            $('#task_priority_id, #edit_task_priority_id').html(options);
            $('#filter_priority').html(filterOptions);
        });

        taskOptionsLoaded = true;
    }

    function renderUserCheckboxes() {
        if (!globalUsers.length) {
            $('.assign-users-grid').html('<small class="text-danger">No users found</small>');
            return;
        }
        let htmlCreate = '';
        let htmlEdit = '';
        globalUsers.forEach(user => {
            htmlCreate += `
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="user_ids[]" value="${user.id}" id="user_${user.id}">
                <label class="form-check-label" for="user_${user.id}">${esc(user.name)}</label>
              </div>
            `;
            htmlEdit += `
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="user_ids[]" value="${user.id}" id="edit_user_${user.id}">
                <label class="form-check-label" for="edit_user_${user.id}">${esc(user.name)}</label>
              </div>
            `;
        });
        $('#assignUsersGrid').html(htmlCreate);
        $('#editAssignUsersGrid').html(htmlEdit);
    }

    // ── Recurrence & Task Type Logic ──
    function setupRecurrenceLogic(prefix = '') {
        $(`#${prefix}is_recurring`).on('change', function() {
            if ($(this).is(':checked')) {
                $(`#${prefix}recurrencePanel`).slideDown(180);
            } else {
                $(`#${prefix}recurrencePanel`).slideUp(180);
            }
        });

        $(`#${prefix}recurrence_type`).on('change', function() {
            const val = $(this).val();
            $(`#${prefix}recurrence_weekly, #${prefix}recurrence_monthly, #${prefix}recurrence_yearly`).hide();
            if (val === 'weekly') $(`#${prefix}recurrence_weekly`).show();
            else if (val === 'monthly') $(`#${prefix}recurrence_monthly`).show();
            else if (val === 'yearly') $(`#${prefix}recurrence_yearly`).show();
        });
    }
    setupRecurrenceLogic('');
    setupRecurrenceLogic('edit_');

    $(document).on('change', 'input[name="task_type"]', function() {
        const type = $(this).val();
        if (type === 'qc' || type === 'cp') {
            $('#recurrenceSection').hide();
            $('#is_recurring').prop('checked', false).trigger('change');
        } else {
            $('#recurrenceSection').show();
        }
        const label = type === 'qc' ? 'Create QC' : (type === 'cp' ? 'Create CP' : 'Create Task');
        $('#createTaskModalLabel').text(label);
    });

    window.updateEditTypeState = function() {
        const type = $('input[name="edit_task_type"]:checked').val() || 'task';
        if (type === 'qc' || type === 'cp') {
            $('#edit_recurrenceSection').hide();
            $('#edit_is_recurring').prop('checked', false).trigger('change');
            $('#edit_recurrencePanel').hide();
        } else {
            $('#edit_recurrenceSection').show();
        }
    };
    $(document).on('change', 'input[name="edit_task_type"]', updateEditTypeState);

    // ── Create Task Form Submit ──
    $('#createTaskForm').on('submit', function(e) {
        e.preventDefault();

        if ($('#assignUsersGrid input[name="user_ids[]"]:checked').length === 0) {
            alert('Please select at least one user.');
            return;
        }

        let formData = new FormData(this);
        formData.append('task_type', $('input[name="task_type"]:checked').val() || 'task');
        formData.set('estimated_efforts', $('#task_estimated_efforts').val() || '');
        formData.delete('user_ids[]');
        $('#assignUsersGrid input[name="user_ids[]"]:checked').each(function() {
            formData.append('user_ids[]', $(this).val());
        });

        let $btn = $('#createTaskSubmitBtn');
        $btn.prop('disabled', true).text('Saving...');

        $.ajax({
            url: "{{ route('task.store') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function() {
                $btn.prop('disabled', false).text('Submit Task');
                $('#createTaskModal').modal('hide');
                $('#createTaskForm')[0].reset();
                $('#imagePreview').empty();
                $('#recurrencePanel').hide();
                $('#recurrenceSection').show();
                fetchProjectTasks();
            },
            error: function(xhr) {
                $btn.prop('disabled', false).text('Submit Task');
                alert('Error creating task: ' + (xhr.responseJSON?.message || xhr.responseText));
            }
        });
    });

    // ── Fetch & Render Tasks ──
    function fetchProjectTasks() {
        $('#projectTasksTable tbody').html('<tr><td colspan="10" class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading project tasks...</td></tr>');

        $.ajax({
            url: `/task/project/${projectId}`,
            type: "GET",
            dataType: 'json',
            success: function(data) {
                projectTasks = Array.isArray(data) ? data : [];
                $('#tasksCountBadge').text(projectTasks.length);
                filterAndRenderTasks();
            },
            error: function() {
                $('#projectTasksTable tbody').html('<tr><td colspan="10" class="text-center py-4 text-danger"><i class="bi bi-exclamation-triangle me-1"></i> Failed to load tasks.</td></tr>');
            }
        });
    }

    function filterAndRenderTasks() {
        const term = ($('#taskSearch').val() || '').toLowerCase().trim();
        const fUser = $('#filter_user').val();
        const fStatus = $('#filter_status').val();
        const fPriority = $('#filter_priority').val();
        const fType = $('#filter_type').val();

        const filtered = projectTasks.filter(task => {
            if (term) {
                const name = (task.task_name || '').toLowerCase();
                const desc = (task.task || '').toLowerCase();
                const creatorName = (task.creator && task.creator.name) ? task.creator.name.toLowerCase() : '';
                const primaryAssignee = (task.user && task.user.name) ? task.user.name.toLowerCase() : '';
                const assignees = (task.assigned_users && task.assigned_users.length)
                    ? task.assigned_users.map(u => (u.name || '').toLowerCase()).join(' ')
                    : '';

                if (!name.includes(term) && !desc.includes(term) && !creatorName.includes(term) && !primaryAssignee.includes(term) && !assignees.includes(term)) {
                    return false;
                }
            }

            if (fUser) {
                const hasUser = task.assigned_users && task.assigned_users.some(u => u.id == fUser);
                const isSingleUser = task.user_id == fUser;
                if (!hasUser && !isSingleUser) return false;
            }

            if (fStatus) {
                if (fStatus === 'done') {
                    if (!task.is_done && (!task.status || task.status.name.toLowerCase() !== 'done')) return false;
                } else {
                    if (task.task_status_id != fStatus) return false;
                }
            }

            if (fPriority && task.task_priority_id != fPriority) return false;

            if (fType) {
                const tType = task.task_type || 'task';
                if (tType !== fType) return false;
            }

            return true;
        });

        renderTasksTable(filtered);
    }

    function isDateOverdue(dateString) {
        if (!dateString) return false;
        const now = new Date();
        const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        let due = new Date(dateString);
        due.setHours(0, 0, 0, 0);
        return due < today;
    }

    function renderTasksTable(tasks) {
        if (!tasks.length) {
            $('#projectTasksTable tbody').html('<tr><td colspan="10" class="text-center py-5 text-muted"><i class="bi bi-check2-square fs-3 d-block mb-2"></i>No tasks found matching your filters.</td></tr>');
            return;
        }

        let html = '';
        tasks.forEach(task => {
            const statusName = (task.status && task.status.name) ? task.status.name.toLowerCase() : '';
            const isTaskCompleted = task.is_done || statusName === 'done' || statusName.includes('complete');
            const isOverdue = Boolean(task.due_date && !isTaskCompleted && isDateOverdue(task.due_date));
            const rowClass = isOverdue ? 'row-overdue' : '';

            let statusHtml = '';
            if (task.is_done) {
                statusHtml = '<span class="badge" style="background:#ECFDF5; color:#047857; border:1px solid #A7F3D0; font-weight:700;">Done</span>';
            } else if (task.status) {
                const col = task.status.color || '#475569';
                statusHtml = `<span class="badge" style="background:${col}18; color:${col}; border:1px solid ${col}40; font-weight:700;">${esc(task.status.name)}</span>`;
            } else {
                statusHtml = '<span class="badge" style="background:#FFFBEB; color:#B45309; border:1px solid #FDE68A; font-weight:700;">Pending</span>';
            }

            let priorityHtml = '<span class="text-muted small">N/A</span>';
            if (task.priority) {
                const pCol = task.priority.color || '#64748B';
                priorityHtml = `<span class="fw-bold" style="color:${pCol}; font-size:12px;">${esc(task.priority.name)}</span>`;
            }

            let assignedTo = 'Unassigned';
            if (task.assigned_users && task.assigned_users.length > 0) {
                assignedTo = task.assigned_users.map(u => u.name).join(', ');
            } else if (task.user) {
                assignedTo = task.user.name;
            }

            let typeKey = (task.task_type || 'task').toLowerCase();
            let typeStyle = 'background:#EFF6FF; color:#1D74F9; border:1px solid #DBEAFE;';
            if (typeKey === 'qc') typeStyle = 'background:#ECFEFF; color:#0891B2; border:1px solid #A5F3FC;';
            else if (typeKey === 'cp') typeStyle = 'background:#FEF2F2; color:#DC2626; border:1px solid #FECACA;';

            let dueDateRaw = task.due_date ? new Date(task.due_date).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) : 'N/A';
            let dueDateHtml = isOverdue
                ? `<span class="badge" style="background:#FEF2F2; color:#DC2626; border:1px solid #FECACA; font-weight:700;" title="Overdue">${dueDateRaw}</span>`
                : `<span class="text-secondary fw-semibold" style="font-size:12px;">${dueDateRaw}</span>`;

            let createdBy = task.creator ? task.creator.name : (task.user ? task.user.name : 'System');
            let createdAt = task.created_at ? new Date(task.created_at).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) : 'N/A';
            let imgCount = (task.images && task.images.length) ? `<span class="ms-1 text-muted" style="font-size:11px;"><i class="bi bi-paperclip"></i>${task.images.length}</span>` : '';

            let doneBtn = task.is_done
                ? `<button type="button" class="proj-act-btn is-undo" onclick="toggleDone(${task.id})" title="Mark Pending"><i class="bi bi-arrow-counterclockwise"></i></button>`
                : `<button type="button" class="proj-act-btn is-done" onclick="toggleDone(${task.id})" title="Mark Done"><i class="bi bi-check-lg"></i></button>`;

            html += `
              <tr class="${rowClass}">
                <td class="ps-3">
                  <a href="javascript:void(0)" onclick="viewTaskDetails(${task.id})" class="fw-bold text-dark text-decoration-none d-inline-flex align-items-center" title="${esc(task.task_name)}">
                    <span class="text-truncate" style="max-width: 210px;">${esc(task.task_name || 'N/A')}</span>${imgCount}
                  </a>
                </td>
                <td><span class="d-block text-truncate text-secondary" style="max-width: 165px; font-size: 12.5px;" title="${esc(assignedTo)}">${esc(assignedTo)}</span></td>
                <td><span class="text-muted fw-semibold" style="font-size: 12px;">${esc(task.estimated_efforts || '—')}</span></td>
                <td><span class="badge" style="${typeStyle} font-size: 10.5px; font-weight: 700;">${esc(typeKey.toUpperCase())}</span></td>
                <td>${priorityHtml}</td>
                <td>${statusHtml}</td>
                <td>${dueDateHtml}</td>
                <td><span class="text-muted" style="font-size: 12px;">${esc(createdBy)}</span></td>
                <td><span class="text-muted" style="font-size: 12px;">${createdAt}</span></td>
                <td class="text-end pe-3">
                  <div class="d-inline-flex align-items-center gap-1">
                    <button type="button" class="proj-act-btn is-edit" onclick="editTask(${task.id})" title="Edit Task"><i class="bi bi-pencil"></i></button>
                    ${doneBtn}
                    <button type="button" class="proj-act-btn is-poke" onclick="pokeTask(${task.id})" title="Poke Assignee"><i class="bi bi-bell"></i></button>
                    <button type="button" class="proj-act-btn is-delete" onclick="deleteTask(${task.id})" title="Delete Task"><i class="bi bi-trash"></i></button>
                  </div>
                </td>
              </tr>
            `;
        });

        $('#projectTasksTable tbody').html(html);
    }

    // ── Task Row Actions ──
    window.toggleDone = function(id) {
        if (!confirm('Are you sure you want to change the status of this task?')) return;
        $.post(`/task/${id}/toggle-done`, { _token: $('meta[name="csrf-token"]').attr('content') })
            .done(function() { fetchProjectTasks(); })
            .fail(function() { alert('Error updating task status'); });
    };

    window.pokeTask = function(id) {
        $.post(`/task/${id}/poke`, { _token: $('meta[name="csrf-token"]').attr('content') })
            .done(function() { alert('Poke sent successfully!'); })
            .fail(function() { alert('Error sending poke'); });
    };

    window.deleteTask = function(id) {
        if (!confirm('Are you sure you want to delete this task?')) return;
        $.ajax({
            url: `/task/${id}`,
            type: 'DELETE',
            data: { _token: $('meta[name="csrf-token"]').attr('content') },
            success: function() { fetchProjectTasks(); },
            error: function() { alert('Error deleting task'); }
        });
    };

    // ── Edit Task Modal ──
    window.editTask = function(id) {
        const task = projectTasks.find(t => t.id === id);
        if (!task) return;

        $('#edit_task_id').val(task.id);
        $('#edit_task_name').val(task.task_name);
        $('#edit_task_description').val(task.task);
        $('#edit_estimated_efforts').val(task.estimated_efforts || '');
        $('#edit_due_date').val(task.due_date ? task.due_date.substring(0, 10) : '');

        const type = task.task_type || 'task';
        $(`input[name="edit_task_type"][value="${type}"]`).prop('checked', true);
        updateEditTypeState();

        $('#edit_task_status_id').val(task.task_status_id);
        $('#edit_task_priority_id').val(task.task_priority_id);

        $('#editAssignUsersGrid input[name="user_ids[]"]').prop('checked', false);
        if (task.assigned_users) {
            task.assigned_users.forEach(u => {
                $(`#editAssignUsersGrid input[value="${u.id}"]`).prop('checked', true);
            });
        }

        $('#edit_is_recurring').prop('checked', task.is_recurring == 1);
        if (task.is_recurring == 1) {
            $('#edit_recurrencePanel').show();
            $('#edit_recurrence_type').val(task.recurrence_type || 'daily').trigger('change');
            $('#edit_recurrence_interval').val(task.recurrence_interval || 1);
            $('#edit_recurrence_end_date').val(task.recurrence_end_date ? task.recurrence_end_date.substring(0, 10) : '');
        } else {
            $('#edit_recurrencePanel').hide();
        }

        let imgsHtml = '';
        if (task.images && task.images.length) {
            task.images.forEach(img => {
                let src = `/task/${task.id}/image/${img.id}`;
                imgsHtml += `
                  <div class="position-relative d-inline-block" id="img_container_${img.id}">
                    <a href="${src}" target="_blank">
                      <img src="${src}" style="width: 52px; height: 52px; object-fit: cover; border-radius: 6px; border: 1px solid #E2E8F0;">
                    </a>
                    <button type="button" class="btn btn-danger position-absolute top-0 end-0 p-0" style="width:17px;height:17px;line-height:15px;font-size:10px;border-radius:50%;" onclick="deleteTaskImage(${task.id}, ${img.id})">&times;</button>
                  </div>
                `;
            });
        } else {
            imgsHtml = '<span class="text-muted small">No images attached.</span>';
        }
        $('#existingImagesList').html(imgsHtml);
        $('#edit_task_images').val('');
        $('#editImagePreview').empty();

        $('#editTaskModal').modal('show');
    };

    $('#editTaskForm').on('submit', function(e) {
        e.preventDefault();
        let id = $('#edit_task_id').val();
        let formData = new FormData(this);
        formData.append('task_type', $('input[name="edit_task_type"]:checked').val() || 'task');
        formData.set('estimated_efforts', $('#edit_estimated_efforts').val() || '');
        formData.delete('user_ids[]');
        $('#editAssignUsersGrid input[name="user_ids[]"]:checked').each(function() {
            formData.append('user_ids[]', $(this).val());
        });
        formData.append('_method', 'PUT');

        let $submit = $(this).find('button[type="submit"]');
        $submit.prop('disabled', true).text('Updating...');

        $.ajax({
            url: `/task/${id}`,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function() {
                $submit.prop('disabled', false).text('Update Task');
                $('#editTaskModal').modal('hide');
                fetchProjectTasks();
            },
            error: function(xhr) {
                $submit.prop('disabled', false).text('Update Task');
                alert('Error updating task: ' + (xhr.responseJSON?.message || 'Unknown error'));
            }
        });
    });

    window.deleteTaskImage = function(taskId, imageId) {
        if (!confirm('Delete this image?')) return;
        $.ajax({
            url: `/task/${taskId}/image/${imageId}`,
            type: 'DELETE',
            data: { _token: $('meta[name="csrf-token"]').attr('content') },
            success: function() {
                $(`#img_container_${imageId}`).remove();
                const t = projectTasks.find(x => x.id === taskId);
                if (t && t.images) t.images = t.images.filter(i => i.id !== imageId);
            },
            error: function() { alert('Failed to delete image'); }
        });
    };

    // ── View Task Details Modal ──
    window.viewTaskDetails = function(id) {
        const task = projectTasks.find(t => t.id === id);
        if (!task) return;

        $('#view_task_name').text(task.task_name || 'N/A');
        $('#view_customer').text(task.customer?.company_name || task.customer?.name || '{{ optional($project->customer)->company_name ?? optional($project->customer)->name ?? "N/A" }}');
        $('#view_project_name').text(task.customer_project?.project_name || '{{ $project->project_name }}');

        let assignedTo = 'Unassigned';
        if (task.assigned_users && task.assigned_users.length > 0) {
            assignedTo = task.assigned_users.map(u => u.name).join(', ');
        } else if (task.user) {
            assignedTo = task.user.name;
        }
        $('#view_assigned_to').text(assignedTo);
        $('#view_created_by').text(task.creator?.name || 'System');
        $('#view_due_date').text(task.due_date ? new Date(task.due_date).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) : 'N/A');
        $('#view_efforts').text(task.estimated_efforts || 'N/A');
        $('#view_task_description').text(task.task || 'No description provided.');

        const imagesDiv = $('#view_task_images').empty();
        if (task.images && task.images.length > 0) {
            task.images.forEach(img => {
                let src = `/task/${task.id}/image/${img.id}`;
                imagesDiv.append(`<a href="${src}" target="_blank"><img src="${src}" style="width: 64px; height: 64px; object-fit: cover; border-radius: 8px; border: 1px solid #E2E8F0;"></a>`);
            });
        } else {
            imagesDiv.html('<span class="text-muted small">No attachments.</span>');
        }

        $('#viewTaskModal').modal('show');
    };

    // ── File Upload Preview & Drag/Drop ──
    function renderImagePreviews(files, previewSelector) {
        const $preview = $(previewSelector).empty();
        if (!files) return;
        Array.from(files).forEach(file => {
            if (!file.type.startsWith('image/')) return;
            const reader = new FileReader();
            reader.onload = function(e) {
                $preview.append($('<img>').attr('src', e.target.result).css({
                    width: '48px', height: '48px', objectFit: 'cover', borderRadius: '6px', border: '1px solid #CBD5E1'
                }));
            };
            reader.readAsDataURL(file);
        });
    }

    $(document).on('change', '#task_images, #edit_task_images', function() {
        const isEdit = $(this).attr('id') === 'edit_task_images';
        renderImagePreviews(this.files, isEdit ? '#editImagePreview' : '#imagePreview');
    });

    $('.compact-dropzone').on('dragover', function(e) {
        e.preventDefault();
        $(this).addClass('is-dragover');
    }).on('dragleave drop', function(e) {
        e.preventDefault();
        $(this).removeClass('is-dragover');
        if (e.type === 'drop' && e.originalEvent.dataTransfer && e.originalEvent.dataTransfer.files.length) {
            const targetId = $(this).data('target');
            const input = document.getElementById(targetId);
            if (input) {
                input.files = e.originalEvent.dataTransfer.files;
                $(input).trigger('change');
            }
        }
    });

    // ── Update Project Progress Modal ──
    $('#updateProjectProgressForm').on('submit', function(e) {
        e.preventDefault();
        let percentage = $('#details_new_percentage').val();

        $.ajax({
            url: `{{ route('projects.updateProgress', $project->id) }}`,
            type: 'PATCH',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                completed_percentage: percentage
            },
            success: function() {
                $('#updateProjectProgressModal').modal('hide');
                $('#details-progress-bar').css('width', percentage + '%').attr('aria-valuenow', percentage);
                $('#details-progress-text').text(percentage + '%');
                $('#details_new_percentage').val(percentage);
            },
            error: function() { alert('Failed to update progress'); }
        });
    });

    // ── Remark Management ──
    $('#addRemarkForm').on('submit', function(e) {
        e.preventDefault();
        let $submitBtn = $(this).find('button[type="submit"]');
        let remarkInput = $('#new_remark').val();

        $submitBtn.prop('disabled', true).text('Saving...');

        $.ajax({
            url: "{{ route('projects.remarks.store') }}",
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                customer_project_id: projectId,
                remark: remarkInput
            },
            success: function(response) {
                $submitBtn.prop('disabled', false).text('Save Remark');
                $('#addRemarkModal').modal('hide');
                $('#new_remark').val('');

                let latestHtml = `
                  <span class="fw-semibold text-dark">${esc(response.data.remark)}</span>
                  <span class="text-muted" style="font-size: 11.5px;">
                    — ${esc(response.data.user_name)} • ${esc(response.data.created_at)}
                  </span>
                `;
                $('#latest-remark-container').html(latestHtml);

                let historyHtml = `
                  <div class="remark-item bg-white border rounded-3 p-3 mb-2">
                    <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 11.5px;">
                      <span class="fw-bold text-dark"><i class="bi bi-person-circle text-primary me-1"></i> ${esc(response.data.user_name)}</span>
                      <span class="text-muted">${esc(response.data.created_at)}</span>
                    </div>
                    <div class="text-secondary" style="font-size: 13px; line-height: 1.45;">${esc(response.data.remark)}</div>
                  </div>
                `;
                if ($('#modal-remarks-history-container .fst-italic').length) {
                    $('#modal-remarks-history-container').empty();
                }
                $('#modal-remarks-history-container').prepend(historyHtml);
            },
            error: function() {
                $submitBtn.prop('disabled', false).text('Save Remark');
                alert('Failed to save remark');
            }
        });
    });

    // ── Worklogs Fetch & Render ──
    function fetchProjectWorklogs() {
        $.ajax({
            url: `{{ route('projects.worklogs', $project->id) }}`,
            type: 'GET',
            data: {
                user_id: $('#filter_worklog_user').val(),
                module_id: $('#filter_worklog_module').val(),
                start_date: $('#filter_start_date').val(),
                end_date: $('#filter_end_date').val()
            },
            success: function(response) {
                allProjectWorklogs = Array.isArray(response.worklogs) ? response.worklogs : [];
                $('#worklogsCountBadge').text(allProjectWorklogs.length);
                filterAndRenderWorklogs();
            },
            error: function() {
                $('#worklogsTableBody').html('<tr><td colspan="6" class="text-center py-4 text-danger">Failed to load worklogs.</td></tr>');
            }
        });
    }

    function minutesToHHMM(totalMinutes) {
        let hrs = Math.floor(totalMinutes / 60);
        let mins = totalMinutes % 60;
        return String(hrs).padStart(2, '0') + ':' + String(mins).padStart(2, '0');
    }

    function filterAndRenderWorklogs() {
        const term = ($('#worklogSearch').val() || '').toLowerCase().trim();
        const filtered = allProjectWorklogs.filter(log => {
            if (!term) return true;
            const uName = (log.user && log.user.name ? log.user.name : '').toLowerCase();
            const mName = (log.module && log.module.name ? log.module.name : '').toLowerCase();
            const eObj = log.entry_type || log.entryType;
            const eName = (eObj && eObj.name ? eObj.name : '').toLowerCase();
            const desc = (log.description || '').toLowerCase();
            return uName.includes(term) || mName.includes(term) || eName.includes(term) || desc.includes(term);
        });
        renderWorklogs(filtered);
    }

    function renderWorklogs(worklogs) {
        let html = '';
        let userTotals = {};
        let grandTotalMinutes = 0;

        if (worklogs.length > 0) {
            worklogs.forEach(log => {
                let date = new Date(log.work_date).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
                let userName = log.user ? log.user.name : 'N/A';
                let userId = log.user_id;
                let entryMinutes = (parseInt(log.hours || 0) * 60) + parseInt(log.minutes || 0);
                grandTotalMinutes += entryMinutes;

                if (userId && log.user) {
                    if (!userTotals[userId]) {
                        userTotals[userId] = { name: userName, minutes: 0 };
                    }
                    userTotals[userId].minutes += entryMinutes;
                }

                let entryObj = log.entry_type || log.entryType;
                let entryType = entryObj ? entryObj.name : 'N/A';
                let moduleName = log.module ? log.module.name : 'General';
                let time = String(log.hours || 0).padStart(2, '0') + ':' + String(log.minutes || 0).padStart(2, '0');
                let initial = userName.charAt(0).toUpperCase();

                html += `
                  <tr>
                    <td class="ps-3 fw-semibold text-secondary" style="font-size: 12.5px;">${date}</td>
                    <td>
                      <div class="d-flex align-items-center gap-2">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold" style="width: 26px; height: 26px; font-size: 11px; background: #EFF6FF; color: #1D74F9;">${esc(initial)}</span>
                        <span class="fw-semibold text-dark" style="font-size: 13px;">${esc(userName)}</span>
                      </div>
                    </td>
                    <td><span class="badge" style="background:#F8FAFC; color:#334155; border:1px solid #E2E8F0; font-weight:600;">${esc(entryType)}</span></td>
                    <td><span class="badge" style="background:#EFF6FF; color:#1D74F9; border:1px solid #DBEAFE; font-weight:600;">${esc(moduleName)}</span></td>
                    <td><span class="text-truncate d-inline-block text-secondary" style="max-width: 280px; font-size: 12.5px;" title="${esc(log.description)}">${esc(log.description || '—')}</span></td>
                    <td class="text-end pe-3"><span class="badge" style="background:#ECFDF5; color:#047857; border:1px solid #A7F3D0; font-weight:700; font-size: 12px;">${time} hrs</span></td>
                  </tr>
                `;
            });
        } else {
            html = `
              <tr>
                <td colspan="6" class="text-center py-5 text-muted">
                  <i class="bi bi-clock-history fs-3 d-block mb-2"></i>
                  No worklogs found for the selected criteria.
                </td>
              </tr>
            `;
        }
        $('#worklogsTableBody').html(html);

        // Render Summary KPI Cards
        let cardsHtml = `
          <div class="sm-kpi-card">
            <div class="sm-kpi-icon" style="background: #EFF6FF; color: #1D74F9;">
              <i class="bi bi-clock-fill"></i>
            </div>
            <div>
              <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Total Logged Time</div>
              <div style="font-size: 20px; font-weight: 800; color: #1D74F9; line-height: 1.2;">${minutesToHHMM(grandTotalMinutes)} <span style="font-size: 12px; font-weight: 600; color: #64748B;">HRS</span></div>
              <div style="font-size: 11px; color: #94A3B8;">${worklogs.length} worklog entries</div>
            </div>
          </div>
        `;

        const tones = [
            { bg: '#ECFDF5', color: '#059669' },
            { bg: '#FAF5FF', color: '#7C3AED' },
            { bg: '#FFFBEB', color: '#D97706' },
            { bg: '#FEF2F2', color: '#DC2626' }
        ];
        Object.values(userTotals).forEach((data, idx) => {
            let tone = tones[idx % tones.length];
            cardsHtml += `
              <div class="sm-kpi-card">
                <div class="sm-kpi-icon" style="background: ${tone.bg}; color: ${tone.color};">
                  ${esc(data.name.charAt(0).toUpperCase())}
                </div>
                <div>
                  <div class="text-truncate" style="max-width: 145px; font-size: 11.5px; font-weight: 700; color: #0F172A;">${esc(data.name)}</div>
                  <div style="font-size: 19px; font-weight: 800; color: ${tone.color}; line-height: 1.2;">${minutesToHHMM(data.minutes)} <span style="font-size: 11.5px; font-weight: 600; color: #64748B;">HRS</span></div>
                  <div style="font-size: 11px; color: #94A3B8;">≈ ${(data.minutes / 480).toFixed(1)} work days</div>
                </div>
              </div>
            `;
        });
        $('#worklogSummaryCards').html(cardsHtml);
    }

    // ── Resource Card Click -> Jump to Worklogs Filtered by User ──
    $(document).on('click', '.resource-card', function() {
        let userId = $(this).data('user-id');
        $('#filter_worklog_user').val(userId);
        updateWorklogFilterBadge();
        $('.proj-tab-btn[data-target="#worklogsPane"]').trigger('click');
        fetchProjectWorklogs();
    });
});
</script>
@endpush
