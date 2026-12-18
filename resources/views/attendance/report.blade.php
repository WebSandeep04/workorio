@extends('layouts.app')

@section('content')
@push('styles')
<style>
  @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap');

  body {
    font-family: 'Montserrat', sans-serif !important;
    background-color: #f4f5f7;
  }

  .container-fluid {
    padding: 0.5rem;
  }

  .data-table-card .custom-table thead th {
    
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3) !important;
   
  }

  /* Summary Cards */
  .summary-cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 0.75rem;
    margin-bottom: 1rem;
  }

  .summary-card {
    background: #fff;
    border-radius: 10px;
    border: 1px solid #eceef3;
    padding: 0.75rem;
    box-shadow: 0px 4px 4px 0px #0000000A;
    display: flex;
    align-items: center;
    gap: 0.75rem;
  }

  .summary-card-icon {
    width: 45px;
    height: 45px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .summary-card-icon i { font-size: 1.25rem; color: white; }
  
  .icon-blue { background: linear-gradient(135deg, #3b82f6, #60a5fa); }
  .icon-green { background: linear-gradient(135deg, #10b981, #34d399); }
  .icon-purple { background: linear-gradient(135deg, #8b5cf6, #a78bfa); }
  .icon-orange { background: linear-gradient(135deg, #f59e0b, #fbbf24); }
  .icon-red { background: linear-gradient(135deg, #ef4444, #f87171); }
  .icon-teal { background: linear-gradient(135deg, #0d9488, #2dd4bf); }

  .summary-card-content { flex-grow: 1; }
  .summary-card-label { font-size: 0.7rem; font-weight: 700;  color: #000; font-family: Montserrat; }
  .summary-card-value { font-size: 1.1rem; font-weight: 700; line-height: 1; color: #0f172a; font-family: Montserrat; }

  /* Tabs */
  #reportTabs {
      border-bottom: 1px solid #DCE3F2;
      gap: 6px;
      flex-wrap: nowrap;
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
      scrollbar-width: none;
  }
  #reportTabs::-webkit-scrollbar {
      display: none;
  }
  #reportTabs .nav-link {
      border: 1px solid transparent;
      border-radius: 10px 10px 0 0;
      color: #525563;
      font-weight: 600;
      font-size: 0.85rem;
      padding: 0.6rem 1rem;
      white-space: nowrap;
      transition: all 0.18s ease;
  }
  #reportTabs .nav-link:hover {
      color: #1D74F9;
      background: #F4F7FC;
  }
  #reportTabs .nav-link.active {
      background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important;
      color: #FFFFFF !important;
      border-color: transparent !important;
      box-shadow: 0 3px 10px rgba(29, 116, 249, 0.22);
  }

  /* Controls (Filter Form) */
  .filter-bar {
      display: flex;
      align-items: center;
      gap: 1rem;
      background: #fff;
      padding: 1rem 1.25rem;
      border-radius: 14px;
      border: 1px solid #DCE3F2;
      box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
      margin-bottom: 1rem;
      flex-wrap: wrap;
  }
  .filter-group {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      flex: 1 1 200px;
      min-width: 190px;
  }
  .filter-label { font-size: 0.82rem; font-weight: 600; color: #525563; white-space: nowrap; width: auto; min-width: 48px; }
  .form-select-custom, .form-control-custom {
      background: #F8FAFD;
      border: 1px solid #CFD9EB;
      border-radius: 10px;
      padding: 0.48rem 0.85rem;
      font-size: 0.85rem;
      flex: 1;
      outline: none;
      color: #111827;
      min-width: 0;
  }
  .btn-load {
    padding: 0.52rem 1.15rem;
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important;
    color: #FFFFFF !important;
    border: none !important;
    border-radius: 10px !important;
    font-size: 0.84rem;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 3px 10px rgba(29, 116, 249, 0.24);
    transition: opacity 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
  }
  .btn-load:hover {
    opacity: 0.93;
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(168, 17, 247, 0.30);
    color: #FFFFFF !important;
  }
  .btn-load-pdf {
    background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%) !important;
    box-shadow: 0 3px 10px rgba(239, 68, 68, 0.24) !important;
  }
  .btn-load-pdf:hover {
    box-shadow: 0 6px 16px rgba(220, 38, 38, 0.32) !important;
  }
  .btn-load-excel {
    background: linear-gradient(135deg, #10B981 0%, #059669 100%) !important;
    box-shadow: 0 3px 10px rgba(16, 185, 129, 0.24) !important;
  }
  .btn-load-excel:hover {
    box-shadow: 0 6px 16px rgba(5, 150, 105, 0.32) !important;
  }

  /* Mobile Responsiveness */
  @media (max-width: 768px) {
      .filter-bar {
          flex-direction: column;
          align-items: stretch;
          gap: 0.75rem;
          padding: 0.9rem;
      }
      .filter-group {
          flex: 1 1 100%;
          min-width: 100%;
          flex-direction: column;
          align-items: stretch;
          gap: 0.3rem;
      }
      .filter-label {
          width: auto !important;
          min-width: 0;
          font-size: 0.78rem;
      }
      .filter-group .nx-auto-select,
      .filter-group .nx-date-wrap,
      .filter-group select,
      .filter-group input {
          width: 100% !important;
      }
      .btn-load {
          width: 100%;
          margin-left: 0;
          text-align: center;
      }
      .summary-cards {
          grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
          gap: 0.6rem !important;
      }
      .summary-card {
          padding: 0.7rem 0.65rem;
          flex-direction: row;
          text-align: left;
          gap: 0.6rem;
      }
      .summary-card-icon {
          width: 36px;
          height: 36px;
      }
      .summary-card-icon i { font-size: 1rem; }
      .summary-card-label { font-size: 0.68rem; }
      .summary-card-value { font-size: 0.98rem; }
  }

  /* Table Styles */
  .modern-card { padding: 0; margin-bottom: 0.5rem; }
  .data-table-card {
    border-radius: 5px; border: 1px solid #f2f4f7; background: #fff;
    box-shadow: 0px 30px 60px rgba(15, 23, 42, 0.08); overflow: hidden;
  }
  .data-table-card .modern-card-body { padding: 0; }
  .data-table-card .table-scroll { width: 100%; overflow-x: auto; padding: 0.5rem 0.75rem 1rem; background: transparent; }
  
  .data-table-card .table-scroll::-webkit-scrollbar { height: 8px; }
  .data-table-card .table-scroll::-webkit-scrollbar-track { background: #e4e7ec; border-radius: 999px; }
  .data-table-card .table-scroll::-webkit-scrollbar-thumb { background: #434aFA; border-radius: 999px; }

  .data-table-card .custom-table {
    border-collapse: separate; border-spacing: 0; width: 100%; min-width: 1000px;
    background: transparent; font-size: 0.85rem; table-layout: auto;
  }

  .data-table-card .custom-table thead th {
    background: #fff; color: #000; font-size: 0.65rem; letter-spacing: 0.08em;
    text-transform: capitalize; font-weight: 700; padding: 0.6rem 0.75rem;
    text-align: left; border-bottom: 1px solid #f1f3f5; border-right: 1px solid #f1f3f5;
    position: sticky; top: 0; z-index: 5; white-space: nowrap; font-family: Montserrat;
  }
  .data-table-card .custom-table thead th:last-child { border-right: none; }
  
  .sticky-col { position: sticky !important; }

  .data-table-card .custom-table tbody td {
    font-size: 0.85rem; padding: 0.65rem 0.75rem; color: #0f172a;
    border-bottom: 1px solid #f4f4f6; text-align: left; background: transparent;
    font-family: Montserrat; vertical-align: middle;
  }

  .data-table-card .custom-table tbody tr:hover {
    background: #f8f9ff; transform: translateY(-1px); box-shadow: 0px 2px 5px rgba(0,0,0,0.02);
  }

  .data-table-card .custom-table tfoot td {
      background: #f8fafc; font-weight: 700; border-top: 2px solid #e2e8f0;
  }
  
  .btn-view-details {
      background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important;
      border: none;
      color: #FFFFFF !important;
      width: 30px;
      height: 30px;
      padding: 0;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      border-radius: 8px;
      font-size: 0.8rem;
      box-shadow: 0 2px 8px rgba(29, 116, 249, 0.24);
      transition: opacity 0.18s ease, transform 0.18s ease;
  }
  .btn-view-details:hover {
      opacity: 0.92;
      transform: translateY(-1px);
      color: #FFFFFF !important;
  }


  
  /* Custom Toast */
  .toast-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 1060;
    display: flex;
    flex-direction: column;
    gap: 10px;
  }
  .custom-toast {
    background: #fff;
    color: #333;
    padding: 12px 20px;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 300px;
    transform: translateX(120%);
    transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    border-left: 5px solid #434afa;
    font-family: Montserrat, sans-serif;
    font-size: 0.9rem;
    font-weight: 600;
  }
  .custom-toast.show { transform: translateX(0); }
  .custom-toast.success { border-left-color: #10b981; }
  .custom-toast.error { border-left-color: #ef4444; }
  .custom-toast i { font-size: 1.25rem; }
  .custom-toast.success i { color: #10b981; }
  .custom-toast.error i { color: #ef4444; }
</style>
@endpush

<div class="container-fluid px-2 mt-2">

    <!-- Tabs -->
    <ul class="nav nav-tabs mb-3" id="reportTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="user-tab" data-bs-toggle="tab" data-bs-target="#user-tab-pane" type="button" role="tab" aria-controls="user-tab-pane" aria-selected="true">
                <i class="bi bi-person me-1"></i> User Wise
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="monthly-tab" data-bs-toggle="tab" data-bs-target="#monthly-tab-pane" type="button" role="tab" aria-controls="monthly-tab-pane" aria-selected="false">
                <i class="bi bi-calendar3 me-1"></i> Monthly Summary
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="date-tab" data-bs-toggle="tab" data-bs-target="#date-tab-pane" type="button" role="tab" aria-controls="date-tab-pane" aria-selected="false">
                <i class="bi bi-calendar-event me-1"></i> Date Wise Summary
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="today-tab" data-bs-toggle="tab" data-bs-target="#today-tab-pane" type="button" role="tab" aria-controls="today-tab-pane" aria-selected="false">
                <i class="bi bi-calendar-day me-1"></i> Today's Attendance
            </button>
        </li>
    </ul>

    <div class="tab-content" id="reportTabsContent">
        
        <!-- User Wise Tab -->
        <div class="tab-pane fade show active" id="user-tab-pane" role="tabpanel" aria-labelledby="user-tab" tabindex="0">
            <!-- Filters -->
            <div class="filter-bar">
                <div class="filter-group">
                    <label class="filter-label">Branch</label>
                    <select id="user_branch_id" class="form-select-custom filter-branch">
                        <option value="">All Branches</option>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Dept</label>
                    <select id="user_department_id" class="form-select-custom filter-department">
                        <option value="">All Departments</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Status</label>
                    <select id="user_status" class="form-select-custom filter-status">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="">All Status</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">User</label>
                    <select id="user_id" class="form-select-custom">
                        <option value="">Select User</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" data-branch="{{ $u->employee->branch_id ?? '' }}" data-dept="{{ $u->employee->department_id ?? '' }}" data-status="{{ strtolower($u->employee->status ?? '') }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Filter</label>
                    <select id="user_filter_type" class="form-select-custom" onchange="toggleFilterType('user')">
                        <option value="month">Month</option>
                        <option value="range">Date Range</option>
                    </select>
                </div>
                <div class="filter-group user-month-group">
                    <label class="filter-label">Month</label>
                    <input type="month" id="month" class="form-control-custom" value="{{ now()->format('Y-m') }}">
                </div>
                <div class="filter-group user-range-group" style="display:none;">
                    <label class="filter-label">From</label>
                    <input type="date" id="user_from_date" class="form-control-custom">
                </div>
                <div class="filter-group user-range-group" style="display:none;">
                    <label class="filter-label">To</label>
                    <input type="date" id="user_to_date" class="form-control-custom">
                </div>
                <button type="button" id="loadReport" class="btn-load">
                    <i class="bi bi-play-circle me-1"></i> Load Report
                </button>
                <button type="button" id="exportUserReportPdf" class="btn-load btn-load-pdf">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                </button>
            </div>

            <!-- Summary Cards -->
            <div id="reportSummary" class="summary-cards" style="display:none;">
                <div class="summary-card">
                    <div class="summary-card-icon icon-blue">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div class="summary-card-content">
                        <div class="summary-card-label">Total Working Days</div>
                        <div class="summary-card-value" id="sumWorkingDays">0</div>
                    </div>
                </div>
                <!-- ... other cards ... -->
                <div class="summary-card">
                    <div class="summary-card-icon icon-green">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="summary-card-content">
                        <div class="summary-card-label">Total Present</div>
                        <div class="summary-card-value" id="sumPresent">0</div>
                    </div>
                </div>
                <div class="summary-card">
                    <div class="summary-card-icon icon-orange">
                        <i class="bi bi-x-circle"></i>
                    </div>
                    <div class="summary-card-content">
                        <div class="summary-card-label">Total Absent</div>
                        <div class="summary-card-value" id="sumAbsent">0</div>
                    </div>
                </div>
                <div class="summary-card">
                    <div class="summary-card-icon icon-purple">
                        <i class="bi bi-circle-half"></i>
                    </div>
                    <div class="summary-card-content">
                        <div class="summary-card-label">Total Half day</div>
                        <div class="summary-card-value" id="sumHalfday">0</div>
                    </div>
                </div>
                <div class="summary-card">
                    <div class="summary-card-icon icon-red">
                        <i class="bi bi-calendar-x"></i>
                    </div>
                    <div class="summary-card-content">
                        <div class="summary-card-label">Total Leave</div>
                        <div class="summary-card-value" id="sumLeave">0</div>
                    </div>
                </div>
                <div class="summary-card">
                    <div class="summary-card-icon icon-red">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div class="summary-card-content">
                        <div class="summary-card-label">Unpaid Leave</div>
                        <div class="summary-card-value" id="sumUnpaidLeave">0</div>
                    </div>
                </div>
                <div class="summary-card">
                    <div class="summary-card-icon icon-blue">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="summary-card-content">
                        <div class="summary-card-label">Total SL</div>
                        <div class="summary-card-value" id="sumShortLeave">0</div>
                    </div>
                </div>
                <div class="summary-card">
                    <div class="summary-card-icon icon-teal">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>
                    <div class="summary-card-content">
                        <div class="summary-card-label">Holiday Working</div>
                        <div class="summary-card-value" id="sumHolidayWorking">0</div>
                    </div>
                </div>
                <div class="summary-card">
                    <div class="summary-card-icon icon-teal">
                        <i class="bi bi-sun-fill"></i>
                    </div>
                    <div class="summary-card-content">
                        <div class="summary-card-label">Sunday Working</div>
                        <div class="summary-card-value" id="sumSundayWorking">0</div>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="modern-card data-table-card" id="dailyTableCard" style="display:none;">
                <div class="modern-card-body">
                    <div class="table-scroll">
                        <table class="table custom-table" id="dailyTable">
                            <thead>
                                <tr>
                                    <th style="min-width:140px;">Date</th>
                                    <th>Status</th>
                                    <th>Status Reason</th>
                                    <th>First In</th>
                                    <th>Last Out</th>
                                    <th>Total (H:MM)</th>
                                    <th>Office</th>
                                    <th>Field</th>
                                    <th>Break</th>
                                    <th>Late By</th>
                                    
                                    <th>Late Reason</th>
                                    <th>Status</th>
                                    <th class="text-center">Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data loaded via JS -->
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5" class="text-end">TOTAL</td>
                                    <td id="ftTotal"></td>
                                    <td id="ftOffice"></td>
                                    <td id="ftField"></td>
                                    <td id="ftBreak"></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monthly Tab -->
        <div class="tab-pane fade" id="monthly-tab-pane" role="tabpanel" aria-labelledby="monthly-tab" tabindex="0">
            <div class="filter-bar">
                <div class="filter-group">
                    <label class="filter-label">Branch</label>
                    <select id="monthly_branch_id" class="form-select-custom filter-branch">
                        <option value="">All Branches</option>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Dept</label>
                    <select id="monthly_department_id" class="form-select-custom filter-department">
                        <option value="">All Departments</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Status</label>
                    <select id="monthly_status" class="form-select-custom filter-status">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Filter</label>
                    <select id="monthly_filter_type" class="form-select-custom" onchange="toggleFilterType('monthly')">
                        <option value="month">Month</option>
                        <option value="range">Date Range</option>
                    </select>
                </div>
                <div class="filter-group monthly-month-group">
                    <label class="filter-label">Month</label>
                    <input type="month" id="monthly_month" class="form-control-custom" value="{{ now()->format('Y-m') }}">
                </div>
                <div class="filter-group monthly-range-group" style="display:none;">
                    <label class="filter-label">From</label>
                    <input type="date" id="monthly_from_date" class="form-control-custom">
                </div>
                <div class="filter-group monthly-range-group" style="display:none;">
                    <label class="filter-label">To</label>
                    <input type="date" id="monthly_to_date" class="form-control-custom">
                </div>
                <button type="button" id="loadMonthlyReport" class="btn-load">
                    <i class="bi bi-play-circle me-1"></i> Load Summary
                </button>
                <button type="button" id="exportMonthlyReport" class="btn-load btn-load-excel">
                    <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
                </button>
                <button type="button" id="exportMonthlyReportPdf" class="btn-load btn-load-pdf">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                </button>
            </div>

            <div class="modern-card data-table-card" id="monthlyTableCard" style="display:none;">
                <div class="modern-card-body">
                    <div class="table-scroll">
                        <table class="table custom-table" id="monthlyTable">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Total Work Days</th>
                                    <th>Total Present</th>
                                    <th>Full Day</th>
                                    <th>HD</th>
                                    <th>SL</th>
                                    <th>Sunday Work</th>
                                    <th>Holiday Work</th>
                                    <th>Leave</th>
                                    <th>Unpaid Leave</th>
                                    <th>Absent</th>
                                    <th>Less Shift Hr</th>
                                    <th>More Shift Hr</th>
                                    <th>Late Count</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data loaded via JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Date Wise Tab -->
        <div class="tab-pane fade" id="date-tab-pane" role="tabpanel" aria-labelledby="date-tab" tabindex="0">
            <div class="filter-bar">
                <div class="filter-group">
                    <label class="filter-label">Branch</label>
                    <select id="date_branch_id" class="form-select-custom filter-branch">
                        <option value="">All Branches</option>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Dept</label>
                    <select id="date_department_id" class="form-select-custom filter-department">
                        <option value="">All Departments</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Status</label>
                    <select id="date_status" class="form-select-custom filter-status">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Filter</label>
                    <select id="date_filter_type" class="form-select-custom" onchange="toggleFilterType('date')">
                        <option value="date">Single Date</option>
                        <option value="range">Date Range</option>
                    </select>
                </div>
                <div class="filter-group date-date-group">
                    <label class="filter-label" style="width: 100px;">Select Date</label>
                    <input type="date" id="report_date" class="form-control-custom" value="{{ now()->format('Y-m-d') }}">
                </div>
                <div class="filter-group date-range-group" style="display:none;">
                    <label class="filter-label">From</label>
                    <input type="date" id="date_from_date" class="form-control-custom">
                </div>
                <div class="filter-group date-range-group" style="display:none;">
                    <label class="filter-label">To</label>
                    <input type="date" id="date_to_date" class="form-control-custom">
                </div>
                <button type="button" id="loadDateReport" class="btn-load">
                    <i class="bi bi-play-circle me-1"></i> Load Report
                </button>
                <button type="button" id="exportDateReportPdf" class="btn-load btn-load-pdf">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                </button>
            </div>

            <!-- Date Wise Summary Cards -->
            <div id="dateReportSummary" class="summary-cards" style="display:none;">
                <div class="summary-card">
                    <div class="summary-card-icon icon-blue">
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="summary-card-content">
                        <div class="summary-card-label">Total Employees</div>
                        <div class="summary-card-value" id="dateSumUsers">0</div>
                    </div>
                </div>
                <div class="summary-card">
                    <div class="summary-card-icon icon-green">
                        <i class="bi bi-person-check"></i>
                    </div>
                    <div class="summary-card-content">
                        <div class="summary-card-label">Present</div>
                        <div class="summary-card-value" id="dateSumPresent">0</div>
                    </div>
                </div>
                <div class="summary-card">
                    <div class="summary-card-icon icon-orange">
                        <i class="bi bi-person-x"></i>
                    </div>
                    <div class="summary-card-content">
                        <div class="summary-card-label">Absent</div>
                        <div class="summary-card-value" id="dateSumAbsent">0</div>
                    </div>
                </div>
                <div class="summary-card">
                    <div class="summary-card-icon icon-purple">
                        <i class="bi bi-person-workspace"></i>
                    </div>
                    <div class="summary-card-content">
                        <div class="summary-card-label">Half Day</div>
                        <div class="summary-card-value" id="dateSumHalfday">0</div>
                    </div>
                </div>
                <div class="summary-card">
                    <div class="summary-card-icon icon-red">
                        <i class="bi bi-calendar-minus"></i>
                    </div>
                    <div class="summary-card-content">
                        <div class="summary-card-label">On Leave</div>
                        <div class="summary-card-value" id="dateSumLeave">0</div>
                    </div>
                </div>
                <div class="summary-card">
                    <div class="summary-card-icon icon-red">
                        <i class="bi bi-calendar-x"></i>
                    </div>
                    <div class="summary-card-content">
                        <div class="summary-card-label">Unpaid Leave</div>
                        <div class="summary-card-value" id="dateSumUnpaidLeave">0</div>
                    </div>
                </div>
                <div class="summary-card">
                    <div class="summary-card-icon icon-teal">
                        <i class="bi bi-sun"></i>
                    </div>
                    <div class="summary-card-content">
                        <div class="summary-card-label">Holiday Working</div>
                        <div class="summary-card-value" id="dateSumHolidayWorking">0</div>
                    </div>
                </div>
                <div class="summary-card">
                    <div class="summary-card-icon icon-teal">
                        <i class="bi bi-sun-fill"></i>
                    </div>
                    <div class="summary-card-content">
                        <div class="summary-card-label">Sunday Working</div>
                        <div class="summary-card-value" id="dateSumSundayWorking">0</div>
                    </div>
                </div>
            </div>

            <div class="modern-card data-table-card" id="dateTableCard" style="display:none;">
                <div class="modern-card-body">
                    <div class="table-scroll">
                        <table class="table custom-table" id="dateTable">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>User</th>
                                    <th>Status</th>
                                    <th>Status Reason</th>
                                    <th>First In</th>
                                    <th>Last Out</th>
                                    <th>Total Hours</th>
                                    <th>Office</th>
                                    <th>Field</th>
                                    <th>Break</th>
                                    <th>Late By</th>
                                    
                                    <th>Late Reason</th>
                                    <th>Status</th>
                                    <th class="text-center">Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data loaded via JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Attendance Tab -->
        <div class="tab-pane fade" id="today-tab-pane" role="tabpanel" aria-labelledby="today-tab" tabindex="0">
            <div class="filter-bar">
                <div class="filter-group">
                    <label class="filter-label">Branch</label>
                    <select id="today_branch_id" class="form-select-custom filter-branch">
                        <option value="">All Branches</option>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Dept</label>
                    <select id="today_department_id" class="form-select-custom filter-department">
                        <option value="">All Departments</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label" style="width: 100px;">Date</label>
                    <input type="text" id="today_report_date" class="form-control-custom bg-light" value="{{ now()->format('Y-m-d') }}" readonly>
                </div>
                <button type="button" id="loadTodayReport" class="btn-load">
                    <i class="bi bi-play-circle me-1"></i> Load Report
                </button>
                <button type="button" id="exportTodayReportPdf" class="btn-load btn-load-pdf">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                </button>
            </div>

            <!-- Today's Summary Cards -->
            <div id="todayReportSummary" class="summary-cards" style="display:none;">
                <div class="summary-card">
                    <div class="summary-card-icon icon-blue">
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="summary-card-content">
                        <div class="summary-card-label">Total Employee Active</div>
                        <div class="summary-card-value" id="todaySumActive">0</div>
                    </div>
                </div>
                <div class="summary-card">
                    <div class="summary-card-icon icon-green">
                        <i class="bi bi-person-check"></i>
                    </div>
                    <div class="summary-card-content">
                        <div class="summary-card-label">Total Punch In</div>
                        <div class="summary-card-value" id="todaySumPunchIn">0</div>
                    </div>
                </div>
                <div class="summary-card">
                    <div class="summary-card-icon icon-orange">
                        <i class="bi bi-person-x"></i>
                    </div>
                    <div class="summary-card-content">
                        <div class="summary-card-label">Total Not Punch In</div>
                        <div class="summary-card-value" id="todaySumNotPunchIn">0</div>
                    </div>
                </div>
                <div class="summary-card">
                    <div class="summary-card-icon icon-red">
                        <i class="bi bi-calendar-minus"></i>
                    </div>
                    <div class="summary-card-content">
                        <div class="summary-card-label">On Leave</div>
                        <div class="summary-card-value" id="todaySumLeave">0</div>
                    </div>
                </div>
                <div class="summary-card">
                    <div class="summary-card-icon icon-red">
                        <i class="bi bi-calendar-x"></i>
                    </div>
                    <div class="summary-card-content">
                        <div class="summary-card-label">Unpaid Leave</div>
                        <div class="summary-card-value" id="todaySumUnpaidLeave">0</div>
                    </div>
                </div>
            </div>

            <div class="modern-card data-table-card" id="todayTableCard" style="display:none;">
                <div class="modern-card-body">
                    <div class="table-scroll">
                        <table class="table custom-table" id="todayTable">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Punch In Location</th>
                                    <th>First In</th>
                                    <th>Last Out</th>
                                    <th>Total Hours</th>
                                    <th>Office</th>
                                    <th>Field</th>
                                    <th>Break</th>
                                    <th>Late By</th>
                                    
                                    <th>Late Reason</th>
                                    <th>Status</th>
                                    <th class="text-center">Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data loaded via JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="toastContainer" class="toast-container"></div>

<script>
let allUserOptions = [];

function initUserOptions() {
    const userSelect = document.getElementById('user_id');
    if (userSelect && allUserOptions.length === 0) {
        allUserOptions = Array.from(userSelect.querySelectorAll('option'))
            .filter(opt => opt.value !== '')
            .map(opt => ({
                value: opt.value,
                text: opt.textContent.trim(),
                branch: (opt.getAttribute('data-branch') || '').trim(),
                dept: (opt.getAttribute('data-dept') || '').trim(),
                status: (opt.getAttribute('data-status') || '').toLowerCase().trim()
            }));
    }
}

function filterUsers() {
    initUserOptions();
    const branchSelect = document.getElementById('user_branch_id');
    const deptSelect = document.getElementById('user_department_id');
    const statusSelect = document.getElementById('user_status');
    const userSelect = document.getElementById('user_id');

    if (!userSelect) return;

    const branchId = branchSelect ? branchSelect.value : '';
    const deptId = deptSelect ? deptSelect.value : '';
    const statusId = statusSelect ? (statusSelect.value || '').toLowerCase().trim() : '';
    const currentValue = userSelect.value;

    userSelect.innerHTML = '<option value="">Select User</option>';

    let matchFound = false;
    allUserOptions.forEach(u => {
        let show = true;
        if (branchId && String(u.branch) !== String(branchId)) show = false;
        if (deptId && String(u.dept) !== String(deptId)) show = false;
        if (statusId && u.status !== statusId) show = false;

        if (show) {
            const opt = document.createElement('option');
            opt.value = u.value;
            opt.textContent = u.text;
            opt.setAttribute('data-branch', u.branch);
            opt.setAttribute('data-dept', u.dept);
            opt.setAttribute('data-status', u.status);
            if (u.value === currentValue) {
                opt.selected = true;
                matchFound = true;
            }
            userSelect.appendChild(opt);
        }
    });

    if (!matchFound) {
        userSelect.value = '';
    }
}

function toggleFilterType(tab) {
    const type = document.getElementById(tab + '_filter_type').value;
    if (type === 'range') {
        document.querySelectorAll('.' + tab + '-month-group, .' + tab + '-date-group').forEach(el => el.style.display = 'none');
        document.querySelectorAll('.' + tab + '-range-group').forEach(el => el.style.display = 'block');
    } else {
        document.querySelectorAll('.' + tab + '-month-group, .' + tab + '-date-group').forEach(el => el.style.display = 'block');
        document.querySelectorAll('.' + tab + '-range-group').forEach(el => el.style.display = 'none');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('loadReport').addEventListener('click', loadReport);
    document.getElementById('exportUserReportPdf').addEventListener('click', exportUserReportPdf);
    document.getElementById('loadMonthlyReport').addEventListener('click', loadMonthlySummary);
    document.getElementById('exportMonthlyReport').addEventListener('click', exportMonthlyReport);
    document.getElementById('exportMonthlyReportPdf').addEventListener('click', exportMonthlyReportPdf);
    document.getElementById('loadDateReport').addEventListener('click', loadDateReport);
    document.getElementById('exportDateReportPdf').addEventListener('click', exportDateReportPdf);
    document.getElementById('loadTodayReport').addEventListener('click', loadTodayReport);
    document.getElementById('exportTodayReportPdf').addEventListener('click', exportTodayReportPdf);

    const filterBranches = document.querySelectorAll('.filter-branch');
    filterBranches.forEach(branchSelect => {
        branchSelect.addEventListener('change', function() {
            const branchId = this.value;
            const deptSelect = this.closest('.filter-bar').querySelector('.filter-department');
            deptSelect.innerHTML = '<option value="">All Departments</option>';
            if (branchId) {
                $.get("{{ route('departments.options') }}", { branch_id: branchId })
                    .done(function (rows) {
                        rows.forEach(function (dept) {
                            deptSelect.innerHTML += `<option value="${dept.id}">${dept.name}</option>`;
                        });
                    });
            }
            if (this.id === 'user_branch_id') filterUsers();
        });
    });

    const filterDepartments = document.querySelectorAll('.filter-department');
    filterDepartments.forEach(deptSelect => {
        deptSelect.addEventListener('change', function() {
            if (this.id === 'user_department_id') filterUsers();
        });
    });

    const filterStatus = document.querySelectorAll('.filter-status');
    filterStatus.forEach(statusSelect => {
        statusSelect.addEventListener('change', function() {
            if (this.id === 'user_status') filterUsers();
        });
    });

    // Apply user filters on initial page load so default status (Active) is respected
    filterUsers();
});

function exportMonthlyReport() {
    const type = document.getElementById('monthly_filter_type').value;
    const month = document.getElementById('monthly_month').value;
    const fromDate = document.getElementById('monthly_from_date').value;
    const toDate = document.getElementById('monthly_to_date').value;
    
    const branchId = document.getElementById('monthly_branch_id').value;
    const deptId = document.getElementById('monthly_department_id').value;
    const statusId = document.getElementById('monthly_status').value;
    
    if (type === 'month' && !month) return;
    if (type === 'range' && (!fromDate || !toDate)) return;
    
    if (type === 'month' && isFutureMonth(month)) {
        showToast('Cannot generate report for future months.', 'error');
        return;
    }
    
    let url = `/attendance/export-monthly-report?branch_id=${branchId}&department_id=${deptId}&status=${statusId}`;
    if (type === 'month') {
        url += `&month=${month}`;
    } else {
        url += `&from_date=${fromDate}&to_date=${toDate}`;
    }
    window.location.href = url;
}

function exportMonthlyReportPdf() {
    const type = document.getElementById('monthly_filter_type').value;
    const month = document.getElementById('monthly_month').value;
    const fromDate = document.getElementById('monthly_from_date').value;
    const toDate = document.getElementById('monthly_to_date').value;
    
    const branchId = document.getElementById('monthly_branch_id').value;
    const deptId = document.getElementById('monthly_department_id').value;
    const statusId = document.getElementById('monthly_status').value;
    
    if (type === 'month' && !month) return;
    if (type === 'range' && (!fromDate || !toDate)) return;
    
    if (type === 'month' && isFutureMonth(month)) {
        showToast('Cannot generate report for future months.', 'error');
        return;
    }
    
    let url = `/attendance/export-monthly-report-pdf?branch_id=${branchId}&department_id=${deptId}&status=${statusId}`;
    if (type === 'month') {
        url += `&month=${month}`;
    } else {
        url += `&from_date=${fromDate}&to_date=${toDate}`;
    }
    window.location.href = url;
}

function exportUserReportPdf() {
    const userId = document.getElementById('user_id').value;
    const type = document.getElementById('user_filter_type').value;
    const month = document.getElementById('month').value;
    const fromDate = document.getElementById('user_from_date').value;
    const toDate = document.getElementById('user_to_date').value;
    
    if(!userId) return;
    if(type === 'month' && !month) return;
    if(type === 'range' && (!fromDate || !toDate)) return;
    
    if (type === 'month' && isFutureMonth(month)) {
        showToast('Cannot generate report for future months.', 'error');
        return;
    }
    
    let url = `/attendance/export-user-report-pdf?user_id=${userId}`;
    if (type === 'month') {
        url += `&month=${month}`;
    } else {
        url += `&from_date=${fromDate}&to_date=${toDate}`;
    }
    window.location.href = url;
}

function exportDateReportPdf() {
    const type = document.getElementById('date_filter_type').value;
    const date = document.getElementById('report_date').value;
    const fromDate = document.getElementById('date_from_date').value;
    const toDate = document.getElementById('date_to_date').value;
    
    const branchId = document.getElementById('date_branch_id').value;
    const deptId = document.getElementById('date_department_id').value;
    const statusId = document.getElementById('date_status').value;
    
    if (type === 'date' && !date) return;
    if (type === 'range' && (!fromDate || !toDate)) return;
    
    const now = new Date();
    const today = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');
    
    if (type === 'date' && date > today) {
        showToast('Cannot generate report for future dates.', 'error');
        return;
    }
    
    let url = `/attendance/export-date-report-pdf?branch_id=${branchId}&department_id=${deptId}&status=${statusId}`;
    if (type === 'date') {
        url += `&date=${date}`;
    } else {
        url += `&from_date=${fromDate}&to_date=${toDate}`;
    }
    window.location.href = url;
}

function loadReport(){
    const userId = document.getElementById('user_id').value;
    const type = document.getElementById('user_filter_type').value;
    const month = document.getElementById('month').value;
    const fromDate = document.getElementById('user_from_date').value;
    const toDate = document.getElementById('user_to_date').value;
    
    const tbody = document.querySelector('#dailyTable tbody');
    const tableCard = document.getElementById('dailyTableCard');
    const summaryDiv = document.getElementById('reportSummary');
    
    if(!userId) return;
    if(type === 'month' && !month) return;
    if(type === 'range' && (!fromDate || !toDate)) return;

    if (type === 'month' && isFutureMonth(month)) {
        showToast('Cannot generate report for future months.', 'error');
        return;
    }

    // Loading State
    summaryDiv.style.display = 'none';
    tableCard.style.display = 'block';
    tbody.innerHTML = '<tr><td colspan="13" class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-primary" role="status"></div> Loading report...</td></tr>';
    
    let dataPayload = { user_id: userId, _token: '{{ csrf_token() }}' };
    if (type === 'month') {
        dataPayload.month = month;
    } else {
        dataPayload.from_date = fromDate;
        dataPayload.to_date = toDate;
    }
    
    $.ajax({
        url: '/attendance/report-data',
        method: 'POST',
        data: dataPayload,
        success: function(res){
            const s = res.summary;
            document.getElementById('sumWorkingDays').textContent = s.total_working_days;
            document.getElementById('sumPresent').textContent = s.total_present;
            document.getElementById('sumAbsent').textContent = s.days_absent;
            document.getElementById('sumHalfday').textContent = s.total_halfday;
            document.getElementById('sumLeave').textContent = s.days_on_leave;
            
            const sumUnpaidEl = document.getElementById('sumUnpaidLeave');
            if (sumUnpaidEl) sumUnpaidEl.textContent = s.total_unpaid_leaves || 0;
            document.getElementById('sumShortLeave').textContent = s.total_short_leaves || 0;
            document.getElementById('sumHolidayWorking').textContent = s.total_holidays_worked;
            document.getElementById('sumSundayWorking').textContent = s.total_sundays_worked;
            summaryDiv.style.display = 'grid';
            
            tbody.innerHTML = '';
            let tot=0, to=0, tf=0, tb=0;
            
            if(res.daily_breakdown && res.daily_breakdown.length > 0) {
                res.daily_breakdown.forEach(function(d, idx){
                    const tr = document.createElement('tr');
                    // Check for Sunday
                    if(d.status === 'sunday') {
                        tr.style.backgroundColor = '#ffd1d1'; // Light pink
                    }
                    
                    const firstIn = findFirstIn(d.movements);
                    const lastOut = findLastOut(d.movements);
                    
                    const todayStatusVal = d.today_status || 'Absent';
                    let todayStatusBadge = 'bg-info text-dark';
                    if (todayStatusVal.toLowerCase() === 'present') {
                        todayStatusBadge = 'bg-success';
                    } else if (todayStatusVal.toLowerCase() === 'absent') {
                        todayStatusBadge = 'bg-danger';
                    } else if (todayStatusVal.toLowerCase().includes('half')) {
                        todayStatusBadge = 'bg-warning text-dark';
                    }

                    tr.innerHTML = `
                        <td class="fw-bold text-dark">
                            ${d.display_date} 
                            ${d.is_wfh ? '<span class="badge bg-secondary text-white ms-1" style="font-size: 0.6rem; vertical-align: middle;">WFH</span>' : ''}
                        </td>
                        <td>${statusBadge(d.status, d.holiday_name)}</td>
                        <td style="font-size: 0.8rem; color: #555;">${d.status_reason || '-'}</td>
                        <td class="font-monospace">${firstIn||'-'}</td>
                        <td class="font-monospace">${lastOut||'-'}</td>
                        <td class="fw-bold">${hoursClock(d.hours)}</td>
                        <td>${hoursClock(d.office_hours)}</td>
                        <td>${hoursClock(d.field_hours)}</td>
                        <td>${hoursClock(d.break_time)}</td>
                        <td class="text-danger fw-bold" style="font-size: 0.8rem;">${d.late_by || '-'}</td>
                        <td class="text-break" style="color: #000; font-size: 0.85rem;">${d.late_reason || '-'}</td>
                        <td class="text-center">
                            <button class="btn-view-details shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#mov-${idx}" aria-expanded="false">
                                <i class="bi bi-chevron-down"></i>
                            </button>
                        </td>`;
                    tbody.appendChild(tr);
                    
                    const trDet = document.createElement('tr');
                    trDet.innerHTML = `<td colspan="13" class="p-0 border-0">
                        <div id="mov-${idx}" class="collapse bg-light border-bottom">
                            ${renderMovements(d.movements)}
                        </div>
                    </td>`;
                    tbody.appendChild(trDet);
                    
                    tot += Number(d.hours||0); to += Number(d.office_hours||0); tf += Number(d.field_hours||0); tb += Number(d.break_time||0);
                });
            } else {
                 tbody.innerHTML = '<tr><td colspan="13" class="text-center py-4 text-muted">No data found for this period.</td></tr>';
            }
            
            document.getElementById('ftTotal').textContent = hoursClock(tot);
            document.getElementById('ftOffice').textContent = hoursClock(to);
            document.getElementById('ftField').textContent = hoursClock(tf);
            document.getElementById('ftBreak').textContent = hoursClock(tb);
        },
        error: function(xhr){
            let msg = 'Failed to load report. Please try again.';
            if(xhr.responseJSON && xhr.responseJSON.message) {
                msg = xhr.responseJSON.message;
            }
            tbody.innerHTML = `<tr><td colspan="13" class="text-center py-4 text-danger">${msg}</td></tr>`;
            console.error(xhr.responseText);
        }
    });
}
function loadMonthlySummary(){
    const type = document.getElementById('monthly_filter_type').value;
    const month = document.getElementById('monthly_month').value;
    const fromDate = document.getElementById('monthly_from_date').value;
    const toDate = document.getElementById('monthly_to_date').value;
    
    const thead = document.querySelector('#monthlyTable thead');
    const tbody = document.querySelector('#monthlyTable tbody');
    const tableCard = document.getElementById('monthlyTableCard');
    
    const branchId = document.getElementById('monthly_branch_id').value;
    const deptId = document.getElementById('monthly_department_id').value;
    const statusId = document.getElementById('monthly_status').value;
    
    if(type === 'month' && !month) return;
    if(type === 'range' && (!fromDate || !toDate)) return;

    if (type === 'month' && isFutureMonth(month)) {
        showToast('Cannot generate report for future months.', 'error');
        return;
    }

    tableCard.style.display = 'block';
    
    // Show loading state
    tbody.innerHTML = '<tr><td colspan="35" class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-primary" role="status"></div> Loading summary matrix...</td></tr>';
    
    let dataPayload = { branch_id: branchId, department_id: deptId, status: statusId, _token: '{{ csrf_token() }}' };
    if (type === 'month') {
        dataPayload.month = month;
    } else {
        dataPayload.from_date = fromDate;
        dataPayload.to_date = toDate;
    }
    
    $.ajax({
        url: '/attendance/monthly-report-data',
        method: 'POST',
        data: dataPayload,
        success: function(res){
            // 1. Build Header
            let headerRow = '<tr><th class="sticky-col" style="min-width:150px; background:#fff; left:0; z-index:10; border-right:2px solid #f1f3f5;">User</th>';
            
            // Dates
            if(res.month && res.month.dates){
                res.month.dates.forEach(d => {
                    const isSunday = d.is_sunday;
                    const style = isSunday ? 'color:red; background:#fff0f0;' : '';
                    headerRow += `<th class="text-center" style="min-width:35px; ${style}">
                        <div style="font-size:0.7em;">${d.day}</div>
                        <div style="font-size:0.6em;">${d.day_name}</div>
                    </th>`;
                });
            }
            
            // Summary Columns (at end)
            headerRow += '<th style="min-width:60px;">Work Days</th>';
            headerRow += '<th style="min-width:60px;">Total Present</th>'; 
            headerRow += '<th style="min-width:50px;">Full Day</th>';
            headerRow += '<th style="min-width:50px;">HD</th>';
            headerRow += '<th style="min-width:50px;">SL</th>';
            headerRow += '<th style="min-width:55px;">Sunday Work</th>';
            headerRow += '<th style="min-width:55px;">Holiday Work</th>';
            headerRow += '<th style="min-width:50px;">Leave</th>';
            headerRow += '<th style="min-width:55px;">Unpaid Leave</th>';
            headerRow += '<th style="min-width:50px;">Absent</th>';
            headerRow += '<th style="min-width:65px;">Less Shift Hr</th>';
            headerRow += '<th style="min-width:65px;">More Shift Hr</th>';
            headerRow += '<th style="min-width:65px;">Late Count</th>';
            headerRow += '</tr>';
            thead.innerHTML = headerRow;

            // 2. Build Body
            tbody.innerHTML = '';
            
            if(res.data && res.data.length > 0) {
                res.data.forEach(function(item){
                    const s = item.summary;
                    const tr = document.createElement('tr');
                    
                    let rowHtml = `<td class="sticky-col fw-bold text-dark" style="background:#fff; left:0; z-index:5; border-right:2px solid #f1f3f5;">${item.user.name}</td>`;
                    
                    // Daily Statuses
                    if(item.daily_statuses){
                        item.daily_statuses.forEach(dayStat => {
                             let bgStyle = '';
                             if(dayStat.code === 'S' || dayStat.code === 'H') bgStyle = 'background-color:#f8f9fa;'; 
                             
                             rowHtml += `<td class="text-center ${dayStat.class}" style="${bgStyle} font-size:0.85rem;">
                                ${dayStat.code}
                             </td>`;
                        });
                    }
                    
                    // Summary Columns (at end)
                    rowHtml += `<td class="text-center fw-bold">${s.total_working_days}</td>`;
                    rowHtml += `<td class="text-center fw-bold text-success">${s.total_present_combined}</td>`; 
                    rowHtml += `<td class="text-center text-success fw-bold">${s.total_present}</td>`;
                    rowHtml += `<td class="text-center text-warning fw-bold">${s.total_halfday}</td>`;
                    rowHtml += `<td class="text-center text-primary fw-bold">${s.total_short_leaves || 0}</td>`;
                    rowHtml += `<td class="text-center text-info fw-bold">${s.total_sundays_worked}</td>`;
                    rowHtml += `<td class="text-center text-info fw-bold">${s.total_holidays_worked}</td>`;
                    rowHtml += `<td class="text-center text-secondary fw-bold">${s.days_on_leave}</td>`;
                    rowHtml += `<td class="text-center text-danger fw-bold">${s.total_unpaid_leaves || 0}</td>`;
                    rowHtml += `<td class="text-center text-danger fw-bold">${s.days_absent}</td>`;
                    rowHtml += `<td class="text-center fw-bold" style="color: #64748b;">${s.total_less_8_30 || 0}</td>`;
                    rowHtml += `<td class="text-center fw-bold" style="color: #434afa;">${s.total_more_8_30 || 0}</td>`;
                    rowHtml += `<td class="text-center fw-bold text-danger">${s.late_count || 0}</td>`;
                    
                    tr.innerHTML = rowHtml;
                    tbody.appendChild(tr);
                });
            } else {
                 tbody.innerHTML = '<tr><td colspan="35" class="text-center py-4 text-muted">No data found for this month.</td></tr>';
            }
        },
        error: function(xhr){
            let msg = 'Failed to load summary. Please try again.';
            if(xhr.responseJSON && xhr.responseJSON.message) {
                msg = xhr.responseJSON.message;
            }
            tbody.innerHTML = `<tr><td colspan="35" class="text-center py-4 text-danger">${msg}</td></tr>`;
            console.error(xhr.responseText);
        }
    });
}

function hoursClock(decimal){
    const minutes = Math.round(Number(decimal||0) * 60);
    const h = Math.floor(minutes/60);
    const m = minutes%60;
    return h + ':' + String(m).padStart(2,'0');
}

function statusBadge(status, holidayName = null){
    const map = {
        present:'success', 
        'present with SL':'success',
        'present with HD':'success',
        'present (partial leave)':'success',
        leave:'warning', 
        'unpaid leave':'danger',
        holiday:'info', 
        sunday:'secondary', 
        absent:'danger',
        halfday:'primary',
        'absent by less hr':'danger',
        'sunday working':'info',
        'holiday working':'info',
        'S/W':'info',
        'H/W':'info'
    };
    const cls = map[status]||'secondary';
    
    if (status === 'holiday' && holidayName) {
        return `<span class="badge w-100 bg-${cls} bg-opacity-25 text-${cls} border border-${cls}">${status.charAt(0).toUpperCase()+status.slice(1)}: ${holidayName}</span>`;
    }
    
    // Handle status with spaces like "absent by less hr"
    let displayStatus = status.replace(/\b\w/g, l => l.toUpperCase());
    if (status === 'unpaid leave' || status === 'lwp') displayStatus = 'LWP';
    
    // Modern badge styling
    let badgeClass = '';
    if(cls === 'success') badgeClass = 'text-success fw-bold';
    else if(cls === 'danger') badgeClass = 'text-danger fw-bold';
    else if(status === 'S/W' || status === 'H/W') badgeClass = 'badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 rounded-pill px-2';
    else badgeClass = `badge bg-${cls} bg-opacity-10 text-${cls} px-3 rounded-pill`;
    
    if(status === 'S/W' || status === 'H/W') return `<span class="${badgeClass}">${status}</span>`;
    
    return `<span class="badge bg-${cls} bg-opacity-10 text-${cls} border border-${cls} border-opacity-25 rounded-pill px-2">${displayStatus}</span>`;
}

function findFirstIn(movements){
    if(!movements||!movements.length) return '';
    const first = movements.find(m=> (m.type==='Office' || m.type==='Field') && m.action==='In');
    return first ? first.time : '';
}

function findLastOut(movements){
    if(!movements||!movements.length) return '';
    const outs = movements.filter(m=> (m.type==='Office' || m.type==='Field') && m.action==='Out');
    if(!outs.length) return '';
    return outs[outs.length-1].time;
}

function renderMovements(movements){
    if(!movements||!movements.length) return '<div class="p-3 text-muted text-center small">No detailed movements recorded.</div>';
    
    let html = '<div class="p-3"><div class="table-responsive"><table class="table table-sm table-bordered mb-0 bg-white" style="font-size:0.75rem;">';
    html += '<thead class="table-light"><tr><th style="width:100px;">Time</th><th>Type</th><th>Action</th><th>Description</th><th>Location</th></tr></thead><tbody>';
    movements.forEach(m=>{
        // Badge styles for internal table
        let badgeStyle = 'background-color:#6c757d;color:white;';
        if(m.type === 'Office') badgeStyle = 'background-color:#434afa;color:white;'; // Office Blue
        if(m.type === 'Field') badgeStyle = 'background-color:#10b981;color:white;'; // Field Green
        
        let actionBadge = 'secondary';
        if(m.action === 'In' || m.action === 'Start') actionBadge = 'success';
        if(m.action === 'Out' || m.action === 'End') actionBadge = 'danger';
        
        // Consistent with previous step: make Type/Action badges in details blue
        // User asked "match this blade UI", and previously asked for Blue badges in the *modal*. 
        // I will use the #434afa style for badges here too for consistency if desired, or keep logic.
        // Let's use #434afa for Type and Action as requested in Step 969 ("same for type and action 434afa and white").
        
        const typeBadge = `<span class="badge text-white" style="background-color: #434afa;">${m.type}</span>`;
        const actBadge = `<span class="badge text-white" style="background-color: #434afa;">${m.action}</span>`;
        
        const locationStr = (m.latitude && m.longitude) 
            ? `<a href="https://www.google.com/maps/search/?api=1&query=${m.latitude},${m.longitude}" target="_blank" class="text-decoration-none text-primary"><i class="bi bi-geo-alt-fill text-danger me-1"></i>${m.latitude}, ${m.longitude}</a>` 
            : '-';
        
        html += `<tr>
            <td class="font-monospace">${m.time}</td>
            <td>${typeBadge}</td>
            <td>${actBadge}</td>
            <td>${m.description||'-'}</td>
            <td>${locationStr}</td>
        </tr>`;
    });
    html += '</tbody></table></div></div>';
    return html;
}
</script>

<script>
function isFutureMonth(monthStr) {
    if (!monthStr) return false;
    const [year, month] = monthStr.split('-').map(Number);
    const now = new Date();
    const currentYear = now.getFullYear();
    const currentMonth = now.getMonth() + 1; // 1-12
    
    if (year > currentYear) return true;
    if (year === currentYear && month > currentMonth) return true;
    
    return false;
}

function showToast(message, type = 'success') {
    const icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
    const toastHtml = `
        <div class="custom-toast ${type}">
            <i class="bi ${icon}"></i>
            <span>${message}</span>
        </div>
    `;
    const $toast = $(toastHtml);
    $('#toastContainer').append($toast);
    setTimeout(() => $toast.addClass('show'), 100);
    setTimeout(() => {
        $toast.removeClass('show');
        setTimeout(() => $toast.remove(), 400);
    }, 4000);
}
function loadDateReport() {
    const type = document.getElementById('date_filter_type').value;
    const date = document.getElementById('report_date').value;
    const fromDate = document.getElementById('date_from_date').value;
    const toDate = document.getElementById('date_to_date').value;
    
    const tbody = document.querySelector('#dateTable tbody');
    const tableCard = document.getElementById('dateTableCard');
    const summaryDiv = document.getElementById('dateReportSummary');
    
    const branchId = document.getElementById('date_branch_id').value;
    const deptId = document.getElementById('date_department_id').value;
    const statusId = document.getElementById('date_status').value;
    
    if(type === 'date' && !date) return;
    if(type === 'range' && (!fromDate || !toDate)) return;

    const now = new Date();
    const today = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');
    
    if (type === 'date' && date > today) {
        showToast('Cannot generate report for future dates.', 'error');
        return;
    }

    summaryDiv.style.display = 'none';
    tableCard.style.display = 'block';
    tbody.innerHTML = '<tr><td colspan="14" class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-primary" role="status"></div> Loading day summary matrix...</td></tr>';
    
    let dataPayload = { branch_id: branchId, department_id: deptId, status: statusId, _token: '{{ csrf_token() }}' };
    if (type === 'date') {
        dataPayload.date = date;
    } else {
        dataPayload.from_date = fromDate;
        dataPayload.to_date = toDate;
    }
    
    $.ajax({
        url: '/attendance/date-report-data',
        method: 'POST',
        data: dataPayload,
        success: function(res){
            const s = res.summary;
            document.getElementById('dateSumUsers').textContent = s.total_users;
            document.getElementById('dateSumPresent').textContent = s.present;
            document.getElementById('dateSumAbsent').textContent = s.absent;
            document.getElementById('dateSumHalfday').textContent = s.halfday;
            document.getElementById('dateSumLeave').textContent = s.leave;
            document.getElementById('dateSumUnpaidLeave').textContent = s.unpaid_leave || 0;
            document.getElementById('dateSumHolidayWorking').textContent = s.holiday_working;
            document.getElementById('dateSumSundayWorking').textContent = s.sunday_working;
            summaryDiv.style.display = 'grid';
            
            tbody.innerHTML = '';
            
            if(res.data && res.data.length > 0) {
                res.data.forEach(function(d, idx){
                    const tr = document.createElement('tr');
                    
                    // Highlights for Sunday/Holiday work
                    if(d.status === 'holiday' || d.status === 'sunday') {
                         if(d.hours > 0) tr.style.backgroundColor = '#f0fff4'; // Light green for working on holiday
                         else tr.style.backgroundColor = '#f8f9fa';
                    } else if(d.status === 'absent') {
                         tr.style.backgroundColor = '#fff5f5';
                    }

                    const todayStatusVal = d.today_status || 'Absent';
                    let todayStatusBadge = 'bg-info text-dark';
                    if (todayStatusVal.toLowerCase() === 'present') {
                        todayStatusBadge = 'bg-success';
                    } else if (todayStatusVal.toLowerCase() === 'absent') {
                        todayStatusBadge = 'bg-danger';
                    } else if (todayStatusVal.toLowerCase().includes('half')) {
                        todayStatusBadge = 'bg-warning text-dark';
                    }

                    tr.innerHTML = `
                        <td class="fw-bold text-dark">${d.date}</td>
                        <td class="fw-bold text-dark">
                            ${d.user.name} 
                            ${d.is_wfh ? '<span class="badge bg-secondary text-white ms-1" style="font-size: 0.6rem; vertical-align: middle;">WFH</span>' : ''}
                        </td>
                        <td>${statusBadge(d.status, d.holiday_name)}</td>
                        <td style="font-size: 0.8rem; color: #555;">${d.status_reason || '-'}</td>
                        <td class="font-monospace">${d.first_in}</td>
                        <td class="font-monospace">${d.last_out}</td>
                        <td class="fw-bold">${hoursClock(d.hours)}</td>
                        <td>${hoursClock(d.office_hours)}</td>
                        <td>${hoursClock(d.field_hours)}</td>
                        <td>${hoursClock(d.break_time)}</td>
                        <td class="text-danger fw-bold" style="font-size: 0.8rem;">${d.late_by || '-'}</td>
                        <td class="text-break" style="font-size: 0.85rem;">${d.late_reason || '-'}</td>
                        <td><span class="badge ${todayStatusBadge}">${todayStatusVal}</span></td>
                        <td class="text-center">
                            <button class="btn-view-details shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#date-mov-${idx}" aria-expanded="false">
                                <i class="bi bi-chevron-down"></i>
                            </button>
                        </td>`;
                    tbody.appendChild(tr);
                    
                    const trDet = document.createElement('tr');
                    trDet.innerHTML = `<td colspan="14" class="p-0 border-0">
                        <div id="date-mov-${idx}" class="collapse bg-light border-bottom">
                            ${renderMovements(d.movements)}
                        </div>
                    </td>`;
                    tbody.appendChild(trDet);
                });
            } else {
                 tbody.innerHTML = '<tr><td colspan="14" class="text-center py-4 text-muted">No data found for this date.</td></tr>';
            }
        },
        error: function(xhr){
            let msg = 'Failed to load report. Please try again.';
            if(xhr.responseJSON && xhr.responseJSON.message) {
                msg = xhr.responseJSON.message;
            }
            tbody.innerHTML = `<tr><td colspan="13" class="text-center py-4 text-danger">${msg}</td></tr>`;
            console.error(xhr.responseText);
        }
    });
}

function exportTodayReportPdf() {
    const date = document.getElementById('today_report_date').value;
    const branchId = document.getElementById('today_branch_id').value;
    const deptId = document.getElementById('today_department_id').value;
    if(!date) return;
    window.location.href = `/attendance/export-date-report-pdf?date=${date}&branch_id=${branchId}&department_id=${deptId}&hide_status=1`;
}

function loadTodayReport() {
    const date = document.getElementById('today_report_date').value;
    const branchId = document.getElementById('today_branch_id').value;
    const deptId = document.getElementById('today_department_id').value;
    const tbody = document.querySelector('#todayTable tbody');
    const tableCard = document.getElementById('todayTableCard');
    const summaryDiv = document.getElementById('todayReportSummary');
    
    if(!date) return;

    summaryDiv.style.display = 'none';
    tableCard.style.display = 'block';
    tbody.innerHTML = '<tr><td colspan="11" class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-primary" role="status"></div> Loading today summary matrix...</td></tr>';
    
    $.ajax({
        url: '/attendance/date-report-data',
        method: 'POST',
        data: { date: date, branch_id: branchId, department_id: deptId, _token: '{{ csrf_token() }}' },
        success: function(res){
            const s = res.summary;
            
            let totalPunchIn = 0;
            if(res.data && res.data.length > 0) {
                res.data.forEach(function(d){
                    if(d.first_in && d.first_in !== '-' && d.first_in.trim() !== '') {
                        totalPunchIn++;
                    }
                });
            }
            
            let totalActive = s.total_users || 0;
            let totalNotPunchIn = totalActive - totalPunchIn;
            if (totalNotPunchIn < 0) totalNotPunchIn = 0;

            document.getElementById('todaySumActive').textContent = totalActive;
            document.getElementById('todaySumPunchIn').textContent = totalPunchIn;
            document.getElementById('todaySumNotPunchIn').textContent = totalNotPunchIn;
            document.getElementById('todaySumLeave').textContent = s.leave;
            document.getElementById('todaySumUnpaidLeave').textContent = s.unpaid_leave || 0;
            summaryDiv.style.display = 'grid';
            
            tbody.innerHTML = '';
            
            if(res.data && res.data.length > 0) {
                res.data.forEach(function(d, idx){
                    const tr = document.createElement('tr');
                    
                    if(d.status === 'holiday' || d.status === 'sunday') {
                         if(d.hours > 0) tr.style.backgroundColor = '#f0fff4';
                         else tr.style.backgroundColor = '#f8f9fa';
                    } else if(d.status === 'absent') {
                         tr.style.backgroundColor = '#fff5f5';
                    }

                    const todayStatusVal = d.today_status || 'Absent';
                    let todayStatusBadge = 'bg-info text-dark';
                    if (todayStatusVal.toLowerCase() === 'present') {
                        todayStatusBadge = 'bg-success';
                    } else if (todayStatusVal.toLowerCase() === 'absent') {
                        todayStatusBadge = 'bg-danger';
                    } else if (todayStatusVal.toLowerCase().includes('half')) {
                        todayStatusBadge = 'bg-warning text-dark';
                    }

                    tr.innerHTML = `
                        <td class="fw-bold text-dark">
                            ${d.user.name} 
                            ${d.is_wfh ? '<span class="badge bg-secondary text-white ms-1" style="font-size: 0.6rem; vertical-align: middle;">WFH</span>' : ''}
                        </td>
                        <td>${getPunchInLocationStr(d.movements)}</td>
                        <td class="font-monospace">${d.first_in}</td>
                        <td class="font-monospace">${d.last_out}</td>
                        <td class="fw-bold">${hoursClock(d.hours)}</td>
                        <td>${hoursClock(d.office_hours)}</td>
                        <td>${hoursClock(d.field_hours)}</td>
                        <td>${hoursClock(d.break_time)}</td>
                        <td class="text-danger fw-bold" style="font-size: 0.8rem;">${d.late_by || '-'}</td>
                        <td class="text-break" style="font-size: 0.85rem;">${d.late_reason || '-'}</td>
                        <td><span class="badge ${todayStatusBadge}">${todayStatusVal}</span></td>
                        <td class="text-center">
                            <button class="btn-view-details shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#today-mov-${idx}" aria-expanded="false">
                                <i class="bi bi-chevron-down"></i>
                            </button>
                        </td>`;
                    tbody.appendChild(tr);
                    
                    const trDet = document.createElement('tr');
                    trDet.innerHTML = `<td colspan="13" class="p-0 border-0">
                        <div id="today-mov-${idx}" class="collapse bg-light border-bottom">
                            ${renderMovements(d.movements)}
                        </div>
                    </td>`;
                    tbody.appendChild(trDet);
                });
            } else {
                 tbody.innerHTML = '<tr><td colspan="12" class="text-center py-4 text-muted">No data found for today.</td></tr>';
            }
        },
        error: function(xhr){
            let msg = 'Failed to load report. Please try again.';
            if(xhr.responseJSON && xhr.responseJSON.message) {
                msg = xhr.responseJSON.message;
            }
            tbody.innerHTML = `<tr><td colspan="11" class="text-center py-4 text-danger">${msg}</td></tr>`;
            console.error(xhr.responseText);
        }
    });
}

function getPunchInLocationStr(movements) {
    if(!movements || !movements.length) return '-';
    const first = movements.find(m => (m.type === 'Office' || m.type === 'Field') && m.action === 'In');
    if (!first) return '-';
    
    let str = '';
    if (first.latitude && first.longitude) {
        str += `<a href="https://www.google.com/maps/search/?api=1&query=${first.latitude},${first.longitude}" target="_blank" class="text-decoration-none text-primary" style="font-size:0.8rem;"><i class="bi bi-geo-alt-fill text-danger me-1"></i>${first.latitude}, ${first.longitude}</a>`;
    }
    if (first.place) {
        str += (str ? '<br>' : '') + `<small class="text-muted" style="font-size:0.75rem;">${first.place}</small>`;
    }
    return str || '-';
}
</script>
@endsection
