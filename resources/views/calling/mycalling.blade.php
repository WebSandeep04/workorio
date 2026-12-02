@extends('layouts.app')

@section('title', 'My Calls (Calls Assigned to Me)')
@section('page_title', 'My Calls (Calls Assigned to Me)')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    .calling-page-container {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        padding: 10px 14px 28px;
        color: #111827;
    }
    .remark-badge-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        background: #F1F5F9;
        color: #1D74F9;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s ease;
        max-width: 170px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .remark-badge-btn:hover {
        background: #EFF6FF;
        color: #1D4ED8;
        transform: translateY(-1px);
    }
    .assign-select-modern {
        font-size: 11.5px;
        font-weight: 500;
        padding: 4px 8px;
        border-radius: 7px;
        border: 1px solid #CBD5E1;
        background: #FFFFFF;
        color: #334155;
        outline: none;
        transition: border-color 0.15s ease;
    }
    .assign-select-modern:focus {
        border-color: #1D74F9;
        box-shadow: 0 0 0 2px rgba(29, 116, 249, 0.12);
    }
    /* Modern Campaign Cards */
    .campaign-list-modern {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 14px;
    }
    .campaign-card-modern {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 16px;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        position: relative;
        overflow: hidden;
    }
    .campaign-card-modern:hover {
        transform: translateY(-2px);
        border-color: #BFDBFE;
        box-shadow: 0 10px 20px -3px rgba(29, 116, 249, 0.08);
    }
    .campaign-card-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: linear-gradient(180deg, #1D74F9, #A811F7);
        opacity: 0;
        transition: opacity 0.2s ease;
    }
    .campaign-card-modern:hover::before {
        opacity: 1;
    }
    #campaignListView, #campaignDataView {
        display: none;
    }
</style>
@endpush

