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
        <div class="row g-3" id="demoResourcesContainer">
            <div class="col-12 text-center py-5 text-muted">Loading demo slots...</div>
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
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="bookingsTableBody">
                            <tr><td colspan="8" class="text-center py-4 text-muted">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Book Demo Slot Modal -->
<div class="modal fade" id="bookSlotModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:#434AFA;color:#fff;">
                <h5 class="modal-title" style="font-size:15px;font-weight:700;">Book Demo Slot</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="bookSlotForm">
                @csrf
                <input type="hidden" name="demo_employee_id" id="book_demo_employee_id">
                <input type="hidden" name="booking_date" id="book_date">
                <input type="hidden" name="demo_slot_id" id="book_slot_id">
                <div class="modal-body">
                    <div class="alert alert-light border py-2 px-3 mb-3" style="font-size:12.5px;">
                        <strong id="book_summary_emp"></strong> • <span id="book_summary_date"></span> • <span id="book_summary_slot" class="text-primary fw-semibold"></span>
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
@endsection

@push('scripts')
<script>
$(function() {
    const isAdmin = @json($isAdmin);
    const currentUserId = @json($currentUserId);
    let activeTab = 'calendar';

    function loadSlots() {
        const date = $('#demoDate').val();
        const demo_employee_id = $('#demoEmployeeFilter').val();
        $.get("{{ route('demo-calendar.slots') }}", { date, demo_employee_id }, function(res) {
            if (!res.resources || res.resources.length === 0) {
                $('#demoResourcesContainer').html('<div class="col-12 text-center py-5 text-muted">No active demo resource employees found.</div>');
                return;
            }
            let html = '';
            res.resources.forEach(emp => {
                const canToggleBusy = isAdmin || (emp.user_id && Number(emp.user_id) === Number(currentUserId));
                let badge = '';
                if (emp.is_on_leave) {
                    badge = '<span class="badge bg-warning text-dark">Employee on Leave</span>';
                } else if (emp.is_full_day_busy) {
                    badge = '<span class="badge bg-secondary">Full Day Busy</span>';
                }

                let busyBtn = '';
                if (canToggleBusy && !emp.is_on_leave) {
                    busyBtn = `<button type="button" class="btn btn-xs btn-outline-secondary ms-auto" style="font-size:11px;padding:2px 8px;" onclick="toggleBusy(${emp.id}, null)">${emp.is_full_day_busy ? 'Unmark Full Day Busy' : 'Mark Full Day Busy'}</button>`;
                }

                let slotsHtml = '';
                emp.slots.forEach(s => {
                    let cls = 'btn-outline-success';
                    let sub = 'Available';
                    let clickAttr = `onclick="openBookModal(${emp.id}, '${emp.name.replace(/'/g, "\\'")}', ${s.slot_id}, '${s.label}')"`;

                    if (s.state === 'on_leave') {
                        cls = 'btn-outline-warning disabled';
                        sub = 'On Leave';
                        clickAttr = '';
                    } else if (s.state === 'busy') {
                        cls = 'btn-secondary';
                        sub = s.block_reason || 'Busy';
                        clickAttr = canToggleBusy ? `onclick="toggleBusy(${emp.id}, ${s.slot_id})"` : 'disabled';
                    } else if (s.state === 'booked_by_me') {
                        cls = 'btn-primary';
                        sub = s.booking.title;
                        clickAttr = '';
                    } else if (s.state === 'booked') {
                        cls = 'btn-outline-danger';
                        sub = isAdmin ? `${s.booking.title} (${s.booking.booked_by})` : `Booked (${s.booking.booked_by})`;
                        clickAttr = '';
                    }

                    slotsHtml += `
                        <div class="col-6 col-md-4 col-lg-3">
                            <button type="button" class="btn btn-sm ${cls} w-100 text-start p-2" style="border-radius:8px;min-height:54px;" ${clickAttr}>
                                <div class="fw-bold" style="font-size:12px;">${s.label}</div>
                                <div class="text-truncate" style="font-size:11px;opacity:0.9;">${sub}</div>
                            </button>
                        </div>
                    `;
                });

                html += `
                    <div class="col-12">
                        <div class="card border-0 shadow-sm" style="border-radius:12px;">
                            <div class="card-header bg-white d-flex align-items-center gap-2 py-2" style="border-bottom:1px solid #f1f5f9;">
                                <strong style="font-size:14px;">${emp.name}</strong>
                                <span class="text-muted" style="font-size:12px;">(${emp.employee_code || ''})</span>
                                ${badge}
                                ${busyBtn}
                            </div>
                            <div class="card-body">
                                <div class="row g-2">${slotsHtml}</div>
                            </div>
                        </div>
                    </div>
                `;
            });
            $('#demoResourcesContainer').html(html);
        });
    }

    function loadBookings(scope) {
        $.get("{{ route('demo-calendar.bookings') }}", { scope }, function(res) {
            const rows = res.data?.data || [];
            if (!rows.length) {
                $('#bookingsTableBody').html('<tr><td colspan="8" class="text-center py-4 text-muted">No bookings found.</td></tr>');
                return;
            }
            let html = '';
            rows.forEach(b => {
                const statusBadge = b.status === 'completed' ? 'bg-success' : (b.status === 'cancelled' ? 'bg-danger' : 'bg-primary');
                const actionBtns = b.status === 'scheduled'
                    ? `<button class="btn btn-xs btn-outline-success me-1" onclick="updateBookingStatus(${b.id}, 'completed')">Complete</button>
                       <button class="btn btn-xs btn-outline-danger" onclick="updateBookingStatus(${b.id}, 'cancelled')">Cancel</button>`
                    : '-';
                html += `
                    <tr>
                        <td>${b.booking_date ? b.booking_date.substring(0, 10) : '-'}</td>
                        <td>${b.slot ? b.slot.label : '-'}</td>
                        <td>${b.demo_employee ? b.demo_employee.name : '-'}</td>
                        <td class="fw-semibold">${b.title}</td>
                        <td>${b.client_name || '-'} ${b.source_type ? `<span class="badge bg-light text-dark border">${b.source_type} #${b.source_id || ''}</span>` : ''}</td>
                        <td>${b.booked_by ? b.booked_by.name : '-'}</td>
                        <td><span class="badge ${statusBadge}">${b.status}</span></td>
                        <td>${actionBtns}</td>
                    </tr>
                `;
            });
            $('#bookingsTableBody').html(html);
        });
    }

    window.openBookModal = function(empId, empName, slotId, slotLabel) {
        $('#book_demo_employee_id').val(empId);
        $('#book_date').val($('#demoDate').val());
        $('#book_slot_id').val(slotId);
        $('#book_summary_emp').text(empName);
        $('#book_summary_date').text($('#demoDate').val());
        $('#book_summary_slot').text(slotLabel);
        $('#bookSlotForm')[0].reset();
        $('#book_demo_employee_id').val(empId);
        $('#book_date').val($('#demoDate').val());
        $('#book_slot_id').val(slotId);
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

    window.updateBookingStatus = function(id, status) {
        $.ajax({
            url: `/demo-calendar/${id}/status`,
            method: 'PATCH',
            data: { _token: '{{ csrf_token() }}', status },
            success: function() {
                loadBookings(activeTab);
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
