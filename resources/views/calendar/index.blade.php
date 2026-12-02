@extends('layouts.app')

@section('title', 'Social Media Calendar')
@section('page_title', 'Calendar')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<style>
  .sm-workspace-wrap {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    color: #0F172A;
  }

  .sm-cal-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    overflow: hidden;
  }

  .sm-cal-toolbar {
    display: flex;
    flex-wrap: nowrap;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 8px 14px;
    background: #FFFFFF;
    border-bottom: 1px solid #E2E8F0;
  }

  .sm-cal-tools {
    display: flex;
    flex-wrap: nowrap;
    align-items: center;
    gap: 6px;
    min-width: 0;
  }

  .sm-month-title {
    font-size: 15px;
    font-weight: 800;
    color: #0F172A;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
  }

  .sm-nav-btn {
    height: 30px;
    padding: 0 10px;
    border-radius: 8px;
    border: 1px solid #E2E8F0;
    background: #FFFFFF;
    color: #334155;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    white-space: nowrap;
    transition: all 0.16s ease;
  }

  .sm-nav-btn.is-icon {
    width: 30px;
    padding: 0;
  }

  .sm-nav-btn:hover {
    background: #EFF6FF;
    color: #1D74F9;
    border-color: #BFDBFE;
  }

  .sm-cal-table {
    width: 100%;
    table-layout: fixed;
    border-collapse: separate;
    border-spacing: 0;
    margin: 0;
  }

  .sm-cal-table thead th {
    background: #F8FAFD;
    color: #64748B;
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    padding: 7px 6px;
    text-align: center;
    border-bottom: 1px solid #E2E8F0;
    border-right: 1px solid #F1F5F9;
  }

  .sm-cal-table thead th:last-child {
    border-right: none;
  }

  .sm-cal-table tbody td {
    vertical-align: top;
    height: 86px;
    padding: 4px 5px;
    border-bottom: 1px solid #F1F5F9;
    border-right: 1px solid #F1F5F9;
    background: #FFFFFF;
    overflow: hidden;
    transition: background-color 0.15s ease;
  }

  .sm-cal-table tbody td:last-child {
    border-right: none;
  }

  .sm-cal-table tbody td.day-empty {
    background: #FAFCFE;
  }

  .sm-cal-table tbody td.day-cell {
    cursor: pointer;
  }

  .sm-cal-table tbody td.day-cell:hover {
    background: #F0F5FF;
  }

  .sm-day-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 20px;
    height: 20px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    color: #475569;
    margin-bottom: 1px;
  }

  .sm-day-num.is-today {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    color: #FFFFFF;
    box-shadow: 0 2px 6px rgba(29, 116, 249, 0.3);
  }

  .sm-event-pill {
    display: block;
    font-size: 10.5px;
    font-weight: 600;
    line-height: 1.35;
    padding: 0 6px;
    margin-top: 2px;
    border-radius: 4px;
    background: #EFF6FF;
    color: #1D4ED8;
    border: 1px solid #DBEAFE;
    border-left: 3px solid #1D74F9;
    text-align: left;
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
  }

  .sm-event-pill.is-reel {
    background: #F5F3FF;
    color: #6D28D9;
    border-color: #DDD6FE;
    border-left-color: #8B5CF6;
  }

  .sm-event-pill.is-festival {
    background: #ECFDF5;
    color: #047857;
    border-color: #A7F3D0;
    border-left-color: #10B981;
  }

  .sm-event-more {
    display: inline-block;
    font-size: 10px;
    font-weight: 700;
    color: #7C3AED;
    background: #FAF5FF;
    border: 1px solid #EDE9FE;
    border-radius: 5px;
    padding: 0 6px;
    margin-top: 3px;
  }

  /***** Calendar Modal Polishing (Ultra-Compact) *****/
  #dayHandlesModal .modal-dialog {
    max-width: 820px;
  }
  #dayHandlesModal .modal-content {
    border-radius: 12px;
    border: 1px solid #E2E8F0;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.15);
  }
  #dayHandlesModal .modal-header {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    color: #FFFFFF;
    padding: 10px 16px;
    border-bottom: none;
  }
  #dayHandlesModal .modal-body {
    background: #F8FAFD;
    padding: 10px 14px;
    max-height: calc(85vh - 110px);
    overflow-y: auto;
  }
  .sm-client-card {
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    padding: 7px 11px;
    background: #FFFFFF;
    margin-bottom: 7px;
    transition: all .15s ease;
  }
  .sm-client-card:last-child {
    margin-bottom: 0;
  }
  .sm-client-card:hover {
    border-color: #CBD5E1;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
  }
  .sm-client-avatar {
    width: 24px;
    height: 24px;
    border-radius: 6px;
    background: #EFF6FF;
    color: #1D74F9;
    font-size: 10px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .sm-client-title {
    font-size: 12.5px;
    font-weight: 700;
    color: #0F172A;
  }
  .sm-status-select {
    height: 28px;
    font-size: 11.5px;
    font-weight: 600;
    padding: 2px 24px 2px 8px;
    border-radius: 6px;
    border-color: #CBD5E1;
    background-color: #FFFFFF;
  }
  .sm-handle-chip {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 2px 8px;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    background: #F8FAFC;
    color: #475569;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    user-select: none;
    margin: 0;
    transition: all 0.15s ease;
  }
  .sm-handle-chip:hover {
    border-color: #CBD5E1;
    background: #F1F5F9;
  }
  .sm-handle-chip.is-checked {
    background: #EFF6FF;
    border-color: #BFDBFE;
    color: #1D74F9;
  }
  .sm-handle-chip .date-handle-checkbox {
    width: 12px;
    height: 12px;
    margin: 0;
    cursor: pointer;
    accent-color: #1D74F9;
  }
  .sm-desc-row {
    border-top: 1px dashed #F1F5F9;
  }
  .sm-note-label {
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 3px;
  }
  .sm-desc-input {
    font-size: 11.5px !important;
    height: 26px !important;
    min-height: 26px !important;
    padding: 2px 8px !important;
    border-radius: 5px !important;
    border-color: #E2E8F0 !important;
    background: #F8FAFC !important;
    resize: none;
    line-height: 1.4 !important;
  }
  .sm-desc-input:focus {
    background: #FFFFFF !important;
    border-color: #93C5FD !important;
    box-shadow: 0 0 0 2px rgba(29, 116, 249, 0.1) !important;
  }
  .checklist-card {
    margin-top: 6px;
    padding: 8px 10px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
  }
  .checklist-title {
    font-size: 11px;
    color: #475569;
    font-weight: 700;
    margin-bottom: 4px;
    display: flex;
    align-items: center;
    gap: 5px;
  }
  .checklist-scroll {
    max-height: 90px;
    overflow-y: auto;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    padding: 6px;
    background: #FFFFFF;
    font-size: 11.5px;
  }
  .checklist-scroll .form-check {
    margin-bottom: 4px;
  }
</style>
@endpush

@section('content')
<div class="container-fluid sm-workspace-wrap p-0">

  <!-- Workspace Breadcrumb & Header -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #64748B; font-size: 12px; font-weight: 600;">Social Media</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Social Media</span>
        <span>Calendar</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Plan social campaigns, inspect daily client events, and update handle checklists.</p>
    </div>

    <!-- Segmented Scope Switcher -->
    <div class="lms-ws-tabs">
      <a href="{{ route('calendar.index') }}" class="lms-ws-tab active" style="text-decoration: none;">
        <i class="bi bi-calendar3"></i>
        <span>Calendar</span>
      </a>
      <a href="{{ route('calendar-client-event.links') }}" class="lms-ws-tab" style="text-decoration: none;">
        <i class="bi bi-diagram-2"></i>
        <span>Manage Calendar</span>
      </a>
    </div>
  </div>

  <!-- Calendar Card -->
  <div class="sm-cal-card">
    <div class="sm-cal-toolbar">
      <div class="sm-month-title">
        <div style="width: 34px; height: 34px; border-radius: 9px; background: #EFF6FF; color: #1D74F9; display: inline-flex; align-items: center; justify-content: center; font-size: 16px;">
          <i class="bi bi-calendar-event"></i>
        </div>
        <span id="monthLabel"></span>
      </div>

      <div class="sm-cal-tools">
        <div class="d-none d-xxl-flex align-items-center gap-2 me-1" style="font-size: 10.5px; font-weight: 600; color: #64748B; white-space: nowrap;">
          <span class="d-inline-flex align-items-center gap-1"><span style="width:8px;height:8px;border-radius:2px;background:#1D74F9;display:inline-block;"></span>Flyer</span>
          <span class="d-inline-flex align-items-center gap-1"><span style="width:8px;height:8px;border-radius:2px;background:#8B5CF6;display:inline-block;"></span>Reel</span>
          <span class="d-inline-flex align-items-center gap-1"><span style="width:8px;height:8px;border-radius:2px;background:#10B981;display:inline-block;"></span>Event</span>
        </div>
        <select id="calClientFilter" class="form-select form-select-sm" style="width: 140px; height: 30px; border-radius: 8px; border-color: #E2E8F0; font-size: 12px; font-weight: 600; padding-top: 0; padding-bottom: 0;">
          <option value="">All Clients</option>
        </select>
        <button id="prevMonth" class="sm-nav-btn is-icon" type="button" title="Previous month">
          <i class="bi bi-chevron-left"></i>
        </button>
        <button id="todayBtn" class="sm-nav-btn" type="button">
          Today
        </button>
        <button id="nextMonth" class="sm-nav-btn is-icon" type="button" title="Next month">
          <i class="bi bi-chevron-right"></i>
        </button>
      </div>
    </div>

    <div id="calendarGrid" class="table-responsive"></div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
    const monthNames = ['January','February','March','April','May','June','July','August','September','October','November','December'];

    let today = new Date();
    let currentMonth = today.getMonth();
    let currentYear = today.getFullYear();
    let eventsByDate = {};

    function escapeHtml(text){
        return (text||'').toString()
            .replace(/&/g,'&amp;')
            .replace(/</g,'&lt;')
            .replace(/>/g,'&gt;')
            .replace(/"/g,'&quot;')
            .replace(/'/g,'&#039;');
    }

    function ymd(date){
        const m = (date.getMonth()+1).toString().padStart(2,'0');
        const d = date.getDate().toString().padStart(2,'0');
        return `${date.getFullYear()}-${m}-${d}`;
    }

    let selectedClientFilter = '';

    function getEventPillClass(title) {
        const lower = (title || '').toLowerCase();
        if (lower.includes('reel') || lower.includes('video')) return 'is-reel';
        if (lower.includes('flyer') || lower.includes('post') || lower.includes('creative')) return '';
        return 'is-festival';
    }

    function loadEvents(year, month){
        const first = new Date(year, month, 1);
        const last = new Date(year, month+1, 0);
        const from = ymd(first);
        const to = ymd(last);
        return $.get("{{ route('calendar.grid') }}", { from, to }).then(function(data){
            eventsByDate = {};
            const clientSet = new Set();
            (data||[]).forEach(function(e){
                if(e.event_date){
                    eventsByDate[e.event_date] = eventsByDate[e.event_date] || [];
                    eventsByDate[e.event_date].push(e);
                }
                const title = (e.title || '').trim();
                const dashIdx = title.indexOf(' - ');
                if (dashIdx > 0) {
                    clientSet.add(title.slice(0, dashIdx).trim());
                }
            });
            const $cf = $('#calClientFilter');
            const prevVal = $cf.val() || selectedClientFilter;
            $cf.empty().append('<option value="">All Clients</option>');
            Array.from(clientSet).sort().forEach(function(cName){
                $cf.append(`<option value="${escapeHtml(cName)}">${escapeHtml(cName)}</option>`);
            });
            if (prevVal && clientSet.has(prevVal)) {
                $cf.val(prevVal);
                selectedClientFilter = prevVal;
            } else {
                selectedClientFilter = '';
            }
        });
    }

    function renderCalendar(year, month){
        $('#monthLabel').text(`${monthNames[month]} ${year}`);
        const firstDay = new Date(year, month, 1);
        const lastDay = new Date(year, month+1, 0);
        const startWeekDay = firstDay.getDay(); // 0 = Sun
        let html = '<table class="sm-cal-table">';
        html += '<thead><tr>'+
            '<th>Sun</th><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th>'+
            '</tr></thead><tbody>';
        let date = 1;
        for (let i=0; i<6; i++) {
            html += '<tr>';
            for (let j=0; j<7; j++) {
                if (i === 0 && j < startWeekDay) {
                    html += '<td class="day-empty"></td>';
                } else if (date > lastDay.getDate()) {
                    html += '<td class="day-empty"></td>';
                } else {
                    const cellDate = new Date(year, month, date);
                    const key = ymd(cellDate);
                    const isToday = key === ymd(new Date());
                    let events = eventsByDate[key] || [];
                    if (selectedClientFilter) {
                        events = events.filter(e => (e.title || '').startsWith(selectedClientFilter + ' - '));
                    }
                    let eventsHtml = '';
                    if(events.length > 0){
                        const list = events.slice(0,3).map((e) => {
                            const safe = escapeHtml(e.title || '');
                            const cls = getEventPillClass(e.title);
                            return `<span class="sm-event-pill ${cls}" title="${safe}">${safe}</span>`;
                        }).join('');
                        const extra = events.length > 3 ? `<div class="text-start"><span class="sm-event-more">+${events.length-3} more</span></div>` : '';
                        eventsHtml = `<div>${list}${extra}</div>`;
                    }
                    html += `<td class="day-cell" data-date="${key}">`+
                            `<div class="text-start"><span class="sm-day-num ${isToday ? 'is-today' : ''}">${date}</span></div>`+
                            eventsHtml+
                            `</td>`;
                    date++;
                }
            }
            html += '</tr>';
            if (date > lastDay.getDate()) break;
        }
        html += '</tbody></table>';
        $('#calendarGrid').html(html);
    }

    $('#calClientFilter').on('change', function(){
        selectedClientFilter = $(this).val() || '';
        renderCalendar(currentYear, currentMonth);
    });

    function refresh(){
        loadEvents(currentYear, currentMonth).then(function(){
            renderCalendar(currentYear, currentMonth);
        });
    }

    $('#todayBtn').on('click', function(){
        const now = new Date();
        currentMonth = now.getMonth();
        currentYear = now.getFullYear();
        refresh();
    });

    $('#prevMonth').on('click', function(){
        currentMonth--;
        if (currentMonth < 0) { currentMonth = 11; currentYear--; }
        refresh();
    });

    $('#nextMonth').on('click', function(){
        currentMonth++;
        if (currentMonth > 11) { currentMonth = 0; currentYear++; }
        refresh();
    });

    // Removed old modal/status logic

    $(document).ready(refresh);

    // Old interactions removed
    // Open modal on day click and show related social handles per client
    let currentModalDate = null;
    $(document).on('click', '.day-cell', function(){
        const date = $(this).data('date');
        if (!date) return;
        currentModalDate = date;
        $.get(`{{ url('/calendar/date') }}/${date}/handles`).done(function(resp){
            if (!resp || !resp.success){ alert('Failed to load'); return; }
            const clients = resp.clients || [];
            const clientHandles = resp.client_handles || {};
            const checkedHandles = resp.checked_handles || {};
            const statuses = resp.statuses || [];
            const clientStatuses = resp.client_statuses || {};
            const clientMissedReasons = resp.client_missed_reasons || {};
            const clientDescriptions = resp.client_descriptions || {};
            const checkedChecklistOptions = resp.checked_checklist_options || {};
            
            // Store for later use
            window.currentCheckedChecklistOptions = checkedChecklistOptions;
            window.currentClientMissedReasons = clientMissedReasons;
            window.currentClientDescriptions = clientDescriptions;
            window.availableMissedReasons = resp.missed_reasons || [];
            
            let blocks = '';
            if (clients.length === 0){
                blocks = '<div class="text-muted text-center py-4" style="font-size: 13px;"><i class="bi bi-calendar-x me-1"></i> No clients scheduled for this date</div>';
            } else {
                clients.forEach(function(c, idx){
                    const checkedIds = checkedHandles[c.id] || [];
                    const currentStatusId = clientStatuses[c.id] || '';
                    const currentDescription = clientDescriptions[c.id] || '';
                    
                    // Build status dropdown
                    let statusOptions = '<option value="">Status...</option>';
                    statuses.forEach(function(s){
                        const selected = (currentStatusId && (currentStatusId == s.id)) ? 'selected' : '';
                        statusOptions += `<option value="${s.id}" ${selected}>${escapeHtml(s.name)}</option>`;
                    });
                    
                    const handles = clientHandles[c.id] || [];
                    let list = '';
                    if (handles.length > 0) {
                        list = handles.map(function(h){
                            const id = `dh_${c.id}_${h.id}`;
                            const isChecked = checkedIds.indexOf(h.id) !== -1;
                            return `<label class="sm-handle-chip ${isChecked ? 'is-checked' : ''}" for="${id}">\
                                      <input class="form-check-input date-handle-checkbox" type="checkbox" id="${id}" data-client-id="${c.id}" data-handle-id="${h.id}" ${isChecked ? 'checked' : ''}>\
                                      <span>${escapeHtml(h.name)}</span>\
                                    </label>`;
                        }).join('');
                    } else {
                        list = '<span class="text-muted" style="font-size: 11px;">No social handles</span>';
                    }

                    // Avatar initials
                    const initials = (c.name || '').substring(0, 2).toUpperCase();

                    blocks += `<div class="client-status-block sm-client-card" data-client-id="${c.id}">\
                        <div class="sm-card-top d-flex align-items-center justify-content-between gap-2">\
                            <div class="d-flex align-items-center gap-2" style="min-width: 120px; max-width: 170px; flex-shrink: 0;">\
                                <span class="sm-client-avatar">${initials}</span>\
                                <span class="sm-client-title text-truncate" title="${escapeHtml(c.name)}">${escapeHtml(c.name)}</span>\
                            </div>\
                            <div class="sm-handles-wrap d-flex flex-wrap align-items-center gap-1 flex-grow-1 px-1">\
                                ${list}\
                            </div>\
                            <div style="width: 130px; flex-shrink: 0;">\
                                <select class="form-select form-select-sm date-client-status sm-status-select" data-client-id="${c.id}">\
                                    ${statusOptions}\
                                </select>\
                            </div>\
                        </div>\
                        <div class="checklist-container-${c.id}" style="display: none;"></div>\
                        <div class="missed-reason-container-${c.id}" style="display: none;"></div>\
                        <div class="sm-desc-row mt-1 pt-1 d-flex align-items-center gap-2">\
                            <span class="sm-note-label text-muted"><i class="bi bi-chat-left-text"></i> Note:</span>\
                            <textarea class="form-control form-control-sm date-client-description sm-desc-input" rows="1" data-client-id="${c.id}" placeholder="Post notes / description (auto-saves)...">${escapeHtml(currentDescription || '')}</textarea>\
                        </div>\
                    </div>`;
                });
            }
            $('#dayModalBody').html(blocks);
            $('#dayModalDate').text(date);
            new bootstrap.Modal(document.getElementById('dayHandlesModal')).show();
        }).fail(function(){ alert('Failed to load'); });
    });

    // Handle checkbox click to save to database
    $(document).on('change', '.date-handle-checkbox', function(){
        const $checkbox = $(this);
        const clientId = $checkbox.data('client-id');
        const handleId = $checkbox.data('handle-id');
        const isChecked = $checkbox.is(':checked');
        $checkbox.closest('.sm-handle-chip').toggleClass('is-checked', isChecked);
        
        if (!currentModalDate) {
            alert('Date not set');
            return;
        }

        $.ajax({
            url: '{{ route("calendar.date.handle.toggle") }}',
            method: 'POST',
            data: {
                date: currentModalDate,
                client_id: clientId,
                social_handle_id: handleId,
                is_checked: isChecked ? 1 : 0, // Send as 1 or 0 for better compatibility
                _token: '{{ csrf_token() }}'
            },
            success: function(resp){
                if (!resp || !resp.success){
                    // Revert checkbox if save failed
                    $checkbox.prop('checked', !isChecked);
                    $checkbox.closest('.sm-handle-chip').toggleClass('is-checked', !isChecked);
                    alert(resp.message || 'Failed to save');
                }
            },
            error: function(xhr){
                // Revert checkbox on error
                $checkbox.prop('checked', !isChecked);
                $checkbox.closest('.sm-handle-chip').toggleClass('is-checked', !isChecked);
                let errorMsg = 'Failed to save';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errorMsg = Object.values(xhr.responseJSON.errors).flat().join(', ');
                }
                console.error('Error:', xhr.responseJSON);
                alert(errorMsg);
            }
        });
    });

    // Handle status dropdown change - load checklist options and missed reasons
    $(document).on('change', '.date-client-status', function(){
        const $select = $(this);
        const clientId = $select.data('client-id');
        const statusId = $select.val() || '';
        const statusName = $select.find('option:selected').text().toLowerCase().trim();
        const $container = $(`.checklist-container-${clientId}`);
        const $missedReasonContainer = $(`.missed-reason-container-${clientId}`);
        
        if (!statusId) {
            $container.hide().html('');
            $missedReasonContainer.hide().html('');
            // Clear status if no status selected
            saveClientStatus(clientId, '', [], null);
            return;
        }

        // Check if status is "missed" - show missed reasons
        if (statusName === 'missed') {
            const missedReasons = window.availableMissedReasons || [];
            if (missedReasons.length === 0) {
                $missedReasonContainer.hide().html('');
            } else {
                let missedReasonHtml = '<div class="checklist-card mt-2">';
                missedReasonHtml += '<div class="checklist-title"><i class="bi bi-calendar-x"></i> Select Missed Reason</div>';
                missedReasonHtml += '<div class="checklist-scroll">';
                
                const currentMissedReasonId = window.currentClientMissedReasons && window.currentClientMissedReasons[clientId] ? window.currentClientMissedReasons[clientId] : null;
                
                missedReasons.forEach(function(reason){
                    const reasonId = `missed_reason_${clientId}_${reason.id}`;
                    const checked = (currentMissedReasonId && currentMissedReasonId == reason.id) ? 'checked' : '';
                    missedReasonHtml += `<div class="form-check">\
                        <input class="form-check-input date-missed-reason" type="radio" name="missed_reason_${clientId}" id="${reasonId}" value="${reason.id}" data-client-id="${clientId}" data-reason-id="${reason.id}" ${checked}>\
                        <label class="form-check-label" for="${reasonId}">${escapeHtml(reason.name)}</label>\
                    </div>`;
                });
                
                missedReasonHtml += '</div>';
                missedReasonHtml += '</div>';
                $missedReasonContainer.html(missedReasonHtml).show();
            }
        } else {
            $missedReasonContainer.hide().html('');
        }

        // Fetch checklist options for this status
        $.get(`{{ url('/calendar/status') }}/${statusId}/checklists`).done(function(resp){
            if (!resp) return;
            
            const checklists = resp.checklists || [];
            const options = resp.options || [];
            
            if (checklists.length === 0) {
                $container.hide().html('');
                // Save status if no checklists required
                const missedReasonId = statusName === 'missed' ? $missedReasonContainer.find('.date-missed-reason:checked').data('reason-id') : null;
                if (statusName === 'missed' && !missedReasonId) {
                    alert('Please select a missed reason before saving.');
                    return;
                }
                saveClientStatus(clientId, statusId, [], missedReasonId);
                return;
            }

            // Group options by checklist
            const optionsByChecklist = {};
            options.forEach(function(opt){
                if (!optionsByChecklist[opt.checklist_id]) {
                    optionsByChecklist[opt.checklist_id] = [];
                }
                optionsByChecklist[opt.checklist_id].push(opt);
            });

            // Build checklist HTML
            let checklistHtml = '<div class="checklist-card mt-2">';
            checklistHtml += '<div class="checklist-title"><i class="bi bi-list-check"></i> Required Checklist Options</div>';
            checklistHtml += '<div class="checklist-scroll">';
            
            checklists.forEach(function(checklist){
                const checklistOptions = optionsByChecklist[checklist.id] || [];
                if (checklistOptions.length > 0) {
                    checklistHtml += `<div class="mb-2"><strong>${escapeHtml(checklist.name)}</strong></div>`;
                    checklistOptions.forEach(function(opt){
                        const optId = `checklist_${clientId}_${opt.id}`;
                        checklistHtml += `<div class="form-check">\
                            <input class="form-check-input date-checklist-option" type="checkbox" id="${optId}" data-client-id="${clientId}" data-option-id="${opt.id}">\
                            <label class="form-check-label" for="${optId}">${escapeHtml(opt.name)}</label>\
                        </div>`;
                    });
                }
            });
            
            checklistHtml += '</div>';
            checklistHtml += '<button type="button" class="btn btn-sm btn-primary mt-2 save-status-btn" data-client-id="' + clientId + '" style="width: 100%;">Save Status</button>';
            checklistHtml += '</div>';
            
            $container.html(checklistHtml).show();
            
            // Load previously checked options
            if (currentModalDate && window.currentCheckedChecklistOptions && window.currentCheckedChecklistOptions[clientId]) {
                window.currentCheckedChecklistOptions[clientId].forEach(function(optId){
                    $(`#checklist_${clientId}_${optId}`).prop('checked', true);
                });
            }
        }).fail(function(){
            $container.hide().html('');
            alert('Failed to load checklist options');
        });
    });

    // Handle save status button click
    $(document).on('click', '.save-status-btn', function(){
        const $btn = $(this);
        const clientId = $btn.data('client-id');
        const $block = $(`.client-status-block[data-client-id="${clientId}"]`);
        const $select = $block.find('.date-client-status');
        const statusId = $select.val() || '';
        
        if (!statusId) {
            alert('Please select a status');
            return;
        }

        // Get all checked checklist options
        const checkedOptions = [];
        $block.find('.date-checklist-option:checked').each(function(){
            checkedOptions.push($(this).data('option-id'));
        });

        // Validate all required options are checked by fetching status checklists again
        $.get(`{{ url('/calendar/status') }}/${statusId}/checklists`).done(function(resp){
            if (!resp) return;
            
            const options = resp.options || [];
            const requiredOptionIds = options.map(function(opt){ return opt.id; });
            
            // Check if all required options are checked
            const missing = requiredOptionIds.filter(function(id){
                return checkedOptions.indexOf(id) === -1;
            });
            
            if (missing.length > 0) {
                alert('Please check all required checklist options before saving the status.');
                return;
            }

            // Get selected missed reason if status is "missed"
            const statusName = $select.find('option:selected').text().toLowerCase().trim();
            const missedReasonId = statusName === 'missed' ? $block.find('.date-missed-reason:checked').data('reason-id') || null : null;
            if (statusName === 'missed' && !missedReasonId) {
                alert('Please select a missed reason before saving.');
                return;
            }
            
            // Save status with checklist options and missed reason
            saveClientStatus(clientId, statusId, checkedOptions, missedReasonId);
        });
    });

    // Function to save client status
    function saveClientStatus(clientId, statusId, checklistOptionIds, missedReasonId, descriptions){
        if (!currentModalDate) {
            alert('Date not set');
            return;
        }

        // Get description from textarea if not provided
        if (descriptions === undefined) {
            const $block = $(`.client-status-block[data-client-id="${clientId}"]`);
            const $descriptionField = $block.find('.date-client-description');
            descriptions = $descriptionField.val() || '';
        }

        $.ajax({
            url: '{{ route("calendar.date.client.status") }}',
            method: 'POST',
            data: {
                date: currentModalDate,
                client_id: clientId,
                status_id: statusId,
                checklist_option_ids: checklistOptionIds,
                missed_reason_id: missedReasonId || null,
                descriptions: descriptions,
                _token: '{{ csrf_token() }}'
            },
            success: function(resp){
                if (!resp || !resp.success){
                    alert(resp.message || 'Failed to save');
                } else {
                    const $block = $(`.client-status-block[data-client-id="${clientId}"]`);
                    const statusLabel = ($block.find('.date-client-status option:selected').text() || '').toLowerCase().trim();
                    window.currentClientMissedReasons = window.currentClientMissedReasons || {};
                    window.currentClientDescriptions = window.currentClientDescriptions || {};
                    if (statusLabel === 'missed') {
                        window.currentClientMissedReasons[clientId] = missedReasonId || null;
                    } else {
                        delete window.currentClientMissedReasons[clientId];
                    }
                    // Update stored description
                    if (descriptions) {
                        window.currentClientDescriptions[clientId] = descriptions;
                    } else {
                        delete window.currentClientDescriptions[clientId];
                    }

                    // Show success message briefly
                    const $btn = $(`.save-status-btn[data-client-id="${clientId}"]`);
                    const originalText = $btn.html();
                    $btn.html('Saved!').removeClass('btn-primary').addClass('btn-success');
                    setTimeout(function(){
                        $btn.html(originalText).removeClass('btn-success').addClass('btn-primary');
                    }, 2000);
                }
            },
            error: function(xhr){
                let errorMsg = 'Failed to save';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errorMsg = Object.values(xhr.responseJSON.errors).flat().join(', ');
                }
                console.error('Error:', xhr.responseJSON);
                alert(errorMsg);
            }
        });
    }

    $(document).on('change', '.date-missed-reason', function(){
        const $radio = $(this);
        const clientId = $radio.data('client-id');
        const reasonId = $radio.data('reason-id');
        const $block = $(`.client-status-block[data-client-id="${clientId}"]`);
        const $select = $block.find('.date-client-status');
        const statusId = $select.val() || '';
        const statusName = ($select.find('option:selected').text() || '').toLowerCase().trim();

        if (!statusId || statusName !== 'missed') {
            return;
        }

        const checkedOptions = [];
        $block.find('.date-checklist-option:checked').each(function(){
            checkedOptions.push($(this).data('option-id'));
        });

        saveClientStatus(clientId, statusId, checkedOptions, reasonId);
    });

    // Handle description textarea change - save description
    let descriptionTimeout = {};
    $(document).on('input', '.date-client-description', function(){
        const $textarea = $(this);
        const clientId = $textarea.data('client-id');
        
        // Clear existing timeout
        if (descriptionTimeout[clientId]) {
            clearTimeout(descriptionTimeout[clientId]);
        }
        
        // Debounce: save after 1 second of no typing
        descriptionTimeout[clientId] = setTimeout(function(){
            if (!currentModalDate) {
                return;
            }
            
            const descriptions = $textarea.val() || '';
            const $block = $(`.client-status-block[data-client-id="${clientId}"]`);
            const $select = $block.find('.date-client-status');
            const statusId = $select.val() || '';
            const checkedOptions = [];
            $block.find('.date-checklist-option:checked').each(function(){
                checkedOptions.push($(this).data('option-id'));
            });
            const statusName = ($select.find('option:selected').text() || '').toLowerCase().trim();
            const missedReasonId = statusName === 'missed' ? $block.find('.date-missed-reason:checked').data('reason-id') || null : null;
            
            // Save with current status (or empty if no status)
            saveClientStatus(clientId, statusId, checkedOptions, missedReasonId, descriptions);
        }, 1000);
    });

    // Load checklist options for existing statuses when modal opens
    $(document).on('shown.bs.modal', '#dayHandlesModal', function(){
        $('.date-client-status').each(function(){
            const statusId = $(this).val();
            if (statusId) {
                $(this).trigger('change');
            }
        });
    });
})();
</script>
@endpush

<!-- Day Handles Modal -->
<div class="modal fade" id="dayHandlesModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-share-fill"></i>
            <div class="fw-bold" style="font-size: 15px;">Social Handles</div>
            <span class="badge" id="dayModalDate" style="background: rgba(255,255,255,0.22); color: #fff; font-size: 11.5px; font-weight: 700; border-radius: 6px; padding: 3px 8px;"></span>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="dayModalBody"></div>
      <div class="modal-footer" style="background: #FFFFFF; border-top: 1px solid #E2E8F0; padding: 10px 18px;">
        <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal" style="border-radius: 7px; font-weight: 600; padding: 6px 14px;">Close</button>
      </div>
    </div>
  </div>
</div>
