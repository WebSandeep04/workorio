@extends('layouts.app')

@section('title', 'Financial Request Approval')
@section('page_title', 'Financial Request Approval')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  .loans-workspace,
  .lms-top-bar,
  .modal {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
  }

  .loans-workspace {
    padding: 0 1.25rem 2rem;
    color: #0F172A;
  }

  /* ── KPI Summary Cards ── */
  .sm-kpi-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(215px, 1fr));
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
  .soft-pill.is-loan     { background: #EFF6FF; color: #1D74F9; border: 1px solid #DBEAFE; }
  .soft-pill.is-advance  { background: #FAF5FF; color: #7C3AED; border: 1px solid #E9D5FF; }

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
  .proj-modal .modal-body {
    background: #F8FAFD;
    padding: 20px;
  }
  .proj-modal .modal-footer {
    background: #FFFFFF;
    border-top: 1px solid #E2E8F0;
    padding: 12px 20px;
  }
</style>
@endpush

@section('content')
<div class="container-fluid loans-workspace">
  <div id="alertBox"></div>

  <!-- Workspace Breadcrumb & Header Bar -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / Workforce</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <a href="{{ route('loans.manage') }}" style="color: #64748B; text-decoration: none; font-weight: 600; font-size: 12px;">Loans & Advances</a>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #0F172A; font-size: 12px; font-weight: 700;">Approvals</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Financial Request</span>
        <span>Approvals</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Review and authorize employee loan and salary advance applications.</p>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <div class="lms-ws-tabs">
        <a href="{{ route('loans.index') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-wallet2"></i>
          <span>My Requests</span>
        </a>
        <a href="{{ route('loans.manage') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-cash-coin"></i>
          <span>Manage Requests</span>
        </a>
        <a href="{{ route('loans.admin') }}" class="lms-ws-tab active" style="text-decoration: none;">
          <i class="bi bi-bank"></i>
          <span>Approvals</span>
        </a>
      </div>
    </div>
  </div>

  <!-- Live Interactive KPI Summary Row -->
  <div class="sm-kpi-row">
    <div class="sm-kpi-card" id="kpiCardPending" onclick="applyQuickFilter('status', 'pending', this)">
      <div class="sm-kpi-icon" style="background: #FFFBEB; color: #D97706;">
        <i class="bi bi-hourglass-split"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Pending Approvals</div>
        <div style="font-size: 22px; font-weight: 800; color: #D97706; line-height: 1.2;" id="kpiPendingCount">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;" id="kpiPendingAmount">₹0.00 awaiting action</div>
      </div>
    </div>

    <div class="sm-kpi-card" id="kpiCardLoan" onclick="applyQuickFilter('type', 'loan', this)">
      <div class="sm-kpi-icon" style="background: #EFF6FF; color: #1D74F9;">
        <i class="bi bi-bank"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Loan Requests</div>
        <div style="font-size: 22px; font-weight: 800; color: #0F172A; line-height: 1.2;" id="kpiTotalLoan">₹0</div>
        <div style="font-size: 11.5px; color: #059669; margin-top: 2px;" id="kpiApprovedLoan">₹0 approved</div>
      </div>
    </div>

    <div class="sm-kpi-card" id="kpiCardAdvance" onclick="applyQuickFilter('type', 'advance', this)">
      <div class="sm-kpi-icon" style="background: #FAF5FF; color: #7C3AED;">
        <i class="bi bi-cash-stack"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Salary Advances</div>
        <div style="font-size: 22px; font-weight: 800; color: #7C3AED; line-height: 1.2;" id="kpiTotalAdv">₹0</div>
        <div style="font-size: 11.5px; color: #059669; margin-top: 2px;" id="kpiApprovedAdv">₹0 approved</div>
      </div>
    </div>

    <div class="sm-kpi-card" id="kpiCardApproved" onclick="applyQuickFilter('status', 'approved', this)">
      <div class="sm-kpi-icon" style="background: #ECFDF5; color: #059669;">
        <i class="bi bi-check-circle-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Approved Disbursals</div>
        <div style="font-size: 22px; font-weight: 800; color: #059669; line-height: 1.2;" id="kpiTotalApproved">₹0</div>
        <div style="font-size: 11.5px; color: #DC2626; margin-top: 2px;" id="kpiRejectedInfo">₹0 rejected</div>
      </div>
    </div>
  </div>

  <!-- Search & Control Toolbar -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="loanSearch" placeholder="Search by employee name, code, or reason..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none;">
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
      <button type="button" id="btnRefreshLoans" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" style="height: 38px; border-radius: 9px; font-weight: 600; font-size: 12px; padding: 0 12px;">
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
        <label for="filterType" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-tags me-1 text-primary"></i> Request Type</label>
        <select class="form-select form-select-sm no-nx-select" id="filterType" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Types</option>
          <option value="loan">Loan</option>
          <option value="advance">Advance</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Financial Requests Table -->
  <div class="lms-table-wrap">
    <div class="table-responsive" style="max-height: calc(100vh - 320px); overflow-y: auto;">
      <table class="table lms-table align-middle m-0" id="approvalsTable">
        <thead>
          <tr>
            <th class="ps-3" style="width: 110px;">Type</th>
            <th style="min-width: 190px;">Employee</th>
            <th style="width: 130px;">Amount (₹)</th>
            <th style="min-width: 210px;">Terms & Reason</th>
            <th style="width: 150px;">Remaining Balance</th>
            <th style="width: 115px;">Status</th>
            <th class="text-end pe-3" style="width: 110px;">Actions</th>
          </tr>
        </thead>
        <tbody id="approvalsTableBody">
          <tr>
            <td colspan="7" class="text-center py-5 text-muted">
              <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading financial requests...
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Full Reason Modal -->
<div class="modal fade proj-modal" id="reasonPreviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold mb-0"><i class="bi bi-card-text me-2"></i>Request Reason</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p id="reasonPreviewBody" class="mb-0 text-dark" style="font-size: 13.5px; line-height: 1.6; white-space: pre-wrap; word-break: break-word;"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Close</button>
      </div>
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

function formatMoney(val) {
    return parseFloat(val || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function showReasonPreview(el) {
    $('#reasonPreviewBody').text($(el).attr('data-reason') || '');
    new bootstrap.Modal(document.getElementById('reasonPreviewModal')).show();
}

function updateFilterBadge() {
    let count = 0;
    if ($('#filterStatus').val()) count++;
    if ($('#filterType').val()) count++;
    if (count > 0) {
        $('#filterCountBadge').text(count).show();
    } else {
        $('#filterCountBadge').hide();
    }
}

function applyQuickFilter(kind, value, el) {
    $('.sm-kpi-card').removeClass('is-active');
    if (el) $(el).addClass('is-active');
    if (kind === 'status') {
        $('#filterStatus').val(value);
        $('#filterType').val('');
    } else if (kind === 'type') {
        $('#filterType').val(value);
        $('#filterStatus').val('');
    }
    updateFilterBadge();
    if (typeof window.renderLoansTable === 'function') window.renderLoansTable();
}

$(document).ready(function() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    let allRequests = [];

    $('#toggleFilterBtn').on('click', function() {
        $('#filterDrawer').slideToggle(200);
    });

    function fetchLoans() {
        $('#approvalsTableBody').html('<tr><td colspan="7" class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading financial requests...</td></tr>');

        $.ajax({
            url: "{{ route('loans.admin.fetch') }}",
            type: 'POST',
            success: function(res) {
                allRequests = res.data || [];
                renderTable();
            },
            error: function() {
                $('#approvalsTableBody').html('<tr><td colspan="7" class="text-center py-5 text-danger">Failed to load data.</td></tr>');
            }
        });
    }

    function renderTable() {
        const searchTerm = ($('#loanSearch').val() || '').toLowerCase();
        const statusFilter = $('#filterStatus').val();
        const typeFilter = $('#filterType').val();

        const filtered = allRequests.filter(req => {
            let matchSearch = true;
            let matchStatus = true;
            let matchType = true;

            if (searchTerm) {
                const empName = (req.employee && req.employee.name) ? req.employee.name.toLowerCase() : '';
                const empCode = (req.employee && req.employee.employee_code) ? req.employee.employee_code.toLowerCase() : '';
                const reason = (req.reason || '').toLowerCase();
                matchSearch = empName.includes(searchTerm) || empCode.includes(searchTerm) || reason.includes(searchTerm);
            }

            if (statusFilter) {
                matchStatus = req.status === statusFilter;
            }

            if (typeFilter) {
                matchType = req.request_type === typeFilter;
            }

            return matchSearch && matchStatus && matchType;
        });

        let pendingCount = 0;
        let pendingTotal = 0;
        let totalLoan = 0;
        let approvedLoan = 0;
        let rejectedLoan = 0;
        let totalAdv = 0;
        let approvedAdv = 0;
        let rejectedAdv = 0;

        allRequests.forEach(req => {
            const amt = parseFloat(req.amount) || 0;
            if (req.status === 'pending') {
                pendingCount++;
                pendingTotal += amt;
            }
            if (req.request_type === 'loan') {
                totalLoan += amt;
                if (req.status === 'approved') approvedLoan += amt;
                if (req.status === 'rejected') rejectedLoan += amt;
            } else {
                totalAdv += amt;
                if (req.status === 'approved') approvedAdv += amt;
                if (req.status === 'rejected') rejectedAdv += amt;
            }
        });

        $('#kpiPendingCount').text(pendingCount);
        $('#kpiPendingAmount').text(`₹${formatMoney(pendingTotal)} awaiting action`);
        $('#kpiTotalLoan').text(`₹${formatMoney(totalLoan)}`);
        $('#kpiApprovedLoan').text(`₹${formatMoney(approvedLoan)} approved`);
        $('#kpiTotalAdv').text(`₹${formatMoney(totalAdv)}`);
        $('#kpiApprovedAdv').text(`₹${formatMoney(approvedAdv)} approved`);
        $('#kpiTotalApproved').text(`₹${formatMoney(approvedLoan + approvedAdv)}`);
        $('#kpiRejectedInfo').text(`₹${formatMoney(rejectedLoan + rejectedAdv)} rejected`);

        let html = '';
        if (filtered.length === 0) {
            html = '<tr><td colspan="7" class="text-center py-5 text-muted">No financial requests found.</td></tr>';
        } else {
            filtered.forEach(req => {
                const empName = (req.employee && req.employee.name) ? req.employee.name : 'N/A';
                const empCode = (req.employee && req.employee.employee_code) ? req.employee.employee_code : '';

                let statusPill = '<span class="soft-pill is-pending">Pending</span>';
                if (req.status === 'approved') statusPill = '<span class="soft-pill is-approved">Approved</span>';
                if (req.status === 'rejected') statusPill = '<span class="soft-pill is-rejected">Rejected</span>';

                const rem = req.remaining_balance !== undefined ? formatMoney(req.remaining_balance) : '0.00';

                const typeBadge = req.request_type === 'loan'
                    ? '<span class="soft-pill is-loan"><i class="bi bi-bank"></i> Loan</span>'
                    : '<span class="soft-pill is-advance"><i class="bi bi-cash-coin"></i> Advance</span>';

                let details = '';
                if (req.request_type === 'loan') {
                    details = `<span class="fw-semibold text-dark">${req.total_installments || 0} EMIs</span>`;
                } else {
                    let formattedMonth = req.deduction_start_month;
                    if (formattedMonth && formattedMonth.includes('-')) {
                        const parts = formattedMonth.split('-');
                        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                        if (parts.length >= 2) formattedMonth = (months[parseInt(parts[1], 10) - 1] || parts[1]) + ' ' + parts[0];
                    }
                    details = `<span class="fw-semibold text-dark">Start: ${escapeHtml(formattedMonth || 'N/A')}</span>`;
                }

                let reasonHtml = '';
                if (req.reason) {
                    const shortR = req.reason.length > 32 ? req.reason.substring(0, 32) + '...' : req.reason;
                    reasonHtml = req.reason.length > 32
                        ? `<div class="mt-1" style="font-size: 11.5px;"><span class="remark-trigger" data-reason="${escapeHtml(req.reason)}" onclick="showReasonPreview(this)">${escapeHtml(shortR)}</span></div>`
                        : `<div class="text-muted mt-1" style="font-size: 11.5px;">${escapeHtml(req.reason)}</div>`;
                }

                let actionHtml = '<span class="text-muted small">-</span>';
                if (req.status === 'pending') {
                    actionHtml = `
                        <div class="d-inline-flex gap-1">
                            <button type="button" class="proj-act-btn is-approve update-status" data-id="${req.id}" data-type="${req.request_type}" data-status="approved" title="Approve">
                                <i class="bi bi-check-lg"></i>
                            </button>
                            <button type="button" class="proj-act-btn is-delete update-status" data-id="${req.id}" data-type="${req.request_type}" data-status="rejected" title="Reject">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    `;
                }

                html += `
                    <tr>
                        <td class="ps-3">${typeBadge}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="emp-avatar">${getInitials(empName)}</span>
                                <div>
                                    <div class="fw-bold text-dark" style="font-size: 13px;">${escapeHtml(empName)}</div>
                                    ${empCode ? `<div class="text-muted" style="font-size: 11px;">${escapeHtml(empCode)}</div>` : ''}
                                </div>
                            </div>
                        </td>
                        <td><span class="fw-bold text-dark">₹${formatMoney(req.amount)}</span></td>
                        <td>${details}${reasonHtml}</td>
                        <td><span class="fw-semibold text-secondary">₹${rem}</span></td>
                        <td>${statusPill}</td>
                        <td class="text-end pe-3">${actionHtml}</td>
                    </tr>
                `;
            });
        }

        $('#approvalsTableBody').html(html);
    }

    window.renderLoansTable = renderTable;

    fetchLoans();

    $('#loanSearch').on('keyup', renderTable);
    $('#filterStatus, #filterType').on('change', function() {
        $('.sm-kpi-card').removeClass('is-active');
        updateFilterBadge();
        renderTable();
    });

    $('#resetFiltersBtn').on('click', function() {
        $('#loanSearch').val('');
        $('#filterStatus').val('');
        $('#filterType').val('');
        $('.sm-kpi-card').removeClass('is-active');
        updateFilterBadge();
        renderTable();
    });

    $('#btnRefreshLoans').on('click', function() {
        fetchLoans();
    });

    $(document).on('click', '.update-status', function(e) {
        e.preventDefault();

        const status = $(this).data('status');
        const id = $(this).data('id');
        const type = $(this).data('type');
        const actionWord = status === 'approved' ? 'approve' : 'reject';

        if (!confirm(`Are you sure you want to ${actionWord} this ${type}?`)) return;

        const btn = $(this).closest('td').find('button');
        const clickedBtn = $(this);
        const ogText = clickedBtn.html();
        clickedBtn.html('<span class="spinner-border spinner-border-sm"></span>');
        btn.prop('disabled', true);

        const url = type === 'loan' ? `/admin/loans/${id}/status` : `/admin/salary-advances/${id}/status`;

        $.ajax({
            url: url,
            type: 'POST',
            data: { status: status },
            success: function(res) {
                if (res.success) {
                    showAlert('success', res.message);
                    fetchLoans();
                } else {
                    showAlert('danger', res.message || 'Error occurred');
                    clickedBtn.html(ogText);
                    btn.prop('disabled', false);
                }
            },
            error: function(xhr) {
                let msg = `Failed to ${actionWord} ${type}.`;
                if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                showAlert('danger', msg);
                clickedBtn.html(ogText);
                btn.prop('disabled', false);
            }
        });
    });

    function showAlert(type, msg) {
        const icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
        const alertHtml = `<div class="alert alert-${type} alert-dismissible fade show border-0 shadow-sm mb-3" role="alert" style="border-radius: 10px; font-size: 13px;">
            <i class="bi ${icon} me-2"></i>${escapeHtml(msg)}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>`;
        $('#alertBox').html(alertHtml);
        setTimeout(() => { $('#alertBox .alert').alert('close'); }, 5000);
    }
});
</script>
@endpush
