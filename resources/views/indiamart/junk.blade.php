@extends('layouts.app')

@section('title', 'External Junk Leads')
@section('page_title', 'External Junk Leads')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<style>
  .btn-gradient-dark { background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); color: #fff; border: none; padding: 4px 10px; border-radius: 6px; font-size: 11.5px; font-weight: 600; }
  .btn-delete { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; padding: 4px 10px; border-radius: 6px; font-size: 11.5px; font-weight: 600; }
  .btn-delete:hover { background: #DC2626; color: #fff; }
  #imj_pagination .page-link { color: #475569; border: 1px solid #E2E8F0; border-radius: 6px; padding: 4px 10px; font-size: 12px; font-weight: 600; }
  #imj_pagination .page-item.active .page-link { background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border-color: transparent; color: #fff; }
</style>
@endpush

@section('content')
<div class="container-fluid imj-workspace-wrap p-0" style="font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">

  <!-- Workspace Breadcrumb & Header -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / LMS</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #64748B; font-size: 12px; font-weight: 600;">External Junk Leads</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">External Junk</span>
        <span>Leads</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Review and restore valuable inquiries or permanently remove noise from your external lead pipeline.</p>
    </div>

    <div class="d-flex align-items-center gap-2">
      <button class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-2" id="imj_refresh" style="border-radius: 8px; font-weight: 600; font-size: 12.5px; padding: 7px 14px;">
        <i class="bi bi-arrow-clockwise"></i>
        <span>Refresh</span>
      </button>
    </div>
  </div>

  <!-- Summary KPI Row -->
  <div class="mb-3" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 1rem;">
    <div class="lms-kpi-card" style="cursor: default; flex-direction: row; align-items: center; min-height: auto; padding: 1rem 1.2rem; gap: 1rem;">
      <div style="width: 44px; height: 44px; border-radius: 10px; background: #FFF1F2; color: #F43F5E; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; flex-shrink: 0;">
        <i class="bi bi-trash3-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Junk Leads</div>
        <div style="font-size: 22px; font-weight: 800; color: #0F172A; line-height: 1.2;" id="junkCounter">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Quarantined Inquiries</div>
      </div>
    </div>
  </div>

  <!-- Search & Control Bar -->
  <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 0.75rem 1rem; margin-bottom: 1rem; display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02);">
    <div style="position: relative; flex: 1; max-width: 480px;">
      <i class="bi bi-search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
      <input type="text" id="imj_search" placeholder="Search subject, contact, email, city..." style="width: 100%; padding: 7px 12px 7px 34px; background: #F8FAFD; border: 1px solid #E2E8F0; border-radius: 8px; font-size: 13px; color: #0F172A; outline: none;">
    </div>
  </div>

  <!-- Data Table Card -->
  <div class="lms-table-wrap">
    <div class="table-responsive">
      <table class="table lms-table align-middle m-0" id="imj_table">
        <thead>
          <tr>
            <th>Query Time</th>
            <th>Subject</th>
            <th>Product</th>
            <th>Junk Reason</th>
            <th>Contact</th>
            <th>Email</th>
            <th>Company</th>
            <th>City</th>
            <th class="text-center">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td colspan="9" class="text-center text-muted py-5">
              <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading junk leads...
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3">
    <div class="text-muted small" id="indiamartJunkRangeInfo" style="font-size: 12.5px;">
      Showing 0-0 from 0 data
    </div>
    <ul class="pagination pagination-sm m-0" id="imj_pagination" style="gap: 4px;"></ul>
  </div>
</div>
@endsection


