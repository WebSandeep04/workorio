@extends('layouts.app')

@section('title', 'Sales Product')
@section('page_title', 'Sales Product')

@section('content')
<div class="container-fluid px-2 py-2 remark-page">
  <div class="row g-3 align-items-stretch">
    <!-- Lead Details -->
    <div class="col-md-4 d-flex">
      <div class="card ui-card w-100 h-100">
        <div class="card-header ui-header">
          <i class="bi bi-person-badge me-1"></i> Lead Details
        </div>
        @if($record)
        @php $first = $record; @endphp
        <div class="card-body p-3 small">
          <div class="d-flex flex-column gap-2">
            <div class="row g-2">
              <div class="col-4 text-muted fw-semibold text-nowrap">Lead:</div>
              <div class="col-8 fw-bold" style="color: #1D1E20;">{{ $first->leads_name ?? '--' }}</div>
            </div>
            <div class="row g-2">
              <div class="col-4 text-muted fw-semibold text-nowrap">Contact Person:</div>
              <div class="col-8 fw-bold" style="color: #1D1E20;">{{ $first->contact_person ?? '--' }}</div>
            </div>
            <div class="row g-2">
              <div class="col-4 text-muted fw-semibold text-nowrap">Contact No:</div>
              <div class="col-8 fw-bold" style="color: #1D1E20;">{{ $first->contact_number ?? '--' }}</div>
            </div>
            <div class="row g-2">
              <div class="col-4 text-muted fw-semibold text-nowrap">Email:</div>
              <div class="col-8 fw-bold" style="color: #1D1E20; overflow-wrap: anywhere;">{{ $first->email ?? '--' }}</div>
            </div>
            <div class="row g-2">
              <div class="col-4 text-muted fw-semibold text-nowrap">State:</div>
              <div class="col-8 fw-bold" style="color: #1D1E20;">{{ $first->state->state_name ?? '--' }}</div>
            </div>
            <div class="row g-2">
              <div class="col-4 text-muted fw-semibold text-nowrap">City:</div>
              <div class="col-8 fw-bold" style="color: #1D1E20;">{{ $first->city->city_name ?? '--' }}</div>
            </div>
            <div class="row g-2">
              <div class="col-4 text-muted fw-semibold text-nowrap">Product:</div>
              <div class="col-8 fw-bold" style="color: #1D1E20;">{{ $first->product->product_name ?? '--' }}</div>
            </div>
            <div class="row g-2">
              <div class="col-4 text-muted fw-semibold text-nowrap">Business Type:</div>
              <div class="col-8 fw-bold" style="color: #1D1E20;">{{ $first->businessType->business_name ?? '--' }}</div>
            </div>
          </div>

          <div id="latestQuoteBox" class="lq-box lq-inline mt-3" style="display:none;">
            <span class="lq-label me-1">Latest Quote</span>
            <span id="lq_version" class="badge rounded-pill bg-primary-subtle text-primary border border-primary me-1">v-</span>
            <a id="lq_link" href="#" target="_blank" class="btn btn-icon btn-primary" title="Open">
              <i class="bi bi-box-arrow-up-right"></i>
            </a>
            <a id="lq_rev" href="{{ route('quotation') }}" class="btn btn-icon btn-yellow ms-1" title="Revise">
              <i class="bi bi-arrow-repeat"></i>
            </a>
            <button id="lq_whatsapp" onclick="sendQuoteToWhatsApp()" class="btn btn-icon btn-success ms-1" title="Send to WhatsApp" style="background: linear-gradient(135deg,#25d366,#128c7e); color: white; border: 1px solid rgba(0,0,0,.08);">
              <i class="bi bi-whatsapp"></i>
            </button>
          </div>
          <input type="hidden" id="lq_entity_type" value="{{ isset($first->customer_id) && $first->customer_id ? 'customer' : 'prospect' }}">
          <input type="hidden" id="lq_entity_id" value="{{ $first->customer_id ?? $first->prospectus_id }}">
        </div>
        @endif
        <div class="p-3 pt-0 mt-auto">
          <button type="button" class="lms-btn-outline w-100 justify-content-center" onclick="openEditProspectModal()">
            <i class="bi bi-pencil-square"></i> Edit Prospect
          </button>
        </div>
      </div>
    </div>

    <!-- Remark Form -->
    <div class="col-md-4 d-flex">
      <div class="card ui-card w-100 h-100">
        <div class="card-header ui-header">
          <i class="bi bi-chat-square-text me-1"></i> Add/Edit Remark
        </div>
        <div class="card-body p-3 d-flex flex-column">
          <form id="remarkForm" class="flex-grow-1 d-flex flex-column">
            <input type="hidden" name="sales_record_id" id="sales_record_id" value="{{ $record->id }}">
            <input type="hidden" name="remark_id" id="remark_id" value="">

            <div class="mb-2">
              <label class="form-label">Date</label>
              <input type="date" name="remark_date" id="remark_date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
            </div>

            <div class="mb-2">
              <label class="form-label">Remark</label>
              <textarea name="remark" id="remark" class="form-control form-control-sm" rows="3" required placeholder="Enter remark details..."></textarea>
            </div>

            <div class="mb-2">
              <label class="form-label">Estimated Ticket Value</label>
              <input type="text" name="ticket_value" id="ticket_value" class="form-control form-control-sm" value="{{ $first->ticket_value }}" placeholder="Enter value">
            </div>

            <div class="mb-2">
              <label class="form-label">Next Follow-Up Date</label>
              <input type="date" name="next_follow_up_date" id="next_follow_up_date" class="form-control form-control-sm"
                     value="{{ isset($first->next_follow_up_date) ? \Carbon\Carbon::parse($first->next_follow_up_date)->format('Y-m-d') : '' }}">
            </div>

            <div class="mb-3">
              <label class="form-label">Status</label>
              <select name="sales_status" id="sales_status" class="form-select form-select-sm">
                <option value="">Select Status</option>
                <!-- AJAX options -->
              </select>
            </div>

            <button type="submit" onclick="submitRemark(event)" class="table-search-btn w-100 justify-content-center mt-auto py-2">Submit Remark</button>
          </form>
        </div>
      </div>
    </div>

    <!-- Previous Remarks -->
    <div class="col-md-4 d-flex">
      <div class="card ui-card w-100 h-100">
        <div class="card-header ui-header">
          <i class="bi bi-clock-history me-1"></i> Previous Remarks
        </div>
       <div class="card-body p-3 overflow-auto" style="max-height: 520px;" id="remarkList">

          <ul class="list-group list-group-flush small" id="remarkList">
            @php $allRemarks = $record->remarks()->orderBy('remark_date','desc')->get(); @endphp

            @forelse ($allRemarks as $remark)
              <li class="list-group-item d-flex justify-content-between align-items-start py-2 px-3 mb-2 rounded-3 border" style="background: #F8FAFD; border-color: #EAECEF !important;">
                <div>
                  <span class="badge rounded-pill mb-1" style="background: #EEF4FF; color: #1D74F9; border: 1px solid #BFDBFE;">{{ \Carbon\Carbon::parse($remark->remark_date)->format('d/m/Y') }}</span>
                  <div style="color: #1D1E20;">{{ \Illuminate\Support\Str::limit($remark->remark, 100) }}</div>
                </div>
                <button class="btn btn-sm ms-2" style="background: #EEF4FF; color: #1D74F9; border: none; border-radius: 8px; font-weight: 600; font-size: 12px;"
                        onclick="editRemark('{{ $remark->id }}', '{{ $remark->remark_date }}', `{{ addslashes($remark->remark) }}`)">
                  Edit
                </button>
              </li>
            @empty
              <li class="list-group-item text-muted border-0 text-center py-4">No remarks found.</li>
            @endforelse
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Edit Prospectus Modal -->
<div class="modal fade" id="editProspectusModal" tabindex="-1" aria-labelledby="editProspectusModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">

      <!-- Header -->
      <div class="modal-header">
        <h5 class="modal-title" id="editProspectusModalLabel"><i class="bi bi-building me-2"></i>Edit Prospect</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Body -->
      <div class="modal-body">
        <form id="editProspectusForm">
          <input type="hidden" id="edit_prospectus_id" name="edit_prospectus_id">
          <div class="row g-3">

            <div class="col-md-6">
              <label for="edit_modalnewProspectusName" class="form-label">Prospect Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="edit_modalnewProspectusName" name="edit_modal_new_prospectus_name" placeholder="Enter Prospect Name" required>
            </div>

            <div class="col-md-6">
              <label for="edit_modal_contact_person" class="form-label">Contact Person</label>
              <input type="text" class="form-control" id="edit_modal_contact_person" name="edit_modal_contact_person" placeholder="Enter Contact Person">
            </div>

            <div class="col-md-6">
              <label for="edit_modal_contact_number" class="form-label">Contact Number</label>
              <input type="text" class="form-control" id="edit_modal_contact_number" name="edit_modal_contact_number" placeholder="Enter Contact Number">
            </div>

            <div class="col-md-6">
              <label for="edit_modal_address" class="form-label">Address</label>
              <input type="text" class="form-control" id="edit_modal_address" name="edit_modal_address" placeholder="Enter Address">
            </div>

            <div class="col-md-6">
              <label for="edit_modal_state" class="form-label">State</label>
              <select class="form-select" id="edit_modal_state" name="edit_modal_state">
                <option value="">Select State</option>
              </select>
            </div>

            <div class="col-md-6">
              <label for="edit_modal_city" class="form-label">City</label>
              <select class="form-select" id="edit_modal_city" name="edit_modal_city">
                <option value="">Select City</option>
              </select>
            </div>

            <div class="col-md-6">
              <label for="edit_modal_email" class="form-label">Email</label>
              <input type="email" class="form-control" id="edit_modal_email" name="edit_modal_email" placeholder="Enter Email">
            </div>

            <div class="col-md-6">
              <label for="edit_modal_business_type" class="form-label">Business Type</label>
              <select class="form-select" id="edit_modal_business_type" name="edit_modal_business_type">
                <option value="">Loading...</option>
              </select>
            </div>

          </div>
        </form>
      </div>

      <!-- Footer -->
      <div class="modal-footer justify-content-end gap-2">
        <button type="button" class="lms-btn-outline" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" onclick="updateProspect(event)" class="table-search-btn" form="editProspectusForm">Update Prospect</button>
      </div>

    </div>
  </div>
