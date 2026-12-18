@extends('layouts.app')

@section('title', 'Invoices')
@section('page_title', 'Invoices - Lead Invoices')

@push('styles')
<style>
  .status-badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 600;
    border: 1px solid transparent;
    white-space: nowrap;
  }

  .status-badge.pending {
    background: #FFFBEB;
    color: #D97706;
    border-color: #FDE68A;
  }

  .status-badge.paid {
    background: #ECFDF5;
    color: #059669;
    border-color: #A7F3D0;
  }

  .status-badge.overdue {
    background: #FEF2F2;
    color: #DC2626;
    border-color: #FECACA;
  }

  .status-badge.cancelled {
    background: #F1F2F6;
    color: #454856;
    border-color: #E2E5EE;
  }

  .status-badge.partially_paid {
    background: #EEF4FF;
    color: #1D74F9;
    border-color: #D5E3FF;
  }

  .btn-inv-edit,
  .btn-inv-pay {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 5px 11px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    border: none;
    text-decoration: none;
    transition: opacity 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
    white-space: nowrap;
    cursor: pointer;
  }

  .btn-inv-edit {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    color: #FFFFFF !important;
    box-shadow: 0 2px 8px rgba(29, 116, 249, 0.24);
  }

  .btn-inv-edit:hover {
    opacity: 0.92;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(168, 17, 247, 0.32);
    color: #FFFFFF !important;
  }

  .btn-inv-pay {
    background: linear-gradient(135deg, #10B981 0%, #059669 100%);
    color: #FFFFFF !important;
    box-shadow: 0 2px 8px rgba(16, 185, 129, 0.24);
  }

  .btn-inv-pay:hover {
    opacity: 0.92;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(5, 150, 105, 0.32);
    color: #FFFFFF !important;
  }

  .data-table-card .custom-table tbody td:last-child {
    max-width: none !important;
    overflow: visible !important;
    white-space: nowrap !important;
  }

  @media (max-width: 768px) {
    .btn-inv-edit,
    .btn-inv-pay {
      padding: 4px 9px;
      font-size: 11.5px;
    }
  }

  #addInvoiceModal .modal-header,
  #payLumpsumModal .modal-header {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important;
    color: #FFFFFF;
    border-bottom: none;
    padding: 0.75rem 1.25rem;
  }
</style>
@endpush

@section('content')
<div class="container-fluid px-2">
  <!-- Inline Toolbar: Title + Search + Filter Toggle + Add Invoice + Pay Lumpsum -->
  <div class="lms-toolbar-row">
    <div class="d-flex align-items-center gap-2" style="white-space: nowrap;">
      <a href="{{ route('payment-followup') }}" class="lms-btn-outline text-decoration-none" style="height: 34px; padding: 0 10px; border-radius: 10px; font-size: 12.5px;" title="Back to Payment Followup">
        <i class="bi bi-arrow-left"></i>
      </a>
      <span class="fw-bold" style="font-size: 14px; color: #1D1E20;">Lead Invoices</span>
    </div>
    <div class="table-search-field" style="min-width: 220px;">
      <i class="bi bi-search"></i>
      <input type="text" id="search" placeholder="Search invoice number, amount..." />
    </div>
    <div class="lms-toolbar-actions">
      <button type="button" class="lms-btn-outline" data-lms-filter-toggle="#invoicesFilterCollapse">
        <i class="bi bi-sliders"></i>
        <span>Filters</span>
        <span class="lms-filter-badge d-none">0</span>
      </button>
      <button type="button" class="lms-btn-outline" id="addInvoiceBtn">
        <i class="bi bi-plus-lg"></i> Add Invoice
      </button>
      <button type="button" class="table-search-btn" id="payLumpsumBtn">
        <i class="bi bi-cash-coin me-1"></i> Pay Lumpsum
      </button>
    </div>
  </div>

  <!-- Collapsible Filter Drawer -->
  <div class="lms-filter-collapse" id="invoicesFilterCollapse">
    <div class="filterBox">
      <div class="filter-group">
        <label for="invoice_status" class="form-label-modern">
          <i class="bi bi-tag"></i> Status
        </label>
        <select class="form-control form-control-modern" id="invoice_status" name="status">
          <option value="">All</option>
          <option value="pending">Pending</option>
          <option value="paid">Paid</option>
          <option value="overdue">Overdue</option>
          <option value="cancelled">Cancelled</option>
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
        <table class="table custom-table" id="invoices_table">
          <thead>
            <tr>
              <th>Invoice No.</th>
              <th>Product</th>
              <th>Amount</th>
              <th>Paid Amount</th>
              <th>Remaining Amount</th>
              <th>Due Date</th>
              <th>Status</th>
              <th>Notes</th>
              <th>Created At</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td colspan="10" class="loading-state">
                <i class="bi bi-arrow-repeat"></i>
                <p class="mt-2 mb-0">Loading invoices...</p>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="lms-table-foot">
      <div class="table-range-meta" id="invoicesRangeInfo">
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

