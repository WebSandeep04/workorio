@extends('layouts.app')

@section('title', "Today's Calling")
@section('page_title', "Today's Calling")

@push('styles')
<style>
    .view-toggle-wrapper {
        margin-bottom: 0.75rem;
        display: inline-flex;
        gap: 0.25rem;
        background: #F4F5F8;
        padding: 4px;
        border-radius: 10px;
        border: 1px solid #EAECEF;
    }
    .view-toggle-btn {
        border: none;
        padding: 0.4rem 1rem;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 600;
        transition: all 0.2s ease;
        background: transparent;
        color: #525563;
    }
    .view-toggle-btn.active {
        background: #fff;
        color: #1D74F9;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }

    .remark-link { color: #1D74F9; text-decoration: none; font-weight: 600; }
    .remark-link:hover { color: #0D58D6; text-decoration: underline; }

    .assign-select {
        font-size: 12px;
        padding: 5px 8px;
        border-radius: 8px;
        border: 1px solid #DADCE5;
        background: #F8FAFD;
        color: #1D1E20;
        width: 145px;
    }

    .campaign-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 0.85rem; }
    .campaign-card {
        background: #fff;
        border: 1px solid #EAECEF;
        border-radius: 14px;
        padding: 1.15rem;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
    }
    .campaign-card:hover {
        transform: translateY(-2px);
        border-color: #1D74F9;
        box-shadow: 0 8px 20px rgba(29, 116, 249, 0.10);
    }
    .camp-title { font-size: 14.5px; font-weight: 700; margin-bottom: 0.4rem; color: #1D1E20; }
    .camp-meta { font-size: 12.5px; color: #525563; font-weight: 500; }
    .camp-leads-count { color: #1D74F9; font-weight: 700; }

    .back-to-camp {
        cursor: pointer;
        color: #1D74F9;
        font-weight: 600;
        margin-bottom: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 13px;
        transition: transform 0.2s ease;
    }
    .back-to-camp:hover { transform: translateX(-3px); }

    .goto-page-wrapper { display: none !important; }
    #campaignListView, #campaignDataView { display: none; }
</style>
@endpush

@section('content')
<div class="container-fluid px-2">
    <div class="summary-cards">
        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Follow-ups Due Today</span>
                <span class="sc-icon c-blue"><i class="bi bi-telephone-outbound-fill"></i></span>
            </div>
            <div class="sc-val" id="totalAssigned">0</div>
            <div class="sc-foot">
                <span class="sc-pill p-blue">Due Today</span>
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
                <span class="sc-label">Latest Update</span>
                <span class="sc-icon c-emerald"><i class="bi bi-clock-history"></i></span>
            </div>
            <div class="sc-val" id="lastUpdated">--</div>
            <div class="sc-foot">
                <span class="sc-pill p-emerald">Synced</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>
    </div>

    <!-- Toggle View -->
    <div class="view-toggle-wrapper">
        <button class="view-toggle-btn active" data-view="list">Detailed View</button>
        <button class="view-toggle-btn" data-view="campaign">Campaign Matrix</button>
    </div>

    <!-- 1. DETAILED VIEW -->
    <div id="mainListView">
        <div class="lms-toolbar-row">
            <span class="fw-bold" style="font-size: 13px; color: #1D1E20; white-space: nowrap;">Today's Calling</span>
            <div class="table-search-field" style="flex: 1; min-width: 220px;">
                <i class="bi bi-search"></i>
                <input type="text" id="filter_name" placeholder="Quick search by name or contact..." />
            </div>
            <div class="lms-toolbar-actions">
                <button type="button" class="lms-btn-outline" data-lms-filter-toggle="#todaysFilterCollapse">
                    <i class="bi bi-funnel"></i> Filters <span class="lms-filter-badge d-none">0</span>
                </button>
            </div>
        </div>

        <div class="lms-filter-collapse" id="todaysFilterCollapse">
            <div class="filterBox">
                <div class="filter-group">
                    <label for="filter_campaign" class="form-label-modern"><i class="bi bi-megaphone"></i> Campaign</label>
                    <select id="filter_campaign" class="form-control-modern">
                        <option value="">All Campaigns</option>
                    </select>
                </div>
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
                                <th>Module</th>
                                <th>Lead Name</th>
                                <th>Company</th>
                                <th>Contact Person</th>
                                <th>Legal Status</th>
                                <th>GST No</th>
                                <th>Turnover</th>
                                <th>State</th>
                                <th>City</th>
                                <th>Contact</th>
                                <th>Status</th>
                                <th style="width: 150px;">Assign To</th>
                                <th style="width: 160px;">Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td colspan="13" class="text-center p-4 text-muted">Awaiting data stream...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="lms-table-foot">
            <div class="d-flex align-items-center">
                <div class="table-range-meta" id="rangeInfo">Showing 0-0 from 0 data</div>
                <div class="goto-page-wrapper" id="gotoPageWrapper" style="display: none;">
                    <input type="number" id="gotoPageInput" class="goto-page-input" placeholder="Page">
                    <button id="gotoPageBtn" class="goto-page-btn">Go</button>
                </div>
            </div>
            <ul class="pagination mb-0" id="paginationLinks"></ul>
        </div>
    </div>

    <!-- 2. CAMPAIGN MATRIX -->
    <div id="campaignListView">
        <div class="campaign-list" id="campaignGrid"></div>
    </div>

    <!-- 3. DRILLDOWN -->
    <div id="campaignDataView">
        <div class="back-to-camp" onclick="showCampaignList()"><i class="bi bi-arrow-left"></i> Return to Matrix</div>
        <div class="modern-card data-table-card">
            <div class="p-3 border-bottom bg-white"><h5 class="m-0 fw-bold" id="selectedCampTitle" style="font-size: 14px; color: #1D1E20;">Scope</h5></div>
            <div class="modern-card-body">
                <div class="table-responsive">
                    <table class="table custom-table" id="campDataTable">
                        <thead>
                            <tr>
                                <th>Identity</th>
                                <th>Company</th>
                                <th>Contact Person</th>
                                <th>Communication</th>
                                <th>Legal Status</th>
                                <th>GST No</th>
                                <th>Turnover</th>
                                <th>Region</th>
                                <th>District</th>
                                <th>Phone</th>
                                <th style="width: 150px;">Handover</th>
                                <th style="width: 160px;">Remarks</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="lms-table-foot">
            <div class="d-flex align-items-center">
                <div class="table-range-meta" id="campRangeInfo">Showing 0-0 from 0 data</div>
                <div class="goto-page-wrapper" id="campGotoPageWrapper" style="display: none;">
                    <input type="number" id="campGotoPageInput" class="goto-page-input" placeholder="Page">
                    <button id="campGotoPageBtn" class="goto-page-btn">Go</button>
                </div>
            </div>
            <ul class="pagination mb-0" id="campPaginationLinks"></ul>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        const $tbody = $('#callingTable tbody');
        let currentCampaignId = null;

        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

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
            $('#campaignGrid').html('<div class="p-5 text-center w-100 text-muted">Indexing campaign records...</div>');
            $.get('{{ route("calling.todays.my-campaigns") }}', function(resp) {
                let html = '';
                resp.forEach(function(c) {
                    html += `
                    <div class="campaign-card" onclick="loadCampaignLeads(${c.id}, '${c.name.replace(/'/g, "\\'")}')">
                        <div class="camp-title">${c.name}</div>
                        <div class="camp-meta">
                            Dedicated leads: <span class="camp-leads-count">${c.leads_count}</span>
                        </div>
                    </div>`;
                });
                if(!resp.length) html = '<div class="p-5 text-center w-100 text-muted">No isolated campaigns found.</div>';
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
            $('#campDataTable tbody').html('<tr><td colspan="11" class="text-center p-4 text-muted">Executing query...</td></tr>');

            $.post('{{ route("calling.todays.filter") }}?page=' + page, { campaign_id: campId }).done(function(data) {
                let rows = data.data || [];
                let html = '';
                rows.forEach(function(r) {
                    let remarkText = r.latest_remark ? r.latest_remark : 'Add remark';
                    let dropdown = getTeamDropdown(r.id, r.calling_campaign_id);
                    html += `<tr id="row-${r.id}-${r.calling_campaign_id}">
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
                        <td>${r.status_name || r.pivot_status || '-'}</td>
                        <td>${dropdown}</td>
                        <td>
                            <a href="/calling/${r.id}/remarks?campaign_id=${r.calling_campaign_id}" class="remark-link" title="${r.latest_remark || ''}">
                                <i class="bi bi-chat-text-fill"></i> ${remarkText}
                            </a>
                        </td>
                    </tr>`;
                });
                if(!rows.length) html = '<tr><td colspan="11" class="text-center p-4">Empty result set.</td></tr>';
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

            $container.append(`<li class="page-item ${data.current_page === 1 ? 'disabled' : ''}"><a class="page-link camp-page-link" href="#" data-page="${data.current_page - 1}"><i class="bi bi-chevron-left"></i> Previous</a></li>`);
            $container.append(`<li class="page-item active"><span class="page-link">${data.current_page} / ${data.last_page}</span></li>`);
            $container.append(`<li class="page-item ${data.current_page === data.last_page ? 'disabled' : ''}"><a class="page-link camp-page-link" href="#" data-page="${data.current_page + 1}">Next <i class="bi bi-chevron-right"></i></a></li>`);
            $('#campRangeInfo').text(`Showing ${data.from || 0}-${data.to || 0} from ${data.total || 0} data`);
        }

        function getTeamDropdown(id, campId) {
            let options = '<option value="">Assign To...</option>';
            if (window.teamMembers && window.teamMembers.length > 0) {
                window.teamMembers.forEach(m => {
                    options += `<option value="${m.id}">${m.name}</option>`;
                });
            }
            return `<select class="assign-select" onchange="performReassign(${id}, ${campId}, this.value)">${options}</select>`;
        }

        window.performReassign = function(callingId, campId, newUserId) {
            if (!newUserId) return;
            if (!confirm('Reassign this lead to the selected user? It will be removed from your list.')) return;

            $.post('{{ route("calling.todays.reassign") }}', {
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
            $.get('{{ route("calling.todays.filter-options") }}', function(resp) {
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
            $.get('{{ route("calling.todays.team-members") }}', function(resp) {
                window.teamMembers = resp || [];
                if(callback) callback();
            });
        }

        function loadCitiesByState(stateId) {
            if (!stateId) { $('#filter_city').html('<option value="">All Cities</option>'); return; }
            $.get('{{ route("calling.todays.cities", ["stateId" => ":id"]) }}'.replace(':id', stateId), function(cities){
                var $city = $('#filter_city');
                $city.empty().append('<option value="">All Cities</option>');
                (cities || []).forEach(function(c){ $city.append('<option value="'+c.id+'">'+c.name+'</option>'); });
            });
        }

        function renderRows(rows) {
            var html = '';
            if (rows && rows.length) {
                rows.forEach(function(r){
                    let remarkText = r.latest_remark ? r.latest_remark : 'Remarks';
                    let dropdown = getTeamDropdown(r.id, r.calling_campaign_id);
                    html += `<tr id="row-${r.id}-${r.calling_campaign_id}">
                        <td>${r.campaign_name || 'Legacy'}</td>
                        <td>${r.name || '-'}</td>
                        <td>${r.company_name || '-'}</td>
                        <td>${r.contact_person || '-'}</td>
                        <td>${r.legal_status || '-'}</td>
                        <td>${r.gst_number || '-'}</td>
                        <td>${r.turnover || '-'}</td>
                        <td>${r.state || '-'}</td>
                        <td>${r.city || '-'}</td>
                        <td>${r.phone || '-'}</td>
                        <td>${r.status_name || r.pivot_status || '-'}</td>
                        <td>${dropdown}</td>
                        <td>
                            <a href="/calling/${r.id}/remarks?campaign_id=${r.calling_campaign_id}" class="remark-link" title="${r.latest_remark || ''}">
                                <i class="bi bi-chat-left-dots-fill"></i> ${remarkText}
                            </a>
                        </td>
                    </tr>`;
                });
            } else {
                html = '<tr><td colspan="13" class="text-center p-5 text-muted">No follow-ups due for today.</td></tr>';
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

            $.post('{{ route("calling.todays.filter") }}?page=' + page, {
                name: name, campaign_id: campaignId, state_id: stateId, city_id: cityId, calling_type_id: typeId
            }).done(function(data){
                renderRows(data.data || []);
                buildPagination(data);
                $('#totalAssigned').text((data.total || 0).toLocaleString('en-IN'));
                $('#lastUpdated').text(new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}));
            });
        }

        function buildPagination(data) {
            const $container = $('#paginationLinks'); $container.empty();
            if (data.last_page <= 1) {
                $('#gotoPageWrapper').hide();
                $('#rangeInfo').text(`Showing ${data.from || 0}-${data.to || 0} from ${data.total || 0} data`);
                return;
            }
            $('#gotoPageWrapper').show();
            $('#gotoPageInput').attr('max', data.last_page).val(data.current_page);

            $container.append(`<li class="page-item ${data.current_page === 1 ? 'disabled' : ''}"><a class="page-link" href="#" data-page="${data.current_page - 1}"><i class="bi bi-chevron-left"></i> Previous</a></li>`);
            $container.append(`<li class="page-item active"><span class="page-link">${data.current_page} / ${data.last_page}</span></li>`);
            $container.append(`<li class="page-item ${data.current_page === data.last_page ? 'disabled' : ''}"><a class="page-link" href="#" data-page="${data.current_page + 1}">Next <i class="bi bi-chevron-right"></i></a></li>`);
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
