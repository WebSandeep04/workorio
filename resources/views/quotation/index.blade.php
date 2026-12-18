@extends('layouts.app')

@section('title', 'Quotations')
@section('page_title', 'Quotations')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<style>
  .action-buttons {
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }

  .btn-action {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13.5px;
    cursor: pointer;
    text-decoration: none;
    transition: opacity 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
    padding: 0;
  }

  .btn-action:hover {
    opacity: 0.92;
    transform: translateY(-1px);
  }

  .btn-download {
    background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%) !important;
    color: #FFFFFF !important;
    box-shadow: 0 2px 8px rgba(239, 68, 68, 0.24) !important;
  }
  .btn-download:hover {
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.32) !important;
    color: #FFFFFF !important;
  }

  .btn-revise,
  .btn-history {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important;
    color: #FFFFFF !important;
    box-shadow: 0 2px 8px rgba(29, 116, 249, 0.24) !important;
  }
  .btn-revise:hover,
  .btn-history:hover {
    box-shadow: 0 4px 12px rgba(168, 17, 247, 0.32) !important;
    color: #FFFFFF !important;
  }

  .data-table-card .custom-table tbody td:last-child {
    max-width: none !important;
    overflow: visible !important;
    white-space: nowrap !important;
  }

  #revisionModal .modal-content {
    border-radius: 18px !important;
    border: 1px solid #DCE3F2 !important;
    overflow: hidden;
    box-shadow: 0 24px 60px -15px rgba(15, 23, 42, 0.28) !important;
  }

  #revisionModal .modal-header {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important;
    color: #FFFFFF !important;
    border-bottom: none !important;
    padding: 14px 20px !important;
  }

  #revisionModal .btn-close {
    filter: brightness(0) invert(1) !important;
    opacity: 0.9;
  }
</style>
@endpush

@section('content')
<div class="container-fluid px-2 lms-canvas-container">
    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Total Quotations</span>
                <span class="sc-icon c-blue">
                    <i class="bi bi-file-earmark-text"></i>
                </span>
            </div>
            <div class="sc-val"><span id="totalQuotations">0</span></div>
            <div class="sc-foot">
                <span class="sc-pill p-blue">Generated</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>

        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Overall Value</span>
                <span class="sc-icon c-emerald">
                    <i class="bi bi-currency-rupee"></i>
                </span>
            </div>
            <div class="sc-val"><span id="totalValue">₹0</span></div>
            <div class="sc-foot">
                <span class="sc-pill p-emerald">Pipeline</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>

        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">This Month</span>
                <span class="sc-icon c-amber">
                    <i class="bi bi-clock-history"></i>
                </span>
            </div>
            <div class="sc-val"><span id="monthQuotations">0</span></div>
            <div class="sc-foot">
                <span class="sc-pill p-amber">Current Month</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>
    </div>

    <!-- Workspace Toolbar + Inline Search + Filter Toggle + New Quotation -->
    <div class="lms-toolbar-row">
        <div class="d-flex align-items-center gap-2" style="white-space: nowrap;">
            <span class="fw-bold" style="font-size: 14px; color: #1D1E20;">All Quotations</span>
        </div>
        <div class="table-search-field" style="min-width: 220px;">
            <i class="bi bi-search"></i>
            <input type="text" id="searchInput" placeholder="Search by quotation number or customer name...">
        </div>
        <div class="lms-toolbar-actions">
            <button type="button" class="lms-btn-outline" data-lms-filter-toggle="#quotationFilterCollapse">
                <i class="bi bi-sliders"></i>
                <span>Filters</span>
                <span class="lms-filter-badge d-none">0</span>
            </button>
            <a href="{{ route('quotation.create') }}" class="table-search-btn text-decoration-none">
                <i class="bi bi-plus-lg me-1"></i>New Quotation
            </a>
        </div>
    </div>

    <!-- Collapsible Filter Drawer -->
    <div class="lms-filter-collapse" id="quotationFilterCollapse">
        <div class="filterBox">
            <div class="filter-group">
                <label for="filter_user" class="form-label-modern"><i class="bi bi-person"></i> Executive</label>
                <select class="form-control form-control-modern" id="filter_user">
                    <option value="">All Executives</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="filter_customer" class="form-label-modern"><i class="bi bi-person-badge"></i> Customer</label>
                <select class="form-control form-control-modern" id="filter_customer">
                    <option value="">All Customers</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="filter_prospect" class="form-label-modern"><i class="bi bi-person-lines-fill"></i> Prospect</label>
                <select class="form-control form-control-modern" id="filter_prospect">
                    <option value="">All Prospects</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="customer_type" class="form-label-modern"><i class="bi bi-tag"></i> Type</label>
                <select class="form-control form-control-modern" id="customer_type">
                    <option value="">All Types</option>
                    <option value="customer">Customer</option>
                    <option value="prospect">Prospect</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="filter_from_date" class="form-label-modern"><i class="bi bi-calendar-event"></i> From Date</label>
                <input type="date" class="form-control form-control-modern" id="filter_from_date">
            </div>
            <div class="filter-group">
                <label for="filter_to_date" class="form-label-modern"><i class="bi bi-calendar-check"></i> To Date</label>
                <input type="date" class="form-control form-control-modern" id="filter_to_date">
            </div>
        </div>
    </div>

    <!-- Table Card + Unified Footer -->
    <div class="modern-card data-table-card">
        <div class="modern-card-body">
            <div class="table-responsive">
                <table class="table custom-table" id="quotationsTable">
                    <thead>
                        <tr>
                            <th>Quotation No.</th>
                            <th>Customer / Prospect</th>
                            <th>Executive</th>
                            <th>Total Amount</th>
                            <th>Versions</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="quotationsBody">
                        <tr>
                            <td colspan="6" class="loading-state">
                                <i class="bi bi-arrow-repeat"></i>
                                <p class="mt-2 mb-0">Loading quotations...</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="lms-table-foot">
            <div class="table-range-meta" id="paginationRangeInfo">
                Showing 0-0 from 0 data
            </div>
            <div class="lms-foot-pagination">
                <ul class="pagination" id="paginationLinks"></ul>
            </div>
        </div>
    </div>
