@extends('layouts.app')

@section('title', 'Assigned Leads (Leads Assigned by Me)')
@section('page_title', 'Assigned Leads (Leads Assigned by Me)')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
@endpush

@section('content')
<div class="container-fluid px-2 lms-canvas-container">
    <div class="summary-cards">
        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Today's Followups</span>
                <span class="sc-icon c-amber">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                </span>
            </div>
            <div class="sc-val"><span id="todayFollowups">0</span></div>
            <div class="sc-foot">
                <span class="sc-pill p-amber">Scheduled</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>

        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Under Process</span>
                <span class="sc-icon c-emerald">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                </span>
            </div>
            <div class="sc-val"><span id="underProcess">0</span></div>
            <div class="sc-foot">
                <span class="sc-pill p-emerald">In Pipeline</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>

        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Today Completed</span>
                <span class="sc-icon c-blue">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </span>
            </div>
            <div class="sc-val"><span id="todayCompleted">0</span></div>
            <div class="sc-foot">
                <span class="sc-pill p-blue">Done Today</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>

        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Today Pending</span>
                <span class="sc-icon c-violet">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </span>
            </div>
            <div class="sc-val"><span id="todayPending">0</span></div>
            <div class="sc-foot">
                <span class="sc-pill p-violet">Action Due</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>

        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Today New</span>
                <span class="sc-icon c-rose">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                </span>
            </div>
            <div class="sc-val"><span id="todayNew">0</span></div>
            <div class="sc-foot">
                <span class="sc-pill p-rose">Fresh</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>
    </div>

    <!-- Workspace Tabs + Filter Toggle -->
    <div class="lms-toolbar-row">
        @include('partials.lms-tabs')
        <div class="lms-toolbar-actions">
            <button type="button" class="lms-btn-outline" data-lms-filter-toggle="#assignedFilterCollapse">
                <i class="bi bi-sliders"></i>
                <span>Filters</span>
                <span class="lms-filter-badge d-none">0</span>
            </button>
        </div>
    </div>

    <div class="lms-filter-collapse" id="assignedFilterCollapse">
    <div class="filterBox">
        <div class="filter-group">
            <label for="sales_status" class="form-label-modern">
                <i class="bi bi-tag"></i> Status
            </label>
            <select class="form-control form-control-modern" id="sales_status" name="sales_status">
                <option value="">Select</option>
            </select>
        </div>

        <div class="filter-group">
            <label for="state" class="form-label-modern">
                <i class="bi bi-geo-alt"></i> State
            </label>
            <select class="form-control form-control-modern" id="state" name="state">
                <option value="">Select</option>
            </select>
        </div>

        <div class="filter-group">
            <label for="city" class="form-label-modern">
                <i class="bi bi-building"></i> City
            </label>
            <select class="form-control form-control-modern" id="city" name="city">
                <option value="">Select</option>
            </select>
        </div>

        <div class="filter-group">
            <label for="business_type" class="form-label-modern">
                <i class="bi bi-briefcase"></i> Business Type
            </label>
            <select class="form-control form-control-modern" id="business_type" name="business_type">
                <option value="">Select</option>
            </select>
        </div>

        <div class="filter-group">
            <label for="lead_source" class="form-label-modern">
                <i class="bi bi-funnel"></i> Lead Source
            </label>
            <select class="form-control form-control-modern" id="lead_source" name="lead_source">
                <option value="">Select</option>
            </select>
        </div>

        <div class="filter-group">
            <label for="product_type" class="form-label-modern">
                <i class="bi bi-box-seam"></i> Product
            </label>
            <select class="form-control form-control-modern" id="product_type" name="product_type">
                <option value="">Select</option>
            </select>
        </div>

        <div class="filter-group">
            <label for="from_date" class="form-label-modern">
                <i class="bi bi-calendar-event"></i> From Date
            </label>
            <input type="date" class="form-control form-control-modern" id="from_date" name="from_date" />
        </div>

        <div class="filter-group">
            <label for="to_date" class="form-label-modern">
                <i class="bi bi-calendar-check"></i> To Date
            </label>
            <input type="date" class="form-control form-control-modern" id="to_date" name="to_date" />
        </div>
    </div>
    </div>

    <div class="table-search">
        <div class="table-search-field">
            <i class="bi bi-search"></i>
            <input type="text" id="search" placeholder="Search leads, prospect, contact person, phone, email..." />
        </div>
        <!-- <a href="{{ route('lead') }}" class="table-search-btn" id="addBtn">
            <i class="bi bi-plus me-1"></i>Add
        </a> -->
    </div>

    <div class="modern-card data-table-card">
        <div class="modern-card-body">
            <div class="table-responsive">
                <table class="table custom-table" id="sales_table">
                        <thead>
                            <tr>
                                <th style="min-width: 80px;">Status</th>
                                <th style="min-width: 100px;">Owner</th>
                                <th style="min-width: 120px;">Prospect</th>
                                <th style="min-width: 150px;">Lead</th>
                                <th style="min-width: 130px;">Contact Person</th>
                                <th style="min-width: 110px;">Contact No.</th>
                                <th style="min-width: 110px;">Next Follow</th>
                                <th style="min-width: 160px;">Remark</th>
                                <th style="min-width: 150px;">Address</th>
                                <th style="min-width: 110px;">State</th>
                                <th style="min-width: 110px;">City</th>
                                <th style="min-width: 160px;">Email</th>
                                <th style="min-width: 110px;">Business</th>
                                <th style="min-width: 110px;">Source</th>
                                <th style="min-width: 110px;">Product</th>
                                <th style="min-width: 90px;">Ticket</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="16" class="loading-state">
                                    <i class="bi bi-arrow-repeat"></i>
                                    <p class="mt-2 mb-0">Loading assigned leads...</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
        </div>
        <div class="lms-table-foot">
            <div class="table-range-meta" id="assignedRangeInfo">
                Showing 0-0 from 0 data
            </div>
            <div class="lms-foot-pagination">
                <ul class="pagination" id="paginationLinks"></ul>
                <ul class="pagination" id="paginationfilterLinks"></ul>
                <ul class="pagination" id="paginationsearchLinks"></ul>
                <ul class="pagination" id="paginationdateLinks"></ul>
            </div>
        </div>
    </div>
