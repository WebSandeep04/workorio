@extends('layouts.app')

@section('title', 'Leave Approvals')
@section('page_title', 'Leave Approvals')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  .leave-workspace,
  .lms-top-bar,
  .modal {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
  }

  .leave-workspace {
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
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
  }
  .sm-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.05);
  }
  .sm-kpi-card.is-active {
    border-color: #1D74F9;
    box-shadow: 0 0 0 2px rgba(29, 116, 249, 0.16);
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
    padding: 3px 9px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
  }
  .soft-pill.is-pending  { background: #FFFBEB; color: #D97706; border: 1px solid #FDE68A; }
  .soft-pill.is-approved { background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; }
  .soft-pill.is-rejected { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }

  .remark-trigger {
    cursor: pointer;
    color: #475569;
    border-bottom: 1px dashed #94A3B8;
  }
  .remark-trigger:hover {
    color: #1D74F9;
    border-bottom-color: #1D74F9;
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
  .proj-act-btn.is-history {
    color: #1D74F9;
    background: #EFF6FF;
    border-color: #DBEAFE;
  }
  .proj-act-btn.is-history:hover { background: #1D74F9; color: #FFFFFF; }
  .proj-act-btn.is-approve {
    color: #059669;
    background: #ECFDF5;
    border-color: #A7F3D0;
  }
  .proj-act-btn.is-approve:hover { background: #059669; color: #FFFFFF; }
  .proj-act-btn.is-delete {
    color: #DC2626;
    background: #FEF2F2;
    border-color: #FEE2E2;
  }
  .proj-act-btn.is-delete:hover { background: #DC2626; color: #FFFFFF; }

  /* ── Pagination ── */
  .pagination .page-link {
    color: #475569;
    border: 1px solid #E2E8F0;
    border-radius: 7px;
    padding: 4px 10px;
    margin: 0 2px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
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
</style>
@endpush

@section('content')
<div class="container-fluid leave-workspace">
  <div id="alertBox"></div>

  <!-- Workspace Breadcrumb & Header Bar -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / Workforce</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <a href="{{ route('leave.index') }}" style="color: #64748B; text-decoration: none; font-weight: 600; font-size: 12px;">Leave</a>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #0F172A; font-size: 12px; font-weight: 700;">Approvals</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Leave</span>
        <span>Approvals</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Review team leave applications, inspect annual quotas, and approve or reject requests.</p>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <div class="lms-ws-tabs">
        <a href="{{ route('attendance') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-person-check"></i>
          <span>Mark Attendance</span>
        </a>
        <a href="{{ route('leave.index') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-calendar-minus"></i>
          <span>Leave</span>
        </a>
        <a href="{{ route('leave.approvals') }}" class="lms-ws-tab active" style="text-decoration: none;">
          <i class="bi bi-calendar-check"></i>
          <span>Approvals</span>
        </a>
      </div>
    </div>
  </div>

  <!-- Live Interactive KPI Summary Row -->
  <div class="sm-kpi-row">
    <div class="sm-kpi-card is-active" data-kpi-status="" onclick="selectLeaveKpi('', this)">
      <div class="sm-kpi-icon" style="background: #EFF6FF; color: #1D74F9;">
        <i class="bi bi-calendar-range"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Requests</div>
        <div style="font-size: 22px; font-weight: 800; color: #0F172A; line-height: 1.2;" id="countAll">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">All leave applications</div>
      </div>
    </div>

    <div class="sm-kpi-card" data-kpi-status="pending" onclick="selectLeaveKpi('pending', this)">
      <div class="sm-kpi-icon" style="background: #FFFBEB; color: #D97706;">
        <i class="bi bi-hourglass-split"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Pending Approval</div>
        <div style="font-size: 22px; font-weight: 800; color: #D97706; line-height: 1.2;" id="countPending">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Awaiting manager action</div>
      </div>
    </div>

    <div class="sm-kpi-card" data-kpi-status="approved" onclick="selectLeaveKpi('approved', this)">
      <div class="sm-kpi-icon" style="background: #ECFDF5; color: #059669;">
        <i class="bi bi-check-circle-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Approved</div>
        <div style="font-size: 22px; font-weight: 800; color: #059669; line-height: 1.2;" id="countApproved">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Sanctioned leave requests</div>
      </div>
    </div>

    <div class="sm-kpi-card" data-kpi-status="rejected" onclick="selectLeaveKpi('rejected', this)">
      <div class="sm-kpi-icon" style="background: #FEF2F2; color: #DC2626;">
        <i class="bi bi-x-circle-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Rejected</div>
        <div style="font-size: 22px; font-weight: 800; color: #DC2626; line-height: 1.2;" id="countRejected">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Declined applications</div>
      </div>
    </div>
  </div>

  <!-- Search & Control Toolbar -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="leaveSearch" placeholder="Search by employee, leave type, or reason..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none;">
      </div>
    </div>

    <div class="d-flex align-items-center gap-2">
      <button type="button" id="toggleFilterBtn" class="lms-btn-filter" style="display: inline-flex; align-items: center; gap: 6px; height: 38px; padding: 0 14px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-size: 13px; font-weight: 600; cursor: pointer;">
        <i class="bi bi-sliders2"></i> Filters
        <span id="filterCountBadge" style="display: none; padding: 1px 6px; font-size: 10px; border-radius: 10px; background: #1D74F9; color: #fff; font-weight: 700;">0</span>
      </button>
      <button type="button" id="resetFiltersBtn" class="btn btn-sm btn-light border" style="height: 38px; border-radius: 9px; font-size: 12px; font-weight: 600; color: #64748B; padding: 0 12px;">
        <i class="bi bi-arrow-counterclockwise"></i> Reset
      </button>
      <button type="button" id="btnRefreshLeaves" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" style="height: 38px; border-radius: 9px; font-weight: 600; font-size: 12px; padding: 0 12px;">
        <i class="bi bi-arrow-clockwise"></i> Refresh
      </button>
    </div>
  </div>

  <!-- Collapsible Filter Drawer -->
  <div id="filterDrawer" class="lms-filter-drawer" style="display: none; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 14px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);">
    <div class="row g-3">
      <div class="col-md-4">
        <label for="filterStatus" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-funnel me-1 text-primary"></i> Status</label>
        <select class="form-select form-select-sm no-nx-select" id="filterStatus" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Status</option>
          <option value="pending">Pending</option>
          <option value="approved">Approved</option>
          <option value="rejected">Rejected</option>
        </select>
      </div>
      <div class="col-md-4">
        <label for="filterFromDate" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-calendar-event me-1 text-primary"></i> From Date</label>
        <input type="date" class="form-control form-control-sm" id="filterFromDate" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
      </div>
      <div class="col-md-4">
        <label for="filterToDate" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-calendar-check me-1 text-primary"></i> To Date</label>
        <input type="date" class="form-control form-control-sm" id="filterToDate" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
      </div>
    </div>
  </div>

  <!-- Modern Approvals Table -->
  <div class="lms-table-wrap">
    <div class="table-responsive" style="max-height: calc(100vh - 320px); overflow-y: auto;">
      <table class="table lms-table align-middle m-0" id="approvalsTable">
        <thead>
          <tr>
            <th class="ps-3" style="min-width: 190px;">Employee</th>
            <th style="min-width: 175px;">Duration</th>
            <th style="width: 85px;">Days</th>
            <th style="min-width: 170px;">Leave Type</th>
            <th style="min-width: 190px;">Reason</th>
            <th style="width: 115px;">Status</th>
            <th class="text-end pe-3" style="min-width: 125px;">Actions</th>
          </tr>
        </thead>
        <tbody id="approvalsTableBody">
          <tr>
            <td colspan="7" class="text-center py-5 text-muted">
              <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading leave approvals...
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 px-1">
    <div class="text-muted small" id="leaveRangeInfo">Showing 0-0 of 0 entries</div>
    <ul class="pagination mb-0" id="pagination"></ul>
  </div>
</div>

<!-- Reason Modal -->
<div class="modal fade proj-modal" id="reasonModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold mb-0"><i class="bi bi-card-text me-2"></i>Complete Leave Reason</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p id="fullReasonText" class="mb-0 text-dark" style="font-size: 13.5px; white-space: pre-wrap; word-break: break-word; line-height: 1.6;"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- History Modal -->
<div class="modal fade proj-modal" id="historyModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold mb-0"><i class="bi bi-clock-history me-2"></i>Leave History — <span id="historyUserName"></span> (Current Year)</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-4">
          <div class="row row-cols-1 row-cols-md-3 g-3" id="quotaTilesContainer">
            <div class="col-12 text-center py-3 text-muted">Loading quotas...</div>
          </div>
        </div>

        <div>
          <h6 class="fw-bold mb-2 text-dark" style="font-size: 13px;"><i class="bi bi-list-stars me-1 text-primary"></i> Detailed History Log</h6>
          <div class="lms-table-wrap">
            <div class="table-responsive">
              <table class="table lms-table align-middle m-0">
                <thead>
                  <tr>
                    <th class="ps-3">From Date</th>
                    <th>To Date</th>
                    <th>Days</th>
                    <th>Leave Type</th>
                    <th class="pe-3">Status</th>
                  </tr>
                </thead>
                <tbody id="historyTableBody">
                  <tr><td colspan="5" class="text-center py-3 text-muted">Loading history...</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Reject Leave Modal -->
<div class="modal fade proj-modal" id="rejectLeaveModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header is-danger">
        <h6 class="modal-title fw-bold mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Reject Leave Request</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="reject_leave_id">
        <div class="mb-0">
          <label class="form-label">Reason for Rejection <span class="text-danger">*</span></label>
          <textarea class="form-control" id="reject_reason" rows="3" placeholder="Please provide a valid reason..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Cancel</button>
        <button type="button" class="btn btn-sm btn-danger fw-bold px-4" onclick="submitRejection()" style="border-radius: 8px;">Confirm Rejection</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
let allApprovals = [];
let filteredApprovals = [];
let currentPage = 1;
const itemsPerPage = 10;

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
    if (!name) return 'U';
    const parts = name.trim().split(/\s+/);
    return (parts[0][0] + (parts[1] ? parts[1][0] : '')).toUpperCase();
}

function truncateString(str, num) {
    if (!str) return '';
    if (str.length <= num) return str;
    return str.slice(0, num) + '...';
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
    setTimeout(() => { $('#alertBox .alert').alert('close'); }, 4500);
}

function updateFilterBadge() {
    let count = 0;
    if ($('#filterStatus').val()) count++;
    if ($('#filterFromDate').val()) count++;
    if ($('#filterToDate').val()) count++;
    if (count > 0) {
        $('#filterCountBadge').text(count).show();
    } else {
        $('#filterCountBadge').hide();
    }
}

function selectLeaveKpi(status, el) {
    $('.sm-kpi-card').removeClass('is-active');
    if (el) $(el).addClass('is-active');
    $('#filterStatus').val(status);
    updateFilterBadge();
    applyFilters();
}

$(document).ready(function() {
    $('#toggleFilterBtn').on('click', function() {
        $('#filterDrawer').slideToggle(200);
    });

    $('#leaveSearch, #filterStatus, #filterFromDate, #filterToDate').on('keyup change', function() {
        const currentStatus = $('#filterStatus').val() || '';
        $('.sm-kpi-card').removeClass('is-active');
        $(`.sm-kpi-card[data-kpi-status="${currentStatus}"]`).addClass('is-active');
        updateFilterBadge();
        applyFilters();
    });

    $('#resetFiltersBtn').on('click', function() {
        $('#leaveSearch').val('');
        $('#filterStatus').val('');
        $('#filterFromDate').val('');
        $('#filterToDate').val('');
        $('.sm-kpi-card').removeClass('is-active');
        $('.sm-kpi-card[data-kpi-status=""]').addClass('is-active');
        updateFilterBadge();
        applyFilters();
    });

    $('#btnRefreshLeaves').on('click', function() {
        loadApprovals();
    });

    loadApprovals();
});

function updateKpis() {
    const total = allApprovals.length;
    const pending = allApprovals.filter(l => l.status === 'pending').length;
    const approved = allApprovals.filter(l => l.status === 'approved').length;
    const rejected = allApprovals.filter(l => l.status === 'rejected').length;

    $('#countAll').text(total);
    $('#countPending').text(pending);
    $('#countApproved').text(approved);
    $('#countRejected').text(rejected);
}

function applyFilters() {
    const query = ($('#leaveSearch').val() || '').toLowerCase();
    const status = $('#filterStatus').val();
    const fromDate = $('#filterFromDate').val();
    const toDate = $('#filterToDate').val();

    filteredApprovals = allApprovals.filter(l => {
        let matchQuery = true;
        if (query) {
            matchQuery = (l.user?.name || '').toLowerCase().includes(query) ||
                         (l.leave_type?.name || '').toLowerCase().includes(query) ||
                         (l.reason || '').toLowerCase().includes(query) ||
                         (l.status || '').toLowerCase().includes(query);
        }

        let matchStatus = true;
        if (status) {
            matchStatus = (l.status === status);
        }

        let matchDate = true;
        if (fromDate && toDate) {
            matchDate = (l.start_date >= fromDate && l.start_date <= toDate) || (l.end_date >= fromDate && l.end_date <= toDate) || (l.start_date <= fromDate && l.end_date >= toDate);
        } else if (fromDate) {
            matchDate = (l.end_date >= fromDate);
        } else if (toDate) {
            matchDate = (l.start_date <= toDate);
        }

        return matchQuery && matchStatus && matchDate;
    });

    currentPage = 1;
    renderTable();
}

function loadApprovals() {
    $('#approvalsTableBody').html('<tr><td colspan="7" class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading leave approvals...</td></tr>');
    $.get('{{ route("leave.approvals.fetch") }}', function(response) {
        allApprovals = response.data || [];
        updateKpis();
        applyFilters();
    }).fail(function() {
        $('#approvalsTableBody').html('<tr><td colspan="7" class="text-center py-5 text-danger">Failed to load leave approvals.</td></tr>');
    });
}

function showReason(element) {
    const reasonStr = $(element).attr('data-reason');
    $('#fullReasonText').text(reasonStr || '');
    new bootstrap.Modal(document.getElementById('reasonModal')).show();
}

function renderTable() {
    const total = filteredApprovals.length;
    const start = (currentPage - 1) * itemsPerPage;
    const end = Math.min(start + itemsPerPage, total);
    const pageData = filteredApprovals.slice(start, end);

    let html = '';
    if (pageData.length === 0) {
        html = '<tr><td colspan="7" class="text-center py-5 text-muted">No leave requests match the selected filters.</td></tr>';
    } else {
        pageData.forEach(leave => {
            let badge = 'pending';
            if (leave.status === 'approved') badge = 'approved';
            if (leave.status === 'rejected') badge = 'rejected';

            let typeName = leave.leave_type ? escapeHtml(leave.leave_type.name) : '-';
            if (leave.is_rh) typeName = 'Restricted Holiday (RH)';
            if (leave.is_sl) typeName = 'Short Leave (SL)';
            if (leave.is_half_day) {
                const sessionName = leave.half_day_period === 'pre_lunch' ? 'Pre Lunch' : 'Post Lunch';
                typeName += ` <span class="badge ms-1" style="background: #EFF6FF; color: #1D74F9; font-size: 10px; padding: 2px 6px; border-radius: 4px;">${sessionName}</span>`;
            }

            let reasonHtml = '-';
            if (leave.reason) {
                const escapedReason = escapeHtml(leave.reason);
                if (leave.reason.length > 35) {
                    reasonHtml = `<span class="remark-trigger" data-reason="${escapedReason}" onclick="showReason(this)">${escapeHtml(truncateString(leave.reason, 35))}</span>`;
                } else {
                    reasonHtml = escapedReason;
                }
            }

            const empName = leave.user ? leave.user.name : 'Unknown User';
            const fromStr = new Date(leave.start_date).toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
            const toStr = new Date(leave.end_date).toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });

            html += `<tr>
                <td class="ps-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="emp-avatar">${getInitials(empName)}</span>
                        <span class="fw-bold text-dark" style="font-size: 13px;">${escapeHtml(empName)}</span>
                    </div>
                </td>
                <td>
                    <span style="font-size: 12.5px; color: #334155; font-weight: 600;">${fromStr}</span>
                    <span class="text-muted mx-1">&rarr;</span>
                    <span style="font-size: 12.5px; color: #334155; font-weight: 600;">${toStr}</span>
                </td>
                <td><span class="badge bg-light text-dark border" style="font-weight: 700; font-size: 11.5px;">${leave.total_days}d</span></td>
                <td>${typeName}</td>
                <td>${reasonHtml}</td>
                <td><span class="soft-pill is-${badge}">${escapeHtml((leave.status || 'unknown').toUpperCase())}</span></td>
                <td class="text-end pe-3">
                    <div class="d-inline-flex gap-1">
                        <button type="button" class="proj-act-btn is-history" title="User History" data-user-name="${escapeHtml(empName)}" onclick="viewUserHistory(this, ${leave.user_id})"><i class="bi bi-clock-history"></i></button>
                        ${leave.status === 'pending' ? `
                        <button type="button" class="proj-act-btn is-approve" title="Approve" onclick="performAction(${leave.id}, 'approve')"><i class="bi bi-check-lg"></i></button>
                        <button type="button" class="proj-act-btn is-delete" title="Reject" onclick="performAction(${leave.id}, 'reject')"><i class="bi bi-x-lg"></i></button>
                        ` : ''}
                    </div>
                </td>
            </tr>`;
        });
    }

    $('#approvalsTableBody').html(html);
    $('#leaveRangeInfo').text(`Showing ${total > 0 ? start + 1 : 0}-${end} of ${total} entries`);
    renderPagination(total);
}

function performAction(id, action) {
    if (action === 'reject') {
        $('#reject_leave_id').val(id);
        $('#reject_reason').val('');
        new bootstrap.Modal(document.getElementById('rejectLeaveModal')).show();
        return;
    }

    if (!confirm(`Are you sure you want to ${action} this leave request?`)) return;

    $.ajax({
        url: `/leave/approvals/${id}/${action}`,
        type: 'POST',
        data: { _token: '{{ csrf_token() }}' },
        success: function(res) {
            if (res.success) {
                showAlert('success', res.message);
                loadApprovals();
            } else {
                showAlert('error', res.message);
            }
        },
        error: function(xhr) {
            let msg = 'Error processing request.';
            if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
            showAlert('error', msg);
        }
    });
}

function submitRejection() {
    const id = $('#reject_leave_id').val();
    const reason = $('#reject_reason').val().trim();

    if (!reason) {
        alert('Please provide a reason for rejection.');
        return;
    }

    $.ajax({
        url: `/leave/approvals/${id}/reject`,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            reason: reason
        },
        success: function(res) {
            if (res.success) {
                bootstrap.Modal.getInstance(document.getElementById('rejectLeaveModal')).hide();
                showAlert('success', res.message);
                loadApprovals();
            } else {
                showAlert('error', res.message);
            }
        },
        error: function(xhr) {
            let msg = 'Error rejecting leave.';
            if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
            showAlert('error', msg);
        }
    });
}

function renderPagination(total) {
    const totalPages = Math.ceil(total / itemsPerPage);
    let pagHtml = '';
    if (totalPages > 1) {
        for (let i = 1; i <= totalPages; i++) {
            pagHtml += `<li class="page-item ${i === currentPage ? 'active' : ''}"><a class="page-link" onclick="changePage(${i})">${i}</a></li>`;
        }
    }
    $('#pagination').html(pagHtml);
}

function changePage(p) { currentPage = p; renderTable(); }

function viewUserHistory(element, userId) {
    const userName = $(element).attr('data-user-name');
    if (!userId) return;
    $('#historyUserName').text(userName);
    $('#quotaTilesContainer').html('<div class="col-12 text-center py-3 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div> Loading quotas...</div>');
    $('#historyTableBody').html('<tr><td colspan="5" class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div> Loading history...</td></tr>');
    new bootstrap.Modal(document.getElementById('historyModal')).show();

    $.get(`/leave/user-history/${userId}`, function(res) {
        if (res.success) {
            if (res.balances && res.balances.length > 0) {
                let quotaHtml = '';
                res.balances.forEach(b => {
                    let iconClass = 'bi-calendar-check';
                    let iconBg = '#EFF6FF';
                    let iconColor = '#1D74F9';
                    if (b.leave_type_name.toLowerCase().includes('sick')) {
                        iconClass = 'bi-activity';
                        iconBg = '#ECFDF5';
                        iconColor = '#059669';
                    } else if (b.leave_type_name.toLowerCase().includes('short') || b.leave_type_name.toLowerCase().includes('permission')) {
                        iconClass = 'bi-clock-history';
                        iconBg = '#FFFBEB';
                        iconColor = '#D97706';
                    } else if (b.leave_type_name.toLowerCase().includes('pay') || b.leave_type_name.toLowerCase().includes('lwp')) {
                        iconClass = 'bi-cash-stack';
                        iconBg = '#FEF2F2';
                        iconColor = '#DC2626';
                    }

                    quotaHtml += `
                        <div class="col">
                            <div class="p-3 bg-white border" style="border-radius: 10px; border-color: #E2E8F0 !important;">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="d-inline-flex align-items-center justify-content-center" style="width: 28px; height: 28px; border-radius: 7px; background: ${iconBg}; color: ${iconColor}; font-size: 13px;">
                                        <i class="bi ${iconClass}"></i>
                                    </span>
                                    <span class="text-muted text-truncate" style="font-size: 12px; font-weight: 700;" title="${escapeHtml(b.leave_type_name)}">${escapeHtml(b.leave_type_name)}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-baseline">
                                    <span class="fw-bold text-dark" style="font-size: 20px; line-height: 1;">${b.remaining} <span style="font-size: 11px; font-weight: 600; color: #64748B;">Left</span></span>
                                    <span style="font-size: 11.5px; color: #94A3B8; font-weight: 600;">${b.allowed} Total</span>
                                </div>
                            </div>
                        </div>
                    `;
                });
                $('#quotaTilesContainer').html(quotaHtml);
            } else {
                $('#quotaTilesContainer').html('<div class="col-12 text-center py-3 text-muted">No leave quotas defined for this employment type.</div>');
            }

            if (res.data) {
                let html = '';
                if (res.data.length === 0) {
                    html = '<tr><td colspan="5" class="text-center py-4 text-muted">No leaves taken this year.</td></tr>';
                } else {
                    res.data.forEach(leave => {
                        let badge = 'pending';
                        if (leave.status === 'approved') badge = 'approved';
                        if (leave.status === 'rejected') badge = 'rejected';

                        let typeName = leave.leave_type ? escapeHtml(leave.leave_type.name) : '-';
                        if (leave.is_rh) typeName = 'Restricted Holiday (RH)';
                        if (leave.is_sl) typeName = 'Short Leave (SL)';
                        if (leave.is_half_day) typeName += ' (Half Day)';

                        html += `<tr>
                            <td class="ps-3">${new Date(leave.start_date).toLocaleDateString('en-IN')}</td>
                            <td>${new Date(leave.end_date).toLocaleDateString('en-IN')}</td>
                            <td>${leave.total_days}</td>
                            <td>${typeName}</td>
                            <td class="pe-3"><span class="soft-pill is-${badge}">${escapeHtml((leave.status || 'unknown').toUpperCase())}</span></td>
                        </tr>`;
                    });
                }
                $('#historyTableBody').html(html);
            }
        } else {
            $('#quotaTilesContainer').html('<div class="col-12 text-center py-3 text-danger">Failed to load quotas.</div>');
            $('#historyTableBody').html('<tr><td colspan="5" class="text-center py-4 text-danger">Failed to load history.</td></tr>');
        }
    }).fail(function() {
        $('#quotaTilesContainer').html('<div class="col-12 text-center py-3 text-danger">Error fetching quotas.</div>');
        $('#historyTableBody').html('<tr><td colspan="5" class="text-center py-4 text-danger">Error fetching history.</td></tr>');
    });
}
</script>
@endpush
