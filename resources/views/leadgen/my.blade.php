@extends('layouts.app')

@section('title', 'My Gen Leads')
@section('page_title', 'My Gen Leads')

@push('styles')
<style>
  .remark-link {
    color: #1D74F9;
    text-decoration: none;
    font-weight: 600;
  }
  .remark-link:hover {
    color: #1558C4;
    text-decoration: underline;
  }

  .blur-active {
    filter: blur(4px);
    pointer-events: none;
  }

  #addLeadModal .modal-header,
  #addProspectusModal .modal-header {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important;
    color: #FFFFFF;
    border-bottom: none;
    padding: 0.75rem 1.25rem;
  }

  .lg-pill-owner {
    display: inline-flex;
    align-items: center;
    padding: 3px 9px;
    border-radius: 999px;
    background: #EEF4FF;
    border: 1px solid #D5E3FF;
    color: #1D74F9;
    font-size: 11.5px;
    font-weight: 600;
    white-space: nowrap;
  }

  .lg-pill-date {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 9px;
    border-radius: 999px;
    background: #FFFBEB;
    border: 1px solid #FDE68A;
    color: #B45309;
    font-size: 11.5px;
    font-weight: 600;
    white-space: nowrap;
  }

  .lg-pill-status {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 999px;
    background: #F5F3FF;
    border: 1px solid #E4DDFF;
    color: #6D28D9;
    font-size: 11.5px;
    font-weight: 600;
    white-space: nowrap;
  }
</style>
@endpush

