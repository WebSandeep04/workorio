@extends('layouts.app')

@section('title', 'Asset Management')
@section('page_title', 'Asset Management')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  .asset-workspace,
  .lms-top-bar,
  .modal {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
  }

  .asset-workspace {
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

  /* ── Avatars & Soft Status Pills ── */
  .emp-avatar {
    width: 30px;
    height: 30px;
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
    text-transform: capitalize;
  }
  .soft-pill.is-success { background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; }
  .soft-pill.is-primary { background: #EFF6FF; color: #1D74F9; border: 1px solid #DBEAFE; }
  .soft-pill.is-warning { background: #FFFBEB; color: #D97706; border: 1px solid #FDE68A; }
  .soft-pill.is-danger  { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }
  .soft-pill.is-muted   { background: #F1F5F9; color: #475569; border: 1px solid #E2E8F0; }

  /* ── Category Inventory Cards ── */
  .asset-cat-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 12px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
  }
  .asset-cat-btn {
    background: #F8FAFC !important;
    color: #0F172A !important;
    font-size: 13.5px;
    font-weight: 700;
    padding: 12px 16px;
    box-shadow: none !important;
    border-bottom: 1px solid #E2E8F0;
  }
  .asset-cat-btn.collapsed {
    border-bottom: none;
  }
  .asset-cat-btn:focus {
    box-shadow: none !important;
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
  .proj-act-btn.is-assign {
    color: #7C3AED;
    background: #FAF5FF;
    border-color: #E9D5FF;
  }
  .proj-act-btn.is-assign:hover { background: #7C3AED; color: #FFFFFF; }
  .proj-act-btn.is-edit {
    color: #1D74F9;
    background: #EFF6FF;
    border-color: #DBEAFE;
  }
  .proj-act-btn.is-edit:hover { background: #1D74F9; color: #FFFFFF; }
  .proj-act-btn.is-history {
    color: #0284C7;
    background: #F0F9FF;
    border-color: #BAE6FD;
  }
  .proj-act-btn.is-history:hover { background: #0284C7; color: #FFFFFF; }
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
<div class="container-fluid asset-workspace">
  <div id="alertBox"></div>

  <!-- Workspace Breadcrumb & Header Bar -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / Workforce</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #0F172A; font-size: 12px; font-weight: 700;">Asset Management</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Asset</span>
        <span>Management</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Manage company inventory, employee allocations, return schedules, and assignment history.</p>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <!-- Segmented View Switcher -->
      <div class="lms-ws-tabs" id="assetViewTabs">
        <button type="button" class="lms-ws-tab active" data-mode="assets">
          <i class="bi bi-grid"></i>
          <span>Assets Inventory</span>
        </button>
        <button type="button" class="lms-ws-tab" data-mode="user_view">
          <i class="bi bi-people"></i>
          <span>By Employee</span>
        </button>
        <button type="button" class="lms-ws-tab" data-mode="assignments">
          <i class="bi bi-arrow-left-right"></i>
          <span>Assignments</span>
        </button>
      </div>

      <button type="button" class="btn btn-sm btn-light border fw-bold d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#createAssignmentModal" style="height: 36px; border-radius: 8px; padding: 0 13px; font-size: 12.5px; color: #1E293B; white-space: nowrap;">
        <i class="bi bi-person-plus text-primary"></i> Assign Asset
      </button>

      <button type="button" class="btn btn-sm text-white fw-bold d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#createAssetModal" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px; height: 36px; padding: 0 15px; font-size: 12.5px; box-shadow: 0 4px 12px rgba(29, 116, 249, 0.25); white-space: nowrap;">
        <i class="bi bi-plus-lg"></i> Add Asset
      </button>
    </div>
  </div>

  <!-- Live Interactive KPI Summary Row -->
  <div class="sm-kpi-row">
    <div class="sm-kpi-card" id="kpiCardTotal" onclick="handleKpiClick('total', this)">
      <div class="sm-kpi-icon" style="background: #EFF6FF; color: #1D74F9;">
        <i class="bi bi-box-seam"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Assets</div>
        <div style="font-size: 22px; font-weight: 800; color: #0F172A; line-height: 1.2;" id="totalAssets">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Inventory catalog size</div>
      </div>
    </div>

    <div class="sm-kpi-card" id="kpiCardAvailable" onclick="handleKpiClick('available', this)">
      <div class="sm-kpi-icon" style="background: #ECFDF5; color: #059669;">
        <i class="bi bi-check-circle-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Available</div>
        <div style="font-size: 22px; font-weight: 800; color: #059669; line-height: 1.2;" id="availableAssets">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Ready for allocation</div>
      </div>
    </div>

    <div class="sm-kpi-card" id="kpiCardAssigned" onclick="handleKpiClick('assigned', this)">
      <div class="sm-kpi-icon" style="background: #FAF5FF; color: #7C3AED;">
        <i class="bi bi-person-check-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Assigned</div>
        <div style="font-size: 22px; font-weight: 800; color: #7C3AED; line-height: 1.2;" id="assignedAssets">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Active employee allocations</div>
      </div>
    </div>

    <div class="sm-kpi-card" id="kpiCardReturnDue" onclick="handleKpiClick('overdue', this)">
      <div class="sm-kpi-icon" style="background: #FEF2F2; color: #DC2626;">
        <i class="bi bi-exclamation-triangle-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Return Due</div>
        <div style="font-size: 22px; font-weight: 800; color: #DC2626; line-height: 1.2;" id="returnDue">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Past expected return date</div>
      </div>
    </div>
  </div>

  <!-- Search & Control Toolbar -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="search" placeholder="Search by asset tag, name, category, supplier, or employee..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none;">
      </div>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <button type="button" id="btnToggleAccordions" class="btn btn-sm btn-light border d-inline-flex align-items-center gap-1" style="height: 38px; border-radius: 9px; font-size: 12px; font-weight: 600; color: #475569; padding: 0 12px;">
        <i class="bi bi-arrows-expand"></i> <span>Expand All</span>
      </button>
      <button type="button" id="toggleFilterBtn" class="lms-btn-filter" style="display: inline-flex; align-items: center; gap: 6px; height: 38px; padding: 0 14px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-size: 13px; font-weight: 600; cursor: pointer;">
        <i class="bi bi-sliders2"></i> Filters
        <span id="filterCountBadge" style="display: none; padding: 1px 6px; font-size: 10px; border-radius: 10px; background: #1D74F9; color: #fff; font-weight: 700;">0</span>
      </button>
      <button type="button" id="resetFiltersBtn" class="btn btn-sm btn-light border" style="height: 38px; border-radius: 9px; font-size: 12px; font-weight: 600; color: #64748B; padding: 0 12px;">
        <i class="bi bi-arrow-counterclockwise"></i> Reset
      </button>
      <button type="button" id="btnRefreshAssets" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" style="height: 38px; border-radius: 9px; font-weight: 600; font-size: 12px; padding: 0 12px;">
        <i class="bi bi-arrow-clockwise"></i> Refresh
      </button>
    </div>
  </div>

  <!-- Collapsible Filter Drawer -->
  <div id="filterDrawer" class="lms-filter-drawer" style="display: none; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 14px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);">
    <div class="row g-3">
      <div class="col-md-3">
        <label for="filter_employee_id" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-person me-1 text-primary"></i> Employee</label>
        <select class="form-select form-select-sm no-nx-select" id="filter_employee_id" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Employees</option>
          @foreach($employees as $employee)
            <option value="{{ $employee->id }}">{{ $employee->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label for="filter_category_id" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-tags me-1 text-primary"></i> Category</label>
        <select class="form-select form-select-sm no-nx-select" id="filter_category_id" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Categories</option>
          @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label for="filter_status" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-funnel me-1 text-primary"></i> Status</label>
        <select class="form-select form-select-sm no-nx-select" id="filter_status" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Status</option>
          <option value="Available">Available</option>
          <option value="assigned">Assigned</option>
          <option value="returned">Returned</option>
          <option value="overdue">Overdue Return</option>
          @php
            $builtInStatuses = ['available', 'assigned', 'returned', 'overdue'];
          @endphp
          @foreach($statuses as $st)
            @if(!in_array(strtolower($st->name), $builtInStatuses))
              <option value="{{ $st->name }}">{{ $st->name }}</option>
            @endif
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label for="filter_from_date" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-calendar-event me-1 text-primary"></i> Assigned From</label>
        <input type="date" class="form-control form-control-sm" id="filter_from_date" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
      </div>
      <div class="col-md-2">
        <label for="filter_to_date" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-calendar-check me-1 text-primary"></i> Assigned To</label>
        <input type="date" class="form-control form-control-sm" id="filter_to_date" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
      </div>
    </div>
  </div>

  <!-- 1. Assets Inventory (Category Accordion) -->
  <div id="assetsListTableContainer">
    <div id="assetCategoryAccordion">
      <div class="bg-white border rounded-3 text-center py-5 text-muted">
        <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading assets inventory...
      </div>
    </div>
  </div>

  <!-- 2. By Employee Table -->
  <div class="lms-table-wrap" id="assignmentsByUserTableContainer" style="display:none;">
    <div class="table-responsive" style="max-height: calc(100vh - 330px); overflow-y: auto;">
      <table class="table lms-table align-middle m-0" id="assignmentsByUserTable">
        <thead>
          <tr>
            <th class="ps-3" style="min-width: 220px;">Employee</th>
            <th style="width: 150px;">Employee Code</th>
            <th class="text-center" style="width: 170px;">Assigned Assets</th>
            <th class="text-end pe-3" style="width: 140px;">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td colspan="4" class="text-center py-5 text-muted">
              <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading employee allocations...
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- 3. Assignments Table -->
  <div class="lms-table-wrap" id="assignmentsTableContainer" style="display:none;">
    <div class="table-responsive" style="max-height: calc(100vh - 330px); overflow-y: auto;">
      <table class="table lms-table align-middle m-0" id="assignmentsTable">
        <thead>
          <tr>
            <th class="ps-3" style="min-width: 210px;">Asset</th>
            <th style="min-width: 190px;">Assigned To</th>
            <th style="width: 130px;">Assigned Date</th>
            <th style="width: 170px;">Expected / Return Date</th>
            <th style="width: 115px;">Status</th>
            <th class="text-end pe-3" style="width: 105px;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td colspan="6" class="text-center py-5 text-muted">
              <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading assignments...
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Pagination Footer -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 px-1">
    <div class="text-muted small" id="assignmentRangeInfo">Showing 0-0 of 0 entries</div>
    <ul class="pagination mb-0" id="paginationLinks"></ul>
  </div>
</div>

<!-- 1. Assign Asset Modal -->
<div class="modal fade proj-modal" id="createAssignmentModal" tabindex="-1" aria-labelledby="createAssignmentModalLabel" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold mb-0" id="createAssignmentModalLabel"><i class="bi bi-person-plus me-2"></i>Assign Asset</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="createAssignmentForm">
        @csrf
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label for="category_id" class="form-label">Asset Category <span class="text-danger">*</span></label>
              <select class="form-select no-nx-select" id="category_id" required>
                <option value="">Select Category</option>
                @foreach($categories as $category)
                  <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6">
              <label for="asset_id" class="form-label">Asset <span class="text-danger">*</span></label>
              <select class="form-select no-nx-select" id="asset_id" name="asset_id" required disabled>
                <option value="">Select Category First</option>
              </select>
            </div>

            <div class="col-md-6">
              <label for="employee_id" class="form-label">Employee <span class="text-danger">*</span></label>
              <select class="form-select no-nx-select" id="employee_id" name="employee_id" required>
                <option value="">Select Employee</option>
                @foreach($employees as $employee)
                  <option value="{{ $employee->id }}">{{ $employee->name }}{{ $employee->employee_code ? ' (' . $employee->employee_code . ')' : '' }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6">
              <label for="assigned_date" class="form-label">Assigned Date <span class="text-danger">*</span></label>
              <input type="date" class="form-control" id="assigned_date" name="assigned_date" required value="{{ date('Y-m-d') }}">
            </div>

            <div class="col-md-6">
              <label for="return_date" class="form-label">Expected Return Date</label>
              <input type="date" class="form-control" id="return_date" name="return_date">
            </div>

            <div class="col-12">
              <label for="description" class="form-label">Description / Notes</label>
              <textarea class="form-control" id="description" name="description" rows="2" placeholder="Optional handover notes or accessories..."></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Cancel</button>
          <button type="submit" class="btn btn-sm text-white fw-bold px-4" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">
            <i class="bi bi-check-circle me-1"></i> Assign Asset
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- 2. Create Asset Modal -->
<div class="modal fade proj-modal" id="createAssetModal" tabindex="-1" aria-labelledby="createAssetModalLabel" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold mb-0" id="createAssetModalLabel"><i class="bi bi-box-seam me-2"></i>Add New Asset</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="createAssetForm">
        @csrf
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label for="create_asset_tag" class="form-label">Asset ID / Tag <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="create_asset_tag" name="asset_id" required placeholder="e.g. LP-001">
            </div>
            <div class="col-md-6">
              <label for="create_asset_name" class="form-label">Asset Name</label>
              <input type="text" class="form-control" id="create_asset_name" name="name" placeholder="e.g. MacBook Pro 14 (optional)">
            </div>
            <div class="col-md-6">
              <label for="create_asset_category_id" class="form-label">Category <span class="text-danger">*</span></label>
              <select class="form-select no-nx-select" id="create_asset_category_id" name="asset_category_id" required>
                <option value="">Select Category</option>
                @foreach($categories as $category)
                  <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label for="create_asset_type_id" class="form-label">Asset Type</label>
              <select class="form-select no-nx-select" id="create_asset_type_id" name="asset_type_id">
                <option value="">Select Type</option>
                @foreach($assetTypes as $type)
                  <option value="{{ $type->id }}">{{ $type->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label for="create_asset_supplier_id" class="form-label">Supplier</label>
              <select class="form-select no-nx-select" id="create_asset_supplier_id" name="supplier_id">
                <option value="">Select Supplier</option>
                @foreach($suppliers as $supplier)
                  <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label for="create_asset_status" class="form-label">Status <span class="text-danger">*</span></label>
              <select class="form-select no-nx-select" id="create_asset_status" name="status" required>
                <option value="">Select Status</option>
                @if($statuses->count() > 0)
                  @foreach($statuses as $status)
                    <option value="{{ $status->name }}">{{ $status->name }}</option>
                  @endforeach
                @else
                  <option value="Available" selected>Available</option>
                  <option value="Assigned">Assigned</option>
                  <option value="In Repair">In Repair</option>
                  <option value="Retired">Retired</option>
                @endif
              </select>
            </div>
            <div class="col-12">
              <label for="create_asset_remark" class="form-label">Remark</label>
              <textarea class="form-control" id="create_asset_remark" name="remark" rows="2" placeholder="Optional remark, warranty, or serial notes..."></textarea>
            </div>
          </div>

          <div class="mt-3 pt-3 border-top" id="new_asset_custom_fields_section" style="display:none;">
            <h6 class="fw-bold text-primary mb-2" style="font-size: 12.5px;"><i class="bi bi-sliders me-1"></i> Category Specific Fields</h6>
            <div id="new_asset_custom_fields_container" class="row g-3"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Cancel</button>
          <button type="submit" class="btn btn-sm text-white fw-bold px-4" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">
            <i class="bi bi-check-circle me-1"></i> Save Asset
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- 3. Edit Asset Modal -->
<div class="modal fade proj-modal" id="editAssetModal" tabindex="-1" aria-labelledby="editAssetModalLabel" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold mb-0" id="editAssetModalLabel"><i class="bi bi-pencil-square me-2"></i>Edit Asset</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editAssetForm">
        @csrf
        <input type="hidden" id="edit_asset_pk">
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label for="edit_asset_tag" class="form-label">Asset ID / Tag <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="edit_asset_tag" name="asset_id" required>
            </div>
            <div class="col-md-6">
              <label for="edit_asset_name_field" class="form-label">Asset Name</label>
              <input type="text" class="form-control" id="edit_asset_name_field" name="name" placeholder="Optional display name">
            </div>
            <div class="col-md-6">
              <label for="edit_asset_cat_id" class="form-label">Category <span class="text-danger">*</span></label>
              <select class="form-select no-nx-select" id="edit_asset_cat_id" name="asset_category_id" required>
                <option value="">Select Category</option>
                @foreach($categories as $category)
                  <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label for="edit_asset_type_id" class="form-label">Asset Type</label>
              <select class="form-select no-nx-select" id="edit_asset_type_id" name="asset_type_id">
                <option value="">Select Type</option>
                @foreach($assetTypes as $type)
                  <option value="{{ $type->id }}">{{ $type->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label for="edit_asset_supplier_id" class="form-label">Supplier</label>
              <select class="form-select no-nx-select" id="edit_asset_supplier_id" name="supplier_id">
                <option value="">Select Supplier</option>
                @foreach($suppliers as $supplier)
                  <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label for="edit_asset_status_field" class="form-label">Status <span class="text-danger">*</span></label>
              <select class="form-select no-nx-select" id="edit_asset_status_field" name="status" required>
                <option value="">Select Status</option>
                @if($statuses->count() > 0)
                  @foreach($statuses as $status)
                    <option value="{{ $status->name }}">{{ $status->name }}</option>
                  @endforeach
                @else
                  <option value="Available">Available</option>
                  <option value="Assigned">Assigned</option>
                  <option value="In Repair">In Repair</option>
                  <option value="Retired">Retired</option>
                @endif
              </select>
            </div>
            <div class="col-12">
              <label for="edit_asset_remark_field" class="form-label">Remark</label>
              <textarea class="form-control" id="edit_asset_remark_field" name="remark" rows="2"></textarea>
            </div>
          </div>

          <div class="mt-3 pt-3 border-top" id="edit_asset_custom_fields_section" style="display:none;">
            <h6 class="fw-bold text-primary mb-2" style="font-size: 12.5px;"><i class="bi bi-sliders me-1"></i> Category Specific Fields</h6>
            <div id="edit_asset_custom_fields_container" class="row g-3"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Cancel</button>
          <button type="submit" class="btn btn-sm text-white fw-bold px-4" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">
            <i class="bi bi-check-circle me-1"></i> Update Asset
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- 4. Edit Assignment Modal -->
<div class="modal fade proj-modal" id="editAssignmentModal" tabindex="-1" aria-labelledby="editAssignmentModalLabel" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold mb-0" id="editAssignmentModalLabel"><i class="bi bi-pencil-square me-2"></i>Edit Assignment</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editAssignmentForm">
        @csrf
        <input type="hidden" id="edit_id">
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Asset</label>
              <input type="text" class="form-control bg-white" id="edit_asset_name" disabled readonly>
            </div>

            <div class="col-md-6">
              <label for="edit_employee_id" class="form-label">Employee</label>
              <select class="form-select no-nx-select" id="edit_employee_id" name="employee_id">
                <option value="">-- Unassign / Return to Inventory --</option>
                @foreach($employees as $employee)
                  <option value="{{ $employee->id }}">{{ $employee->name }}{{ $employee->employee_code ? ' (' . $employee->employee_code . ')' : '' }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6">
              <label for="edit_status" class="form-label">Status <span class="text-danger">*</span></label>
              <select class="form-select no-nx-select" id="edit_status" name="status" required>
                <option value="assigned">Assigned</option>
                <option value="returned">Returned</option>
              </select>
            </div>

            <div class="col-md-6">
              <label for="edit_return_date" class="form-label">Expected / Actual Return Date</label>
              <input type="date" class="form-control" id="edit_return_date" name="return_date">
            </div>

            <div class="col-12">
              <label for="edit_description" class="form-label">Description</label>
              <textarea class="form-control" id="edit_description" name="description" rows="2"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Cancel</button>
          <button type="submit" class="btn btn-sm text-white fw-bold px-4" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">
            <i class="bi bi-check-circle me-1"></i> Update Assignment
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- 5. User Assets Modal -->
<div class="modal fade proj-modal" id="userAssetsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold mb-0"><i class="bi bi-person-badge me-2"></i>Assigned Assets: <span id="userAssetsModalName"></span></h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-3">
        <div class="lms-table-wrap">
          <div class="table-responsive">
            <table class="table lms-table align-middle m-0" id="userAssetsModalTable">
              <thead>
                <tr>
                  <th class="ps-3">Asset</th>
                  <th>Asset Tag</th>
                  <th>Category</th>
                  <th>Assigned Date</th>
                  <th>Return Date</th>
                  <th class="pe-3">Status</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- 6. Asset History Modal -->
<div class="modal fade proj-modal" id="assetHistoryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold mb-0"><i class="bi bi-clock-history me-2"></i>Asset Assignment History</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-3">
        <div class="lms-table-wrap">
          <div class="table-responsive">
            <table class="table lms-table align-middle m-0" id="assetHistoryTable">
              <thead>
                <tr>
                  <th class="ps-3" style="width: 15%">Type</th>
                  <th style="width: 20%">Date</th>
                  <th style="width: 30%">Employee / Details</th>
                  <th style="width: 20%">Return Date</th>
                  <th class="pe-3" style="width: 15%">Status</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>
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
const allCategories = @json($categories);
let currentMode = 'assets';
let allExpanded = false;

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

function getAssetStatusPill(status) {
    const s = (status || 'Available').trim();
    const low = s.toLowerCase();
    let cls = 'is-muted';
    if (low === 'available' || low === 'returned' || low === 'in stock' || low === 'good') cls = 'is-success';
    else if (low === 'assigned') cls = 'is-primary';
    else if (low.includes('repair') || low.includes('maint') || low.includes('pending')) cls = 'is-warning';
    else if (low === 'retired' || low === 'lost' || low === 'damaged' || low === 'disposed' || low === 'overdue') cls = 'is-danger';
    return `<span class="soft-pill ${cls}">${escapeHtml(s)}</span>`;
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

function updateFilterBadge() {
    let count = 0;
    if ($('#filter_employee_id').val()) count++;
    if ($('#filter_category_id').val()) count++;
    if ($('#filter_status').val()) count++;
    if ($('#filter_from_date').val()) count++;
    if ($('#filter_to_date').val()) count++;
    if (count > 0) {
        $('#filterCountBadge').text(count).show();
    } else {
        $('#filterCountBadge').hide();
    }
}

function updateRangeInfo(from, to, total) {
    const totalValue = Number(total) || 0;
    const startValue = totalValue > 0 ? (Number(from) || 1) : 0;
    const endValue = Number(to) || 0;
    $('#assignmentRangeInfo').text(`Showing ${startValue}-${endValue} of ${totalValue} entries`);
}

function buildSimplePagination($container, current, last) {
    $container.empty();
    if (!last || last <= 1) return;
    $container.append(`
        <li class="page-item ${current === 1 ? 'disabled' : ''}">
            <a class="page-link" href="#" data-page="${Math.max(1, current - 1)}">&laquo; Prev</a>
        </li>
        <li class="page-item active"><span class="page-link">${current} / ${last}</span></li>
        <li class="page-item ${current === last ? 'disabled' : ''}">
            <a class="page-link" href="#" data-page="${Math.min(last, current + 1)}">Next &raquo;</a>
        </li>
    `);
}

function buildFilterParams(page = 1) {
    const params = { page: page };
    const search = ($('#search').val() || '').trim();
    const emp = $('#filter_employee_id').val();
    const cat = $('#filter_category_id').val();
    const st = $('#filter_status').val();
    const from = $('#filter_from_date').val();
    const to = $('#filter_to_date').val();

    if (search) params.search = search;
    if (emp) params.employee_id = emp;
    if (cat) params.category_id = cat;
    if (st) params.status = st;
    if (from) params.from_date = from;
    if (to) params.to_date = to;
    return params;
}

function loadStats() {
    const params = {};
    if ($('#filter_category_id').val()) params.category_id = $('#filter_category_id').val();
    if ($('#filter_employee_id').val()) params.employee_id = $('#filter_employee_id').val();
    if ($('#filter_from_date').val()) params.from_date = $('#filter_from_date').val();
    if ($('#filter_to_date').val()) params.to_date = $('#filter_to_date').val();

    $.get("{{ route('asset-management.stats') }}", params, function(data) {
        $('#totalAssets').text(data.total_assets || 0);
        $('#availableAssets').text(data.available_assets || 0);
        $('#assignedAssets').text(data.assigned_assets || 0);
        $('#returnDue').text(data.return_due || 0);
    });
}

function switchViewMode(mode, preserveKpiHighlight = false) {
    currentMode = mode;
    $('#assetViewTabs .lms-ws-tab').removeClass('active');
    $(`#assetViewTabs .lms-ws-tab[data-mode="${mode}"]`).addClass('active');

    if (!preserveKpiHighlight) {
        $('.sm-kpi-card').removeClass('is-active');
    }

    $('#assetsListTableContainer, #assignmentsByUserTableContainer, #assignmentsTableContainer').hide();
    if (mode === 'assets') {
        $('#assetsListTableContainer').show();
        $('#btnToggleAccordions').show();
        loadAssetsList(1);
    } else if (mode === 'user_view') {
        $('#assignmentsByUserTableContainer').show();
        $('#btnToggleAccordions').hide();
        loadAssignmentsByUser(1);
    } else {
        $('#assignmentsTableContainer').show();
        $('#btnToggleAccordions').hide();
        loadAssignments(1);
    }
}

window.handleKpiClick = function(kind, el) {
    $('.sm-kpi-card').removeClass('is-active');
    if (el) $(el).addClass('is-active');

    if (kind === 'total') {
        $('#filter_status').val('');
        updateFilterBadge();
        switchViewMode('assets', true);
    } else if (kind === 'available') {
        $('#filter_status').val('Available');
        updateFilterBadge();
        switchViewMode('assets', true);
    } else if (kind === 'assigned') {
        $('#filter_status').val('assigned');
        updateFilterBadge();
        switchViewMode('assignments', true);
    } else if (kind === 'overdue') {
        $('#filter_status').val('overdue');
        updateFilterBadge();
        switchViewMode('assignments', true);
    }
};

function reloadCurrentView(page = 1) {
    if (currentMode === 'assignments') loadAssignments(page);
    else if (currentMode === 'user_view') loadAssignmentsByUser(page);
    else loadAssetsList(page);
}

function loadAssetsList(page = 1) {
    const $accordion = $('#assetCategoryAccordion');
    $accordion.html('<div class="bg-white border rounded-3 text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading assets inventory...</div>');

    const params = buildFilterParams(page);
    params.per_page = 'all';

    $.get("{{ route('assets.fetch') }}", params, function(data) {
        if (!data.data || data.data.length === 0) {
            $accordion.html('<div class="bg-white border rounded-3 text-center py-5 text-muted"><i class="bi bi-inbox fs-3 d-block mb-2"></i><div class="fw-bold text-dark">No Assets Found</div><div class="small">Add a new asset or adjust your filters.</div></div>');
            $('#paginationLinks').empty();
            updateRangeInfo(0, 0, 0);
            return;
        }

        const grouped = {};
        data.data.forEach(asset => {
            const catId = asset.asset_category_id || 0;
            if (!grouped[catId]) grouped[catId] = [];
            grouped[catId].push(asset);
        });

        $accordion.empty();
        allExpanded = false;
        $('#btnToggleAccordions i').attr('class', 'bi bi-arrows-expand');
        $('#btnToggleAccordions span').text('Expand All');

        Object.keys(grouped).forEach((catId, index) => {
            const assets = grouped[catId];
            const category = allCategories.find(c => String(c.id) === String(catId)) || { name: 'Uncategorized', fields: [] };
            const fields = category.fields || [];
            const accordionId = `cat_collapse_${catId}`;
            const isFirst = index === 0;

            const rowsHtml = assets.map(asset => {
                const displayName = asset.name && asset.name !== asset.asset_id ? escapeHtml(asset.name) : '';
                const remarkHtml = asset.remark ? `<div class="text-muted text-truncate" style="max-width: 220px; font-size: 11px;">${escapeHtml(asset.remark)}</div>` : '';
                const typeName = asset.asset_type ? asset.asset_type.name : '-';
                const supplierName = asset.supplier ? asset.supplier.name : '-';
                const emp = asset.current_assignment && asset.current_assignment.employee ? asset.current_assignment.employee : null;

                const assignedHtml = emp
                    ? `<div class="d-flex align-items-center gap-2"><span class="emp-avatar">${getInitials(emp.name)}</span><span class="fw-semibold text-dark" style="font-size: 12.5px;">${escapeHtml(emp.name)}</span></div>`
                    : '<span class="text-muted small">Unassigned</span>';

                const customFieldCells = fields.map(f => {
                    const val = (asset.custom_fields_data && asset.custom_fields_data[f.name]) ? asset.custom_fields_data[f.name] : '-';
                    return `<td>${escapeHtml(val)}</td>`;
                }).join('');

                return `
                    <tr>
                        <td class="ps-3">
                            <div class="fw-bold text-dark" style="font-size: 13px;">${escapeHtml(asset.asset_id)}</div>
                            ${displayName ? `<div class="text-secondary fw-semibold" style="font-size: 11.5px;">${displayName}</div>` : ''}
                            ${remarkHtml}
                        </td>
                        <td>
                            <div style="font-size: 12.5px; font-weight: 600; color: #334155;">${escapeHtml(typeName)}</div>
                            <div class="text-muted" style="font-size: 11px;">${escapeHtml(supplierName)}</div>
                        </td>
                        ${customFieldCells}
                        <td>${getAssetStatusPill(asset.status)}</td>
                        <td>${assignedHtml}</td>
                        <td class="text-end pe-3">
                            <div class="d-inline-flex gap-1">
                                <button type="button" class="proj-act-btn is-assign assignAssetBtn" data-id="${asset.id}" data-cat-id="${asset.asset_category_id}" title="${(asset.status || '').toLowerCase() === 'assigned' ? 'Reassign' : 'Assign'}">
                                    <i class="bi ${(asset.status || '').toLowerCase() === 'assigned' ? 'bi-person-gear' : 'bi-person-plus'}"></i>
                                </button>
                                <button type="button" class="proj-act-btn is-edit editAssetBtn" data-id="${asset.id}" title="Edit Asset">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button type="button" class="proj-act-btn is-history historyAssetBtn" data-id="${asset.id}" title="Assignment History">
                                    <i class="bi bi-clock-history"></i>
                                </button>
                                <button type="button" class="proj-act-btn is-delete deleteAssetBtn" data-id="${asset.id}" title="Delete Asset">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');

            const itemHtml = `
                <div class="asset-cat-card">
                    <h2 class="accordion-header" id="heading_${catId}">
                        <button class="accordion-button asset-cat-btn ${isFirst ? '' : 'collapsed'}" type="button" data-bs-toggle="collapse" data-bs-target="#${accordionId}" aria-expanded="${isFirst ? 'true' : 'false'}">
                            <span class="d-inline-flex align-items-center justify-content-center me-2" style="width: 28px; height: 28px; border-radius: 7px; background: #EFF6FF; color: #1D74F9; border: 1px solid #DBEAFE; font-size: 13px;">
                                <i class="bi bi-folder2-open"></i>
                            </span>
                            <span>${escapeHtml(category.name)}</span>
                            <span class="badge ms-2" style="background: #EFF6FF; color: #1D74F9; font-weight: 700; font-size: 11px; border-radius: 999px; padding: 4px 9px;">${assets.length} ${assets.length === 1 ? 'Asset' : 'Assets'}</span>
                        </button>
                    </h2>
                    <div id="${accordionId}" class="accordion-collapse collapse ${isFirst ? 'show' : ''}">
                        <div class="table-responsive">
                            <table class="table lms-table align-middle m-0">
                                <thead>
                                    <tr>
                                        <th class="ps-3" style="min-width: 170px;">Asset Tag & Name</th>
                                        <th style="min-width: 150px;">Type & Supplier</th>
                                        ${fields.map(f => `<th>${escapeHtml(f.name)}</th>`).join('')}
                                        <th style="width: 115px;">Status</th>
                                        <th style="min-width: 170px;">Assigned To</th>
                                        <th class="text-end pe-3" style="width: 135px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>${rowsHtml}</tbody>
                            </table>
                        </div>
                    </div>
                </div>
            `;
            $accordion.append(itemHtml);
        });

        $('#paginationLinks').empty();
        updateRangeInfo(data.from || 1, data.to || data.total, data.total);
    }).fail(function() {
        $accordion.html('<div class="bg-white border rounded-3 text-center py-5 text-danger">Failed to load assets inventory.</div>');
    });
}

function loadAssignmentsByUser(page = 1) {
    const $tbody = $('#assignmentsByUserTable tbody');
    $tbody.html('<tr><td colspan="4" class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading employee allocations...</td></tr>');

    const params = buildFilterParams(page);
    params.group_by = 'user';

    $.get("{{ route('asset-management.fetch') }}", params, function(data) {
        if (!data.data || data.data.length === 0) {
            $tbody.html('<tr><td colspan="4" class="text-center py-5 text-muted">No active employee assignments found.</td></tr>');
            $('#paginationLinks').empty();
            updateRangeInfo(0, 0, 0);
            return;
        }

        let rows = '';
        data.data.forEach(item => {
            const empName = item.employee ? item.employee.name : 'Unknown';
            const empCode = item.employee ? (item.employee.employee_code || '-') : '-';
            rows += `
                <tr>
                    <td class="ps-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="emp-avatar">${getInitials(empName)}</span>
                            <span class="fw-bold text-dark" style="font-size: 13px;">${escapeHtml(empName)}</span>
                        </div>
                    </td>
                    <td><span class="text-muted fw-semibold" style="font-size: 12.5px;">${escapeHtml(empCode)}</span></td>
                    <td class="text-center"><span class="soft-pill is-primary">${item.asset_count} ${item.asset_count === 1 ? 'Asset' : 'Assets'}</span></td>
                    <td class="text-end pe-3">
                        <button type="button" class="btn btn-sm btn-light border fw-semibold viewUserAssetsBtn" data-id="${item.employee_id}" data-name="${escapeHtml(empName)}" style="border-radius: 7px; font-size: 12px; color: #1D74F9;">
                            <i class="bi bi-eye me-1"></i> View Assets
                        </button>
                    </td>
                </tr>
            `;
        });
        $tbody.html(rows);
        buildSimplePagination($('#paginationLinks'), data.current_page || 1, data.last_page || 1);
        updateRangeInfo(data.from, data.to, data.total);
    }).fail(function() {
        $tbody.html('<tr><td colspan="4" class="text-center py-5 text-danger">Failed to load employee allocations.</td></tr>');
    });
}

function loadAssignments(page = 1) {
    const $tbody = $('#assignmentsTable tbody');
    $tbody.html('<tr><td colspan="6" class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading assignments...</td></tr>');

    const params = buildFilterParams(page);

    $.get("{{ route('asset-management.fetch') }}", params, function(data) {
        if (!data.data || data.data.length === 0) {
            $tbody.html('<tr><td colspan="6" class="text-center py-5 text-muted">No assignments found matching your filters.</td></tr>');
            $('#paginationLinks').empty();
            updateRangeInfo(0, 0, 0);
            return;
        }

        const todayStr = "{{ date('Y-m-d') }}";
        let rows = '';
        data.data.forEach(assignment => {
            const asset = assignment.asset || {};
            const catName = asset.category ? asset.category.name : '';
            const assetTitle = asset.name || catName || asset.asset_id || 'Asset';
            const assetTag = asset.asset_id || '-';
            const empName = assignment.employee ? assignment.employee.name : 'Unassigned';
            const empCode = assignment.employee && assignment.employee.employee_code ? assignment.employee.employee_code : '';

            const isOverdue = assignment.status === 'assigned' && assignment.return_date && String(assignment.return_date).substring(0, 10) < todayStr;
            const statusPill = assignment.status === 'assigned'
                ? '<span class="soft-pill is-primary">Assigned</span>'
                : '<span class="soft-pill is-success">Returned</span>';

            const returnCell = assignment.return_date
                ? `<span class="${isOverdue ? 'text-danger fw-bold' : 'text-dark'}" style="font-size: 12.5px;">${escapeHtml(String(assignment.return_date).substring(0, 10))}</span>${isOverdue ? ' <span class="soft-pill is-danger ms-1" style="font-size: 10px; padding: 1px 6px;">Overdue</span>' : ''}`
                : '<span class="text-muted small">-</span>';

            rows += `
                <tr>
                    <td class="ps-3">
                        <div class="fw-bold text-dark" style="font-size: 13px;">${escapeHtml(assetTitle)}</div>
                        <div class="text-muted" style="font-size: 11px;">Tag: <strong>${escapeHtml(assetTag)}</strong>${catName ? ' • ' + escapeHtml(catName) : ''}</div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="emp-avatar">${getInitials(empName)}</span>
                            <div>
                                <div class="fw-bold text-dark" style="font-size: 12.5px;">${escapeHtml(empName)}</div>
                                ${empCode ? `<div class="text-muted" style="font-size: 11px;">${escapeHtml(empCode)}</div>` : ''}
                            </div>
                        </div>
                    </td>
                    <td><span style="font-size: 12.5px; color: #475569;">${escapeHtml(String(assignment.assigned_date || '-').substring(0, 10))}</span></td>
                    <td>${returnCell}</td>
                    <td>${statusPill}</td>
                    <td class="text-end pe-3">
                        <div class="d-inline-flex gap-1">
                            <button type="button" class="proj-act-btn is-edit editBtn" data-id="${assignment.id}" title="Edit Assignment"><i class="bi bi-pencil"></i></button>
                            <button type="button" class="proj-act-btn is-delete deleteBtn" data-id="${assignment.id}" title="Delete Assignment"><i class="bi bi-trash"></i></button>
                        </div>
                    </td>
                </tr>
            `;
        });
        $tbody.html(rows);
        buildSimplePagination($('#paginationLinks'), data.current_page || 1, data.last_page || 1);
        updateRangeInfo(data.from, data.to, data.total);
    }).fail(function() {
        $tbody.html('<tr><td colspan="6" class="text-center py-5 text-danger">Failed to load assignments.</td></tr>');
    });
}

function renderCustomFields(categoryId, containerId, sectionId, existingData = null) {
    const $container = $('#' + containerId);
    const $section = $('#' + sectionId);
    $container.html('<div class="col-12 text-muted small"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading fields...</div>');
    $section.show();

    $.get(`/asset-category/${categoryId}`, function(data) {
        $container.empty();
        if (data.fields && data.fields.length > 0) {
            data.fields.forEach(field => {
                const value = (existingData && existingData[field.name]) ? existingData[field.name] : '';
                let inputHtml = '';
                if (field.type === 'dropdown') {
                    let optionsHtml = '<option value="">Select option</option>';
                    if (field.options && field.options.length) {
                        field.options.forEach(opt => {
                            const selected = String(value) === String(opt) ? 'selected' : '';
                            optionsHtml += `<option value="${escapeHtml(opt)}" ${selected}>${escapeHtml(opt)}</option>`;
                        });
                    }
                    inputHtml = `<select class="form-select no-nx-select" name="custom_fields[${escapeHtml(field.name)}]">${optionsHtml}</select>`;
                } else if (String(field.type).toLowerCase() === 'date') {
                    inputHtml = `<input type="date" class="form-control" name="custom_fields[${escapeHtml(field.name)}]" value="${escapeHtml(value)}">`;
                } else {
                    inputHtml = `<input type="text" class="form-control" name="custom_fields[${escapeHtml(field.name)}]" value="${escapeHtml(value)}">`;
                }
                $container.append(`<div class="col-md-6"><label class="form-label">${escapeHtml(field.name)}</label>${inputHtml}</div>`);
            });
        } else {
            $container.html('<div class="col-12 text-muted small">No custom fields defined for this category.</div>');
        }
    });
}

$(function() {
    let searchTimeout;

    $('#toggleFilterBtn').on('click', function() {
        $('#filterDrawer').slideToggle(200);
    });

    $('#assetViewTabs .lms-ws-tab').on('click', function() {
        switchViewMode($(this).data('mode'));
    });

    $('#btnToggleAccordions').on('click', function() {
        const $collapses = $('#assetCategoryAccordion .accordion-collapse');
        if (!$collapses.length) return;
        allExpanded = !allExpanded;
        $collapses.each(function() {
            const instance = bootstrap.Collapse.getOrCreateInstance(this, { toggle: false });
            if (allExpanded) instance.show();
            else instance.hide();
        });
        $('#btnToggleAccordions i').attr('class', allExpanded ? 'bi bi-arrows-collapse' : 'bi bi-arrows-expand');
        $('#btnToggleAccordions span').text(allExpanded ? 'Collapse All' : 'Expand All');
    });

    $('#filter_from_date, #filter_to_date, #filter_category_id, #filter_employee_id, #filter_status').on('change', function() {
        $('.sm-kpi-card').removeClass('is-active');
        updateFilterBadge();
        reloadCurrentView(1);
        loadStats();
    });

    $('#search').on('keyup', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => reloadCurrentView(1), 300);
    });

    $('#resetFiltersBtn').on('click', function() {
        $('#search').val('');
        $('#filter_employee_id').val('');
        $('#filter_category_id').val('');
        $('#filter_status').val('');
        $('#filter_from_date').val('');
        $('#filter_to_date').val('');
        $('.sm-kpi-card').removeClass('is-active');
        updateFilterBadge();
        reloadCurrentView(1);
        loadStats();
    });

    $('#btnRefreshAssets').on('click', function() {
        reloadCurrentView(1);
        loadStats();
    });

    $(document).on('click', '#paginationLinks .page-link', function(e) {
        e.preventDefault();
        const page = $(this).data('page');
        if (page) reloadCurrentView(page);
    });

    // Category change in Assign Asset modal
    $('#category_id').on('change', function() {
        const categoryId = $(this).val();
        const $assetSelect = $('#asset_id');
        $assetSelect.html('<option value="">Loading...</option>').prop('disabled', true);

        if (categoryId) {
            $.get("{{ route('asset-management.get-assets') }}", { category_id: categoryId }, function(data) {
                let options = '<option value="">Select Asset</option>';
                if (data && data.length > 0) {
                    data.forEach(asset => {
                        const label = asset.name && asset.name !== asset.asset_id ? `${asset.name} (${asset.asset_id})` : asset.asset_id;
                        const statusNote = (asset.status || '').toLowerCase() === 'assigned' ? ' [Assigned]' : '';
                        options += `<option value="${asset.id}">${escapeHtml(label)}${statusNote}</option>`;
                    });
                    $assetSelect.html(options).prop('disabled', false);
                } else {
                    $assetSelect.html('<option value="">No available assets</option>').prop('disabled', true);
                }
            });
        } else {
            $assetSelect.html('<option value="">Select Category First</option>').prop('disabled', true);
        }
    });

    // Store Assignment
    $('#createAssignmentForm').on('submit', function(e) {
        e.preventDefault();
        const $btn = $(this).find('button[type="submit"]');
        const orig = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Assigning...');

        $.ajax({
            url: "{{ route('asset-management.store') }}",
            type: 'POST',
            data: $(this).serialize(),
            success: function() {
                $('#createAssignmentModal').modal('hide');
                $('#createAssignmentForm')[0].reset();
                $('#asset_id').html('<option value="">Select Category First</option>').prop('disabled', true);
                reloadCurrentView(1);
                loadStats();
                showAlert('success', 'Asset assigned successfully.');
            },
            error: function(xhr) {
                let msg = 'Error assigning asset.';
                if (xhr.responseJSON && xhr.responseJSON.errors) msg = Object.values(xhr.responseJSON.errors).flat().join(' ');
                else if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                showAlert('danger', msg);
            },
            complete: function() {
                $btn.prop('disabled', false).html(orig);
            }
        });
    });

    // Edit Assignment Click
    $(document).on('click', '.editBtn', function() {
        const id = $(this).data('id');
        $.get(`/asset-management/${id}`, function(data) {
            $('#edit_id').val(data.id);
            const a = data.asset || {};
            const label = a.name || (a.category ? a.category.name : '') || a.asset_id || 'Unknown';
            $('#edit_asset_name').val(a.asset_id ? `${label} (${a.asset_id})` : label);
            $('#edit_employee_id').val(data.employee_id || '');
            $('#edit_status').val(data.status || 'assigned');
            $('#edit_return_date').val(data.return_date ? String(data.return_date).substring(0, 10) : '');
            $('#edit_description').val(data.description || '');
            $('#editAssignmentModal').modal('show');
        });
    });

    // Update Assignment
    $('#editAssignmentForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#edit_id').val();
        const $btn = $(this).find('button[type="submit"]');
        const orig = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Updating...');

        $.ajax({
            url: `/asset-management/${id}`,
            type: 'PUT',
            data: $(this).serialize(),
            success: function(res) {
                $('#editAssignmentModal').modal('hide');
                reloadCurrentView(1);
                loadStats();
                showAlert('success', res.message || 'Assignment updated successfully.');
            },
            error: function(xhr) {
                let msg = 'Error updating assignment.';
                if (xhr.responseJSON && xhr.responseJSON.errors) msg = Object.values(xhr.responseJSON.errors).flat().join(' ');
                else if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                showAlert('danger', msg);
            },
            complete: function() {
                $btn.prop('disabled', false).html(orig);
            }
        });
    });

    // Delete Assignment
    $(document).on('click', '.deleteBtn', function() {
        if (!confirm('Are you sure you want to delete this assignment record? This will mark the asset as available again.')) return;
        const id = $(this).data('id');
        $.ajax({
            url: `/asset-management/${id}`,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function() {
                reloadCurrentView(1);
                loadStats();
                showAlert('success', 'Assignment deleted successfully.');
            },
            error: function() {
                showAlert('danger', 'Error deleting assignment.');
            }
        });
    });

    // View Employee Assets Modal
    $(document).on('click', '.viewUserAssetsBtn', function() {
        const empId = $(this).data('id');
        const empName = $(this).data('name');
        $('#userAssetsModalName').text(empName);
        $('#userAssetsModalTable tbody').html('<tr><td colspan="6" class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading assigned assets...</td></tr>');
        $('#userAssetsModal').modal('show');

        $.get("{{ route('asset-management.fetch') }}", { employee_id: empId, per_page: 100 }, function(data) {
            let rows = '';
            if (!data.data || data.data.length === 0) {
                rows = '<tr><td colspan="6" class="text-center py-4 text-muted">No assignments found.</td></tr>';
            } else {
                data.data.forEach(assign => {
                    const assetName = (assign.asset && assign.asset.name) ? assign.asset.name : '-';
                    const assetCode = (assign.asset && assign.asset.asset_id) ? assign.asset.asset_id : '-';
                    const cat = (assign.asset && assign.asset.category) ? assign.asset.category.name : '-';
                    rows += `
                        <tr>
                            <td class="ps-3 fw-semibold text-dark">${escapeHtml(assetName)}</td>
                            <td><strong>${escapeHtml(assetCode)}</strong></td>
                            <td>${escapeHtml(cat)}</td>
                            <td>${escapeHtml(assign.assigned_date || '-')}</td>
                            <td>${escapeHtml(assign.return_date || '-')}</td>
                            <td class="pe-3">${getAssetStatusPill(assign.status)}</td>
                        </tr>
                    `;
                });
            }
            $('#userAssetsModalTable tbody').html(rows);
        });
    });

    // Create Asset Category Fields & Submit
    $('#create_asset_category_id').on('change', function() {
        const catId = $(this).val();
        if (catId) {
            renderCustomFields(catId, 'new_asset_custom_fields_container', 'new_asset_custom_fields_section');
        } else {
            $('#new_asset_custom_fields_section').hide();
            $('#new_asset_custom_fields_container').empty();
        }
    });

    $('#createAssetForm').on('submit', function(e) {
        e.preventDefault();
        const $btn = $(this).find('button[type="submit"]');
        const orig = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Saving...');

        $.ajax({
            url: "{{ route('assets.store') }}",
            type: 'POST',
            data: $(this).serialize(),
            success: function() {
                $('#createAssetModal').modal('hide');
                $('#createAssetForm')[0].reset();
                $('#new_asset_custom_fields_section').hide();
                $('#new_asset_custom_fields_container').empty();
                reloadCurrentView(1);
                loadStats();
                showAlert('success', 'Asset created successfully.');
            },
            error: function(xhr) {
                let msg = 'Error creating asset.';
                if (xhr.responseJSON && xhr.responseJSON.errors) msg = Object.values(xhr.responseJSON.errors).flat().join(' ');
                else if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                showAlert('danger', msg);
            },
            complete: function() {
                $btn.prop('disabled', false).html(orig);
            }
        });
    });

    // Edit Asset Click & Submit
    $(document).on('click', '.editAssetBtn', function() {
        const id = $(this).data('id');
        $.get(`/assets/${id}`, function(data) {
            $('#edit_asset_pk').val(data.id);
            $('#edit_asset_tag').val(data.asset_id);
            $('#edit_asset_name_field').val(data.name || '');
            $('#edit_asset_remark_field').val(data.remark || '');
            $('#edit_asset_cat_id').val(data.asset_category_id || '');
            $('#edit_asset_type_id').val(data.asset_type_id || '');
            $('#edit_asset_supplier_id').val(data.supplier_id || '');

            if (data.status && $(`#edit_asset_status_field option[value="${data.status}"]`).length === 0) {
                $('#edit_asset_status_field').append(`<option value="${escapeHtml(data.status)}">${escapeHtml(data.status)}</option>`);
            }
            $('#edit_asset_status_field').val(data.status || '');

            if (data.asset_category_id) {
                renderCustomFields(data.asset_category_id, 'edit_asset_custom_fields_container', 'edit_asset_custom_fields_section', data.custom_fields_data);
            } else {
                $('#edit_asset_custom_fields_section').hide();
                $('#edit_asset_custom_fields_container').empty();
            }
            $('#editAssetModal').modal('show');
        }).fail(function() {
            showAlert('danger', 'Error loading asset details.');
        });
    });

    $('#edit_asset_cat_id').on('change', function() {
        const catId = $(this).val();
        if (catId) {
            renderCustomFields(catId, 'edit_asset_custom_fields_container', 'edit_asset_custom_fields_section');
        } else {
            $('#edit_asset_custom_fields_section').hide();
            $('#edit_asset_custom_fields_container').empty();
        }
    });

    $('#editAssetForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#edit_asset_pk').val();
        const $btn = $(this).find('button[type="submit"]');
        const orig = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Updating...');

        $.ajax({
            url: `/assets/${id}`,
            type: 'PUT',
            data: $(this).serialize(),
            success: function() {
                $('#editAssetModal').modal('hide');
                reloadCurrentView(1);
                loadStats();
                showAlert('success', 'Asset updated successfully.');
            },
            error: function(xhr) {
                let msg = 'Error updating asset.';
                if (xhr.responseJSON && xhr.responseJSON.errors) msg = Object.values(xhr.responseJSON.errors).flat().join(' ');
                else if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                showAlert('danger', msg);
            },
            complete: function() {
                $btn.prop('disabled', false).html(orig);
            }
        });
    });

    // Delete Asset
    $(document).on('click', '.deleteAssetBtn', function() {
        if (!confirm('Are you sure you want to delete this asset?')) return;
        const id = $(this).data('id');
        $.ajax({
            url: `/assets/${id}`,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function() {
                reloadCurrentView(1);
                loadStats();
                showAlert('success', 'Asset deleted successfully.');
            },
            error: function() {
                showAlert('danger', 'Error deleting asset.');
            }
        });
    });

    // Quick Assign Asset from Inventory Row
    $(document).on('click', '.assignAssetBtn', function() {
        const assetId = $(this).data('id');
        const catId = $(this).data('cat-id');

        $('#category_id').val(catId);
        const $assetSelect = $('#asset_id');
        $('#createAssignmentModal').modal('show');
        $assetSelect.html('<option value="">Loading...</option>').prop('disabled', true);

        $.get("{{ route('asset-management.get-assets') }}", { category_id: catId }, function(data) {
            let options = '<option value="">Select Asset</option>';
            if (data && data.length > 0) {
                data.forEach(asset => {
                    const selected = String(asset.id) === String(assetId) ? 'selected' : '';
                    const label = asset.name && asset.name !== asset.asset_id ? `${asset.name} (${asset.asset_id})` : asset.asset_id;
                    const statusNote = (asset.status || '').toLowerCase() === 'assigned' ? ' [Already Assigned]' : '';
                    options += `<option value="${asset.id}" ${selected}>${escapeHtml(label)}${statusNote}</option>`;
                });
                $assetSelect.html(options).prop('disabled', false);
            } else {
                $assetSelect.html('<option value="">No assets found in this category</option>').prop('disabled', true);
            }
        });
    });

    // Asset History Modal
    $(document).on('click', '.historyAssetBtn', function() {
        const id = $(this).data('id');
        const $tbody = $('#assetHistoryTable tbody');
        $tbody.html('<tr><td colspan="5" class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading history...</td></tr>');
        $('#assetHistoryModal').modal('show');

        $.get(`/assets/${id}/history`, function(data) {
            $tbody.empty();
            if (!data || data.length === 0) {
                $tbody.html('<tr><td colspan="5" class="text-center text-muted py-4">No assignment history found for this asset.</td></tr>');
                return;
            }

            let rows = '';
            data.forEach(assignment => {
                const statusBadge = assignment.status === 'assigned'
                    ? '<span class="soft-pill is-primary">Active</span>'
                    : '<span class="soft-pill is-success">Returned</span>';
                const assignedDate = assignment.assigned_date ? new Date(assignment.assigned_date).toLocaleDateString('en-IN') : '-';
                const returnDate = assignment.return_date ? new Date(assignment.return_date).toLocaleDateString('en-IN') : '-';

                rows += `
                    <tr style="background: #F8FAFC;">
                        <td class="ps-3"><span class="soft-pill is-primary">Assignment</span></td>
                        <td>${escapeHtml(assignedDate)}</td>
                        <td class="fw-bold text-dark">${escapeHtml(assignment.employee ? assignment.employee.name : 'Unknown')}</td>
                        <td>${escapeHtml(returnDate)}</td>
                        <td class="pe-3">${statusBadge}</td>
                    </tr>
                `;

                if (assignment.logs && assignment.logs.length > 0) {
                    assignment.logs.forEach(log => {
                        const logDate = log.created_at ? new Date(log.created_at).toLocaleDateString('en-IN') : '-';
                        rows += `
                            <tr>
                                <td class="ps-4"><i class="bi bi-arrow-return-right text-muted me-1"></i><small class="text-muted fw-semibold">Transfer</small></td>
                                <td><small class="text-muted">${escapeHtml(logDate)}</small></td>
                                <td colspan="3">
                                    <small class="text-muted">
                                        Reassigned from <strong class="text-dark">${escapeHtml(log.previous_employee ? log.previous_employee.name : '-')}</strong>
                                        to <strong class="text-dark">${escapeHtml(log.new_employee ? log.new_employee.name : '-')}</strong>
                                    </small>
                                </td>
                            </tr>
                        `;
                    });
                }
            });
            $tbody.html(rows);
        }).fail(function() {
            $tbody.html('<tr><td colspan="5" class="text-center text-danger py-4">Error loading asset history.</td></tr>');
        });
    });

    // Initial load (single entry point)
    updateFilterBadge();
    loadStats();
    switchViewMode('assets');
});
</script>
@endpush
