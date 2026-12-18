@extends('layouts.app')

@section('title', 'Contact Management')
@section('page_title', 'Contact Management')

@push('styles')
<style>
  .no-data {
      text-align: center;
      padding: 2rem;
      color: #6B7280;
  }
  .cm-view-switch {
      display: inline-flex;
      align-items: center;
      background: #F8FAFD;
      border: 1px solid #EAECEF;
      border-radius: 10px;
      padding: 6px 12px;
  }
  .cm-action-btn {
      width: 32px;
      height: 32px;
      border-radius: 8px;
      border: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
      cursor: pointer;
      transition: opacity 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
  }
  .cm-action-view,
  .cm-action-edit {
      background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
      color: #FFFFFF;
      box-shadow: 0 2px 8px rgba(29, 116, 249, 0.24);
  }
  .cm-action-view:hover,
  .cm-action-edit:hover {
      opacity: 0.92;
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(168, 17, 247, 0.32);
      color: #FFFFFF;
  }
  .cm-action-del {
      background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
      color: #FFFFFF;
      box-shadow: 0 2px 8px rgba(239, 68, 68, 0.24);
  }
  .cm-action-del:hover {
      opacity: 0.92;
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(220, 38, 38, 0.32);
      color: #FFFFFF;
  }
</style>
@endpush

@section('content')
<div class="container-fluid px-2">
  <!-- Summary Cards -->
  <div class="summary-cards">
    <div class="sc">
      <div class="sc-top">
        <span class="sc-label">Total Contacts</span>
        <span class="sc-icon c-blue"><i class="bi bi-people"></i></span>
      </div>
      <div class="sc-val" id="totalContacts">0</div>
      <div class="sc-foot">
        <span class="sc-pill p-blue">All</span>
        <span class="sc-arrow">&rarr;</span>
      </div>
    </div>
    <div class="sc">
      <div class="sc-top">
        <span class="sc-label">New Today</span>
        <span class="sc-icon c-emerald"><i class="bi bi-person-plus"></i></span>
      </div>
      <div class="sc-val" id="newToday">0</div>
      <div class="sc-foot">
        <span class="sc-pill p-emerald">Fresh</span>
        <span class="sc-arrow">&rarr;</span>
      </div>
    </div>
    <div class="sc">
      <div class="sc-top">
        <span class="sc-label">With Email</span>
        <span class="sc-icon c-violet"><i class="bi bi-envelope"></i></span>
      </div>
      <div class="sc-val" id="withEmail">0</div>
      <div class="sc-foot">
        <span class="sc-pill p-violet">Email</span>
        <span class="sc-arrow">&rarr;</span>
      </div>
    </div>
    <div class="sc">
      <div class="sc-top">
        <span class="sc-label">With Phone</span>
        <span class="sc-icon c-amber"><i class="bi bi-telephone"></i></span>
      </div>
      <div class="sc-val" id="withPhone">0</div>
      <div class="sc-foot">
        <span class="sc-pill p-amber">Phone</span>
        <span class="sc-arrow">&rarr;</span>
      </div>
    </div>
  </div>

  <div class="lms-toolbar-row">
    <span class="fw-bold" style="font-size: 13px; color: #1D1E20; white-space: nowrap;">Contacts</span>
    @if(session('user_role') == 1)
    <div class="cm-view-switch">
      <div class="form-check form-switch m-0">
        <input class="form-check-input" type="checkbox" id="adminViewAllToggle">
        <label class="form-check-label ms-1 fw-semibold" for="adminViewAllToggle" style="font-size: 12.5px; color: #1D1E20;">View All</label>
      </div>
    </div>
    @endif
    <div class="table-search-field" style="flex: 1; min-width: 220px;">
      <i class="bi bi-search"></i>
      <input type="text" id="searchInput" placeholder="Search contacts by name, email, phone..." />
    </div>
    <div class="lms-toolbar-actions">
      <button type="button" class="table-search-btn" id="addBtn" data-bs-toggle="modal" data-bs-target="#contactModal">
        <i class="bi bi-plus-lg me-1"></i> Add Contact
      </button>
    </div>
  </div>

  <div class="modern-card data-table-card">
    <div class="modern-card-body">
      <div class="table-responsive">
        <table class="table custom-table">
          <thead>
            <tr>
              <th>Name</th>
              <th>Company</th>
              <th>Industry</th>
              <th>Designation</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Address</th>
              <th>Other Text</th>
              <th>Remark</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="contactsTableBody">
              <!-- Data will be loaded here -->
          </tbody>
        </table>
        <div id="loadingState" class="text-center py-3" style="display: none;">
          <i class="bi bi-arrow-repeat spin"></i> Loading...
        </div>
        <div id="emptyState" class="no-data" style="display: none;">
          <i class="bi bi-inbox fs-2"></i>
          <p>No contacts found.</p>
        </div>
      </div>
    </div>
  </div>

  <div class="lms-table-foot" id="paginationContainer">
      <div class="table-range-meta" id="cmRangeInfo">Showing 0-0 from 0 data</div>
      <ul class="pagination mb-0" id="paginationLinks"></ul>
  </div>
