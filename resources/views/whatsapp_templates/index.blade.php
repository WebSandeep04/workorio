@extends('layouts.app')

@section('title', 'WhatsApp Templates')
@section('page_title', 'WhatsApp Templates')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  .wa-templates-workspace,
  .lms-top-bar,
  .modal {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
  }

  .wa-templates-workspace {
    padding: 0 1.25rem 2rem;
    color: #0F172A;
  }

  .sm-kpi-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 12px;
    margin-bottom: 14px;
  }
  .sm-kpi-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 13px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
  }
  .sm-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.05);
  }
  .sm-kpi-card.is-active {
    border-color: #1D74F9;
    box-shadow: 0 0 0 2px rgba(29, 116, 249, 0.16);
  }
  .sm-kpi-icon {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
  }

  .soft-pill {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 9px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
  }
  .soft-pill.is-approved { background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; }
  .soft-pill.is-rejected { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }
  .soft-pill.is-pending  { background: #FFFBEB; color: #D97706; border: 1px solid #FDE68A; }
  .soft-pill.is-neutral  { background: #F1F5F9; color: #475569; border: 1px solid #E2E8F0; }

  .btn-tpl-act {
    height: 28px;
    padding: 0 10px;
    border-radius: 7px;
    font-size: 11.5px;
    font-weight: 700;
    border: 1px solid transparent;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .btn-tpl-act.is-preview { color: #1D74F9; background: #EFF6FF; border-color: #DBEAFE; }
  .btn-tpl-act.is-preview:hover { background: #1D74F9; color: #FFFFFF; }
  .btn-tpl-act.is-map { color: #059669; background: #ECFDF5; border-color: #A7F3D0; }
  .btn-tpl-act.is-map:hover { background: #059669; color: #FFFFFF; }
  .btn-tpl-act.is-test { color: #D97706; background: #FFFBEB; border-color: #FDE68A; }
  .btn-tpl-act.is-test:hover { background: #D97706; color: #FFFFFF; }

  .pagination .page-link {
    color: #475569;
    border: 1px solid #E2E8F0;
    border-radius: 7px;
    padding: 4px 10px;
    margin: 0 2px;
    font-size: 12px;
    font-weight: 600;
  }
  .pagination .page-item.active .page-link {
    background: #1D74F9;
    border-color: #1D74F9;
    color: #FFFFFF;
  }

  /* ── Hostinger Modals ── */
  .proj-modal .modal-content {
    border-radius: 14px;
    border: 1px solid #E2E8F0;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.16);
  }
  .proj-modal .modal-header {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    color: #FFFFFF;
    padding: 14px 20px;
    border-bottom: none;
  }
  .proj-modal .modal-body {
    background: #F8FAFD;
    padding: 20px;
  }
  .proj-modal .modal-footer {
    background: #FFFFFF;
    border-top: 1px solid #E2E8F0;
    padding: 12px 20px;
  }
  .proj-modal .form-label {
    font-size: 12px;
    font-weight: 700;
    color: #475569;
    margin-bottom: 4px;
  }
  .proj-modal .form-control,
  .proj-modal .form-select {
    border-radius: 8px;
    border-color: #CBD5E1;
    font-size: 13px;
    padding: 7px 12px;
  }
</style>
@endpush

@section('content')
<div class="container-fluid wa-templates-workspace">
  <div id="alertBox"></div>

  <!-- Workspace Breadcrumb & Header Bar -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / WhatsApp Management</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #0F172A; font-size: 12px; font-weight: 700;">Templates</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">WhatsApp</span>
        <span>Templates</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Sync MSG91 WhatsApp templates, map CRM merge variables, preview layouts, and send tests.</p>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <div class="lms-ws-tabs">
        <a href="{{ route('whatsapp-campaigns.index') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-whatsapp"></i>
          <span>Campaigns</span>
        </a>
        <a href="{{ route('whatsapp-inbox.index') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-chat-left-dots"></i>
          <span>Inbox</span>
        </a>
        <a href="{{ route('whatsapp-templates.index') }}" class="lms-ws-tab active" style="text-decoration: none;">
          <i class="bi bi-layout-text-window"></i>
          <span>Templates</span>
        </a>
      </div>

      <a href="{{ route('software-setup.msg91-settings.index') }}" class="btn btn-sm btn-light border fw-bold d-inline-flex align-items-center gap-1" style="height: 36px; border-radius: 8px; padding: 0 13px; font-size: 12.5px; color: #1D74F9;">
        <i class="bi bi-gear-wide-connected"></i> MSG91 Settings
      </a>
    </div>
  </div>

  <!-- Interactive KPI Summary Row -->
  <div class="sm-kpi-row">
    <div class="sm-kpi-card is-active" data-kpi-status="" onclick="selectTemplateKpi('', this)">
      <div class="sm-kpi-icon" style="background: #EFF6FF; color: #1D74F9;">
        <i class="bi bi-layout-text-window"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Templates</div>
        <div style="font-size: 22px; font-weight: 800; color: #0F172A; line-height: 1.2;" id="summaryTotal">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Synced from MSG91</div>
      </div>
    </div>

    <div class="sm-kpi-card" data-kpi-status="approved" onclick="selectTemplateKpi('approved', this)">
      <div class="sm-kpi-icon" style="background: #ECFDF5; color: #059669;">
        <i class="bi bi-check-circle-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Approved Templates</div>
        <div style="font-size: 22px; font-weight: 800; color: #059669; line-height: 1.2;" id="summaryApproved">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Ready for broadcast</div>
      </div>
    </div>

    <div class="sm-kpi-card" data-kpi-status="other" onclick="selectTemplateKpi('other', this)">
      <div class="sm-kpi-icon" style="background: #FFFBEB; color: #D97706;">
        <i class="bi bi-exclamation-circle-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Rejected / Pending</div>
        <div style="font-size: 22px; font-weight: 800; color: #D97706; line-height: 1.2;" id="summaryRejected">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Awaiting approval or rejected</div>
      </div>
    </div>
  </div>

  <!-- Search & Control Toolbar -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="searchTemplates" placeholder="Search templates by name, category, or language..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none;">
      </div>
    </div>

    <div class="d-flex align-items-center gap-2">
      <button type="button" id="toggleFilterBtn" class="lms-btn-filter" style="display: inline-flex; align-items: center; gap: 6px; height: 38px; padding: 0 14px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-size: 13px; font-weight: 600; cursor: pointer;">
        <i class="bi bi-sliders2"></i> Filters
        <span id="filterCountBadge" style="display: none; padding: 1px 6px; font-size: 10px; border-radius: 10px; background: #1D74F9; color: #fff; font-weight: 700;">0</span>
      </button>
      <button type="button" id="resetFiltersBtn" class="btn btn-sm btn-light border" style="height: 38px; border-radius: 9px; font-size: 12px; font-weight: 600; color: #64748B; padding: 0 12px;">
        <i class="bi bi-arrow-counterclockwise"></i> Reset
      </button>
      <button type="button" id="btnRefreshTemplates" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" style="height: 38px; border-radius: 9px; font-weight: 600; font-size: 12px; padding: 0 12px;">
        <i class="bi bi-arrow-clockwise"></i> Refresh
      </button>
    </div>
  </div>

  <!-- Collapsible Filter Drawer -->
  <div id="filterDrawer" class="lms-filter-drawer" style="display: none; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 14px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);">
    <div class="row g-3">
      <div class="col-md-4">
        <label for="filterStatus" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-funnel me-1 text-primary"></i> Status</label>
        <select class="form-select form-select-sm no-nx-select" id="filterStatus" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Status</option>
          <option value="approved">Approved</option>
          <option value="other">Rejected / Pending</option>
          <option value="pending">Pending Only</option>
          <option value="rejected">Rejected Only</option>
        </select>
      </div>
      <div class="col-md-4">
        <label for="filterCategory" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-tags me-1 text-primary"></i> Category</label>
        <select class="form-select form-select-sm no-nx-select" id="filterCategory" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Categories</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Templates Table -->
  <div class="lms-table-wrap">
    <div class="table-responsive" style="max-height: calc(100vh - 330px); overflow-y: auto;">
      <table class="table lms-table align-middle m-0">
        <thead>
          <tr>
            <th class="ps-3" style="min-width: 240px;">Template Name</th>
            <th style="width: 155px;">Category</th>
            <th style="width: 130px;">Language</th>
            <th style="width: 130px;">Status</th>
            <th class="text-end pe-3" style="min-width: 265px;">Actions</th>
          </tr>
        </thead>
        <tbody id="templatesTableBody">
          <tr>
            <td colspan="5" class="text-center py-5 text-muted">
              <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading WhatsApp templates...
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 px-1">
    <div class="text-muted small" id="templatesRangeInfo">Showing 0 of 0 entries</div>
    <ul class="pagination mb-0" id="paginationLinks"></ul>
  </div>
</div>

<!-- Preview Template Modal -->
<div class="modal fade proj-modal" id="previewTemplateModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold mb-0" id="previewModalTitle"><i class="bi bi-whatsapp me-2"></i>Template Preview</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <div class="d-flex justify-content-center align-items-center p-4" style="background-color: #EFEAE2; min-height: 360px;">
          <div id="whatsapp_preview_container" style="width: 100%; max-width: 340px;">
            <div class="p-3" style="background-color: #DCF8C6; border-radius: 0px 10px 10px 10px; box-shadow: 0 2px 6px rgba(15, 23, 42, 0.12);">
              <div id="wa_preview_header" class="fw-bold mb-2 text-dark"></div>
              <div id="wa_preview_body" class="mb-1 text-dark" style="font-size: 0.9rem; line-height: 1.45; white-space: pre-wrap;"></div>
              <div id="wa_preview_footer" class="text-muted d-flex justify-content-end" style="font-size: 0.72rem; margin-top: 4px;"></div>
            </div>
            <div id="wa_preview_buttons" class="mt-2 d-flex flex-column gap-1"></div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Map Variables Modal -->
<div class="modal fade proj-modal" id="mapVariablesModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold mb-0" id="mapModalTitle"><i class="bi bi-diagram-3 me-2"></i>Map Template Variables</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="mapVariablesForm">
        <input type="hidden" id="map_template_name" name="template_name">
        <div class="modal-body">
          <div id="mapping_container">
            <div class="text-center text-muted py-3">Loading variables...</div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Cancel</button>
          <button type="submit" class="btn btn-sm text-white fw-bold px-4" id="btn-save-mapping" style="background: linear-gradient(135deg, #059669 0%, #10B981 100%); border: none; border-radius: 8px;">Save Mapping</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Test Message Modal -->
<div class="modal fade proj-modal" id="testMessageModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold mb-0"><i class="bi bi-send me-2"></i>Send Test Template</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="testMessageForm">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Template Name</label>
            <input type="text" class="form-control bg-white" id="test_template_name" name="template_name" readonly>
          </div>
          <div class="mb-0">
            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="phone_number" placeholder="Enter 10 or 12 digit phone number" required pattern="\d{10,12}">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Cancel</button>
          <button type="submit" class="btn btn-sm text-white fw-bold px-4" id="btn-send-test" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">Send Test</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
let currentPage = 1;
let searchTimer;
let allTemplates = [];

function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    return String(text)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function showAlert(type, message) {
    const alertType = type === 'error' ? 'danger' : type;
    const icon = alertType === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
    $('#alertBox').html(`
        <div class="alert alert-${alertType} alert-dismissible fade show border-0 shadow-sm mb-3" role="alert" style="border-radius: 10px; font-size: 13px;">
            <i class="bi ${icon} me-2"></i>${escapeHtml(message)}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `);
    setTimeout(() => { $('#alertBox .alert').alert('close'); }, 4500);
}

function updateFilterBadge() {
    let count = 0;
    if ($('#filterStatus').val()) count++;
    if ($('#filterCategory').val()) count++;
    if (count > 0) {
        $('#filterCountBadge').text(count).show();
    } else {
        $('#filterCountBadge').hide();
    }
}

function selectTemplateKpi(status, el) {
    $('.sm-kpi-card').removeClass('is-active');
    if (el) $(el).addClass('is-active');
    $('#filterStatus').val(status);
    updateFilterBadge();
    loadTemplates(1);
}

$(document).ready(function() {
    $('#toggleFilterBtn').on('click', function() {
        $('#filterDrawer').slideToggle(200);
    });

    $('#searchTemplates').on('keyup', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadTemplates(1), 400);
    });

    $('#filterStatus, #filterCategory').on('change', function() {
        const sVal = $('#filterStatus').val() || '';
        $('.sm-kpi-card').removeClass('is-active');
        if (sVal === '' || sVal === 'approved' || sVal === 'other') {
            $(`.sm-kpi-card[data-kpi-status="${sVal}"]`).addClass('is-active');
        }
        updateFilterBadge();
        loadTemplates(1);
    });

    $('#resetFiltersBtn').on('click', function() {
        $('#searchTemplates').val('');
        $('#filterStatus').val('');
        $('#filterCategory').val('');
        $('.sm-kpi-card').removeClass('is-active');
        $('.sm-kpi-card[data-kpi-status=""]').addClass('is-active');
        updateFilterBadge();
        loadTemplates(1);
    });

    $('#btnRefreshTemplates').on('click', function() {
        loadTemplates(1);
    });

    loadTemplates(1);
});

function loadTemplates(page = 1) {
    currentPage = page;
    const search = $('#searchTemplates').val();
    const status = $('#filterStatus').val();
    const category = $('#filterCategory').val();

    $('#templatesTableBody').html('<tr><td colspan="5" class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading templates...</td></tr>');

    $.ajax({
        url: `{{ route('whatsapp-templates.fetch') }}?page=${page}`,
        type: 'POST',
        data: {
            search: search,
            status: status,
            category: category,
            _token: '{{ csrf_token() }}'
        },
        success: function(res) {
            if (res.success) {
                allTemplates = res.templates.data || [];

                if (Array.isArray(res.categories)) {
                    const prevCat = $('#filterCategory').val();
                    let catOpts = '<option value="">All Categories</option>';
                    res.categories.forEach(c => {
                        const sel = String(prevCat).toLowerCase() === String(c).toLowerCase() ? 'selected' : '';
                        catOpts += `<option value="${escapeHtml(c)}" ${sel}>${escapeHtml(c)}</option>`;
                    });
                    $('#filterCategory').html(catOpts);
                }

                renderTemplates(allTemplates);
                renderPagination(res.templates.current_page, res.templates.last_page);

                const from = res.templates.from !== undefined ? res.templates.from : ((res.templates.current_page - 1) * 10 + 1);
                const to = res.templates.to !== undefined ? res.templates.to : Math.min(res.templates.current_page * 10, res.templates.total);
                updateRangeInfo(allTemplates.length > 0 ? from : 0, to, res.templates.total);

                $('#summaryTotal').text(res.summary.total || 0);
                $('#summaryApproved').text(res.summary.approved || 0);
                $('#summaryRejected').text(res.summary.rejected || 0);
            } else {
                $('#templatesTableBody').html(`<tr><td colspan="5" class="text-center text-danger py-5">${escapeHtml(res.message)}</td></tr>`);
                updateRangeInfo(0, 0, 0);
                $('#paginationLinks').html('');
            }
        },
        error: function(xhr) {
            const msg = xhr.responseJSON?.message || 'Error fetching templates';
            if (msg.includes('MSG91 Settings not configured')) {
                $('#templatesTableBody').html(`
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width: 48px; height: 48px; background: #FEF2F2; color: #DC2626; font-size: 20px;">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                            </div>
                            <div class="text-danger fw-bold mb-1">MSG91 Settings Not Configured</div>
                            <p class="text-muted small mb-3">Configure your MSG91 Auth Key, WhatsApp number, and namespace to sync templates.</p>
                            <a href="{{ route('software-setup.msg91-settings.index') }}" class="btn btn-sm text-white fw-bold px-3" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">
                                <i class="bi bi-gear-wide-connected me-1"></i> Configure MSG91 Settings
                            </a>
                        </td>
                    </tr>
                `);
            } else {
                $('#templatesTableBody').html(`<tr><td colspan="5" class="text-center text-danger py-5">${escapeHtml(msg)}</td></tr>`);
            }
            updateRangeInfo(0, 0, 0);
            $('#paginationLinks').html('');
        }
    });
}

function renderTemplates(data) {
    let html = '';
    if (!data || data.length === 0) {
        html = '<tr><td colspan="5" class="text-center py-5 text-muted">No templates found matching your filters.</td></tr>';
    } else {
        data.forEach((item, index) => {
            const sLow = (item.status || '').toLowerCase();
            let pillCls = 'is-pending';
            if (sLow === 'approved') pillCls = 'is-approved';
            else if (sLow === 'rejected') pillCls = 'is-rejected';

            const varsCount = Array.isArray(item.variables) ? item.variables.length : 0;

            html += `
                <tr>
                    <td class="ps-3">
                        <div class="fw-bold text-dark" style="font-size: 13px;">${escapeHtml(item.name)}</div>
                        <div class="text-muted" style="font-size: 11px;">${varsCount} ${varsCount === 1 ? 'dynamic variable' : 'dynamic variables'}</div>
                    </td>
                    <td><span class="soft-pill is-neutral">${escapeHtml(item.category || 'N/A')}</span></td>
                    <td><span class="badge bg-light text-dark border" style="font-size: 11px; font-weight: 600;">${escapeHtml(item.language || 'en')}</span></td>
                    <td><span class="soft-pill ${pillCls}">${escapeHtml(item.status || 'pending')}</span></td>
                    <td class="text-end pe-3">
                        <div class="d-inline-flex gap-1">
                            <button type="button" class="btn-tpl-act is-preview" onclick="showPreview(${index})" title="Show Preview">
                                <i class="bi bi-eye"></i> Preview
                            </button>
                            <button type="button" class="btn-tpl-act is-map" onclick="openMappingModal(${index})" title="Map Variables">
                                <i class="bi bi-diagram-3"></i> Map
                            </button>
                            <button type="button" class="btn-tpl-act is-test" onclick="openTestModal(this)" data-name="${escapeHtml(item.name)}" title="Send Test">
                                <i class="bi bi-send"></i> Test
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        });
    }
    $('#templatesTableBody').html(html);
}

function renderPagination(current, last) {
    let html = '';
    const $container = $('#paginationLinks');
    if (last > 1) {
        html += `<li class="page-item ${current === 1 ? 'disabled' : ''}">
            <a class="page-link" href="#" data-page="${current - 1}">&laquo;</a>
        </li>`;

        const start = Math.max(1, current - 2);
        const end = Math.min(last, current + 2);
        for (let i = start; i <= end; i++) {
            html += `<li class="page-item ${i === current ? 'active' : ''}">
                <a class="page-link" href="#" data-page="${i}">${i}</a>
            </li>`;
        }

        html += `<li class="page-item ${current === last ? 'disabled' : ''}">
            <a class="page-link" href="#" data-page="${current + 1}">&raquo;</a>
        </li>`;
    }
    $container.html(html);
}

$(document).on('click', '#paginationLinks .page-link', function(e) {
    e.preventDefault();
    const page = $(this).data('page');
    if (page && page !== currentPage) {
        loadTemplates(page);
    }
});

function updateRangeInfo(from, to, total) {
    if (!from || !to) {
        $('#templatesRangeInfo').text('Showing 0 of 0 entries');
        return;
    }
    $('#templatesRangeInfo').text(`Showing ${from}-${to} of ${total} entries`);
}

function showPreview(index) {
    const template = allTemplates[index];
    if (!template) return;

    $('#previewModalTitle').html(`<i class="bi bi-whatsapp me-2"></i>${escapeHtml(template.name)} — Preview`);
    $('#wa_preview_header, #wa_preview_body, #wa_preview_footer, #wa_preview_buttons').html('');

    if (template.components && template.components.length > 0) {
        template.components.forEach(comp => {
            if (comp.type === 'HEADER') {
                if (comp.format === 'TEXT') {
                    $('#wa_preview_header').text(comp.text);
                } else {
                    const icon = comp.format === 'DOCUMENT' ? 'bi-file-earmark-pdf' : (comp.format === 'VIDEO' ? 'bi-play-btn' : 'bi-image');
                    $('#wa_preview_header').html(`<div class="bg-secondary bg-opacity-25 rounded d-flex justify-content-center align-items-center mb-2" style="height: 100px;"><i class="bi ${icon} fs-1 text-secondary"></i></div>`);
                }
            } else if (comp.type === 'BODY') {
                let text = escapeHtml(comp.text || '');
                text = text.replace(/\{\{(\d+)\}\}/g, '<span class="bg-warning text-dark px-1 rounded mx-1">@{{$1}}</span>');
                $('#wa_preview_body').html(text);
            } else if (comp.type === 'FOOTER') {
                $('#wa_preview_footer').text(comp.text);
            } else if (comp.type === 'BUTTONS' && comp.buttons) {
                let buttonsHtml = '';
                comp.buttons.forEach(btn => {
                    const icon = btn.type === 'URL' ? 'bi-box-arrow-up-right' : (btn.type === 'PHONE_NUMBER' ? 'bi-telephone' : 'bi-reply');
                    buttonsHtml += `<button type="button" class="btn btn-light btn-sm w-100 text-primary border shadow-sm fw-bold"><i class="bi ${icon} me-1"></i> ${escapeHtml(btn.text)}</button>`;
                });
                $('#wa_preview_buttons').html(buttonsHtml);
            }
        });
    } else {
        $('#wa_preview_body').html('<pre class="small mb-0">' + escapeHtml(JSON.stringify(template, null, 2)) + '</pre>');
    }

    $('#previewTemplateModal').modal('show');
}

function openMappingModal(index) {
    const template = allTemplates[index];
    if (!template) return;

    $('#mapModalTitle').html(`<i class="bi bi-diagram-3 me-2"></i>Map Variables — ${escapeHtml(template.name)}`);
    $('#map_template_name').val(template.name);
    $('#mapping_container').html('<div class="text-center text-muted py-3"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading variables...</div>');
    $('#mapVariablesModal').modal('show');

    $.ajax({
        url: `/whatsapp-templates/mapping/${encodeURIComponent(template.name)}`,
        type: 'GET',
        success: function(res) {
            renderMappingForm(template, res.mapping);
        },
        error: function() {
            renderMappingForm(template, null);
        }
    });
}

function renderMappingForm(template, existingMapping) {
    const container = $('#mapping_container');
    container.html('');

    const mappings = existingMapping ? (existingMapping.mappings || {}) : {};
    const mediaUrls = existingMapping ? (existingMapping.media_urls || {}) : {};

    if (template.variables && template.variables.length > 0) {
        let html = '';
        template.variables.forEach(variable => {
            const safeVar = escapeHtml(variable);
            if (variable.startsWith('header_')) {
                const existingImg = mediaUrls[variable]
                    ? `<div class="mt-2"><a href="${escapeHtml(mediaUrls[variable])}" target="_blank" class="small text-primary fw-semibold"><i class="bi bi-paperclip me-1"></i>View current media</a></div>`
                    : '';
                html += `
                    <div class="mb-3">
                        <label class="form-label">${safeVar} (Image / Document)</label>
                        <input type="file" class="form-control" name="media[${safeVar}]" accept="image/*,application/pdf">
                        ${existingImg}
                    </div>
                `;
            } else {
                const mapValue = mappings[variable] || '';
                html += `
                    <div class="mb-3">
                        <label class="form-label">${safeVar}</label>
                        <select class="form-select no-nx-select" name="mappings[${safeVar}]" required>
                            <option value="">-- Map to CRM field --</option>
                            <option value="name" ${mapValue === 'name' ? 'selected' : ''}>Name</option>
                            <option value="phone_number" ${mapValue === 'phone_number' ? 'selected' : ''}>Phone Number</option>
                            <option value="company_name" ${mapValue === 'company_name' ? 'selected' : ''}>Company Name</option>
                        </select>
                    </div>
                `;
            }
        });
        container.html(html);
    } else {
        container.html('<div class="alert alert-info border-0 mb-0 small" style="border-radius: 10px;"><i class="bi bi-info-circle me-1"></i>This template does not require any dynamic variables to be mapped.</div>');
    }
}

$('#mapVariablesForm').submit(function(e) {
    e.preventDefault();
    $('#btn-save-mapping').prop('disabled', true).text('Saving...');

    const formData = new FormData(this);
    formData.append('_token', '{{ csrf_token() }}');

    const mappingObj = {};
    $(this).serializeArray().forEach(item => {
        if (item.name.startsWith('mappings[')) {
            const key = item.name.match(/\[(.*?)\]/)[1];
            mappingObj[key] = item.value;
        }
    });
    formData.set('mappings', JSON.stringify(mappingObj));

    $.ajax({
        url: `{{ route('whatsapp-templates.mapping.store') }}`,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(res) {
            $('#mapVariablesModal').modal('hide');
            showAlert('success', res.message);
        },
        error: function(xhr) {
            showAlert('error', xhr.responseJSON?.message || 'Error saving mapping.');
        },
        complete: function() {
            $('#btn-save-mapping').prop('disabled', false).text('Save Mapping');
        }
    });
});

function openTestModal(btnEl) {
    const templateName = $(btnEl).attr('data-name');
    $('#testMessageForm')[0].reset();
    $('#test_template_name').val(templateName);
    $('#testMessageModal').modal('show');
}

$('#testMessageForm').submit(function(e) {
    e.preventDefault();
    const btn = $('#btn-send-test');
    btn.prop('disabled', true).text('Sending...');

    const formData = new FormData(this);
    formData.append('_token', '{{ csrf_token() }}');

    $.ajax({
        url: `{{ route('whatsapp-templates.test') }}`,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(res) {
            $('#testMessageModal').modal('hide');
            showAlert('success', res.message);
        },
        error: function(xhr) {
            showAlert('error', xhr.responseJSON?.message || 'Error sending test message.');
        },
        complete: function() {
            btn.prop('disabled', false).text('Send Test');
        }
    });
});
</script>
@endpush
