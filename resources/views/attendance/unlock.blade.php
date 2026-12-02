@extends('layouts.app')

@section('title', 'Unlock Attendance')
@section('page_title', 'Unlock Attendance')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  .unlock-workspace,
  .lms-top-bar,
  .modal {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
  }

  .unlock-workspace {
    padding: 0 1.25rem 2rem;
    color: #0F172A;
  }

  /* ── KPI Summary Cards ── */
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
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .sm-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.05);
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

  .remark-trigger {
    cursor: pointer;
    color: #334155;
    border-bottom: 1px dashed #94A3B8;
    transition: color 0.15s ease;
  }
  .remark-trigger:hover {
    color: #1D74F9;
    border-bottom-color: #1D74F9;
  }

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
<div class="container-fluid unlock-workspace">
  <div id="alertBox"></div>

  <!-- Workspace Breadcrumb & Header Bar -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / Workforce</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <a href="{{ route('attendance') }}" style="color: #64748B; text-decoration: none; font-weight: 600; font-size: 12px;">Attendance</a>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #0F172A; font-size: 12px; font-weight: 700;">Unlock Attendance</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Unlock</span>
        <span>Attendance</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Reopen posted attendance dates for edits and audit unlock activity logs.</p>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <div class="lms-ws-tabs">
        <a href="{{ route('attendance') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-person-check"></i>
          <span>Mark Attendance</span>
        </a>
        <a href="{{ route('attendance.approval') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-check2-circle"></i>
          <span>Approval</span>
        </a>
        <a href="{{ route('attendance.unlock') }}" class="lms-ws-tab active" style="text-decoration: none;">
          <i class="bi bi-unlock"></i>
          <span>Unlock Logs</span>
        </a>
      </div>

      <button type="button" id="btnUnlockDateModal" data-bs-toggle="modal" data-bs-target="#unlockDateModal" class="btn btn-sm text-white fw-bold d-inline-flex align-items-center gap-1" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px; height: 36px; padding: 0 15px; font-size: 12.5px; box-shadow: 0 4px 12px rgba(29, 116, 249, 0.25); white-space: nowrap;">
        <i class="bi bi-unlock"></i> Unlock Attendance Date
      </button>
    </div>
  </div>

  <!-- Live KPI Summary Row -->
  <div class="sm-kpi-row">
    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #EFF6FF; color: #1D74F9;">
        <i class="bi bi-journal-check"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Unlock Logs</div>
        <div style="font-size: 22px; font-weight: 800; color: #0F172A; line-height: 1.2;" id="stat_approved_count">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Filtered audit entries</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #FAF5FF; color: #7C3AED;">
        <i class="bi bi-calendar2-week"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Unlocked This Month</div>
        <div style="font-size: 22px; font-weight: 800; color: #7C3AED; line-height: 1.2;" id="stat_month_count">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Reopenings in current month</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #FFFBEB; color: #D97706;">
        <i class="bi bi-lock-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Currently Locked Dates</div>
        <div style="font-size: 22px; font-weight: 800; color: #D97706; line-height: 1.2;" id="stat_locked_dates">0</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Distinct dates posted & locked</div>
      </div>
    </div>
  </div>

  <!-- Search & Control Toolbar -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="searchInput" placeholder="Search by reason or unlocked by user..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none;">
      </div>
    </div>

    <div class="d-flex align-items-center gap-2">
      <button type="button" id="toggleFilterBtn" class="lms-btn-filter" style="display: inline-flex; align-items: center; gap: 6px; height: 38px; padding: 0 14px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-size: 13px; font-weight: 600; cursor: pointer;">
        <i class="bi bi-sliders2"></i> Filters
        <span id="filterCountBadge" style="display: none; padding: 1px 6px; font-size: 10px; border-radius: 10px; background: #1D74F9; color: #fff; font-weight: 700;">0</span>
      </button>
      <button type="button" id="resetFiltersBtn" onclick="resetAndRefresh()" class="btn btn-sm btn-light border" style="height: 38px; border-radius: 9px; font-size: 12px; font-weight: 600; color: #64748B; padding: 0 12px;">
        <i class="bi bi-arrow-counterclockwise"></i> Reset
      </button>
      <button type="button" id="btnRefreshUnlock" onclick="fetchAttendance(1)" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" style="height: 38px; border-radius: 9px; font-weight: 600; font-size: 12px; padding: 0 12px;">
        <i class="bi bi-arrow-clockwise"></i> Refresh
      </button>
    </div>
  </div>

  <!-- Collapsible Filter Drawer -->
  <div id="filterDrawer" class="lms-filter-drawer" style="display: none; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 14px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);">
    <div class="row g-3">
      <div class="col-md-4">
        <label for="filterFromDate" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-calendar-event me-1 text-primary"></i> Unlocked Date From</label>
        <input type="date" class="form-control form-control-sm" id="filterFromDate" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
      </div>
      <div class="col-md-4">
        <label for="filterToDate" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-calendar-check me-1 text-primary"></i> Unlocked Date To</label>
        <input type="date" class="form-control form-control-sm" id="filterToDate" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
      </div>
    </div>
  </div>

  <!-- Unlock Logs Table -->
  <div class="lms-table-wrap">
    <div class="table-responsive" style="max-height: calc(100vh - 320px); overflow-y: auto;">
      <table class="table lms-table align-middle m-0" id="attendanceTable">
        <thead>
          <tr>
            <th class="ps-3" style="width: 190px;">Action Timestamp</th>
            <th style="width: 190px;">Unlocked Attendance Date</th>
            <th style="min-width: 240px;">Reason</th>
            <th style="min-width: 180px;">Unlocked By</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td colspan="4" class="text-center py-5 text-muted">
              <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading unlock logs...
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 px-1">
    <div class="text-muted small" id="unlockRangeInfo">Showing 0-0 of 0 entries</div>
    <div id="paginationLinks"></div>
  </div>
