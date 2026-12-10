@extends('layouts.app')

@section('title', "All Calls")
@section('page_title', "All Calls")

@push('styles')
<style>
    .remark-link {
        color: #1D74F9;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.15s ease;
    }
    .remark-link:hover {
        color: #0D58D6;
        text-decoration: underline;
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-2">
    <div class="summary-cards">
        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Total Calls</span>
                <span class="sc-icon c-blue"><i class="bi bi-telephone-fill"></i></span>
            </div>
            <div class="sc-val" id="totalDue">0</div>
            <div class="sc-foot">
                <span class="sc-pill p-blue">Global Queue</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>
        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Active Filters</span>
                <span class="sc-icon c-amber"><i class="bi bi-funnel-fill"></i></span>
            </div>
            <div class="sc-val" id="activeFilters">0</div>
            <div class="sc-foot">
                <span class="sc-pill p-amber">Applied</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>
        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Last Update</span>
                <span class="sc-icon c-emerald"><i class="bi bi-clock-history"></i></span>
            </div>
            <div class="sc-val" id="lastUpdated">--</div>
            <div class="sc-foot">
                <span class="sc-pill p-emerald">Synced</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>
    </div>

    <div id="alertContainer" class="alert-holder"></div>

    <div class="lms-toolbar-row">
        <span class="fw-bold" style="font-size: 13px; color: #1D1E20; white-space: nowrap;">All Calls</span>
        <div class="table-search-field" style="flex: 1; min-width: 220px;">
            <i class="bi bi-search"></i>
            <input type="text" id="filter_name" placeholder="Search by name, contact, or company..." />
        </div>
        <div class="lms-toolbar-actions">
            <button type="button" class="lms-btn-outline" data-lms-filter-toggle="#allCallingFilterCollapse">
                <i class="bi bi-funnel"></i> Filters <span class="lms-filter-badge d-none">0</span>
            </button>
        </div>
    </div>

    <div class="lms-filter-collapse" id="allCallingFilterCollapse">
        <div class="filterBox">
            <div class="filter-group">
                <label for="filter_state" class="form-label-modern"><i class="bi bi-geo-alt"></i> State</label>
                <select id="filter_state" class="form-control-modern">
                    <option value="">All States</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="filter_city" class="form-label-modern"><i class="bi bi-buildings"></i> City</label>
                <select id="filter_city" class="form-control-modern">
                    <option value="">All Cities</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="filter_calling_type" class="form-label-modern"><i class="bi bi-telephone"></i> Calling Type</label>
                <select id="filter_calling_type" class="form-control-modern">
                    <option value="">All Types</option>
                </select>
            </div>
            <div class="filter-group d-flex align-items-end">
                <button id="resetFilters" class="filter-reset-btn w-100">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </button>
            </div>
        </div>
    </div>

    <div class="modern-card data-table-card">
        <div class="modern-card-body">
            <div class="table-responsive">
                <table class="table custom-table" id="callingTable">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Company</th>
                            <th>Contact Person</th>
                            <th>Email</th>
                            <th>Calling Type</th>
                            <th>Status</th>
                            <th>GST No</th>
                            <th>Turnover</th>
                            <th>State</th>
                            <th>City</th>
                            <th>Phone</th>
                            <th>Follow-up Date</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="lms-table-foot">
        <div class="table-range-meta" id="allCallingRangeInfo">
            Showing 0-0 from 0 data
        </div>
        <div class="d-flex align-items-center gap-2">
            <ul class="pagination mb-0" id="paginationLinks"></ul>
            <ul class="pagination mb-0" id="paginationFilterLinks"></ul>
        </div>
    </div>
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

    function showAlert(type, message) {
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const icon = type === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle';
        const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                <i class="bi ${icon} me-2"></i>${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>`;
        $('#alertContainer').html(alertHtml);
        setTimeout(() => $('#alertContainer .alert').fadeOut(() => $(this).remove()), 3500);
    }

    // Build simple pagination: "Previous [current / last] Next"
    function buildPagination($container, current, last) {
        $container.empty();
        
        // Previous button
        $container.append(`
            <li class="page-item ${current === 1 ? 'disabled' : ''}">
                <a class="page-link" href="#" data-page="${Math.max(1, current - 1)}">
                  <i class="bi bi-chevron-left"></i> Previous
                </a>
            </li>
        `);
        
        // Current page display
        $container.append(`
            <li class="page-item active">
                <span class="page-link">${current} / ${last}</span>
            </li>
        `);
        
        // Next button
        $container.append(`
            <li class="page-item ${current === last ? 'disabled' : ''}">
                <a class="page-link" href="#" data-page="${Math.min(last, current + 1)}">
                  Next <i class="bi bi-chevron-right"></i>
                </a>
            </li>
        `);
    }

    function updateRangeInfo(from, to, total) {
        const $info = $('#allCallingRangeInfo');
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

    function updateTotals(meta) {
        if (meta && typeof meta.total !== 'undefined') {
            totalDue = meta.total;
        } else if (Array.isArray(meta)) {
            totalDue = meta.length;
        } else if (meta && meta.data) {
            totalDue = meta.data.length;
        } else {
            totalDue = 0;
        }
        $('#totalDue').text(formatNumber(totalDue));
        $('#lastUpdated').text(new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }));
    }

    function setActiveFiltersCount(count) {
        $('#activeFilters').text(formatNumber(count));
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

    function callingTypeDropdown(row) {
        let options = '<option value="">Loading...</option>';
        if (window.callingTypes && window.callingTypes.length) {
            options = '';
            window.callingTypes.forEach((ct) => {
                const selected = Number(ct.id) === Number(row.calling_type_id) ? 'selected' : '';
                options += `<option value="${ct.id}" ${selected}>${ct.name}</option>`;
            });
        }
        return `<select class="form-select form-select-sm calling-type-select" data-calling-id="${row.id}" style="min-width:120px;">${options}</select>`;
    }

    function renderRows(rows) {
        let html = '';
        if (rows && rows.length) {
            rows.forEach((r) => {
                const stateName = r.state || '-';
                const cityName = r.city || '-';
                const phone = r.phone || r.mobile || '';
                const fullRemark = (r.latest_remark && r.latest_remark.remark) ? r.latest_remark.remark : '';
                const remarkLink = `<a href="javascript:void(0)" class="remark-link" onclick="showRemarksModal(${r.id})" title="${fullRemark.replace(/"/g, '&quot;')}">${fullRemark || '-'}</a>`;
                
                const cTypeId = r.calling_type_id ? Number(r.calling_type_id) : 0;
                let cTypeObj = window.callingTypes ? window.callingTypes.find(ct => Number(ct.id) === cTypeId) : null;
                const cTypeName = cTypeObj ? cTypeObj.name : (r.calling_type ? (r.calling_type.name || '-') : '-');
                const typeHtml = cTypeName;
                
                html += `
                <tr>
                    <td>${r.name || '-'}</td>
                    <td>${r.company_name || '-'}</td>
                    <td>${r.contact_person || '-'}</td>
                    <td>${r.email || '-'}</td>
                    <td>${typeHtml}</td>
                    <td>${r.status ? r.status.status_name : 'No Status'}</td>
                    <td>${r.gst_number || '-'}</td>
                    <td>${r.turnover || '-'}</td>
                    <td>${stateName}</td>
                    <td>${cityName}</td>
                    <td>${phone}</td>
                    <td>${r.next_follow_up_date || '-'}</td>
                    <td>${remarkLink}</td>
                </tr>`;
            });
        } else {
            html = '<tr><td colspan="13" class="text-center">No calls found.</td></tr>';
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

window.showRemarksModal = function(id) {
    if (!id) return;
    
    // Clear and show loading state
    $('#modalLeadName').text('Loading...');
    $('#modalBusiness').text('-');
    $('#modalProduct').text('-');
    $('#modalStatus').text('-');
    $('#modalContactNumber').text('-');
    $('#modalEmail').text('-');
    $('#modalContactPerson').text('-');
    $('#modalCity').text('-');
    $('#modalState').text('-');
    $('#modalTicketValue').text('-');
    $('#modalNextFollowUp').text('-');
    $('#remarksList').html('<div class="text-center py-3"><div class="spinner-border spinner-border-sm text-primary" role="status"></div></div>');
    
    $('#remarksModal').modal('show');

    $.ajax({
        url: '{{ route("calling.remarks") }}',
        type: 'GET',
        data: { sales_record_id: id },
        success: function(response) {
            if(response.sales_record) {
                $('#modalLeadName').text(response.sales_record.leads_name || '-');
                $('#modalContactPerson').text(response.sales_record.contact_person || '-');
                $('#modalContactNumber').text(response.sales_record.contact_number || '-');
                $('#modalEmail').text(response.sales_record.email || '-');
                $('#modalState').text(response.sales_record.state_name || '-');
                $('#modalCity').text(response.sales_record.city_name || '-');
                $('#modalProduct').text(response.sales_record.product_name || '-');
                $('#modalBusiness').text(response.sales_record.business_name || '-');
                $('#modalStatus').text(response.sales_record.status_name || '-');
                $('#modalTicketValue').text(response.sales_record.ticket_value || '-');
                $('#modalNextFollowUp').text(response.sales_record.next_follow_up_date || '-');
                
                let remarksHtml = '';
                if (response.remarks && response.remarks.length > 0) {
                    remarksHtml = '<div class="timeline-container">';
                    response.remarks.forEach(function(r) {
                        remarksHtml += `
                            <div class="timeline-item pb-3 border-bottom mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <strong class="text-primary"><i class="bi bi-clock-history me-1"></i> ${r.created_at || r.date}</strong>
                                </div>
                                <div class="mt-1">${r.remark}</div>
                            </div>
                        `;
                    });
                    remarksHtml += '</div>';
                } else {
                    remarksHtml = '<div class="alert alert-light text-center">No remarks found for this call.</div>';
                }
                $('#remarksList').html(remarksHtml);
            } else {
                $('#remarksList').html('<div class="alert alert-danger">Failed to load call details</div>');
            }
        },
        error: function() {
            $('#remarksList').html('<div class="alert alert-danger">Error fetching call data</div>');
        }
    });
};
</script>
@endpush