<!-- Add / Edit Invoice Modal (Compact 3-Column Layout) -->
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
          <input type="hidden" id="invoice_id" name="invoice_id">
          <input type="hidden" id="invoice_sales_record_id" name="sales_record_id">
          <input type="hidden" id="invoice_customer_id" name="customer_id">

          <div class="row g-2">
            <!-- Row 1 -->
            <div class="col-md-4">
              <label class="form-label-modern">Prospect Name</label>
              <input type="text" class="form-control form-control-modern" id="invoice_prospect_name" placeholder="Prospect Name" readonly>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Lead Name</label>
              <input type="text" class="form-control form-control-modern" id="invoice_lead_name" placeholder="Lead Name" readonly>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Contact Person</label>
              <input type="text" class="form-control form-control-modern" id="invoice_contact_person" placeholder="Contact Person" readonly>
            </div>

            <!-- Row 2 -->
            <div class="col-md-4">
              <label class="form-label-modern">Contact Number</label>
              <input type="text" class="form-control form-control-modern" id="invoice_contact_number" placeholder="Contact Number" readonly>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Email</label>
              <input type="email" class="form-control form-control-modern" id="invoice_email" placeholder="Email Address" readonly>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Business Type</label>
              <input type="text" class="form-control form-control-modern" id="invoice_business_type" placeholder="Business Type" readonly>
            </div>

            <!-- Row 3 -->
            <div class="col-md-4">
              <label class="form-label-modern">State</label>
              <input type="text" class="form-control form-control-modern" id="invoice_state" placeholder="State" readonly>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">City</label>
              <input type="text" class="form-control form-control-modern" id="invoice_city" placeholder="City" readonly>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern">Address</label>
              <input type="text" class="form-control form-control-modern" id="invoice_address" placeholder="Address" readonly>
            </div>

            <!-- Row 4 -->
            <div class="col-md-4">
              <label class="form-label-modern">Product (Close Won Leads)</label>
              <select class="form-control form-control-modern" id="invoice_products_dropdown" name="product_id">
                <option value="">Loading products...</option>
              </select>
            </div>
            <div class="col-md-4">
              <label for="invoice_number" class="form-label-modern">Invoice Number <span class="text-danger">*</span></label>
              <input type="text" class="form-control form-control-modern" id="invoice_number" name="invoice_number" required placeholder="Enter Invoice Number">
            </div>
            <div class="col-md-4">
              <label for="invoice_amount" class="form-label-modern">Amount <span class="text-danger">*</span></label>
              <input type="number" class="form-control form-control-modern" id="invoice_amount" name="amount" step="0.01" min="0" required placeholder="0.00">
            </div>

            <!-- Row 5 -->
            <div class="col-md-4">
              <label for="invoice_due_date" class="form-label-modern">Due Date <span class="text-danger">*</span></label>
              <input type="date" class="form-control form-control-modern" id="invoice_due_date" name="due_date" required>
            </div>
            <div class="col-md-8">
              <label for="invoice_notes" class="form-label-modern">Notes</label>
              <input type="text" class="form-control form-control-modern" id="invoice_notes" name="notes" placeholder="Enter notes (optional)...">
            </div>
          </div>
        </div>
        <div class="modal-footer px-3 py-2">
          <button type="button" class="btn btn-light border" style="border-radius: 10px; font-weight: 600; font-size: 13px; height: 36px; padding: 0 16px;" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="invoiceSubmitBtn" style="height: 36px; padding: 0 20px;">Add Invoice</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Pay Lumpsum Modal -->
