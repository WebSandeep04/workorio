@extends('layouts.app')

@section('title', 'External Leads')
@section('page_title', 'External Leads')

@push('styles')
<style>
  .badge-status {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 600;
    text-transform: capitalize;
    border: 1px solid transparent;
    white-space: nowrap;
  }

  .status-new {
    background: #EEF4FF;
    color: #1D74F9;
    border-color: #D5E3FF;
  }

  .status-processing {
    background: #FFFBEB;
    color: #D97706;
    border-color: #FDE68A;
  }

  .status-converted {
    background: #ECFDF5;
    color: #059669;
    border-color: #A7F3D0;
  }

  .status-junk {
    background: #FEF2F2;
    color: #DC2626;
    border-color: #FECACA;
  }

  #bulk_actions {
    display: none;
    background: #EEF4FF;
    border: 1px solid #D5E3FF;
    border-radius: 12px;
    padding: 8px 14px;
    margin-bottom: 12px;
  }

  .lead-checkbox {
    width: 15px;
    height: 15px;
    cursor: pointer;
    accent-color: #1D74F9;
  }

  .lead-checkbox:disabled {
    opacity: 0.4;
    cursor: not-allowed;
  }

  .im-act-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
    padding: 5px 10px;
    border-radius: 8px;
    font-size: 11.5px;
    font-weight: 600;
    border: 1px solid transparent;
    transition: opacity 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    white-space: nowrap;
    cursor: pointer;
  }

  .im-act-btn:disabled {
    opacity: 0.45;
    cursor: not-allowed;
  }

  .im-act-assign {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    color: #FFFFFF;
    box-shadow: 0 2px 8px rgba(29, 116, 249, 0.24);
  }
  .im-act-assign:hover:not(:disabled) {
    opacity: 0.92;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(168, 17, 247, 0.32);
    color: #FFFFFF;
  }

  .im-act-junk {
    background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
    color: #FFFFFF;
    box-shadow: 0 2px 8px rgba(239, 68, 68, 0.24);
  }
  .im-act-junk:hover:not(:disabled) {
    opacity: 0.92;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.32);
    color: #FFFFFF;
  }

  .im-act-remark {
    background: #F5F3FF;
    border-color: #DDD6FE;
    color: #7C3AED;
  }
  .im-act-remark:hover:not(:disabled) {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    border-color: transparent;
    color: #FFFFFF;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(168, 17, 247, 0.28);
  }

  .data-table-card .custom-table tbody td:last-child {
    max-width: none !important;
    overflow: visible !important;
    white-space: nowrap !important;
  }

  @media (max-width: 768px) {
    #bulk_actions {
      padding: 10px 12px;
    }
    #bulk_actions .d-flex {
      flex-direction: column;
      align-items: stretch !important;
      gap: 8px !important;
    }
    .im-act-btn {
      padding: 4px 8px;
      font-size: 11px;
    }
  }

  .modern-modal .modal-header {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important;
    color: #FFFFFF;
    border-bottom: none;
    padding: 0.75rem 1.25rem;
  }

  .comments-section {
    max-height: 200px;
    overflow-y: auto;
    background: #F8FAFD;
    border: 1px solid #E6E8F0;
    border-radius: 10px;
    padding: 10px 12px;
    margin-bottom: 12px;
    scrollbar-width: thin;
  }

  .comment-item {
    border-bottom: 1px solid #E6E8F0;
    padding-bottom: 6px;
    margin-bottom: 6px;
  }
  .comment-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
    margin-bottom: 0;
  }
  .comment-date {
    font-size: 11px;
    color: #6B7280;
    font-weight: 600;
  }
  .comment-text {
    font-size: 12.5px;
    color: #1D1E20;
    white-space: pre-wrap;
    line-height: 1.45;
  }
  .im-clickable-remark:hover {
    color: #1D74F9 !important;
    text-decoration: underline;
  }
</style>
@endpush

