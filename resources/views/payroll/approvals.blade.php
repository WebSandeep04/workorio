@extends('layouts.app')

@section('title', 'Payroll Approvals')
@section('page_title', 'Payroll Approvals')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  .payroll-workspace,
  .lms-top-bar,
  .modal {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
  }

  .payroll-workspace {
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
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
  }
  .sm-kpi-card.is-clickable { cursor: pointer; }
  .sm-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.05);
  }
  .sm-kpi-card.active-card {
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

  .btn-saas-view {
    height: 28px;
    padding: 0 10px;
    border-radius: 7px;
    font-size: 11.5px;
    font-weight: 700;
    color: #1D74F9;
    background: #EFF6FF;
    border: 1px solid #DBEAFE;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: all 0.15s ease;
  }
  .btn-saas-view:hover { background: #1D74F9; color: #FFFFFF; }

  .btn-saas-approve {
    height: 28px;
    padding: 0 10px;
    border-radius: 7px;
    font-size: 11.5px;
    font-weight: 700;
    color: #FFFFFF;
    background: linear-gradient(135deg, #059669 0%, #10B981 100%);
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: opacity 0.15s ease;
  }
  .btn-saas-approve:hover { opacity: 0.9; color: #FFFFFF; }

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
</style>
@endpush

@section('content')
<div class="container-fluid payroll-workspace">
  <div id="alertBox"></div>

  <!-- Workspace Breadcrumb & Header Bar -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / Workforce</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <a href="{{ route('payroll.process.index') }}" style="color: #64748B; text-decoration: none; font-weight: 600; font-size: 12px;">Payroll</a>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #0F172A; font-size: 12px; font-weight: 700;">Approvals</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Payroll</span>
        <span>Approvals</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Verify processed salary batches, review net disbursements, and authorize payroll runs.</p>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <div class="lms-ws-tabs">
        <a href="{{ route('payroll.attendance.review') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-calendar-check"></i>
          <span>Attendance Review</span>
        </a>
        <a href="{{ route('payroll.process.index') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-calculator"></i>
          <span>Process Payroll</span>
        </a>
        <a href="{{ route('payroll.approvals') }}" class="lms-ws-tab active" style="text-decoration: none;">
          <i class="bi bi-cash-stack"></i>
          <span>Approvals</span>
        </a>
      </div>
    </div>
  </div>

  <!-- Live KPI Summary Row -->
  <div class="sm-kpi-row">
    <div class="sm-kpi-card is-clickable active-card" data-status="all" onclick="filterByStatus('all', this)">
      <div class="sm-kpi-icon" style="background: #EFF6FF; color: #1D74F9;">
        <i class="bi bi-stack"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Batches</div>
        <div style="font-size: 22px; font-weight: 800; color: #0F172A; line-height: 1.2;" id="countTotal">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Matching period runs</div>
      </div>
    </div>

    <div class="sm-kpi-card is-clickable" data-status="pending" onclick="filterByStatus('pending', this)">
      <div class="sm-kpi-icon" style="background: #FFFBEB; color: #D97706;">
        <i class="bi bi-hourglass-split"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Pending Approval</div>
        <div style="font-size: 22px; font-weight: 800; color: #D97706; line-height: 1.2;" id="countPending">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Awaiting authorization</div>
      </div>
    </div>

    <div class="sm-kpi-card is-clickable" data-status="approved" onclick="filterByStatus('approved', this)">
      <div class="sm-kpi-icon" style="background: #ECFDF5; color: #059669;">
        <i class="bi bi-check-circle-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Approved Batches</div>
        <div style="font-size: 22px; font-weight: 800; color: #059669; line-height: 1.2;" id="countApproved">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Finalized salary runs</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #FAF5FF; color: #7C3AED;">
        <i class="bi bi-currency-rupee"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Pending Net Payout</div>
        <div style="font-size: 22px; font-weight: 800; color: #7C3AED; line-height: 1.2;" id="countPendingAmount">₹0.00</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Total unapproved salary</div>
      </div>
    </div>
  </div>

  <!-- Search & Control Toolbar -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="payrollSearch" placeholder="Search by period, year, or approver..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none;">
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
      <button type="button" id="btnRefreshPayroll" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" style="height: 38px; border-radius: 9px; font-weight: 600; font-size: 12px; padding: 0 12px;">
        <i class="bi bi-arrow-clockwise"></i> Refresh
      </button>
    </div>
  </div>

  <!-- Collapsible Filter Drawer -->
  <div id="filterDrawer" class="lms-filter-drawer" style="display: none; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 14px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);">
    <div class="row g-3">
      <div class="col-md-4">
        <label for="filterYear" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-calendar-event me-1 text-primary"></i> Year</label>
        <select class="form-select form-select-sm no-nx-select" id="filterYear" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Years</option>
          @foreach($years as $yr)
            <option value="{{ $yr }}" {{ $yr == date('Y') ? 'selected' : '' }}>{{ $yr }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-4">
        <label for="filterMonth" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-calendar-month me-1 text-primary"></i> Month</label>
        <select class="form-select form-select-sm no-nx-select" id="filterMonth" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Months</option>
          @for($m = 1; $m <= 12; $m++)
            <option value="{{ $m }}">{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
          @endfor
        </select>
      </div>
      <div class="col-md-4">
        <label for="filterStatus" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-filter-circle me-1 text-primary"></i> Status</label>
        <select class="form-select form-select-sm no-nx-select" id="filterStatus" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="all">All Status</option>
          <option value="pending">Pending Approval</option>
          <option value="approved">Approved</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Payroll Approvals Table -->
  <div class="lms-table-wrap">
    <div class="table-responsive" style="max-height: calc(100vh - 320px); overflow-y: auto;">
      <table class="table lms-table align-middle m-0" id="approvalsTable">
        <thead>
          <tr>
            <th class="ps-3" style="min-width: 170px;">Payroll Period</th>
            <th style="width: 135px;">Employees</th>
            <th style="width: 135px;">Gross Salary</th>
            <th style="width: 135px;">Deductions</th>
            <th style="width: 135px;">Net Payable</th>
            <th style="width: 135px;">Status</th>
            <th style="min-width: 150px;">Approved By / On</th>
            <th class="text-end pe-3" style="min-width: 170px;">Actions</th>
          </tr>
        </thead>
        <tbody id="approvalsTableBody">
          <tr>
            <td colspan="8" class="text-center py-5 text-muted">
              <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading payroll approvals...
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 px-1">
    <div class="text-muted small" id="rangeInfo">Showing 0-0 from 0 entries</div>
    <ul class="pagination mb-0" id="paginationLinks"></ul>
  </div>
</div>
@endsection

@push('scripts')
<script>
const monthNames = ['', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
let currentPage = 1;

function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    return String(text)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function showAlert(type, message) {
  const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
  const icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
  $('#alertBox').html(`
    <div class="alert ${alertClass} alert-dismissible fade show border-0 shadow-sm mb-3" role="alert" style="border-radius: 10px; font-size: 13px;">
      <i class="bi ${icon} me-2"></i>${escapeHtml(message)}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  `);
  setTimeout(() => { $('#alertBox .alert').alert('close'); }, 4500);
}

function formatCurrency(amount) {
  return '₹' + parseFloat(amount || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function updateFilterBadge() {
  let count = 0;
  if ($('#filterYear').val()) count++;
  if ($('#filterMonth').val()) count++;
  if ($('#filterStatus').val() && $('#filterStatus').val() !== 'all') count++;
  if (count > 0) {
    $('#filterCountBadge').text(count).show();
  } else {
    $('#filterCountBadge').hide();
  }
}

function fetchApprovals(page = 1) {
  currentPage = page;
  const year = $('#filterYear').val();
  const month = $('#filterMonth').val();
  const status = $('#filterStatus').val();
  const search = $('#payrollSearch').val();

  $('#approvalsTableBody').html(`
    <tr><td colspan="8" class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading payroll approvals...</td></tr>
  `);

  $.ajax({
    url: "{{ route('payroll.approvals.fetch') }}",
    type: 'GET',
    data: { page, year, month, status, search },
    success: function(res) {
      if (!res.success) return;

      if (res.counts) {
        $('#countTotal').text(res.counts.total || 0);
        $('#countPending').text(res.counts.pending || 0);
        $('#countApproved').text(res.counts.approved || 0);
        $('#countPendingAmount').text(formatCurrency(res.counts.pending_amount || 0));
      }

      if (!res.data || res.data.length === 0) {
        $('#approvalsTableBody').html(`
          <tr><td colspan="8" class="text-center py-5 text-muted"><i class="bi bi-inbox me-2"></i>No payroll batches found for selected criteria.</td></tr>
        `);
        $('#paginationLinks').empty();
        $('#rangeInfo').text('Showing 0-0 from 0 entries');
        return;
      }

      let rows = '';
      res.data.forEach(p => {
        const rawStatus = (p.status || 'Draft').toLowerCase();
        let statusBadge = '<span class="soft-pill is-pending">Draft / Pending</span>';
        if (rawStatus === 'approved' || rawStatus === 'finalized') {
          statusBadge = '<span class="soft-pill is-approved">Approved</span>';
        }

        let approvedInfo = '<span class="text-muted small">-</span>';
        if (p.approved_at) {
          const approverName = p.approver ? p.approver.name : 'Admin';
          const approvedDate = new Date(p.approved_at).toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
          approvedInfo = `<div class="fw-bold text-dark" style="font-size: 12.5px;">${escapeHtml(approverName)}</div><div class="text-muted" style="font-size: 11px;">${escapeHtml(approvedDate)}</div>`;
        }

        let actions = `
          <a href="{{ url('payroll/process') }}/${p.id}" class="btn-saas-view" title="View Full Report">
            <i class="bi bi-eye"></i> View
          </a>
        `;

        if (rawStatus !== 'approved' && rawStatus !== 'finalized') {
          actions += `
            <button type="button" class="btn-saas-approve" onclick="approvePayroll(${p.id}, '${escapeHtml(monthNames[p.month] || '')} ${p.year}', this)">
              <i class="bi bi-check-lg"></i> Approve
            </button>
          `;
        }

        const periodLabel = `${monthNames[p.month] || 'Month ' + p.month} ${p.year}`;
        rows += `
          <tr>
            <td class="ps-3">
              <div class="d-flex align-items-center gap-2">
                <span class="d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px; border-radius: 8px; background: #EFF6FF; color: #1D74F9; border: 1px solid #DBEAFE; font-size: 13px;">
                  <i class="bi bi-calendar3"></i>
                </span>
                <span class="fw-bold text-dark" style="font-size: 13px;">${escapeHtml(periodLabel)}</span>
              </div>
            </td>
            <td><span class="badge bg-light text-dark border" style="font-weight: 700; font-size: 11.5px;">${p.details_count || 0} Staff</span></td>
            <td class="fw-semibold text-dark">${formatCurrency(p.total_gross)}</td>
            <td class="text-danger fw-semibold">${formatCurrency(p.total_deductions)}</td>
            <td class="text-success fw-bold">${formatCurrency(p.total_net)}</td>
            <td>${statusBadge}</td>
            <td>${approvedInfo}</td>
            <td class="text-end pe-3"><div class="d-inline-flex gap-1">${actions}</div></td>
          </tr>
        `;
      });

      $('#approvalsTableBody').html(rows);
      $('#rangeInfo').text(`Showing ${res.from || 0}-${res.to || 0} from ${res.total || 0} entries`);
      renderPagination(res.current_page, res.last_page);
    },
    error: function() {
      $('#approvalsTableBody').html(`
        <tr><td colspan="8" class="text-center text-danger py-5">Failed to load payroll approvals.</td></tr>
      `);
    }
  });
}

function filterByStatus(status, element) {
  $('.sm-kpi-card.is-clickable').removeClass('active-card');
  if (element) $(element).addClass('active-card');
  $('#filterStatus').val(status);
  updateFilterBadge();
  fetchApprovals(1);
}

function renderPagination(current, last) {
  let html = '';
  if (last <= 1) {
    $('#paginationLinks').html('');
    return;
  }

  html += `<li class="page-item ${current === 1 ? 'disabled' : ''}">
    <a class="page-link" href="#" onclick="fetchApprovals(${current - 1}); return false;">Previous</a>
  </li>`;

  for (let i = 1; i <= last; i++) {
    html += `<li class="page-item ${i === current ? 'active' : ''}">
      <a class="page-link" href="#" onclick="fetchApprovals(${i}); return false;">${i}</a>
    </li>`;
  }

  html += `<li class="page-item ${current === last ? 'disabled' : ''}">
    <a class="page-link" href="#" onclick="fetchApprovals(${current + 1}); return false;">Next</a>
  </li>`;

  $('#paginationLinks').html(html);
}

function approvePayroll(id, period, btnEl) {
  if (!confirm(`Are you sure you want to approve payroll for ${period}?`)) {
    return;
  }

  const $btn = $(btnEl);
  $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

  $.ajax({
    url: `{{ url('payroll/approvals') }}/${id}/approve`,
    type: 'POST',
    data: { _token: '{{ csrf_token() }}' },
    success: function(res) {
      if (res.success) {
        showAlert('success', res.message);
        fetchApprovals(currentPage);
      } else {
        showAlert('error', res.message);
        $btn.prop('disabled', false).html('<i class="bi bi-check-lg"></i> Approve');
      }
    },
    error: function(xhr) {
      const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Error approving payroll.';
      showAlert('error', msg);
      $btn.prop('disabled', false).html('<i class="bi bi-check-lg"></i> Approve');
    }
  });
}

$(document).ready(function() {
  $('#toggleFilterBtn').on('click', function() {
    $('#filterDrawer').slideToggle(200);
  });

  $('#filterYear, #filterMonth, #filterStatus').on('change', function() {
    const statusVal = $('#filterStatus').val() || 'all';
    $('.sm-kpi-card.is-clickable').removeClass('active-card');
    $(`.sm-kpi-card.is-clickable[data-status="${statusVal}"]`).addClass('active-card');
    updateFilterBadge();
    fetchApprovals(1);
  });

  let payrollSearchTimer;
  $('#payrollSearch').on('keyup', function() {
    clearTimeout(payrollSearchTimer);
    payrollSearchTimer = setTimeout(() => fetchApprovals(1), 400);
  });

  $('#resetFiltersBtn').on('click', function() {
    $('#payrollSearch').val('');
    $('#filterYear').val('');
    $('#filterMonth').val('');
    $('#filterStatus').val('all');
    $('.sm-kpi-card.is-clickable').removeClass('active-card');
    $('.sm-kpi-card.is-clickable[data-status="all"]').addClass('active-card');
    updateFilterBadge();
    fetchApprovals(1);
  });

  $('#btnRefreshPayroll').on('click', function() {
    fetchApprovals(1);
  });

  updateFilterBadge();
  fetchApprovals(1);
});
</script>
@endpush
