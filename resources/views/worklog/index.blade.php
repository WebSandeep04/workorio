@extends('layouts.app')

@section('title', 'Timesheet')
@section('page_title', 'Timesheet')

@section('content')
@push('styles')
<style>
    .container {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        font-weight: 500;
    }

    .container label,
    .container .card-header h5,
    .container .card-header h4 {
        font-weight: 600;
    }

    .container input,
    .container select,
    .container textarea,
    .container button {
        font-family: inherit;
    }

    .form-control{
        background: #ffffff;
        border: 1px solid #cbd5e1;
        font-size: 0.85rem;
        border-radius: 8px;
        color: #0f172a;
        padding: 0.45rem 0.75rem;
    }
    .form-control:focus{
        border-color: #1D74F9;
        box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.12);
    }
    .button2{
        background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important;
        border: none !important;
        border-radius: 10px !important;
        color: #fff !important;
    }

    .card-header{
        height: 60px;
        background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important;
        color: white;
        border-bottom: none !important;
    }
    .card{
        border-radius: 14px !important;
        border: 1px solid #e2e8f0 !important;
        overflow: hidden;
    }
    .card-header:first-child{
        border-radius: 14px 14px 0 0 !important;
    }

    .sessionMain{
        background: #f8fafc !important;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px;
    }
    #sessionEntries{
        background: transparent;
    }

    .summarybox{
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
    }
    .sumary p {
        margin-bottom: 0;
        font-size: 0.82rem;
        color: #475569;
    }
    .sumary .time {
        font-weight: 700;
        color: #0f172a;
        font-size: 0.85rem;
    }
    #timeStatus.badge {
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        line-height: 1.2;
    }
    .submitBtn{
        display: flex;
        align-items: center;
    }

    .time{
        margin-left: 2px;
    }

    @media (max-width: 767px){
        .container{
             padding: 0.5rem;
             width: 100% !important;
        }
        .summarybox {
            flex-direction: column;
            gap: 1rem;
        }
        .sumary > div {
             margin-bottom: 0.5rem;
        }
        .submitBtn button {
             width: 100%;
        }
        .submitBtn {
            width: 100%;
            display: block;
        }
        .button2 {
            width: 100%;
            display: block;
            margin-top: 0.5rem;
        }
    }

