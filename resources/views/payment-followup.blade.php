@extends('layouts.app')

@section('title', 'Payment Followup')
@section('page_title', 'Payment Followup')

@push('styles')
<style>
  .summary-cards {
    grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
  }

  .btn-raise-invoice {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 5px 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    border: none;
    color: #FFFFFF !important;
    text-decoration: none;
    box-shadow: 0 2px 8px rgba(29, 116, 249, 0.24);
    transition: opacity 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
    white-space: nowrap;
  }

  .btn-raise-invoice:hover {
    opacity: 0.92;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(168, 17, 247, 0.32);
    color: #FFFFFF !important;
  }

  .data-table-card .custom-table tbody td:last-child {
    max-width: none !important;
    overflow: visible !important;
    white-space: nowrap !important;
  }

  @media (max-width: 768px) {
    .summary-cards .sc-val {
      font-size: 16.5px !important;
      line-height: 1.25 !important;
      word-break: break-word;
    }
    .btn-raise-invoice {
      padding: 4px 9px;
      font-size: 11.5px;
    }
  }

  #addInvoiceModal .modal-content {
    border-radius: 16px !important;
    border: 1px solid #E2E8F0;
    overflow: hidden;
    box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
  }

  #addInvoiceModal .modal-header {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important;
    color: #FFFFFF;
    border-bottom: none;
    padding: 0.75rem 1.25rem;
  }

  #addInvoiceModal .form-label-modern {
    color: #1D1E20 !important;
    font-weight: 700 !important;
    font-size: 0.78rem;
    margin-bottom: 0.25rem;
  }

  #addInvoiceModal .form-control-modern,
  #addInvoiceModal .form-select,
  #addInvoiceModal .nx-auto-trigger {
    border: 1px solid #D5E1F2;
    border-radius: 10px;
    padding: 0.45rem 0.75rem;
    background: rgba(244, 248, 253, 0.88);
    color: #111827 !important;
    font-weight: 500;
    font-size: 0.82rem;
    min-height: 36px;
  }

  #addInvoiceModal .form-control-modern:focus,
  #addInvoiceModal .form-select:focus {
    border-color: #1D74F9;
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.14);
    outline: none;
  }

  #addInvoiceModal .form-control-modern::placeholder,
  #addInvoiceModal .nx-auto-val.is-placeholder {
    color: #525563 !important;
    font-weight: 500;
    opacity: 1;
  }

  #addInvoiceModal #invoiceSubmitBtn {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    border: none;
    color: #FFFFFF;
    border-radius: 10px;
    height: 36px;
    padding: 0 20px;
    font-weight: 600;
    font-size: 0.84rem;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 3px 10px rgba(29, 116, 249, 0.25);
  }
</style>
@endpush