<div class="modal fade modal-modern" id="payLumpsumModal" tabindex="-1" aria-labelledby="payLumpsumModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold d-flex align-items-center gap-2" id="payLumpsumModalLabel" style="font-size: 15px;">
          <i class="bi bi-cash-coin"></i> Pay Lumpsum
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="payLumpsumForm">
        <div class="modal-body p-3">
          <input type="hidden" id="lumpsum_customer_id" name="customer_id">

          <div class="row g-2">
            <div class="col-md-4">
              <label for="lumpsum_amount" class="form-label-modern">Lumpsum Amount <span class="text-danger">*</span></label>
              <input type="number" class="form-control form-control-modern" id="lumpsum_amount" name="amount" step="0.01" min="0.01" required placeholder="0.00">
            </div>
            <div class="col-md-4">
              <label for="lumpsum_payment_date" class="form-label-modern">Payment Date <span class="text-danger">*</span></label>
              <input type="date" class="form-control form-control-modern" id="lumpsum_payment_date" name="payment_date" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="col-md-4">
              <label for="lumpsum_next_followup_date" class="form-label-modern">Next Followup Date</label>
              <input type="date" class="form-control form-control-modern" id="lumpsum_next_followup_date" name="next_followup_date">
            </div>
            <div class="col-md-12">
              <label for="lumpsum_notes" class="form-label-modern">Notes</label>
              <input type="text" class="form-control form-control-modern" id="lumpsum_notes" name="notes" placeholder="Enter payment notes (optional)...">
            </div>
          </div>

          <div class="mt-3" id="lumpsum_invoice_preview" style="display: none;">
            <label class="form-label-modern mb-1"><i class="bi bi-list-check text-primary"></i> Payment Distribution Preview</label>
            <div id="lumpsum_preview_content" class="table-responsive border rounded-3" style="max-height: 200px; overflow-y: auto;">
              <!-- Preview will be populated here -->
            </div>
          </div>
        </div>
        <div class="modal-footer px-3 py-2">
          <button type="button" class="btn btn-light border" style="border-radius: 10px; font-weight: 600; font-size: 13px; height: 36px; padding: 0 16px;" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" style="height: 36px; padding: 0 20px;">Pay Lumpsum</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@push('scripts')

<script>

let currentPage = 1;
let customerId = @json($customerId);
let defaultSalesRecordId = @json($defaultSalesRecordId);
let leadDataCache = {};

// Format date
function formatDate(value) {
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

// Format currency
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: 'INR',
        minimumFractionDigits: 2
    }).format(amount);
}

// Build pagination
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

// Load invoices
function loadInvoices(page = 1) {
    if (!customerId) {
        $('#invoices_table tbody').html('<tr><td colspan="10" class="text-center empty-state"><i class="bi bi-exclamation-triangle"></i><p class="mt-2 mb-0">No customer ID provided.</p></td></tr>');
        return;
    }
    
    $.ajax({
        url: `{{ route("invoices.index") }}?customer_id=${customerId}&page=${page}`,
        type: 'GET',
        success: function (data) {
            let html = '';

            if (data.data.length === 0) {
                html = '<tr><td colspan="10" class="text-center empty-state"><i class="bi bi-inbox"></i><p class="mt-2 mb-0">No invoices found.</p></td></tr>';
            } else {
                data.data.forEach(function (invoice) {
                    const statusClass = invoice.status || 'pending';
                    const statusBadge = `<span class="status-badge ${statusClass}">${(invoice.status || 'pending').charAt(0).toUpperCase() + (invoice.status || 'pending').slice(1)}</span>`;
                    
                    html += `
                        <tr>
                            <td>${invoice.invoice_number || 'N/A'}</td>
                            <td>${invoice.product_name || 'N/A'}</td>
                            <td>${formatCurrency(invoice.amount || 0)}</td>
                            <td>${formatCurrency(invoice.paid_amount || 0)}</td>
                            <td>${formatCurrency(invoice.remaining_amount || invoice.amount || 0)}</td>
                            <td>${formatDate(invoice.due_date)}</td>
                            <td>${statusBadge}</td>
                            <td>${invoice.notes || '-'}</td>
                            <td>${formatDate(invoice.created_at)}</td>
                            <td>
                                <div class="d-inline-flex align-items-center gap-1">
                                    <button class="btn-inv-edit edit-invoice-btn" data-invoice-id="${invoice.id}">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <a href="/invoice-followup/${invoice.id}" class="btn-inv-pay">
                                        <i class="bi bi-arrow-repeat"></i> Add Payment
                                    </a>
                                </div>
                            </td>
                        </tr>
                    `;
                });
            }

            $('#invoices_table tbody').html(html);
            renderPagination(data);
            updateRangeInfo(data.from, data.to, data.total);
        },
        error: function (xhr) {
            console.error("Error:", xhr.responseText);
            $('#invoices_table tbody').html('<tr><td colspan="10" class="text-center empty-state"><i class="bi bi-exclamation-triangle"></i><p class="mt-2 mb-0">Error loading invoices. Please try again.</p></td></tr>');
        }
    });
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
    const $info = $('#invoicesRangeInfo');
    if (!$info.length) return;

    const totalValue = Number(total);
    const safeTotal = Number.isFinite(totalValue) && totalValue >= 0 ? totalValue : 0;
    const startValue = Number(from);
    const safeStart = safeTotal === 0 ? 0 : (Number.isFinite(startValue) && startValue > 0 ? startValue : 1);
    const endValue = Number(to);
    const safeEnd = safeTotal === 0 ? 0 : (Number.isFinite(endValue) && endValue >= safeStart ? endValue : safeStart);

    $info.text(`Showing ${safeStart.toLocaleString('en-IN')}-${safeEnd.toLocaleString('en-IN')} from ${safeTotal.toLocaleString('en-IN')} data`);
}

