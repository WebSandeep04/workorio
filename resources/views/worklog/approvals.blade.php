@extends('layouts.app')

@section('title', 'Timesheet Approvals')
@section('page_title', 'Timesheet Approvals')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  .approvals-workspace,
  .lms-top-bar,
  .modal {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
  }

  .approvals-workspace {
    padding: 0 1.25rem 2rem;
    color: #0F172A;
  }

  /* ── KPI Summary Cards ── */
  .sm-kpi-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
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

  /* ── Grouped Approval Batch Card ── */
  .wl-batch-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 14px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
  }
  .wl-batch-header {
    background: #F8FAFC;
    border-bottom: 1px solid #E2E8F0;
    padding: 12px 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
  }
  .wl-avatar {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: linear-gradient(135deg, #EFF6FF 0%, #F3E8FF 100%);
    color: #1D74F9;
    font-size: 12px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #DBEAFE;
    flex-shrink: 0;
  }
  .wl-stat-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    color: #334155;
  }
  .wl-stat-pill.is-time {
    background: #EFF6FF;
    border-color: #DBEAFE;
    color: #1D74F9;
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
  .proj-act-btn.is-approve {
    color: #059669;
    background: #ECFDF5;
    border-color: #A7F3D0;
  }
  .proj-act-btn.is-approve:hover {
    background: #059669;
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

  .btn-group-approve {
    height: 30px;
    padding: 0 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    border: none;
    color: #FFFFFF;
    background: linear-gradient(135deg, #059669 0%, #10B981 100%);
    display: inline-flex;
    align-items: center;
    gap: 5px;
    box-shadow: 0 2px 6px rgba(5, 150, 105, 0.22);
    transition: opacity 0.15s ease;
  }
  .btn-group-approve:hover { opacity: 0.92; color: #FFFFFF; }

  .btn-group-reject {
    height: 30px;
    padding: 0 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    border: 1px solid #FECACA;
    color: #DC2626;
    background: #FEF2F2;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.15s ease;
  }
  .btn-group-reject:hover {
    background: #DC2626;
    border-color: #DC2626;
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

  .empty-state-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 3rem 1.5rem;
    text-align: center;
  }
</style>
@endpush

@section('content')
<div class="container-fluid approvals-workspace">
  <div id="alertBox"></div>

  <!-- Workspace Breadcrumb & Header Bar -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / Workforce</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <a href="{{ route('worklog') }}" style="color: #64748B; text-decoration: none; font-weight: 600; font-size: 12px;">Timesheet</a>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #0F172A; font-size: 12px; font-weight: 700;">Approvals</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Timesheet</span>
        <span>Approvals</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Review pending employee worklog batches, rate delivery, and approve or reject entries.</p>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <div class="lms-ws-tabs">
        <a href="{{ route('worklog') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-clipboard-check"></i>
          <span>Timesheet</span>
        </a>
        <a href="{{ route('worklog-history') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-clock-history"></i>
          <span>History</span>
        </a>
        <a href="{{ route('worklog-approvals') }}" class="lms-ws-tab active" style="text-decoration: none;">
          <i class="bi bi-check2-square"></i>
          <span>Approvals</span>
        </a>
      </div>
    </div>
  </div>

  <!-- Live KPI Summary Row -->
  <div class="sm-kpi-row">
    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #EFF6FF; color: #1D74F9;">
        <i class="bi bi-layers"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Pending Batches</div>
        <div style="font-size: 22px; font-weight: 800; color: #0F172A; line-height: 1.2;" id="stat_groups">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Employee-date groups queued</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #FFFBEB; color: #D97706;">
        <i class="bi bi-list-check"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Pending Entries</div>
        <div style="font-size: 22px; font-weight: 800; color: #D97706; line-height: 1.2;" id="stat_entries">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Individual worklog rows</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #FAF5FF; color: #7C3AED;">
        <i class="bi bi-clock"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Logged Time</div>
        <div style="font-size: 22px; font-weight: 800; color: #7C3AED; line-height: 1.2;" id="stat_hours">0h 0m</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Hours awaiting review</div>
      </div>
    </div>
  </div>

  <!-- Search & Control Toolbar -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="worklogSearch" placeholder="Search by employee, customer, project, module, or task..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none;">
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
      <button type="button" id="btnRefreshWorklogs" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" style="height: 38px; border-radius: 9px; font-weight: 600; font-size: 12px; padding: 0 12px;">
        <i class="bi bi-arrow-clockwise"></i> Refresh
      </button>
    </div>
  </div>

  <!-- Collapsible Filter Drawer -->
  <div id="filterDrawer" class="lms-filter-drawer" style="display: none; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 14px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);">
    <div class="row g-3">
      <div class="col-md-4">
        <label for="filterFromDate" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-calendar-event me-1 text-primary"></i> From Work Date</label>
        <input type="date" class="form-control form-control-sm" id="filterFromDate" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
      </div>
      <div class="col-md-4">
        <label for="filterToDate" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-calendar-check me-1 text-primary"></i> To Work Date</label>
        <input type="date" class="form-control form-control-sm" id="filterToDate" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
      </div>
    </div>
  </div>

  <!-- Grouped Worklogs Container -->
  <div id="groupedApprovals">
    <div class="empty-state-card text-muted">
      <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
      Loading pending timesheet approvals...
    </div>
  </div>

  <!-- Empty State -->
  <div id="noDataMessage" class="empty-state-card" style="display: none;">
    <div class="mb-2">
      <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 52px; height: 52px; background: #ECFDF5; color: #059669; font-size: 24px;">
        <i class="bi bi-check2-circle"></i>
      </span>
    </div>
    <h6 class="fw-bold text-dark mb-1">All Caught Up</h6>
    <p class="text-muted small mb-0">No pending timesheet approvals match the current filters.</p>
  </div>
</div>

<!-- Approval Modal -->
<div class="modal fade proj-modal" id="approvalModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form id="approvalForm" class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold mb-0"><i class="bi bi-check-circle me-2"></i>Approve Worklog</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <input type="hidden" name="worklog_id">
        <input type="hidden" name="user_name">
        <input type="hidden" name="work_date">
        <input type="hidden" name="is_group" value="0">
        <div class="mb-3">
          <label class="form-label">Performance Rating <span class="text-danger">*</span></label>
          <select class="form-select no-nx-select" name="rating" required>
            <option value="">Select Rating</option>
            <option value="below">Below Expectation</option>
            <option value="met">Met Expectation</option>
            <option value="exceeded">Exceeded Expectation</option>
          </select>
        </div>
        <div class="mb-0">
          <label class="form-label">Approval Remark <span class="text-danger">*</span></label>
          <textarea class="form-control" name="remark" rows="3" required placeholder="Add feedback or approval note..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Cancel</button>
        <button type="submit" class="btn btn-sm text-white fw-bold px-4" style="background: linear-gradient(135deg, #059669 0%, #10B981 100%); border: none; border-radius: 8px;">Confirm Approve</button>
      </div>
    </form>
  </div>
</div>

<!-- Rejection Modal -->
<div class="modal fade proj-modal" id="rejectionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form id="rejectionForm" class="modal-content">
      <div class="modal-header is-danger">
        <h6 class="modal-title fw-bold mb-0"><i class="bi bi-x-circle me-2"></i>Reject Worklog</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <input type="hidden" name="worklog_id">
        <input type="hidden" name="user_name">
        <input type="hidden" name="work_date">
        <input type="hidden" name="is_group" value="0">
        <div class="mb-0">
          <label class="form-label">Reason for Rejection <span class="text-danger">*</span></label>
          <textarea class="form-control" name="remark" rows="3" required placeholder="Describe why this worklog is being rejected..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Cancel</button>
        <button type="submit" class="btn btn-sm btn-danger fw-bold px-4" style="border-radius: 8px;">Confirm Reject</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
let rawWorklogGroups = [];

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
    if ($('#filterFromDate').val()) count++;
    if ($('#filterToDate').val()) count++;
    if (count > 0) {
        $('#filterCountBadge').text(count).show();
    } else {
        $('#filterCountBadge').hide();
    }
}

$(function () {
    $('#toggleFilterBtn').on('click', function () {
        $('#filterDrawer').slideToggle(200);
    });

    $('#worklogSearch').on('keyup', function () {
        renderFilteredGroups();
    });

    $('#filterFromDate, #filterToDate').on('change', function () {
        updateFilterBadge();
        renderFilteredGroups();
    });

    $('#resetFiltersBtn').on('click', function () {
        $('#worklogSearch').val('');
        $('#filterFromDate').val('');
        $('#filterToDate').val('');
        updateFilterBadge();
        renderFilteredGroups();
    });

    $('#btnRefreshWorklogs').on('click', function () {
        loadPendingApprovals();
    });

    loadPendingApprovals();
});

function loadPendingApprovals() {
    $('#groupedApprovals').show().html(`
        <div class="empty-state-card text-muted">
            <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
            Loading pending timesheet approvals...
        </div>
    `);
    $('#noDataMessage').hide();

    $.get("{{ route('worklog.pending-approvals') }}", function (data) {
        rawWorklogGroups = Array.isArray(data) ? data : [];
        renderFilteredGroups();
    }).fail(function () {
        $('#groupedApprovals').hide();
        $('#noDataMessage').show();
        showAlert('error', 'Error loading pending approvals.');
    });
}

function renderFilteredGroups() {
    const query = ($('#worklogSearch').val() || '').trim().toLowerCase();
    const fromDate = $('#filterFromDate').val();
    const toDate = $('#filterToDate').val();

    const filteredGroups = rawWorklogGroups.map(group => {
        const workDateOnly = (group.work_date || '').split('T')[0];
        if (fromDate && workDateOnly < fromDate) return null;
        if (toDate && workDateOnly > toDate) return null;

        const userName = (group.user_name || '').toLowerCase();
        if (!query) return group;

        if (userName.includes(query) || workDateOnly.includes(query)) {
            return group;
        }

        const matchingEntries = (group.entries || []).filter(entry => {
            const hay = [
                entry.entry_type ? entry.entry_type.name : '',
                entry.customer ? entry.customer.name : '',
                entry.project ? entry.project.name : '',
                entry.module ? entry.module.name : '',
                entry.description || ''
            ].join(' ').toLowerCase();
            return hay.includes(query);
        });

        if (matchingEntries.length === 0) return null;
        return Object.assign({}, group, { entries: matchingEntries });
    }).filter(Boolean);

    // Update KPI counters
    let totalEntries = 0;
    let totalMinutes = 0;
    filteredGroups.forEach(group => {
        totalEntries += (group.entries || []).length;
        (group.entries || []).forEach(entry => {
            totalMinutes += ((parseInt(entry.hours, 10) || 0) * 60) + (parseInt(entry.minutes, 10) || 0);
        });
    });

    $('#stat_groups').text(filteredGroups.length);
    $('#stat_entries').text(totalEntries);
    $('#stat_hours').text(`${Math.floor(totalMinutes / 60)}h ${totalMinutes % 60}m`);

    if (filteredGroups.length === 0) {
        $('#groupedApprovals').hide().empty();
        $('#noDataMessage').show();
        return;
    }

    $('#noDataMessage').hide();
    $('#groupedApprovals').show();

    let html = '';
    $.each(filteredGroups, function (i, group) {
        const groupMinutes = (group.entries || []).reduce((total, entry) => {
            return total + ((parseInt(entry.hours, 10) || 0) * 60 + (parseInt(entry.minutes, 10) || 0));
        }, 0);
        const timeDisplay = `${Math.floor(groupMinutes / 60)}h ${groupMinutes % 60}m`;
        const dateDisplay = (group.work_date || '').split('T')[0];
        const safeUser = escapeHtml(group.user_name || 'Unknown');
        const safeDateAttr = escapeHtml(group.work_date || '');

        html += `
        <div class="wl-batch-card">
            <div class="wl-batch-header">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="wl-avatar">${getInitials(group.user_name)}</span>
                    <div>
                        <div style="font-size: 14px; font-weight: 700; color: #0F172A;">${safeUser}</div>
                        <div style="font-size: 11.5px; color: #64748B;">
                            <i class="bi bi-calendar3 me-1"></i>${escapeHtml(dateDisplay)}
                        </div>
                    </div>
                    <span class="wl-stat-pill ms-2">${group.entries.length} ${group.entries.length === 1 ? 'Entry' : 'Entries'}</span>
                    <span class="wl-stat-pill is-time"><i class="bi bi-clock"></i> ${timeDisplay}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn-group-approve approveGroupBtn" data-user="${safeUser}" data-date="${safeDateAttr}" title="Approve All Entries">
                        <i class="bi bi-check-all"></i> Approve All
                    </button>
                    <button type="button" class="btn-group-reject rejectGroupBtn" data-user="${safeUser}" data-date="${safeDateAttr}" title="Reject All Entries">
                        <i class="bi bi-x-circle"></i> Reject All
                    </button>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table lms-table align-middle m-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Entry Type</th>
                            <th>Customer</th>
                            <th>Project</th>
                            <th>Module</th>
                            <th>Duration</th>
                            <th style="min-width: 240px;">Description</th>
                            <th class="text-end pe-3" style="width: 110px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>`;

        $.each(group.entries, function (j, worklog) {
            const entryTime = `${worklog.hours || 0}h ${worklog.minutes || 0}m`;
            const entryType = worklog.entry_type ? worklog.entry_type.name : 'N/A';
            const customer = worklog.customer ? worklog.customer.name : 'N/A';
            const project = worklog.project ? worklog.project.name : 'N/A';
            const moduleName = worklog.module ? worklog.module.name : 'N/A';

            html += `<tr>
                <td class="ps-3"><span style="font-weight: 700; color: #0F172A;">${escapeHtml(entryType)}</span></td>
                <td>${escapeHtml(customer)}</td>
                <td>${escapeHtml(project)}</td>
                <td>${escapeHtml(moduleName)}</td>
                <td>
                    <span class="badge" style="background: #EFF6FF; color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px;">${escapeHtml(entryTime)}</span>
                </td>
                <td>
                    <div style="max-width: 340px; font-size: 12.5px; line-height: 1.45; color: #475569; white-space: normal;">
                        ${escapeHtml(worklog.description || '-')}
                    </div>
                </td>
                <td class="text-end pe-3">
                    <div class="d-inline-flex gap-1">
                        <button type="button" class="proj-act-btn is-approve approveBtn" data-id="${worklog.id}" title="Approve Entry">
                            <i class="bi bi-check-lg"></i>
                        </button>
                        <button type="button" class="proj-act-btn is-delete rejectBtn" data-id="${worklog.id}" title="Reject Entry">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                </td>
            </tr>`;
        });

        html += `
                    </tbody>
                </table>
            </div>
        </div>`;
    });

    $('#groupedApprovals').html(html);
}

function openApprovalModal({worklogId = null, userName = null, workDate = null, isGroup = false}) {
    const modal = $('#approvalModal');
    modal.find('input[name="worklog_id"]').val(worklogId || '');
    modal.find('input[name="user_name"]').val(userName || '');
    modal.find('input[name="work_date"]').val(workDate || '');
    modal.find('input[name="is_group"]').val(isGroup ? '1' : '0');
    modal.find('select[name="rating"]').val('');
    modal.find('textarea[name="remark"]').val('');
    modal.modal('show');
}

function openRejectionModal({worklogId = null, userName = null, workDate = null, isGroup = false}) {
    const modal = $('#rejectionModal');
    modal.find('input[name="worklog_id"]').val(worklogId || '');
    modal.find('input[name="user_name"]').val(userName || '');
    modal.find('input[name="work_date"]').val(workDate || '');
    modal.find('input[name="is_group"]').val(isGroup ? '1' : '0');
    modal.find('textarea[name="remark"]').val('');
    modal.modal('show');
}

$(document).on('click', '.approveBtn', function () {
    openApprovalModal({ worklogId: $(this).data('id') });
});

$(document).on('click', '.rejectBtn', function () {
    openRejectionModal({ worklogId: $(this).data('id') });
});

$(document).on('click', '.approveGroupBtn', function () {
    openApprovalModal({
        userName: $(this).data('user'),
        workDate: $(this).data('date'),
        isGroup: true
    });
});

$(document).on('click', '.rejectGroupBtn', function () {
    openRejectionModal({
        userName: $(this).data('user'),
        workDate: $(this).data('date'),
        isGroup: true
    });
});

$(document).on('submit', '#approvalForm', function(e) {
    e.preventDefault();
    const $form = $(this);
    const $btn = $form.find('button[type="submit"]');
    const orig = $btn.html();
    const isGroup = $form.find('input[name="is_group"]').val() === '1';
    const payload = $form.serialize();

    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');

    const url = isGroup
        ? "{{ route('worklog.approve-group') }}"
        : `/worklog/${$form.find('input[name="worklog_id"]').val()}/approve`;

    $.post(url, payload, function(response) {
        if (response.success) {
            $('#approvalModal').modal('hide');
            showAlert('success', response.message);
            loadPendingApprovals();
        } else {
            showAlert('error', response.message || 'Approval failed');
        }
    }).fail(function(xhr) {
        showAlert('error', xhr.responseJSON?.message || 'Approval failed');
    }).always(function() {
        $btn.prop('disabled', false).html(orig);
    });
});

$(document).on('submit', '#rejectionForm', function(e) {
    e.preventDefault();
    const $form = $(this);
    const $btn = $form.find('button[type="submit"]');
    const orig = $btn.html();
    const isGroup = $form.find('input[name="is_group"]').val() === '1';
    const payload = $form.serialize();

    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Rejecting...');

    const url = isGroup
        ? "{{ route('worklog.reject-group') }}"
        : `/worklog/${$form.find('input[name="worklog_id"]').val()}/reject`;

    $.post(url, payload, function(response) {
        if (response.success) {
            $('#rejectionModal').modal('hide');
            showAlert('success', response.message);
            loadPendingApprovals();
        } else {
            showAlert('error', response.message || 'Rejection failed');
        }
    }).fail(function(xhr) {
        showAlert('error', xhr.responseJSON?.message || 'Rejection failed');
    }).always(function() {
        $btn.prop('disabled', false).html(orig);
    });
});
</script>
@endpush