</div>

@endsection

@push('styles')
<style>
  .ui-card {
    border-radius: 16px;
    border: 1px solid #EAECEF;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    overflow: hidden;
    background: #fff;
  }
  .ui-header {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    color: #fff;
    font-weight: 600;
    font-size: 14px;
    padding: 12px 16px;
    border: none;
  }
  .remark-page .form-label {
    font-size: 12.5px;
    font-weight: 600;
    color: #1D1E20;
    margin-bottom: 4px;
  }
  .remark-page .form-control,
  .remark-page .form-select {
    border: 1px solid #DADCE5;
    border-radius: 10px;
    background: #F8FAFD;
    color: #1D1E20;
    font-size: 13.5px;
    padding: 0.5rem 0.75rem;
  }
  .remark-page .form-control:focus,
  .remark-page .form-select:focus {
    border-color: #1D74F9;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.12);
  }

  /* Targeting the scroll container */
  #remarkList {
    max-height: 450px;
    overflow-y: auto;
  }

  #remarkList::-webkit-scrollbar {
    width: 6px;
  }

  #remarkList::-webkit-scrollbar-track {
    background: #F1F5F9;
    border-radius: 999px;
  }

  #remarkList::-webkit-scrollbar-thumb {
    background-color: #CBD5E1;
    border-radius: 999px;
  }

  #remarkList {
    scrollbar-width: thin;
    scrollbar-color: #CBD5E1 #F1F5F9;
  }

  /* Latest quote compact UI */
  .lq-box {
    background: #F8FAFD;
    color: #1D1E20;
    border-radius: 10px;
    padding: 6px 10px;
    border: 1px solid #EAECEF;
    display: inline-flex;
    align-items: center;
  }
  .lq-label {
    font-weight: 700;
    letter-spacing: .2px;
    font-size: 11px;
    text-transform: uppercase;
    color: #525563;
  }
  .btn-chip {
    padding: 4px 10px;
    font-size: 12px;
    border-radius: 999px;
    line-height: 1.2;
  }
  .btn-icon {
    padding: 2px 8px;
    font-size: 12px;
    border-radius: 999px;
    line-height: 1.2;
  }
  .btn-chip.btn-primary {
    background: linear-gradient(135deg,#1d4ed8,#2563eb);
    border: none;
  }
  .btn-chip.btn-primary:hover { filter: brightness(1.05); }
  .lq-meta {
    font-size: 11px;
    opacity: .85;
  }
  .btn-yellow {
    background: linear-gradient(135deg,#f59e0b,#fbbf24);
    color: #111827;
    border: 1px solid rgba(0,0,0,.08);
  }
  .btn-yellow:hover { filter: brightness(1.05); }
</style>
@endpush




@push('scripts')
<script>
  // Store latest quote data globally
  var latestQuoteData = null;

  // Fetch latest quotation for this entity
  $(document).ready(function(){
      var type = $('#lq_entity_type').val();
      var id = $('#lq_entity_id').val();
      if (!type || !id) return;
      $.get("{{ route('quotation.latest') }}", { type: type, id: id })
        .done(function(resp){
            if (resp && resp.data) {
                var d = resp.data;
                latestQuoteData = d; // Store for WhatsApp function
                $('#lq_version').text('v' + (d.version||'-'));
                if (d.file_url) { $('#lq_link').attr('href', d.file_url); }
                // Link to open the revise page directly
                $('#lq_rev').attr('href', `{{ route('quotation.create') }}?quote=${encodeURIComponent(d.quotation_number)}&revise=1`);
                $('#latestQuoteBox').show();
            }
        })
        .fail(function(){ /* ignore */ });
  });

  // Send latest quote to WhatsApp
  function sendQuoteToWhatsApp() {
      if (!latestQuoteData || !latestQuoteData.file_url) {
          alert('Quotation file not available');
          return;
      }

      // Get contact number from lead details
      var contactNumber = '{{ $first->contact_number ?? '' }}';
      if (!contactNumber || contactNumber === '') {
          alert('Contact number not available');
          return;
      }

      // Clean phone number (remove spaces, dashes, etc.)
      contactNumber = contactNumber.replace(/[^0-9+]/g, '');
      
      // Ensure phone number starts with country code (91 for India)
      if (!contactNumber.startsWith('+') && !contactNumber.startsWith('91')) {
          if (contactNumber.startsWith('0')) {
              contactNumber = '91' + contactNumber.substring(1);
          } else {
              contactNumber = '91' + contactNumber;
          }
      }

      // Remove + if present for WhatsApp URL
      contactNumber = contactNumber.replace(/^\+/, '');

      // Get quotation number and absolute file URL
      var quoteNumber = latestQuoteData.quotation_number || 'Quotation';
      var fileUrl = latestQuoteData.file_url;
      if (fileUrl.startsWith('/')) { fileUrl = window.location.origin + fileUrl; }

      // Try using the Web Share API with file attachment (mobile browsers)
      (async function(){
          try {
              const resp = await fetch(fileUrl, { mode: 'cors' });
              const blob = await resp.blob();
              const fileName = (quoteNumber || 'quotation') + '.pdf';
              const file = new File([blob], fileName, { type: 'application/pdf' });

              if (navigator.canShare && navigator.canShare({ files: [file] })) {
                  await navigator.share({
                      files: [file],
                      title: 'Quotation',
                      text: `Quotation ${quoteNumber}`
                  });
                  return; // done
              }
          } catch (e) {
              // fall through to WhatsApp Web
          }

          // Fallback: open WhatsApp Web with the link prefilled
          var message = encodeURIComponent(`Hello! Please find the quotation ${quoteNumber} below:\n\n${fileUrl}`);
          var whatsappUrl = `https://web.whatsapp.com/send?phone=${contactNumber}&text=${message}`;
          window.open(whatsappUrl, '_blank');
      })();
  }

   // Function to open edit prospect modal
   function openEditProspectModal() {
       let prospectId = "{{ $first->prospectus_id }}";
       
       if (prospectId) {
           // Set the prospect ID
           $('#edit_prospectus_id').val(prospectId);
           
           // Load prospect data and populate modal
           $.ajax({
               url: '/fillprospectus/' + prospectId,
               type: 'GET',
               success: function (data) {
                   // Populate edit modal fields
                   $('#edit_modalnewProspectusName').val(data.prospectus_name);
                   $('#edit_modal_contact_person').val(data.contact_person);
                   $('#edit_modal_contact_number').val(data.contact_number);
                   $('#edit_modal_address').val(data.address);
                   $('#edit_modal_email').val(data.email);
                   $('#edit_modal_business_type').val(data.business_type_id);
                   $('#edit_modal_state').val(data.state_id);
                   
                   // Load cities for selected state
                   if (data.state_id) {
                       $.ajax({
                           url: "/city/" + data.state_id,
                           type: "GET",
                           dataType: "json",
                           success: function (cities) {
                               $('#edit_modal_city').empty().append('<option value="">Select City</option>');
                               $.each(cities, function (id, name) {
                                   $('#edit_modal_city').append(`<option value="${id}">${name}</option>`);
                               });
                               $('#edit_modal_city').val(data.city_id);
                           }
                       });
                   }
                   
                   // Open the modal
                   $('#editProspectusModal').modal('show');
               },
               error: function (xhr) {
                   alert("Failed to load prospect data!");
                   console.log(xhr.responseText);
               }
           });
       } else {
           alert('No prospect found for this record!');
       }
   }

   // Function to update prospect
   function updateProspect(e) {
       e.preventDefault();

       let prospectusId = $('#edit_prospectus_id').val();
       let newProspectusName = $('#edit_modalnewProspectusName').val();
       let contact_person = $('#edit_modal_contact_person').val();
       let contact_number = $('#edit_modal_contact_number').val();
       let address = $('#edit_modal_address').val();
       let state = $('#edit_modal_state').val();
       let city = $('#edit_modal_city').val();
       let email = $('#edit_modal_email').val();
       let business_type = $('#edit_modal_business_type').val();

       $.ajax({
           url: '/updateprospectus/' + prospectusId,
           type: 'POST',
           data: {
               _token: $('meta[name="csrf-token"]').attr('content'),
               prospectus_name: newProspectusName,
               contact_person: contact_person,
               contact_number: contact_number,
               address: address,
               state_id: state,
               city_id: city,
               email: email,
               business_type_id: business_type
           },
           success: function(response) {
               $('#editProspectusModal').modal('hide');
               $('#editProspectusForm')[0].reset();
               alert('Prospect updated successfully!');
               
               // Reload the page to show updated data
               location.reload();
           },
           error: function(xhr) {
               alert('Something went wrong!');
               console.log(xhr.responseText);
           }
       });
   }

   function editRemark(id, date, remark) {
    var isoDate = formatDateToISO(date);

    document.getElementById('remark_id').value = id;
    var dateEl = document.getElementById('remark_date');
    dateEl.value = isoDate;
    if (window.NexoraDate && typeof window.NexoraDate.sync === 'function') {
        window.NexoraDate.sync(dateEl);
    }
    document.getElementById('remark').value = remark;

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

    function formatDateToISO(date) {
        if (!date) return '';
        var str = String(date).trim();
        var dateOnly = str.split('T')[0].split(' ')[0];
        if (/^\d{4}-\d{2}-\d{2}$/.test(dateOnly)) return dateOnly;
        var slashParts = dateOnly.split('/');
        if (slashParts.length === 3) {
            return slashParts[2] + '-' + slashParts[1].padStart(2, '0') + '-' + slashParts[0].padStart(2, '0');
        }
        var d = new Date(str);
        if (!isNaN(d.getTime())) {
            return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
        }
        return '';
    }

    function formatISOToDMY(val) {
        if (!val) return '';
        var parts = String(val).trim().split('-');
        if (parts.length === 3 && parts[0].length === 4) {
            return parts[2] + '/' + parts[1] + '/' + parts[0];
        }
        return val;
    }


    // get status

           $(document).ready(function () {
        const selectedStatusName = "{{ $first->status->status_name }}"; // e.g., "Cold"

        $.ajax({
            url: "{{ route('getStatuses') }}",
            type: 'GET',
            success: function (data) {
                $('#sales_status').empty().append('<option value="">Select Status</option>');

                $.each(data, function (key, status) {
                    const selected = status.status_name === selectedStatusName ? 'selected' : '';
                    $('#sales_status').append(`<option value="${status.id}" ${selected}>${status.status_name}</option>`);
                });
            },
            error: function () {
                alert('Failed to load sales statuses.');
            }
        });
    });

    // convert date
    document.addEventListener('DOMContentLoaded', function () {
    const dateInput = document.getElementById('remark_date');

    // If input is empty, set to today's date
    if (!dateInput.value) {
        const today = new Date();
        const dd = String(today.getDate()).padStart(2, '0');
        const mm = String(today.getMonth() + 1).padStart(2, '0');
        const yyyy = today.getFullYear();
        dateInput.value = `${yyyy}-${mm}-${dd}`;
        if (window.NexoraDate && typeof window.NexoraDate.sync === 'function') {
            window.NexoraDate.sync(dateInput);
        }
    }
});


// submit remark

function submitRemark(e) {
  e.preventDefault();

let remark_id = $('#remark_id').val();
let remark_date = formatISOToDMY($('#remark_date').val());
let remark = $('#remark').val();
let ticket_value = $('#ticket_value').val();
let next_follow_up_date = formatISOToDMY($('#next_follow_up_date').val());
let sales_status = $('#sales_status').val();
let sales_record_id = $('#sales_record_id').val();

 console.log("Form Data:");
  console.log("remark_id:", remark_id);
  console.log("remark_date:", remark_date);
  console.log("remark:", remark);
  console.log("ticket_value:", ticket_value);
  console.log("next_follow_up_date:", next_follow_up_date);
  console.log("sales_status:", sales_status);
  console.log("sales_record_id:", sales_record_id);

  $.ajax({
    url: '{{ route("saveremark") }}', 
    method: 'POST',
    data: {
      _token: '{{ csrf_token() }}', 
      remark_id: remark_id,
      sales_record_id :sales_record_id,
      remark_date: remark_date,
      remark: remark,
      ticket_value: ticket_value,
      next_follow_up_date: next_follow_up_date,
      sales_status: sales_status
    },
    success: function(response) {
      console.log("Response:", response);
      alert('Remark submitted successfully!');
      // Optionally reload or reset form
    },
    error: function(xhr) {
      console.error("Error:", xhr.responseText);
      alert('Something went wrong!');
    }
  });
}

// Load states for edit modal
$(document).ready(function () {
    $.ajax({
        url: "{{ route('state') }}",
        type: "GET",
        dataType: "json",
        success: function (states) {
            let $stateDropdown = $('#edit_modal_state');
            $stateDropdown.empty();
            $stateDropdown.append('<option value="">Select State</option>');
            
            $.each(states, function (id, name) {
                $stateDropdown.append(`<option value="${id}">${name}</option>`);
            });
        },
        error: function () {
            alert("Failed to load states.");
        }
    });
});

// Load business types for edit modal
$.ajax({
    url: "{{ route('getbusiness') }}",
    type: "GET",
    success: function (data) {
        $('#edit_modal_business_type').empty().append('<option value="">Select Business Type</option>');
        $.each(data, function (index, type) {
            $('#edit_modal_business_type').append(`<option value="${type.id}">${type.business_name}</option>`);
        });
    },
    error: function () {
        $('#edit_modal_business_type').html('<option value="">Unable to load types</option>');
    }
});

// Edit modal cities
$('#edit_modal_state').on('change', function () {
    var stateId = $(this).val();

    if (stateId) {
        $.ajax({
            url: "/city/" + stateId,
            type: "GET",
            dataType: "json",
            success: function (cities) {
                $('#edit_modal_city').empty().append('<option value="">Select City</option>');
                $.each(cities, function (id, name) {
                    $('#edit_modal_city').append(`<option value="${id}">${name}</option>`);
                });
            },
            error: function () {
                alert('Could not fetch cities.');
            }
        });
    } else {
        $('#edit_modal_city').empty().append('<option value="">Select City</option>');
    }
});

</script>
@endpush