$(document).on('click', '#paginationLinks .page-link', function (e) {
    e.preventDefault();
    const page = $(this).data('page');
    if (page && page !== currentPage) {
        currentPage = page;
        loadInvoices(page);
    }
});

// Fetch and cache lead data by sales record id
function fetchLeadData(salesRecordId, callback) {
    if (!salesRecordId) return;
    if (leadDataCache[salesRecordId]) {
        callback && callback(leadDataCache[salesRecordId]);
        return;
    }
    $.ajax({
        url: `{{ route("payment-followup.lead", ":id") }}`.replace(':id', salesRecordId),
        type: 'GET',
        success: function(recordData) {
            leadDataCache[salesRecordId] = recordData;
            callback && callback(recordData);
        },
        error: function() {
            console.error('Error loading lead data');
            callback && callback(null);
        }
    });
}

// Change sales_record_id when product dropdown changes (for new invoice)
$('#invoice_products_dropdown').on('change', function() {
    const srId = $(this).find('option:selected').data('sales-record-id');
    if (srId) {
        $('#invoice_sales_record_id').val(srId);
        fetchLeadData(srId, function(data) {
            if (data) {
                populateInvoiceModal(data, false);
            }
        });
    }
});

// Load invoices on page load
$(document).ready(function () {
    // Preload default lead data if available
    if (defaultSalesRecordId) {
        fetchLeadData(defaultSalesRecordId, function(data) {
            if (data) {
                window.leadData = data;
            }
        });
    }
    
    loadInvoices();
});

// Handle Add Invoice button click
$('#addInvoiceBtn').on('click', function() {
    // Determine which sales record to use (selected product or default)
    const selectedSrId = $('#invoice_products_dropdown').find('option:selected').data('sales-record-id') || defaultSalesRecordId;
    const targetSrId = selectedSrId || defaultSalesRecordId;

    if (targetSrId) {
        fetchLeadData(targetSrId, function(recordData) {
            if (recordData) {
                populateInvoiceModal(recordData);
            } else if (window.leadData) {
                populateInvoiceModal(window.leadData);
            } else {
                alert('Unable to load lead data');
            }
        });
    } else if (window.leadData) {
        populateInvoiceModal(window.leadData);
    } else {
        alert('Unable to load lead data');
    }
});

