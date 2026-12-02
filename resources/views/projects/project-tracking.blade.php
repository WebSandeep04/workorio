@extends('layouts.app')

@section('title', 'Projects Tracking')
@section('page_title', 'Projects Tracking')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ time() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  body, .container-fluid, .lms-top-bar, .modal {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
  }
  .container-fluid {
    padding: 0 1.25rem 2rem;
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
    padding: 14px 16px;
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

  /* ── Project Cards Grid ── */
  .projects-cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
    gap: 16px;
    margin-bottom: 1.5rem;
  }

  .proj-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 16px;
    transition: all 0.22s ease;
    cursor: pointer;
    position: relative;
    display: flex;
    flex-direction: column;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
  }
  .proj-card:hover {
    transform: translateY(-3px);
    border-color: #CBD5E1;
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
  }

  /* Favorite Star */
  .favourite-btn {
    position: absolute;
    top: 14px;
    right: 14px;
    background: #F8FAFC !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 8px;
    width: 30px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    color: #94A3B8;
    cursor: pointer;
    transition: all 0.2s ease;
    z-index: 5;
  }
  .favourite-btn:hover {
    color: #F59E0B;
    background: #FFFBEB !important;
    border-color: #FDE68A !important;
    transform: scale(1.1);
  }
  .favourite-btn.active {
    color: #F59E0B;
    background: #FFFBEB !important;
    border-color: #FDE68A !important;
  }
  .favourite-btn.active i {
    filter: drop-shadow(0 1px 3px rgba(245, 158, 11, 0.4));
  }

  @keyframes star-pop {
    0% { transform: scale(1); }
    50% { transform: scale(1.4) rotate(12deg); }
    100% { transform: scale(1.1) rotate(0deg); }
  }
  .favourite-btn.pop {
    animation: star-pop 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  }

  .proj-customer-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11.5px;
    font-weight: 700;
    color: #1D74F9;
    background: #EFF6FF;
    border: 1px solid #DBEAFE;
    border-radius: 6px;
    padding: 2px 8px;
    max-width: calc(100% - 40px);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    margin-bottom: 8px;
  }

  .proj-service-badge {
    display: inline-block;
    font-size: 11px;
    font-weight: 600;
    color: #64748B;
    background: #F1F5F9;
    border: 1px solid #E2E8F0;
    border-radius: 5px;
    padding: 1px 6px;
    margin-bottom: 8px;
  }

  .proj-title {
    font-size: 15px;
    font-weight: 800;
    color: #0F172A;
    line-height: 1.35;
    margin-bottom: 6px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .proj-desc {
    font-size: 12px;
    color: #64748B;
    line-height: 1.45;
    margin-bottom: 12px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 34px;
  }

  .proj-dates {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 11.5px;
    color: #64748B;
    font-weight: 600;
    margin-bottom: 12px;
    padding-bottom: 10px;
    border-bottom: 1px dashed #E2E8F0;
  }
  .proj-dates i {
    color: #94A3B8;
  }

  .proj-progress-wrap {
    margin-bottom: 14px;
  }
  .proj-progress-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 11.5px;
    font-weight: 700;
    margin-bottom: 4px;
  }
  .proj-progress-bar {
    height: 7px;
    background: #F1F5F9;
    border-radius: 999px;
    overflow: hidden;
  }
  .proj-progress-fill {
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(90deg, #1D74F9 0%, #10B981 100%);
    transition: width 0.3s ease;
  }

  /* Status Select Dropdown */
  .proj-status-select {
    font-size: 11.5px;
    font-weight: 700;
    border-radius: 999px;
    padding: 3px 10px;
    border: 1px solid transparent;
    outline: none;
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .proj-status-select.is-ongoing {
    background: #EFF6FF;
    color: #1D4ED8;
    border-color: #BFDBFE;
  }
  .proj-status-select.is-completed {
    background: #ECFDF5;
    color: #047857;
    border-color: #A7F3D0;
  }
  .proj-status-select.is-closed {
    background: #FFFBEB;
    color: #B45309;
    border-color: #FDE68A;
  }

  .proj-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: auto;
    padding-top: 10px;
  }

  .proj-actions {
    display: flex;
    align-items: center;
    gap: 4px;
  }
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
  .proj-act-btn.is-view {
    color: #1D74F9;
    background: #EFF6FF;
    border-color: #DBEAFE;
  }
  .proj-act-btn.is-view:hover {
    background: #1D74F9;
    color: #FFFFFF;
  }
  .proj-act-btn.is-edit {
    color: #475569;
    background: #F8FAFC;
    border-color: #E2E8F0;
  }
  .proj-act-btn.is-edit:hover {
    background: #E2E8F0;
    color: #0F172A;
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

  /* Modal Enhancements */
  .proj-modal .modal-content {
    border-radius: 14px;
    border: 1px solid #E2E8F0;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.15);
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
<div class="container-fluid p-0">

  <!-- Workspace Breadcrumb & Header Bar -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / Projects</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #64748B; font-size: 12px; font-weight: 600;">Tracking</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Projects</span>
        <span>Tracking</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Monitor client project deliverables, service allocations, milestones, and completion status.</p>
    </div>

    <div class="d-flex align-items-center gap-2">
      <!-- Segmented Scope Switcher -->
      <div class="lms-ws-tabs me-1">
        <button type="button" class="lms-ws-tab active status-tab" data-filter="all">
          <i class="bi bi-kanban"></i>
          <span>All Projects</span>
        </button>
        <button type="button" class="lms-ws-tab status-tab" data-filter="starred">
          <i class="bi bi-star-fill text-warning"></i>
          <span>Starred</span>
        </button>
        <a href="{{ route('customer-project') }}" class="lms-ws-tab" style="text-decoration: none;" title="Open Project Modules">
          <i class="bi bi-puzzle"></i>
          <span>Service Setup</span>
        </a>
      </div>

      <!-- Add Project Button -->
      <button type="button" class="btn btn-sm text-white fw-bold d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#addProjectModal" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px; padding: 7px 16px; font-size: 12.5px; box-shadow: 0 4px 12px rgba(29, 116, 249, 0.28); white-space: nowrap;">
        <i class="bi bi-plus-lg"></i> Add Project
      </button>
    </div>
  </div>

  <!-- KPI Metrics Row -->
  <div class="sm-kpi-row">
    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #EFF6FF; color: #1D74F9;">
        <i class="bi bi-kanban-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Projects</div>
        <div style="font-size: 22px; font-weight: 800; color: #1D74F9; line-height: 1.2;" id="kpiTotal">{{ $totalProjects ?? 0 }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">All registered accounts</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #ECFDF5; color: #059669;">
        <i class="bi bi-play-circle-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Ongoing / Active</div>
        <div style="font-size: 22px; font-weight: 800; color: #059669; line-height: 1.2;" id="kpiActive">{{ $activeProjects ?? 0 }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Currently in progress</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #FAF5FF; color: #7C3AED;">
        <i class="bi bi-check-circle-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Completed</div>
        <div style="font-size: 22px; font-weight: 800; color: #7C3AED; line-height: 1.2;" id="kpiCompleted">{{ $completedProjects ?? 0 }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Delivered to clients</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #FFFBEB; color: #D97706;">
        <i class="bi bi-archive-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Closed / On Hold</div>
        <div style="font-size: 22px; font-weight: 800; color: #D97706; line-height: 1.2;" id="kpiClosed">{{ $pendingProjects ?? 0 }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Archived or paused</div>
      </div>
    </div>
  </div>

  <!-- Search & Filter Bar -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="search" placeholder="Search by project name, customer, service, description..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none; transition: border-color 0.15s ease;">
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
      <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" id="btnRefreshProjects" style="height: 38px; border-radius: 9px; font-weight: 600; font-size: 12px; padding: 0 12px;">
        <i class="bi bi-arrow-clockwise"></i> Refresh
      </button>
    </div>
  </div>

  <!-- Modern Collapsible Filter Drawer -->
  <div id="filterDrawer" class="lms-filter-drawer" style="display: none; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 14px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);">
    <div class="row g-3">
      <div class="col-md-4">
        <label for="filter_customer" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-building me-1 text-primary"></i> Customer</label>
        <select class="form-select form-select-sm no-nx-select" id="filter_customer" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Customers</option>
        </select>
      </div>
      <div class="col-md-4">
        <label for="filter_service" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-gear-wide-connected me-1 text-primary"></i> Service</label>
        <select class="form-select form-select-sm no-nx-select" id="filter_service" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Services</option>
        </select>
      </div>
      <div class="col-md-4">
        <label for="filter_status" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-tag me-1 text-primary"></i> Status</label>
        <select class="form-select form-select-sm no-nx-select" id="filter_status" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Statuses</option>
          <option value="Ongoing">Ongoing</option>
          <option value="Completed">Completed</option>
          <option value="Closed">Closed</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Projects Grid View Container -->
  <div id="projectsView">
    <div class="projects-cards-grid" id="projectsGrid">
      <div class="col-12 text-center py-5 text-muted">
        <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div> Loading projects directory...
      </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-3">
      <ul class="pagination pagination-sm m-0" id="projectPagination"></ul>
    </div>
  </div>

</div>

<!-- ── Add Project Modal ── -->
<div class="modal fade proj-modal" id="addProjectModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" style="font-size: 16px;"><i class="bi bi-plus-circle me-1"></i> Add New Project</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="projectForm">
          @csrf
          <div class="row g-3">
            <div class="col-md-12">
              <label for="project_name" class="form-label">Project Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="project_name" name="project_name" placeholder="e.g. Website Redesign & SEO" required>
            </div>
            <div class="col-md-6">
              <label for="customer_id" class="form-label">Customer / Client <span class="text-danger">*</span></label>
              <select class="form-select no-nx-select" id="customer_id" name="customer_id" required>
                <option value="">Select Customer</option>
              </select>
            </div>
            <div class="col-md-6">
              <label for="service_id" class="form-label">Service Package <span class="text-danger">*</span></label>
              <select class="form-select no-nx-select" id="service_id" name="service_id" required>
                <option value="">Select Service</option>
              </select>
            </div>
            <div class="col-md-4">
              <label for="project_status" class="form-label">Status <span class="text-danger">*</span></label>
              <select class="form-select no-nx-select" id="project_status" name="project_status" required>
                <option value="Ongoing" selected>Ongoing</option>
                <option value="Completed">Completed</option>
                <option value="Closed">Closed</option>
              </select>
            </div>
            <div class="col-md-4">
              <label for="start_date" class="form-label">Start Date</label>
              <input type="date" class="form-control" id="start_date" name="start_date">
            </div>
            <div class="col-md-4">
              <label for="end_date" class="form-label">End Date</label>
              <input type="date" class="form-control" id="end_date" name="end_date">
            </div>
            <div class="col-md-12">
              <label for="completed_percentage" class="form-label">Progress Percentage: <span id="add_progress_val" class="fw-bold text-primary">0%</span></label>
              <input type="range" class="form-range" id="completed_percentage" name="completed_percentage" min="0" max="100" value="0" oninput="$('#add_progress_val').text(this.value + '%')">
            </div>
            <div class="col-md-12">
              <label for="description" class="form-label">Project Description</label>
              <textarea class="form-control" id="description" name="description" rows="3" placeholder="Outline deliverables, objectives, milestones..."></textarea>
            </div>
            <div class="col-md-12">
              <label for="sow_document" class="form-label">SOW / Scope Document</label>
              <input type="file" class="form-control" id="sow_document" name="sow_document" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
              <small class="text-muted">Upload Statement of Work (PDF, Word, or image up to 10MB)</small>
            </div>
          </div>
          <div class="modal-footer border-0 px-0 pb-0 mt-3">
            <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-sm text-white fw-bold px-4" id="saveProjectBtn" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none;">Save Project</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- ── Edit Project Modal ── -->
<div class="modal fade proj-modal" id="editProjectModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" style="font-size: 16px;"><i class="bi bi-pencil-square me-1"></i> Edit Project</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="editProjectForm">
          <input type="hidden" id="edit_project_id">
          <div class="row g-3">
            <div class="col-md-12">
              <label for="edit_project_name" class="form-label">Project Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="edit_project_name" required>
            </div>
            <div class="col-md-6">
              <label for="edit_customer_id" class="form-label">Customer / Client <span class="text-danger">*</span></label>
              <select class="form-select no-nx-select" id="edit_customer_id" required>
                <option value="">Select Customer</option>
              </select>
            </div>
            <div class="col-md-6">
              <label for="edit_service_id" class="form-label">Service Package <span class="text-danger">*</span></label>
              <select class="form-select no-nx-select" id="edit_service_id" required>
                <option value="">Select Service</option>
              </select>
            </div>
            <div class="col-md-4">
              <label for="edit_project_status" class="form-label">Status <span class="text-danger">*</span></label>
              <select class="form-select no-nx-select" id="edit_project_status" required>
                <option value="Ongoing">Ongoing</option>
                <option value="Completed">Completed</option>
                <option value="Closed">Closed</option>
              </select>
            </div>
            <div class="col-md-4">
              <label for="edit_start_date" class="form-label">Start Date</label>
              <input type="date" class="form-control" id="edit_start_date">
            </div>
            <div class="col-md-4">
              <label for="edit_end_date" class="form-label">End Date</label>
              <input type="date" class="form-control" id="edit_end_date">
            </div>
            <div class="col-md-12">
              <label for="edit_completed_percentage" class="form-label">Progress Percentage: <span id="edit_progress_val" class="fw-bold text-primary">0%</span></label>
              <input type="range" class="form-range" id="edit_completed_percentage" min="0" max="100" value="0" oninput="$('#edit_progress_val').text(this.value + '%')">
            </div>
            <div class="col-md-12">
              <label for="edit_description" class="form-label">Description</label>
              <textarea class="form-control" id="edit_description" rows="3"></textarea>
            </div>
          </div>
          <div class="modal-footer border-0 px-0 pb-0 mt-3">
            <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-sm text-white fw-bold px-4" id="updateProjectBtn" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none;">Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- ── Update Progress Modal ── -->
<div class="modal fade proj-modal" id="updateProgressModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" style="font-size: 15px;"><i class="bi bi-speedometer2 me-1"></i> Update Progress</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="updateProgressForm">
          <input type="hidden" id="progress_project_id">
          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <label for="new_percentage" class="form-label m-0">Completion</label>
              <span id="quick_progress_val" class="fw-bold text-primary" style="font-size: 16px;">50%</span>
            </div>
            <input type="range" class="form-range" id="new_percentage" min="0" max="100" value="50" oninput="$('#quick_progress_val').text(this.value + '%')">
          </div>
          <div class="d-flex gap-1 mb-3">
            <button type="button" class="btn btn-xs btn-light border flex-grow-1" onclick="$('#new_percentage').val(0).trigger('input')">0%</button>
            <button type="button" class="btn btn-xs btn-light border flex-grow-1" onclick="$('#new_percentage').val(25).trigger('input')">25%</button>
            <button type="button" class="btn btn-xs btn-light border flex-grow-1" onclick="$('#new_percentage').val(50).trigger('input')">50%</button>
            <button type="button" class="btn btn-xs btn-light border flex-grow-1" onclick="$('#new_percentage').val(75).trigger('input')">75%</button>
            <button type="button" class="btn btn-xs btn-light border flex-grow-1" onclick="$('#new_percentage').val(100).trigger('input')">100%</button>
          </div>
          <button type="submit" class="btn btn-sm text-white fw-bold w-100" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none;">Save Progress</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let projectPage = 1;
    let search = '';
    let filterStarred = false;
    let projectDataCache = {};

    // Initial Data Fetch
    fetchProjects();
    fetchOptions();

    // ── Tab Scope Switching (All vs Starred) ──
    $(document).on('click', '.status-tab', function() {
        $('.status-tab').removeClass('active');
        $(this).addClass('active');
        
        let filter = $(this).data('filter');
        filterStarred = (filter === 'starred');
        projectPage = 1;
        fetchProjects();
    });

    // ── Filter Drawer Toggle & Reset ──
    $('#toggleFilterBtn').on('click', function() {
        $('#filterDrawer').slideToggle(200);
        $(this).toggleClass('active');
    });

    $('#resetFiltersBtn').on('click', function() {
        $('#filter_customer').val('');
        $('#filter_service').val('');
        $('#filter_status').val('');
        $('#search').val('');
        search = '';
        updateFilterBadge();
        projectPage = 1;
        fetchProjects();
    });

    function updateFilterBadge() {
        const count = [
            $('#filter_customer').val(),
            $('#filter_service').val(),
            $('#filter_status').val()
        ].filter(Boolean).length;

        if (count > 0) {
            $('#filterCountBadge').text(count).show();
            $('#toggleFilterBtn').css({'border-color': '#1D74F9', 'color': '#1D74F9'});
        } else {
            $('#filterCountBadge').hide();
            $('#toggleFilterBtn').css({'border-color': '#E2E8F0', 'color': '#475569'});
        }
    }

    // ── Search & Filter Triggers ──
    $('#filter_customer, #filter_service, #filter_status').on('change', function() {
        updateFilterBadge();
        projectPage = 1;
        fetchProjects();
    });

    let searchTimer = null;
    $('#search').on('keyup', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function() {
            search = $('#search').val().trim();
            projectPage = 1;
            fetchProjects();
        }, 250);
    });

    $('#btnRefreshProjects').on('click', function() {
        fetchProjects();
    });

    // ── Pagination Click ──
    $(document).on('click', '#projectPagination .page-link', function(e) {
        e.preventDefault();
        let href = $(this).attr('href');
        if (href && href.includes('page=')) {
            projectPage = href.split('page=')[1];
            fetchProjects();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });

    // ── API: Fetch Projects ──
    function fetchProjects() {
        $('#projectsGrid').html('<div class="col-12 text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div> Loading projects...</div>');

        let customerId = $('#filter_customer').val();
        let serviceId = $('#filter_service').val();
        let statusVal = $('#filter_status').val();

        $.ajax({
            url: "{{ route('projects.fetch') }}",
            type: "GET",
            data: { 
                page: projectPage, 
                search: search, 
                customer_id: customerId,
                service_id: serviceId,
                status: statusVal,
                is_starred: filterStarred ? 1 : 0
            },
            success: function(response) {
                renderProjectGrid(response.data || []);
                renderPagination(response, '#projectPagination');
            },
            error: function() {
                $('#projectsGrid').html('<div class="col-12 text-center py-5 text-danger"><i class="bi bi-exclamation-triangle me-1"></i> Failed to load projects.</div>');
            }
        });
    }

    // ── API: Fetch Options (Customers & Services) ──
    function fetchOptions() {
        $.ajax({
            url: "{{ route('projects.options') }}",
            type: "GET",
            success: function(response) {
                let customerOptions = '<option value="">Select Customer</option>';
                let filterOptions = '<option value="">All Customers</option>';
                (response.customers || []).forEach(c => {
                    let label = c.company_name ? `${c.company_name} (${c.name})` : c.name;
                    customerOptions += `<option value="${c.id}">${label}</option>`;
                    filterOptions += `<option value="${c.id}">${label}</option>`;
                });
                $('#customer_id, #edit_customer_id').html(customerOptions);
                $('#filter_customer').html(filterOptions);

                let serviceOptions = '<option value="">Select Service</option>';
                let serviceFilterOptions = '<option value="">All Services</option>';
                (response.services || []).forEach(s => {
                    serviceOptions += `<option value="${s.id}">${s.name}</option>`;
                    serviceFilterOptions += `<option value="${s.id}">${s.name}</option>`;
                });
                $('#service_id, #edit_service_id').html(serviceOptions);
                $('#filter_service').html(serviceFilterOptions);
            }
        });
    }

    // ── Render Project Cards Grid ──
    function renderProjectGrid(data) {
        projectDataCache = {};
        if (!data || data.length === 0) {
            $('#projectsGrid').html(`
                <div class="col-12 text-center py-5 bg-white rounded-3 border" style="grid-column: 1 / -1;">
                  <i class="bi bi-kanban text-muted" style="font-size: 38px;"></i>
                  <h6 class="mt-2 fw-bold text-dark">No projects found</h6>
                  <p class="text-muted small mb-0">Try adjusting your filters or search keywords, or add a new project.</p>
                </div>
            `);
            return;
        }

        let html = '';
        data.forEach(item => {
            projectDataCache[item.id] = item;
            let status = item.status || 'Ongoing';
            let statusClass = 'is-ongoing';
            if (status === 'Completed') statusClass = 'is-completed';
            else if (status === 'Closed') statusClass = 'is-closed';

            let starActiveClass = item.is_favourite ? 'active' : '';
            let starIcon = item.is_favourite ? 'bi-star-fill' : 'bi-star';
            let progress = parseInt(item.completed_percentage) || 0;
            let custName = item.customer ? (item.customer.company_name || item.customer.name) : 'No Customer';
            let servName = item.service ? item.service.name : 'General Service';
            let desc = item.description || 'No description provided.';
            let startDate = item.start_date || 'N/A';
            let endDate = item.end_date || 'N/A';

            html += `
              <div class="proj-card" data-id="${item.id}">
                <button type="button" class="favourite-btn ${starActiveClass}" onclick="toggleFavourite(${item.id}, this, event)" title="Star Project">
                  <i class="bi ${starIcon}"></i>
                </button>

                <div class="proj-customer-chip" title="${custName}">
                  <i class="bi bi-building"></i> ${custName}
                </div>

                <div>
                  <span class="proj-service-badge"><i class="bi bi-gear me-1"></i>${servName}</span>
                </div>

                <div class="proj-title" title="${item.project_name}">
                  ${item.project_name}
                </div>

                <div class="proj-desc" title="${desc}">
                  ${desc}
                </div>

                <div class="proj-dates">
                  <div><i class="bi bi-calendar-event me-1"></i>${startDate}</div>
                  <span class="text-muted">→</span>
                  <div><i class="bi bi-calendar-check me-1"></i>${endDate}</div>
                </div>

                <div class="proj-progress-wrap">
                  <div class="proj-progress-head">
                    <span class="text-muted" style="font-size: 11px;">PROGRESS</span>
                    <div class="d-inline-flex align-items-center gap-1">
                      <span class="text-primary fw-bold">${progress}%</span>
                      <i class="bi bi-pencil-square text-muted cursor-pointer" onclick="openProgressModal(${item.id}, ${progress}, event)" title="Update Progress" style="font-size: 11px; cursor: pointer;"></i>
                    </div>
                  </div>
                  <div class="proj-progress-bar">
                    <div class="proj-progress-fill" style="width: ${progress}%;"></div>
                  </div>
                </div>

                <div class="proj-card-footer">
                  <select class="proj-status-select ${statusClass} no-nx-select" onchange="updateProjectStatus(${item.id}, this, event)">
                    <option value="Ongoing" ${status === 'Ongoing' ? 'selected' : ''}>Ongoing</option>
                    <option value="Completed" ${status === 'Completed' ? 'selected' : ''}>Completed</option>
                    <option value="Closed" ${status === 'Closed' ? 'selected' : ''}>Closed</option>
                  </select>

                  <div class="proj-actions">
                    <a href="/project-tracking/${item.id}" class="proj-act-btn is-view" title="View Project Details" onclick="event.stopPropagation();">
                      <i class="bi bi-arrow-right"></i>
                    </a>
                    <button type="button" class="proj-act-btn is-edit" onclick="openEditModal(${item.id}, event)" title="Edit Project">
                      <i class="bi bi-pencil"></i>
                    </button>
                    <button type="button" class="proj-act-btn is-delete" onclick="confirmDeleteProject(${item.id}, event)" title="Delete Project">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </div>
              </div>
            `;
        });

        $('#projectsGrid').html(html);
    }

    // ── Click Card to Open Detail Page ──
    $(document).on('click', '.proj-card', function(e) {
        if ($(e.target).closest('button, select, a, input, .favourite-btn, .proj-act-btn').length) return;
        const id = $(this).data('id');
        if (id) {
            window.location.href = `/project-tracking/${id}`;
        }
    });

    // ── Toggle Favourite ──
    window.toggleFavourite = function(projectId, btn, evt) {
        if (evt) evt.stopPropagation();
        $.ajax({
            url: `/projects/${projectId}/toggle-favourite`,
            type: 'POST',
            data: { _token: $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                if(response.success) {
                    if(response.is_favourite) {
                        $(btn).addClass('active pop');
                        $(btn).find('i').removeClass('bi-star').addClass('bi-star-fill');
                    } else {
                        $(btn).removeClass('active pop');
                        $(btn).find('i').removeClass('bi-star-fill').addClass('bi-star');
                    }
                    setTimeout(() => { $(btn).removeClass('pop'); }, 350);

                    if (filterStarred && !response.is_favourite) {
                        fetchProjects();
                    }
                }
            }
        });
    };

    // ── Update Project Status (Dropdown on card) ──
    window.updateProjectStatus = function(id, selectElement, evt) {
        if (evt) evt.stopPropagation();
        let newStatus = $(selectElement).val();

        $(selectElement).removeClass('is-ongoing is-completed is-closed');
        if (newStatus === 'Ongoing') $(selectElement).addClass('is-ongoing');
        else if (newStatus === 'Completed') $(selectElement).addClass('is-completed');
        else if (newStatus === 'Closed') $(selectElement).addClass('is-closed');

        $.ajax({
            url: `/projects/${id}/update-status`,
            type: 'PUT',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                status: newStatus
            },
            success: function(response) {
                if(!response.success) {
                    alert(response.message || 'Failed to update status');
                    fetchProjects();
                }
            },
            error: function() {
                alert('Error updating status');
                fetchProjects();
            }
        });
    };

    // ── Update Progress Modal ──
    window.openProgressModal = function(id, percentage, evt) {
        if (evt) evt.stopPropagation();
        $('#progress_project_id').val(id);
        $('#new_percentage').val(percentage);
        $('#quick_progress_val').text(percentage + '%');
        $('#updateProgressModal').modal('show');
    };

    $('#updateProgressForm').on('submit', function(e) {
        e.preventDefault();
        let id = $('#progress_project_id').val();
        let percentage = $('#new_percentage').val();

        $.ajax({
            url: `/projects/${id}/progress`,
            type: 'PATCH',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                completed_percentage: percentage
            },
            success: function() {
                $('#updateProgressModal').modal('hide');
                fetchProjects();
            },
            error: function() {
                alert('Failed to update progress');
            }
        });
    });

    // ── Add Project Submission ──
    $('#saveProjectBtn').on('click', function(e) {
        e.preventDefault();
        let form = document.getElementById('projectForm');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        let formData = new FormData(form);
        let btn = $(this);
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Saving...');

        $.ajax({
            url: "{{ route('projects.store') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function() {
                $('#addProjectModal').modal('hide');
                form.reset();
                $('#add_progress_val').text('0%');
                btn.prop('disabled', false).text('Save Project');
                fetchProjects();
            },
            error: function(xhr) {
                btn.prop('disabled', false).text('Save Project');
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    let errs = Object.values(xhr.responseJSON.errors).flat().join('\n');
                    alert(errs);
                } else {
                    alert('Error saving project.');
                }
            }
        });
    });

    // ── Edit Project Modal & Submission ──
    window.openEditModal = function(id, evt) {
        if (evt) evt.stopPropagation();
        let project = projectDataCache[id];
        if (!project) return;

        $('#edit_project_id').val(project.id);
        $('#edit_project_name').val(project.project_name);
        $('#edit_customer_id').val(project.customer_id);
        $('#edit_service_id').val(project.service_id);
        $('#edit_project_status').val(project.status || 'Ongoing');
        $('#edit_completed_percentage').val(project.completed_percentage || 0);
        $('#edit_progress_val').text((project.completed_percentage || 0) + '%');
        $('#edit_start_date').val(project.start_date || '');
        $('#edit_end_date').val(project.end_date || '');
        $('#edit_description').val(project.description || '');

        $('#editProjectModal').modal('show');
    };

    $('#updateProjectBtn').on('click', function(e) {
        e.preventDefault();
        let id = $('#edit_project_id').val();
        let btn = $(this);
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Saving...');

        let payload = {
            _token: $('meta[name="csrf-token"]').attr('content'),
            project_name: $('#edit_project_name').val(),
            customer_id: $('#edit_customer_id').val(),
            service_id: $('#edit_service_id').val(),
            status: $('#edit_project_status').val(),
            completed_percentage: $('#edit_completed_percentage').val(),
            start_date: $('#edit_start_date').val(),
            end_date: $('#edit_end_date').val(),
            description: $('#edit_description').val()
        };

        $.ajax({
            url: `/projects/${id}`,
            type: "PUT",
            data: payload,
            success: function() {
                $('#editProjectModal').modal('hide');
                btn.prop('disabled', false).text('Save Changes');
                fetchProjects();
            },
            error: function(xhr) {
                btn.prop('disabled', false).text('Save Changes');
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    let errs = Object.values(xhr.responseJSON.errors).flat().join('\n');
                    alert(errs);
                } else {
                    alert('Error updating project.');
                }
            }
        });
    });

    // ── Delete Project ──
    window.confirmDeleteProject = function(id, evt) {
        if (evt) evt.stopPropagation();
        if (confirm('Are you sure you want to delete this project? This will permanently remove its tracking details.')) {
            $.ajax({
                url: `/projects/${id}`,
                type: "DELETE",
                data: { _token: $('meta[name="csrf-token"]').attr('content') },
                success: function() {
                    fetchProjects();
                },
                error: function() {
                    alert('Error deleting project.');
                }
            });
        }
    };

    // ── Render Pagination Links ──
    function renderPagination(response, targetId) {
        let links = '';
        if (response && response.links && response.last_page > 1) {
            response.links.forEach(link => {
                let activeClass = link.active ? 'active' : '';
                let disabledClass = link.url ? '' : 'disabled';
                let label = link.label.replace('&laquo;', '«').replace('&raquo;', '»');
                links += `
                  <li class="page-item ${activeClass} ${disabledClass}">
                    <a class="page-link" href="${link.url || '#'}" style="border-radius: 6px; margin: 0 2px; font-weight: 600; font-size: 12px; color: ${link.active ? '#fff' : '#475569'}; background: ${link.active ? 'linear-gradient(135deg, #1D74F9 0%, #A811F7 100%)' : '#fff'}; border-color: ${link.active ? 'transparent' : '#E2E8F0'};">${label}</a>
                  </li>
                `;
            });
        }
        $(targetId).html(links);
    }

});
</script>
@endpush
