@extends('layouts.app')

@section('title', 'Quotations')
@section('page_title', 'Quotations')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<style>
  .summary-cards {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 14px;
  }

  .sc {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
    text-decoration: none;
  }

  .sc-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 8px;
  }

  .sc-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .sc-val {
    line-height: 1.15;
    font-variant-numeric: tabular-nums;
  }

  .sc-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
  }

  .sc-pill {
    border-radius: 999px;
    line-height: 1.4;
  }

  .filterBox {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
    gap: 12px 14px;
  }

  .filterBox > div {
    margin-bottom: 0 !important;
  }

  .filterBox .form-label-modern {
    display: flex;
    align-items: center;
    gap: 5px;
  }

  .table-search {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .table-search-field {
    flex: 1;
    display: inline-flex;
    align-items: center;
    gap: 8px;
  }

  .table-search-field input {
    border: none;
    background: transparent;
    width: 100%;
    outline: none;
  }

  .table-search-btn {
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
  }

  .btn-reset-filters {
    height: 40px;
    padding: 0 15px;
    border-radius: 10px;
    border: 1px solid #DADCE5;
    background: #FFFFFF;
    color: #1D1E20;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    white-space: nowrap;
    transition: background-color 0.14s ease, border-color 0.14s ease;
  }

  .btn-reset-filters:hover {
    background: #F4F5FA;
    border-color: #C5C8D6;
  }

  .modern-card {
    padding: 0;
    margin-bottom: 10px;
  }

  .data-table-card .modern-card-body {
    padding: 0;
  }

  .data-table-card .custom-table {
    border-collapse: separate;
    border-spacing: 0;
    width: 100%;
    margin: 0;
    table-layout: auto;
    min-width: 100%;
    background: transparent;
  }

  .data-table-card .custom-table thead th {
    text-transform: uppercase;
    text-align: left;
    white-space: nowrap;
  }

  .data-table-card .custom-table tbody td {
    text-align: left;
    vertical-align: middle;
    background: transparent;
    white-space: nowrap;
  }

  .data-table-card .custom-table tbody td:last-child {
    min-width: 130px !important;
    max-width: 165px !important;
  }

  .data-table-card .custom-table tbody tr {
    transition: background-color 0.12s ease;
  }

  .data-table-card .custom-table tbody tr:last-child td {
    border-bottom: none;
  }

  .quote-no-text {
    font-weight: 600;
    color: #1D1E20;
    font-variant-numeric: tabular-nums;
  }

  .quote-amount-text {
    font-weight: 600;
    color: #1D1E20;
    font-variant-numeric: tabular-nums;
  }

  .version-pill {
    display: inline-flex;
    align-items: center;
    padding: 3px 9px;
    border-radius: 999px;
    background: #F4F5FA;
    border: 1px solid #E6E8F0;
    color: #1D1E20;
    font-size: 12px;
    font-weight: 600;
    font-variant-numeric: tabular-nums;
  }

  /* Soft-Tinted Pastel Icon Action Buttons (Matching KPI Icon Chips) */
  .action-buttons {
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }

  .btn-q-action {
    width: 32px;
    height: 32px;
    padding: 0;
    border-radius: 9px;
    border: 1px solid transparent;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    line-height: 1;
    cursor: pointer;
    text-decoration: none;
    transition: background-color 0.14s ease, border-color 0.14s ease, color 0.14s ease, transform 0.14s ease;
  }

  .btn-q-action:hover {
    transform: translateY(-1px);
  }

  .btn-q-action.is-pdf {
    background: #FEF2F2;
    border-color: #FEE2E2;
    color: #DC2626;
  }

  .btn-q-action.is-pdf:hover {
    background: #FEE2E2;
    border-color: #FCA5A5;
    color: #B91C1C;
  }

  .btn-q-action.is-revise {
    background: #EEF2FF;
    border-color: #E0E7FF;
    color: #434AFA;
  }

  .btn-q-action.is-revise:hover {
    background: #E0E7FF;
    border-color: #C7D2FE;
    color: #3239DB;
  }

  .btn-q-action.is-history {
    background: #FFF7ED;
    border-color: #FFEDD5;
    color: #D97706;
  }

  .btn-q-action.is-history:hover {
    background: #FFEDD5;
    border-color: #FDBA74;
    color: #B45309;
  }

  .btn-q-outline {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 11px;
    border-radius: 8px;
    border: 1px solid #DADCE5;
    background: #FFFFFF;
    color: #1D1E20;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: background-color 0.14s ease, border-color 0.14s ease;
  }

  .btn-q-outline:hover {
    background: #F4F5FA;
    border-color: #B4B8CC;
    color: #1D1E20;
  }

  .pagination {
    gap: 4px;
  }

  .loading-state,
  .empty-state {
    text-align: center;
    padding: 36px 20px;
    font-size: 13px;
  }

  .loading-state i {
    font-size: 20px;
    color: #434AFA;
    display: inline-block;
    animation: spin 1s linear infinite;
  }

  .empty-state i {
    font-size: 26px;
    color: #CBD5E1;
  }

  @keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
  }

  /* Revision History Modal Table */
  #revisionModal .modal-header {
    padding: 16px 20px;
  }

  #revisionModal .modal-title {
    font-size: 15.5px;
    font-weight: 700;
    color: #1D1E20;
  }

  #revisionModal .rev-table th {
    background: #F7F8FC;
    color: #525563;
    font-size: 11.5px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    padding: 11px 16px;
    border-bottom: 1px solid #E6E8F0;
  }

  #revisionModal .rev-table td {
    font-size: 13.5px;
    color: #1D1E20;
    padding: 11px 16px;
    border-bottom: 1px solid #EEF0F6;
    vertical-align: middle;
  }

  #revisionModal .rev-table tbody tr:last-child td {
    border-bottom: none;
  }

  /* ── Create / Revise Quotation Modal (Hostinger Clean Form UI) ── */
  #quotationModal .modal-dialog {
    max-width: 980px;
  }

  #quotationModal .modal-header {
    padding: 16px 22px;
    background: #FFFFFF !important;
    border-bottom: 1px solid #EEF0F6 !important;
  }

  #quotationModal .modal-title-wrap {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  #quotationModal .modal-title {
    font-size: 16px;
    font-weight: 700;
    color: #1D1E20;
    margin: 0;
  }

  #quotationModal .q-rev-badge {
    display: inline-flex;
    align-items: center;
    padding: 2px 9px;
    border-radius: 999px;
    background: #FFF7ED;
    border: 1px solid #FED7AA;
    color: #C2410C;
    font-size: 11.5px;
    font-weight: 600;
  }

  #quotationModal .modal-body {
    padding: 20px 22px;
    background: #FFFFFF;
  }

  #quotationModal .modal-footer {
    padding: 14px 22px;
    background: #F7F8FC !important;
    border-top: 1px solid #EEF0F6 !important;
    gap: 10px;
  }

  .q-sec-hdr {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 12px;
  }

  .q-sec-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #1D1E20;
    letter-spacing: -0.01em;
    margin: 0;
  }

  .q-panel-box {
    background: #F9FAFD;
    border: 1px solid #E6E8F0;
    border-radius: 12px;
    padding: 14px 16px;
    margin-bottom: 18px;
  }

  .q-field-lbl {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: #363840;
    margin-bottom: 5px;
  }

  .q-input {
    width: 100%;
    height: 38px;
    padding: 6px 11px;
    border-radius: 10px;
    border: 1px solid #DADCE5;
    background: #FFFFFF;
    color: #1D1E20;
    font-size: 13px;
    transition: border-color 0.14s ease, box-shadow 0.14s ease;
  }

  .q-input:hover {
    border-color: #B4B8CC;
  }

  .q-input:focus {
    outline: none;
    border-color: #434AFA;
    box-shadow: 0 0 0 3px rgba(67, 74, 250, 0.1);
  }

  textarea.q-input {
    height: auto;
    padding: 9px 12px;
    line-height: 1.5;
  }

  .q-product-card {
    background: #F9FAFD;
    border: 1px solid #E6E8F0;
    border-radius: 12px;
    padding: 13px 14px;
    margin-bottom: 10px;
  }

  .q-product-card .nx-auto-trigger {
    height: 38px !important;
    min-height: 38px !important;
    border-radius: 10px !important;
    border: 1px solid #DADCE5 !important;
    font-size: 13px !important;
  }

  .q-disc-group {
    display: flex;
    align-items: stretch;
  }

  .q-disc-group .q-input {
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
    border-right: none;
  }

  .q-disc-unit {
    width: 46px;
    flex-shrink: 0;
    height: 38px;
    border: 1px solid #DADCE5;
    border-top-right-radius: 10px;
    border-bottom-right-radius: 10px;
    background: #F1F2F8;
    color: #1D1E20;
    font-size: 12.5px;
    font-weight: 600;
    text-align: center;
    padding: 0 4px;
    cursor: pointer;
    outline: none;
  }

  .q-amount-input {
    background: #EEF2FF !important;
    border-color: #D7DCFA !important;
    color: #434AFA !important;
    font-weight: 700 !important;
    font-variant-numeric: tabular-nums;
  }

  .btn-q-del-row {
    width: 38px;
    height: 38px;
    padding: 0;
    border-radius: 10px;
    border: 1px solid #FECACA;
    background: #FFFFFF;
    color: #DC2626;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background-color 0.14s ease, border-color 0.14s ease;
  }

  .btn-q-del-row:hover {
    background: #FEF2F2;
    border-color: #EF4444;
  }

  .q-global-disc-wrap {
    display: flex;
    align-items: center;
    gap: 8px;
    max-width: 260px;
  }

  .q-disc-toggle {
    display: inline-flex;
    background: #F1F2F8;
    border: 1px solid #DADCE5;
    border-radius: 10px;
    padding: 3px;
    flex-shrink: 0;
  }

  .q-disc-toggle button {
    border: none;
    background: transparent;
    color: #525563;
    font-size: 13px;
    font-weight: 600;
    width: 38px;
    height: 30px;
    border-radius: 7px;
    cursor: pointer;
    transition: all 0.14s ease;
  }

  .q-disc-toggle button.active {
    background: #FFFFFF;
    color: #1D1E20;
    box-shadow: 0 1px 2px rgba(29, 30, 32, 0.08);
  }

  .q-totals-card {
    background: #F7F8FC;
    border: 1px solid #E6E8F0;
    border-radius: 14px;
    padding: 16px 18px;
  }

  .q-total-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 13.5px;
    color: #525563;
    margin-bottom: 8px;
    font-variant-numeric: tabular-nums;
  }

  .q-total-row strong {
    color: #1D1E20;
    font-weight: 600;
  }

  .q-total-row.is-grand {
    margin-top: 10px;
    margin-bottom: 0;
    padding-top: 10px;
    border-top: 1px solid #DADCE5;
    font-size: 16px;
    font-weight: 700;
    color: #1D1E20;
  }

  .q-total-row.is-grand strong {
    color: #434AFA;
    font-size: 17px;
    font-weight: 700;
  }

  .q-modal-alert {
    padding: 10px 14px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 500;
    margin-bottom: 14px;
    display: none;
    align-items: center;
    gap: 8px;
  }

  .q-modal-alert.is-error {
    display: flex;
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: #B91C1C;
  }

  .btn-q-primary {
    height: 38px;
    padding: 0 18px;
    border-radius: 10px;
    border: none;
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    color: #FFFFFF;
    font-size: 13.5px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(29, 116, 249, 0.28);
    transition: all 0.2s ease;
  }

  .btn-q-primary:hover:not(:disabled) {
    background: linear-gradient(135deg, #1664db 0%, #950ede 100%);
    transform: translateY(-0.5px);
    box-shadow: 0 4px 14px rgba(168, 17, 247, 0.35);
  }

  .btn-q-primary:disabled {
    opacity: 0.65;
    cursor: not-allowed;
  }

  .btn-q-cancel {
    height: 38px;
    padding: 0 16px;
    border-radius: 10px;
    border: 1px solid #DADCE5;
    background: #FFFFFF;
    color: #1D1E20;
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.14s ease, border-color 0.14s ease;
  }

  .btn-q-cancel:hover {
    background: #F4F5FA;
    border-color: #B4B8CC;
  }

  .q-spin {
    display: inline-block;
    animation: spin 1s linear infinite;
  }

  @media (max-width: 767px) {
    .summary-cards {
      grid-template-columns: 1fr;
    }
  }
</style>
<link rel="stylesheet" href="{{ asset('css/hostinger-ui.css') }}?v={{ file_exists(public_path('css/hostinger-ui.css')) ? filemtime(public_path('css/hostinger-ui.css')) : '1' }}">
@endpush

@section('content')
<div class="container-fluid px-2">
  <!-- Summary KPI Cards (Hostinger Ultra-Light Micro-Dot Style) -->
  <div class="summary-cards">
    <div class="sc">
      <div class="sc-top">
        <span class="sc-label">Total Quotations</span>
        <span class="sc-icon c-indigo">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
        </span>
      </div>
      <div class="sc-val"><span id="totalQuotations">0</span></div>
      <div class="sc-foot">
        <span class="sc-pill">All Quotations</span>
      </div>
    </div>

    <div class="sc">
      <div class="sc-top">
        <span class="sc-label">Overall Value</span>
        <span class="sc-icon c-emerald">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h12"/><path d="M6 8h12"/><path d="M6 13l8.5 8"/><path d="M6 13h3a4 4 0 0 0 0-8"/></svg>
        </span>
      </div>
      <div class="sc-val"><span id="totalValue">₹0</span></div>
      <div class="sc-foot">
        <span class="sc-pill">Quoted Pipeline</span>
      </div>
    </div>

    <div class="sc">
      <div class="sc-top">
        <span class="sc-label">This Month</span>
        <span class="sc-icon c-amber">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </span>
      </div>
      <div class="sc-val"><span id="monthQuotations">0</span></div>
      <div class="sc-foot">
        <span class="sc-pill">Current Month</span>
      </div>
    </div>
  </div>

  <!-- Filter Panel (Clean White Hostinger Card with Searchable Nexora Dropdowns) -->
  <div class="filterBox">
    <div>
      <label for="filter_user" class="form-label-modern">
        <i class="bi bi-person"></i> Executive
      </label>
      <select class="form-select form-control-modern" id="filter_user">
        <option value="">All Executives</option>
      </select>
    </div>

    <div>
      <label for="filter_customer" class="form-label-modern">
        <i class="bi bi-person-badge"></i> Customer
      </label>
      <select class="form-select form-control-modern" id="filter_customer">
        <option value="">All Customers</option>
      </select>
    </div>

    <div>
      <label for="filter_prospect" class="form-label-modern">
        <i class="bi bi-person-lines-fill"></i> Prospect
      </label>
      <select class="form-select form-control-modern" id="filter_prospect">
        <option value="">All Prospects</option>
      </select>
    </div>

    <div>
      <label for="customer_type" class="form-label-modern">
        <i class="bi bi-tag"></i> Type
      </label>
      <select class="form-select form-control-modern" id="customer_type">
        <option value="">All Types</option>
        <option value="customer">Customer</option>
        <option value="prospect">Prospect</option>
      </select>
    </div>

    <div>
      <label for="filter_from_date" class="form-label-modern">
        <i class="bi bi-calendar-event"></i> From Date
      </label>
      <input type="date" class="form-control form-control-modern" id="filter_from_date">
    </div>

    <div>
      <label for="filter_to_date" class="form-label-modern">
        <i class="bi bi-calendar-check"></i> To Date
      </label>
      <input type="date" class="form-control form-control-modern" id="filter_to_date">
    </div>
  </div>

  <!-- Search + Reset + New Quotation Toolbar -->
  <div class="table-search">
    <div class="table-search-field">
      <i class="bi bi-search"></i>
      <input type="text" id="searchInput" placeholder="Search by quotation number or customer name...">
    </div>
    <button type="button" class="btn-reset-filters" id="resetFiltersBtn" onclick="resetAllFilters()" style="display:none;">
      <i class="bi bi-arrow-counterclockwise"></i> Reset
    </button>
    <button type="button" class="table-search-btn" onclick="openCreateQuotationModal()">
      <i class="bi bi-plus-lg"></i> New Quotation
    </button>
  </div>

  <!-- Clean High-Contrast Sticky-Header Data Table -->
  <div class="modern-card data-table-card">
    <div class="modern-card-body">
      <div class="table-responsive">
        <table class="table custom-table" id="quotationsTable">
          <thead>
            <tr>
              <th>Quotation No.</th>
              <th>Customer / Prospect</th>
              <th>Executive</th>
              <th>Total Amount</th>
              <th>Versions</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="quotationsBody">
            <tr>
              <td colspan="6" class="loading-state">
                <i class="bi bi-arrow-repeat"></i>
                <p class="mt-2 mb-0">Loading quotations...</p>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="table-range-meta" id="paginationRangeInfo">
    Showing 0-0 from 0 data
  </div>

  <div class="mt-2 d-flex justify-content-center">
    <ul class="pagination" id="paginationLinks"></ul>
  </div>
</div>

<!-- Revisions History Modal -->
<div class="modal fade" id="revisionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title m-0">Revision History: <span id="revQuoteNo"></span></h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle m-0 rev-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Version</th>
                <th>Date</th>
                <th class="text-end">Action</th>
              </tr>
            </thead>
            <tbody id="revBody"></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Create / Revise Quotation Modal -->
<div class="modal fade" id="quotationModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <div class="modal-title-wrap">
          <h5 class="modal-title" id="quotationModalTitle">Create Quotation</h5>
          <span class="q-rev-badge" id="quotationRevBadge" style="display:none;">Revision</span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <div class="q-modal-alert" id="qModalAlert"></div>

        <form id="quotationModalForm" onsubmit="return false;">
          <!-- Quotation Details -->
          <div class="q-sec-hdr">
            <h6 class="q-sec-title">Quotation Details</h6>
          </div>
          <div class="q-panel-box">
            <div class="row g-3">
              <div class="col-md-4">
                <label class="q-field-lbl" for="q_customer_type">Customer Type <span class="text-danger">*</span></label>
                <select class="form-select" id="q_customer_type" name="customer_type">
                  <option value="">Select Type</option>
                  <option value="customer">Customer</option>
                  <option value="prospect">Prospect</option>
                </select>
              </div>
              <div class="col-md-8">
                <label class="q-field-lbl" for="q_customer_id" id="q_customer_lbl">Customer / Prospect <span class="text-danger">*</span></label>
                <select class="form-select" id="q_customer_id" name="customer_id">
                  <option value="">Select Customer / Prospect</option>
                </select>
              </div>
              <div class="col-12">
                <label class="q-field-lbl" for="q_subject">Subject</label>
                <input type="text" class="q-input" id="q_subject" name="subject" placeholder="Enter quotation subject...">
              </div>
            </div>
          </div>

          <!-- Products -->
          <div class="q-sec-hdr">
            <h6 class="q-sec-title">Products</h6>
            <button type="button" class="btn-q-outline" onclick="addModalProductRow()">
              <i class="bi bi-plus-lg"></i> Add Product
            </button>
          </div>
          <div id="qProductsContainer"></div>

          <!-- Discount, Terms & Live Totals -->
          <div class="row g-3 mt-2">
            <div class="col-lg-7">
              <div class="mb-3">
                <label class="q-field-lbl" for="q_discount">Overall Discount</label>
                <div class="q-global-disc-wrap">
                  <input type="number" class="q-input" id="q_discount" value="0" min="0" step="0.01" oninput="updateModalTotals()">
                  <div class="q-disc-toggle" id="qGlobalDiscToggle">
                    <button type="button" class="active" data-disc-type="percentage" onclick="setGlobalDiscType('percentage', this)">%</button>
                    <button type="button" data-disc-type="fixed" onclick="setGlobalDiscType('fixed', this)">₹</button>
                  </div>
                </div>
              </div>
              <div>
                <label class="q-field-lbl" for="q_payment_terms">Terms & Conditions</label>
                <textarea class="q-input" id="q_payment_terms" rows="4" placeholder="Enter terms separated by new lines..."></textarea>
                <small class="text-muted" style="font-size:11.5px;">Edits here apply only to this quotation.</small>
              </div>
            </div>
            <div class="col-lg-5">
              <div class="q-totals-card">
                <div class="q-total-row">
                  <span>Subtotal</span>
                  <strong id="q-preview-subtotal">₹ 0.00</strong>
                </div>
                <div class="q-total-row">
                  <span>Discount</span>
                  <strong id="q-preview-discount">₹ 0.00</strong>
                </div>
                <div class="q-total-row">
                  <span>Taxable Amount</span>
                  <strong id="q-preview-taxable">₹ 0.00</strong>
                </div>
                <div class="q-total-row">
                  <span>GST (18%)</span>
                  <strong id="q-preview-gst">₹ 0.00</strong>
                </div>
                <div class="q-total-row is-grand">
                  <span>Grand Total</span>
                  <strong id="q-preview-total">₹ 0.00</strong>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn-q-cancel" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn-q-primary" id="qSaveBtn" onclick="saveModalQuotation()">
          <i class="bi bi-check2-circle"></i> Save Quotation
        </button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
const perPage = 20;
let currentPage = 1;
let searchTimer = null;

function escHtml(str) {
  return String(str == null ? '' : str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

function updateResetBtnVisibility() {
  const hasAny = !!(
    $('#filter_user').val() ||
    $('#filter_customer').val() ||
    $('#filter_prospect').val() ||
    $('#customer_type').val() ||
    $('#filter_from_date').val() ||
    $('#filter_to_date').val() ||
    ($('#searchInput').val() || '').trim()
  );
  $('#resetFiltersBtn').toggle(hasAny);
}

function resetAllFilters() {
  ['filter_user', 'filter_customer', 'filter_prospect', 'customer_type'].forEach(function (id) {
    $('#' + id).val('');
    if (window.NexoraSelect) window.NexoraSelect.sync(document.getElementById(id));
  });
  $('#filter_from_date, #filter_to_date, #searchInput').val('');
  $('#filter_from_date, #filter_to_date').trigger('change');
  updateResetBtnVisibility();
  loadQuotations(1);
}

$(document).ready(function () {
  loadUsers();
  loadCustomers();
  loadProspects();
  loadQuotations(1);

  $('#filter_user, #filter_customer, #filter_prospect, #filter_from_date, #filter_to_date, #customer_type').on('change', function () {
    updateResetBtnVisibility();
    loadQuotations(1);
  });

  $('#searchInput').on('input', function () {
    updateResetBtnVisibility();
    clearTimeout(searchTimer);
    searchTimer = setTimeout(function () {
      loadQuotations(1);
    }, 300);
  });

  $(document).on('click', '#paginationLinks .page-link', function (e) {
    e.preventDefault();
    const page = $(this).data('page');
    if (page) loadQuotations(page);
  });

  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.get('history')) {
    openHistoryById(urlParams.get('history'));
  }
});

function loadUsers() {
  $.get("{{ route('quotation.users') }}").done(function (resp) {
    let html = '<option value="">All Executives</option>';
    (resp || []).forEach(function (u) {
      html += `<option value="${u.id}">${escHtml(u.name)}</option>`;
    });
    $('#filter_user').html(html);
    if (window.NexoraSelect) window.NexoraSelect.sync(document.getElementById('filter_user'));
  });
}

function loadCustomers() {
  $.get("{{ route('quotation.customers') }}").done(function (resp) {
    let html = '<option value="">All Customers</option>';
    (resp || []).forEach(function (c) {
      const label = c.name + (c.company_name ? ` (${c.company_name})` : '');
      html += `<option value="${c.id}">${escHtml(label)}</option>`;
    });
    $('#filter_customer').html(html);
    if (window.NexoraSelect) window.NexoraSelect.sync(document.getElementById('filter_customer'));
  });
}

function loadProspects() {
  $.get("{{ route('quotation.prospects') }}").done(function (resp) {
    let html = '<option value="">All Prospects</option>';
    (resp || []).forEach(function (p) {
      const label = p.prospectus_name + (p.contact_person ? ` (${p.contact_person})` : '');
      html += `<option value="${p.id}">${escHtml(label)}</option>`;
    });
    $('#filter_prospect').html(html);
    if (window.NexoraSelect) window.NexoraSelect.sync(document.getElementById('filter_prospect'));
  });
}

function loadQuotations(page = 1) {
  currentPage = page;
  const params = {
    page: page,
    search: $('#searchInput').val(),
    created_by: $('#filter_user').val(),
    customer_id: $('#filter_customer').val(),
    prospect_id: $('#filter_prospect').val(),
    from_date: $('#filter_from_date').val(),
    to_date: $('#filter_to_date').val(),
    customer_type: $('#customer_type').val(),
    per_page: perPage
  };

  $('#quotationsBody').html('<tr><td colspan="6" class="loading-state"><i class="bi bi-arrow-repeat"></i><p class="mt-2 mb-0">Loading quotations...</p></td></tr>');

  $.get("{{ route('quotation.list') }}", params)
    .done(function (resp) {
      const data = resp.data || [];
      renderTable(data);
      renderPagination(resp);
      updateSummary(resp);
    })
    .fail(function () {
      $('#quotationsBody').html('<tr><td colspan="6" class="empty-state"><i class="bi bi-exclamation-triangle"></i><p class="mt-2 mb-0">Failed to load quotations.</p></td></tr>');
    });
}

function updateSummary(resp) {
  const s = resp.summary || {};
  const totalQ = s.total_quotations != null ? s.total_quotations : (resp.total || 0);
  const overallVal = Number(s.overall_value || 0);
  const thisMonth = Number(s.this_month || 0);

  $('#totalQuotations').text(Number(totalQ).toLocaleString('en-IN'));
  $('#totalValue').text('₹' + Math.round(overallVal).toLocaleString('en-IN'));
  $('#monthQuotations').text(thisMonth.toLocaleString('en-IN'));
}

function renderTable(data) {
  if (!data.length) {
    $('#quotationsBody').html('<tr><td colspan="6" class="empty-state"><i class="bi bi-inbox"></i><p class="mt-2 mb-0">No quotations found.</p></td></tr>');
    return;
  }

  let html = '';
  data.forEach(function (r) {
    const qNo = r.quotation_number || '-';
    const safeQNo = escHtml(qNo);
    const jsQNo = String(qNo).replace(/\\/g, '\\\\').replace(/'/g, "\\'");
    const customer = r.customer_display || r.customer_name || '-';
    const executive = r.creator_name || '-';
    const amount = Number(r.total_amount || r.grand_total || 0);
    const version = r.version || 1;
    const fileUrl = r.file_url || '';
    const id = r.id;

    html += `
      <tr>
        <td><span class="quote-no-text">${safeQNo}</span></td>
        <td>${escHtml(customer)}</td>
        <td>${escHtml(executive)}</td>
        <td><span class="quote-amount-text">₹${amount.toLocaleString('en-IN')}</span></td>
        <td><span class="version-pill">v${escHtml(version)}</span></td>
        <td>
          <div class="action-buttons">
            <a href="${escHtml(fileUrl)}" target="_blank" class="btn-q-action is-pdf" title="Download PDF">
              <i class="bi bi-file-earmark-pdf"></i>
            </a>
            <button type="button" class="btn-q-action is-revise" onclick="reviseQuote('${jsQNo}')" title="Revise Quotation">
              <i class="bi bi-pencil-square"></i>
            </button>
            <button type="button" class="btn-q-action is-history" onclick="openRevisionHistory('${id}', '${jsQNo}')" title="Revision History">
              <i class="bi bi-clock-history"></i>
            </button>
          </div>
        </td>
      </tr>
    `;
  });
  $('#quotationsBody').html(html);
}

function renderPagination(data) {
  const $container = $('#paginationLinks');
  const current = data.current_page || 1;
  const last = data.last_page || 1;

  $container.empty();
  if (last > 1) {
    $container.append(`
      <li class="page-item ${current === 1 ? 'disabled' : ''}">
        <a class="page-link" href="#" data-page="${Math.max(1, current - 1)}">
          <i class="bi bi-chevron-left"></i> Previous
        </a>
      </li>
    `);
    $container.append(`
      <li class="page-item active">
        <span class="page-link">${current} / ${last}</span>
      </li>
    `);
    $container.append(`
      <li class="page-item ${current === last ? 'disabled' : ''}">
        <a class="page-link" href="#" data-page="${Math.min(last, current + 1)}">
          Next <i class="bi bi-chevron-right"></i>
        </a>
      </li>
    `);
    $container.show();
  } else {
    $container.hide();
  }

  updateRangeInfo(data.from, data.to, data.total);
}

function updateRangeInfo(from, to, total) {
  const safeTotal = Number(total) || 0;
  const safeFrom = safeTotal === 0 ? 0 : (Number(from) || 1);
  const safeTo = safeTotal === 0 ? 0 : (Number(to) || safeFrom);
  $('#paginationRangeInfo').text(`Showing ${safeFrom.toLocaleString('en-IN')}-${safeTo.toLocaleString('en-IN')} from ${safeTotal.toLocaleString('en-IN')} data`);
}

function reviseQuote(no) {
  openReviseQuotationModal(no);
}

/* ==========================================================================
   Create / Revise Quotation Popup Modal Logic
   ========================================================================== */
let qModalProducts = [];
let qModalCustomers = [];
let qModalProspects = [];
let qModalSettings = null;
let qActiveRevisionNo = null;
let qGlobalDiscType = 'percentage';
let qRowSeq = 0;

function qRound2(n) {
  return Math.round((Number(n || 0) + Number.EPSILON) * 100) / 100;
}

function showQModalAlert(msg) {
  const $box = $('#qModalAlert');
  if (!msg) {
    $box.removeClass('is-error').hide().empty();
    return;
  }
  $box.addClass('is-error').html('<i class="bi bi-exclamation-circle"></i><span>' + escHtml(msg) + '</span>').show();
  const body = document.querySelector('#quotationModal .modal-body');
  if (body) body.scrollTop = 0;
}

function showQToast(type, message) {
  if (typeof Swal !== 'undefined') {
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: type === 'error' ? 'error' : 'success',
      title: message,
      showConfirmButton: false,
      timer: 2800,
      timerProgressBar: true
    });
  }
}

function ensureModalResources() {
  const reqs = [];
  if (!qModalProducts.length) {
    reqs.push($.get("{{ route('quotation.products') }}").done(function (r) { qModalProducts = r || []; }));
  }
  if (!qModalSettings) {
    reqs.push($.get("{{ route('quotation.setup.get') }}").done(function (r) { if (r && r.data) qModalSettings = r.data; }));
  }
  return $.when.apply($, reqs);
}

function loadModalEntities(type, selectedId) {
  const $sel = $('#q_customer_id');
  const $lbl = $('#q_customer_lbl');

  if (type === 'customer') {
    $lbl.html('Customer <span class="text-danger">*</span>');
    const fill = function (list) {
      let html = '<option value="">Select Customer</option>';
      (list || []).forEach(function (c) {
        const label = c.company_name ? `${c.name} (${c.company_name})` : c.name;
        html += `<option value="${c.id}">${escHtml(label)}</option>`;
      });
      $sel.html(html);
      if (selectedId) $sel.val(String(selectedId));
      if (window.NexoraSelect) window.NexoraSelect.sync($sel[0]);
    };
    if (qModalCustomers.length) {
      fill(qModalCustomers);
      return $.Deferred().resolve().promise();
    }
    return $.get("{{ route('quotation.customers') }}").done(function (r) {
      qModalCustomers = r || [];
      fill(qModalCustomers);
    });
  } else if (type === 'prospect') {
    $lbl.html('Prospect <span class="text-danger">*</span>');
    const fill = function (list) {
      let html = '<option value="">Select Prospect</option>';
      (list || []).forEach(function (p) {
        const label = p.contact_person ? `${p.prospectus_name} (${p.contact_person})` : p.prospectus_name;
        html += `<option value="${p.id}">${escHtml(label)}</option>`;
      });
      $sel.html(html);
      if (selectedId) $sel.val(String(selectedId));
      if (window.NexoraSelect) window.NexoraSelect.sync($sel[0]);
    };
    if (qModalProspects.length) {
      fill(qModalProspects);
      return $.Deferred().resolve().promise();
    }
    return $.get("{{ route('quotation.prospects') }}").done(function (r) {
      qModalProspects = r || [];
      fill(qModalProspects);
    });
  } else {
    $lbl.html('Customer / Prospect <span class="text-danger">*</span>');
    $sel.html('<option value="">Select Customer / Prospect</option>');
    if (window.NexoraSelect) window.NexoraSelect.sync($sel[0]);
    return $.Deferred().resolve().promise();
  }
}

function resetQuotationModalForm() {
  qActiveRevisionNo = null;
  qGlobalDiscType = 'percentage';
  showQModalAlert('');

  $('#quotationModalTitle').text('Create Quotation');
  $('#quotationRevBadge').hide();
  $('#qSaveBtn').prop('disabled', false).html('<i class="bi bi-check2-circle"></i> Save Quotation');

  $('#q_customer_type').val('');
  if (window.NexoraSelect) window.NexoraSelect.sync(document.getElementById('q_customer_type'));
  loadModalEntities('');

  $('#q_subject').val('');
  $('#q_discount').val(0);
  $('#qGlobalDiscToggle button').removeClass('active');
  $('#qGlobalDiscToggle button[data-disc-type="percentage"]').addClass('active');
  $('#q_payment_terms').val(qModalSettings && qModalSettings.payment_terms ? qModalSettings.payment_terms : '');

  $('#qProductsContainer').empty();
  updateModalTotals();
}

function addModalProductRow(prefill) {
  const rowId = 'qm_prod_' + (++qRowSeq);
  let opts = '<option value="">Select Product</option>';
  (qModalProducts || []).forEach(function (p) {
    opts += `<option value="${p.id}">${escHtml(p.product_name)}</option>`;
  });

  const qty = prefill && prefill.quantity !== undefined && prefill.quantity !== null ? prefill.quantity : 1;
  const unit = prefill && prefill.unit ? prefill.unit : 'Nos';
  const price = prefill && prefill.price !== undefined && prefill.price !== null ? prefill.price : 0;
  const disc = prefill && prefill.discount !== undefined && prefill.discount !== null ? prefill.discount : 0;
  const discType = prefill && prefill.discount_type ? prefill.discount_type : 'percentage';
  const remark = prefill && prefill.remark ? prefill.remark : '';

  const html = `
    <div class="q-product-card" id="${rowId}">
      <div class="row g-2 align-items-end">
        <div class="col-md-4">
          <label class="q-field-lbl">Product <span class="text-danger">*</span></label>
          <select class="form-select q-product-select">${opts}</select>
        </div>
        <div class="col-md-1 col-6">
          <label class="q-field-lbl">Qty</label>
          <input type="number" class="q-input text-center q-row-qty" step="0.01" min="0" value="${escHtml(qty)}">
        </div>
        <div class="col-md-1 col-6">
          <label class="q-field-lbl">Unit</label>
          <input type="text" class="q-input text-center q-row-unit" value="${escHtml(unit)}">
        </div>
        <div class="col-md-2 col-6">
          <label class="q-field-lbl">Price (₹) <span class="text-danger">*</span></label>
          <input type="number" class="q-input q-row-price" step="0.01" min="0" value="${escHtml(price)}">
        </div>
        <div class="col-md-2 col-6">
          <label class="q-field-lbl">Discount</label>
          <div class="q-disc-group">
            <input type="number" class="q-input q-row-disc" step="0.01" min="0" value="${escHtml(disc)}">
            <select class="q-disc-unit no-nx-select q-row-disc-type">
              <option value="percentage" ${discType === 'percentage' ? 'selected' : ''}>%</option>
              <option value="fixed" ${discType === 'fixed' ? 'selected' : ''}>₹</option>
            </select>
          </div>
        </div>
        <div class="col-md-2">
          <label class="q-field-lbl">Amount</label>
          <div class="d-flex align-items-center gap-2">
            <input type="text" class="q-input q-amount-input q-row-amount" value="0.00" readonly>
            <button type="button" class="btn-q-del-row flex-shrink-0" onclick="removeModalProductRow('${rowId}')" title="Remove item">
              <i class="bi bi-trash"></i>
            </button>
          </div>
        </div>
        <div class="col-12 mt-2">
          <input type="text" class="q-input q-row-remark" value="${escHtml(remark)}" placeholder="Detailed remark or product description (optional)...">
        </div>
      </div>
    </div>
  `;

  $('#qProductsContainer').append(html);
  const $row = $('#' + rowId);
  if (prefill && prefill.product_id) {
    $row.find('.q-product-select').val(String(prefill.product_id));
  }
  if (window.NexoraSelect) {
    window.NexoraSelect.enhanceAll($row[0]);
    window.NexoraSelect.sync($row.find('.q-product-select')[0]);
  }
  updateModalTotals();
}

function removeModalProductRow(rowId) {
  $('#' + rowId).remove();
  if ($('#qProductsContainer .q-product-card').length === 0) {
    addModalProductRow();
  }
  updateModalTotals();
}

function setGlobalDiscType(type, btn) {
  qGlobalDiscType = type === 'fixed' ? 'fixed' : 'percentage';
  $('#qGlobalDiscToggle button').removeClass('active');
  if (btn) $(btn).addClass('active');
  updateModalTotals();
}

function computeModalTotals() {
  const products = [];
  let subtotal = 0;

  $('#qProductsContainer .q-product-card').each(function () {
    const $row = $(this);
    const productId = $row.find('.q-product-select').val();
    const price = parseFloat($row.find('.q-row-price').val() || 0) || 0;
    const quantity = parseFloat($row.find('.q-row-qty').val() || 0) || 0;
    const unit = ($row.find('.q-row-unit').val() || 'Nos').trim();
    const discount = parseFloat($row.find('.q-row-disc').val() || 0) || 0;
    const discountType = $row.find('.q-row-disc-type').val() || 'percentage';
    const remark = $row.find('.q-row-remark').val() || '';

    const rowBase = qRound2(price * quantity);
    const rowFinal = Math.max(0, qRound2(discountType === 'percentage' ? rowBase - (rowBase * (discount / 100)) : rowBase - discount));

    if (productId) {
      $row.find('.q-row-amount').val(rowFinal.toFixed(2));
      subtotal = qRound2(subtotal + rowFinal);
      products.push({
        product_id: productId,
        price: price,
        quantity: quantity,
        unit: unit || 'Nos',
        remark: remark,
        discount: discount,
        discount_type: discountType
      });
    } else {
      $row.find('.q-row-amount').val(rowFinal.toFixed(2));
    }
  });

  const globalDiscInput = parseFloat($('#q_discount').val() || 0) || 0;
  const discountAmount = qGlobalDiscType === 'percentage'
    ? qRound2(subtotal * (globalDiscInput / 100))
    : qRound2(globalDiscInput);
  const taxable = Math.max(0, qRound2(subtotal - discountAmount));
  const gst = qRound2(taxable * 0.18);
  const total = qRound2(taxable + gst);

  return { products, subtotal, discountAmount, taxable, gst, total, globalDiscInput };
}

function updateModalTotals() {
  const t = computeModalTotals();
  $('#q-preview-subtotal').text('₹ ' + t.subtotal.toFixed(2));
  $('#q-preview-discount').text('₹ ' + t.discountAmount.toFixed(2));
  $('#q-preview-taxable').text('₹ ' + t.taxable.toFixed(2));
  $('#q-preview-gst').text('₹ ' + t.gst.toFixed(2));
  $('#q-preview-total').text('₹ ' + t.total.toFixed(2));
}

function openCreateQuotationModal() {
  ensureModalResources().always(function () {
    resetQuotationModalForm();
    addModalProductRow();
    bootstrap.Modal.getOrCreateInstance(document.getElementById('quotationModal')).show();
  });
}

function openReviseQuotationModal(quoteNo) {
  ensureModalResources().always(function () {
    resetQuotationModalForm();
    qActiveRevisionNo = quoteNo;
    $('#quotationModalTitle').text('Revise Quotation');
    $('#quotationRevBadge').text('Revision • ' + quoteNo).show();
    $('#qSaveBtn').html('<i class="bi bi-check2-circle"></i> Save Revision');

    bootstrap.Modal.getOrCreateInstance(document.getElementById('quotationModal')).show();

    $.get(`{{ url('/quotation/show') }}/${encodeURIComponent(quoteNo)}`)
      .done(function (resp) {
        if (!resp || !resp.quotation) {
          addModalProductRow();
          return;
        }
        const q = resp.quotation;
        const cType = q.customer_type || '';
        const targetId = cType === 'prospect' ? (q.prospect_id || q.customer_id) : q.customer_id;

        $('#q_customer_type').val(cType);
        if (window.NexoraSelect) window.NexoraSelect.sync(document.getElementById('q_customer_type'));
        loadModalEntities(cType, targetId);

        if (q.data && q.data.subject) $('#q_subject').val(q.data.subject);

        const prods = (q.data && Array.isArray(q.data.products)) ? q.data.products : [];
        $('#qProductsContainer').empty();
        if (prods.length) {
          prods.forEach(function (p) { addModalProductRow(p); });
        } else {
          addModalProductRow();
        }

        const disc = (q.data && q.data.discount) ? q.data.discount : 0;
        const discType = (q.data && q.data.global_discount_type) ? q.data.global_discount_type : (disc > 100 ? 'fixed' : 'percentage');
        $('#q_discount').val(disc || 0);
        setGlobalDiscType(discType, $('#qGlobalDiscToggle button[data-disc-type="' + discType + '"]')[0]);

        if (q.data && q.data.payment_terms) {
          $('#q_payment_terms').val(q.data.payment_terms);
        }
        updateModalTotals();
      })
      .fail(function () {
        showQModalAlert('Failed to load quotation details for revision.');
        addModalProductRow();
      });
  });
}

function submitQuotationPayload(payload) {
  const $btn = $('#qSaveBtn');
  $.ajax({
    url: "{{ route('quotation.store') }}",
    type: 'POST',
    data: JSON.stringify(payload),
    contentType: 'application/json',
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    success: function (r) {
      const modalEl = document.getElementById('quotationModal');
      const inst = bootstrap.Modal.getInstance(modalEl);
      if (inst) inst.hide();

      showQToast('success', qActiveRevisionNo ? 'Quotation revised successfully!' : 'Quotation created successfully!');
      if (r && r.data && r.data.file_url) {
        window.open(r.data.file_url, '_blank');
      }
      loadQuotations(1);
    },
    error: function (xhr) {
      console.error('Save quotation failed:', xhr.responseText);
      const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to save quotation. Please try again.';
      showQModalAlert(msg);
      $btn.prop('disabled', false).html('<i class="bi bi-check2-circle"></i> ' + (qActiveRevisionNo ? 'Save Revision' : 'Save Quotation'));
    }
  });
}

function saveModalQuotation() {
  showQModalAlert('');
  const customerType = $('#q_customer_type').val();
  const customerId = $('#q_customer_id').val();
  const totals = computeModalTotals();

  if (!customerType || !customerId) {
    showQModalAlert('Please select Customer Type and Customer / Prospect.');
    return;
  }

  if (!totals.products.length) {
    showQModalAlert('Please select at least one product.');
    return;
  }

  const $btn = $('#qSaveBtn');
  $btn.prop('disabled', true).html('<i class="bi bi-arrow-repeat q-spin"></i> Saving...');

  const buildAndSend = function (quoteNo) {
    const payload = {
      quotation_number: quoteNo,
      customer_type: customerType,
      customer_id: customerId,
      subject: $('#q_subject').val(),
      products: totals.products,
      discount: totals.globalDiscInput,
      global_discount_type: qGlobalDiscType,
      total_amount: totals.total,
      payment_terms: $('#q_payment_terms').val(),
      show_payment_terms: true,
      status: 'Draft'
    };
    submitQuotationPayload(payload);
  };

  if (qActiveRevisionNo) {
    buildAndSend(qActiveRevisionNo);
    return;
  }

  $.get("{{ route('quotation.generate-number') }}", {
    customer_type: customerType,
    customer_id: customerId
  })
    .done(function (resp) {
      const qno = resp && resp.quotation_number ? resp.quotation_number : null;
      if (!qno) {
        showQModalAlert('Failed to generate quotation number.');
        $btn.prop('disabled', false).html('<i class="bi bi-check2-circle"></i> Save Quotation');
        return;
      }
      buildAndSend(qno);
    })
    .fail(function () {
      showQModalAlert('Failed to generate quotation number.');
      $btn.prop('disabled', false).html('<i class="bi bi-check2-circle"></i> Save Quotation');
    });
}

$(document).on('change', '#q_customer_type', function () {
  loadModalEntities($(this).val());
});

$(document).on('input change', '#qProductsContainer .q-product-select, #qProductsContainer .q-row-qty, #qProductsContainer .q-row-price, #qProductsContainer .q-row-disc, #qProductsContainer .q-row-disc-type', function () {
  updateModalTotals();
});

function openRevisionHistory(id, no) {
  $('#revQuoteNo').text(no);
  $('#revBody').html('<tr><td colspan="4" class="text-center py-4 text-muted">Loading revisions...</td></tr>');

  $.get(`{{ url('/quotation') }}/${id}/revisions`)
    .done(function (resp) {
      const rows = resp.data || [];
      if (!rows.length) {
        $('#revBody').html('<tr><td colspan="4" class="text-center text-muted py-4">No revisions found.</td></tr>');
        return;
      }
      let html = '';
      rows.forEach(function (r, i) {
        const date = r.created_at ? new Date(r.created_at).toLocaleString('en-GB') : '-';
        const link = r.file_url
          ? `<a href="${escHtml(r.file_url)}" target="_blank" class="btn-q-outline"><i class="bi bi-file-earmark-pdf"></i> View PDF</a>`
          : '-';
        html += `
          <tr>
            <td>${i + 1}</td>
            <td><span class="version-pill">Version ${escHtml(r.version)}</span></td>
            <td>${escHtml(date)}</td>
            <td class="text-end">${link}</td>
          </tr>
        `;
      });
      $('#revBody').html(html);
    });

  bootstrap.Modal.getOrCreateInstance(document.getElementById('revisionModal')).show();
}

function openHistoryById(id) {
  openRevisionHistory(id, id);
}
</script>
@endpush