// Function to populate invoice modal
function populateInvoiceModal(recordData, resetForm = true) {
    const recordId = recordData.id || $('#invoice_sales_record_id').val() || defaultSalesRecordId;
    
    // Reset form only if not in edit mode
    if (resetForm) {
        $('#addInvoiceForm')[0].reset();
    }
    
    // Populate lead details in modal
    $('#invoice_sales_record_id').val(recordId);
    // Set customer_id from recordData, sales record, or page customerId
    if (recordData.customer_id) {
        $('#invoice_customer_id').val(recordData.customer_id);
    } else if (recordData.directCustomer && recordData.directCustomer.id) {
        $('#invoice_customer_id').val(recordData.directCustomer.id);
    } else if (customerId) {
        $('#invoice_customer_id').val(customerId);
    }
    $('#invoice_prospect_name').val(recordData.prospectus?.prospectus_name || 'N/A');
    $('#invoice_lead_name').val(recordData.leads_name || '');
    $('#invoice_contact_person').val(recordData.contact_person || '');
    $('#invoice_contact_number').val(recordData.contact_number || '');
    $('#invoice_address').val(recordData.address || '');
    $('#invoice_state').val(recordData.state?.state_name || 'N/A');
    $('#invoice_city').val(recordData.city?.city_name || 'N/A');
    $('#invoice_email').val(recordData.email || '');
    $('#invoice_business_type').val(recordData.business_type?.business_name || 'N/A');
    
    // Populate all products from close won leads in dropdown
    const productsDropdown = $('#invoice_products_dropdown');
    productsDropdown.empty();
    
    if (recordData.all_products && recordData.all_products.length > 0) {
        productsDropdown.append('<option value="">Select Product</option>');
        recordData.all_products.forEach(function(product) {
            if (product && product.product_name) {
                const selectedAttr = product.sales_record_id == recordId ? 'selected' : '';
                productsDropdown.append(
                    `<option value="${product.id}" data-sales-record-id="${product.sales_record_id}" ${selectedAttr}>${product.product_name}</option>`
                );
            }
        });
        // Set hidden sales_record_id to selected option's sales_record_id (default to first if none selected)
        const $selected = productsDropdown.find('option:selected');
        if ($selected.length && $selected.data('sales-record-id')) {
            $('#invoice_sales_record_id').val($selected.data('sales-record-id'));
        } else {
            const $first = productsDropdown.find('option[data-sales-record-id]').first();
            if ($first.length) {
                $first.prop('selected', true);
                $('#invoice_sales_record_id').val($first.data('sales-record-id'));
            }
        }
    } else {
        productsDropdown.append('<option value="">No products found</option>');
        $('#invoice_sales_record_id').val(recordId);
    }
    
    // Show modal
    $('#addInvoiceModal').modal('show');
}

// Handle Edit Invoice button click
$(document).on('click', '.edit-invoice-btn', function() {
            const invoiceId = $(this).data('invoice-id');
    
    // Fetch invoice data
    $.ajax({
        url: `{{ route("invoices.get", ":id") }}`.replace(':id', invoiceId),
        type: 'GET',
        success: function(invoiceData) {
            // Set edit mode
            $('#invoice_id').val(invoiceId);
            $('#addInvoiceModalLabel').html('<i class="bi bi-pencil"></i> Edit Invoice');
            $('#invoiceSubmitBtn').text('Update Invoice');
            
            // Populate form with invoice data
            $('#invoice_number').val(invoiceData.invoice_number || '');
            $('#invoice_amount').val(invoiceData.amount || '');
            $('#invoice_due_date').val(invoiceData.due_date ? invoiceData.due_date.split('T')[0] : '');
            $('#invoice_notes').val(invoiceData.notes || '');
            $('#invoice_sales_record_id').val(invoiceData.sales_record_id || defaultSalesRecordId);
            $('#invoice_customer_id').val(invoiceData.customer_id || customerId);
            
            // Load and populate lead data for this invoice's sales record
            const srIdForInvoice = invoiceData.sales_record_id || defaultSalesRecordId;
            if (srIdForInvoice) {
                fetchLeadData(srIdForInvoice, function(recordData) {
                    if (recordData) {
                        populateInvoiceModal(recordData, false);
                        // Set product_id if invoice has one
                        if (invoiceData.product_id) {
                            $('#invoice_products_dropdown').val(invoiceData.product_id);
                            // Update sales_record_id based on selected product
                            const $selected = $('#invoice_products_dropdown').find('option:selected');
                            if ($selected.length && $selected.data('sales-record-id')) {
                                $('#invoice_sales_record_id').val($selected.data('sales-record-id'));
                            }
                        }
                    } else {
                        $('#addInvoiceModal').modal('show');
                    }
                });
            } else {
                // If no sales record, still show modal and set product if available
                if (invoiceData.product_id) {
                    $('#invoice_products_dropdown').val(invoiceData.product_id);
                }
                $('#addInvoiceModal').modal('show');
            }
        },
        error: function(xhr) {
            if (xhr.responseJSON && xhr.responseJSON.message) {
                alert('Error: ' + xhr.responseJSON.message);
            } else {
                alert('Error loading invoice data');
            }
        }
    });
});