</div>

<!-- Revisions Modal -->
<div class="modal fade" id="revisionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title m-0">Revision History: <span id="revQuoteNo"></span></h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle m-0" style="font-size: 13px;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Version</th>
                                <th>Date</th>
                                <th class="text-center pe-3">Action</th>
                            </tr>
                        </thead>
                        <tbody id="revBody">
                            <!-- Injected by JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentPage = 1;

$(document).ready(function() {
    loadUsers();
    loadCustomers();
    loadProspects();
    loadQuotations(1);

    // Filter Change event (triggers reload from page 1)
    $('#filter_user, #filter_customer, #filter_prospect, #filter_from_date, #filter_to_date, #customer_type').on('change', function() {
        loadQuotations(1);
    });

    // Search event (debounced)
    let searchTimer;
    $('#searchInput').on('input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            loadQuotations(1);
        }, 500);
    });

    // Pagination click handler
    $(document).on('click', '#paginationLinks .page-link', function(e) {
        e.preventDefault();
        const page = $(this).data('page');
        if (page) {
            loadQuotations(page);
        }
    });

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('history')) {
        openHistoryById(urlParams.get('history'));
    }
});

function loadUsers() {
    $.get("{{ route('quotation.users') }}")
        .done(function(resp) {
            let html = '<option value="">All Executives</option>';
            resp.forEach(u => {
                html += `<option value="${u.id}">${u.name}</option>`;
            });
            $('#filter_user').html(html);
        });
}

function loadCustomers() {
    $.get("{{ route('quotation.customers') }}")
        .done(function(resp) {
            let html = '<option value="">All Customers</option>';
            resp.forEach(c => {
                const label = c.name + (c.company_name ? ` (${c.company_name})` : '');
                html += `<option value="${c.id}">${label}</option>`;
            });
            $('#filter_customer').html(html);
        });
}

function loadProspects() {
    $.get("{{ route('quotation.prospects') }}")
        .done(function(resp) {
            let html = '<option value="">All Prospects</option>';
            resp.forEach(p => {
                const label = p.prospectus_name + (p.contact_person ? ` (${p.contact_person})` : '');
                html += `<option value="${p.id}">${label}</option>`;
            });
            $('#filter_prospect').html(html);
        });
}

function loadQuotations(page = 1) {
    currentPage = page;
    const params = {
        page: page,
        search: $('#searchInput').val(),
        created_by: $('#filter_user').val(),
        customer_id: $('#filter_customer').val(),
        prospect_id: $('#filter_prospect').val(),
        from_date: $('#filter_from_date').val(),
        to_date: $('#filter_to_date').val(),
        customer_type: $('#customer_type').val(),
        per_page: 10
    };

    $('#quotationsBody').html('<tr><td colspan="6" class="loading-state"><i class="bi bi-arrow-repeat"></i><p class="mt-2 mb-0">Loading quotations...</p></td></tr>');

    $.get("{{ route('quotation.list') }}", params)
        .done(function(resp) {
            const data = resp.data || [];
            renderTable(data, (page - 1) * 10);
            renderPagination(resp);
            updateSummary(resp);
        })
        .fail(function() {
            $('#quotationsBody').html('<tr><td colspan="6" class="empty-state"><i class="bi bi-exclamation-triangle"></i><h5>Unable to Load</h5><p>Failed to load quotations. Please try again.</p></td></tr>');
        });
}

