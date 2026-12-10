@extends('layouts.app')

@section('title', 'Appointment Booking')
@section('page_title', 'Appointment Booking')

@section('content')
<div class="container-fluid px-2">


    <!-- Tab 1: Slot Calendar -->
    <div id="tab-calendar" style="display:none;">
        <div class="row g-3 align-items-stretch" style="min-height:calc(100vh - 175px);">
            <div class="col-lg-3 d-flex">
                <div class="card border-0 shadow-sm w-100 h-100" style="border-radius:12px;">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid #f1f5f9;">
                        <strong style="font-size:14px;">Time Slots</strong>
                        <input type="date" id="demoDate" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" style="width:140px;">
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

    <!-- Tab 2: My Bookings (Today's Demos) -->
    <div id="tab-my-calendar" style="display:none;">
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid #f1f5f9;">
                <div>
                    <strong style="font-size:15px;">My Demos</strong>
                    <span class="text-muted ms-2" id="myDemoDateLabel" style="font-size:12.5px;"></span>
                </div>
                <input type="date" id="myDemoDate" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" style="width:155px;">
            </div>
            <div class="card-body p-3">
                <div class="border rounded overflow-hidden" id="myCalGrid"></div>
            </div>
        </div>
    </div>

    <!-- Tab 3: All Bookings (7-Day Weekly Calendar Grid) -->
    <div id="tab-bookings">
        <div class="card border-0 shadow-sm mb-3" style="border-radius:12px;">
            <div class="card-body py-2 px-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm text-white fw-semibold" id="allThisWeek" style="background:#434AFA;border-color:#434AFA;border-radius:6px;">This Week</button>
                    <button type="button" class="btn btn-sm text-white fw-semibold" id="allPrevWeek" title="Previous Week" style="background:#434AFA;border-color:#434AFA;border-radius:6px;">&laquo; Prev Week</button>
                    <strong id="allWeekLabel" style="font-size:14px;min-width:170px;text-align:center;"></strong>
                    <button type="button" class="btn btn-sm text-white fw-semibold" id="allNextWeek" title="Next Week" style="background:#434AFA;border-color:#434AFA;border-radius:6px;">Next Week &raquo;</button>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <select id="allFilterEmp" class="form-select form-select-sm" style="width:175px;">
                        <option value="">All Demo Resources</option>
                        @foreach($demoEmployees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                        @endforeach
                    </select>
                    <select id="allFilterStatus" class="form-select form-select-sm" style="width:130px;">
                        <option value="">All Status</option>
                        <option value="scheduled">Scheduled</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                    <input type="text" id="allFilterSearch" class="form-control form-control-sm" placeholder="Search title, client..." style="width:180px;">
                    @if($myDemoEmployee)
                    <button type="button" class="btn btn-sm text-white fw-semibold" id="btnOpenBusyModal" style="background:#434AFA;border-color:#434AFA;border-radius:6px;">
                        <i class="bi bi-slash-circle me-1"></i> Mark Busy
                    </button>
                    @endif
                </div>
            </div>
        </div>
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered align-top mb-0" style="font-size:12px;table-layout:fixed;min-width:980px;">
                        <thead class="table-light" id="allWeekHead"></thead>
                        <tbody id="allWeekBody">
                            <tr><td colspan="8" class="text-center py-4 text-muted">Loading weekly calendar...</td></tr>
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
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fw-semibold mb-0" style="font-size:12.5px;">Assign Demo Resources <span class="text-danger">*</span></label>
                            <input type="text" id="book_resource_search" class="form-control form-control-sm" placeholder="Search resource..." style="width:190px;">
                        </div>
                        <div id="book_demo_employees_list" class="border rounded p-2" style="max-height:145px;overflow-y:auto;background:#f8f9fa;"></div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold" style="font-size:12.5px;">Title / Agenda <span class="text-danger">*</span></label>
                        <select class="form-select form-select-sm" name="title" id="book_title" required>
                            <option value="">Select Title / Agenda...</option>
                            @foreach($agendas as $agenda)
                                <option value="{{ $agenda->title }}">{{ $agenda->title }}</option>
                            @endforeach
                        </select>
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
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label fw-semibold mb-0" style="font-size:12.5px;">Select Record</label>
                                <input type="text" id="book_source_search" class="form-control form-control-sm" placeholder="Search record..." style="width:160px;">
                            </div>
                            <select class="form-select form-select-sm" name="source_id" id="book_source_id">
                                <option value="">Select...</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:12.5px;">Client Name</label>
                            <input type="text" class="form-control form-control-sm" name="client_name" id="book_client_name">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:12.5px;">Client Phone</label>
                            <input type="text" class="form-control form-control-sm" name="client_phone" id="book_client_phone">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:12.5px;">Source Email</label>
                            <input type="email" class="form-control form-control-sm" id="book_client_email" readonly placeholder="-">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold" style="font-size:12.5px;">Meeting Link <span class="text-danger">*</span></label>
                        <input type="url" class="form-control form-control-sm" name="meeting_link" id="book_meeting_link" placeholder="https://meet.google.com/..." required>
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
    <div class="modal-dialog modal-lg modal-dialog-centered">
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
<!-- Mark Busy Modal -->
<div class="modal fade" id="markBusyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:#434AFA;color:#fff;">
                <h5 class="modal-title" style="font-size:15px;font-weight:700;">Mark Busy / Unavailable</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="markBusyForm">
                <input type="hidden" id="busy_demo_employee_id" value="{{ $myDemoEmployee->id ?? '' }}">
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label fw-semibold" style="font-size:12.5px;">Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control form-control-sm" id="busy_block_date" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold" style="font-size:12.5px;">Slot (or Full Day)</label>
                        <select class="form-select form-select-sm" id="busy_slot_id">
                            <option value="">Full Day</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold" style="font-size:12.5px;">Reason</label>
                        <input type="text" class="form-control form-control-sm" id="busy_reason" placeholder="e.g. Out of office / Meeting">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-sm btn-primary fw-semibold" style="background:#434AFA;border-color:#434AFA;">Toggle Busy</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- My Booking Detail Modal -->
<div class="modal fade" id="myBookingDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:#434AFA;color:#fff;">
                <h5 class="modal-title" style="font-size:15px;font-weight:700;">Demo Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="myBookingDetailBody" style="font-size:13px;"></div>
        </div>
    </div>
</div>
<!-- Reschedule Booking Modal -->
<div class="modal fade" id="rescheduleBookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:#434AFA;color:#fff;">
                <h5 class="modal-title" style="font-size:15px;font-weight:700;">Request Reschedule</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="rescheduleBookingForm">
                <input type="hidden" id="resched_booking_id">
                <input type="hidden" id="resched_demo_employee_id">
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label fw-semibold" style="font-size:12.5px;">New Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control form-control-sm" id="resched_new_date" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold" style="font-size:12.5px;">New Time Slot <span class="text-danger">*</span></label>
                        <select class="form-select form-select-sm" id="resched_new_slot_id" required>
                            <option value="">Select available slot...</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold" style="font-size:12.5px;">Reschedule Reason <span class="text-danger">*</span></label>
                        <textarea class="form-control form-control-sm" id="resched_reason" rows="2" required placeholder="Enter reason for rescheduling..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-sm btn-primary" style="background:#434AFA;border-color:#434AFA;">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Meeting Link Modal -->
<div class="modal fade" id="meetingLinkModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:#434AFA;color:#fff;">
                <h5 class="modal-title" style="font-size:15px;font-weight:700;">Update Meeting Link</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="meetingLinkForm">
                <input type="hidden" id="mlink_booking_id">
                <div class="modal-body">
                    <label class="form-label fw-semibold" style="font-size:13px;">Meeting Link <span class="text-danger">*</span></label>
                    <input type="url" class="form-control form-control-sm" id="mlink_input" required placeholder="https://meet.google.com/...">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-sm btn-primary" style="background:#434AFA;border-color:#434AFA;">Save Link</button>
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
    let lastSlotsData = [];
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
            lastSlotsData = slots;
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
            $('#dayScheduleHead').html('<tr><th>Time Slot</th><th>Demo Employee</th><th>Title / Agenda</th><th>Booked By</th><th>Meeting Link</th></tr>');

            let bodyHtml = '';
            slots.forEach(slot => {
                lastResourcesData.forEach(emp => {
                    const s = emp.slots.find(x => Number(x.slot_id) === Number(slot.id));
                    if (s && (s.state === 'booked' || s.state === 'booked_by_me') && s.booking) {
                        const mLink = s.booking.meeting_link
                            ? `<a href="${s.booking.meeting_link}" target="_blank" class="btn btn-xs btn-outline-primary me-1" style="font-size:11px;">Join</a>`
                            : '';
                        const addLinkBtn = s.booking.can_manage
                            ? `<button type="button" class="btn btn-xs btn-outline-secondary" style="font-size:11px;" onclick="openMeetingLinkModal(${s.booking.id}, '${(s.booking.meeting_link || '').replace(/'/g, "\\'")}')">${s.booking.meeting_link ? 'Edit' : '+ Add Link'}</button>`
                            : (mLink ? '' : '-');
                        bodyHtml += `
                            <tr>
                                <td class="fw-semibold text-nowrap">${slot.label}</td>
                                <td>${emp.name}</td>
                                <td><span class="badge bg-danger">${s.booking.title}</span></td>
                                <td>${s.booking.booked_by || '-'}</td>
                                <td>${mLink}${addLinkBtn}</td>
                            </tr>
                        `;
                    }
                });
            });
            $('#dayScheduleBody').html(bodyHtml || '<tr><td colspan="5" class="text-center text-muted py-3">No booked slots for this date.</td></tr>');
        });
    }

    let myBookingsCache = [];

    const myDemoEmpId = @json($myDemoEmployee ? $myDemoEmployee->id : null);

    function renderMyCalendar() {
        const selectedDate = $('#myDemoDate').val();
        $('#myDemoDateLabel').text(selectedDate);
        const dayBookings = myBookingsCache.filter(b => b.booking_date && b.booking_date.substring(0, 10) === selectedDate);

        $.get("{{ route('demo-calendar.slots') }}", { date: selectedDate, demo_employee_id: myDemoEmpId }, function(res) {
            lastSlotsData = res.slots || [];
            const myRes = (res.resources || [])[0] || null;
            const slotStates = myRes ? myRes.slots : [];

            let html = '';
            lastSlotsData.forEach(slot => {
                const slotBookings = dayBookings.filter(b => Number(b.demo_slot_id) === Number(slot.id));
                const st = slotStates.find(x => Number(x.slot_id) === Number(slot.id));
                let eventsHtml = '';

                if (slotBookings.length) {
                    slotBookings.forEach(b => {
                        const bg = b.status === 'completed' ? '#16a34a' : (b.status === 'cancelled' ? '#dc2626' : '#434AFA');
                        const joinBtn = (b.status === 'scheduled' && b.meeting_link)
                            ? `<a href="${b.meeting_link}" target="_blank" class="btn btn-sm btn-light text-primary rounded-pill px-3 py-1 fw-semibold me-1 shadow-sm" style="font-size:11.5px;" onclick="event.stopPropagation();"><i class="bi bi-camera-video me-1"></i>Join Meeting</a>`
                            : '';
                        const quickBtns = b.status === 'scheduled'
                            ? `${joinBtn}<button type="button" class="btn btn-sm btn-success rounded-pill px-3 py-1 fw-semibold me-1 shadow-sm" style="font-size:11.5px;" onclick="event.stopPropagation();updateBookingStatus(${b.id}, 'completed')"><i class="bi bi-check-circle me-1"></i>Complete</button>
                               <button type="button" class="btn btn-sm btn-warning text-dark rounded-pill px-3 py-1 fw-semibold me-1 shadow-sm" style="font-size:11.5px;" onclick="event.stopPropagation();openRescheduleModal(${b.id}, ${b.demo_employee_id})"><i class="bi bi-arrow-repeat me-1"></i>Reschedule</button>
                               <button type="button" class="btn btn-sm btn-danger rounded-pill px-3 py-1 fw-semibold me-2 shadow-sm" style="font-size:11.5px;" onclick="event.stopPropagation();openCancelModal(${b.id})"><i class="bi bi-x-circle me-1"></i>Cancel</button>`
                            : '';
                        eventsHtml += `
                            <div class="text-white px-3 py-2 mb-1 d-flex justify-content-between align-items-center shadow-sm" style="background:${bg};border-radius:8px;cursor:pointer;" onclick="openMyBookingAction(${b.id})">
                                <div>
                                    <div class="fw-bold" style="font-size:13px;">${b.title}</div>
                                    <div style="font-size:11.5px;opacity:0.9;">Client: ${b.client_name || '-'} ${b.client_phone ? '• ' + b.client_phone : ''}</div>
                                </div>
                                <div class="d-flex align-items-center">
                                    ${quickBtns}
                                    ${b.status !== 'scheduled' ? `<span class="badge bg-white text-dark text-capitalize">${b.status}</span>` : ''}
                                </div>
                            </div>
                        `;
                    });
                } else if (st && st.state === 'busy') {
                    eventsHtml = `
                        <div class="d-flex justify-content-between align-items-center bg-light border rounded px-3 py-2">
                            <span class="text-secondary fw-semibold" style="font-size:12.5px;"><i class="bi bi-slash-circle me-1"></i>Busy (${st.block_reason || 'Unavailable'})</span>
                            <button type="button" class="btn btn-xs btn-outline-secondary" onclick="quickToggleBusy(${slot.id})">Unmark Busy</button>
                        </div>
                    `;
                } else {
                    eventsHtml = `
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted" style="font-size:12px;opacity:0.6;">No demo scheduled</span>
                            <button type="button" class="btn btn-xs btn-outline-primary" style="border-color:#434AFA;color:#434AFA;font-size:11.5px;" onclick="openBusyForSlot(${slot.id})">Mark Busy</button>
                        </div>
                    `;
                }

                html += `
                    <div class="d-flex border-bottom" style="min-height:64px;">
                        <div class="p-2 bg-light border-end fw-semibold text-muted d-flex align-items-center justify-content-center text-center" style="width:150px;flex-shrink:0;font-size:12px;">
                            ${slot.label}
                        </div>
                        <div class="p-2 flex-grow-1 d-flex flex-column justify-content-center bg-white">
                            ${eventsHtml}
                        </div>
                    </div>
                `;
            });
            $('#myCalGrid').html(html);
        });
    }

    window.openBusyForSlot = function(slotId) {
        $('#busy_block_date').val($('#myDemoDate').val());
        let slotOpts = '<option value="">Full Day</option>';
        lastSlotsData.forEach(s => {
            slotOpts += `<option value="${s.id}">${s.label}</option>`;
        });
        $('#busy_slot_id').html(slotOpts).val(slotId);
        $('#markBusyModal').modal('show');
    };

    window.quickToggleBusy = function(slotId) {
        $.post("{{ route('demo-calendar.toggle-busy') }}", {
            _token: '{{ csrf_token() }}',
            demo_employee_id: myDemoEmpId,
            block_date: $('#myDemoDate').val(),
            demo_slot_id: slotId
        }, function() {
            renderMyCalendar();
        });
    };

    window.openMyBookingAction = function(id) {
        const b = myBookingsCache.find(x => Number(x.id) === Number(id));
        if (!b) return;
        const badgeCls = b.status === 'completed' ? 'bg-success' : (b.status === 'cancelled' ? 'bg-danger' : 'bg-primary');
        $('#myBookingDetailBody').html(`
            <table class="table table-bordered table-sm align-middle mb-0" style="font-size:13px;">
                <tbody>
                    <tr>
                        <th class="table-light" style="width:18%;">Date</th>
                        <td style="width:32%;">${b.booking_date ? b.booking_date.substring(0, 10) : '-'}</td>
                        <th class="table-light" style="width:18%;">Time Slot</th>
                        <td style="width:32%;" class="fw-semibold text-primary">${b.slot ? b.slot.label : '-'}</td>
                    </tr>
                    <tr>
                        <th class="table-light">Title / Agenda</th>
                        <td class="fw-semibold">${b.title}</td>
                        <th class="table-light">Status</th>
                        <td><span class="badge ${badgeCls} text-capitalize">${b.status}</span></td>
                    </tr>
                    <tr>
                        <th class="table-light">Client Name</th>
                        <td>${b.client_name || '-'}</td>
                        <th class="table-light">Client Phone</th>
                        <td>${b.client_phone || '-'}</td>
                    </tr>
                    <tr>
                        <th class="table-light">Source</th>
                        <td>${b.source_type ? `${b.source_type} #${b.source_id || ''}` : '-'}</td>
                        <th class="table-light">Booked By</th>
                        <td>${b.booked_by ? b.booked_by.name : '-'}</td>
                    </tr>
                    ${b.meeting_link ? `<tr><th class="table-light">Meeting Link</th><td colspan="3"><a href="${b.meeting_link}" target="_blank" class="text-primary fw-semibold">${b.meeting_link}</a></td></tr>` : ''}
                    ${b.notes ? `<tr><th class="table-light">Notes</th><td colspan="3">${b.notes}</td></tr>` : ''}
                    ${b.cancel_reason ? `<tr><th class="table-light text-danger">Cancel Reason</th><td colspan="3" class="text-danger fw-semibold">${b.cancel_reason}</td></tr>` : ''}
                </tbody>
            </table>
            ${(myDemoEmpId && ((b.demo_employees && b.demo_employees.some(e => Number(e.id) === Number(myDemoEmpId))) || Number(b.demo_employee_id) === Number(myDemoEmpId))) ? `
            <div class="d-flex flex-wrap justify-content-end gap-2 mt-3 pt-2 border-top">
                ${b.meeting_link ? `<a href="${b.meeting_link}" target="_blank" class="btn btn-sm text-white fw-semibold" style="background:#434AFA;border-color:#434AFA;border-radius:6px;"><i class="bi bi-camera-video me-1"></i>Join Meeting</a>` : ''}
                ${b.status === 'scheduled' ? `
                    <button type="button" class="btn btn-sm btn-success fw-semibold" style="border-radius:6px;" onclick="$('#myBookingDetailModal').modal('hide'); updateBookingStatus(${b.id}, 'completed');"><i class="bi bi-check-circle me-1"></i>Complete</button>
                    <button type="button" class="btn btn-sm btn-warning text-dark fw-semibold" style="border-radius:6px;" onclick="$('#myBookingDetailModal').modal('hide'); openRescheduleModal(${b.id}, ${b.demo_employee_id});"><i class="bi bi-arrow-repeat me-1"></i>Reschedule</button>
                    <button type="button" class="btn btn-sm btn-danger fw-semibold" style="border-radius:6px;" onclick="$('#myBookingDetailModal').modal('hide'); openCancelModal(${b.id});"><i class="bi bi-x-circle me-1"></i>Cancel</button>
                ` : ''}
            </div>
            ` : ''}
        `);

        $('#myBookingDetailModal').modal('show');
    };

    $('#myDemoDate').on('change', renderMyCalendar);

    let allWeekStart = getMonday(new Date());
    let allBookingsCache = [];

    function getMonday(d) {
        const dt = new Date(d);
        const day = dt.getDay();
        const diff = dt.getDate() - day + (day === 0 ? -6 : 1);
        return new Date(dt.setDate(diff));
    }

    function fmtYmd(d) {
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return `${y}-${m}-${day}`;
    }

    function loadBookings(scope) {
        if (scope === 'my') {
            $.get("{{ route('demo-calendar.bookings') }}", { scope: 'my' }, function(res) {
                myBookingsCache = res.data?.data || [];
                renderMyCalendar();
            });
            return;
        }

        const days = [];
        for (let i = 0; i < 7; i++) {
            const d = new Date(allWeekStart);
            d.setDate(allWeekStart.getDate() + i);
            days.push(d);
        }
        const startStr = fmtYmd(days[0]);
        const endStr = fmtYmd(days[6]);
        $('#allWeekLabel').text(`${days[0].toLocaleDateString('en-GB', { day:'2-digit', month:'short' })} – ${days[6].toLocaleDateString('en-GB', { day:'2-digit', month:'short', year:'numeric' })}`);

        $.get("{{ route('demo-calendar.bookings') }}", {
            scope: 'all',
            start_date: startStr,
            end_date: endStr,
            demo_employee_id: $('#allFilterEmp').val(),
            status: $('#allFilterStatus').val(),
            search: $('#allFilterSearch').val()
        }, function(res) {
            const slots = res.slots || [];
            lastSlotsData = slots;
            allBookingsCache = res.bookings || [];
            const todayStr = '{{ date("Y-m-d") }}';

            let headHtml = '<tr><th style="width:130px;">Time Slot</th>';
            days.forEach(d => {
                const ds = fmtYmd(d);
                const isToday = ds === todayStr;
                const dayLabel = d.toLocaleDateString('en-GB', { weekday:'short', day:'2-digit', month:'short' });
                headHtml += `<th class="text-center ${isToday ? 'text-white' : ''}" style="min-width:175px;${isToday ? 'background:#434AFA;' : ''}">${dayLabel}</th>`;
            });
            headHtml += '</tr>';
            $('#allWeekHead').html(headHtml);

            let bodyHtml = '';
            slots.forEach(slot => {
                bodyHtml += `<tr><td class="fw-semibold text-muted bg-light align-middle text-center" style="font-size:11.5px;">${slot.label}</td>`;
                days.forEach(d => {
                    const ds = fmtYmd(d);
                    const cellBookings = allBookingsCache.filter(b =>
                        b.booking_date && b.booking_date.substring(0, 10) === ds && Number(b.demo_slot_id) === Number(slot.id)
                    );
                    let cellHtml = '';
                    cellBookings.forEach(b => {
                        const bg = b.status === 'completed' ? '#16a34a' : (b.status === 'cancelled' ? '#dc2626' : '#434AFA');
                        const empName = (b.demo_employees && b.demo_employees.length)
                            ? b.demo_employees.map(e => e.name).join(', ')
                            : (b.demo_employee ? b.demo_employee.name : '-');
                        const statusLabel = b.status ? (b.status.charAt(0).toUpperCase() + b.status.slice(1)) : 'Scheduled';
                        cellHtml += `
                            <div class="text-white px-2 py-1 mb-1 shadow-sm" style="background:${bg};border-radius:6px;cursor:pointer;font-size:11px;" onclick="openAllBookingDetail(${b.id})">
                                <div class="d-flex justify-content-between align-items-center gap-1">
                                    <span class="fw-bold text-truncate">${b.title}</span>
                                    <span class="badge bg-white text-dark" style="font-size:9px;padding:2px 5px;border-radius:4px;">${statusLabel}</span>
                                </div>
                                <div class="text-truncate" style="opacity:0.9;font-size:10px;"><i class="bi bi-person me-1"></i>${empName}</div>
                            </div>
                        `;
                    });
                    cellHtml += `<button type="button" class="btn btn-sm btn-outline-primary w-100 mt-1 py-0" style="font-size:10.5px;border-style:dashed;border-radius:6px;" onclick="openBookModalForDate('${ds}', ${slot.id}, '${slot.label.replace(/'/g, "\\'")}')"><i class="bi bi-plus-lg"></i> Book</button>`;
                    bodyHtml += `<td class="align-top" style="min-width:175px;height:90px;padding:8px;background:#fff;">${cellHtml}</td>`;
                });
                bodyHtml += '</tr>';
            });
            $('#allWeekBody').html(bodyHtml || '<tr><td colspan="8" class="text-center py-4 text-muted">No slots configured.</td></tr>');
        });
    }

    window.openAllBookingDetail = function(id) {
        const b = allBookingsCache.find(x => Number(x.id) === Number(id));
        if (!b) return;
        if (!myBookingsCache.find(x => Number(x.id) === Number(id))) {
            myBookingsCache.push(b);
        }
        openMyBookingAction(id);
    };

    window.openBookModalForDate = function(dateStr, slotId, slotLabel) {
        $.get("{{ route('demo-calendar.slots') }}", { date: dateStr }, function(res) {
            lastResourcesData = res.resources || [];
            openBookModal(slotId, slotLabel, null, dateStr);
        });
    };

    window.openBookModal = function(slotId, slotLabel, preselectEmpId = null, dateOverride = null) {
        const targetDate = dateOverride || $('#demoDate').val() || '{{ date("Y-m-d") }}';
        $('#bookSlotForm')[0].reset();
        $('#book_date').val(targetDate);
        $('#book_slot_id').val(slotId);
        $('#book_summary_date').text(targetDate);
        $('#book_summary_slot').text(slotLabel);

        let empCheckboxes = '';
        lastResourcesData.forEach(emp => {
            const s = emp.slots.find(x => Number(x.slot_id) === Number(slotId));
            const state = s ? s.state : 'available';
            const disabled = state !== 'available' ? 'disabled' : '';
            const checked = (preselectEmpId && Number(preselectEmpId) === Number(emp.id) && state === 'available') ? 'checked' : '';

            let badge = '<span class="badge bg-success" style="font-size:10px;">Available</span>';
            if (state === 'on_leave') {
                badge = '<span class="badge bg-warning text-dark" style="font-size:10px;">On Leave</span>';
            } else if (state === 'busy') {
                badge = '<span class="badge bg-secondary" style="font-size:10px;">Busy</span>';
            } else if (state === 'booked_by_me' || state === 'booked') {
                badge = '<span class="badge bg-danger" style="font-size:10px;">Booked</span>';
            }
            empCheckboxes += `
                <label class="d-flex justify-content-between align-items-center py-1 px-2 mb-1 bg-white border rounded ${disabled ? 'opacity-50' : ''}" style="cursor:${disabled ? 'not-allowed' : 'pointer'};font-size:12.5px;">
                    <span>
                        <input type="checkbox" class="form-check-input me-2" name="demo_employee_ids[]" value="${emp.id}" ${disabled} ${checked}>
                        <strong>${emp.name}</strong>
                    </span>
                    ${badge}
                </label>
            `;
        });
        $('#book_demo_employees_list').html(empCheckboxes || '<div class="text-muted small">No demo resources found.</div>');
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

    $('#book_resource_search').on('input', function() {
        const q = $(this).val().toLowerCase().trim();
        $('#book_demo_employees_list label').each(function() {
            const txt = $(this).text().toLowerCase();
            $(this).toggle(!q || txt.includes(q));
        });
    });

    let sourceRecordsCache = [];

    function renderSourceOptions(filterText = '') {
        const q = filterText.toLowerCase().trim();
        let opts = '<option value="">Select...</option>';
        sourceRecordsCache.forEach(item => {
            const label = `${item.name || 'Record #' + item.id} (${item.phone || '-'})`;
            if (!q || label.toLowerCase().includes(q) || (item.email && item.email.toLowerCase().includes(q))) {
                opts += `<option value="${item.id}" data-name="${item.name || ''}" data-phone="${item.phone || ''}" data-email="${item.email || ''}">${label}</option>`;
            }
        });
        $('#book_source_id').html(opts);
    }

    let sourceSearchTimer;
    $('#book_source_search').on('input', function() {
        const q = $(this).val().trim();
        const sourceType = $('#book_source_type').val();
        if (!sourceType) return;
        clearTimeout(sourceSearchTimer);
        sourceSearchTimer = setTimeout(function() {
            $.get("{{ route('whatsapp-campaigns.source-data') }}", { source_type: sourceType, search: q }, function(res) {
                sourceRecordsCache = res.data || [];
                renderSourceOptions('');
            });
        }, 300);
    });

    $('#book_source_type').on('change', function() {
        const sourceType = $(this).val();
        if (!sourceType) {
            sourceRecordsCache = [];
            renderSourceOptions();
            return;
        }
        $.get("{{ route('whatsapp-campaigns.source-data') }}", { source_type: sourceType }, function(res) {
            sourceRecordsCache = res.data || [];
            renderSourceOptions($('#book_source_search').val());
        });
    });

    $('#book_source_id').on('change', function() {
        const opt = $(this).find(':selected');
        if (opt.data('name')) $('#book_client_name').val(opt.data('name'));
        if (opt.data('phone')) $('#book_client_phone').val(opt.data('phone'));
        $('#book_client_email').val(opt.data('email') || '');
    });

    $('#bookSlotForm').on('submit', function(e) {
        e.preventDefault();
        $.post("{{ route('demo-calendar.store') }}", $(this).serialize(), function() {
            $('#bookSlotModal').modal('hide');
            if (activeTab === 'all') {
                loadBookings('all');
            } else {
                loadSlots();
            }
        }).fail(function(xhr) {
            alert(xhr.responseJSON?.message || 'Failed to book slot.');
        });
    });

    window.openRescheduleModal = function(bookingId, demoEmployeeId) {
        $('#resched_booking_id').val(bookingId);
        $('#resched_demo_employee_id').val(demoEmployeeId);
        const defaultDate = $('#myDemoDate').val() || $('#demoDate').val();
        $('#resched_new_date').val(defaultDate);
        $('#resched_reason').val('');
        loadRescheduleSlots(demoEmployeeId, defaultDate);
        $('#rescheduleBookingModal').modal('show');
    };

    function loadRescheduleSlots(demoEmployeeId, date) {
        $.get("{{ route('demo-calendar.slots') }}", { date, demo_employee_id: demoEmployeeId }, function(res) {
            const emp = (res.resources || [])[0];
            let opts = '<option value="">Select available slot...</option>';
            if (emp && emp.slots) {
                emp.slots.forEach(s => {
                    const disabled = s.state !== 'available' ? 'disabled' : '';
                    const suffix = s.state === 'available' ? '' : ` (${s.state.replace('_', ' ')})`;
                    opts += `<option value="${s.slot_id}" ${disabled}>${s.label}${suffix}</option>`;
                });
            }
            $('#resched_new_slot_id').html(opts);
        });
    }

    $('#resched_new_date').on('change', function() {
        loadRescheduleSlots($('#resched_demo_employee_id').val(), $(this).val());
    });

    $('#rescheduleBookingForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#resched_booking_id').val();
        $.post(`/demo-calendar/${id}/reschedule`, {
            _token: '{{ csrf_token() }}',
            new_booking_date: $('#resched_new_date').val(),
            new_demo_slot_id: $('#resched_new_slot_id').val(),
            reason: $('#resched_reason').val()
        }, function(res) {
            $('#rescheduleBookingModal').modal('hide');
            alert(res.message);
        }).fail(function(xhr) {
            alert(xhr.responseJSON?.message || 'Failed to submit reschedule request.');
        });
    });

    function loadRescheduleRequests() {
        $.get("{{ route('demo-calendar.reschedule-requests') }}", function(res) {
            const rows = res.data?.data || [];
            if (!rows.length) {
                $('#reschedulesTableBody').html('<tr><td colspan="8" class="text-center py-4 text-muted">No reschedule requests found.</td></tr>');
                return;
            }
            let html = '';
            rows.forEach(r => {
                const badge = r.status === 'approved' ? 'bg-success' : (r.status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark');
                const actions = r.status === 'pending'
                    ? `<button class="btn btn-xs btn-success me-1" onclick="approveReschedule(${r.id})">Approve</button>
                       <button class="btn btn-xs btn-danger" onclick="rejectReschedule(${r.id})">Reject</button>`
                    : '-';
                html += `
                    <tr>
                        <td>${r.booking?.demo_employee?.name || '-'}</td>
                        <td class="fw-semibold">${r.booking?.title || '-'}</td>
                        <td>${r.old_booking_date ? r.old_booking_date.substring(0, 10) : '-'}<br><small class="text-muted">${r.old_slot?.label || '-'}</small></td>
                        <td>${r.new_booking_date ? r.new_booking_date.substring(0, 10) : '-'}<br><small class="text-primary fw-semibold">${r.new_slot?.label || '-'}</small></td>
                        <td>${r.reason || '-'}</td>
                        <td>${r.requested_by?.name || '-'}</td>
                        <td><span class="badge ${badge} text-capitalize">${r.status}</span></td>
                        <td>${actions}</td>
                    </tr>
                `;
            });
            $('#reschedulesTableBody').html(html);
        });
    }

    window.approveReschedule = function(id) {
        $.post(`/demo-calendar/reschedule-requests/${id}/approve`, { _token: '{{ csrf_token() }}' }, function(res) {
            alert(res.message);
            loadRescheduleRequests();
        }).fail(function(xhr) {
            alert(xhr.responseJSON?.message || 'Failed to approve.');
        });
    };

    window.rejectReschedule = function(id) {
        const reason = prompt('Optional rejection reason:') || '';
        $.post(`/demo-calendar/reschedule-requests/${id}/reject`, { _token: '{{ csrf_token() }}', rejection_reason: reason }, function(res) {
            alert(res.message);
            loadRescheduleRequests();
        });
    };

    window.openMeetingLinkModal = function(id, currentLink) {
        $('#mlink_booking_id').val(id);
        $('#mlink_input').val(currentLink || '');
        $('#meetingLinkModal').modal('show');
    };

    $('#meetingLinkForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#mlink_booking_id').val();
        $.ajax({
            url: `/demo-calendar/${id}/meeting-link`,
            method: 'PATCH',
            data: { _token: '{{ csrf_token() }}', meeting_link: $('#mlink_input').val() },
            success: function() {
                $('#meetingLinkModal').modal('hide');
                loadSlots();
            },
            error: function(xhr) {
                alert(xhr.responseJSON?.message || 'Failed to save meeting link.');
            }
        });
    });

    $('.demo-tab-btn').on('click', function() {
        activeTab = $(this).data('tab');
        $('.demo-tab-btn').removeClass('btn-primary').addClass('btn-outline-secondary bg-white text-dark border').css({background:'', borderColor:''});
        $(this).removeClass('btn-outline-secondary bg-white text-dark border').addClass('btn-primary').css({background:'#434AFA', borderColor:'#434AFA'});

        if (activeTab === 'calendar') {
            $('#tab-calendar').show();
            $('#calendarControls').removeClass('d-none');
            $('#tab-bookings, #tab-my-calendar, #tab-reschedules, #btnOpenBusyModal').hide();
            loadSlots();
        } else if (activeTab === 'my') {
            $('#tab-calendar, #tab-bookings, #tab-reschedules').hide();
            $('#calendarControls').addClass('d-none');
            $('#tab-my-calendar, #btnOpenBusyModal').show();
            loadBookings('my');
        } else if (activeTab === 'reschedules') {
            $('#tab-calendar, #tab-bookings, #tab-my-calendar, #btnOpenBusyModal').hide();
            $('#calendarControls').addClass('d-none');
            $('#tab-reschedules').show();
            loadRescheduleRequests();
        } else {
            $('#tab-calendar, #tab-my-calendar, #tab-reschedules').hide();
            $('#calendarControls').addClass('d-none');
            $('#tab-bookings').show();
            loadBookings(activeTab);
        }
    });

    function populateBusySlotOptions(dateStr) {
        const bookedSlotIds = new Set(
            (allBookingsCache || [])
                .filter(b =>
                    b.booking_date && b.booking_date.substring(0, 10) === dateStr &&
                    Number(b.demo_employee_id) === Number(myDemoEmpId) &&
                    b.status !== 'cancelled'
                )
                .map(b => Number(b.demo_slot_id))
        );
        let slotOpts = '<option value="">Full Day</option>';
        if (lastSlotsData && lastSlotsData.length) {
            lastSlotsData.forEach(s => {
                if (!bookedSlotIds.has(Number(s.id))) {
                    slotOpts += `<option value="${s.id}">${s.label}</option>`;
                }
            });
        }
        $('#busy_slot_id').html(slotOpts);
    }

    $('#btnOpenBusyModal').on('click', function() {
        const defaultDate = $('#demoDate').val() || '{{ date("Y-m-d") }}';
        $('#busy_block_date').val(defaultDate);
        populateBusySlotOptions(defaultDate);
        $('#markBusyModal').modal('show');
    });

    $('#busy_block_date').on('change', function() {
        populateBusySlotOptions($(this).val());
    });

    $('#markBusyForm').on('submit', function(e) {
        e.preventDefault();
        $.post("{{ route('demo-calendar.toggle-busy') }}", {
            _token: '{{ csrf_token() }}',
            demo_employee_id: $('#busy_demo_employee_id').val(),
            block_date: $('#busy_block_date').val(),
            demo_slot_id: $('#busy_slot_id').val() || null,
            reason: $('#busy_reason').val() || 'Busy'
        }, function(res) {
            $('#markBusyModal').modal('hide');
            loadSlots();
            alert(res.message);
        }).fail(function(xhr) {
            alert(xhr.responseJSON?.message || 'Action failed.');
        });
    });

    $('#allPrevWeek').on('click', function() {
        allWeekStart.setDate(allWeekStart.getDate() - 7);
        loadBookings('all');
    });
    $('#allNextWeek').on('click', function() {
        allWeekStart.setDate(allWeekStart.getDate() + 7);
        loadBookings('all');
    });
    $('#allThisWeek').on('click', function() {
        allWeekStart = getMonday(new Date());
        loadBookings('all');
    });
    $('#allFilterEmp, #allFilterStatus').on('change', function() { loadBookings('all'); });
    let allSearchTimer;
    $('#allFilterSearch').on('input', function() {
        clearTimeout(allSearchTimer);
        allSearchTimer = setTimeout(() => loadBookings('all'), 350);
    });

    $('#demoDate, #demoEmployeeFilter').on('change', loadSlots);
    activeTab = 'all';
    $('#tab-calendar, #tab-my-calendar, #tab-reschedules').hide();
    $('#tab-bookings').show();
    loadBookings('all');
});
</script>
@endpush