</div>

<!-- Add/Edit Contact Modal -->
<div class="modal fade" id="contactModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width: 1020px;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Add Contact</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <form id="contactForm">
          @csrf
          <input type="hidden" id="contactId" name="id">

          <div class="row g-3">
            <div class="col-md-4">
              <label for="name" class="form-label-modern">Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control form-control-modern" id="name" name="name" placeholder="Enter Name" required>
            </div>
            <div class="col-md-4">
              <label for="designation" class="form-label-modern">Designation</label>
              <input type="text" class="form-control form-control-modern" id="designation" name="designation" placeholder="Enter Designation">
            </div>
            <div class="col-md-4">
              <label for="company_name" class="form-label-modern">Company Name</label>
              <input type="text" class="form-control form-control-modern" id="company_name" name="company_name" placeholder="Enter Company Name">
            </div>

            <div class="col-md-4">
              <label for="industry" class="form-label-modern">Industry</label>
              <input type="text" class="form-control form-control-modern" id="industry" name="industry" placeholder="Enter Industry">
            </div>
            <div class="col-md-4">
              <label for="email" class="form-label-modern">Email</label>
              <input type="email" class="form-control form-control-modern" id="email" name="email" placeholder="Enter Email">
            </div>
            <div class="col-md-4">
              <label for="phone_primary" class="form-label-modern">Phone (Primary)</label>
              <input type="text" class="form-control form-control-modern" id="phone_primary" name="phone_primary" placeholder="Enter Primary Phone">
            </div>

            <div class="col-md-4">
              <label for="phone_secondary" class="form-label-modern">Phone (Secondary)</label>
              <input type="text" class="form-control form-control-modern" id="phone_secondary" name="phone_secondary" placeholder="Enter Secondary Phone">
            </div>
            <div class="col-md-4">
              <label for="website" class="form-label-modern">Website</label>
              <input type="text" class="form-control form-control-modern" id="website" name="website" placeholder="Enter Website">
            </div>
            <div class="col-md-4">
              <label for="city" class="form-label-modern">City</label>
              <input type="text" class="form-control form-control-modern" id="city" name="city" placeholder="Enter City">
            </div>

            <div class="col-md-4">
              <label for="state" class="form-label-modern">State</label>
              <input type="text" class="form-control form-control-modern" id="state" name="state" placeholder="Enter State">
            </div>
            <div class="col-md-4">
              <label for="country" class="form-label-modern">Country</label>
              <input type="text" class="form-control form-control-modern" id="country" name="country" placeholder="Enter Country">
            </div>
            <div class="col-md-4">
              <label for="pincode" class="form-label-modern">Pincode</label>
              <input type="text" class="form-control form-control-modern" id="pincode" name="pincode" placeholder="Enter Pincode">
            </div>

            <div class="col-md-4">
              <label for="address" class="form-label-modern">Address</label>
              <textarea class="form-control form-control-modern" id="address" name="address" rows="2" placeholder="Enter Address"></textarea>
            </div>
            <div class="col-md-4">
              <label for="raw_text" class="form-label-modern">Other Text</label>
              <textarea class="form-control form-control-modern" id="raw_text" name="raw_text" rows="2" placeholder="Enter Other Text"></textarea>
            </div>
            <div class="col-md-4">
              <label for="remark" class="form-label-modern">Remark</label>
              <textarea class="form-control form-control-modern" id="remark" name="remark" rows="2" placeholder="Enter Remark"></textarea>
            </div>
          </div>

        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="lms-btn-outline" data-bs-dismiss="modal">Close</button>
        <button type="button" class="table-search-btn" id="saveBtn">Save</button>
      </div>
    </div>
  </div>
