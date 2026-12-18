@extends('layouts.app')

@section('title', 'Email Delivery Logs')
@section('page_title', 'Email Alerts Delivery Logs')

@push('styles')
<style>
    .logs-container {
        padding: 0.75rem;
        background: transparent;
    }
    .metric-card {
        background: #fff;
        border-radius: 12px;
        padding: 1rem 1.15rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }
    .logs-table-card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
    }
    .logs-table-card .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .logs-table {
        margin-bottom: 0;
        font-size: 0.85rem;
        min-width: 760px;
    }
    .logs-table th {
        background: #f8fafc;
        color: #334155;
        font-weight: 700;
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        vertical-align: middle;
        padding: 0.75rem 0.9rem;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }
    .logs-table td {
        vertical-align: middle;
        padding: 0.7rem 0.9rem;
        border-bottom: 1px solid #f1f5f9;
        white-space: nowrap;
    }
    .logs-table tbody tr:hover {
        background-color: #f8faff;
    }
    .btn-view-log {
        background: linear-gradient(135deg, #1D74F9 0%, #7C3AED 100%) !important;
        color: #fff !important;
        border: none !important;
        border-radius: 8px !important;
        padding: 0.35rem 0.75rem !important;
        font-size: 0.78rem !important;
        font-weight: 600 !important;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
        box-shadow: 0 2px 8px rgba(29, 116, 249, 0.22);
        transition: opacity 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
    }
    .btn-view-log:hover {
        opacity: 0.94;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(124, 58, 237, 0.28);
        color: #fff !important;
    }
    .badge-soft-success {
        background: #ecfdf5;
        color: #059669;
        font-weight: 600;
        border: 1px solid #a7f3d0;
        border-radius: 999px;
    }
    .badge-soft-danger {
        background: #fef2f2;
        color: #dc2626;
        font-weight: 600;
        border: 1px solid #fecaca;
        border-radius: 999px;
    }
    .loading-overlay {
        position: relative;
    }
    .loading-overlay::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(255, 255, 255, 0.65);
        z-index: 10;
        border-radius: 12px;
    }
    /* Clean Bootstrap 5 Pagination matching Workorio Theme */
    .pagination-wrapper {
        background: #fff;
        padding: 0.85rem 1rem !important;
    }
    .pagination-wrapper nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
    }
    .pagination-wrapper .pagination {
        margin-bottom: 0;
        flex-wrap: wrap;
        gap: 4px;
    }
    .pagination-wrapper .page-link {
        border-radius: 8px !important;
        border: 1px solid #e2e8f0;
        color: #334155;
        font-size: 0.82rem;
        font-weight: 600;
        padding: 0.35rem 0.7rem;
        min-width: 34px;
        text-align: center;
        box-shadow: none !important;
    }
    .pagination-wrapper .page-link:hover {
        background: #eef4ff;
        border-color: #bfdbfe;
        color: #1D74F9;
    }
    .pagination-wrapper .page-item.active .page-link {
        background: linear-gradient(135deg, #1D74F9 0%, #7C3AED 100%) !important;
        border-color: transparent !important;
        color: #fff !important;
        box-shadow: 0 2px 8px rgba(29, 116, 249, 0.25) !important;
    }
    .pagination-wrapper .page-item.disabled .page-link {
        background: #f8fafc;
        color: #94a3b8;
        border-color: #e2e8f0;
    }
    .pagination-wrapper svg {
        width: 14px !important;
        height: 14px !important;
    }

    @media (max-width: 768px) {
        .logs-container {
            padding: 0.45rem;
        }
        .metric-card {
            padding: 0.85rem;
        }
        .pagination-wrapper nav {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        .pagination-wrapper .pagination {
            justify-content: center;
        }
        .pagination-wrapper .page-link {
            padding: 0.3rem 0.55rem;
            font-size: 0.78rem;
            min-width: 30px;
        }
    }
</style>
@endpush

@section('content')
<div class="logs-container">
    <!-- Header Page Row -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-envelope-paper-heart-fill text-primary me-2"></i>Email Alerts Delivery Logs
            </h5>
            <small class="text-muted">Monitor dispatched automated emails, verify recipient delivery history, and inspect errors.</small>
        </div>
    </div>

    <!-- Top KPI Cards -->
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="metric-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Today's Sent Mails</span>
                    <h4 class="fw-bold text-success mb-0 mt-1">{{ number_format($todaySentCount) }}</h4>
                </div>
                <div class="rounded-circle p-3 bg-success bg-opacity-10 text-success">
                    <i class="bi bi-check-circle-fill fs-4"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Today's Failures</span>
                    <h4 class="fw-bold {{ $todayFailedCount > 0 ? 'text-danger' : 'text-muted' }} mb-0 mt-1">
                        {{ number_format($todayFailedCount) }}
                    </h4>
                </div>
                <div class="rounded-circle p-3 {{ $todayFailedCount > 0 ? 'bg-danger bg-opacity-10 text-danger' : 'bg-secondary bg-opacity-10 text-muted' }}">
                    <i class="bi bi-exclamation-triangle-fill fs-4"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Total Lifetime Logs</span>
                    <h4 class="fw-bold text-primary mb-0 mt-1">{{ number_format($totalLogsCount) }}</h4>
                </div>
                <div class="rounded-circle p-3 bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-database-fill fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Bar (AJAX Enabled) -->
    <div class="metric-card mb-3">
        <form id="logsFilterForm" class="row g-2 align-items-center">
            <div class="col-12 col-md-3">
                <input type="text" id="logSearch" name="search" class="form-control form-control-sm" placeholder="Search recipient email, name or subject..." value="{{ request('search') }}" autocomplete="off">
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <select id="logMailCode" name="mail_code" class="form-select form-select-sm">
                    <option value="">All Mail Types</option>
                    @foreach($alerts as $alert)
                        <option value="{{ $alert->mail_code }}" {{ request('mail_code') == $alert->mail_code ? 'selected' : '' }}>
                            {{ $alert->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select id="logStatus" name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>🟢 Sent</option>
                    <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>🔴 Failed</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <input type="date" id="logDate" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
            </div>
            <div class="col-12 col-md-2 d-flex justify-content-end">
                <button type="button" id="btnResetLogsFilter" class="btn btn-sm btn-outline-secondary w-100" title="Reset Filters" style="border-radius: 8px; min-height: 32px; font-weight: 600;">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                </button>
            </div>
        </form>
    </div>

    <!-- Logs Table Container (AJAX Enabled) -->
    <div class="logs-table-card" id="logsTableWrapper">
        @include('software-setup.email-alerts.logs-table', ['logs' => $logs])
    </div>
</div>

<!-- Modal Details -->
<div class="modal fade" id="logDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold" id="logModalTitle">
                    <i class="bi bi-info-circle text-primary me-2"></i>Email Delivery Audit Details
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="logModalBody">
                <!-- Dynamically populated -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let logDebounceTimer = null;
    const logModal = new bootstrap.Modal(document.getElementById('logDetailsModal'));
    const modalBody = document.getElementById('logModalBody');

    function fetchLogs(pageUrl = null) {
        const $wrapper = $('#logsTableWrapper');
        $wrapper.addClass('loading-overlay');

        const url = pageUrl || "{{ route('software-setup.email-alerts.logs') }}";
        const data = pageUrl ? {} : {
            search: $('#logSearch').val(),
            mail_code: $('#logMailCode').val(),
            status: $('#logStatus').val(),
            date: $('#logDate').val()
        };

        $.ajax({
            url: url,
            type: "GET",
            data: data,
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function(resp) {
                $wrapper.html(resp.html);
            },
            error: function(xhr) {
                console.error("Failed to load logs:", xhr);
            },
            complete: function() {
                $wrapper.removeClass('loading-overlay');
            }
        });
    }

    // Submit form AJAX
    $('#logsFilterForm').on('submit', function(e) {
        e.preventDefault();
        fetchLogs();
    });

    // Dropdown and Date changes
    $('#logMailCode, #logStatus, #logDate').on('change', function() {
        fetchLogs();
    });

    // Debounced text search
    $('#logSearch').on('input', function() {
        clearTimeout(logDebounceTimer);
        logDebounceTimer = setTimeout(function() {
            fetchLogs();
        }, 350);
    });

    // Reset filters
    $('#btnResetLogsFilter').on('click', function() {
        $('#logSearch').val('');
        $('#logMailCode').val('');
        $('#logStatus').val('');
        $('#logDate').val('');
        fetchLogs();
    });

    // Pagination clicks AJAX
    $(document).on('click', '#logsTableWrapper .pagination a', function(e) {
        e.preventDefault();
        let pageUrl = $(this).attr('href');
        if (pageUrl) {
            fetchLogs(pageUrl);
        }
    });

    // View Details Modal
    $(document).on('click', '.btn-view-log', function() {
        const data = JSON.parse(this.getAttribute('data-log'));

        let statusBadge = data.status === 'sent' 
            ? '<span class="badge badge-soft-success px-2 py-1"><i class="bi bi-check2-circle me-1"></i>Sent Successfully</span>'
            : '<span class="badge badge-soft-danger px-2 py-1"><i class="bi bi-x-circle me-1"></i>Failed Delivery</span>';

        let html = `
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="text-muted small fw-semibold">Alert Type</label>
                    <div class="fw-bold text-dark">${data.alert_name} <code class="small">(${data.mail_code})</code></div>
                </div>
                <div class="col-md-6">
                    <label class="text-muted small fw-semibold">Delivery Status</label>
                    <div>${statusBadge}</div>
                </div>
                <div class="col-md-6">
                    <label class="text-muted small fw-semibold">Recipient</label>
                    <div class="fw-bold">${data.recipient_name} &lt;${data.recipient_email}&gt;</div>
                </div>
                <div class="col-md-6">
                    <label class="text-muted small fw-semibold">Dispatched At</label>
                    <div class="fw-bold">${data.sent_at}</div>
                </div>
                <div class="col-12">
                    <label class="text-muted small fw-semibold">Subject</label>
                    <div class="p-2 bg-light border rounded text-dark">${data.subject || 'N/A'}</div>
                </div>
        `;

        if (data.status === 'failed' && data.error_message) {
            html += `
                <div class="col-12">
                    <label class="text-danger small fw-semibold">Error Message / SMTP Trace</label>
                    <div class="p-2 bg-danger bg-opacity-10 border border-danger rounded text-danger small font-monospace">
                        ${data.error_message}
                    </div>
                </div>
            `;
        }

        if (data.meta && Object.keys(data.meta).length > 0) {
            html += `
                <div class="col-12">
                    <label class="text-muted small fw-semibold">Context Metadata</label>
                    <pre class="p-2 bg-light border rounded small mb-0 font-monospace">${JSON.stringify(data.meta, null, 2)}</pre>
                </div>
            `;
        }

        html += `</div>`;
        modalBody.innerHTML = html;
        logModal.show();
    });
});
</script>
@endpush