@section('content')
<div class="container-fluid px-2">
  <!-- Summary Cards -->
  <div class="summary-cards">
    <div class="sc" onclick="openDetails('total-invoices')" style="cursor: pointer;">
      <div class="sc-top">
        <span class="sc-label">Total Invoices</span>
        <span class="sc-icon c-blue"><i class="bi bi-receipt"></i></span>
      </div>
      <div class="sc-val" id="statsTotalInvoices">0</div>
      <div class="sc-foot">
        <span class="sc-pill p-blue">All</span>
        <a href="javascript:void(0)" onclick="event.stopPropagation(); openDetails('total-invoices')" class="sc-arrow" aria-label="View Total Invoices">&rarr;</a>
      </div>
    </div>

    <div class="sc" onclick="openDetails('pending-invoices')" style="cursor: pointer;">
      <div class="sc-top">
        <span class="sc-label">Pending Invoices</span>
        <span class="sc-icon c-amber"><i class="bi bi-hourglass-split"></i></span>
      </div>
      <div class="sc-val" id="statsPendingInvoices">0</div>
      <div class="sc-foot">
        <span class="sc-pill p-amber">Pending</span>
        <a href="javascript:void(0)" onclick="event.stopPropagation(); openDetails('pending-invoices')" class="sc-arrow" aria-label="View Pending Invoices">&rarr;</a>
      </div>
    </div>

    <div class="sc" onclick="openDetails('paid-invoices')" style="cursor: pointer;">
      <div class="sc-top">
        <span class="sc-label">Paid Invoices</span>
        <span class="sc-icon c-emerald"><i class="bi bi-check-lg"></i></span>
      </div>
      <div class="sc-val" id="statsPaidInvoices">0</div>
      <div class="sc-foot">
        <span class="sc-pill p-emerald">Paid</span>
        <a href="javascript:void(0)" onclick="event.stopPropagation(); openDetails('paid-invoices')" class="sc-arrow" aria-label="View Paid Invoices">&rarr;</a>
      </div>
    </div>

    <div class="sc" onclick="openDetails('remaining-amount')" style="cursor: pointer;">
      <div class="sc-top">
        <span class="sc-label">Remaining Amount</span>
        <span class="sc-icon c-rose"><i class="bi bi-cash-stack"></i></span>
      </div>
      <div class="sc-val" id="statsRemainingAmount">₹0.00</div>
      <div class="sc-foot">
        <span class="sc-pill p-rose">Due</span>
        <a href="javascript:void(0)" onclick="event.stopPropagation(); openDetails('remaining-amount')" class="sc-arrow" aria-label="View Remaining Amount">&rarr;</a>
      </div>
    </div>

    <div class="sc" onclick="openDetails('received-amount')" style="cursor: pointer;">
      <div class="sc-top">
        <span class="sc-label">Received Amount</span>
        <span class="sc-icon c-sky"><i class="bi bi-wallet2"></i></span>
      </div>
      <div class="sc-val" id="statsReceivedAmount">₹0.00</div>
      <div class="sc-foot">
        <span class="sc-pill p-sky">Collected</span>
        <a href="javascript:void(0)" onclick="event.stopPropagation(); openDetails('received-amount')" class="sc-arrow" aria-label="View Received Amount">&rarr;</a>
      </div>
    </div>

    <div class="sc" onclick="openDetails('total-amount')" style="cursor: pointer;">
      <div class="sc-top">
        <span class="sc-label">Total Amount</span>
        <span class="sc-icon c-violet"><i class="bi bi-graph-up-arrow"></i></span>
      </div>
      <div class="sc-val" id="statsTotalAmount">₹0.00</div>
      <div class="sc-foot">
        <span class="sc-pill p-violet">Total</span>
        <a href="javascript:void(0)" onclick="event.stopPropagation(); openDetails('total-amount')" class="sc-arrow" aria-label="View Total Amount">&rarr;</a>
      </div>
    </div>
  </div>

  <!-- Inline Toolbar: Title + Search + Filter Toggle + Add Invoice -->
  <div class="lms-toolbar-row">
    <div class="d-flex align-items-center gap-2" style="white-space: nowrap;">
      <span class="fw-bold" style="font-size: 14px; color: #1D1E20;">Payment Followups</span>
    </div>
    <div class="table-search-field" style="min-width: 220px;">
      <i class="bi bi-search"></i>
      <input type="text" id="search" placeholder="Search leads, contacts, emails..." />
    </div>
    <div class="lms-toolbar-actions">
      <button type="button" class="lms-btn-outline" data-lms-filter-toggle="#paymentFilterCollapse">
        <i class="bi bi-sliders"></i>
        <span>Filters</span>
        <span class="lms-filter-badge d-none">0</span>
      </button>
      <button type="button" class="table-search-btn" data-bs-toggle="modal" data-bs-target="#addInvoiceModal">
        <i class="bi bi-plus-lg"></i> Add Invoice
      </button>
    </div>
  </div>

  <!-- Collapsible Filter Drawer -->
  <div class="lms-filter-collapse" id="paymentFilterCollapse">
    <div class="filterBox">
      <div class="filter-group">
        <label for="state" class="form-label-modern">
          <i class="bi bi-geo-alt"></i> State
        </label>
        <select class="form-control form-control-modern" id="state" name="state">
          <option value="">Select</option>
        </select>
      </div>

      <div class="filter-group">
        <label for="city" class="form-label-modern">
          <i class="bi bi-building"></i> City
        </label>
        <select class="form-control form-control-modern" id="city" name="city">
          <option value="">Select</option>
        </select>
      </div>

      <div class="filter-group">
        <label for="business_type" class="form-label-modern">
          <i class="bi bi-briefcase"></i> Business Type
        </label>
        <select class="form-control form-control-modern" id="business_type" name="business_type">
          <option value="">Select</option>
        </select>
      </div>

      <div class="filter-group">
        <label for="lead_source" class="form-label-modern">
          <i class="bi bi-funnel"></i> Lead Sources
        </label>
        <select class="form-control form-control-modern" id="lead_source" name="lead_source">
          <option value="">Select</option>
        </select>
      </div>

      <div class="filter-group">
        <label for="product_type" class="form-label-modern">
          <i class="bi bi-box-seam"></i> Product Type
        </label>
        <select class="form-control form-control-modern" id="product_type" name="product_type">
          <option value="">Select</option>
        </select>
      </div>

      <div class="filter-group">
        <label for="from_date" class="form-label-modern">
          <i class="bi bi-calendar-event"></i> From Date
        </label>
        <input type="date" class="form-control form-control-modern" id="from_date" name="from_date">
      </div>

      <div class="filter-group">
        <label for="to_date" class="form-label-modern">
          <i class="bi bi-calendar-check"></i> To Date
        </label>
        <input type="date" class="form-control form-control-modern" id="to_date" name="to_date">
      </div>
    </div>
  </div>

  <div class="modern-card data-table-card">
    <div class="modern-card-body">
      <div class="table-responsive">
        <table class="table custom-table" id="sales_table">
          <thead>
            <tr>
              <th>Next Payment</th>
              <th>Name</th>
              <th>Total Invoices</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td colspan="4" class="loading-state">
                <i class="bi bi-arrow-repeat"></i>
                <p class="mt-2 mb-0">Loading customers...</p>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="lms-table-foot">
      <div class="table-range-meta" id="paymentFollowupRangeInfo">
        Showing 0-0 from 0 data
      </div>
      <div class="d-flex align-items-center flex-wrap gap-2">
        <ul class="pagination mb-0" id="paginationLinks"></ul>
        <ul class="pagination mb-0" id="paginationfilterLinks"></ul>
        <ul class="pagination mb-0" id="paginationsearchLinks"></ul>
        <ul class="pagination mb-0" id="paginationdateLinks"></ul>
      </div>
    </div>
  </div>