@section('content')
<div class="container-fluid px-2">
  <!-- KPI Summary Cards -->
  <div class="summary-cards">
    <div class="sc">
      <div class="sc-top">
        <span class="sc-label">New Leads</span>
        <span class="sc-icon c-sky"><i class="bi bi-stars"></i></span>
      </div>
      <div class="sc-val" id="newLeadsCount">0</div>
      <div class="sc-foot">
        <span class="sc-pill p-sky">Fresh</span>
        <span class="sc-arrow">&rarr;</span>
      </div>
    </div>

    <div class="sc">
      <div class="sc-top">
        <span class="sc-label">Processing</span>
        <span class="sc-icon c-amber"><i class="bi bi-hourglass-split"></i></span>
      </div>
      <div class="sc-val" id="processingLeadsCount">0</div>
      <div class="sc-foot">
        <span class="sc-pill p-amber">In Progress</span>
        <span class="sc-arrow">&rarr;</span>
      </div>
    </div>

    <div class="sc">
      <div class="sc-top">
        <span class="sc-label">Converted</span>
        <span class="sc-icon c-emerald"><i class="bi bi-check-circle"></i></span>
      </div>
      <div class="sc-val" id="convertedLeadsCount">0</div>
      <div class="sc-foot">
        <span class="sc-pill p-emerald">Won</span>
        <span class="sc-arrow">&rarr;</span>
      </div>
    </div>

    <div class="sc">
      <div class="sc-top">
        <span class="sc-label">Assigned</span>
        <span class="sc-icon c-violet"><i class="bi bi-person-check"></i></span>
      </div>
      <div class="sc-val" id="assignedLeadsCount">0</div>
      <div class="sc-foot">
        <span class="sc-pill p-violet">Allocated</span>
        <span class="sc-arrow">&rarr;</span>
      </div>
    </div>

    <div class="sc">
      <div class="sc-top">
        <span class="sc-label">Junk</span>
        <span class="sc-icon c-rose"><i class="bi bi-trash3"></i></span>
      </div>
      <div class="sc-val" id="junkLeadsCount">0</div>
      <div class="sc-foot">
        <span class="sc-pill p-rose">Discarded</span>
        <span class="sc-arrow">&rarr;</span>
      </div>
    </div>
  </div>

  <!-- Inline Toolbar: Title + Search + Filter Toggle -->
  <div class="lms-toolbar-row">
    <div class="d-flex align-items-center gap-2" style="white-space: nowrap;">
      <span class="fw-bold" style="font-size: 14px; color: #1D1E20;">External Leads</span>
    </div>
    <div class="table-search-field" style="min-width: 220px;">
      <i class="bi bi-search"></i>
      <input id="im_search" type="text" placeholder="Search name, mobile, email, product, message..." />
    </div>
    <div class="lms-toolbar-actions">
      <button type="button" class="lms-btn-outline" data-lms-filter-toggle="#imFilterCollapse">
        <i class="bi bi-sliders"></i>
        <span>Filters</span>
        <span class="lms-filter-badge d-none">0</span>
      </button>
    </div>
  </div>

  <!-- Collapsible Filter Drawer -->
  <div class="lms-filter-collapse" id="imFilterCollapse">
    <div class="filterBox">
      <div class="filter-group">
        <label class="form-label-modern" for="im_status"><i class="bi bi-tag"></i> Status</label>
        <select id="im_status" class="form-control form-control-modern">
          <option value="">All</option>
        </select>
      </div>
      <div class="filter-group">
        <label class="form-label-modern" for="im_query_type"><i class="bi bi-funnel"></i> Query Type</label>
        <select id="im_query_type" class="form-control form-control-modern">
          <option value="">All</option>
        </select>
      </div>
      @if(!empty($smartleadEnabled))
      <div class="filter-group">
        <label class="form-label-modern" for="im_lead_source"><i class="bi bi-diagram-3"></i> Source</label>
        <select id="im_lead_source" class="form-control form-control-modern">
          <option value="">All</option>
          <option value="IndiaMART">IndiaMART</option>
          <option value="Smartlead">Smartlead</option>
        </select>
      </div>
      @endif
      <div class="filter-group">
        <label class="form-label-modern" for="im_from"><i class="bi bi-calendar-event"></i> From Date</label>
        <input id="im_from" type="date" class="form-control form-control-modern" />
      </div>
      <div class="filter-group">
        <label class="form-label-modern" for="im_to"><i class="bi bi-calendar-check"></i> To Date</label>
        <input id="im_to" type="date" class="form-control form-control-modern" />
      </div>
    </div>
  </div>

  <div id="bulk_actions">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
      <span id="selected_count" class="fw-bold" style="font-size: 12.5px; color: #1D74F9;">0 leads selected</span>
      <div class="d-flex gap-2">
        <button class="btn btn-primary btn-sm" style="border-radius: 8px; font-weight: 600;" id="bulk_assign_btn" disabled>
          <i class="bi bi-person-plus me-1"></i> Assign Selected
        </button>
        <button class="btn btn-outline-danger btn-sm" style="border-radius: 8px; font-weight: 600;" id="bulk_junk_btn" disabled>
          <i class="bi bi-trash me-1"></i> Mark as Junk
        </button>
      </div>
    </div>
  </div>

  <div class="modern-card data-table-card">
    <div class="modern-card-body">
      <div class="table-responsive">
        <table class="table custom-table" id="im_table">
          <thead>
            <tr>
              <th width="45"><input type="checkbox" id="select_all_leads" class="lead-checkbox"></th>
              <th>Query Time</th>
              <th>Query Type</th>
              <th>Lead Source</th>
              <th>Subject</th>
              <th>Product</th>
              <th>Remark</th>
              <th>Sender</th>
              <th>Mobile</th>
              <th>Email</th>
              <th>Company</th>
              <th>City</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td colspan="14" class="loading-state">
                <i class="bi bi-arrow-repeat"></i>
                <p class="mt-2 mb-0">Loading IndiaMART leads...</p>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="lms-table-foot">
      <div class="table-range-meta" id="indiamartLeadsRangeInfo">
        Showing 0-0 from 0 data
      </div>
      <ul class="pagination mb-0" id="im_pagination"></ul>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  const perPage = 10;
  let currentPage = 1;
  let searchTimer = null;
  let usersCache = null;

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
    const $info = $('#indiamartLeadsRangeInfo');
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

  function statusBadge(status) {
    const key = (status || 'new').toString().trim().toLowerCase();
    const map = {
      'processing': 'status-processing',
      'converted': 'status-converted',
      'junk': 'status-junk',
      'new': 'status-new'
    };
    const cls = map[key] || 'status-new';
    const label = status ? status : 'new';
    return `<span class="badge-status ${cls}">${label}</span>`;
  }

  function formatDateTime(value) {
    if (!value) {
      return 'N/A';
    }
    const d = new Date(value);
    if (isNaN(d.getTime())) {
      return value;
    }
    const yyyy = d.getFullYear();
    const mm = String(d.getMonth() + 1).padStart(2, '0');
    const dd = String(d.getDate()).padStart(2, '0');
    const hh = String(d.getHours()).padStart(2, '0');
    const min = String(d.getMinutes()).padStart(2, '0');
    return `${yyyy}-${mm}-${dd} ${hh}:${min}`;
  }

  function renderTableRows(rows) {
    if (!rows.length) {
      return '<tr><td colspan="13" class="text-center py-4 text-muted">No records found.</td></tr>';
    }

    return rows.map(function (r) {
      const canSelect = !(r.is_processed || (r.status && r.status.toLowerCase() === 'junk'));
      const canAssign = !(r.is_processed || (r.status && r.status.toLowerCase() === 'junk'));
      const canJunk = !(r.is_processed || r.sales_record_id);

      return `
        <tr>
          <td>
            <input type="checkbox"
                   class="lead-checkbox"
                   data-lead-id="${r.id}"
                   ${canSelect ? '' : 'disabled'}
                   ${!canSelect ? 'title="Cannot select processed or junk leads"' : ''}>
          </td>
          <td>${formatDateTime(r.query_time)}</td>
          <td>${r.query_type ?? 'N/A'}</td>
          <td>${r.lead_source ?? 'N/A'}</td>
          <td>${r.subject ?? 'N/A'}</td>
          <td>${r.query_product_name ?? r.product_name ?? 'N/A'}</td>
          <td>
            <div class="im-followup-btn im-clickable-remark" style="max-width: 200px; white-space: normal; font-size: 0.75rem; color: #4B5563; cursor: pointer;" data-lead-id="${r.id}">
              ${r.latest_remark ?? 'N/A'}
            </div>
          </td>
          <td>${r.sender_name ?? 'N/A'}</td>
          <td>${r.sender_mobile ?? 'N/A'}</td>
          <td>${r.sender_email ?? 'N/A'}</td>
          <td>${r.sender_company ?? 'N/A'}</td>
          <td>${r.sender_city ?? 'N/A'}</td>
          <td>${statusBadge(r.status)}</td>
          <td>
            <div class="d-inline-flex align-items-center gap-1">
              <button class="im-act-btn im-act-assign im-assign-btn" data-lead-id="${r.id}" ${canAssign ? '' : 'disabled'}>Assign</button>
              <button class="im-act-btn im-act-junk im-junk-btn" data-lead-id="${r.id}" ${canJunk ? '' : 'disabled'}>Junk</button>
              <button class="im-act-btn im-act-remark im-followup-btn" data-lead-id="${r.id}" title="Follow Up"><i class="bi bi-chat-text"></i> Remark</button>
            </div>
          </td>
        </tr>
      `;
    }).join('');
  }

  function loadLeads(page = 1) {
    const params = {
      per_page: perPage,
      status: $('#im_status').val(),
      query_type: $('#im_query_type').val(),
      lead_source: $('#im_lead_source').length ? $('#im_lead_source').val() : '',
      date_from: $('#im_from').val(),
      date_to: $('#im_to').val(),
      search: $('#im_search').val()
    };

    $.ajax({
      url: '{{ route("indiamart.fetch") }}?page=' + page,
      type: 'GET',
      data: params,
      success: function (resp) {
        $('#im_table tbody').html(renderTableRows(resp.data || []));
        buildSimplePagination($('#im_pagination'), resp.current_page || 1, resp.last_page || 1);
        resetSelections();
        updateRangeInfo(resp.from, resp.to, resp.total);
      },
      error: function () {
        $('#im_table tbody').html('<tr><td colspan="12" class="text-center py-4 text-danger">Failed to load leads.</td></tr>');
      }
    });
  }

  function loadSummaryStats() {
    $.get('{{ route("indiamart.summary-stats") }}', function (data) {
      $('#newLeadsCount').text(data.new_leads ?? 0);
      $('#processingLeadsCount').text(data.processing_leads ?? 0);
      $('#convertedLeadsCount').text(data.converted_leads ?? 0);
      $('#assignedLeadsCount').text(data.assigned_leads ?? 0);
      $('#junkLeadsCount').text(data.junk_leads ?? 0);
    });
  }

  function loadFilterOptions() {
    $.ajax({
      url: '{{ route("indiamart.filter-options") }}',
      type: 'GET',
      success: function (resp) {
        const statuses = resp.statuses || [];
        let statusOpts = '<option value="">All</option>';
        statuses.forEach(function (s) { statusOpts += `<option value="${s}">${s}</option>`; });
        $('#im_status').html(statusOpts);

        const queryTypes = resp.query_types || [];
        let qtOpts = '<option value="">All</option>';
        queryTypes.forEach(function (q) { qtOpts += `<option value="${q}">${q}</option>`; });
        $('#im_query_type').html(qtOpts);
      }
    });
  }

  function fetchUsers() {
    if (usersCache) {
      return Promise.resolve(usersCache);
    }
    return $.get('{{ route("fetchUsersForManager") }}').then(function (users) {
      usersCache = users || [];
      return usersCache;
    });
  }

  function updateSelectionUI() {
    const checkedBoxes = $('.lead-checkbox:checked');
    const totalBoxes = $('.lead-checkbox:not(:disabled)');
    const count = checkedBoxes.length;

    $('#selected_count').text(`${count} leads selected`);

    if (count > 0) {
      $('#bulk_actions').show();
      $('#bulk_assign_btn, #bulk_junk_btn').prop('disabled', false);
    } else {
      $('#bulk_actions').hide();
      $('#bulk_assign_btn, #bulk_junk_btn').prop('disabled', true);
    }

    if (count === 0) {
      $('#select_all_leads').prop('indeterminate', false).prop('checked', false);
    } else if (count === totalBoxes.length) {
      $('#select_all_leads').prop('indeterminate', false).prop('checked', true);
    } else {
      $('#select_all_leads').prop('indeterminate', true);
    }
  }

  function resetSelections() {
    $('#select_all_leads').prop('checked', false).prop('indeterminate', false);
    $('.lead-checkbox').prop('checked', false);
    updateSelectionUI();
  }

  $('#im_status, #im_query_type, #im_lead_source, #im_from, #im_to').on('change', function () {
    currentPage = 1;
    loadLeads(1);
    loadSummaryStats();
  });

  $('#im_search').on('keyup', function () {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(function () {
      currentPage = 1;
      loadLeads(1);
    }, 250);
  });

  $(document).on('click', '#im_pagination .page-link', function (e) {
    e.preventDefault();
    const page = $(this).data('page');
    if (page && page !== currentPage) {
      currentPage = page;
      loadLeads(page);
    }
  });

  $('#select_all_leads').on('change', function () {
    const isChecked = $(this).is(':checked');
    $('.lead-checkbox:not(:disabled)').prop('checked', isChecked);
    updateSelectionUI();
  });

  $(document).on('change', '.lead-checkbox', function () {
    updateSelectionUI();
  });

  $('#bulk_assign_btn').on('click', function () {
    const selectedIds = $('.lead-checkbox:checked').map(function () {
      return $(this).data('lead-id');
    }).get();

    if (!selectedIds.length) {
      alert('Please select leads to assign.');
      return;
    }

    $('#assign_lead_id').val(selectedIds.join(','));
    $('#assign_modal_title').text(`Assign ${selectedIds.length} IndiaMART Lead(s)`);
    $('#assign_error').addClass('d-none').text('');
    $('#assign_success').addClass('d-none');
    $('#assign_user_id').html('<option value="">Loading...</option>');

    fetchUsers().then(function (users) {
      let options = '<option value="">Select user</option>';
      (users || []).forEach(function (u) { options += `<option value="${u.id}">${u.name}</option>`; });
      $('#assign_user_id').html(options);
    });

    new bootstrap.Modal(document.getElementById('assignModal')).show();
  });

  $('#bulk_junk_btn').on('click', function () {
    const selectedIds = $('.lead-checkbox:checked').map(function () {
      return $(this).data('lead-id');
    }).get();

    if (!selectedIds.length) {
      alert('Please select leads to mark as junk.');
      return;
    }

    if (!confirm(`Mark ${selectedIds.length} selected lead(s) as junk? This action cannot be undone.`)) {
      return;
    }

    const $btn = $(this);
    $btn.prop('disabled', true).text('Processing...');

    $.ajax({
      url: '{{ route("indiamart.bulk-junk") }}',
      type: 'POST',
      data: {
        lead_ids: selectedIds
      },
      success: function (resp) {
        $btn.prop('disabled', false).html('<i class="bi bi-trash"></i> Mark as Junk');
        if (resp && resp.success) {
          alert(`Successfully marked ${selectedIds.length} lead(s) as junk.`);
          resetSelections();
          loadLeads(currentPage);
          loadSummaryStats();
        } else {
          alert(resp.message || 'Failed to mark leads as junk.');
        }
      },
      error: function (xhr) {
        $btn.prop('disabled', false).html('<i class="bi bi-trash"></i> Mark as Junk');
        const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to mark leads as junk.';
        alert(msg);
      }
    });
  });

  $(document).on('click', '.im-assign-btn', function () {
    const leadId = $(this).data('lead-id');
    $('#assign_lead_id').val(leadId);
    $('#assign_modal_title').text('Assign IndiaMART Lead');
    $('#assign_error').addClass('d-none').text('');
    $('#assign_success').addClass('d-none');
    $('#assign_user_id').html('<option value="">Loading...</option>');

    fetchUsers().then(function (users) {
      let options = '<option value="">Select user</option>';
      (users || []).forEach(function (u) { options += `<option value="${u.id}">${u.name}</option>`; });
      $('#assign_user_id').html(options);
    });

    new bootstrap.Modal(document.getElementById('assignModal')).show();
  });

  $(document).on('click', '#assign_submit_btn', function () {
    const leadId = $('#assign_lead_id').val();
    const userId = $('#assign_user_id').val();

    if (!userId) {
      $('#assign_error').removeClass('d-none').text('Please select a user.');
      return;
    }

    $('#assign_error').addClass('d-none').text('');
    $(this).prop('disabled', true).text('Assigning...');

    const isMultiple = leadId.includes(',');
    const route = isMultiple ? '{{ route("indiamart.bulk-assign") }}' : '{{ route("indiamart.assign") }}';
    const data = isMultiple ? {
      lead_ids: leadId.split(','),
      user_id: userId
    } : {
      lead_id: leadId,
      user_id: userId
    };

    $.ajax({
      url: route,
      type: 'POST',
      data: data,
      success: function (resp) {
        $('#assign_submit_btn').prop('disabled', false).text('Assign Now');
        if (resp && resp.success) {
          $('#assign_success').removeClass('d-none').text(isMultiple ? `${leadId.split(',').length} leads assigned successfully.` : 'Lead assigned successfully.');
          if (isMultiple) {
            resetSelections();
          }
          setTimeout(function () {
            bootstrap.Modal.getInstance(document.getElementById('assignModal')).hide();
            loadLeads(currentPage);
            loadSummaryStats();
          }, 600);
        } else {
          $('#assign_error').removeClass('d-none').text(resp.message || 'Failed to assign.');
        }
      },
      error: function (xhr) {
        $('#assign_submit_btn').prop('disabled', false).text('Assign Now');
        const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to assign.';
        $('#assign_error').removeClass('d-none').text(msg);
      }
    });
  });

  $(document).on('click', '.im-junk-btn', function () {
    const leadId = $(this).data('lead-id');
    $('#junk_lead_id').val(leadId);
    $('#junk_reason').val('');
    $('#junk_error').addClass('d-none').text('');
    new bootstrap.Modal(document.getElementById('junkModal')).show();
  });

  $(document).on('click', '#junk_submit_btn', function () {
    const leadId = $('#junk_lead_id').val();
    const reason = ($('#junk_reason').val() || '').trim();
    if (!reason) {
      $('#junk_error').removeClass('d-none').text('Please enter a junk reason.');
      return;
    }
    $('#junk_error').addClass('d-none').text('');
    $(this).prop('disabled', true).text('Saving...');

    $.ajax({
      url: '{{ route("indiamart.junk") }}',
      type: 'POST',
      data: {
        lead_id: leadId,
        junk_reason: reason
      },
      success: function (resp) {
        $('#junk_submit_btn').prop('disabled', false).text('Mark as Junk');
        if (resp && resp.success) {
          bootstrap.Modal.getInstance(document.getElementById('junkModal')).hide();
          loadLeads(currentPage);
          loadSummaryStats();
        } else {
          $('#junk_error').removeClass('d-none').text(resp.message || 'Failed to mark as junk.');
        }
      },
      error: function (xhr) {
        $('#junk_submit_btn').prop('disabled', false).text('Mark as Junk');
        const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to mark as junk.';
        $('#junk_error').removeClass('d-none').text(msg);
      }
    });
  });

  /* Follow Up Logic */
  $(document).on('click', '.im-followup-btn', function() {
    const leadId = $(this).data('lead-id');
    $('#followup_lead_id').val(leadId);
    $('#followup_comment').val('');
    $('#new_followup_error').addClass('d-none').text('');
    
    // Load existing comments
    $('#followup_history').html('<div class="text-center text-muted py-3"><div class="spinner-border spinner-border-sm text-primary" role="status"></div> Loading...</div>');
    
    // Use a placeholder that we replace
    const url = '{{ route("indiamart.get-followups", ["lead" => "LEAD_ID"]) }}'.replace('LEAD_ID', leadId);
    
    $.ajax({
      url: url,
      type: 'GET',
      success: function(resp) {
        if(resp.success && resp.data && resp.data.length > 0) {
            let html = '';
            resp.data.forEach(function(c) {
                html += `
                    <div class="comment-item p-3 bg-white rounded shadow-sm border border-light">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                             <div class="comment-date text-muted small fw-bold">${c.created_at ? new Date(c.created_at).toLocaleString('en-IN') : 'N/A'} ${c.user ? ' - ' + c.user.name : ''}</div>
                        </div>
                        <div class="comment-text text-dark" style="font-size: 0.9rem;">${c.comment}</div>
                    </div>
                `;
            });
            $('#followup_history').html(html);
        } else {
            $('#followup_history').html(`
                <div class="text-center text-muted py-4" style="font-size: 13px;">
                    <i class="bi bi-chat-square-text d-block mb-2" style="font-size: 24px; color: #94A3B8;"></i>
                    <div class="fw-semibold text-dark">No comments yet</div>
                    <div style="font-size: 12px;">Add a follow-up remark below.</div>
                </div>
            `);
        }
      },
      error: function() {
        $('#followup_history').html('<div class="text-center text-danger py-3" style="font-size:0.8rem;">Failed to load comments.</div>');
      }
    });

    new bootstrap.Modal(document.getElementById('followupModal')).show();
  });

  $(document).on('click', '#followup_submit_btn', function() {
    const leadId = $('#followup_lead_id').val();
    const comment = $('#followup_comment').val().trim();
    
    if(!comment) {
        $('#new_followup_error').removeClass('d-none').text('Please enter a comment.');
        return;
    }
    
    const $btn = $(this);
    // Show spinner icon only
    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm text-white" role="status" aria-hidden="true"></span>');
    
    $.ajax({
        url: '{{ route("indiamart.store-followup") }}',
        type: 'POST',
        data: { lead_id: leadId, comment: comment },
        success: function(resp) {
            // Revert to send icon
            $btn.prop('disabled', false).html('<i class="bi bi-send-fill text-white"></i>');
            if(resp.success) {
                // Refresh comments
                let newComment = `
                    <div class="comment-item p-3 bg-white rounded shadow-sm border border-light">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                             @php
                                $currentUser = auth()->user();
                                if (!$currentUser && session()->has('user_id')) {
                                    $currentUser = \App\Models\User::find(session('user_id'));
                                }
                                $currentName = $currentUser->name ?? (session('user_name') ?? 'You');
                             @endphp
                             <div class="comment-date text-success small fw-bold">Just now - {{ $currentName }}</div>
                        </div>
                        <div class="comment-text text-dark" style="font-size: 0.9rem;">${comment}</div>
                    </div>
                `;
                 // Remove "No comments" message if it exists
                if($('#followup_history .text-center').length) {
                    $('#followup_history').html(newComment);
                } else {
                    $('#followup_history').prepend(newComment);
                }
                
                $('#followup_comment').val('');
            } else {
                $('#new_followup_error').removeClass('d-none').text(resp.message);
            }
        },
        error: function(xhr) {
             // Revert to send icon
             $btn.prop('disabled', false).html('<i class="bi bi-send-fill text-white"></i>');
             const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Error saving comment';
             $('#new_followup_error').removeClass('d-none').text(msg);
        }
    });
  });

  $(document).ready(function () {
    loadFilterOptions();
    loadSummaryStats();
    loadLeads(1);
  });
})();
</script>

