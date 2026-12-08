@extends('layouts.app')

@section('title', 'Demo Calendar')
@section('page_title', 'Demo Calendar')

@section('content')
<div class="container-fluid px-2">
    <!-- Top Tabs -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-sm btn-primary demo-tab-btn" data-tab="calendar" style="background:#434AFA;border-color:#434AFA;border-radius:6px;font-weight:600;">
                <i class="bi bi-calendar3 me-1"></i> Slot Calendar
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary bg-white text-dark border demo-tab-btn" data-tab="my" style="border-radius:6px;font-weight:600;">
                <i class="bi bi-person-check me-1"></i> My Bookings
            </button>
            @if($isAdmin)
            <button type="button" class="btn btn-sm btn-outline-secondary bg-white text-dark border demo-tab-btn" data-tab="all" style="border-radius:6px;font-weight:600;">
                <i class="bi bi-grid me-1"></i> All Bookings
            </button>
            @endif
        </div>

        <div class="d-flex align-items-center gap-2" id="calendarControls">
            <input type="date" id="demoDate" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" style="width:155px;">
            <select id="demoEmployeeFilter" class="form-select form-select-sm" style="width:200px;">
                <option value="">All Demo Resources</option>
                @foreach($demoEmployees as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->name }} ({{ $emp->employee_code }})</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Tab 1: Slot Calendar -->
    <div id="tab-calendar">
        <div class="row g-3 align-items-stretch" style="min-height:calc(100vh - 175px);">
            <div class="col-lg-3 d-flex">
                <div class="card border-0 shadow-sm w-100 h-100" style="border-radius:12px;">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid #f1f5f9;">
                        <strong style="font-size:14px;">Time Slots</strong>
                        <span class="badge bg-light text-dark border" id="demoResourceCountBadge" style="font-size:11px;"></span>
                    </div>
                    <div class="card-body p-2" style="overflow-y:auto;">
                        <div class="d-flex flex-column gap-2" id="demoResourcesContainer">
                            <div class="text-center py-4 text-muted">Loading demo slots...</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-9 d-flex">
                <div class="card border-0 shadow-sm w-100 h-100" style="border-radius:12px;">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid #f1f5f9;">
                        <div>
                            <strong style="font-size:15px;">Booked Slots Schedule</strong>
                            <span class="text-muted ms-2" id="selectedDateLabel" style="font-size:12.5px;"></span>
                        </div>
                        <span class="text-muted" style="font-size:11.5px;">Click any slot on the left to book</span>
                    </div>
                    <div class="card-body p-3">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle mb-0" style="font-size:13px;" id="dayScheduleTable">
                                <thead class="table-light" id="dayScheduleHead"></thead>
                                <tbody id="dayScheduleBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab 2 & 3: Bookings Table (My / All) -->
    <div id="tab-bookings" style="display:none;">
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size:13px;">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Slot</th>
                                <th>Demo Resource</th>
                                <th>Title / Agenda</th>
                                <th>Client / Source</th>
                                <th>Booked By</th>
                                <th>Status</th>
                                <th>Cancel Reason</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="bookingsTableBody">
                            <tr><td colspan="9" class="text-center py-4 text-muted">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Book Demo Slot Modal -->
<div class="modal fade" id="bookSlotModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:#434AFA;color:#fff;">
                <h5 class="modal-title" style="font-size:15px;font-weight:700;">Book Demo Slot</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="bookSlotForm">
                @csrf
                <input type="hidden" name="booking_date" id="book_date">
                <input type="hidden" name="demo_slot_id" id="book_slot_id">
                <div class="modal-body">
                    <div class="alert alert-light border py-2 px-3 mb-3" style="font-size:12.5px;">
                        <strong id="book_summary_date"></strong> • <span id="book_summary_slot" class="text-primary fw-semibold"></span>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold" style="font-size:12.5px;">Assign Demo Employee <span class="text-danger">*</span></label>
                        <select class="form-select form-select-sm" name="demo_employee_id" id="book_demo_employee_id" required>
                            <option value="">Select Demo Employee...</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold" style="font-size:12.5px;">Title / Agenda <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" name="title" id="book_title" required placeholder="e.g. Product Demo for Acme Corp">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:12.5px;">Source Type</label>
                            <select class="form-select form-select-sm" name="source_type" id="book_source_type">
                                <option value="">None / Manual</option>
                                <option value="SalesRecord">Sales Lead</option>
                                <option value="Prospectus">Prospectus</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:12.5px;">Select Record</label>
                            <select class="form-select form-select-sm" name="source_id" id="book_source_id">
                                <option value="">Select...</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:12.5px;">Client Name</label>
                            <input type="text" class="form-control form-control-sm" name="client_name" id="book_client_name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:12.5px;">Client Phone</label>
                            <input type="text" class="form-control form-control-sm" name="client_phone" id="book_client_phone">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold" style="font-size:12.5px;">Notes</label>
                        <textarea class="form-control form-control-sm" name="notes" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary" style="background:#434AFA;border-color:#434AFA;">Confirm Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Cancel Booking Modal -->