@section('content')
<div class="container-fluid px-2">
  <!-- Summary Cards -->
  <div class="summary-cards">
    <div class="sc">
      <div class="sc-top">
        <span class="sc-label">Today's Followups</span>
        <span class="sc-icon c-amber"><i class="bi bi-telephone"></i></span>
      </div>
      <div class="sc-val" id="todayFollowups">0</div>
      <div class="sc-foot">
        <span class="sc-pill p-amber">Scheduled</span>
        <a href="{{ route('todayfollowupstable') }}" class="sc-arrow" aria-label="View Today's Followups">&rarr;</a>
      </div>
    </div>

    <div class="sc">
      <div class="sc-top">
        <span class="sc-label">Under Process</span>
        <span class="sc-icon c-emerald"><i class="bi bi-activity"></i></span>
      </div>
      <div class="sc-val" id="underProcess">0</div>
      <div class="sc-foot">
        <span class="sc-pill p-emerald">In Pipeline</span>
        <a href="{{ route('underprocesstable') }}" class="sc-arrow" aria-label="View Under Process">&rarr;</a>
      </div>
    </div>

    <div class="sc">
      <div class="sc-top">
        <span class="sc-label">Today Completed</span>
        <span class="sc-icon c-blue"><i class="bi bi-check-circle"></i></span>
      </div>
      <div class="sc-val" id="todayCompleted">0</div>
      <div class="sc-foot">
        <span class="sc-pill p-blue">Done Today</span>
        <a href="{{ route('todaycompletedtable') }}" class="sc-arrow" aria-label="View Today Completed">&rarr;</a>
      </div>
    </div>

    <div class="sc">
      <div class="sc-top">
        <span class="sc-label">Today Pending</span>
        <span class="sc-icon c-violet"><i class="bi bi-calendar-event"></i></span>
      </div>
      <div class="sc-val" id="todayPending">0</div>
      <div class="sc-foot">
        <span class="sc-pill p-violet">Action Due</span>
        <a href="{{ route('todaypendingtable') }}" class="sc-arrow" aria-label="View Today Pending">&rarr;</a>
      </div>
    </div>

    <div class="sc">
      <div class="sc-top">
        <span class="sc-label">Today New</span>
        <span class="sc-icon c-rose"><i class="bi bi-person-plus"></i></span>
      </div>
      <div class="sc-val" id="todayNew">0</div>
      <div class="sc-foot">
        <span class="sc-pill p-rose">Fresh</span>
        <a href="{{ route('todaynewtable') }}" class="sc-arrow" aria-label="View Today New">&rarr;</a>
      </div>
    </div>
  </div>

  <!-- Status Cards Dock -->
  <div class="status-cards" id="statusCardsContainer"></div>

  <!-- Inline Toolbar: Title + Search + Filter Toggle + Add Gen Lead -->
  <div class="lms-toolbar-row">
    <div class="d-flex align-items-center gap-2" style="white-space: nowrap;">
      <span class="fw-bold" style="font-size: 14px; color: #1D1E20;">My Gen Leads</span>
    </div>
    <div class="table-search-field" style="min-width: 220px;">
      <i class="bi bi-search"></i>
      <input type="text" id="search" placeholder="Search generated leads..." />
    </div>
    <div class="lms-toolbar-actions">
      <button type="button" class="lms-btn-outline" data-lms-filter-toggle="#leadgenFilterCollapse">
        <i class="bi bi-sliders"></i>
        <span>Filters</span>
        <span class="lms-filter-badge d-none">0</span>
      </button>
      <button type="button" class="table-search-btn" id="addBtn" data-bs-toggle="modal" data-bs-target="#addLeadModal">
        <i class="bi bi-plus-lg me-1"></i> Add Gen Lead
      </button>
    </div>
  </div>

  <!-- Collapsible Filter Drawer -->
  <div class="lms-filter-collapse" id="leadgenFilterCollapse">
    <div class="filterBox">
      <div class="filter-group">
        <label class="form-label-modern" for="sales_status"><i class="bi bi-tag"></i> Status</label>
        <select id="sales_status" class="form-control form-control-modern"><option value="">Select</option></select>
      </div>
      <div class="filter-group">
        <label class="form-label-modern" for="state"><i class="bi bi-geo-alt"></i> State</label>
        <select id="state" class="form-control form-control-modern"><option value="">Select</option></select>
      </div>
      <div class="filter-group">
        <label class="form-label-modern" for="city"><i class="bi bi-building"></i> City</label>
        <select id="city" class="form-control form-control-modern"><option value="">Select</option></select>
      </div>
      <div class="filter-group">
        <label class="form-label-modern" for="business_type"><i class="bi bi-briefcase"></i> Business Type</label>
        <select id="business_type" class="form-control form-control-modern"><option value="">Select</option></select>
      </div>
      <div class="filter-group">
        <label class="form-label-modern" for="lead_source"><i class="bi bi-funnel"></i> Lead Source</label>
        <select id="lead_source" class="form-control form-control-modern"><option value="">Select</option></select>
      </div>
      <div class="filter-group">
        <label class="form-label-modern" for="product_type"><i class="bi bi-box-seam"></i> Product</label>
        <select id="product_type" class="form-control form-control-modern"><option value="">Select</option></select>
      </div>
    </div>
  </div>

  <div class="modern-card data-table-card">
    <div class="modern-card-body">
      <div class="table-responsive">
        <table class="table custom-table" id="sales_table">
          <thead>
            <tr>
              <th>Status</th><th>Assigned To</th><th>Prospect</th><th>Lead</th><th>Contact Person</th><th>Contact No.</th><th>Remark</th><th>Next Follow</th><th>Address</th><th>State</th><th>City</th><th>Email</th><th>Business</th><th>Source</th><th>Product</th><th>Ticket</th>
            </tr>
          </thead>
          <tbody><tr><td colspan="16" class="loading-state"><i class="bi bi-arrow-repeat"></i> Loading...</td></tr></tbody>
        </table>
      </div>
    </div>

    <div class="lms-table-foot">
      <div class="table-range-meta" id="leadgenRangeInfo">Showing 0-0 from 0 data</div>
      <ul class="pagination mb-0" id="paginationLinks"></ul>
    </div>
  </div>
</div>

@include('partials.remarks-modal')