</div>

<!-- Add Invoice Modal -->
<div class="modal fade modal-modern" id="addInvoiceModal" tabindex="-1" aria-labelledby="addInvoiceModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold d-flex align-items-center gap-2" id="addInvoiceModalLabel" style="font-size: 15px;">
          <i class="bi bi-receipt"></i> Add Invoice
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="addInvoiceForm">
        <div class="modal-body p-3">
          <div class="row g-2">
            <!-- Row 1: Customer & Basic Readonly Info -->
            <div class="col-md-4">
              <label for="invoice_customer_id" class="form-label-modern">Select Customer <span class="text-danger">*</span></label>
              <select class="form-select" id="invoice_customer_id" name="customer_id" required>
                <option value="">Select Customer</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Name</label>
              <input type="text" class="form-control form-control-modern" id="invoice_lead_name" placeholder="Customer Name" readonly>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Company Name</label>
              <input type="text" class="form-control form-control-modern" id="invoice_company_name" placeholder="Company Name" readonly>
            </div>

            <!-- Row 2: Contact & Product -->
            <div class="col-md-4">
              <label class="form-label-modern">Email</label>
              <input type="email" class="form-control form-control-modern" id="invoice_email" placeholder="Email Address" readonly>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Phone</label>
              <input type="text" class="form-control form-control-modern" id="invoice_phone" placeholder="Phone Number" readonly>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Product (Optional)</label>
              <select class="form-control form-control-modern" id="invoice_product_id" name="product_id">
                <option value="">Select Product</option>
              </select>
            </div>

            <!-- Row 3: Address + Invoice Core -->
            <div class="col-md-4">
              <label class="form-label-modern">Address</label>
              <input type="text" class="form-control form-control-modern" id="invoice_address" placeholder="Customer Address" readonly>
            </div>
            <div class="col-md-4">
              <label for="invoice_number" class="form-label-modern">Invoice Number <span class="text-danger">*</span></label>
              <input type="text" class="form-control form-control-modern" id="invoice_number" name="invoice_number" required placeholder="Enter Invoice Number">
            </div>
            <div class="col-md-4">
              <label for="invoice_amount" class="form-label-modern">Amount <span class="text-danger">*</span></label>
              <input type="number" class="form-control form-control-modern" id="invoice_amount" name="amount" step="0.01" min="0" required value="0">
            </div>

            <!-- Row 4: Due Date & Notes -->
            <div class="col-md-4">
              <label for="invoice_due_date" class="form-label-modern">Due Date <span class="text-danger">*</span></label>
              <input type="date" class="form-control form-control-modern" id="invoice_due_date" name="due_date" required>
            </div>
            <div class="col-md-8">
              <label for="invoice_notes" class="form-label-modern">Notes</label>
              <input type="text" class="form-control form-control-modern" id="invoice_notes" name="notes" placeholder="Enter Invoice Notes (optional)...">
            </div>
          </div>
        </div>
        <div class="modal-footer px-3 py-2" style="background: #F8FAFC; border-top: 1px solid #EEF0F6;">
          <button type="button" class="btn btn-light border" style="border-radius: 10px; font-weight: 600; font-size: 13px; height: 36px; padding: 0 16px;" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn" id="invoiceSubmitBtn"><i class="bi bi-check-lg"></i> Add Invoice</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@push('scripts')

