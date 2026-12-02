@extends('layouts.app')

@section('title', 'Follow Ups')
@section('page_title', 'Follow Ups')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&display=swap" rel="stylesheet">
<style>
  .summary-cards {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 14px;
  }

  .sc {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
    cursor: pointer;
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

  .sc-arrow {
    transition: transform 0.16s ease, color 0.16s ease;
  }

  .sc:hover .sc-arrow {
    transform: translateX(3px);
  }

  .status-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(135px, 1fr));
    gap: 12px;
    margin-bottom: 14px;
  }

  .status-card {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: flex-start;
    cursor: pointer;
  }

  .status-card.is-selected {
    border-color: #434AFA !important;
    box-shadow: 0 0 0 2px rgba(67, 74, 250, 0.14) !important;
  }

  .status-card-label {
    text-transform: uppercase;
    line-height: 1.2;
  }

  .status-card-value {
    line-height: 1.1;
    font-variant-numeric: tabular-nums;
  }

  .filterBox {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(168px, 1fr));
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
    max-width: 165px;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .data-table-card .custom-table tbody td:nth-child(1) { max-width: 130px; }
  .data-table-card .custom-table tbody td:nth-child(2) { max-width: 170px; }
  .data-table-card .custom-table tbody td:nth-child(3) { max-width: 160px; }
  .data-table-card .custom-table tbody td:nth-child(4) { max-width: 145px; }
  .data-table-card .custom-table tbody td:nth-child(5) { max-width: 130px; }
  .data-table-card .custom-table tbody td:nth-child(6) { max-width: 120px; }
  .data-table-card .custom-table tbody td:nth-child(7) { max-width: 175px; }
  .data-table-card .custom-table tbody td:nth-child(8) { max-width: 170px; }
  .data-table-card .custom-table tbody td:nth-child(9),
  .data-table-card .custom-table tbody td:nth-child(10) { max-width: 125px; }
  .data-table-card .custom-table tbody td:nth-child(11) { max-width: 175px; }
  .data-table-card .custom-table tbody td:last-child { min-width: 90px !important; max-width: 120px !important; }

  .data-table-card .custom-table tbody td .remark-link {
    display: inline-block;
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    vertical-align: middle;
    text-decoration: none;
  }

  .data-table-card .custom-table tbody td .remark-link:hover {
    text-decoration: underline;
  }

  .data-table-card .custom-table tbody tr {
    transition: background-color 0.12s ease;
  }

  .data-table-card .custom-table tbody tr:last-child td {
    border-bottom: none;
  }

  .status-badge {
    display: inline-flex;
    align-items: center;
    border-radius: 999px;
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

  @media (max-width: 1199px) {
    .summary-cards {
      grid-template-columns: repeat(3, minmax(0, 1fr));
    }
  }

  @media (max-width: 767px) {
    .summary-cards {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 575px) {
    .summary-cards {
      grid-template-columns: 1fr;
    }
  }
</style>
<link rel="stylesheet" href="{{ asset('css/hostinger-ui.css') }}?v={{ file_exists(public_path('css/hostinger-ui.css')) ? filemtime(public_path('css/hostinger-ui.css')) : '1' }}">
@endpush

@section('content')
<div class="container-fluid px-2">
  <!-- Top Summary KPI Cards (Hostinger Ultra-Light Micro-Dot Style) -->
  <div class="summary-cards">
    <a href="{{ route('todayfollowupstable') }}" class="sc">
      <div class="sc-top">
        <span class="sc-label">Today's Followups</span>
        <span class="sc-icon c-amber">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        </span>
      </div>
      <div class="sc-val"><span id="todayFollowups">0</span></div>
      <div class="sc-foot">
        <span class="sc-pill">Scheduled</span>
        <span class="sc-arrow">→</span>
      </div>
    </a>

    <a href="{{ route('underprocesstable') }}" class="sc">
      <div class="sc-top">
        <span class="sc-label">Under Process</span>
        <span class="sc-icon c-emerald">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </span>
      </div>
      <div class="sc-val"><span id="underProcess">0</span></div>
      <div class="sc-foot">
        <span class="sc-pill">In Pipeline</span>
        <span class="sc-arrow">→</span>
      </div>
    </a>

    <a href="{{ route('todaycompletedtable') }}" class="sc">
      <div class="sc-top">
        <span class="sc-label">Today Completed</span>
        <span class="sc-icon c-blue">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </span>
      </div>
      <div class="sc-val"><span id="todayCompleted">0</span></div>
      <div class="sc-foot">
        <span class="sc-pill">Done Today</span>
        <span class="sc-arrow">→</span>
      </div>
    </a>

    <a href="{{ route('todaypendingtable') }}" class="sc">
      <div class="sc-top">
        <span class="sc-label">Today Pending</span>
        <span class="sc-icon c-violet">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </span>
      </div>
      <div class="sc-val"><span id="todayPending">0</span></div>
      <div class="sc-foot">
        <span class="sc-pill">Action Due</span>
        <span class="sc-arrow">→</span>
      </div>
    </a>

    <a href="{{ route('todaynewtable') }}" class="sc">
      <div class="sc-top">
        <span class="sc-label">New Followups</span>
        <span class="sc-icon c-rose">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
        </span>
      </div>
      <div class="sc-val"><span id="todayNew">0</span></div>
      <div class="sc-foot">
        <span class="sc-pill">Fresh</span>
        <span class="sc-arrow">→</span>
      </div>
    </a>
  </div>

  <!-- Status Breakdown Strip -->
  <div class="status-cards" id="statusCardsContainer" style="display:none;"></div>

  <!-- Filter Panel (Clean White Hostinger Card with Searchable Nexora Dropdowns) -->
  <div class="filterBox">
    <div>
      <label for="sales_status" class="form-label-modern">
        <i class="bi bi-tag"></i> Status
      </label>
      <select class="form-select form-control-modern" id="sales_status" name="sales_status">
        <option value="">Select Status</option>
      </select>
    </div>

    <div>
      <label for="state" class="form-label-modern">
        <i class="bi bi-geo-alt"></i> State
      </label>
      <select class="form-select form-control-modern" id="state" name="state">
        <option value="">Select State</option>
      </select>
    </div>

    <div>
      <label for="city" class="form-label-modern">
        <i class="bi bi-building"></i> City
      </label>
      <select class="form-select form-control-modern" id="city" name="city">
        <option value="">Select City</option>
      </select>
    </div>

    <div>
      <label for="business_type" class="form-label-modern">
        <i class="bi bi-briefcase"></i> Business Type
      </label>
      <select class="form-select form-control-modern" id="business_type" name="business_type">
        <option value="">Select Business Type</option>
      </select>
    </div>

    <div>
      <label for="lead_source" class="form-label-modern">
        <i class="bi bi-funnel"></i> Lead Source
      </label>
      <select class="form-select form-control-modern" id="lead_source" name="lead_source">
        <option value="">Select Source</option>
      </select>
    </div>

    <div>
      <label for="product_type" class="form-label-modern">
        <i class="bi bi-box-seam"></i> Product Type
      </label>
      <select class="form-select form-control-modern" id="product_type" name="product_type">
        <option value="">Select Product</option>
      </select>
    </div>

    <div>
      <label for="from_date" class="form-label-modern">
        <i class="bi bi-calendar-event"></i> From Date
      </label>
      <input type="date" class="form-control form-control-modern" id="from_date" name="from_date">
    </div>

    <div>
      <label for="to_date" class="form-label-modern">
        <i class="bi bi-calendar-check"></i> To Date
      </label>
      <input type="date" class="form-control form-control-modern" id="to_date" name="to_date">
    </div>
  </div>

  <!-- Search + Reset Toolbar -->
  <div class="table-search">
    <div class="table-search-field">
      <i class="bi bi-search"></i>
      <input type="text" id="search" placeholder="Search leads, contacts, emails, addresses..." />
    </div>
    <button type="button" class="btn-reset-filters" id="resetFiltersBtn" onclick="resetAllFilters()" style="display:none;">
      <i class="bi bi-arrow-counterclockwise"></i> Reset
    </button>
  </div>

  <!-- Clean High-Contrast Sticky-Header Data Table -->
  <div class="modern-card data-table-card">
    <div class="modern-card-body">
      <div class="table-responsive">
        <table class="table custom-table" id="followup_table">
          <thead>
            <tr>
              <th>Status</th>
              <th>Prospect</th>
              <th>Lead</th>
              <th>Contact Person</th>
              <th>Contact No.</th>
              <th>Next Follow</th>
              <th>Remark</th>
              <th>Address</th>
              <th>State</th>
              <th>City</th>
              <th>Email</th>
              <th>Business</th>
              <th>Source</th>
              <th>Product</th>
              <th>Ticket</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td colspan="15" class="loading-state">
                <i class="bi bi-arrow-repeat"></i>
                <p class="mt-2 mb-0">Loading follow ups...</p>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="table-range-meta" id="followupRangeInfo">
    Showing 0-0 from 0 data
  </div>

  <div class="mt-2 d-flex justify-content-center">
    <ul class="pagination" id="paginationLinks"></ul>
  </div>
</div>
@endsection

@push('scripts')
<script>
const perPage = 20;
let searchDebounceTimer = null;

$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  }
});

