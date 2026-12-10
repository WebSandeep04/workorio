@extends('layouts.app')

@section('title', 'Payment Followup Details')
@section('page_title', 'Payment Followup Details')

@php
  $cardTitle = 'Total Invoices';
  $iconColorClass = 'c-blue';
  $pillClass = 'p-blue';
  $iconBi = 'bi-receipt';
  $pillLabel = 'All';

  switch($type) {
    case 'pending-invoices':
      $cardTitle = 'Pending Invoices';
      $iconColorClass = 'c-amber';
      $pillClass = 'p-amber';
      $iconBi = 'bi-hourglass-split';
      $pillLabel = 'Pending';
      break;
    case 'paid-invoices':
      $cardTitle = 'Paid Invoices';
      $iconColorClass = 'c-emerald';
      $pillClass = 'p-emerald';
      $iconBi = 'bi-check-lg';
      $pillLabel = 'Paid';
      break;
    case 'remaining-amount':
      $cardTitle = 'Remaining Amount';
      $iconColorClass = 'c-rose';
      $pillClass = 'p-rose';
      $iconBi = 'bi-cash-stack';
      $pillLabel = 'Due';
      break;
    case 'received-amount':
      $cardTitle = 'Received Amount';
      $iconColorClass = 'c-sky';
      $pillClass = 'p-sky';
      $iconBi = 'bi-wallet2';
      $pillLabel = 'Collected';
      break;
    case 'total-amount':
      $cardTitle = 'Total Amount';
      $iconColorClass = 'c-violet';
      $pillClass = 'p-violet';
      $iconBi = 'bi-graph-up-arrow';
      $pillLabel = 'Total';
      break;
  }
@endphp

