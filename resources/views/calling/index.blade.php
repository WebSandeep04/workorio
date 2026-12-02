@extends('layouts.app')

@section('title', 'Campaign Master')
@section('page_title', 'Campaign Management')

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
    .selection-command-bar {
        background: #FFFFFF;
        border-radius: 12px;
        border: 1px solid #BFDBFE;
        padding: 10px 16px;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 4px 14px rgba(29, 116, 249, 0.08);
        z-index: 100;
    }
    .selection-badge {
        background: linear-gradient(135deg, #1D74F9, #A811F7);
        color: #fff;
        font-weight: 700;
        font-size: 11.5px;
        padding: 4px 12px;
        border-radius: 20px;
        letter-spacing: 0.04em;
        box-shadow: 0 2px 8px rgba(29, 116, 249, 0.25);
    }
    .selection-action-btn {
        border-radius: 8px;
        border: 1px solid transparent;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        transition: all 0.15s ease;
    }
    .selection-action-btn.primary { background: #EFF6FF; color: #1D4ED8; border-color: #DBEAFE; }
    .selection-action-btn.primary:hover { background: #1D74F9; color: white; border-color: #1D74F9; }
    .selection-action-btn.ghost { background: #FEF2F2; color: #DC2626; border-color: #FEE2E2; }
    .selection-action-btn.ghost:hover { background: #DC2626; color: white; border-color: #DC2626; }
</style>
@endpush

@section('content')
<div class="calling-page-container">
    <div id="alertContainer"></div>

    <!-- Unified Tele Calling Scope Bar -->
    @include('calling.partials.scope-bar')

    <!-- Modern KPI Cards -->
    <div class="lms-kpi-grid cols-3 mb-3">
        <!-- Total Records -->
        <div class="lms-kpi-card">
            <div class="lms-kpi-top">
                <span class="lms-kpi-label">TOTAL RECORDS</span>
                <div class="sc-icon c-blue">
                    <i class="bi bi-telephone-outbound"></i>
                </div>
            </div>
            <div class="lms-kpi-val" id="totalCallings">0</div>
            <div class="lms-kpi-foot">
                <span class="lms-kpi-badge neutral">
                    <i class="bi bi-database"></i> Global Outreach Pool
                </span>
            </div>
        </div>

        <!-- Selected Count -->
        <div class="lms-kpi-card">
            <div class="lms-kpi-top">
                <span class="lms-kpi-label">SELECTED COUNT</span>
                <div class="sc-icon c-emerald">
                    <i class="bi bi-check2-circle"></i>
                </div>
            </div>
            <div class="lms-kpi-val" id="heroSelected">0</div>
            <div class="lms-kpi-foot">
                <span class="lms-kpi-badge done">
                    <i class="bi bi-check-all"></i> Ready for Campaign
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
    </div>

    <!-- Clean Modern Filter Card -->
    <div class="lms-filter-drawer mb-3" style="display: block; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 14px 18px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label for="filter_campaign" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-megaphone me-1 text-primary"></i> Campaign View</label>
                <select id="filter_campaign" class="form-select form-select-sm" style="border-radius: 8px; border-color: #E2E8F0; font-size: 13px;">
                    <option value="">Master Lead Pool</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="filter_list" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-list-task me-1 text-primary"></i> Lead List</label>
                <select id="filter_list" class="form-select form-select-sm" style="border-radius: 8px; border-color: #E2E8F0; font-size: 13px;">
                    <option value="">All Lists</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="filter_state" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-geo-alt me-1 text-primary"></i> State</label>
                <select id="filter_state" class="form-select form-select-sm" style="border-radius: 8px; border-color: #E2E8F0; font-size: 13px;"><option value="">All States</option></select>
            </div>
            <div class="col-md-2">
                <label for="filter_city" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-buildings me-1 text-primary"></i> City</label>
                <select id="filter_city" class="form-select form-select-sm" style="border-radius: 8px; border-color: #E2E8F0; font-size: 13px;"><option value="">All Cities</option></select>
            </div>
            <div class="col-md-1">
                <button id="resetFilters" class="btn btn-sm btn-light border w-100" style="height: 33px; border-radius: 8px; font-weight: 600; font-size: 12px; color: #64748B;">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Modern Search Bar -->
    <div class="lms-sub-bar mb-3">
        <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 550px;">
            <div class="lms-table-search flex-grow-1" style="position: relative;">
                <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
                <input type="text" id="filter_name" placeholder="Search by name, contact, or company..." style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none;">
            </div>
        </div>
    </div>

    <!-- Selection Command Center (Robust Pattern) -->
    <div id="selectionCommandCenter" class="selection-command-bar shadow-sm animate__animated animate__fadeInDown" style="display: none;">
        <div class="d-flex align-items-center gap-3">
            <div class="selection-badge">
                <span id="selectionCountText">0</span> SELECTED
            </div>
            <div id="globalSelectionStatus" class="badge bg-light text-primary border border-primary px-3 py-2" style="display: none; border-radius: 20px; font-weight: 600;">
                <i class="bi bi-globe me-1"></i> Global Selection
            </div>
        </div>
        <div class="d-flex gap-2">
            <button id="selectAllMatchingBtn" class="selection-action-btn primary">
                <i class="bi bi-lightning-fill me-1"></i> Select All Matching
            </button>
            <button id="clearSelectionBtn" class="selection-action-btn ghost">
                <i class="bi bi-x-lg me-1"></i> Clear
            </button>
        </div>
    </div>

    <div class="data-table-card">
        <div class="table-scroll">
            <table class="table custom-table" id="callingTable">
                <thead>
                    <tr>
                        <th style="width: 40px;">
                            <input type="checkbox" id="selectAllCheckbox" class="form-check-input">
                        </th>
                        <th>Lead Name</th>
                        <th>Company Name</th>
                        <th>Contact Person</th>
                        <th>Email</th>
                        <th>Legal Status</th>
                        <th>GST No</th>
                        <th>Turnover</th>
                        <th>State</th>
                        <th>City</th>
                        <th>Phone</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td colspan="11" class="text-center p-5 text-muted">Awaiting data stream...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3 px-1 flex-wrap gap-2">
        <div class="d-flex gap-2">
            <button id="selectAllBtn" class="btn btn-sm btn-light border" style="font-weight: 600; border-radius: 8px; font-size: 12.5px; height: 36px; padding: 0 14px; color: #475569;">
                <i class="bi bi-check2-square me-1"></i> Select Page
            </button>
            <button id="openCampaignModalBtn" class="lms-btn-gradient" style="height: 36px; font-size: 12.5px; padding: 0 16px;" disabled>
                <i class="bi bi-plus-circle me-1"></i> Create Campaign (<span id="selectedCount">0</span>)
            </button>
        </div>
        <div class="d-flex flex-column align-items-end">
            <div class="table-range-meta" id="callingRangeInfo" style="font-size: 12px; color: #64748B; margin-bottom: 4px;">Showing 0-0 from 0 data</div>
            <ul class="pagination mb-0" id="paginationFilterLinks"></ul>
        </div>
    </div>
</div>

<!-- Campaign Creation Modal -->
<div class="modal fade" id="campaignModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header border-0 text-white p-4" style="background: linear-gradient(135deg, #1D74F9, #A811F7);">
                <h5 class="modal-title fw-bold" style="font-size: 16px;"><i class="bi bi-megaphone-fill me-2"></i> New Campaign</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-4">
                    <label for="campaignName" class="form-label fw-bold small text-muted text-uppercase" style="font-family: Montserrat;">Define Campaign Identity</label>
                    <input type="text" id="campaignName" class="form-control form-control-lg border-2" style="border-radius: 8px; font-family: Montserrat;" placeholder="e.g. Summer Outreach 2026">
                </div>
                <div class="p-3 bg-light rounded-3 d-flex align-items-center gap-3">
                    <div class="fs-3 text-primary"><i class="bi bi-people-fill"></i></div>
                    <div>
                        <span class="d-block fw-bold text-dark" style="font-family: Montserrat;">Assignment Scope</span>
                        <span class="text-muted small">You are grouping <span id="modalSelectedCount" class="fw-bold text-primary">0</span> contacts.</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="button" class="btn btn-link text-muted text-decoration-none fw-bold" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="confirmCampaignBtn" class="btn px-4 py-2 fw-bold text-white shadow-sm" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">
                    Launch Campaign
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        const $tbody = $('#callingTable tbody');
        
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

        function loadFilterData() {
            $.get('{{ route("calling.campaigns") }}', function(campaigns) {
                var $camp = $('#filter_campaign'); $camp.empty().append('<option value="">Master Lead Pool</option>');
                (campaigns || []).forEach(function(c){ $camp.append('<option value="'+c.id+'">'+(c.name || 'Unnamed')+'</option>'); });
            });
            $.get('{{ route("calling.filter-options") }}', function(resp) {
                var $state = $('#filter_state'); $state.empty().append('<option value="">All States</option>');
                (resp.states || []).forEach(function(s){ $state.append('<option value="'+s.id+'">'+s.name+'</option>'); });

                var $list = $('#filter_list'); $list.empty().append('<option value="">All Lists</option>');
                (resp.lists || []).forEach(function(l){ $list.append('<option value="'+l.id+'">'+l.name+'</option>'); });
            });
        }

        function loadCitiesByState(stateId) {
            if (!stateId) { $('#filter_city').html('<option value="">All Cities</option>'); return; }
            $.get('{{ route("calling.cities", ["stateId" => ":id"]) }}'.replace(':id', stateId), function(cities){
                var $city = $('#filter_city'); $city.empty().append('<option value="">All Cities</option>');
                (cities || []).forEach(function(c){ $city.append('<option value="'+c.id+'">'+c.name+'</option>'); });
            });
        }

        function renderRows(rows) {
            var html = '';
            if (rows && rows.length) {
                rows.forEach(function(r){
                    let isChecked = r.is_selected ? 'checked' : '';
                    let legalBadge = (r.legal_status && r.legal_status !== '-') 
                        ? `<span class="badge" style="background: #F8FAFC; border: 1px solid #E2E8F0; color: #475569; font-weight: 600; padding: 4px 8px; border-radius: 6px; font-size: 11px;">${r.legal_status}</span>` 
                        : '<span class="text-muted">—</span>';
                    let turnoverBadge = (r.turnover && r.turnover !== '-')
                        ? `<span class="badge" style="background: #FFFBEB; color: #92400E; border: 1px solid #FDE68A; font-weight: 600; font-size: 11px; padding: 3px 8px; border-radius: 6px;">${r.turnover}</span>`
                        : '<span class="text-muted">—</span>';
                    let gstBadge = (r.gst_number && r.gst_number !== '-')
                        ? `<span style="font-family: monospace; font-size: 11.5px; color: #64748B; background: #F8FAFC; padding: 2px 6px; border-radius: 4px; border: 1px solid #E2E8F0;">${r.gst_number}</span>`
                        : '<span class="text-muted">—</span>';

                    html += `<tr id="row-${r.id}">
                        <td><input type="checkbox" class="form-check-input row-checkbox" value="${r.id}" ${isChecked}></td>
                        <td><span class="fw-bold text-dark" style="color: #0F172A; font-size: 13.5px;">${r.name || '-'}</span></td>
                        <td><span style="color: #334155; font-weight: 500;">${r.company_name || '-'}</span></td>
                        <td><span style="color: #475569;"><i class="bi bi-person text-muted me-1"></i>${r.contact_person || '-'}</span></td>
                        <td><span style="color: #64748B; font-size: 12.5px;">${r.email || '-'}</span></td>
                        <td>${legalBadge}</td>
                        <td>${gstBadge}</td>
                        <td>${turnoverBadge}</td>
                        <td><span style="color: #475569; font-size: 12.5px;">${r.state || '-'}</span></td>
                        <td><span style="color: #475569; font-size: 12.5px;">${r.city || '-'}</span></td>
                        <td><span style="font-family: monospace; font-weight: 600; color: #0F172A; font-size: 12.5px;"><i class="bi bi-telephone text-muted me-1"></i>${r.phone || '-'}</span></td>
                    </tr>`;
                });
            } else {
                html = '<tr><td colspan="11" class="text-center p-5 text-muted">No records matching your search scope.</td></tr>';
            }
            $tbody.html(html);
            syncHeaderCheckbox();
        }

        function loadData(page = 1) {
            var campaignId = $('#filter_campaign').val();
            var name = ($('#filter_name').val() || '').trim();
            var stateId = $('#filter_state').val();
            var cityId = $('#filter_city').val();
            var listId = $('#filter_list').val();
            const appliedCount = [campaignId, name, stateId, cityId, listId].filter(Boolean).length;
            $('#activeFilters').text(appliedCount);

            $.post('{{ route("calling.filter") }}?page=' + page, { campaign_id: campaignId, name, state_id: stateId, city_id: cityId, list_id: listId })
            .done(function(data){
                renderRows(data.data || []);
                buildPagination(data);
                $('#totalCallings').text((data.total || 0).toLocaleString('en-IN'));
                updateSelectionUI();
            });
        }

        function buildPagination(data) {
            const $container = $('#paginationFilterLinks'); $container.empty();
            if (data.last_page <= 1) return;
            $container.append(`<li class="page-item ${data.current_page === 1 ? 'disabled' : ''}"><a class="page-link" href="#" data-page="${data.current_page - 1}"><i class="bi bi-chevron-left"></i> Previous</a></li>`);
            $container.append(`<li class="page-item active"><span class="page-link">${data.current_page} / ${data.last_page}</span></li>`);
            $container.append(`<li class="page-item ${data.current_page === data.last_page ? 'disabled' : ''}"><a class="page-link" href="#" data-page="${data.current_page + 1}">Next <i class="bi bi-chevron-right"></i></a></li>`);
            $('#callingRangeInfo').text(`Showing ${data.from || 0}-${data.to || 0} from ${data.total || 0} data`);
        }

        function updateSelectionUI() {
            $.get('{{ route("calling.selection.status") }}', function(resp) {
                $('#selectedCount, #heroSelected, #modalSelectedCount').text(resp.count);
                $('#openCampaignModalBtn').prop('disabled', resp.count === 0);
                
                if (resp.count > 0) {
                    $('#selectionCommandCenter').fadeIn(200).css('display', 'flex');
                    $('#selectionCountText').text(resp.count);
                    
                    if (resp.all_matching) {
                        $('#globalSelectionStatus').show().html(`<i class="bi bi-globe me-1"></i> Global Selection Active`);
                        $('#selectAllMatchingBtn').hide();
                    } else {
                        $('#globalSelectionStatus').hide();
                        $('#selectAllMatchingBtn').show();
                    }
                } else {
                    $('#selectionCommandCenter').fadeOut(200);
                }
                syncHeaderCheckbox();
            });
        }

        function syncHeaderCheckbox() {
            let allChecked = $('.row-checkbox').length > 0 && $('.row-checkbox:not(:checked)').length === 0;
            $('#selectAllCheckbox').prop('checked', allChecked);
        }

        loadFilterData(); loadData(1);

        $('#filter_campaign, #filter_city, #filter_list').on('change', () => loadData(1));
        $('#filter_state').on('change', function(){ loadCitiesByState($(this).val()); loadData(1); });
        $('#filter_name').on('input', function() { loadData(1); });
        $('#resetFilters').on('click', function() {
            $('#filter_name, #filter_campaign, #filter_state, #filter_list').val(''); $('#filter_city').html('<option value="">All Cities</option>');
            $.post('{{ route("calling.selection.clear") }}', () => loadData(1));
        });

        $('#selectAllCheckbox').on('change', function() { 
            let checked = $(this).is(':checked');
            if (checked) {
                $('.row-checkbox').prop('checked', true).each(function() {
                    $.post('{{ route("calling.selection.toggle") }}', { id: $(this).val(), checked: true });
                });
            } else {
                $.post('{{ route("calling.selection.clear") }}', () => {
                    $('.row-checkbox').prop('checked', false);
                });
            }
            setTimeout(updateSelectionUI, 400);
        });

        $(document).on('change', '.row-checkbox', function() { 
            let id = $(this).val();
            let checked = $(this).is(':checked');
            $.post('{{ route("calling.selection.toggle") }}', { id, checked }, () => updateSelectionUI());
        });

        $('#selectAllMatchingBtn, #selectAllBtn').on('click', function() {
            var filters = {
                campaign_id: $('#filter_campaign').val(),
                name: ($('#filter_name').val() || '').trim(),
                state_id: $('#filter_state').val(),
                city_id: $('#filter_city').val(),
                list_id: $('#filter_list').val()
            };
            $.post('{{ route("calling.selection.all-matching") }}', { filters }, function() {
                $('.row-checkbox').prop('checked', true);
                $('#selectAllCheckbox').prop('checked', true);
                updateSelectionUI();
            });
        });

        $('#clearSelectionBtn').on('click', function() {
            $.post('{{ route("calling.selection.clear") }}', () => {
                $('.row-checkbox, #selectAllCheckbox').prop('checked', false);
                updateSelectionUI();
            });
        });

        $('#openCampaignModalBtn').on('click', () => $('#campaignModal').modal('show'));

        $('#confirmCampaignBtn').on('click', function() {
            var name = ($('#campaignName').val() || '').trim();
            if (!name) { Swal.fire('Wait!', 'Please provide a campaign name.', 'warning'); return; }

            var $btn = $(this); $btn.prop('disabled', true).text('Launching...');
            $.post('{{ route("calling.create-campaign") }}', { campaign_name: name, use_session_selection: true })
            .done(resp => {
                if (resp.success) {
                    $('#campaignModal').modal('hide'); $('#campaignName').val('');
                    Swal.fire('Identity Established', resp.message, 'success');
                    loadData(1); loadFilterData();
                } else {
                    Swal.fire('Error', resp.message, 'error');
                }
            }).always(() => { $btn.prop('disabled', false).text('Launch Campaign'); });
        });

        $(document).on('click', '.page-link', function(e) { e.preventDefault(); loadData($(this).data('page')); });
    });
</script>
@endpush
