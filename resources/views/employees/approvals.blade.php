@extends('layouts.app')

@section('title', 'Employee Approvals')
@section('page_title', 'Employee Approvals')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  .emp-workspace-wrap,
  .lms-top-bar,
  .modal {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
  }

  .emp-workspace-wrap {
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
  .sm-kpi-card.active-tab {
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
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: linear-gradient(135deg, #EFF6FF 0%, #F3E8FF 100%);
    color: #1D74F9;
    font-size: 11.5px;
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
  .soft-pill.is-approved { background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; }
  .soft-pill.is-pending  { background: #FFFBEB; color: #D97706; border: 1px solid #FDE68A; }
  .soft-pill.is-rejected { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }
  .soft-pill.is-docs     { background: #EFF6FF; color: #1D74F9; border: 1px solid #DBEAFE; }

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
  .proj-act-btn.is-approve:hover { background: #059669; color: #FFFFFF; }
  .proj-act-btn.is-delete {
    color: #DC2626;
    background: #FEF2F2;
    border-color: #FEE2E2;
  }
  .proj-act-btn.is-delete:hover { background: #DC2626; color: #FFFFFF; }
  .proj-act-btn:disabled { opacity: 0.6; cursor: not-allowed; }

  /* ── Hostinger Modals ── */
  .proj-modal .modal-content {
    border-radius: 14px;
    border: 1px solid #E2E8F0;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.16);
  }
  .proj-modal .modal-header.is-danger {
    background: linear-gradient(135deg, #DC2626 0%, #E11D48 100%);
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
  .proj-modal .form-control {
    border-radius: 8px;
    border-color: #CBD5E1;
    font-size: 13px;
    padding: 8px 12px;
  }
</style>
@endpush

@section('content')
<div class="container-fluid emp-workspace-wrap">
  <div id="alertBox"></div>

  <!-- Workspace Breadcrumb & Header -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / Workforce</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <a href="{{ route('employees.index') }}" style="color: #64748B; text-decoration: none; font-weight: 600; font-size: 12px;">Employees</a>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #0F172A; font-size: 12px; font-weight: 700;">Approvals</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Employee</span>
        <span>Approvals</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Review pending employee registrations, documents, and manage approval status.</p>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <div class="lms-ws-tabs">
        <a href="{{ route('employees.index') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-person-lines-fill"></i>
          <span>Employees</span>
        </a>
        <a href="{{ route('employee-shifts.index') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-clock-history"></i>
          <span>Manage Shifts</span>
        </a>
        <a href="{{ route('employees.approvals') }}" class="lms-ws-tab active" style="text-decoration: none;">
          <i class="bi bi-check2-circle"></i>
          <span>Approvals</span>
        </a>
      </div>
    </div>
  </div>

  <!-- Summary KPI Row -->
  <div class="sm-kpi-row">
    <div class="sm-kpi-card" data-status="all" onclick="setFilterStatus('all', this)">
      <div class="sm-kpi-icon" style="background: #EFF6FF; color: #1D74F9;">
        <i class="bi bi-people"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Employees</div>
        <div style="font-size: 22px; font-weight: 800; color: #0F172A; line-height: 1.2;" id="countTotal">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">All directory profiles</div>
      </div>
    </div>

    <div class="sm-kpi-card active-tab" data-status="pending" onclick="setFilterStatus('pending', this)">
      <div class="sm-kpi-icon" style="background: #FFFBEB; color: #D97706;">
        <i class="bi bi-hourglass-split"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Pending Approval</div>
        <div style="font-size: 22px; font-weight: 800; color: #D97706; line-height: 1.2;" id="countPending">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Awaiting verification</div>
      </div>
    </div>

    <div class="sm-kpi-card" data-status="approved" onclick="setFilterStatus('approved', this)">
      <div class="sm-kpi-icon" style="background: #ECFDF5; color: #059669;">
        <i class="bi bi-check-circle-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Approved</div>
        <div style="font-size: 22px; font-weight: 800; color: #059669; line-height: 1.2;" id="countApproved">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Verified active staff</div>
      </div>
    </div>

    <div class="sm-kpi-card" data-status="rejected" onclick="setFilterStatus('rejected', this)">
      <div class="sm-kpi-icon" style="background: #FEF2F2; color: #DC2626;">
        <i class="bi bi-x-circle-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Rejected</div>
        <div style="font-size: 22px; font-weight: 800; color: #DC2626; line-height: 1.2;" id="countRejected">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Needs correction</div>
      </div>
    </div>
  </div>

  <!-- Search & Control Toolbar -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="employeeSearch" placeholder="Search by employee name, code, email, or phone..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none;">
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
      <button type="button" id="btnRefreshEmployees" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" style="height: 38px; border-radius: 9px; font-weight: 600; font-size: 12px; padding: 0 12px;">
        <i class="bi bi-arrow-clockwise"></i> Refresh
      </button>
    </div>
  </div>

  <!-- Collapsible Filter Drawer -->
  <div id="filterDrawer" class="lms-filter-drawer" style="display: none; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 14px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);">
    <div class="row g-3">
      <div class="col-md-4">
        <label for="filterStatus" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-funnel me-1 text-primary"></i> Approval Status</label>
        <select class="form-select form-select-sm no-nx-select" id="filterStatus" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="all">All Status</option>
          <option value="pending" selected>Pending</option>
          <option value="approved">Approved</option>
          <option value="rejected">Rejected</option>
        </select>
      </div>
      <div class="col-md-4">
        <label for="filterDepartment" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-diagram-3 me-1 text-primary"></i> Department</label>
        <select class="form-select form-select-sm no-nx-select" id="filterDepartment" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Departments</option>
          @foreach(($departments ?? collect()) as $dept)
            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4">
        <label for="filterBranch" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-building me-1 text-primary"></i> Branch</label>
        <select class="form-select form-select-sm no-nx-select" id="filterBranch" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Branches</option>
          @foreach(($branches ?? collect()) as $branch)
            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
          @endforeach
        </select>
      </div>
    </div>
  </div>

  <!-- Employee Approvals Table -->
  <div class="lms-table-wrap">
    <div class="table-responsive" style="max-height: calc(100vh - 320px); overflow-y: auto;">
      <table class="table lms-table align-middle m-0" id="approvalsTable">
        <thead>
          <tr>
            <th class="ps-3" style="min-width: 220px;">Employee</th>
            <th style="min-width: 140px;">Contact</th>
            <th style="min-width: 170px;">Department & Role</th>
            <th style="min-width: 120px;">Join Date</th>
            <th style="width: 95px;">Docs</th>
            <th style="width: 115px;">Status</th>
            <th style="min-width: 145px;">Approved By</th>
            <th style="min-width: 160px;">Rejection Reason</th>
            <th class="text-end pe-3" style="width: 110px;">Actions</th>
          </tr>
        </thead>
        <tbody id="approvalsTableBody">
          <tr>
            <td colspan="9" class="text-center py-5 text-muted">
              <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading employee approvals...
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Reject Modal -->
<div class="modal fade proj-modal" id="rejectModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header is-danger">
        <h6 class="modal-title fw-bold mb-0"><i class="bi bi-x-circle me-2"></i>Reject Employee</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="rejectEmployeeId">
        <p class="small text-muted mb-2">Specify the reason for rejecting <strong id="rejectEmployeeName" class="text-dark"></strong>:</p>
        <textarea id="rejectReason" class="form-control" rows="3" placeholder="Enter reason for rejection..."></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Cancel</button>
        <button type="button" class="btn btn-sm btn-danger fw-bold px-4" id="btnConfirmReject" onclick="submitRejection()" style="border-radius: 8px;">Confirm Reject</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
let allEmployees = [];
let currentFilter = 'pending';
const csrfToken = $('meta[name="csrf-token"]').attr('content');

function getInitials(name) {
    if (!name) return 'E';
    const parts = name.trim().split(/\s+/);
    return (parts[0][0] + (parts[1] ? parts[1][0] : '')).toUpperCase();
}

function updateFilterBadge() {
    let count = 0;
    if ($('#filterStatus').val() !== 'pending') count++;
    if ($('#filterDepartment').val()) count++;
    if ($('#filterBranch').val()) count++;
    if (count > 0) {
        $('#filterCountBadge').text(count).show();
    } else {
        $('#filterCountBadge').hide();
    }
}

$(document).ready(function() {
    $('#filterStatus').val('pending');
    updateFilterBadge();
    loadApprovals();

    $('#toggleFilterBtn').on('click', function() {
        $('#filterDrawer').slideToggle(200);
    });

    $('#employeeSearch').on('keyup', filterLocal);
    $('#filterDepartment, #filterBranch').on('change', function() {
        updateFilterBadge();
        filterLocal();
    });

    $('#filterStatus').on('change', function() {
        updateFilterBadge();
        setFilterStatus($(this).val());
    });

    $('#resetFiltersBtn').on('click', function() {
        $('#employeeSearch').val('');
        $('#filterDepartment').val('');
        $('#filterBranch').val('');
        setFilterStatus('pending');
        updateFilterBadge();
    });

    $('#btnRefreshEmployees').on('click', function() {
        loadApprovals();
    });
});

function setFilterStatus(status, el) {
    currentFilter = status;
    $('#filterStatus').val(status);
    updateFilterBadge();
    $('.sm-kpi-card').removeClass('active-tab');
    if (el) {
        $(el).addClass('active-tab');
    } else {
        $(`.sm-kpi-card[data-status="${status}"]`).addClass('active-tab');
    }
    loadApprovals();
}

function loadApprovals() {
    $('#approvalsTableBody').html('<tr><td colspan="9" class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading employee approvals...</td></tr>');

    $.get("{{ route('employees.approvals.fetch') }}", { status: currentFilter }, function(res) {
        if (res.success) {
            allEmployees = res.data || [];
            if (res.counts) {
                $('#countTotal').text(res.counts.total || 0);
                $('#countPending').text(res.counts.pending || 0);
                $('#countApproved').text(res.counts.approved || 0);
                $('#countRejected').text(res.counts.rejected || 0);
            }
            filterLocal();
        } else {
            $('#approvalsTableBody').html('<tr><td colspan="9" class="text-center py-5 text-danger">Failed to load data.</td></tr>');
        }
    }).fail(function() {
        $('#approvalsTableBody').html('<tr><td colspan="9" class="text-center py-5 text-danger">Failed to load data.</td></tr>');
    });
}

function filterLocal() {
    const q = ($('#employeeSearch').val() || '').toLowerCase();
    const deptId = $('#filterDepartment').val();
    const branchId = $('#filterBranch').val();

    const filtered = allEmployees.filter(emp => {
        const matchQuery = !q ||
            (emp.name && emp.name.toLowerCase().includes(q)) ||
            (emp.employee_code && emp.employee_code.toLowerCase().includes(q)) ||
            (emp.email && emp.email.toLowerCase().includes(q)) ||
            (emp.phone && emp.phone.toLowerCase().includes(q));

        const matchDept = !deptId || String(emp.department_id || '') === String(deptId);
        const matchBranch = !branchId || String(emp.branch_id || '') === String(branchId);

        return matchQuery && matchDept && matchBranch;
    });
    renderTable(filtered);
}

function renderTable(rows) {
    if (!rows || rows.length === 0) {
        $('#approvalsTableBody').html('<tr><td colspan="9" class="text-center py-5 text-muted">No employee approval requests found.</td></tr>');
        return;
    }

    let html = '';
    rows.forEach(emp => {
        const appStatus = (emp.approval_status || 'pending').toLowerCase();
        let badgeHtml = '<span class="soft-pill is-pending">Pending</span>';
        if (appStatus === 'approved') {
            badgeHtml = '<span class="soft-pill is-approved">Approved</span>';
        } else if (appStatus === 'rejected') {
            badgeHtml = '<span class="soft-pill is-rejected">Rejected</span>';
        }

        let approvedInfo = '<span class="text-muted small">-</span>';
        if (appStatus === 'approved') {
            const approverName = emp.approver ? emp.approver.name : 'Admin';
            const dateStr = emp.approved_at ? new Date(emp.approved_at).toLocaleDateString('en-IN') : '';
            approvedInfo = `<div class="fw-bold text-dark" style="font-size: 12.5px;">${escapeHtml(approverName)}</div><div class="text-muted" style="font-size: 11px;">${escapeHtml(dateStr)}</div>`;
        }

        const deptName = (emp.department_relation && emp.department_relation.name) || emp.department || '-';
        const desigName = (emp.designation_relation && emp.designation_relation.title) || emp.designation || '-';
        const branchName = (emp.branch && emp.branch.name) ? emp.branch.name : '';
        const docsCount = emp.documents_count || 0;

        let actionBtns = '<span class="text-muted small">-</span>';
        if (appStatus !== 'approved') {
            actionBtns = `
                <div class="d-inline-flex gap-1">
                    <button type="button" class="proj-act-btn is-approve" id="btn-approve-${emp.id}" onclick="approveEmployee(${emp.id}, '${escapeHtml(emp.name)}', this)" title="Approve">
                        <i class="bi bi-check-lg"></i>
                    </button>
                    <button type="button" class="proj-act-btn is-delete" id="btn-reject-${emp.id}" onclick="openRejectModal(${emp.id}, '${escapeHtml(emp.name)}')" title="Reject">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            `;
        }

        html += `
            <tr>
                <td class="ps-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="emp-avatar">${getInitials(emp.name)}</span>
                        <div>
                            <div class="fw-bold text-dark" style="font-size: 13px;">${escapeHtml(emp.name || '')}</div>
                            <div class="text-muted" style="font-size: 11px;">${escapeHtml(emp.employee_code || '-')} ${branchName ? '• ' + escapeHtml(branchName) : ''}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <div style="font-size: 12px; color: #334155;">${escapeHtml(emp.email || '-')}</div>
                    <div class="text-muted" style="font-size: 11px;">${escapeHtml(emp.phone || '-')}</div>
                </td>
                <td>
                    <div class="fw-semibold text-dark" style="font-size: 12.5px;">${escapeHtml(deptName)}</div>
                    <div class="text-muted" style="font-size: 11px;">${escapeHtml(desigName)}</div>
                </td>
                <td><span style="font-size: 12.5px; color: #475569;">${emp.date_of_joining ? escapeHtml(emp.date_of_joining.toString().substring(0, 10)) : '-'}</span></td>
                <td><span class="soft-pill is-docs"><i class="bi bi-file-earmark-text"></i> ${docsCount}</span></td>
                <td>${badgeHtml}</td>
                <td>${approvedInfo}</td>
                <td class="text-danger small">${escapeHtml(emp.rejection_reason || '-')}</td>
                <td class="text-end pe-3">${actionBtns}</td>
            </tr>
        `;
    });

    $('#approvalsTableBody').html(html);
}

function approveEmployee(id, name, btnEl) {
    const $btn = $(btnEl);
    const $rejectBtn = $(`#btn-reject-${id}`);
    const originalText = $btn.html();

    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
    $rejectBtn.prop('disabled', true);

    $.post(`{{ url('/employees') }}/${id}/approve`, { _token: csrfToken }, function(res) {
        if (res.success) {
            showAlert('success', res.message);
            loadApprovals();
        } else {
            showAlert('danger', res.message || 'Approval failed.');
            $btn.prop('disabled', false).html(originalText);
            $rejectBtn.prop('disabled', false);
        }
    }).fail(function(xhr) {
        const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error approving employee.';
        showAlert('danger', msg);
        $btn.prop('disabled', false).html(originalText);
        $rejectBtn.prop('disabled', false);
    });
}

function openRejectModal(id, name) {
    $('#rejectEmployeeId').val(id);
    $('#rejectEmployeeName').text(name);
    $('#rejectReason').val('');
    $('#btnConfirmReject').prop('disabled', false).html('Confirm Reject');
    new bootstrap.Modal('#rejectModal').show();
}

function submitRejection() {
    const id = $('#rejectEmployeeId').val();
    const reason = $('#rejectReason').val().trim();
    const $submitBtn = $('#btnConfirmReject');
    const originalText = $submitBtn.html();

    if (!reason) {
        alert('Please provide a rejection reason.');
        return;
    }

    $submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Rejecting...');

    $.post(`{{ url('/employees') }}/${id}/reject`, { _token: csrfToken, reason: reason }, function(res) {
        if (res.success) {
            bootstrap.Modal.getInstance(document.getElementById('rejectModal')).hide();
            showAlert('success', res.message);
            loadApprovals();
        } else {
            showAlert('danger', res.message || 'Rejection failed.');
            $submitBtn.prop('disabled', false).html(originalText);
        }
    }).fail(function(xhr) {
        const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error rejecting employee.';
        showAlert('danger', msg);
        $submitBtn.prop('disabled', false).html(originalText);
    });
}

function showAlert(type, msg) {
    const icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
    const alertHtml = `<div class="alert alert-${type} alert-dismissible fade show border-0 shadow-sm mb-3" role="alert" style="border-radius: 10px; font-size: 13px;">
        <i class="bi ${icon} me-2"></i>${escapeHtml(msg)}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>`;
    $('#alertBox').html(alertHtml);
    setTimeout(() => { $('#alertBox .alert').alert('close'); }, 5000);
}

function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    return text.toString()
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}
</script>
@endpush
