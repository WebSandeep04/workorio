@extends('layouts.app')

@section('title', 'WhatsApp Campaigns')
@section('page_title', 'WhatsApp Campaigns')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  .wa-workspace,
  .lms-top-bar,
  .modal {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
  }

  .wa-workspace {
    padding: 0 1.25rem 2rem;
    color: #0F172A;
  }

  /* ── KPI Summary Cards ── */
  .sm-kpi-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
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
  .soft-pill.is-draft     { background: #FFFBEB; color: #D97706; border: 1px solid #FDE68A; }
  .soft-pill.is-active    { background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; }
  .soft-pill.is-completed { background: #EFF6FF; color: #1D74F9; border: 1px solid #DBEAFE; }

  /* ── Action Buttons ── */
  .proj-act-btn {
    width: 28px;
    height: 28px;
    border-radius: 7px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    border: 1px solid transparent;
    transition: all 0.15s ease;
    cursor: pointer;
    background: #FFFFFF;
    text-decoration: none;
  }
  .proj-act-btn.is-view     { color: #0284C7; background: #F0F9FF; border-color: #BAE6FD; }
  .proj-act-btn.is-view:hover { background: #0284C7; color: #FFFFFF; }
  .proj-act-btn.is-edit     { color: #1D74F9; background: #EFF6FF; border-color: #DBEAFE; }
  .proj-act-btn.is-edit:hover { background: #1D74F9; color: #FFFFFF; }
  .proj-act-btn.is-send     { color: #059669; background: #ECFDF5; border-color: #A7F3D0; }
  .proj-act-btn.is-send:hover { background: #059669; color: #FFFFFF; }
  .proj-act-btn.is-report   { color: #7C3AED; background: #FAF5FF; border-color: #E9D5FF; }
  .proj-act-btn.is-report:hover { background: #7C3AED; color: #FFFFFF; }
  .proj-act-btn.is-delete   { color: #DC2626; background: #FEF2F2; border-color: #FEE2E2; }
  .proj-act-btn.is-delete:hover { background: #DC2626; color: #FFFFFF; }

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
  .proj-modal .form-control:focus,
  .proj-modal .form-select:focus {
    border-color: #1D74F9;
    box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.12);
  }
</style>
@endpush

@section('content')
<div class="container-fluid wa-workspace">
  <div id="alertBox"></div>

  <!-- Workspace Breadcrumb & Header Bar -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / WhatsApp Management</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #0F172A; font-size: 12px; font-weight: 700;">Campaigns</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">WhatsApp</span>
        <span>Campaigns</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Create broadcast campaigns, build recipient lists, dispatch MSG91 templates, and track delivery.</p>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <div class="lms-ws-tabs">
        <a href="{{ route('whatsapp-campaigns.index') }}" class="lms-ws-tab active" style="text-decoration: none;">
          <i class="bi bi-whatsapp"></i>
          <span>Campaigns</span>
        </a>
        <a href="{{ route('whatsapp-inbox.index') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-chat-left-dots"></i>
          <span>Inbox</span>
        </a>
        <a href="{{ route('whatsapp-templates.index') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-layout-text-window"></i>
          <span>Templates</span>
        </a>
      </div>

      <button type="button" onclick="openCreateModal()" class="btn btn-sm text-white fw-bold d-inline-flex align-items-center gap-1" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px; height: 36px; padding: 0 15px; font-size: 12.5px; box-shadow: 0 4px 12px rgba(29, 116, 249, 0.25); white-space: nowrap;">
        <i class="bi bi-plus-lg"></i> New Campaign
      </button>
    </div>
  </div>

  <!-- Interactive KPI Summary Row -->
  <div class="sm-kpi-row">
    <div class="sm-kpi-card is-active" data-kpi-status="" onclick="selectCampaignKpi('', this)">
      <div class="sm-kpi-icon" style="background: #EFF6FF; color: #1D74F9;">
        <i class="bi bi-megaphone"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Campaigns</div>
        <div style="font-size: 22px; font-weight: 800; color: #0F172A; line-height: 1.2;" id="summary-total">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">All WhatsApp broadcasts</div>
      </div>
    </div>

    <div class="sm-kpi-card" data-kpi-status="Active" onclick="selectCampaignKpi('Active', this)">
      <div class="sm-kpi-icon" style="background: #ECFDF5; color: #059669;">
        <i class="bi bi-broadcast"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Active Campaigns</div>
        <div style="font-size: 22px; font-weight: 800; color: #059669; line-height: 1.2;" id="summary-active">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Currently running</div>
      </div>
    </div>

    <div class="sm-kpi-card" data-kpi-status="Completed" onclick="selectCampaignKpi('Completed', this)">
      <div class="sm-kpi-icon" style="background: #FAF5FF; color: #7C3AED;">
        <i class="bi bi-check2-all"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Completed</div>
        <div style="font-size: 22px; font-weight: 800; color: #7C3AED; line-height: 1.2;" id="summary-completed">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Dispatched via MSG91</div>
      </div>
    </div>

    <div class="sm-kpi-card" data-kpi-status="Draft" onclick="selectCampaignKpi('Draft', this)">
      <div class="sm-kpi-icon" style="background: #FFFBEB; color: #D97706;">
        <i class="bi bi-pencil-square"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Draft Campaigns</div>
        <div style="font-size: 22px; font-weight: 800; color: #D97706; line-height: 1.2;" id="summary-draft">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Ready for audience setup</div>
      </div>
    </div>
  </div>

  <!-- Search & Control Toolbar -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="filter_search" placeholder="Search campaigns by name..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none;">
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
      <button type="button" id="btnRefreshCampaigns" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" style="height: 38px; border-radius: 9px; font-weight: 600; font-size: 12px; padding: 0 12px;">
        <i class="bi bi-arrow-clockwise"></i> Refresh
      </button>
    </div>
  </div>

  <!-- Collapsible Filter Drawer -->
  <div id="filterDrawer" class="lms-filter-drawer" style="display: none; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 14px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);">
    <div class="row g-3">
      <div class="col-md-4">
        <label for="filter_status" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-funnel me-1 text-primary"></i> Status</label>
        <select class="form-select form-select-sm no-nx-select" id="filter_status" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Status</option>
          <option value="Draft">Draft</option>
          <option value="Active">Active</option>
          <option value="Completed">Completed</option>
        </select>
      </div>
      <div class="col-md-4">
        <label for="filter_from_date" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-calendar-event me-1 text-primary"></i> Created From</label>
        <input type="date" class="form-control form-control-sm" id="filter_from_date" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
      </div>
      <div class="col-md-4">
        <label for="filter_to_date" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-calendar-check me-1 text-primary"></i> Created To</label>
        <input type="date" class="form-control form-control-sm" id="filter_to_date" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
      </div>
    </div>
  </div>

  <!-- Campaigns Table -->
  <div class="lms-table-wrap">
    <div class="table-responsive" style="max-height: calc(100vh - 330px); overflow-y: auto;">
      <table class="table lms-table align-middle m-0" id="campaigns_table">
        <thead>
          <tr>
            <th class="ps-3" style="min-width: 240px;">Campaign</th>
            <th style="width: 125px;">Audience</th>
            <th style="width: 135px;">Sent / Delivered</th>
            <th style="width: 105px;">Failed</th>
            <th style="width: 120px;">Status</th>
            <th style="width: 130px;">Created At</th>
            <th class="text-end pe-3" style="min-width: 175px;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td colspan="7" class="text-center py-5 text-muted">
              <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading WhatsApp campaigns...
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 px-1">
    <div class="text-muted small" id="campaignsRangeInfo">Showing 0 of 0 entries</div>
    <ul class="pagination mb-0" id="paginationLinks"></ul>
  </div>
</div>

<!-- Create Campaign Modal -->
<div class="modal fade proj-modal" id="createCampaignModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold mb-0"><i class="bi bi-megaphone me-2"></i>Create New Campaign</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="createCampaignForm">
        <div class="modal-body">
          <div class="mb-0">
            <label for="create_name" class="form-label">Campaign Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="create_name" name="name" required placeholder="e.g. Festive Offer Broadcast">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Cancel</button>
          <button type="submit" class="btn btn-sm text-white fw-bold px-4" id="btn-create" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">Create Campaign</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Campaign Modal -->
<div class="modal fade proj-modal" id="editCampaignModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Campaign</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editCampaignForm">
        <input type="hidden" id="edit_id" name="id">
        <div class="modal-body">
          <div class="mb-3">
            <label for="edit_name" class="form-label">Campaign Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="edit_name" name="name" required>
          </div>
          <div class="mb-0">
            <label for="edit_status" class="form-label">Status <span class="text-danger">*</span></label>
            <select class="form-select no-nx-select" id="edit_status" name="status" required>
              <option value="Draft">Draft</option>
              <option value="Active">Active</option>
              <option value="Completed">Completed</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Cancel</button>
          <button type="submit" class="btn btn-sm text-white fw-bold px-4" id="btn-update" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Send Campaign Modal -->
<div class="modal fade proj-modal" id="sendCampaignModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(135deg, #059669 0%, #10B981 100%);">
        <h6 class="modal-title fw-bold mb-0"><i class="bi bi-whatsapp me-2"></i>Send Campaign via MSG91</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="sendCampaignForm">
        <input type="hidden" id="send_campaign_id" name="id">
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="send_template" class="form-label">Select MSG91 Template <span class="text-danger">*</span></label>
                <select class="form-select no-nx-select" id="send_template" name="template_name" required>
                  <option value="">Loading templates...</option>
                </select>
              </div>
              <div id="dynamic_variables_container"></div>
              <div class="alert alert-info border-0 small mb-0" style="border-radius: 10px;">
                <i class="bi bi-info-circle me-1"></i> Make sure template variables are mapped under <a href="{{ route('whatsapp-templates.index') }}" class="fw-bold">Templates</a> before sending.
              </div>
            </div>
            <div class="col-md-6 d-flex justify-content-center align-items-center rounded-3 p-4" style="background-color: #EFEAE2; min-height: 280px;">
              <div id="whatsapp_preview_container" style="width: 100%; max-width: 340px; display: none;">
                <div class="p-3" style="background-color: #DCF8C6; border-radius: 0px 10px 10px 10px; box-shadow: 0 2px 6px rgba(15, 23, 42, 0.12);">
                  <div id="wa_preview_header" class="fw-bold mb-2 text-dark"></div>
                  <div id="wa_preview_body" class="mb-1 text-dark" style="font-size: 0.9rem; line-height: 1.45; white-space: pre-wrap;"></div>
                  <div id="wa_preview_footer" class="text-muted d-flex justify-content-end" style="font-size: 0.72rem; margin-top: 4px;"></div>
                </div>
                <div id="wa_preview_buttons" class="mt-2 d-flex flex-column gap-1"></div>
              </div>
              <div id="whatsapp_preview_placeholder" class="text-muted text-center w-100 bg-white p-4 rounded-3 border">
                <i class="bi bi-whatsapp fs-1 text-success"></i>
                <p class="mt-2 mb-0 fw-bold small">Select a template to preview message</p>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Cancel</button>
          <button type="submit" class="btn btn-sm btn-success fw-bold px-4" id="btn-send" style="border-radius: 8px;"><i class="bi bi-send me-1"></i> Send Now</button>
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
let msg91Templates = [];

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
    if ($('#filter_status').val()) count++;
    if ($('#filter_from_date').val()) count++;
    if ($('#filter_to_date').val()) count++;
    if (count > 0) {
        $('#filterCountBadge').text(count).show();
    } else {
        $('#filterCountBadge').hide();
    }
}

function selectCampaignKpi(status, el) {
    $('.sm-kpi-card').removeClass('is-active');
    if (el) $(el).addClass('is-active');
    $('#filter_status').val(status);
    updateFilterBadge();
    loadCampaigns(1);
}

$(document).ready(function() {
    $('#toggleFilterBtn').on('click', function() {
        $('#filterDrawer').slideToggle(200);
    });

    $('#filter_search').on('keyup', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadCampaigns(1), 350);
    });

    $('#filter_status, #filter_from_date, #filter_to_date').on('change', function() {
        const sVal = $('#filter_status').val() || '';
        $('.sm-kpi-card').removeClass('is-active');
        $(`.sm-kpi-card[data-kpi-status="${sVal}"]`).addClass('is-active');
        updateFilterBadge();
        loadCampaigns(1);
    });

    $('#resetFiltersBtn').on('click', function() {
        $('#filter_search').val('');
        $('#filter_status').val('');
        $('#filter_from_date').val('');
        $('#filter_to_date').val('');
        $('.sm-kpi-card').removeClass('is-active');
        $('.sm-kpi-card[data-kpi-status=""]').addClass('is-active');
        updateFilterBadge();
        loadCampaigns(1);
    });

    $('#btnRefreshCampaigns').on('click', function() {
        loadCampaigns(1);
    });

    loadCampaigns(1);
});

function loadCampaigns(page = 1) {
    currentPage = page;
    $('#campaigns_table tbody').html('<tr><td colspan="7" class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading WhatsApp campaigns...</td></tr>');

    $.ajax({
        url: `{{ route('whatsapp-campaigns.fetch') }}?page=${page}`,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            search: $('#filter_search').val(),
            status: $('#filter_status').val(),
            from_date: $('#filter_from_date').val(),
            to_date: $('#filter_to_date').val(),
        },
        success: function(response) {
            const data = response.campaigns.data || [];
            let html = '';

            if (response.summary) {
                $('#summary-total').text(response.summary.total || 0);
                $('#summary-active').text(response.summary.active || 0);
                $('#summary-completed').text(response.summary.completed || 0);
                $('#summary-draft').text(response.summary.draft || 0);
            }

            if (data.length === 0) {
                html = '<tr><td colspan="7" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-3 d-block mb-2"></i>No campaigns found matching your criteria.</td></tr>';
            } else {
                data.forEach(campaign => {
                    let statusClass = 'is-draft';
                    if (campaign.status === 'Active') statusClass = 'is-active';
                    else if (campaign.status === 'Completed') statusClass = 'is-completed';

                    const date = campaign.created_at ? new Date(campaign.created_at).toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' }) : '-';
                    const safeNameAttr = escapeHtml(campaign.name);

                    html += `
                        <tr>
                            <td class="ps-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-light text-secondary border" style="font-size: 11px;">#${campaign.id}</span>
                                    <a href="/whatsapp-campaigns/${campaign.id}" class="fw-bold text-dark text-decoration-none" style="font-size: 13px;">${safeNameAttr}</a>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark border" style="font-weight: 700; font-size: 11.5px;"><i class="bi bi-people me-1 text-primary"></i>${campaign.members_count || 0}</span></td>
                            <td><span class="fw-bold text-success">${campaign.sent_count || 0}</span></td>
                            <td><span class="fw-bold text-danger">${campaign.failed_count || 0}</span></td>
                            <td><span class="soft-pill ${statusClass}">${escapeHtml(campaign.status)}</span></td>
                            <td><span style="font-size: 12.5px; color: #475569;">${escapeHtml(date)}</span></td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <a href="/whatsapp-campaigns/${campaign.id}" class="proj-act-btn is-view" title="Manage Audience">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <button type="button" class="proj-act-btn is-edit" onclick="openEditModal(${campaign.id}, this)" data-name="${safeNameAttr}" data-status="${escapeHtml(campaign.status)}" title="Edit Campaign">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="proj-act-btn is-send" onclick="openSendModal(${campaign.id})" title="Send Campaign">
                                        <i class="bi bi-send"></i>
                                    </button>
                                    <a href="/whatsapp-campaigns/${campaign.id}/report-view" class="proj-act-btn is-report" title="Delivery Report">
                                        <i class="bi bi-card-list"></i>
                                    </a>
                                    ${campaign.status === 'Draft' ? `
                                    <button type="button" class="proj-act-btn is-delete" onclick="deleteCampaign(${campaign.id})" title="Delete Draft">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    ` : ''}
                                </div>
                            </td>
                        </tr>
                    `;
                });
            }

            $('#campaigns_table tbody').html(html);
            buildSimplePagination($('#paginationLinks'), response.campaigns.current_page, response.campaigns.last_page);
            updateRangeInfo(response.campaigns.from, response.campaigns.to, response.campaigns.total);
        },
        error: function() {
            $('#campaigns_table tbody').html('<tr><td colspan="7" class="text-center text-danger py-5">Error loading campaigns.</td></tr>');
        }
    });
}

function openCreateModal() {
    $('#createCampaignForm')[0].reset();
    $('#createCampaignModal').modal('show');
}

function openEditModal(id, btnEl) {
    $('#edit_id').val(id);
    $('#edit_name').val($(btnEl).attr('data-name'));
    $('#edit_status').val($(btnEl).attr('data-status'));
    $('#editCampaignModal').modal('show');
}

$('#createCampaignForm').submit(function(e) {
    e.preventDefault();
    $('#btn-create').prop('disabled', true).text('Creating...');

    $.ajax({
        url: `{{ route('whatsapp-campaigns.store') }}`,
        type: 'POST',
        data: $(this).serialize() + '&_token={{ csrf_token() }}',
        success: function(res) {
            $('#createCampaignModal').modal('hide');
            loadCampaigns(currentPage);
            showAlert('success', res.message);
        },
        error: function() {
            showAlert('error', 'Error creating campaign.');
        },
        complete: function() {
            $('#btn-create').prop('disabled', false).text('Create Campaign');
        }
    });
});

$('#editCampaignForm').submit(function(e) {
    e.preventDefault();
    $('#btn-update').prop('disabled', true).text('Saving...');
    const id = $('#edit_id').val();

    $.ajax({
        url: `/whatsapp-campaigns/${id}`,
        type: 'PUT',
        data: $(this).serialize() + '&_token={{ csrf_token() }}',
        success: function(res) {
            $('#editCampaignModal').modal('hide');
            loadCampaigns(currentPage);
            showAlert('success', res.message);
        },
        error: function() {
            showAlert('error', 'Error updating campaign.');
        },
        complete: function() {
            $('#btn-update').prop('disabled', false).text('Save Changes');
        }
    });
});

function deleteCampaign(id) {
    if (!confirm('Are you sure you want to delete this campaign?')) return;
    $.ajax({
        url: `/whatsapp-campaigns/${id}`,
        type: 'DELETE',
        data: { _token: '{{ csrf_token() }}' },
        success: function(res) {
            loadCampaigns(currentPage);
            showAlert('success', res.message);
        },
        error: function() {
            showAlert('error', 'Error deleting campaign.');
        }
    });
}

function buildSimplePagination($container, current, last) {
    let html = '';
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
        loadCampaigns(page);
    }
});

function updateRangeInfo(from, to, total) {
    if (!from || !to) {
        $('#campaignsRangeInfo').text('Showing 0 of 0 entries');
        return;
    }
    $('#campaignsRangeInfo').text(`Showing ${from}-${to} of ${total} entries`);
}

function openSendModal(id) {
    $('#send_campaign_id').val(id);
    $('#send_template').html('<option value="">Loading templates...</option>');
    $('#dynamic_variables_container').html('');
    $('#whatsapp_preview_container').hide();
    $('#whatsapp_preview_placeholder').show();
    $('#sendCampaignModal').modal('show');

    $.ajax({
        url: `{{ route('whatsapp-campaigns.fetch-msg91-templates') }}`,
        type: 'GET',
        success: function(res) {
            if (res.success) {
                msg91Templates = res.data || [];
                let html = '<option value="">-- Select Template --</option>';
                msg91Templates.forEach(t => {
                    html += `<option value="${escapeHtml(t.name)}">${escapeHtml(t.name)}</option>`;
                });
                $('#send_template').html(html);
            } else {
                $('#send_template').html(`<option value="">Error: ${escapeHtml(res.message)}</option>`);
            }
        },
        error: function(xhr) {
            const msg = xhr.responseJSON?.message || 'Failed to load templates. Ensure MSG91 Settings are configured.';
            $('#send_template').html(`<option value="">Error: ${escapeHtml(msg)}</option>`);
        }
    });
}

$(document).on('change', '#send_template', function() {
    const selectedTemplateName = $(this).val();
    const container = $('#dynamic_variables_container');
    const previewContainer = $('#whatsapp_preview_container');
    const previewPlaceholder = $('#whatsapp_preview_placeholder');
    container.html('');

    if (!selectedTemplateName) {
        previewContainer.hide();
        previewPlaceholder.show();
        return;
    }

    const template = msg91Templates.find(t => t.name === selectedTemplateName);
    if (template) {
        previewPlaceholder.hide();
        previewContainer.show();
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
    }
});

$('#sendCampaignForm').submit(function(e) {
    e.preventDefault();
    if (!confirm('Are you sure you want to send this campaign? This action cannot be undone.')) return;

    $('#btn-send').prop('disabled', true).text('Sending...');
    const id = $('#send_campaign_id').val();
    const formData = new FormData(this);
    formData.append('_token', '{{ csrf_token() }}');

    $.ajax({
        url: `/whatsapp-campaigns/${id}/send`,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(res) {
            $('#sendCampaignModal').modal('hide');
            loadCampaigns(currentPage);
            showAlert('success', res.message);
        },
        error: function(xhr) {
            const msg = xhr.responseJSON?.message || 'Error sending campaign.';
            showAlert('error', msg);
        },
        complete: function() {
            $('#btn-send').prop('disabled', false).html('<i class="bi bi-send me-1"></i> Send Now');
        }
    });
});
</script>
@endpush
