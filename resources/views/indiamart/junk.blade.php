@extends('layouts.app')

@section('title', 'External Junk Leads')
@section('page_title', 'External Junk Leads')

@push('styles')
<style>
  .imj-act-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 5px 11px;
    border-radius: 8px;
    font-size: 11.5px;
    font-weight: 600;
    border: none;
    transition: opacity 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
    white-space: nowrap;
    cursor: pointer;
  }

  .imj-act-restore {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    color: #FFFFFF;
    box-shadow: 0 2px 8px rgba(29, 116, 249, 0.24);
  }
  .imj-act-restore:hover {
    opacity: 0.92;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(168, 17, 247, 0.32);
    color: #FFFFFF;
  }

  .imj-act-del {
    background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
    color: #FFFFFF;
    box-shadow: 0 2px 8px rgba(239, 68, 68, 0.24);
  }
  .imj-act-del:hover {
    opacity: 0.92;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.32);
    color: #FFFFFF;
  }

  .imj-reason-btn {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 600;
    background: #F5F3FF;
    border: 1px solid #E4DDFF;
    color: #7C3AED;
    cursor: pointer;
  }

  #imj_table tbody td:last-child {
    max-width: none !important;
    overflow: visible !important;
    white-space: nowrap !important;
  }

  @media (max-width: 768px) {
    .summary-cards .sc {
      max-width: 100% !important;
      width: 100% !important;
    }
    .lms-toolbar-actions {
      width: 100% !important;
    }
    #imj_refresh {
      width: 100% !important;
      justify-content: center !important;
    }
    .imj-act-btn {
      padding: 4px 9px;
      font-size: 11px;
    }
  }
</style>
@endpush

@section('content')
<div class="container-fluid px-2">
    <!-- Summary Card -->
    <div class="summary-cards mb-3">
        <div class="sc" style="max-width: 260px;">
            <div class="sc-top">
                <span class="sc-label">Total Junk Leads</span>
                <span class="sc-icon c-rose"><i class="bi bi-trash3"></i></span>
            </div>
            <div class="sc-val" id="junkCounter">0</div>
            <div class="sc-foot">
                <span class="sc-pill p-rose">Discarded</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>
    </div>

    <!-- Inline Toolbar: Title + Search + Refresh -->
    <div class="lms-toolbar-row">
        <div class="d-flex align-items-center gap-2" style="white-space: nowrap;">
            <span class="fw-bold" style="font-size: 14px; color: #1D1E20;">External Junk Leads</span>
        </div>
        <div class="table-search-field" style="min-width: 220px;">
            <i class="bi bi-search"></i>
            <input type="text" id="imj_search" placeholder="Search subject, contact, email, city..." />
        </div>
        <div class="lms-toolbar-actions">
            <button class="lms-btn-outline" id="imj_refresh" type="button">
                <i class="bi bi-arrow-repeat"></i> Refresh
            </button>
        </div>
    </div>

    <div class="modern-card data-table-card">
        <div class="modern-card-body">
            <div class="table-responsive">
                <table class="table custom-table" id="imj_table">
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
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="9" class="loading-state">
                            <i class="bi bi-arrow-repeat"></i>
                            <p class="mt-2 mb-0">Loading junk leads...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
            </div>
        </div>

        <div class="lms-table-foot">
            <div class="table-range-meta" id="indiamartJunkRangeInfo">
                Showing 0-0 from 0 data
            </div>
            <ul class="pagination mb-0" id="imj_pagination"></ul>
        </div>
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
            <div class="d-inline-flex align-items-center gap-1">
              <button class="imj-act-btn imj-act-restore imj-restore-btn" data-lead-id="${r.id}">Restore</button>
              <button class="imj-act-btn imj-act-del imj-delete-btn" data-lead-id="${r.id}">Delete</button>
            </div>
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

<div class="modal fade" id="imjConfirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
    <div class="modal-content" style="border-radius: 16px; overflow: hidden;">
      <div class="modal-body p-4 text-center">
        <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center" style="width: 52px; height: 52px; border-radius: 14px; background: #FEF2F2; border: 1px solid #FECACA; color: #DC2626; font-size: 22px;">
          <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <h5 class="fw-bold mb-2" style="font-size: 16px; color: #1D1E20;">Delete this lead permanently?</h5>
        <p class="mb-0" style="font-size: 13px; color: #525563; line-height: 1.5;">
          This action cannot be undone and the lead will be removed from your system forever.
        </p>
        <div id="imjConfirmError" class="alert alert-danger d-none mt-3 mb-0 text-start" style="border-radius: 10px; font-size: 12.5px;"></div>
      </div>
      <div class="modal-footer justify-content-center gap-2 px-4 py-3" style="background: #F8FAFD; border-top: 1px solid #E6E8F0;">
        <button type="button" class="btn btn-light border" style="border-radius: 10px; font-weight: 600; font-size: 13px; height: 38px; padding: 0 18px;" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn" id="imjConfirmDeleteBtn" style="background: #DC2626; border: none; color: #FFFFFF; border-radius: 10px; font-weight: 600; font-size: 13px; height: 38px; padding: 0 18px; box-shadow: 0 3px 10px rgba(220, 38, 38, 0.24);">Delete permanently</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="reasonModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-md">
    <div class="modal-content" style="border-radius: 16px; overflow: hidden;">
      <div class="modal-header" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); color: #FFFFFF; border-bottom: none; padding: 13px 18px;">
        <h5 class="modal-title fw-bold d-flex align-items-center gap-2" style="font-size: 15px;">
          <i class="bi bi-info-circle"></i> Full Junk Reason
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-3">
        <div class="p-3" style="background: #F8FAFD; border: 1px solid #E6E8F0; border-radius: 12px;">
          <p id="reasonModalText" class="mb-0" style="font-size: 13.5px; color: #1D1E20; line-height: 1.5;"></p>
        </div>
      </div>
      <div class="modal-footer px-3 py-2" style="background: #F8FAFD; border-top: 1px solid #E6E8F0;">
        <button type="button" class="btn btn-primary px-4" style="height: 36px;" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
@endpush
