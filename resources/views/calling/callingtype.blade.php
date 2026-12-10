@extends('layouts.app')

@section('title', 'Calling Types Management')
@section('page_title', 'Calling Types Management')

@push('styles')
<style>
  .btn-action {
    border: none !important;
    padding: 0.3rem 0.55rem;
    border-radius: 8px;
    transition: all 0.15s ease;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
  .btn-action-edit {
    color: #1D74F9 !important;
    background: #EEF4FF !important;
  }
  .btn-action-edit:hover {
    background: #DBEAFE !important;
  }
  .btn-action-delete {
    color: #DC2626 !important;
    background: #FEF2F2 !important;
  }
  .btn-action-delete:hover {
    background: #FEE2E2 !important;
  }
  .btn-modern {
    padding: 0.55rem 1.25rem;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.2s ease;
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 13.5px;
  }
  .btn-modern-primary {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    color: #fff;
  }
  .btn-modern-primary:hover {
    opacity: 0.94;
    color: #fff;
  }
  .btn-modern-danger {
    background: #DC2626;
    color: #fff;
  }
  .btn-modern-danger:hover {
    background: #B91C1C;
    color: #fff;
  }
  .loading-state, .empty-state {
    text-align: center;
    padding: 1.5rem;
    color: #6B7280;
    font-size: 13px;
  }
</style>
@endpush

@section('content')
<div class="container-fluid px-2">
  <div class="lms-toolbar-row">
    <span class="fw-bold" style="font-size: 13px; color: #1D1E20; white-space: nowrap;">Calling Types</span>
    <div class="table-search-field" style="flex: 1; min-width: 220px;">
      <i class="bi bi-search"></i>
      <input type="text" id="search" placeholder="Search calling type..." />
    </div>
    <div class="lms-toolbar-actions">
      <button class="table-search-btn" data-bs-toggle="modal" data-bs-target="#callingTypeModal">
        <i class="bi bi-plus-lg me-1"></i> Add Calling Type
      </button>
    </div>
  </div>

  <div class="modern-card data-table-card">
    <div class="modern-card-body">
      <div class="table-responsive">
        <table class="table custom-table" id="callingTypeTable">
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Created At</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td colspan="4" class="loading-state">
                <i class="bi bi-arrow-repeat spin"></i>
                <p class="mt-2 mb-0">Loading calling types...</p>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="lms-table-foot">
    <div class="table-range-meta" id="callingTypeRangeInfo">
      Showing 0-0 from 0 data
    </div>
    <ul class="pagination mb-0" id="paginationLinks"></ul>
  </div>
</div>

<!-- Calling Type Modal -->
<div class="modal fade modal-modern" id="callingTypeModal" tabindex="-1" aria-labelledby="callingTypeModalLabel" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" style="font-size: 15px; font-weight: 600;" id="callingTypeModalLabel">
          <i class="bi bi-plus-circle text-white me-1"></i>
          Add Calling Type
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="callingTypeForm">
        <div class="modal-body pt-4 pb-4">
          <input type="hidden" id="callingTypeId" name="id">
          <div class="mb-2">
            <label for="callingTypeName" class="form-label-modern">Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control form-control-modern" id="callingTypeName" name="name" required placeholder="Enter calling type name">
            <div class="invalid-feedback"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="lms-btn-outline" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn-modern btn-modern-primary justify-content-center" id="saveCallingType">
            <i class="bi bi-check-circle"></i>
            Save
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade modal-modern" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" style="font-size: 15px; font-weight: 600;" id="deleteModalLabel">
          <i class="bi bi-exclamation-triangle text-white me-1"></i>
          Confirm Delete
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pt-4 pb-4">
        <p class="mb-0 text-center" style="font-size: 14px; color: #1D1E20;">Are you sure you want to delete this calling type?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="lms-btn-outline" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn-modern btn-modern-danger" id="confirmDelete">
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
let currentPage = 1;
let deleteId = null;
let searchTimeout;

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// Format date function
function formatDateOnly(value) {
    if (!value) return 'N/A';
    const str = String(value);
    const t = str.indexOf('T');
    if (t > 0) return str.slice(0, t);
    const d = new Date(str);
    if (!isNaN(d.getTime())) {
        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        return `${yyyy}-${mm}-${dd}`;
    }
    return str.length >= 10 ? str.slice(0, 10) : str;
}

// Build compact pagination
function buildSimplePagination($container, current, last) {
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
    const $info = $('#callingTypeRangeInfo');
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

// Load calling types with pagination
function loadCallingTypes(page = 1) {
    currentPage = page;
    const search = $('#search').val();
    
    $('#callingTypeTable tbody').html(`
      <tr>
        <td colspan="4" class="loading-state">
          <i class="bi bi-arrow-repeat spin"></i>
          <p class="mt-2 mb-0">Loading calling types...</p>
        </td>
      </tr>
    `);
    
    $.ajax({
        url: '{{ route("calling-type.fetch") }}?page=' + page + '&search=' + encodeURIComponent(search),
        type: 'GET',
        success: function (data) {
            let html = '';

            if (data.data.length === 0) {
                html = `
                  <tr>
                    <td colspan="4" class="empty-state">
                      <i class="bi bi-inbox"></i>
                      <h5>No Calling Types Found</h5>
                      <p>Get started by creating your first calling type.</p>
                    </td>
                  </tr>
                `;
                $('#paginationLinks').empty();
                updateRangeInfo(0, 0, 0);
            } else {
                data.data.forEach(function (callingType, index) {
                    html += `
                        <tr style="animation-delay: ${index * 0.1}s;">
                            <td><strong>${callingType.id}</strong></td>
                            <td><strong>${callingType.name}</strong></td>
                            <td>${formatDateOnly(callingType.created_at)}</td>
                            <td>
                              <div class="d-flex gap-2 justify-content-center">
                                <button class="btn-action btn-action-edit edit-btn" data-id="${callingType.id}" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn-action btn-action-delete delete-btn" data-id="${callingType.id}" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                              </div>
                            </td>
                        </tr>
                    `;
                });
                buildSimplePagination($('#paginationLinks'), data.current_page || 1, data.last_page || 1);
                updateRangeInfo(data.from, data.to, data.total);
            }

            $('#callingTypeTable tbody').html(html);
        },
        error: function (xhr) {
            console.error("Error:", xhr.responseText);
            $('#callingTypeTable tbody').html(`
              <tr>
                <td colspan="4" class="text-danger text-center py-4">
                  <i class="bi bi-exclamation-triangle"></i>
                  Failed to load calling types. Please try again.
                </td>
              </tr>
            `);
            showAlert('error', 'Something went wrong while loading calling types.');
        }
    });
}

// Show alert function
function showAlert(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    $('body').append(alertHtml);
    setTimeout(function() {
        $('.alert').fadeOut();
    }, 3000);
}

// Pagination click handlers
$(document).on('click', '#paginationLinks .page-link', function (e) {
    e.preventDefault();
    const page = $(this).data('page');
    if (page && page !== currentPage) {
        loadCallingTypes(page);
    }
});

// Search input
$('#search').on('keyup', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(function() {
        loadCallingTypes(1);
    }, 300);
});

// Add/Edit Form Submit
$('#callingTypeForm').on('submit', function(e) {
    e.preventDefault();
    
    const formData = {
        name: $('#callingTypeName').val(),
        _token: $('meta[name="csrf-token"]').attr('content')
    };

    const id = $('#callingTypeId').val();
    const url = id ? `{{ route("calling-type.update", ":id") }}`.replace(':id', id) : '{{ route("calling-type.store") }}';
    
    // Clear previous errors
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').text('');

    const $btn = $('#saveCallingType');
    $btn.prop('disabled', true).html('<i class="bi bi-arrow-repeat spin"></i> Saving...');

    $.ajax({
        url: url,
        type: id ? 'PUT' : 'POST',
        data: formData,
        success: function(response) {
            if (response.success) {
                $('#callingTypeModal').modal('hide');
                $('#callingTypeForm')[0].reset();
                $('#callingTypeId').val('');
                
                loadCallingTypes(currentPage);
                showAlert('success', response.message);
            }
        },
        error: function(xhr) {
            if (xhr.status === 422) {
                const errors = xhr.responseJSON.errors;
                for (let field in errors) {
                    const input = $(`[name="${field}"]`);
                    input.addClass('is-invalid');
                    input.siblings('.invalid-feedback').text(errors[field][0]);
                }
            } else {
                showAlert('error', 'Something went wrong. Please try again.');
            }
        },
        always: function() {
            $btn.prop('disabled', false).html('<i class="bi bi-check-circle"></i> Save');
        }
    });
});

// Edit Button Click
$(document).on('click', '.edit-btn', function() {
    const id = $(this).data('id');
    
    $.ajax({
        url: `{{ route("calling-type.edit", ":id") }}`.replace(':id', id),
        type: 'GET',
        success: function(response) {
            $('#callingTypeId').val(response.data.id);
            $('#callingTypeName').val(response.data.name);
            $('#callingTypeModalLabel').html('<i class="bi bi-pencil-square text-white"></i> Edit Calling Type');
            $('#callingTypeModal').modal('show');
        },
        error: function() {
            showAlert('error', 'Failed to load calling type data.');
        }
    });
});

// Delete Button Click
$(document).on('click', '.delete-btn', function() {
    deleteId = $(this).data('id');
    $('#deleteModal').modal('show');
});

// Confirm Delete
$('#confirmDelete').on('click', function() {
    if (deleteId) {
        const $btn = $(this);
        $btn.prop('disabled', true).html('<i class="bi bi-arrow-repeat spin"></i> Deleting...');
        
        $.ajax({
            url: `{{ route("calling-type.destroy", ":id") }}`.replace(':id', deleteId),
            type: 'DELETE',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    $('#deleteModal').modal('hide');
                    loadCallingTypes(currentPage);
                    showAlert('success', response.message);
                }
            },
            error: function() {
                showAlert('error', 'Failed to delete calling type.');
            },
            always: function() {
                $btn.prop('disabled', false).html('<i class="bi bi-trash"></i> Delete');
            }
        });
    }
});

// Reset form when modal is hidden
$('#callingTypeModal').on('hidden.bs.modal', function() {
    $('#callingTypeForm')[0].reset();
    $('#callingTypeId').val('');
    $('#callingTypeModalLabel').html('<i class="bi bi-plus-circle text-white"></i> Add Calling Type');
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').text('');
});

// Close modals when clicking outside
$(document).on('click', function (e) {
    if ($(e.target).hasClass('modal')) {
        $('.modal').modal('hide');
    }
});

// Initialize on page load
$(document).ready(function() {
    loadCallingTypes();
});
</script>
<style>
  .spin {
    animation: spin 1s linear infinite;
  }
  @keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
  }
</style>
@endpush
