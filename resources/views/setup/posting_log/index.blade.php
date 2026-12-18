@extends('layouts.app')

@section('title', 'Posting Log')
@section('page_title', 'Posting Log')

@push('styles')
<style>
  .container-fluid { padding: 0.75rem; margin-right: 0; }
  .posting-toolbar {
    width: 100%;
    margin-bottom: 0.85rem;
    padding: 0.85rem 1rem;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    flex-wrap: wrap;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
  }
  .posting-desc {
    flex: 1 1 280px;
    min-width: 0;
  }
  .posting-desc h6 {
    margin: 0;
    font-size: 0.875rem;
    line-height: 1.45;
    color: #475569;
    font-weight: 500;
  }
  .posting-filters {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    flex-shrink: 0;
  }
  .posting-filter-month {
    width: 160px;
    flex-shrink: 0;
  }
  .posting-filter-year {
    width: 115px;
    flex-shrink: 0;
  }
  .posting-filters .nx-auto-select {
    width: 100%;
  }
  .filter-dropdown {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 0.4rem 0.85rem;
    font-size: 0.85rem;
    outline: none;
    color: #111827;
    width: 100%;
  }
  .modern-card { padding: 0; margin-bottom: 0.5rem; }
  .modern-card-body { padding: 0.5rem; }
  .data-table-card {
    border-radius: 12px;
    border: 1px solid #e5e7eb;
    background: #fff;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
    overflow: hidden;
  }
  .data-table-card .modern-card-body { padding: 0; }
  .data-table-card .table-responsive {
    border-radius: 12px;
    border: none;
    box-shadow: none;
    padding: 0 !important;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    background: transparent;
    scrollbar-color: #434AFA #e4e7ec;
  }
  .data-table-card .custom-table {
    border-collapse: separate;
    border-spacing: 0;
    width: 100%;
    font-size: 0.85rem;
    background: transparent;
    table-layout: auto !important;
    min-width: 650px;
    margin-bottom: 0;
  }
  #logTable thead th,
  #logTable tbody td {
    max-width: none !important;
    overflow: visible !important;
    text-overflow: clip !important;
    white-space: nowrap !important;
  }
  .data-table-card .custom-table thead th {
    background: #f8fafc;
    color: #334155;
    font-size: 0.7rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    font-weight: 700;
    padding: 0.75rem 0.85rem;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
    position: sticky;
    top: 0;
    z-index: 5;
    white-space: nowrap;
  }
  .data-table-card .custom-table tbody td {
    font-size: 0.85rem;
    padding: 0.7rem 0.85rem;
    color: #0f172a;
    border-bottom: 1px solid #f1f5f9;
    text-align: left;
    background: transparent;
    white-space: nowrap;
  }
  .data-table-card .custom-table tbody tr {
    transition: background 0.2s ease, box-shadow 0.2s ease;
  }
  .data-table-card .custom-table tbody tr:hover {
    background: #f8faff;
  }
  .badge-modern-danger {
    background: #EF4444;
    color: white;
    padding: 0.35em 0.7em;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.75rem;
    display: inline-block;
  }
  .badge-modern-warning {
    background: #F59E0B;
    color: white;
    padding: 0.35em 0.7em;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.75rem;
    display: inline-block;
  }
  @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
  .spin { animation: spin 1s linear infinite; }

  @media (max-width: 768px) {
    .container-fluid { padding: 0.5rem; }
    .posting-toolbar {
      flex-direction: column;
      align-items: stretch;
      padding: 0.75rem;
      gap: 0.75rem;
    }
    .posting-desc {
      flex: none;
      width: 100%;
    }
    .posting-desc h6 {
      font-size: 0.82rem;
    }
    .posting-filters {
      width: 100%;
      gap: 0.5rem;
    }
    .posting-filter-month,
    .posting-filter-year {
      flex: 1 1 0;
      width: auto;
      min-width: 0;
    }
    .data-table-card .table-responsive {
      padding: 0 !important;
    }
    .data-table-card .custom-table thead th,
    .data-table-card .custom-table tbody td {
      padding: 0.6rem 0.65rem;
      font-size: 0.8rem;
    }
  }
