@extends('layouts.app')

@section('title', 'Client-Event Links')
@section('page_title', 'Client-Event Links')

@push('styles')
<style>
    .ce-dates .input-group {
        display: flex !important;
        flex-wrap: nowrap !important;
        align-items: center !important;
        gap: 6px !important;
        margin-bottom: 8px !important;
    }
    .ce-dates .input-group > .input-group-text {
        background: #f1f5f9 !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 8px !important;
        color: #475569 !important;
        font-weight: 600;
        font-size: 12px;
        height: 36px;
        padding: 0 10px;
        flex-shrink: 0;
    }
    .ce-dates .input-group > .nx-date-wrap,
    .ce-dates .input-group > input.ce-date {
        flex: 1 1 auto !important;
        width: auto !important;
        min-width: 0 !important;
    }
    .ce-dates .add-date {
        background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important;
        border: none !important;
        color: #ffffff !important;
        width: 34px;
        height: 34px;
        padding: 0 !important;
        border-radius: 8px !important;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(29, 116, 249, 0.24);
        transition: opacity 0.18s ease, transform 0.18s ease;
    }
    .ce-dates .add-date:hover {
        opacity: 0.92;
        transform: translateY(-1px);
        color: #ffffff !important;
    }
    .ce-dates .remove-date {
        background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%) !important;
        border: none !important;
        color: #ffffff !important;
        width: 34px;
        height: 34px;
        padding: 0 !important;
        border-radius: 8px !important;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.24);
        transition: opacity 0.18s ease, transform 0.18s ease;
    }
    .ce-dates .remove-date:hover {
        opacity: 0.92;
        transform: translateY(-1px);
        color: #ffffff !important;
    }
    #saveCommon {
        background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important;
        border: none !important;
        color: #ffffff !important;
        border-radius: 10px !important;
        padding: 0.5rem 1.15rem !important;
        font-weight: 600;
        box-shadow: 0 3px 10px rgba(29, 116, 249, 0.24);
        transition: opacity 0.18s ease, transform 0.18s ease;
    }
    #saveCommon:hover {
        opacity: 0.93;
        transform: translateY(-1px);
        color: #ffffff !important;
    }
    .cel-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 1rem;
    }
    .cel-toolbar-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .cel-toolbar-actions > .nx-date-wrap,
    .cel-toolbar-actions > #monthFilter {
        width: 175px;
    }
    .cel-toolbar-actions .table-search-btn,
    .cel-toolbar-actions .lms-btn-outline {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        white-space: nowrap;
    }
    .cel-common-footer {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px 12px;
        margin-top: 1rem;
    }
    @media (max-width: 768px) {
        .cel-page {
            padding-left: 4px !important;
            padding-right: 4px !important;
        }
        .cel-page > .card > .card-header {
            padding: 12px 14px !important;
        }
        .cel-page > .card > .card-body {
            padding: 12px !important;
        }
        .cel-toolbar {
            align-items: stretch;
        }
        .cel-toolbar-actions {
            width: 100%;
        }
        .cel-toolbar-actions > .nx-date-wrap,
        .cel-toolbar-actions > #monthFilter {
            width: 100% !important;
            flex: 1 1 100%;
        }
        .cel-toolbar-actions .table-search-btn,
        .cel-toolbar-actions .lms-btn-outline {
            flex: 1 1 calc(50% - 4px);
            min-height: 36px;
        }
        #selectedCount {
            align-self: flex-start;
        }
        .cel-page .custom-table th,
        .cel-page .custom-table td {
            padding: 8px 10px !important;
            font-size: 12.5px !important;
        }
        .cel-common-card > .card-body {
            padding: 12px !important;
        }
    }
    @media (max-width: 576px) {
        .ce-dates .input-group > .input-group-text {
            display: none !important;
        }
        .ce-dates .input-group > .nx-date-wrap .nx-date-trigger {
            width: 100% !important;
            font-size: 12.5px !important;
            padding-left: 10px !important;
            padding-right: 8px !important;
        }
        .cel-common-footer {
            flex-direction: column;
            align-items: stretch;
        }
        .cel-common-footer #saveCommon {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-2 cel-page">
    <div class="card shadow-sm" style="border-radius: 16px; border: 1px solid #EAECEF; overflow: hidden;">
        <div class="card-header" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); color: white; border: none; padding: 14px 18px;">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <h6 class="mb-0 d-flex align-items-center gap-2 fw-semibold"><i class="bi bi-link-45deg"></i> Link Events for <span id="clientName" class="fw-bold"></span></h6>
            </div>
        </div>
        <div class="card-body p-3">
            <div class="cel-toolbar">
                <div class="cel-toolbar-actions">
                    <input type="month" id="monthFilter" class="form-control form-control-sm" style="width: 170px; border-radius: 10px; border-color: #DADCE5;" value="{{ date('Y-m') }}">
                    <button class="table-search-btn" id="saveLinks"><i class="bi bi-save me-1"></i> Save Links</button>
                    <a class="lms-btn-outline text-decoration-none" href="{{ route('calendar-client-event.links') }}"><i class="bi bi-arrow-left"></i> Back</a>
                </div>
                <span class="badge rounded-pill" style="background: #EEF4FF; color: #1D74F9; border: 1px solid #BFDBFE; padding: 6px 12px; font-size: 12px;" id="selectedCount">0 selected</span>
            </div>
            <div class="modern-card data-table-card">
                <div class="modern-card-body">
                    <div class="table-responsive">
                        <table class="table custom-table mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 60px;"><input type="checkbox" id="checkAll"></th>
                                    <th style="width: 140px;">Date</th>
                                    <th>Event</th>
                                </tr>
                            </thead>
                            <tbody id="eventsTbody"><tr><td colspan="3" class="text-center py-4 text-muted">Loading...</td></tr></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row g-3 mt-2">
                <div class="col-12">
                    <div class="card cel-common-card" style="background:#F8FAFD; border: 1px solid #EAECEF; border-radius: 14px;">
                        <div class="card-body">
                            <h6 class="mb-2 fw-bold" style="color: #1D1E20;"><i class="bi bi-collection me-2 text-primary"></i>Common Events</h6>
                            <div id="commonEventsContainer" class="row g-2"></div>
                            <div class="cel-common-footer">
                                <button class="lms-btn-outline" id="saveCommon"><i class="bi bi-save"></i> Save Common Events</button>
                                <small class="text-muted">Tip: check an item to add one or more dates.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toasts -->
