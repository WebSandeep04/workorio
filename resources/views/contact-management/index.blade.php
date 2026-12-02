@extends('layouts.app')

@section('title', 'Contact Management')
@section('page_title', 'Contact Management')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ time() }}">
<style>
  :root {
    --card-radius: 12px;
  }

  body {
    background-color: #F8FAFD;
  }

  .cm-workspace-wrap {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    color: #0F172A;
  }

  /* Workspace Header */
  .cm-header {
    background: transparent;
    margin-bottom: 1.25rem;
  }

  /* KPI Grid */
  .cm-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin-bottom: 1.25rem;
  }

  @media (max-width: 992px) {
    .cm-kpi-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  @media (max-width: 576px) {
    .cm-kpi-grid {
      grid-template-columns: 1fr;
    }
  }

  .cm-kpi-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: var(--card-radius);
    padding: 1rem 1.15rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
  }

  .cm-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.06);
    border-color: #CBD5E1;
  }

  .cm-kpi-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
  }

  .cm-kpi-icon.blue   { background: #EFF6FF; color: #1D74F9; }
  .cm-kpi-icon.green  { background: #ECFDF5; color: #10B981; }
  .cm-kpi-icon.purple { background: #FAF5FF; color: #9333EA; }
  .cm-kpi-icon.amber  { background: #FFFBEB; color: #D97706; }

  .cm-kpi-meta {
    flex: 1;
    min-width: 0;
  }

  .cm-kpi-label {
    font-size: 11px;
    font-weight: 700;
    color: #64748B;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    margin-bottom: 2px;
  }

  .cm-kpi-value {
    font-size: 22px;
    font-weight: 800;
    color: #0F172A;
    line-height: 1.2;
    font-feature-settings: "tnum";
  }

  .cm-kpi-sub {
    font-size: 11.5px;
    color: #94A3B8;
    margin-top: 2px;
  }

  /* Control Bar */
  .cm-control-bar {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: var(--card-radius);
    padding: 0.75rem 1rem;
    margin-bottom: 1rem;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
  }

  .cm-search-box {
    position: relative;
    flex: 1;
    min-width: 240px;
    max-width: 480px;
  }

  .cm-search-box i.bi-search {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #94A3B8;
    font-size: 14px;
    pointer-events: none;
  }

  .cm-search-input {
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

  .cm-search-input:focus {
    background: #FFFFFF;
    border-color: #1D74F9;
    box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.12);
  }

  /* Table styling */
  .cm-table-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: var(--card-radius);
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
    overflow: hidden;
  }

  .cm-table-wrap {
    overflow-x: auto;
    width: 100%;
    -webkit-overflow-scrolling: touch;
  }

  .cm-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 13px;
    margin: 0;
  }

  .cm-table thead th {
    background: #F8FAFD;
    color: #475569;
    font-weight: 700;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    padding: 10px 14px;
    border-bottom: 2px solid #E2E8F0;
    white-space: nowrap;
    position: sticky;
    top: 0;
    z-index: 10;
  }

  .cm-table tbody tr {
    background: #FFFFFF;
    transition: background-color 0.15s ease;
  }

  .cm-table tbody tr:nth-child(even) {
    background: #FAFCFE;
  }

  .cm-table tbody tr:hover {
    background: #F0F5FF !important;
  }

  .cm-table tbody td {
    padding: 11px 14px;
    border-bottom: 1px solid #E2E8F0;
    vertical-align: middle;
    color: #334155;
  }

  /* Contact Identity */
  .cm-avatar {
    width: 34px;
    height: 34px;
    border-radius: 8px;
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

  .cm-name-title {
    font-weight: 700;
    color: #0F172A;
    font-size: 13.5px;
    line-height: 1.3;
  }

  .cm-desig-sub {
    font-size: 11.5px;
    color: #64748B;
  }

  .cm-company-title {
    font-weight: 600;
    color: #1E293B;
    font-size: 13px;
  }

  .cm-industry-badge {
    display: inline-block;
    padding: 2px 7px;
    font-size: 10.5px;
    font-weight: 600;
    border-radius: 5px;
    background: #F1F5F9;
    color: #475569;
    border: 1px solid #E2E8F0;
  }

  /* Action Buttons */
  .cm-action-btn {
    width: 30px;
    height: 30px;
    border-radius: 6px;
    border: 1px solid #E2E8F0;
    background: #FFFFFF;
    color: #64748B;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    transition: all 0.2s ease;
    cursor: pointer;
  }

  .cm-action-btn:hover {
    background: #F8FAFD;
    transform: translateY(-1px);
  }

  .cm-action-btn.view {
    color: #1D74F9;
    border-color: #BFDBFE;
    background: #EFF6FF;
  }

  .cm-action-btn.edit {
    color: #7C3AED;
    border-color: #DDD6FE;
    background: #F5F3FF;
  }

  .cm-action-btn.del {
    color: #DC2626;
    border-color: #FECACA;
    background: #FEF2F2;
  }

  .cm-action-btn.view:hover {
    color: #FFFFFF;
    border-color: #1D74F9;
    background: #1D74F9;
  }

  .cm-action-btn.edit:hover {
    color: #FFFFFF;
    border-color: #7C3AED;
    background: #7C3AED;
  }

  .cm-action-btn.del:hover {
    color: #FFFFFF;
    border-color: #DC2626;
    background: #DC2626;
  }

  /* Modals */
  .modal-content {
    border-radius: 16px !important;
    border: 1px solid #E2E8F0;
    box-shadow: 0 20px 45px rgba(15, 23, 42, 0.15) !important;
    overflow: hidden;
  }

  .modal-header.cm-gradient-header {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important;
    color: #FFFFFF;
    padding: 14px 20px;
    border-bottom: none;
  }

  .modal-header.cm-gradient-header .modal-title {
    font-size: 16px;
    font-weight: 700;
    color: #FFFFFF;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .modal-header.cm-gradient-header .btn-close {
    filter: brightness(0) invert(1);
    opacity: 0.85;
  }

  .modal-header.cm-gradient-header .btn-close:hover {
    opacity: 1;
  }

  .form-label-modern {
    font-size: 12px;
    font-weight: 700;
    color: #334155;
    margin-bottom: 4px;
    text-transform: uppercase;
    letter-spacing: 0.4px;
  }

  .form-control-modern {
    border: 1px solid #CBD5E1;
    border-radius: 8px;
    padding: 7px 12px;
    font-size: 13px;
    color: #0F172A;
    background: #FFFFFF;
    transition: all 0.2s ease;
  }

  .form-control-modern:focus {
    border-color: #1D74F9;
    box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.12);
    outline: none;
  }

  /* Digital Business Card Modal */
  .bizcard-hero {
    background: linear-gradient(135deg, #1D74F9 0%, #7C3AED 100%);
    border-radius: 12px;
    padding: 20px;
    color: #FFFFFF;
    position: relative;
    overflow: hidden;
    margin-bottom: 16px;
    box-shadow: 0 8px 20px rgba(29, 116, 249, 0.2);
  }

  .bizcard-hero::after {
    content: '';
    position: absolute;
    right: -20px;
    top: -20px;
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
    pointer-events: none;
  }

  .bizcard-hero-name {
    font-size: 20px;
    font-weight: 800;
    margin: 0;
    line-height: 1.2;
  }

  .bizcard-hero-desig {
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    opacity: 0.9;
    margin-top: 3px;
  }

  .bizcard-hero-company {
    font-size: 14px;
    font-weight: 700;
    margin-top: 8px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255, 255, 255, 0.18);
    padding: 3px 10px;
    border-radius: 6px;
    backdrop-filter: blur(4px);
  }

  .bizcard-tile {
    background: #F8FAFD;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    padding: 9px 12px;
  }

  .bizcard-tile-label {
    font-size: 10px;
    font-weight: 700;
    color: #64748B;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 2px;
  }

  .bizcard-tile-val {
    font-size: 13px;
    font-weight: 600;
    color: #0F172A;
    word-break: break-word;
  }

  /* Hostinger Pagination */
  .cm-pagination-wrap {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    background: #FFFFFF;
    border-top: 1px solid #E2E8F0;
    flex-wrap: wrap;
    gap: 8px;
  }

  .cm-pagination {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    margin: 0;
    padding: 0;
    list-style: none;
  }

  .cm-page-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 5px 11px;
    font-size: 12.5px;
    font-weight: 600;
    color: #475569;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    text-decoration: none;
    transition: all 0.2s ease;
    min-width: 32px;
    height: 32px;
  }

  .cm-page-link:hover {
    color: #1D74F9;
    border-color: #93C5FD;
    background: #EFF6FF;
  }

  .cm-page-item.active .cm-page-link {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    border-color: transparent;
    color: #FFFFFF;
    box-shadow: 0 2px 6px rgba(29, 116, 249, 0.3);
  }

  .cm-page-item.disabled .cm-page-link {
    color: #94A3B8;
    background: #F8FAFD;
    border-color: #E2E8F0;
    cursor: not-allowed;
    pointer-events: none;
  }
</style>
@endpush

@section('content')
<div class="container-fluid px-3 py-2 cm-workspace-wrap">

  <!-- Workspace Breadcrumb & Header -->
  <div class="cm-header">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-2">
      <div>
        <div class="d-flex align-items-center gap-2 mb-1">
          <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">Sales & Network</span>
          <span style="color: #94A3B8; font-size: 12px;">/</span>
          <span style="color: #64748B; font-size: 12px; font-weight: 600;">Contact Management</span>
        </div>
        <h1 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
          <span>Contact Management</span>
          <span style="background: linear-gradient(135deg, #1D74F9, #A811F7); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Workspace</span>
        </h1>
        <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Manage your business cards, scanned contacts, client directory, and communication channels.</p>
      </div>

      <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-sm d-inline-flex align-items-center gap-2 text-white" id="addBtn" data-bs-toggle="modal" data-bs-target="#contactModal" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 9px; padding: 8px 18px; font-weight: 700; font-size: 13px; box-shadow: 0 4px 14px rgba(29, 116, 249, 0.28);">
          <i class="bi bi-plus-lg"></i>
          <span>Add Contact</span>
        </button>
      </div>
    </div>
  </div>

  <!-- KPI Cards -->
  <div class="cm-kpi-grid">
    <div class="cm-kpi-card">
      <div class="cm-kpi-icon blue">
        <i class="bi bi-people-fill"></i>
      </div>
      <div class="cm-kpi-meta">
        <div class="cm-kpi-label">Total Contacts</div>
        <div class="cm-kpi-value" id="totalContacts">0</div>
        <div class="cm-kpi-sub">Directory Pipeline</div>
      </div>
    </div>

    <div class="cm-kpi-card">
      <div class="cm-kpi-icon green">
        <i class="bi bi-person-plus-fill"></i>
      </div>
      <div class="cm-kpi-meta">
        <div class="cm-kpi-label">New Today</div>
        <div class="cm-kpi-value" id="newToday">0</div>
        <div class="cm-kpi-sub">Fresh Connections</div>
      </div>
    </div>

    <div class="cm-kpi-card">
      <div class="cm-kpi-icon purple">
        <i class="bi bi-envelope-check-fill"></i>
      </div>
      <div class="cm-kpi-meta">
        <div class="cm-kpi-label">With Email</div>
        <div class="cm-kpi-value" id="withEmail">0</div>
        <div class="cm-kpi-sub">Verified Mailboxes</div>
      </div>
    </div>

    <div class="cm-kpi-card">
      <div class="cm-kpi-icon amber">
        <i class="bi bi-telephone-fill"></i>
      </div>
      <div class="cm-kpi-meta">
        <div class="cm-kpi-label">With Phone</div>
        <div class="cm-kpi-value" id="withPhone">0</div>
        <div class="cm-kpi-sub">Direct Call Lines</div>
      </div>
    </div>
  </div>

  <!-- Control & Filter Bar -->
  <div class="cm-control-bar">
    <div class="cm-search-box">
      <i class="bi bi-search"></i>
      <input type="text" class="cm-search-input" id="searchInput" placeholder="Search contacts by name, company, email, phone, city..." autocomplete="off">
    </div>

    <div class="d-flex align-items-center gap-3">
      @if(session('user_role') == 1)
      <div class="d-inline-flex align-items-center gap-2 px-3 py-1 bg-light rounded-pill border" style="font-size: 12.5px;">
        <div class="form-check form-switch m-0" style="min-height: auto;">
          <input class="form-check-input" type="checkbox" id="adminViewAllToggle" style="cursor: pointer;">
          <label class="form-check-label fw-bold text-dark ms-1" for="adminViewAllToggle" style="cursor: pointer;">All Org Contacts</label>
        </div>
      </div>
      @endif

      <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" id="refreshBtn" title="Refresh Contacts" style="border-radius: 8px; font-weight: 600; font-size: 12px; padding: 6px 12px;">
        <i class="bi bi-arrow-clockwise"></i>
        <span>Refresh</span>
      </button>
    </div>
  </div>

  <!-- Main Table Card -->
  <div class="cm-table-card">
    <div class="cm-table-wrap">
      <table class="cm-table">
        <thead>
          <tr>
            <th style="min-width: 220px;">Contact & Designation</th>
            <th style="min-width: 200px;">Company & Industry</th>
            <th style="min-width: 180px;">Email</th>
            <th style="min-width: 150px;">Phone</th>
            <th style="min-width: 180px;">Location</th>
            <th style="min-width: 180px;">Remarks</th>
            <th style="min-width: 110px; text-align: center;">Actions</th>
          </tr>
        </thead>
        <tbody id="contactsTableBody">
          <!-- Rows will be injected via AJAX -->
        </tbody>
      </table>

      <!-- Loading State -->
      <div id="loadingState" class="text-center py-5" style="display: none;">
        <div class="spinner-border text-primary mb-2" role="status" style="width: 2rem; height: 2rem;"></div>
        <p class="text-muted fw-semibold" style="font-size: 13px;">Loading contact directory...</p>
      </div>

      <!-- Empty State -->
      <div id="emptyState" class="text-center py-5" style="display: none;">
        <div style="width: 56px; height: 56px; border-radius: 50%; background: #F1F5F9; color: #94A3B8; display: inline-flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 12px;">
          <i class="bi bi-person-x"></i>
        </div>
        <h6 class="fw-bold text-dark mb-1">No contacts found</h6>
        <p class="text-muted mb-3" style="font-size: 12.5px;">No records match your query or filter criteria.</p>
        <button type="button" class="btn btn-sm btn-primary" onclick="$('#addBtn').click()" style="border-radius: 8px; font-weight: 600; font-size: 12px; background: linear-gradient(135deg, #1D74F9, #A811F7); border: none;">
          <i class="bi bi-plus-lg me-1"></i> Add Contact
        </button>
      </div>
    </div>

    <!-- Pagination & Meta -->
    <div class="cm-pagination-wrap" id="paginationWrap" style="display: none;">
      <div class="text-muted" style="font-size: 12.5px;" id="paginationInfo">
        Showing contacts
      </div>
      <ul class="cm-pagination" id="paginationLinks"></ul>
    </div>
  </div>

</div>

<!-- Add/Edit Contact Modal -->
<div class="modal fade" id="contactModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header cm-gradient-header" style="padding: 10px 18px;">
        <h5 class="modal-title" id="modalTitle" style="font-size: 15px;">
          <i class="bi bi-person-lines-fill"></i>
          <span>Add Contact</span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="background: #FFFFFF; padding: 14px 18px;">
        <form id="contactForm">
          @csrf
          <input type="hidden" id="contactId" name="id">

          <div class="row g-2">
            <!-- Row 1: 3 fields -->
            <div class="col-md-4">
              <label for="name" class="form-label-modern">Full Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control form-control-sm form-control-modern" id="name" name="name" placeholder="e.g. Rahul Sharma" required>
            </div>
            <div class="col-md-4">
              <label for="designation" class="form-label-modern">Designation / Role</label>
              <input type="text" class="form-control form-control-sm form-control-modern" id="designation" name="designation" placeholder="e.g. Managing Director">
            </div>
            <div class="col-md-4">
              <label for="company_name" class="form-label-modern">Company Name</label>
              <input type="text" class="form-control form-control-sm form-control-modern" id="company_name" name="company_name" placeholder="e.g. Acme Industries Ltd">
            </div>

            <!-- Row 2: 3 fields -->
            <div class="col-md-4">
              <label for="industry" class="form-label-modern">Industry</label>
              <input type="text" class="form-control form-control-sm form-control-modern" id="industry" name="industry" placeholder="e.g. Manufacturing, IT">
            </div>
            <div class="col-md-4">
              <label for="email" class="form-label-modern">Email Address</label>
              <input type="email" class="form-control form-control-sm form-control-modern" id="email" name="email" placeholder="name@company.com">
            </div>
            <div class="col-md-4">
              <label for="phone_primary" class="form-label-modern">Phone (Primary)</label>
              <input type="text" class="form-control form-control-sm form-control-modern" id="phone_primary" name="phone_primary" placeholder="+91 98765 43210">
            </div>

            <!-- Row 3: 3 fields -->
            <div class="col-md-4">
              <label for="phone_secondary" class="form-label-modern">Phone (Secondary)</label>
              <input type="text" class="form-control form-control-sm form-control-modern" id="phone_secondary" name="phone_secondary" placeholder="+91 98765 00000">
            </div>
            <div class="col-md-4">
              <label for="website" class="form-label-modern">Website</label>
              <input type="text" class="form-control form-control-sm form-control-modern" id="website" name="website" placeholder="https://example.com">
            </div>
            <div class="col-md-4">
              <label for="city" class="form-label-modern">City</label>
              <input type="text" class="form-control form-control-sm form-control-modern" id="city" name="city" placeholder="Mumbai">
            </div>

            <!-- Row 4: Address + State/Country/Pincode -->
            <div class="col-md-6">
              <label for="address" class="form-label-modern">Street Address</label>
              <input type="text" class="form-control form-control-sm form-control-modern" id="address" name="address" placeholder="Full street address details...">
            </div>
            <div class="col-md-2 col-4">
              <label for="state" class="form-label-modern">State</label>
              <input type="text" class="form-control form-control-sm form-control-modern" id="state" name="state" placeholder="Maharashtra">
            </div>
            <div class="col-md-2 col-4">
              <label for="country" class="form-label-modern">Country</label>
              <input type="text" class="form-control form-control-sm form-control-modern" id="country" name="country" placeholder="India">
            </div>
            <div class="col-md-2 col-4">
              <label for="pincode" class="form-label-modern">Pincode</label>
              <input type="text" class="form-control form-control-sm form-control-modern" id="pincode" name="pincode" placeholder="400001">
            </div>

            <!-- Row 5: Notes -->
            <div class="col-md-6">
              <label for="raw_text" class="form-label-modern">Other Text / Card Data</label>
              <textarea class="form-control form-control-sm form-control-modern" id="raw_text" name="raw_text" rows="2" placeholder="Extracted text or scan contents..."></textarea>
            </div>
            <div class="col-md-6">
              <label for="remark" class="form-label-modern">Remarks / Notes</label>
              <textarea class="form-control form-control-sm form-control-modern" id="remark" name="remark" rows="2" placeholder="Meeting notes, context, or tags..."></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer" style="background: #F8FAFD; border-top: 1px solid #E2E8F0; padding: 10px 18px;">
        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal" style="border-radius: 7px; font-weight: 600; padding: 6px 14px;">Cancel</button>
        <button type="button" class="btn btn-sm text-white" id="saveBtn" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 7px; font-weight: 700; padding: 6px 18px; box-shadow: 0 3px 10px rgba(29, 116, 249, 0.28);">
          <i class="bi bi-check2-circle me-1"></i> Save Contact
        </button>
      </div>
    </div>
  </div>
</div>

<!-- View Card Modal (Digital Business Card) -->
<div class="modal fade" id="viewCardModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
    <div class="modal-content">
      <div class="modal-header cm-gradient-header">
        <h5 class="modal-title">
          <i class="bi bi-card-heading"></i>
          <span>Digital Business Card</span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4" style="background: #FFFFFF;">
        <!-- Card Hero -->
        <div class="bizcard-hero">
          <div class="d-flex align-items-center gap-3">
            <div id="card_avatar" style="width: 52px; height: 52px; border-radius: 12px; background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(8px); display: flex; align-items: center; justify-content: center; font-size: 22px; font-weight: 800; border: 1px solid rgba(255, 255, 255, 0.3);">
              -
            </div>
            <div>
              <h3 class="bizcard-hero-name" id="card_name">-</h3>
              <div class="bizcard-hero-desig" id="card_designation">-</div>
              <div class="bizcard-hero-company">
                <i class="bi bi-buildings"></i>
                <span id="card_company">-</span>
                <span class="opacity-75" style="font-size: 11px;" id="card_industry"></span>
              </div>
            </div>
          </div>
        </div>

        <!-- Contact Channels -->
        <div class="row g-2 mb-3">
          <div class="col-sm-6">
            <div class="bizcard-tile">
              <div class="bizcard-tile-label"><i class="bi bi-envelope text-primary me-1"></i>Email Address</div>
              <div class="bizcard-tile-val" id="card_email">-</div>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="bizcard-tile">
              <div class="bizcard-tile-label"><i class="bi bi-telephone text-success me-1"></i>Primary Phone</div>
              <div class="bizcard-tile-val" id="card_phone">-</div>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="bizcard-tile">
              <div class="bizcard-tile-label"><i class="bi bi-telephone text-secondary me-1"></i>Secondary Phone</div>
              <div class="bizcard-tile-val" id="card_phone_sec">-</div>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="bizcard-tile">
              <div class="bizcard-tile-label"><i class="bi bi-globe text-info me-1"></i>Website</div>
              <div class="bizcard-tile-val" id="card_website">-</div>
            </div>
          </div>
        </div>

        <!-- Location Block -->
        <div class="bizcard-tile mb-3">
          <div class="bizcard-tile-label"><i class="bi bi-geo-alt text-danger me-1"></i>Address & Location</div>
          <div class="bizcard-tile-val" id="card_address">-</div>
          <div class="d-flex flex-wrap gap-3 mt-1 text-muted" style="font-size: 12px;">
            <span><strong class="text-dark">City:</strong> <span id="card_city">-</span></span>
            <span><strong class="text-dark">State:</strong> <span id="card_state">-</span></span>
            <span><strong class="text-dark">Country:</strong> <span id="card_country">-</span></span>
            <span><strong class="text-dark">PIN:</strong> <span id="card_pincode">-</span></span>
          </div>
        </div>

        <!-- Notes / Other Text -->
        <div class="bizcard-tile mb-1" id="card_remark_wrap">
          <div class="bizcard-tile-label"><i class="bi bi-chat-left-text text-warning me-1"></i>Remarks / Notes</div>
          <div class="bizcard-tile-val" id="card_new_remark" style="font-weight: 500; font-size: 12.5px;">-</div>
        </div>
      </div>
      <div class="modal-footer" style="background: #F8FAFD; border-top: 1px solid #E2E8F0; padding: 10px 16px;">
        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- View Details Generic Modal -->
<div class="modal fade" id="viewDetailsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header cm-gradient-header">
        <h5 class="modal-title" id="viewDetailsModalTitle">
          <i class="bi bi-info-circle"></i>
          <span>Details</span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4" id="viewDetailsModalBody" style="word-wrap: break-word; white-space: pre-wrap; font-size: 13.5px; line-height: 1.6; color: #1E293B; background: #FFFFFF;">
      </div>
      <div class="modal-footer" style="background: #F8FAFD; border-top: 1px solid #E2E8F0; padding: 10px 16px;">
        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Close</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function showAlert(type, message) {
  const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
  const icon = type === 'success' ? '<i class="bi bi-check-circle-fill me-2"></i>' : '<i class="bi bi-exclamation-triangle-fill me-2"></i>';
  const alertHtml = `
    <div class="alert ${alertClass} alert-dismissible fade show position-fixed d-flex align-items-center" style="top: 24px; right: 24px; z-index: 99999; min-width: 320px; box-shadow: 0 8px 24px rgba(0,0,0,0.12); border-radius: 10px;">
      ${icon}
      <div class="flex-grow-1">${message}</div>
      <button type="button" class="btn-close ms-2" data-bs-dismiss="alert"></button>
    </div>
  `;
  $('body').append(alertHtml);
  setTimeout(() => $('.alert').fadeOut(400, function() { $(this).remove(); }), 3500);
}

$(document).ready(function() {
    let currentPage = 1;
    let search = '';
    let viewAll = false;

    // Initial Load
    fetchStats();
    fetchContacts();

    // Refresh button
    $('#refreshBtn').click(function() {
        const $btn = $(this);
        $btn.find('i').addClass('spin');
        fetchStats();
        fetchContacts();
        setTimeout(() => $btn.find('i').removeClass('spin'), 600);
    });

    // Admin Toggle Listener
    $('#adminViewAllToggle').change(function() {
        viewAll = $(this).is(':checked');
        currentPage = 1;
        fetchContacts();
        fetchStats();
    });

    // Debounce search
    let timeout = null;
    $('#searchInput').on('keyup', function() {
        clearTimeout(timeout);
        search = $(this).val();
        timeout = setTimeout(function() {
            currentPage = 1;
            fetchContacts();
        }, 350);
    });

    // Handle Pagination click
    $(document).on('click', '.cm-page-link', function(e) {
        e.preventDefault();
        let page = $(this).data('page');
        if(page && page !== currentPage) {
            currentPage = page;
            fetchContacts();
        }
    });

    // Open Modal for Add
    $('#addBtn').click(function() {
        $('#modalTitle').html('<i class="bi bi-person-plus-fill me-1"></i> Add Contact');
        $('#contactForm')[0].reset();
        $('#contactId').val('');
    });

    // Save Contact
    $('#saveBtn').click(function() {
        let id = $('#contactId').val();
        let url = id ? "{{ route('contactmanagement.update', ':id') }}".replace(':id', id) : "{{ route('contactmanagement.store') }}";
        let method = id ? 'PUT' : 'POST';

        let formData = $('#contactForm').serialize();

        $.ajax({
            url: url,
            method: method,
            data: formData,
            success: function(response) {
                $('#contactModal').modal('hide');
                showAlert('success', response.message);
                fetchContacts();
                fetchStats();
            },
            error: function(xhr) {
                if(xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let msg = '';
                    $.each(errors, function(key, value) {
                        msg += value[0] + '<br>';
                    });
                    showAlert('danger', msg);
                } else {
                    showAlert('danger', 'Something went wrong while saving');
                }
            }
        });
    });

    // Edit Contact
    $(document).on('click', '.edit-btn', function() {
        let id = $(this).data('id');
        $.get("{{ route('contactmanagement.edit', ':id') }}".replace(':id', id), function(data) {
            $('#modalTitle').html('<i class="bi bi-pencil-square me-1"></i> Edit Contact');
            $('#contactId').val(data.id);
            $('#name').val(data.name);
            $('#company_name').val(data.company_name);
            $('#industry').val(data.industry);
            $('#designation').val(data.designation);
            $('#email').val(data.email);
            $('#phone_primary').val(data.phone_primary);
            $('#phone_secondary').val(data.phone_secondary);
            $('#website').val(data.website);
            $('#address').val(data.address);
            $('#raw_text').val(data.raw_text);
            $('#remark').val(data.remark);
            $('#city').val(data.city);
            $('#state').val(data.state);
            $('#country').val(data.country);
            $('#pincode').val(data.pincode);
            $('#contactModal').modal('show');
        });
    });

    // View Card Logic
    $(document).on('click', '.view-card-btn', function() {
        let id = $(this).data('id');
        $.get("{{ route('contactmanagement.edit', ':id') }}".replace(':id', id), function(data) {
             const v = (val) => (val && String(val).trim() !== '') ? val : '—';

             let name = v(data.name);
             let initial = name !== '—' ? name.charAt(0).toUpperCase() : '?';

             $('#card_avatar').text(initial);
             $('#card_name').text(name);
             $('#card_designation').text(v(data.designation));
             $('#card_company').text(v(data.company_name));
             $('#card_industry').text(data.industry ? `(${data.industry})` : '');

             // Email
             if(data.email) {
                 $('#card_email').html(`<a href="mailto:${data.email}" class="text-primary text-decoration-none fw-semibold">${data.email}</a>`);
             } else {
                 $('#card_email').text('—');
             }

             // Phone
             if(data.phone_primary) {
                 $('#card_phone').html(`<a href="tel:${data.phone_primary}" class="text-dark text-decoration-none fw-semibold">${data.phone_primary}</a>`);
             } else {
                 $('#card_phone').text('—');
             }

             if(data.phone_secondary) {
                 $('#card_phone_sec').html(`<a href="tel:${data.phone_secondary}" class="text-dark text-decoration-none fw-semibold">${data.phone_secondary}</a>`);
             } else {
                 $('#card_phone_sec').text('—');
             }

             // Website
             if(data.website) {
                 let href = data.website.startsWith('http') ? data.website : 'https://' + data.website;
                 $('#card_website').html(`<a href="${href}" target="_blank" class="text-info text-decoration-none fw-semibold">${data.website} <i class="bi bi-box-arrow-up-right" style="font-size:11px;"></i></a>`);
             } else {
                 $('#card_website').text('—');
             }

             $('#card_address').text(v(data.address));
             $('#card_city').text(v(data.city));
             $('#card_state').text(v(data.state));
             $('#card_country').text(v(data.country));
             $('#card_pincode').text(v(data.pincode));

             let notes = [data.remark, data.raw_text].filter(Boolean).join('\n\n');
             $('#card_new_remark').text(notes ? notes : 'No additional notes provided.');

             $('#viewCardModal').modal('show');
        });
    });

    // Delete Contact
    $(document).on('click', '.delete-btn', function() {
        if(confirm('Are you sure you want to delete this contact?')) {
            let id = $(this).data('id');
            $.ajax({
                url: "{{ route('contactmanagement.destroy', ':id') }}".replace(':id', id),
                method: 'DELETE',
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    showAlert('success', response.message);
                    fetchContacts();
                    fetchStats();
                },
                error: function() {
                    showAlert('danger', 'Failed to delete contact');
                }
            });
        }
    });

    function fetchStats() {
        $.get("{{ route('contactmanagement.stats') }}", { view_all: viewAll }, function(data) {
            $('#totalContacts').text(Number(data.total_contacts || 0).toLocaleString());
            $('#newToday').text(Number(data.new_today || 0).toLocaleString());
            $('#withEmail').text(Number(data.with_email || 0).toLocaleString());
            $('#withPhone').text(Number(data.with_phone || 0).toLocaleString());
        });
    }

    function fetchContacts() {
        $('#loadingState').show();
        $('#contactsTableBody').hide();
        $('#emptyState').hide();
        $('#paginationWrap').hide();

        $.ajax({
            url: "{{ route('contactmanagement.fetch') }}",
            data: {
                page: currentPage,
                search: search,
                view_all: viewAll
            },
            success: function(response) {
                $('#loadingState').hide();
                let rows = '';

                const formatTruncated = (text, label, max = 28) => {
                    if(!text) return '<span class="text-muted">—</span>';
                    let str = String(text).trim();
                    if(str.length > max) {
                        let safeContent = str.replace(/"/g, '&quot;');
                        return `<span class="view-details" data-bs-toggle="modal" data-bs-target="#viewDetailsModal" data-title="${label}" data-content="${safeContent}" style="cursor:pointer; color:#1D74F9; font-weight:500;">${str.substring(0, max)}... <i class="bi bi-info-circle ms-1" style="font-size:10px;"></i></span>`;
                    }
                    return `<span style="color:#334155;">${str}</span>`;
                };

                if (response.data && response.data.length > 0) {
                    $.each(response.data, function(index, contact) {
                        let name = contact.name ? contact.name.trim() : 'Unnamed Contact';
                        let initial = name.charAt(0).toUpperCase();
                        let desig = contact.designation ? contact.designation.trim() : '';

                        let company = contact.company_name ? contact.company_name.trim() : '—';
                        let industry = contact.industry ? contact.industry.trim() : '';

                        let emailHtml = contact.email ?
                            `<a href="mailto:${contact.email}" class="text-decoration-none text-primary fw-semibold d-inline-flex align-items-center gap-1" title="${contact.email}"><i class="bi bi-envelope"></i><span>${contact.email}</span></a>` :
                            `<span class="text-muted">—</span>`;

                        let phoneHtml = contact.phone_primary ?
                            `<a href="tel:${contact.phone_primary}" class="text-decoration-none text-dark fw-semibold d-inline-flex align-items-center gap-1" style="font-family:monospace; font-size:12.5px;"><i class="bi bi-telephone text-success"></i><span>${contact.phone_primary}</span></a>` :
                            `<span class="text-muted">—</span>`;

                        let locationParts = [contact.city, contact.state].filter(Boolean);
                        let locStr = locationParts.length > 0 ? locationParts.join(', ') : (contact.address ? contact.address : '—');
                        let locHtml = locStr !== '—' ?
                            `<div class="d-inline-flex align-items-center gap-1 text-secondary" title="${locStr}"><i class="bi bi-geo-alt text-danger" style="font-size:11px;"></i><span>${formatTruncated(locStr, 'Address & Location', 25)}</span></div>` :
                            `<span class="text-muted">—</span>`;

                        let remarkStr = contact.remark ? contact.remark : (contact.raw_text ? contact.raw_text : '');
                        let remarkHtml = formatTruncated(remarkStr, 'Remarks & Scan Data', 24);

                        rows += `<tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="cm-avatar">${initial}</div>
                                    <div>
                                        <div class="cm-name-title">${name}</div>
                                        ${desig ? `<div class="cm-desig-sub">${desig}</div>` : ''}
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <div class="cm-company-title">${company}</div>
                                    ${industry ? `<span class="cm-industry-badge mt-1">${industry}</span>` : ''}
                                </div>
                            </td>
                            <td>${emailHtml}</td>
                            <td>${phoneHtml}</td>
                            <td>${locHtml}</td>
                            <td>${remarkHtml}</td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <button class="cm-action-btn view view-card-btn" data-id="${contact.id}" title="View Business Card">
                                        <i class="bi bi-card-heading"></i>
                                    </button>
                                    <button class="cm-action-btn edit edit-btn" data-id="${contact.id}" title="Edit Contact">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="cm-action-btn del delete-btn" data-id="${contact.id}" title="Delete Contact">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>`;
                    });

                    $('#contactsTableBody').html(rows).show();
                    renderPagination(response);
                    $('#paginationWrap').show();
                } else {
                    $('#emptyState').show();
                    $('#contactsTableBody').empty();
                    $('#paginationWrap').hide();
                }
            },
            error: function() {
                $('#loadingState').hide();
                showAlert('danger', 'Failed to load contacts');
            }
        });
    }

    function renderPagination(response) {
        let pagination = $('#paginationLinks');
        pagination.empty();

        const current = response.current_page || 1;
        const last = response.last_page || 1;
        const total = response.total || 0;
        const from = response.from || (total > 0 ? 1 : 0);
        const to = response.to || total;

        $('#paginationInfo').html(`Showing <strong>${from}–${to}</strong> of <strong>${total.toLocaleString()}</strong> contacts`);

        if (last <= 1) {
            return;
        }

        // Prev
        pagination.append(`
            <li class="cm-page-item ${current === 1 ? 'disabled' : ''}">
                <a class="cm-page-link" href="#" data-page="${current - 1}" title="Previous Page">
                    <i class="bi bi-chevron-left"></i>
                </a>
            </li>
        `);

        // Windowed pages
        let startPage = Math.max(1, current - 2);
        let endPage = Math.min(last, current + 2);

        if (startPage > 1) {
            pagination.append(`<li class="cm-page-item"><a class="cm-page-link" href="#" data-page="1">1</a></li>`);
            if (startPage > 2) {
                pagination.append(`<li class="cm-page-item disabled"><span class="cm-page-link">…</span></li>`);
            }
        }

        for (let i = startPage; i <= endPage; i++) {
            pagination.append(`
                <li class="cm-page-item ${i === current ? 'active' : ''}">
                    <a class="cm-page-link" href="#" data-page="${i}">${i}</a>
                </li>
            `);
        }

        if (endPage < last) {
            if (endPage < last - 1) {
                pagination.append(`<li class="cm-page-item disabled"><span class="cm-page-link">…</span></li>`);
            }
            pagination.append(`<li class="cm-page-item"><a class="cm-page-link" href="#" data-page="${last}">${last}</a></li>`);
        }

        // Next
        pagination.append(`
            <li class="cm-page-item ${current === last ? 'disabled' : ''}">
                <a class="cm-page-link" href="#" data-page="${current + 1}" title="Next Page">
                    <i class="bi bi-chevron-right"></i>
                </a>
            </li>
        `);
    }

    // View Details Modal Handler
    $('#viewDetailsModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var title = button.data('title') || 'Details';
        var content = button.data('content') || '';
        var modal = $(this);
        modal.find('#viewDetailsModalTitle span').text(title);
        modal.find('#viewDetailsModalBody').text(content);
    });
});
</script>
@endpush
