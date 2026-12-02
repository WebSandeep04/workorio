@extends('layouts.app')

@section('title', 'Attendance Approval')
@section('page_title', 'Attendance Approval')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  .att-workspace,
  .lms-top-bar,
  .modal {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
  }

  .att-workspace {
    padding: 0 1.25rem 2rem;
    color: #0F172A;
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
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .sm-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.05);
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

  /* ── Employee Avatar & Badges ── */
  .emp-avatar {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: linear-gradient(135deg, #EFF6FF 0%, #F3E8FF 100%);
    color: #1D74F9;
    font-size: 11px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #DBEAFE;
    flex-shrink: 0;
  }
  .soft-pill {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 8px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    text-transform: capitalize;
  }
  .soft-pill.is-success { background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; }
  .soft-pill.is-primary { background: #EFF6FF; color: #1D74F9; border: 1px solid #DBEAFE; }
  .soft-pill.is-danger  { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }
  .soft-pill.is-info    { background: #F0F9FF; color: #0284C7; border: 1px solid #BAE6FD; }
  .soft-pill.is-muted   { background: #F1F5F9; color: #475569; border: 1px solid #E2E8F0; }
  .soft-pill.is-warning { background: #FFFBEB; color: #D97706; border: 1px solid #FDE68A; }

  .row-absent-soft {
    background: #FFFBFB !important;
  }

  /* ── Action Buttons ── */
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
  .proj-act-btn.is-edit:hover { background: #1D74F9; color: #FFFFFF; }
  .proj-act-btn.is-warn {
    color: #D97706;
    background: #FFFBEB;
    border-color: #FDE68A;
  }
  .proj-act-btn.is-warn:hover { background: #D97706; color: #FFFFFF; }
  .proj-act-btn.is-delete {
    color: #DC2626;
    background: #FEF2F2;
    border-color: #FEE2E2;
  }
  .proj-act-btn.is-delete:hover { background: #DC2626; color: #FFFFFF; }
  .proj-act-btn.is-manual {
    color: #475569;
    background: #F1F5F9;
    border-color: #E2E8F0;
  }
  .proj-act-btn.is-manual:hover { background: #334155; color: #FFFFFF; }

  /* ── Pagination ── */
  .pagination .page-link {
    color: #475569;
    border: 1px solid #E2E8F0;
    border-radius: 7px;
    padding: 4px 10px;
    margin: 0 2px;
    font-size: 12px;
    font-weight: 600;
  }
  .pagination .page-item.active .page-link {
    background: #1D74F9;
    border-color: #1D74F9;
    color: #FFFFFF;
  }

  /* ── Hostinger Modals ── */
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
  .proj-modal .modal-header.is-danger {
    background: linear-gradient(135deg, #DC2626 0%, #E11D48 100%);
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

  .spin { animation: spin 1s linear infinite; display: inline-block; }
  @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
</style>
@endpush

@section('content')
<div class="container-fluid att-workspace">
  <div id="alertBox"></div>

  <!-- Workspace Breadcrumb & Header Bar -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / Workforce</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <a href="{{ route('attendance') }}" style="color: #64748B; text-decoration: none; font-weight: 600; font-size: 12px;">Attendance</a>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #0F172A; font-size: 12px; font-weight: 700;">Approval</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Attendance</span>
        <span>Approval</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Verify daily punches, adjust timings, handle leave overlaps, and post daily attendance.</p>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <div class="lms-ws-tabs">
        <a href="{{ route('attendance') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-person-check"></i>
          <span>Mark Attendance</span>
        </a>
        <a href="{{ route('attendance.approval') }}" class="lms-ws-tab active" style="text-decoration: none;">
          <i class="bi bi-check2-circle"></i>
          <span>Approval</span>
        </a>
        <a href="{{ route('attendance.unlock') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-unlock"></i>
          <span>Unlock Logs</span>
        </a>
      </div>

      <button type="button" id="btnPostDaily" onclick="postDailyAttendance()" class="btn btn-sm text-white fw-bold d-inline-flex align-items-center gap-1" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px; height: 36px; padding: 0 15px; font-size: 12.5px; box-shadow: 0 4px 12px rgba(29, 116, 249, 0.25); white-space: nowrap;">
        <i class="bi bi-send-fill"></i> Post Daily Attendance
      </button>
    </div>
  </div>

  <!-- Live KPI Summary Row -->
  <div class="sm-kpi-row">
    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #EFF6FF; color: #1D74F9;">
        <i class="bi bi-people-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Staff</div>
        <div style="font-size: 22px; font-weight: 800; color: #0F172A; line-height: 1.2;" id="stat_total_count">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Matching active employees</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #FAF5FF; color: #7C3AED;">
        <i class="bi bi-fingerprint"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Punched In</div>
        <div style="font-size: 22px; font-weight: 800; color: #7C3AED; line-height: 1.2;" id="stat_punched_count">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Attendance logged on date</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #FFFBEB; color: #D97706;">
        <i class="bi bi-hourglass-split"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Pending Approvals</div>
        <div style="font-size: 22px; font-weight: 800; color: #D97706; line-height: 1.2;" id="stat_pending_count">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Awaiting posting</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #ECFDF5; color: #059669;">
        <i class="bi bi-check-circle-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Approved / Posted</div>
        <div style="font-size: 22px; font-weight: 800; color: #059669; line-height: 1.2;" id="stat_approved_count">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Verified for selected date</div>
      </div>
    </div>
  </div>

  <!-- Search & Control Toolbar -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="searchInput" placeholder="Search by employee name or code..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none;">
      </div>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <div class="d-inline-flex align-items-center gap-1">
        <input type="date" id="filterDate" value="{{ \Carbon\Carbon::today()->toDateString() }}" title="Filter by Date" style="height: 38px; padding: 0 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; font-weight: 600; color: #1E293B; outline: none;">
      </div>
      <button type="button" id="toggleFilterBtn" class="lms-btn-filter" style="display: inline-flex; align-items: center; gap: 6px; height: 38px; padding: 0 14px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-size: 13px; font-weight: 600; cursor: pointer;">
        <i class="bi bi-sliders2"></i> Filters
        <span id="filterCountBadge" style="display: none; padding: 1px 6px; font-size: 10px; border-radius: 10px; background: #1D74F9; color: #fff; font-weight: 700;">0</span>
      </button>
      <button type="button" id="resetFiltersBtn" onclick="resetAndRefresh()" class="btn btn-sm btn-light border" style="height: 38px; border-radius: 9px; font-size: 12px; font-weight: 600; color: #64748B; padding: 0 12px;">
        <i class="bi bi-arrow-counterclockwise"></i> Reset
      </button>
      <button type="button" id="btnRefreshAttendance" onclick="fetchAttendance(1)" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" style="height: 38px; border-radius: 9px; font-weight: 600; font-size: 12px; padding: 0 12px;">
        <i class="bi bi-arrow-clockwise"></i> Refresh
      </button>
    </div>
  </div>

  <!-- Collapsible Filter Drawer -->
  <div id="filterDrawer" class="lms-filter-drawer" style="display: none; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 14px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);">
    <div class="row g-3">
      <div class="col-md-4">
        <label for="filterApprovalState" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-funnel me-1 text-primary"></i> Record Filter</label>
        <select class="form-select form-select-sm no-nx-select" id="filterApprovalState" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="all">All Records</option>
          <option value="pending">Pending Punches</option>
          <option value="approved">Approved Punches</option>
          <option value="missing">No Punch / Absent</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Attendance Approvals Table -->
  <div class="lms-table-wrap">
    <div class="table-responsive" style="max-height: calc(100vh - 320px); overflow-y: auto;">
      <table class="table lms-table align-middle m-0" id="attendanceTable">
        <thead>
          <tr>
            <th class="ps-3" style="width: 115px;">Date</th>
            <th style="min-width: 210px;">Employee</th>
            <th style="min-width: 145px;">Punch In</th>
            <th style="min-width: 145px;">Punch Out</th>
            <th style="min-width: 190px;">Status & Hours</th>
            <th class="text-end pe-3" style="min-width: 130px;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td colspan="6" class="text-center py-5 text-muted">
              <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading attendance records...
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 px-1">
    <div class="text-muted small" id="attendanceRangeInfo">Showing 0-0 of 0 entries</div>
    <div id="paginationLinks"></div>
  </div>
</div>

<!-- Edit Time Modal -->
<div class="modal fade proj-modal" id="editTimeModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold mb-0"><i class="bi bi-clock-history me-2"></i>Edit Punch Times</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editTimeForm">
        @csrf
        <input type="hidden" id="edit_attendance_id">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Punch In Time <span class="text-danger">*</span></label>
            <input type="time" class="form-control" name="in_time" id="edit_in_time" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Punch Out Time</label>
            <input type="time" class="form-control" name="out_time" id="edit_out_time">
          </div>
          <div class="mb-3">
            <label class="form-label">Force Status (Override)</label>
            <select class="form-select no-nx-select" name="force_status" id="edit_force_status">
              <option value="">-- Auto Calculate --</option>
              <option value="present">Present</option>
              <option value="absent">Absent</option>
              <option value="halfday">Half Day</option>
            </select>
          </div>
          <div class="mb-0">
            <label class="form-label">Reason for Change <span class="text-danger">*</span></label>
            <textarea class="form-control" name="reason" id="edit_reason" rows="2" required placeholder="e.g. Forgot to punch in..."></textarea>
            <small class="text-muted" style="font-size: 11px;">Minimum 5 characters required.</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Cancel</button>
          <button type="submit" class="btn btn-sm text-white fw-bold px-3" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">Update & Log</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Quick Leave Modal -->
<div class="modal fade proj-modal" id="quickLeaveModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold mb-0"><i class="bi bi-calendar-plus me-2"></i>Convert Absence to Leave</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="quickLeaveForm">
        @csrf
        <input type="hidden" id="ql_user_id" name="user_id">
        <input type="hidden" id="ql_sl_start" name="start_time">
        <input type="hidden" id="ql_sl_end" name="end_time">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Select Leave Type <span class="text-danger">*</span></label>
            <select class="form-select no-nx-select" name="leave_type_id" id="ql_leave_type" required onchange="toggleQuickLeaveCategory()">
              <option value="">Loading balances...</option>
            </select>
          </div>

          <div class="mb-3" id="ql_category_container" style="display:none;">
            <label class="form-label">Leave Category</label>
            <div class="d-flex gap-3">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="leave_category" id="ql_cat_full" value="full" checked onchange="togglePartialDayFields()">
                <label class="form-check-label small fw-semibold" for="ql_cat_full">Full Day</label>
              </div>
              <div class="form-check" id="ql_hd_option">
                <input class="form-check-input" type="radio" name="leave_category" id="ql_cat_half" value="half" onchange="togglePartialDayFields()">
                <label class="form-check-label small fw-semibold" for="ql_cat_half">Half Day</label>
              </div>
              <div class="form-check" id="ql_sl_option">
                <input class="form-check-input" type="radio" name="leave_category" id="ql_cat_short" value="short" onchange="togglePartialDayFields()">
                <label class="form-check-label small fw-semibold" for="ql_cat_short">Short Leave</label>
              </div>
            </div>
          </div>

          <div id="ql_hd_fields" style="display:none;" class="mb-3">
            <label class="form-label">Half Day Period</label>
            <select class="form-select no-nx-select" name="half_day_period">
              <option value="pre_lunch">Pre-Lunch</option>
              <option value="post_lunch">Post-Lunch</option>
            </select>
          </div>

          <div id="ql_sl_fields" style="display:none;" class="mb-3">
            <span class="small text-muted"><i class="bi bi-info-circle me-1"></i> A standard short leave allowance will be applied automatically.</span>
          </div>

          <div class="mb-0">
            <label class="form-label">Reason / Remarks <span class="text-danger">*</span></label>
            <textarea class="form-control" name="reason" id="ql_reason" rows="2" required placeholder="Reason for adjusting absence..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Cancel</button>
          <button type="submit" class="btn btn-sm text-white fw-bold px-3" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">Apply & Approve</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Manual Attendance Modal -->
<div class="modal fade proj-modal" id="manualAttendanceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold mb-0"><i class="bi bi-plus-circle me-2"></i>Mark Manual Attendance</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="manualAttendanceForm">
        @csrf
        <input type="hidden" id="ma_user_id" name="user_id">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Punch In Time <span class="text-danger">*</span></label>
            <input type="time" class="form-control" name="in_time" id="ma_in_time" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Punch Out Time</label>
            <input type="time" class="form-control" name="out_time" id="ma_out_time">
          </div>
          <div class="mb-3">
            <label class="form-label">Movement Type</label>
            <select class="form-select no-nx-select" name="movement_type" id="ma_movement_type">
              <option value="office">Office</option>
              <option value="field">Field</option>
              <option value="wfh">WFH</option>
            </select>
          </div>
          <div class="alert alert-warning p-2 mb-0 border-0" style="font-size: 11.5px; border-radius: 8px;">
            <i class="bi bi-info-circle-fill me-1"></i> Marking attendance will automatically approve the record.
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Cancel</button>
          <button type="submit" class="btn btn-sm text-white fw-bold px-3" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">Mark Present</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Reject Attendance Modal -->
<div class="modal fade proj-modal" id="rejectAttendanceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-header is-danger">
        <h6 class="modal-title fw-bold mb-0"><i class="bi bi-x-circle me-2"></i>Reject Attendance</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="rejectAttendanceForm">
        @csrf
        <input type="hidden" id="reject_attendance_id">
        <div class="modal-body">
          <div class="mb-0">
            <label class="form-label">Reason for Rejection <span class="text-danger">*</span></label>
            <textarea class="form-control" name="reason" id="reject_reason_text" rows="3" required placeholder="Enter reason..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Cancel</button>
          <button type="submit" class="btn btn-sm btn-danger fw-bold px-3" style="border-radius: 8px;">Reject</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    return String(text)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function getInitials(name) {
    if (!name) return 'E';
    const parts = name.trim().split(/\s+/);
    return (parts[0][0] + (parts[1] ? parts[1][0] : '')).toUpperCase();
}

function showAlert(type, message) {
    const alertType = type === 'error' ? 'danger' : type;
    const icon = alertType === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
    $('#alertBox').html(`
        <div class="alert alert-${alertType} alert-dismissible fade show border-0 shadow-sm mb-3" role="alert" style="border-radius: 10px; font-size: 13px;">
            <i class="bi ${icon} me-2"></i>${escapeHtml(message)}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `);
    setTimeout(() => { $('#alertBox .alert').alert('close'); }, 5000);
}

function updateFilterBadge() {
    let count = 0;
    if ($('#filterApprovalState').val() !== 'all') count++;
    if (count > 0) {
        $('#filterCountBadge').text(count).show();
    } else {
        $('#filterCountBadge').hide();
    }
}

$(document).ready(function() {
    let currentPage = 1;

    $('#toggleFilterBtn').on('click', function() {
        $('#filterDrawer').slideToggle(200);
    });

    $('#filterApprovalState').on('change', function() {
        updateFilterBadge();
        fetchAttendance(1);
    });

    window.fetchAttendance = function(page = 1) {
        currentPage = page;
        const searchTerm = $('#searchInput').val();
        const dateFilter = $('#filterDate').val();
        const approvalFilter = $('#filterApprovalState').val() || 'all';

        $('#attendanceTable tbody').html(`
           <tr>
               <td colspan="6" class="text-center py-5 text-muted">
                   <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div> Loading attendance records...
               </td>
           </tr>
        `);

        $.ajax({
            url: "{{ route('attendance.approval.fetch') }}",
            type: 'GET',
            data: {
                page: page,
                search: searchTerm,
                date: dateFilter,
                approval_filter: approvalFilter
            },
            success: function(response) {
                const data = response.data || [];
                $('#stat_total_count').text(response.total || 0);
                $('#stat_punched_count').text(response.punched_count || 0);
                $('#stat_pending_count').text(response.pending_count || 0);
                $('#stat_approved_count').text(response.approved_count || 0);
                $('#attendanceRangeInfo').text(`Showing ${response.from || 0}-${response.to || 0} of ${response.total || 0} entries`);

                if (response.is_locked_for_date) {
                    $('#btnPostDaily').prop('disabled', true).css('opacity', 0.65);
                    $('#attendanceTable tbody').html(`
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width: 48px; height: 48px; background: #FEF2F2; color: #DC2626; font-size: 20px;">
                                    <i class="bi bi-lock-fill"></i>
                                </div>
                                <div class="fw-bold text-danger">Attendance is locked for this date</div>
                                <div class="text-muted small mb-2">Posted daily attendance must be unlocked before modifications can be made.</div>
                                <a href="{{ route('attendance.unlock') }}" class="btn btn-sm btn-outline-danger" style="border-radius: 8px; font-weight: 600;">
                                    <i class="bi bi-unlock me-1"></i> Go to Unlock Attendance
                                </a>
                            </td>
                        </tr>
                    `);
                    $('#paginationLinks').empty();
                    return;
                }

                $('#btnPostDaily').prop('disabled', false).css('opacity', 1);

                let rows = '';
                if (data.length > 0) {
                    data.forEach(function(item) {
                        const emergencyBadge = item.is_emergency ? '<span class="soft-pill is-danger ms-1" style="font-size: 10px; padding: 1px 6px;">Provisional</span>' : '';
                        const wfhBadge = item.is_wfh ? '<span class="soft-pill is-muted ms-1" style="font-size: 10px; padding: 1px 6px;">WFH</span>' : '';

                        const getMovementBadge = (type) => {
                            if (!type) return '';
                            const cls = (type === 'field') ? 'is-info' : 'is-primary';
                            return `<span class="soft-pill ${cls} me-1" style="font-size: 10px; padding: 2px 6px;">${escapeHtml(type)}</span>`;
                        };

                        const inEntry = `${getMovementBadge(item.in_type)} <span class="fw-semibold text-dark">${escapeHtml(item.in_time)}</span>`;
                        const outEntry = `${getMovementBadge(item.out_type)} <span class="fw-semibold text-dark">${escapeHtml(item.out_time)}</span>`;

                        const statusColors = {
                            'present': 'is-success',
                            'present with sl': 'is-success',
                            'present with hd': 'is-success',
                            'present (partial leave)': 'is-success',
                            'halfday': 'is-primary',
                            'absent by less hr': 'is-danger',
                            'absent': 'is-danger',
                            'weekly off': 'is-info',
                            'holiday': 'is-info',
                            'leave': 'is-info',
                            'short leave': 'is-info',
                            'restricted holiday': 'is-info',
                            'weekly off working': 'is-success',
                            'holiday working': 'is-success',
                            'on leave': 'is-info',
                            'pending leave': 'is-warning'
                        };

                        const statusLower = (item.status || 'na').toLowerCase();
                        const pillCls = statusColors[statusLower] || 'is-muted';
                        let statusBadge = `<span class="soft-pill ${pillCls}">${escapeHtml(item.status || 'NA')}</span>`;

                        if (item.hours > 0) {
                            statusBadge += `<div class="text-muted fw-bold mt-1" style="font-size: 11px;"><i class="bi bi-clock me-1"></i>${item.hours} hrs</div>`;
                        }

                        if (item.leave_details) {
                            statusBadge += `<div class="text-danger fw-semibold mt-1" style="font-size: 11px;"><i class="bi bi-exclamation-triangle-fill me-1"></i>${escapeHtml(item.leave_details)}</div>`;
                            if (item.leave_id) {
                                statusBadge += `<button type="button" class="btn btn-xs btn-outline-danger mt-1 py-0 px-2" style="font-size: 10.5px; border-radius: 6px; font-weight: 600;" onclick="processEarlyReturn(${item.leave_id})" title="Curtail Leave & Mark as Early Return">Early Return</button>`;
                            }
                        }

                        if (item.is_edited) {
                            const logTitle = (item.edit_history || []).map(h => `${h.at}: ${h.reason} (by ${h.by})`).join('\n');
                            statusBadge += `<div class="mt-1"><span class="text-primary fw-semibold" style="cursor: help; font-size: 11px;" title="${escapeHtml(logTitle)}"><i class="bi bi-info-circle-fill me-1"></i>Adjusted</span></div>`;
                        }

                        let actions = '';
                        if (item.id) {
                            actions += `
                                <button type="button" class="proj-act-btn is-edit" title="Edit Times" onclick="editTimes(${item.id}, '${escapeHtml(item.in_time_raw)}', '${escapeHtml(item.out_time_raw)}', '${escapeHtml(item.computed_status || '')}', ${item.is_overridden ? 'true' : 'false'})">
                                    <i class="bi bi-pencil"></i>
                                </button>
                            `;
                            if (item.is_overridden) {
                                actions += `
                                    <button type="button" class="proj-act-btn is-warn" title="Recalculate (Clear Override)" onclick="recalculateAttendance(${item.id})">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>
                                `;
                            }
                            actions += `
                                <button type="button" class="proj-act-btn is-delete" title="Void Attendance (Make Absent)" onclick="voidAttendance(${item.id})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            `;

                            if (item.is_approved == 1) {
                                actions += `<span class="ms-1 text-success" title="Approved" style="font-size: 15px;"><i class="bi bi-check-circle-fill"></i></span>`;
                            } else if (item.is_approved == 2) {
                                actions += `<span class="ms-1 text-danger" title="Rejected" style="font-size: 15px;"><i class="bi bi-x-circle-fill"></i></span>`;
                            }
                        } else if (item.user_id) {
                            actions += `
                                <button type="button" class="proj-act-btn is-manual" title="Manual Punch In" onclick="openManualAttendance(${item.user_id}, '${escapeHtml(item.shift_in || '')}', '${escapeHtml(item.shift_out || '')}')">
                                    <i class="bi bi-plus-circle"></i>
                                </button>
                            `;
                        }

                        const isAlreadyPresent = statusLower.includes('present');
                        const hasLeave = item.leave_details !== null && item.leave_details !== '';
                        let rowClass = '';

                        if (item.user_id && (statusLower === 'absent' || statusLower === 'absent by less hr' || statusLower === 'halfday' || statusLower === 'na' || item.is_early_out) && !hasLeave && !isAlreadyPresent) {
                            let slParams = `${item.user_id}`;
                            if (item.is_early_out) {
                                slParams = `${item.user_id}, true, '${escapeHtml(item.suggested_sl_start)}', '${escapeHtml(item.suggested_sl_end)}'`;
                            }
                            statusBadge += `<div class="mt-1"><button type="button" class="btn btn-xs btn-outline-primary py-0 px-2" style="font-size: 10.5px; border-radius: 6px; font-weight: 600;" onclick="openQuickLeave(${slParams})" title="Apply leave for this employee"><i class="bi bi-calendar-plus me-1"></i>Apply Leave</button></div>`;

                            if (statusLower === 'absent' || statusLower === 'absent by less hr') {
                                rowClass = 'row-absent-soft';
                            }
                        }

                        rows += `
                            <tr class="${rowClass}">
                                <td class="ps-3"><span style="font-size: 12px; font-weight: 600; color: #475569;">${escapeHtml(item.date)}</span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="emp-avatar">${getInitials(item.user_name)}</span>
                                        <div>
                                            <div class="fw-bold text-dark" style="font-size: 13px;">${escapeHtml(item.user_name)} ${emergencyBadge} ${wfhBadge}</div>
                                            <div class="text-muted" style="font-size: 11px;">${escapeHtml(item.emp_id || '-')}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>${inEntry}</td>
                                <td>${outEntry}</td>
                                <td>${statusBadge}</td>
                                <td class="text-end pe-3">
                                    <div class="d-inline-flex align-items-center gap-1">${actions || '-'}</div>
                                </td>
                            </tr>
                        `;
                    });
                } else {
                    rows = `<tr><td colspan="6" class="text-center py-5 text-muted">No attendance records found matching your criteria.</td></tr>`;
                }

                $('#attendanceTable tbody').html(rows);

                if (response.links) {
                    let linkHtml = '';
                    response.links.forEach(link => {
                        const label = String(link.label).replace('&laquo;', '«').replace('&raquo;', '»');
                        if (link.url) {
                            const activeClass = link.active ? 'active' : '';
                            const targetPage = link.url.split('page=')[1];
                            linkHtml += `<li class="page-item ${activeClass}"><a class="page-link" href="#" onclick="event.preventDefault(); fetchAttendance(${targetPage})">${label}</a></li>`;
                        } else {
                            linkHtml += `<li class="page-item disabled"><span class="page-link">${label}</span></li>`;
                        }
                    });
                    $('#paginationLinks').html(`<ul class="pagination pagination-sm mb-0">${linkHtml}</ul>`);
                }
            },
            error: function() {
                $('#attendanceTable tbody').html(`<tr><td colspan="6" class="text-center py-5 text-danger">Error loading attendance records.</td></tr>`);
            }
        });
    }

    window.editTimes = function(id, inRaw, outRaw, computedStatus, isOverridden) {
        $('#edit_attendance_id').val(id);
        $('#edit_in_time').val(inRaw);
        $('#edit_out_time').val(outRaw);

        if (isOverridden && computedStatus) {
            $('#edit_force_status').val(computedStatus.toLowerCase());
        } else {
            $('#edit_force_status').val('');
        }

        $('#edit_reason').val('');
        $('#editTimeModal').modal('show');
    }

    window.recalculateAttendance = function(id) {
        if (!confirm('Are you sure you want to recalculate this attendance? Any forced overrides will be cleared.')) return;
        $.ajax({
            url: "/attendance/recalculate/" + id,
            type: 'POST',
            data: { _token: '{{ csrf_token() }}' },
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message || 'Recalculated successfully.');
                    fetchAttendance(currentPage);
                } else {
                    showAlert('error', response.message);
                }
            },
            error: function() {
                showAlert('error', 'Error recalculating attendance.');
            }
        });
    }

    $('#editTimeForm').submit(function(e) {
        e.preventDefault();
        const id = $('#edit_attendance_id').val();
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.text();

        submitBtn.text('Updating...').prop('disabled', true);

        $.ajax({
            url: "/attendance/update-times/" + id,
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                submitBtn.text(originalText).prop('disabled', false);
                if (response.success) {
                    $('#editTimeModal').modal('hide');
                    showAlert('success', response.message || 'Attendance times updated.');
                    fetchAttendance(currentPage);
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr) {
                submitBtn.text(originalText).prop('disabled', false);
                let msg = 'Error updating times';
                if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                alert(msg);
            }
        });
    });

    window.processEarlyReturn = function(leaveId) {
        if (!confirm('Are you sure the employee has returned to work early? This will curtail the leave and allow attendance posting.')) return;

        $.ajax({
            url: "/leave/" + leaveId + "/curtail",
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                is_early_return: 1,
                resume_date: $('#filterDate').val()
            },
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message || 'Leave curtailed for early return.');
                    fetchAttendance(currentPage);
                } else {
                    showAlert('error', response.message);
                }
            },
            error: function(xhr) {
                let msg = 'Error processing early return';
                if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                showAlert('error', msg);
            }
        });
    }

    window.openQuickLeave = function(userId, isEarlyOut = false, slStart = '', slEnd = '') {
        $('#ql_user_id').val(userId);
        $('#ql_reason').val(isEarlyOut ? 'Short leave for early departure' : '');
        $('#ql_sl_start').val(slStart);
        $('#ql_sl_end').val(slEnd);

        $('#ql_leave_type').html('<option value="">Loading balances...</option>');
        $('#ql_category_container, #ql_hd_fields, #ql_sl_fields').hide();
        $('#ql_cat_full').prop('checked', true);

        if (isEarlyOut) {
            $('#ql_cat_short').prop('checked', true);
        }

        $('#quickLeaveModal').modal('show');

        $.get("/attendance/leave-balances/" + userId, function(res) {
            if (res.success) {
                let options = '<option value="">-- Select Type --</option>';
                res.balances.forEach(b => {
                    const disabled = b.remaining <= 0 ? 'disabled' : '';
                    options += `<option value="${b.type_id}" ${disabled}
                        data-is-sl="${b.is_sl ? 1 : 0}"
                        data-allow-hd="${b.allow_hd ? 1 : 0}"
                        data-rem="${b.remaining}">
                        ${escapeHtml(b.type_name)} (${b.remaining} days left)
                    </option>`;
                });
                $('#ql_leave_type').html(options);
            } else {
                showAlert('error', 'Error loading leave balances');
            }
        });
    }

    window.toggleQuickLeaveCategory = function() {
        const selected = $('#ql_leave_type option:selected');
        const isSl = selected.data('is-sl') == 1;
        const allowHd = selected.data('allow-hd') == 1;

        if (selected.val()) {
            $('#ql_category_container').show();
            if (isSl) {
                $('#ql_sl_option').show();
                $('#ql_cat_short').prop('checked', true);
                $('#ql_cat_full').parent().hide();
            } else {
                $('#ql_sl_option').hide();
                $('#ql_cat_full').parent().show();
            }

            $('#ql_hd_option').toggle(allowHd);

            if ((!isSl && $('#ql_cat_short').is(':checked')) || (!allowHd && $('#ql_cat_half').is(':checked'))) {
                $('#ql_cat_full').prop('checked', true);
            }
        } else {
            $('#ql_category_container').hide();
        }
        togglePartialDayFields();
    }

    window.togglePartialDayFields = function() {
        const cat = $('input[name="leave_category"]:checked').val();
        $('#ql_hd_fields').toggle(cat === 'half');
        $('#ql_sl_fields').toggle(cat === 'short');
    }

    $('#quickLeaveForm').submit(function(e) {
        e.preventDefault();
        const date = $('#filterDate').val();
        if (!date) return alert('Select date first.');

        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.text();
        submitBtn.text('Processing...').prop('disabled', true);

        $.ajax({
            url: "{{ route('attendance.apply-quick-leave') }}",
            type: 'POST',
            data: $(this).serialize() + '&date=' + date,
            success: function(response) {
                submitBtn.text(originalText).prop('disabled', false);
                if (response.success) {
                    $('#quickLeaveModal').modal('hide');
                    showAlert('success', response.message || 'Leave applied and approved.');
                    fetchAttendance(currentPage);
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr) {
                submitBtn.text(originalText).prop('disabled', false);
                const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Error applying leave.';
                alert(msg);
            }
        });
    });

    window.openManualAttendance = function(userId, shiftIn = '', shiftOut = '') {
        $('#ma_user_id').val(userId);
        $('#ma_in_time').val(shiftIn);
        $('#ma_out_time').val(shiftOut);
        $('#manualAttendanceModal').modal('show');
    }

    window.voidAttendance = function(id) {
        if (!confirm('Are you sure you want to VOID this attendance? All movements for this day will be deleted and the status will become ABSENT.')) return;

        $.ajax({
            url: "{{ route('attendance.void') }}",
            type: 'POST',
            data: { _token: "{{ csrf_token() }}", id: id },
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message || 'Attendance voided.');
                    fetchAttendance(currentPage);
                } else {
                    showAlert('error', response.message);
                }
            },
            error: function(xhr) {
                const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Error voiding attendance.';
                showAlert('error', msg);
            }
        });
    }

    $('#manualAttendanceForm').submit(function(e) {
        e.preventDefault();
        const date = $('#filterDate').val();
        if (!date) return alert('Select date first.');

        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.text();
        submitBtn.text('Marking...').prop('disabled', true);

        $.ajax({
            url: "{{ route('attendance.mark-attendance') }}",
            type: 'POST',
            data: $(this).serialize() + '&date=' + date,
            success: function(response) {
                submitBtn.text(originalText).prop('disabled', false);
                if (response.success) {
                    $('#manualAttendanceModal').modal('hide');
                    showAlert('success', response.message || 'Manual attendance marked.');
                    fetchAttendance(currentPage);
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr) {
                submitBtn.text(originalText).prop('disabled', false);
                const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Error marking attendance.';
                alert(msg);
            }
        });
    });

    window.postDailyAttendance = function() {
        const date = $('#filterDate').val();
        if (!date) return alert('Please select a date.');

        if (!confirm(`Are you sure you want to Post all pending attendance for ${date}? This action locks the date and cannot be undone directly.`)) {
            return;
        }

        const btn = $('#btnPostDaily');
        const originalText = btn.html();
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Posting...');

        $.ajax({
            url: "{{ route('attendance.post-daily') }}",
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                date: date
            },
            success: function(response) {
                btn.prop('disabled', false).html(originalText);
                if (response.success) {
                    showAlert('success', response.message);
                    fetchAttendance(currentPage);
                } else {
                    showAlert('error', response.message);
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false).html(originalText);
                const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error posting attendance';
                showAlert('error', msg);
            }
        });
    }

    let searchTimeout;
    $('#searchInput').on('keyup', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            fetchAttendance(1);
        }, 400);
    });

    $('#filterDate').on('change', function() {
        fetchAttendance(1);
    });

    window.resetAndRefresh = function() {
        const today = "{{ \Carbon\Carbon::today()->toDateString() }}";
        $('#filterDate').val(today);
        $('#searchInput').val('');
        $('#filterApprovalState').val('all');
        updateFilterBadge();
        fetchAttendance(1);
    }

    fetchAttendance();
});
</script>
@endpush
