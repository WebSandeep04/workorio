@extends('layouts.app')

@section('title', 'My Gen Leads')
@section('page_title', 'My Gen Leads')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  .leadgen-container {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    color: #111827;
  }
  .remark-link {
    color: #1D74F9;
    text-decoration: none;
    font-weight: 500;
  }
  .remark-link:hover {
    text-decoration: underline;
  }
</style>
@endpush

@section('content')
<div class="leadgen-container p-0">

  <!-- Header -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #64748B; font-size: 12px; font-weight: 600;">Lead Generation</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Lead Generation</span>
        <span>Workspace</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Manage, track and assign generated sales leads from one place.</p>
    </div>
  </div>

  <!-- 1. KPI Cards Grid -->
  <div class="lms-kpi-grid mb-3">
    <button type="button" class="lms-kpi-card" data-kpi="today_followups" onclick="leadgenToggleKpi('today_followups')">
      <div class="lms-kpi-top">
        <span class="lms-kpi-label">Today's Followups</span>
        <span class="sc-icon c-amber"><i class="bi bi-telephone"></i></span>
      </div>
      <div class="lms-kpi-val" id="todayFollowups">0</div>
      <div class="lms-kpi-foot">
        <span class="sc-pill p-amber">Scheduled</span>
        <span class="sc-arrow">→</span>
      </div>
    </button>

    <button type="button" class="lms-kpi-card" data-kpi="under_process" onclick="leadgenToggleKpi('under_process')">
      <div class="lms-kpi-top">
        <span class="lms-kpi-label">Under Process</span>
        <span class="sc-icon c-emerald"><i class="bi bi-activity"></i></span>
      </div>
      <div class="lms-kpi-val" id="underProcess">0</div>
      <div class="lms-kpi-foot">
        <span class="sc-pill p-emerald">In Pipeline</span>
        <span class="sc-arrow">→</span>
      </div>
    </button>

    <button type="button" class="lms-kpi-card" data-kpi="today_completed" onclick="leadgenToggleKpi('today_completed')">
      <div class="lms-kpi-top">
        <span class="lms-kpi-label">Today Completed</span>
        <span class="sc-icon c-blue"><i class="bi bi-check2-circle"></i></span>
      </div>
      <div class="lms-kpi-val" id="todayCompleted">0</div>
      <div class="lms-kpi-foot">
        <span class="sc-pill p-blue">Done Today</span>
        <span class="sc-arrow">→</span>
      </div>
    </button>

    <button type="button" class="lms-kpi-card" data-kpi="today_pending" onclick="leadgenToggleKpi('today_pending')">
      <div class="lms-kpi-top">
        <span class="lms-kpi-label">Today Pending</span>
        <span class="sc-icon c-violet"><i class="bi bi-calendar-event"></i></span>
      </div>
      <div class="lms-kpi-val" id="todayPending">0</div>
      <div class="lms-kpi-foot">
        <span class="sc-pill p-violet">Action Due</span>
        <span class="sc-arrow">→</span>
      </div>
    </button>

    <button type="button" class="lms-kpi-card" data-kpi="today_new" onclick="leadgenToggleKpi('today_new')">
      <div class="lms-kpi-top">
        <span class="lms-kpi-label">Today New</span>
        <span class="sc-icon c-rose"><i class="bi bi-person-plus"></i></span>
      </div>
      <div class="lms-kpi-val" id="todayNew">0</div>
      <div class="lms-kpi-foot">
        <span class="sc-pill p-rose">Fresh</span>
        <span class="sc-arrow">→</span>
      </div>
    </button>

    <button type="button" class="lms-kpi-card is-active" data-kpi="all" onclick="leadgenToggleKpi('all')">
      <div class="lms-kpi-top">
        <span class="lms-kpi-label">Total Gen Leads</span>
        <span class="sc-icon c-indigo"><i class="bi bi-funnel"></i></span>
      </div>
      <div class="lms-kpi-val" id="totalGenLeads">0</div>
      <div class="lms-kpi-foot">
        <span class="sc-pill p-indigo">All Scope</span>
        <span class="sc-arrow">→</span>
      </div>
    </button>
  </div>

  <!-- 2. Semantic Color Status Strip -->
  <div class="lms-status-strip" id="leadgenStatusStrip"></div>

  <!-- 3. Sub-bar: Filter Toggle + Add Gen Lead Button -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2">
      <span class="badge rounded-pill bg-light text-dark border px-3 py-2" style="font-size:12px; font-weight:600;">
        <i class="bi bi-person-workspace text-primary me-1"></i> Generated Leads Scope
      </span>
    </div>

    <div class="d-flex align-items-center gap-2 flex-wrap">
      <button type="button" class="lms-btn-outline" id="leadgenFilterToggleBtn" onclick="leadgenToggleFilters()">
        <i class="bi bi-sliders"></i>
        <span>Filters</span>
        <span class="badge rounded-pill bg-primary" id="leadgenFilterCountBadge" style="display:none;">0</span>
      </button>
      <button type="button" class="lms-btn-gradient" data-bs-toggle="modal" data-bs-target="#addLeadModal">
        <i class="bi bi-plus-lg"></i>
        <span>Add Gen Lead</span>
      </button>
    </div>
  </div>

  <!-- 4. Collapsible Filter Drawer -->
  <div class="lms-filter-drawer" id="leadgenFilterDrawer">
    <div class="lms-filter-grid">
      <div>
        <label class="form-label-modern">Status</label>
        <select id="sales_status" class="form-select form-control-modern">
          <option value="">All Statuses</option>
        </select>
      </div>
      <div>
        <label class="form-label-modern">State</label>
        <select id="state" class="form-select form-control-modern">
          <option value="">All States</option>
        </select>
      </div>
      <div>
        <label class="form-label-modern">City</label>
        <select id="city" class="form-select form-control-modern">
          <option value="">All Cities</option>
        </select>
      </div>
      <div>
        <label class="form-label-modern">Business Type</label>
        <select id="business_type" class="form-select form-control-modern">
          <option value="">All Business Types</option>
        </select>
      </div>
      <div>
        <label class="form-label-modern">Lead Source</label>
        <select id="lead_source" class="form-select form-control-modern">
          <option value="">All Sources</option>
        </select>
      </div>
      <div>
        <label class="form-label-modern">Product</label>
        <select id="product_type" class="form-select form-control-modern">
          <option value="">All Products</option>
        </select>
      </div>
      <div>
        <label class="form-label-modern">From Date</label>
        <input type="date" id="leadgenFromDate" class="form-control form-control-modern">
      </div>
      <div>
        <label class="form-label-modern">To Date</label>
        <input type="date" id="leadgenToDate" class="form-control form-control-modern">
      </div>
    </div>
    <div class="d-flex justify-content-end gap-2 mt-3">
      <button type="button" class="lms-btn-outline" style="height:34px;" onclick="leadgenClearFilters()">Reset All</button>
      <button type="button" class="lms-btn-gradient" style="height:34px;" onclick="leadgenApplyFilters()">Apply Filters</button>
    </div>
  </div>

  <!-- 5. Search Bar Toolbar -->
  <div class="lms-toolbar">
    <div class="table-search-field">
      <i class="bi bi-search"></i>
      <input type="text" id="search" placeholder="Search generated leads, prospect, contact person, phone..." autocomplete="off">
    </div>
  </div>

  <!-- 6. Modern Leads Table -->
  <div class="lms-table-wrap">
    <div class="table-responsive" data-nx-top-scroll="1">
      <table class="table align-middle" id="sales_table">
        <thead>
          <tr>
            <th style="min-width:145px;">
              <div class="dropdown d-inline-block lms-status-col-dropdown">
                <button type="button" class="lms-col-filter-btn" id="leadgenStatusFilterBtn" data-bs-toggle="dropdown" data-bs-auto-close="true" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" title="Filter &amp; Arrange by Status">
                  <span>STATUS</span>
                  <span class="lms-col-sort-icon" id="leadgenStatusSortIcon">
                    <i class="bi bi-chevron-down"></i>
                  </span>
                </button>
                <ul class="dropdown-menu shadow-lg lms-col-filter-menu" aria-labelledby="leadgenStatusFilterBtn" style="min-width:235px; font-size:12.5px;">
                  <li class="dropdown-header text-uppercase fw-bold text-muted py-1 px-3" style="font-size:11px;">Filter by Status</li>
                  <li>
                    <a class="dropdown-item py-1.5 px-3 d-flex align-items-center justify-content-between" href="javascript:void(0)" onclick="leadgenFilterByStatus('')">
                      <span><span class="st-dot bg-secondary me-2"></span>All Statuses</span>
                      <span class="badge rounded-pill bg-light text-dark border" id="leadgenColAllCnt">0</span>
                    </a>
                  </li>
                  <div id="leadgenColStatusList"></div>
                  <li><hr class="dropdown-divider my-1"></li>
                  <li class="dropdown-header text-uppercase fw-bold text-muted py-1 px-3" style="font-size:11px;">Arrange / Group Leads</li>
                  <li>
                    <a class="dropdown-item py-1.5 px-3 d-flex align-items-center gap-2" href="javascript:void(0)" onclick="leadgenSortByStatus('asc')">
                      <i class="bi bi-sort-alpha-down text-primary fs-6"></i> Group Status (A → Z)
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item py-1.5 px-3 d-flex align-items-center gap-2" href="javascript:void(0)" onclick="leadgenSortByStatus('desc')">
                      <i class="bi bi-sort-alpha-up text-primary fs-6"></i> Group Status (Z → A)
                    </a>
                  </li>
                </ul>
              </div>
            </th>
            <th>Assigned To</th>
            <th>Prospect</th>
            <th>Lead Name</th>
            <th>Contact Person</th>
            <th>Contact Number</th>
            <th>Latest Remark</th>
            <th>Next Follow-up</th>
            <th>Source / Product</th>
            <th>Ticket (₹)</th>
          </tr>
        </thead>
        <tbody>
          <tr><td colspan="10" class="text-center py-4 text-muted">Loading generated leads...</td></tr>
        </tbody>
      </table>
    </div>
    <div class="lms-table-foot">
      <div class="text-muted small" id="leadgenRangeInfo">Showing 0 leads</div>
      <nav><ul class="pagination pagination-sm mb-0" id="paginationLinks"></ul></nav>
    </div>
  </div>

