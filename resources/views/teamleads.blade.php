@extends('layouts.app')

@section('title', 'Team Leads')
@section('page_title', 'Team Leads')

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

  .sc.is-active-filter {
    border-color: #434AFA !important;
    box-shadow: 0 0 0 2px rgba(67, 74, 250, 0.14) !important;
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
  .data-table-card .custom-table tbody td:nth-child(3) { max-width: 165px; }
  .data-table-card .custom-table tbody td:nth-child(4) { max-width: 145px; }
  .data-table-card .custom-table tbody td:nth-child(5) { max-width: 130px; }
  .data-table-card .custom-table tbody td:nth-child(6) { max-width: 120px; }
  .data-table-card .custom-table tbody td:nth-child(7) { max-width: 175px; }
  .data-table-card .custom-table tbody td:nth-child(8),
  .data-table-card .custom-table tbody td:nth-child(9) { max-width: 125px; }
  .data-table-card .custom-table tbody td:nth-child(10) { max-width: 175px; }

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
    <div class="sc is-active-filter" data-quick-filter="" onclick="applyQuickFilter('', this)">
      <div class="sc-top">
        <span class="sc-label">Total Team Leads</span>
        <span class="sc-icon c-indigo">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
        </span>
      </div>
      <div class="sc-val"><span id="teamLeadsTotal">0</span></div>
      <div class="sc-foot">
        <span class="sc-pill">All Subordinates</span>
        <span class="sc-arrow">→</span>
      </div>
    </div>

    <div class="sc" data-quick-filter="today_followups" onclick="applyQuickFilter('today_followups', this)">
      <div class="sc-top">
        <span class="sc-label">Today's Followups</span>
        <span class="sc-icon c-amber">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        </span>
      </div>
      <div class="sc-val"><span id="teamFollowupsToday">0</span></div>
      <div class="sc-foot">
        <span class="sc-pill">Scheduled</span>
        <span class="sc-arrow">→</span>
      </div>
    </div>

    <div class="sc" data-quick-filter="week_followups" onclick="applyQuickFilter('week_followups', this)">
      <div class="sc-top">
        <span class="sc-label">This Week Followups</span>
        <span class="sc-icon c-blue">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </span>
      </div>
      <div class="sc-val"><span id="teamFollowupsWeek">0</span></div>
      <div class="sc-foot">
        <span class="sc-pill">Weekly Pipeline</span>
        <span class="sc-arrow">→</span>
      </div>
    </div>

    <div class="sc" data-quick-filter="today_new" onclick="applyQuickFilter('today_new', this)">
      <div class="sc-top">
        <span class="sc-label">Today's New</span>
        <span class="sc-icon c-rose">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
        </span>
      </div>
      <div class="sc-val"><span id="teamLeadsToday">0</span></div>
      <div class="sc-foot">
        <span class="sc-pill">Fresh Today</span>
        <span class="sc-arrow">→</span>
      </div>
    </div>

    <div class="sc" style="cursor:default;">
      <div class="sc-top">
        <span class="sc-label">Team Members</span>
        <span class="sc-icon c-emerald">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </span>
      </div>
      <div class="sc-val"><span id="teamMembersActive">0</span></div>
      <div class="sc-foot">
        <span class="sc-pill">Active Team</span>
        <span class="sc-arrow">→</span>
      </div>
    </div>
  </div>

  <!-- Status Breakdown Strip -->
  <div class="status-cards" id="teamStatusCardsContainer" style="display:none;"></div>

  <!-- Filter Panel (Clean White Hostinger Card with Searchable Dropdowns) -->
  <div class="filterBox">
    <div>
      <label for="team_member" class="form-label-modern">
        <i class="bi bi-person"></i> Team Member
      </label>
      <select class="form-select form-control-modern" id="team_member" name="team_member">
        <option value="">All Members</option>
      </select>
    </div>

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
        <i class="bi bi-box-seam"></i> Product
      </label>
      <select class="form-select form-control-modern" id="product_type" name="product_type">
        <option value="">Select Product</option>
      </select>
    </div>

    <div>
      <label for="from_date" class="form-label-modern">
        <i class="bi bi-calendar-event"></i> From Date
      </label>
      <input type="date" class="form-control form-control-modern" id="from_date" name="from_date" />
    </div>

    <div>
      <label for="to_date" class="form-label-modern">
        <i class="bi bi-calendar-check"></i> To Date
      </label>
      <input type="date" class="form-control form-control-modern" id="to_date" name="to_date" />
    </div>
  </div>

  <!-- Search + Reset Toolbar -->
  <div class="table-search">
    <div class="table-search-field">
      <i class="bi bi-search"></i>
      <input type="text" id="search" placeholder="Search leads, contacts, emails..." />
    </div>
    <button type="button" class="btn-reset-filters" id="resetFiltersBtn" onclick="resetAllFilters()" style="display:none;">
      <i class="bi bi-arrow-counterclockwise"></i> Reset
    </button>
  </div>

  <!-- Clean High-Contrast Sticky-Header Data Table -->
  <div class="modern-card data-table-card">
    <div class="modern-card-body">
      <div class="table-responsive">
        <table class="table custom-table" id="sales_table">
          <thead>
            <tr>
              <th>Status</th>
              <th>Prospect</th>
              <th>Lead</th>
              <th>Contact Person</th>
              <th>Contact No.</th>
              <th>Next Follow</th>
              <th>Remark</th>
              <th>State</th>
              <th>City</th>
              <th>Email</th>
              <th>Business</th>
              <th>Source</th>
              <th>Product</th>
              <th>Ticket</th>
              <th>Assign To</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td colspan="15" class="loading-state">
                <i class="bi bi-arrow-repeat"></i>
                <p class="mt-2 mb-0">Loading team leads...</p>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="table-range-meta" id="teamleadsRangeInfo">
    Showing 0-0 from 0 data
  </div>

  <div class="mt-2 d-flex justify-content-center">
    <ul class="pagination" id="paginationLinks"></ul>
  </div>
</div>

@include('partials.remarks-modal')
@endsection

@push('scripts')
<script>
let activeQuickFilter = '';
let searchDebounceTimer = null;
window._reassigningTeamLeads = {};

function escHtml(str) {
  return String(str == null ? '' : str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

function showTeamToast(type, message) {
  if (typeof Swal !== 'undefined') {
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: type === 'error' ? 'error' : 'success',
      title: message,
      showConfirmButton: false,
      timer: 2600,
      timerProgressBar: true
    });
  } else {
    alert(message);
  }
}

function updateResetBtnVisibility() {
  const hasAny = !!(
    activeQuickFilter ||
    $('#team_member').val() ||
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

function applyQuickFilter(key, cardEl) {
  activeQuickFilter = key || '';
  $('.summary-cards .sc').removeClass('is-active-filter');
  if (cardEl) $(cardEl).addClass('is-active-filter');
  updateResetBtnVisibility();
  loadTeamLeads(1);
}

function filterByStatusCard(statusId) {
  const current = String($('#sales_status').val() || '');
  const nextVal = current === String(statusId) ? '' : String(statusId);
  $('#sales_status').val(nextVal);
  if (window.NexoraSelect) window.NexoraSelect.sync(document.getElementById('sales_status'));
  syncStatusCardSelection();
  updateResetBtnVisibility();
  loadTeamLeads(1);
}

function syncStatusCardSelection() {
  const activeId = String($('#sales_status').val() || '');
  $('#teamStatusCardsContainer .status-card').each(function () {
    $(this).toggleClass('is-selected', activeId !== '' && String($(this).data('status-id')) === activeId);
  });
}

function resetAllFilters() {
  activeQuickFilter = '';
  $('.summary-cards .sc').removeClass('is-active-filter');
  $('.summary-cards .sc[data-quick-filter=""]').addClass('is-active-filter');

  ['team_member', 'sales_status', 'state', 'city', 'business_type', 'lead_source', 'product_type'].forEach(function (id) {
    $('#' + id).val('');
    if (window.NexoraSelect) window.NexoraSelect.sync(document.getElementById(id));
  });
  $('#from_date, #to_date, #search').val('');
  $('#from_date, #to_date').trigger('change');
  syncStatusCardSelection();
  updateResetBtnVisibility();
  loadTeamLeads(1);
}

function loadTeamStats() {
  $.ajax({
    url: '{{ route("teamleads.stats") }}',
    type: 'GET',
    success: function (stats) {
      if (!stats) return;
      $('#teamLeadsTotal').text((stats.total_leads ?? 0).toLocaleString('en-IN'));
      $('#teamFollowupsToday').text((stats.follow_ups_due_today ?? 0).toLocaleString('en-IN'));
      $('#teamFollowupsWeek').text((stats.follow_ups_due_this_week ?? 0).toLocaleString('en-IN'));
      $('#teamLeadsToday').text((stats.leads_today ?? 0).toLocaleString('en-IN'));
      $('#teamMembersActive').text((stats.team_members ?? 0).toLocaleString('en-IN'));

      const statusList = Array.isArray(stats.status_counts) ? stats.status_counts : [];
      const $wrap = $('#teamStatusCardsContainer');
      if (statusList.length > 0) {
        let html = '';
        statusList.forEach(function (st) {
          html += `
            <div class="status-card" data-status-id="${st.id}" onclick="filterByStatusCard(${st.id})">
              <div class="status-card-label">${escHtml(st.status_name)}</div>
              <div class="status-card-value">${Number(st.count || 0).toLocaleString('en-IN')}</div>
            </div>
          `;
        });
        $wrap.html(html).show();
        syncStatusCardSelection();
      } else {
        $wrap.hide();
      }
    }
  });
}

function loadTeamMembers() {
  return new Promise(function (resolve, reject) {
    $.ajax({
      url: '{{ route("teamleads.team-members") }}',
      type: 'GET',
      success: function (response) {
        window.teamMembers = Array.isArray(response) ? response : [];
        const $filterSel = $('#team_member');
        $filterSel.empty().append('<option value="">All Members</option>');
        window.teamMembers.forEach(function (member) {
          $filterSel.append(`<option value="${member.id}">${escHtml(member.name)}</option>`);
        });
        if (window.NexoraSelect) window.NexoraSelect.sync($filterSel[0]);
        resolve();
      },
      error: function (xhr, status, error) {
        console.error('Failed to load team members:', xhr.responseText);
        window.teamMembers = [];
        resolve();
      }
    });
  });
}

function loadTeamLeads(page = 1) {
  if (!window.teamMembers) {
    loadTeamMembers().then(function () {
      loadTeamLeads(page);
    });
    return;
  }

  $.ajax({
    url: '{{ route("teamleads.filter") }}?page=' + page,
    type: 'POST',
    data: {
      _token: '{{ csrf_token() }}',
      user_id: $('#team_member').val(),
      status_id: $('#sales_status').val(),
      city_id: $('#city').val(),
      state_id: $('#state').val(),
      business_type_id: $('#business_type').val(),
      lead_source_id: $('#lead_source').val(),
      products_id: $('#product_type').val(),
      search: $('#search').val(),
      date_from: $('#from_date').val(),
      date_to: $('#to_date').val(),
      quick_filter: activeQuickFilter,
      per_page: 20
    },
    success: function (response) {
      let html = '';
      const data = response.data || [];

      if (data.length === 0) {
        html = '<tr><td colspan="15" class="text-center empty-state"><i class="bi bi-inbox"></i><p class="mt-2 mb-0">No team leads found.</p></td></tr>';
      } else {
        data.forEach(function (record) {
          let dropdownOptions = '<option value="">Select Member</option>';
          if (window.teamMembers && window.teamMembers.length > 0) {
            window.teamMembers.forEach(function (member) {
              const selected = member.id == record.user?.id ? 'selected' : '';
              dropdownOptions += `<option value="${member.id}" ${selected}>${escHtml(member.name)}</option>`;
            });
          }

          let remark = '-';
          if (record.latest_remark) {
            const fullRemark = record.latest_remark.remark || '';
            const shortRemark = fullRemark.length > 22 ? fullRemark.substring(0, 22) + '...' : fullRemark;
            remark = `<a href="#" class="remark-link" onclick="event.preventDefault();showRemarksModal(${record.id})" title="${escHtml(fullRemark)}">${escHtml(shortRemark)}</a>`;
          }

          const statusName = record.status?.status_name ?? 'N/A';
          const statusBadge = `<span class="status-badge">${escHtml(statusName)}</span>`;

          html += `
            <tr>
              <td>${statusBadge}</td>
              <td>${escHtml(record.prospectus?.prospectus_name ?? 'N/A')}</td>
              <td>${escHtml(record.leads_name ?? '')}</td>
              <td>${escHtml(record.contact_person ?? '')}</td>
              <td>${escHtml(record.contact_number ?? '')}</td>
              <td>${formatDateOnly(record.next_follow_up_date)}</td>
              <td>${remark}</td>
              <td>${escHtml(record.state?.state_name ?? 'N/A')}</td>
              <td>${escHtml(record.city?.city_name ?? 'N/A')}</td>
              <td>${escHtml(record.email ?? '')}</td>
              <td>${escHtml(record.business_type?.business_name ?? 'N/A')}</td>
              <td>${escHtml(record.lead_source?.source_name ?? 'N/A')}</td>
              <td>${escHtml(record.product?.product_name ?? 'N/A')}</td>
              <td>${escHtml(record.ticket_value ?? 'N/A')}</td>
              <td>
                <select class="form-select assign-select" data-nx-select="true" data-lead-id="${record.id}">
                  ${dropdownOptions}
                </select>
              </td>
            </tr>
          `;
        });
      }

      $('#sales_table tbody').html(html);
      updatePagination(response.current_page, response.last_page, response.total);
      updateRangeInfo(response.from, response.to, response.total);
    },
    error: function (xhr) {
      console.error('Failed to load team leads:', xhr.responseText);
    }
  });
}

$(document).on('change', '#sales_table .assign-select', function () {
  const leadId = $(this).data('lead-id');
  const newUserId = $(this).val();
  if (leadId && newUserId) {
    reassignLead(leadId, newUserId);
  }
});

function reassignLead(leadId, newUserId) {
  if (!newUserId) return;
  const key = String(leadId);
  if (window._reassigningTeamLeads[key]) return;
  window._reassigningTeamLeads[key] = true;

  $.ajax({
    url: '{{ route("teamleads.reassign") }}',
    type: 'POST',
    data: {
      lead_id: leadId,
      new_user_id: newUserId,
      _token: '{{ csrf_token() }}'
    },
    success: function (response) {
      if (response.success) {
        showTeamToast('success', response.message || 'Lead reassigned successfully!');
        loadTeamLeads();
        loadTeamStats();
      } else {
        showTeamToast('error', response.message || 'Error reassigning lead.');
      }
    },
    error: function (xhr) {
      console.error('Error reassigning lead:', xhr.responseText);
      showTeamToast('error', 'Error reassigning lead. Please try again.');
    },
    complete: function () {
      delete window._reassigningTeamLeads[key];
    }
  });
}

function loadAllCities() {
  $.ajax({
    url: "{{ route('allcity') }}",
    type: 'GET',
    success: function (data) {
      const $city = $('#city');
      $city.empty().append('<option value="">Select City</option>');
      $.each(data, function (index, type) {
        $city.append(`<option value="${type.id}">${escHtml(type.city_name)}</option>`);
      });
      if (window.NexoraSelect) window.NexoraSelect.sync($city[0]);
    }
  });
}

$(document).ready(function () {
  loadTeamStats();
  loadTeamMembers().then(function () {
    loadTeamLeads(1);
  });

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
        url: `/teamleads/cities/${stateId}`,
        type: 'GET',
        success: function (cities) {
          const $cityDropdown = $('#city');
          $cityDropdown.empty().append('<option value="">Select City</option>');
          $.each(cities, function (index, city) {
            $cityDropdown.append(`<option value="${city.id}">${escHtml(city.city_name)}</option>`);
          });
          if (window.NexoraSelect) window.NexoraSelect.sync($cityDropdown[0]);
        }
      });
    } else {
      loadAllCities();
    }
  });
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

