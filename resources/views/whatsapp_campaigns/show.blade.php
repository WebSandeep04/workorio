@extends('layouts.app')

@section('title', 'Campaign Audience — ' . $whatsapp_campaign->name)
@section('page_title', 'Campaign: ' . $whatsapp_campaign->name)

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  .wa-show-workspace,
  .lms-top-bar,
  .modal {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
  }

  .wa-show-workspace {
    padding: 0 1.25rem 2rem;
    color: #0F172A;
  }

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

  .saas-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    overflow: hidden;
  }
  .saas-card-header {
    background: #F8FAFC;
    border-bottom: 1px solid #E2E8F0;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .emp-avatar {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: linear-gradient(135deg, #EFF6FF 0%, #F3E8FF 100%);
    color: #1D74F9;
    font-size: 11px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #DBEAFE;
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
  .soft-pill.is-pending  { background: #FFFBEB; color: #D97706; border: 1px solid #FDE68A; }
  .soft-pill.is-sent     { background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; }
  .soft-pill.is-failed   { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }
  .soft-pill.is-source   { background: #EFF6FF; color: #1D74F9; border: 1px solid #DBEAFE; }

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
  }
  .proj-act-btn.is-delete { color: #DC2626; background: #FEF2F2; border-color: #FEE2E2; }
  .proj-act-btn.is-delete:hover { background: #DC2626; color: #FFFFFF; }

  /* ── Hostinger Modals ── */
  .proj-modal .modal-content {
    border-radius: 14px;
    border: 1px solid #E2E8F0;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.16);
  }
  .proj-modal .modal-header {
    background: linear-gradient(135deg, #059669 0%, #10B981 100%);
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
<div class="container-fluid wa-show-workspace">
  <div id="alertBox"></div>

  @if(session('success'))
    <div class="alert alert-success border-0 shadow-sm mb-3" style="border-radius: 10px; font-size: 13px;">
      <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    </div>
  @endif

  <!-- Workspace Breadcrumb & Header Bar -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / WhatsApp Management</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <a href="{{ route('whatsapp-campaigns.index') }}" style="color: #64748B; text-decoration: none; font-weight: 600; font-size: 12px;">Campaigns</a>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #0F172A; font-size: 12px; font-weight: 700;">{{ $whatsapp_campaign->name }}</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
        <span class="lms-grad-word">Campaign</span>
        <span>Audience — {{ $whatsapp_campaign->name }}</span>
        <span class="soft-pill {{ $whatsapp_campaign->status === 'Active' ? 'is-sent' : ($whatsapp_campaign->status === 'Completed' ? 'is-source' : 'is-pending') }}">{{ $whatsapp_campaign->status }}</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Import leads, prospects, customers, or calling lists and manage campaign recipients.</p>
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

      <a href="{{ route('whatsapp-campaigns.index') }}" class="btn btn-sm btn-light border fw-semibold d-inline-flex align-items-center gap-1" style="height: 36px; border-radius: 8px; padding: 0 12px; font-size: 12.5px;">
        <i class="bi bi-arrow-left"></i> Back
      </a>
      <a href="{{ route('whatsapp-campaigns.report-view', $whatsapp_campaign->id) }}" class="btn btn-sm btn-light border fw-semibold d-inline-flex align-items-center gap-1" style="height: 36px; border-radius: 8px; padding: 0 12px; font-size: 12.5px; color: #7C3AED;">
        <i class="bi bi-card-list"></i> Report
      </a>
      <button type="button" onclick="openSendModal({{ $whatsapp_campaign->id }})" class="btn btn-sm text-white fw-bold d-inline-flex align-items-center gap-1" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px; height: 36px; padding: 0 15px; font-size: 12.5px; box-shadow: 0 4px 12px rgba(29, 116, 249, 0.25);">
        <i class="bi bi-send"></i> Send Campaign
      </button>
    </div>
  </div>

  <!-- Live Audience KPI Row -->
  <div class="sm-kpi-row">
    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #EFF6FF; color: #1D74F9;">
        <i class="bi bi-people-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Audience</div>
        <div style="font-size: 22px; font-weight: 800; color: #0F172A; line-height: 1.2;" id="kpiTotalMembers">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Recipients in campaign</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #ECFDF5; color: #059669;">
        <i class="bi bi-check-circle-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Sent / Delivered</div>
        <div style="font-size: 22px; font-weight: 800; color: #059669; line-height: 1.2;" id="kpiSentMembers">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Successfully delivered</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #FFFBEB; color: #D97706;">
        <i class="bi bi-hourglass-split"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Pending</div>
        <div style="font-size: 22px; font-weight: 800; color: #D97706; line-height: 1.2;" id="kpiPendingMembers">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Queued to send</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #FEF2F2; color: #DC2626;">
        <i class="bi bi-x-circle-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Failed</div>
        <div style="font-size: 22px; font-weight: 800; color: #DC2626; line-height: 1.2;" id="kpiFailedMembers">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Delivery failures</div>
      </div>
    </div>
  </div>

  <!-- Add Members from Data Sources -->
  <div class="saas-card mb-3">
    <div class="saas-card-header">
      <div class="fw-bold text-dark" style="font-size: 14px;">
        <i class="bi bi-person-plus-fill text-primary me-2"></i>Add Members to Campaign
      </div>
      <span class="text-muted small">Select a CRM source to browse and import contacts</span>
    </div>
    <div class="p-3">
      <form id="add_members_form">
        @csrf
        <input type="hidden" id="campaign_id" value="{{ $whatsapp_campaign->id }}">
        <div class="row g-3">
          <div class="col-md-4">
            <label for="source_type" class="form-label text-muted small fw-semibold mb-1">Data Source</label>
            <select class="form-select form-select-sm no-nx-select" id="source_type" name="source_type" required style="border-radius: 8px; border-color: #E2E8F0; font-size: 13px;">
              <option value="">-- Select Source --</option>
              <option value="SalesRecord">Leads (Sales Records)</option>
              <option value="Prospectus">Prospectus</option>
              <option value="Customer">Customers</option>
              <option value="Calling">Calling Data</option>
              <option value="BusinessCardScan">Contact Mgmt (Business Cards)</option>
            </select>
          </div>
          <div class="col-md-4" id="calling_campaign_container" style="display: none;">
            <label for="calling_campaign_id" class="form-label text-muted small fw-semibold mb-1">Calling Campaign Filter</label>
            <select class="form-select form-select-sm no-nx-select" id="calling_campaign_id" name="calling_campaign_id" style="border-radius: 8px; border-color: #E2E8F0; font-size: 13px;">
              <option value="">-- All Calling Campaigns --</option>
              @foreach($callingCampaigns as $camp)
                <option value="{{ $camp->id }}">{{ $camp->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4" id="source_search_container" style="display: none;">
            <label for="source_search" class="form-label text-muted small fw-semibold mb-1">Search Source Records</label>
            <input type="text" class="form-control form-control-sm" id="source_search" placeholder="Search name or phone..." style="border-radius: 8px; border-color: #E2E8F0; font-size: 13px;">
          </div>
        </div>

        <div id="source_data_container" class="mt-3" style="display: none;">
          <div class="lms-table-wrap">
            <div class="table-responsive" style="max-height: 280px; overflow-y: auto;">
              <table class="table lms-table align-middle m-0" id="source_table">
                <thead>
                  <tr>
                    <th class="ps-3" style="width: 44px;"><input type="checkbox" class="form-check-input" id="select_all"></th>
                    <th style="width: 90px;">ID</th>
                    <th>Name</th>
                    <th class="pe-3">Phone</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-2">
            <div class="d-flex align-items-center gap-2">
              <button type="submit" class="btn btn-sm text-white fw-bold px-3" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px; height: 34px;">
                <i class="bi bi-plus-lg me-1"></i> Add Selected Members
              </button>
              <button type="button" class="btn btn-sm btn-success fw-bold px-3" id="add_all_members_btn" style="border-radius: 8px; height: 34px;">
                <i class="bi bi-people me-1"></i> Add All from Source
              </button>
            </div>

            <div class="d-flex align-items-center gap-2" id="pagination_controls" style="display: none !important;">
              <button type="button" class="btn btn-sm btn-light border" id="prev_page" disabled style="border-radius: 7px;">&laquo; Prev</button>
              <span id="page_info" class="text-muted small fw-semibold"></span>
              <button type="button" class="btn btn-sm btn-light border" id="next_page" disabled style="border-radius: 7px;">Next &raquo;</button>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Campaign Members Toolbar & Filter Drawer -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="campaign_members_search" placeholder="Search added members by name, phone, or source..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none;">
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
      <button type="button" id="btnRefreshMembers" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" style="height: 38px; border-radius: 9px; font-weight: 600; font-size: 12px; padding: 0 12px;">
        <i class="bi bi-arrow-clockwise"></i> Refresh
      </button>
    </div>
  </div>

  <!-- Collapsible Filter Drawer -->
  <div id="filterDrawer" class="lms-filter-drawer" style="display: none; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 14px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);">
    <div class="row g-3">
      <div class="col-md-4">
        <label for="filterMemberStatus" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-funnel me-1 text-primary"></i> Delivery Status</label>
        <select class="form-select form-select-sm no-nx-select" id="filterMemberStatus" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Status</option>
          <option value="pending">Pending</option>
          <option value="sent">Sent / Delivered / Read</option>
          <option value="failed">Failed</option>
        </select>
      </div>
      <div class="col-md-4">
        <label for="filterMemberSource" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-diagram-3 me-1 text-primary"></i> Source</label>
        <select class="form-select form-select-sm no-nx-select" id="filterMemberSource" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Sources</option>
          <option value="SalesRecord">SalesRecord</option>
          <option value="Prospectus">Prospectus</option>
          <option value="Customer">Customer</option>
          <option value="Calling">Calling</option>
          <option value="BusinessCardScan">BusinessCardScan</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Campaign Members Table -->
  <div class="lms-table-wrap">
    <div class="table-responsive" style="max-height: calc(100vh - 340px); overflow-y: auto;">
      <table class="table lms-table align-middle m-0">
        <thead>
          <tr>
            <th class="ps-3" style="min-width: 210px;">Name</th>
            <th style="width: 150px;">Phone Number</th>
            <th style="width: 150px;">Source</th>
            <th style="width: 125px;">Status</th>
            <th class="text-end pe-3" style="width: 90px;">Action</th>
          </tr>
        </thead>
        <tbody id="campaign_members_body">
          <tr>
            <td colspan="5" class="text-center py-5 text-muted">
              <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading members...
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Send Campaign Modal -->
<div class="modal fade proj-modal" id="sendCampaignModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">
      <div class="modal-header">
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
              <div class="alert alert-info border-0 small mb-0" style="border-radius: 10px;">
                <i class="bi bi-info-circle me-1"></i> Verify variable mappings in <a href="{{ route('whatsapp-templates.index') }}" class="fw-bold">Templates</a> before sending.
              </div>
            </div>
            <div class="col-md-6 d-flex justify-content-center align-items-center rounded-3 p-4" style="background-color: #EFEAE2; min-height: 260px;">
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
let selectedMembers = new Set();
let sourceSearchTimeout;
let loadedMembers = [];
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

function getInitials(name) {
    if (!name) return 'C';
    const parts = name.trim().split(/\s+/);
    return (parts[0][0] + (parts[1] ? parts[1][0] : '')).toUpperCase();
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
    if ($('#filterMemberStatus').val()) count++;
    if ($('#filterMemberSource').val()) count++;
    if (count > 0) {
        $('#filterCountBadge').text(count).show();
    } else {
        $('#filterCountBadge').hide();
    }
}

function fetchSourceData(page = 1) {
    const sourceType = document.getElementById('source_type').value;
    const search = document.getElementById('source_search').value;
    const container = document.getElementById('source_data_container');
    const searchContainer = document.getElementById('source_search_container');
    const tbody = document.querySelector('#source_table tbody');
    const paginationControls = document.getElementById('pagination_controls');
    const callingCampaignContainer = document.getElementById('calling_campaign_container');

    if (!sourceType) {
        container.style.display = 'none';
        searchContainer.style.display = 'none';
        callingCampaignContainer.style.display = 'none';
        return;
    }

    searchContainer.style.display = 'block';
    callingCampaignContainer.style.display = sourceType === 'Calling' ? 'block' : 'none';

    tbody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading...</td></tr>';
    container.style.display = 'block';
    paginationControls.style.setProperty('display', 'none', 'important');
    document.getElementById('select_all').checked = false;

    const callingCampaignId = document.getElementById('calling_campaign_id').value;

    fetch(`{{ route('whatsapp-campaigns.source-data') }}?source_type=${encodeURIComponent(sourceType)}&search=${encodeURIComponent(search)}&calling_campaign_id=${encodeURIComponent(callingCampaignId)}&page=${page}`)
        .then(response => response.json())
        .then(response => {
            const data = response.data;
            tbody.innerHTML = '';
            if (!data || data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-muted">No records found.</td></tr>';
                return;
            }

            data.forEach(item => {
                if (item.phone) {
                    const isChecked = selectedMembers.has(item.id.toString()) ? 'checked' : '';
                    tbody.innerHTML += `
                        <tr>
                            <td class="ps-3"><input type="checkbox" value="${item.id}" class="form-check-input member_checkbox" ${isChecked}></td>
                            <td><span class="badge bg-light text-secondary border">#${item.id}</span></td>
                            <td class="fw-semibold text-dark">${escapeHtml(item.name || 'N/A')}</td>
                            <td class="pe-3">${escapeHtml(item.phone)}</td>
                        </tr>
                    `;
                }
            });

            paginationControls.style.setProperty('display', 'flex', 'important');
            document.getElementById('page_info').textContent = `Page ${response.current_page} of ${response.last_page} (Total: ${response.total})`;
            document.getElementById('prev_page').disabled = !response.prev_page_url;
            document.getElementById('next_page').disabled = !response.next_page_url;
            currentPage = response.current_page;
        })
        .catch(() => {
            tbody.innerHTML = '<tr><td colspan="4" class="text-center text-danger py-4">Error loading source records.</td></tr>';
        });
}

document.getElementById('source_type').addEventListener('change', function() {
    currentPage = 1;
    selectedMembers.clear();
    document.getElementById('select_all').checked = false;
    document.getElementById('source_search').value = '';
    document.getElementById('calling_campaign_id').value = '';
    fetchSourceData(currentPage);
});

document.getElementById('calling_campaign_id').addEventListener('change', function() {
    currentPage = 1;
    fetchSourceData(currentPage);
});

document.getElementById('source_search').addEventListener('input', function() {
    clearTimeout(sourceSearchTimeout);
    sourceSearchTimeout = setTimeout(() => {
        currentPage = 1;
        fetchSourceData(currentPage);
    }, 450);
});

document.getElementById('prev_page').addEventListener('click', function() {
    fetchSourceData(currentPage - 1);
});

document.getElementById('next_page').addEventListener('click', function() {
    fetchSourceData(currentPage + 1);
});

document.getElementById('select_all').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.member_checkbox');
    const isChecked = this.checked;
    checkboxes.forEach(cb => {
        cb.checked = isChecked;
        if (isChecked) selectedMembers.add(cb.value);
        else selectedMembers.delete(cb.value);
    });
});

document.querySelector('#source_table tbody').addEventListener('change', function(e) {
    if (e.target.classList.contains('member_checkbox')) {
        if (e.target.checked) selectedMembers.add(e.target.value);
        else {
            selectedMembers.delete(e.target.value);
            document.getElementById('select_all').checked = false;
        }
    }
});

$(document).ready(function() {
    $('#toggleFilterBtn').on('click', function() {
        $('#filterDrawer').slideToggle(200);
    });

    $('#campaign_members_search').on('keyup', renderCampaignMembers);
    $('#filterMemberStatus, #filterMemberSource').on('change', function() {
        updateFilterBadge();
        renderCampaignMembers();
    });

    $('#resetFiltersBtn').on('click', function() {
        $('#campaign_members_search').val('');
        $('#filterMemberStatus').val('');
        $('#filterMemberSource').val('');
        updateFilterBadge();
        renderCampaignMembers();
    });

    $('#btnRefreshMembers').on('click', function() {
        loadCampaignMembers();
    });

    loadCampaignMembers();

    $('#add_members_form').on('submit', function(e) {
        e.preventDefault();
        if (selectedMembers.size === 0) {
            showAlert('error', 'Please select at least one member to add.');
            return;
        }

        const campaignId = $('#campaign_id').val();
        const submitBtn = $(this).find('button[type="submit"]');
        const orig = submitBtn.html();
        submitBtn.prop('disabled', true).text('Adding...');

        $.ajax({
            url: `/whatsapp-campaigns/${campaignId}/add-members`,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                source_type: $('#source_type').val(),
                calling_campaign_id: $('#calling_campaign_id').val(),
                member_ids: Array.from(selectedMembers)
            },
            success: function(response) {
                showAlert('success', response.message);
                loadCampaignMembers();
                selectedMembers.clear();
                document.getElementById('select_all').checked = false;
                document.querySelectorAll('.member_checkbox').forEach(cb => cb.checked = false);
            },
            error: function() {
                showAlert('error', 'Error adding members. Make sure you selected at least one member.');
            },
            complete: function() {
                submitBtn.prop('disabled', false).html(orig);
            }
        });
    });

    $('#add_all_members_btn').on('click', function() {
        const sourceType = $('#source_type').val();
        if (!sourceType) {
            showAlert('error', 'Please select a source type first.');
            return;
        }
        if (!confirm(`Are you sure you want to add ALL members from ${sourceType}?`)) return;

        const campaignId = $('#campaign_id').val();
        const btn = $(this);
        const orig = btn.html();
        btn.prop('disabled', true).text('Adding ALL...');

        $.ajax({
            url: `/whatsapp-campaigns/${campaignId}/add-members`,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                source_type: sourceType,
                calling_campaign_id: $('#calling_campaign_id').val(),
                select_all: 1
            },
            success: function(response) {
                showAlert('success', response.message);
                loadCampaignMembers();
                selectedMembers.clear();
                document.getElementById('select_all').checked = false;
                document.querySelectorAll('.member_checkbox').forEach(cb => cb.checked = false);
            },
            error: function() {
                showAlert('error', 'Error adding members.');
            },
            complete: function() {
                btn.prop('disabled', false).html(orig);
            }
        });
    });
});

function loadCampaignMembers() {
    const campaignId = $('#campaign_id').val();
    const tbody = $('#campaign_members_body');
    tbody.html('<tr><td colspan="5" class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading members...</td></tr>');

    $.ajax({
        url: `/whatsapp-campaigns/${campaignId}/fetch-members`,
        type: 'POST',
        data: { _token: '{{ csrf_token() }}' },
        success: function(response) {
            loadedMembers = response.members || [];
            updateMemberKpis();
            renderCampaignMembers();
        },
        error: function() {
            tbody.html('<tr><td colspan="5" class="text-center text-danger py-5">Error loading members.</td></tr>');
        }
    });
}

function updateMemberKpis() {
    const total = loadedMembers.length;
    const sent = loadedMembers.filter(m => ['sent', 'delivered', 'read', 'completed'].includes((m.status || '').toLowerCase())).length;
    const failed = loadedMembers.filter(m => (m.status || '').toLowerCase() === 'failed').length;
    const pending = loadedMembers.filter(m => (m.status || '').toLowerCase() === 'pending').length;

    $('#kpiTotalMembers').text(total);
    $('#kpiSentMembers').text(sent);
    $('#kpiPendingMembers').text(pending);
    $('#kpiFailedMembers').text(failed);
}

function renderCampaignMembers() {
    const tbody = $('#campaign_members_body');
    const query = ($('#campaign_members_search').val() || '').toLowerCase();
    const statusFilter = ($('#filterMemberStatus').val() || '').toLowerCase();
    const sourceFilter = $('#filterMemberSource').val();

    const filtered = loadedMembers.filter(member => {
        const sourceName = (member.source_type || '').split('\\').pop();
        const statusLow = (member.status || '').toLowerCase();

        const matchSearch = !query ||
            (member.name || '').toLowerCase().includes(query) ||
            (member.phone_number || '').toLowerCase().includes(query) ||
            sourceName.toLowerCase().includes(query);

        let matchStatus = true;
        if (statusFilter === 'sent') matchStatus = ['sent', 'delivered', 'read', 'completed'].includes(statusLow);
        else if (statusFilter) matchStatus = statusLow === statusFilter;

        const matchSource = !sourceFilter || sourceName === sourceFilter;
        return matchSearch && matchStatus && matchSource;
    });

    if (filtered.length === 0) {
        tbody.html('<tr><td colspan="5" class="text-center py-5 text-muted">No members found.</td></tr>');
        return;
    }

    let html = '';
    filtered.forEach(member => {
        const sourceName = (member.source_type || '').split('\\').pop() || '-';
        const statusLow = (member.status || 'Pending').toLowerCase();
        let statusCls = 'is-pending';
        if (['sent', 'delivered', 'read', 'completed'].includes(statusLow)) statusCls = 'is-sent';
        else if (statusLow === 'failed') statusCls = 'is-failed';

        const memberName = member.name || 'N/A';

        html += `
            <tr>
                <td class="ps-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="emp-avatar">${getInitials(memberName)}</span>
                        <span class="fw-bold text-dark" style="font-size: 13px;">${escapeHtml(memberName)}</span>
                    </div>
                </td>
                <td><span class="fw-semibold text-dark">${escapeHtml(member.phone_number || 'No Phone')}</span></td>
                <td><span class="soft-pill is-source">${escapeHtml(sourceName)}</span></td>
                <td><span class="soft-pill ${statusCls}">${escapeHtml(member.status || 'Pending')}</span></td>
                <td class="text-end pe-3">
                    <button type="button" class="proj-act-btn is-delete" onclick="removeMember(${member.id})" title="Remove Member">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    tbody.html(html);
}

function removeMember(memberId) {
    if (!confirm('Are you sure you want to remove this member?')) return;
    $.ajax({
        url: `/whatsapp-campaigns/member/${memberId}`,
        type: 'DELETE',
        data: { _token: '{{ csrf_token() }}' },
        success: function(res) {
            showAlert('success', res.message || 'Member removed.');
            loadCampaignMembers();
        },
        error: function() {
            showAlert('error', 'Error removing member.');
        }
    });
}

function openSendModal(id) {
    $('#send_campaign_id').val(id);
    $('#send_template').html('<option value="">Loading templates...</option>');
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
    const previewContainer = $('#whatsapp_preview_container');
    const previewPlaceholder = $('#whatsapp_preview_placeholder');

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
        }
    }
});

$('#sendCampaignForm').submit(function(e) {
    e.preventDefault();
    if (!confirm('Are you sure you want to send this campaign? This action cannot be undone.')) return;

    $('#btn-send').prop('disabled', true).text('Sending...');
    const id = $('#send_campaign_id').val();

    $.ajax({
        url: `/whatsapp-campaigns/${id}/send`,
        type: 'POST',
        data: $(this).serialize() + '&_token={{ csrf_token() }}',
        success: function(res) {
            $('#sendCampaignModal').modal('hide');
            loadCampaignMembers();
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
