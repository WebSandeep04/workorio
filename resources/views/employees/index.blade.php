@extends('layouts.app')

@section('title', 'Employees Directory')
@section('page_title', 'Employees')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<style>
  .emp-workspace-wrap {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    color: #0F172A;
  }

  /* ── KPI Grid ── */
  .sm-kpi-row {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
    gap: 1rem;
    margin-bottom: 1.25rem;
  }

  .sm-kpi-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 1rem 1.2rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }

  .sm-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
  }

  .sm-kpi-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    background: #EFF6FF;
    color: #1D74F9;
    flex-shrink: 0;
  }

  /* ── Control Bar ── */
  .sm-control-bar {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 0.75rem 1rem;
    margin-bottom: 1rem;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02);
  }

  .sm-search-box {
    position: relative;
    flex: 1;
    min-width: 240px;
    max-width: 360px;
  }

  .sm-search-box i.bi-search {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #94A3B8;
    font-size: 14px;
    pointer-events: none;
  }

  .sm-search-input {
    width: 100%;
    padding: 7px 12px 7px 34px;
    background: #F8FAFD;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    font-size: 13px;
    color: #0F172A;
    outline: none;
    transition: all 0.2s ease;
  }

  .sm-search-input:focus {
    background: #FFFFFF;
    border-color: #1D74F9;
    box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.12);
  }

  .emp-filter-select {
    height: 34px;
    border-radius: 8px;
    border-color: #E2E8F0;
    font-size: 12.5px;
    font-weight: 600;
    color: #334155;
    background-color: #F8FAFD;
    padding-top: 0;
    padding-bottom: 0;
  }
  .emp-filter-select:focus {
    border-color: #1D74F9;
    background-color: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.12);
  }

  /* ── Employee Table Elements ── */
  .emp-avatar {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 13px;
    background: linear-gradient(135deg, rgba(29, 116, 249, 0.12), rgba(168, 17, 247, 0.12));
    color: #1D74F9;
    border: 1px solid rgba(29, 116, 249, 0.2);
    flex-shrink: 0;
  }

  .emp-avatar-img {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    object-fit: cover;
    border: 1px solid #E2E8F0;
    flex-shrink: 0;
  }

  .emp-code-badge {
    display: inline-block;
    font-size: 10.5px;
    font-weight: 700;
    color: #64748B;
    background: #F1F5F9;
    border: 1px solid #E2E8F0;
    border-radius: 5px;
    padding: 0 5px;
    margin-top: 2px;
  }

  .emp-contact-stack {
    display: flex;
    flex-direction: column;
    gap: 2px;
    font-size: 12px;
  }

  .emp-contact-item {
    display: flex;
    align-items: center;
    gap: 5px;
    color: #475569;
    max-width: 175px;
  }

  .emp-contact-item i {
    font-size: 11px;
    color: #94A3B8;
  }

  .emp-branch-badge {
    display: inline-block;
    font-size: 11.5px;
    font-weight: 700;
    color: #1E293B;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    padding: 2px 8px;
  }

  .badge-office {
    background: #EFF6FF;
    color: #1D4ED8;
    border: 1px solid #DBEAFE;
    font-size: 10.5px;
    font-weight: 700;
    border-radius: 5px;
    padding: 2px 6px;
  }

  .badge-remote {
    background: #F5F3FF;
    color: #6D28D9;
    border: 1px solid #EDE9FE;
    font-size: 10.5px;
    font-weight: 700;
    border-radius: 5px;
    padding: 2px 6px;
  }

  .emp-badge-app {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 999px;
  }
  .emp-badge-app.is-approved {
    background: #ECFDF5;
    color: #047857;
    border: 1px solid #A7F3D0;
  }
  .emp-badge-app.is-pending {
    background: #FFFBEB;
    color: #B45309;
    border: 1px solid #FDE68A;
  }
  .emp-badge-app.is-rejected {
    background: #FEF2F2;
    color: #B91C1C;
    border: 1px solid #FECACA;
  }

  .emp-docs-pill {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 9px;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 700;
    background: #EFF6FF;
    color: #1D74F9;
    border: 1px solid #BFDBFE;
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .emp-docs-pill:hover {
    background: #DBEAFE;
    border-color: #93C5FD;
  }

  .emp-action-btn {
    width: 30px;
    height: 30px;
    border-radius: 7px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    border: 1px solid transparent;
    transition: all 0.15s ease;
    cursor: pointer;
    background: #FFFFFF;
  }
  .emp-action-btn.is-edit {
    color: #1D74F9;
    border-color: #DBEAFE;
    background: #EFF6FF;
  }
  .emp-action-btn.is-edit:hover {
    background: #1D74F9;
    color: #FFFFFF;
  }
  .emp-action-btn.is-docs {
    color: #7C3AED;
    border-color: #EDE9FE;
    background: #FAF5FF;
  }
  .emp-action-btn.is-docs:hover {
    background: #7C3AED;
    color: #FFFFFF;
  }
  .emp-action-btn.is-delete {
    color: #DC2626;
    border-color: #FEE2E2;
    background: #FEF2F2;
  }
  .emp-action-btn.is-delete:hover {
    background: #DC2626;
    color: #FFFFFF;
  }
  .emp-action-btn.is-disabled {
    color: #94A3B8;
    background: #F1F5F9;
    border-color: #E2E8F0;
    opacity: 0.5;
    cursor: not-allowed;
  }

  .emp-pagination-wrap {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    background: #FFFFFF;
    border-top: 1px solid #E2E8F0;
    flex-wrap: wrap;
    gap: 8px;
  }

  #employeePagination .page-link {
    color: #475569;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    padding: 5px 11px;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    margin: 0 2px;
  }
  #employeePagination .page-link:hover {
    color: #1D74F9;
    border-color: #93C5FD;
    background: #EFF6FF;
  }
  #employeePagination .page-item.active .page-link {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    border-color: transparent;
    color: #FFFFFF;
    box-shadow: 0 2px 6px rgba(29, 116, 249, 0.3);
  }

  /* ── Modal Modernization ── */
  .emp-modal .modal-content {
    border-radius: 14px;
    border: 1px solid #E2E8F0;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.16);
  }
  .emp-modal .modal-header {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    color: #FFFFFF;
    padding: 12px 18px;
    border-bottom: none;
  }
  .emp-modal .modal-body {
    background: #F8FAFD;
    padding: 16px 20px;
    max-height: calc(85vh - 120px);
    overflow-y: auto;
  }
  .emp-modal .modal-footer {
    background: #FFFFFF;
    border-top: 1px solid #E2E8F0;
    padding: 12px 20px;
  }

  .emp-modal-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    padding: 14px 16px;
    margin-bottom: 12px;
  }
  .emp-modal-card:last-child {
    margin-bottom: 0;
  }

  .emp-section-title {
    font-size: 12px;
    font-weight: 800;
    color: #1E293B;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin: 16px 0 10px 0;
    display: flex;
    align-items: center;
    gap: 6px;
    border-bottom: 1px dashed #CBD5E1;
    padding-bottom: 5px;
  }
  .emp-section-title:first-child {
    margin-top: 0;
  }
  .emp-section-title i {
    color: #1D74F9;
  }

  .emp-modal .form-label {
    font-size: 11.5px;
    font-weight: 700;
    color: #475569;
    margin-bottom: 3px;
  }
  .emp-modal .form-control,
  .emp-modal .form-select {
    border-radius: 7px;
    border-color: #CBD5E1;
    font-size: 12.5px;
    padding: 6px 10px;
  }
  .emp-modal .form-control:focus,
  .emp-modal .form-select:focus {
    border-color: #1D74F9;
    box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.12);
  }

  .profile-page-avatar {
    width: 80px;
    height: 80px;
    border-radius: 20px;
    position: relative;
    cursor: pointer;
    overflow: hidden;
    margin: 0 auto 12px;
    border: 3px solid #EFF6FF;
    box-shadow: 0 4px 12px rgba(29, 116, 249, 0.15);
  }
  .profile-page-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  .avatar-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: rgba(15, 23, 42, 0.65);
    color: #FFFFFF;
    text-align: center;
    padding: 2px 0;
    font-size: 12px;
    opacity: 0;
    transition: opacity 0.2s ease;
  }
  .profile-page-avatar:hover .avatar-overlay {
    opacity: 1;
  }

  .upload-link {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 11.5px;
    font-weight: 600;
    color: #1D74F9;
    text-decoration: none;
    margin-top: 4px;
  }
  .upload-link:hover {
    color: #1E40AF;
    text-decoration: underline;
  }
</style>
@endpush