<!-- Add Lead Modal (Compact 3-Column Layout) -->
<div class="modal fade" id="addLeadModal" tabindex="-1" aria-labelledby="addLeadModalLabel" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content blur-target">
      <div class="modal-header">
        <h5 class="modal-title fw-bold d-flex align-items-center gap-2" id="addLeadModalLabel" style="font-size: 15px;">
          <i class="bi bi-person-plus-fill"></i> Add New Generated Lead
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-3">
        <form id="addLeadForm">
          <div class="row g-2">
            <!-- Row 1 -->
            <div class="col-md-4">
              <label for="add_lead_prospectus" class="form-label-modern">Prospect <span class="text-danger">*</span></label>
              <div class="d-flex align-items-center gap-2">
                <div class="flex-grow-1" style="min-width: 0;">
                  <select id="add_lead_prospectus" class="form-select-modern" required><option value="">Select Prospect</option></select>
                </div>
                <button type="button" class="btn d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; border-radius: 10px; background: #EEF4FF; border: 1px solid #D5E3FF; color: #1D74F9;" onclick="openProspectusModal()" title="Add New Prospect"><i class="bi bi-plus-lg"></i></button>
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern" for="add_lead_leadsName">Lead Name</label>
              <input type="text" id="add_lead_leadsName" class="form-control-modern" placeholder="Enter Lead Name">
            </div>
            <div class="col-md-4">
              <label class="form-label-modern" for="add_lead_contactPerson">Contact Person</label>
              <input type="text" id="add_lead_contactPerson" class="form-control-modern" placeholder="Enter Contact Person">
            </div>

            <!-- Row 2 -->
            <div class="col-md-4">
              <label class="form-label-modern" for="add_lead_contactNumber">Contact Number</label>
              <input type="text" id="add_lead_contactNumber" class="form-control-modern" placeholder="Enter Contact Number">
            </div>
            <div class="col-md-4">
              <label class="form-label-modern" for="add_lead_email">Email ID</label>
              <input type="email" id="add_lead_email" class="form-control-modern" placeholder="Enter Email ID">
            </div>
            <div class="col-md-4">
              <label class="form-label-modern" for="add_lead_website_link">Website</label>
              <input type="url" id="add_lead_website_link" class="form-control-modern" placeholder="Enter Website URL">
            </div>

            <!-- Row 3 -->
            <div class="col-md-4">
              <label class="form-label-modern" for="add_lead_address">Address</label>
              <input type="text" id="add_lead_address" class="form-control-modern" placeholder="Enter Address">
            </div>
            <div class="col-md-4">
              <label class="form-label-modern" for="add_lead_state">State</label>
              <select id="add_lead_state" class="form-select-modern"><option value="">Select State</option></select>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern" for="add_lead_city">City</label>
              <select id="add_lead_city" class="form-select-modern"><option value="">Select City</option></select>
            </div>

            <!-- Row 4 -->
            <div class="col-md-4">
              <label class="form-label-modern" for="add_lead_business_type">Business Type</label>
              <select id="add_lead_business_type" class="form-select-modern"><option value="">Loading...</option></select>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern" for="add_lead_lead_source">Lead Sources</label>
              <select id="add_lead_lead_source" class="form-select-modern"><option value="">Loading...</option></select>
            </div>
            <div class="col-md-4">
              <label class="form-label-modern" for="add_lead_product_type">Product Type</label>
              <select id="add_lead_product_type" class="form-select-modern"><option value="">Loading...</option></select>
            </div>

            <!-- Row 5 -->
            <div class="col-md-3">
              <label class="form-label-modern" for="add_lead_sales_status">Status <span class="text-danger">*</span></label>
              <select id="add_lead_sales_status" class="form-select-modern" required><option value="">Loading...</option></select>
            </div>
            <div class="col-md-3">
              <label class="form-label-modern" for="add_lead_next_follow_up">Next Follow-up Date <span class="text-danger">*</span></label>
              <input type="date" id="add_lead_next_follow_up" class="form-control-modern" required>
            </div>
            <div class="col-md-3">
              <label class="form-label-modern" for="add_lead_assign_to">Assign to <span class="text-danger">*</span></label>
              <select id="add_lead_assign_to" class="form-select-modern" required><option value="">Select User</option></select>
            </div>
            <div class="col-md-3">
              <label class="form-label-modern" for="add_lead_remark">Remark <span class="text-danger">*</span></label>
              <input type="text" id="add_lead_remark" class="form-control-modern" placeholder="Enter Remark" required>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer px-3 py-2">
        <button type="button" class="btn btn-light border" style="border-radius: 10px; font-weight: 600; font-size: 13px; height: 36px; padding: 0 16px;" data-bs-dismiss="modal">Cancel</button>
        <button type="button" onclick="submitLead(event)" class="btn btn-modern-primary" style="height: 36px; padding: 0 20px;"><i class="bi bi-check-lg me-1"></i> Submit Lead</button>
      </div>
    </div>
  </div>
