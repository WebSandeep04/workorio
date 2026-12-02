@extends('layouts.app')
@section('title', 'Subscription Status')
@section('page_title', 'Subscription Status')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}">
<style>
  .subs-scope-bar {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 6px 8px;
    margin-bottom: 20px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }
  .subs-scope-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 14px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    color: #475569;
    background: transparent;
    border: 1px solid transparent;
    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.16s ease;
  }
  .subs-scope-pill:hover {
    background: #F1F5F9;
    color: #0F172A;
  }
  .subs-scope-pill.active {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    color: #FFFFFF;
    box-shadow: 0 2px 8px rgba(29, 116, 249, 0.25);
  }
  .subs-scope-pill.active i {
    color: #FFFFFF !important;
  }
  .container-fluid {
    padding: 0.5rem;
    padding-right: 0.5rem;
    margin-right: 0;
  }
  
  /* Table Search & Buttons */
  .table-search {
    width: 100%;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }
  
  .table-search-field {
    flex: 1;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    background: #f4f5f7;
    border: 1px solid #e5e7eb;
    border-radius: 2px;
    padding: 0.35rem 0.9rem;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.6);
  }
  
  .table-search-btn {
    padding: 0.35rem 1rem;
    background: #434AFA;
    color: white;
    border: none;
    border-radius: 2px;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
    box-shadow: 0 2px 8px rgba(67, 74, 250, 0.3);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
  }
  
  .table-search-btn:hover {
    background: #3538d4;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(67, 74, 250, 0.4);
    color: white;
    text-decoration: none;
  }
  
  .table-search-field i {
    color: #9ca3af;
    font-size: 0.85rem;
  }
  
  .table-search-field input {
    border: none;
    background: transparent;
    font-size: 0.85rem;
    width: 100%;
    outline: none;
    color: #111827;
  }
  
  /* Modern Card & Table */
  .modern-card {
    padding: 0;
    margin-bottom: 0.5rem;
  }
  
  .modern-card-body {
    padding: 0.5rem;
  }
  
  .data-table-card {
    border-radius: 5px;
    border: 1px solid #f2f4f7;
    background: #fff;
    box-shadow: 0px 30px 60px rgba(15, 23, 42, 0.08);
    overflow: hidden;
  }
  
  .data-table-card .modern-card-body {
    padding: 0;
  }
  
  .data-table-card .table-responsive {
    border-radius: 5px;
    border: none;
    box-shadow: none;
    padding: 0.5rem 0.75rem 1rem;
    overflow-x: auto;
    background: transparent;
  }
  
  .data-table-card .table-responsive::-webkit-scrollbar {
    height: 8px;
  }
  
  .data-table-card .table-responsive::-webkit-scrollbar-track {
    background: #e4e7ec;
    border-radius: 999px;
  }
  
  .data-table-card .table-responsive::-webkit-scrollbar-thumb {
    background: #434AFA;
    border-radius: 999px;
  }
  
  .data-table-card .table-responsive {
    scrollbar-color: #434AFA #e4e7ec;
  }
  
  .data-table-card .custom-table {
    border-collapse: separate;
    border-spacing: 0;
    width: 100%;
    font-size: 0.85rem;
    background: transparent;
    table-layout: auto;
    min-width: 100%;
  }
  
  .data-table-card .custom-table thead th {
    background: #fff;
    color: #000;
    font-size: 0.65rem;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    font-weight: 700;
    padding: 0.6rem 0.75rem;
    text-align: left;
    border-bottom: 1px solid #f1f3f5;
    position: sticky;
    top: 0;
    z-index: 5;
    white-space: nowrap;
    font-family: Montserrat;
  }
  
  .data-table-card .custom-table tbody td {
    font-size: 0.85rem;
    padding: 0.65rem 0.75rem;
    color: #000;
    border-bottom: 1px solid #f4f4f6;
    text-align: left;
    background: transparent;
    white-space: nowrap;
    font-family: Montserrat;
  }
  
  .data-table-card .custom-table tbody tr {
    transition: background 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
  }
  
  .data-table-card .custom-table tbody tr:hover {
    background: #f8f9ff;
    box-shadow: 0px 8px 18px rgba(124, 58, 237, 0.08);
    transform: translateY(-1px);
  }
  
  .data-table-card .custom-table tbody tr:last-child td {
    border-bottom: none;
  }
  
  /* Range Info */
  .table-range-meta {
    font-size: 0.75rem;
    color: #6b7280;
    margin: 0.35rem 0 0.75rem;
  }
  
  /* Buttons in Table */
  .btn-action {
    background: transparent !important;
    border: none !important;
    padding: 0.25rem 0.5rem;
    color: #6c757d;
    transition: all 0.2s ease;
    cursor: pointer;
  }
  
  .btn-action-edit {
    color: white;
    background: #343AFA !important;
    border-radius: 4px;
  }
  
  .btn-action-delete {
    color: white;
    background: #343AFA !important;
    border-radius: 4px;
  }
  
  .btn-action i {
    font-size: 0.8rem;
  }
  
  /* Pagination */
  .pagination .page-link {
    color: #434afa;
    border: 2px solid #e0e0e0;
    border-radius: 6px;
    padding: 0.25rem 0.5rem;
    margin: 0 2px;
    font-size: 10px;
    transition: all 0.3s ease;
    font-weight: 500;
  }
  
  .pagination .page-item.active .page-link {
    background: #434afa;
    border-color: #434afa;
    color: white;
    box-shadow: 0 2px 8px rgba(67, 74, 250, 0.3);
  }
  
  .pagination .page-link:hover {
    background: rgba(67, 74, 250, 0.15);
    border-color: #434afa;
    transform: translateY(-1px);
  }

  .loading-state, .empty-state {
    text-align: center;
    padding: 1rem;
    color: #667eea;
    font-size: 10px;
  }
  
  .empty-state {
    color: #6c757d;
  }
  
  .loading-state i, .empty-state i {
      font-size: 1.5rem;
      margin-bottom: 0.5rem;
  }

  @media (max-width: 767px){
    .container-fluid{
      padding-left: 0.5rem;
      padding-right: 0.5rem;
      margin-right: 0;
    }
  
    .table-search {
      flex-direction: row;
      gap: 0.5rem;
    }
    
    .table-search-btn {
      width: auto;
      padding: 0.35rem 0.75rem;
    }
  
    .table-search-field {
        width: 100%;
    }
  }

  /* Modal Styles */
  .modal-content {
      border-radius: 16px !important;
      border: 1px solid #E2E8F0 !important;
      box-shadow: 0 20px 40px rgba(15, 23, 42, 0.15);
      overflow: hidden;
  }
  
  .modal-header {
      border-radius: 16px 16px 0 0 !important;
      background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important;
      color: white;
      border-bottom: none;
      padding: 14px 20px;
  }
  
  .modal-title {
      font-size: 16px;
      font-weight: 700;
      color: white;
  }
  
  .modal-footer {
      border-top: 1px solid #F1F5F9;
      padding: 14px 20px;
      background: #fff;
  }

  .form-label-modern {
    color: #475569;
    font-weight: 600;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.25rem;
    font-size: 0.9rem;
  }
  
  .form-control-modern, .form-select-modern {
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    padding: 0.65rem 0.9rem;
    transition: all 0.2s ease;
    font-size: 0.95rem;
  }
  
  .form-control-modern:focus, .form-select-modern:focus {
    border-color: #1D74F9;
    box-shadow: 0 0 0 4px rgba(29, 116, 249, 0.12);
    outline: none;
  }
  
  .btn-modern {
    padding: 0.6rem 1.5rem;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.2s ease;
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9rem;
  }
  
  .btn-modern-danger {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    color: white;
  }
  
  .btn-modern-danger:hover {
    background: linear-gradient(135deg, #1562D6 0%, #900ED6 100%);
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(29, 116, 249, 0.25);
  }

  .spin {
    animation: spin 1s linear infinite;
  }
  @keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
  }