</div>

<!-- Unlock Date Modal -->
<div class="modal fade proj-modal" id="unlockDateModal" tabindex="-1" aria-labelledby="unlockDateModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold mb-0" id="unlockDateModalLabel"><i class="bi bi-unlock me-2"></i>Unlock Attendance by Date</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="unlock_date_input" class="form-label">Select Attendance Date to Unlock <span class="text-danger">*</span></label>
          <input type="date" id="unlock_date_input" class="form-control" value="{{ \Carbon\Carbon::today()->toDateString() }}">
        </div>
        <div class="mb-0">
          <label for="unlockReason" class="form-label">Reason for Unlocking <span class="text-danger">*</span></label>
          <textarea id="unlockReason" class="form-control" rows="3" placeholder="Enter reason for unlocking attendance..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Cancel</button>
        <button type="button" class="btn btn-sm text-white fw-bold px-4" onclick="unlockByDate()" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">Continue</button>
      </div>
    </div>
  </div>
</div>

<!-- Confirmation Modal -->
<div class="modal fade proj-modal" id="confirmationModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(135deg, #D97706 0%, #F59E0B 100%);">
        <h6 class="modal-title fw-bold mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Confirm Unlock</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <p class="text-muted small mb-0">You are about to unlock all attendance records for <span id="confirmDateSpan" class="fw-bold text-dark"></span>. This allows edits and re-posting.</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Cancel</button>
        <button type="button" class="btn btn-sm text-white fw-bold px-3" id="btnExecuteUnlock" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">Yes, Unlock</button>
      </div>
    </div>
  </div>
</div>

<!-- Full Reason Modal -->
<div class="modal fade proj-modal" id="reasonModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold mb-0"><i class="bi bi-card-text me-2"></i>Unlock Reason</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p id="fullReasonBody" class="text-dark mb-0" style="font-size: 13.5px; line-height: 1.6; white-space: pre-wrap; word-break: break-word;"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Close</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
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
    if (!name) return 'S';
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
    setTimeout(() => { $('#alertBox .alert').alert('close'); }, 5000);
}

function updateFilterBadge() {
    let count = 0;
    if ($('#filterFromDate').val()) count++;
    if ($('#filterToDate').val()) count++;
    if (count > 0) {
        $('#filterCountBadge').text(count).show();
    } else {
        $('#filterCountBadge').hide();
    }
}

