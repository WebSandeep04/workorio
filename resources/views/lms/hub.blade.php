@extends('layouts.app')

@section('title', 'LMS — Lead Management Hub')
@section('page_title', 'LMS')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/hostinger-ui.css') }}?v={{ file_exists(public_path('css/hostinger-ui.css')) ? filemtime(public_path('css/hostinger-ui.css')) : '1' }}">
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
@endpush

@section('content')
<div class="container-fluid lms-hub-wrap p-0">

  <!-- Top Workspace Header + Main Tabs -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #64748B; font-size: 12px; font-weight: 600;">LMS Workspace</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Lead Management</span>
        <span>Workspace</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Manage leads, follow-ups, external inquiries, quotations &amp; payments from one place.</p>
    </div>

    <div class="lms-ws-tabs" role="tablist" aria-label="LMS Workspace Tabs">
      <button type="button" class="lms-ws-tab {{ $initialTab === 'leads' ? 'active' : '' }}" data-tab="leads" onclick="lmsSwitchTab('leads')">
        <i class="bi bi-funnel-fill"></i>
        <span>Leads</span>
        <span class="tab-badge" id="tabBadgeLeads">0</span>
      </button>

      @if($caps['external'] || $caps['external_junk'])
      <button type="button" class="lms-ws-tab {{ $initialTab === 'external' ? 'active' : '' }}" data-tab="external" onclick="lmsSwitchTab('external')">
        <i class="bi bi-bag-fill"></i>
        <span>External Leads</span>
        <span class="tab-badge" id="tabBadgeExternal" style="display:none;">0</span>
      </button>
      @endif

      @if($caps['quotation'])
      <button type="button" class="lms-ws-tab {{ $initialTab === 'quotations' ? 'active' : '' }}" data-tab="quotations" onclick="lmsSwitchTab('quotations')">
        <i class="bi bi-file-earmark-text-fill"></i>
        <span>Quotations</span>
        <span class="tab-badge" id="tabBadgeQuotations" style="display:none;">0</span>
      </button>
      @endif

      @if($caps['payment'])
      <button type="button" class="lms-ws-tab {{ $initialTab === 'payments' ? 'active' : '' }}" data-tab="payments" onclick="lmsSwitchTab('payments')">
        <i class="bi bi-cash-coin"></i>
        <span>Payment Followup</span>
      </button>
      @endif
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- TAB 1: UNIFIED LEADS (All Data + My + Team + Assigned + Follow Up)    -->
  <!-- ===================================================================== -->
  <div class="lms-tab-pane {{ $initialTab === 'leads' ? 'active' : '' }}" id="lms-pane-leads">

    <!-- 1. Clickable KPI Cards (In-Place Filtering — No Page Reload!) -->
    <div class="lms-kpi-grid">
      <button type="button" class="lms-kpi-card" data-kpi="today_followups" onclick="lmsToggleKpi('today_followups')">
        <div class="lms-kpi-top">
          <span class="lms-kpi-label">Today's Followups</span>
          <span class="sc-icon c-amber"><i class="bi bi-telephone"></i></span>
        </div>
        <div class="lms-kpi-val" id="kpiTodayFollowups">0</div>
        <div class="lms-kpi-foot">
          <span class="sc-pill p-amber">Scheduled</span>
          <span class="sc-arrow">→</span>
        </div>
      </button>

      <button type="button" class="lms-kpi-card" data-kpi="under_process" onclick="lmsToggleKpi('under_process')">
        <div class="lms-kpi-top">
          <span class="lms-kpi-label">Under Process</span>
          <span class="sc-icon c-emerald"><i class="bi bi-activity"></i></span>
        </div>
        <div class="lms-kpi-val" id="kpiUnderProcess">0</div>
        <div class="lms-kpi-foot">
          <span class="sc-pill p-emerald">In Pipeline</span>
          <span class="sc-arrow">→</span>
        </div>
      </button>

      <button type="button" class="lms-kpi-card" data-kpi="today_completed" onclick="lmsToggleKpi('today_completed')">
        <div class="lms-kpi-top">
          <span class="lms-kpi-label">Today Completed</span>
          <span class="sc-icon c-blue"><i class="bi bi-check2-circle"></i></span>
        </div>
        <div class="lms-kpi-val" id="kpiTodayCompleted">0</div>
        <div class="lms-kpi-foot">
          <span class="sc-pill p-blue">Done Today</span>
          <span class="sc-arrow">→</span>
        </div>
      </button>

      <button type="button" class="lms-kpi-card" data-kpi="today_pending" onclick="lmsToggleKpi('today_pending')">
        <div class="lms-kpi-top">
          <span class="lms-kpi-label">Today Pending</span>
          <span class="sc-icon c-violet"><i class="bi bi-calendar-event"></i></span>
        </div>
        <div class="lms-kpi-val" id="kpiTodayPending">0</div>
        <div class="lms-kpi-foot">
          <span class="sc-pill p-violet">Action Due</span>
          <span class="sc-arrow">→</span>
        </div>
      </button>

      <button type="button" class="lms-kpi-card" data-kpi="today_new" onclick="lmsToggleKpi('today_new')">
        <div class="lms-kpi-top">
          <span class="lms-kpi-label">Today New</span>
          <span class="sc-icon c-rose"><i class="bi bi-person-plus"></i></span>
        </div>
        <div class="lms-kpi-val" id="kpiTodayNew">0</div>
        <div class="lms-kpi-foot">
          <span class="sc-pill p-rose">Fresh</span>
          <span class="sc-arrow">→</span>
        </div>
      </button>

      <button type="button" class="lms-kpi-card is-active" data-kpi="all" onclick="lmsToggleKpi('all')">
        <div class="lms-kpi-top">
          <span class="lms-kpi-label">Total Leads</span>
          <span class="sc-icon c-indigo"><i class="bi bi-funnel"></i></span>
        </div>
        <div class="lms-kpi-val" id="kpiTotalLeads">0</div>
        <div class="lms-kpi-foot">
          <span class="sc-pill p-indigo">All Scope</span>
          <span class="sc-arrow">→</span>
        </div>
      </button>
    </div>

    <!-- 2. Clickable Status Chips Strip -->
    <div class="lms-status-strip" id="lmsStatusStrip"></div>

    <!-- 3. Scope Switcher (All Data, My Leads...) + Filter & Add Lead Buttons -->
    <div class="lms-sub-bar">
      <div class="lms-scope-pills" role="group" aria-label="Lead Scope">
        @if($caps['all'])
        <button type="button" class="lms-scope-pill {{ $initialScope === 'all' ? 'active' : '' }}" data-scope="all" onclick="lmsSwitchScope('all')">All Data</button>
        @endif
        @if($caps['my'])
        <button type="button" class="lms-scope-pill {{ $initialScope === 'my' ? 'active' : '' }}" data-scope="my" onclick="lmsSwitchScope('my')">My Leads</button>
        @endif
        @if(!empty($caps['leadgen']))
        <button type="button" class="lms-scope-pill {{ $initialScope === 'leadgen' ? 'active' : '' }}" data-scope="leadgen" onclick="lmsSwitchScope('leadgen')">Gen Leads</button>
        @endif
        @if($caps['team'])
        <button type="button" class="lms-scope-pill {{ $initialScope === 'team' ? 'active' : '' }}" data-scope="team" onclick="lmsSwitchScope('team')">Team Leads</button>
        @endif
        @if($caps['assigned'])
        <button type="button" class="lms-scope-pill {{ $initialScope === 'assigned' ? 'active' : '' }}" data-scope="assigned" onclick="lmsSwitchScope('assigned')">Assigned</button>
        @endif
      </div>

      <div class="d-flex align-items-center gap-2 flex-wrap">
        <button type="button" class="lms-btn-outline" id="lmsFilterToggleBtn" onclick="lmsToggleFilters()">
          <i class="bi bi-sliders"></i>
          <span>Filters</span>
          <span class="badge rounded-pill bg-primary" id="lmsFilterCountBadge" style="display:none;">0</span>
        </button>
        <button type="button" class="lms-btn-gradient" data-bs-toggle="modal" data-bs-target="#lmsAddLeadModal">
          <i class="bi bi-plus-lg"></i>
          <span>Add Lead</span>
        </button>
      </div>
    </div>

    <!-- 4. Collapsible Advanced Filter Drawer (Opens right below Filter button) -->
    <div class="lms-filter-drawer" id="lmsFilterDrawer">
      <div class="lms-filter-grid">
        <div>
          <label class="form-label-modern">Status</label>
          <select id="lmsFStatus" class="form-select form-control-modern">
            <option value="">All Statuses</option>
          </select>
        </div>
        <div>
          <label class="form-label-modern">Executive / Owner</label>
          <select id="lmsFUser" class="form-select form-control-modern">
            <option value="">All Executives</option>
          </select>
        </div>
        <div>
          <label class="form-label-modern">Lead Source</label>
          <select id="lmsFSource" class="form-select form-control-modern">
            <option value="">All Sources</option>
          </select>
        </div>
        <div>
          <label class="form-label-modern">Product</label>
          <select id="lmsFProduct" class="form-select form-control-modern">
            <option value="">All Products</option>
          </select>
        </div>
        <div>
          <label class="form-label-modern">State</label>
          <select id="lmsFState" class="form-select form-control-modern">
            <option value="">All States</option>
          </select>
        </div>
        <div>
          <label class="form-label-modern">City</label>
          <select id="lmsFCity" class="form-select form-control-modern">
            <option value="">All Cities</option>
          </select>
        </div>
        <div>
          <label class="form-label-modern">Follow-up From</label>
          <input type="date" id="lmsFFrom" class="form-control form-control-modern">
        </div>
        <div>
          <label class="form-label-modern">Follow-up To</label>
          <input type="date" id="lmsFTo" class="form-control form-control-modern">
        </div>
      </div>
      <div class="d-flex justify-content-end gap-2 mt-3">
        <button type="button" class="lms-btn-outline" style="height:34px;" onclick="lmsClearAllFilters()">Reset All</button>
        <button type="button" class="lms-btn-gradient" style="height:34px;" onclick="lmsApplyFilters()">Apply Filters</button>
      </div>
    </div>

    <!-- Search Bar + Active Filter Chips -->
    <div class="lms-toolbar">
      <div class="table-search-field">
        <i class="bi bi-search"></i>
        <input type="text" id="lmsLeadSearch" placeholder="Search leads, prospect, contact person, phone, email..." autocomplete="off">
      </div>
    </div>

    <div class="lms-active-chips" id="lmsActiveChips" style="display:none;"></div>

    <!-- Bulk Reassign Bar -->
    @if($caps['can_reassign'])
    <div class="lms-bulk-bar" id="lmsBulkBar">
      <div class="d-flex align-items-center gap-2">
        <strong style="font-size:13px; color:#1D74F9;"><span id="lmsSelectedCount">0</span> lead(s) selected</strong>
        <button type="button" class="btn btn-sm btn-link text-decoration-none p-0 ms-2" onclick="lmsClearSelection()">Clear</button>
      </div>
      <div class="d-flex align-items-center gap-2">
        <select id="lmsBulkUserSelect" class="form-select form-select-sm" style="min-width:190px; border-radius:8px;">
          <option value="">Assign selected to...</option>
        </select>
        <button type="button" class="lms-btn-gradient" style="height:32px; padding:0 14px; font-size:12.5px;" onclick="lmsExecuteBulkAssign()">
          <i class="bi bi-person-check"></i> Assign
        </button>
      </div>
    </div>
    @endif

    <!-- Unified Leads Table -->
    <div class="lms-table-wrap">
      <div class="table-responsive" data-nx-top-scroll="1">
        <table class="table align-middle" id="lmsLeadsTable">
          <thead>
            <tr>
              @if($caps['can_reassign'])
              <th style="width:38px;"><input type="checkbox" id="lmsSelectAll" onclick="lmsToggleSelectAll(this)"></th>
              @endif
              <th style="min-width:145px;">
                <div class="dropdown d-inline-block lms-status-col-dropdown">
                  <button type="button" class="lms-col-filter-btn" id="lmsStatusFilterBtn" data-bs-toggle="dropdown" data-bs-auto-close="true" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" title="Filter &amp; Arrange by Status">
                    <span>STATUS</span>
                    <span class="lms-col-sort-icon" id="statusSortIcon">
                      <i class="bi bi-chevron-down"></i>
                    </span>
                  </button>
                  <ul class="dropdown-menu shadow-lg lms-col-filter-menu" aria-labelledby="lmsStatusFilterBtn" style="min-width:235px; font-size:12.5px;">
                    <!-- 1. Filter by Status (Top Priority) -->
                    <li class="dropdown-header text-uppercase fw-bold text-muted py-1 px-3" style="font-size:11px;">Filter by Status</li>
                    <li>
                      <a class="dropdown-item py-1.5 px-3 d-flex align-items-center justify-content-between" href="javascript:void(0)" onclick="lmsFilterByStatusChip('')">
                        <span><span class="st-dot bg-secondary me-2"></span>All Statuses</span>
                        <span class="badge rounded-pill bg-light text-dark border" id="colStatusAllCnt">0</span>
                      </a>
                    </li>
                    <div id="colStatusFilterList"></div>

                    <!-- Divider -->
                    <li><hr class="dropdown-divider my-1"></li>

                    <!-- 2. Arrange / Group (A to Z) at Bottom -->
                    <li class="dropdown-header text-uppercase fw-bold text-muted py-1 px-3" style="font-size:11px;">Arrange / Group Leads</li>
                    <li>
                      <a class="dropdown-item py-1.5 px-3 d-flex align-items-center gap-2" href="javascript:void(0)" onclick="lmsSortByStatus('asc')">
                        <i class="bi bi-sort-alpha-down text-primary fs-6"></i> Group Status (A → Z)
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item py-1.5 px-3 d-flex align-items-center gap-2" href="javascript:void(0)" onclick="lmsSortByStatus('desc')">
                        <i class="bi bi-sort-alpha-up text-primary fs-6"></i> Group Status (Z → A)
                      </a>
                    </li>
                  </ul>
                </div>
              </th>
              <th>Prospect / Lead</th>
              <th>Latest Remark</th>
              <th>Next Followup</th>
              <th>Contact</th>
              <th>Owner</th>
              <th>Source / Product</th>
              <th>Ticket</th>
              <th style="text-align:right;">Quick Actions</th>
            </tr>
          </thead>
          <tbody id="lmsLeadsBody">
            <tr><td colspan="10" class="text-center py-4 text-muted">Loading leads...</td></tr>
          </tbody>
        </table>
      </div>
      <div class="lms-table-foot">
        <div class="text-muted small" id="lmsLeadsMeta">Showing 0 leads</div>
        <nav><ul class="pagination pagination-sm mb-0" id="lmsLeadsPagination"></ul></nav>
      </div>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- TAB 2: EXTERNAL LEADS (Active + Junk Toggle + Manage Lead Forms)      -->
  <!-- ===================================================================== -->
  @if($caps['external'] || $caps['external_junk'])
  <div class="lms-tab-pane {{ $initialTab === 'external' ? 'active' : '' }}" id="lms-pane-external">
    <div class="lms-sub-bar">
      <div class="lms-scope-pills">
        @if($caps['external'])
        <button type="button" class="lms-scope-pill active" data-ext-mode="active" onclick="lmsSwitchExtMode('active')">Active Inquiries</button>
        @endif
        @if($caps['external_junk'])
        <button type="button" class="lms-scope-pill {{ !$caps['external'] ? 'active' : '' }}" data-ext-mode="junk" onclick="lmsSwitchExtMode('junk')">Junk Leads</button>
        @endif
      </div>

      <div class="d-flex align-items-center gap-2 flex-wrap">
        <button type="button" class="lms-btn-outline" onclick="lmsCopyWebhook()" title="Copy IndiaMART Webhook URL">
          <i class="bi bi-link-45deg"></i>
          <span>Webhook URL</span>
        </button>
        @if($caps['leadform'])
        <a href="{{ route('formbuilder.index') }}" class="lms-btn-gradient">
          <i class="bi bi-ui-checks-grid"></i>
          <span>Manage Lead Forms</span>
        </a>
        @endif
      </div>
    </div>

    <div class="lms-toolbar">
      <div class="table-search-field">
        <i class="bi bi-search"></i>
        <input type="text" id="lmsExtSearch" placeholder="Search sender, mobile, email, company, product..." autocomplete="off">
      </div>
      <button type="button" class="lms-btn-outline" onclick="lmsLoadExternal(1)">
        <i class="bi bi-arrow-clockwise"></i> Refresh
      </button>
    </div>

    <div class="lms-table-wrap">
      <div class="table-responsive" data-nx-top-scroll="1">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>Query Time</th>
              <th>Sender / Company</th>
              <th>Contact</th>
              <th>Product / Subject</th>
              <th>Remark / Reason</th>
              <th>City</th>
              <th style="text-align:right;">Actions</th>
            </tr>
          </thead>
          <tbody id="lmsExtBody">
            <tr><td colspan="7" class="text-center py-4 text-muted">Click External Leads tab to load...</td></tr>
          </tbody>
        </table>
      </div>
      <div class="lms-table-foot">
        <div class="text-muted small" id="lmsExtMeta">Showing 0 inquiries</div>
        <nav><ul class="pagination pagination-sm mb-0" id="lmsExtPagination"></ul></nav>
      </div>
    </div>
  </div>
  @endif

  <!-- ===================================================================== -->
  <!-- TAB 3: QUOTATIONS                                                     -->
  <!-- ===================================================================== -->
  @if($caps['quotation'])
  <div class="lms-tab-pane {{ $initialTab === 'quotations' ? 'active' : '' }}" id="lms-pane-quotations">
    <div class="lms-kpi-grid cols-3 mb-3">
      <div class="lms-kpi-card" style="cursor:default;">
        <div class="lms-kpi-top">
          <span class="lms-kpi-label">Total Quotations</span>
          <span class="sc-icon c-indigo"><i class="bi bi-file-earmark-text"></i></span>
        </div>
        <div class="lms-kpi-val" id="lmsQuoteTotalCount">0</div>
      </div>
      <div class="lms-kpi-card" style="cursor:default;">
        <div class="lms-kpi-top">
          <span class="lms-kpi-label">Overall Value</span>
          <span class="sc-icon c-emerald"><i class="bi bi-currency-rupee"></i></span>
        </div>
        <div class="lms-kpi-val" id="lmsQuoteTotalVal">₹0</div>
      </div>
      <div class="lms-kpi-card" style="cursor:default;">
        <div class="lms-kpi-top">
          <span class="lms-kpi-label">This Page</span>
          <span class="sc-icon c-amber"><i class="bi bi-calendar3"></i></span>
        </div>
        <div class="lms-kpi-val" id="lmsQuotePageCount">0</div>
      </div>
    </div>

    <div class="lms-toolbar">
      <div class="table-search-field">
        <i class="bi bi-search"></i>
        <input type="text" id="lmsQuoteSearch" placeholder="Search quotation number, customer, prospect, executive..." autocomplete="off">
      </div>
      <button type="button" class="lms-btn-gradient" onclick="openCreateQuotationModal()">
        <i class="bi bi-plus-lg"></i>
        <span>Add Quotation</span>
      </button>
    </div>

    <div class="lms-table-wrap">
      <div class="table-responsive" data-nx-top-scroll="1">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>Quotation #</th>
              <th>Customer / Prospect</th>
              <th>Executive</th>
              <th>Amount</th>
              <th>Version</th>
              <th>Date</th>
              <th style="text-align:right;">Actions</th>
            </tr>
          </thead>
          <tbody id="lmsQuoteBody">
            <tr><td colspan="7" class="text-center py-4 text-muted">Loading quotations...</td></tr>
          </tbody>
        </table>
      </div>
      <div class="lms-table-foot">
        <div class="text-muted small" id="lmsQuoteMeta">Showing 0 quotations</div>
        <nav><ul class="pagination pagination-sm mb-0" id="lmsQuotePagination"></ul></nav>
      </div>
    </div>
  </div>
  @endif

  <!-- ===================================================================== -->
  <!-- TAB 4: PAYMENT FOLLOWUP                                               -->
  <!-- ===================================================================== -->
  @if($caps['payment'])
  <div class="lms-tab-pane {{ $initialTab === 'payments' ? 'active' : '' }}" id="lms-pane-payments">
    <div class="lms-kpi-grid cols-3 mb-3">
      <div class="lms-kpi-card" style="cursor:default;">
        <div class="lms-kpi-top">
          <span class="lms-kpi-label">Total Invoices</span>
          <span class="sc-icon c-blue"><i class="bi bi-receipt"></i></span>
        </div>
        <div class="lms-kpi-val" id="lmsPayTotalInv">0</div>
      </div>
      <div class="lms-kpi-card" style="cursor:default;">
        <div class="lms-kpi-top">
          <span class="lms-kpi-label">Pending Invoices</span>
          <span class="sc-icon c-amber"><i class="bi bi-hourglass-split"></i></span>
        </div>
        <div class="lms-kpi-val" id="lmsPayPendingInv">0</div>
      </div>
      <div class="lms-kpi-card" style="cursor:default;">
        <div class="lms-kpi-top">
          <span class="lms-kpi-label">Paid Invoices</span>
          <span class="sc-icon c-emerald"><i class="bi bi-check2-all"></i></span>
        </div>
        <div class="lms-kpi-val" id="lmsPayPaidInv">0</div>
      </div>
    </div>

    <div class="lms-toolbar">
      <div class="table-search-field">
        <i class="bi bi-search"></i>
        <input type="text" id="lmsPaySearch" placeholder="Search customer, company, email, phone..." autocomplete="off">
      </div>
      <button type="button" class="lms-btn-gradient" data-bs-toggle="modal" data-bs-target="#addInvoiceModal">
        <i class="bi bi-plus-lg"></i>
        <span>Add Invoice</span>
      </button>
    </div>

    <div class="lms-table-wrap">
      <div class="table-responsive" data-nx-top-scroll="1">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>Next Payment Date</th>
              <th>Customer / Company</th>
              <th>Contact</th>
              <th>Total Invoices</th>
              <th style="text-align:right;">Action</th>
            </tr>
          </thead>
          <tbody id="lmsPayBody">
            <tr><td colspan="5" class="text-center py-4 text-muted">Loading payment followups...</td></tr>
          </tbody>
        </table>
      </div>
      <div class="lms-table-foot">
        <div class="text-muted small" id="lmsPayMeta">Showing 0 customers</div>
        <nav><ul class="pagination pagination-sm mb-0" id="lmsPayPagination"></ul></nav>
      </div>
    </div>
  </div>
  @endif