</style>
@endpush

@section('content')
<div class="container-fluid px-3 pt-2 pb-4">
  <!-- Top Breadcrumb / Workspace Header -->
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: #EFF6FF; color: #1D4ED8; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px;">
          <i class="bi bi-gear me-1"></i> Setup & Configuration
        </span>
      </div>
      <h4 class="fw-bold mb-1" style="color: #0F172A; font-size: 22px; letter-spacing: -0.02em;">
        Subscription <span style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Status Settings</span>
      </h4>
      <p class="text-muted small mb-0" style="font-size: 13px;">Manage and customize lifecycle status flags for your customer subscriptions.</p>
    </div>
  </div>

  <!-- Unified Navigation & Scope Bar -->
  <div class="subs-scope-bar">
    <a href="{{ route('subscriptions.index') }}" class="subs-scope-pill">
      <i class="bi bi-grid-3x3-gap text-muted"></i> All Subscriptions
    </a>
    <a href="{{ route('subscriptions.index') }}" class="subs-scope-pill">
      <i class="bi bi-people text-muted"></i> Customer Accounts
    </a>
    <a href="{{ route('subscriptions.index') }}" class="subs-scope-pill">
      <i class="bi bi-envelope-exclamation text-muted"></i> Renewal & Overdue Queue
    </a>
    <a href="{{ route('subscription-status.index') }}" class="subs-scope-pill active ms-auto">
      <i class="bi bi-tag text-white"></i> Status Setup
    </a>
  </div>

  <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
    <div class="table-search-field" style="max-width: 450px; background: #fff; border: 1px solid #E2E8F0; border-radius: 9px; height: 38px;">
      <i class="bi bi-search text-muted"></i>
      <input type="text" id="search" placeholder="Search subscription statuses..." style="border: none; outline: none; background: transparent; font-size: 13px; width: 100%;" />
    </div>
    <button class="btn btn-sm text-white fw-bold shadow-sm" style="height: 38px; border-radius: 9px; padding: 0 16px; font-size: 13px; background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; display: inline-flex; align-items: center; gap: 6px;" data-bs-toggle="modal" data-bs-target="#createSubscriptionStatusModal">
      <i class="bi bi-plus-lg"></i> Create Status
    </button>
  </div>

  <div class="lms-table-wrap">
    <div class="table-responsive" style="margin: 0; padding: 0; overflow-x: auto; -webkit-overflow-scrolling: touch;">
      <table class="table lms-table align-middle m-0" id="subscriptionStatusTable">
        <thead>
          <tr>
            <th style="padding: 12px 16px; background: #F8FAFD; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #E2E8F0; white-space: nowrap;">Status Name</th>
            <th style="padding: 12px 16px; background: #F8FAFD; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #E2E8F0; white-space: nowrap; width: 120px; text-align: right;">Actions</th>
          </tr>
        </thead>
        <tbody id="subscriptionStatusTableBody">
          <tr>
            <td colspan="2" class="loading-state py-5 text-center text-muted">
              <i class="bi bi-arrow-repeat spin fs-3 text-primary d-block mb-2"></i>
              Loading statuses...
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
  
  <div class="d-flex align-items-center justify-content-between mt-3 px-1">
    <div class="text-muted small" id="statusRangeInfo" style="font-size: 12px; font-weight: 500;">
      Showing 0-0 from 0 data
    </div>
    <ul class="pagination pagination-sm mb-0" id="paginationLinks" style="gap: 4px;"></ul>
  </div>
