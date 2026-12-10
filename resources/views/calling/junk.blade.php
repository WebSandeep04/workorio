@extends('layouts.app')

@section('title', 'Junk Calling')
@section('page_title', 'Junk Calling')

@push('styles')
<style>
    .remark-link { color: #1D74F9; text-decoration: none; font-weight: 600; }
    .remark-link:hover { color: #0D58D6; text-decoration: underline; }
    .badge-junk { background: #FEF2F2; color: #DC2626; font-size: 11px; padding: 3px 10px; border-radius: 999px; font-weight: 600; border: 1px solid #FECACA; }
</style>
@endpush

@section('content')
<div class="container-fluid px-2">
    <div class="summary-cards">
        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Total Junk Leads</span>
                <span class="sc-icon c-rose"><i class="bi bi-trash3-fill"></i></span>
            </div>
            <div class="sc-val" id="totalJunk">0</div>
            <div class="sc-foot">
                <span class="sc-pill p-rose">Junk Pool</span>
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
                <span class="sc-icon c-blue"><i class="bi bi-clock-history"></i></span>
            </div>
            <div class="sc-val" id="lastUpdated">--</div>
            <div class="sc-foot">
                <span class="sc-pill p-blue">Synced</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>
    </div>

    <div class="lms-toolbar-row">
        <span class="fw-bold" style="font-size: 13px; color: #1D1E20; white-space: nowrap;">Junk Calling</span>
        <div class="table-search-field" style="flex: 1; min-width: 220px;">
            <i class="bi bi-search"></i>
            <input type="text" id="filter_name" placeholder="Search by name, contact, or campaign..." />
        </div>
        <div class="lms-toolbar-actions">
            <button type="button" class="lms-btn-outline" data-lms-filter-toggle="#junkFilterCollapse">
                <i class="bi bi-funnel"></i> Filters <span class="lms-filter-badge d-none">0</span>
            </button>
        </div>
    </div>

    <div class="lms-filter-collapse" id="junkFilterCollapse">
        <div class="filterBox">
            <div class="filter-group">
                <label for="filter_state" class="form-label-modern"><i class="bi bi-geo-alt"></i> State</label>
                <select id="filter_state" class="form-control-modern"><option value="">All States</option></select>
            </div>
            <div class="filter-group">
                <label for="filter_city" class="form-label-modern"><i class="bi bi-buildings"></i> City</label>
                <select id="filter_city" class="form-control-modern"><option value="">All Cities</option></select>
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
                <table class="table custom-table" id="junkTable">
                    <thead>
                        <tr>
                            <th>Campaign</th>
                            <th>Lead Name</th>
                            <th>Company</th>
                            <th>Contact Person</th>
                            <th>Agent</th>
                            <th>Legal Status</th>
                            <th>GST No</th>
                            <th>Turnover</th>
                            <th>State</th>
                            <th>City</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th style="width: 140px;">Operations</th>
                            <th style="width: 160px;">Remarks</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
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
        const $tbody = $('#junkTable tbody');
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

        function loadFilterData() {
            $.get('{{ route("calling.junk.filter-options") }}', function(resp) {
                var $state = $('#filter_state'); $state.empty().append('<option value="">All States</option>');
                (resp.states || []).forEach(function(s){ $state.append('<option value="'+s.id+'">'+s.name+'</option>'); });
            });
        }

        function loadCitiesByState(stateId) {
            if (!stateId) { $('#filter_city').html('<option value="">All Cities</option>'); return; }
            $.get('{{ route("calling.junk.cities", ["stateId" => ":id"]) }}'.replace(':id', stateId), function(cities){
                var $city = $('#filter_city'); $city.empty().append('<option value="">All Cities</option>');
                (cities || []).forEach(function(c){ $city.append('<option value="'+c.id+'">'+c.name+'</option>'); });
            });
        }

        function renderRows(rows) {
            var html = '';
            if (rows && rows.length) {
                rows.forEach(function(r){
                    let remarkText = r.latest_remark ? r.latest_remark : 'Remarks';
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
                        <td><span class="badge-junk">JUNK</span></td>
                        <td>
                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-outline-success border-0 px-2" onclick="performRestore(${r.pivot_id})" title="Restore Lead">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger border-0 px-2" onclick="performDelete(${r.pivot_id})" title="Purge Record">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <a href="javascript:void(0)" class="remark-link" onclick="showCallingDetails(${r.id})">
                                <i class="bi bi-chat-left-dots-fill"></i> ${remarkText}
                            </a>
                        </td>
                    </tr>`;
                });
            } else {
                html = '<tr><td colspan="9" class="text-center p-5 text-muted">Junk pool is empty. Good job!</td></tr>';
            }
            $tbody.html(html);
        }

        window.performRestore = function(pivotId) {
            Swal.fire({
                title: 'Restore Lead?',
                text: "Move this lead back to active status?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#434AFA',
                confirmButtonText: 'Yes, restore it'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post('{{ route("calling.junk.restore", ["id" => ":id"]) }}'.replace(':id', pivotId)).done(function(resp) {
                        if (resp.success) {
                            Swal.fire('Restored!', resp.message, 'success');
                            loadData(1);
                        }
                    });
                }
            });
        };

        window.performDelete = function(pivotId) {
            Swal.fire({
                title: 'Purge Record?',
                text: "This will permanently remove the lead and all its remarks!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Yes, delete forever'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("calling.junk.destroy", ["id" => ":id"]) }}'.replace(':id', pivotId),
                        type: 'DELETE'
                    }).done(function(resp) {
                        if (resp.success) {
                            Swal.fire('Deleted!', resp.message, 'success');
                            loadData(1);
                        }
                    });
                }
            });
        };

        function loadData(page = 1) {
            var name = ($('#filter_name').val() || '').trim();
            var stateId = $('#filter_state').val();
            var cityId = $('#filter_city').val();
            const appliedCount = [name, stateId, cityId].filter(Boolean).length;
            $('#activeFilters').text(appliedCount);

            $.post('{{ route("calling.junk.filter") }}?page=' + page, { name, state_id: stateId, city_id: cityId })
            .done(function(data){
                renderRows(data.data || []);
                buildPagination(data);
                $('#totalJunk').text((data.total || 0).toLocaleString('en-IN'));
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

        loadFilterData(); loadData(1);
        $('#filter_state').on('change', function(){ loadCitiesByState($(this).val()); loadData(1); });
        $('#filter_city').on('change', () => loadData(1));
        $('#filter_name').on('input', function() { loadData(1); });
        $('#resetFilters').on('click', function() {
            $('#filter_name').val(''); $('#filter_state').val(''); $('#filter_city').html('<option value="">All Cities</option>');
            loadData(1);
        });
        $(document).on('click', '.page-link', function(e) { e.preventDefault(); loadData($(this).data('page')); });
    });
</script>
@endpush