</div>

@include('partials.remarks-modal')

<!-- ======================================================================= -->
<!-- ADD GEN LEAD MODAL (Glossy Glass with Soft-Contrast Inputs)             -->
<!-- ======================================================================= -->
<div class="modal fade lms-glass-modal" id="addLeadModal" tabindex="-1" aria-labelledby="addLeadModalLabel" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width:980px;">
    <div class="modal-content blur-target">
      <div class="modal-header">
        <h5 class="modal-title">
          <span class="lms-modal-badge"><i class="bi bi-person-plus-fill"></i></span>
          <span>Add New Generated Lead</span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="padding:22px 26px;">
        <form id="addLeadForm">
          <div class="row g-3">
            <div class="col-md-4">
              <label for="add_lead_prospectus" class="form-label-modern">Prospect <span class="text-danger">*</span></label>
              <div class="d-flex gap-2">
                <select id="add_lead_prospectus" class="form-select form-control-modern" required>
                  <option value="">Select Prospect</option>
                </select>
                <button type="button" class="lms-add-prospect-btn" onclick="openProspectusModal()" title="Add New Prospect">
                  <i class="bi bi-plus-lg"></i>
                </button>
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Lead Name</label>
              <input type="text" id="add_lead_leadsName" class="form-control form-control-modern" placeholder="Lead title">
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Contact Person</label>
              <input type="text" id="add_lead_contactPerson" class="form-control form-control-modern" placeholder="Contact name">
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Contact Number</label>
              <input type="tel" id="add_lead_contactNumber" class="form-control form-control-modern" placeholder="Phone number">
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Email</label>
              <input type="email" id="add_lead_email" class="form-control form-control-modern" placeholder="Email address">
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Status <span class="text-danger">*</span></label>
              <select id="add_lead_sales_status" class="form-select form-control-modern" required>
                <option value="">Select Status</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Lead Source</label>
              <select id="add_lead_lead_source" class="form-select form-control-modern">
                <option value="">Select Source</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Product</label>
              <select id="add_lead_product_type" class="form-select form-control-modern">
                <option value="">Select Product</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Assign To <span class="text-danger">*</span></label>
              <select id="add_lead_assign_to" class="form-select form-control-modern" required>
                <option value="">Select Executive</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Next Follow-up Date <span class="text-danger">*</span></label>
              <input type="date" id="add_lead_next_follow_up" class="form-control form-control-modern" required>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Business Type</label>
              <select id="add_lead_business_type" class="form-select form-control-modern">
                <option value="">Select Business Type</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Ticket Value (₹)</label>
              <input type="number" id="add_lead_ticket_value" class="form-control form-control-modern" placeholder="0">
            </div>
            <div class="col-12">
              <label class="form-label-modern">Initial Remark <span class="text-danger">*</span></label>
              <textarea id="add_lead_remark" class="form-control form-control-modern" rows="2" style="height:auto !important;" placeholder="Enter initial requirement or note..." required></textarea>
            </div>
          </div>
          <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top border-light-subtle">
            <button type="button" class="lms-btn-outline" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="lms-btn-gradient" id="leadgenSubmitLeadBtn" onclick="submitLead(event)">
              <i class="bi bi-check2"></i> Submit Lead
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- ======================================================================= -->
<!-- ADD PROSPECTUS MODAL (Nested Glossy Glass with Blur Stacking)            -->
<!-- ======================================================================= -->
<div class="modal fade lms-glass-modal lms-nested-modal" id="addProspectusModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered" style="max-width:540px;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <span class="lms-modal-badge is-purple"><i class="bi bi-building-add"></i></span>
          <span>Add New Prospect</span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="padding:20px 24px;">
        <form id="addProspectusForm" onsubmit="submitProspect(event)">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label-modern">Prospect / Company Name <span class="text-danger">*</span></label>
              <input type="text" id="modalnewProspectusName" class="form-control form-control-modern" placeholder="Company Name" required>
            </div>
            <div class="col-md-6">
              <label class="form-label-modern">Contact Person</label>
              <input type="text" id="modal_contact_person" class="form-control form-control-modern" placeholder="Contact person">
            </div>
            <div class="col-md-6">
              <label class="form-label-modern">Contact Number</label>
              <input type="tel" id="modal_contact_number" class="form-control form-control-modern" placeholder="Phone number">
            </div>
            <div class="col-12">
              <label class="form-label-modern">Email Address</label>
              <input type="email" id="modal_email" class="form-control form-control-modern" placeholder="name@company.com">
            </div>
            <div class="col-md-6">
              <label class="form-label-modern">State</label>
              <select id="modal_state" class="form-select form-control-modern"><option value="">Select State</option></select>
            </div>
            <div class="col-md-6">
              <label class="form-label-modern">City</label>
              <select id="modal_city" class="form-select form-control-modern"><option value="">Select City</option></select>
            </div>
          </div>
          <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top border-light-subtle">
            <button type="button" class="lms-btn-outline" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="lms-btn-gradient" id="modalSaveProspectBtn">
              <i class="bi bi-check2"></i> Save Prospect
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="lms-toast-wrap" id="lmsToastWrap"></div>
@endsection