</div>

<!-- Create Task Status Modal -->
<div class="modal fade modal-modern" id="createSubscriptionStatusModal" tabindex="-1" aria-labelledby="createSubscriptionStatusModalLabel" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="createSubscriptionStatusModalLabel">
          <i class="bi bi-plus-circle text-white"></i>
          Create Subscription Status
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="createSubscriptionStatusForm">
        <div class="modal-body pt-4 pb-4">
          @csrf
          <div class="mb-3">
            <label for="subscription_status_name" class="form-label-modern">Status Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control form-control-modern" id="subscription_status_name" name="status_name" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn-modern btn-modern-danger w-100 justify-content-center" id="createSubmitBtn">
            <i class="bi bi-check-circle"></i>
            Submit
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Task Status Modal -->
<div class="modal fade modal-modern" id="editSubscriptionStatusModal" tabindex="-1" aria-labelledby="editSubscriptionStatusModalLabel" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editSubscriptionStatusModalLabel">
          <i class="bi bi-pencil-square text-white"></i>
          Edit Subscription Status
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editSubscriptionStatusForm">
        <div class="modal-body pt-4 pb-4">
          @csrf
          <input type="hidden" id="edit_subscription_status_id">
          <div class="mb-3">
            <label for="edit_subscription_status_name" class="form-label-modern">Status Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control form-control-modern" id="edit_subscription_status_name" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn-modern btn-modern-danger w-100 justify-content-center" id="editSubmitBtn">
            <i class="bi bi-check-circle"></i>
            Update
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade modal-modern" id="deleteStatusModal" tabindex="-1" aria-labelledby="deleteStatusModalLabel" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteStatusModalLabel">
          <i class="bi bi-exclamation-triangle text-white"></i>
          Confirm Delete
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pt-4 pb-4">
        <p class="mb-0 text-center fs-6">Are you sure you want to delete this subscription status?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn-modern btn-modern-danger" id="confirmDeleteBtn" style="background: #dc3545; color: white;">
          <i class="bi bi-trash"></i>
          Delete
        </button>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