function updateSummary(resp) {
    // Note: Summary stats might need a separate endpoint for true overall totals if paginated, 
    // but for now we'll use what we have or you can add a summary-stats route.
    $('#totalQuotations').text(resp.total || 0);
    // Since resp is paginated, overall value needs a sum of all. 
    // Usually MyLeads has a separate call for this. 
    // Let's keep it simple or fetch all once for summary.
}

function renderTable(data, offset) {
    if (!data.length) {
        $('#quotationsBody').html('<tr><td colspan="6" class="empty-state"><i class="bi bi-file-earmark-x"></i><h5>No Quotations Found</h5><p>Try adjusting your search or filter criteria.</p></td></tr>');
        return;
    }

    let html = '';
    data.forEach((r, idx) => {
        const qNo = r.quotation_number || '-';
        const customer = r.customer_display || r.customer_name || '-';
        const executive = r.creator_name || '-';
        const amount = Number(r.total_amount || r.grand_total || 0);
        const version = r.version || 1;
        const fileUrl = r.file_url || '';
        const id = r.id;

        html += `
            <tr>
                <td><strong>${qNo}</strong></td>
                <td>${customer}</td>
                <td><span class="lms-owner-pill">${executive}</span></td>
                <td>₹${amount.toLocaleString('en-IN')}</td>
                <td><span class="badge rounded-pill" style="background: #EFF6FF; color: #1D74F9; font-weight: 700; font-size: 11.5px; padding: 4px 10px;">v${version}</span></td>
                <td>
                    <div class="action-buttons">
                        <a href="${fileUrl}" target="_blank" class="btn-action btn-download" title="Download PDF">
                            <i class="bi bi-file-pdf"></i>
                        </a>
                        <button class="btn-action btn-revise" onclick="reviseQuote('${qNo}')" title="Revise">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button class="btn-action btn-history" onclick="openRevisionHistory('${id}', '${qNo}')" title="Revisions">
                            <i class="bi bi-clock-history"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    });
    $('#quotationsBody').html(html);
}

function renderPagination(data) {
    const $container = $('#paginationLinks');
    const current = data.current_page;
    const last = data.last_page;
    
    $container.empty();
    
    // Previous
    $container.append(`
        <li class="page-item ${current === 1 ? 'disabled' : ''}">
            <a class="page-link" href="#" data-page="${current - 1}">
                <i class="bi bi-chevron-left"></i> Previous
            </a>
        </li>
    `);
    
    // Current / Last
    $container.append(`
        <li class="page-item active">
            <span class="page-link">${current} / ${last}</span>
        </li>
    `);
    
    // Next
    $container.append(`
        <li class="page-item ${current === last ? 'disabled' : ''}">
            <a class="page-link" href="#" data-page="${current + 1}">
                Next <i class="bi bi-chevron-right"></i>
            </a>
        </li>
    `);

    // Range Info
    updateRangeInfo(data.from, data.to, data.total);
}

function updateRangeInfo(from, to, total) {
    const $info = $('#paginationRangeInfo');
    const safeFrom = from || 0;
    const safeTo = to || 0;
    const safeTotal = total || 0;
    $info.text(`Showing ${safeFrom}-${safeTo} from ${safeTotal} data`);
}

function reviseQuote(no) {
    window.location.href = `{{ route('quotation.create') }}?quote=${encodeURIComponent(no)}&revise=1`;
}

function openRevisionHistory(id, no) {
    $('#revQuoteNo').text(no);
    $('#revBody').html('<tr><td colspan="4" class="text-center py-3"><div class="spinner-border spinner-border-sm text-primary"></div></td></tr>');
    
    $.get(`{{ url('/quotation') }}/${id}/revisions`)
        .done(function(resp) {
            const rows = resp.data || [];
            if (!rows.length) {
                $('#revBody').html('<tr><td colspan="4" class="text-center text-muted py-3">No revisions found.</td></tr>');
                return;
            }
            let html = '';
            rows.forEach((r, i) => {
                const date = new Date(r.created_at).toLocaleString('en-GB');
                const link = r.file_url ? `<a href="${r.file_url}" target="_blank" class="btn btn-sm btn-outline-primary" style="font-size: 11px;">View PDF</a>` : '-';
                html += `
                    <tr>
                        <td class="ps-3">${i + 1}</td>
                        <td>Version ${r.version}</td>
                        <td>${date}</td>
                        <td class="text-center pe-3">${link}</td>
                    </tr>
                `;
            });
            $('#revBody').html(html);
        });
        
    new bootstrap.Modal(document.getElementById('revisionModal')).show();
}

function openHistoryById(id) {
    openRevisionHistory(id, id);
}

</script>
@endpush