</div>

<!-- ======================================================================= -->
<!-- RIGHT-SIDE LEAD ACTION DRAWER (Follow-up, Status, History, Quote)       -->
<!-- ======================================================================= -->
<div class="lms-drawer-backdrop" id="lmsDrawerBackdrop" onclick="lmsCloseDrawer()"></div>
<aside class="lms-lead-drawer" id="lmsLeadDrawer" aria-hidden="true">
  <div class="lms-drawer-head">
    <div>
      <h5 id="drawerLeadTitle">Lead Details</h5>
      <div class="lms-drawer-sub" id="drawerLeadSub">Loading...</div>
    </div>
    <button type="button" class="lms-drawer-close" onclick="lmsCloseDrawer()" aria-label="Close drawer">
      <i class="bi bi-x-lg"></i>
    </button>
  </div>
  <div class="lms-drawer-body">
    <div class="lms-drawer-quick-contacts" id="drawerQuickContacts"></div>

    <!-- Quick Follow-up & Status Update Card -->
    <div class="lms-drawer-card">
      <div class="lms-drawer-card-title">
        <span><i class="bi bi-lightning-charge-fill text-primary me-1"></i> Quick Follow-up &amp; Status</span>
        <span id="drawerOwnerBadge" class="badge bg-light text-dark border"></span>
      </div>
      <form id="lmsQuickFollowupForm" onsubmit="lmsSaveQuickFollowup(event)">
        <input type="hidden" id="drawerLeadId">
        <div class="row g-2 mb-2">
          <div class="col-6">
            <label class="form-label-modern">Status <span class="text-danger">*</span></label>
            <select id="drawerStatusId" class="form-select form-control-modern" required></select>
          </div>
          <div class="col-6">
            <label class="form-label-modern">Next Follow-up Date</label>
            <input type="date" id="drawerNextDate" class="form-control form-control-modern">
          </div>
        </div>
        <div class="row g-2 mb-2">
          <div class="col-6">
            <label class="form-label-modern">Ticket Value (₹)</label>
            <input type="number" id="drawerTicketVal" class="form-control form-control-modern" placeholder="0">
          </div>
          @if($caps['can_reassign'])
          <div class="col-6">
            <label class="form-label-modern">Reassign Owner</label>
            <select id="drawerReassignUser" class="form-select form-control-modern" onchange="lmsDrawerReassign()">
              <option value="">Keep Current</option>
            </select>
          </div>
          @endif
        </div>
        <div class="mb-2">
          <label class="form-label-modern">New Remark / Call Note <span class="text-danger">*</span></label>
          <textarea id="drawerRemarkText" class="form-control form-control-modern" rows="3" style="height:auto !important;" placeholder="Type conversation summary or next step..." required></textarea>
        </div>
        <div class="d-flex align-items-center justify-content-between gap-2 mt-2">
          <button type="button" id="drawerCreateQuoteBtn" class="lms-btn-outline" style="height:36px; font-size:12.5px;" onclick="lmsDrawerCreateQuote(event)">
            <i class="bi bi-file-earmark-plus"></i> Create Quote
          </button>
          <button type="submit" class="lms-btn-gradient" id="drawerSaveBtn" style="height:36px; font-size:13px;">
            <i class="bi bi-check2"></i> Save Follow-up
          </button>
        </div>
      </form>
    </div>

    <!-- Linked Quotations (if any) -->
    <div class="lms-drawer-card" id="drawerQuotesCard" style="display:none;">
      <div class="lms-drawer-card-title">
        <span><i class="bi bi-file-text text-primary me-1"></i> Linked Quotations</span>
      </div>
      <div id="drawerQuotesList"></div>
    </div>

    <!-- Remark History Timeline -->
    <div class="lms-drawer-card">
      <div class="lms-drawer-card-title">
        <span><i class="bi bi-clock-history text-primary me-1"></i> Remark History</span>
        <span class="text-muted" id="drawerRemarksCount">0</span>
      </div>
      <div class="lms-timeline" id="drawerTimeline"></div>
    </div>
  </div>