// Handle invoice form submission
$('#addInvoiceForm').on('submit', function(e) {
    e.preventDefault();
    
    const invoiceId = $('#invoice_id').val();
    const isEdit = invoiceId && invoiceId !== '';
    
    const url = isEdit 
        ? `{{ route("invoices.update", ":id") }}`.replace(':id', invoiceId)
        : '{{ route("invoices.store") }}';
    
    const method = isEdit ? 'PUT' : 'POST';
    
    $.ajax({
        url: url,
        type: method,
        data: {
            _token: '{{ csrf_token() }}',
            _method: isEdit ? 'PUT' : 'POST',
            sales_record_id: $('#invoice_sales_record_id').val(),
            customer_id: $('#invoice_customer_id').val(),
            product_id: $('#invoice_products_dropdown').val(),
            invoice_number: $('#invoice_number').val(),
            amount: $('#invoice_amount').val(),
            due_date: $('#invoice_due_date').val(),
            notes: $('#invoice_notes').val()
        },
        success: function(response) {
            $('#addInvoiceModal').modal('hide');
            alert(isEdit ? 'Invoice updated successfully!' : 'Invoice added successfully!');
            loadInvoices(currentPage);
        },
        error: function(xhr) {
            if (xhr.responseJSON && xhr.responseJSON.message) {
                alert('Error: ' + xhr.responseJSON.message);
            } else {
                alert(isEdit ? 'Error updating invoice. Please try again.' : 'Error adding invoice. Please try again.');
            }
        }
    });
});