<div class="position-fixed" style="right: 12px; bottom: 12px; z-index: 1080;">
  <div id="actionToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body" id="toastMsg">Saved</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
    const clientId = {{ (int)($clientId ?? 0) }};
    let linked = [];
    let commonEvents = [];
    let existingCommon = {};

    function load(){
        const month = $('#monthFilter').val();
        $.when(
            $.get(`/calendar/client-event-links/${clientId}/events`, { month: month }),
            $.get(`/calendar/client-event-links/${clientId}/common-events`, { month: month })
        ).done(function(evRes, comRes){
            const resp = evRes[0];
            $('#clientName').text(resp.client?.name || '');
            linked = (resp.linked_event_ids || []).map(String);
            const rows = resp.events || [];
            let html = '';
            if (rows.length === 0) html = '<tr><td colspan="3" class="text-muted">No events found</td></tr>';
            else {
                html = rows.map(function(r){
                    const checked = linked.includes(String(r.id)) ? 'checked' : '';
                    return `<tr>
                        <td class="text-center"><input type="checkbox" class="evchk" value="${r.id}" ${checked}></td>
                        <td class="text-nowrap">${r.event_date || ''}</td>
                        <td>${r.name || ''}</td>
                    </tr>`;
                }).join('');
            }
            $('#eventsTbody').html(html);
            // Common events render
            const com = comRes[0] || {};
            commonEvents = com.common_events || [];
            existingCommon = com.existing || {};
            renderCommonEvents();
        }).fail(function(){ $('#eventsTbody').html('<tr><td colspan="3" class="text-danger">Failed to load</td></tr>'); });
    }

    function renderCommonEvents(){
        let html = '';
        if (!commonEvents || commonEvents.length === 0){ html = '<div class="text-muted">No common events</div>'; }
        else {
            html = commonEvents.map(function(ce){
                const dates = existingCommon[ce.id] || [];
                const checked = dates.length > 0 ? 'checked' : '';
                const inputs = (dates.length ? dates : ['']).map(function(d, idx){
                    return `<div class=\"input-group input-group-sm mb-1\" data-ce-id=\"${ce.id}\">\
                                <span class=\"input-group-text\">Date</span>\
                                <input type=\"date\" class=\"form-control ce-date\" value=\"${d || ''}\">\
                                <button class=\"btn btn-outline-secondary add-date\" type=\"button\"><i class=\"bi bi-plus\"></i></button>\
                                <button class=\"btn btn-outline-danger remove-date\" type=\"button\"><i class=\"bi bi-x\"></i></button>\
                            </div>`;
                }).join('');
                return `<div class=\"col-md-6\">\
                            <div class=\"border rounded p-2 bg-white\">\
                                <div class=\"form-check mb-2\">\
                                    <input class=\"form-check-input ce-check\" type=\"checkbox\" id=\"ce_${ce.id}\" data-id=\"${ce.id}\" ${checked}>\
                                    <label class=\"form-check-label\" for=\"ce_${ce.id}\">${ce.name}</label>\
                                </div>\
                                <div class=\"ce-dates\" data-id=\"${ce.id}\" style=\"display:${checked? 'block':'none'};\">${inputs}</div>\
                            </div>\
                        </div>`;
            }).join('');
        }
        $('#commonEventsContainer').html(html);
    }

    // filters removed
    $(document).on('change', '#checkAll', function(){
        const checked = $(this).is(':checked');
        $('.evchk').prop('checked', checked);
        updateSelectedCount();
    });
    $('#monthFilter').on('change', load);
    $(document).on('change', '.evchk', updateSelectedCount);
    function updateSelectedCount(){
        const n = $('.evchk:checked').length;
        $('#selectedCount').text(`${n} selected`);
    }
    $('#saveLinks').on('click', function(){
        const selected = $('.evchk:checked').map(function(){ return $(this).val(); }).get();
        const month = $('#monthFilter').val();
        $.ajax({
            url: `/calendar/client-event-links/${clientId}/save`,
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                event_ids: selected,
                month: month
            }
        }).done(function(resp){
            if (resp && resp.success) {
                showToast('Event links saved');
                load();
            } else {
                alert(resp?.message || 'Failed to save');
            }
        }).fail(function(){ alert('Failed to save'); });
    });

    // Common events interactions
    $(document).on('change', '.ce-check', function(){
        const id = $(this).data('id');
        const show = $(this).is(':checked');
        $(`.ce-dates[data-id=${id}]`).toggle(show);
    });
    $(document).on('click', '.add-date', function(){
        const group = $(this).closest('.input-group');
        const ceId = group.data('ce-id');
        const freshGroup = $(`<div class="input-group input-group-sm mb-1" data-ce-id="${ceId}">
            <span class="input-group-text">Date</span>
            <input type="date" class="form-control ce-date" value="">
            <button class="btn btn-outline-secondary add-date" type="button"><i class="bi bi-plus"></i></button>
            <button class="btn btn-outline-danger remove-date" type="button"><i class="bi bi-x"></i></button>
        </div>`);
        group.after(freshGroup);
        if (window.NexoraDate && typeof window.NexoraDate.enhanceAll === 'function') {
            window.NexoraDate.enhanceAll(freshGroup[0]);
        }
    });
    $(document).on('click', '.remove-date', function(){
        const container = $(this).closest('.ce-dates');
        const groups = container.find('.input-group');
        if (groups.length > 1) {
            $(this).closest('.input-group').remove();
        } else {
            $(this).closest('.input-group').find('input.ce-date').val('');
        }
    });
    $('#saveCommon').on('click', function(){
        const items = [];
        $('.ce-check:checked').each(function(){
            const id = $(this).data('id');
            const dates = $(`.ce-dates[data-id=${id}] input.ce-date`).map(function(){ return $(this).val(); }).get().filter(Boolean);
            if (dates.length > 0) items.push({ common_event_id: id, dates });
        });
        const month = $('#monthFilter').val();
        $.ajax({
            url: `/calendar/client-event-links/${clientId}/common-events/save`,
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                items: items,
                month: month
            }
        }).done(function(resp){
            if (resp && resp.success) { showToast('Common events saved'); load(); }
            else { alert(resp?.message || 'Failed to save'); }
        }).fail(function(){ alert('Failed to save'); });
    });

    function showToast(msg){
        $('#toastMsg').text(msg || 'Saved');
        try {
            new bootstrap.Toast(document.getElementById('actionToast')).show();
        } catch(e) { /* no-op */ }
    }

    $(document).ready(load);
})();
</script>
@endpush