</aside>

<!-- ======================================================================= -->
<!-- ADD LEAD MODAL                                                          -->
<!-- ======================================================================= -->
<div class="modal fade lms-glass-modal" id="lmsAddLeadModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width:980px;">
    <div class="modal-content blur-target">
      <div class="modal-header">
        <h5 class="modal-title">
          <span class="lms-modal-badge"><i class="bi bi-person-plus-fill"></i></span>
          <span>Add New Lead</span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="lmsAddLeadForm" onsubmit="lmsSubmitAddLead(event)">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label-modern">Prospect <span class="text-danger">*</span></label>
              <div class="d-flex gap-2">
                <select class="form-select form-control-modern" id="addLeadProspectus" name="prospectus" required>
                  <option value="">Select Prospect</option>
                </select>
                <button type="button" class="lms-add-prospect-btn" onclick="lmsOpenProspectusModal()" title="Add New Prospect">
                  <i class="bi bi-plus-lg"></i>
                </button>
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Lead Name</label>
              <input type="text" class="form-control form-control-modern" id="addLeadName" name="leads_name" placeholder="Lead title">
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Contact Person</label>
              <input type="text" class="form-control form-control-modern" id="addLeadContactPerson" name="contact_person" placeholder="Contact name">
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Contact Number</label>
              <input type="tel" class="form-control form-control-modern" id="addLeadContactNumber" name="contact_number" placeholder="Phone number">
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Email</label>
              <input type="email" class="form-control form-control-modern" id="addLeadEmail" name="email" placeholder="Email address">
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Status <span class="text-danger">*</span></label>
              <select class="form-select form-control-modern" id="addLeadStatus" name="sales_status" required>
                <option value="">Select Status</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Lead Source</label>
              <select class="form-select form-control-modern" id="addLeadSource" name="lead_source">
                <option value="">Select Source</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Product</label>
              <select class="form-select form-control-modern" id="addLeadProduct" name="product_type">
                <option value="">Select Product</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Next Follow-up Date</label>
              <input type="date" class="form-control form-control-modern" id="addLeadNextDate" name="next_follow_up_date">
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Ticket Value (₹)</label>
              <input type="number" class="form-control form-control-modern" id="addLeadTicket" name="ticket_value" placeholder="0">
            </div>
            <div class="col-md-8">
              <label class="form-label-modern">Initial Remark <span class="text-danger">*</span></label>
              <input type="text" class="form-control form-control-modern" id="addLeadRemark" name="remark" placeholder="Initial note / requirement" required>
            </div>
          </div>
          <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top border-light-subtle">
            <button type="button" class="lms-btn-outline" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="lms-btn-gradient" id="lmsAddLeadSubmitBtn">
              <i class="bi bi-check2"></i> Save Lead
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Add Prospectus Mini Modal (Nested with Glossy Glass & Blur) -->
<div class="modal fade lms-glass-modal lms-nested-modal" id="lmsAddProspectusModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered" style="max-width:540px;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <span class="lms-modal-badge is-purple"><i class="bi bi-building-add"></i></span>
          <span>Add New Prospect</span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="lmsAddProspectusForm" onsubmit="lmsSubmitProspectus(event)">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label-modern">Prospect / Company Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control form-control-modern" name="prospectus_name" placeholder="Company or Business Name" required>
            </div>
            <div class="col-md-6">
              <label class="form-label-modern">Contact Person</label>
              <input type="text" class="form-control form-control-modern" name="contact_person" placeholder="Person name">
            </div>
            <div class="col-md-6">
              <label class="form-label-modern">Contact Number</label>
              <input type="tel" class="form-control form-control-modern" name="contact_number" placeholder="Phone number">
            </div>
            <div class="col-12">
              <label class="form-label-modern">Email Address</label>
              <input type="email" class="form-control form-control-modern" name="email" placeholder="name@company.com">
            </div>
          </div>
          <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top border-light-subtle">
            <button type="button" class="lms-btn-outline" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="lms-btn-gradient" id="lmsSaveProspectBtn">
              <i class="bi bi-check2"></i> Save Prospect
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- External Lead Assign Modal -->
<div class="modal fade lms-glass-modal" id="lmsExtAssignModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" style="font-size:15px;">
          <span class="lms-modal-badge is-small"><i class="bi bi-person-check"></i></span>
          <span>Assign External Lead</span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="extAssignLeadId">
        <label class="form-label-modern">Select Sales Executive</label>
        <select id="extAssignUserId" class="form-select form-control-modern mb-3"></select>
        <button type="button" class="lms-btn-gradient w-100 justify-content-center" onclick="lmsConfirmExtAssign()">
          <i class="bi bi-person-check"></i> Convert &amp; Assign
        </button>
      </div>
    </div>
  </div>