// Search functionality
function searchInvoices(page = 1) {
    if (!customerId) return;
    
    let search = $("#search").val();

    $.ajax({
        url: `{{ route("invoices.index") }}?customer_id=${customerId}&search=${encodeURIComponent(search)}&page=${page}`,
        type: 'GET',
        success: function (response) {
            let data = response.data;
            let html = '';

            if (data.length === 0) {
                html = '<tr><td colspan="10" class="text-center empty-state"><i class="bi bi-inbox"></i><p class="mt-2 mb-0">No invoices found.</p></td></tr>';
            } else {
                data.forEach(function (invoice) {
                    const statusClass = invoice.status || 'pending';
                    const statusBadge = `<span class="status-badge ${statusClass}">${(invoice.status || 'pending').charAt(0).toUpperCase() + (invoice.status || 'pending').slice(1)}</span>`;
                    
                    html += `
                        <tr>
                            <td>${invoice.invoice_number || 'N/A'}</td>
                            <td>${invoice.product_name || 'N/A'}</td>
                            <td>${formatCurrency(invoice.amount || 0)}</td>
                            <td>${formatCurrency(invoice.paid_amount || 0)}</td>
                            <td>${formatCurrency(invoice.remaining_amount || invoice.amount || 0)}</td>
                            <td>${formatDate(invoice.due_date)}</td>
                            <td>${statusBadge}</td>
                            <td>${invoice.notes || '-'}</td>
                            <td>${formatDate(invoice.created_at)}</td>
                            <td>
                                <div class="d-inline-flex align-items-center gap-1">
                                    <button class="btn-inv-edit edit-invoice-btn" data-invoice-id="${invoice.id}">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <a href="/invoice-followup/${invoice.id}" class="btn-inv-pay">
                                        <i class="bi bi-arrow-repeat"></i> Followup
                                    </a>
                                </div>
                            </td>
                        </tr>
                    `;
                });
            }

            $('#invoices_table tbody').html(html);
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
    searchInvoices(1); 
});

$(document).on('click', '#paginationsearchLinks .page-link', function (e) {
    e.preventDefault();
    let page = $(this).data('page');
    if (page) {
        searchInvoices(page);
    }
});

// Filter functionality
function loadFilteredInvoices(page = 1) {
    if (!customerId) return;
    
    $.ajax({
        url: `{{ route("invoices.index") }}?customer_id=${customerId}&status=${$('#invoice_status').val()}&page=${page}`,
        type: 'GET',
        success: function (response) {
            let data = response.data;
            let html = '';

            if (data.length === 0) {
                html = '<tr><td colspan="10" class="text-center empty-state"><i class="bi bi-inbox"></i><p class="mt-2 mb-0">No invoices found.</p></td></tr>';
            } else {
                data.forEach(function (invoice) {
                    const statusClass = invoice.status || 'pending';
                    const statusBadge = `<span class="status-badge ${statusClass}">${(invoice.status || 'pending').charAt(0).toUpperCase() + (invoice.status || 'pending').slice(1)}</span>`;
                    
                    html += `
                        <tr>
                            <td>${invoice.invoice_number || 'N/A'}</td>
                            <td>${invoice.product_name || 'N/A'}</td>
                            <td>${formatCurrency(invoice.amount || 0)}</td>
                            <td>${formatCurrency(invoice.paid_amount || 0)}</td>
                            <td>${formatCurrency(invoice.remaining_amount || invoice.amount || 0)}</td>
                            <td>${formatDate(invoice.due_date)}</td>
                            <td>${statusBadge}</td>
                            <td>${invoice.notes || '-'}</td>
                            <td>${formatDate(invoice.created_at)}</td>
                            <td>
                                <div class="d-inline-flex align-items-center gap-1">
                                    <button class="btn-inv-edit edit-invoice-btn" data-invoice-id="${invoice.id}">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <a href="/invoice-followup/${invoice.id}" class="btn-inv-pay">
                                        <i class="bi bi-arrow-repeat"></i> Followup
                                    </a>
                                </div>
                            </td>
                        </tr>
                    `;
                });
            }

            $('#invoices_table tbody').html(html);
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

$(document).on('change', '#invoice_status', function () {
    loadFilteredInvoices(1);
});

$(document).on('click', '#paginationfilterLinks .page-link', function (e) {
    e.preventDefault();
    let page = $(this).data('page');
    if (page) {
        loadFilteredInvoices(page);
    }
});

// Date filter functionality
function loadDateFilteredInvoices(from_date = '', to_date = '', page = 1) {
    if (!customerId) return;
    
    $.ajax({
        url: `{{ route("invoices.index") }}?customer_id=${customerId}&from_date=${from_date}&to_date=${to_date}&page=${page}`,
        type: 'GET',
        success: function (response) {
            let data = response.data;
            let html = '';

            if (data.length === 0) {
                html = '<tr><td colspan="10" class="text-center empty-state"><i class="bi bi-inbox"></i><p class="mt-2 mb-0">No invoices found.</p></td></tr>';
            } else {
                data.forEach(function (invoice) {
                    const statusClass = invoice.status || 'pending';
                    const statusBadge = `<span class="status-badge ${statusClass}">${(invoice.status || 'pending').charAt(0).toUpperCase() + (invoice.status || 'pending').slice(1)}</span>`;
                    
                    html += `
                        <tr>
                            <td>${invoice.invoice_number || 'N/A'}</td>
                            <td>${invoice.product_name || 'N/A'}</td>
                            <td>${formatCurrency(invoice.amount || 0)}</td>
                            <td>${formatCurrency(invoice.paid_amount || 0)}</td>
                            <td>${formatCurrency(invoice.remaining_amount || invoice.amount || 0)}</td>
                            <td>${formatDate(invoice.due_date)}</td>
                            <td>${statusBadge}</td>
                            <td>${invoice.notes || '-'}</td>
                            <td>${formatDate(invoice.created_at)}</td>
                            <td>
                                <div class="d-inline-flex align-items-center gap-1">
                                    <button class="btn-inv-edit edit-invoice-btn" data-invoice-id="${invoice.id}">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <a href="/invoice-followup/${invoice.id}" class="btn-inv-pay">
                                        <i class="bi bi-arrow-repeat"></i> Followup
                                    </a>
                                </div>
                            </td>
                        </tr>
                    `;
                });
            }

            $('#invoices_table tbody').html(html);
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
    loadDateFilteredInvoices(from_date, to_date, 1);
});

$(document).on('click', '#paginationdateLinks .page-link', function (e) {
    e.preventDefault();
    let page = $(this).data('page');
    let from_date = $('#from_date').val();
    let to_date = $('#to_date').val();
    if (page) {
        loadDateFilteredInvoices(from_date, to_date, page);
    }
});

// Handle Pay Lumpsum button click
$('#payLumpsumBtn').on('click', function() {
    $('#lumpsum_customer_id').val(customerId);
    $('#payLumpsumForm')[0].reset();
    $('#lumpsum_customer_id').val(customerId);
    // Set default payment date to today
    const today = new Date().toISOString().split('T')[0];
    $('#lumpsum_payment_date').val(today);
    $('#lumpsum_invoice_preview').hide();
    $('#payLumpsumModal').modal('show');
});

// Preview payment distribution when amount changes
$('#lumpsum_amount').on('input', function() {
    const amount = parseFloat($(this).val());
    const customerIdVal = $('#lumpsum_customer_id').val();
    
    if (amount > 0 && customerIdVal) {
        // Fetch invoices for preview
        $.ajax({
            url: `{{ route("invoices.index") }}?customer_id=${customerIdVal}&per_page=1000`,
            type: 'GET',
            success: function(response) {
                if (response.data && response.data.length > 0) {
                    // Sort invoices by created_at (oldest first) - same as backend
                    const sortedInvoices = response.data.sort(function(a, b) {
                        const dateA = new Date(a.created_at);
                        const dateB = new Date(b.created_at);
                        if (dateA.getTime() !== dateB.getTime()) {
                            return dateA - dateB; // Sort by date ascending
                        }
                        // If dates are same, sort by id ascending
                        return (a.id || 0) - (b.id || 0);
                    });
                    
                    let remainingAmount = amount;
                    let previewHtml = '<table class="table table-sm" style="font-size: 0.85rem;"><thead><tr><th>Invoice No.</th><th>Invoice Amount</th><th>Already Paid</th><th>Remaining</th><th>Payment</th></tr></thead><tbody>';
                    
                    sortedInvoices.forEach(function(invoice) {
                        const invoiceAmount = parseFloat(invoice.amount || 0);
                        const paidAmount = parseFloat(invoice.paid_amount || 0);
                        const remaining = invoiceAmount - paidAmount;
                        
                        let paymentAmount = 0;
                        if (remainingAmount > 0 && remaining > 0) {
                            paymentAmount = Math.min(remainingAmount, remaining);
                            remainingAmount -= paymentAmount;
                        }
                        
                        previewHtml += `<tr>
                            <td>${invoice.invoice_number || 'N/A'}</td>
                            <td>${formatCurrency(invoiceAmount)}</td>
                            <td>${formatCurrency(paidAmount)}</td>
                            <td>${formatCurrency(remaining)}</td>
                            <td><strong>${formatCurrency(paymentAmount)}</strong></td>
                        </tr>`;
                    });
                    
                    previewHtml += '</tbody></table>';
                    
                    if (remainingAmount > 0) {
                        previewHtml += `<div class="alert alert-warning mt-2" style="font-size: 0.85rem; padding: 0.5rem;">Excess amount: ${formatCurrency(remainingAmount)}</div>`;
                    }
                    
                    $('#lumpsum_preview_content').html(previewHtml);
                    $('#lumpsum_invoice_preview').show();
                } else {
                    $('#lumpsum_invoice_preview').hide();
                }
            },
            error: function() {
                $('#lumpsum_invoice_preview').hide();
            }
        });
    } else {
        $('#lumpsum_invoice_preview').hide();
    }
});

// Handle lumpsum payment form submission
$('#payLumpsumForm').on('submit', function(e) {
    e.preventDefault();
    
    const customerIdVal = $('#lumpsum_customer_id').val();
    const amount = parseFloat($('#lumpsum_amount').val());
    
    if (!customerIdVal || !amount || amount <= 0) {
        alert('Please enter a valid lumpsum amount');
        return;
    }
    
    $.ajax({
        url: '{{ route("payment-followup.pay-lumpsum") }}',
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            customer_id: customerIdVal,
            amount: amount,
            payment_date: $('#lumpsum_payment_date').val(),
            next_followup_date: $('#lumpsum_next_followup_date').val() || null,
            notes: $('#lumpsum_notes').val() || ''
        },
        success: function(response) {
            $('#payLumpsumModal').modal('hide');
            alert(response.message || 'Lumpsum payment processed successfully!');
            // Reload the invoices table to show updated data
            loadInvoices(currentPage);
        },
        error: function(xhr) {
            if (xhr.responseJSON && xhr.responseJSON.message) {
                alert('Error: ' + xhr.responseJSON.message);
            } else {
                alert('Error processing lumpsum payment. Please try again.');
            }
        }
    });
});


</script>
@endpush