</div>

@endsection

<!-- View Details Modal -->
<div class="modal fade" id="viewDetailsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="viewDetailsModalTitle">Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="filter: brightness(0) invert(1);"></button>
      </div>
      <div class="modal-body" id="viewDetailsModalBody" style="word-wrap: break-word; white-space: pre-wrap;">
      </div>
    </div>
  </div>
</div>

<!-- View Card Modal -->
<div class="modal fade" id="viewCardModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-card-heading me-2"></i>Contact Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
          <div class="text-center mb-4">
              <h3 id="card_name" style="font-weight: 700; color: #1D1E20; margin-bottom: 0.2rem;">-</h3>
              <div id="card_designation" style="font-size: 12px; color: #525563; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">-</div>
              <div id="card_company" style="font-size: 16px; color: #1D74F9; font-weight: 600; margin-top: 0.4rem;">-</div>
              <div id="card_industry" style="font-size: 12.5px; color: #6B7280; margin-top: 0.2rem;">-</div>
          </div>
          
          <div class="row g-3">
              <div class="col-md-6">
                  <small class="text-muted d-block uppercase" style="font-size: 0.7rem;">EMAIL</small>
                  <span id="card_email" style="font-weight: 500;">-</span>
              </div>
              <div class="col-md-6">
                  <small class="text-muted d-block uppercase" style="font-size: 0.7rem;">PHONE (PRIMARY)</small>
                  <span id="card_phone" style="font-weight: 500;">-</span>
              </div>
              
              <div class="col-md-6">
                  <small class="text-muted d-block uppercase" style="font-size: 0.7rem;">PHONE (SECONDARY)</small>
                  <span id="card_phone_sec" style="font-weight: 500;">-</span>
              </div>
              <div class="col-md-6">
                  <small class="text-muted d-block uppercase" style="font-size: 0.7rem;">WEBSITE</small>
                  <span id="card_website" style="font-weight: 500;">-</span>
              </div>
              
              <div class="col-12">
                  <hr style="border-color: #eee; margin: 0.5rem 0;">
              </div>

              <div class="col-12">
                  <small class="text-muted d-block uppercase" style="font-size: 0.7rem;">ADDRESS</small>
                  <span id="card_address" style="font-weight: 500;">-</span>
              </div>
              
              <div class="col-md-6">
                  <small class="text-muted d-block uppercase" style="font-size: 0.7rem;">CITY</small>
                  <span id="card_city">-</span>
              </div>
              <div class="col-md-6">
                  <small class="text-muted d-block uppercase" style="font-size: 0.7rem;">STATE</small>
                  <span id="card_state">-</span>
              </div>
              
              <div class="col-md-6">
                   <small class="text-muted d-block uppercase" style="font-size: 0.7rem;">COUNTRY</small>
                  <span id="card_country">-</span>
              </div>
              <div class="col-md-6">
                   <small class="text-muted d-block uppercase" style="font-size: 0.7rem;">PINCODE</small>
                  <span id="card_pincode">-</span>
              </div>
              
          </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
function showAlert(type, message) {
  const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
  const alertHtml = `
    <div class="alert ${alertClass} alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
      ${message}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  `;
  $('body').append(alertHtml);
  setTimeout(() => $('.alert').fadeOut(), 3000);
}