</div>

<!-- Add Prospectus Modal -->
<div class="modal fade" id="addProspectusModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold d-flex align-items-center gap-2" style="font-size: 15px;">
          <i class="bi bi-building-add"></i> Add New Prospect
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-3">
        <form id="addProspectusForm">
          <div class="row g-2">
            <div class="col-md-4"><label class="form-label-modern">Prospect Name <span class="text-danger">*</span></label><input type="text" id="modalnewProspectusName" class="form-control-modern" placeholder="Prospect Name" required></div>
            <div class="col-md-4"><label class="form-label-modern">Contact Person</label><input type="text" id="modal_contact_person" class="form-control-modern" placeholder="Contact Person"></div>
            <div class="col-md-4"><label class="form-label-modern">Contact Number</label><input type="text" id="modal_contact_number" class="form-control-modern" placeholder="Contact Number"></div>
            <div class="col-md-4"><label class="form-label-modern">Email</label><input type="email" id="modal_email" class="form-control-modern" placeholder="Email Address"></div>
            <div class="col-md-4"><label class="form-label-modern">Website</label><input type="url" id="modal_website_link" class="form-control-modern" placeholder="Website URL"></div>
            <div class="col-md-4"><label class="form-label-modern">Business Type</label><select id="modal_business_type" class="form-select-modern"><option value="">Loading...</option></select></div>
            <div class="col-md-4"><label class="form-label-modern">State</label><select id="modal_state" class="form-select-modern"><option value="">Select State</option></select></div>
            <div class="col-md-4"><label class="form-label-modern">City</label><select id="modal_city" class="form-select-modern"><option value="">Select City</option></select></div>
            <div class="col-md-4"><label class="form-label-modern">Address</label><input type="text" id="modal_address" class="form-control-modern" placeholder="Enter Address"></div>
          </div>
        </form>
      </div>
      <div class="modal-footer px-3 py-2">
        <button type="button" class="btn btn-light border" style="border-radius: 10px; font-weight: 600; font-size: 13px; height: 36px; padding: 0 16px;" data-bs-dismiss="modal">Cancel</button>
        <button type="button" onclick="submitProspect(event)" class="btn btn-modern-primary" style="height: 36px; padding: 0 20px;"><i class="bi bi-check-lg me-1"></i> Save Prospect</button>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
let currentPage = 1;

function formatDateOnly(value) {
    if (!value) return 'N/A';
    const d = new Date(value);
    return isNaN(d.getTime()) ? value : d.toISOString().split('T')[0];
}

function buildSimplePagination($container, current, last) {
    $container.empty();
    $container.append(`<li class="page-item ${current === 1 ? 'disabled' : ''}"><a class="page-link" href="#" data-page="${Math.max(1, current - 1)}">Prev</a></li>`);
    $container.append(`<li class="page-item active"><span class="page-link">${current} / ${last}</span></li>`);
    $container.append(`<li class="page-item ${current === last ? 'disabled' : ''}"><a class="page-link" href="#" data-page="${Math.min(last, current + 1)}">Next</a></li>`);
}

function loadSummaryStats() {
    $.get('{{ route("leadgen.my.summary-stats") }}', d => {
        $('#todayFollowups').text(d.today_followups); $('#underProcess').text(d.under_process); $('#todayCompleted').text(d.today_completed); $('#todayPending').text(d.today_pending); $('#todayNew').text(d.today_new);
    });
}

