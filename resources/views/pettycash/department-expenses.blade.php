@extends('layouts.app')

@section('title', $title)
@section('page_title', $title)

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ time() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  .petty-workspace,
  .lms-top-bar {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
  }

  .petty-workspace {
    padding: 0 1.25rem 2rem;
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
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    text-decoration: none;
    position: relative;
  }
  .sm-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
    border-color: #CBD5E1;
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
  .kpi-link-arrow {
    position: absolute;
    right: 12px;
    top: 12px;
    font-size: 12px;
    color: #94A3B8;
  }
</style>
@endpush

@section('content')
<div class="container-fluid petty-workspace">

  <!-- Workspace Breadcrumb & Header Bar -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / Workforce</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <a href="{{ route('petty-cash.index') }}" style="color: #64748B; text-decoration: none; font-weight: 600; font-size: 12px;">Petty Cash</a>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #0F172A; font-size: 12px; font-weight: 700;">Expense History</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Expense</span>
        <span>History</span>
      </h2>
      <p id="pageTitleText" style="font-size: 13px; color: #64748B; margin: 3px 0 0;">{{ $title }}</p>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <a href="{{ route('petty-cash.index') }}" class="btn btn-sm btn-light border d-inline-flex align-items-center gap-1" style="height: 36px; border-radius: 9px; font-weight: 600; font-size: 12.5px; color: #475569; padding: 0 12px;">
        <i class="bi bi-arrow-left"></i> Back
      </a>

      <div class="lms-ws-tabs">
        <a href="{{ route('petty-cash.index') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-journal-text"></i>
          <span>Ledger</span>
        </a>
        <a href="{{ route('petty-cash.department-summary') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-wallet2"></i>
          <span>Wallets</span>
        </a>
        <a href="{{ route('petty-cash.department.opening-balances') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-bank"></i>
          <span>Opening Balances</span>
        </a>
        <a href="{{ route('approvals.petty') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-check2-circle"></i>
          <span>Approvals</span>
        </a>
      </div>
    </div>
  </div>

  <!-- Summary KPI Row -->
  <div class="sm-kpi-row">
    <a href="{{ route('petty-cash.department.opening-balances') }}" class="sm-kpi-card" title="View Opening Balance History">
      <div class="sm-kpi-icon" style="background: #FAF5FF; color: #7C3AED;">
        <i class="bi bi-wallet2"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Opening Balance</div>
        <div style="font-size: 20px; font-weight: 800; color: #7C3AED; line-height: 1.2;">₹<span id="stat_opening_balance">{{ number_format($totalOpeningBalance, 2) }}</span></div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Total wallet funds</div>
      </div>
      <i class="bi bi-arrow-up-right kpi-link-arrow"></i>
    </a>

    <div class="sm-kpi-card" style="border-left: 3px solid #DC2626;">
      <div class="sm-kpi-icon" style="background: #FEF2F2; color: #DC2626;">
        <i class="bi bi-cash-stack"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Expense</div>
        <div style="font-size: 20px; font-weight: 800; color: #DC2626; line-height: 1.2;">₹<span id="stat_all_expense">{{ number_format($totalAmount, 2) }}</span></div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Filtered expense total</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #ECFDF5; color: #059669;">
        <i class="bi bi-piggy-bank-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Remaining Balance</div>
        <div style="font-size: 20px; font-weight: 800; color: #059669; line-height: 1.2;">₹<span id="stat_remaining_balance">{{ number_format($remainingBalance, 2) }}</span></div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Available net funds</div>
      </div>
    </div>
  </div>

  <!-- Search & Control Bar -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="filter_search" placeholder="Search expense history..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none; transition: border-color 0.15s ease;">
      </div>
    </div>

    <div class="d-flex align-items-center gap-2">
      <button type="button" id="toggleFilterBtn" class="lms-btn-filter" style="display: inline-flex; align-items: center; gap: 6px; height: 38px; padding: 0 14px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.15s ease;">
        <i class="bi bi-sliders2"></i> Filters
        <span id="filterCountBadge" style="display: none; padding: 1px 6px; font-size: 10px; border-radius: 10px; background: #1D74F9; color: #fff; font-weight: 700;">0</span>
      </button>
      <button type="button" id="btnResetFilters" class="btn btn-sm btn-light border" style="height: 38px; border-radius: 9px; font-size: 12px; font-weight: 600; color: #64748B; padding: 0 12px;">
        <i class="bi bi-arrow-counterclockwise"></i> Reset
      </button>
      <button type="button" id="btnRefreshExp" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" style="height: 38px; border-radius: 9px; font-weight: 600; font-size: 12px; padding: 0 12px;">
        <i class="bi bi-arrow-clockwise"></i> Refresh
      </button>
    </div>
  </div>

  <!-- Collapsible Filter Drawer -->
  <div id="filterDrawer" class="lms-filter-drawer" style="display: none; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 14px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);">
    <div class="row g-3">
      <div class="col-md-3">
        <label for="filter_department" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-building me-1 text-primary"></i> Department</label>
        <select class="form-select form-select-sm no-nx-select" id="filter_department" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Departments</option>
          @foreach($departments as $dept)
            <option value="{{ $dept->id }}" {{ (string)$selectedDeptId === (string)$dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label for="filter_status" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-check2-circle me-1 text-primary"></i> Status</label>
        <select class="form-select form-select-sm no-nx-select" id="filter_status" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Status</option>
          <option value="1">Approved</option>
          <option value="0">Pending</option>
        </select>
      </div>
      <div class="col-md-3">
        <label for="filter_month" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-calendar-month me-1 text-primary"></i> Month</label>
        <select class="form-select form-select-sm no-nx-select" id="filter_month" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Months</option>
          @for($m = 1; $m <= 12; $m++)
            <option value="{{ $m }}">{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
          @endfor
        </select>
      </div>
      <div class="col-md-2">
        <label for="filter_from_date" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-calendar-event me-1 text-primary"></i> From Date</label>
        <input type="date" class="form-control form-control-sm" id="filter_from_date" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
      </div>
      <div class="col-md-2">
        <label for="filter_to_date" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-calendar-check me-1 text-primary"></i> To Date</label>
        <input type="date" class="form-control form-control-sm" id="filter_to_date" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
      </div>
    </div>
  </div>

  <!-- Modern Expense History Table -->
  <div class="lms-table-wrap">
    <div class="table-responsive" style="max-height: calc(100vh - 300px); overflow-y: auto;">
      <table class="table lms-table align-middle m-0" id="expTable">
        <thead>
          <tr>
            <th class="ps-3" style="width: 60px;">#</th>
            <th style="width: 125px;">Date</th>
            <th style="min-width: 150px;">Department</th>
            <th style="min-width: 180px;">Expense Name</th>
            <th class="text-end" style="width: 130px;">Amount (₹)</th>
            <th style="width: 115px;">Status</th>
            <th class="text-center pe-3" style="width: 100px;">Receipt</th>
          </tr>
        </thead>
        <tbody id="expTableBody">
          @forelse($expenses as $index => $expense)
            <tr>
              <td class="ps-3 text-muted fw-bold">{{ $expenses->firstItem() ? $expenses->firstItem() + $index : $index + 1 }}</td>
              <td class="text-secondary fw-semibold" style="font-size: 12.5px;">{{ $expense->created_at ? $expense->created_at->format('d M Y') : '—' }}</td>
              <td><span class="badge" style="background:#F8FAFC; color:#334155; border:1px solid #E2E8F0; font-weight:700;">{{ $expense->department ? $expense->department->name : '—' }}</span></td>
              <td class="fw-bold text-dark" style="font-size: 13px;">{{ $expense->expense ? $expense->expense->name : 'N/A' }}</td>
              <td class="text-end fw-bold text-dark" style="font-size: 13px;">₹{{ number_format($expense->price, 2) }}</td>
              <td>
                @if($expense->is_approved)
                  <span class="badge" style="background:#ECFDF5; color:#047857; border:1px solid #A7F3D0; font-weight:700; border-radius:999px;">Approved</span>
                @else
                  <span class="badge" style="background:#FFFBEB; color:#B45309; border:1px solid #FDE68A; font-weight:700; border-radius:999px;">Pending</span>
                @endif
              </td>
              <td class="text-center pe-3">
                @if($expense->attachment)
                  <a href="{{ asset('storage/' . $expense->attachment) }}" target="_blank" class="badge text-decoration-none" style="background:#EFF6FF; color:#1D74F9; border:1px solid #DBEAFE; padding:5px 8px;">
                    <i class="bi bi-paperclip"></i> View
                  </a>
                @else
                  <span class="text-muted">—</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center py-5 text-muted">No expenses found for this criteria.</td>
            </tr>
          @endforelse
        </tbody>
        <tfoot id="expTableFoot">
          <tr style="background: #F8FAFD;">
            <td colspan="4" class="text-end fw-bold text-muted" style="font-size: 12.5px;">TOTAL EXPENSE:</td>
            <td class="text-end fw-bold text-danger" id="expFootTotal" style="font-size: 14px;">₹{{ number_format($totalAmount, 2) }}</td>
            <td colspan="2"></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

  <div class="mt-3 d-flex justify-content-center">
    <div id="paginationLinks">
      {{ $expenses->links('pagination::bootstrap-5') }}
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let searchTimer;

    function esc(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    $('#toggleFilterBtn').on('click', function() {
        $('#filterDrawer').slideToggle(200);
        $(this).toggleClass('active');
    });

    function updateFilterBadge() {
        const count = [
            $('#filter_department').val(),
            $('#filter_status').val(),
            $('#filter_month').val(),
            $('#filter_from_date').val(),
            $('#filter_to_date').val()
        ].filter(Boolean).length;

        if (count > 0) {
            $('#filterCountBadge').text(count).show();
            $('#toggleFilterBtn').css({'border-color': '#1D74F9', 'color': '#1D74F9'});
        } else {
            $('#filterCountBadge').hide();
            $('#toggleFilterBtn').css({'border-color': '#E2E8F0', 'color': '#475569'});
        }
    }
    updateFilterBadge();

    $(document).on('click', '#paginationLinks a', function(e) {
        e.preventDefault();
        let href = $(this).attr('href');
        if (href && href !== '#' && href.indexOf('page=') !== -1) {
            let page = href.split('page=')[1].split('&')[0];
            loadExpensesAjax(page);
        }
    });

    function loadExpensesAjax(page = 1) {
        let deptId = $('#filter_department').val();
        let status = $('#filter_status').val();
        let fromDate = $('#filter_from_date').val();
        let toDate = $('#filter_to_date').val();
        let month = $('#filter_month').val();
        let search = $('#filter_search').val();

        let deptText = $('#filter_department option:selected').text().trim();
        $('#pageTitleText').text(deptId ? `${deptText} - Expense History` : 'All Departments - Expense History');

        $('#expTableBody').html('<tr><td colspan="7" class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading expenses...</td></tr>');

        $.ajax({
            url: "{{ route('petty-cash.department.expenses') }}",
            type: "GET",
            data: { page, department_id: deptId, status, from_date: fromDate, to_date: toDate, month, search },
            success: function(res) {
                if (res.success) {
                    let totalFormatted = Number(res.total_amount).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    let obFormatted = Number(res.total_opening_balance).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    let remFormatted = Number(res.remaining_balance).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

                    $('#stat_opening_balance').text(obFormatted);
                    $('#stat_all_expense').text(totalFormatted);
                    $('#stat_remaining_balance').text(remFormatted);
                    $('#expFootTotal').text('₹' + totalFormatted);

                    if (res.data && res.data.length > 0) {
                        $('#expTableFoot').show();
                        let rows = '';
                        let startIdx = ((res.current_page || 1) - 1) * (res.per_page || 15);
                        res.data.forEach((expense, index) => {
                            let dateObj = expense.created_at ? new Date(expense.created_at) : null;
                            let dateFormatted = dateObj ? dateObj.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) : '—';
                            let deptName = expense.department ? expense.department.name : '—';
                            let expName = expense.expense ? expense.expense.name : 'N/A';
                            let amt = Number(expense.price).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                            let statusBadge = expense.is_approved
                                ? '<span class="badge" style="background:#ECFDF5; color:#047857; border:1px solid #A7F3D0; font-weight:700; border-radius:999px;">Approved</span>'
                                : '<span class="badge" style="background:#FFFBEB; color:#B45309; border:1px solid #FDE68A; font-weight:700; border-radius:999px;">Pending</span>';
                            let attachmentHtml = expense.attachment
                                ? `<a href="/storage/${expense.attachment}" target="_blank" class="badge text-decoration-none" style="background:#EFF6FF; color:#1D74F9; border:1px solid #DBEAFE; padding:5px 8px;"><i class="bi bi-paperclip"></i> View</a>`
                                : '<span class="text-muted">—</span>';

                            rows += `
                              <tr>
                                <td class="ps-3 text-muted fw-bold">${startIdx + index + 1}</td>
                                <td class="text-secondary fw-semibold" style="font-size: 12.5px;">${dateFormatted}</td>
                                <td><span class="badge" style="background:#F8FAFC; color:#334155; border:1px solid #E2E8F0; font-weight:700;">${esc(deptName)}</span></td>
                                <td class="fw-bold text-dark" style="font-size: 13px;">${esc(expName)}</td>
                                <td class="text-end fw-bold text-dark" style="font-size: 13px;">₹${amt}</td>
                                <td>${statusBadge}</td>
                                <td class="text-center pe-3">${attachmentHtml}</td>
                              </tr>
                            `;
                        });
                        $('#expTableBody').html(rows);

                        let links = '';
                        if (res.links) {
                            res.links.forEach(link => {
                                let activeClass = link.active ? 'active' : '';
                                let disabledClass = link.url ? '' : 'disabled';
                                let label = link.label.replace('&laquo;', '«').replace('&raquo;', '»');
                                let style = `border-radius: 6px; margin: 0 2px; font-weight: 600; font-size: 12px; color: ${link.active ? '#fff' : '#475569'}; background: ${link.active ? 'linear-gradient(135deg, #1D74F9 0%, #A811F7 100%)' : '#fff'}; border-color: ${link.active ? 'transparent' : '#E2E8F0'};`;
                                if (link.url) {
                                    links += `<li class="page-item ${activeClass}"><a class="page-link" style="${style}" href="javascript:void(0)" onclick="loadExpensesAjax(${link.url.split('page=')[1]})">${label}</a></li>`;
                                } else {
                                    links += `<li class="page-item ${disabledClass}"><span class="page-link" style="${style}">${label}</span></li>`;
                                }
                            });
                            $('#paginationLinks').html(`<ul class="pagination pagination-sm m-0">${links}</ul>`);
                        } else {
                            $('#paginationLinks').html('');
                        }
                    } else {
                        $('#expTableFoot').hide();
                        $('#paginationLinks').html('');
                        $('#expTableBody').html('<tr><td colspan="7" class="text-center py-5 text-muted">No expenses found for this criteria.</td></tr>');
                    }
                }
            },
            error: function() {
                $('#expTableBody').html('<tr><td colspan="7" class="text-center py-4 text-danger">Failed to load data.</td></tr>');
            }
        });
    }

    $('#filter_department, #filter_status, #filter_from_date, #filter_to_date, #filter_month').on('change', function() {
        updateFilterBadge();
        loadExpensesAjax();
    });

    $('#filter_search').on('input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadExpensesAjax(), 400);
    });

    $('#btnResetFilters').on('click', function() {
        $('#filter_department, #filter_status, #filter_from_date, #filter_to_date, #filter_month, #filter_search').val('');
        updateFilterBadge();
        loadExpensesAjax();
    });

    $('#btnRefreshExp').on('click', () => loadExpensesAjax());
    window.loadExpensesAjax = loadExpensesAjax;
});
</script>
@endpush