@push('scripts')
<script>
(function () {
  const perPage = 10;
  let currentPage = 1;
  let searchTimer = null;
  let pendingDeleteId = null;

  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  function buildSimplePagination($container, current, last) {
    $container.empty();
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
  }

  function updateRangeInfo(from, to, total) {
    const $info = $('#indiamartJunkRangeInfo');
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

  function formatDateTime(value) {
    if (!value) return 'N/A';
    const d = new Date(value);
    if (isNaN(d.getTime())) return value;
    const yyyy = d.getFullYear();
    const mm = String(d.getMonth() + 1).padStart(2, '0');
    const dd = String(d.getDate()).padStart(2, '0');
    const hh = String(d.getHours()).padStart(2, '0');
    const min = String(d.getMinutes()).padStart(2, '0');
    return `${yyyy}-${mm}-${dd} ${hh}:${min}`;
  }

  function renderRows(rows) {
    if (!rows.length) {
      return `
        <tr>
          <td colspan="9" class="text-center py-4 text-muted">
            <i class="bi bi-emoji-smile-upside-down me-2"></i>No junk records found.
          </td>
        </tr>`;
    }

    return rows.map(function (r) {
      return `
        <tr>
          <td>${formatDateTime(r.query_time)}</td>
          <td>${r.subject ?? 'N/A'}</td>
          <td>${r.query_product_name ?? r.product_name ?? 'N/A'}</td>
          <td>
            <span class="imj-reason-btn" style="cursor: pointer;" data-reason="${(r.junk_reason ?? '').replace(/"/g, '&quot;')}">
              ${(r.junk_reason ?? 'Not provided').length > 20 ? `${(r.junk_reason ?? '').slice(0, 20)}...` : (r.junk_reason ?? 'Not provided')}
            </span>
          </td>
          <td>${r.sender_name ?? 'N/A'}<div class="text-muted small">${r.sender_mobile ?? 'N/A'}</div></td>
          <td>${r.sender_email ?? 'N/A'}</td>
          <td>${r.sender_company ?? 'N/A'}</td>
          <td>${r.sender_city ?? 'N/A'}</td>
          <td class="table-actions text-center">
            <button class="btn btn-gradient-dark imj-restore-btn me-1" data-lead-id="${r.id}">Restore</button>
            <button class="btn btn-delete imj-delete-btn" data-lead-id="${r.id}">Delete</button>
          </td>
        </tr>`;
    }).join('');
  }

  function loadJunk(page = 1) {
    const params = {
      per_page: perPage,
      search: $('#imj_search').val()
    };

    $.ajax({
      url: '{{ route("indiamart.junk.fetch") }}?page=' + page,
      type: 'GET',
      data: params,
      success: function (resp) {
        const rows = resp.data || [];
        $('#imj_table tbody').html(renderRows(rows));
        $('#junkCounter').text(resp.total ?? rows.length);
        buildSimplePagination($('#imj_pagination'), resp.current_page || 1, resp.last_page || 1);
            updateRangeInfo(resp.from, resp.to, resp.total);
      },
      error: function () {
        $('#imj_table tbody').html('<tr><td colspan="9" class="text-center py-4 text-danger">Unable to load junk leads.</td></tr>');
      }
    });
  }

  $(document).on('click', '#imj_pagination .page-link', function (e) {
    e.preventDefault();
    const page = $(this).data('page');
    if (page && page !== currentPage) {
      currentPage = page;
      loadJunk(page);
    }
  });

  $('#imj_refresh').on('click', function () {
    loadJunk(currentPage);
  });

  $('#imj_search').on('keyup', function () {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(function () {
      currentPage = 1;
      loadJunk(1);
    }, 250);
  });

  $(document).on('click', '.imj-restore-btn', function () {
    const leadId = $(this).data('lead-id');
    const $btn = $(this);
    $btn.prop('disabled', true).text('Restoring...');

    $.ajax({
      url: '{{ route("indiamart.junk.restore") }}',
      type: 'POST',
      data: { lead_id: leadId },
      success: function (resp) {
        $btn.prop('disabled', false).text('Restore');
        if (resp && resp.success) {
          loadJunk(currentPage);
        } else {
          alert(resp.message || 'Failed to restore.');
        }
      },
      error: function (xhr) {
        $btn.prop('disabled', false).text('Restore');
        const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to restore.';
        alert(msg);
      }
    });
  });

  $(document).on('click', '.imj-delete-btn', function () {
    pendingDeleteId = $(this).data('lead-id');
    $('#imjConfirmError').addClass('d-none').text('');
    new bootstrap.Modal(document.getElementById('imjConfirmModal')).show();
  });

  $(document).on('click', '#imjConfirmDeleteBtn', function () {
    if (!pendingDeleteId) return;
    const $btn = $(this);
    $btn.prop('disabled', true).text('Deleting...');

    $.ajax({
      url: '{{ route("indiamart.junk.delete") }}',
      type: 'POST',
      data: { lead_id: pendingDeleteId },
      success: function (resp) {
        $btn.prop('disabled', false).text('Delete permanently');
        if (resp && resp.success) {
          bootstrap.Modal.getInstance(document.getElementById('imjConfirmModal')).hide();
          loadJunk(currentPage);
        } else {
          $('#imjConfirmError').removeClass('d-none').text(resp.message || 'Failed to delete.');
        }
      },
      error: function (xhr) {
        $btn.prop('disabled', false).text('Delete permanently');
        const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to delete.';
        $('#imjConfirmError').removeClass('d-none').text(msg);
      }
    });
  });

  $(document).ready(function () {
    loadJunk(1);
  });

  $(document).on('click', '.imj-reason-btn', function () {
    const reason = $(this).data('reason') || 'Not provided';
    $('#reasonModalText').text(reason);
    new bootstrap.Modal(document.getElementById('reasonModal')).show();
  });
})();
</script>

<div class="modal fade modal-confirm-modern" id="imjConfirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <div class="modal-header flex-column align-items-center text-center">
        <div class="warning-icon">
          <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <h5 class="modal-title w-100">Delete this lead permanently?</h5>
        <p class="text-muted mb-0" style="font-size:0.9rem;">This action cannot be undone and the lead will be removed from your system forever.</p>
      </div>
      <div class="modal-body pt-0">
        <div id="imjConfirmError" class="alert alert-danger d-none"></div>
      </div>
      <div class="modal-footer" style="border: none;">
        <button type="button" class="btn btn-secondary rounded-0" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary rounded-0" id="imjConfirmDeleteBtn" style="background: #434afa; border-color: #434afa;">Delete permanently</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade modern-modal" id="reasonModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm modal-dialog-zoom">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <p class="mb-1 text-uppercase text-white-50" style="font-size:0.6rem; letter-spacing:0.18em;">Reason</p>
          <h5 class="modal-title">Full Junk Reason</h5>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p id="reasonModalText" class="mb-0" style="font-size:0.85rem;"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
@endpush
