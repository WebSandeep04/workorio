@extends('layouts.app')

@section('title', 'Team Calling')
@section('page_title', 'Team Calling')

@push('styles')
<style>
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
</style>
@endpush

@section('content')
<div class="container-fluid px-2">
    <div class="summary-cards">
        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Team Leads Assigned</span>
                <span class="sc-icon c-blue"><i class="bi bi-people-fill"></i></span>
            </div>
            <div class="sc-val" id="totalAssigned">0</div>
            <div class="sc-foot">
                <span class="sc-pill p-blue">Team Queue</span>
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
                <span class="sc-label">Last Fetched</span>
                <span class="sc-icon c-emerald"><i class="bi bi-clock-history"></i></span>
            </div>
            <div class="sc-val" id="lastUpdated">--</div>
            <div class="sc-foot">
                <span class="sc-pill p-emerald">Synced</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>
    </div>

    <div class="lms-toolbar-row">
        <span class="fw-bold" style="font-size: 13px; color: #1D1E20; white-space: nowrap;">Team Calling</span>
        <div class="table-search-field" style="flex: 1; min-width: 220px;">
            <i class="bi bi-search"></i>
            <input type="text" id="filter_name" placeholder="Search by name, agent, or campaign..." />
        </div>
        <div class="lms-toolbar-actions">
            <button type="button" class="lms-btn-outline" data-lms-filter-toggle="#teamCallingFilterCollapse">
                <i class="bi bi-funnel"></i> Filters <span class="lms-filter-badge d-none">0</span>
            </button>
        </div>
    </div>

    <div class="lms-filter-collapse" id="teamCallingFilterCollapse">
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
                            <th>Campaign Name</th>
                            <th>Lead Name</th>
                            <th>Company</th>
                            <th>Contact Person</th>
                            <th>Agent Name</th>
                            <th>Legal Status</th>
                            <th>GST No</th>
                            <th>Turnover</th>
                            <th>State</th>
                            <th>City</th>
                            <th>Contact Number</th>
                            <th style="width: 150px;">Assign To</th>
                            <th style="width: 160px;">Interaction Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td colspan="9" class="text-center p-4 text-muted">Awaiting data stream...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="lms-table-foot">
        <div class="table-range-meta" id="rangeInfo">Showing 0-0 from 0 data</div>
        <ul class="pagination mb-0" id="paginationLinks"></ul>
    </div>
</div>

