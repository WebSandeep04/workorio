@extends('layouts.app')

@section('title', 'Petty Cash')
@section('page_title', 'Petty Cash')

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
    text-decoration: none;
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
        <span style="color: #64748B; font-size: 12px; font-weight: 600;">Petty Cash</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Petty Cash</span>
        <span>Ledger</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Track department wallets, daily operational expenses, receipts, and approvals.</p>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <!-- Segmented Scope Switcher -->
      <div class="lms-ws-tabs">
        <a href="{{ route('petty-cash.index') }}" class="lms-ws-tab active" style="text-decoration: none;">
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

      <button type="button" data-bs-toggle="modal" data-bs-target="#createEntryModal" class="btn btn-sm text-white fw-bold d-inline-flex align-items-center gap-1" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px; height: 36px; padding: 0 15px; font-size: 12.5px; box-shadow: 0 4px 12px rgba(29, 116, 249, 0.28); white-space: nowrap;">
        <i class="bi bi-plus-lg"></i> Add Entry
      </button>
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
        <div style="font-size: 20px; font-weight: 800; color: #7C3AED; line-height: 1.2;">₹<span id="stat_opening_balance">0.00</span></div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Allocated wallet funds</div>
      </div>
      <i class="bi bi-arrow-up-right kpi-link-arrow"></i>
    </a>

    <a href="{{ route('petty-cash.department.expenses') }}" class="sm-kpi-card" title="View Expense History">
      <div class="sm-kpi-icon" style="background: #FEF2F2; color: #DC2626;">
        <i class="bi bi-cash-stack"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Expenses</div>
        <div style="font-size: 20px; font-weight: 800; color: #DC2626; line-height: 1.2;">₹<span id="stat_all_expense">0.00</span></div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Recorded expenditures</div>
      </div>
      <i class="bi bi-arrow-up-right kpi-link-arrow"></i>
    </a>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #ECFDF5; color: #059669;">
        <i class="bi bi-piggy-bank-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Remaining Balance</div>
        <div style="font-size: 20px; font-weight: 800; color: #059669; line-height: 1.2;">₹<span id="stat_remaining_balance">0.00</span></div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Available net funds</div>
      </div>
    </div>

    <a href="{{ route('approvals.petty') }}" class="sm-kpi-card" title="Review Pending Approvals">
      <div class="sm-kpi-icon" style="background: #FFFBEB; color: #D97706;">
        <i class="bi bi-hourglass-split"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Pending Approval</div>
        <div style="font-size: 20px; font-weight: 800; color: #D97706; line-height: 1.2;">₹<span id="stat_pending_amount">0.00</span></div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;"><span id="stat_pending_count">0</span> pending entries</div>
      </div>
      <i class="bi bi-arrow-up-right kpi-link-arrow"></i>
    </a>
  </div>

  <!-- Search, Filters & Export Toolbar -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 440px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="filter_search" placeholder="Search by expense type, wallet, or remark..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none; transition: border-color 0.15s ease;">
      </div>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <button type="button" id="toggleFilterBtn" class="lms-btn-filter" style="display: inline-flex; align-items: center; gap: 6px; height: 38px; padding: 0 14px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.15s ease;">
        <i class="bi bi-sliders2"></i> Filters
        <span id="filterCountBadge" style="display: none; padding: 1px 6px; font-size: 10px; border-radius: 10px; background: #1D74F9; color: #fff; font-weight: 700;">0</span>
      </button>
      <button type="button" id="resetFiltersBtn" class="btn btn-sm btn-light border" style="height: 38px; border-radius: 9px; font-size: 12px; font-weight: 600; color: #64748B; padding: 0 12px;">
        <i class="bi bi-arrow-counterclockwise"></i> Reset
      </button>
      <button type="button" id="btnRefreshPetty" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" style="height: 38px; border-radius: 9px; font-weight: 600; font-size: 12px; padding: 0 12px;">
        <i class="bi bi-arrow-clockwise"></i> Refresh
      </button>
      <button type="button" id="btnExportPdf" class="btn btn-sm fw-bold d-inline-flex align-items-center gap-1" style="height: 38px; border-radius: 9px; background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; font-size: 12px; padding: 0 12px;" title="Export Filtered Data as PDF">
        <i class="bi bi-file-earmark-pdf"></i> PDF
      </button>
      <button type="button" id="btnExportExcel" class="btn btn-sm fw-bold d-inline-flex align-items-center gap-1" style="height: 38px; border-radius: 9px; background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; font-size: 12px; padding: 0 12px;" title="Export Filtered Data as Excel/CSV">
        <i class="bi bi-file-earmark-excel"></i> Excel
      </button>
    </div>
  </div>

  <!-- Collapsible Filter Drawer -->
  <div id="filterDrawer" class="lms-filter-drawer" style="display: none; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 14px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);">
    <div class="row g-3">
      <div class="col-md-2">
        <label for="filter_department" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-building me-1 text-primary"></i> Department</label>
        <select class="form-select form-select-sm no-nx-select" id="filter_department" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Departments</option>
          @foreach($departments as $department)
            <option value="{{ $department->id }}">{{ $department->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label for="filter_expense" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-tag me-1 text-primary"></i> Expense Type</label>
        <select class="form-select form-select-sm no-nx-select" id="filter_expense" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Expenses</option>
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

  <!-- Modern Ledger Table -->
  <div class="lms-table-wrap">
    <div class="table-responsive" style="max-height: calc(100vh - 300px); overflow-y: auto;">
      <table class="table lms-table align-middle m-0" id="pettyCashTable">
        <thead>
          <tr>
            <th class="ps-3" style="width: 130px;">Date</th>
            <th style="min-width: 150px;">Wallet / Department</th>
            <th style="min-width: 180px;">Expense Type</th>
            <th style="width: 130px;">Amount (₹)</th>
            <th style="min-width: 180px;">Remark</th>
            <th style="width: 120px;">Status</th>
            <th class="text-end pe-3" style="width: 110px;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td colspan="7" class="text-center py-5 text-muted">
              <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading petty cash entries...
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Pagination -->
  <div class="mt-3 d-flex justify-content-center">
    <div id="paginationLinks"></div>
  </div>
</div>

<!-- ── Create Entry Modal ── -->
<div class="modal fade proj-modal" id="createEntryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" style="font-size: 15.5px;"><i class="bi bi-plus-circle me-1"></i> Add Petty Cash Entry</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="createEntryForm" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label for="create_department_id" class="form-label">Wallet <span class="text-danger">*</span></label>
              <select class="form-select no-nx-select" name="department_id" id="create_department_id" required>
                <option value="">Select Wallet</option>
                @foreach($departments as $department)
                  <option value="{{ $department->id }}" {{ $department->id == 1 ? 'selected' : '' }}>{{ $department->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label for="create_expense_id" class="form-label">Expense Type <span class="text-danger">*</span></label>
              <select class="form-select no-nx-select" name="expense_id" id="create_expense_id" required>
                <option value="">Select Expense</option>
              </select>
            </div>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-md-5">
              <label for="create_price" class="form-label">Amount (₹) <span class="text-danger">*</span></label>
              <input type="number" step="0.01" min="0" class="form-control" name="price" id="create_price" placeholder="0.00" required>
            </div>
            <div class="col-md-7">
              <label for="create_attachment" class="form-label">Receipt / Attachment</label>
              <input type="file" class="form-control" name="attachment" id="create_attachment" accept=".jpg,.jpeg,.png,.gif,.svg,.pdf">
            </div>
          </div>

          <div>
            <label for="create_remark" class="form-label">Remark</label>
            <textarea class="form-control" name="remark" id="create_remark" rows="2" placeholder="Optional expense details..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-sm text-white fw-bold px-4" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">Save Entry</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ── Edit Entry Modal ── -->
<div class="modal fade proj-modal" id="editEntryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" style="font-size: 15.5px;"><i class="bi bi-pencil-square me-1"></i> Edit Petty Cash Entry</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editEntryForm">
        @csrf
        <input type="hidden" id="edit_entry_id">
        <div class="modal-body">
          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label for="edit_department_id" class="form-label">Wallet <span class="text-danger">*</span></label>
              <select class="form-select no-nx-select" name="department_id" id="edit_department_id" required>
                <option value="">Select Wallet</option>
                @foreach($departments as $department)
                  <option value="{{ $department->id }}">{{ $department->name }}</option>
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

          <div>
            <label for="edit_remark" class="form-label">Remark</label>
            <textarea class="form-control" name="remark" id="edit_remark" rows="2"></textarea>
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

    // Initial Load
    loadData();
    loadStats();
    loadExpenses();

    // Filter Drawer Toggle & Badge
    $('#toggleFilterBtn').on('click', function() {
        $('#filterDrawer').slideToggle(200);
        $(this).toggleClass('active');
    });

    function updateFilterBadge() {
        const count = [
            $('#filter_department').val(),
            $('#filter_expense').val(),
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

    $('#resetFiltersBtn').on('click', function() {
        $('#filter_department, #filter_expense, #filter_status, #filter_month, #filter_from_date, #filter_to_date, #filter_search').val('');
        updateFilterBadge();
        loadData(1);
        loadStats();
    });

    $('#btnRefreshPetty').on('click', function() {
        loadData(1);
        loadStats();
    });

    let searchTimer;
    $('#filter_search').on('input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadData(1), 400);
    });

    $('#filter_department, #filter_expense, #filter_status, #filter_from_date, #filter_to_date, #filter_month').on('change', function() {
        updateFilterBadge();
        loadData(1);
        loadStats();
    });

    function loadStats() {
        const departmentId = $('#filter_department').val();
        $.get("{{ route('petty-cash.stats') }}", { department_id: departmentId }, function(data) {
            $('#stat_opening_balance').text(formatMoney(data.total_opening_balance));
            $('#stat_all_expense').text(formatMoney(data.total_expense));
            $('#stat_remaining_balance').text(formatMoney(data.remaining_balance));
            $('#stat_pending_amount').text(formatMoney(data.total_pending_amount));
            $('#stat_pending_count').text(data.total_pending_count || 0);
        });
    }

    function loadExpenses() {
        $.get("{{ route('petty-cash.fetch-expenses') }}", function(data) {
            let options = '<option value="">Select Expense</option>';
            let filterOptions = '<option value="">All Expenses</option>';

            if (Array.isArray(data)) {
                data.forEach(function(expense) {
                    options += `<option value="${expense.id}" data-price="${expense.price}">${esc(expense.name)}</option>`;
                    filterOptions += `<option value="${expense.id}">${esc(expense.name)}</option>`;
                });
            }

            $('#create_expense_id, #edit_expense_id').html(options);
            $('#filter_expense').html(filterOptions);
        });
    }

    $('#create_expense_id').on('change', function() {
        let price = $(this).find(':selected').data('price');
        if (price !== undefined && price !== '') $('#create_price').val(price);
    });

    $('#edit_expense_id').on('change', function() {
        let price = $(this).find(':selected').data('price');
        if (price !== undefined && price !== '') $('#edit_price').val(price);
    });

    // Create Entry
    $('#createEntryForm').submit(function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        let $btn = $(this).find('button[type="submit"]');
        $btn.prop('disabled', true).text('Saving...');

        $.ajax({
            url: "{{ route('petty-cash.store') }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $btn.prop('disabled', false).text('Save Entry');
                if (response.success) {
                    $('#createEntryModal').modal('hide');
                    $('#createEntryForm')[0].reset();
                    showToast('success', response.message || 'Entry created.');
                    loadData();
                    loadStats();
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false).text('Save Entry');
                showToast('error', xhr.responseJSON?.message || 'Error creating entry');
            }
        });
    });

    // Edit Entry
    $(document).on('click', '.edit-btn', function() {
        $('#edit_entry_id').val($(this).data('id'));
        $('#edit_expense_id').val($(this).data('expense-id'));
        $('#edit_department_id').val($(this).data('department-id'));
        $('#edit_price').val($(this).data('price'));
        $('#edit_remark').val($(this).data('remark') || '');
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
            error: function(xhr) {
                $btn.prop('disabled', false).text('Update Entry');
                showToast('error', xhr.responseJSON?.message || 'Error updating entry');
            }
        });
    });

    // Delete Entry
    window.deleteEntry = function(id) {
        if (!confirm('Are you sure you want to delete this entry?')) return;
        $.ajax({
            url: `/petty-cash/${id}`,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function(res) {
                showToast('success', res.message || 'Entry deleted.');
                loadData();
                loadStats();
            },
            error: function() {
                showToast('error', 'Failed to delete entry.');
            }
        });
    };

    // View Full Remark
    $(document).on('click', '.remark-trigger', function() {
        $('#full_remark_text').text($(this).attr('data-remark') || 'No remark provided.');
        $('#viewRemarkModal').modal('show');
    });

    function loadData(page = 1) {
        let params = {
            page: page,
            search: $('#filter_search').val(),
            expense_id: $('#filter_expense').val(),
            department_id: $('#filter_department').val(),
            status: $('#filter_status').val(),
            from_date: $('#filter_from_date').val(),
            to_date: $('#filter_to_date').val(),
            month: $('#filter_month').val()
        };

        $('#pettyCashTable tbody').html('<tr><td colspan="7" class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading petty cash entries...</td></tr>');

        $.ajax({
            url: "{{ route('petty-cash.fetch') }}",
            data: params,
            success: function(response) {
                let rows = '';
                if (response.data && response.data.length > 0) {
                    response.data.forEach(item => {
                        let statusBadge = item.is_approved == 1
                            ? '<span class="badge" style="background:#ECFDF5; color:#047857; border:1px solid #A7F3D0; font-weight:700; border-radius:999px;">Approved</span>'
                            : '<span class="badge" style="background:#FFFBEB; color:#B45309; border:1px solid #FDE68A; font-weight:700; border-radius:999px;">Pending</span>';

                        let date = new Date(item.created_at).toLocaleDateString('en-GB', {
                            day: '2-digit', month: 'short', year: 'numeric'
                        });

                        let attachmentIcon = item.attachment
                            ? `<a href="/storage/${item.attachment}" target="_blank" class="badge text-decoration-none ms-1" style="background:#EFF6FF; color:#1D74F9; border:1px solid #DBEAFE;" title="View Receipt"><i class="bi bi-paperclip"></i></a>`
                            : '';

                        let remarkHtml = '<span class="text-muted">—</span>';
                        if (item.remark) {
                            let preview = item.remark.length > 36 ? item.remark.substring(0, 36) + '...' : item.remark;
                            remarkHtml = item.remark.length > 36
                                ? `<span class="remark-trigger" data-remark="${esc(item.remark)}" title="Click to read full remark">${esc(preview)}</span>`
                                : `<span class="text-secondary">${esc(item.remark)}</span>`;
                        }

                        let actionsHtml = item.is_approved == 0
                            ? `<div class="d-inline-flex align-items-center gap-1">
                                 <button type="button" class="proj-act-btn is-edit edit-btn"
                                   data-id="${item.id}"
                                   data-expense-id="${item.expense_id}"
                                   data-department-id="${item.department_id}"
                                   data-price="${item.price}"
                                   data-remark="${esc(item.remark || '')}"
                                   title="Edit Entry"><i class="bi bi-pencil"></i></button>
                                 <button type="button" class="proj-act-btn is-delete" onclick="deleteEntry(${item.id})" title="Delete Entry"><i class="bi bi-trash"></i></button>
                               </div>`
                            : '<span class="text-muted" style="font-size: 12px;" title="Approved entries are locked"><i class="bi bi-lock-fill"></i></span>';

                        rows += `
                          <tr>
                            <td class="ps-3 fw-semibold text-secondary" style="font-size: 12.5px;">${date}</td>
                            <td><span class="badge" style="background:#F8FAFC; color:#334155; border:1px solid #E2E8F0; font-weight:700;">${esc(item.department ? item.department.name : '—')}</span></td>
                            <td><span class="fw-bold text-dark" style="font-size: 13px;">${esc(item.expense ? item.expense.name : 'N/A')}</span>${attachmentIcon}</td>
                            <td class="fw-bold text-dark" style="font-size: 13px;">₹${formatMoney(item.price)}</td>
                            <td style="font-size: 12.5px;">${remarkHtml}</td>
                            <td>${statusBadge}</td>
                            <td class="text-end pe-3">${actionsHtml}</td>
                          </tr>
                        `;
                    });
                } else {
                    rows = '<tr><td colspan="7" class="text-center py-5 text-muted"><i class="bi bi-wallet2 fs-3 d-block mb-2"></i>No petty cash entries found.</td></tr>';
                }
                $('#pettyCashTable tbody').html(rows);

                let links = '';
                if (response.links && response.last_page > 1) {
                    response.links.forEach(link => {
                        let activeClass = link.active ? 'active' : '';
                        let disabledClass = link.url ? '' : 'disabled';
                        let label = link.label.replace('&laquo;', '«').replace('&raquo;', '»');
                        let style = `border-radius: 6px; margin: 0 2px; font-weight: 600; font-size: 12px; color: ${link.active ? '#fff' : '#475569'}; background: ${link.active ? 'linear-gradient(135deg, #1D74F9 0%, #A811F7 100%)' : '#fff'}; border-color: ${link.active ? 'transparent' : '#E2E8F0'};`;
                        if (link.url) {
                            let targetPage = link.url.split('page=')[1];
                            links += `<li class="page-item ${activeClass}"><a class="page-link" style="${style}" href="#" onclick="loadData(${targetPage}); return false;">${label}</a></li>`;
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
                $('#pettyCashTable tbody').html('<tr><td colspan="7" class="text-center py-4 text-danger">Failed to load petty cash entries.</td></tr>');
            }
        });
    }

    function getFilterParams() {
        return {
            search: $('#filter_search').val(),
            expense_id: $('#filter_expense').val(),
            department_id: $('#filter_department').val(),
            status: $('#filter_status').val(),
            from_date: $('#filter_from_date').val(),
            to_date: $('#filter_to_date').val(),
            month: $('#filter_month').val()
        };
    }

    $('#btnExportExcel').on('click', function() {
        window.location.href = "{{ route('petty-cash.export-excel') }}?" + $.param(getFilterParams());
    });

    $('#btnExportPdf').on('click', function() {
        window.location.href = "{{ route('petty-cash.export-pdf') }}?" + $.param(getFilterParams());
    });

    window.loadData = loadData;
});
</script>
@endpush