function escHtml(str) {
  return String(str == null ? '' : str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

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

function getValue(record, keys, fallback = 'N/A') {
  for (const key of keys) {
    const parts = key.split('.');
    let value = record;
    let found = true;
    for (const part of parts) {
      if (value && typeof value === 'object' && part in value) {
        value = value[part];
      } else {
        found = false;
        break;
      }
    }
    if (found && value !== null && value !== undefined && value !== '') {
      return value;
    }
  }
  return fallback;
}

function buildRemark(record) {
  const remarkSource = record.latest_remark?.remark ?? record.last_remark ?? '';
  if (!remarkSource) return '-';
  const shortRemark = remarkSource.length > 22 ? `${remarkSource.substring(0, 22)}...` : remarkSource;
  return `<a href="/remark?sales_record_id=${record.id}" class="remark-link" title="${escHtml(remarkSource)}">${escHtml(shortRemark)}</a>`;
}

function buildTableRow(record) {
  const statusName = getValue(record, ['status.status_name', 'status_name']);
  const prospect = getValue(record, ['prospectus.prospectus_name', 'prospectus_name']);
  const business = getValue(record, ['business_type.business_name', 'business_name']);
  const source = getValue(record, ['lead_source.source_name', 'source_name']);
  const product = getValue(record, ['product.product_name', 'product_name']);
  const state = getValue(record, ['state.state_name', 'state_name']);
  const city = getValue(record, ['city.city_name', 'city_name']);
  const ticket = getValue(record, ['ticket_value'], '0');

  return `
    <tr>
      <td><span class="status-badge">${escHtml(statusName)}</span></td>
      <td>${escHtml(prospect)}</td>
      <td>${escHtml(record.leads_name ?? 'N/A')}</td>
      <td>${escHtml(record.contact_person ?? 'N/A')}</td>
      <td>${escHtml(record.contact_number ?? 'N/A')}</td>
      <td>${formatDateOnly(record.next_follow_up_date)}</td>
      <td>${buildRemark(record)}</td>
      <td>${escHtml(record.address ?? 'N/A')}</td>
      <td>${escHtml(state)}</td>
      <td>${escHtml(city)}</td>
      <td>${escHtml(record.email ?? 'N/A')}</td>
      <td>${escHtml(business)}</td>
      <td>${escHtml(source)}</td>
      <td>${escHtml(product)}</td>
      <td>${escHtml(ticket)}</td>
    </tr>
  `;
}

function updateResetBtnVisibility() {
  const hasAny = !!(
    $('#sales_status').val() ||
    $('#state').val() ||
    $('#city').val() ||
    $('#business_type').val() ||
    $('#lead_source').val() ||
    $('#product_type').val() ||
    $('#from_date').val() ||
    $('#to_date').val() ||
    ($('#search').val() || '').trim()
  );
  $('#resetFiltersBtn').toggle(hasAny);
}

function syncStatusCardSelection() {
  const activeId = String($('#sales_status').val() || '');
  $('#statusCardsContainer .status-card').each(function () {
    $(this).toggleClass('is-selected', activeId !== '' && String($(this).data('status-id')) === activeId);
  });
}

function filterByStatusCard(statusId) {
  const current = String($('#sales_status').val() || '');
  const nextVal = current === String(statusId) ? '' : String(statusId);
  $('#sales_status').val(nextVal);
  if (window.NexoraSelect) window.NexoraSelect.sync(document.getElementById('sales_status'));
  syncStatusCardSelection();
  updateResetBtnVisibility();
  loadFollowups(1);
}

function resetAllFilters() {
  ['sales_status', 'state', 'city', 'business_type', 'lead_source', 'product_type'].forEach(function (id) {
    $('#' + id).val('');
    if (window.NexoraSelect) window.NexoraSelect.sync(document.getElementById(id));
  });
  loadAllCities();
  $('#from_date, #to_date, #search').val('');
  $('#from_date, #to_date').trigger('change');
  syncStatusCardSelection();
  updateResetBtnVisibility();
  loadFollowups(1);
}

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
  const $info = $('#followupRangeInfo');
  if (!$info.length) return;

  const totalValue = Number(total);
  const safeTotal = Number.isFinite(totalValue) && totalValue >= 0 ? totalValue : 0;
  const startValue = Number(from);
  const safeStart = safeTotal === 0 ? 0 : (Number.isFinite(startValue) && startValue > 0 ? startValue : 1);
  const endValue = Number(to);
  const safeEnd = safeTotal === 0 ? 0 : (Number.isFinite(endValue) && endValue >= safeStart ? endValue : safeStart);

  $info.text(`Showing ${safeStart.toLocaleString('en-IN')}-${safeEnd.toLocaleString('en-IN')} from ${safeTotal.toLocaleString('en-IN')} data`);
}

function loadSummaryStats() {
  $.ajax({
    url: '{{ route("followup.summary-stats") }}',
    type: 'GET',
    success: function (data) {
      if (!data) return;
      $('#todayFollowups').text(Number(data.today_followups || 0).toLocaleString('en-IN'));
      $('#underProcess').text(Number(data.under_process || 0).toLocaleString('en-IN'));
      $('#todayCompleted').text(Number(data.today_completed || 0).toLocaleString('en-IN'));
      $('#todayPending').text(Number(data.today_pending || 0).toLocaleString('en-IN'));
      $('#todayNew').text(Number(data.today_new || 0).toLocaleString('en-IN'));
    }
  });
}

function loadStatusCounts() {
  $.ajax({
    url: '{{ route("followup.status-counts") }}',
    type: 'GET',
    success: function (data) {
      const items = (Array.isArray(data) ? data : [])
        .filter(function (st) { return Number(st.count || 0) > 0; })
        .sort(function (a, b) { return Number(b.count || 0) - Number(a.count || 0); });

      const $container = $('#statusCardsContainer');
      if (items.length > 0) {
        let html = '';
        items.forEach(function (status) {
          html += `
            <div class="status-card" data-status-id="${status.id}" onclick="filterByStatusCard(${status.id})">
              <div class="status-card-label">${escHtml(status.status_name)}</div>
              <div class="status-card-value">${Number(status.count || 0).toLocaleString('en-IN')}</div>
            </div>
          `;
        });
        $container.html(html).show();
        syncStatusCardSelection();
      } else {
        $container.hide();
      }
    }
  });
}

function loadFollowups(page = 1) {
  $.ajax({
    url: '{{ route("filter") }}?page=' + page,
    type: 'POST',
    data: {
      status: $('#sales_status').val(),
      state: $('#state').val(),
      city: $('#city').val(),
      business: $('#business_type').val(),
      source: $('#lead_source').val(),
      product: $('#product_type').val(),
      from_date: $('#from_date').val(),
      to_date: $('#to_date').val(),
      search: $('#search').val(),
      per_page: perPage
    },
    success: function (response) {
      const records = response.data || [];
      const tbodyHtml = records.length
        ? records.map(buildTableRow).join('')
        : '<tr><td colspan="15" class="empty-state"><i class="bi bi-inbox"></i><p class="mt-2 mb-0">No follow-up records found.</p></td></tr>';

      $('#followup_table tbody').html(tbodyHtml);

      const $pagination = $('#paginationLinks');
      if ((response.last_page || 1) > 1) {
        buildSimplePagination($pagination, response.current_page || 1, response.last_page || 1);
        $pagination.show();
      } else {
        $pagination.hide();
      }
      updateRangeInfo(response.from, response.to, response.total);
    },
    error: function (xhr) {
      console.error('Error loading followups:', xhr.responseText);
      $('#followup_table tbody').html('<tr><td colspan="15" class="empty-state"><i class="bi bi-exclamation-triangle"></i><p class="mt-2 mb-0">Error loading data.</p></td></tr>');
    }
  });
}

function loadAllCities() {
  $.ajax({
    url: "{{ route('allcity') }}",
    type: 'GET',
    success: function (data) {
      const $el = $('#city');
      $el.empty().append('<option value="">Select City</option>');
      $.each(data, function (index, type) {
        $el.append(`<option value="${type.id}">${escHtml(type.city_name)}</option>`);
      });
      if (window.NexoraSelect) window.NexoraSelect.sync($el[0]);
    }
  });
}

function loadFilterOptions() {
  $.ajax({
    url: "{{ route('getbusiness') }}",
    type: 'GET',
    success: function (data) {
      const $el = $('#business_type');
      $el.empty().append('<option value="">Select Business Type</option>');
      $.each(data, function (index, type) {
        $el.append(`<option value="${type.id}">${escHtml(type.business_name)}</option>`);
      });
      if (window.NexoraSelect) window.NexoraSelect.sync($el[0]);
    }
  });

  $.ajax({
    url: "{{ route('getStatuses') }}",
    type: 'GET',
    success: function (data) {
      const $el = $('#sales_status');
      $el.empty().append('<option value="">Select Status</option>');
      $.each(data, function (key, status) {
        $el.append(`<option value="${status.id}">${escHtml(status.status_name)}</option>`);
      });
      if (window.NexoraSelect) window.NexoraSelect.sync($el[0]);
    }
  });

  $.ajax({
    url: "{{ route('state') }}",
    type: 'GET',
    dataType: 'json',
    success: function (states) {
      const $el = $('#state');
      $el.empty().append('<option value="">Select State</option>');
      $.each(states, function (id, name) {
        $el.append(`<option value="${id}">${escHtml(name)}</option>`);
      });
      if (window.NexoraSelect) window.NexoraSelect.sync($el[0]);
    }
  });

  $.ajax({
    url: "{{ route('getsource') }}",
    type: 'GET',
    success: function (data) {
      const $el = $('#lead_source');
      $el.empty().append('<option value="">Select Source</option>');
      $.each(data, function (index, type) {
        $el.append(`<option value="${type.id}">${escHtml(type.source_name)}</option>`);
      });
      if (window.NexoraSelect) window.NexoraSelect.sync($el[0]);
    }
  });

  $.ajax({
    url: "{{ route('getproduct') }}",
    type: 'GET',
    success: function (data) {
      const $el = $('#product_type');
      $el.empty().append('<option value="">Select Product</option>');
      $.each(data, function (index, type) {
        $el.append(`<option value="${type.id}">${escHtml(type.product_name)}</option>`);
      });
      if (window.NexoraSelect) window.NexoraSelect.sync($el[0]);
    }
  });

  loadAllCities();

  $('#state').on('change', function () {
    const stateId = $(this).val();
    if (stateId) {
      $.ajax({
        url: `/city/${stateId}`,
        type: 'GET',
        success: function (response) {
          const $el = $('#city');
          let cityOptions = '<option value="">Select City</option>';
          $.each(response, function (id, name) {
            cityOptions += `<option value="${id}">${escHtml(name)}</option>`;
          });
          $el.html(cityOptions);
          if (window.NexoraSelect) window.NexoraSelect.sync($el[0]);
        }
      });
    } else {
      loadAllCities();
    }
  });
}

$(document).ready(function () {
  loadSummaryStats();
  loadStatusCounts();
  loadFilterOptions();
  loadFollowups(1);
});

$(document).on('change', '#sales_status, #city, #state, #business_type, #lead_source, #product_type', function () {
  syncStatusCardSelection();
  updateResetBtnVisibility();
  loadFollowups(1);
});

$(document).on('change', '#from_date, #to_date', function () {
  updateResetBtnVisibility();
  loadFollowups(1);
});

$('#search').on('input', function () {
  updateResetBtnVisibility();
  clearTimeout(searchDebounceTimer);
  searchDebounceTimer = setTimeout(function () {
    loadFollowups(1);
  }, 250);
});

$(document).on('click', '#paginationLinks .page-link', function (e) {
  e.preventDefault();
  const page = $(this).data('page');
  if (page) loadFollowups(page);
});
</script>
@endpush