<div class="modal fade" id="cancelBookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" style="font-size:15px;font-weight:700;">Cancel Demo Booking</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="cancelBookingForm">
                <input type="hidden" id="cancel_booking_id">
                <div class="modal-body">
                    <label class="form-label fw-semibold" style="font-size:13px;">Cancellation Reason <span class="text-danger">*</span></label>
                    <textarea class="form-control form-control-sm" id="cancel_reason_input" rows="3" required placeholder="Enter reason for cancelling this demo..."></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-sm btn-danger">Confirm Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function() {
    const isAdmin = @json($isAdmin);
    const currentUserId = @json($currentUserId);
    let activeTab = 'calendar';
    let lastResourcesData = [];
    let calDate = new Date($('#demoDate').val() + 'T00:00:00');

    function renderMiniCalendar() {
        const year = calDate.getFullYear();
        const month = calDate.getMonth();
        const selectedStr = $('#demoDate').val();
        const monthNames = ['January','February','March','April','May','June','July','August','September','October','November','December'];
        $('#calMonthLabel').text(`${monthNames[month]} ${year}`);

        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        let gridHtml = '';
        for (let i = 0; i < firstDay; i++) {
            gridHtml += '<div></div>';
        }
        for (let d = 1; d <= daysInMonth; d++) {
            const mm = String(month + 1).padStart(2, '0');
            const dd = String(d).padStart(2, '0');
            const dateStr = `${year}-${mm}-${dd}`;
            const isSel = dateStr === selectedStr;
            gridHtml += `<button type="button" class="btn btn-sm ${isSel ? 'btn-primary' : 'btn-light'} p-2 d-flex align-items-center justify-content-center" style="font-size:13px;font-weight:600;min-height:52px;border-radius:8px;${isSel ? 'background:#434AFA;border-color:#434AFA;' : ''}" onclick="selectCalDate('${dateStr}')">${d}</button>`;
        }
        $('#miniCalGrid').html(gridHtml);
        $('#selectedDateLabel').text(selectedStr);
    }

    window.selectCalDate = function(dateStr) {
        $('#demoDate').val(dateStr);
        renderMiniCalendar();
        loadSlots();
    };

    $('#calPrevMonth').on('click', function() { calDate.setMonth(calDate.getMonth() - 1); renderMiniCalendar(); });
    $('#calNextMonth').on('click', function() { calDate.setMonth(calDate.getMonth() + 1); renderMiniCalendar(); });

    function loadSlots() {
        const date = $('#demoDate').val();
        const demo_employee_id = $('#demoEmployeeFilter').val();
        renderMiniCalendar();
        $.get("{{ route('demo-calendar.slots') }}", { date, demo_employee_id }, function(res) {
            lastResourcesData = res.resources || [];
            const slots = res.slots || [];
            $('#demoResourceCountBadge').text(`${lastResourcesData.length} Demo Resource(s)`);

            if (!slots.length) {
                $('#demoResourcesContainer').html('<div class="col-12 text-center py-4 text-muted">No active demo slots configured.</div>');
                return;
            }
            if (!lastResourcesData.length) {
                $('#demoResourcesContainer').html('<div class="col-12 text-center py-4 text-muted">No active demo resource employees found.</div>');
                return;
            }

            let html = '';
            slots.forEach(slot => {
                let availCount = 0;
                lastResourcesData.forEach(emp => {
                    const s = emp.slots.find(x => Number(x.slot_id) === Number(slot.id));
                    if (s && s.state === 'available') availCount++;
                });

                const hasAvail = availCount > 0;
                const cls = hasAvail ? 'btn-outline-success' : 'btn-outline-secondary';
                html += `
                    <button type="button" class="btn btn-sm ${cls} w-100 text-start p-2 d-flex justify-content-between align-items-center" style="border-radius:8px;" onclick="openBookModal(${slot.id}, '${slot.label.replace(/'/g, "\\'")}')">
                        <span class="fw-bold" style="font-size:12px;"><i class="bi bi-clock me-1"></i>${slot.label}</span>
                        <span style="font-size:11px;opacity:0.9;">${availCount}/${lastResourcesData.length}</span>
                    </button>
                `;
            });
            $('#demoResourcesContainer').html(html);

            // Render Booked Slots Table (only booked ones)
            $('#dayScheduleHead').html('<tr><th>Time Slot</th><th>Demo Employee</th><th>Title / Agenda</th><th>Booked By</th></tr>');

            let bodyHtml = '';
            slots.forEach(slot => {
                lastResourcesData.forEach(emp => {
                    const s = emp.slots.find(x => Number(x.slot_id) === Number(slot.id));
                    if (s && (s.state === 'booked' || s.state === 'booked_by_me') && s.booking) {
                        bodyHtml += `
                            <tr>
                                <td class="fw-semibold text-nowrap">${slot.label}</td>
                                <td>${emp.name}</td>
                                <td><span class="badge bg-danger">${s.booking.title}</span></td>
                                <td>${s.booking.booked_by || '-'}</td>
                            </tr>
                        `;
                    }
                });
            });
            $('#dayScheduleBody').html(bodyHtml || '<tr><td colspan="4" class="text-center text-muted py-3">No booked slots for this date.</td></tr>');
        });
    }

    function loadBookings(scope) {
        $.get("{{ route('demo-calendar.bookings') }}", { scope }, function(res) {
            const rows = res.data?.data || [];
            if (!rows.length) {
                $('#bookingsTableBody').html('<tr><td colspan="9" class="text-center py-4 text-muted">No bookings found.</td></tr>');
                return;
            }
            let html = '';
            rows.forEach(b => {
                const statusBadge = b.status === 'completed' ? 'bg-success' : (b.status === 'cancelled' ? 'bg-danger' : 'bg-primary');
                const actionBtns = b.status === 'scheduled'
                    ? `<button class="btn btn-xs btn-outline-success me-1" onclick="updateBookingStatus(${b.id}, 'completed')">Complete</button>
                       <button class="btn btn-xs btn-outline-danger" onclick="openCancelModal(${b.id})">Cancel</button>`
                    : '-';
                const reasonText = b.status === 'cancelled' && b.cancel_reason ? b.cancel_reason : '-';
                html += `
                    <tr>
                        <td>${b.booking_date ? b.booking_date.substring(0, 10) : '-'}</td>
                        <td>${b.slot ? b.slot.label : '-'}</td>
                        <td>${b.demo_employee ? b.demo_employee.name : '-'}</td>
                        <td class="fw-semibold">${b.title}</td>
                        <td>${b.client_name || '-'} ${b.source_type ? `<span class="badge bg-light text-dark border">${b.source_type} #${b.source_id || ''}</span>` : ''}</td>
                        <td>${b.booked_by ? b.booked_by.name : '-'}</td>
                        <td><span class="badge ${statusBadge}">${b.status}</span></td>
                        <td class="text-muted">${reasonText}</td>
                        <td>${actionBtns}</td>
                    </tr>
                `;
            });
            $('#bookingsTableBody').html(html);
        });
    }

    window.openBookModal = function(slotId, slotLabel, preselectEmpId = null) {
        $('#bookSlotForm')[0].reset();
        $('#book_date').val($('#demoDate').val());
        $('#book_slot_id').val(slotId);
        $('#book_summary_date').text($('#demoDate').val());
        $('#book_summary_slot').text(slotLabel);

        let empOpts = '<option value="">Select Demo Employee...</option>';
        let tableRows = '';
        lastResourcesData.forEach(emp => {
            const s = emp.slots.find(x => Number(x.slot_id) === Number(slotId));
            const state = s ? s.state : 'available';
            const disabled = state !== 'available' ? 'disabled' : '';
            const suffix = state === 'on_leave' ? ' (On Leave)' : (state === 'busy' ? ' (Busy)' : (state !== 'available' ? ' (Booked)' : ' (Available)'));
            empOpts += `<option value="${emp.id}" ${disabled}>${emp.name}${suffix}</option>`;

            let badge = '<span class="badge bg-success">Available</span>';
            let details = '-';
            if (state === 'on_leave') {
                badge = '<span class="badge bg-warning text-dark">On Leave</span>';
                details = 'Approved leave';
            } else if (state === 'busy') {
                badge = '<span class="badge bg-secondary">Busy</span>';
                details = s.block_reason || 'Marked busy';
            } else if (state === 'booked_by_me' || state === 'booked') {
                badge = '<span class="badge bg-danger">Booked</span>';
                details = s.booking ? `${s.booking.title} (${s.booking.booked_by})` : 'Booked';
            }
            tableRows += `<tr><td>${emp.name}</td><td>${badge}</td><td>${details}</td></tr>`;
        });
        $('#book_demo_employee_id').html(empOpts);
        if (preselectEmpId) {
            $('#book_demo_employee_id').val(preselectEmpId);
        }
        $('#slotAssignedTableBody').html(tableRows || '<tr><td colspan="3" class="text-center text-muted">No demo resources</td></tr>');
        $('#bookSlotModal').modal('show');
    };

    window.toggleBusy = function(empId, slotId) {
        $.post("{{ route('demo-calendar.toggle-busy') }}", {
            _token: '{{ csrf_token() }}',
            demo_employee_id: empId,
            block_date: $('#demoDate').val(),
            demo_slot_id: slotId
        }, function() {
            loadSlots();
        }).fail(function(xhr) {
            alert(xhr.responseJSON?.message || 'Action failed.');
        });
    };

    window.openCancelModal = function(id) {
        $('#cancel_booking_id').val(id);
        $('#cancel_reason_input').val('');
        $('#cancelBookingModal').modal('show');
    };

    $('#cancelBookingForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#cancel_booking_id').val();
        const reason = $('#cancel_reason_input').val().trim();
        if (!reason) {
            alert('Cancellation reason is required.');
            return;
        }
        $('#cancelBookingModal').modal('hide');
        updateBookingStatus(id, 'cancelled', reason);
    });

    window.updateBookingStatus = function(id, status, cancelReason = null) {
        $.ajax({
            url: `/demo-calendar/${id}/status`,
            method: 'PATCH',
            data: { _token: '{{ csrf_token() }}', status, cancel_reason: cancelReason },
            success: function() {
                loadBookings(activeTab);
            },
            error: function(xhr) {
                alert(xhr.responseJSON?.message || 'Failed to update status.');
            }
        });
    };

    $('#book_source_type').on('change', function() {
        const sourceType = $(this).val();
        if (!sourceType) {
            $('#book_source_id').html('<option value="">Select...</option>');
            return;
        }
        $.get("{{ route('whatsapp-campaigns.source-data') }}", { source_type: sourceType }, function(res) {
            let opts = '<option value="">Select...</option>';
            const items = res.data || [];
            items.forEach(item => {
                opts += `<option value="${item.id}" data-name="${item.name || ''}" data-phone="${item.phone || ''}">${item.name || 'Record #' + item.id} (${item.phone || '-'})</option>`;
            });
            $('#book_source_id').html(opts);
        });
    });

    $('#book_source_id').on('change', function() {
        const opt = $(this).find(':selected');
        if (opt.data('name')) $('#book_client_name').val(opt.data('name'));
        if (opt.data('phone')) $('#book_client_phone').val(opt.data('phone'));
    });

    $('#bookSlotForm').on('submit', function(e) {
        e.preventDefault();
        $.post("{{ route('demo-calendar.store') }}", $(this).serialize(), function() {
            $('#bookSlotModal').modal('hide');
            loadSlots();
        }).fail(function(xhr) {
            alert(xhr.responseJSON?.message || 'Failed to book slot.');
        });
    });

    $('.demo-tab-btn').on('click', function() {
        activeTab = $(this).data('tab');
        $('.demo-tab-btn').removeClass('btn-primary').addClass('btn-outline-secondary bg-white text-dark border').css({background:'', borderColor:''});
        $(this).removeClass('btn-outline-secondary bg-white text-dark border').addClass('btn-primary').css({background:'#434AFA', borderColor:'#434AFA'});

        if (activeTab === 'calendar') {
            $('#tab-calendar, #calendarControls').show();
            $('#tab-bookings').hide();
            loadSlots();
        } else {
            $('#tab-calendar, #calendarControls').hide();
            $('#tab-bookings').show();
            loadBookings(activeTab);
        }
    });

    $('#demoDate, #demoEmployeeFilter').on('change', loadSlots);
    loadSlots();
});
</script>
@endpush
