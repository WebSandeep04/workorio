@extends('layouts.app')

@section('content')
@push('styles')
<style>
  @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap');

  body {
    font-family: 'Montserrat', sans-serif !important;
    background-color: #f4f5f7;
  }

  .container-fluid {
    padding: 0.5rem;
  }

  .report-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.75rem;
    margin-bottom: 1rem;
  }

  .report-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
  }

  .report-subtitle {
    font-size: 0.8rem;
    color: #64748b;
    margin: 0;
  }

  .preset-group {
    display: flex;
    gap: 0.4rem;
    flex-wrap: wrap;
  }

  .btn-preset {
    border: 1px solid #cbd5e1;
    background: #fff;
    color: #334155;
    border-radius: 8px;
    padding: 0.35rem 0.75rem;
    font-size: 0.78rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.18s ease;
  }

  .btn-preset:hover {
    border-color: #1D74F9;
    color: #1D74F9;
  }

  .btn-preset.active {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    color: #fff;
    border-color: transparent;
    box-shadow: 0 3px 10px rgba(29, 116, 249, 0.22);
  }

  /* Summary Cards */
  .summary-cards {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 0.75rem;
    margin-bottom: 1rem;
  }

  .summary-card {
    background: #fff;
    border-radius: 10px;
    border: 1px solid #eceef3;
    padding: 0.85rem;
    box-shadow: 0px 4px 10px rgba(15, 23, 42, 0.04);
    display: flex;
    align-items: center;
    gap: 0.75rem;
  }

  .summary-card-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .summary-card-icon i {
    font-size: 1.25rem;
    color: #fff;
  }

  .icon-blue { background: linear-gradient(135deg, #3b82f6, #60a5fa); }
  .icon-green { background: linear-gradient(135deg, #10b981, #34d399); }
  .icon-red { background: linear-gradient(135deg, #ef4444, #f87171); }
  .icon-purple { background: linear-gradient(135deg, #8b5cf6, #a78bfa); }
  .icon-teal { background: linear-gradient(135deg, #0d9488, #2dd4bf); }

  .summary-card-content {
    flex-grow: 1;
    min-width: 0;
  }

  .summary-card-label {
    font-size: 0.72rem;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.03em;
  }

  .summary-card-value {
    font-size: 1.35rem;
    font-weight: 700;
    line-height: 1.2;
    color: #0f172a;
    margin-top: 2px;
  }

  .summary-card-meta {
    font-size: 0.7rem;
    color: #64748b;
    margin-top: 2px;
  }

  /* Filter bar */
  .filter-bar {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr)) auto;
    gap: 0.65rem;
    background: #fff;
    padding: 0.9rem 1rem;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    margin-bottom: 1rem;
    align-items: end;
  }

  .filter-field label {
    display: block;
    font-size: 0.72rem;
    font-weight: 700;
    color: #64748b;
    margin-bottom: 0.25rem;
  }

  .form-select-custom, .form-control-custom {
    width: 100%;
    background: #f8fafc;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 0.42rem 0.65rem;
    font-size: 0.82rem;
    color: #0f172a;
    outline: none;
  }

  .form-select-custom:focus, .form-control-custom:focus {
    border-color: #1D74F9;
    background: #fff;
  }

  .filter-actions {
    display: flex;
    gap: 0.5rem;
  }

  .btn-load {
    padding: 0.45rem 1rem;
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 0.82rem;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(29, 116, 249, 0.25);
    white-space: nowrap;
  }

  .btn-export {
    padding: 0.45rem 0.9rem;
    background: #10b981;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 0.82rem;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
  }

  .btn-export:hover {
    background: #059669;
    color: #fff;
  }

  /* Status chips strip */
  .status-strip {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-bottom: 1rem;
  }

  .status-chip {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 999px;
    padding: 0.25rem 0.7rem;
    font-size: 0.74rem;
    font-weight: 600;
    color: #334155;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
  }

  .status-chip strong {
    color: #0f172a;
  }

  /* Tabs */
  #callingReportTabs {
    border-bottom: 1px solid #DCE3F2;
    gap: 6px;
  }

  #callingReportTabs .nav-link {
    border: 1px solid transparent;
    border-radius: 10px 10px 0 0;
    color: #525563;
    font-weight: 600;
    font-size: 0.85rem;
    padding: 0.55rem 1rem;
  }

  #callingReportTabs .nav-link.active {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important;
    color: #fff !important;
    border-color: transparent !important;
  }

  /* Table card */
  .data-table-card {
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    background: #fff;
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
    overflow: hidden;
  }

  .table-scroll {
    width: 100%;
    overflow-x: auto;
  }

  .report-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.82rem;
    margin: 0;
  }

  .report-table thead th {
    background: #f8fafc;
    color: #334155;
    font-weight: 700;
    padding: 0.7rem 0.75rem;
    border-bottom: 1px solid #e2e8f0;
    white-space: nowrap;
    text-align: left;
  }

  .report-table tbody td {
    padding: 0.65rem 0.75rem;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
    color: #1e293b;
  }

  .report-table tbody tr:hover {
    background: #f8fafc;
  }

  .badge-connected {
    background: #dcfce7;
    color: #166534;
    padding: 0.25rem 0.6rem;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 700;
    white-space: nowrap;
  }

  .badge-not-connected {
    background: #fee2e2;
    color: #991b1b;
    padding: 0.25rem 0.6rem;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 700;
    white-space: nowrap;
  }

  .badge-status {
    background: #e2e8f0;
    color: #334155;
    padding: 0.2rem 0.55rem;
    border-radius: 6px;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: capitalize;
  }

  .badge-verified {
    background: #dbeafe;
    color: #1e40af;
    padding: 0.2rem 0.55rem;
    border-radius: 6px;
    font-size: 0.7rem;
    font-weight: 600;
  }

  .badge-unverified {
    background: #fef3c7;
    color: #92400e;
    padding: 0.2rem 0.55rem;
    border-radius: 6px;
    font-size: 0.7rem;
    font-weight: 600;
  }

  .rate-bar-wrap {
    display: flex;
    align-items: center;
    gap: 0.45rem;
    min-width: 110px;
  }

  .rate-bar {
    flex: 1;
    height: 7px;
    background: #e2e8f0;
    border-radius: 999px;
    overflow: hidden;
  }

  .rate-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #10b981, #34d399);
    border-radius: 999px;
  }

  .pagination-wrap {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 1rem;
    background: #fff;
    border-top: 1px solid #e2e8f0;
    flex-wrap: wrap;
    gap: 0.5rem;
    font-size: 0.8rem;
  }

  .pagination-wrap button {
    border: 1px solid #cbd5e1;
    background: #fff;
    color: #334155;
    border-radius: 6px;
    padding: 0.28rem 0.65rem;
    font-size: 0.78rem;
    font-weight: 600;
    cursor: pointer;
  }

  .pagination-wrap button:disabled {
    opacity: 0.45;
    cursor: not-allowed;
  }

  .pagination-wrap button.active {
    background: #1D74F9;
    border-color: #1D74F9;
    color: #fff;
  }

  .agent-link {
    color: #1D74F9;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
  }

  .agent-link:hover {
    text-decoration: underline;
  }

  @media (max-width: 1200px) {
    .summary-cards {
      grid-template-columns: repeat(3, 1fr);
    }
    .filter-bar {
      grid-template-columns: repeat(3, minmax(0, 1fr));
    }
  }

  @media (max-width: 768px) {
    .summary-cards {
      grid-template-columns: repeat(2, 1fr);
    }
    .filter-bar {
      grid-template-columns: 1fr;
    }
    .filter-actions {
      width: 100%;
    }
    .filter-actions .btn-load, .filter-actions .btn-export {
      flex: 1;
      justify-content: center;
    }
  }
</style>
@endpush

<div class="container-fluid px-2 mt-2">

    <div class="report-header">
        <div>
            <h4 class="report-title"><i class="bi bi-telephone-outbound me-2 text-primary"></i>Tele Calling Report</h4>
            <!-- <p class="report-subtitle">Based on device-tracked call attempts (<code>calling_call_attempts</code>) — connected vs not connected breakdown</p> -->
        </div>
        <div class="preset-group">
            <button type="button" class="btn-preset active" data-preset="today">Today</button>
            <button type="button" class="btn-preset" data-preset="yesterday">Yesterday</button>
            <button type="button" class="btn-preset" data-preset="last7">Last 7 Days</button>
            <button type="button" class="btn-preset" data-preset="month">This Month</button>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="filter-bar">
        <div class="filter-field">
            <label for="date_from">From Date</label>
            <input type="date" id="date_from" class="form-control-custom" value="{{ $today }}">
        </div>
        <div class="filter-field">
            <label for="date_to">To Date</label>
            <input type="date" id="date_to" class="form-control-custom" value="{{ $today }}">
        </div>
        <div class="filter-field">
            <label for="user_id">Agent</label>
            <select id="user_id" class="form-select-custom">
                <option value="">All Agents</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field">
            <label for="calling_campaign_id">Campaign</label>
            <select id="calling_campaign_id" class="form-select-custom">
                <option value="">All Campaigns</option>
                @foreach($campaigns as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-field">
            <label for="connection">Connection</label>
            <select id="connection" class="form-select-custom">
                <option value="all">All Calls</option>
                <option value="connected">Connected Only</option>
                <option value="not_connected">Not Connected Only</option>
            </select>
        </div>
        <div class="filter-field">
            <label for="search">Search</label>
            <input type="text" id="search" class="form-control-custom" placeholder="Name or phone...">
        </div>
        <div class="filter-actions">
            <button type="button" id="loadReportBtn" class="btn-load">
                <i class="bi bi-funnel me-1"></i> Load
            </button>
            <!-- <a href="#" id="exportCsvBtn" class="btn-export">
                <i class="bi bi-file-earmark-spreadsheet"></i> CSV
            </a> -->
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="summary-cards">
        <div class="summary-card">
            <div class="summary-card-icon icon-blue"><i class="bi bi-telephone-fill"></i></div>
            <div class="summary-card-content">
                <div class="summary-card-label">Total Calls</div>
                <div class="summary-card-value" id="kpiTotalCalls">0</div>
                <div class="summary-card-meta" id="kpiUniqueContacts">0 unique contacts</div>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-card-icon icon-green"><i class="bi bi-telephone-inbound-fill"></i></div>
            <div class="summary-card-content">
                <div class="summary-card-label">Connected</div>
                <div class="summary-card-value text-success" id="kpiConnected">0</div>
                <div class="summary-card-meta" id="kpiConnectRate">0% connect rate</div>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-card-icon icon-red"><i class="bi bi-telephone-x-fill"></i></div>
            <div class="summary-card-content">
                <div class="summary-card-label">Not Connected</div>
                <div class="summary-card-value text-danger" id="kpiNotConnected">0</div>
                <div class="summary-card-meta" id="kpiInProgress">0 in progress</div>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-card-icon icon-purple"><i class="bi bi-clock-history"></i></div>
            <div class="summary-card-content">
                <div class="summary-card-label">Total Talk Time</div>
                <div class="summary-card-value" id="kpiTotalDuration">0s</div>
                <div class="summary-card-meta" id="kpiAvgDuration">Avg: 0s / connected</div>
            </div>
        </div>
        <div class="summary-card">
            <div class="summary-card-icon icon-teal"><i class="bi bi-patch-check-fill"></i></div>
            <div class="summary-card-content">
                <div class="summary-card-label">Verified Calls</div>
                <div class="summary-card-value" id="kpiVerified">0</div>
                <div class="summary-card-meta">Carrier confirmed</div>
            </div>
        </div>
    </div>

    <!-- Lifecycle Status Breakdown -->
    <div class="status-strip" id="statusBreakdownStrip"></div>

    <!-- Empty-state hint when Today has no calls yet -->
    <div id="emptyTodayNotice" class="alert alert-info py-2 px-3 d-none align-items-center justify-content-between flex-wrap gap-2 mb-3" style="font-size:0.82rem;border-radius:10px;">
        <span><i class="bi bi-info-circle me-1"></i> No call attempts recorded for the selected date range yet.</span>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-primary" data-jump-preset="yesterday">View Yesterday</button>
            <button type="button" class="btn btn-sm btn-primary" data-jump-preset="month">View This Month</button>
        </div>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-tabs mb-3" id="callingReportTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="agent-tab" data-bs-toggle="tab" data-bs-target="#agent-tab-pane" type="button" role="tab">
                <i class="bi bi-people me-1"></i> Agent-Wise Summary
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="attempts-tab" data-bs-toggle="tab" data-bs-target="#attempts-tab-pane" type="button" role="tab">
                <i class="bi bi-list-ul me-1"></i> Call Attempts Log
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="daily-tab" data-bs-toggle="tab" data-bs-target="#daily-tab-pane" type="button" role="tab">
                <i class="bi bi-calendar3 me-1"></i> Daily Summary
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Agent-Wise Summary Tab -->
        <div class="tab-pane fade show active" id="agent-tab-pane" role="tabpanel">
            <div class="data-table-card">
                <div class="table-scroll">
                    <table class="report-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Agent</th>
                                <th>Total Calls</th>
                                <th>Connected</th>
                                <th>Not Connected</th>
                                <th>Connect Rate</th>
                                <th>Unique Contacts</th>
                                <th>Total Talk Time</th>
                                <th>Avg Talk Time</th>
                                <th>Verified</th>
                            </tr>
                        </thead>
                        <tbody id="agentSummaryBody">
                            <tr><td colspan="10" class="text-center py-4 text-muted">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Call Attempts Log Tab -->
        <div class="tab-pane fade" id="attempts-tab-pane" role="tabpanel">
            <div class="data-table-card">
                <div class="table-scroll">
                    <table class="report-table">
                        <thead>
                            <tr>
                                <th>Date / Time</th>
                                <th>Agent</th>
                                <th>Contact</th>
                                <th>Phone</th>
                                <th>Campaign</th>
                                <th>Connection</th>
                                <th>Status</th>
                                <th>Verification</th>
                                <th>Source</th>
                                <th>Duration</th>
                                <th>Answered / Ended</th>
                                <th>Cause</th>
                            </tr>
                        </thead>
                        <tbody id="attemptsLogBody">
                            <tr><td colspan="12" class="text-center py-4 text-muted">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="pagination-wrap" id="attemptsPagination"></div>
            </div>
        </div>

        <!-- Daily Summary Tab -->
        <div class="tab-pane fade" id="daily-tab-pane" role="tabpanel">
            <div class="data-table-card">
                <div class="table-scroll">
                    <table class="report-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Total Calls</th>
                                <th>Connected</th>
                                <th>Not Connected</th>
                                <th>Connect Rate</th>
                                <th>Total Talk Time</th>
                            </tr>
                        </thead>
                        <tbody id="dailySummaryBody">
                            <tr><td colspan="6" class="text-center py-4 text-muted">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const dataUrl = @json(route('calling.report.data'));
    const exportBaseUrl = @json(route('calling.report.export'));
    const csrfToken = @json(csrf_token());
    const serverToday = @json($today);
    let currentPage = 1;

    function escapeHtml(val) {
        if (val === null || val === undefined) return '';
        return String(val)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function formatDate(d) {
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return `${y}-${m}-${day}`;
    }

    function getFilters(page = 1) {
        return {
            date_from: document.getElementById('date_from').value,
            date_to: document.getElementById('date_to').value,
            user_id: document.getElementById('user_id').value,
            calling_campaign_id: document.getElementById('calling_campaign_id').value,
            connection: document.getElementById('connection').value,
            search: document.getElementById('search').value.trim(),
            page: page,
            per_page: 25
        };
    }

    function updateExportLink() {
        const exportBtn = document.getElementById('exportCsvBtn');
        if (!exportBtn) return;
        const f = getFilters(1);
        const params = new URLSearchParams();
        ['date_from', 'date_to', 'user_id', 'calling_campaign_id', 'connection', 'search'].forEach(k => {
            if (f[k]) params.set(k, f[k]);
        });
        exportBtn.href = `${exportBaseUrl}?${params.toString()}`;
    }

    function loadReport(page = 1) {
        currentPage = page;
        updateExportLink();
        const filters = getFilters(page);

        document.getElementById('agentSummaryBody').innerHTML = '<tr><td colspan="10" class="text-center py-4 text-muted">Loading report...</td></tr>';
        document.getElementById('attemptsLogBody').innerHTML = '<tr><td colspan="12" class="text-center py-4 text-muted">Loading attempts...</td></tr>';
        document.getElementById('dailySummaryBody').innerHTML = '<tr><td colspan="6" class="text-center py-4 text-muted">Loading daily summary...</td></tr>';

        fetch(dataUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(filters)
        })
        .then(async res => {
            const text = await res.text();
            let json = null;
            try { json = JSON.parse(text); } catch (e) {}
            if (!res.ok) {
                throw new Error((json && json.message) ? json.message : `Request failed (HTTP ${res.status})`);
            }
            if (!json || !json.success) {
                throw new Error((json && json.message) ? json.message : 'Failed to load report');
            }
            return json;
        })
        .then(json => {
            const data = json.data;
            renderSummary(data.summary);
            renderAgentSummary(data.user_summary || []);
            renderDailySummary(data.daily_trend || []);
            renderAttempts(data.attempts);
        })
        .catch(err => {
            const msg = escapeHtml(err.message || 'Error loading report.');
            document.getElementById('agentSummaryBody').innerHTML = `<tr><td colspan="10" class="text-center py-4 text-danger">${msg}</td></tr>`;
            document.getElementById('attemptsLogBody').innerHTML = `<tr><td colspan="12" class="text-center py-4 text-danger">${msg}</td></tr>`;
            document.getElementById('dailySummaryBody').innerHTML = `<tr><td colspan="6" class="text-center py-4 text-danger">${msg}</td></tr>`;
        });
    }

    function renderSummary(s) {
        document.getElementById('kpiTotalCalls').textContent = s.total_calls ?? 0;
        document.getElementById('kpiUniqueContacts').textContent = `${s.unique_contacts ?? 0} unique contacts`;
        document.getElementById('kpiConnected').textContent = s.connected_calls ?? 0;
        document.getElementById('kpiConnectRate').textContent = `${s.connect_rate ?? 0}% connect rate`;
        document.getElementById('kpiNotConnected').textContent = s.not_connected_calls ?? 0;
        document.getElementById('kpiInProgress').textContent = `${s.in_progress_calls ?? 0} in progress`;
        document.getElementById('kpiTotalDuration').textContent = s.total_duration_formatted ?? '0s';
        document.getElementById('kpiAvgDuration').textContent = `Avg: ${s.avg_duration_formatted ?? '0s'} / connected`;
        document.getElementById('kpiVerified').textContent = s.verified_calls ?? 0;

        const emptyNotice = document.getElementById('emptyTodayNotice');
        if (emptyNotice) {
            if ((s.total_calls ?? 0) === 0) {
                emptyNotice.classList.remove('d-none');
                emptyNotice.classList.add('d-flex');
            } else {
                emptyNotice.classList.add('d-none');
                emptyNotice.classList.remove('d-flex');
            }
        }

        const sb = s.status_breakdown || {};
        const labels = {
            active: 'Active',
            disconnected: 'Disconnected',
            unanswered: 'Unanswered',
            failed: 'Failed',
            dialing: 'Dialing',
            initiated: 'Initiated',
            unknown: 'Unknown'
        };
        const strip = document.getElementById('statusBreakdownStrip');
        strip.innerHTML = Object.keys(labels).map(k =>
            `<span class="status-chip">${labels[k]}: <strong>${sb[k] ?? 0}</strong></span>`
        ).join('');
    }

    function renderAgentSummary(rows) {
        const body = document.getElementById('agentSummaryBody');
        if (!rows.length) {
            body.innerHTML = '<tr><td colspan="10" class="text-center py-4 text-muted">No call attempts found for the selected filters.</td></tr>';
            return;
        }

        body.innerHTML = rows.map((r, i) => `
            <tr>
                <td>${i + 1}</td>
                <td><span class="agent-link" data-user-id="${r.user_id}">${escapeHtml(r.user_name)}</span></td>
                <td><strong>${r.total_calls}</strong></td>
                <td><span class="badge-connected">${r.connected_calls}</span></td>
                <td><span class="badge-not-connected">${r.not_connected_calls}</span></td>
                <td>
                    <div class="rate-bar-wrap">
                        <div class="rate-bar"><div class="rate-bar-fill" style="width:${Math.min(100, r.connect_rate)}%"></div></div>
                        <span>${r.connect_rate}%</span>
                    </div>
                </td>
                <td>${r.unique_contacts}</td>
                <td>${escapeHtml(r.total_duration_formatted)}</td>
                <td>${escapeHtml(r.avg_duration_formatted)}</td>
                <td>${r.verified_calls}</td>
            </tr>
        `).join('');

        body.querySelectorAll('.agent-link').forEach(el => {
            el.addEventListener('click', () => {
                document.getElementById('user_id').value = el.dataset.userId;
                const tab = new bootstrap.Tab(document.getElementById('attempts-tab'));
                tab.show();
                loadReport(1);
            });
        });
    }

    function renderDailySummary(rows) {
        const body = document.getElementById('dailySummaryBody');
        if (!rows.length) {
            body.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-muted">No call attempts found for the selected range.</td></tr>';
            return;
        }

        body.innerHTML = rows.map(r => {
            const rate = r.total_calls > 0 ? ((r.connected_calls / r.total_calls) * 100).toFixed(1) : '0.0';
            return `
                <tr>
                    <td><strong>${escapeHtml(r.date)}</strong></td>
                    <td>${r.total_calls}</td>
                    <td><span class="badge-connected">${r.connected_calls}</span></td>
                    <td><span class="badge-not-connected">${r.not_connected_calls}</span></td>
                    <td>${rate}%</td>
                    <td>${escapeHtml(r.total_duration_formatted)}</td>
                </tr>
            `;
        }).join('');
    }

    function renderAttempts(paginator) {
        const body = document.getElementById('attemptsLogBody');
        const pagWrap = document.getElementById('attemptsPagination');

        if (!paginator || !paginator.data || !paginator.data.length) {
            body.innerHTML = '<tr><td colspan="12" class="text-center py-4 text-muted">No call attempts found for the selected filters.</td></tr>';
            pagWrap.innerHTML = '';
            return;
        }

        body.innerHTML = paginator.data.map(a => {
            const connBadge = a.is_connected
                ? '<span class="badge-connected">Connected</span>'
                : '<span class="badge-not-connected">Not Connected</span>';
            const verBadge = a.verification_status === 'verified'
                ? '<span class="badge-verified">Verified</span>'
                : `<span class="badge-unverified">${escapeHtml(a.verification_status)}</span>`;
            const times = `${a.answered_at ? escapeHtml(a.answered_at) : '-'} / ${a.disconnected_at ? escapeHtml(a.disconnected_at) : '-'}`;

            return `
                <tr>
                    <td style="white-space:nowrap;">${escapeHtml(a.initiated_at || '-')}</td>
                    <td>${escapeHtml(a.user_name)}</td>
                    <td>
                        <div class="fw-semibold">${escapeHtml(a.contact_name)}</div>
                        ${a.company_name ? `<small class="text-muted">${escapeHtml(a.company_name)}</small>` : ''}
                    </td>
                    <td style="white-space:nowrap;">${escapeHtml(a.phone_number)}</td>
                    <td>${escapeHtml(a.campaign_name)}</td>
                    <td>${connBadge}</td>
                    <td><span class="badge-status">${escapeHtml(a.status)}</span></td>
                    <td>${verBadge}</td>
                    <td><small class="text-muted">${escapeHtml(a.tracking_source)}</small></td>
                    <td style="white-space:nowrap;">${escapeHtml(a.duration_formatted)}</td>
                    <td style="white-space:nowrap;"><small>${times}</small></td>
                    <td><small class="text-muted">${escapeHtml(a.disconnect_cause || '-')}</small></td>
                </tr>
            `;
        }).join('');

        const from = paginator.from || 0;
        const to = paginator.to || 0;
        const total = paginator.total || 0;
        const cur = paginator.current_page || 1;
        const last = paginator.last_page || 1;

        pagWrap.innerHTML = `
            <span class="text-muted">Showing ${from}–${to} of ${total} attempts</span>
            <div class="d-flex gap-1">
                <button type="button" ${cur <= 1 ? 'disabled' : ''} data-page="${cur - 1}">Prev</button>
                <span class="px-2 align-self-center">Page ${cur} / ${last}</span>
                <button type="button" ${cur >= last ? 'disabled' : ''} data-page="${cur + 1}">Next</button>
            </div>
        `;

        pagWrap.querySelectorAll('button[data-page]').forEach(btn => {
            btn.addEventListener('click', () => loadReport(Number(btn.dataset.page)));
        });
    }

    // Date presets (anchored to serverToday so presets match backend Carbon::today())
    document.querySelectorAll('.btn-preset').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.btn-preset').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const base = new Date(serverToday + 'T00:00:00');
            let from = new Date(base);
            let to = new Date(base);

            switch (btn.dataset.preset) {
                case 'today':
                    break;
                case 'yesterday':
                    from.setDate(base.getDate() - 1);
                    to.setDate(base.getDate() - 1);
                    break;
                case 'last7':
                    from.setDate(base.getDate() - 6);
                    break;
                case 'month':
                    from = new Date(base.getFullYear(), base.getMonth(), 1);
                    break;
            }

            const fromEl = document.getElementById('date_from');
            const toEl = document.getElementById('date_to');
            fromEl.value = formatDate(from);
            toEl.value = formatDate(to);
            fromEl.dispatchEvent(new Event('change', { bubbles: true }));
            toEl.dispatchEvent(new Event('change', { bubbles: true }));
            loadReport(1);
        });
    });

    document.querySelectorAll('[data-jump-preset]').forEach(btn => {
        btn.addEventListener('click', () => {
            const target = document.querySelector(`.btn-preset[data-preset="${btn.dataset.jumpPreset}"]`);
            if (target) target.click();
        });
    });

    document.getElementById('loadReportBtn').addEventListener('click', () => loadReport(1));
    ['user_id', 'calling_campaign_id', 'connection'].forEach(id => {
        document.getElementById(id).addEventListener('change', () => loadReport(1));
    });
    document.getElementById('search').addEventListener('keydown', e => {
        if (e.key === 'Enter') loadReport(1);
    });
    ['date_from', 'date_to'].forEach(id => {
        document.getElementById(id).addEventListener('change', (e) => {
            if (e.isTrusted) {
                document.querySelectorAll('.btn-preset').forEach(b => b.classList.remove('active'));
            }
        });
    });

    // Initial load (Today)
    loadReport(1);
})();
</script>
@endpush
