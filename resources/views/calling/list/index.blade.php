@extends('layouts.app')

@section('title', 'Lead Lists')
@section('page_title', 'List Management')

@push('styles')
<style>
    .badge-records {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        background: #EEF4FF;
        border: 1px solid #D5E3FF;
        color: #1D74F9;
        font-weight: 600;
        font-size: 11.5px;
    }

    .list-name { font-weight: 700; color: #1D1E20; }
    .list-date { font-size: 12.5px; color: #6B7280; }

    .btn-del-list {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
        border: none;
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.24);
        transition: opacity 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
    }
    .btn-del-list:hover {
        opacity: 0.92;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.32);
        color: #FFFFFF;
    }
    #listsTable thead th,
    #listsTable tbody td {
        max-width: none !important;
        overflow: visible !important;
        white-space: nowrap !important;
    }
    .data-table-card .table-responsive {
        padding: 0 !important;
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-2">
    <!-- KPI Cards -->
    <div class="summary-cards">
        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Total Segments</span>
                <span class="sc-icon c-blue"><i class="bi bi-layers"></i></span>
            </div>
            <div class="sc-val" id="totalLists">0</div>
            <div class="sc-foot">
                <span class="sc-pill p-blue">Lists</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>

        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Total Leads</span>
                <span class="sc-icon c-amber"><i class="bi bi-people"></i></span>
            </div>
            <div class="sc-val" id="totalLeads">0</div>
            <div class="sc-foot">
                <span class="sc-pill p-amber">Contacts</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>

        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Latest Refresh</span>
                <span class="sc-icon c-emerald"><i class="bi bi-clock-history"></i></span>
            </div>
            <div class="sc-val" id="lastRefreshed">--:--</div>
            <div class="sc-foot">
                <span class="sc-pill p-emerald">Synced</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>
    </div>

    <!-- Inline Toolbar -->
    <div class="lms-toolbar-row">
        <div class="d-flex align-items-center gap-2" style="white-space: nowrap;">
            <span class="fw-bold" style="font-size: 14px; color: #1D1E20;">Lead Segments</span>
        </div>
        <div class="lms-toolbar-actions">
            <a href="{{ route('calling.list.create') }}" class="table-search-btn text-decoration-none">
                <i class="bi bi-cloud-arrow-up-fill me-1"></i> Import New List
            </a>
        </div>
    </div>

    <div class="modern-card data-table-card">
        <div class="modern-card-body">
            <div class="table-responsive">
                <table class="table custom-table" id="listsTable">
                    <thead>
                        <tr>
                            <th style="width: 80px;">ID</th>
                            <th>Segment Name</th>
                            <th>Records Volume</th>
                            <th>Created On</th>
                            <th class="text-end" style="width: 100px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td colspan="5" class="loading-state">Indexing lead segments...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="lms-table-foot">
            <div class="table-range-meta" id="rangeInfo">Showing 0-0 from 0 segments</div>
            <ul class="pagination mb-0" id="paginationLinks"></ul>
        </div>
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
                                <button class="btn-del-list" onclick="deleteList(${r.id})" title="Remove List">
                                    <i class="bi bi-trash-fill"></i>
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