/* Workorio Unified UI Theme */
.filterBox { background: #ffffff !important; border: 1px solid #e2e8f0 !important; border-radius: 12px !important; padding: 0.75rem 1rem !important; color: #1e293b !important; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04) !important; }
.filterBox .form-label-modern { color: #475569 !important; font-size: 0.75rem !important; }
.filterBox .form-control-modern { border: 1px solid #cbd5e1 !important; border-radius: 8px !important; background: #f8fafc !important; color: #0f172a !important; font-size: 0.8rem !important; }
.table-search-field { background: #ffffff !important; border: 1px solid #e2e8f0 !important; border-radius: 10px !important; padding: 0.5rem 0.9rem !important; }
.table-search-btn, .btn-primary { background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important; border: none !important; border-radius: 10px !important; color: #fff !important; }
.data-table-card { border-radius: 14px !important; border: 1px solid #e2e8f0 !important; }
.data-table-card .custom-table thead th { background: #eff4ff !important; color: #1e293b !important; font-size: 0.78rem !important; letter-spacing: 0.01em !important; text-transform: none !important; font-weight: 600 !important; padding: 0.7rem 0.75rem !important; border-bottom: 1px solid #e2e8f0 !important; box-shadow: none !important; }
.data-table-card .custom-table thead th:first-child { border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
.data-table-card .custom-table thead th:last-child { border-top-right-radius: 10px; border-bottom-right-radius: 10px; }
.modal-content { border-radius: 16px !important; border: none !important; overflow: hidden; }
.modal-header { background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important; color: #fff !important; border-bottom: none !important; }
</style>
@endpush
<div class="container mt-4">
    <div id="alertBox"></div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0" style="margin-top: 9px;">Timesheet</h5>
                </div>
                <div class="card-body">
                    <form id="worklogForm">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="work_date" class="form-label">Date *</label>
                                    <input type="date" class="form-control" id="work_date" name="work_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="entry_type_id" class="form-label">Entry Type *</label>
                                    <select class="form-control" id="entry_type_id" name="entry_type_id" required>
                                        <option value="">Select Entry Type</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="customer_id" class="form-label">Customer *</label>
                                    <select class="form-control" id="customer_id" name="customer_id" required>
                                        <option value="">Select Customer</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="project_name" class="form-label">Project *</label>
                                    <select class="form-control" id="project_name">
                                        <option value="">Select Project</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="service_id" class="form-label">Service *</label>
                                    <select class="form-control" id="service_id" name="service_id" required>
                                        <option value="">Select Service</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="module_id" class="form-label">Module *</label>
                                    <select class="form-control" id="module_id" name="module_id" required>
                                        <option value="">Select Module</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Time Spent *</label>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <input type="number" class="form-control" id="hours" name="hours" min="0" max="24" placeholder="Hrs" required>
                                        </div>
                                        <div class="col-6">
                                            <input type="number" class="form-control" id="minutes" name="minutes" min="0" max="59" placeholder="Mins" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description *</label>
                            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                        </div>
                        
                        <div class="">
                            <button type="submit" class="btn ms-auto button2 d-block btn-primary">Add Entry</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-white fw-semibold">Status</h5>
                    <div>
                        <button type="button" class="btn btn-sm text-white" style="background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.35); border-radius: 8px; padding: 0.3rem 0.85rem; font-size: 0.8rem;" onclick="clearSession()">Clear All</button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="sessionMain">
                           <div id="sessionEntries">
                                <p class="text-muted text-center mb-0 py-3" style="font-size: 0.85rem;">No entries in session</p>
                            </div>
                    </div>
                    <div id="sessionSummary" class="mt-3 summarybox" style="display: none;">
                    <div class="sumary flex-grow-1" style="max-width: 240px;">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                            <p>Total Time:</p>
                            <span id="totalTime" class="time">0h 0m</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <p>Expected Time:</p>
                            <span id="expectedTime" class="time">0h 0m</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <p>Status:</p>
                            <span id="timeStatus" class="badge">-</span>
                        </div>
                    </div>
                        
                        <div class="submitBtn">
                            <button class="btn btn-primary button2 px-4 py-2" onclick="submitWorklog()" id="submitBtn" disabled>
                                Submit
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function showAlert(type, message) {
    let colorClass = 'custom-alert-' + type;
    $('#alertBox').html(`
        <div class="custom-alert ${colorClass}">
            ${message}
            <button class="custom-alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    `);
    setTimeout(() => $('.custom-alert').fadeOut(500, function() { $(this).remove(); }), 3000);
}

let selectedEntryType = null;

$(function () {
    // Set default date to today
    $('#work_date').val(new Date().toISOString().split('T')[0]);
    
    loadEntryTypes();
    loadCustomers();
    loadProjects();
    loadSessionEntries();



    function loadEntryTypes() {
        $.get("{{ route('worklog.entry-types') }}", function (data) {
            let options = '<option value="">Select Entry Type</option>';
            $.each(data, function (i, entryType) {
                options += `<option value="${entryType.id}" data-hours="${entryType.working_hours}">${entryType.name} (${entryType.working_hours}h)</option>`;
            });
            $('#entry_type_id').html(options);
        });
    }

    function loadCustomers() {
        $.get("{{ route('worklog.customers') }}", function (data) {
            let options = '<option value="">Select Customer</option>';
            $.each(data, function (i, customer) {
                options += `<option value="${customer.id}">${customer.name}</option>`;
            });
            $('#customer_id').html(options);
        });
    }

    function loadProjects() {
        $('#project_name').html('<option value="">Select Project</option>');
        $('#service_id').html('<option value="">Select Service</option>');
    }

    function loadSessionEntries() {
        $.get("{{ route('worklog.session-entries') }}", function (data) {
            displaySessionEntries(data);
        });
    }

    function displaySessionEntries(entries) {
        if (entries.length === 0) {
            $('#sessionEntries').html('<p class="text-muted text-center">No entries in session</p>');
            $('#sessionSummary').hide();
            return;
        }

        let html = '';
        let totalMinutes = 0;
        
        $.each(entries, function (i, entry) {
            totalMinutes += entry.total_minutes;
            html += `<div class="p-3 mb-2" style="background:#ffffff; border: 1px solid #e2e8f0; border-radius: 10px; box-shadow: 0 1px 3px rgba(15,23,42,0.04);">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div class="flex-grow-1 min-w-0">
                        <div class="fw-bold text-dark" style="font-size: 0.88rem;">${entry.customer_name || 'N/A'} <span class="fw-normal text-muted">&bull; ${entry.service_name || entry.project_name || 'N/A'}</span></div>
                        <div class="text-muted mt-1" style="font-size: 0.78rem;">${entry.module_name || ''}</div>
                    </div>
                    <div class="d-inline-flex align-items-center gap-2 flex-shrink-0">
                        <span style="background: #eff4ff; color: #1D74F9; padding: 3px 9px; border-radius: 999px; font-size: 0.74rem; font-weight: 600;">${entry.hours}h ${entry.minutes}m</span>
                        <button type="button" class="btn btn-sm d-inline-flex align-items-center justify-content-center" style="width: 28px; height: 28px; border-radius: 8px; background: #fef2f2; color: #ef4444; border: none; padding: 0;" onclick="removeFromSession('${entry.id}')" title="Remove">
                            <i class="bi bi-trash" style="font-size: 0.8rem;"></i>
                        </button>
                    </div>
                </div>
                ${entry.description ? `<div class="mt-2 pt-2 border-top text-secondary" style="font-size: 0.78rem; border-color: #f1f5f9 !important;">${entry.description}</div>` : ''}
            </div>`;
        });

        $('#sessionEntries').html(html);
        
        // Update summary
        updateSessionSummary(entries, totalMinutes);
    }

    function updateSessionSummary(entries, totalMinutes) {
        if (entries.length === 0) return;
        
        const entryTypeId = entries[0].entry_type_id;
        const entryType = $('#entry_type_id option[value="' + entryTypeId + '"]');
        const expectedHours = parseInt(entryType.data('hours')) || 0;
        const expectedMinutes = expectedHours * 60;
        
        const totalHours = Math.floor(totalMinutes / 60);
        const totalMins = totalMinutes % 60;
        
        $('#totalTime').text(`${totalHours}h ${totalMins}m`);
        $('#expectedTime').text(`${expectedHours}h 0m`);
        
        let statusClass = 'bg-warning';
        let statusText = 'Incomplete';
        
        if (totalMinutes >= expectedMinutes) {
            statusClass = 'bg-success';
            statusText = 'Complete';
        } else {
            statusClass = 'bg-warning';
            statusText = 'Incomplete';
        }
        
        // Always enable submit button - let server-side validation handle the timing check
        $('#submitBtn').prop('disabled', false);
        
        $('#timeStatus').removeClass().addClass('badge ' + statusClass).text(statusText);
        $('#sessionSummary').show();
    }

    // Entry type change handler
    $('#entry_type_id').change(function() {
        selectedEntryType = $(this).val();
        if (selectedEntryType) {
            loadSessionEntries();
        }
    });

    // Date change handler for validation
    $('#work_date').change(function() {
        const selectedDate = $(this).val();
        if (selectedDate) {
            $.post("{{ route('worklog.check-date') }}", {
                date: selectedDate,
                _token: '{{ csrf_token() }}'
            }, function(response) {
                if (!response.valid) {
                    showAlert('error', response.message);
                    $('#work_date').val('');
                }
            }).fail(function() {
                showAlert('error', 'Error validating date.');
            });
        }
    });

    // Customer change handler - load projects
    $('#customer_id').change(function() {
        let customerId = $(this).val();
        if (customerId) {
            $.get(`/worklog/projects-only/customer/${customerId}`, function (data) {
                let options = '<option value="">Select Project</option>';
                $.each(data, function (i, row) {
                    options += `<option value="${row.name}">${row.name}</option>`;
                });
                $('#project_name').html(options);
                $('#service_id').html('<option value="">Select Service</option>');
                $('#module_id').html('<option value="">Select Module</option>');
            });
        } else {
            $('#project_name').html('<option value="">Select Project</option>');
            $('#service_id').html('<option value="">Select Service</option>');
            $('#module_id').html('<option value="">Select Module</option>');
        }
    });

    // Project change handler - load services list by customer+project
    $('#project_name').change(function() {
        let customerId = $('#customer_id').val();
        let projectName = $(this).val();
        if (customerId && projectName) {
            $.get(`/worklog/services/customer/${customerId}?project_name=${encodeURIComponent(projectName)}`)
                .done(function (data) {
                    let options = '<option value="">Select Service</option>';
                    if (data && data.length > 0) {
                        $.each(data, function (i, svc) {
                            options += `<option value="${svc.id}">${svc.name}</option>`;
                        });
                    } else {
                        options += '<option value="" disabled>No services available for this project</option>';
                    }
                    $('#service_id').html(options);
                    // store selected project_name for submission mapping
                    $('#service_id').data('selectedProjectName', projectName);
                    $('#module_id').html('<option value="">Select Module</option>');
                })
                .fail(function (xhr, status, error) {
                    console.error('Error loading services:', error, xhr.responseText);
                    $('#service_id').html('<option value="">Error loading services</option>');
                $('#module_id').html('<option value="">Select Module</option>');
            });
        } else {
            $('#service_id').html('<option value="">Select Service</option>');
            $('#module_id').html('<option value="">Select Module</option>');
        }
    });

    // Service change handler - load modules
    $('#service_id').change(function() {
        let serviceId = $(this).val();
        if (serviceId) {
            $.get(`/worklog/modules/${serviceId}`)
                .done(function (data) {
                let options = '<option value="">Select Module</option>';
                $.each(data, function (i, module) {
                    options += `<option value="${module.id}">${module.name}</option>`;
                });
                $('#module_id').html(options);
                })
                .fail(function (xhr, status, error) {
                    console.error('Error loading modules:', error);
                    $('#module_id').html('<option value="">Error loading modules</option>');
            });
        } else {
            $('#module_id').html('<option value="">Select Module</option>');
        }
    });

    // Form submission
    $('#worklogForm').submit(function (e) {
        e.preventDefault();
        
        $.post("{{ route('worklog.add-to-session') }}", {
            work_date: $('#work_date').val(),
            entry_type_id: $('#entry_type_id').val(),
            customer_id: $('#customer_id').val(),
            project_name: $('#project_name').val(),
            service_id: $('#service_id').val(),
            module_id: $('#module_id').val(),
            hours: $('#hours').val(),
            minutes: $('#minutes').val(),
            description: $('#description').val(),
            _token: '{{ csrf_token() }}'
        }, function (response) {
            if (response.success) {
                const preservedWorkDate = $('#work_date').val();
                $('#worklogForm')[0].reset();
                $('#work_date').val(preservedWorkDate || new Date().toISOString().split('T')[0]);
                // Set the entry type dropdown to match the session
                $('#entry_type_id').val(response.entry.entry_type_id);
                loadSessionEntries();
                showAlert('success', response.message);
            }
        }).fail(function (xhr) {
            if (xhr.responseJSON && xhr.responseJSON.message) {
                showAlert('error', xhr.responseJSON.message);
            } else {
                showAlert('error', 'Error adding entry to session.');
            }
        });
    });


});

function removeFromSession(entryId) {
    $.post("{{ route('worklog.remove-from-session') }}", {
        entry_id: entryId,
        _token: '{{ csrf_token() }}'
    }, function (response) {
        if (response.success) {
            loadSessionEntries();
            // If no entries left, reset entry type dropdown
            if (response.total_entries === 0) {
                $('#entry_type_id').val('');
            }
            showAlert('success', response.message);
        }
    }).fail(function (xhr) {
        if (xhr.responseJSON && xhr.responseJSON.message) {
            showAlert('error', xhr.responseJSON.message);
        } else {
            showAlert('error', 'Error removing entry from session.');
        }
    });
}

function clearSession() {
    if (confirm('Are you sure you want to clear all session entries?')) {
        $.post("{{ route('worklog.clear-session') }}", {
            _token: '{{ csrf_token() }}'
        }, function (response) {
            if (response.success) {
                $('#entry_type_id').val(''); // Reset entry type dropdown
                loadSessionEntries();
                showAlert('success', response.message);
            }
        }).fail(function (xhr) {
            if (xhr.responseJSON && xhr.responseJSON.message) {
                showAlert('error', xhr.responseJSON.message);
            } else {
                showAlert('error', 'Error clearing session.');
            }
        });
    }
}

function loadSessionEntries() {
    $.get("{{ route('worklog.session-entries') }}", function (data) {
        displaySessionEntries(data);
        // Set entry type dropdown if there are entries
        if (data.length > 0) {
            $('#entry_type_id').val(data[0].entry_type_id);
        }
    });
}

function displaySessionEntries(entries) {
    if (entries.length === 0) {
        $('#sessionEntries').html('<p class="text-muted text-center">No entries in session</p>');
        $('#sessionSummary').hide();
        return;
    }

    let html = '';
    let totalMinutes = 0;
    
    $.each(entries, function (i, entry) {
        totalMinutes += entry.total_minutes;
        html += `<div class="border rounded p-2 mb-2">
            <div class="d-flex justify-content-between align-items-start">
                <div class="flex-grow-1">
                    <strong>${entry.customer_name || 'N/A'}</strong> - ${entry.service_name || entry.project_name || 'N/A'}<br>
                    <small class="text-muted">${entry.module_name}</small><br>
                    <small>${entry.hours}h ${entry.minutes}m</small>
                </div>
                <button class="btn btn-sm btn-outline-danger" onclick="removeFromSession('${entry.id}')">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
            <div class="mt-1">
                <small>${entry.description}</small>
            </div>
        </div>`;
    });

    $('#sessionEntries').html(html);
    
    // Update summary
    updateSessionSummary(entries, totalMinutes);
}


function submitWorklog() {
    const workDate = $('#work_date').val();
    
    if (!workDate) {
        showAlert('error', 'Please select date.');
        return;
    }
    
    // Get entry type from session entries
    $.get("{{ route('worklog.session-entries') }}", function (entries) {
        console.log('Session entries:', entries); // Debug log
        
        if (entries.length === 0) {
            showAlert('error', 'No entries in session to submit.');
            return;
        }
        
        const entryTypeId = entries[0].entry_type_id;
        console.log('Entry type ID:', entryTypeId); // Debug log
        
        if (!entryTypeId) {
            showAlert('error', 'Entry type not found in session.');
            return;
        }
        
        // Submit the worklog
        $.post("{{ route('worklog.submit') }}", {
            work_date: workDate,
            entry_type_id: entryTypeId,
            _token: '{{ csrf_token() }}'
        }, function (response) {
            if (response.success) {
                // Clear frontend form
                $('#worklogForm')[0].reset();
                $('#work_date').val(new Date().toISOString().split('T')[0]);
                $('#entry_type_id').val('');
                $('#customer_id').val('');
                $('#service_id').html('<option value="">Select Service</option>');
                $('#module_id').html('<option value="">Select Module</option>');
                $('#hours').val('');
                $('#minutes').val('');
                $('#description').val('');
                
                // Clear session entries display
                $('#sessionEntries').html('<p class="text-muted text-center">No entries in session</p>');
                $('#sessionSummary').hide();
                

                
                // Show success message
                showAlert('success', 'Worklog submitted successfully! Session cleared.');
            }
        }).fail(function (xhr) {
            if (xhr.responseJSON && xhr.responseJSON.message) {
                showAlert('error', xhr.responseJSON.message);
            } else {
                showAlert('error', 'Error submitting worklog.');
            }
        });
    });
}
</script>
@endpush