function showAlert(type, message) {
  const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
  const alertHtml = `
    <div class="alert ${alertClass} alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
      ${message}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  `;
  $('body').append(alertHtml);
  setTimeout(() => $('.alert').fadeOut(), 3000);
}

// Build compact pagination
function buildSimplePagination($container, current, last) {
    console.log('Building pagination:', current, last);
    $container.empty();
    // Prev
    $container.append(`
        <li class="page-item ${current === 1 ? 'disabled' : ''}">
            <a class="page-link" href="#" data-page="${Math.max(1, current - 1)}">
              <i class="bi bi-chevron-left"></i> Previous
            </a>
        </li>
    `);
    // Current
    $container.append(`
        <li class="page-item active">
            <span class="page-link">${current} / ${last}</span>
        </li>
    `);
    // Next
    $container.append(`
        <li class="page-item ${current === last ? 'disabled' : ''}">
            <a class="page-link" href="#" data-page="${Math.min(last, current + 1)}">
              Next <i class="bi bi-chevron-right"></i>
            </a>
        </li>
    `);
}

function updateRangeInfo(from, to, total) {
    const $info = $('#statusRangeInfo');
    if (!$info.length) return;

    const totalValue = Number(total);
    const safeTotal = Number.isFinite(totalValue) && totalValue >= 0 ? totalValue : 0;

    const startValue = Number(from);
    const safeStart = safeTotal === 0 ? 0 : (Number.isFinite(startValue) && startValue > 0 ? startValue : 1);

    const endValue = Number(to);
    const safeEnd = safeTotal === 0 ? 0 : (Number.isFinite(endValue) && endValue >= safeStart ? endValue : safeStart);

    const formattedStart = safeStart.toLocaleString('en-IN');
    const formattedEnd = safeEnd.toLocaleString('en-IN');
    const formattedTotal = safeTotal.toLocaleString('en-IN');

    $info.text(`Showing ${formattedStart}-${formattedEnd} from ${formattedTotal} data`);
}