@section('content')
<div class="calling-page-container">
    <!-- Unified Calling Scope Bar -->
    @include('calling.partials.scope-bar')

    <!-- Modern KPI Cards -->
    <div class="lms-kpi-grid cols-3 mb-3">
        <!-- Total Assigned -->
        <div class="lms-kpi-card">
            <div class="lms-kpi-top">
                <span class="lms-kpi-label">TOTAL ASSIGNED</span>
                <div class="sc-icon c-blue">
                    <i class="bi bi-person-check-fill"></i>
                </div>
            </div>
            <div class="lms-kpi-val" id="totalAssigned">0</div>
            <div class="lms-kpi-foot">
                <span class="lms-kpi-badge neutral">
                    <i class="bi bi-person"></i> My Calling Queue
                </span>
            </div>
        </div>

        <!-- Active Filters -->
        <div class="lms-kpi-card">
            <div class="lms-kpi-top">
                <span class="lms-kpi-label">ACTIVE FILTERS</span>
                <div class="sc-icon c-amber">
                    <i class="bi bi-funnel"></i>
                </div>
            </div>
            <div class="lms-kpi-val" id="activeFilters">0</div>
            <div class="lms-kpi-foot">
                <span class="lms-kpi-badge pending">
                    <i class="bi bi-sliders"></i> Filter Criteria
                </span>
            </div>
        </div>

        <!-- Latest Update -->
        <div class="lms-kpi-card">
            <div class="lms-kpi-top">
                <span class="lms-kpi-label">LATEST UPDATE</span>
                <div class="sc-icon c-emerald">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
            <div class="lms-kpi-val" id="lastUpdated" style="font-size: 20px; line-height: 1.2;">--</div>
            <div class="lms-kpi-foot">
                <span class="lms-kpi-badge done">
                    <i class="bi bi-check-circle"></i> Live Synced
                </span>
            </div>
        </div>
    </div>

    <!-- View Mode Switcher Pills -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div class="lms-scope-pills">
            <button type="button" class="lms-scope-pill view-toggle-btn active" data-view="list">
                <i class="bi bi-table"></i> Detailed View
            </button>
            <button type="button" class="lms-scope-pill view-toggle-btn" data-view="campaign">
                <i class="bi bi-grid-3x3-gap"></i> Campaign Matrix
            </button>
        </div>
    </div>

    <!-- 1. DETAILED VIEW -->
    <div id="mainListView">
        <!-- Search & Filter Controls Bar -->
        <div class="lms-sub-bar">
            <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 550px;">
                <div class="lms-table-search flex-grow-1" style="position: relative;">
                    <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
                    <input type="text" id="filter_name" placeholder="Quick search by name, contact, company..." style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none;">
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <button type="button" id="toggleFilterBtn" class="lms-btn-filter" style="display: inline-flex; align-items: center; gap: 6px; height: 38px; padding: 0 14px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.15s ease;">
                    <i class="bi bi-sliders2"></i> Filters
                    <span id="filterCountBadge" style="display: none; padding: 1px 6px; font-size: 10px; border-radius: 10px; background: #1D74F9; color: #fff; font-weight: 700;">0</span>
                </button>
                <button type="button" id="resetFilters" class="btn btn-sm btn-light border" style="height: 38px; border-radius: 9px; font-size: 12px; font-weight: 600; color: #64748B; padding: 0 12px;">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </button>
            </div>
        </div>

        <!-- Modern Collapsible Filter Drawer -->
        <div id="filterDrawer" class="lms-filter-drawer" style="display: none; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 14px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-megaphone me-1 text-primary"></i> Campaign</label>
                    <select id="filter_campaign" class="form-select form-select-sm" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
                        <option value="">All Campaigns</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-geo-alt me-1 text-primary"></i> State</label>
                    <select id="filter_state" class="form-select form-select-sm" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
                        <option value="">All States</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-buildings me-1 text-primary"></i> City</label>
                    <select id="filter_city" class="form-select form-select-sm" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
                        <option value="">All Cities</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-telephone me-1 text-primary"></i> Calling Type</label>
                    <select id="filter_calling_type" class="form-select form-select-sm" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
                        <option value="">All Types</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Modern Table Wrap -->
        <div class="lms-table-wrap">
            <div class="table-responsive" style="margin: 0; padding: 0; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                <table class="table lms-table align-middle m-0" id="callingTable">
                    <thead>
                        <tr>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Module</th>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Lead Name</th>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Company</th>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Contact Person</th>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Legal Status</th>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">GST No</th>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Turnover</th>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">State</th>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">City</th>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Contact</th>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap; width: 150px;">Assign To</th>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap; width: 160px;">Remarks</th>
                        </tr>
                    </thead>
                    <tbody style="font-size: 13px; color: #1E293B;">
                        <tr><td colspan="12" class="text-center py-5 text-muted">Awaiting data stream...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Table Meta & Pagination -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-3">
            <div class="d-flex align-items-center gap-3">
                <div class="text-muted small" id="rangeInfo" style="font-size: 12px; font-weight: 500;">Showing 0-0 from 0 data</div>
                <div class="d-flex align-items-center gap-1" id="gotoPageWrapper" style="display: none;">
                    <input type="number" id="gotoPageInput" placeholder="Page" style="width: 55px; height: 28px; font-size: 11px; border-radius: 6px; border: 1px solid #CBD5E1; padding: 0 6px; text-align: center;">
                    <button type="button" id="gotoPageBtn" class="btn btn-sm btn-light border py-0 px-2" style="height: 28px; font-size: 11px; font-weight: 600;">Go</button>
                </div>
            </div>
            <ul class="pagination pagination-sm m-0" id="paginationLinks" style="gap: 4px;"></ul>
        </div>
    </div>

    <!-- 2. CAMPAIGN MATRIX -->
    <div id="campaignListView">
        <div class="campaign-list-modern" id="campaignGrid"></div>
    </div>

    <!-- 3. CAMPAIGN DRILLDOWN VIEW -->
    <div id="campaignDataView">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <button type="button" class="btn btn-sm btn-light border d-inline-flex align-items-center gap-2" onclick="showCampaignList()" style="border-radius: 8px; font-size: 12px; font-weight: 600; color: #1D74F9;">
                <i class="bi bi-arrow-left"></i> Return to Campaign Matrix
            </button>
            <div class="fw-bold text-dark" id="selectedCampTitle" style="font-size: 14px;">Scope</div>
        </div>

        <div class="lms-table-wrap">
            <div class="table-responsive" style="margin: 0; padding: 0; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                <table class="table lms-table align-middle m-0" id="campDataTable">
                    <thead>
                        <tr>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Identity</th>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Company</th>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Contact Person</th>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Communication</th>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Legal Status</th>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">GST No</th>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Region</th>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">District</th>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Phone</th>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap; width: 150px;">Handover</th>
                            <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap; width: 160px;">Remarks</th>
                        </tr>
                    </thead>
                    <tbody style="font-size: 13px; color: #1E293B;">
                        <tr><td colspan="11" class="text-center py-5 text-muted">Awaiting records...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-3">
            <div class="d-flex align-items-center gap-3">
                <div class="text-muted small" id="campRangeInfo" style="font-size: 12px; font-weight: 500;">Showing 0-0 from 0 data</div>
                <div class="d-flex align-items-center gap-1" id="campGotoPageWrapper" style="display: none;">
                    <input type="number" id="campGotoPageInput" placeholder="Page" style="width: 55px; height: 28px; font-size: 11px; border-radius: 6px; border: 1px solid #CBD5E1; padding: 0 6px; text-align: center;">
                    <button type="button" id="campGotoPageBtn" class="btn btn-sm btn-light border py-0 px-2" style="height: 28px; font-size: 11px; font-weight: 600;">Go</button>
                </div>
            </div>
            <ul class="pagination pagination-sm m-0" id="campPaginationLinks" style="gap: 4px;"></ul>
        </div>
    </div>

    <!-- Remarks Modal Partial -->
    @include('partials.remarks-modal')
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        const $tbody = $('#callingTable tbody');
        let currentCampaignId = null;

        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

        // Filter drawer toggle
        $('#toggleFilterBtn').on('click', function() {
            $('#filterDrawer').slideToggle(200);
            $(this).toggleClass('active');
        });

        $('.view-toggle-btn').on('click', function() {
            const view = $(this).data('view');
            $('.view-toggle-btn').removeClass('active');
            $(this).addClass('active');

            if (view === 'list') {
                $('#mainListView').fadeIn(200);
                $('#campaignListView').hide();
                $('#campaignDataView').hide();
                loadData(1);
            } else {
                $('#mainListView').hide();
                $('#campaignListView').fadeIn(200);
                $('#campaignDataView').hide();
                loadCampaigns();
            }
        });

        window.showCampaignList = function() {
            $('#campaignListView').fadeIn(200);
            $('#campaignDataView').hide();
        };

        function loadCampaigns() {
            $('#campaignGrid').html('<div class="p-5 text-center w-100 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div> Indexing campaign records...</div>');
            $.get('{{ route("calling.my.my-campaigns") }}', function(resp) {
                let html = '';
                resp.forEach(function(c) {
                    html += `
                    <div class="campaign-card-modern" onclick="loadCampaignLeads(${c.id}, '${c.name.replace(/'/g, "\\'")}')">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge" style="background: #EFF6FF; color: #1D74F9; font-size: 11px; font-weight: 700; padding: 4px 8px; border-radius: 6px;">Campaign</span>
                            <span style="font-size: 11px; color: #94A3B8;"><i class="bi bi-calendar3"></i> Active</span>
                        </div>
                        <div class="fw-bold mb-1" style="font-size: 15px; color: #0F172A;">${c.name}</div>
                        <div class="d-flex align-items-center justify-content-between mt-3 pt-2 border-top" style="font-size: 12px; color: #64748B;">
                            <span>Dedicated Leads:</span>
                            <span class="fw-bold text-primary" style="font-size: 14px;">${c.leads_count}</span>
                        </div>
                    </div>`;
                });
                if(!resp.length) html = '<div class="p-5 text-center w-100 text-muted">No campaigns found.</div>';
                $('#campaignGrid').html(html);
            });
        }

        let currentCampName = '';

        window.loadCampaignLeads = function(campId, campName, page = 1) {
            currentCampaignId = campId;
            if (campName) currentCampName = campName;
            $('#selectedCampTitle').text(currentCampName);
            $('#campaignListView').hide();
            $('#campaignDataView').fadeIn(200);
            $('#campDataTable tbody').html('<tr><td colspan="11" class="text-center p-4 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div> Executing query...</td></tr>');

            $.post('{{ route("calling.my.filter") }}?page=' + page, { campaign_id: campId }).done(function(data) {
                let rows = data.data || [];
                let html = '';
                rows.forEach(function(r) {
                    let remarkText = r.latest_remark ? (r.latest_remark.length > 15 ? r.latest_remark.substring(0, 15) + '...' : r.latest_remark) : 'Add remark';
                    let dropdown = getTeamDropdown(r.id, r.calling_campaign_id);
                    let legalBadge = (r.legal_status && r.legal_status !== '-') 
                        ? `<span class="badge" style="background: #F8FAFC; border: 1px solid #E2E8F0; color: #475569; font-weight: 600; padding: 4px 8px; border-radius: 6px; font-size: 11px;">${r.legal_status}</span>` 
                        : '<span class="text-muted">—</span>';
                    let turnoverBadge = (r.turnover && r.turnover !== '-')
                        ? `<span class="badge" style="background: #FFFBEB; color: #92400E; border: 1px solid #FDE68A; font-weight: 600; font-size: 11px; padding: 3px 8px; border-radius: 6px;">${r.turnover}</span>`
                        : '<span class="text-muted">—</span>';
                    let gstBadge = (r.gst_number && r.gst_number !== '-')
                        ? `<span style="font-family: monospace; font-size: 11.5px; color: #64748B; background: #F8FAFC; padding: 2px 6px; border-radius: 4px; border: 1px solid #E2E8F0;">${r.gst_number}</span>`
                        : '<span class="text-muted">—</span>';

                    html += `<tr id="row-${r.id}-${r.calling_campaign_id}">
                        <td><span class="fw-bold text-dark" style="color: #0F172A; font-size: 13.5px;">${r.name || '-'}</span></td>
                        <td><span style="color: #334155; font-weight: 500;">${r.company_name || '-'}</span></td>
                        <td><span style="color: #475569;"><i class="bi bi-person text-muted me-1"></i>${r.contact_person || '-'}</span></td>
                        <td style="color: #64748B;">${r.email || '-'}</td>
                        <td>${legalBadge}</td>
                        <td>${gstBadge}</td>
                        <td>${turnoverBadge}</td>
                        <td><span style="color: #475569; font-size: 12.5px;">${r.state || '-'}</span></td>
                        <td><span style="color: #475569; font-size: 12.5px;">${r.city || '-'}</span></td>
                        <td><span style="font-family: monospace; font-weight: 600; color: #0F172A; font-size: 12.5px;"><i class="bi bi-telephone text-muted me-1"></i>${r.phone || '-'}</span></td>
                        <td>${dropdown}</td>
                        <td>
                            <a href="javascript:void(0)" onclick="showRemarksModal(${r.id})" class="remark-badge-btn" title="${r.latest_remark || ''}">
                                <i class="bi bi-chat-left-dots text-primary"></i> <span>${remarkText}</span>
                            </a>
                        </td>
                    </tr>`;
                });
                if(!rows.length) html = '<tr><td colspan="11" class="text-center p-4 text-muted">Empty result set.</td></tr>';
                $('#campDataTable tbody').html(html);
                buildCampPagination(data);
            });
        }

        function buildCampPagination(data) {
            const $container = $('#campPaginationLinks');
            $container.empty();
            if (!data.last_page || data.last_page <= 1) {
                $('#campGotoPageWrapper').hide();
                $('#campRangeInfo').text(`Showing ${data.from || 0}-${data.to || 0} from ${data.total || 0} data`);
                return;
            }
            $('#campGotoPageWrapper').show();
            $('#campGotoPageInput').attr('max', data.last_page).val(data.current_page);

            $container.append(`<li class="page-item ${data.current_page === 1 ? 'disabled' : ''}"><a class="page-link camp-page-link" href="#" data-page="${data.current_page - 1}" style="border-radius: 7px; border: 1px solid #E2E8F0; color: #475569; font-weight: 600; padding: 4px 10px;"><i class="bi bi-chevron-left"></i></a></li>`);
            
            let current = data.current_page;
            let last = data.last_page;
            let start = Math.max(1, current - 2);
            let end = Math.min(last, current + 2);

            for (let p = start; p <= end; p++) {
                const isActive = p === current;
                $container.append(`
                    <li class="page-item ${isActive ? 'active' : ''}">
                        <a class="page-link camp-page-link" href="#" data-page="${p}" style="border-radius: 7px; ${isActive ? 'background: #1D74F9; border-color: #1D74F9; color: #fff; font-weight: 700;' : 'border: 1px solid #E2E8F0; color: #475569; font-weight: 500;'} padding: 4px 10px;">${p}</a>
                    </li>
                `);
            }

            $container.append(`<li class="page-item ${data.current_page === data.last_page ? 'disabled' : ''}"><a class="page-link camp-page-link" href="#" data-page="${data.current_page + 1}" style="border-radius: 7px; border: 1px solid #E2E8F0; color: #475569; font-weight: 600; padding: 4px 10px;"><i class="bi bi-chevron-right"></i></a></li>`);
            $('#campRangeInfo').text(`Showing ${data.from || 0}-${data.to || 0} from ${data.total || 0} data`);
        }

        function getTeamDropdown(id, campId) {
            let options = '<option value="">Assign To...</option>';
            if (window.teamMembers && window.teamMembers.length > 0) {
                window.teamMembers.forEach(m => {
                    options += `<option value="${m.id}">${m.name}</option>`;
                });
            }
            return `<select class="assign-select-modern" onchange="performReassign(${id}, ${campId}, this.value)">${options}</select>`;
        }

        window.performReassign = function(callingId, campId, newUserId) {
            if (!newUserId) return;
            if (!confirm('Reassign this lead to the selected user? It will be removed from your list.')) return;

            $.post('{{ route("calling.my.reassign") }}', {
                calling_id: callingId,
                campaign_id: campId,
                new_user_id: newUserId
            }).done(function(resp) {
                if (resp.success) {
                    $(`#row-${callingId}-${campId}`).fadeOut(300, function() { $(this).remove(); });
                    let count = parseInt($('#totalAssigned').text().replace(/,/g, '')) - 1;
                    $('#totalAssigned').text(count.toLocaleString('en-IN'));
                }
            });
        }

        function loadFilterData() {
            $.get('{{ route("calling.my.filter-options") }}', function(resp) {
                var $camp = $('#filter_campaign');
                $camp.empty().append('<option value="">All Campaigns</option>');
                (resp.campaigns || []).forEach(function(c){
                    $camp.append('<option value="'+c.id+'">'+c.name+'</option>');
                });

                var $state = $('#filter_state');
                $state.empty().append('<option value="">All States</option>');
                (resp.states || []).forEach(function(s){
                    $state.append('<option value="'+s.id+'">'+s.name+'</option>');
                });

                var $type = $('#filter_calling_type');
                $type.empty().append('<option value="">All Types</option>');
                (resp.calling_types || []).forEach(function(t){
                    $type.append('<option value="'+t.id+'">'+t.name+'</option>');
                });
            });
        }

        function loadTeamMembers(callback) {
            $.get('{{ route("calling.my.team-members") }}', function(resp) {
                window.teamMembers = resp || [];
                if(callback) callback();
            });
        }

        function loadCitiesByState(stateId) {
            if (!stateId) { $('#filter_city').html('<option value="">All Cities</option>'); return; }
            $.get('{{ route("calling.my.cities", ["stateId" => ":id"]) }}'.replace(':id', stateId), function(cities){
                var $city = $('#filter_city');
                $city.empty().append('<option value="">All Cities</option>');
                (cities || []).forEach(function(c){ $city.append('<option value="'+c.id+'">'+c.name+'</option>'); });
            });
        }

        function renderRows(rows) {
            var html = '';
            if (rows && rows.length) {
                rows.forEach(function(r){
                    let remarkText = r.latest_remark ? (r.latest_remark.length > 15 ? r.latest_remark.substring(0, 15) + '...' : r.latest_remark) : 'Add remark';
                    let dropdown = getTeamDropdown(r.id, r.calling_campaign_id);
                    let legalBadge = (r.legal_status && r.legal_status !== '-') 
                        ? `<span class="badge" style="background: #F8FAFC; border: 1px solid #E2E8F0; color: #475569; font-weight: 600; padding: 4px 8px; border-radius: 6px; font-size: 11px;">${r.legal_status}</span>` 
                        : '<span class="text-muted">—</span>';
                    let turnoverBadge = (r.turnover && r.turnover !== '-')
                        ? `<span class="badge" style="background: #FFFBEB; color: #92400E; border: 1px solid #FDE68A; font-weight: 600; font-size: 11px; padding: 3px 8px; border-radius: 6px;">${r.turnover}</span>`
                        : '<span class="text-muted">—</span>';
                    let gstBadge = (r.gst_number && r.gst_number !== '-')
                        ? `<span style="font-family: monospace; font-size: 11.5px; color: #64748B; background: #F8FAFC; padding: 2px 6px; border-radius: 4px; border: 1px solid #E2E8F0;">${r.gst_number}</span>`
                        : '<span class="text-muted">—</span>';

                    html += `<tr id="row-${r.id}-${r.calling_campaign_id}">
                        <td><span class="badge" style="background: #EFF6FF; color: #1D4ED8; border: 1px solid #DBEAFE; font-weight: 600; font-size: 11px; padding: 4px 8px; border-radius: 6px;"><i class="bi bi-layers me-1 text-primary"></i>${r.campaign_name || 'Standard'}</span></td>
                        <td><span class="fw-bold text-dark" style="color: #0F172A; font-size: 13.5px;">${r.name || '-'}</span></td>
                        <td><span style="color: #334155; font-weight: 500;">${r.company_name || '-'}</span></td>
                        <td><span style="color: #475569;"><i class="bi bi-person text-muted me-1"></i>${r.contact_person || '-'}</span></td>
                        <td>${legalBadge}</td>
                        <td>${gstBadge}</td>
                        <td>${turnoverBadge}</td>
                        <td><span style="color: #475569; font-size: 12.5px;">${r.state || '-'}</span></td>
                        <td><span style="color: #475569; font-size: 12.5px;">${r.city || '-'}</span></td>
                        <td><span style="font-family: monospace; font-weight: 600; color: #0F172A; font-size: 12.5px;"><i class="bi bi-telephone text-muted me-1"></i>${r.phone || '-'}</span></td>
                        <td>${dropdown}</td>
                        <td>
                            <a href="javascript:void(0)" onclick="showRemarksModal(${r.id})" class="remark-badge-btn" title="${r.latest_remark || ''}">
                                <i class="bi bi-chat-left-dots text-primary"></i> <span>${remarkText}</span>
                            </a>
                        </td>
                    </tr>`;
                });
            } else {
                html = '<tr><td colspan="12" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-3 d-block mb-2 text-secondary"></i>No calling records in your queue.</td></tr>';
            }
            $tbody.html(html);
        }

        function loadData(page = 1) {
            var name = ($('#filter_name').val() || '').trim();
            var campaignId = $('#filter_campaign').val();
            var stateId = $('#filter_state').val();
            var cityId = $('#filter_city').val();
            var typeId = $('#filter_calling_type').val();
            const appliedCount = [name, campaignId, stateId, cityId, typeId].filter(Boolean).length;
            $('#activeFilters').text(appliedCount);
            if (appliedCount > 0) {
                $('#filterCountBadge').text(appliedCount).show();
                $('#toggleFilterBtn').css({'border-color': '#1D74F9', 'color': '#1D74F9'});
            } else {
                $('#filterCountBadge').hide();
                $('#toggleFilterBtn').css({'border-color': '#E2E8F0', 'color': '#475569'});
            }

            $.post('{{ route("calling.my.filter") }}?page=' + page, {
                name: name, campaign_id: campaignId, state_id: stateId, city_id: cityId, calling_type_id: typeId
            }).done(function(data){
                renderRows(data.data || []);
                buildPagination(data);
                $('#totalAssigned').text((data.total || 0).toLocaleString('en-IN'));
                $('#lastUpdated').text(new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}));
            });
        }

        function buildPagination(data) {
            const $container = $('#paginationLinks');
            $container.empty();
            if (data.last_page <= 1) {
                $('#gotoPageWrapper').hide();
                $('#rangeInfo').text(`Showing ${data.from || 0}-${data.to || 0} from ${data.total || 0} data`);
                return;
            }
            $('#gotoPageWrapper').show();
            $('#gotoPageInput').attr('max', data.last_page).val(data.current_page);

            let current = data.current_page;
            let last = data.last_page;

            $container.append(`<li class="page-item ${current === 1 ? 'disabled' : ''}"><a class="page-link" href="#" data-page="${current - 1}" style="border-radius: 7px; border: 1px solid #E2E8F0; color: #475569; font-weight: 600; padding: 4px 10px;"><i class="bi bi-chevron-left"></i></a></li>`);
            
            let start = Math.max(1, current - 2);
            let end = Math.min(last, current + 2);

            for (let p = start; p <= end; p++) {
                const isActive = p === current;
                $container.append(`
                    <li class="page-item ${isActive ? 'active' : ''}">
                        <a class="page-link" href="#" data-page="${p}" style="border-radius: 7px; ${isActive ? 'background: #1D74F9; border-color: #1D74F9; color: #fff; font-weight: 700;' : 'border: 1px solid #E2E8F0; color: #475569; font-weight: 500;'} padding: 4px 10px;">${p}</a>
                    </li>
                `);
            }

            $container.append(`<li class="page-item ${current === last ? 'disabled' : ''}"><a class="page-link" href="#" data-page="${current + 1}" style="border-radius: 7px; border: 1px solid #E2E8F0; color: #475569; font-weight: 600; padding: 4px 10px;"><i class="bi bi-chevron-right"></i></a></li>`);
            $('#rangeInfo').text(`Showing ${data.from || 0}-${data.to || 0} from ${data.total || 0} data`);
        }

        $('#gotoPageBtn').on('click', function() {
            const page = parseInt($('#gotoPageInput').val());
            const max = parseInt($('#gotoPageInput').attr('max'));
            if (page >= 1 && page <= max) {
                loadData(page);
            } else {
                alert('Please enter a valid page number between 1 and ' + max);
            }
        });

        $('#gotoPageInput').on('keypress', function(e) {
            if (e.which == 13) {
                $('#gotoPageBtn').click();
            }
        });

        loadFilterData(); 
        loadTeamMembers(() => {
            loadData(1);
        });

        $('#filter_campaign').on('change', () => loadData(1));
        $('#filter_state').on('change', function(){ loadCitiesByState($(this).val()); loadData(1); });
        $('#filter_city').on('change', () => loadData(1));
        $('#filter_calling_type').on('change', () => loadData(1));
        $('#filter_name').on('input', function() { loadData(1); });
        $('#resetFilters').on('click', function() {
            $('#filter_name').val(''); $('#filter_campaign').val(''); $('#filter_state').val(''); $('#filter_city').html('<option value="">All Cities</option>');
            $('#filter_calling_type').val('');
            loadData(1);
        });

        $('#campGotoPageBtn').on('click', function() {
            const page = parseInt($('#campGotoPageInput').val());
            const max = parseInt($('#campGotoPageInput').attr('max'));
            if (page >= 1 && page <= max) {
                if (currentCampaignId) {
                    loadCampaignLeads(currentCampaignId, null, page);
                }
            } else {
                alert('Please enter a valid page number between 1 and ' + max);
            }
        });

        $('#campGotoPageInput').on('keypress', function(e) {
            if (e.which == 13) {
                $('#campGotoPageBtn').click();
            }
        });

        $(document).on('click', '.camp-page-link', function(e) {
            e.preventDefault();
            const page = $(this).data('page');
            if (page && currentCampaignId) {
                loadCampaignLeads(currentCampaignId, null, page);
            }
        });

        $(document).on('click', '.page-link:not(.camp-page-link)', function(e) { 
            e.preventDefault(); 
            loadData($(this).data('page')); 
        });
    });
</script>
@endpush