</div>

<!-- External Lead Mark Junk Modal -->
<div class="modal fade lms-glass-modal" id="lmsExtJunkModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" style="font-size:15px;">
          <span class="lms-modal-badge is-small is-red"><i class="bi bi-trash3"></i></span>
          <span>Mark as Junk</span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="extJunkLeadId">
        <label class="form-label-modern">Reason</label>
        <input type="text" id="extJunkReason" class="form-control form-control-modern mb-3" placeholder="e.g., Irrelevant / Duplicate">
        <button type="button" class="btn btn-danger w-100" style="border-radius:10px; font-weight:600;" onclick="lmsConfirmExtJunk()">
          Mark Junk
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Quotation Revisions History Modal -->
<div class="modal fade lms-glass-modal" id="revisionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <span class="lms-modal-badge is-small"><i class="bi bi-clock-history"></i></span>
          <span>Revision History: <strong id="revQuoteNo" class="text-primary"></strong></span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle m-0 rev-table">
            <thead class="table-light">
              <tr>
                <th style="padding:10px 16px;">#</th>
                <th style="padding:10px 16px;">Version</th>
                <th style="padding:10px 16px;">Date</th>
                <th style="padding:10px 16px; text-align:right;">Action</th>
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
<div class="modal fade lms-glass-modal" id="quotationModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-width:1020px;">
    <div class="modal-content">
      <div class="modal-header">
        <div class="d-flex align-items-center gap-2">
          <span class="lms-modal-badge"><i class="bi bi-file-earmark-text-fill"></i></span>
          <h5 class="modal-title mb-0" id="quotationModalTitle">Create Quotation</h5>
          <span class="badge bg-primary ms-2" id="quotationRevBadge" style="display:none; font-size:12px; border-radius:999px;">Revision</span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body" style="padding:22px 26px;">
        <div class="alert alert-danger py-2 px-3 mb-3 d-none" id="qModalAlert" style="border-radius:10px; font-size:13px;"></div>

        <form id="quotationModalForm" onsubmit="return false;">
          <!-- Quotation Details -->
          <div class="fw-bold text-uppercase text-muted mb-2" style="font-size:11.5px; letter-spacing:0.04em;">
            <i class="bi bi-info-circle text-primary me-1"></i> Quotation Details
          </div>
          <div class="p-3 mb-3" style="background:#F4F8FD; border:1px solid #DCE4F5; border-radius:12px;">
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label-modern" for="q_customer_type">Customer Type <span class="text-danger">*</span></label>
                <select class="form-select form-control-modern" id="q_customer_type" name="customer_type">
                  <option value="">Select Type</option>
                  <option value="customer">Customer</option>
                  <option value="prospect">Prospect</option>
                </select>
              </div>
              <div class="col-md-8">
                <label class="form-label-modern" for="q_customer_id" id="q_customer_lbl">Customer / Prospect <span class="text-danger">*</span></label>
                <select class="form-select form-control-modern" id="q_customer_id" name="customer_id">
                  <option value="">Select Customer / Prospect</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label-modern" for="q_subject">Subject</label>
                <input type="text" class="form-control form-control-modern" id="q_subject" name="subject" placeholder="Enter quotation subject / project title...">
              </div>
            </div>
          </div>

          <!-- Products Section -->
          <div class="d-flex align-items-center justify-content-between mb-2">
            <div class="fw-bold text-uppercase text-muted" style="font-size:11.5px; letter-spacing:0.04em;">
              <i class="bi bi-box-seam text-primary me-1"></i> Products / Services
            </div>
            <button type="button" class="lms-btn-outline" style="height:32px; padding:0 12px; font-size:12px;" onclick="addModalProductRow()">
              <i class="bi bi-plus-lg"></i> Add Product
            </button>
          </div>
          <div id="qProductsContainer" class="d-flex flex-column gap-2 mb-3"></div>

          <!-- Discount, Terms & Live Totals -->
          <div class="row g-3">
            <div class="col-lg-7">
              <div class="mb-3">
                <label class="form-label-modern" for="q_discount">Overall Discount</label>
                <div class="input-group">
                  <input type="number" class="form-control form-control-modern" id="q_discount" value="0" min="0" step="0.01" oninput="updateModalTotals()">
                  <div class="btn-group" id="qGlobalDiscToggle" role="group">
                    <button type="button" class="btn btn-primary btn-sm active" data-disc-type="percentage" onclick="setGlobalDiscType('percentage', this)">%</button>
                    <button type="button" class="btn btn-outline-primary btn-sm" data-disc-type="fixed" onclick="setGlobalDiscType('fixed', this)">₹</button>
                  </div>
                </div>
              </div>
              <div>
                <label class="form-label-modern" for="q_payment_terms">Terms &amp; Conditions</label>
                <textarea class="form-control form-control-modern" id="q_payment_terms" rows="4" style="height:auto !important;" placeholder="Payment terms, delivery timeline, validity..."></textarea>
                <small class="text-muted" style="font-size:11.5px;">Edits apply directly to this quotation.</small>
              </div>
            </div>
            <div class="col-lg-5">
              <div class="p-3" style="background:#F4F8FD; border:1px solid #DCE4F5; border-radius:12px;">
                <div class="d-flex justify-content-between py-1 border-bottom" style="font-size:13px;">
                  <span class="text-muted">Subtotal</span>
                  <strong id="q-preview-subtotal">₹ 0.00</strong>
                </div>
                <div class="d-flex justify-content-between py-1 border-bottom" style="font-size:13px;">
                  <span class="text-muted">Discount</span>
                  <strong class="text-danger" id="q-preview-discount">₹ 0.00</strong>
                </div>
                <div class="d-flex justify-content-between py-1 border-bottom" style="font-size:13px;">
                  <span class="text-muted">Taxable Amount</span>
                  <strong id="q-preview-taxable">₹ 0.00</strong>
                </div>
                <div class="d-flex justify-content-between py-1 border-bottom" style="font-size:13px;">
                  <span class="text-muted">GST (18%)</span>
                  <strong id="q-preview-gst">₹ 0.00</strong>
                </div>
                <div class="d-flex justify-content-between pt-2 mt-1" style="font-size:15px; color:#1D74F9;">
                  <span class="fw-bold">Grand Total</span>
                  <strong class="fw-bold" id="q-preview-total">₹ 0.00</strong>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>

      <div class="modal-footer" style="background:#F8FAFD; border-top:1px solid #DCE4F5;">
        <button type="button" class="lms-btn-outline" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="lms-btn-gradient" id="qSaveBtn" onclick="saveModalQuotation()">
          <i class="bi bi-check2-circle"></i> Save Quotation
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Add Invoice Modal -->
<div class="modal fade lms-glass-modal" id="addInvoiceModal" tabindex="-1" aria-labelledby="addInvoiceModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addInvoiceModalLabel">
          <span class="lms-modal-badge is-blue"><i class="bi bi-receipt"></i></span>
          <span>Add Invoice</span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="addInvoiceForm" onsubmit="lmsSubmitAddInvoice(event)">
        <div class="modal-body" style="padding:20px 24px;">
          <!-- Customer Selection -->
          <div class="mb-3">
            <label for="invoice_customer_id" class="form-label-modern">Select Customer <span class="text-danger">*</span></label>
            <select class="form-select form-control-modern" id="invoice_customer_id" name="customer_id" required>
              <option value="">Select Customer</option>
            </select>
          </div>

          <!-- Customer Details (Readonly) -->
          <div class="p-3 mb-3" style="background:#F4F8FD; border:1px solid #DCE4F5; border-radius:12px;">
            <div class="fw-bold text-uppercase text-muted mb-2" style="font-size:11px;">Customer Details</div>
            <div class="row g-2">
              <div class="col-md-6">
                <label class="form-label-modern">Contact Name</label>
                <input type="text" class="form-control form-control-modern" id="invoice_lead_name" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label-modern">Company Name</label>
                <input type="text" class="form-control form-control-modern" id="invoice_company_name" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label-modern">Email</label>
                <input type="email" class="form-control form-control-modern" id="invoice_email" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label-modern">Phone</label>
                <input type="text" class="form-control form-control-modern" id="invoice_phone" readonly>
              </div>
              <div class="col-12">
                <label class="form-label-modern">Address</label>
                <input type="text" class="form-control form-control-modern" id="invoice_address" readonly>
              </div>
              <div class="col-12">
                <label class="form-label-modern">Product (Optional)</label>
                <select class="form-select form-control-modern" id="invoice_product_id" name="product_id">
                  <option value="">Select Product</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Invoice Details -->
          <div class="fw-bold text-uppercase text-muted mb-2" style="font-size:11px;">Invoice Details</div>
          <div class="row g-3">
            <div class="col-md-4">
              <label for="invoice_number" class="form-label-modern">Invoice Number <span class="text-danger">*</span></label>
              <input type="text" class="form-control form-control-modern" id="invoice_number" name="invoice_number" required placeholder="INV-001">
            </div>
            <div class="col-md-4">
              <label for="invoice_amount" class="form-label-modern">Amount (₹) <span class="text-danger">*</span></label>
              <input type="number" class="form-control form-control-modern" id="invoice_amount" name="amount" step="0.01" min="0" required placeholder="0.00">
            </div>
            <div class="col-md-4">
              <label for="invoice_due_date" class="form-label-modern">Due Date <span class="text-danger">*</span></label>
              <input type="date" class="form-control form-control-modern" id="invoice_due_date" name="due_date" required>
            </div>
            <div class="col-12">
              <label for="invoice_notes" class="form-label-modern">Notes / Payment Terms</label>
              <textarea class="form-control form-control-modern" id="invoice_notes" name="notes" rows="2" placeholder="Optional invoice notes..."></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer" style="background:#F8FAFD; border-top:1px solid #DCE4F5;">
          <button type="button" class="lms-btn-outline" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="lms-btn-gradient" id="invoiceSubmitBtn">
            <i class="bi bi-check2"></i> Add Invoice
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="lms-toast-wrap" id="lmsToastWrap"></div>
@endsection

