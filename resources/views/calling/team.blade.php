@extends('layouts.app')

@section('title', 'Team Calling')
@section('page_title', 'Team Calling')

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
</style>
@endpush

@section('content')
<div class="calling-page-container">
    <!-- Unified Calling Scope Bar -->
    @include('calling.partials.scope-bar')

    <!-- Modern KPI Cards -->
    <div class="lms-kpi-grid cols-3 mb-3">
        <!-- Subordinate Leads -->
        <div class="lms-kpi-card">
            <div class="lms-kpi-top">
                <span class="lms-kpi-label">SUBORDINATE LEADS</span>
                <div class="sc-icon c-blue">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
            <div class="lms-kpi-val" id="totalAssigned">0</div>
            <div class="lms-kpi-foot">
                <span class="lms-kpi-badge neutral">
                    <i class="bi bi-diagram-3"></i> Team Roster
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
            <div class="lms-kpi-val" id="lastUpdated" style="font-size: 18px; line-height: 1.4;">--</div>
            <div class="lms-kpi-foot">
                <span class="lms-kpi-badge done">
                    <i class="bi bi-check-circle"></i> Live Synced
                </span>
            </div>
        </div>
    </div>

    <!-- Search & Filter Controls Bar -->
    <div class="lms-sub-bar">
        <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 550px;">
            <div class="lms-table-search flex-grow-1" style="position: relative;">
                <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
                <input type="text" id="filter_name" placeholder="Search by name, agent, company..." style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none;">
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
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Campaign Name</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Lead Name</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Company</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Contact Person</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Agent Name</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Legal Status</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">GST No</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Turnover</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">State</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">City</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap;">Contact Number</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap; width: 150px;">Assign To</th>
                        <th style="padding: 12px 14px; background: #F4F7FC; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #E2E8F0; white-space: nowrap; width: 160px;">Remarks</th>
                    </tr>
                </thead>
                <tbody style="font-size: 13px; color: #1E293B;">
                    <tr><td colspan="13" class="text-center py-5 text-muted">Awaiting team data...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Table Meta & Pagination -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-3">
        <div class="text-muted small" id="rangeInfo" style="font-size: 12px; font-weight: 500;">Showing 0-0 from 0 data</div>
        <ul class="pagination pagination-sm m-0" id="paginationLinks" style="gap: 4px;"></ul>
    </div>
</div>

@include('partials.calling-details-modal')
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        const $tbody = $('#callingTable tbody');

        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

        // Filter drawer toggle
        $('#toggleFilterBtn').on('click', function() {
            $('#filterDrawer').slideToggle(200);
            $(this).toggleClass('active');
        });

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
            return `<select class="assign-select-modern" onchange="performReassign(${id}, ${campId}, this.value)">${options}</select>`;
        }

        window.performReassign = function(callingId, campId, newUserId) {
            if (!newUserId) return;
            $.post('{{ route("calling.team.reassign") }}', {
                calling_id: callingId,
                campaign_id: campId,
                new_user_id: newUserId
            }).done(function(resp) {
                if (resp.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'success', title: 'Success', text: resp.message, timer: 1500, showConfirmButton: false });
                    }
                    loadData(1);
                }
            });
        }

        function renderRows(rows) {
            var html = '';
            if (rows && rows.length) {
                rows.forEach(function(r){
                    let remarkText = r.latest_remark ? (r.latest_remark.length > 15 ? r.latest_remark.substring(0, 15) + '...' : r.latest_remark) : 'Add remark';
                    let dropdown = getTeamDropdown(r.id, r.calling_campaign_id, r.agent_id);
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
                        <td><span class="badge" style="background: #EFF6FF; color: #1D74F9; font-weight: 600; padding: 4px 8px; border-radius: 6px; font-size: 11px;"><i class="bi bi-person-badge me-1 text-primary"></i>${r.agent_name || 'Unassigned'}</span></td>
                        <td>${legalBadge}</td>
                        <td>${gstBadge}</td>
                        <td>${turnoverBadge}</td>
                        <td><span style="color: #475569; font-size: 12.5px;">${r.state || '-'}</span></td>
                        <td><span style="color: #475569; font-size: 12.5px;">${r.city || '-'}</span></td>
                        <td><span style="font-family: monospace; font-weight: 600; color: #0F172A; font-size: 12.5px;"><i class="bi bi-telephone text-muted me-1"></i>${r.phone || '-'}</span></td>
                        <td>${dropdown}</td>
                        <td>
                            <a href="javascript:void(0)" class="remark-badge-btn" onclick="showCallingDetails(${r.id})" title="${r.latest_remark || ''}">
                                <i class="bi bi-chat-left-dots text-primary"></i> <span>${remarkText}</span>
                            </a>
                        </td>
                    </tr>`;
                });
            } else {
                html = '<tr><td colspan="13" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-3 d-block mb-2 text-secondary"></i>No subordinate leads found.</td></tr>';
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
            if (appliedCount > 0) {
                $('#filterCountBadge').text(appliedCount).show();
                $('#toggleFilterBtn').css({'border-color': '#1D74F9', 'color': '#1D74F9'});
            } else {
                $('#filterCountBadge').hide();
                $('#toggleFilterBtn').css({'border-color': '#E2E8F0', 'color': '#475569'});
            }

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
            if (data.last_page <= 1) {
                $('#rangeInfo').text(`Showing ${data.from || 0}-${data.to || 0} from ${data.total || 0} data`);
                return;
            }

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