function loadStatusCounts() {
    $.get('{{ route("leadgen.my.status-counts") }}', data => {
        const $c = $('#statusCardsContainer').empty();
        data.forEach(s => { if(s.count > 0) $c.append(`<div class="status-card"><div class="status-card-label">${s.status_name}</div><div class="status-card-value">${s.count}</div></div>`); });
    });
}

function loadGenLeads(page = 1) {
    const filters = {
        _token: '{{ csrf_token() }}', status_id: $('#sales_status').val(), city_id: $('#city').val(), state_id: $('#state').val(), business_type_id: $('#business_type').val(), lead_source_id: $('#lead_source').val(), products_id: $('#product_type').val(), search: $('#search').val(), per_page: 10
    };
    $.post('{{ route("leadgen.my.filter") }}?page=' + page, filters, d => {
        let h = '';
        if (d.data.length === 0) h = '<tr><td colspan="16" class="text-center">No leads found.</td></tr>';
        else d.data.forEach(r => {
            let rem = '-'; 
            if (r.latest_remark) {
                const fullRemark = r.latest_remark.remark || '';
                rem = `<a href="javascript:void(0)" class="remark-link" onclick="showRemarksModal(${r.id})" title="${fullRemark.replace(/"/g, '&quot;')}">${fullRemark}</a>`;
            }
            h += `<tr><td><span class="lg-pill-status">${r.status?.status_name ?? '-'}</span></td><td><span class="lg-pill-owner">${r.user?.name ?? 'Not Assigned'}</span></td><td>${r.prospectus?.prospectus_name ?? ''}</td><td>${r.leads_name ?? ''}</td><td>${r.contact_person ?? ''}</td><td>${r.contact_number ?? ''}</td><td>${rem}</td><td><span class="lg-pill-date"><i class="bi bi-calendar2"></i> ${formatDateOnly(r.next_follow_up_date)}</span></td><td>${r.address ?? ''}</td><td>${r.state?.state_name ?? ''}</td><td>${r.city?.city_name ?? ''}</td><td>${r.email ?? ''}</td><td>${r.business_type?.business_name ?? ''}</td><td>${r.lead_source?.source_name ?? ''}</td><td>${r.product?.product_name ?? ''}</td><td>${r.ticket_value ?? 0}</td></tr>`;
        });
        $('#sales_table tbody').html(h);
        buildSimplePagination($('#paginationLinks'), d.current_page, d.last_page);
        $('#leadgenRangeInfo').text(`Showing ${d.from || 0}-${d.to || 0} from ${d.total} data`);
    });
}

function submitLead(e) {
    e.preventDefault();
    if(!$('#add_lead_assign_to').val()) { alert('Please select a user to assign the lead to.'); return; }
    const data = { _token: '{{ csrf_token() }}', prospectus_id: $('#add_lead_prospectus').val(), leads_name: $('#add_lead_leadsName').val(), contact_person: $('#add_lead_contactPerson').val(), contact_number: $('#add_lead_contactNumber').val(), status_id: $('#add_lead_sales_status').val(), address: $('#add_lead_address').val(), state_id: $('#add_lead_state').val(), city_id: $('#add_lead_city').val(), email: $('#add_lead_email').val(), website_link: $('#add_lead_website_link').val(), next_follow_up_date: $('#add_lead_next_follow_up').val(), business_type_id: $('#add_lead_business_type').val(), remark: $('#add_lead_remark').val(), lead_source_id: $('#add_lead_lead_source').val(), products_id: $('#add_lead_product_type').val(), user_id: $('#add_lead_assign_to').val() };
    $.post('/savelead', data).done(() => { 
        $('#addLeadModal').modal('hide'); 
        $('#addLeadForm')[0].reset(); 
        $('#search_prospect_input').val('');
        $('#clear_prospect_search').hide();
        populateProspectDropdown(addLeadProspectsList);
        loadGenLeads(); 
        loadSummaryStats(); 
        loadStatusCounts(); 
    }).fail(() => alert('Failed to save lead'));
}

