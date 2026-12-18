@extends('layouts.app')

@section('title', 'Campaign Master')
@section('page_title', 'Campaign Management')

@push('styles')
<style>
    .selection-command-bar {
        background: #EEF4FF;
        border: 1px solid #D5E3FF;
        border-radius: 12px;
        padding: 9px 14px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .selection-badge {
        background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
        color: #FFFFFF;
        font-weight: 700;
        font-size: 11.5px;
        padding: 4px 12px;
        border-radius: 999px;
        letter-spacing: 0.03em;
    }

    .selection-action-btn {
        border-radius: 9px;
        border: 1px solid transparent;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        transition: all 0.16s ease;
    }

    .selection-action-btn.primary {
        background: #FFFFFF;
        border-color: #D5E3FF;
        color: #1D74F9;
    }
    .selection-action-btn.primary:hover { background: #1D74F9; color: #FFFFFF; }

    .selection-action-btn.ghost {
        background: #FEF2F2;
        border-color: #FECACA;
        color: #DC2626;
    }
    .selection-action-btn.ghost:hover { background: #DC2626; color: #FFFFFF; }

    .filter-reset-btn {
        height: 36px;
        border: 1px solid #DADCE5;
        border-radius: 10px;
        background: #FFFFFF;
        color: #454856;
        padding: 0 12px;
        font-weight: 600;
        font-size: 12.5px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.16s ease;
    }
    .filter-reset-btn:hover { background: #F4F5FA; color: #1D74F9; border-color: #BAC6E8; }

    #campaignModal .modal-header {
        background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important;
        color: #FFFFFF;
        border-bottom: none;
        padding: 0.85rem 1.25rem;
    }

    @media (max-width: 768px) {
        .summary-cards {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 10px !important;
        }
        .summary-cards .sc:last-child:nth-child(odd) {
            grid-column: 1 / -1;
        }
        .summary-cards .sc {
            padding: 12px 14px !important;
        }
        .summary-cards .sc-val {
            font-size: 20px !important;
        }
        .lms-toolbar-row {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 10px !important;
        }
        .lms-toolbar-row .table-search-field {
            width: 100% !important;
            min-width: 0 !important;
        }
        .lms-toolbar-actions {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 8px !important;
            width: 100% !important;
        }
        .lms-toolbar-actions > .lms-btn-outline {
            flex: 1 1 calc(50% - 4px) !important;
            justify-content: center !important;
        }
        .lms-toolbar-actions > #openCampaignModalBtn {
            flex: 1 1 100% !important;
            justify-content: center !important;
        }
        #callingFilterCollapse .filterBox {
            display: grid !important;
            grid-template-columns: 1fr !important;
            gap: 10px !important;
        }
        #callingFilterCollapse .filter-reset-btn {
            width: 100% !important;
        }
        .selection-command-bar {
            flex-direction: column !important;
            align-items: stretch !important;
            padding: 10px 12px !important;
            gap: 8px !important;
        }
        .selection-command-bar > div {
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 6px !important;
            width: 100% !important;
        }
        .selection-command-bar .selection-action-btn {
            flex: 1 1 auto !important;
            justify-content: center !important;
        }
        .data-table-card .table-responsive {
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch !important;
        }
        .lms-table-foot {
            flex-direction: column !important;
            align-items: center !important;
            text-align: center !important;
            padding: 12px !important;
            gap: 8px !important;
        }
        .lms-foot-pagination {
            justify-content: center !important;
            width: 100% !important;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-2">
    <div id="alertContainer"></div>

    <!-- KPI Metrics -->
    <div class="summary-cards">
        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Total Records</span>
                <span class="sc-icon c-blue"><i class="bi bi-telephone-outbound"></i></span>
            </div>
            <div class="sc-val" id="totalCallings">0</div>
            <div class="sc-foot">
                <span class="sc-pill p-blue">Master Pool</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>

        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Selected Count</span>
                <span class="sc-icon c-emerald"><i class="bi bi-check2-square"></i></span>
            </div>
            <div class="sc-val" id="heroSelected">0</div>
            <div class="sc-foot">
                <span class="sc-pill p-emerald">Queued</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>

        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Active Filters</span>
                <span class="sc-icon c-amber"><i class="bi bi-funnel"></i></span>
            </div>
            <div class="sc-val" id="activeFilters">0</div>
            <div class="sc-foot">
                <span class="sc-pill p-amber">Applied</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>
    </div>

    <!-- Inline Toolbar -->
    <div class="lms-toolbar-row">
        <div class="d-flex align-items-center gap-2" style="white-space: nowrap;">
            <span class="fw-bold" style="font-size: 14px; color: #1D1E20;">Campaign Master</span>
        </div>
        <div class="table-search-field" style="min-width: 220px;">
            <i class="bi bi-search"></i>
            <input type="text" id="filter_name" placeholder="Search by name, contact, or company..." />
        </div>
        <div class="lms-toolbar-actions flex-wrap">
            <button type="button" class="lms-btn-outline" data-lms-filter-toggle="#callingFilterCollapse">
                <i class="bi bi-sliders"></i>
                <span>Filters</span>
                <span class="lms-filter-badge d-none">0</span>
            </button>
            <button id="selectAllBtn" type="button" class="lms-btn-outline">
                <i class="bi bi-check2-square"></i> Select All
            </button>
            <button id="openCampaignModalBtn" type="button" class="table-search-btn" disabled>
                <i class="bi bi-plus-circle me-1"></i> Create Campaign (<span id="selectedCount">0</span>)
            </button>
        </div>
    </div>

    <!-- Collapsible Filter Drawer -->
    <div class="lms-filter-collapse" id="callingFilterCollapse">
        <div class="filterBox">
            <div class="filter-group">
                <label for="filter_campaign" class="form-label-modern"><i class="bi bi-megaphone"></i> Campaign View</label>
                <select id="filter_campaign" class="form-control form-control-modern">
                    <option value="">Master Lead Pool</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="filter_list" class="form-label-modern"><i class="bi bi-list-task"></i> Lead List</label>
                <select id="filter_list" class="form-control form-control-modern">
                    <option value="">All Lists</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="filter_state" class="form-label-modern"><i class="bi bi-geo-alt"></i> State</label>
                <select id="filter_state" class="form-control form-control-modern"><option value="">All States</option></select>
            </div>
            <div class="filter-group">
                <label for="filter_city" class="form-label-modern"><i class="bi bi-buildings"></i> City</label>
                <select id="filter_city" class="form-control form-control-modern"><option value="">All Cities</option></select>
            </div>
            <div class="filter-group d-flex flex-column justify-content-end">
                <button id="resetFilters" type="button" class="filter-reset-btn w-100">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Selection Command Center -->
    <div id="selectionCommandCenter" class="selection-command-bar" style="display: none;">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <div class="selection-badge">
                <span id="selectionCountText">0</span> SELECTED
            </div>
            <div id="globalSelectionStatus" class="badge bg-white text-primary border border-primary px-3 py-1" style="display: none; border-radius: 999px; font-weight: 600;">
                <i class="bi bi-globe me-1"></i> Global Selection
            </div>
        </div>
        <div class="d-flex gap-2">
            <button id="selectAllMatchingBtn" type="button" class="selection-action-btn primary">
                <i class="bi bi-lightning-fill me-1"></i> Select All Matching
            </button>
            <button id="clearSelectionBtn" type="button" class="selection-action-btn ghost">
                <i class="bi bi-x-lg me-1"></i> Clear
            </button>
        </div>
    </div>

    <div class="modern-card data-table-card">
        <div class="modern-card-body">
            <div class="table-responsive">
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
                        <tr><td colspan="11" class="loading-state">Awaiting data stream...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="lms-table-foot">
            <div class="table-range-meta" id="callingRangeInfo">Showing 0-0 from 0 data</div>
            <ul class="pagination mb-0" id="paginationFilterLinks"></ul>
        </div>
    </div>
</div>

<!-- Campaign Creation Modal -->
<div class="modal fade" id="campaignModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold d-flex align-items-center gap-2" style="font-size: 15px;">
                    <i class="bi bi-megaphone-fill"></i> New Campaign
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <div class="mb-3">
                    <label for="campaignName" class="form-label-modern">Define Campaign Identity</label>
                    <input type="text" id="campaignName" class="form-control form-control-modern" placeholder="e.g. Summer Outreach 2026">
                </div>
                <div class="p-3 rounded-3 d-flex align-items-center gap-3" style="background: #F8FAFD; border: 1px solid #E6E8F0;">
                    <div class="fs-4 text-primary"><i class="bi bi-people-fill"></i></div>
                    <div>
                        <span class="d-block fw-bold text-dark" style="font-size: 13px;">Assignment Scope</span>
                        <span class="text-muted" style="font-size: 12.5px;">You are grouping <span id="modalSelectedCount" class="fw-bold text-primary">0</span> contacts.</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer px-3 py-2">
                <button type="button" class="btn btn-light border" style="border-radius: 10px; font-weight: 600; font-size: 13px; height: 36px; padding: 0 16px;" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="confirmCampaignBtn" class="btn btn-primary" style="height: 36px; padding: 0 20px;">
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
                    html += `<tr>
                        <td><input type="checkbox" class="form-check-input row-checkbox" value="${r.id}" ${isChecked}></td>
                        <td>${r.name || '-'}</td>
                        <td>${r.company_name || '-'}</td>
                        <td>${r.contact_person || '-'}</td>
                        <td>${r.email || '-'}</td>
                        <td>${r.legal_status || '-'}</td>
                        <td>${r.gst_number || '-'}</td>
                        <td>${r.turnover || '-'}</td>
                        <td>${r.state || '-'}</td>
                        <td>${r.city || '-'}</td>
                        <td>${r.phone || '-'}</td>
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
