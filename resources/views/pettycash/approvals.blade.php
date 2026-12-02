@extends('layouts.app')

@section('title', 'Petty Cash Approvals')
@section('page_title', 'Petty Cash Approvals')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ time() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  .petty-workspace,
  .lms-top-bar,
  .modal {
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
  .proj-act-btn.is-edit {
    color: #1D74F9;
    background: #EFF6FF;
    border-color: #DBEAFE;
  }
  .proj-act-btn.is-edit:hover {
    background: #1D74F9;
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

  .remark-trigger {
    cursor: pointer;
    color: #475569;
    border-bottom: 1px dashed #94A3B8;
  }
  .remark-trigger:hover {
    color: #1D74F9;
    border-bottom-color: #1D74F9;
  }
</style>
@endpush

@section('content')
<div class="container-fluid petty-workspace">
  <div id="alertBox"></div>

  <!-- Workspace Breadcrumb & Header Bar -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / Workforce</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <a href="{{ route('petty-cash.index') }}" style="color: #64748B; text-decoration: none; font-weight: 600; font-size: 12px;">Petty Cash</a>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #0F172A; font-size: 12px; font-weight: 700;">Approvals</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Petty Cash</span>
        <span>Approvals</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Review, edit, and bulk-approve pending petty cash expense entries.</p>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <!-- Segmented Scope Switcher -->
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
        <a href="{{ route('approvals.petty') }}" class="lms-ws-tab active" style="text-decoration: none;">
          <i class="bi bi-check2-circle"></i>
          <span>Approvals</span>
        </a>
      </div>

      <button type="button" id="btnApproveSelected" disabled class="btn btn-sm text-white fw-bold d-inline-flex align-items-center gap-1" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px; height: 36px; padding: 0 15px; font-size: 12.5px; box-shadow: 0 4px 12px rgba(29, 116, 249, 0.25); white-space: nowrap;">
        <i class="bi bi-check2-all"></i> Approve Selected
        <span id="selectedApproveCount" class="badge bg-white text-primary ms-1" style="display: none; font-size: 10px; border-radius: 999px;">0</span>
      </button>
    </div>
  </div>

  <!-- Summary KPI Row -->
  <div class="sm-kpi-row">
    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #FFFBEB; color: #D97706;">
        <i class="bi bi-hourglass-split"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Pending Requests</div>
        <div style="font-size: 22px; font-weight: 800; color: #D97706; line-height: 1.2;" id="stat_pending_count">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Awaiting verification</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #FEF2F2; color: #DC2626;">
        <i class="bi bi-cash-stack"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Pending Amount</div>
        <div style="font-size: 22px; font-weight: 800; color: #DC2626; line-height: 1.2;">₹<span id="stat_pending_amount">0.00</span></div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Total unapproved claim value</div>
      </div>
    </div>
  </div>

  <!-- Search & Control Toolbar -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="filter_search" placeholder="Search by expense type, wallet, or remark..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none; transition: border-color 0.15s ease;">
      </div>
    </div>

    <div class="d-flex align-items-center gap-2">
      <button type="button" id="toggleFilterBtn" class="lms-btn-filter" style="display: inline-flex; align-items: center; gap: 6px; height: 38px; padding: 0 14px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.15s ease;">
        <i class="bi bi-sliders2"></i> Filters
        <span id="filterCountBadge" style="display: none; padding: 1px 6px; font-size: 10px; border-radius: 10px; background: #1D74F9; color: #fff; font-weight: 700;">0</span>
      </button>
      <button type="button" id="resetFiltersBtn" class="btn btn-sm btn-light border" style="height: 38px; border-radius: 9px; font-size: 12px; font-weight: 600; color: #64748B; padding: 0 12px;">
        <i class="bi bi-arrow-counterclockwise"></i> Reset
      </button>
      <button type="button" id="btnRefreshApprovals" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" style="height: 38px; border-radius: 9px; font-weight: 600; font-size: 12px; padding: 0 12px;">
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
          @foreach(($departments ?? collect()) as $dept)
            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label for="filter_expense" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-tag me-1 text-primary"></i> Expense Type</label>
        <select class="form-select form-select-sm no-nx-select" id="filter_expense" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Expenses</option>
        </select>
      </div>
      <div class="col-md-2">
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

  <!-- Modern Approvals Table -->
  <div class="lms-table-wrap">
    <div class="table-responsive" style="max-height: calc(100vh - 300px); overflow-y: auto;">
      <table class="table lms-table align-middle m-0" id="pettyCashTable">
        <thead>
          <tr>
            <th class="ps-3" style="width: 44px;"><input type="checkbox" class="form-check-input" id="checkAll"></th>
            <th style="width: 125px;">Date</th>
            <th style="min-width: 140px;">Wallet</th>
            <th style="min-width: 180px;">Expense Type</th>
            <th style="width: 125px;">Amount (₹)</th>
            <th style="min-width: 180px;">Remark</th>
            <th style="width: 110px;">Status</th>
            <th class="text-end pe-3" style="min-width: 130px;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td colspan="8" class="text-center py-5 text-muted">
              <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading pending approvals...
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-3 d-flex justify-content-center">
    <div id="paginationLinks"></div>
  </div>
</div>

<!-- ── Edit Entry Modal ── -->
<div class="modal fade proj-modal" id="editEntryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" style="font-size: 15.5px;"><i class="bi bi-pencil-square me-1"></i> Edit Pending Entry</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editEntryForm">
        @csrf
        <input type="hidden" id="edit_entry_id">
        <div class="modal-body">
          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label for="edit_department_id" class="form-label">Wallet</label>
              <select class="form-select no-nx-select" name="department_id" id="edit_department_id">
                <option value="">Select Wallet</option>
                @foreach(($departments ?? collect()) as $dept)
                  <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label for="edit_expense_id" class="form-label">Expense Type <span class="text-danger">*</span></label>
              <select class="form-select no-nx-select" name="expense_id" id="edit_expense_id" required>
                <option value="">Select Expense</option>
              </select>
            </div>
          </div>

          <div class="mb-3">
            <label for="edit_price" class="form-label">Amount (₹) <span class="text-danger">*</span></label>
            <input type="number" step="0.01" min="0" class="form-control" name="price" id="edit_price" required>
          </div>

          <div class="mb-3">
            <label for="edit_remark" class="form-label">Remark</label>
            <textarea class="form-control" name="remark" id="edit_remark" rows="2"></textarea>
          </div>

          <div class="form-check form-switch bg-white border rounded-3 p-2 ps-5">
            <input class="form-check-input" type="checkbox" role="switch" name="is_approved" id="edit_is_approved" value="1">
            <label class="form-check-label fw-bold text-dark small" for="edit_is_approved">Approve Immediately upon Save</label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-sm text-white fw-bold px-4" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">Update Entry</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ── Confirmation Modal ── -->
<div class="modal fade proj-modal" id="confirmationModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" style="font-size: 15px;"><i class="bi bi-check2-circle me-1"></i> Confirm Approval</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <div class="mb-2 text-primary"><i class="bi bi-check2-all fs-2"></i></div>
        <div id="confirmationMessage" class="fw-bold text-dark" style="font-size: 13.5px;">Are you sure?</div>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-sm text-white fw-bold px-4" id="btnConfirmAction" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">Confirm</button>
      </div>
    </div>
  </div>
</div>

<!-- ── Remark View Modal ── -->
<div class="modal fade proj-modal" id="viewRemarkModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" style="font-size: 15px;"><i class="bi bi-chat-left-text me-1"></i> Full Remark</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="bg-white border rounded-3 p-3">
          <p id="full_remark_text" class="mb-0 text-dark" style="white-space: pre-wrap; word-break: break-word; font-size: 13px; line-height: 1.5;"></p>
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
    let pendingAction = null;

    function esc(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function formatMoney(val) {
        return Number(val || 0).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function showToast(type, message) {
        let isSuccess = (type === 'success');
        let bg = isSuccess ? '#ECFDF5' : '#FEF2F2';
        let border = isSuccess ? '#A7F3D0' : '#FECACA';
        let text = isSuccess ? '#047857' : '#B91C1C';
        let icon = isSuccess ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
        $('#alertBox').html(`
          <div class="alert d-flex align-items-center justify-content-between mb-3" style="background:${bg}; border:1px solid ${border}; color:${text}; border-radius:10px; font-size:13px; font-weight:600; padding:10px 14px;">
            <div><i class="bi ${icon} me-2"></i>${esc(message)}</div>
            <button type="button" class="btn-close btn-sm" onclick="this.parentElement.remove()"></button>
          </div>
        `);
        setTimeout(() => $('#alertBox .alert').fadeOut(400, function() { $(this).remove(); }), 3500);
    }

    window.toggleBulkButtons = function() {
        let count = $('.row-checkbox:checked').length;
        $('#btnApproveSelected').prop('disabled', count === 0);
        if (count > 0) {
            $('#selectedApproveCount').text(count).show();
        } else {
            $('#selectedApproveCount').hide();
        }
    };

    // Filter Drawer Toggle & Badge
    $('#toggleFilterBtn').on('click', function() {
        $('#filterDrawer').slideToggle(200);
        $(this).toggleClass('active');
    });

    function updateFilterBadge() {
        const count = [
            $('#filter_department').val(),
            $('#filter_expense').val(),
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

    $('#resetFiltersBtn').on('click', function() {
        $('#filter_department, #filter_expense, #filter_month, #filter_from_date, #filter_to_date, #filter_search').val('');
        updateFilterBadge();
        loadData(1);
        loadStats();
    });

    $('#btnRefreshApprovals').on('click', function() {
        loadData(1);
        loadStats();
    });

    window.loadExpenses = function() {
        $.get("{{ route('petty-cash.fetch-expenses') }}", function(data) {
            let options = '<option value="">Select Expense</option>';
            let filterOptions = '<option value="">All Expenses</option>';
            (data || []).forEach(function(expense) {
                options += `<option value="${expense.id}">${esc(expense.name)}</option>`;
                filterOptions += `<option value="${expense.id}">${esc(expense.name)}</option>`;
            });
            $('#edit_expense_id').html(options);
            $('#filter_expense').html(filterOptions);
        });
    };

    window.loadStats = function() {
        const departmentId = $('#filter_department').val();
        $.get("{{ route('petty-cash.stats') }}", { department_id: departmentId }, function(data) {
            $('#stat_pending_count').text(data.total_pending_count || 0);
            $('#stat_pending_amount').text(formatMoney(data.total_pending_amount));
        });
    };

    window.loadData = function(page = 1) {
        let params = {
            page: page,
            search: $('#filter_search').val(),
            department_id: $('#filter_department').val(),
            expense_id: $('#filter_expense').val(),
            from_date: $('#filter_from_date').val(),
            to_date: $('#filter_to_date').val(),
            month: $('#filter_month').val(),
            status: 0
        };

        $('#pettyCashTable tbody').html('<tr><td colspan="8" class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading pending approvals...</td></tr>');

        $.ajax({
            url: "{{ route('petty-cash.fetch') }}",
            data: params,
            success: function(response) {
                let rows = '';
                if (response.data && response.data.length > 0) {
                    response.data.forEach(entry => {
                        let date = new Date(entry.created_at).toLocaleDateString('en-GB', {
                            day: '2-digit', month: 'short', year: 'numeric'
                        });

                        let attachmentIcon = entry.attachment
                            ? `<a href="/storage/${entry.attachment}" target="_blank" class="badge text-decoration-none ms-1" style="background:#EFF6FF; color:#1D74F9; border:1px solid #DBEAFE;" title="View Receipt"><i class="bi bi-paperclip"></i></a>`
                            : '';

                        let remarkHtml = '<span class="text-muted">—</span>';
                        if (entry.remark) {
                            let preview = entry.remark.length > 32 ? entry.remark.substring(0, 32) + '...' : entry.remark;
                            remarkHtml = entry.remark.length > 32
                                ? `<span class="remark-trigger" data-remark="${esc(entry.remark)}" title="Click to view full remark">${esc(preview)}</span>`
                                : `<span class="text-secondary">${esc(entry.remark)}</span>`;
                        }

                        rows += `
                          <tr>
                            <td class="ps-3"><input type="checkbox" class="form-check-input row-checkbox" value="${entry.id}"></td>
                            <td class="fw-semibold text-secondary" style="font-size: 12.5px;">${date}</td>
                            <td><span class="badge" style="background:#F8FAFC; color:#334155; border:1px solid #E2E8F0; font-weight:700;">${esc(entry.department ? entry.department.name : '—')}</span></td>
                            <td><span class="fw-bold text-dark" style="font-size: 13px;">${esc(entry.expense ? entry.expense.name : 'N/A')}</span>${attachmentIcon}</td>
                            <td class="fw-bold text-dark" style="font-size: 13px;">₹${formatMoney(entry.price)}</td>
                            <td style="font-size: 12.5px;">${remarkHtml}</td>
                            <td><span class="badge" style="background:#FFFBEB; color:#B45309; border:1px solid #FDE68A; font-weight:700; border-radius:999px;">Pending</span></td>
                            <td class="text-end pe-3">
                              <div class="d-inline-flex align-items-center gap-1">
                                <button type="button" class="proj-act-btn is-approve" title="Approve Entry" onclick="approveEntry(this, ${entry.id})"><i class="bi bi-check-lg"></i></button>
                                <button type="button" class="proj-act-btn is-edit btn-edit-approval"
                                  data-id="${entry.id}"
                                  data-department-id="${entry.department_id || ''}"
                                  data-expense-id="${entry.expense_id}"
                                  data-price="${entry.price}"
                                  data-remark="${esc(entry.remark || '')}"
                                  title="Edit Entry"><i class="bi bi-pencil"></i></button>
                                <button type="button" class="proj-act-btn is-delete" title="Delete Entry" onclick="deleteEntry(${entry.id})"><i class="bi bi-trash"></i></button>
                              </div>
                            </td>
                          </tr>
                        `;
                    });
                } else {
                    rows = '<tr><td colspan="8" class="text-center py-5 text-muted"><i class="bi bi-check2-circle fs-3 d-block mb-2 text-success"></i>No pending approvals found.</td></tr>';
                }

                $('#pettyCashTable tbody').html(rows);
                toggleBulkButtons();
                $('#checkAll').prop('checked', false);

                let links = '';
                if (response.links && response.last_page > 1) {
                    response.links.forEach(link => {
                        let activeClass = link.active ? 'active' : '';
                        let disabledClass = link.url ? '' : 'disabled';
                        let label = link.label.replace('&laquo;', '«').replace('&raquo;', '»');
                        let style = `border-radius: 6px; margin: 0 2px; font-weight: 600; font-size: 12px; color: ${link.active ? '#fff' : '#475569'}; background: ${link.active ? 'linear-gradient(135deg, #1D74F9 0%, #A811F7 100%)' : '#fff'}; border-color: ${link.active ? 'transparent' : '#E2E8F0'};`;
                        if (link.url) {
                            links += `<li class="page-item ${activeClass}"><a class="page-link" style="${style}" href="#" onclick="loadData(${link.url.split('page=')[1]}); return false;">${label}</a></li>`;
                        } else {
                            links += `<li class="page-item ${disabledClass}"><span class="page-link" style="${style}">${label}</span></li>`;
                        }
                    });
                    $('#paginationLinks').html(`<ul class="pagination pagination-sm m-0">${links}</ul>`);
                } else {
                    $('#paginationLinks').html('');
                }
            },
            error: function() {
                $('#pettyCashTable tbody').html('<tr><td colspan="8" class="text-center py-4 text-danger">Failed to load approvals.</td></tr>');
            }
        });
    };

    $(document).on('click', '.remark-trigger', function() {
        $('#full_remark_text').text($(this).attr('data-remark') || 'No remark provided.');
        $('#viewRemarkModal').modal('show');
    });

    $(document).on('click', '.btn-edit-approval', function() {
        $('#edit_entry_id').val($(this).data('id'));
        $('#edit_department_id').val($(this).data('department-id'));
        $('#edit_expense_id').val($(this).data('expense-id'));
        $('#edit_price').val($(this).data('price'));
        $('#edit_remark').val($(this).data('remark') || '');
        $('#edit_is_approved').prop('checked', false);
        $('#editEntryModal').modal('show');
    });

    $('#editEntryForm').submit(function(e) {
        e.preventDefault();
        let id = $('#edit_entry_id').val();
        let $btn = $(this).find('button[type="submit"]');
        $btn.prop('disabled', true).text('Updating...');

        $.ajax({
            url: `/petty-cash/${id}`,
            method: 'PUT',
            data: $(this).serialize(),
            success: function(response) {
                $btn.prop('disabled', false).text('Update Entry');
                $('#editEntryModal').modal('hide');
                showToast('success', response.message || 'Entry updated.');
                loadData();
                loadStats();
            },
            error: function() {
                $btn.prop('disabled', false).text('Update Entry');
                showToast('error', 'Error updating entry.');
            }
        });
    });

    window.approveEntry = function(btn, id) {
        let originalContent = $(btn).html();
        $(btn).html('<span class="spinner-border spinner-border-sm"></span>').prop('disabled', true);

        $.post(`/petty-cash/${id}/toggle-approval`, { _token: '{{ csrf_token() }}' })
            .done(function() {
                showToast('success', 'Entry approved successfully.');
                loadData();
                loadStats();
            })
            .fail(function() {
                $(btn).html(originalContent).prop('disabled', false);
                showToast('error', 'Failed to approve entry.');
            });
    };

    window.deleteEntry = function(id) {
        if (!confirm('Are you sure you want to delete this entry?')) return;
        $.ajax({
            url: `/petty-cash/${id}`,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function() {
                showToast('success', 'Entry deleted.');
                loadData();
                loadStats();
            }
        });
    };

    $('#btnConfirmAction').click(function() {
        if (pendingAction) pendingAction();
    });

    $('#btnApproveSelected').click(function() {
        let ids = [];
        $('.row-checkbox:checked').each(function() { ids.push($(this).val()); });
        if (!ids.length) return;

        $('#confirmationMessage').text(`Approve ${ids.length} selected expense entries?`);
        pendingAction = function() {
            $.post("{{ route('petty-cash.approve-bulk') }}", {
                _token: '{{ csrf_token() }}',
                ids: ids
            }, function() {
                $('#confirmationModal').modal('hide');
                showToast('success', `${ids.length} entries approved successfully.`);
                loadData();
                loadStats();
            });
        };
        $('#confirmationModal').modal('show');
    });

    // Init
    loadData();
    loadExpenses();
    loadStats();

    let searchTimer;
    $('#filter_search').on('input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadData(1), 400);
    });

    $('#filter_department, #filter_expense, #filter_from_date, #filter_to_date, #filter_month').on('change', function() {
        updateFilterBadge();
        loadData(1);
        if ($(this).is('#filter_department')) loadStats();
    });

    $('#checkAll').on('change', function() {
        $('.row-checkbox').prop('checked', $(this).prop('checked'));
        toggleBulkButtons();
    });

    $(document).on('change', '.row-checkbox', function() {
        toggleBulkButtons();
        let total = $('.row-checkbox').length;
        let checked = $('.row-checkbox:checked').length;
        $('#checkAll').prop('checked', total > 0 && total === checked);
    });
});
</script>
@endpush