<!-- Assign Modal -->
<div class="modal fade modern-modal" id="assignModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title mb-0 d-flex align-items-center gap-2" id="assign_modal_title">
            <i class="bi bi-person-plus"></i> Assign IndiaMART Lead
          </h5>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-3">
        <input type="hidden" id="assign_lead_id" />
        <div class="mb-2">
          <label class="form-label fw-bold">Choose team member</label>
          <select id="assign_user_id" class="form-select">
            <option value="">Loading...</option>
          </select>
          <small class="text-muted d-block mt-2" style="font-size: 12px;">Selected lead(s) will immediately move to this user’s queue.</small>
        </div>
        <div class="alert alert-danger d-none mt-2 mb-0" id="assign_error"></div>
        <div class="alert alert-success d-none mt-2 mb-0" id="assign_success">Lead assigned successfully.</div>
      </div>
      <div class="modal-footer px-3 py-2">
        <button type="button" class="btn btn-light border" style="border-radius: 10px; font-weight: 600; font-size: 13px; height: 36px; padding: 0 16px;" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary px-4" style="height: 36px;" id="assign_submit_btn">
          <i class="bi bi-send-fill me-1"></i>Assign Now
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Junk Modal -->
<div class="modal fade modern-modal junk-modal" id="junkModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title mb-0 d-flex align-items-center gap-2">
            <i class="bi bi-trash3"></i> Mark Lead as Junk
          </h5>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-3">
        <input type="hidden" id="junk_lead_id" />
        <div class="mb-2">
          <label class="form-label fw-bold">Why mark as junk?</label>
          <textarea id="junk_reason" class="form-control" rows="3" placeholder="Share a quick reason..."></textarea>
          <small class="text-muted d-block mt-2" style="font-size: 12px;">This reason helps the team keep IndiaMART data healthy.</small>
        </div>
        <div class="alert alert-danger d-none mt-2 mb-0" id="junk_error"></div>
      </div>
      <div class="modal-footer px-3 py-2">
        <button type="button" class="btn btn-light border" style="border-radius: 10px; font-weight: 600; font-size: 13px; height: 36px; padding: 0 16px;" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary px-4" style="height: 36px;" id="junk_submit_btn">Mark as Junk</button>
      </div>
    </div>
  </div>