$(document).ready(function() {
    let currentPage = 1;

    $('#toggleFilterBtn').on('click', function() {
        $('#filterDrawer').slideToggle(200);
    });

    $('#filterFromDate, #filterToDate').on('change', function() {
        updateFilterBadge();
        fetchAttendance(1);
    });

    window.fetchAttendance = function(page = 1) {
        currentPage = page;
        const searchTerm = $('#searchInput').val();
        const fromDate = $('#filterFromDate').val();
        const toDate = $('#filterToDate').val();

        $('#attendanceTable tbody').html(`
            <tr>
                <td colspan="4" class="text-center py-5 text-muted">
                    <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading unlock logs...
                </td>
            </tr>
        `);

        $.ajax({
            url: "{{ route('attendance.unlock.fetch') }}",
            type: 'GET',
            data: { page, search: searchTerm, from_date: fromDate, to_date: toDate },
            success: function(response) {
                const data = response.data || [];
                $('#stat_approved_count').text(response.total || 0);
                $('#stat_month_count').text(response.this_month_count || 0);
                $('#stat_locked_dates').text(response.locked_dates_count || 0);
                $('#unlockRangeInfo').text(`Showing ${response.from || 0}-${response.to || 0} of ${response.total || 0} entries`);

                let rows = '';
                if (data.length > 0) {
                    data.forEach(function(item) {
                        const fullReason = item.reason || '';
                        const shortReason = fullReason.length > 50 ? fullReason.substring(0, 50) + '...' : fullReason;
                        const reasonHtml = fullReason.length > 50
                            ? `<span class="remark-trigger" data-reason="${escapeHtml(fullReason)}" onclick="showFullReason(this)">${escapeHtml(shortReason)}</span>`
                            : escapeHtml(fullReason || '-');

                        rows += `
                            <tr>
                                <td class="ps-3"><span style="font-size: 12.5px; color: #475569; font-weight: 600;">${escapeHtml(item.created_at || item.date)}</span></td>
                                <td>
                                    <span class="badge" style="background: #EFF6FF; color: #1D74F9; border: 1px solid #DBEAFE; font-size: 11.5px; font-weight: 700; padding: 4px 10px; border-radius: 6px;">
                                        <i class="bi bi-calendar3 me-1"></i>${escapeHtml(item.unlock_date)}
                                    </span>
                                </td>
                                <td>${reasonHtml}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="emp-avatar">${getInitials(item.unlocked_by)}</span>
                                        <span class="fw-semibold text-dark" style="font-size: 13px;">${escapeHtml(item.unlocked_by)}</span>
                                    </div>
                                </td>
                            </tr>
                        `;
                    });
                } else {
                    rows = '<tr><td colspan="4" class="text-center py-5 text-muted">No unlock logs found matching your filters.</td></tr>';
                }
                $('#attendanceTable tbody').html(rows);

                if (response.links) {
                    let linkHtml = '';
                    response.links.forEach(link => {
                        const label = String(link.label).replace('&laquo;', '«').replace('&raquo;', '»');
                        if (link.url) {
                            const activeClass = link.active ? 'active' : '';
                            linkHtml += `<li class="page-item ${activeClass}"><a class="page-link" href="#" onclick="event.preventDefault(); fetchAttendance(${link.url.split('page=')[1]})">${label}</a></li>`;
                        } else {
                            linkHtml += `<li class="page-item disabled"><span class="page-link">${label}</span></li>`;
                        }
                    });
                    $('#paginationLinks').html(`<ul class="pagination pagination-sm mb-0">${linkHtml}</ul>`);
                }
            },
            error: function() {
                $('#attendanceTable tbody').html('<tr><td colspan="4" class="text-center py-5 text-danger">Failed to load unlock logs.</td></tr>');
            }
        });
    }

    window.showFullReason = function(elOrText) {
        const reason = typeof elOrText === 'string' ? elOrText : $(elOrText).attr('data-reason');
        $('#fullReasonBody').text(reason || '');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('reasonModal')).show();
    }

    window.unlockByDate = function() {
        const date = $('#unlock_date_input').val();
        const reason = ($('#unlockReason').val() || '').trim();

        if (!date) {
            alert('Please select a date');
            return;
        }
        if (!reason) {
            alert('Please provide a reason for unlocking');
            return;
        }

        $('#confirmDateSpan').text(date);
        bootstrap.Modal.getOrCreateInstance(document.getElementById('unlockDateModal')).hide();
        bootstrap.Modal.getOrCreateInstance(document.getElementById('confirmationModal')).show();
    }

    $('#btnExecuteUnlock').on('click', function() {
        const date = $('#unlock_date_input').val();
        const reason = $('#unlockReason').val();
        const btn = $(this);
        const originalText = btn.html();

        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Processing...');

        $.post("{{ route('attendance.unlock-by-date') }}", {
            _token: '{{ csrf_token() }}',
            date: date,
            reason: reason
        }, function(res) {
            btn.prop('disabled', false).html(originalText);
            if (res.success) {
                $('#unlockReason').val('');
                bootstrap.Modal.getInstance(document.getElementById('confirmationModal')).hide();
                showAlert('success', res.message);
                fetchAttendance(1);
            } else {
                bootstrap.Modal.getInstance(document.getElementById('confirmationModal')).hide();
                bootstrap.Modal.getOrCreateInstance(document.getElementById('unlockDateModal')).show();
                showAlert('error', res.message || 'Unlock failed.');
            }
        }).fail(function(xhr) {
            btn.prop('disabled', false).html(originalText);
            bootstrap.Modal.getInstance(document.getElementById('confirmationModal')).hide();
            bootstrap.Modal.getOrCreateInstance(document.getElementById('unlockDateModal')).show();
            showAlert('error', 'Error: ' + (xhr.responseJSON ? xhr.responseJSON.message : 'Unknown error'));
        });
    });

    $('#searchInput').on('keyup', function() {
        clearTimeout(window.searchTimeout);
        window.searchTimeout = setTimeout(() => fetchAttendance(1), 400);
    });

    window.resetAndRefresh = function() {
        $('#searchInput').val('');
        $('#filterFromDate').val('');
        $('#filterToDate').val('');
        updateFilterBadge();
        fetchAttendance(1);
    }

    fetchAttendance();
});
</script>
@endpush
