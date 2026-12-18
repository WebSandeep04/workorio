@extends('layouts.app')

@section('title', 'Late Reasons')
@section('page_title', 'Late Reasons')

@push('styles')
<style>
  .badge-soft-active {
    background: #ecfdf5;
    color: #059669;
    border: 1px solid #a7f3d0;
    border-radius: 999px;
    padding: 4px 10px;
    font-size: 11.5px;
    font-weight: 600;
    display: inline-block;
  }
  .badge-soft-inactive {
    background: #f1f5f9;
    color: #64748b;
    border: 1px solid #e2e8f0;
    border-radius: 999px;
    padding: 4px 10px;
    font-size: 11.5px;
    font-weight: 600;
    display: inline-block;
  }
</style>
@endpush

@section('content')
<div class="container-fluid px-2">
  <div class="table-search mb-3">
    <div class="table-search-field">
      <i class="bi bi-search"></i>
      <input type="text" id="lateReasonSearch" placeholder="Search late reasons..." autocomplete="off">
    </div>
    <button type="button" class="table-search-btn" id="openLateReasonModal">
      <i class="bi bi-plus-lg me-1"></i> Add Late Reason
    </button>
  </div>

  <div class="modern-card data-table-card">
    <div class="modern-card-body">
      <div class="table-responsive">
        <table class="table custom-table align-middle mb-0">
          <thead>
            <tr>
              <th>Reason</th>
              <th class="text-center" style="width: 130px;">Status</th>
              <th style="width: 190px;">Created At</th>
              <th class="text-end" style="width: 120px;">Actions</th>
            </tr>
          </thead>
          <tbody id="lateReasonTableBody">
            <tr>
              <td colspan="4" class="loading-state">
                <i class="bi bi-arrow-repeat"></i>
                <p class="mt-2 mb-0">Loading late reasons...</p>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="table-range-meta mt-2" id="lateReasonRangeInfo"></div>
</div>