function formatDateOnly(dateString) {
  if (!dateString) return 'N/A';
  const date = new Date(dateString);
  if (isNaN(date.getTime())) return String(dateString);
  return date.toISOString().slice(0, 10);
}

function updatePagination(currentPage, lastPage, total) {
  const $pagination = $('#paginationLinks');
  buildSimplePagination($pagination, currentPage, lastPage);
  $pagination.toggle(lastPage > 1);
}

function updateRangeInfo(from, to, total) {
  const $info = $('#teamleadsRangeInfo');
  if (!$info.length) return;

  const totalValue = Number(total);
  const safeTotal = Number.isFinite(totalValue) && totalValue >= 0 ? totalValue : 0;
  const startValue = Number(from);
  const safeStart = safeTotal === 0 ? 0 : (Number.isFinite(startValue) && startValue > 0 ? startValue : 1);
  const endValue = Number(to);
  const safeEnd = safeTotal === 0 ? 0 : (Number.isFinite(endValue) && endValue >= safeStart ? endValue : safeStart);

  $info.text(`Showing ${safeStart.toLocaleString('en-IN')}-${safeEnd.toLocaleString('en-IN')} from ${safeTotal.toLocaleString('en-IN')} data`);
}

$(document).on('change', '#team_member, #sales_status, #city, #state, #business_type, #lead_source, #product_type', function () {
  syncStatusCardSelection();
  updateResetBtnVisibility();
  loadTeamLeads(1);
});

$(document).on('click', '#paginationLinks .page-link', function (e) {
  e.preventDefault();
  const page = $(this).data('page');
  if (page) loadTeamLeads(page);
});

$('#search').on('input', function () {
  updateResetBtnVisibility();
  clearTimeout(searchDebounceTimer);
  searchDebounceTimer = setTimeout(function () {
    loadTeamLeads(1);
  }, 250);
});

$(document).on('change', '#from_date, #to_date', function () {
  updateResetBtnVisibility();
  loadTeamLeads(1);
});
</script>
@endpush