function openProspectusModal() { $('.blur-target').addClass('blur-active'); $('#addProspectusModal').modal('show'); }
$('#addProspectusModal').on('hidden.bs.modal', () => $('.blur-target').removeClass('blur-active'));

function submitProspect(e) {
    e.preventDefault();
    const data = { _token: '{{ csrf_token() }}', prospectus_name: $('#modalnewProspectusName').val(), contact_person: $('#modal_contact_person').val(), contact_number: $('#modal_contact_number').val(), address: $('#modal_address').val(), state_id: $('#modal_state').val(), city_id: $('#modal_city').val(), email: $('#modal_email').val(), website_link: $('#modal_website_link').val(), business_type_id: $('#modal_business_type').val() };
    $.post('/prospectus', data).done(() => { $('#addProspectusModal').modal('hide'); $('#addProspectusForm')[0].reset(); fetchProspectuses(); }).fail(() => alert('Failed to save prospectus'));
}

let addLeadProspectsList = [];

function populateProspectDropdown(list, selectedVal = null, placeholder = 'Select Prospect') {
    let opts = `<option value="">${placeholder}</option>`;
    let currentVal = selectedVal !== null ? selectedVal : $('#add_lead_prospectus').val();
    let hasSelected = false;
    (list || []).forEach(p => {
        let isSelected = (currentVal && currentVal == p.id) ? 'selected' : '';
        if (isSelected) hasSelected = true;
        opts += `<option value="${p.id}" ${isSelected}>${p.prospectus_name}</option>`;
    });
    $('#add_lead_prospectus').html(opts);
    if (selectedVal) {
        $('#add_lead_prospectus').val(selectedVal);
    } else if (currentVal && hasSelected) {
        $('#add_lead_prospectus').val(currentVal);
    }
}

function filterAddLeadProspects(q) {
    if (!q) {
        populateProspectDropdown(addLeadProspectsList);
        return;
    }
    let filtered = addLeadProspectsList.filter(function(p) {
        let name = (p.prospectus_name || '').toLowerCase();
        let person = (p.contact_person || '').toLowerCase();
        let phone = (p.contact_number || '').toLowerCase();
        let email = (p.email || '').toLowerCase();
        return name.includes(q) || person.includes(q) || phone.includes(q) || email.includes(q);
    });

    if (filtered.length === 0) {
        populateProspectDropdown([], null, `No match for "${q}"`);
    } else if (filtered.length === 1) {
        populateProspectDropdown(filtered, filtered[0].id);
        $('#add_lead_prospectus').val(filtered[0].id).trigger('change');
    } else {
        populateProspectDropdown(filtered, null, `Select Prospect (${filtered.length} found)`);
    }
}

function fetchProspectuses() {
    $.get('{{ route("getProspectus") }}', data => {
        addLeadProspectsList = data || [];
        populateProspectDropdown(addLeadProspectsList);
    });
}