<div class="modal fade modal-modern" id="lateReasonModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="lateReasonModalLabel">
          <i class="bi bi-plus-circle"></i>
          Add Late Reason
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="lateReasonForm">
          <input type="hidden" id="late_reason_id">
          <div class="mb-3">
            <label class="form-label-modern">Reason <span class="text-danger">*</span></label>
            <input type="text" id="late_reason_text" class="form-control form-control-modern" required>
          </div>
          <div class="mb-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="late_reason_active" checked>
              <label class="form-check-label" for="late_reason_active">
                Active
              </label>
            </div>
          </div>
        </form>
        <div class="alert alert-danger d-none" id="lateReasonError"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn-modern btn-modern-primary" id="saveLateReason">
          <i class="bi bi-check-circle"></i>
          Save
        </button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
  const csrf = $('meta[name="csrf-token"]').attr('content');
  const listUrl = "{{ route('late-reasons.list') }}";
  const storeUrl = "{{ route('late-reasons.store') }}";

  function escapeHtml(text = '') {
    return (text || '').toString()
      .replace(/&/g,'&amp;')
      .replace(/</g,'&lt;')
      .replace(/>/g,'&gt;')
      .replace(/"/g,'&quot;')
      .replace(/'/g,'&#039;');
  }

  let allRowsCache = [];

  function formatDateDisplay(val) {
    if (!val) return '-';
    const d = new Date(val);
    if (isNaN(d.getTime())) return escapeHtml(val);
    return d.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
  }

  function renderLateReasons(rows) {
    const q = ($('#lateReasonSearch').val() || '').trim().toLowerCase();
    const filtered = q
      ? rows.filter(r => (r.reason || '').toLowerCase().includes(q))
      : rows;

    if (!filtered || filtered.length === 0) {
      $('#lateReasonTableBody').html(`
        <tr>
          <td colspan="4" class="empty-state">
            <i class="bi bi-inbox"></i>
            <h5>No Late Reasons Found</h5>
            <p>${q ? 'No late reasons match your search.' : 'Get started by creating your first late reason.'}</p>
          </td>
        </tr>
      `);
      $('#lateReasonRangeInfo').text('Showing 0 from 0 data');
      return;
    }

    let html = '';
    filtered.forEach(function(row){
      const activeBadge = row.active
        ? '<span class="badge-soft-active">Active</span>'
        : '<span class="badge-soft-inactive">Inactive</span>';

      html += `
        <tr>
          <td class="fw-semibold">${escapeHtml(row.reason)}</td>
          <td class="text-center">${activeBadge}</td>
          <td class="text-muted">${formatDateDisplay(row.created_at)}</td>
          <td class="text-end">
            <div class="d-inline-flex gap-2 justify-content-end">
              <button type="button" class="btn-action btn-action-edit edit-late-reason" data-reason='${JSON.stringify(row).replace(/'/g, "&#39;")}' title="Edit">
                <i class="bi bi-pencil"></i>
              </button>
              <button type="button" class="btn-action btn-action-delete delete-late-reason" data-id="${row.id}" title="Delete">
                <i class="bi bi-trash"></i>
              </button>
            </div>
          </td>
        </tr>
      `;
    });
    $('#lateReasonTableBody').html(html);
    $('#lateReasonRangeInfo').text(`Showing 1-${filtered.length} from ${filtered.length} data`);
  }

  function loadLateReasons() {
    $('#lateReasonTableBody').html(`
      <tr>
        <td colspan="4" class="loading-state">
          <i class="bi bi-arrow-repeat"></i>
          <p class="mt-2 mb-0">Loading late reasons...</p>
        </td>
      </tr>
    `);

    $.get(listUrl)
      .done(function(rows){
        allRowsCache = Array.isArray(rows) ? rows : [];
        renderLateReasons(allRowsCache);
      })
      .fail(function(){
        $('#lateReasonTableBody').html(`
          <tr>
            <td colspan="4" class="text-danger text-center py-4">
              <i class="bi bi-exclamation-triangle"></i>
              Failed to load late reasons. Please try again.
            </td>
          </tr>
        `);
      });
  }

  $('#lateReasonSearch').on('input', function(){
    renderLateReasons(allRowsCache);
  });

  function openModal(data) {
    $('#lateReasonForm')[0].reset();
    $('#late_reason_id').val(data && data.id ? data.id : '');
    $('#lateReasonModalLabel').html(data
      ? '<i class="bi bi-pencil-square"></i> Edit Late Reason'
      : '<i class="bi bi-plus-circle"></i> Add Late Reason'
    );
    $('#lateReasonError').addClass('d-none').text('');

    if (data) {
      $('#late_reason_text').val(data.reason || '');
      $('#late_reason_active').prop('checked', !!data.active);
    } else {
      $('#late_reason_active').prop('checked', true);
    }

    new bootstrap.Modal(document.getElementById('lateReasonModal')).show();
  }

  function saveLateReason() {
    const id = $('#late_reason_id').val();
    const payload = {
      _token: csrf,
      reason: ($('#late_reason_text').val() || '').trim(),
      active: $('#late_reason_active').is(':checked') ? 1 : 0,
    };

    if (!payload.reason) {
      $('#lateReasonError').removeClass('d-none').text('Reason is required');
      return;
    }

    const method = id ? 'PUT' : 'POST';
    const url = id ? `{{ url('/late-reasons') }}/${id}` : storeUrl;

    const $btn = $('#saveLateReason');
    $btn.prop('disabled', true).html('<i class="bi bi-arrow-repeat spin"></i> Saving...');

    $.ajax({ url, method, data: payload })
      .done(function(){
        bootstrap.Modal.getInstance(document.getElementById('lateReasonModal')).hide();
        loadLateReasons();
        showNotification('success', id ? 'Late reason updated successfully!' : 'Late reason created successfully!');
      })
      .fail(function(xhr){
        const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Unable to save.';
        $('#lateReasonError').removeClass('d-none').text(msg);
      })
      .always(function(){
        $btn.prop('disabled', false).html('<i class="bi bi-check-circle"></i> Save');
      });
  }

  function deleteLateReason(id) {
    if (!confirm('Are you sure you want to delete this late reason?')) return;

    $.ajax({
      url: `{{ url('/late-reasons') }}/${id}`,
      method: 'DELETE',
      data: { _token: csrf },
    })
    .done(function(){
      loadLateReasons();
      showNotification('success', 'Late reason deleted successfully!');
    })
    .fail(function(){
      showNotification('error', 'Failed to delete late reason. Please try again.');
    });
  }

  function showNotification(type, message) {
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

  $('#openLateReasonModal').on('click', function(){ openModal(null); });
  $('#saveLateReason').on('click', saveLateReason);

  $(document).on('click', '.edit-late-reason', function(){
    const data = $(this).data('reason');
    openModal(data);
  });

  $(document).on('click', '.delete-late-reason', function(){
    deleteLateReason($(this).data('id'));
  });

  $(document).ready(loadLateReasons);
})();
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