@push('scripts')
<script>
let currentPage = 1;
let currentKpi = 'all';
let currentStatusId = '';
let currentSortDir = null;
let allStatusList = [];

function toast(msg, type) {
  var $w = $('#lmsToastWrap');
  if (!$w.length) {
    $('body').append('<div class="lms-toast-wrap" id="lmsToastWrap"></div>');
    $w = $('#lmsToastWrap');
  }
  var icon = (type === 'error') ? 'bi-exclamation-octagon-fill text-danger' : 'bi-check-circle-fill text-success';
  var $t = $('<div class="lms-toast"><i class="bi ' + icon + '"></i><span>' + msg + '</span></div>');
  $w.append($t);
  setTimeout(function () {
    $t.addClass('out');
    setTimeout(function () { $t.remove(); }, 300);
  }, 2600);
}

function getStatusMeta(name) {
  var s = (name || '').toLowerCase().trim();
  if (s.includes('won') || s.includes('converted') || s.includes('close won')) {
    return { color: '#10B981', bg: '#ECFDF5', border: '#A7F3D0', text: '#065F46' };
  }
  if (s.includes('lost') || s.includes('close lost') || s.includes('cancel')) {
    return { color: '#EF4444', bg: '#FEF2F2', border: '#FECACA', text: '#991B1B' };
  }
  if (s.includes('interested') && !s.includes('not')) {
    return { color: '#8B5CF6', bg: '#F5F3FF', border: '#DDD6FE', text: '#5B21B6' };
  }
  if (s.includes('qualified')) {
    return { color: '#1D74F9', bg: '#EFF6FF', border: '#BFDBFE', text: '#1E40AF' };
  }
  if (s.includes('cold') || s.includes('warm') || s.includes('hold')) {
    return { color: '#F59E0B', bg: '#FFFBEB', border: '#FDE68A', text: '#92400E' };
  }
  if (s.includes('not interested') || s.includes('junk') || s.includes('spam')) {
    return { color: '#F43F5E', bg: '#FFF1F2', border: '#FECDD3', text: '#9F1239' };
  }
  if (s.includes('engage') || s.includes('callback') || s.includes('later')) {
    return { color: '#6366F1', bg: '#EEF2FF', border: '#C7D2FE', text: '#3730A3' };
  }
  if (s.includes('process') || s.includes('pipeline') || s.includes('progress')) {
    return { color: '#0D9488', bg: '#F0FDFA', border: '#99F6E4', text: '#115E59' };
  }
  return { color: '#64748B', bg: '#F8FAFC', border: '#E2E8F0', text: '#334155' };
}

