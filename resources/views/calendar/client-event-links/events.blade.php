@extends('layouts.app')

@section('title', 'Client-Event Links')
@section('page_title', 'Manage Calendar')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<style>
  .sm-workspace-wrap {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    color: #0F172A;
  }

  .sm-toolbar-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 0.55rem 0.9rem;
    margin-bottom: 0.75rem;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.6rem;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02);
  }

  .sm-common-card,
  .sm-events-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 0.9rem 1rem;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
  }

  .sm-events-card { margin-bottom: 0.75rem; }

  .sm-card-head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 10px;
  }

  .sm-card-title {
    font-size: 14px;
    font-weight: 800;
    color: #0F172A;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin: 0;
  }

  /* ── Compact Event Grid (replaces long table) ── */
  .sm-ev-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
    gap: 8px;
    max-height: 300px;
    overflow-y: auto;
    padding: 2px;
  }

  .sm-ev-item {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 7px 10px;
    border: 1px solid #E2E8F0;
    border-radius: 9px;
    background: #FFFFFF;
    cursor: pointer;
    transition: all 0.15s ease;
    margin: 0;
    min-width: 0;
  }

  .sm-ev-item:hover {
    border-color: #BFDBFE;
    background: #F8FBFF;
  }

  .sm-ev-item.is-checked {
    border-color: #93C5FD;
    background: #EFF6FF;
  }

  .sm-ev-item .form-check-input {
    margin: 0;
    flex-shrink: 0;
    cursor: pointer;
  }

  .sm-ev-name {
    font-size: 12.5px;
    font-weight: 700;
    color: #0F172A;
    line-height: 1.25;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .sm-ev-date {
    font-size: 11px;
    font-weight: 600;
    color: #64748B;
    font-variant-numeric: tabular-nums;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }

  .sm-date-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 9px;
    border-radius: 7px;
    background: #EFF6FF;
    color: #1D4ED8;
    border: 1px solid #BFDBFE;
    font-size: 12px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
  }

  /* ── Common Events: compact card + date chips ── */
  .sm-ce-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 10px;
    align-items: start;
  }

  .sm-ce-card {
    border: 1px solid #E2E8F0;
    border-radius: 11px;
    padding: 10px 12px;
    background: #FFFFFF;
    transition: border-color 0.15s ease, background-color 0.15s ease;
  }

  .sm-ce-card.is-on {
    border-color: #BFDBFE;
    background: #FBFDFF;
  }

  .sm-ce-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
  }

  .sm-ce-count {
    font-size: 10.5px;
    font-weight: 700;
    color: #1D4ED8;
    background: #EFF6FF;
    border: 1px solid #DBEAFE;
    border-radius: 999px;
    padding: 1px 8px;
  }

  .sm-chip-wrap {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    margin-top: 9px;
    max-height: 118px;
    overflow-y: auto;
    padding-right: 2px;
  }

  .sm-chip {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 2px 4px 2px 9px;
    border-radius: 999px;
    background: #EFF6FF;
    border: 1px solid #BFDBFE;
    color: #1D4ED8;
    font-size: 11.5px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
  }

  .sm-chip button {
    width: 18px;
    height: 18px;
    border-radius: 50%;
    border: none;
    background: transparent;
    color: #64748B;
    font-size: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    cursor: pointer;
    transition: all 0.14s ease;
  }

  .sm-chip button:hover {
    background: #FEE2E2;
    color: #DC2626;
  }

  .sm-ce-add {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 9px;
    padding-top: 9px;
    border-top: 1px dashed #E2E8F0;
  }

  .sm-ce-add .nx-date-wrap { flex: 1; min-width: 0; }
  .sm-ce-empty { font-size: 11.5px; color: #94A3B8; font-weight: 600; margin-top: 9px; }
</style>
@endpush

@section('content')
<div class="container-fluid sm-workspace-wrap p-0">

  <!-- Workspace Breadcrumb & Header -->
  <div class="lms-top-bar mb-2">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / Social Media</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #64748B; font-size: 12px; font-weight: 600;">Event Links</span>
      </div>
      <h2 style="font-size: 20px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
        <span class="lms-grad-word">Link Events</span>
        <span id="clientName" style="color: #0F172A;"></span>
      </h2>
      <p style="font-size: 12.5px; color: #64748B; margin: 2px 0 0;">Select monthly events and schedule recurring common campaigns for this client.</p>
    </div>

    <div class="d-flex align-items-center gap-2">
      <a class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" href="{{ route('calendar-client-event.links') }}" style="border-radius: 8px; font-weight: 600; font-size: 12.5px; padding: 6px 12px;">
        <i class="bi bi-arrow-left"></i> Back to Clients
      </a>
    </div>
  </div>

  <!-- Month Filter & Save Toolbar -->
  <div class="sm-toolbar-card">
    <div class="d-flex flex-wrap align-items-center gap-2">
      <div class="d-flex align-items-center gap-2">
        <label for="monthFilter" class="text-muted fw-bold mb-0" style="font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.4px;">Month:</label>
        <input type="month" id="monthFilter" class="form-control form-control-sm" value="{{ date('Y-m') }}" style="border-radius: 8px; border-color: #CBD5E1; font-size: 13px; width: 170px;">
      </div>
      <button class="btn btn-sm text-white fw-bold d-inline-flex align-items-center gap-1" id="saveLinks" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px; padding: 5px 14px; font-size: 12.5px; box-shadow: 0 3px 10px rgba(29, 116, 249, 0.25);">
        <i class="bi bi-check2-circle"></i> Save Links
      </button>
    </div>

    <span class="badge" id="selectedCount" style="background: #EFF6FF; color: #1D74F9; border: 1px solid #BFDBFE; font-size: 12px; font-weight: 700; padding: 5px 12px; border-radius: 999px;">0 selected</span>
  </div>

  <!-- Events (Compact Grid) -->
  <div class="sm-events-card">
    <div class="sm-card-head">
      <h6 class="sm-card-title"><i class="bi bi-calendar-event text-primary"></i><span>Monthly Events</span></h6>
      <label class="d-inline-flex align-items-center gap-2 mb-0" style="font-size: 12px; font-weight: 700; color: #475569; cursor: pointer;">
        <input type="checkbox" class="form-check-input m-0" id="checkAll">
        Select all
      </label>
    </div>
    <div class="sm-ev-grid" id="eventsGrid">
      <div class="text-muted small py-2"><span class="spinner-border spinner-border-sm text-primary me-2" role="status"></span>Loading events...</div>
    </div>
  </div>

  <!-- Common Events Section -->
  <div class="sm-common-card">
    <div class="sm-card-head">
      <div>
        <h6 class="sm-card-title"><i class="bi bi-collection text-primary"></i><span>Common Events</span></h6>
        <small class="text-muted" style="font-size: 11.5px;">Check an item, then pick dates — each date becomes a chip.</small>
      </div>
      <button class="btn btn-sm text-white fw-bold d-inline-flex align-items-center gap-1" id="saveCommon" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px; padding: 5px 14px; font-size: 12.5px; box-shadow: 0 3px 10px rgba(29, 116, 249, 0.25);">
        <i class="bi bi-save"></i> Save Common Events
      </button>
    </div>
    <div id="commonEventsContainer" class="sm-ce-grid"></div>
  </div>
</div>

<!-- Toasts -->
<div class="position-fixed" style="right: 16px; bottom: 16px; z-index: 1080;">
  <div id="actionToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true" style="border-radius: 10px;">
    <div class="d-flex">
      <div class="toast-body fw-semibold" id="toastMsg">Saved</div>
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

    function esc(s){
        return String(s == null ? '' : s)
            .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
            .replace(/"/g,'&quot;').replace(/'/g,'&#039;');
    }

    function shortDate(iso){
        // 2026-11-04 -> 04 Nov
        const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(iso || '');
        if (!m) return iso || '';
        const names = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        return m[3] + ' ' + names[parseInt(m[2], 10) - 1];
    }

    function load(){
        const month = $('#monthFilter').val();
        $.when(
            $.get(`/calendar/client-event-links/${clientId}/events`, { month: month }),
            $.get(`/calendar/client-event-links/${clientId}/common-events`, { month: month })
        ).done(function(evRes, comRes){
            const resp = evRes[0];
            $('#clientName').text(resp.client?.name ? `— ${resp.client.name}` : '');
            linked = (resp.linked_event_ids || []).map(String);
            const rows = resp.events || [];
            let html = '';
            if (rows.length === 0) {
                html = '<div class="text-muted small py-2">No events found for this month</div>';
            } else {
                html = rows.map(function(r){
                    const isChecked = linked.includes(String(r.id));
                    return `<label class="sm-ev-item ${isChecked ? 'is-checked' : ''}">
                        <input type="checkbox" class="form-check-input evchk" value="${r.id}" ${isChecked ? 'checked' : ''}>
                        <span style="min-width:0;">
                            <span class="sm-ev-name d-block" title="${esc(r.name)}">${esc(r.name)}</span>
                            <span class="sm-ev-date"><i class="bi bi-calendar3"></i>${esc(r.event_date ? shortDate(r.event_date) : '—')}</span>
                        </span>
                    </label>`;
                }).join('');
            }
            $('#eventsGrid').html(html);
            $('#checkAll').prop('checked', false);
            updateSelectedCount();
            // Common events render
            const com = comRes[0] || {};
            commonEvents = com.common_events || [];
            existingCommon = com.existing || {};
            renderCommonEvents();
        }).fail(function(){ $('#eventsGrid').html('<div class="text-danger small py-2">Failed to load events</div>'); });
    }

    function buildChip(ceId, iso){
        return `<span class="sm-chip" data-iso="${iso}">
                    <i class="bi bi-calendar3" style="font-size:10px;"></i>${esc(shortDate(iso))}
                    <input type="hidden" class="ce-date" value="${iso}">
                    <button type="button" class="remove-date" title="Remove date"><i class="bi bi-x-lg"></i></button>
                </span>`;
    }

    function updateCeCount(ceId){
        const n = $(`.ce-dates[data-id=${ceId}] .sm-chip`).length;
        const $card = $(`.sm-ce-card[data-id=${ceId}]`);
        $card.find('.sm-ce-count').text(n + (n === 1 ? ' date' : ' dates'));
        $card.find('.sm-ce-empty').toggle(n === 0);
    }

    function renderCommonEvents(){
        let html = '';
        if (!commonEvents || commonEvents.length === 0){ html = '<div class="text-muted small">No common events</div>'; }
        else {
            html = commonEvents.map(function(ce){
                const dates = (existingCommon[ce.id] || []).slice().sort();
                const on = dates.length > 0;
                const chips = dates.map(function(d){ return buildChip(ce.id, d); }).join('');
                return `<div class="sm-ce-card ${on ? 'is-on' : ''}" data-id="${ce.id}">
                            <div class="sm-ce-top">
                                <div class="form-check m-0">
                                    <input class="form-check-input ce-check" type="checkbox" id="ce_${ce.id}" data-id="${ce.id}" ${on ? 'checked' : ''}>
                                    <label class="form-check-label fw-bold text-dark" style="font-size: 13px;" for="ce_${ce.id}">${esc(ce.name)}</label>
                                </div>
                                <span class="sm-ce-count">${dates.length} ${dates.length === 1 ? 'date' : 'dates'}</span>
                            </div>
                            <div class="ce-dates" data-id="${ce.id}" style="display:${on ? 'block' : 'none'};">
                                <div class="sm-chip-wrap">${chips}</div>
                                <div class="sm-ce-empty" style="display:${on ? 'none' : 'block'};">No dates yet — pick one below.</div>
                                <div class="sm-ce-add">
                                    <input type="date" class="form-control form-control-sm ce-picker" data-id="${ce.id}" placeholder="Add a date">
                                </div>
                            </div>
                        </div>`;
            }).join('');
        }
        $('#commonEventsContainer').html(html);
        if (window.NexoraDate && window.NexoraDate.enhanceAll) {
            window.NexoraDate.enhanceAll(document.getElementById('commonEventsContainer'));
        }
    }

    // filters removed
    $(document).on('change', '#checkAll', function(){
        const checked = $(this).is(':checked');
        $('.evchk').prop('checked', checked).each(function(){
            $(this).closest('.sm-ev-item').toggleClass('is-checked', checked);
        });
        updateSelectedCount();
    });
    $('#monthFilter').on('change', load);
    $(document).on('change', '.evchk', function(){
        $(this).closest('.sm-ev-item').toggleClass('is-checked', $(this).is(':checked'));
        updateSelectedCount();
    });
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
        $(`.sm-ce-card[data-id=${id}]`).toggleClass('is-on', show);
    });

    // Picking a date adds it as a chip (no duplicates), keeps chips sorted
    $(document).on('change', '.ce-picker', function(){
        const $picker = $(this);
        const iso = $picker.val();
        const ceId = $picker.data('id');
        if (!iso) return;
        const $wrap = $(`.ce-dates[data-id=${ceId}] .sm-chip-wrap`);
        const exists = $wrap.find('.sm-chip').filter(function(){ return $(this).data('iso') === iso; }).length > 0;
        if (!exists) {
            const chips = $wrap.find('.sm-chip').map(function(){ return String($(this).data('iso')); }).get();
            chips.push(iso);
            chips.sort();
            $wrap.html(chips.map(function(d){ return buildChip(ceId, d); }).join(''));
        }
        $picker.val('').trigger('change');   // reset picker (sync handled by Nexora valHook)
        updateCeCount(ceId);
    });

    $(document).on('click', '.sm-chip .remove-date', function(){
        const ceId = $(this).closest('.ce-dates').data('id');
        $(this).closest('.sm-chip').remove();
        updateCeCount(ceId);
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


