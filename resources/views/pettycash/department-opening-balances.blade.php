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
        <span style="color: #0F172A; font-size: 12px; font-weight: 700;">Opening Balances</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Opening</span>
        <span>Balances</span>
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
        <a href="{{ route('petty-cash.department.opening-balances') }}" class="lms-ws-tab active" style="text-decoration: none;">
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
    <div class="sm-kpi-card" style="border-left: 3px solid #7C3AED;">
      <div class="sm-kpi-icon" style="background: #FAF5FF; color: #7C3AED;">
        <i class="bi bi-wallet2"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Opening Balance</div>
        <div style="font-size: 20px; font-weight: 800; color: #7C3AED; line-height: 1.2;">₹<span id="stat_opening_balance">{{ number_format($totalAmount, 2) }}</span></div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Filtered fund allocations</div>
      </div>
    </div>

    <a href="{{ route('petty-cash.department.expenses') }}" class="sm-kpi-card" title="View Expenses History">
      <div class="sm-kpi-icon" style="background: #FEF2F2; color: #DC2626;">
        <i class="bi bi-cash-stack"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Expense</div>
        <div style="font-size: 20px; font-weight: 800; color: #DC2626; line-height: 1.2;">₹<span id="stat_all_expense">{{ number_format($totalExpense, 2) }}</span></div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Total spent against wallets</div>
      </div>
      <i class="bi bi-arrow-up-right kpi-link-arrow"></i>
    </a>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #ECFDF5; color: #059669;">
        <i class="bi bi-piggy-bank-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Remaining Balance</div>
        <div style="font-size: 20px; font-weight: 800; color: #059669; line-height: 1.2;">₹<span id="stat_remaining_balance">{{ number_format($remainingBalance, 2) }}</span></div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Available net balance</div>
      </div>
    </div>
  </div>

  <!-- Search & Control Bar -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="filter_search" placeholder="Search opening balances by department or amount..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none; transition: border-color 0.15s ease;">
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
      <button type="button" id="btnRefreshBalances" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" style="height: 38px; border-radius: 9px; font-weight: 600; font-size: 12px; padding: 0 12px;">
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
      <div class="col-md-3">
        <label for="filter_month" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-calendar-month me-1 text-primary"></i> Month</label>
        <select class="form-select form-select-sm no-nx-select" id="filter_month" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Months</option>
          @for($m = 1; $m <= 12; $m++)
            <option value="{{ $m }}">{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
          @endfor
        </select>
      </div>
      <div class="col-md-3">
        <label for="filter_from_date" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-calendar-event me-1 text-primary"></i> From Date</label>
        <input type="date" class="form-control form-control-sm" id="filter_from_date" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
      </div>
      <div class="col-md-3">
        <label for="filter_to_date" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-calendar-check me-1 text-primary"></i> To Date</label>
        <input type="date" class="form-control form-control-sm" id="filter_to_date" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
      </div>
    </div>
  </div>

  <!-- Modern Opening Balances Table -->
  <div class="lms-table-wrap">
    <div class="table-responsive" style="max-height: calc(100vh - 300px); overflow-y: auto;">
      <table class="table lms-table align-middle m-0" id="obTable">
        <thead>
          <tr>
            <th class="ps-3" style="width: 70px;">#</th>
            <th style="min-width: 180px;">Date & Time</th>
            <th style="min-width: 180px;">Department</th>
            <th class="text-end pe-3" style="width: 160px;">Amount (₹)</th>
          </tr>
        </thead>
        <tbody id="obTableBody">
          @forelse($balances as $index => $item)
            <tr>
              <td class="ps-3 text-muted fw-bold">{{ $balances->firstItem() ? $balances->firstItem() + $index : $index + 1 }}</td>
              <td class="text-secondary fw-semibold" style="font-size: 12.5px;">{{ $item->created_at ? $item->created_at->format('d M Y, h:i A') : '—' }}</td>
              <td><span class="badge" style="background:#F8FAFC; color:#334155; border:1px solid #E2E8F0; font-weight:700;">{{ $item->department ? $item->department->name : '—' }}</span></td>
              <td class="text-end pe-3 fw-bold text-dark" style="font-size: 13px;">₹{{ number_format($item->amount, 2) }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center py-5 text-muted">No opening balance records found.</td>
            </tr>
          @endforelse
        </tbody>
        <tfoot id="obTableFoot">
          <tr style="background: #F8FAFD;">
            <td colspan="3" class="text-end fw-bold text-muted" style="font-size: 12.5px;">TOTAL ALLOCATED:</td>
            <td class="text-end pe-3 fw-bold" id="obFootTotal" style="color: #1D74F9; font-size: 14px;">₹{{ number_format($totalAmount, 2) }}</td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

  <div class="mt-3 d-flex justify-content-center">
    <div id="paginationLinks">
      {{ $balances->links('pagination::bootstrap-5') }}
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
            loadBalancesAjax(page);
        }
    });

    function loadBalancesAjax(page = 1) {
        let deptId = $('#filter_department').val();
        let fromDate = $('#filter_from_date').val();
        let toDate = $('#filter_to_date').val();
        let month = $('#filter_month').val();
        let search = $('#filter_search').val();

        let deptText = $('#filter_department option:selected').text().trim();
        $('#pageTitleText').text(deptId ? `${deptText} - Opening Balance History` : 'All Departments - Opening Balance History');

        $('#obTableBody').html('<tr><td colspan="4" class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading opening balances...</td></tr>');

        $.ajax({
            url: "{{ route('petty-cash.department.opening-balances') }}",
            type: "GET",
            data: { page, department_id: deptId, from_date: fromDate, to_date: toDate, month, search },
            success: function(res) {
                if (res.success) {
                    let totalFormatted = Number(res.total_amount).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    let expFormatted = Number(res.total_expense).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    let remFormatted = Number(res.remaining_balance).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

                    $('#stat_opening_balance').text(totalFormatted);
                    $('#stat_all_expense').text(expFormatted);
                    $('#stat_remaining_balance').text(remFormatted);
                    $('#obFootTotal').text('₹' + totalFormatted);

                    if (res.data && res.data.length > 0) {
                        $('#obTableFoot').show();
                        let rows = '';
                        let startIdx = ((res.current_page || 1) - 1) * (res.per_page || 15);
                        res.data.forEach((item, index) => {
                            let dateObj = item.created_at ? new Date(item.created_at) : null;
                            let dateFormatted = dateObj ? dateObj.toLocaleString('en-GB', {
                                day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit', hour12: true
                            }) : '—';
                            let deptName = item.department ? item.department.name : '—';
                            let amt = Number(item.amount).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

                            rows += `
                              <tr>
                                <td class="ps-3 text-muted fw-bold">${startIdx + index + 1}</td>
                                <td class="text-secondary fw-semibold" style="font-size: 12.5px;">${dateFormatted}</td>
                                <td><span class="badge" style="background:#F8FAFC; color:#334155; border:1px solid #E2E8F0; font-weight:700;">${esc(deptName)}</span></td>
                                <td class="text-end pe-3 fw-bold text-dark" style="font-size: 13px;">₹${amt}</td>
                              </tr>
                            `;
                        });
                        $('#obTableBody').html(rows);

                        let links = '';
                        if (res.links) {
                            res.links.forEach(link => {
                                let activeClass = link.active ? 'active' : '';
                                let disabledClass = link.url ? '' : 'disabled';
                                let label = link.label.replace('&laquo;', '«').replace('&raquo;', '»');
                                let style = `border-radius: 6px; margin: 0 2px; font-weight: 600; font-size: 12px; color: ${link.active ? '#fff' : '#475569'}; background: ${link.active ? 'linear-gradient(135deg, #1D74F9 0%, #A811F7 100%)' : '#fff'}; border-color: ${link.active ? 'transparent' : '#E2E8F0'};`;
                                if (link.url) {
                                    links += `<li class="page-item ${activeClass}"><a class="page-link" style="${style}" href="javascript:void(0)" onclick="loadBalancesAjax(${link.url.split('page=')[1]})">${label}</a></li>`;
                                } else {
                                    links += `<li class="page-item ${disabledClass}"><span class="page-link" style="${style}">${label}</span></li>`;
                                }
                            });
                            $('#paginationLinks').html(`<ul class="pagination pagination-sm m-0">${links}</ul>`);
                        } else {
                            $('#paginationLinks').html('');
                        }
                    } else {
                        $('#obTableFoot').hide();
                        $('#paginationLinks').html('');
                        $('#obTableBody').html('<tr><td colspan="4" class="text-center py-5 text-muted">No opening balance records found.</td></tr>');
                    }
                }
            },
            error: function() {
                $('#obTableBody').html('<tr><td colspan="4" class="text-center py-4 text-danger">Failed to load data.</td></tr>');
            }
        });
    }

    $('#filter_department, #filter_from_date, #filter_to_date, #filter_month').on('change', function() {
        updateFilterBadge();
        loadBalancesAjax();
    });

    $('#filter_search').on('input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadBalancesAjax(), 400);
    });

    $('#btnResetFilters').on('click', function() {
        $('#filter_department, #filter_from_date, #filter_to_date, #filter_month, #filter_search').val('');
        updateFilterBadge();
        loadBalancesAjax();
    });

    $('#btnRefreshBalances').on('click', () => loadBalancesAjax());
    window.loadBalancesAjax = loadBalancesAjax;
});
</script>
@endpush