@include('partials.calling-details-modal')

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        const $tbody = $('#callingTable tbody');

        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

        function loadFilterData() {
            $.get('{{ route("calling.team.filter-options") }}', function(resp) {
                var $state = $('#filter_state');
                $state.empty().append('<option value="">All States</option>');
                (resp.states || []).forEach(function(s){ $state.append('<option value="'+s.id+'">'+s.name+'</option>'); });

                var $type = $('#filter_calling_type');
                $type.empty().append('<option value="">All Types</option>');
                (resp.calling_types || []).forEach(function(t){ $type.append('<option value="'+t.id+'">'+t.name+'</option>'); });
            });
        }

        function loadTeamMembers(callback) {
            $.get('{{ route("calling.team.team-members") }}', function(resp) { 
                window.teamMembers = resp || []; 
                if(callback) callback();
            });
        }

        function loadCitiesByState(stateId) {
            if (!stateId) { $('#filter_city').html('<option value="">All Cities</option>'); return; }
            $.get('{{ route("calling.team.cities", ["stateId" => ":id"]) }}'.replace(':id', stateId), function(cities){
                var $city = $('#filter_city');
                $city.empty().append('<option value="">All Cities</option>');
                (cities || []).forEach(function(c){ $city.append('<option value="'+c.id+'">'+c.name+'</option>'); });
            });
        }

        function getTeamDropdown(id, campId, currentAgentId) {
            let options = '<option value="">Assign To...</option>';
            if (window.teamMembers && window.teamMembers.length > 0) {
                window.teamMembers.forEach(m => {
                    const selected = m.id == currentAgentId ? 'selected' : '';
                    options += `<option value="${m.id}" ${selected}>${m.name}</option>`;
                });
            }
            return `<select class="assign-select" onchange="performReassign(${id}, ${campId}, this.value)">${options}</select>`;
        }

        window.performReassign = function(callingId, campId, newUserId) {
            if (!newUserId) return;
            $.post('{{ route("calling.team.reassign") }}', {
                calling_id: callingId,
                campaign_id: campId,
                new_user_id: newUserId
            }).done(function(resp) {
                if (resp.success) {
                    Swal.fire({ icon: 'success', title: 'Success', text: resp.message, timer: 1500, showConfirmButton: false });
                    loadData(1);
                }
            });
        }

        function renderRows(rows) {
            var html = '';
            if (rows && rows.length) {
                rows.forEach(function(r){
                    let remarkText = r.latest_remark ? r.latest_remark : 'Remarks';
                    let dropdown = getTeamDropdown(r.id, r.calling_campaign_id, r.agent_id);
                    html += `<tr>
                        <td>${r.campaign_name || 'Legacy'}</td>
                        <td>${r.name || '-'}</td>
                        <td>${r.company_name || '-'}</td>
                        <td>${r.contact_person || '-'}</td>
                        <td class="text-primary">${r.agent_name || 'Unassigned'}</td>
                        <td>${r.legal_status || '-'}</td>
                        <td>${r.gst_number || '-'}</td>
                        <td>${r.turnover || '-'}</td>
                        <td>${r.state || '-'}</td>
                        <td>${r.city || '-'}</td>
                        <td>${r.phone || '-'}</td>
                        <td>${dropdown}</td>
                        <td>
                            <a href="javascript:void(0)" class="remark-link" onclick="showCallingDetails(${r.id})">
                                <i class="bi bi-chat-left-dots-fill"></i> ${remarkText}
                            </a>
                        </td>
                    </tr>`;
                });
            } else {
                html = '<tr><td colspan="9" class="text-center p-5 text-muted">No subordinate leads found.</td></tr>';
            }
            $tbody.html(html);
        }

        function loadData(page = 1) {
            var name = ($('#filter_name').val() || '').trim();
            var stateId = $('#filter_state').val();
            var cityId = $('#filter_city').val();
            var typeId = $('#filter_calling_type').val();
            const appliedCount = [name, stateId, cityId, typeId].filter(Boolean).length;
            $('#activeFilters').text(appliedCount);

            $.post('{{ route("calling.team.filter") }}?page=' + page, {
                name: name, state_id: stateId, city_id: cityId, calling_type_id: typeId
            }).done(function(data){
                renderRows(data.data || []);
                buildPagination(data);
                $('#totalAssigned').text((data.total || 0).toLocaleString('en-IN'));
                $('#lastUpdated').text(new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}));
            });
        }

        function buildPagination(data) {
            const $container = $('#paginationLinks'); $container.empty();
            if (data.last_page <= 1) return;
            $container.append(`<li class="page-item ${data.current_page === 1 ? 'disabled' : ''}"><a class="page-link" href="#" data-page="${data.current_page - 1}"><i class="bi bi-chevron-left"></i> Previous</a></li>`);
            $container.append(`<li class="page-item active"><span class="page-link">${data.current_page} / ${data.last_page}</span></li>`);
            $container.append(`<li class="page-item ${data.current_page === data.last_page ? 'disabled' : ''}"><a class="page-link" href="#" data-page="${data.current_page + 1}">Next <i class="bi bi-chevron-right"></i></a></li>`);
            $('#rangeInfo').text(`Showing ${data.from || 0}-${data.to || 0} from ${data.total || 0} data`);
        }

        loadFilterData(); 
        loadTeamMembers(() => {
            loadData(1);
        });

        $('#filter_state').on('change', function(){ loadCitiesByState($(this).val()); loadData(1); });
        $('#filter_city').on('change', () => loadData(1));
        $('#filter_calling_type').on('change', () => loadData(1));
        $('#filter_name').on('input', function() { loadData(1); });
        $('#resetFilters').on('click', function() {
            $('#filter_name').val(''); $('#filter_state').val(''); $('#filter_city').html('<option value="">All Cities</option>');
            $('#filter_calling_type').val(''); loadData(1);
        });

        $(document).on('click', '.page-link', function(e) { e.preventDefault(); loadData($(this).data('page')); });
    });
</script>
@endpush
