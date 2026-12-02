@extends('layouts.app')

@section('title', 'Lead Lists')
@section('page_title', 'List Management')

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
    .badge-records { 
        background: #EFF6FF; 
        color: #1D4ED8; 
        border: 1px solid #BFDBFE;
        padding: 4px 10px; 
        border-radius: 20px; 
        font-weight: 700; 
        font-size: 11.5px; 
        display: inline-block;
    }
    .list-name { font-weight: 700; color: #0F172A; font-size: 13.5px; }
    .list-date { font-size: 12px; color: #64748B; }
</style>
@endpush

@section('content')
<div class="calling-page-container">
    <!-- Unified Tele Calling Scope Bar -->
    @include('calling.partials.scope-bar')

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-1" style="font-size: 16px; color: #0F172A;">Lead Segments</h5>
            <p class="text-muted small mb-0" style="font-size: 12.5px;">Manage and monitor your imported raw calling lists.</p>
        </div>
        <a href="{{ route('calling.list.create') }}" class="lms-btn-gradient" style="text-decoration: none;">
            <i class="bi bi-cloud-arrow-up-fill"></i>
            <span>Import New List</span>
        </a>
    </div>

    <!-- Modern KPI Cards -->
    <div class="lms-kpi-grid cols-3 mb-3">
        <!-- Total Segments -->
        <div class="lms-kpi-card">
            <div class="lms-kpi-top">
                <span class="lms-kpi-label">TOTAL SEGMENTS</span>
                <div class="sc-icon c-blue">
                    <i class="bi bi-collection-fill"></i>
                </div>
            </div>
            <div class="lms-kpi-val" id="totalLists">0</div>
            <div class="lms-kpi-foot">
                <span class="lms-kpi-badge neutral">
                    <i class="bi bi-layers"></i> Segments Repository
                </span>
            </div>
        </div>

        <!-- Total Leads -->
        <div class="lms-kpi-card">
            <div class="lms-kpi-top">
                <span class="lms-kpi-label">TOTAL LEADS</span>
                <div class="sc-icon c-amber">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
            <div class="lms-kpi-val" id="totalLeads">0</div>
            <div class="lms-kpi-foot">
                <span class="lms-kpi-badge pending">
                    <i class="bi bi-database"></i> Contacts Volume
                </span>
            </div>
        </div>

        <!-- Latest Refresh -->
        <div class="lms-kpi-card">
            <div class="lms-kpi-top">
                <span class="lms-kpi-label">LATEST REFRESH</span>
                <div class="sc-icon c-emerald">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
            <div class="lms-kpi-val" id="lastRefreshed" style="font-size: 20px; line-height: 1.4;">--:--</div>
            <div class="lms-kpi-foot">
                <span class="lms-kpi-badge done">
                    <i class="bi bi-check-circle"></i> Live Synced
                </span>
            </div>
        </div>
    </div>

    <div class="data-table-card">
        <div class="table-scroll">
            <table class="table custom-table mb-0" id="listsTable">
                <thead>
                    <tr>
                        <th style="width: 80px; padding: 12px 14px;">ID</th>
                        <th style="padding: 12px 14px;">Segment Name</th>
                        <th style="padding: 12px 14px;">Records Volume</th>
                        <th style="padding: 12px 14px;">Created On</th>
                        <th class="text-end" style="width: 100px; padding: 12px 14px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td colspan="5" class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div> Indexing lead segments...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3 px-1 flex-wrap gap-2">
        <div class="table-range-meta" id="rangeInfo" style="font-size: 12px; color: #64748B;">
            Showing 0-0 from 0 segments
        </div>
        <ul class="pagination mb-0" id="paginationLinks"></ul>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

        function loadData(page = 1) {
            $.get('{{ route("calling.list.data") }}?page=' + page, function(data) {
                let listObj = data.lists || {};
                renderRows(listObj.data || []);
                buildPagination(listObj);
                $('#totalLists').text((listObj.total || 0).toLocaleString('en-IN'));
                $('#totalLeads').text((data.total_leads || 0).toLocaleString('en-IN'));
                $('#lastRefreshed').text(new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}));
            });
        }

        function renderRows(rows) {
            let html = '';
            if (rows && rows.length) {
                rows.forEach(function(r) {
                    let date = new Date(r.created_at).toLocaleString('en-IN', {
                        day: '2-digit', month: 'short', year: 'numeric',
                        hour: '2-digit', minute: '2-digit', hour12: true
                    });
                    html += `
                        <tr id="row-${r.id}">
                            <td class="fw-bold text-muted">#${r.id}</td>
                            <td><div class="list-name">${r.name}</div></td>
                            <td><span class="badge-records">${parseInt(r.total_records).toLocaleString()} Contacts</span></td>
                            <td>
                                <div class="list-date">
                                    <i class="bi bi-clock-history me-1"></i> ${date}
                                </div>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-light text-danger border" style="border-radius: 7px; width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s ease;" onclick="deleteList(${r.id})" title="Remove List">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </td>
                        </tr>`;
                });
            } else {
                html = '<tr><td colspan="5" class="text-center p-5 text-muted"><i class="bi bi-cloud-slash d-block fs-1 mb-3"></i>No segments found.</td></tr>';
            }
            $('#listsTable tbody').html(html);
        }

        function buildPagination(data) {
            const $container = $('#paginationLinks'); $container.empty();
            if (data.last_page <= 1) return;
            $container.append(`<li class="page-item ${data.current_page === 1 ? 'disabled' : ''}"><a class="page-link" href="#" data-page="${data.current_page - 1}"><i class="bi bi-chevron-left"></i> Previous</a></li>`);
            $container.append(`<li class="page-item active"><span class="page-link">${data.current_page} / ${data.last_page}</span></li>`);
            $container.append(`<li class="page-item ${data.current_page === data.last_page ? 'disabled' : ''}"><a class="page-link" href="#" data-page="${data.current_page + 1}">Next <i class="bi bi-chevron-right"></i></a></li>`);
            $('#rangeInfo').text(`Showing ${data.from || 0}-${data.to || 0} from ${data.total || 0} segments`);
        }

        window.deleteList = function(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Removing this list will also delete all associated contacts! This action cannot be undone.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#434AFA',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/calling/list/' + id,
                        type: 'DELETE',
                        success: function(resp) {
                            if (resp.success) {
                                $(`#row-${id}`).fadeOut(300);
                                Swal.fire('Deleted!', resp.message, 'success');
                                loadData(1);
                            } else {
                                Swal.fire('Error', resp.message, 'error');
                            }
                        }
                    });
                }
            })
        };

        $(document).on('click', '.page-link', function(e) { e.preventDefault(); loadData($(this).data('page')); });
        
        loadData(1);
    });
</script>
@endpush
