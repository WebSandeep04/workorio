@extends('layouts.app')

@section('title', 'Manage Calendar — Client Event Links')
@section('page_title', 'Manage Calendar')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<style>
  .sm-workspace-wrap {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    color: #0F172A;
  }

  .sm-kpi-row {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 1rem;
    margin-bottom: 1.25rem;
  }

  .sm-kpi-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 1rem 1.2rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }

  .sm-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
  }

  .sm-kpi-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    background: #EFF6FF;
    color: #1D74F9;
    flex-shrink: 0;
  }

  .sm-control-bar {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 0.75rem 1rem;
    margin-bottom: 1rem;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02);
  }

  .sm-search-box {
    position: relative;
    flex: 1;
    min-width: 240px;
    max-width: 480px;
  }

  .sm-search-box i.bi-search {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #94A3B8;
    font-size: 14px;
    pointer-events: none;
  }

  .sm-search-input {
    width: 100%;
    padding: 7px 12px 7px 34px;
    background: #F8FAFD;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    font-size: 13px;
    color: #0F172A;
    outline: none;
    transition: all 0.2s ease;
  }

  .sm-search-input:focus {
    background: #FFFFFF;
    border-color: #1D74F9;
    box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.12);
  }

  .sm-avatar {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 12.5px;
    background: linear-gradient(135deg, rgba(29, 116, 249, 0.12), rgba(168, 17, 247, 0.12));
    color: #1D74F9;
    border: 1px solid rgba(29, 116, 249, 0.2);
    flex-shrink: 0;
  }

  .sm-manage-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 14px;
    border-radius: 8px;
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    color: #FFFFFF;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 2px 8px rgba(29, 116, 249, 0.24);
    transition: transform 0.16s ease, box-shadow 0.16s ease;
  }

  .sm-manage-btn:hover {
    color: #FFFFFF;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(29, 116, 249, 0.34);
  }

  .sm-pagination-wrap {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    background: #FFFFFF;
    border-top: 1px solid #E2E8F0;
    flex-wrap: wrap;
    gap: 8px;
  }

  #pagination .page-link {
    color: #475569;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    padding: 5px 11px;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    margin: 0 2px;
  }

  #pagination .page-link:hover {
    color: #1D74F9;
    border-color: #93C5FD;
    background: #EFF6FF;
  }

  #pagination .page-item.active .page-link {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    border-color: transparent;
    color: #FFFFFF;
    box-shadow: 0 2px 6px rgba(29, 116, 249, 0.3);
  }

  /* ── Manage Events Modal Polishing ── */
  #manageEventsModal .modal-dialog {
    max-width: 960px;
  }
  #manageEventsModal .modal-content {
    border-radius: 14px;
    border: 1px solid #E2E8F0;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.15);
  }
  #manageEventsModal .modal-header {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    color: #FFFFFF;
    padding: 12px 18px;
    border-bottom: none;
  }
  #manageEventsModal .modal-body {
    background: #F8FAFD;
    padding: 14px 18px;
    max-height: calc(85vh - 110px);
    overflow-y: auto;
  }

  .sm-modal-toolbar {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 11px;
    padding: 0.55rem 0.9rem;
    margin-bottom: 0.75rem;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.6rem;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02);
  }

  .sm-modal-section {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 0.85rem 1rem;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
    margin-bottom: 0.75rem;
  }
  .sm-modal-section:last-child {
    margin-bottom: 0;
  }

  .sm-card-head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 8px;
  }

  .sm-card-title {
    font-size: 13.5px;
    font-weight: 800;
    color: #0F172A;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin: 0;
  }

  /* ── Compact Event Grid ── */
  .sm-ev-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 7px;
    max-height: 200px;
    overflow-y: auto;
    padding: 2px;
  }

  .sm-ev-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 6px 9px;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    background: #FFFFFF;
    cursor: pointer;
    transition: all 0.15s ease;
    margin: 0;
    min-width: 0;
  }

  .sm-ev-item:hover {
    border-color: #BFDBFE;
    background: #F8FBFF;
  }

  .sm-ev-item.is-checked {
    border-color: #93C5FD;
    background: #EFF6FF;
  }

  .sm-ev-item .form-check-input {
    margin: 0;
    flex-shrink: 0;
    cursor: pointer;
  }

  .sm-ev-name {
    font-size: 12px;
    font-weight: 700;
    color: #0F172A;
    line-height: 1.25;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .sm-ev-date {
    font-size: 10.5px;
    font-weight: 600;
    color: #64748B;
    font-variant-numeric: tabular-nums;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }

  /* ── Common Events: compact card + date chips ── */
  .sm-ce-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 8px;
    align-items: start;
    max-height: 220px;
    overflow-y: auto;
    padding: 2px;
  }

  .sm-ce-card {
    border: 1px solid #E2E8F0;
    border-radius: 9px;
    padding: 8px 10px;
    background: #FFFFFF;
    transition: border-color 0.15s ease, background-color 0.15s ease;
  }

  .sm-ce-card.is-on {
    border-color: #BFDBFE;
    background: #FBFDFF;
  }

  .sm-ce-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
  }

  .sm-ce-count {
    font-size: 10px;
    font-weight: 700;
    color: #1D4ED8;
    background: #EFF6FF;
    border: 1px solid #DBEAFE;
    border-radius: 999px;
    padding: 1px 7px;
  }

  .sm-chip-wrap {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    margin-top: 6px;
    max-height: 80px;
    overflow-y: auto;
    padding-right: 2px;
  }

  .sm-chip {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 2px 4px 2px 8px;
    border-radius: 999px;
    background: #EFF6FF;
    border: 1px solid #BFDBFE;
    color: #1D4ED8;
    font-size: 11px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
  }

  .sm-chip button {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    border: none;
    background: transparent;
    color: #64748B;
    font-size: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    cursor: pointer;
    transition: all 0.14s ease;
  }

  .sm-chip button:hover {
    background: #FEE2E2;
    color: #DC2626;
  }

  .sm-ce-add {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 6px;
    padding-top: 6px;
    border-top: 1px dashed #E2E8F0;
  }

  .sm-ce-add .nx-date-wrap { flex: 1; min-width: 0; }
  .sm-ce-empty { font-size: 11px; color: #94A3B8; font-weight: 600; margin-top: 6px; }
</style>
@endpush

@section('content')
<div class="container-fluid sm-workspace-wrap p-0">

  <!-- Workspace Breadcrumb & Header -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #64748B; font-size: 12px; font-weight: 600;">Social Media</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Manage</span>
        <span>Calendar</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Link monthly events and recurring common campaigns to each client calendar.</p>
    </div>

    <!-- Segmented Scope Switcher -->
    <div class="lms-ws-tabs">
      <a href="{{ route('calendar.index') }}" class="lms-ws-tab" style="text-decoration: none;">
        <i class="bi bi-calendar3"></i>
        <span>Calendar</span>
      </a>
      <a href="{{ route('calendar-client-event.links') }}" class="lms-ws-tab active" style="text-decoration: none;">
        <i class="bi bi-diagram-2"></i>
        <span>Manage Calendar</span>
      </a>
    </div>
  </div>

  <!-- Summary KPI Row -->
  <div class="sm-kpi-row">
    <div class="sm-kpi-card">
      <div class="sm-kpi-icon">
        <i class="bi bi-people-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Clients</div>
        <div style="font-size: 22px; font-weight: 800; color: #0F172A; line-height: 1.2;" id="totalClientsCard">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Managed Social Accounts</div>
      </div>
    </div>
  </div>

  <!-- Search & Control Bar -->
  <div class="sm-control-bar">
    <div class="sm-search-box">
      <i class="bi bi-search"></i>
      <input type="text" class="sm-search-input" id="clientSearch" placeholder="Search clients by name..." autocomplete="off">
    </div>
    <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" onclick="loadClients()" style="border-radius: 8px; font-weight: 600; font-size: 12px; padding: 6px 12px;">
      <i class="bi bi-arrow-clockwise"></i>
      <span>Refresh</span>
    </button>
  </div>

  <!-- Table Card -->
  <div class="lms-table-wrap">
    <div class="table-responsive">
      <table class="table lms-table align-middle m-0" id="clientsTable">
        <thead>
          <tr>
            <th class="ps-4">Client Name</th>
            <th>Status</th>
            <th class="text-center" style="width: 160px;">Action</th>
          </tr>
        </thead>
        <tbody id="clientsTbody">
          <tr>
            <td colspan="3" class="text-center py-5 text-muted">
              <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading clients...
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="sm-pagination-wrap">
      <div class="text-muted" style="font-size: 12.5px;" id="rangeInfo">
        Showing 0-0 of 0 entries
      </div>
      <ul class="pagination pagination-sm m-0" id="pagination"></ul>
    </div>
  </div>
</div>

<!-- Manage Events Modal (Hostinger UI Popup) -->
<div class="modal fade" id="manageEventsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-diagram-2-fill fs-5"></i>
          <div class="fw-bold" style="font-size: 15px;">
            Link Events <span id="modalClientBadge" class="badge ms-1" style="background: rgba(255,255,255,0.22); color: #fff; font-size: 12px; font-weight: 700; border-radius: 6px; padding: 3px 8px;"></span>
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <!-- Month Filter & Save Toolbar -->
        <div class="sm-modal-toolbar">
          <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
              <label for="modalMonthFilter" class="text-muted fw-bold mb-0" style="font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.4px;">Month:</label>
              <input type="month" id="modalMonthFilter" class="form-control form-control-sm" value="{{ date('Y-m') }}" style="border-radius: 8px; border-color: #CBD5E1; font-size: 13px; width: 170px;">
            </div>
            <button type="button" class="btn btn-sm text-white fw-bold d-inline-flex align-items-center gap-1" id="modalSaveLinks" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px; padding: 5px 14px; font-size: 12.5px; box-shadow: 0 3px 10px rgba(29, 116, 249, 0.25);">
              <i class="bi bi-check2-circle"></i> Save Links
            </button>
          </div>

          <span class="badge" id="modalSelectedCount" style="background: #EFF6FF; color: #1D74F9; border: 1px solid #BFDBFE; font-size: 12px; font-weight: 700; padding: 5px 12px; border-radius: 999px;">0 selected</span>
        </div>

        <!-- Events (Compact Grid) -->
        <div class="sm-modal-section">
          <div class="sm-card-head">
            <h6 class="sm-card-title"><i class="bi bi-calendar-event text-primary"></i><span>Monthly Events</span></h6>
            <label class="d-inline-flex align-items-center gap-2 mb-0" style="font-size: 12px; font-weight: 700; color: #475569; cursor: pointer;">
              <input type="checkbox" class="form-check-input m-0" id="modalCheckAll">
              Select all
            </label>
          </div>
          <div class="sm-ev-grid" id="modalEventsGrid">
            <div class="text-muted small py-2"><span class="spinner-border spinner-border-sm text-primary me-2" role="status"></span>Loading events...</div>
          </div>
        </div>

        <!-- Common Events Section -->
        <div class="sm-modal-section">
          <div class="sm-card-head">
            <div>
              <h6 class="sm-card-title"><i class="bi bi-collection text-primary"></i><span>Common Events</span></h6>
              <small class="text-muted" style="font-size: 11.5px;">Check an item, then pick dates — each date becomes a chip.</small>
            </div>
            <button type="button" class="btn btn-sm text-white fw-bold d-inline-flex align-items-center gap-1" id="modalSaveCommon" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px; padding: 5px 14px; font-size: 12.5px; box-shadow: 0 3px 10px rgba(29, 116, 249, 0.25);">
              <i class="bi bi-save"></i> Save Common Events
            </button>
          </div>
          <div id="modalCommonEventsContainer" class="sm-ce-grid"></div>
        </div>
      </div>

      <div class="modal-footer" style="background: #FFFFFF; border-top: 1px solid #E2E8F0; padding: 10px 18px;">
        <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal" style="border-radius: 7px; font-weight: 600; padding: 6px 14px;">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Action Toast -->
<div class="position-fixed" style="right: 16px; bottom: 16px; z-index: 1085;">
  <div id="actionToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true" style="border-radius: 10px;">
    <div class="d-flex">
      <div class="toast-body fw-semibold" id="toastMsg">Saved</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
    let allClients = [];
    let filteredClients = [];
    let currentPage = 1;
    let itemsPerPage = 15;

    // Modal state
    let currentModalClientId = null;
    let modalLinked = [];
    let modalCommonEvents = [];
    let modalExistingCommon = {};

    function esc(s){
        return String(s == null ? '' : s)
            .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
            .replace(/"/g,'&quot;').replace(/'/g,'&#039;');
    }

    function shortDate(iso){
        const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(iso || '');
        if (!m) return iso || '';
        const names = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        return m[3] + ' ' + names[parseInt(m[2], 10) - 1];
    }

    window.loadClients = function(){
        $('#clientsTbody').html('<tr><td colspan="3" class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading clients...</td></tr>');

        $.get("{{ route('calendar-client-event.clients') }}").done(function(rows){
            allClients = rows || [];
            filteredClients = [...allClients];
            $('#totalClientsCard').text(allClients.length);
            currentPage = 1;
            renderTable();
        }).fail(function(){
            $('#clientsTbody').html('<tr><td colspan="3" class="text-center py-4 text-danger">Failed to load data</td></tr>');
        });
    }

    $('#clientSearch').on('keyup', function() {
        const query = $(this).val().toLowerCase();
        filteredClients = allClients.filter(c => (c.name || '').toLowerCase().includes(query));
        currentPage = 1;
        renderTable();
    });

    window.renderTable = function() {
        const total = filteredClients.length;
        const start = (currentPage - 1) * itemsPerPage;
        const end = Math.min(start + itemsPerPage, total);
        const pageData = filteredClients.slice(start, end);

        let html = '';
        if (pageData.length === 0) {
            html = '<tr><td colspan="3" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-4 d-block mb-1"></i>No clients found</td></tr>';
        } else {
            pageData.forEach(function(c){
                const initial = (c.name || '?').trim().charAt(0).toUpperCase();
                const activeStatus = c.is_active
                    ? '<span class="lms-table-status-pill close-won"><span class="st-dot"></span>Active</span>'
                    : '<span class="lms-table-status-pill no-status"><span class="st-dot"></span>Inactive</span>';

                html += `<tr>
                    <td class="ps-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="sm-avatar">${initial}</div>
                            <span class="fw-bold text-dark" style="font-size: 13.5px;">${esc(c.name || '—')}</span>
                        </div>
                    </td>
                    <td>${activeStatus}</td>
                    <td class="text-center">
                        <button type="button" class="sm-manage-btn border-0 btn-manage-client" data-client-id="${c.id}" data-client-name="${esc(c.name || '')}">
                            <i class="bi bi-sliders2"></i> Manage
                        </button>
                    </td>
                </tr>`;
            });
        }

        $('#clientsTbody').html(html);
        $('#rangeInfo').html(`Showing <strong>${total > 0 ? start + 1 : 0}–${end}</strong> of <strong>${total}</strong> clients`);
        renderPagination(total);
    }

    function renderPagination(total) {
        const totalPages = Math.ceil(total / itemsPerPage);
        let pagHtml = '';
        if (totalPages > 1) {
             if (currentPage > 1) pagHtml += `<li class="page-item"><a class="page-link" onclick="changePage(${currentPage-1})"><i class="bi bi-chevron-left"></i></a></li>`;

             if (totalPages <= 7) {
                 for(let i=1; i<=totalPages; i++) pagHtml += `<li class="page-item ${i===currentPage?'active':''}"><a class="page-link" onclick="changePage(${i})">${i}</a></li>`;
             } else {
                 pagHtml += `<li class="page-item ${1===currentPage?'active':''}"><a class="page-link" onclick="changePage(1)">1</a></li>`;
                 if(currentPage > 3) pagHtml += `<li class="page-item disabled"><span class="page-link">…</span></li>`;

                 let s = Math.max(2, currentPage - 1);
                 let e = Math.min(totalPages - 1, currentPage + 1);
                 for(let i=s; i<=e; i++) pagHtml += `<li class="page-item ${i===currentPage?'active':''}"><a class="page-link" onclick="changePage(${i})">${i}</a></li>`;

                 if(currentPage < totalPages - 2) pagHtml += `<li class="page-item disabled"><span class="page-link">…</span></li>`;
                 pagHtml += `<li class="page-item ${totalPages===currentPage?'active':''}"><a class="page-link" onclick="changePage(${totalPages})">${totalPages}</a></li>`;
             }

             if (currentPage < totalPages) pagHtml += `<li class="page-item"><a class="page-link" onclick="changePage(${currentPage+1})"><i class="bi bi-chevron-right"></i></a></li>`;
        }
        $('#pagination').html(pagHtml);
    }

    window.changePage = function(p) { currentPage = p; renderTable(); }

    /* ── Open Manage Events Modal ── */
    $(document).on('click', '.btn-manage-client', function(e){
        e.preventDefault();
        const cId = $(this).data('client-id');
        const cName = $(this).data('client-name');
        openManageEventsModal(cId, cName);
    });

    function openManageEventsModal(cId, cName) {
        currentModalClientId = cId;
        $('#modalClientBadge').text(cName || `Client #${cId}`);

        const modalEl = document.getElementById('manageEventsModal');
        const bsModal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        bsModal.show();

        loadModalEvents();
    }

    function loadModalEvents() {
        if (!currentModalClientId) return;
        const month = $('#modalMonthFilter').val();
        $('#modalEventsGrid').html('<div class="text-muted small py-2"><span class="spinner-border spinner-border-sm text-primary me-2" role="status"></span>Loading events...</div>');
        $('#modalCommonEventsContainer').html('<div class="text-muted small py-2"><span class="spinner-border spinner-border-sm text-primary me-2" role="status"></span>Loading common events...</div>');

        $.when(
            $.get(`/calendar/client-event-links/${currentModalClientId}/events`, { month: month }),
            $.get(`/calendar/client-event-links/${currentModalClientId}/common-events`, { month: month })
        ).done(function(evRes, comRes){
            const resp = evRes[0];
            if (resp.client && resp.client.name) {
                $('#modalClientBadge').text(resp.client.name);
            }
            modalLinked = (resp.linked_event_ids || []).map(String);
            const rows = resp.events || [];
            let html = '';
            if (rows.length === 0) {
                html = '<div class="text-muted small py-2">No events found for this month</div>';
            } else {
                html = rows.map(function(r){
                    const isChecked = modalLinked.includes(String(r.id));
                    return `<label class="sm-ev-item ${isChecked ? 'is-checked' : ''}">
                        <input type="checkbox" class="form-check-input modal-evchk" value="${r.id}" ${isChecked ? 'checked' : ''}>
                        <span style="min-width:0;">
                            <span class="sm-ev-name d-block" title="${esc(r.name)}">${esc(r.name)}</span>
                            <span class="sm-ev-date"><i class="bi bi-calendar3"></i>${esc(r.event_date ? shortDate(r.event_date) : '—')}</span>
                        </span>
                    </label>`;
                }).join('');
            }
            $('#modalEventsGrid').html(html);
            $('#modalCheckAll').prop('checked', false);
            updateModalSelectedCount();

            // Common events render
            const com = comRes[0] || {};
            modalCommonEvents = com.common_events || [];
            modalExistingCommon = com.existing || {};
            renderModalCommonEvents();
        }).fail(function(){
            $('#modalEventsGrid').html('<div class="text-danger small py-2">Failed to load events</div>');
            $('#modalCommonEventsContainer').html('<div class="text-danger small py-2">Failed to load common events</div>');
        });
    }

    function buildModalChip(ceId, iso){
        return `<span class="sm-chip" data-iso="${iso}">
                    <i class="bi bi-calendar3" style="font-size:10px;"></i>${esc(shortDate(iso))}
                    <input type="hidden" class="ce-date" value="${iso}">
                    <button type="button" class="remove-modal-date" title="Remove date"><i class="bi bi-x-lg"></i></button>
                </span>`;
    }

    function updateModalCeCount(ceId){
        const n = $(`.modal-ce-dates[data-id=${ceId}] .sm-chip`).length;
        const $card = $(`.sm-ce-card[data-id=${ceId}]`);
        $card.find('.sm-ce-count').text(n + (n === 1 ? ' date' : ' dates'));
        $card.find('.sm-ce-empty').toggle(n === 0);
    }

    function renderModalCommonEvents(){
        let html = '';
        if (!modalCommonEvents || modalCommonEvents.length === 0){
            html = '<div class="text-muted small">No common events configured</div>';
        } else {
            html = modalCommonEvents.map(function(ce){
                const dates = (modalExistingCommon[ce.id] || []).slice().sort();
                const on = dates.length > 0;
                const chips = dates.map(function(d){ return buildModalChip(ce.id, d); }).join('');
                return `<div class="sm-ce-card ${on ? 'is-on' : ''}" data-id="${ce.id}">
                            <div class="sm-ce-top">
                                <div class="form-check m-0">
                                    <input class="form-check-input modal-ce-check" type="checkbox" id="modal_ce_${ce.id}" data-id="${ce.id}" ${on ? 'checked' : ''}>
                                    <label class="form-check-label fw-bold text-dark" style="font-size: 13px;" for="modal_ce_${ce.id}">${esc(ce.name)}</label>
                                </div>
                                <span class="sm-ce-count">${dates.length} ${dates.length === 1 ? 'date' : 'dates'}</span>
                            </div>
                            <div class="modal-ce-dates" data-id="${ce.id}" style="display:${on ? 'block' : 'none'};">
                                <div class="sm-chip-wrap">${chips}</div>
                                <div class="sm-ce-empty" style="display:${on ? 'none' : 'block'};">No dates yet — pick one below.</div>
                                <div class="sm-ce-add">
                                    <input type="date" class="form-control form-control-sm modal-ce-picker" data-id="${ce.id}" placeholder="Add a date">
                                </div>
                            </div>
                        </div>`;
            }).join('');
        }
        $('#modalCommonEventsContainer').html(html);
        if (window.NexoraDate && window.NexoraDate.enhanceAll) {
            window.NexoraDate.enhanceAll(document.getElementById('modalCommonEventsContainer'));
        }
    }

    // Modal month filter change
    $('#modalMonthFilter').on('change', loadModalEvents);

    // Modal select all events
    $(document).on('change', '#modalCheckAll', function(){
        const checked = $(this).is(':checked');
        $('.modal-evchk').prop('checked', checked).each(function(){
            $(this).closest('.sm-ev-item').toggleClass('is-checked', checked);
        });
        updateModalSelectedCount();
    });

    $(document).on('change', '.modal-evchk', function(){
        $(this).closest('.sm-ev-item').toggleClass('is-checked', $(this).is(':checked'));
        updateModalSelectedCount();
    });

    function updateModalSelectedCount(){
        const n = $('.modal-evchk:checked').length;
        $('#modalSelectedCount').text(`${n} selected`);
    }

    // Save monthly event links
    $('#modalSaveLinks').on('click', function(){
        if (!currentModalClientId) return;
        const selected = $('.modal-evchk:checked').map(function(){ return $(this).val(); }).get();
        const month = $('#modalMonthFilter').val();
        const $btn = $(this);
        const origHtml = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');

        $.ajax({
            url: `/calendar/client-event-links/${currentModalClientId}/save`,
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                event_ids: selected,
                month: month
            }
        }).done(function(resp){
            $btn.prop('disabled', false).html(origHtml);
            if (resp && resp.success) {
                showToast('Event links saved successfully');
                loadModalEvents();
            } else {
                alert(resp?.message || 'Failed to save');
            }
        }).fail(function(){
            $btn.prop('disabled', false).html(origHtml);
            alert('Failed to save');
        });
    });

    // Common events checkbox toggle
    $(document).on('change', '.modal-ce-check', function(){
        const id = $(this).data('id');
        const show = $(this).is(':checked');
        $(`.modal-ce-dates[data-id=${id}]`).toggle(show);
        $(`.sm-ce-card[data-id=${id}]`).toggleClass('is-on', show);
    });

    // Pick date for common event
    $(document).on('change', '.modal-ce-picker', function(){
        const $picker = $(this);
        const iso = $picker.val();
        const ceId = $picker.data('id');
        if (!iso) return;
        const $wrap = $(`.modal-ce-dates[data-id=${ceId}] .sm-chip-wrap`);
        const exists = $wrap.find('.sm-chip').filter(function(){ return $(this).data('iso') === iso; }).length > 0;
        if (!exists) {
            const chips = $wrap.find('.sm-chip').map(function(){ return String($(this).data('iso')); }).get();
            chips.push(iso);
            chips.sort();
            $wrap.html(chips.map(function(d){ return buildModalChip(ceId, d); }).join(''));
        }
        $picker.val('').trigger('change');
        updateModalCeCount(ceId);
    });

    // Remove common event date chip
    $(document).on('click', '.sm-chip .remove-modal-date', function(){
        const ceId = $(this).closest('.modal-ce-dates').data('id');
        $(this).closest('.sm-chip').remove();
        updateModalCeCount(ceId);
    });

    // Save common events
    $('#modalSaveCommon').on('click', function(){
        if (!currentModalClientId) return;
        const items = [];
        $('.modal-ce-check:checked').each(function(){
            const id = $(this).data('id');
            const dates = $(`.modal-ce-dates[data-id=${id}] input.ce-date`).map(function(){ return $(this).val(); }).get().filter(Boolean);
            if (dates.length > 0) items.push({ common_event_id: id, dates });
        });
        const month = $('#modalMonthFilter').val();
        const $btn = $(this);
        const origHtml = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');

        $.ajax({
            url: `/calendar/client-event-links/${currentModalClientId}/common-events/save`,
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                items: items,
                month: month
            }
        }).done(function(resp){
            $btn.prop('disabled', false).html(origHtml);
            if (resp && resp.success) {
                showToast('Common events saved successfully');
                loadModalEvents();
            } else {
                alert(resp?.message || 'Failed to save');
            }
        }).fail(function(){
            $btn.prop('disabled', false).html(origHtml);
            alert('Failed to save');
        });
    });

    function showToast(msg){
        $('#toastMsg').text(msg || 'Saved');
        try {
            new bootstrap.Toast(document.getElementById('actionToast')).show();
        } catch(e) { /* no-op */ }
    }

    $(document).ready(loadClients);
})();
</script>
@endpush