@section('content')
<div class="container-fluid px-2">
  <div class="sales_table"></div>

  <!-- Summary Card -->
  <div class="summary-cards mb-3">
    <div class="sc" style="max-width: 280px;">
      <div class="sc-top">
        <span class="sc-label">{{ $cardTitle }}</span>
        <span class="sc-icon {{ $iconColorClass }}"><i class="bi {{ $iconBi }}"></i></span>
      </div>
      <div class="sc-val" id="totalCountCard">0</div>
      <div class="sc-foot">
        <span class="sc-pill {{ $pillClass }}">{{ $pillLabel }}</span>
        <a href="{{ route('payment-followup') }}" class="sc-arrow" title="Back to Payment Followup">&larr;</a>
      </div>
    </div>
  </div>

  <!-- Inline Toolbar: Title + Search + Filters + Back -->
  <div class="lms-toolbar-row">
    <div class="d-flex align-items-center gap-2" style="white-space: nowrap;">
      <span class="fw-bold" style="font-size: 14px; color: #1D1E20;">{{ $cardTitle }}</span>
    </div>
    <div class="table-search-field" style="min-width: 220px;">
      <i class="bi bi-search"></i>
      <input type="text" id="detailsSearch" placeholder="Search invoice number, customer..." />
    </div>
    <div class="lms-toolbar-actions">
      <button type="button" class="lms-btn-outline" data-lms-filter-toggle="#detailsFilterCollapse">
        <i class="bi bi-sliders"></i>
        <span>Filters</span>
        <span class="lms-filter-badge d-none">0</span>
      </button>
      <a href="{{ route('payment-followup') }}" class="lms-btn-outline text-decoration-none">
        <i class="bi bi-arrow-left"></i> Back
      </a>
    </div>
  </div>

  <!-- Collapsible Filter Drawer -->
  <div class="lms-filter-collapse" id="detailsFilterCollapse">
    <div class="filterBox">
      <div class="filter-group">
        <label class="form-label-modern" for="invoice_status"><i class="bi bi-funnel"></i> Status</label>
        <select class="form-control form-control-modern" id="invoice_status">
          <option value="">All Statuses</option>
          <option value="paid">Paid</option>
          <option value="pending">Pending</option>
          <option value="overdue">Overdue</option>
          <option value="cancelled">Cancelled</option>
          <option value="partially_paid">Partially Paid</option>
        </select>
      </div>
      <div class="filter-group">
        <label class="form-label-modern" for="from_date"><i class="bi bi-calendar-event"></i> From Due Date</label>
        <input type="date" class="form-control form-control-modern" id="from_date">
      </div>
      <div class="filter-group">
        <label class="form-label-modern" for="to_date"><i class="bi bi-calendar-check"></i> To Due Date</label>
        <input type="date" class="form-control form-control-modern" id="to_date">
      </div>
    </div>
  </div>

  <div class="modern-card data-table-card">
    <div class="modern-card-body">
      <div class="table-responsive">
        <table class="table custom-table" id="details_table">
          <thead>
            <tr>
              <th>Invoice #</th>
              <th>Customer</th>
              <th>Amount</th>
              <th>Received</th>
              <th>Due Date</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td colspan="6" class="loading-state">
                <i class="bi bi-arrow-repeat"></i>
                <p class="mt-2 mb-0">Loading data...</p>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="lms-table-foot">
      <div class="table-range-meta" id="pageSummaryBottom">
        Page 1 of 1 • Showing 0-0 of 0
      </div>
      <ul class="pagination mb-0" id="paginationLinks"></ul>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
    const type = '{{ $type }}';
    const urlParams = new URLSearchParams(window.location.search);

    $(document).ready(function () {
      initFilters();
      loadData();
    });

    function initFilters() {
        if(urlParams.get('status')) $('#invoice_status').val(urlParams.get('status'));
        if(urlParams.get('date_from')) $('#from_date').val(urlParams.get('date_from'));
        if(urlParams.get('date_to')) $('#to_date').val(urlParams.get('date_to'));
        if(urlParams.get('search')) $('#detailsSearch').val(urlParams.get('search'));
    }

    function formatDateOnly(value) {
        if (!value) return 'N/A';
        const str = String(value);
        const t = str.indexOf('T');
        if (t > 0) return str.slice(0, t);
        return str.length >= 10 ? str.slice(0, 10) : str;
    }

    function capitalizeFirstLetter(string) {
        if(!string) return '';
        return string.charAt(0).toUpperCase() + string.slice(1).replace('_', ' ');
    }

    function loadData(page = 1) {
        let data = {
            page: page,
            date_from: $('#from_date').val(),
            date_to: $('#to_date').val(),
            search: $('#detailsSearch').val(),
            status: $('#invoice_status').val()
        };

        $.ajax({
            url: '{{ route("payment-followup.details.data", ["type" => ":type"]) }}'.replace(':type', type),
            type: 'GET',
            data: data,
            success: function(response) {
                let html = '';
                if (!response.data || response.data.length === 0) {
                     html = '<tr><td colspan="6" class="text-center empty-state"><p class="mt-2 mb-0">No records found.</p></td></tr>';
                } else {
                    response.data.forEach(function(invoice) {
                        const st = (invoice.status || '').toLowerCase();
                        let pillStyle = 'background:#F1F2F6; color:#454856; border:1px solid #E2E5EE;';
                        if(st === 'paid') pillStyle = 'background:#ECFDF5; color:#059669; border:1px solid #A7F3D0;';
                        else if(st === 'pending') pillStyle = 'background:#FFFBEB; color:#D97706; border:1px solid #FDE68A;';
                        else if(st === 'overdue') pillStyle = 'background:#FEF2F2; color:#DC2626; border:1px solid #FECACA;';
                        else if(st === 'partially_paid') pillStyle = 'background:#EEF4FF; color:#1D74F9; border:1px solid #D5E3FF;';

                        html += `
                            <tr>
                                <td class="fw-semibold">${invoice.invoice_number}</td>
                                <td>${invoice.customer ? invoice.customer.name : 'N/A'}</td>
                                <td class="fw-semibold">₹${parseFloat(invoice.amount).toFixed(2)}</td>
                                <td>₹${parseFloat(invoice.received_amount).toFixed(2)}</td>
                                <td>${formatDateOnly(invoice.due_date)}</td>
                                <td><span class="badge" style="${pillStyle} border-radius:999px; padding:4px 10px; font-weight:600; font-size:11.5px;">${capitalizeFirstLetter(st)}</span></td>
                            </tr>
                        `;
                    });
                }

                $('#details_table tbody').html(html);
                renderPagination(response);
                updateSummary(response);
            },
            error: function(xhr) {
                 console.error("Error:", xhr.responseText);
                 $('#details_table tbody').html('<tr><td colspan="6" class="text-center text-danger">Error loading data.</td></tr>');
            }
        });
    }

    function renderPagination(data) {
        const current = Number(data.current_page) || 1;
        const last = Number(data.last_page) || 1;
        const $container = $('#paginationLinks');
        $container.empty();
        if (last <= 1) return;

        $container.append(`
            <li class="page-item ${current === 1 ? 'disabled' : ''}">
                <a class="page-link" href="#" data-page="${current - 1}">
                    <i class="bi bi-chevron-left"></i> Previous
                </a>
            </li>
        `);

        $container.append(`
            <li class="page-item active">
                <span class="page-link">${current} / ${last}</span>
            </li>
        `);

        $container.append(`
            <li class="page-item ${current === last ? 'disabled' : ''}">
                <a class="page-link" href="#" data-page="${current + 1}">
                    Next <i class="bi bi-chevron-right"></i>
                </a>
            </li>
        `);
    }

    $(document).on('click', '.pagination .page-link', function (e) {
        e.preventDefault();
        const page = $(this).data('page');
        if (page) loadData(page);
    });

    function updateSummary(response) {
        const current = response.current_page || 1;
        const last = response.last_page || 1;
        const total = response.total || 0;
        const from = response.from || 0;
        const to = response.to || 0;

        $('#totalCountCard').text(total);
        if (total === 0) {
             $('#pageSummaryBottom').text('Page 1 of 1 • Showing 0-0 of 0');
        } else {
             $('#pageSummaryBottom').text(`Page ${current} of ${last} • Showing ${from}-${to} of ${total}`);
        }
    }

    let debounceTimer;
    $('#detailsSearch').on('keyup', function() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function() {
            loadData(1);
        }, 500);
    });

    $(document).on('change', '#invoice_status, #from_date, #to_date', function () {
        loadData(1);
    });
</script>
@endpush