</style>
@endpush

@section('content')
<div class="container-fluid px-2">
  <div class="posting-toolbar">
    <div class="posting-desc">
      <h6>Review attendance records pending approval or locking that are blocking the Monthly Attendance Review generation.</h6>
    </div>

    @php
      $months = [1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December'];
      $years = range(date('Y') - 5, date('Y') + 1);
    @endphp
    <div class="posting-filters">
      <div class="posting-filter-month">
        <select id="filterMonth" class="filter-dropdown">
          @foreach($months as $num => $name)
            <option value="{{ $num }}" {{ date('n') == $num ? 'selected' : '' }}>{{ $name }}</option>
          @endforeach
        </select>
      </div>
      <div class="posting-filter-year">
        <select id="filterYear" class="filter-dropdown">
          @foreach($years as $yr)
            <option value="{{ $yr }}" {{ date('Y') == $yr ? 'selected' : '' }}>{{ $yr }}</option>
          @endforeach
        </select>
      </div>
    </div>
  </div>

  <div class="modern-card data-table-card">
    <div class="modern-card-body">
      <div class="table-responsive">
        <table class="table custom-table" id="logTable">
          <thead>
            <tr>
              <th>Date</th>
              <th>Employee Code</th>
              <th>Employee Name</th>
              <th>Reason (Blocking Sync)</th>
            </tr>
          </thead>
          <tbody>
            <!-- Data will be loaded here via AJAX -->
            <tr>
              <td colspan="4" class="text-center py-4"><i class="bi bi-arrow-repeat spin d-inline-block"></i> Loading data...</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
  function loadLog() {
    const month = $('#filterMonth').val();
    const year = $('#filterYear').val();
    const tbody = $('#logTable tbody');
    
    tbody.html('<tr><td colspan="4" class="text-center py-4 text-muted"><i class="bi bi-arrow-repeat spin d-inline-block me-2"></i> Loading data...</td></tr>');
    
    $.ajax({
      url: "{{ route('posting-log.fetch') }}",
      type: 'POST',
      data: { month: month, year: year },
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
      success: function(res) {
        if (res.success && res.data.length > 0) {
          let html = '';
          res.data.forEach(function(item) {
            let reasonBadge = '';
            if (item.reason.includes('Not Approved') && item.reason.includes('Not Locked')) {
                reasonBadge = '<span class="badge-modern-danger">Not Approved & Not Locked</span>';
            } else if (item.reason.includes('Not Approved')) {
                reasonBadge = '<span class="badge-modern-danger">Not Approved</span>';
            } else if (item.reason.includes('Not Locked')) {
                reasonBadge = '<span class="badge-modern-warning">Not Locked</span>';
            }

            html += `<tr>
              <td><i class="bi bi-calendar-event me-2 text-muted"></i> ${item.date}</td>
              <td class="fw-semibold">${item.employee_code}</td>
              <td>${item.employee_name}</td>
              <td>${reasonBadge}</td>
            </tr>`;
          });
          tbody.html(html);
        } else {
          tbody.html(`<tr>
            <td colspan="4" class="text-center py-5">
              <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
              <p class="mt-2 mb-0 fw-semibold">All Clear!</p>
              <p class="text-muted small">No pending approvals or unlocked records found for this month.</p>
            </td>
          </tr>`);
        }
      },
      error: function() {
        tbody.html('<tr><td colspan="4" class="text-center py-4 text-danger"><i class="bi bi-exclamation-triangle me-2"></i> Failed to load data.</td></tr>');
      }
    });
  }

  $('#filterMonth, #filterYear').on('change', function() {
    loadLog();
  });

  loadLog();
});
</script>
@endpush
