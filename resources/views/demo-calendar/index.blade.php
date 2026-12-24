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
        <style>
            .dc-toolbar { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px; background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:10px 14px; margin-bottom:10px; box-shadow:0 2px 8px rgba(15,23,42,.04); }
            .dc-nav { display:flex; align-items:center; gap:8px; }
            .dc-nav-btn { display:inline-flex; align-items:center; justify-content:center; height:36px; padding:0 14px; border:none; border-radius:10px; font-size:13px; font-weight:600; color:#fff; cursor:pointer; background:linear-gradient(135deg,#1D74F9 0%,#A811F7 100%); box-shadow:0 4px 12px rgba(29,116,249,.25); transition:all .2s ease; }
            .dc-nav-btn:hover { opacity:.92; transform:translateY(-1px); }
            .dc-nav-btn.is-ghost { background:#fff; color:#334155; border:1px solid #DCE3F2; box-shadow:none; width:36px; padding:0; }
            .dc-nav-btn.is-ghost:hover { background:#F4F7FC; color:#1D74F9; }
            #allWeekLabel { font-size:14px; font-weight:700; color:#0f172a; min-width:150px; text-align:center; }
            .dc-actions { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
            .dc-actions-select { flex-shrink:0; }
            .dc-actions-select .nx-select-wrap,
            .dc-actions-select select { width:100% !important; }
            .dc-search { display:inline-flex; align-items:center; gap:8px; background:#fff; border:1px solid #e2e8f0; border-radius:10px; padding:0 12px; height:40px; width:230px; }
            .dc-search input { border:none; outline:none; background:transparent; font-size:13px; width:100%; }
            .dc-filterbox { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:12px; background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:12px 14px; margin-bottom:10px; }
            .dc-filterbox label { font-size:12px; font-weight:600; color:#475569; margin-bottom:4px; display:block; }
            .dc-card { background:#fff; border:1px solid #e2e8f0; border-radius:14px; box-shadow:0 2px 10px rgba(15,23,42,.04); overflow:hidden; }
            .dc-scroll { overflow-y:auto; overflow-x:hidden; max-height:calc(100vh - 215px); }
            .dc-inner { width:100%; min-width:0; }
            @media (max-width: 991.98px) {
                .dc-scroll { overflow-x:auto; }
                .dc-inner { min-width:860px; }
            }
            .dc-head { display:grid; grid-template-columns:64px repeat(7,minmax(0,1fr)); position:sticky; top:0; z-index:30; background:#fff; border-bottom:1px solid #e2e8f0; }
            .dc-head > div { padding:10px 6px; text-align:center; font-size:12.5px; font-weight:600; color:#334155; border-left:1px solid #eef2f7; min-width:0; }
            .dc-head > div:first-child { border-left:none; }
            .dc-head .is-today { background:linear-gradient(135deg,#1D74F9 0%,#A811F7 100%); color:#fff; }
            .dc-head small { display:block; font-weight:500; opacity:.8; font-size:11px; }
            .dc-body { display:grid; grid-template-columns:64px repeat(7,minmax(0,1fr)); position:relative; }
            .dc-times { position:relative; background:#fafbfd; min-width:0; }
            .dc-time-label { position:absolute; right:8px; transform:translateY(-50%); font-size:11px; font-weight:600; color:#94a3b8; white-space:nowrap; }
            .dc-day { position:relative; border-left:1px solid #eef2f7; cursor:crosshair; user-select:none; touch-action:pan-y; min-width:0; }
            .dc-day.is-today { background:rgba(29,116,249,.03); }
            .dc-hline { position:absolute; left:0; right:0; height:0; border-top:1px solid #e8edf5; pointer-events:none; }
            .dc-hline.is-half { border-top:1px dashed #f0f3f8; }
            .dc-gap { display:none; }
            .dc-sel { position:absolute; left:1px; right:1px; z-index:20; border-radius:0; background:linear-gradient(135deg,rgba(29,116,249,.9) 0%,rgba(168,17,247,.9) 100%); color:#fff; padding:6px 8px; font-size:12px; font-weight:700; box-shadow:0 4px 16px rgba(29,116,249,.32); pointer-events:none; overflow:visible; border-left:3px solid #1D74F9; }
            .dc-sel small { display:block; font-weight:500; opacity:.92; font-size:11px; }
            .dc-sel-handle { position:absolute; width:10px; height:10px; border-radius:50%; background:#ffffff; border:2px solid #1D74F9; box-shadow:0 1px 4px rgba(15,23,42,.25); pointer-events:none; left:50%; transform:translateX(-50%); }
            .dc-sel-handle.is-top { top:-5px; }
            .dc-sel-handle.is-bot { bottom:-5px; border-color:#A811F7; }
            .dc-slot-zone { position:absolute; left:0; right:0; z-index:2; pointer-events:auto; transition:background .15s ease; }
            .dc-slot-zone:hover { background:rgba(29,116,249,.07); }
            .dc-slot-zone:hover .dc-slot-plus { opacity:1; }
            .dc-slot-plus { position:absolute; right:5px; bottom:5px; width:20px; height:20px; border-radius:50%; border:1px solid #cbd5e1; background:#ffffff; color:#1D74F9; font-size:12px; line-height:1; display:inline-flex; align-items:center; justify-content:center; cursor:pointer; pointer-events:auto; z-index:22; opacity:0.85; transition:all .15s ease; padding:0; box-shadow:0 1px 4px rgba(15,23,42,.08); }
            .dc-slot-plus:hover { opacity:1; background:linear-gradient(135deg,#1D74F9 0%,#A811F7 100%); color:#fff; border-color:transparent; transform:scale(1.1); }
            .dc-evt { position:absolute; z-index:10; border-radius:4px; padding:4px 7px; font-size:11px; line-height:1.25; overflow:visible; cursor:pointer; border:1px solid transparent; border-left-width:3.5px; box-shadow:0 2px 6px rgba(15,23,42,.07); transition:box-shadow .15s ease, transform .15s ease; display:flex; flex-direction:column; justify-content:flex-start; gap:1px; }
            .dc-evt:hover { box-shadow:0 6px 16px rgba(15,23,42,.15); z-index:25; }
            .dc-evt-handle { position:absolute; left:50%; transform:translateX(-50%); width:9px; height:9px; border-radius:50%; background:#ffffff; border:2px solid #334155; opacity:0; transition:opacity .15s ease; pointer-events:none; z-index:3; }
            .dc-evt-handle.is-top { top:-5px; }
            .dc-evt-handle.is-bot { bottom:-5px; }
            .dc-evt:hover .dc-evt-handle { opacity:1; }
            .dc-hover-card { position:fixed; z-index:9999; pointer-events:none; background:#ffffff; color:#0f172a; border:1px solid #e2e8f0; border-radius:12px; padding:10px 12px; min-width:220px; max-width:290px; box-shadow:0 14px 32px rgba(15,23,42,.18); font-size:12px; display:none; }
            .dc-hover-card .hc-title { font-weight:700; font-size:13px; color:#0f172a; margin-bottom:4px; }
            .dc-hover-card .hc-row { display:flex; align-items:center; gap:6px; color:#475569; font-size:11.5px; margin-top:3px; }
            .dc-hover-card .hc-row i { color:#1D74F9; width:13px; text-align:center; flex-shrink:0; }
            .dc-evt-top { display:flex; align-items:center; justify-content:space-between; gap:4px; min-width:0; }
            .dc-evt .t { font-weight:700; color:#0f172a; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; font-size:11.5px; }
            .dc-evt .m { color:#475569; font-size:10.5px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
            .dc-evt .pill { display:inline-block; font-size:9px; font-weight:700; padding:1px 6px; border-radius:999px; flex-shrink:0; line-height:1.25; }
            .dc-evt.is-cancelled { opacity:.55; }
            .dc-evt.is-cancelled .t { text-decoration:line-through; }
            .dc-now { position:absolute; left:0; right:0; height:0; border-top:2px solid #ef4444; z-index:25; pointer-events:none; }
            .dc-now::before { content:''; position:absolute; left:-4px; top:-5px; width:8px; height:8px; border-radius:50%; background:#ef4444; }
            .dc-hint { font-size:12px; color:#64748b; margin-top:8px; }
            .dc-res-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(195px,1fr)); gap:6px; max-height:92px; overflow-y:auto; padding:6px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; }
            .dc-res-chip { display:flex; align-items:center; justify-content:space-between; gap:6px; padding:5px 8px; background:#fff; border:1px solid #e2e8f0; border-radius:8px; font-size:12px; margin:0; cursor:pointer; transition:border-color .15s ease, background .15s ease; }
            .dc-res-chip:hover:not(.is-disabled) { border-color:#1D74F9; background:#f8fbff; }
            .dc-res-chip.is-disabled { opacity:.5; cursor:not-allowed; background:#f1f5f9; }
            .dc-res-dot { width:8px; height:8px; border-radius:50%; flex-shrink:0; }
            .dc-time-bar { display:flex; align-items:center; justify-content:space-between; gap:8px; padding:7px 12px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; cursor:pointer; font-size:12.5px; transition:border-color .15s ease, background .15s ease; }
            .dc-time-bar:hover { border-color:#1D74F9; background:#f4f8ff; }
            .dc-time-popover { display:none; margin-top:6px; padding:10px 12px; background:#ffffff; border:1px solid #e2e8f0; border-radius:10px; box-shadow:0 8px 24px rgba(15,23,42,.1); }
            .dc-time-popover.is-open { display:block; }
            .dc-time-popover label { font-size:11px; font-weight:600; color:#64748b; margin-bottom:3px; display:block; }
            /* Teams-style Week / Month / Year Picker */
            .dc-week-wrap { position:relative; display:inline-block; }
            .dc-week-trigger { display:inline-flex; align-items:center; gap:6px; height:36px; padding:0 12px; background:#f8fafc; border:1px solid #DCE3F2; border-radius:10px; font-size:13.5px; font-weight:700; color:#0f172a; cursor:pointer; transition:all .15s ease; }
            .dc-week-trigger:hover { background:#eef4ff; border-color:#1D74F9; color:#1D74F9; }
            .dc-week-pop { display:none; position:absolute; top:calc(100% + 8px); left:0; z-index:60; background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; box-shadow:0 16px 40px rgba(15,23,42,.15); padding:14px; width:470px; max-width:92vw; }
            .dc-week-pop.is-open { display:flex; gap:14px; }
            .dc-wp-left { flex:1.15; border-right:1px solid #f1f5f9; padding-right:12px; }
            .dc-wp-right { flex:0.85; display:flex; flex-direction:column; }
            .dc-wp-hdr { display:flex; align-items:center; justify-content:space-between; margin-bottom:8px; font-weight:700; font-size:13px; color:#0f172a; }
            .dc-wp-hdr button { border:none; background:#f8fafc; color:#475569; width:24px; height:24px; border-radius:6px; display:inline-flex; align-items:center; justify-content:center; cursor:pointer; }
            .dc-wp-hdr button:hover { background:#eff4ff; color:#1D74F9; }
            .dc-wp-dow { display:grid; grid-template-columns:repeat(7,1fr); text-align:center; font-size:10.5px; font-weight:700; color:#94a3b8; margin-bottom:4px; }
            .dc-wp-days { display:flex; flex-direction:column; gap:2px; }
            .dc-wp-row { display:grid; grid-template-columns:repeat(7,1fr); border-radius:8px; padding:1px; border:1px solid transparent; }
            .dc-wp-row.is-active-week { background:#eef4ff; border-color:#bfdbfe; }
            .dc-wp-day { border:none; background:transparent; height:28px; font-size:12px; font-weight:600; color:#1e293b; border-radius:50%; cursor:pointer; display:flex; align-items:center; justify-content:center; }
            .dc-wp-day:hover { background:#dbeafe; color:#1D74F9; }
            .dc-wp-day.is-out { color:#cbd5e1; font-weight:400; }
            .dc-wp-day.is-today { background:linear-gradient(135deg,#1D74F9 0%,#A811F7 100%); color:#fff !important; font-weight:700; }
            .dc-wp-months { display:grid; grid-template-columns:repeat(4,1fr); gap:6px; margin-top:4px; }
            .dc-wp-month { border:none; background:transparent; padding:8px 4px; border-radius:8px; font-size:12px; font-weight:600; color:#334155; cursor:pointer; }
            .dc-wp-month:hover { background:#f1f5f9; color:#1D74F9; }
            .dc-wp-month.is-active { background:#eef4ff; color:#1D74F9; font-weight:700; }
        </style>
        <div class="dc-toolbar">
            <div class="dc-nav">
                <button type="button" class="dc-nav-btn" id="allThisWeek">This Week</button>
                <button type="button" class="dc-nav-btn is-ghost" id="allPrevWeek" title="Previous Week"><i class="bi bi-chevron-left"></i></button>
                <div class="dc-week-wrap">
                    <button type="button" class="dc-week-trigger" id="allWeekPickerBtn">
                        <span id="allWeekLabel" style="min-width:auto;"></span>
                        <i class="bi bi-chevron-down text-muted" style="font-size:11px;"></i>
                    </button>
                    <div class="dc-week-pop" id="dcWeekPop">
                        <div class="dc-wp-left">
                            <div class="dc-wp-hdr">
                                <span id="dcWpMonthTitle">December 2026</span>
                                <div class="d-flex gap-1">
                                    <button type="button" id="dcWpPrevMonth" title="Previous Month"><i class="bi bi-arrow-up-short"></i></button>
                                    <button type="button" id="dcWpNextMonth" title="Next Month"><i class="bi bi-arrow-down-short"></i></button>
                                </div>
                            </div>
                            <div class="dc-wp-dow"><span>M</span><span>T</span><span>W</span><span>T</span><span>F</span><span>S</span><span>S</span></div>
                            <div class="dc-wp-days" id="dcWpDaysGrid"></div>
                        </div>
                        <div class="dc-wp-right">
                            <div class="dc-wp-hdr">
                                <span id="dcWpYearTitle">2026</span>
                                <div class="d-flex gap-1">
                                    <button type="button" id="dcWpPrevYear" title="Previous Year"><i class="bi bi-arrow-up-short"></i></button>
                                    <button type="button" id="dcWpNextYear" title="Next Year"><i class="bi bi-arrow-down-short"></i></button>
                                </div>
                            </div>
                            <div class="dc-wp-months" id="dcWpMonthsGrid"></div>
                            <div class="mt-auto text-end pt-2">
                                <button type="button" class="btn btn-sm fw-semibold text-primary px-2 py-1" id="dcWpTodayBtn" style="font-size:12px;">Today</button>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="dc-nav-btn is-ghost" id="allNextWeek" title="Next Week"><i class="bi bi-chevron-right"></i></button>
            </div>
            <div class="dc-actions">
                <div class="dc-actions-select" style="width:175px;">
                    <select id="allFilterEmp" class="form-select form-select-sm" style="height:36px;border-radius:10px;border-color:#e2e8f0;font-size:12.5px;">
                        <option value="">All Demo Resources</option>
                        @foreach($demoEmployees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="dc-actions-select" style="width:130px;">
                    <select id="allFilterStatus" class="form-select form-select-sm" style="height:36px;border-radius:10px;border-color:#e2e8f0;font-size:12.5px;">
                        <option value="">All Status</option>
                        <option value="scheduled">Scheduled</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="dc-search" style="height:36px;width:190px;flex-shrink:0;">
                    <i class="bi bi-search text-muted"></i>
                    <input type="text" id="allFilterSearch" placeholder="Search title, client...">
                </div>
                @if($myDemoEmployee)
                <button type="button" class="dc-nav-btn" id="btnOpenBusyModal" style="height:36px;">
                    <i class="bi bi-slash-circle me-1"></i> Mark Busy
                </button>
                @endif
            </div>
        </div>
        <div class="dc-card">
            <div class="dc-scroll">
                <div class="dc-inner" id="dcGrid">
                    <div class="text-center py-5 text-muted">Loading weekly calendar...</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Book Demo Slot Modal -->
<div class="modal fade" id="bookSlotModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:16px;overflow:hidden;border:none;">
            <div class="modal-header" style="background:linear-gradient(135deg,#1D74F9 0%,#A811F7 100%);color:#fff;border-bottom:none;">
                <h5 class="modal-title" style="font-size:15px;font-weight:700;">Book Demo Slot</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="bookSlotForm" style="display:flex;flex-direction:column;min-height:0;flex:1 1 auto;overflow:hidden;">
                @csrf
                <input type="hidden" name="booking_date" id="book_date">
                <input type="hidden" name="demo_slot_id" id="book_slot_id">
                <div class="modal-body py-2 px-3" style="overflow-y:auto;flex:1 1 auto;">
                    <div class="mb-2">
                        <div class="dc-time-bar" id="dcTimeToggle" title="Click to change date or time">
                            <div class="d-flex align-items-center gap-2 min-w-0">
                                <i class="bi bi-clock text-primary"></i>
                                <span id="book_summary_text" class="fw-semibold text-dark text-truncate"></span>
                                <span id="book_slot_count_badge" class="badge rounded-pill" style="background:#eff4ff;color:#1D74F9;font-size:11px;"></span>
                            </div>
                            <span class="text-primary fw-semibold flex-shrink-0" style="font-size:11.5px;">Change <i class="bi bi-chevron-down ms-1"></i></span>
                        </div>
                        <div class="dc-time-popover" id="dcTimePopover">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-4">
                                    <label for="book_date_picker">Start date</label>
                                    <input type="date" id="book_date_picker" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-4">
                                    <label for="book_start_slot">Start time</label>
                                    <select id="book_start_slot" class="form-select form-select-sm"></select>
                                </div>
                                <div class="col-md-4">
                                    <label for="book_end_slot">End time</label>
                                    <select id="book_end_slot" class="form-select form-select-sm"></select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-2">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <label class="form-label fw-semibold mb-0" style="font-size:12px;">Assign Demo Resources <span class="text-danger">*</span></label>
                            <input type="text" id="book_resource_search" class="form-control form-control-sm" placeholder="Search resource..." style="width:165px;height:26px;font-size:11.5px;">
                        </div>
                        <div id="book_demo_employees_list" class="dc-res-grid"></div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold mb-1" style="font-size:12px;">Title / Agenda <span class="text-danger">*</span></label>
                            <select class="form-select form-select-sm" name="title" id="book_title" required>
                                <option value="">Select Title / Agenda...</option>
                                @foreach($agendas as $agenda)
                                    <option value="{{ $agenda->title }}">{{ $agenda->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold mb-1" style="font-size:12px;">Meeting Link <span class="text-danger">*</span></label>
                            <input type="url" class="form-control form-control-sm" name="meeting_link" id="book_meeting_link" placeholder="https://meet.google.com/..." required>
                        </div>
                    </div>
                    <div class="row g-2 mb-2 align-items-end">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold mb-1" style="font-size:12px;">Source Type</label>
                            <select class="form-select form-select-sm" name="source_type" id="book_source_type">
                                <option value="">None / Manual</option>
                                <option value="SalesRecord">Sales Lead</option>
                                <option value="Prospectus">Prospectus</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold mb-1" style="font-size:12px;">Select Record</label>
                            <select class="form-select form-select-sm" name="source_id" id="book_source_id">
                                <option value="">Select...</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold mb-1" style="font-size:12px;">Client Name</label>
                            <input type="text" class="form-control form-control-sm" name="client_name" id="book_client_name">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold mb-1" style="font-size:12px;">Client Phone</label>
                            <input type="text" class="form-control form-control-sm" name="client_phone" id="book_client_phone">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold mb-1" style="font-size:12px;">Client Email</label>
                            <input type="email" class="form-control form-control-sm" name="client_email" id="book_client_email" placeholder="client@example.com">
                        </div>
                    </div>
                    <div class="mb-1">
                        <label class="form-label fw-semibold mb-1" style="font-size:12px;">Notes</label>
                        <textarea class="form-control form-control-sm" name="notes" rows="1" placeholder="Optional notes..." style="min-height:36px;"></textarea>
                    </div>
                </div>
                <div class="modal-footer py-2 px-3 border-top bg-white flex-shrink-0" style="border-color:#e2e8f0 !important;">
                    <button type="button" class="btn btn-sm fw-semibold" data-bs-dismiss="modal" style="background:#f1f5f9;color:#334155;border:1px solid #e2e8f0;border-radius:10px;padding:0.45rem 1rem;">Cancel</button>
                    <button type="submit" class="btn btn-sm text-white fw-semibold" style="background:linear-gradient(135deg,#1D74F9 0%,#A811F7 100%);border:none;border-radius:10px;padding:0.45rem 1.2rem;box-shadow:0 4px 12px rgba(29,116,249,0.25);">Confirm Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Cancel Booking Modal -->
<div class="modal fade" id="cancelBookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;overflow:hidden;border:none;">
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
        <div class="modal-content" style="border-radius:16px;overflow:hidden;border:none;">
            <div class="modal-header" style="background:linear-gradient(135deg,#1D74F9 0%,#A811F7 100%);color:#fff;border-bottom:none;">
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
                    <button type="submit" class="btn btn-sm btn-primary fw-semibold" style="background:linear-gradient(135deg,#1D74F9 0%,#A811F7 100%);border:none;border-radius:10px;">Toggle Busy</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- My Booking Detail Modal -->
<div class="modal fade" id="myBookingDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;overflow:hidden;border:none;">
            <div class="modal-header" style="background:linear-gradient(135deg,#1D74F9 0%,#A811F7 100%);color:#fff;border-bottom:none;">
                <h5 class="modal-title" style="font-size:15px;font-weight:700;">Demo Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="myBookingDetailBody" style="font-size:13px;"></div>
        </div>
    </div>
</div>
<!-- Delete Booking Confirmation Modal -->
<div class="modal fade" id="deleteBookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border-radius:16px;overflow:hidden;border:none;">
            <div class="modal-header" style="background:linear-gradient(135deg,#EF4444 0%,#DC2626 100%);color:#fff;border-bottom:none;">
                <h5 class="modal-title" style="font-size:15px;font-weight:700;"><i class="bi bi-trash me-1"></i>Delete Demo</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-3 px-3">
                <p class="mb-1 fw-semibold text-dark" style="font-size:13.5px;">Delete "<span id="deleteBookingTitle"></span>"?</p>
                <p class="mb-0 text-muted" style="font-size:12px;">This will permanently remove this demo booking and cannot be undone.</p>
            </div>
            <div class="modal-footer py-2 px-3 border-top bg-white" style="border-color:#e2e8f0 !important;">
                <button type="button" class="btn btn-sm fw-semibold" data-bs-dismiss="modal" style="background:#f1f5f9;color:#334155;border:1px solid #e2e8f0;border-radius:10px;padding:0.4rem 0.9rem;">Cancel</button>
                <button type="button" class="btn btn-sm text-white fw-semibold" id="confirmDeleteBookingBtn" style="background:linear-gradient(135deg,#EF4444 0%,#DC2626 100%);border:none;border-radius:10px;padding:0.4rem 1rem;box-shadow:0 4px 12px rgba(239,68,68,0.25);">Delete</button>
            </div>
        </div>
    </div>
</div>
<!-- Reschedule Booking Modal -->
<div class="modal fade" id="rescheduleBookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;overflow:hidden;border:none;">
            <div class="modal-header" style="background:linear-gradient(135deg,#1D74F9 0%,#A811F7 100%);color:#fff;border-bottom:none;">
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
                    <button type="submit" class="btn btn-sm btn-primary" style="background:linear-gradient(135deg,#1D74F9 0%,#A811F7 100%);border:none;border-radius:10px;">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Meeting Link Modal -->
<div class="modal fade" id="meetingLinkModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;overflow:hidden;border:none;">
            <div class="modal-header" style="background:linear-gradient(135deg,#1D74F9 0%,#A811F7 100%);color:#fff;border-bottom:none;">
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
                    <button type="submit" class="btn btn-sm btn-primary" style="background:linear-gradient(135deg,#1D74F9 0%,#A811F7 100%);border:none;border-radius:10px;">Save Link</button>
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
            gridHtml += `<button type="button" class="btn btn-sm ${isSel ? 'btn-primary' : 'btn-light'} p-2 d-flex align-items-center justify-content-center" style="font-size:13px;font-weight:600;min-height:52px;border-radius:8px;${isSel ? 'background:linear-gradient(135deg,#1D74F9 0%,#A811F7 100%);border-color:transparent;' : ''}" onclick="selectCalDate('${dateStr}')">${d}</button>`;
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
                            <button type="button" class="btn btn-xs btn-outline-primary" style="border-color:#1D74F9;color:#1D74F9;font-size:11.5px;" onclick="openBusyForSlot(${slot.id})">Mark Busy</button>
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

    window.openMyBookingAction = function(id, groupIds = null) {
        const b = myBookingsCache.find(x => Number(x.id) === Number(id));
        if (!b) return;
        window._activeGroupIds = (groupIds && groupIds.length) ? groupIds.map(Number) : [Number(id)];
        const st = (b.status || 'scheduled').toLowerCase();
        const stStyle = st === 'completed'
            ? 'background:#dcfce7;color:#15803d;'
            : (st === 'cancelled' ? 'background:#fee2e2;color:#b91c1c;' : 'background:#eff4ff;color:#1D74F9;');
        const empNames = (b.demo_employees && b.demo_employees.length)
            ? b.demo_employees.map(e => e.name).join(', ')
            : (b.demo_employee ? b.demo_employee.name : '-');
        const dateLabel = b.booking_date ? b.booking_date.substring(0, 10) : '-';
        let timeLabel = b.slot ? b.slot.label : '-';
        if (window._activeGroupIds.length > 1 && dcSlots.length) {
            const grpBookings = allBookingsCache.filter(x => window._activeGroupIds.includes(Number(x.id)));
            const mins = grpBookings.map(x => dcSlots.find(s => s.id === Number(x.demo_slot_id))).filter(Boolean);
            if (mins.length) {
                const minS = Math.min(...mins.map(m => m.s)), maxE = Math.max(...mins.map(m => m.e));
                timeLabel = `${fmtMin(minS)} – ${fmtMin(maxE)}`;
            }
        }
        const sourceLabel = b.source_type ? `${b.source_type} #${b.source_id || ''}` : '-';

        $('#myBookingDetailBody').html(`
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 p-3 mb-3 rounded-3" style="background:#f8fafc;border:1px solid #e2e8f0;">
                <div>
                    <div class="fw-bold text-dark" style="font-size:15px;">${escHtml(b.title || 'Demo')}</div>
                    <div class="d-flex flex-wrap align-items-center gap-3 mt-1 text-muted" style="font-size:12px;">
                        <span><i class="bi bi-calendar3 me-1 text-primary"></i>${escHtml(dateLabel)}</span>
                        <span><i class="bi bi-clock me-1 text-primary"></i><strong class="text-primary">${escHtml(timeLabel)}</strong></span>
                    </div>
                </div>
                <span class="badge rounded-pill text-capitalize px-3 py-2" style="${stStyle}font-size:11.5px;font-weight:700;">${escHtml(st)}</span>
            </div>

            <div class="row g-2 mb-3">
                <div class="col-md-6">
                    <div class="p-2 px-3 rounded-3 border bg-white h-100" style="border-color:#e2e8f0 !important;">
                        <div class="text-muted" style="font-size:11px;font-weight:600;">Demo Resources</div>
                        <div class="fw-semibold text-dark mt-1" style="font-size:13px;"><i class="bi bi-people me-1 text-primary"></i>${escHtml(empNames)}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-2 px-3 rounded-3 border bg-white h-100" style="border-color:#e2e8f0 !important;">
                        <div class="text-muted" style="font-size:11px;font-weight:600;">Booked By</div>
                        <div class="fw-semibold text-dark mt-1" style="font-size:13px;"><i class="bi bi-person-check me-1 text-primary"></i>${escHtml(b.booked_by ? b.booked_by.name : '-')}</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-2 px-3 rounded-3 border bg-white h-100" style="border-color:#e2e8f0 !important;">
                        <div class="text-muted" style="font-size:11px;font-weight:600;">Client Name</div>
                        <div class="fw-semibold text-dark mt-1" style="font-size:13px;">${escHtml(b.client_name || '-')}</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-2 px-3 rounded-3 border bg-white h-100" style="border-color:#e2e8f0 !important;">
                        <div class="text-muted" style="font-size:11px;font-weight:600;">Client Phone</div>
                        <div class="fw-semibold text-dark mt-1" style="font-size:13px;">${escHtml(b.client_phone || '-')}</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-2 px-3 rounded-3 border bg-white h-100" style="border-color:#e2e8f0 !important;">
                        <div class="text-muted" style="font-size:11px;font-weight:600;">Source</div>
                        <div class="fw-semibold text-dark mt-1" style="font-size:13px;">${escHtml(sourceLabel)}</div>
                    </div>
                </div>
            </div>

            ${b.meeting_link ? `
            <div class="d-flex align-items-center justify-content-between gap-2 p-2 px-3 mb-2 rounded-3" style="background:#f0fdf4;border:1px solid #bbf7d0;">
                <div class="text-truncate" style="font-size:12.5px;">
                    <i class="bi bi-camera-video-fill text-success me-2"></i>
                    <a href="${escHtml(b.meeting_link)}" target="_blank" class="text-success fw-semibold text-decoration-none">${escHtml(b.meeting_link)}</a>
                </div>
                <a href="${escHtml(b.meeting_link)}" target="_blank" class="btn btn-sm text-white fw-bold flex-shrink-0 px-3" style="background:linear-gradient(135deg,#16a34a 0%,#10b981 100%);border:none;border-radius:8px;font-size:12px;box-shadow:0 4px 12px rgba(22,163,74,0.35);"><i class="bi bi-box-arrow-up-right me-1"></i>Join Now</a>
            </div>` : ''}

            ${b.notes ? `<div class="p-2 px-3 mb-2 rounded-3 border bg-light" style="font-size:12.5px;border-color:#e2e8f0 !important;"><strong class="text-muted d-block" style="font-size:11px;">Notes</strong>${escHtml(b.notes)}</div>` : ''}
            ${b.cancel_reason ? `<div class="p-2 px-3 mb-2 rounded-3 border border-danger bg-danger bg-opacity-10 text-danger" style="font-size:12.5px;"><strong class="d-block" style="font-size:11px;">Cancel Reason</strong>${escHtml(b.cancel_reason)}</div>` : ''}

            ${(function() {
                const isAssignedMe = Boolean(myDemoEmpId && ((b.demo_employees && b.demo_employees.some(e => Number(e.id) === Number(myDemoEmpId))) || Number(b.demo_employee_id) === Number(myDemoEmpId)));
                const canDeleteBooking = Boolean(currentUserId && Number(b.booked_by_user_id) === Number(currentUserId));
                if (!isAssignedMe && !canDeleteBooking) return '';
                return `
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-2 border-top" style="border-color:#e2e8f0 !important;">
                <div class="d-flex flex-wrap gap-2">
                    ${canDeleteBooking ? `
                        <button type="button" class="btn btn-sm text-white fw-semibold px-3" style="background:linear-gradient(135deg,#EF4444 0%,#DC2626 100%);border:none;border-radius:8px;box-shadow:0 3px 10px rgba(239,68,68,0.24);" onclick="openDeleteBookingModal(${b.id})"><i class="bi bi-trash me-1"></i>Delete</button>
                    ` : ''}
                </div>
                ${isAssignedMe ? `
                <div class="d-flex flex-wrap gap-2">
                    ${b.meeting_link ? `<a href="${escHtml(b.meeting_link)}" target="_blank" class="btn btn-sm text-white fw-bold px-3" style="background:linear-gradient(135deg,#16a34a 0%,#10b981 100%);border:none;border-radius:8px;box-shadow:0 4px 14px rgba(22,163,74,0.38);"><i class="bi bi-camera-video-fill me-1"></i>Join Meeting</a>` : ''}
                    ${st === 'scheduled' ? `
                        <button type="button" class="btn btn-sm btn-success fw-semibold" style="border-radius:8px;" onclick="$('#myBookingDetailModal').modal('hide'); updateBookingStatus(${b.id}, 'completed');"><i class="bi bi-check-circle me-1"></i>Complete</button>
                        <button type="button" class="btn btn-sm btn-warning text-dark fw-semibold" style="border-radius:8px;" onclick="$('#myBookingDetailModal').modal('hide'); openRescheduleModal(${b.id}, ${b.demo_employee_id});"><i class="bi bi-arrow-repeat me-1"></i>Reschedule</button>
                        <button type="button" class="btn btn-sm btn-danger fw-semibold" style="border-radius:8px;" onclick="$('#myBookingDetailModal').modal('hide'); openCancelModal(${b.id});"><i class="bi bi-x-circle me-1"></i>Cancel</button>
                    ` : ''}
                </div>
                ` : ''}
            </div>`;
            })()}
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

            renderWeekGrid(days, slots, allBookingsCache, todayStr);
        });
    }

    // ===== Time-grid calendar (drag to select multi-hour range) =====
    const DC_HOUR_H = 64;                 // px per hour
    const DC_PALETTE = [
        { bg: '#eff6ff', bd: '#2563eb' }, // Blue
        { bg: '#f5f3ff', bd: '#7c3aed' }, // Violet
        { bg: '#ecfdf5', bd: '#059669' }, // Emerald
        { bg: '#fff7ed', bd: '#ea580c' }, // Orange
        { bg: '#fdf2f8', bd: '#db2777' }, // Pink
        { bg: '#ecfeff', bd: '#0891b2' }, // Cyan
        { bg: '#fefce8', bd: '#ca8a04' }, // Amber
        { bg: '#fef2f2', bd: '#dc2626' }, // Red
        { bg: '#f0fdf4', bd: '#16a34a' }, // Green
        { bg: '#eef2ff', bd: '#4f46e5' }, // Indigo
        { bg: '#fdf4ff', bd: '#c026d3' }, // Fuchsia
        { bg: '#f0fdfa', bd: '#0d9488' }  // Teal
    ];
    const DC_EMP_IDS = @json($demoEmployees->pluck('id')->values());
    function getResourceColor(empId) {
        const idx = DC_EMP_IDS.indexOf(Number(empId));
        return DC_PALETTE[(idx >= 0 ? idx : Math.abs(Number(empId) || 0)) % DC_PALETTE.length];
    }
    let dcSlots = [];     // sorted [{id,label,s,e}]
    let dcMinMin = 600, dcMaxMin = 1200;

    function toMin(t) {
        const p = String(t || '0:0').split(':');
        return (parseInt(p[0], 10) || 0) * 60 + (parseInt(p[1], 10) || 0);
    }
    function fmtMin(m) {
        const h = Math.floor(m / 60), mm = m % 60;
        const ap = h >= 12 ? 'PM' : 'AM';
        const h12 = ((h + 11) % 12) + 1;
        return `${h12}:${String(mm).padStart(2, '0')} ${ap}`;
    }
    function yFromMin(m) { return (m - dcMinMin) / 60 * DC_HOUR_H; }
    function escHtml(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }

    function layoutDayEvents(evts) {
        // lane assignment: overlapping events share width equally (2 agents = 50%, 5 = 20%)
        evts.sort((a, b) => a.s - b.s || a.e - b.e);
        let cluster = [], clusterEnd = -1;
        const flush = () => {
            if (!cluster.length) return;
            const lanes = [];
            cluster.forEach(ev => {
                let li = lanes.findIndex(end => end <= ev.s);
                if (li === -1) { lanes.push(ev.e); li = lanes.length - 1; } else { lanes[li] = ev.e; }
                ev.lane = li;
            });
            cluster.forEach(ev => ev.lanes = lanes.length);
            cluster = [];
        };
        evts.forEach(ev => {
            if (cluster.length && ev.s >= clusterEnd) { flush(); clusterEnd = -1; }
            cluster.push(ev);
            clusterEnd = Math.max(clusterEnd, ev.e);
        });
        flush();
        return evts;
    }

    function renderWeekGrid(days, slots, bookings, todayStr) {
        dcSlots = (slots || []).map(s => ({ id: Number(s.id), label: s.label, s: toMin(s.start_time), e: toMin(s.end_time) }))
                               .sort((a, b) => a.s - b.s);
        if (!dcSlots.length) {
            $('#dcGrid').html('<div class="text-center py-5 text-muted">No slots configured.</div>');
            return;
        }
        dcMinMin = Math.min(600, Math.floor(Math.min(...dcSlots.map(s => s.s)) / 60) * 60);
        dcMaxMin = Math.max(1200, Math.ceil(Math.max(...dcSlots.map(s => s.e)) / 60) * 60);
        const totalH = (dcMaxMin - dcMinMin) / 60 * DC_HOUR_H;
        const slotById = {};
        dcSlots.forEach(s => slotById[s.id] = s);

        let head = '<div class="dc-head"><div></div>';
        days.forEach(d => {
            const isToday = fmtYmd(d) === todayStr;
            head += `<div class="${isToday ? 'is-today' : ''}">${d.toLocaleDateString('en-GB', { weekday: 'short' })}<small>${d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short' })}</small></div>`;
        });
        head += '</div>';

        let lines = '', labels = '';
        for (let m = dcMinMin; m <= dcMaxMin; m += 30) {
            const y = yFromMin(m);
            lines += `<div class="dc-hline ${m % 60 ? 'is-half' : ''}" style="top:${y}px"></div>`;
            if (m % 60 === 0) labels += `<div class="dc-time-label" style="top:${y}px">${m === dcMinMin ? '' : fmtMin(m)}</div>`;
        }
        let gaps = '';
        let cursor = dcMinMin;
        dcSlots.forEach(s => {
            if (s.s > cursor) gaps += `<div class="dc-gap" style="top:${yFromMin(cursor)}px;height:${yFromMin(s.s) - yFromMin(cursor)}px"></div>`;
            cursor = Math.max(cursor, s.e);
        });
        if (cursor < dcMaxMin) gaps += `<div class="dc-gap" style="top:${yFromMin(cursor)}px;height:${yFromMin(dcMaxMin) - yFromMin(cursor)}px"></div>`;

        let body = `<div class="dc-body"><div class="dc-times" style="height:${totalH}px">${labels}</div>`;
        days.forEach(d => {
            const ds = fmtYmd(d);
            const isToday = ds === todayStr;
            let rawEvts = (bookings || []).filter(b => b.booking_date && b.booking_date.substring(0, 10) === ds && slotById[Number(b.demo_slot_id)])
                .map(b => {
                    const sl = slotById[Number(b.demo_slot_id)];
                    const slIdx = dcSlots.findIndex(x => x.id === sl.id);
                    const emps = (b.demo_employees && b.demo_employees.length) ? b.demo_employees : (b.demo_employee ? [b.demo_employee] : []);
                    const empKey = emps.map(e => e.id).sort((x, y) => x - y).join(',');
                    const key = `${b.title || ''}|${b.client_name || ''}|${b.booked_by_user_id || ''}|${b.status || ''}|${empKey}`;
                    return { b, s: sl.s, e: sl.e, slIdx, key };
                })
                .sort((a, b) => a.s - b.s);

            // Merge consecutive slots of the same multi-hour booking into one continuous block
            let evts = [];
            rawEvts.forEach(cur => {
                const match = evts.find(prev => prev.key === cur.key && (prev.e === cur.s || prev.lastSlIdx + 1 === cur.slIdx));
                if (match) {
                    match.e = Math.max(match.e, cur.e);
                    match.lastSlIdx = cur.slIdx;
                    match.ids.push(cur.b.id);
                } else {
                    evts.push({ b: cur.b, s: cur.s, e: cur.e, lastSlIdx: cur.slIdx, key: cur.key, ids: [cur.b.id] });
                }
            });
            evts = layoutDayEvents(evts);
            let evHtml = '';
            evts.forEach(ev => {
                const b = ev.b;
                const emps = (b.demo_employees && b.demo_employees.length) ? b.demo_employees : (b.demo_employee ? [b.demo_employee] : []);
                const empNames = emps.map(e => e.name).join(', ') || '-';
                const col = getResourceColor(emps[0] ? emps[0].id : 0);
                const widthPct = 80 / ev.lanes;
                const status = b.status || 'scheduled';
                const statusBadge = status === 'completed'
                    ? `<span class="pill" style="background:#dcfce7;color:#15803d;">Completed</span>`
                    : (status === 'cancelled' ? `<span class="pill" style="background:#fee2e2;color:#b91c1c;">Cancelled</span>` : '');
                const h = yFromMin(ev.e) - yFromMin(ev.s) - 2;
                const clientTxt = b.client_name ? `${b.client_name}${b.client_phone ? ' (' + b.client_phone + ')' : ''}` : '';
                evHtml += `<div class="dc-evt ${status === 'cancelled' ? 'is-cancelled' : ''}" data-booking="${b.id}" data-booking-ids="${ev.ids.join(',')}"
                    data-hc-title="${escHtml(b.title || 'Demo')}"
                    data-hc-time="${fmtMin(ev.s)} – ${fmtMin(ev.e)}"
                    data-hc-emp="${escHtml(empNames)}"
                    data-hc-client="${escHtml(clientTxt)}"
                    data-hc-by="${escHtml(b.booked_by ? b.booked_by.name : '')}"
                    data-hc-color="${col.bd}"
                    style="top:${yFromMin(ev.s) + 1}px;height:${h}px;left:calc(${ev.lane * widthPct}% + 2px);width:calc(${widthPct}% - 4px);background:${col.bg};border-color:${col.bd};">
                    <span class="dc-evt-handle is-top"></span>
                    <div class="dc-evt-top">
                        <span class="t">${escHtml(b.title)}</span>
                        ${statusBadge}
                    </div>
                    <div class="m"><i class="bi bi-person me-1"></i>${escHtml(empNames)}</div>
                    ${h >= 54 ? `<div class="m"><i class="bi bi-clock me-1"></i>${fmtMin(ev.s)} – ${fmtMin(ev.e)}</div>` : ''}
                    <span class="dc-evt-handle is-bot"></span>
                </div>`;
            });
            let slotBtns = '';
            dcSlots.forEach(s => {
                const top = yFromMin(s.s), sh = yFromMin(s.e) - top;
                slotBtns += `<div class="dc-slot-zone" style="top:${top}px;height:${sh}px;"><button type="button" class="dc-slot-plus" data-date="${ds}" data-slot-id="${s.id}" data-slot-s="${s.s}" data-slot-e="${s.e}" title="Book ${fmtMin(s.s)} – ${fmtMin(s.e)}"><i class="bi bi-plus"></i></button></div>`;
            });
            let now = '';
            if (isToday) {
                const n = new Date(), nm = n.getHours() * 60 + n.getMinutes();
                if (nm >= dcMinMin && nm <= dcMaxMin) now = `<div class="dc-now" style="top:${yFromMin(nm)}px"></div>`;
            }
            body += `<div class="dc-day ${isToday ? 'is-today' : ''}" data-date="${ds}" style="height:${totalH}px">${lines}${gaps}${slotBtns}${evHtml}${now}</div>`;
        });
        body += '</div>';
        $('#dcGrid').html(head + body);
    }

    // Drag-to-select (keeps selection visible until modal closes/submits)
    (function initDcDrag() {
        let drag = null;
        window.clearDcSelection = function () {
            $('#dcGrid .dc-sel').remove();
        };
        const slotIndexAtY = (y) => {
            const m = dcMinMin + (y / DC_HOUR_H) * 60;
            let idx = dcSlots.findIndex(s => m >= s.s && m < s.e);
            if (idx === -1) {
                idx = dcSlots.findIndex(s => s.s >= m);
                if (idx === -1) idx = dcSlots.length - 1;
            }
            return idx;
        };
        const paint = () => {
            if (!drag) return;
            const a = Math.min(drag.i0, drag.i1), b = Math.max(drag.i0, drag.i1);
            const first = dcSlots[a], last = dcSlots[b];
            const top = yFromMin(first.s), h = yFromMin(last.e) - top;
            if (!drag.el) {
                drag.el = $('<div class="dc-sel"></div>');
                drag.$col.append(drag.el);
            }
            drag.el.css({ top: top + 'px', height: h + 'px' })
                .html(`<span class="dc-sel-handle is-top"></span>${fmtMin(first.s)} – ${fmtMin(last.e)}<small>${b - a + 1} slot${b - a ? 's' : ''} selected</small><span class="dc-sel-handle is-bot"></span>`);
        };
        $(document).on('pointerdown', '#dcGrid .dc-day', function (e) {
            if (e.button !== undefined && e.button !== 0) return;
            if ($(e.target).closest('.dc-evt, .dc-slot-plus').length) return;
            window.clearDcSelection();
            const $col = $(this);
            const y = e.clientY - this.getBoundingClientRect().top;
            const i = slotIndexAtY(y);
            drag = { $col, date: $col.data('date'), i0: i, i1: i, el: null };
            paint();
            e.preventDefault();
        });
        $(document).on('pointermove', function (e) {
            if (!drag) return;
            const rect = drag.$col[0].getBoundingClientRect();
            drag.i1 = slotIndexAtY(Math.max(0, Math.min(rect.height - 1, e.clientY - rect.top)));
            paint();
        });
        $(document).on('pointerup pointercancel', function () {
            if (!drag) return;
            const a = Math.min(drag.i0, drag.i1), b = Math.max(drag.i0, drag.i1);
            const picked = dcSlots.slice(a, b + 1);
            const date = drag.date;
            // Keep drag.el visible while modal is open; cleared on modal close or submit
            drag = null;
            if (!picked.length) { window.clearDcSelection(); return; }
            window.openBookModalForRange(date, picked.map(s => s.id), `${fmtMin(picked[0].s)} – ${fmtMin(picked[picked.length - 1].e)}` + (picked.length > 1 ? ` (${picked.length} slots)` : ''));
        });
        $(document).on('click', '#dcGrid .dc-slot-plus', function (e) {
            e.stopPropagation();
            window.clearDcSelection();
            const $btn = $(this);
            const date = $btn.data('date');
            const slotId = Number($btn.data('slot-id'));
            const s = Number($btn.data('slot-s')), en = Number($btn.data('slot-e'));
            const $col = $btn.closest('.dc-day');
            const top = yFromMin(s), h = yFromMin(en) - top;
            $col.append(`<div class="dc-sel" style="top:${top}px;height:${h}px;"><span class="dc-sel-handle is-top"></span>${fmtMin(s)} – ${fmtMin(en)}<small>1 slot selected</small><span class="dc-sel-handle is-bot"></span></div>`);
            window.openBookModalForRange(date, [slotId], `${fmtMin(s)} – ${fmtMin(en)}`);
        });
        $(document).on('click', '#dcGrid .dc-evt', function (e) {
            e.stopPropagation();
            $('#dcHoverCard').hide();
            const idsAttr = String($(this).attr('data-booking-ids') || '').split(',').filter(Boolean).map(Number);
            window.openAllBookingDetail($(this).data('booking'), idsAttr);
        });

        const $hc = $('<div id="dcHoverCard" class="dc-hover-card"></div>').appendTo('body');
        $(document).on('mouseenter', '#dcGrid .dc-evt', function (e) {
            const $el = $(this);
            const title = $el.attr('data-hc-title');
            const time = $el.attr('data-hc-time');
            const emp = $el.attr('data-hc-emp');
            const client = $el.attr('data-hc-client');
            const by = $el.attr('data-hc-by');
            const bd = $el.attr('data-hc-color') || '#1D74F9';
            $hc.css('border-left', `4px solid ${bd}`).html(`
                <div class="hc-title">${title}</div>
                <div class="hc-row"><i class="bi bi-clock"></i><span><strong>${time}</strong></span></div>
                <div class="hc-row"><i class="bi bi-people"></i><span>${emp}</span></div>
                ${client ? `<div class="hc-row"><i class="bi bi-person-badge"></i><span>${client}</span></div>` : ''}
                ${by ? `<div class="hc-row"><i class="bi bi-person-check"></i><span>Booked by ${by}</span></div>` : ''}
            `).show();
            const r = this.getBoundingClientRect();
            const cw = $hc.outerWidth(), ch = $hc.outerHeight();
            let left = Math.min(window.innerWidth - cw - 12, Math.max(12, r.left + r.width / 2 - cw / 2));
            let top = r.top - ch - 8;
            if (top < 8) top = r.bottom + 8;
            $hc.css({ left: left + 'px', top: top + 'px' });
        });
        $(document).on('mouseleave', '#dcGrid .dc-evt', function () {
            $hc.hide();
        });
    })();

    window.openAllBookingDetail = function(id, groupIds = null) {
        const b = allBookingsCache.find(x => Number(x.id) === Number(id));
        if (!b) return;
        if (!myBookingsCache.find(x => Number(x.id) === Number(id))) {
            myBookingsCache.push(b);
        }
        openMyBookingAction(id, groupIds);
    };

    window._bookSlotIds = [];

    window.openBookModalForDate = function(dateStr, slotId, slotLabel) {
        window.openBookModalForRange(dateStr, [slotId], slotLabel);
    };

    window.openBookModalForRange = function(dateStr, slotIds, rangeLabel) {
        $.get("{{ route('demo-calendar.slots') }}", { date: dateStr }, function(res) {
            lastResourcesData = res.resources || [];
            window._bookSlotIds = slotIds.map(Number);
            openBookModal(slotIds[0], rangeLabel, null, dateStr);
        });
    };

    function renderBookResourceList(preselectEmpId = null) {
        const prevChecked = new Set($('input[name="demo_employee_ids[]"]:checked').map((_, el) => Number(el.value)).get());
        let empCheckboxes = '';
        const bookIds = (window._bookSlotIds && window._bookSlotIds.length) ? window._bookSlotIds : [Number($('#book_slot_id').val())];
        lastResourcesData.forEach(emp => {
            let state = 'available';
            bookIds.forEach(id => {
                const s = emp.slots.find(x => Number(x.slot_id) === Number(id));
                if (s && s.state !== 'available' && state === 'available') state = s.state;
            });
            const disabled = state !== 'available' ? 'disabled' : '';
            const isPre = (preselectEmpId && Number(preselectEmpId) === Number(emp.id)) || prevChecked.has(Number(emp.id));
            const checked = (isPre && state === 'available') ? 'checked' : '';

            let dotColor = '#16a34a', stateText = 'Available';
            if (state === 'on_leave') {
                dotColor = '#f59e0b'; stateText = 'On Leave';
            } else if (state === 'busy') {
                dotColor = '#64748b'; stateText = 'Busy';
            } else if (state === 'booked_by_me' || state === 'booked') {
                dotColor = '#ef4444'; stateText = 'Booked';
            }
            empCheckboxes += `
                <label class="dc-res-chip ${disabled ? 'is-disabled' : ''}" title="${stateText}">
                    <span class="d-flex align-items-center gap-2 min-w-0">
                        <input type="checkbox" class="form-check-input m-0 flex-shrink-0" name="demo_employee_ids[]" value="${emp.id}" ${disabled} ${checked}>
                        <span class="fw-semibold text-truncate text-dark">${emp.name}</span>
                    </span>
                    <span class="d-inline-flex align-items-center gap-1 flex-shrink-0" style="font-size:10px;font-weight:600;color:${dotColor};">
                        <span class="dc-res-dot" style="background:${dotColor};"></span>${stateText}
                    </span>
                </label>
            `;
        });
        $('#book_demo_employees_list').html(empCheckboxes || '<div class="text-muted small">No demo resources found.</div>');
    }

    function updateBookSummaryText(dateStr, picked) {
        const dt = new Date(dateStr + 'T00:00:00');
        const datePretty = isNaN(dt) ? dateStr : dt.toLocaleDateString('en-GB', { weekday:'short', day:'2-digit', month:'short', year:'2-digit' });
        const timePretty = picked.length ? `${fmtMin(picked[0].s)} – ${fmtMin(picked[picked.length - 1].e)}` : '';
        $('#book_summary_text').text(`${datePretty}  •  ${timePretty}`);
        $('#book_slot_count_badge').text(picked.length ? `${picked.length} slot${picked.length > 1 ? 's' : ''}` : '');
    }

    function syncBookTimeControls(dateStr, slotIds) {
        const sorted = dcSlots.length ? dcSlots : (lastSlotsData || []).map(s => ({ id: Number(s.id), s: toMin(s.start_time), e: toMin(s.end_time) })).sort((a, b) => a.s - b.s);
        let startOpts = '', endOpts = '';
        sorted.forEach(s => {
            startOpts += `<option value="${s.id}">${fmtMin(s.s)}</option>`;
            endOpts += `<option value="${s.id}">${fmtMin(s.e)}</option>`;
        });
        $('#book_start_slot').html(startOpts);
        $('#book_end_slot').html(endOpts);
        $('#book_date_picker').val(dateStr);
        if (slotIds.length) {
            $('#book_start_slot').val(slotIds[0]);
            $('#book_end_slot').val(slotIds[slotIds.length - 1]);
            const picked = sorted.filter(s => slotIds.includes(s.id));
            updateBookSummaryText(dateStr, picked);
        }
        $('#dcTimePopover').removeClass('is-open');
    }

    $('#dcTimeToggle').on('click', function() {
        $('#dcTimePopover').toggleClass('is-open');
    });

    function applyModalTimeChange(dateChanged) {
        const newDate = $('#book_date_picker').val();
        const startId = Number($('#book_start_slot').val());
        let endId = Number($('#book_end_slot').val());
        const i0 = dcSlots.findIndex(s => s.id === startId);
        let i1 = dcSlots.findIndex(s => s.id === endId);
        if (i0 === -1) return;
        if (i1 < i0) { i1 = i0; endId = startId; $('#book_end_slot').val(endId); }
        const picked = dcSlots.slice(i0, i1 + 1);
        window._bookSlotIds = picked.map(s => s.id);
        $('#book_date').val(newDate);
        $('#book_slot_id').val(picked[0].id);
        updateBookSummaryText(newDate, picked);

        if (window.clearDcSelection) window.clearDcSelection();
        const $col = $(`#dcGrid .dc-day[data-date="${newDate}"]`);
        if ($col.length && picked.length) {
            const top = yFromMin(picked[0].s), h = yFromMin(picked[picked.length - 1].e) - top;
            $col.append(`<div class="dc-sel" style="top:${top}px;height:${h}px;"><span class="dc-sel-handle is-top"></span>${fmtMin(picked[0].s)} – ${fmtMin(picked[picked.length - 1].e)}<small>${picked.length} slot${picked.length > 1 ? 's' : ''} selected</small><span class="dc-sel-handle is-bot"></span></div>`);
        }
        if (dateChanged) {
            $.get("{{ route('demo-calendar.slots') }}", { date: newDate }, function(res) {
                lastResourcesData = res.resources || [];
                renderBookResourceList();
            });
        } else {
            renderBookResourceList();
        }
    }

    $('#book_date_picker').on('change', function() { applyModalTimeChange(true); });
    $('#book_start_slot, #book_end_slot').on('change', function() { applyModalTimeChange(false); });

    window.openBookModal = function(slotId, slotLabel, preselectEmpId = null, dateOverride = null) {
        const targetDate = dateOverride || $('#demoDate').val() || '{{ date("Y-m-d") }}';
        $('#bookSlotForm')[0].reset();
        sourceRecordsCache = [];
        renderSourceOptions();
        if (window.NexoraSelect) {
            window.NexoraSelect.sync(document.getElementById('book_source_type'));
            window.NexoraSelect.sync(document.getElementById('book_source_id'));
        }
        $('#book_date').val(targetDate);
        $('#book_slot_id').val(slotId);
        const bookIds = (window._bookSlotIds && window._bookSlotIds.length) ? window._bookSlotIds : [Number(slotId)];
        syncBookTimeControls(targetDate, bookIds);
        renderBookResourceList(preselectEmpId);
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
        const ids = (window._activeGroupIds && window._activeGroupIds.includes(Number(id)))
            ? window._activeGroupIds
            : [Number(id)];
        const reqs = ids.map(bid => $.ajax({
            url: `/demo-calendar/${bid}/status`,
            method: 'PATCH',
            data: { _token: '{{ csrf_token() }}', status, cancel_reason: cancelReason }
        }));
        $.when.apply($, reqs).done(function() {
            window._activeGroupIds = null;
            loadBookings(activeTab);
        }).fail(function(xhr) {
            alert(xhr?.responseJSON?.message || 'Failed to update status.');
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

    function renderSourceOptions() {
        const selectedVal = $('#book_source_id').val();
        let opts = '<option value="">Select...</option>';
        sourceRecordsCache.forEach(item => {
            const label = `${item.name || 'Record #' + item.id} (${item.phone || '-'})`;
            const selected = (selectedVal && String(selectedVal) === String(item.id)) ? ' selected' : '';
            opts += `<option value="${item.id}" data-name="${item.name || ''}" data-phone="${item.phone || ''}" data-email="${item.email || ''}"${selected}>${label}</option>`;
        });
        $('#book_source_id').html(opts);
    }

    let sourceSearchTimer;
    $(document).on('input', '#bookSlotModal .nx-auto-menu.show .nx-auto-search', function() {
        if (!$('#book_source_id').closest('.nx-auto-select').hasClass('open')) return;
        const q = $(this).val().trim();
        const sourceType = $('#book_source_type').val();
        if (!sourceType) return;
        clearTimeout(sourceSearchTimer);
        sourceSearchTimer = setTimeout(function() {
            $.get("{{ route('whatsapp-campaigns.source-data') }}", { source_type: sourceType, search: q }, function(res) {
                sourceRecordsCache = res.data || [];
                renderSourceOptions();
            });
        }, 300);
    });

    $('#book_source_type').on('change', function() {
        const sourceType = $(this).val();
        $('#book_client_name').val('');
        $('#book_client_phone').val('');
        $('#book_client_email').val('');
        if (!sourceType) {
            sourceRecordsCache = [];
            $('#book_source_id').val('');
            renderSourceOptions();
            return;
        }
        $.get("{{ route('whatsapp-campaigns.source-data') }}", { source_type: sourceType }, function(res) {
            sourceRecordsCache = res.data || [];
            renderSourceOptions();
        });
    });

    $('#book_source_id').on('change', function() {
        if (!$(this).val()) {
            $('#book_client_name').val('');
            $('#book_client_phone').val('');
            $('#book_client_email').val('');
            return;
        }
        const opt = $(this).find(':selected');
        $('#book_client_name').val(opt.data('name') || '');
        $('#book_client_phone').val(opt.data('phone') || '');
        $('#book_client_email').val(opt.data('email') || '');
    });

    $('#bookSlotModal').on('hidden.bs.modal', function() {
        window._bookSlotIds = [];
        if (window.clearDcSelection) window.clearDcSelection();
    });

    // ── Delete Demo Booking ──
    let pendingDeleteBookingId = null;
    let pendingDeleteGroupIds = [];

    window.openDeleteBookingModal = function(id) {
        const b = myBookingsCache.find(x => Number(x.id) === Number(id)) || allBookingsCache.find(x => Number(x.id) === Number(id));
        pendingDeleteBookingId = Number(id);
        pendingDeleteGroupIds = (window._activeGroupIds && window._activeGroupIds.length) ? window._activeGroupIds.map(Number) : [Number(id)];
        $('#deleteBookingTitle').text(b ? (b.title || 'Demo #' + id) : ('Demo #' + id));
        $('#myBookingDetailModal').modal('hide');
        $('#deleteBookingModal').modal('show');
    };

    $('#confirmDeleteBookingBtn').on('click', function() {
        if (!pendingDeleteBookingId) return;
        const $btn = $(this).prop('disabled', true);
        $.ajax({
            url: `{{ url('demo-calendar') }}/${pendingDeleteBookingId}`,
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}',
                booking_ids: pendingDeleteGroupIds
            },
            success: function() {
                $btn.prop('disabled', false);
                $('#deleteBookingModal').modal('hide');
                pendingDeleteBookingId = null;
                pendingDeleteGroupIds = [];
                window._activeGroupIds = null;
                if (activeTab === 'all') {
                    loadBookings('all');
                } else if (activeTab === 'my') {
                    loadBookings('my');
                } else {
                    loadSlots();
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false);
                alert(xhr.responseJSON?.message || 'Failed to delete demo booking.');
            }
        });
    });

    $('#bookSlotForm').on('submit', function(e) {
        e.preventDefault();
        const ids = (window._bookSlotIds && window._bookSlotIds.length) ? window._bookSlotIds : [Number($('#book_slot_id').val())];
        const baseData = $(this).serializeArray().filter(f => f.name !== 'demo_slot_id');
        const $btn = $(this).find('button[type="submit"]').prop('disabled', true);
        let done = 0;
        const finish = () => {
            $btn.prop('disabled', false);
            $('#bookSlotModal').modal('hide');
            window._bookSlotIds = [];
            if (activeTab === 'all') { loadBookings('all'); } else { loadSlots(); }
        };
        const next = () => {
            if (done >= ids.length) { finish(); return; }
            $.post("{{ route('demo-calendar.store') }}", baseData.concat([{ name: 'demo_slot_id', value: ids[done] }]), function() {
                done++; next();
            }).fail(function(xhr) {
                $btn.prop('disabled', false);
                alert((xhr.responseJSON?.message || 'Failed to book slot.') + (done ? ` (${done} of ${ids.length} slots were booked)` : ''));
                if (done) { window._bookSlotIds = []; $('#bookSlotModal').modal('hide'); loadBookings('all'); }
            });
        };
        next();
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
        $(this).removeClass('btn-outline-secondary bg-white text-dark border').addClass('btn-primary').css({background:'linear-gradient(135deg,#1D74F9 0%,#A811F7 100%)', borderColor:'transparent'});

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

    // Teams-style 2-pane Week / Month / Year Picker
    (function initWeekPicker() {
        let wpYear = allWeekStart.getFullYear(), wpMonth = allWeekStart.getMonth();
        const monthsShort = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        const monthsFull = ['January','February','March','April','May','June','July','August','September','October','November','December'];
        const todayStr = '{{ date("Y-m-d") }}';

        function renderPicker() {
            $('#dcWpMonthTitle').text(`${monthsFull[wpMonth]} ${wpYear}`);
            $('#dcWpYearTitle').text(wpYear);
            const activeStartStr = fmtYmd(allWeekStart);
            const firstOfMonth = new Date(wpYear, wpMonth, 1);
            const startGrid = getMonday(firstOfMonth);
            let rowsHtml = '';
            for (let w = 0; w < 6; w++) {
                const rowMon = new Date(startGrid);
                rowMon.setDate(startGrid.getDate() + w * 7);
                const isActiveWeek = fmtYmd(rowMon) === activeStartStr;
                rowsHtml += `<div class="dc-wp-row ${isActiveWeek ? 'is-active-week' : ''}">`;
                for (let d = 0; d < 7; d++) {
                    const cell = new Date(rowMon);
                    cell.setDate(rowMon.getDate() + d);
                    const ds = fmtYmd(cell);
                    const isOut = cell.getMonth() !== wpMonth;
                    const isToday = ds === todayStr;
                    rowsHtml += `<button type="button" class="dc-wp-day ${isOut ? 'is-out' : ''} ${isToday ? 'is-today' : ''}" data-date="${ds}">${cell.getDate()}</button>`;
                }
                rowsHtml += '</div>';
            }
            $('#dcWpDaysGrid').html(rowsHtml);

            let mHtml = '';
            monthsShort.forEach((mName, idx) => {
                mHtml += `<button type="button" class="dc-wp-month ${idx === wpMonth ? 'is-active' : ''}" data-m="${idx}">${mName}</button>`;
            });
            $('#dcWpMonthsGrid').html(mHtml);
        }

        $('#allWeekPickerBtn').on('click', function(e) {
            e.stopPropagation();
            wpYear = allWeekStart.getFullYear();
            wpMonth = allWeekStart.getMonth();
            renderPicker();
            $('#dcWeekPop').toggleClass('is-open');
        });
        $('#dcWpPrevMonth').on('click', function(e) { e.stopPropagation(); wpMonth--; if (wpMonth < 0) { wpMonth = 11; wpYear--; } renderPicker(); });
        $('#dcWpNextMonth').on('click', function(e) { e.stopPropagation(); wpMonth++; if (wpMonth > 11) { wpMonth = 0; wpYear++; } renderPicker(); });
        $('#dcWpPrevYear').on('click', function(e) { e.stopPropagation(); wpYear--; renderPicker(); });
        $('#dcWpNextYear').on('click', function(e) { e.stopPropagation(); wpYear++; renderPicker(); });
        $(document).on('click', '.dc-wp-month', function(e) { e.stopPropagation(); wpMonth = Number($(this).data('m')); renderPicker(); });
        $(document).on('click', '.dc-wp-day', function(e) {
            e.stopPropagation();
            allWeekStart = getMonday(new Date($(this).data('date') + 'T00:00:00'));
            $('#dcWeekPop').removeClass('is-open');
            loadBookings('all');
        });
        $('#dcWpTodayBtn').on('click', function(e) {
            e.stopPropagation();
            allWeekStart = getMonday(new Date());
            $('#dcWeekPop').removeClass('is-open');
            loadBookings('all');
        });
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.dc-week-wrap').length) $('#dcWeekPop').removeClass('is-open');
        });
    })();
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
