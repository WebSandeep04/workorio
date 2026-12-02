@extends('layouts.app')

@section('title', "All Calls")
@section('page_title', "All Calls")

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
</style>
@endpush

@section('content')
<div class="calling-page-container">
    <!-- Unified Scope Bar -->
    @include('calling.partials.scope-bar')

    <!-- Notification Holder -->
    <div id="alertContainer" class="alert-holder"></div>

    <!-- Modern KPI Cards Grid -->
    <div class="lms-kpi-grid cols-3 mb-3">
        <!-- Total Calls -->
        <div class="lms-kpi-card">
            <div class="lms-kpi-top">
                <span class="lms-kpi-label">TOTAL CALLS</span>
                <div class="sc-icon c-blue">
                    <i class="bi bi-telephone-outbound"></i>
                </div>
            </div>
            <div class="lms-kpi-val" id="totalDue">0</div>
            <div class="lms-kpi-foot">
                <span class="lms-kpi-badge neutral">
                    <i class="bi bi-collection"></i> Global Queue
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

        <!-- Last Update -->
        <div class="lms-kpi-card">
            <div class="lms-kpi-top">
                <span class="lms-kpi-label">LAST UPDATE</span>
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

    <!-- Search & Filter Bar -->
    <div class="lms-sub-bar">
        <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 550px;">
            <div class="lms-table-search flex-grow-1" style="position: relative;">
                <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
                <input type="text" id="filter_name" placeholder="Search by name, contact, company, phone, email..." style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none; transition: border-color 0.15s ease;">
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
            <div class="col-md-4">
                <label class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-geo-alt me-1 text-primary"></i> State</label>
                <select id="filter_state" class="form-select form-select-sm" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
                    <option value="">All States</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-buildings me-1 text-primary"></i> City</label>
                <select id="filter_city" class="form-select form-select-sm" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
                    <option value="">All Cities</option>
                </select>
            </div>
            <div class="col-md-4">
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
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Name</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Company</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Contact Person</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Email</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Calling Type</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Status</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">GST No</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Turnover</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">State</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">City</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Phone</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Follow-up Date</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Remarks</th>
                    </tr>
                </thead>
                <tbody style="font-size: 13px; color: #1E293B;">
                    <tr>
                        <td colspan="13" class="text-center py-4 text-muted">Loading calls...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Table Meta & Modern Pagination -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-3">
        <div class="text-muted small" id="allCallingRangeInfo" style="font-size: 12px; font-weight: 500;">
            Showing 0-0 from 0 data
        </div>

        <div>
            <ul class="pagination pagination-sm m-0" id="paginationLinks" style="gap: 4px;"></ul>
            <ul class="pagination pagination-sm m-0" id="paginationFilterLinks" style="display: none; gap: 4px;"></ul>
        </div>
    </div>

    <!-- Remarks Modal Partial -->
    @include('partials.remarks-modal')
</div>
@endsection

