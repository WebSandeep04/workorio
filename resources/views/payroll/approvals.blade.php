@extends('layouts.app')

@section('title', 'Payroll Approvals')
@section('page_title', 'Payroll Approvals')

@push('styles')
<style>
  @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap');

  body { font-family: 'Montserrat', sans-serif !important; background-color: #f4f5f7; }
  .container-fluid { padding: 0.5rem; }

  /* Summary Cards */
  .summary-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 0.5rem;
    margin-bottom: 0.5rem;
  }

  .summary-card {
    background: #ffffff;
    border: 1px solid #E6EAF2;
    border-radius: 14px;
    padding: 0.75rem 1rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
  }

  .summary-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(15, 23, 42, 0.06);
  }

  .summary-card.active-card {
    border: 2px solid #1D74F9;
    background: linear-gradient(135deg, rgba(29, 116, 249, 0.04) 0%, rgba(168, 17, 247, 0.05) 100%);
    box-shadow: 0 4px 14px rgba(29, 116, 249, 0.14);
  }

  .summary-card-icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .summary-card-icon i {
    font-size: 1.15rem;
    color: white;
  }

  .icon-blue { background: linear-gradient(135deg, #3b82f6, #60a5fa); }
  .icon-amber { background: linear-gradient(135deg, #f59e0b, #fbbf24); }
  .icon-green { background: linear-gradient(135deg, #10b981, #34d399); }

  .summary-card-content {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    flex-grow: 1;
    min-width: 0;
  }

  .summary-card-label {
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
    margin-bottom: 0.15rem;
    color: #4b5563;
  }

  .summary-card-value {
    font-size: 1.15rem;
    font-weight: 700;
    line-height: 1.2;
  }

  /* Filter Box */
  .filterBox {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 0.5rem;
    background: #434AFA;
    padding: 0.75rem;
    color: #fff;
    border-radius: 4px;
    margin-bottom: 0.5rem;
    box-shadow: 0 2px 10px rgba(67, 74, 250, 0.25);
  }

  .filterBox .form-label-modern {
    color: #fff;
    font-weight: 600;
    margin-bottom: 0.25rem;
    display: flex;
    align-items: center;
    gap: 0.25rem;
    font-size: 11px;
  }

  .filterBox .form-control-modern, .filterBox .form-select-modern {
    border: 2px solid rgba(255, 255, 255, 0.4);
    border-radius: 2px;
    padding: 0.35rem 0.5rem;
    background: rgba(255, 255, 255, 0.98);
    color: #000;
    transition: all 0.3s ease;
    font-size: 11px;
    width: 100%;
  }

  .filterBox .form-control-modern:focus, .filterBox .form-select-modern:focus {
    outline: none;
    background: #fff;
    border-color: #fff;
    box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.4);
  }

  /* Data Table Card */
  .modern-card { padding: 0; margin-bottom: 0.5rem; }
  .data-table-card {
    border-radius: 5px;
    border: 1px solid #f2f4f7;
    background: #fff;
    box-shadow: 0px 30px 60px rgba(15, 23, 42, 0.08);
    overflow: hidden;
  }
  .table-scroll { width: 100%; overflow-x: auto; padding: 0.5rem 0.75rem 1rem; }

  .custom-table {
    border-collapse: separate;
    border-spacing: 0;
    width: 100%;
    font-size: 0.85rem;
    background: transparent;
    table-layout: auto;
    min-width: 100%;
  }

  .custom-table thead th {
    background: #fff;
    color: #000;
    font-size: 0.65rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    font-weight: 700;
    padding: 0.6rem 0.75rem;
    text-align: left;
    border-bottom: 1px solid #f1f3f5;
    font-family: Montserrat;
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.15);
    white-space: nowrap;
  }

  .custom-table tbody td {
    font-size: 0.85rem;
    padding: 0.65rem 0.75rem;
    color: #000;
    border-bottom: 1px solid #f4f4f6;
    text-align: left;
    background: transparent;
    font-family: Montserrat;
    white-space: nowrap;
  }

  .custom-table tbody tr:hover { background: #f8f9ff; }

  /* Badges */
  .badge-status { font-weight: 600; font-size: 0.75rem; padding: 0.25rem 0.6rem; border-radius: 4px; }
  .badge-pending { background: #fef3c7; color: #d97706; }
  .badge-approved { background: #d1fae5; color: #059669; }

  /* Action Buttons */
  .btn-approve {
    background: linear-gradient(135deg, #10B981 0%, #059669 100%);
    color: #FFFFFF !important;
    border: none;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 12.5px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    box-shadow: 0 2px 8px rgba(16, 185, 129, 0.24);
    transition: opacity 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
    cursor: pointer;
    white-space: nowrap;
  }
  .btn-approve:hover {
    opacity: 0.92;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(5, 150, 105, 0.32);
    color: #FFFFFF !important;
  }

  .btn-view-details {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    color: #FFFFFF !important;
    border: none;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    box-shadow: 0 2px 8px rgba(29, 116, 249, 0.24);
    transition: opacity 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
    white-space: nowrap;
  }
  .btn-view-details:hover {
    opacity: 0.92;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(168, 17, 247, 0.32);
    color: #FFFFFF !important;
  }

  .container-fluid .filterBox {
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
  }

  .data-table-card .custom-table tbody td:last-child {
    max-width: none !important;
    overflow: visible !important;
    white-space: nowrap !important;
  }

  .approvals-footer-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-top: 10px;
    padding: 0 4px;
    flex-wrap: wrap;
  }

  @media (max-width: 992px) {
    .container-fluid .filterBox {
      grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    }
  }

  @media (max-width: 768px) {
    .summary-card {
      padding: 0.65rem 0.75rem;
    }
    .summary-card-value {
      font-size: 1rem;
    }
    .btn-view-details,
    .btn-approve {
      padding: 5px 10px;
      font-size: 12px;
    }
    .approvals-footer-bar {
      flex-direction: column;
      align-items: center;
      text-align: center;
    }
  }

  @media (max-width: 576px) {
    .container-fluid .filterBox {
      grid-template-columns: 1fr !important;
    }
  }

  /* Pagination */
  .pagination .page-link {
    color: #1D74F9;
    border: 1px solid #DCE3F2;
    border-radius: 8px;
    padding: 0.3rem 0.6rem;
    margin: 0 2px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
  }
  .pagination .page-item.active .page-link {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    border-color: transparent;
    color: white;
  }
</style>
@endpush

@section('content')
<div class="container-fluid px-2">

  <!-- Summary Cards -->
  <div class="summary-cards">
    <div class="summary-card active-card" data-status="all" onclick="filterByStatus('all', this)">
      <div class="summary-card-icon icon-blue">
        <i class="bi bi-stack"></i>
      </div>
      <div class="summary-card-content">
        <div class="summary-card-label">Total Batches</div>
        <div class="summary-card-value text-dark" id="countTotal">0</div>
      </div>
    </div>

    <div class="summary-card" data-status="pending" onclick="filterByStatus('pending', this)">
      <div class="summary-card-icon icon-amber">
        <i class="bi bi-hourglass-split"></i>
      </div>
      <div class="summary-card-content">
        <div class="summary-card-label">Pending Approval</div>
        <div class="summary-card-value text-warning" id="countPending">0</div>
      </div>
    </div>

    <div class="summary-card" data-status="approved" onclick="filterByStatus('approved', this)">
      <div class="summary-card-icon icon-green">
        <i class="bi bi-check-circle"></i>
      </div>
      <div class="summary-card-content">
        <div class="summary-card-label">Approved</div>
        <div class="summary-card-value text-success" id="countApproved">0</div>
      </div>
    </div>
  </div>

  <!-- Filter Box -->
  <div class="filterBox">
    <div class="d-flex flex-column">
      <label class="form-label-modern"><i class="bi bi-calendar-event"></i> Year</label>
      <select class="form-select-modern" id="filterYear">
        <option value="">All Years</option>
        @foreach($years as $yr)
          <option value="{{ $yr }}" {{ $yr == date('Y') ? 'selected' : '' }}>{{ $yr }}</option>
        @endforeach
      </select>
    </div>

    <div class="d-flex flex-column">
      <label class="form-label-modern"><i class="bi bi-calendar-month"></i> Month</label>
      <select class="form-select-modern" id="filterMonth">
        <option value="">All Months</option>
        @for($m = 1; $m <= 12; $m++)
          <option value="{{ $m }}">{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
        @endfor
      </select>
    </div>

    <div class="d-flex flex-column">
      <label class="form-label-modern"><i class="bi bi-filter-circle"></i> Status</label>
      <select class="form-select-modern" id="filterStatus">
        <option value="all">All Status</option>
        <option value="pending">Pending Approval</option>
        <option value="approved">Approved</option>
      </select>
    </div>
  </div>

  <!-- Table Card -->
  <div class="modern-card data-table-card">
    <div class="modern-card-body p-0">
      <div class="table-scroll">
        <table class="table custom-table" id="approvalsTable">
          <thead>
            <tr>
              <th>Period</th>
              <th>Employees Processed</th>
              <th>Gross Salary</th>
              <th>Total Deductions</th>
              <th>Net Salary</th>
              <th>Status</th>
              <th>Approved By / On</th>
              <th class="text-center">Actions</th>
            </tr>
          </thead>
          <tbody id="approvalsTableBody">
            <tr><td colspan="8" class="text-center py-4 text-muted">Loading payroll approvals...</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="approvals-footer-bar">
    <div class="text-muted small" id="rangeInfo">Showing 0-0 from 0 data</div>
    <ul class="pagination mb-0" id="paginationLinks"></ul>
  </div>
</div>
@endsection

@push('scripts')
<script>
const monthNames = ["", "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
let currentPage = 1;

function showAlert(type, message) {
  const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
  const alertHtml = `
    <div class="alert ${alertClass} alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
      ${message}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  `;
  $('body').append(alertHtml);
  setTimeout(() => { $('.alert').alert('close'); }, 4000);
}

function formatCurrency(amount) {
  return '₹' + parseFloat(amount || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function fetchApprovals(page = 1) {
  currentPage = page;
  const year = $('#filterYear').val();
  const month = $('#filterMonth').val();
  const status = $('#filterStatus').val();

  $('#approvalsTableBody').html(`
    <tr><td colspan="8" class="text-center py-4 text-muted"><i class="bi bi-arrow-repeat spin me-2"></i>Loading payroll approvals...</td></tr>
  `);

  $.ajax({
    url: "{{ route('payroll.approvals.fetch') }}",
    type: "GET",
    data: { page, year, month, status },
    success: function(res) {
      if (!res.success) return;

      // Update counters
      if (res.counts) {
        $('#countTotal').text(res.counts.total || 0);
        $('#countPending').text(res.counts.pending || 0);
        $('#countApproved').text(res.counts.approved || 0);
      }

      if (!res.data || res.data.length === 0) {
        $('#approvalsTableBody').html(`
          <tr><td colspan="8" class="text-center py-4 text-muted"><i class="bi bi-inbox me-2"></i>No payroll batches found for selected criteria.</td></tr>
        `);
        $('#paginationLinks').empty();
        $('#rangeInfo').text('Showing 0-0 from 0 data');
        return;
      }

      let rows = '';
      res.data.forEach(p => {
        const rawStatus = (p.status || 'Draft').toLowerCase();
        let statusBadge = '<span class="badge-status badge-pending">Draft / Pending</span>';
        if (rawStatus === 'approved' || rawStatus === 'finalized') {
          statusBadge = '<span class="badge-status badge-approved">Approved</span>';
        }

        let approvedInfo = '-';
        if (p.approved_at) {
          const approverName = p.approver ? p.approver.name : 'Admin';
          const approvedDate = new Date(p.approved_at).toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
          approvedInfo = `<div class="fw-bold">${approverName}</div><div class="text-muted" style="font-size:11px;">${approvedDate}</div>`;
        }

        let actions = `
          <a href="{{ url('payroll/process') }}/${p.id}" class="btn-view-details me-1" title="View Full Report">
            <i class="bi bi-eye"></i> View
          </a>
        `;

        if (rawStatus !== 'approved' && rawStatus !== 'finalized') {
          actions += `
            <button class="btn-approve me-1" onclick="approvePayroll(${p.id}, '${monthNames[p.month]} ${p.year}', this)">
              <i class="bi bi-check-lg"></i> Approve
            </button>
          `;
        }

        rows += `
          <tr>
            <td><strong>${monthNames[p.month] || 'Month ' + p.month} ${p.year}</strong></td>
            <td>${p.details_count || 0} Employees</td>
            <td class="fw-semibold">${formatCurrency(p.total_gross)}</td>
            <td class="text-danger fw-semibold">${formatCurrency(p.total_deductions)}</td>
            <td class="text-success fw-bold">${formatCurrency(p.total_net)}</td>
            <td>${statusBadge}</td>
            <td>${approvedInfo}</td>
            <td class="text-center">${actions}</td>
          </tr>
        `;
      });

      $('#approvalsTableBody').html(rows);
      $('#rangeInfo').text(`Showing ${res.from || 0}-${res.to || 0} from ${res.total || 0} data`);
      renderPagination(res.current_page, res.last_page);
    },
    error: function() {
      $('#approvalsTableBody').html(`
        <tr><td colspan="8" class="text-center text-danger py-4">Failed to load payroll approvals.</td></tr>
      `);
    }
  });
}

function filterByStatus(status, element) {
  $('.summary-card').removeClass('active-card');
  $(element).addClass('active-card');
  $('#filterStatus').val(status);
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
  $btn.prop('disabled', true).html('<i class="bi bi-arrow-repeat spin"></i>');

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
  $('#filterYear, #filterMonth, #filterStatus').on('change', function() {
    fetchApprovals(1);
  });

  fetchApprovals(1);
});
</script>
@endpush