$(document).ready(() => {
    loadSummaryStats(); loadStatusCounts();
    loadGenLeads();
    
    $.get('{{ route("leadgen.my.team-members") }}', d => { 
        let uo = '<option value="">Select User</option>';
        d.forEach(u => uo += `<option value="${u.id}">${u.name}</option>`);
        $('#add_lead_assign_to').html(uo);
    });
    
    // Prospect Search box input & clear events
    $(document).on('input', '#search_prospect_input', function() {
        let raw = $(this).val();
        if (raw.length > 0) {
            $('#clear_prospect_search').show();
        } else {
            $('#clear_prospect_search').hide();
        }
        filterAddLeadProspects(raw.toLowerCase().trim());
    });

    $(document).on('click', '#clear_prospect_search', function() {
        $('#search_prospect_input').val('');
        $(this).hide();
        filterAddLeadProspects('');
        $('#search_prospect_input').focus();
    });

    // Press Enter to pick first match immediately
    $(document).on('keydown', '#search_prospect_input', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            let q = $(this).val().toLowerCase().trim();
            if (!q) return;
            let filtered = addLeadProspectsList.filter(function(p) {
                let name = (p.prospectus_name || '').toLowerCase();
                let person = (p.contact_person || '').toLowerCase();
                let phone = (p.contact_number || '').toLowerCase();
                let email = (p.email || '').toLowerCase();
                return name.includes(q) || person.includes(q) || phone.includes(q) || email.includes(q);
            });
            if (filtered.length > 0) {
                populateProspectDropdown(filtered, filtered[0].id);
                $('#add_lead_prospectus').val(filtered[0].id).trigger('change');
            }
        }
    });

    // Reset search on modal close
    $('#addLeadModal').on('hidden.bs.modal', function () {
        $('#search_prospect_input').val('');
        $('#clear_prospect_search').hide();
        populateProspectDropdown(addLeadProspectsList);
    });

    $(document).on('change', '#sales_status, #city, #state, #business_type, #lead_source, #product_type', () => loadGenLeads(1));
    $('#search').on('keyup', () => loadGenLeads(1));
    $(document).on('click', '#paginationLinks .page-link', function(e) { e.preventDefault(); loadGenLeads($(this).data('page')); });

    // Prospectus Auto-fill
    $(document).on('change', '#add_lead_prospectus', function() {
        let id = $(this).val();
        if(id) {
            $.get('/fillprospectus/' + id, function(data) {
                $('#add_lead_contactPerson').val(data.contact_person);
                $('#add_lead_contactNumber').val(data.contact_number);
                $('#add_lead_address').val(data.address);
                $('#add_lead_leadsName').val(data.prospectus_name);
                $('#add_lead_email').val(data.email);
                $('#add_lead_website_link').val(data.website_link);
                $('#add_lead_business_type').val(data.business_type_id);
                $('#add_lead_state').val(data.state_id).trigger('change');
                setTimeout(() => $('#add_lead_city').val(data.city_id), 500); 
            });
        }
    });

    // Handle state change for cities in Add Lead modal
    $(document).on('change', '#add_lead_state', function() {
        $.get(`/city/${$(this).val()}`, d => {
            let h = '<option value="">Select City</option>';
            Object.entries(d).forEach(([id, n]) => h += `<option value="${id}">${n}</option>`);
            $('#add_lead_city').html(h);
        });
    });

    // Populate selects
    $.get("{{ route('getStatuses') }}", d => { 
        let h = '<option value="">Select Status</option>'; d.forEach(s => h += `<option value="${s.id}">${s.status_name}</option>`);
        $('#sales_status, #add_lead_sales_status').html(h);
    });
    $.get("{{ route('state') }}", d => {
        let h = '<option value="">Select State</option>'; Object.entries(d).forEach(([id, n]) => h += `<option value="${id}">${n}</option>`);
        $('#state, #modal_state, #add_lead_state').html(h);
    });
    $.get("{{ route('getbusiness') }}", d => {
        let h = '<option value="">Select Business</option>'; d.forEach(b => h += `<option value="${b.id}">${b.business_name}</option>`);
        $('#business_type, #add_lead_business_type, #modal_business_type').html(h);
    });
    $.get("{{ route('getsource') }}", d => {
        let h = '<option value="">Select Source</option>'; d.forEach(s => h += `<option value="${s.id}">${s.source_name}</option>`);
        $('#lead_source, #add_lead_lead_source').html(h);
    });
    $.get("{{ route('getproduct') }}", d => {
        let h = '<option value="">Select Product</option>'; d.forEach(p => h += `<option value="${p.id}">${p.product_name}</option>`);
        $('#product_type, #add_lead_product_type').html(h);
    });
    fetchProspectuses();

    $('#state').on('change', function() {
        $.get(`/city/${$(this).val()}`, d => {
            let h = '<option value="">Select City</option>'; Object.entries(d).forEach(([id, n]) => h += `<option value="${id}">${n}</option>`);
            $('#city').html(h);
        });
    });
    
    $('#modal_state').on('change', function() {
        $.get(`/city/${$(this).val()}`, d => {
            let h = '<option value="">Select City</option>'; Object.entries(d).forEach(([id, n]) => h += `<option value="${id}">${n}</option>`);
            $('#modal_city').html(h);
        });
    });
});
</script>
@endpush