</div>

<!-- Follow Up Modal -->
<div class="modal fade" id="followupModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-md">
    <div class="modal-content" style="max-height: 75vh; overflow: hidden;">
      <div class="modal-header py-2 text-white" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border-bottom: none; padding: 13px 18px !important;">
        <h6 class="modal-title mb-0 fw-bold d-flex align-items-center gap-2" style="font-size: 15px;">
          <i class="bi bi-chat-dots"></i> External Lead Followups
        </h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0 d-flex flex-column" style="background: #F8FAFD;">
        <input type="hidden" id="followup_lead_id" />

        <!-- Top Section: History -->
        <div class="flex-grow-1 p-3 overflow-auto" id="followup_history_container" style="min-height: 170px; max-height: 320px; background: #F8FAFD;">
          <div id="followup_history" class="d-flex flex-column gap-2">
            <!-- Comments load here -->
          </div>
        </div>

        <!-- Bottom Section: Input -->
        <div class="p-3 bg-white border-top" style="flex-shrink: 0; border-color: #E6E8F0 !important;">
          <div class="d-flex gap-2 align-items-stretch">
            <textarea id="followup_comment" class="form-control" rows="2" placeholder="Write a comment..." style="resize: none; min-height: 44px;"></textarea>
            <button type="button" class="btn btn-primary d-flex align-items-center justify-content-center" id="followup_submit_btn" style="width: 48px; flex-shrink: 0;">
              <i class="bi bi-send-fill text-white"></i>
            </button>
          </div>
          <div class="alert alert-danger d-none mt-2 mb-0 py-2 px-3 small" id="new_followup_error"></div>
        </div>
      </div>
    </div>
  </div>
</div>
@endpush