@section('content')
<div class="container-fluid emp-workspace-wrap p-0">

  <!-- Workspace Breadcrumb & Header -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / Workforce</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #64748B; font-size: 12px; font-weight: 600;">Employees</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Employees</span>
        <span>Directory</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Manage employee profiles, designations, department allocation, and documents.</p>
    </div>

    <div class="d-flex align-items-center gap-2">
      <!-- Segmented Scope Switcher -->
      <div class="lms-ws-tabs me-1">
        <a href="{{ route('employees.index') }}" class="lms-ws-tab active" style="text-decoration: none;">
          <i class="bi bi-person-lines-fill"></i>
          <span>Employees</span>
        </a>
        <a href="{{ route('employee-shifts.index') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-clock-history"></i>
          <span>Manage Shifts</span>
        </a>
        <a href="{{ route('employees.approvals') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-check2-circle"></i>
          <span>Approvals</span>
        </a>
      </div>

      <!-- Add Employee Button -->
      <button type="button" class="btn btn-sm text-white fw-bold d-inline-flex align-items-center gap-1" id="openEmployeeModal" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px; padding: 7px 16px; font-size: 12.5px; box-shadow: 0 4px 12px rgba(29, 116, 249, 0.28); white-space: nowrap;">
        <i class="bi bi-person-plus-fill"></i> Add Employee
      </button>
    </div>
  </div>

  <!-- Summary KPI Row -->
  <div class="sm-kpi-row">
    <div class="sm-kpi-card">
      <div class="sm-kpi-icon">
        <i class="bi bi-people-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Staff</div>
        <div style="font-size: 22px; font-weight: 800; color: #0F172A; line-height: 1.2;" id="kpiTotalEmployees">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Registered Employees</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #ECFDF5; color: #059669;">
        <i class="bi bi-check-circle-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Active Staff</div>
        <div style="font-size: 22px; font-weight: 800; color: #059669; line-height: 1.2;" id="kpiActiveEmployees">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Currently Employed</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #FFFBEB; color: #D97706;">
        <i class="bi bi-clock-history"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Pending Approvals</div>
        <div style="font-size: 22px; font-weight: 800; color: #D97706; line-height: 1.2;" id="kpiPendingApprovals">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Verification Needed</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #FAF5FF; color: #7C3AED;">
        <i class="bi bi-diagram-3-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Departments</div>
        <div style="font-size: 22px; font-weight: 800; color: #7C3AED; line-height: 1.2;" id="kpiTotalDepts">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Active Divisions</div>
      </div>
    </div>
  </div>

  <!-- Search & Filter Bar -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="employeeSearch" placeholder="Search by name, code, email, phone..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none; transition: border-color 0.15s ease;">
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
      <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" id="btnRefreshEmployees" style="height: 38px; border-radius: 9px; font-weight: 600; font-size: 12px; padding: 0 12px;">
        <i class="bi bi-arrow-clockwise"></i> Refresh
      </button>
    </div>
  </div>

  <!-- Modern Collapsible Filter Drawer -->
  <div id="filterDrawer" class="lms-filter-drawer" style="display: none; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 14px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);">
    <div class="row g-3">
      <div class="col-md-3">
        <label for="filterBranch" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-building me-1 text-primary"></i> Branch</label>
        <select id="filterBranch" class="form-select form-select-sm no-nx-select" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Branches</option>
          @foreach($branches as $b)
            <option value="{{ $b->id }}">{{ $b->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label for="filterDept" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-diagram-3 me-1 text-primary"></i> Department</label>
        <select id="filterDept" class="form-select form-select-sm no-nx-select" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Departments</option>
          @foreach($departments as $d)
            <option value="{{ $d->id }}">{{ $d->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label for="filterStatus" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-tag me-1 text-primary"></i> Status</label>
        <select id="filterStatus" class="form-select form-select-sm no-nx-select" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Statuses</option>
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
          <option value="probation">Probation</option>
          <option value="released">Released</option>
        </select>
      </div>
      <div class="col-md-3">
        <label for="filterApproval" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-check2-circle me-1 text-primary"></i> Approval</label>
        <select id="filterApproval" class="form-select form-select-sm no-nx-select" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Approvals</option>
          <option value="approved">Approved</option>
          <option value="pending">Pending</option>
          <option value="rejected">Rejected</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Modern Table Wrap -->
  <div class="lms-table-wrap">
    <div class="alert alert-danger d-none m-3" id="employeeTableError"></div>
    <div class="table-responsive">
      <table class="table lms-table align-middle m-0" id="employeeTable">
        <thead>
          <tr>
            <th class="ps-3" style="min-width: 200px;">Employee</th>
            <th style="min-width: 180px;">Contact</th>
            <th style="min-width: 160px;">Department & Role</th>
            <th style="min-width: 140px;">Branch & Shift</th>
            <th style="min-width: 130px;">Joining & Type</th>
            <th style="width: 110px;">Status</th>
            <th style="width: 110px;">Approval</th>
            <th class="text-center" style="width: 90px;">Docs</th>
            <th class="text-center pe-3" style="width: 110px;">Actions</th>
          </tr>
        </thead>
        <tbody id="employeeTableBody">
          <tr>
            <td colspan="9" class="text-center py-5 text-muted">
              <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading employees directory...
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination & Meta -->
    <div class="emp-pagination-wrap">
      <div class="text-muted" style="font-size: 12.5px;" id="employeeCountInfo">
        Showing 0 data
      </div>
      <ul class="pagination pagination-sm m-0" id="employeePagination"></ul>
    </div>
  </div>

{{-- Employee Modal --}}
<div class="modal fade" id="employeeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable emp-modal">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-person-badge-fill fs-5"></i>
                    <h5 class="modal-title mb-0 fw-bold" id="employeeModalLabel" style="font-size: 15px;">Add Employee</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="employeeForm">
                    <input type="hidden" id="employee_id">
                    
                    {{-- Profile Picture Upload --}}
                    <div class="row justify-content-center mb-3">
                        <div class="col-auto">
                            <div class="profile-page-avatar" onclick="document.getElementById('modal_profile_picture_input').click()">
                                <img id="modal_profile_preview" src="{{ asset('img/avatar.png') }}" alt="Profile Picture">
                                <div class="avatar-overlay">
                                    <i class="bi bi-camera"></i>
                                </div>
                            </div>
                            <input type="file" id="modal_profile_picture_input" class="d-none" accept="image/*">
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label">Employee Code</label>
                            <input type="text" id="employee_code" class="form-control form-control-sm" placeholder="Auto-generated" readonly>
                            <small class="text-muted">Auto-generated after save.</small>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" id="employee_name" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" id="employee_email" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" id="employee_phone" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Branch</label>
                            <select id="employee_branch" class="form-select form-select-sm">
                                <option value="">Select Branch</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Department</label>
                            <select id="employee_department_select" class="form-select form-select-sm">
                                <option value="">Select Department</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Designation</label>
                            <select id="employee_designation_select" class="form-select form-select-sm">
                                <option value="">Select Designation</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Employment Type</label>
                            <select id="employee_employment_type_select" class="form-select form-select-sm">
                                <option value="">Select Employment Type</option>
                            </select>
                        </div>
                        <div class="col-md-8" id="shift_container">
                            <label class="form-label">Shift</label>
                            <select id="employee_shift_select" class="form-select form-select-sm">
                                <option value="">Select Shift</option>
                            </select>
                        </div>
                        <div class="col-md-4" id="login_toggle_container">
                            <label class="form-label">Login</label>
                            <div class="form-check form-switch mt-1">
                                <input class="form-check-input" type="checkbox" id="employee_is_login">
                                <label class="form-check-label" for="employee_is_login">Is Login Enabled</label>
                            </div>
                        </div>
                        <div class="col-12" id="login_credentials_section" style="display: none;">
                            <div class="row g-2 mt-1 p-2 border rounded bg-light">
                                <div class="col-md-4">
                                    <label class="form-label">User Name <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" id="employee_username" class="form-control" placeholder="Enter username">
                                        <button class="btn btn-outline-secondary" type="button" onclick="generateRandomUsername()" title="Generate Random Username"><i class="bi bi-arrow-repeat"></i></button>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="password" id="employee_password" class="form-control form-control-sm" placeholder="Enter password for user">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Role <span class="text-danger">*</span></label>
                                    <select id="employee_role" class="form-select form-select-sm">
                                        <option value="">Select Role</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="col-12"><div class="emp-section-title"><i class="bi bi-currency-rupee"></i> Payroll & Salary Information</div></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Salary Structure</label>
                            <select id="employee_salary_structure" class="form-select form-select-sm">
                                <option value="">Select Salary Structure</option>
                                @foreach($salaryStructures as $structure)
                                    <option value="{{ $structure->id }}">{{ $structure->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gross Salary</label>
                            <input type="number" step="0.01" min="0" id="employee_gross_salary" class="form-control form-control-sm" placeholder="e.g. 50000">
                        </div>

                        <div class="col-12 mt-2" id="salary_components_container" style="display: none;">
                            <div class="card bg-light border-0 p-3 rounded">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-semibold text-primary small"><i class="bi bi-diagram-3 me-1"></i> Salary Component Breakdown</span>
                                    <small class="text-muted">Enter individual amounts or let Gross Salary distribute automatically</small>
                                </div>
                                <div class="row g-2" id="salary_components_inputs">
                                    <!-- Dynamic component inputs injected here -->
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mt-2">
                            <div class="p-2 border rounded bg-white d-flex align-items-center justify-content-between gap-3">
                                <div>
                                    <span class="fw-semibold text-secondary small d-block">Statutory Deductions (PF & ESI)</span>
                                    <small class="text-muted" style="font-size: 0.75rem;">Enable or disable statutory coverage for this employee</small>
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" id="employee_is_pf_applicable" checked>
                                        <label class="form-check-label small fw-medium" for="employee_is_pf_applicable">Deduct PF</label>
                                    </div>
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" id="employee_is_esi_applicable" checked>
                                        <label class="form-check-label small fw-medium" for="employee_is_esi_applicable">Deduct ESI</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="col-12"><div class="emp-section-title"><i class="bi bi-person-lines-fill"></i> Personal Information</div></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" id="employee_dob" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Anniversary Date</label>
                            <input type="date" id="employee_anniversary" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Personal Email</label>
                            <input type="email" id="employee_personal_email" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Date of Joining</label>
                            <input type="date" id="employee_doj" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select id="employee_status" class="form-select form-select-sm">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="probation">Probation</option>
                                <option value="released">Released</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Work Location</label>
                            <input type="text" id="employee_work_location" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Working Type</label>
                            <select id="employee_working_type" class="form-select form-select-sm">
                                <option value="">Select</option>
                                <option value="Office">Office</option>
                                <option value="Remote">Remote</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Place Allowed</label>
                            <div class="form-check form-switch mt-1">
                                <input class="form-check-input" type="checkbox" id="employee_place_allowed">
                                <label class="form-check-label" for="employee_place_allowed">Allow Specific Places</label>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary mt-1 d-none" id="btnSelectPlaces">
                                <i class="bi bi-geo-alt"></i> Select Places
                            </button>
                            <div id="selected_places_count" class="small text-muted mt-1 d-none">0 places selected</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tracking</label>
                            <div class="form-check form-switch mt-1">
                                <input class="form-check-input" type="checkbox" id="employee_is_tracking">
                                <label class="form-check-label" for="employee_is_tracking">Enable Tracking</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Field Attendance</label>
                            <div class="form-check form-switch mt-1">
                                <input class="form-check-input" type="checkbox" id="employee_field_attendance_enable">
                                <label class="form-check-label" for="employee_field_attendance_enable">Enable Field Attendance</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Blood Group</label>
                            <input type="text" id="employee_blood_group" class="form-control form-control-sm" placeholder="e.g. O+">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Marital Status</label>
                            <select id="employee_marital_status" class="form-select form-select-sm">
                                <option value="">Select</option>
                                <option value="Single">Single</option>
                                <option value="Married">Married</option>
                                <option value="Divorced">Divorced</option>
                                <option value="Widowed">Widowed</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Spouse Name</label>
                            <input type="text" id="employee_spouse_name" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Number of Dependents</label>
                            <input type="number" min="0" id="employee_dependents" class="form-control form-control-sm">
                        </div>
                        <div class="col-12">
                            <div class="col-12"><div class="emp-section-title"><i class="bi bi-shield-check"></i> Identification Documents</div></div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Passport Number</label>
                            <input type="text" id="employee_passport_number" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Passport Expiry</label>
                            <input type="date" id="employee_passport_expiry" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Aadhaar Number</label>
                            <input type="text" id="employee_aadhaar_number" class="form-control form-control-sm">
                            <div class="mt-1" id="aadhaar_upload_container">
                                <input type="file" id="employee_aadhaar_document" class="d-none" accept="image/*,.pdf">
                                <a href="#" class="upload-link" onclick="document.getElementById('employee_aadhaar_document').click(); return false;">
                                    <i class="bi bi-upload me-1"></i>Upload Aadhaar
                                </a>
                            </div>
                            <div id="aadhaar_document_list" class="mt-2"></div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">PAN Number</label>
                            <input type="text" id="employee_pan_number" class="form-control form-control-sm">
                            <div class="mt-1" id="pan_upload_container">
                                <input type="file" id="employee_pan_document" class="d-none" accept="image/*,.pdf">
                                <a href="#" class="upload-link" onclick="document.getElementById('employee_pan_document').click(); return false;">
                                    <i class="bi bi-upload me-1"></i>Upload PAN
                                </a>
                            </div>
                            <div id="pan_document_list" class="mt-2"></div>
                        </div>
                        <div class="col-12">
                            <div class="col-12"><div class="emp-section-title"><i class="bi bi-mortarboard"></i> Education Details</div></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Highest Qualification</label>
                            <input type="text" id="employee_highest_qualification" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Institution Name</label>
                            <input type="text" id="employee_institution_name" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Field of Study</label>
                            <input type="text" id="employee_field_of_study" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Graduation Year</label>
                            <input type="text" id="employee_graduation_year" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Grade / Percentage</label>
                            <input type="text" id="employee_grade" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-9">
                            <label class="form-label">&nbsp;</label>
                            <div id="education_upload_container">
                                <input type="file" id="employee_education_document" class="d-none" accept="image/*,.pdf">
                                <a href="#" class="upload-link" onclick="document.getElementById('employee_education_document').click(); return false;">
                                    <i class="bi bi-upload me-1"></i>Upload Education Documents
                                </a>
                            </div>
                            <div id="education_document_list" class="mt-2"></div>
                        </div>
                        <div class="col-12">
                            <div class="col-12"><div class="emp-section-title"><i class="bi bi-briefcase"></i> Previous Employment & Skills</div></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Previous Employer</label>
                            <input type="text" id="employee_previous_employer" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Previous Job Title</label>
                            <input type="text" id="employee_previous_job_title" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Experience (Years)</label>
                            <input type="number" step="0.1" min="0" id="employee_experience_years" class="form-control form-control-sm">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Key Skills</label>
                            <textarea id="employee_skills" rows="2" class="form-control form-control-sm"></textarea>
                        </div>
                        <div class="col-12">
                            <div class="col-12"><div class="emp-section-title"><i class="bi bi-bank"></i> Banking & Statutory</div></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Bank Name</label>
                            <input type="text" id="employee_bank_name" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Account Number</label>
                            <input type="text" id="employee_bank_account" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">IFSC Code</label>
                            <input type="text" id="employee_ifsc" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">UAN Number</label>
                            <input type="text" id="employee_uan" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">PF Number</label>
                            <input type="text" id="employee_pf" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ESI Number</label>
                            <input type="text" id="employee_esi" class="form-control form-control-sm">
                        </div>
                        <div class="col-12">
                            <div class="col-12"><div class="emp-section-title"><i class="bi bi-heart-pulse"></i> Health & Insurance</div></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Insurance Provider</label>
                            <input type="text" id="employee_insurance_provider" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Policy Number</label>
                            <input type="text" id="employee_insurance_policy" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Valid Till</label>
                            <input type="date" id="employee_insurance_valid" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Medical Conditions</label>
                            <textarea id="employee_medical_conditions" rows="2" class="form-control form-control-sm"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Allergies</label>
                            <textarea id="employee_allergies" rows="2" class="form-control form-control-sm"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <input type="text" id="employee_address" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">State</label>
                            <select id="employee_state_select" class="form-select form-select-sm">
                                <option value="">Select State</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">City</label>
                            <select id="employee_city_select" class="form-select form-select-sm">
                                <option value="">Select City</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Country</label>
                            <select id="employee_country_select" class="form-select form-select-sm">
                                <option value="">Select Country</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Postal Code</label>
                            <input type="text" id="employee_postal" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Emergency Contact Name</label>
                            <input type="text" id="employee_emergency_name" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Emergency Contact Relationship</label>
                            <input type="text" id="employee_emergency_relation" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Emergency Contact Phone</label>
                            <input type="text" id="employee_emergency_phone" class="form-control form-control-sm">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea id="employee_notes" rows="2" class="form-control form-control-sm"></textarea>
                        </div>
                    </div>
                </form>
                <div class="alert alert-danger d-none mt-3" id="employeeError"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal" style="border-radius: 7px; font-weight: 600; padding: 6px 14px;">Close</button>
                <button type="button" class="btn btn-sm text-white fw-bold" id="saveEmployeeBtn" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px; padding: 6px 18px; box-shadow: 0 3px 10px rgba(29, 116, 249, 0.25);">Save Employee</button>
            </div>
        </div>
    </div>
</div>

{{-- Document Modal --}}
<div class="modal fade" id="documentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable emp-modal">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-folder2-open fs-5"></i>
                    <h6 class="modal-title mb-0 fw-bold" style="font-size: 15px;">Documents for <span id="documentEmployeeName" class="badge ms-1" style="background: rgba(255,255,255,0.22); color: #fff; font-size: 12px; font-weight: 700;"></span></h6>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="document_employee_id">
                <form id="documentForm" class="border rounded p-3 mb-3 bg-light">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label">Document Name <span class="text-danger">*</span></label>
                            <input type="text" name="document_name" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Document Type</label>
                            <input type="text" name="document_type" class="form-control form-control-sm" placeholder="Offer Letter / ID Card">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">File <span class="text-danger">*</span></label>
                            <input type="file" name="file" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Issued At</label>
                            <input type="date" name="issued_at" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Expires At</label>
                            <input type="date" name="expires_at" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Notes</label>
                            <input type="text" name="notes" class="form-control form-control-sm">
                        </div>
                    </div>
                </form>
                <div class="d-flex justify-content-end mb-3">
                    <button class="btn btn-sm btn-primary" id="uploadDocumentBtn"><i class="bi bi-upload me-1"></i>Upload</button>
                </div>
                <div class="alert alert-danger d-none" id="docError"></div>
                <div class="table-responsive border rounded">
                    <table class="table table-sm table-striped mb-0">
                        <thead class="table-secondary text-center">
                            <tr>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Issued</th>
                                <th>Expires</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="docListBody">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
 </div>

 {{-- Places Selection Modal --}}
 <div class="modal fade" id="placesModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable emp-modal">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-geo-alt-fill fs-5"></i>
                    <h6 class="modal-title mb-0 fw-bold" style="font-size: 15px;">Select Allowed Places</h6>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <input type="text" id="placeSearch" class="form-control form-control-sm" placeholder="Search places...">
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="selectAllPlaces">
                        <label class="form-check-label" for="selectAllPlaces">Select All</label>
                    </div>
                </div>
                <div id="placesList" class="list-group">
                    {{-- Places will be loaded here --}}
                    <div class="text-center py-3"><div class="spinner-border spinner-border-sm text-primary" role="status"></div> Loading...</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-sm btn-primary" id="btnConfirmPlaces">Done</button>
            </div>
        </div>
    </div>
 </div>

</div>
@endsection

@push('scripts')
<script>
(function () {
    let employeeCache = {};
    let allEmployees = [];
    const csrf = $('meta[name="csrf-token"]').attr('content');
    const listUrl = "{{ route('employees.list') }}";
    const storeUrl = "{{ route('employees.store') }}";
    const storageBase = "{{ asset('storage') }}";
    const deptOptionsUrl = "{{ route('departments.options') }}";
    const cityOptionsUrl = "{{ route('cities.options') }}";
    const branchOptions = @json($branches);
    const designationOptions = @json($designations);
    const employmentTypeOptions = @json($employmentTypes);
    const shiftOptions = @json($shifts);
    const stateOptions = @json($states);
    const countryOptions = @json($countries);
    const salaryStructureOptions = @json($salaryStructures);
    let isUpdatingSalaryFields = false;

    function renderSalaryComponentInputs(structureId, existingBreakdown = null) {
        const $container = $('#salary_components_container');
        const $inputsRow = $('#salary_components_inputs');
        $inputsRow.empty();

        if (!structureId) {
            $container.hide();
            return;
        }

        const structure = salaryStructureOptions.find(s => Number(s.id) === Number(structureId));
        if (!structure || !structure.components || structure.components.length === 0) {
            $container.hide();
            return;
        }

        const currentGross = parseFloat($('#employee_gross_salary').val()) || 0;
        let breakdownObj = existingBreakdown;
        if (typeof breakdownObj === 'string') {
            try { breakdownObj = JSON.parse(breakdownObj); } catch(e) { breakdownObj = null; }
        }
        const hasBreakdown = breakdownObj && typeof breakdownObj === 'object' && Object.keys(breakdownObj).length > 0;
        let html = '';

        structure.components.forEach(function (comp) {
            const pivot = comp.pivot || {};
            const compId = comp.id;
            const compName = comp.name;
            const calcType = comp.calculation_type;
            const pivotVal = parseFloat(pivot.value) || 0;
            const compType = comp.type; // earning, deduction, employer_contribution

            let initialVal = '';
            const compSlug = compName.toLowerCase().replace(/ /g, '_');
            if (hasBreakdown && (breakdownObj[compId] !== undefined || breakdownObj[compSlug] !== undefined)) {
                initialVal = breakdownObj[compId] !== undefined ? breakdownObj[compId] : breakdownObj[compSlug];
            } else if (compType === 'earning') {
                if (calcType === 'percentage' && currentGross > 0) {
                    initialVal = Math.round((currentGross * pivotVal) / 100);
                } else if (calcType === 'fixed' && pivotVal > 0) {
                    initialVal = pivotVal;
                }
            }

            const badgeText = calcType === 'percentage' ? `${pivotVal}%` : (calcType === 'fixed' ? 'Fixed' : calcType);
            const badgeClass = compType === 'earning' ? 'badge bg-light text-primary border' : 'badge bg-light text-danger border';

            html += `
                <div class="col-md-4 col-sm-6 mb-2">
                    <label class="form-label d-flex justify-content-between align-items-center mb-1" style="font-size: 0.8rem;">
                        <span class="text-truncate fw-medium">${escapeHtml(compName)}</span>
                        <span class="${badgeClass}" style="font-size: 0.65rem;">${badgeText}</span>
                    </label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white text-muted">₹</span>
                        <input type="number" step="0.01" min="0" 
                            class="form-control form-control-sm comp-breakdown-input" 
                            data-id="${compId}" 
                            data-name="${escapeHtml(compName)}" 
                            data-type="${compType}" 
                            data-calc-type="${calcType}" 
                            data-calc-val="${pivotVal}" 
                            placeholder="0" 
                            value="${initialVal !== '' ? initialVal : ''}">
                    </div>
                </div>
            `;
        });

        $inputsRow.html(html);
        $container.show();
    }

    function recalculateGrossFromComponents() {
        if (isUpdatingSalaryFields) return;
        isUpdatingSalaryFields = true;

        let totalEarnings = 0;
        let anyValEntered = false;

        $('.comp-breakdown-input').each(function () {
            const compType = $(this).data('type');
            const val = parseFloat($(this).val());
            if (!isNaN(val) && val > 0) {
                anyValEntered = true;
                if (compType === 'earning') {
                    totalEarnings += val;
                }
            }
        });

        if (anyValEntered) {
            $('#employee_gross_salary').val(totalEarnings);
        }

        isUpdatingSalaryFields = false;
    }

    function recalculateComponentsFromGross() {
        if (isUpdatingSalaryFields) return;
        isUpdatingSalaryFields = true;

        const gross = parseFloat($('#employee_gross_salary').val()) || 0;

        $('.comp-breakdown-input').each(function () {
            const calcType = $(this).data('calc-type');
            const calcVal = parseFloat($(this).data('calc-val')) || 0;
            const compType = $(this).data('type');

            if (compType === 'earning' && calcType === 'percentage') {
                const computed = gross > 0 ? Math.round((gross * calcVal) / 100) : '';
                $(this).val(computed);
            }
        });

        isUpdatingSalaryFields = false;
    }

    function getComponentBreakdownValues() {
        const breakdown = {};
        let hasValues = false;

        $('.comp-breakdown-input').each(function () {
            const compId = $(this).data('id');
            const val = parseFloat($(this).val());
            if (!isNaN(val)) {
                breakdown[compId] = val;
                hasValues = true;
            }
        });

        return hasValues ? breakdown : null;
    }

    function escapeHtml(text = '') {
        return (text || '').toString()
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

        let filteredEmployees = [];
    let currentPage = 1;
    let itemsPerPage = 15;

    function updateEmployeeKPIs(rows) {
        const total = rows.length;
        let active = 0;
        let approved = 0;
        let pendingApproval = 0;
        const depts = new Set();

        rows.forEach(r => {
            if ((r.status || '').toLowerCase() === 'active') active++;
            const appStatus = (r.approval_status || 'pending').toLowerCase();
            if (appStatus === 'approved') approved++;
            else if (appStatus === 'pending') pendingApproval++;
            const deptName = (r.department_relation && r.department_relation.name) || r.department;
            if (deptName) depts.add(deptName);
        });

        $('#kpiTotalEmployees').text(total);
        $('#kpiActiveEmployees').text(active);
        $('#kpiPendingApprovals').text(pendingApproval);
        $('#kpiTotalDepts').text(depts.size);
    }

    function renderEmployees(rows) {
        filteredEmployees = rows || [];
        const total = filteredEmployees.length;
        const start = (currentPage - 1) * itemsPerPage;
        const end = Math.min(start + itemsPerPage, total);
        const pageData = filteredEmployees.slice(start, end);

        if (total === 0) {
            $('#employeeTableBody').html('<tr><td colspan="9" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-4 d-block mb-1"></i>No employees found</td></tr>');
            $('#employeeCountInfo').html('Showing <strong>0</strong> employees');
            renderPagination(0);
            return;
        }

        let html = '';
        pageData.forEach(function (row) {
            if (!employeeCache[row.id]) employeeCache[row.id] = row;

            const initial = (row.name || '?').trim().charAt(0).toUpperCase();
            const avatarHtml = row.profile_picture
                ? `<img src="${storageBase}/${escapeHtml(row.profile_picture)}" alt="${escapeHtml(row.name)}" class="emp-avatar-img">`
                : `<div class="emp-avatar">${initial}</div>`;

            // Contact
            const emailHtml = row.email ? `<div class="emp-contact-item text-truncate" title="${escapeHtml(row.email)}"><i class="bi bi-envelope"></i> ${escapeHtml(row.email)}</div>` : '';
            const phoneHtml = row.phone ? `<div class="emp-contact-item"><i class="bi bi-telephone"></i> ${escapeHtml(row.phone)}</div>` : '';

            // Org
            const deptName = (row.department_relation && row.department_relation.name) || row.department || '—';
            const desigName = (row.designation_relation && row.designation_relation.title) || row.designation || '';

            // Branch & Shift
            const branchName = (row.branch && row.branch.name) || '—';
            const shiftName = (row.shift_relation && row.shift_relation.name) || '';

            // Join Date & Working Type
            const joinDate = row.date_of_joining ? row.date_of_joining.toString().substring(0, 10) : '—';
            const workType = row.working_type ? `<span class="badge ${row.working_type === 'Remote' ? 'badge-remote' : 'badge-office'}">${escapeHtml(row.working_type)}</span>` : '';

            // Status
            const statusClass = (row.status || '').toLowerCase() === 'active' ? 'close-won' : 'no-status';
            const statusPill = `<span class="lms-table-status-pill ${statusClass}"><span class="st-dot"></span>${escapeHtml(row.status || 'Inactive')}</span>`;

            // Approval
            const appStatus = (row.approval_status || 'pending').toLowerCase();
            let approvalBadge = '';
            if (appStatus === 'approved') {
                approvalBadge = '<span class="emp-badge-app is-approved"><i class="bi bi-check2-circle"></i> Approved</span>';
            } else if (appStatus === 'rejected') {
                approvalBadge = `<span class="emp-badge-app is-rejected" title="${escapeHtml(row.rejection_reason || '')}"><i class="bi bi-x-circle"></i> Rejected</span>`;
            } else {
                approvalBadge = '<span class="emp-badge-app is-pending"><i class="bi bi-clock-history"></i> Pending</span>';
            }

            // Docs count
            const docCount = row.documents_count || 0;
            const docsBtn = `<button type="button" class="emp-docs-pill docs-employee border-0" data-id="${row.id}" data-name="${escapeHtml(row.name)}" title="Manage Documents">
                <i class="bi bi-files"></i> ${docCount} Docs
            </button>`;

            // Actions
            const editBtn = `<button type="button" class="emp-action-btn is-edit edit-employee" data-id="${row.id}" title="Edit Profile">
                <i class="bi bi-pencil-square"></i>
            </button>`;
            
            const docsActionBtn = `<button type="button" class="emp-action-btn is-docs docs-employee" data-id="${row.id}" data-name="${escapeHtml(row.name)}" title="Documents">
                <i class="bi bi-file-earmark-arrow-up"></i>
            </button>`;

            let deleteBtn = '';
            if (appStatus !== 'approved') {
                deleteBtn = `<button type="button" class="emp-action-btn is-delete delete-employee" data-id="${row.id}" title="Delete Employee">
                    <i class="bi bi-trash3"></i>
                </button>`;
            } else {
                deleteBtn = `<button type="button" class="emp-action-btn is-disabled" title="Approved employee cannot be deleted" disabled>
                    <i class="bi bi-trash3"></i>
                </button>`;
            }

            html += `<tr>
                <td class="ps-3">
                    <div class="d-flex align-items-center gap-2">
                        ${avatarHtml}
                        <div class="min-w-0">
                            <div class="fw-bold text-dark text-truncate" style="font-size: 13.5px;" title="${escapeHtml(row.name)}">${escapeHtml(row.name)}</div>
                            <span class="emp-code-badge">${escapeHtml(row.employee_code || 'EMP')}</span>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="emp-contact-stack">
                        ${emailHtml}
                        ${phoneHtml}
                        ${!emailHtml && !phoneHtml ? '<span class="text-muted small">—</span>' : ''}
                    </div>
                </td>
                <td>
                    <div class="fw-bold text-dark" style="font-size: 12.5px;">${escapeHtml(deptName)}</div>
                    ${desigName ? `<div class="text-muted" style="font-size: 11.5px;">${escapeHtml(desigName)}</div>` : ''}
                </td>
                <td>
                    <span class="emp-branch-badge">${escapeHtml(branchName)}</span>
                    ${shiftName ? `<div class="text-muted mt-1" style="font-size: 11px;"><i class="bi bi-clock me-1"></i>${escapeHtml(shiftName)}</div>` : ''}
                </td>
                <td>
                    <div style="font-size: 12px; font-weight: 600; color: #475569;">${escapeHtml(joinDate)}</div>
                    ${workType ? `<div class="mt-1">${workType}</div>` : ''}
                </td>
                <td>${statusPill}</td>
                <td>${approvalBadge}</td>
                <td class="text-center">${docsBtn}</td>
                <td class="text-center pe-3">
                    <div class="d-inline-flex align-items-center gap-1">
                        ${editBtn}
                        ${docsActionBtn}
                        ${deleteBtn}
                    </div>
                </td>
            </tr>`;
        });

        $('#employeeTableBody').html(html);
        $('#employeeCountInfo').html(`Showing <strong>${total > 0 ? start + 1 : 0}–${end}</strong> of <strong>${total}</strong> employees`);
        renderPagination(total);
    }

    function renderPagination(total) {
        const totalPages = Math.ceil(total / itemsPerPage);
        let pagHtml = '';
        if (totalPages > 1) {
            if (currentPage > 1) pagHtml += `<li class="page-item"><a class="page-link" onclick="changeEmpPage(${currentPage-1})"><i class="bi bi-chevron-left"></i></a></li>`;

            if (totalPages <= 7) {
                for(let i=1; i<=totalPages; i++) pagHtml += `<li class="page-item ${i===currentPage?'active':''}"><a class="page-link" onclick="changeEmpPage(${i})">${i}</a></li>`;
            } else {
                pagHtml += `<li class="page-item ${1===currentPage?'active':''}"><a class="page-link" onclick="changeEmpPage(1)">1</a></li>`;
                if(currentPage > 3) pagHtml += `<li class="page-item disabled"><span class="page-link">…</span></li>`;

                let s = Math.max(2, currentPage - 1);
                let e = Math.min(totalPages - 1, currentPage + 1);
                for(let i=s; i<=e; i++) pagHtml += `<li class="page-item ${i===currentPage?'active':''}"><a class="page-link" onclick="changeEmpPage(${i})">${i}</a></li>`;

                if(currentPage < totalPages - 2) pagHtml += `<li class="page-item disabled"><span class="page-link">…</span></li>`;
                pagHtml += `<li class="page-item ${totalPages===currentPage?'active':''}"><a class="page-link" onclick="changeEmpPage(${totalPages})">${totalPages}</a></li>`;
            }

            if (currentPage < totalPages) pagHtml += `<li class="page-item"><a class="page-link" onclick="changeEmpPage(${currentPage+1})"><i class="bi bi-chevron-right"></i></a></li>`;
        }
        $('#employeePagination').html(pagHtml);
    }

    window.changeEmpPage = function(p) { currentPage = p; renderEmployees(filteredEmployees); };

    window.filterEmployees = function() {
        const q = ($('#employeeSearch').val() || '').toLowerCase().trim();
        const branchVal = $('#filterBranch').val() || '';
        const deptVal = $('#filterDept').val() || '';
        const statusVal = $('#filterStatus').val() || '';
        const approvalVal = $('#filterApproval').val() || '';

        const filtered = allEmployees.filter(emp => {
            const matchesQuery = !q ||
                (emp.name && emp.name.toLowerCase().includes(q)) ||
                (emp.email && emp.email.toLowerCase().includes(q)) ||
                (emp.phone && emp.phone.toLowerCase().includes(q)) ||
                (emp.employee_code && emp.employee_code.toLowerCase().includes(q));

            const matchesBranch = !branchVal || String(emp.branch_id || (emp.branch && emp.branch.id) || '') === String(branchVal);
            const matchesDept = !deptVal || String(emp.department_id || (emp.department_relation && emp.department_relation.id) || '') === String(deptVal);
            const matchesStatus = !statusVal || (emp.status || '').toLowerCase() === statusVal.toLowerCase();
            const matchesApproval = !approvalVal || (emp.approval_status || 'pending').toLowerCase() === approvalVal.toLowerCase();

            return matchesQuery && matchesBranch && matchesDept && matchesStatus && matchesApproval;
        });

        currentPage = 1;
        updateFilterBadge();
        renderEmployees(filtered);
    };

    function updateFilterBadge() {
        const count = [
            $('#filterBranch').val(),
            $('#filterDept').val(),
            $('#filterStatus').val(),
            $('#filterApproval').val()
        ].filter(Boolean).length;
        if (count > 0) {
            $('#filterCountBadge').text(count).show();
            $('#toggleFilterBtn').css({'border-color': '#1D74F9', 'color': '#1D74F9'});
        } else {
            $('#filterCountBadge').hide();
            $('#toggleFilterBtn').css({'border-color': '#E2E8F0', 'color': '#475569'});
        }
    }

    // Filter event listeners
    $('#employeeSearch').on('keyup', filterEmployees);
    $('#filterBranch, #filterDept, #filterStatus, #filterApproval').on('change', function() {
        updateFilterBadge();
        filterEmployees();
    });
    $('#toggleFilterBtn').on('click', function() {
        $('#filterDrawer').slideToggle(200);
        $(this).toggleClass('active');
    });
    $('#resetFiltersBtn').on('click', function() {
        $('#filterBranch').val('');
        $('#filterDept').val('');
        $('#filterStatus').val('');
        $('#filterApproval').val('');
        $('#employeeSearch').val('');
        updateFilterBadge();
        filterEmployees();
    });
    $('#btnRefreshEmployees').on('click', loadEmployees);

    function loadEmployees() {
        $('#employeeTableBody').html('<tr><td colspan="9" class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading employees directory...</td></tr>');
        $.get(listUrl)
            .done(function (rows) {
                allEmployees = rows || [];
                employeeCache = {};
                allEmployees.forEach(row => { employeeCache[row.id] = row; });
                
                updateEmployeeKPIs(allEmployees);
                filterEmployees();
            })
            .fail(function () {
                $('#employeeTableBody').html('<tr><td colspan="9" class="text-center py-4 text-danger"><i class="bi bi-exclamation-triangle me-1"></i> Failed to load employees</td></tr>');
            });
    }

function collectEmployeeForm() {
        const branchId = $('#employee_branch').val();
        const departmentSelect = $('#employee_department_select');
        const designationSelect = $('#employee_designation_select');
        const employmentTypeSelect = $('#employee_employment_type_select');
        const shiftSelect = $('#employee_shift_select');
        const stateSelect = $('#employee_state_select');
        const citySelect = $('#employee_city_select');
        const countrySelect = $('#employee_country_select');

        const departmentName = departmentSelect.val() ? departmentSelect.find('option:selected').text() : '';
        const designationName = designationSelect.val() ? designationSelect.find('option:selected').text() : '';
        const employmentTypeName = employmentTypeSelect.val() ? employmentTypeSelect.find('option:selected').text() : '';
        const stateName = stateSelect.val() ? stateSelect.find('option:selected').text() : '';
        const cityName = citySelect.val() ? citySelect.find('option:selected').text() : '';
        const countryName = countrySelect.val() ? countrySelect.find('option:selected').text() : '';

        return {
            employee_code: $('#employee_code').val().trim(),
            name: $('#employee_name').val().trim(),
            email: $('#employee_email').val().trim(),
            phone: $('#employee_phone').val().trim(),
            branch_id: branchId,
            department_id: departmentSelect.val(),
            designation_id: designationSelect.val(),
            employment_type_id: employmentTypeSelect.val(),
            shift_id: shiftSelect.val(),
            shift_effective_date: $('#employee_shift_effective_date').val(),
            state_id: stateSelect.val(),
            city_id: citySelect.val(),
            country_id: countrySelect.val(),
            designation: designationName,
            employment_type: employmentTypeName,
            department: departmentName,
            state: stateName,
            city: cityName,
            country: countryName,
            date_of_birth: $('#employee_dob').val(),
            anniversary_date: $('#employee_anniversary').val(),
            date_of_joining: $('#employee_doj').val(),
            personal_email: $('#employee_personal_email').val().trim(),
            blood_group: $('#employee_blood_group').val().trim(),
            marital_status: $('#employee_marital_status').val(),
            spouse_name: $('#employee_spouse_name').val().trim(),
            number_of_dependents: $('#employee_dependents').val(),
            passport_number: $('#employee_passport_number').val().trim(),
            passport_expiry: $('#employee_passport_expiry').val(),
            aadhaar_number: $('#employee_aadhaar_number').val().trim(),
            pan_number: $('#employee_pan_number').val().trim(),
            highest_qualification: $('#employee_highest_qualification').val().trim(),
            institution_name: $('#employee_institution_name').val().trim(),
            field_of_study: $('#employee_field_of_study').val().trim(),
            graduation_year: $('#employee_graduation_year').val().trim(),
            grade: $('#employee_grade').val().trim(),
            previous_employer: $('#employee_previous_employer').val().trim(),
            previous_job_title: $('#employee_previous_job_title').val().trim(),
            experience_years: $('#employee_experience_years').val(),
            skills: $('#employee_skills').val().trim(),
            bank_name: $('#employee_bank_name').val().trim(),
            bank_account_number: $('#employee_bank_account').val().trim(),
            ifsc_code: $('#employee_ifsc').val().trim(),
            uan_number: $('#employee_uan').val().trim(),
            pf_number: $('#employee_pf').val().trim(),
            esi_number: $('#employee_esi').val().trim(),
            insurance_provider: $('#employee_insurance_provider').val().trim(),
            insurance_policy_number: $('#employee_insurance_policy').val().trim(),
            insurance_valid_till: $('#employee_insurance_valid').val(),
            medical_conditions: $('#employee_medical_conditions').val().trim(),
            allergies: $('#employee_allergies').val().trim(),
            status: $('#employee_status').val().trim(),
            work_location: $('#employee_work_location').val().trim(),
            address_line: $('#employee_address').val().trim(),
            postal_code: $('#employee_postal').val().trim(),
            emergency_contact_name: $('#employee_emergency_name').val().trim(),
            emergency_contact_relation: $('#employee_emergency_relation').val().trim(),
            emergency_contact_phone: $('#employee_emergency_phone').val().trim(),
            notes: $('#employee_notes').val().trim(),
            is_place_allowed: $('#employee_place_allowed').is(':checked') ? 1 : 0,
            is_tracking: $('#employee_is_tracking').is(':checked') ? 1 : 0,
            is_field_attendance_enable: $('#employee_field_attendance_enable').is(':checked') ? 1 : 0,
            is_login: $('#employee_is_login').is(':checked') ? 1 : 0,
            username: $('#employee_username').val(),
            password: $('#employee_password').val(),
            role_id: $('#employee_role').val(),
            working_type: $('#employee_working_type').val(),
            places: selectedPlaceIds,
            gross_salary: $('#employee_gross_salary').val(),
            salary_structure_id: $('#employee_salary_structure').val(),
            component_breakdown: getComponentBreakdownValues(),
            is_pf_applicable: $('#employee_is_pf_applicable').is(':checked') ? 1 : 0,
            is_esi_applicable: $('#employee_is_esi_applicable').is(':checked') ? 1 : 0
        };
    }

    function populateBranchOptions(selected) {
        const select = $('#employee_branch');
        select.empty().append('<option value="">Select Branch</option>');
        branchOptions.forEach(function (branch) {
            select.append(`<option value="${branch.id}" ${selected && Number(selected) === Number(branch.id) ? 'selected' : ''}>${escapeHtml(branch.name)}</option>`);
        });
    }

    function loadDepartmentOptions(branchId, selectedId) {
        const select = $('#employee_department_select');
        select.empty().append('<option value="">Select Department</option>');
        if (!branchId) {
            return;
        }
        $.get(deptOptionsUrl, { branch_id: branchId })
            .done(function (rows) {
                let actualSelectedId = selectedId;
                if (selectedId === 'find_general') {
                    const defaultDept = rows.find(d => d.name === 'General');
                    if (defaultDept) {
                        actualSelectedId = defaultDept.id;
                    } else {
                        actualSelectedId = '';
                    }
                }
                rows.forEach(function (dept) {
                    select.append(`<option value="${dept.id}" ${actualSelectedId && Number(actualSelectedId) === Number(dept.id) ? 'selected' : ''}>${escapeHtml(dept.name)}</option>`);
                });
            })
            .fail(function () {
                select.append('<option value="">Unable to load</option>');
            });
    }

    function populateDesignationOptions(selectedId) {
        const select = $('#employee_designation_select');
        select.empty().append('<option value="">Select Designation</option>');
        designationOptions.forEach(function (designation) {
            select.append(`<option value="${designation.id}" ${selectedId && Number(selectedId) === Number(designation.id) ? 'selected' : ''}>${escapeHtml(designation.title)}</option>`);
        });
    }

    function populateEmploymentTypeOptions(selectedId) {
        const select = $('#employee_employment_type_select');
        select.empty().append('<option value="">Select Employment Type</option>');
        employmentTypeOptions.forEach(function (type) {
            select.append(`<option value="${type.id}" ${selectedId && Number(selectedId) === Number(type.id) ? 'selected' : ''}>${escapeHtml(type.name)}</option>`);
        });
    }

    function populateShiftOptions(selectedId) {
        const select = $('#employee_shift_select');
        select.empty().append('<option value="">Select Shift</option>');
        shiftOptions.forEach(function (shift) {
            select.append(`<option value="${shift.id}" ${selectedId && Number(selectedId) === Number(shift.id) ? 'selected' : ''}>${escapeHtml(shift.name)}</option>`);
        });
    }

    function populateStateOptions(selectedId) {
        const select = $('#employee_state_select');
        select.empty().append('<option value="">Select State</option>');
        stateOptions.forEach(function (state) {
            select.append(`<option value="${state.id}" ${selectedId && Number(selectedId) === Number(state.id) ? 'selected' : ''}>${escapeHtml(state.state_name)}</option>`);
        });
    }

    function loadCityOptions(stateId, selectedId) {
        const select = $('#employee_city_select');
        select.empty().append('<option value="">Select City</option>');
        if (!stateId) {
            return;
        }
        $.get(cityOptionsUrl, { state_id: stateId })
            .done(function (rows) {
                rows.forEach(function (city) {
                    select.append(`<option value="${city.id}" ${selectedId && Number(selectedId) === Number(city.id) ? 'selected' : ''}>${escapeHtml(city.city_name)}</option>`);
                });
            })
            .fail(function () {
                select.append('<option value="">Unable to load</option>');
            });
    }

    function populateCountryOptions(selectedId, fallbackName) {
        const select = $('#employee_country_select');
        select.empty().append('<option value="">Select Country</option>');
        
        let matchedId = selectedId;
        if (!matchedId && fallbackName) {
            const found = countryOptions.find(c => c.name.toLowerCase() === fallbackName.toLowerCase());
            if (found) matchedId = found.id;
        }

        countryOptions.forEach(function (country) {
            select.append(`<option value="${country.id}" ${matchedId && Number(matchedId) === Number(country.id) ? 'selected' : ''}>${escapeHtml(country.name)}</option>`);
        });
        return matchedId;
    }

    function openEmployeeModal(data) {
        $('#employeeForm')[0].reset();
        // Reset file inputs
        $('#employee_aadhaar_document').val('');
        $('#employee_pan_document').val('');
        $('#employee_education_document').val('');
        
        var entityId = data && data.id ? data.id : '';
        $('#employee_id').val(entityId);
        $('#employeeModalLabel').text(data ? 'Edit Employee' : 'Add Employee');
        $('#employeeError').addClass('d-none').text('');

        if (data) {
            $('#shift_container').hide();
        } else {
            $('#shift_container').show();
        }


        // Profile Picture
        const defaultAvatar = "{{ asset('img/avatar.png') }}"; 
        
        let profilePicUrl = defaultAvatar;
        if (data && data.profile_picture) {
            // Use the named route pattern: profile.picture with ID
            profilePicUrl = `{{ url('profile/picture') }}/${data.id}?t=${new Date().getTime()}`;
        }
        
        $('#modal_profile_preview').attr('src', profilePicUrl).show();
        // Fallback
        $('#modal_profile_preview').off('error').on('error', function() {
             $(this).attr('src', 'https://ui-avatars.com/api/?name=' + (data && data.name ? data.name : 'Employee'));
        });
        
        // Reset file input
        $('#modal_profile_picture_input').val('');

        var branchId = data ? (data.branch_id || (data.branch ? data.branch.id : '')) : '';
        if (!data) {
            const defaultBranch = branchOptions.find(b => b.name === 'General');
            if (defaultBranch) {
                branchId = defaultBranch.id;
            }
        }
        var deptId = data ? (data.department_id || (data.department_relation ? data.department_relation.id : '')) : (branchId ? 'find_general' : '');
        var designationId = data ? (data.designation_id || (data.designation_relation ? data.designation_relation.id : '')) : '';
        var employmentTypeId = data ? (data.employment_type_id || (data.employment_type_relation ? data.employment_type_relation.id : '')) : '';
        var shiftId = data ? (data.shift_id || (data.shift_relation ? data.shift_relation.id : '')) : '';
        var stateId = data ? (data.state_id || (data.state_relation ? data.state_relation.id : '')) : '';
        var cityId = data ? (data.city_id || (data.city_relation ? data.city_relation.id : '')) : '';
        var countryId = data ? (data.country_id || (data.country_relation ? data.country_relation.id : '')) : '';
        var countryFallbackName = data ? data.country : '';
        
        populateBranchOptions(branchId);
        loadDepartmentOptions(branchId, deptId);
        populateDesignationOptions(designationId);
        populateEmploymentTypeOptions(employmentTypeId);
        populateShiftOptions(shiftId);
        populateStateOptions(stateId);
        loadCityOptions(stateId, cityId);
        countryId = populateCountryOptions(countryId, countryFallbackName);
        if (data) {
            $('#employee_code').val(data.employee_code || '');
            $('#employee_name').val(data.name || '');
            $('#employee_email').val(data.email || '');
            $('#employee_phone').val(data.phone || '');
            $('#employee_designation_select').val(designationId || '');
            $('#employee_employment_type_select').val(employmentTypeId || '');
            $('#employee_shift_select').val(shiftId || '');
            $('#employee_shift_effective_date').val(new Date().toISOString().split('T')[0]); // Default to today
            $('#employee_state_select').val(stateId || '');
            $('#employee_country_select').val(countryId || '');
            $('#employee_personal_email').val(data.personal_email || '');
            $('#employee_doj').val(data.date_of_joining ? data.date_of_joining.toString().substring(0, 10) : '');
            $('#employee_dob').val(data.date_of_birth ? data.date_of_birth.toString().substring(0, 10) : '');
            $('#employee_anniversary').val(data.anniversary_date ? data.anniversary_date.toString().substring(0, 10) : '');
            $('#employee_status').val(data.status || 'active');
            $('#employee_work_location').val(data.work_location || '');
            $('#employee_working_type').val(data.working_type || '');
            $('#employee_address').val(data.address_line || '');
            
            if (data.salaries && data.salaries.length > 0) {
                const latestSal = data.salaries[0];
                $('#employee_gross_salary').val(latestSal.gross_salary || '');
                $('#employee_salary_structure').val(latestSal.salary_structure_id || '').trigger('change', [latestSal.component_breakdown]);
                $('#employee_is_pf_applicable').prop('checked', latestSal.is_pf_applicable !== undefined && latestSal.is_pf_applicable !== null ? Boolean(Number(latestSal.is_pf_applicable)) : true);
                $('#employee_is_esi_applicable').prop('checked', latestSal.is_esi_applicable !== undefined && latestSal.is_esi_applicable !== null ? Boolean(Number(latestSal.is_esi_applicable)) : true);
            } else {
                $('#employee_gross_salary').val('');
                $('#employee_salary_structure').val('').trigger('change');
                $('#employee_is_pf_applicable').prop('checked', true);
                $('#employee_is_esi_applicable').prop('checked', true);
            }
            $('#employee_blood_group').val(data.blood_group || '');
            $('#employee_marital_status').val(data.marital_status || '');
            $('#employee_spouse_name').val(data.spouse_name || '');
            $('#employee_dependents').val(data.number_of_dependents || '');
            $('#employee_passport_number').val(data.passport_number || '');
            $('#employee_passport_expiry').val(data.passport_expiry ? data.passport_expiry.toString().substring(0, 10) : '');
            $('#employee_aadhaar_number').val(data.aadhaar_number || '');
            $('#employee_pan_number').val(data.pan_number || '');
            $('#employee_highest_qualification').val(data.highest_qualification || '');
            $('#employee_institution_name').val(data.institution_name || '');
            $('#employee_field_of_study').val(data.field_of_study || '');
            $('#employee_graduation_year').val(data.graduation_year || '');
            $('#employee_grade').val(data.grade || '');
            $('#employee_previous_employer').val(data.previous_employer || '');
            $('#employee_previous_job_title').val(data.previous_job_title || '');
            $('#employee_experience_years').val(data.experience_years || '');
            $('#employee_skills').val(data.skills || '');
            $('#employee_bank_name').val(data.bank_name || '');
            $('#employee_bank_account').val(data.bank_account_number || '');
            $('#employee_ifsc').val(data.ifsc_code || '');
            $('#employee_uan').val(data.uan_number || '');
            $('#employee_pf').val(data.pf_number || '');
            $('#employee_esi').val(data.esi_number || '');
            $('#employee_insurance_provider').val(data.insurance_provider || '');
            $('#employee_insurance_policy').val(data.insurance_policy_number || '');
            $('#employee_insurance_valid').val(data.insurance_valid_till ? data.insurance_valid_till.toString().substring(0, 10) : '');
            $('#employee_medical_conditions').val(data.medical_conditions || '');
            $('#employee_allergies').val(data.allergies || '');
            $('#employee_postal').val(data.postal_code || '');
            $('#employee_emergency_name').val(data.emergency_contact_name || '');
            $('#employee_emergency_relation').val(data.emergency_contact_relation || '');
            $('#employee_emergency_phone').val(data.emergency_contact_phone || '');
            $('#employee_notes').val(data.notes || '');
            
            // Load and display existing documents
            loadEmployeeDocumentsForModal(data.id, data.documents || []);

            // Places
            $('#employee_place_allowed').prop('checked', !!data.is_place_allowed);
            $('#employee_is_tracking').prop('checked', !!data.is_tracking);
            $('#employee_field_attendance_enable').prop('checked', !!data.is_field_attendance_enable);
            $('#login_toggle_container').hide();
            $('#login_credentials_section').hide();
            selectedPlaceIds = [];
            if (data.is_place_allowed) {
                $('#btnSelectPlaces').removeClass('d-none');
                $('#selected_places_count').removeClass('d-none');
                if (data.places && Array.isArray(data.places)) {
                    selectedPlaceIds = data.places.map(p => Number(p.id));
                }
            } else {
                $('#btnSelectPlaces').addClass('d-none');
                $('#selected_places_count').addClass('d-none');
            }
            updateSelectedCount();

        } else {
            // Setup for new employee
             const defaultAvatar = "{{ asset('img/avatar.png') }}";
             $('#modal_profile_preview').attr('src', defaultAvatar);
             $('#modal_profile_picture_input').val('');
             
            $('#employee_status').val('active');
            // Clear document lists for new employee and show upload links
            $('#aadhaar_document_list').html('');
            $('#pan_document_list').html('');
            $('#education_document_list').html('');
            $('#aadhaar_upload_container').show();
            $('#pan_upload_container').show();
            $('#education_upload_container').show();

            // Clear Places
            $('#employee_place_allowed').prop('checked', false);
            $('#employee_is_tracking').prop('checked', false);
            $('#employee_field_attendance_enable').prop('checked', false);
            $('#btnSelectPlaces').addClass('d-none');
            $('#selected_places_count').addClass('d-none');
            selectedPlaceIds = [];
            updateSelectedCount();

            // Login Setup
            $('#login_toggle_container').show();
            $('#employee_is_login').prop('checked', false).trigger('change');
            $('#employee_username').val('');
            $('#employee_password').val('');
            $('#employee_role').val('');
            
            $('#employee_gross_salary').val('');
            $('#employee_salary_structure').val('').trigger('change');
            $('#employee_is_pf_applicable').prop('checked', true);
            $('#employee_is_esi_applicable').prop('checked', true);
        }
        new bootstrap.Modal('#employeeModal').show();
    }

    function loadEmployeeDocumentsForModal(employeeId, documents) {
        // Clear existing document lists
        $('#aadhaar_document_list').html('');
        $('#pan_document_list').html('');
        $('#education_document_list').html('');
        
        // Show all upload links by default
        $('#aadhaar_upload_container').show();
        $('#pan_upload_container').show();
        $('#education_upload_container').show();
        
        if (!documents || documents.length === 0) {
            return;
        }
        
        // Group documents by type
        const aadhaarDocs = documents.filter(doc => doc.document_type === 'Aadhaar');
        const panDocs = documents.filter(doc => doc.document_type === 'PAN');
        const educationDocs = documents.filter(doc => doc.document_type === 'Education');
        
        // Hide upload link if document exists for Aadhaar
        if (aadhaarDocs.length > 0) {
            $('#aadhaar_upload_container').hide();
        }
        
        // Display Aadhaar documents
        if (aadhaarDocs.length > 0) {
            let html = '<div class="existing-documents-list">';
            aadhaarDocs.forEach(function(doc) {
                const fileUrl = doc.file_path ? storageBase + '/' + doc.file_path : '#';
                html += `
                    <div class="document-item-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-file-earmark-pdf text-danger me-2"></i>
                                <div>
                                    <div class="fw-semibold small">${escapeHtml(doc.document_name)}</div>
                                    <small class="text-muted">${doc.created_at ? new Date(doc.created_at).toLocaleDateString() : ''}</small>
                                </div>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <a href="${fileUrl}" target="_blank" class="btn btn-sm btn-outline-primary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger delete-document-inline" 
                                        data-employee-id="${employeeId}" 
                                        data-document-id="${doc.id}" 
                                        data-document-type="Aadhaar"
                                        title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            $('#aadhaar_document_list').html(html);
        }
        
        // Display PAN documents
        if (panDocs.length > 0) {
            let html = '<div class="existing-documents-list">';
            panDocs.forEach(function(doc) {
                const fileUrl = doc.file_path ? storageBase + '/' + doc.file_path : '#';
                html += `
                    <div class="document-item-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-file-earmark-pdf text-danger me-2"></i>
                                <div>
                                    <div class="fw-semibold small">${escapeHtml(doc.document_name)}</div>
                                    <small class="text-muted">${doc.created_at ? new Date(doc.created_at).toLocaleDateString() : ''}</small>
                                </div>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <a href="${fileUrl}" target="_blank" class="btn btn-sm btn-outline-primary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger delete-document-inline" 
                                        data-employee-id="${employeeId}" 
                                        data-document-id="${doc.id}" 
                                        data-document-type="PAN"
                                        title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            $('#pan_document_list').html(html);
        }
        
        // Hide upload link if document exists for PAN
        if (panDocs.length > 0) {
            $('#pan_upload_container').hide();
        }
        
        // Display Education documents
        if (educationDocs.length > 0) {
            let html = '<div class="existing-documents-list">';
            educationDocs.forEach(function(doc) {
                const fileUrl = doc.file_path ? storageBase + '/' + doc.file_path : '#';
                html += `
                    <div class="document-item-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-file-earmark-pdf text-danger me-2"></i>
                                <div>
                                    <div class="fw-semibold small">${escapeHtml(doc.document_name)}</div>
                                    <small class="text-muted">${doc.created_at ? new Date(doc.created_at).toLocaleDateString() : ''}</small>
                                </div>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <a href="${fileUrl}" target="_blank" class="btn btn-sm btn-outline-primary" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger delete-document-inline" 
                                        data-employee-id="${employeeId}" 
                                        data-document-id="${doc.id}" 
                                        data-document-type="Education"
                                        title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            $('#education_document_list').html(html);
        }
        
        // Hide upload link if document exists for Education
        if (educationDocs.length > 0) {
            $('#education_upload_container').hide();
        }
    }

    function saveEmployee() {
        const id = $('#employee_id').val();
        const payloadObject = collectEmployeeForm();
        const method = 'POST'; // Always POST for FormData, use _method=PUT for updates if needed, or just POST for store/update via route handling (API usually accepts PUT/PATCH)
        // However, standard FormData with files usually requires POST. 
        // Laravel method spoofing: append _method field.
        
        let url = storeUrl;
        let finalMethod = 'POST';

        const formData = new FormData();
        formData.append('_token', csrf);
        
        if (id) {
             url = `{{ url('/employees') }}/${id}`;
             formData.append('_method', 'POST'); // Actually, Laravel resource update expects PUT/PATCH.
             // But PHP can't parse multipart/form-data for PUT requests natively.
             // So we must use POST and spoof _method="POST" (wait, actually _method="PUT").
             formData.append('_method', 'POST'); // Correction: Use POST and let the Controller handle it? 
             // Laravel standard: POST to url, with _method=PUT.
             formData.append('_method', 'PUT'); 
        }

        // iterate payloadObject
        for (const key in payloadObject) {
            if (payloadObject.hasOwnProperty(key)) {
                const value = payloadObject[key];
                 if (Array.isArray(value)) {
                    value.forEach(v => formData.append(`${key}[]`, v));
                } else if (value !== null && typeof value === 'object') {
                    formData.append(key, JSON.stringify(value));
                } else if(value !== null && value !== undefined) {
                    formData.append(key, value);
                }
            }
        }
        
        // Append Profile Picture
        const profilePic = document.getElementById('modal_profile_picture_input').files[0];
        if (profilePic) {
            formData.append('profile_picture', profilePic);
        }

        $('#saveEmployeeBtn').prop('disabled', true).text('Saving...');
        
        $.ajax({
            url: url,
            method: finalMethod,
            data: formData,
            processData: false,
            contentType: false,
        })
            .done(function (response) {
                const employeeId = response.employee ? response.employee.id : id;
                
                // Upload documents if files are selected
                uploadEmployeeDocuments(employeeId, function() {
                    // Reload employee data with documents to update the modal display
                    $.get(`{{ url('/employees') }}/${employeeId}`)
                        .done(function(employeeData) {
                            employeeCache[employeeId] = employeeData;
                            if (employeeData.documents) {
                                loadEmployeeDocumentsForModal(employeeId, employeeData.documents);
                            }
                        });
                    bootstrap.Modal.getInstance(document.getElementById('employeeModal')).hide();
                    loadEmployees();
                    $('#saveEmployeeBtn').prop('disabled', false).text('Save');
                });
            })
            .fail(function (xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Unable to save employee.';
                $('#employeeError').removeClass('d-none').text(msg);
                $('#saveEmployeeBtn').prop('disabled', false).text('Save');
            });
    }

    function uploadEmployeeDocuments(employeeId, callback) {
        const documents = [];
        
        // Check for Aadhaar document
        const aadhaarFile = document.getElementById('employee_aadhaar_document').files[0];
        if (aadhaarFile) {
            documents.push({
                file: aadhaarFile,
                document_name: 'Aadhaar Card',
                document_type: 'Aadhaar'
            });
        }
        
        // Check for PAN document
        const panFile = document.getElementById('employee_pan_document').files[0];
        if (panFile) {
            documents.push({
                file: panFile,
                document_name: 'PAN Card',
                document_type: 'PAN'
            });
        }
        
        // Check for Education document
        const educationFile = document.getElementById('employee_education_document').files[0];
        if (educationFile) {
            documents.push({
                file: educationFile,
                document_name: 'Education Certificate',
                document_type: 'Education'
            });
        }
        
        // If no documents to upload, just call callback
        if (documents.length === 0) {
            if (callback) callback();
            return;
        }
        
        // Upload each document
        let uploadCount = 0;
        const totalDocs = documents.length;
        
        documents.forEach(function(doc) {
            const formData = new FormData();
            formData.append('file', doc.file);
            formData.append('document_name', doc.document_name);
            formData.append('document_type', doc.document_type);
            formData.append('_token', csrf);
            
            $.ajax({
                url: `{{ url('/employees') }}/${employeeId}/documents`,
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
            }).done(function() {
                // Hide upload link for the uploaded document type
                if (doc.document_type === 'Aadhaar') {
                    $('#aadhaar_upload_container').hide();
                } else if (doc.document_type === 'PAN') {
                    $('#pan_upload_container').hide();
                } else if (doc.document_type === 'Education') {
                    $('#education_upload_container').hide();
                }
                
                uploadCount++;
                if (uploadCount === totalDocs && callback) {
                    callback();
                }
            }).fail(function() {
                uploadCount++;
                if (uploadCount === totalDocs && callback) {
                    callback();
                }
            });
        });
    }

    function deleteEmployee(id) {
        if (!confirm('Delete this employee?')) return;
        $.ajax({
            url: `{{ url('/employees') }}/${id}`,
            method: 'DELETE',
            data: { _token: csrf },
        }).done(function (res) {
            loadEmployees();
            if (typeof showAlert === 'function') {
                showAlert('success', res.message || 'Employee removed successfully.');
            }
        }).fail(function (xhr) {
            const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to delete employee.';
            if (typeof showAlert === 'function') {
                showAlert('error', msg);
            } else {
                alert(msg);
            }
        });
    }

    function openDocumentModal(employeeId, name) {
        $('#document_employee_id').val(employeeId);
        $('#documentEmployeeName').text(name || '');
        $('#docError').addClass('d-none').text('');
        $('#docListBody').html('<tr><td colspan="5" class="text-center">Loading...</td></tr>');
        new bootstrap.Modal('#documentModal').show();
        loadDocuments(employeeId);
    }

    function loadDocuments(employeeId) {
        $.get(`{{ url('/employees') }}/${employeeId}/documents`)
            .done(function (rows) {
                if (!rows || rows.length === 0) {
                    $('#docListBody').html('<tr><td colspan="5" class="text-center">No documents</td></tr>');
                    return;
                }
                let html = '';
                rows.forEach(function (row) {
                    html += `<tr>
                        <td>${escapeHtml(row.document_name)}</td>
                        <td>${escapeHtml(row.document_type || '')}</td>
                        <td>${row.issued_at || ''}</td>
                        <td>${row.expires_at || ''}</td>
                        <td class="text-center">
                            <a class="btn btn-sm btn-outline-primary" href="${row.file_path ? storageBase + '/' + row.file_path : '#'}" target="_blank"><i class="bi bi-box-arrow-up-right"></i></a>
                            <button class="btn btn-sm btn-danger delete-document" data-employee="${row.employee_id}" data-id="${row.id}"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>`;
                });
                $('#docListBody').html(html);
            })
            .fail(function () {
                $('#docListBody').html('<tr><td colspan="5" class="text-center text-danger">Failed to load documents</td></tr>');
            });
    }

    function uploadDocument() {
        const employeeId = $('#document_employee_id').val();
        const formData = new FormData(document.getElementById('documentForm'));
        formData.append('_token', csrf);

        $('#uploadDocumentBtn').prop('disabled', true).text('Uploading...');
        $.ajax({
            url: `{{ url('/employees') }}/${employeeId}/documents`,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
        }).done(function () {
            $('#documentForm')[0].reset();
            loadDocuments(employeeId);
            loadEmployees();
        }).fail(function (xhr) {
            const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Unable to upload document.';
            $('#docError').removeClass('d-none').text(msg);
        }).always(function () {
            $('#uploadDocumentBtn').prop('disabled', false).text('Upload');
        });
    }

    function deleteDocument(employeeId, documentId) {
        if (!confirm('Delete this document?')) return;
        $.ajax({
            url: `{{ url('/employees') }}/${employeeId}/documents/${documentId}`,
            method: 'DELETE',
            data: { _token: csrf },
        }).done(function () {
            loadDocuments(employeeId);
            loadEmployees();
        }).fail(function () {
            alert('Failed to delete document.');
        });
    }

    // Event bindings
    $('#openEmployeeModal').on('click', function () { openEmployeeModal(null); });
    $('#saveEmployeeBtn').on('click', saveEmployee);
    $('#employee_branch').on('change', function () {
        loadDepartmentOptions($(this).val(), null);
    });

    $('#employee_state_select').on('change', function () {
        loadCityOptions($(this).val(), null);
    });

    $('#employee_salary_structure').on('change', function (e, existingBreakdown) {
        renderSalaryComponentInputs($(this).val(), existingBreakdown || null);
    });

    $('#employee_gross_salary').on('input', function () {
        recalculateComponentsFromGross();
    });

    $(document).on('input', '.comp-breakdown-input', function () {
        recalculateGrossFromComponents();
    });

    $(document).on('click', '.edit-employee', function () {
        const id = $(this).data('id');
        openEmployeeModal(employeeCache[id]);
    });

    $(document).on('click', '.delete-employee', function () {
        deleteEmployee($(this).data('id'));
    });

    $(document).on('click', '.docs-employee', function () {
        openDocumentModal($(this).data('id'), $(this).data('name'));
    });

    $('#uploadDocumentBtn').on('click', uploadDocument);

    $(document).on('click', '.delete-document', function () {
        deleteDocument($(this).data('employee'), $(this).data('id'));
    });

    let selectedPlaceIds = [];
    let placesData = [];
    const placesListUrl = "{{ route('places.list') }}";

    // Preview Image on Select
    $('#modal_profile_picture_input').on('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#modal_profile_preview').attr('src', e.target.result);
            }
            reader.readAsDataURL(file);
        }
    });

    $(document).on('click', '.delete-document-inline', function () {
        const employeeId = $(this).data('employee-id');
        const documentId = $(this).data('document-id');
        const documentType = $(this).data('document-type');
        
        if (!confirm(`Are you sure you want to delete this ${documentType} document?`)) {
            return;
        }
        
        $.ajax({
            url: `{{ url('/employees') }}/${employeeId}/documents/${documentId}`,
            method: 'DELETE',
            data: { _token: csrf },
        }).done(function() {
            // Reload documents for the modal
            const employeeData = employeeCache[employeeId];
            if (employeeData) {
                $.get(`{{ url('/employees') }}/${employeeId}/documents`)
                    .done(function(docs) {
                        // Filter documents by type to show/hide upload links
                        const filteredDocs = docs.filter(doc => ['Aadhaar', 'PAN', 'Education'].includes(doc.document_type));
                        loadEmployeeDocumentsForModal(employeeId, filteredDocs);
                        // Also update the cache
                        employeeData.documents = filteredDocs;
                        employeeCache[employeeId] = employeeData;
                    });
            }
            loadEmployees(); // Refresh the main table
        }).fail(function() {
            alert('Failed to delete document.');
        });
    });

    // --- Places Logic Start ---
    function fetchPlaces(callback) {
        if (placesData.length > 0) {
            if (callback) callback();
            return;
        }
        $.get(placesListUrl).done(function(data) {
            placesData = data;
            renderPlacesList();
            if (callback) callback();
        });
    }

    function renderPlacesList() {
        const list = $('#placesList');
        list.empty();
        if (placesData.length === 0) {
            list.html('<div class="text-center text-muted py-3">No places found. Please add places first.</div>');
            return;
        }

        placesData.forEach(function(place) {
            const placeId = Number(place.id);
            const isSelected = selectedPlaceIds.includes(placeId);
            list.append(`
                <label class="list-group-item list-group-item-action">
                    <input class="form-check-input me-2 place-checkbox" type="checkbox" value="${placeId}" ${isSelected ? 'checked' : ''}>
                    ${escapeHtml(place.placename)}
                    <small class="text-muted ms-1">(${place.radius}m)</small>
                </label>
            `);
        });
        updateSelectAllState();
    }

    function updateSelectAllState() {
        const allChecked = $('.place-checkbox:not(:checked)').length === 0 && $('.place-checkbox').length > 0;
        $('#selectAllPlaces').prop('checked', allChecked);
    }
    
    function updateSelectedCount() {
        const count = selectedPlaceIds.length;
        $('#selected_places_count').text(`${count} places selected`).removeClass('d-none');
    }

    $('#employee_place_allowed').on('change', function() {
        const isChecked = $(this).is(':checked');
        if (isChecked) {
            $('#btnSelectPlaces').removeClass('d-none');
            $('#selected_places_count').removeClass('d-none');
            // Open modal immediately if checking for the first time or consistent with user request
            // User requested: "when check all the places are shown in a new modal"
             fetchPlaces(function() {
                openPlacesModal();
            });
        } else {
            $('#btnSelectPlaces').addClass('d-none');
            $('#selected_places_count').addClass('d-none');
            // Optional: clear selection? 
            // selectedPlaceIds = []; 
            // Just keep them in case they re-check
        }
    });

    $('#btnSelectPlaces').on('click', function() {
        fetchPlaces(function() {
            openPlacesModal();
        });
    });

    function openPlacesModal() {
        // Refresh checkboxes based on current selection
        renderPlacesList();
        new bootstrap.Modal('#placesModal').show();
    }
    
    // Filter places
    $('#placeSearch').on('keyup', function() {
        const val = $(this).val().toLowerCase();
        $('#placesList label').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(val) > -1)
        });
    });

    // Select All
    $('#selectAllPlaces').on('change', function() {
        const isChecked = $(this).is(':checked');
        $('.place-checkbox').prop('checked', isChecked);
    });
    
    // Confirm Selection
    $('#btnConfirmPlaces').on('click', function() {
        selectedPlaceIds = [];
        $('.place-checkbox:checked').each(function() {
            selectedPlaceIds.push(Number($(this).val()));
        });
        updateSelectedCount();
        bootstrap.Modal.getInstance(document.getElementById('placesModal')).hide();
    });
    // --- Places Logic End ---

    $('#employee_is_login').change(function() {
        if ($(this).is(':checked')) {
            $('#login_credentials_section').show();
            if ($('#employee_role option').length <= 1) {
                $.ajax({
                    url: '{{ route("fetchrole") }}',
                    method: 'GET',
                    success: function (roles) {
                        let roleSelect = $('#employee_role');
                        roleSelect.empty().append('<option value="">Select Role</option>');
                        roles.forEach(role => {
                            if (role.role_name !== 'Super Admin' && role.role_name !== 'super_admin') {
                                roleSelect.append(`<option value="${role.id}">${role.role_name}</option>`);
                            }
                        });
                    }
                });
            }
        } else {
            $('#login_credentials_section').hide();
        }
    });

    window.generateRandomUsername = function() {
        let name = $('#employee_name').val().trim().toLowerCase().replace(/[^a-z0-9]/g, '');
        if (!name) name = 'user';
        const randomNum = Math.floor(1000 + Math.random() * 9000);
        $('#employee_username').val(name + randomNum);
    };

    $(document).ready(loadEmployees);
})();
</script>
@endpush