<script>

let currentPage = 1;

// Show only date part like YYYY-MM-DD for any date-like input
function formatDateOnly(value) {
    if (!value) return 'N/A';
    const str = String(value);
    const t = str.indexOf('T');
    if (t > 0) return str.slice(0, t);
    const d = new Date(str);
    if (!isNaN(d.getTime())) {
        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        return `${yyyy}-${mm}-${dd}`;
    }
    return str.length >= 10 ? str.slice(0, 10) : str;
}

// Build compact pagination
function buildSimplePagination($container, current, last) {
    $container.empty();
    $container.append(`
        <li class="page-item ${current === 1 ? 'disabled' : ''}">
            <a class="page-link" href="#" data-page="${Math.max(1, current - 1)}">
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
            <a class="page-link" href="#" data-page="${Math.min(last, current + 1)}">
              Next <i class="bi bi-chevron-right"></i>
            </a>
        </li>
    `);
}

// Helper to get filter data
function getFilterData() {
    return {
        _token: '{{ csrf_token() }}',
        state_id: $('#state').val(),
        city_id: $('#city').val(),
        business_type_id: $('#business_type').val(),
        // map lead_source to whatever the controller expects. Controller doesn't explicitly check lead_source in filterLeads but has it in getFilterOptions?
        // Wait, Steps 485/567 filterLeads checks state, city, business_type. IT DOES NOT CHECK LEAD SOURCE.
        // It checks products_id via product_type input? Controller checks `products_id`. Blade has `#product_type`.
        products_id: $('#product_type').val(), 
        date_from: $('#from_date').val(),
        date_to: $('#to_date').val(),
        search: $('#search').val(),
        per_page: 10
    };
}

function loadStats() {
    $.ajax({
        url: '{{ route("payment-followup.stats") }}',
        type: 'GET',
        data: getFilterData(),
        success: function(data) {
            $('#statsTotalInvoices').text(data.total_invoices);
            $('#statsPendingInvoices').text(data.pending_invoices);
            $('#statsPaidInvoices').text(data.paid_invoices);
            
            const formatter = new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR' });
            
            $('#statsRemainingAmount').text(formatter.format(data.total_remaining_amount));
            $('#statsReceivedAmount').text(formatter.format(data.received_amount));
            $('#statsTotalAmount').text(formatter.format(data.total_amount));
        },
        error: function(xhr) {
            console.error("Error loading stats:", xhr);
        }
    });
}

// Open details page with current filters
function openDetails(type) {
    const params = new URLSearchParams(getFilterData());
    // remove _token and per_page as they are not needed in URL usually, or keep them if controller ignores
    params.delete('_token'); 
    params.delete('per_page');
    
    // Construct URL
    const url = '{{ route("payment-followup.details", ["type" => ":type"]) }}'.replace(':type', type) + '?' + params.toString();
    window.location.href = url;
}