@push('scripts')
<script>
window.LMS_HUB_CONFIG = {
  csrfToken: '{{ csrf_token() }}',
  initialTab: @json($initialTab),
  initialScope: @json($initialScope),
  initialKpi: @json($initialKpi),
  caps: @json($caps),
  webhookUrl: @json($indiamartWebhookUrl),
  routes: {
    leadsData: '{{ route("lms.leads.data") }}',
    leadsSummary: '{{ route("lms.leads.summary") }}',
    filterOptions: '{{ route("lms.filter-options") }}',
    leadDetail: '{{ url("/lms/leads") }}',
    quickFollowup: '{{ route("lms.leads.quick-followup") }}',
    bulkReassign: '{{ route("lms.leads.bulk-reassign") }}',
    reassignSingle: '{{ route("alldata.reassign") }}',
    saveLead: '{{ route("savelead") }}',
    getProspectus: '{{ route("getProspectus") }}',
    fillProspectus: '{{ url("/fillprospectus") }}',
    saveProspectus: '{{ url("/prospectus") }}',
    citiesByState: '{{ url("/myleads/cities") }}',
    extFetch: '{{ route("indiamart.fetch") }}',
    extJunkFetch: '{{ route("indiamart.junk.fetch") }}',
    extAssign: '{{ route("indiamart.assign") }}',
    extJunk: '{{ route("indiamart.junk") }}',
    extRestore: '{{ route("indiamart.junk.restore") }}',
    extDelete: '{{ route("indiamart.junk.delete") }}',
    quoteList: '{{ route("quotation.list") }}',
    quoteCreate: '{{ route("quotation.create") }}',
    quoteStore: '{{ route("quotation.store") }}',
    quoteShow: '{{ url("/quotation/show") }}',
    quoteRevisions: '{{ url("/quotation") }}',
    quoteRevisionPreview: '{{ url("/quotation/revision") }}',
    quoteDownload: '{{ url("/quotation") }}',
    quotePage: '{{ route("quotation") }}',
    quoteCustomers: '{{ route("quotation.customers") }}',
    quoteProspects: '{{ route("quotation.prospects") }}',
    quoteProducts: '{{ route("quotation.products") }}',
    quotePaymentTerms: '{{ route("quotation.payment-terms") }}',
    quoteGenNumber: '{{ route("quotation.generate-number") }}',
    quoteCurDate: '{{ route("quotation.current-date") }}',
    payStats: '{{ route("payment-followup.stats") }}',
    payFilter: '{{ route("payment-followup.filter") }}',
    payProducts: '{{ route("payment-followup.products") }}',
    invoicesBase: '{{ url("/invoices") }}',
    invoicesStore: '{{ route("invoices.store") }}',
  }
};
</script>
<script src="{{ asset('js/lms-hub.js') }}?v={{ file_exists(public_path('js/lms-hub.js')) ? filemtime(public_path('js/lms-hub.js')) : '1' }}"></script>
@endpush