@push('scripts')
<script>
$(function () {
    const $tbody = $('#callingTable tbody');
    let currentPage = 1;
    let currentFilterPage = 1;
    let totalDue = 0;

    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    const formatNumber = (value) => Number(value || 0).toLocaleString('en-IN');

    // Toggle filter drawer
    $('#toggleFilterBtn').on('click', function() {
        $('#filterDrawer').slideToggle(200);
        $(this).toggleClass('active');
    });

    function showAlert(type, message) {
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const icon = type === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle';
        const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 10px;">
                <i class="bi ${icon} me-2"></i>${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>`;
        $('#alertContainer').html(alertHtml);
        setTimeout(() => $('#alertContainer .alert').fadeOut(function() { $(this).remove(); }), 3500);
    }

    // Modern Pagination builder
    function buildPagination($container, current, last) {
        $container.empty();
        if (!last || last <= 1) return;

        // Previous button
        $container.append(`
            <li class="page-item ${current === 1 ? 'disabled' : ''}">
                <a class="page-link" href="#" data-page="${Math.max(1, current - 1)}" style="border-radius: 7px; border: 1px solid #E2E8F0; color: #475569; font-weight: 600; padding: 4px 10px;">
                  <i class="bi bi-chevron-left"></i>
                </a>
            </li>
        `);

        let start = Math.max(1, current - 2);
        let end = Math.min(last, current + 2);

        if (start > 1) {
            $container.append(`
                <li class="page-item">
                    <a class="page-link" href="#" data-page="1" style="border-radius: 7px; border: 1px solid #E2E8F0; color: #475569; padding: 4px 10px;">1</a>
                </li>
            `);
            if (start > 2) {
                $container.append(`<li class="page-item disabled"><span class="page-link" style="border: none; background: transparent; padding: 4px 6px;">...</span></li>`);
            }
        }

        for (let p = start; p <= end; p++) {
            const isActive = p === current;
            $container.append(`
                <li class="page-item ${isActive ? 'active' : ''}">
                    <a class="page-link" href="#" data-page="${p}" style="border-radius: 7px; ${isActive ? 'background: #1D74F9; border-color: #1D74F9; color: #fff; font-weight: 700;' : 'border: 1px solid #E2E8F0; color: #475569; font-weight: 500;'} padding: 4px 10px;">${p}</a>
                </li>
            `);
        }

        if (end < last) {
            if (end < last - 1) {
                $container.append(`<li class="page-item disabled"><span class="page-link" style="border: none; background: transparent; padding: 4px 6px;">...</span></li>`);
            }
            $container.append(`
                <li class="page-item">
                    <a class="page-link" href="#" data-page="${last}" style="border-radius: 7px; border: 1px solid #E2E8F0; color: #475569; padding: 4px 10px;">${last}</a>
                </li>
            `);
        }

        // Next button
        $container.append(`
            <li class="page-item ${current === last ? 'disabled' : ''}">
                <a class="page-link" href="#" data-page="${Math.min(last, current + 1)}" style="border-radius: 7px; border: 1px solid #E2E8F0; color: #475569; font-weight: 600; padding: 4px 10px;">
                  <i class="bi bi-chevron-right"></i>
                </a>
            </li>
        `);
    }

    function updateRangeInfo(from, to, total) {
        if (!total) {
            $('#allCallingRangeInfo').text('Showing 0-0 from 0 data');
            return;
        }
        $('#allCallingRangeInfo').text(`Showing ${from || 0}-${to || 0} from ${total || 0} data`);
    }

    function updateTotals(meta) {
        if (!meta) return;
        totalDue = meta.total || 0;
        $('#totalDue').text(formatNumber(totalDue));
        $('#lastUpdated').text(new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }));
    }

    function setActiveFiltersCount(count) {
        $('#activeFilters').text(formatNumber(count));
        if (count > 0) {
            $('#filterCountBadge').text(count).show();
            $('#toggleFilterBtn').css({'border-color': '#1D74F9', 'color': '#1D74F9'});
        } else {
            $('#filterCountBadge').hide();
            $('#toggleFilterBtn').css({'border-color': '#E2E8F0', 'color': '#475569'});
        }
    }

    function populateStates(states) {
        const $state = $('#filter_state');
        $state.empty().append('<option value="">All States</option>');
        (states || []).forEach((s) => $state.append(`<option value="${s.id}">${s.name}</option>`));
    }

    function populateCallingTypeFilter(types) {
        const $filter = $('#filter_calling_type');
        $filter.empty().append('<option value="">All Types</option>');
        (types || []).forEach((ct) => $filter.append(`<option value="${ct.id}">${ct.name}</option>`));
    }

    function loadFilterOptions() {
        return $.get('{{ route("calling.all.filter-options") }}').done((resp) => {
            if (resp.states) populateStates(resp.states);
            if (resp.calling_types && resp.calling_types.length) {
                window.callingTypes = resp.calling_types;
                populateCallingTypeFilter(window.callingTypes);
            }
        });
    }

    function ensureCallingTypes() {
        if (window.callingTypes && window.callingTypes.length) {
            populateCallingTypeFilter(window.callingTypes);
            return $.Deferred().resolve().promise();
        }
        return $.get('{{ route("getcallingtypes") }}').done((types) => {
            window.callingTypes = types || [];
            populateCallingTypeFilter(window.callingTypes);
        });
    }

    function loadCities(stateId) {
        if (!stateId) {
            $('#filter_city').html('<option value="">All Cities</option>');
            return;
        }
        const url = '{{ route("calling.all.cities", ["stateId" => 0]) }}'.replace(/0$/, String(stateId));
        $.get(url).done((cities) => {
            const $city = $('#filter_city');
            $city.empty().append('<option value="">All Cities</option>');
            (cities || []).forEach((c) => $city.append(`<option value="${c.id}">${c.name}</option>`));
        });
    }

    function renderRows(rows) {
        let html = '';
        if (rows && rows.length) {
            rows.forEach((r) => {
                const stateName = r.state || '-';
                const cityName = r.city || '-';
                const phone = r.phone || r.mobile || '';
                const fullRemark = (r.latest_remark && r.latest_remark.remark) ? r.latest_remark.remark : '';
                const shortRemark = fullRemark ? (fullRemark.length > 15 ? `${fullRemark.substring(0, 15)}...` : fullRemark) : 'Add remark';
                
                const remarkLink = `<a href="javascript:void(0)" class="remark-badge-btn" onclick="showRemarksModal(${r.id})" title="${fullRemark.replace(/"/g, '&quot;')}"><i class="bi bi-chat-left-dots text-primary"></i> <span>${shortRemark}</span></a>`;
                
                const cTypeId = r.calling_type_id ? Number(r.calling_type_id) : 0;
                let cTypeObj = window.callingTypes ? window.callingTypes.find(ct => Number(ct.id) === cTypeId) : null;
                const cTypeName = cTypeObj ? cTypeObj.name : (r.calling_type ? (r.calling_type.name || '-') : '-');
                
                const statusName = r.status ? r.status.status_name : 'No Status';
                const sLower = statusName.toLowerCase();
                let statusClass = 'no-status';
                if (sLower.includes('won') || sLower.includes('converted')) statusClass = 'close-won';
                else if (sLower.includes('lost') || sLower.includes('cancel')) statusClass = 'close-lost';
                else if (sLower.includes('not interested') || sLower.includes('junk') || sLower.includes('spam')) statusClass = 'not-interested';
                else if (sLower.includes('interested')) statusClass = 'interested';
                else if (sLower.includes('qualified')) statusClass = 'qualified';
                else if (sLower.includes('cold') || sLower.includes('warm') || sLower.includes('hold')) statusClass = 'cold';
                else if (sLower.includes('engage') || sLower.includes('callback') || sLower.includes('later')) statusClass = 'engage-later';

                const turnoverBadge = (r.turnover && r.turnover !== '-')
                    ? `<span class="badge" style="background: #FFFBEB; color: #92400E; border: 1px solid #FDE68A; font-weight: 600; font-size: 11px; padding: 3px 8px; border-radius: 6px;">${r.turnover}</span>`
                    : '<span class="text-muted">—</span>';
                const gstBadge = (r.gst_number && r.gst_number !== '-')
                    ? `<span style="font-family: monospace; font-size: 11.5px; color: #64748B; background: #F8FAFC; padding: 2px 6px; border-radius: 4px; border: 1px solid #E2E8F0;">${r.gst_number}</span>`
                    : '<span class="text-muted">—</span>';

                html += `
                <tr id="row-${r.id}">
                    <td><span class="fw-bold text-dark" style="color: #0F172A; font-size: 13.5px;">${r.name || '-'}</span></td>
                    <td><span style="color: #334155; font-weight: 500;">${r.company_name || '-'}</span></td>
                    <td><span style="color: #475569;"><i class="bi bi-person text-muted me-1"></i>${r.contact_person || '-'}</span></td>
                    <td><span style="color: #64748B; font-size: 12.5px;">${r.email || '-'}</span></td>
                    <td><span class="badge" style="background: #EFF6FF; color: #1D4ED8; border: 1px solid #DBEAFE; font-weight: 600; font-size: 11px; padding: 4px 8px; border-radius: 6px;"><i class="bi bi-tag me-1 text-primary"></i>${cTypeName}</span></td>
                    <td><span class="lms-table-status-pill ${statusClass}" style="display: inline-flex; align-items: center; gap: 5px; font-weight: 600; font-size: 11.5px; padding: 3px 9px; border-radius: 20px;"><span style="width: 6px; height: 6px; border-radius: 50%; background: currentColor;"></span>${statusName}</span></td>
                    <td>${gstBadge}</td>
                    <td>${turnoverBadge}</td>
                    <td><span style="color: #475569; font-size: 12.5px;">${stateName}</span></td>
                    <td><span style="color: #475569; font-size: 12.5px;">${cityName}</span></td>
                    <td><span style="font-family: monospace; font-weight: 600; color: #0F172A; font-size: 12.5px;"><i class="bi bi-telephone text-muted me-1"></i>${phone || '-'}</span></td>
                    <td><span style="font-size: 12px; color: #64748B;"><i class="bi bi-calendar-event me-1 text-muted"></i>${r.next_follow_up_date || '-'}</span></td>
                    <td>${remarkLink}</td>
                </tr>`;
            });
        } else {
            html = '<tr><td colspan="13" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-3 d-block mb-2 text-secondary"></i>No calling records found.</td></tr>';
        }
        $tbody.html(html);
    }

    function loadCallings(page = 1) {
        currentPage = page;
        $.get('{{ route("calling.all.data") }}?page=' + page).done((data) => {
            const rows = Array.isArray(data) ? data : (data.data || []);
            renderRows(rows);
            buildPagination($('#paginationLinks'), data.current_page, data.last_page);
            $('#paginationLinks').show();
            $('#paginationFilterLinks').hide();
            updateTotals(data);
            setActiveFiltersCount(0);
            updateRangeInfo(data.from, data.to, data.total);
        });
    }

    function applyFilters(page = 1) {
        currentFilterPage = page;
        const name = ($('#filter_name').val() || '').trim();
        const stateId = $('#filter_state').val();
        const cityId = $('#filter_city').val();
        const callingType = $('#filter_calling_type').val();
        const applied = [name, stateId, cityId, callingType].filter(Boolean).length;

        if (!applied) {
            setActiveFiltersCount(0);
            loadCallings(1);
            return;
        }

        setActiveFiltersCount(applied);

        $.post('{{ route("calling.all.filter") }}?page=' + page, {
            name: name,
            state_id: stateId,
            city_id: cityId,
            calling_type_id: callingType
        }).done((data) => {
            const rows = Array.isArray(data) ? data : (data.data || []);
            renderRows(rows);
            buildPagination($('#paginationFilterLinks'), data.current_page, data.last_page);
            $('#paginationFilterLinks').show();
            $('#paginationLinks').hide();
            updateTotals(data);
            updateRangeInfo(data.from, data.to, data.total);
        }).fail(() => {
            showAlert('error', 'Failed to fetch filtered results.');
        });
    }

    function debounce(fn, delay) {
        let t;
        return function () {
            clearTimeout(t);
            const args = arguments;
            const ctx = this;
            t = setTimeout(() => fn.apply(ctx, args), delay);
        };
    }

    const triggerFilter = debounce(applyFilters, 300);

    $('#filter_state').on('change', function () { loadCities($(this).val()); triggerFilter(); });
    $('#filter_city').on('change', triggerFilter);
    $('#filter_calling_type').on('change', triggerFilter);
    $('#filter_name').on('input', triggerFilter);

    $('#resetFilters').on('click', function (e) {
        e.preventDefault();
        $('#filter_name').val('');
        $('#filter_state').val('');
        $('#filter_city').html('<option value="">All Cities</option>');
        $('#filter_calling_type').val('');
        setActiveFiltersCount(0);
        loadCallings(1);
    });

    $(document).on('click', '#paginationLinks .page-link', function (e) {
        e.preventDefault();
        const page = $(this).data('page');
        if (page && page !== currentPage) {
            loadCallings(page);
        }
    });

    $(document).on('click', '#paginationFilterLinks .page-link', function (e) {
        e.preventDefault();
        const page = $(this).data('page');
        if (page && page !== currentFilterPage) {
            applyFilters(page);
        }
    });

    $.when(loadFilterOptions(), ensureCallingTypes()).then(function () {
        loadCallings();
    });
});
</script>
@endpush