function loadPaymentFollowupLeads(page = 1) {
    const data = getFilterData();
    
    $.ajax({
        url: '{{ route("payment-followup.filter") }}?page=' + page,
        type: 'POST',
        data: data,
        success: function (data) {
            let html = '';

            if (data.data.length === 0) {
                html = '<tr><td colspan="4" class="text-center empty-state"><i class="bi bi-inbox"></i><p class="mt-2 mb-0">No records found.</p></td></tr>';
            } else {
                data.data.forEach(function (record) {
                    html += `
                        <tr>
                            <td>${record.next_followup_date_formatted ? formatDateOnly(record.next_followup_date_formatted) : 'N/A'}</td>
                            <td>${record.name ?? 'N/A'}</td>
                            <td>${record.total_invoices_count ?? 0}</td>
                            <td>
                                <a href="/invoices/${record.id}" class="btn-raise-invoice">
                                    <i class="bi bi-receipt"></i> Raise Invoice
                                </a>
                            </td>
                        </tr>
                    `;
                });
            }

            $('#sales_table tbody').html(html);
            renderPagination(data);
            updateRangeInfo(data.from, data.to, data.total);
            
            // Also load stats when table reloads
            loadStats(); 
        },
        error: function (xhr) {
            console.error("Error:", xhr.responseText);
            $('#sales_table tbody').html('<tr><td colspan="4" class="text-center empty-state"><i class="bi bi-exclamation-triangle"></i><p class="mt-2 mb-0">Error loading data. Please try again.</p></td></tr>');
        }
    });
}

function openCustomerDetails(id, name) {
    // Navigate to details page filtered for this customer
    // We can reuse the details page but pass a special type or query param
    // Let's use type='total-invoices' (or 'all') and add customer_id to query params
    // OR create a new route. I'll use existing details route with customer_id param.
    const url = '{{ route("payment-followup.details", ["type" => "total-invoices"]) }}?customer_id=' + id;
    window.location.href = url;
}

function renderPagination(data) {
    const $pagination = $('#paginationLinks');
    const current = data.current_page;
    const last = data.last_page;
    buildSimplePagination($pagination, current, last);
    $('#paginationfilterLinks').hide();
    $('#paginationsearchLinks').hide();
    $('#paginationdateLinks').hide();
    $pagination.show();
}

function updateRangeInfo(from, to, total) {
    const $info = $('#paymentFollowupRangeInfo');
    if (!$info.length) return;

    const totalValue = Number(total);
    const safeTotal = Number.isFinite(totalValue) && totalValue >= 0 ? totalValue : 0;

    const startValue = Number(from);
    const safeStart = safeTotal === 0 ? 0 : (Number.isFinite(startValue) && startValue > 0 ? startValue : 1);

    const endValue = Number(to);
    const safeEnd = safeTotal === 0 ? 0 : (Number.isFinite(endValue) && endValue >= safeStart ? endValue : safeStart);

    const formattedStart = safeStart.toLocaleString('en-IN');
    const formattedEnd = safeEnd.toLocaleString('en-IN');
    const formattedTotal = safeTotal.toLocaleString('en-IN');

    $info.text(`Showing ${formattedStart}-${formattedEnd} from ${formattedTotal} data`);
}

$(document).on('click', '#paginationLinks .page-link', function (e) {
    e.preventDefault();
    const page = $(this).data('page');
    if (page && page !== currentPage) {
        currentPage = page;
        loadPaymentFollowupLeads(page);
    }
});

// Event listeners for filters
$(document).on('change', '#state, #city, #business_type, #lead_source, #product_type, #from_date, #to_date', function() {
    currentPage = 1;
    loadPaymentFollowupLeads(1);
});

// Search with debounce
let searchTimer;
$(document).on('keyup', '#search', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(function() {
        currentPage = 1;
        loadPaymentFollowupLeads(1);
    }, 500);
});