</div>

@include('partials.remarks-modal')
@endsection

@push('styles')
<style>
    .container-fluid {
        padding: 0.5rem;
        padding-right: 0.5rem;
        margin-right: 0;
    }

    .summary-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 0.5rem;
        margin-bottom: 0.75rem;
    }

    .summary-card {
        background: #fff;
        border-radius: 10px;
        border: 1px solid #eceef3;
        padding: 0.4rem;
        box-shadow: 0px 4px 4px 0px #0000000A;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        width: 100%;
        min-height: 55px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0px 8px 8px 0px #0000000A;
    }

    .summary-card-icon {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .summary-card-icon img {
        width: 20px;
        height: 20px;
        object-fit: contain;
    }

    .icon-sky { background: linear-gradient(135deg, #3b82f6, #60a5fa); }
    .icon-amber { background: linear-gradient(135deg, #f59e0b, #fbbf24); }
    .icon-emerald { background: linear-gradient(135deg, #34d399, #10b981); }
    .icon-rose { background: linear-gradient(135deg, #fb7185, #f43f5e); }

    .summary-card-content {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        flex-grow: 1;
        min-width: 0;
    }

    .summary-card-label {
        font-size: 8px;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 0.15rem;
        color: #000;
        font-family: Montserrat;
    }

    .summary-card-value {
        font-size: 0.95rem;
        font-weight: 700;
        margin: 0;
        color: #101828;
        font-family: Montserrat;

    }

    .filterBox {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 0.5rem;
        background: #434AFA;
        padding: 0.75rem;
        color: #fff;
        border: 1px solid #434AFA;
        border-radius: 5px;
        flex-wrap: wrap;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        margin-bottom: 0.5rem;
        font-family: Montserrat, sans-serif;
    }

    .form-label-modern {
        color: #fff;
        font-weight: 600;
        margin-bottom: 0.25rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
        font-size: 10px;
        text-shadow: none;
        font-family: Montserrat, sans-serif;
    }

    .form-control-modern {
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 2px;
        padding: 0.35rem 0.5rem;
        background: #fff;
        color: #000;
        transition: all 0.3s ease;
        font-size: 10px;
        font-family: Montserrat, sans-serif;
    }

    .filterBox .form-control-modern option {
        color: #000;
        background: #fff;
        font-family: Montserrat, sans-serif;
    }

    .filterBox .form-control-modern:focus {
        outline: none;
        border-color: #fff;
        background: #fff;
        color: #000;
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.4);
        transform: translateY(-1px);
    }

    .filterBox .form-control-modern:hover {
        border-color: rgba(255, 255, 255, 0.6);
        background: #fff;
        color: #000;
    }

    .table-range-meta {
        font-size: 0.75rem;
        color: #6b7280;
        margin: 0.35rem 0 0.75rem;
        font-family: 'Montserrat', sans-serif;
    }

    .table-search {
        width: 100%;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .table-search-field {
        flex: 1;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        background: #f4f5f7;
        border: 1px solid #e5e7eb;
        border-radius: 2px;
        padding: 0.35rem 0.9rem;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.6);
    }

    .table-search-btn {
        padding: 0.35rem 1rem;
        background: #434AFA;
        color: white;
        border: none;
        border-radius: 2px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
        box-shadow: 0 2px 4px rgba(67, 74, 250, 0.2);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .table-search-btn:hover {
        background: #3538d4;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(67, 74, 250, 0.4);
        color: white;
        text-decoration: none;
    }

    .table-search-btn:active {
        transform: translateY(0);
        background: #2d30b8;
    }

    .table-search-field i {
        color: #9ca3af;
        font-size: 0.85rem;
    }

    .table-search-field input {
        border: none;
        background: transparent;
        font-size: 0.85rem;
        width: 100%;
        outline: none;
        color: #111827;
    }

    .data-table-card {
        border-radius: 5px;
        border: 1px solid #f2f4f7;
        background: #fff;
        box-shadow: #0000000;
        margin-bottom: 1rem;
    }

    .data-table-card .modern-card-body {
        padding: 0.5rem;
    }

    .table-scroll {
        width: 100%;
        overflow-x: auto;
        margin-bottom: 0;
        padding-bottom: 8px;
    }

    .table-scroll::-webkit-scrollbar {
        height: 6px;
    }

    .table-scroll::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 999px;
    }

    .table-scroll::-webkit-scrollbar-thumb,
    .data-table-card .table-responsive::-webkit-scrollbar-thumb {
        background: #7E8796;
        border-radius: 999px;
    }

    .table-scroll::-webkit-scrollbar-thumb:hover,
    .data-table-card .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #5C6574;
    }

    .table-scroll,
    .data-table-card .table-responsive {
        scrollbar-width: thin;
        scrollbar-color: #7E8796 #F1F5F9;
    }

    .data-table-card .table-responsive {
        background: transparent;
        box-shadow: none;
    }

    .data-table-card .custom-table {
        width: 100%;
        table-layout: auto;
        white-space: nowrap;
        font-size: 9px;
        border-collapse: separate;
        border-spacing: 0;
        background: #fff;
    }

    .data-table-card .custom-table th,
    .data-table-card .custom-table td {
        padding: 0;
        font-size: 9px;
        text-align: left;
        vertical-align: middle;
        border-bottom: 1px solid #eef0f6;
    }

    .data-table-card .custom-table th {
        padding: 0.5rem 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #000;
        background: #f8f8fb;
        position: sticky;
        top: 0;
        z-index: 2;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        font-family: Montserrat;
    }

    .data-table-card .custom-table tbody td {
        padding: 0.4rem 0.75rem;
        color: #000;
        font-family: Montserrat;
    }

    .data-table-card .custom-table tbody tr:hover {
        background: #f2f4f7;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transform: translateY(-1px);
    }

    .data-table-card .custom-table tbody tr:nth-child(even) {
        background-color: #fcfcfd;
    }

    .modern-card {
        background: transparent;
        border-radius: 0;
        box-shadow: none;
        padding: 0;
    }

    .modern-card-body {
        padding: 0;
    }

    .status-badge {
        display: inline-block;
        color: #000;
        font-size: 0.85rem;
        font-weight: normal;
        font-family: Montserrat, sans-serif;
    }

    .remark-link {
        color: #434AFA;
        text-decoration: none;
        font-weight: 500;
    }

    .remark-link:hover {
        text-decoration: underline;
    }

    .loading-state {
        text-align: center;
        padding: 1rem;
        color: #667eea;
        font-size: 0.85rem;
    }

    .loading-state i {
        animation: spin 1s linear infinite;
        display: inline-block;
        font-size: 1rem;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .pagination .page-link {
        color: #434afa;
        border: 2px solid #e0e0e0;
        border-radius: 6px;
        padding: 0.25rem 0.5rem;
        margin: 0 2px;
        font-size: 10px;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .pagination .page-item.active .page-link {
        background: #434afa;
        border-color: #434afa;
        color: white;
        box-shadow: 0 2px 8px rgba(67, 74, 250, 0.3);
    }

    .pagination .page-link:hover {
        background: rgba(67, 74, 250, 0.15);
        border-color: #434afa;
        transform: translateY(-1px);
    }

    @media (max-width: 767px){
        .container-fluid{
            padding-left: 0.5rem;
            padding-right: 0.5rem;
            margin-left: 0;
        }

        .summary-cards {
            grid-template-columns: repeat(2, 1fr);
        }

        .table-search {
            flex-direction: row;
            gap: 0.5rem;
        }
        
        .table-search-btn {
            width: auto;
            padding: 0.35rem 0.75rem;
        }

        .table-search-field {
            width: 100%;
        }
    }
</style>
@endpush

@push('scripts')

<script>

let currentPage = 1;

// Show only date part like YYYY-MM-DD for any date-like input
function formatDateOnly(value) {
    if (!value) return 'N/A';
    const str = String(value);
    const t = str.indexOf('T');
    if (t > 0) return str.slice(0, t);
    // Fallback: try to parse and format
    const d = new Date(str);
    if (!isNaN(d.getTime())) {
        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        return `${yyyy}-${mm}-${dd}`;
    }
    return str.length >= 10 ? str.slice(0, 10) : str;
}

// Build compact pagination: "Previous [current / last] Next"
function buildSimplePagination($container, current, last) {
    $container.empty();
    // Prev
    $container.append(`
        <li class="page-item ${current === 1 ? 'disabled' : ''}">
            <a class="page-link" href="#" data-page="${Math.max(1, current - 1)}">
              <i class="bi bi-chevron-left"></i> Previous
            </a>
        </li>
    `);
    // Current (disabled as display only)
    $container.append(`
        <li class="page-item active">
            <span class="page-link">${current} / ${last}</span>
        </li>
    `);
    // Next
    $container.append(`
        <li class="page-item ${current === last ? 'disabled' : ''}">
            <a class="page-link" href="#" data-page="${Math.min(last, current + 1)}">
              Next <i class="bi bi-chevron-right"></i>
            </a>
        </li>
    `);
}

function updateRangeInfo(from, to, total) {
    const $info = $('#assignedRangeInfo');
    if (!$info.length) return;

    const totalValue = Number(total);
    const safeTotal = Number.isFinite(totalValue) && totalValue >= 0 ? totalValue : 0;

    const startValue = Number(from);
    const safeStart = safeTotal === 0 ? 0 : (Number.isFinite(startValue) && startValue > 0 ? startValue : 1);

    const endValue = Number(to);
    const safeEnd = safeTotal === 0 ? 0 : (Number.isFinite(endValue) && endValue >= safeStart ? endValue : safeStart);

    const formattedStart = safeStart.toLocaleString('en-IN');
    const formattedEnd = safeEnd.toLocaleString('en-IN');
    const formattedTotal = safeTotal.toLocaleString('en-IN');

    $info.text(`Showing ${formattedStart}-${formattedEnd} from ${formattedTotal} data`);
}

function loadAssignedLeads(page = 1) {
    $.ajax({
        url: '{{ route("assignedleads.filter") }}?page=' + page,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            per_page: 10
        },
        success: function (data) {
            let html = '';

            if (data.data.length === 0) {
                html = '<tr><td colspan="16" class="empty-state"><i class="bi bi-inbox"></i><h5>No Assigned Leads Found</h5><p>Try adjusting your search or filter criteria.</p></td></tr>';
            } else {
                data.data.forEach(function (record) {
                    let remark = '-';
                    if (record.latest_remark) {
                        const fullRemark = record.latest_remark.remark || '';
                        const shortRemark = fullRemark.length > 15 ? fullRemark.substring(0, 15) + '...' : fullRemark;
                        remark = `<a href="#" class="remark-link" onclick="showRemarksModal(${record.id})" title="${fullRemark.replace(/"/g, '&quot;')}">${shortRemark}</a>`;
                    }

                    html += `
                        <tr>
                            <td>${window.renderLmsStatusPill(record.status?.status_name)}</td>
                            <td>${window.renderLmsOwnerPill(record.user?.name)}</td>
                            <td>${record.prospectus?.prospectus_name ?? 'N/A'}</td>
                            <td>${record.leads_name ?? ''}</td>
                            <td>${record.contact_person ?? ''}</td>
                            <td>${record.contact_number ?? ''}</td>
                            <td>${window.renderLmsDatePill(formatDateOnly(record.next_follow_up_date))}</td>
                            <td>${remark}</td>
                            <td>${record.address ?? 'N/A'}</td>
                            <td>${record.state?.state_name ?? 'N/A'}</td>
                            <td>${record.city?.city_name ?? 'N/A'}</td>
                            <td>${record.email ?? ''}</td>
                            <td>${record.business_type?.business_name ?? 'N/A'}</td>
                            <td>${record.lead_source?.source_name ?? 'N/A'}</td>
                            <td>${record.product?.product_name ?? 'N/A'}</td>
                            <td>${record.ticket_value ?? 'N/A'}</td>
                        </tr>
                    `;
                });
            }

            $('#sales_table tbody').html(html);

            // Build pagination
            buildSimplePagination($('#paginationLinks'), data.current_page || 1, data.last_page || 1);
            $('#paginationLinks').show();
            $('#paginationfilterLinks').hide();
            $('#paginationsearchLinks').hide();
            $('#paginationdateLinks').hide();
            updateRangeInfo(data.from, data.to, data.total);
        },
        error: function (xhr, status, error) {
            console.error("Error:", xhr.responseText);
            alert("Server error occurred. Check the console.");
        }
    });
}

// Load assigned leads on page load
$(document).ready(function () {
    loadAssignedLeads();
    loadFilterOptions();
});

// Load filter options
function loadFilterOptions() {
    $.ajax({
        url: '{{ route("assignedleads.filter-options") }}',
        type: 'GET',
        success: function (response) {
            // Populate status dropdown
            let statusOptions = '<option value="">All Statuses</option>';
            response.statuses.forEach(function (status) {
                statusOptions += `<option value="${status.id}">${status.status_name}</option>`;
            });
            $('#sales_status').html(statusOptions);

            // Populate state dropdown
            let stateOptions = '<option value="">All States</option>';
            response.states.forEach(function (state) {
                stateOptions += `<option value="${state.id}">${state.state_name}</option>`;
            });
            $('#state').html(stateOptions);

            // Populate city dropdown
            let cityOptions = '<option value="">All Cities</option>';
            response.cities.forEach(function (city) {
                cityOptions += `<option value="${city.id}">${city.city_name}</option>`;
            });
            $('#city').html(cityOptions);

            // Populate business type dropdown
            let businessOptions = '<option value="">All Business Types</option>';
            response.business_types.forEach(function (business) {
                businessOptions += `<option value="${business.id}">${business.business_name}</option>`;
            });
            $('#business_type').html(businessOptions);

            // Populate lead source dropdown
            let sourceOptions = '<option value="">All Lead Sources</option>';
            response.lead_sources.forEach(function (source) {
                sourceOptions += `<option value="${source.id}">${source.source_name}</option>`;
            });
            $('#lead_source').html(sourceOptions);

            // Populate product dropdown
            let productOptions = '<option value="">All Products</option>';
            response.products.forEach(function (product) {
                productOptions += `<option value="${product.id}">${product.product_name}</option>`;
            });
            $('#product_type').html(productOptions);
        },
        error: function () {
            alert("Failed to load filter options");
        }
    });
}

// Handle state change to load cities
$(document).on('change', '#state', function () {
    const stateId = $(this).val();
    if (stateId) {
        $.ajax({
            url: `/assignedleads/cities/${stateId}`,
            type: 'GET',
            success: function(response) {
                let cityOptions = '<option value="">Select City</option>';
                response.forEach(function(city) {
                    cityOptions += `<option value="${city.id}">${city.city_name}</option>`;
                });
                $('#city').html(cityOptions);
            },
            error: function() {
                $('#city').html('<option value="">Unable to load cities</option>');
            }
        });
    } else {
        $('#city').html('<option value="">Select City</option>');
    }
});

// filter functionality
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

function loadFilteredAssignedLeads(page = 1) {
    $.ajax({
        url: '{{ route("assignedleads.filter") }}?page=' + page,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            status_id: $('#sales_status').val(),
            state_id: $('#state').val(),
            city_id: $('#city').val(),
            business_type_id: $('#business_type').val(),
            lead_source_id: $('#lead_source').val(),
            products_id: $('#product_type').val(),
            per_page: 10
        },
        success: function (data) {
            let html = '';

            if (data.data.length === 0) {
                html = '<tr><td colspan="16" class="empty-state"><i class="bi bi-inbox"></i><h5>No Assigned Leads Found</h5><p>Try adjusting your search or filter criteria.</p></td></tr>';
            } else {
                data.data.forEach(function (record) {
                    let remark = '-';
                    if (record.latest_remark) {
                        const fullRemark = record.latest_remark.remark || '';
                        const shortRemark = fullRemark.length > 15 ? fullRemark.substring(0, 15) + '...' : fullRemark;
                        remark = `<a href="#" class="remark-link" onclick="showRemarksModal(${record.id})" title="${fullRemark.replace(/"/g, '&quot;')}">${shortRemark}</a>`;
                    }

                    html += `
                        <tr>
                            <td>${window.renderLmsStatusPill(record.status?.status_name)}</td>
                            <td>${window.renderLmsOwnerPill(record.user?.name)}</td>
                            <td>${record.prospectus?.prospectus_name ?? 'N/A'}</td>
                            <td>${record.leads_name ?? ''}</td>
                            <td>${record.contact_person ?? ''}</td>
                            <td>${record.contact_number ?? ''}</td>
                            <td>${window.renderLmsDatePill(formatDateOnly(record.next_follow_up_date))}</td>
                            <td>${remark}</td>
                            <td>${record.address ?? 'N/A'}</td>
                            <td>${record.state?.state_name ?? 'N/A'}</td>
                            <td>${record.city?.city_name ?? 'N/A'}</td>
                            <td>${record.email ?? ''}</td>
                            <td>${record.business_type?.business_name ?? 'N/A'}</td>
                            <td>${record.lead_source?.source_name ?? 'N/A'}</td>
                            <td>${record.product?.product_name ?? 'N/A'}</td>
                            <td>${record.ticket_value ?? 'N/A'}</td>
                        </tr>
                    `;
                });
            }

            $('#sales_table tbody').html(html);

            // Build pagination
            buildSimplePagination($('#paginationfilterLinks'), data.current_page || 1, data.last_page || 1);
            $('#paginationLinks').hide();
            $('#paginationfilterLinks').show();
            $('#paginationsearchLinks').hide();
            $('#paginationdateLinks').hide();
            updateRangeInfo(data.from, data.to, data.total);
        },
        error: function (xhr, status, error) {
            console.error("Error:", xhr.responseText);
            alert("Server error occurred. Check the console.");
        }
    });
}

// Handle filter changes
$(document).on('change', '#sales_status, #state, #city, #business_type, #lead_source, #product_type', function () {
    $('#paginationLinks').hide();
    $('#paginationfilterLinks').hide();
    $('#paginationsearchLinks').hide();
    $('#paginationdateLinks').hide();
    loadFilteredAssignedLeads(1);
});

// Handle pagination clicks for filtered results
$(document).on('click', '#paginationfilterLinks .page-link', function (e) {
    e.preventDefault();
    let page = $(this).data('page');
    if (page) {
        loadFilteredAssignedLeads(page);
    }
});

// Handle pagination clicks for main results
$(document).on('click', '#paginationLinks .page-link', function (e) {
    e.preventDefault();
    let page = $(this).data('page');
    if (page) {
        loadAssignedLeads(page);
    }
});

// Search functionality
$(document).on('input', '#search', function () {
    const searchTerm = $(this).val();
    if (searchTerm.length >= 3 || searchTerm.length === 0) {
        $('#paginationLinks').hide();
        $('#paginationfilterLinks').hide();
        $('#paginationsearchLinks').hide();
        $('#paginationdateLinks').hide();
        loadSearchResults(searchTerm, 1);
    }
});

function loadSearchResults(searchTerm, page = 1) {
    $.ajax({
        url: '{{ route("assignedleads.filter") }}?page=' + page,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            search: searchTerm,
            per_page: 10
        },
        success: function (data) {
            let html = '';

            if (data.data.length === 0) {
                html = '<tr><td colspan="16" class="empty-state"><i class="bi bi-inbox"></i><h5>No Assigned Leads Found</h5><p>Try adjusting your search or filter criteria.</p></td></tr>';
            } else {
                data.data.forEach(function (record) {
                    let remark = '-';
                    if (record.latest_remark) {
                        const fullRemark = record.latest_remark.remark || '';
                        const shortRemark = fullRemark.length > 15 ? fullRemark.substring(0, 15) + '...' : fullRemark;
                        remark = `<a href="#" class="remark-link" onclick="showRemarksModal(${record.id})" title="${fullRemark.replace(/"/g, '&quot;')}">${shortRemark}</a>`;
                    }

                    html += `
                        <tr>
                            <td>${window.renderLmsStatusPill(record.status?.status_name)}</td>
                            <td>${window.renderLmsOwnerPill(record.user?.name)}</td>
                            <td>${record.prospectus?.prospectus_name ?? 'N/A'}</td>
                            <td>${record.leads_name ?? ''}</td>
                            <td>${record.contact_person ?? ''}</td>
                            <td>${record.contact_number ?? ''}</td>
                            <td>${window.renderLmsDatePill(formatDateOnly(record.next_follow_up_date))}</td>
                            <td>${remark}</td>
                            <td>${record.address ?? 'N/A'}</td>
                            <td>${record.state?.state_name ?? 'N/A'}</td>
                            <td>${record.city?.city_name ?? 'N/A'}</td>
                            <td>${record.email ?? ''}</td>
                            <td>${record.business_type?.business_name ?? 'N/A'}</td>
                            <td>${record.lead_source?.source_name ?? 'N/A'}</td>
                            <td>${record.product?.product_name ?? 'N/A'}</td>
                            <td>${record.ticket_value ?? 'N/A'}</td>
                        </tr>
                    `;
                });
            }

            $('#sales_table tbody').html(html);

            // Build pagination
            buildSimplePagination($('#paginationsearchLinks'), data.current_page || 1, data.last_page || 1);
            $('#paginationLinks').hide();
            $('#paginationfilterLinks').hide();
            $('#paginationsearchLinks').show();
            $('#paginationdateLinks').hide();
            updateRangeInfo(data.from, data.to, data.total);
        },
        error: function (xhr, status, error) {
            console.error("Error:", xhr.responseText);
            alert("Server error occurred. Check the console.");
        }
    });
}

// Handle pagination clicks for search results
$(document).on('click', '#paginationsearchLinks .page-link', function (e) {
    e.preventDefault();
    let page = $(this).data('page');
    if (page) {
        const searchTerm = $('#search').val();
        loadSearchResults(searchTerm, page);
    }
});

// Date filter functionality
function loadDateFilteredAssignedLeads(fromDate, toDate, page = 1) {
    $.ajax({
        url: '{{ route("assignedleads.filter") }}?page=' + page,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            date_from: fromDate,
            date_to: toDate,
            per_page: 10
        },
        success: function (data) {
            let html = '';

            if (data.data.length === 0) {
                html = '<tr><td colspan="16" class="empty-state"><i class="bi bi-inbox"></i><h5>No Assigned Leads Found</h5><p>Try adjusting your search or filter criteria.</p></td></tr>';
            } else {
                data.data.forEach(function (record) {
                    let remark = '-';
                    if (record.latest_remark) {
                        const fullRemark = record.latest_remark.remark || '';
                        const shortRemark = fullRemark.length > 15 ? fullRemark.substring(0, 15) + '...' : fullRemark;
                        remark = `<a href="#" class="remark-link" onclick="showRemarksModal(${record.id})" title="${fullRemark.replace(/"/g, '&quot;')}">${shortRemark}</a>`;
                    }

                    html += `
                        <tr>
                            <td>${window.renderLmsStatusPill(record.status?.status_name)}</td>
                            <td>${window.renderLmsOwnerPill(record.user?.name)}</td>
                            <td>${record.prospectus?.prospectus_name ?? 'N/A'}</td>
                            <td>${record.leads_name ?? ''}</td>
                            <td>${record.contact_person ?? ''}</td>
                            <td>${record.contact_number ?? ''}</td>
                            <td>${window.renderLmsDatePill(formatDateOnly(record.next_follow_up_date))}</td>
                            <td>${remark}</td>
                            <td>${record.address ?? 'N/A'}</td>
                            <td>${record.state?.state_name ?? 'N/A'}</td>
                            <td>${record.city?.city_name ?? 'N/A'}</td>
                            <td>${record.email ?? ''}</td>
                            <td>${record.business_type?.business_name ?? 'N/A'}</td>
                            <td>${record.lead_source?.source_name ?? 'N/A'}</td>
                            <td>${record.product?.product_name ?? 'N/A'}</td>
                            <td>${record.ticket_value ?? 'N/A'}</td>
                        </tr>
                    `;
                });
            }

            $('#sales_table tbody').html(html);

            // Build pagination
            buildSimplePagination($('#paginationdateLinks'), data.current_page || 1, data.last_page || 1);
            $('#paginationLinks').hide();
            $('#paginationfilterLinks').hide();
            $('#paginationsearchLinks').hide();
            $('#paginationdateLinks').show();
            updateRangeInfo(data.from, data.to, data.total);
        },
        error: function (xhr, status, error) {
            console.error("Error:", xhr.responseText);
            alert("Server error occurred. Check the console.");
        }
    });
}

$(document).on('change', '#from_date, #to_date', function () {
       $('#paginationLinks').hide();
        $('#paginationfilterLinks').hide();
        $('#paginationsearchLinks').hide();
    let from_date = $('#from_date').val();
    let to_date = $('#to_date').val();
    loadDateFilteredAssignedLeads(from_date, to_date, 1); // Start from page 1
});

$(document).on('click', '#paginationdateLinks .page-link', function (e) {
    e.preventDefault();
    let page = $(this).data('page');
    let from_date = $('#from_date').val();
    let to_date = $('#to_date').val();
    if (page) {
        $('#paginationLinks').hide();
        $('#paginationfilterLinks').hide();
        $('#paginationsearchLinks').hide();
        loadDateFilteredAssignedLeads(from_date, to_date, page);
    }
});

// hide filters

 $(document).ready(function () {
    $('#toggleFiltersBtn').on('click', function () {
      let $filterBox = $('.filterScroll');

      if ($filterBox.is(':visible')) {
        $filterBox.slideUp('fast');
        $(this).text('Show Filters ▼');
      } else {
        $filterBox.slideDown('fast');
        $(this).text('Hide Filters ▲');
      }
    });
  });

</script>
@endpush