$(document).ready(function() {
    let currentPage = 1;
    let search = '';
    let viewAll = false;
    
    // Initial Load
    fetchStats();
    fetchContacts();

    // Admin Toggle Listener
    $('#adminViewAllToggle').change(function() {
        viewAll = $(this).is(':checked');
        currentPage = 1; // Reset to first page
        fetchContacts();
        fetchStats();
    });

    // Debounce search
    let timeout = null;
    $('#searchInput').on('keyup', function() {
        clearTimeout(timeout);
        search = $(this).val();
        timeout = setTimeout(function() {
            currentPage = 1;
            fetchContacts();
        }, 500);
    });

    // Handle Pagination click
    $(document).on('click', '.pagination .page-link', function(e) {
        e.preventDefault();
        let page = $(this).data('page');
        if(page && page !== currentPage) {
            currentPage = page;
            fetchContacts();
        }
    });

    // Open Modal for Add
    $('#addBtn').click(function() {
        $('#modalTitle').text('Add Contact');
        $('#contactForm')[0].reset();
        $('#contactId').val('');
    });

    // Save Contact
    $('#saveBtn').click(function() {
        let id = $('#contactId').val();
        let url = id ? "{{ route('contactmanagement.update', ':id') }}".replace(':id', id) : "{{ route('contactmanagement.store') }}";
        let method = id ? 'PUT' : 'POST';
        
        let formData = $('#contactForm').serialize();

        $.ajax({
            url: url,
            method: method,
            data: formData,
            success: function(response) {
                $('#contactModal').modal('hide');
                showAlert('success', response.message);
                fetchContacts();
                fetchStats();
            },
            error: function(xhr) {
                if(xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let msg = '';
                    $.each(errors, function(key, value) {
                        msg += value[0] + '<br>';
                    });
                    showAlert('danger', msg);
                } else {
                    showAlert('danger', 'Something went wrong');
                }
            }
        });
    });

    // Edit Contact
    $(document).on('click', '.edit-btn', function() {
        let id = $(this).data('id');
        $.get("{{ route('contactmanagement.edit', ':id') }}".replace(':id', id), function(data) {
            $('#modalTitle').text('Edit Contact');
            $('#contactId').val(data.id);
            $('#name').val(data.name);
            $('#company_name').val(data.company_name);
            $('#industry').val(data.industry);
            $('#designation').val(data.designation);
            $('#email').val(data.email);
            $('#phone_primary').val(data.phone_primary);
            $('#phone_secondary').val(data.phone_secondary);
            $('#website').val(data.website);
            $('#address').val(data.address);
            $('#raw_text').val(data.raw_text);
            $('#remark').val(data.remark);
            $('#city').val(data.city);
            $('#state').val(data.state);
            $('#country').val(data.country);
            $('#pincode').val(data.pincode);
            $('#contactModal').modal('show');
        });
    });

    // View Card Logic
    $(document).on('click', '.view-card-btn', function() {
        let id = $(this).data('id');
        $.get("{{ route('contactmanagement.edit', ':id') }}".replace(':id', id), function(data) {
             const v = (val) => val ? val : '-';
             
             $('#card_name').text(v(data.name));
             $('#card_designation').text(v(data.designation));
             $('#card_company').text(v(data.company_name));
             $('#card_industry').text(v(data.industry));
             
             $('#card_email').text(v(data.email));
             $('#card_phone').text(v(data.phone_primary));
             $('#card_phone_sec').text(v(data.phone_secondary));
             $('#card_website').text(v(data.website));
             
             $('#card_address').text(v(data.address));
             $('#card_city').text(v(data.city));
             $('#card_state').text(v(data.state));
             $('#card_country').text(v(data.country));
             $('#card_pincode').text(v(data.pincode));
             
             $('#card_remark').text(v(data.raw_text));
             $('#card_new_remark').text(v(data.remark));
             
             $('#viewCardModal').modal('show');
        });
    });

    // Delete Contact
    $(document).on('click', '.delete-btn', function() {
        if(confirm('Are you sure you want to delete this contact?')) {
            let id = $(this).data('id');
            $.ajax({
                url: "{{ route('contactmanagement.destroy', ':id') }}".replace(':id', id),
                method: 'DELETE',
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    showAlert('success', response.message);
                    fetchContacts();
                    fetchStats();
                },
                error: function() {
                    showAlert('danger', 'Failed to delete contact');
                }
            });
        }
    });

    function fetchStats() {
        $.get("{{ route('contactmanagement.stats') }}", { view_all: viewAll }, function(data) {
            $('#totalContacts').text(data.total_contacts);
            $('#newToday').text(data.new_today);
            $('#withEmail').text(data.with_email);
            $('#withPhone').text(data.with_phone);
        });
    }

    function fetchContacts() {
        $('#loadingState').show();
        $('#contactsTableBody').hide();
        $('#emptyState').hide();

        $.ajax({
            url: "{{ route('contactmanagement.fetch') }}",
            data: {
                page: currentPage,
                search: search,
                view_all: viewAll
            },
            success: function(response) {
                $('#loadingState').hide();
                let rows = '';
                
                 const formatCell = (text, label) => {
                    if(!text) return '-';
                    let str = String(text);
                    if(str.length > 7) {
                        let safeContent = str.replace(/"/g, '&quot;');
                        return `<span class="view-details" data-bs-toggle="modal" data-bs-target="#viewDetailsModal" data-title="${label}" data-content="${safeContent}" style="cursor:pointer;">${str}</span>`;
                    }
                    return str;
                };

                if (response.data.length > 0) {
                    $.each(response.data, function(index, contact) {

                        rows += `<tr>
                            <td>${formatCell(contact.name, 'Name')}</td>
                            <td>${formatCell(contact.company_name, 'Company Name')}</td>
                            <td>${formatCell(contact.industry, 'Industry')}</td>
                            <td>${formatCell(contact.designation, 'Designation')}</td>
                            <td>${formatCell(contact.email, 'Email')}</td>
                            <td>${formatCell(contact.phone_primary, 'Phone')}</td>
                            <td>${formatCell(contact.address, 'Address')}</td>
                            <td>${formatCell(contact.raw_text, 'Other Text')}</td>
                            <td>${formatCell(contact.remark, 'Remark')}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button class="cm-action-btn cm-action-view view-card-btn" data-id="${contact.id}" title="View Card"><i class="bi bi-eye"></i></button>
                                    <button class="cm-action-btn cm-action-edit edit-btn" data-id="${contact.id}" title="Edit"><i class="bi bi-pencil"></i></button>
                                    <button class="cm-action-btn cm-action-del delete-btn" data-id="${contact.id}" title="Delete"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>`;
                    });
                    $('#contactsTableBody').html(rows).show();
                    $('#cmRangeInfo').text(`Showing ${response.from || 0}-${response.to || 0} from ${response.total || 0} data`);
                    
                    // Render Pagination
                    renderPagination(response);
                } else {
                    $('#emptyState').show();
                    $('#contactsTableBody').empty();
                    $('#cmRangeInfo').text('Showing 0-0 from 0 data');
                    $('#paginationLinks').empty();
                }
            }
        });
    }

    function renderPagination(response) {
        let pagination = $('#paginationLinks');
        pagination.empty();

        const current = response.current_page;
        const last = response.last_page;

        pagination.append(`
            <li class="page-item ${current === 1 ? 'disabled' : ''}">
                <a class="page-link" href="#" data-page="${current - 1}">
                  <i class="bi bi-chevron-left"></i> Previous
                </a>
            </li>
        `);

        pagination.append(`
            <li class="page-item active">
                <span class="page-link">${current} / ${last}</span>
            </li>
        `);

        pagination.append(`
            <li class="page-item ${current === last ? 'disabled' : ''}">
                <a class="page-link" href="#" data-page="${current + 1}">
                  Next <i class="bi bi-chevron-right"></i>
                </a>
            </li>
        `);
    }
    // View Details Modal Handler
    $('#viewDetailsModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var title = button.data('title');
        var content = button.data('content');
        var modal = $(this);
        modal.find('.modal-title').text(title);
        modal.find('.modal-body').text(content);
    });
});
</script>
@endpush