$(document).ready(function () {
    loadPaymentFollowupLeads();
    
    // Load filter options
    $.ajax({
        url: '{{ route("payment-followup.filter-options") }}',
        type: 'GET',
        success: function(data) {
            // Load states
            $('#state').empty().append('<option value="">Select</option>');
            if (data.states) {
                data.states.forEach(function (state) {
                    $('#state').append(`<option value="${state.id}">${state.state_name}</option>`);
                });
            }

            // Load cities
            $('#city').empty().append('<option value="">Select</option>');
            if (data.cities) {
                data.cities.forEach(function (city) {
                    $('#city').append(`<option value="${city.id}">${city.city_name}</option>`);
                });
            }

            // Load business types
            $('#business_type').empty().append('<option value="">Select</option>');
            if (data.business_types) {
                data.business_types.forEach(function (type) {
                    $('#business_type').append(`<option value="${type.id}">${type.business_name}</option>`);
                });
            }

            // Load lead sources
            $('#lead_source').empty().append('<option value="">Select</option>');
            if (data.lead_sources) {
                data.lead_sources.forEach(function (source) {
                    $('#lead_source').append(`<option value="${source.id}">${source.source_name}</option>`);
                });
            }

            // Load products
            $('#product_type').empty().append('<option value="">Select</option>');
            if (data.products) {
                data.products.forEach(function (product) {
                    $('#product_type').append(`<option value="${product.id}">${product.product_name}</option>`);
                });
            }
        },
        error: function() {
            console.error('Failed to load filter options');
        }
    });

    // State change - load cities
    $('#state').on('change', function() {
        const stateId = $(this).val();
        if (stateId) {
            $.ajax({
                url: `{{ route("payment-followup.cities", ":id") }}`.replace(':id', stateId),
                type: 'GET',
                success: function(response) {
                    let cityOptions = '<option value="">Select City</option>';
                    response.forEach(function(city) {
                        cityOptions += `<option value="${city.id}">${city.city_name}</option>`;
                    });
                    $('#city').html(cityOptions);
                },
                error: function() {
                    $('#city').html('<option value="">Unable to load cities</option>');
                }
            });
        } else {
            $('#city').html('<option value="">Select City</option>');
        }
    });
});

// Search functionality
function searchPaymentFollowupLeads(page = 1) {
    let search = $("#search").val();

    $.ajax({
        url: '{{ route("payment-followup.filter") }}?page=' + page,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            search: search,
            per_page: 10
        },
        success: function (response) {
            let data = response.data;
            let html = '';

            if (data.length === 0) {
                html = '<tr><td colspan="14" class="text-center empty-state"><i class="bi bi-inbox"></i><p class="mt-2 mb-0">No records found.</p></td></tr>';
            } else {
                data.forEach(function (record) {
                    html += `
                        <tr>
                            <td>${record.name ?? 'N/A'}</td>
                            <td>${record.email ?? 'N/A'}</td>
                            <td>${record.phone ?? 'N/A'}</td>
                            <td>${record.address ?? 'N/A'}</td>
                            <td>${record.company_name ?? 'N/A'}</td>
                            <td>${record.created_at_formatted ?? 'N/A'}</td>
                            <td>${record.updated_at_formatted ?? 'N/A'}</td>
                            <td>
                                <a href="/invoices/${record.id}" class="btn-raise-invoice">
                                    <i class="bi bi-receipt"></i> Raise Invoice
                                </a>
                            </td>
                        </tr>
                    `;
                });
            }

            $('#sales_table tbody').html(html);
            buildSimplePagination($('#paginationsearchLinks'), response.current_page, response.last_page);
            $('#paginationLinks').hide();
            $('#paginationfilterLinks').hide();
            $('#paginationdateLinks').hide();
            $('#paginationsearchLinks').show();
            updateRangeInfo(response.from, response.to, response.total);
        },
        error: function (xhr) {
            console.error("Error:", xhr.responseText);
        }
    });
}

$("#search").on("keyup", function () {
    searchPaymentFollowupLeads(1); 
});

$(document).on('click', '#paginationsearchLinks .page-link', function (e) {
    e.preventDefault();
    let page = $(this).data('page');
    if (page) {
        searchPaymentFollowupLeads(page);
    }
});

// Filter functionality
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