$(function () {
  let searchTimeout;
  loadSubscriptionStatuses();

  function loadSubscriptionStatuses(page = 1) {
    let search = $('#search').val();

    $('#subscriptionStatusTableBody').html(`
      <tr>
        <td colspan="2" class="loading-state">
          <i class="bi bi-arrow-repeat spin"></i>
          <p class="mt-2 mb-0">Loading statuses...</p>
        </td>
      </tr>
    `);
    
    $.get(`{{ route('subscription-status.fetch') }}?page=${page}&search=${search}`)
      .done(function (data) {
        if (!data.data || data.data.length === 0) {
          $('#subscriptionStatusTableBody').html(`
            <tr>
              <td colspan="2" class="empty-state">
                <i class="bi bi-inbox"></i>
                <h5>No Statuses Found</h5>
                <p>Create your first subscription status to get started.</p>
              </td>
            </tr>
          `);
          $('#paginationLinks').empty();
          updateRangeInfo(0, 0, 0);
          return;
        }

        const rows = data.data.map((status, index) => {
          return `
            <tr>
              <td><span class="badge" style="background: #EFF6FF; color: #1D4ED8; border: 1px solid #DBEAFE; font-weight: 600; font-size: 12px; padding: 5px 10px; border-radius: 6px;"><i class="bi bi-tag me-1 text-primary"></i>${escapeHtml(status.status_name)}</span></td>
              <td class="text-end">
                <div class="d-flex gap-1 justify-content-end">
                  <button 
                    class="btn btn-sm btn-light border text-secondary editBtn"
                    data-id="${status.id}"
                    data-name="${escapeHtml(status.status_name)}"
                    title="Edit"
                    style="width: 30px; height: 30px; border-radius: 7px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                  >
                    <i class="bi bi-pencil"></i>
                  </button>
                  <button class="btn btn-sm btn-light border text-danger deleteBtn" data-id="${status.id}" title="Delete" style="width: 30px; height: 30px; border-radius: 7px; padding: 0; display: inline-flex; align-items: center; justify-content: center;">
                    <i class="bi bi-trash3"></i>
                  </button>
                </div>
              </td>
            </tr>
          `;
        }).join('');

        $('#subscriptionStatusTableBody').html(rows);
        
        buildSimplePagination($('#paginationLinks'), data.current_page || 1, data.last_page || 1);
        updateRangeInfo(data.from, data.to, data.total);
      })
      .fail(function () {
        $('#subscriptionStatusTableBody').html(`
          <tr>
            <td colspan="2" class="text-danger text-center py-4">
              <i class="bi bi-exclamation-triangle"></i>
              Failed to load statuses. Please try again.
            </td>
          </tr>
        `);
      });
  }

  // Search input
  $('#search').on('keyup', function() {
      clearTimeout(searchTimeout);
      searchTimeout = setTimeout(function() {
          loadSubscriptionStatuses(1);
      }, 300);
  });

  // Pagination click
  $(document).on('click', '#paginationLinks .page-link', function (e) {
    e.preventDefault();
    const page = $(this).data('page');
    if (page) {
      loadSubscriptionStatuses(page);
    }
  });

  $('#createSubscriptionStatusForm').submit(function (e) {
    e.preventDefault();
    const $btn = $('#createSubmitBtn');
    $btn.prop('disabled', true).html('<i class="bi bi-arrow-repeat spin"></i> Saving...');

    $.post("{{ route('subscription-status.store') }}", {
      status_name: $('#subscription_status_name').val(),
      _token: '{{ csrf_token() }}'
    })
      .done(function () {
        $('#createSubscriptionStatusModal').modal('hide');
        $('#createSubscriptionStatusForm')[0].reset();
        loadSubscriptionStatuses();
        showAlert('success', 'Subscription status created successfully.');
      })
      .fail(function (xhr) {
        const errors = xhr.responseJSON?.errors;
        const message = errors ? Object.values(errors).flat().join(', ') : 'Failed to create status.';
        showAlert('error', message);
      })
      .always(function () {
        $btn.prop('disabled', false).html('<i class="bi bi-check-circle"></i> Submit');
      });
  });

  $(document).on('click', '.editBtn', function () {
    $('#edit_subscription_status_id').val($(this).data('id'));
    $('#edit_subscription_status_name').val($(this).data('name'));
    $('#editSubscriptionStatusModal').modal('show');
  });

  $('#editSubscriptionStatusForm').submit(function (e) {
    e.preventDefault();
    const $btn = $('#editSubmitBtn');
    $btn.prop('disabled', true).html('<i class="bi bi-arrow-repeat spin"></i> Updating...');

    const id = $('#edit_subscription_status_id').val();
    $.ajax({
      url: `/subscription-status/${id}`,
      type: 'PUT',
      data: {
        status_name: $('#edit_subscription_status_name').val(),
        _token: '{{ csrf_token() }}'
      }
    })
      .done(function () {
        $('#editSubscriptionStatusModal').modal('hide');
        loadSubscriptionStatuses();
        showAlert('success', 'Subscription status updated successfully.');
      })
      .fail(function (xhr) {
         const errors = xhr.responseJSON?.errors;
         const message = errors ? Object.values(errors).flat().join(', ') : 'Failed to update status.';
         showAlert('error', message);
      })
      .always(function () {
        $btn.prop('disabled', false).html('<i class="bi bi-check-circle"></i> Update');
      });
  });

  $(document).on('click', '.deleteBtn', function () {
    $('#confirmDeleteBtn').data('id', $(this).data('id'));
    $('#deleteStatusModal').modal('show');
  });

  $('#confirmDeleteBtn').click(function() {
      const id = $(this).data('id');
      const $btn = $(this);
      $btn.prop('disabled', true).html('<i class="bi bi-arrow-repeat spin"></i> Deleting...');

      $.ajax({
        url: `/subscription-status/${id}`,
        type: 'DELETE',
        data: { _token: '{{ csrf_token() }}' }
      })
        .done(function () {
          $('#deleteStatusModal').modal('hide');
          loadSubscriptionStatuses();
          showAlert('success', 'Subscription status deleted successfully.');
        })
        .fail(function () {
          showAlert('error', 'Failed to delete subscription status.');
        })
        .always(function() {
            $btn.prop('disabled', false).html('<i class="bi bi-trash"></i> Delete');
        });
  });
});

function escapeHtml(text = '') {
  return text
    .toString()
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}
</script>
@endpush