function esc(str) {
  if (str === null || str === undefined) return '';
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

function formatDateOnly(value) {
  if (!value) return '—';
  var d = new Date(value);
  return isNaN(d.getTime()) ? value : d.toISOString().split('T')[0];
}

function buildSimplePagination($container, current, last) {
  $container.empty();
  if (!last || last <= 1) return;
  $container.append(`<li class="page-item ${current === 1 ? 'disabled' : ''}"><a class="page-link" href="#" data-page="${Math.max(1, current - 1)}"><i class="bi bi-chevron-left"></i></a></li>`);
  for (let p = Math.max(1, current - 2); p <= Math.min(last, current + 2); p++) {
    $container.append(`<li class="page-item ${p === current ? 'active' : ''}"><a class="page-link" href="#" data-page="${p}">${p}</a></li>`);
  }
  $container.append(`<li class="page-item ${current === last ? 'disabled' : ''}"><a class="page-link" href="#" data-page="${Math.min(last, current + 1)}"><i class="bi bi-chevron-right"></i></a></li>`);
}

function leadgenToggleKpi(kpi) {
  if (currentKpi === kpi && kpi !== 'all') {
    currentKpi = 'all';
  } else {
    currentKpi = kpi;
  }
  $('.lms-kpi-card').removeClass('is-active');
  $(`.lms-kpi-card[data-kpi="${currentKpi}"]`).addClass('is-active');
  loadGenLeads(1);
}

function leadgenToggleFilters() {
  $('#leadgenFilterDrawer').toggleClass('open');
}

function leadgenClearFilters() {
  $('#sales_status, #state, #city, #business_type, #lead_source, #product_type, #leadgenFromDate, #leadgenToDate, #search').val('');
  $('#leadgenFilterCountBadge').hide().text('0');
  currentStatusId = '';
  $('.lms-status-chip').removeClass('active');
  loadGenLeads(1);
}

function leadgenApplyFilters() {
  var count = 0;
  ['sales_status', 'state', 'city', 'business_type', 'lead_source', 'product_type', 'leadgenFromDate', 'leadgenToDate'].forEach(function(id) {
    if ($('#' + id).val()) count++;
  });
  if (count > 0) {
    $('#leadgenFilterCountBadge').show().text(count);
  } else {
    $('#leadgenFilterCountBadge').hide().text('0');
  }
  $('#leadgenFilterDrawer').removeClass('open');
  loadGenLeads(1);
}

function leadgenFilterByStatus(stId) {
  currentStatusId = stId ? String(stId) : '';
  $('#sales_status').val(currentStatusId);
  $('.lms-status-chip').removeClass('active');
  if (currentStatusId) {
    $(`.lms-status-chip[data-status-id="${currentStatusId}"]`).addClass('active');
  }
  loadGenLeads(1);
}

function leadgenSortByStatus(dir) {
  currentSortDir = dir;
  $('#leadgenStatusSortIcon').html(dir === 'asc' ? '<i class="bi bi-sort-alpha-down text-primary"></i>' : '<i class="bi bi-sort-alpha-up text-primary"></i>');
  loadGenLeads(1);
}

function loadSummaryStats() {
  $.get('{{ route("leadgen.my.summary-stats") }}', d => {
    $('#todayFollowups').text(d.today_followups || 0);
    $('#underProcess').text(d.under_process || 0);
    $('#todayCompleted').text(d.today_completed || 0);
    $('#todayPending').text(d.today_pending || 0);
    $('#todayNew').text(d.today_new || 0);
  });
}

function loadStatusCounts() {
  $.get('{{ route("leadgen.my.status-counts") }}', data => {
    allStatusList = data || [];
    var total = 0;
    var chipsHtml = '';
    var colListHtml = '';

    allStatusList.forEach(s => {
      var cnt = Number(s.count || 0);
      total += cnt;
      var meta = getStatusMeta(s.status_name);
      var isAct = (currentStatusId && String(currentStatusId) === String(s.id));

      if (cnt > 0) {
        chipsHtml += `<button type="button" class="lms-status-chip ${isAct ? 'active' : ''}" data-status-id="${s.id}" onclick="leadgenFilterByStatus(${s.id})">`
          + `<span class="st-dot" style="background:${meta.color};"></span>`
          + `<span>${esc(s.status_name)}</span>`
          + `<span class="st-cnt">${cnt}</span>`
          + `</button>`;
      }

      colListHtml += `<li>`
        + `<a class="dropdown-item py-1.5 px-3 d-flex align-items-center justify-content-between ${isAct ? 'fw-bold bg-light' : ''}" href="javascript:void(0)" onclick="leadgenFilterByStatus(${s.id})">`
        + `<span><span class="st-dot me-2" style="background:${meta.color};"></span>${esc(s.status_name)}</span>`
        + `<span class="badge rounded-pill bg-light text-dark border">${cnt}</span>`
        + `</a>`
        + `</li>`;
    });

    $('#totalGenLeads').text(total);
    $('#leadgenColAllCnt').text(total);
    $('#leadgenStatusStrip').html(chipsHtml);
    $('#leadgenColStatusList').html(colListHtml);
  });
}

function loadGenLeads(page = 1) {
  currentPage = page;
  var stVal = currentStatusId || $('#sales_status').val() || '';
  const filters = {
    _token: '{{ csrf_token() }}',
    status_id: stVal,
    city_id: $('#city').val(),
    state_id: $('#state').val(),
    business_type_id: $('#business_type').val(),
    lead_source_id: $('#lead_source').val(),
    products_id: $('#product_type').val(),
    search: $('#search').val(),
    date_from: $('#leadgenFromDate').val(),
    date_to: $('#leadgenToDate').val(),
    kpi: (currentKpi !== 'all') ? currentKpi : '',
    sort_dir: currentSortDir,
    per_page: 15
  };

  $('#sales_table tbody').html('<tr><td colspan="10" class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div> Loading generated leads...</td></tr>');

  $.post('{{ route("leadgen.my.filter") }}?page=' + page, filters, d => {
    let h = '';
    const rows = d.data || [];
    if (rows.length === 0) {
      h = '<tr><td colspan="10" class="text-center py-5 text-muted">No generated leads found.</td></tr>';
    } else {
      rows.forEach(r => {
        let rem = '—';
        if (r.latest_remark) {
          const fullRemark = r.latest_remark.remark || '';
          const shortRemark = fullRemark.length > 30 ? fullRemark.substring(0, 30) + '...' : fullRemark;
          rem = `<a href="javascript:void(0)" class="remark-link" onclick="showRemarksModal(${r.id})" title="${fullRemark.replace(/"/g, '&quot;')}">${esc(shortRemark)}</a>`;
        }

        var stName = r.status?.status_name ?? '—';
        var meta = getStatusMeta(stName);
        var statusBadge = `<a href="javascript:void(0)" class="lms-table-status-pill" style="background:${meta.bg}; color:${meta.text}; border-color:${meta.border};" onclick="leadgenFilterByStatus(${r.status_id || ''})" title="Filter by ${esc(stName)}">`
          + `<span class="st-dot" style="background:${meta.color};"></span>`
          + `<span>${esc(stName)}</span>`
          + `</a>`;

        var prospectName = r.prospectus?.prospectus_name ?? '—';
        var leadName = r.leads_name ?? '—';
        var contactPerson = r.contact_person ?? '—';
        var contactNumber = r.contact_number ?? '—';
        var ownerName = r.user?.name ?? '<span class="text-muted">Not Assigned</span>';
        var srcProd = [r.lead_source?.source_name, r.product?.product_name].filter(Boolean).join(' • ') || '—';
        var ticket = r.ticket_value ? '₹' + Number(r.ticket_value).toLocaleString('en-IN') : '—';
        var nextDate = formatDateOnly(r.next_follow_up_date);

        h += `<tr>`
          + `<td>${statusBadge}</td>`
          + `<td class="fw-semibold">${ownerName}</td>`
          + `<td><div class="fw-semibold">${esc(prospectName)}</div></td>`
          + `<td>${esc(leadName)}</td>`
          + `<td>${esc(contactPerson)}</td>`
          + `<td>${esc(contactNumber)}</td>`
          + `<td>${rem}</td>`
          + `<td class="small text-muted">${nextDate}</td>`
          + `<td class="small text-muted">${esc(srcProd)}</td>`
          + `<td class="fw-semibold">${ticket}</td>`
          + `</tr>`;
      });
    }

    $('#sales_table tbody').html(h);
    buildSimplePagination($('#paginationLinks'), d.current_page, d.last_page);
    $('#leadgenRangeInfo').text(`Showing ${d.from || 0}–${d.to || 0} of ${d.total || 0} leads`);
  }).fail(() => {
    $('#sales_table tbody').html('<tr><td colspan="10" class="text-center py-4 text-danger">Failed to load leads.</td></tr>');
  });
}

function submitLead(e) {
  e.preventDefault();
  if (!$('#add_lead_assign_to').val()) { toast('Please select an executive to assign the lead.', 'error'); return; }
  if (!$('#add_lead_sales_status').val()) { toast('Please select a lead status.', 'error'); return; }

  const btn = $('#leadgenSubmitLeadBtn');
  btn.prop('disabled', true).html('<i class="bi bi-arrow-repeat spin"></i> Saving...');

  const data = {
    _token: '{{ csrf_token() }}',
    prospectus_id: $('#add_lead_prospectus').val(),
    leads_name: $('#add_lead_leadsName').val(),
    contact_person: $('#add_lead_contactPerson').val(),
    contact_number: $('#add_lead_contactNumber').val(),
    status_id: $('#add_lead_sales_status').val(),
    email: $('#add_lead_email').val(),
    next_follow_up_date: $('#add_lead_next_follow_up').val(),
    business_type_id: $('#add_lead_business_type').val(),
    lead_source_id: $('#add_lead_lead_source').val(),
    products_id: $('#add_lead_product_type').val(),
    user_id: $('#add_lead_assign_to').val(),
    ticket_value: $('#add_lead_ticket_value').val() || 0,
    remark: $('#add_lead_remark').val()
  };

  $.post('/savelead', data).done(() => {
    bootstrap.Modal.getInstance(document.getElementById('addLeadModal')).hide();
    $('#addLeadForm')[0].reset();
    toast('New generated lead added successfully!');
    loadGenLeads(1);
    loadSummaryStats();
    loadStatusCounts();
  }).fail(xhr => {
    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to save lead.';
    toast(msg, 'error');
  }).always(() => {
    btn.prop('disabled', false).html('<i class="bi bi-check2"></i> Submit Lead');
  });
}

function openProspectusModal() {
  $('#addLeadModal .blur-target').addClass('blur-active');
  var m = bootstrap.Modal.getOrCreateInstance(document.getElementById('addProspectusModal'));
  m.show();
}

$(document).on('hidden.bs.modal', '#addProspectusModal', function () {
  $('#addLeadModal .blur-target').removeClass('blur-active');
  if ($('#addLeadModal').hasClass('show')) {
    $('body').addClass('modal-open');
  }
});

function submitProspect(e) {
  e.preventDefault();
  const btn = $('#modalSaveProspectBtn');
  btn.prop('disabled', true);
  const data = {
    _token: '{{ csrf_token() }}',
    prospectus_name: $('#modalnewProspectusName').val(),
    contact_person: $('#modal_contact_person').val(),
    contact_number: $('#modal_contact_number').val(),
    email: $('#modal_email').val(),
    state_id: $('#modal_state').val(),
    city_id: $('#modal_city').val()
  };

  $.post('/prospectus', data).done(res => {
    toast('Prospect created successfully!');
    bootstrap.Modal.getInstance(document.getElementById('addProspectusModal')).hide();
    $('#addProspectusForm')[0].reset();
    var newId = (res && res.data && res.data.id) ? res.data.id : (res && res.id ? res.id : null);
    fetchProspectuses(newId);
  }).fail(xhr => {
    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to save prospect.';
    toast(msg, 'error');
  }).always(() => {
    btn.prop('disabled', false);
  });
}

function fetchProspectuses(selectedId) {
  $.get('{{ route("getProspectus") }}', data => {
    var opts = '<option value="">Select Prospect</option>';
    (data || []).forEach(p => {
      var sel = (selectedId && String(selectedId) === String(p.id)) ? ' selected' : '';
      opts += `<option value="${p.id}"${sel}>${esc(p.prospectus_name)}</option>`;
    });
    $('#add_lead_prospectus').html(opts);
    if (selectedId) $('#add_lead_prospectus').trigger('change');
  });
}

$(document).ready(() => {
  loadSummaryStats();
  loadStatusCounts();
  loadGenLeads(1);

  // Initialize status column filter dropdown with fixed Popper strategy
  var stBtn = document.getElementById('leadgenStatusFilterBtn');
  if (stBtn && typeof bootstrap !== 'undefined' && bootstrap.Dropdown) {
    new bootstrap.Dropdown(stBtn, {
      popperConfig: function (defaultConfig) {
        return Object.assign({}, defaultConfig, {
          strategy: 'fixed',
          placement: 'bottom-start'
        });
      }
    });
  }

  // Load team members for assign to select
  $.get('{{ route("leadgen.my.team-members") }}', d => {
    let uo = '<option value="">Select Executive</option>';
    (d || []).forEach(u => uo += `<option value="${u.id}">${esc(u.name)}</option>`);
    $('#add_lead_assign_to').html(uo);
  });

  // Debounced search
  var searchTimer;
  $('#search').on('input', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => loadGenLeads(1), 300);
  });

  $(document).on('click', '#paginationLinks .page-link', function(e) {
    e.preventDefault();
    var p = $(this).data('page');
    if (p) loadGenLeads(p);
  });

  // Prospect auto-fill
  $(document).on('change', '#add_lead_prospectus', function() {
    let id = $(this).val();
    if (id) {
      $.get('/fillprospectus/' + id, function(data) {
        if (!data) return;
        if (data.contact_person) $('#add_lead_contactPerson').val(data.contact_person);
        if (data.contact_number) $('#add_lead_contactNumber').val(data.contact_number);
        if (data.prospectus_name && !$('#add_lead_leadsName').val()) $('#add_lead_leadsName').val(data.prospectus_name);
        if (data.email) $('#add_lead_email').val(data.email);
        if (data.business_type_id) $('#add_lead_business_type').val(data.business_type_id);
      });
    }
  });

  // Populate options
  $.get("{{ route('getStatuses') }}", d => {
    let h = '<option value="">All Statuses</option>';
    (d || []).forEach(s => h += `<option value="${s.id}">${esc(s.status_name)}</option>`);
    $('#sales_status, #add_lead_sales_status').html(h);
  });

  $.get("{{ route('state') }}", d => {
    let h = '<option value="">All States</option>';
    Object.entries(d || {}).forEach(([id, n]) => h += `<option value="${id}">${esc(n)}</option>`);
    $('#state, #modal_state').html(h);
  });

  $.get("{{ route('getbusiness') }}", d => {
    let h = '<option value="">All Business Types</option>';
    (d || []).forEach(b => h += `<option value="${b.id}">${esc(b.business_name)}</option>`);
    $('#business_type, #add_lead_business_type').html(h);
  });

  $.get("{{ route('getsource') }}", d => {
    let h = '<option value="">All Sources</option>';
    (d || []).forEach(s => h += `<option value="${s.id}">${esc(s.source_name)}</option>`);
    $('#lead_source, #add_lead_lead_source').html(h);
  });

  $.get("{{ route('getproduct') }}", d => {
    let h = '<option value="">All Products</option>';
    (d || []).forEach(p => h += `<option value="${p.id}">${esc(p.product_name)}</option>`);
    $('#product_type, #add_lead_product_type').html(h);
  });

  fetchProspectuses();

  $('#state').on('change', function() {
    var sid = $(this).val();
    if (!sid) { $('#city').html('<option value="">All Cities</option>'); return; }
    $.get(`/city/${sid}`, d => {
      let h = '<option value="">All Cities</option>';
      Object.entries(d || {}).forEach(([id, n]) => h += `<option value="${id}">${esc(n)}</option>`);
      $('#city').html(h);
    });
  });

  $('#modal_state').on('change', function() {
    var sid = $(this).val();
    if (!sid) { $('#modal_city').html('<option value="">Select City</option>'); return; }
    $.get(`/city/${sid}`, d => {
      let h = '<option value="">Select City</option>';
      Object.entries(d || {}).forEach(([id, n]) => h += `<option value="${id}">${esc(n)}</option>`);
      $('#modal_city').html(h);
    });
  });
});
</script>
@endpush