function loadFilteredPaymentFollowupLeads(page = 1) {
    $.ajax({
        url: '{{ route("payment-followup.filter") }}?page=' + page,
        type: 'POST',
        data: {
            city_id: $('#city').val(),
            state_id: $('#state').val(),
            business_type_id: $('#business_type').val(),
            lead_source_id: $('#lead_source').val(),
            products_id: $('#product_type').val(),
            per_page: 10
        },
        success: function (response) {
            let data = response.data;
            let html = '';

            if (data.length === 0) {
                html = '<tr><td colspan="9" class="text-center empty-state"><i class="bi bi-inbox"></i><p class="mt-2 mb-0">No records found.</p></td></tr>';
            } else {
                data.forEach(function (record) {
                    html += `
                        <tr>
                            <td>${record.next_followup_date_formatted ? formatDateOnly(record.next_followup_date_formatted) : 'N/A'}</td>
                            <td>${record.name ?? 'N/A'}</td>
                            <td>${record.email ?? 'N/A'}</td>
                            <td>${record.phone ?? 'N/A'}</td>
                            <td>${record.address ?? 'N/A'}</td>
                            <td>${record.company_name ?? 'N/A'}</td>
                            <td>${record.created_at_formatted ? formatDateOnly(record.created_at_formatted) : 'N/A'}</td>
                            <td>${record.updated_at_formatted ? formatDateOnly(record.updated_at_formatted) : 'N/A'}</td>
                            <td>
                                <a href="/invoices/${record.id}" class="btn-raise-invoice">
                                    <i class="bi bi-receipt"></i> Raise Invoice
                                </a>
                            </td>
                        </tr>
                    `;
                });
            }

            $('#sales_table tbody').html(html);
            buildSimplePagination($('#paginationfilterLinks'), response.current_page, response.last_page);
            $('#paginationLinks').hide();
            $('#paginationsearchLinks').hide();
            $('#paginationdateLinks').hide();
            $('#paginationfilterLinks').show();
            updateRangeInfo(response.from, response.to, response.total);
        },
        error: function (xhr) {
            console.error("Error:", xhr.responseText);
        }
    });
}

$(document).on('click', '#paginationfilterLinks .page-link', function (e) {
    e.preventDefault();
    let page = $(this).data('page');
    if (page) {
        loadFilteredPaymentFollowupLeads(page);
    }
});

$(document).on('change', '#city, #state, #business_type, #lead_source, #product_type', function () {
    loadFilteredPaymentFollowupLeads(1);
});

// Date filter functionality
function loadDateFilteredPaymentFollowupLeads(from_date = '', to_date = '', page = 1) {
    $.ajax({
        url: '{{ route("payment-followup.filter") }}?page=' + page,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            date_from: from_date,
            date_to: to_date,
            per_page: 10
        },
        success: function (response) {
            let data = response.data;
            let html = '';

            if (data.length === 0) {
                html = '<tr><td colspan="9" class="text-center empty-state"><i class="bi bi-inbox"></i><p class="mt-2 mb-0">No records found.</p></td></tr>';
            } else {
                data.forEach(function (record) {
                    html += `
                        <tr>
                            <td>${record.next_followup_date_formatted ? formatDateOnly(record.next_followup_date_formatted) : 'N/A'}</td>
                            <td>${record.name ?? 'N/A'}</td>
                            <td>${record.email ?? 'N/A'}</td>
                            <td>${record.phone ?? 'N/A'}</td>
                            <td>${record.address ?? 'N/A'}</td>
                            <td>${record.company_name ?? 'N/A'}</td>
                            <td>${record.created_at_formatted ? formatDateOnly(record.created_at_formatted) : 'N/A'}</td>
                            <td>${record.updated_at_formatted ? formatDateOnly(record.updated_at_formatted) : 'N/A'}</td>
                            <td>
                                <a href="/invoices/${record.id}" class="btn-raise-invoice">
                                    <i class="bi bi-receipt"></i> Raise Invoice
                                </a>
                            </td>
                        </tr>
                    `;
                });
            }

            $('#sales_table tbody').html(html);
            buildSimplePagination($('#paginationdateLinks'), response.current_page, response.last_page);
            $('#paginationLinks').hide();
            $('#paginationfilterLinks').hide();
            $('#paginationsearchLinks').hide();
            $('#paginationdateLinks').show();
            updateRangeInfo(response.from, response.to, response.total);
        },
        error: function (xhr) {
            console.error("Error:", xhr.responseText);
        }
    });
}

