@extends('layouts.app')

@section('title', 'Campaign Report: ' . $campaign->name)
@section('page_title', 'Campaign Report')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  .wa-report-workspace,
  .lms-top-bar {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
  }

  .wa-report-workspace {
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
  .soft-pill.is-success { background: #ECFDF5; color: #059669; border: 1px solid #A7F3D0; }
  .soft-pill.is-info    { background: #EFF6FF; color: #1D74F9; border: 1px solid #DBEAFE; }
  .soft-pill.is-warning { background: #FFFBEB; color: #D97706; border: 1px solid #FDE68A; }
  .soft-pill.is-danger  { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }
  .soft-pill.is-muted   { background: #F1F5F9; color: #475569; border: 1px solid #E2E8F0; }
</style>
@endpush

@section('content')
<div class="container-fluid wa-report-workspace">

  <!-- Workspace Breadcrumb & Header Bar -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / WhatsApp Management</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <a href="{{ route('whatsapp-campaigns.index') }}" style="color: #64748B; text-decoration: none; font-weight: 600; font-size: 12px;">Campaigns</a>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #0F172A; font-size: 12px; font-weight: 700;">Delivery Report</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
        <span class="lms-grad-word">Campaign</span>
        <span>Report — {{ $campaign->name }}</span>
        <span class="soft-pill {{ $campaign->status === 'Active' ? 'is-success' : ($campaign->status === 'Completed' ? 'is-info' : 'is-warning') }}">{{ $campaign->status }}</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Inspect per-recipient delivery statuses and failure logs for this campaign.</p>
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

      <a href="{{ route('whatsapp-campaigns.show', $campaign->id) }}" class="btn btn-sm btn-light border fw-semibold d-inline-flex align-items-center gap-1" style="height: 36px; border-radius: 8px; padding: 0 12px; font-size: 12.5px; color: #1D74F9;">
        <i class="bi bi-people"></i> Manage Audience
      </a>
      <a href="{{ route('whatsapp-campaigns.index') }}" class="btn btn-sm btn-light border fw-semibold d-inline-flex align-items-center gap-1" style="height: 36px; border-radius: 8px; padding: 0 12px; font-size: 12.5px;">
        <i class="bi bi-arrow-left"></i> Back
      </a>
    </div>
  </div>

  <!-- Interactive KPI Summary Row -->
  <div class="sm-kpi-row">
    <div class="sm-kpi-card is-active" data-kpi-status="" onclick="selectReportKpi('', this)">
      <div class="sm-kpi-icon" style="background: #EFF6FF; color: #1D74F9;">
        <i class="bi bi-people-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Members</div>
        <div style="font-size: 22px; font-weight: 800; color: #0F172A; line-height: 1.2;">{{ $totalMembers }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">All targeted recipients</div>
      </div>
    </div>

    <div class="sm-kpi-card" data-kpi-status="sent" onclick="selectReportKpi('sent', this)">
      <div class="sm-kpi-icon" style="background: #ECFDF5; color: #059669;">
        <i class="bi bi-check-circle-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Delivered / Sent</div>
        <div style="font-size: 22px; font-weight: 800; color: #059669; line-height: 1.2;">{{ $sentCount }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Completed dispatches</div>
      </div>
    </div>

    <div class="sm-kpi-card" data-kpi-status="pending" onclick="selectReportKpi('pending', this)">
      <div class="sm-kpi-icon" style="background: #FFFBEB; color: #D97706;">
        <i class="bi bi-hourglass-split"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Pending</div>
        <div style="font-size: 22px; font-weight: 800; color: #D97706; line-height: 1.2;">{{ $pendingCount }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Awaiting status callback</div>
      </div>
    </div>

    <div class="sm-kpi-card" data-kpi-status="failed" onclick="selectReportKpi('failed', this)">
      <div class="sm-kpi-icon" style="background: #FEF2F2; color: #DC2626;">
        <i class="bi bi-x-circle-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Failed</div>
        <div style="font-size: 22px; font-weight: 800; color: #DC2626; line-height: 1.2;">{{ $failedCount }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Undelivered messages</div>
      </div>
    </div>
  </div>

  <!-- Search & Control Toolbar -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="reportSearch" placeholder="Search by recipient name, phone, or error reason..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none;">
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
    </div>
  </div>

  <!-- Collapsible Filter Drawer -->
  <div id="filterDrawer" class="lms-filter-drawer" style="display: none; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 14px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);">
    <div class="row g-3">
      <div class="col-md-4">
        <label for="reportStatusFilter" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-funnel me-1 text-primary"></i> Delivery Status</label>
        <select class="form-select form-select-sm no-nx-select" id="reportStatusFilter" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Status</option>
          <option value="sent">Sent / Delivered / Read</option>
          <option value="pending">Pending</option>
          <option value="failed">Failed</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Delivery Report Table -->
  <div class="lms-table-wrap">
    <div class="table-responsive" style="max-height: calc(100vh - 330px); overflow-y: auto;">
      <table class="table lms-table align-middle m-0" id="reportTable">
        <thead>
          <tr>
            <th class="ps-3" style="min-width: 210px;">Recipient</th>
            <th style="width: 170px;">Phone Number</th>
            <th style="width: 150px;">Delivery Status</th>
            <th class="pe-3" style="min-width: 220px;">Error / Failure Reason</th>
          </tr>
        </thead>
        <tbody>
          @forelse($campaign->members as $member)
            @php
              $statusLower = strtolower($member->status ?? 'unknown');
              $statusGroup = 'pending';
              $pillCls = 'is-muted';
              if (in_array($statusLower, ['delivered', 'read', 'completed'])) {
                  $pillCls = 'is-success';
                  $statusGroup = 'sent';
              } elseif ($statusLower === 'sent') {
                  $pillCls = 'is-info';
                  $statusGroup = 'sent';
              } elseif ($statusLower === 'failed') {
                  $pillCls = 'is-danger';
                  $statusGroup = 'failed';
              } elseif ($statusLower === 'pending') {
                  $pillCls = 'is-warning';
                  $statusGroup = 'pending';
              }
              $displayName = $member->name ?: '-';
              $initial = strtoupper(mb_substr($displayName !== '-' ? $displayName : 'R', 0, 1));
            @endphp
            <tr class="report-row" data-status-group="{{ $statusGroup }}">
              <td class="ps-3">
                <div class="d-flex align-items-center gap-2">
                  <span class="emp-avatar">{{ $initial }}</span>
                  <span class="fw-bold text-dark" style="font-size: 13px;">{{ $displayName }}</span>
                </div>
              </td>
              <td><span class="fw-semibold text-dark">{{ $member->phone_number ?? '-' }}</span></td>
              <td><span class="soft-pill {{ $pillCls }}">{{ $member->status ?? 'Unknown' }}</span></td>
              <td class="pe-3 text-danger small">{{ $member->error_message ?? '-' }}</td>
            </tr>
          @empty
            <tr id="reportEmptyInitial">
              <td colspan="4" class="text-center py-5 text-muted">No members found in this campaign.</td>
            </tr>
          @endforelse
          <tr id="reportNoMatchRow" style="display: none;">
            <td colspan="4" class="text-center py-5 text-muted">No recipients match the current filters.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function updateReportFilterBadge() {
    const val = $('#reportStatusFilter').val();
    if (val) {
        $('#filterCountBadge').text('1').show();
    } else {
        $('#filterCountBadge').hide();
    }
}

function selectReportKpi(status, el) {
    $('.sm-kpi-card').removeClass('is-active');
    if (el) $(el).addClass('is-active');
    $('#reportStatusFilter').val(status);
    updateReportFilterBadge();
    filterReportRows();
}

function filterReportRows() {
    const q = ($('#reportSearch').val() || '').toLowerCase();
    const statusFilter = $('#reportStatusFilter').val();
    let visibleCount = 0;
    const totalRows = $('.report-row').length;

    $('.report-row').each(function() {
        const text = $(this).text().toLowerCase();
        const group = $(this).data('status-group');
        const matchQ = !q || text.includes(q);
        const matchS = !statusFilter || group === statusFilter;
        if (matchQ && matchS) {
            $(this).show();
            visibleCount++;
        } else {
            $(this).hide();
        }
    });

    if (totalRows > 0 && visibleCount === 0) {
        $('#reportNoMatchRow').show();
    } else {
        $('#reportNoMatchRow').hide();
    }
}

$(function() {
    $('#toggleFilterBtn').on('click', function() {
        $('#filterDrawer').slideToggle(200);
    });

    $('#reportSearch').on('keyup', filterReportRows);
    $('#reportStatusFilter').on('change', function() {
        const val = $(this).val() || '';
        $('.sm-kpi-card').removeClass('is-active');
        $(`.sm-kpi-card[data-kpi-status="${val}"]`).addClass('is-active');
        updateReportFilterBadge();
        filterReportRows();
    });

    $('#resetFiltersBtn').on('click', function() {
        $('#reportSearch').val('');
        $('#reportStatusFilter').val('');
        $('.sm-kpi-card').removeClass('is-active');
        $('.sm-kpi-card[data-kpi-status=""]').addClass('is-active');
        updateReportFilterBadge();
        filterReportRows();
    });
});
</script>
@endpush