$(document).on('change', '#from_date, #to_date', function () {
    let from_date = $('#from_date').val();
    let to_date = $('#to_date').val();
    loadDateFilteredPaymentFollowupLeads(from_date, to_date, 1);
});

$(document).on('click', '#paginationdateLinks .page-link', function (e) {
    e.preventDefault();
    let page = $(this).data('page');
    let from_date = $('#from_date').val();
    let to_date = $('#to_date').val();
    if (page) {
        loadDateFilteredPaymentFollowupLeads(from_date, to_date, page);
    }
});



// Add Invoice Modal Logic
$('#addInvoiceModal').on('show.bs.modal', function () {
    // Clear previous values but keep dropdowns if loaded
    // (Optional: reset form if needed, but keeping product/customer loaded is good)
    
    // Load customers if not already loaded (or reload)
    $.ajax({
        url: '{{ route("payment-followup.customers") }}',
        type: 'GET',
        success: function(data) {
            let options = '<option value="">Select Customer</option>';
            data.forEach(function(customer) {
                const label = customer.company_name ? `${customer.name} (${customer.company_name})` : customer.name;
                // Store attributes for population
                const safeName = (customer.name || '').replace(/"/g, '&quot;');
                const safeCompany = (customer.company_name || '').replace(/"/g, '&quot;');
                const safeEmail = (customer.email || '').replace(/"/g, '&quot;');
                const safePhone = (customer.phone || '').replace(/"/g, '&quot;');
                const safeAddress = (customer.address || '').replace(/"/g, '&quot;');
                
                options += `<option value="${customer.id}" 
                    data-name="${safeName}" 
                    data-company="${safeCompany}" 
                    data-email="${safeEmail}" 
                    data-phone="${safePhone}" 
                    data-address="${safeAddress}"
                >${label}</option>`;
            });
            $('#invoice_customer_id').html(options);
        },
        error: function() {
            alert('Failed to load customers');
        }
    });

    // Load products
    $.ajax({
        url: '{{ route("payment-followup.products") }}',
        type: 'GET',
        success: function(data) {
            let options = '<option value="">Select Product</option>';
            data.forEach(function(product) {
                options += `<option value="${product.id}">${product.product_name}</option>`;
            });
            $('#invoice_product_id').html(options);
        },
        error: function() {
            console.error('Failed to load products');
        }
    });
});

// Populate Customer Details on selection
$('#invoice_customer_id').on('change', function() {
    const $opt = $(this).find(':selected');
    if ($opt.val()) {
        $('#invoice_lead_name').val($opt.data('name'));
        $('#invoice_company_name').val($opt.data('company'));
        $('#invoice_email').val($opt.data('email'));
        $('#invoice_phone').val($opt.data('phone'));
        $('#invoice_address').val($opt.data('address'));
    } else {
        // Clear fields
        $('#invoice_lead_name').val('');
        $('#invoice_company_name').val('');
        $('#invoice_email').val('');
        $('#invoice_phone').val('');
        $('#invoice_address').val('');
    }
});

$('#addInvoiceForm').on('submit', function(e) {
    e.preventDefault();
    const btn = $(this).find('button[type="submit"]');
    const originalText = btn.text();
    btn.prop('disabled', true).text('Creating...');

    $.ajax({
        url: '{{ route("invoices.store") }}',
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            invoice_number: $('#invoice_number').val(),
            customer_id: $('#invoice_customer_id').val(),
            product_id: $('#invoice_product_id').val(),
            sales_record_id: null, // No lead selected
            amount: $('#invoice_amount').val(), // Read from input
            due_date: $('#invoice_due_date').val(), // Read from input
            notes: $('#invoice_notes').val() // Read from input
        },
        success: function(response) {
            $('#addInvoiceModal').modal('hide');
            $('#addInvoiceForm')[0].reset();
            alert('Invoice created successfully! Number: ' + response.invoice_number);
            loadPaymentFollowupLeads(currentPage); // Reload table
        },
        error: function(xhr) {
            let msg = 'Error creating invoice';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                msg = xhr.responseJSON.message;
            }
            alert(msg);
        },
        complete: function() {
            btn.prop('disabled', false).text(originalText);
        }
    });
});
</script>
@endpush

