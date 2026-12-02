@extends('layouts.app')

@section('title', 'Manage Employee Shifts')
@section('page_title', 'Manage Shifts')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/select/1.3.4/css/select.bootstrap5.min.css" rel="stylesheet">
<style>
    .emp-workspace-wrap {
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      color: #0F172A;
    }
    .card { box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04); border: 1px solid #E2E8F0; border-radius: 12px; margin-bottom: 1rem; }
    .card-header { background-color: #F8FAFC; border-bottom: 1px solid #E2E8F0; font-weight: 700; color: #0F172A; font-size: 14px; padding: 12px 18px; }
    .history-timeline { position: relative; padding: 20px 0; }
    .timeline-item { padding-left: 30px; position: relative; margin-bottom: 20px; }
    .timeline-item::before { content: ''; position: absolute; left: 0; top: 5px; width: 12px; height: 12px; border-radius: 50%; background: #1D74F9; z-index: 2; }
    .timeline-item::after { content: ''; position: absolute; left: 5px; top: 10px; width: 2px; height: calc(100% + 15px); background: #E2E8F0; z-index: 1; }
    .timeline-item:last-child::after { display: none; }
    .timeline-date { font-weight: 700; color: #475569; font-size: 0.85rem; margin-bottom: 2px; }
    .timeline-content { background: #F8FAFC; padding: 10px 12px; border-radius: 8px; border: 1px solid #E2E8F0; }
    .shift-btn {
      background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
      border: none;
      border-radius: 8px;
      font-weight: 700;
      box-shadow: 0 4px 12px rgba(29, 116, 249, 0.25);
      color: #FFFFFF;
    }
    .shift-btn:hover {
      background: linear-gradient(135deg, #1765DB 0%, #900ED4 100%);
      color: #FFFFFF;
    }
</style>
@endpush

@section('content')
<div class="container-fluid emp-workspace-wrap p-0">

  <!-- Workspace Breadcrumb & Header -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / Workforce</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #64748B; font-size: 12px; font-weight: 600;">Manage Shifts</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Manage</span>
        <span>Employee Shifts</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Bulk assign shifts and inspect historical shift transitions.</p>
    </div>

    <div class="d-flex align-items-center gap-2">
      <div class="lms-ws-tabs">
        <a href="{{ route('employees.index') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-person-lines-fill"></i>
          <span>Employees</span>
        </a>
        <a href="{{ route('employee-shifts.index') }}" class="lms-ws-tab active" style="text-decoration: none;">
          <i class="bi bi-clock-history"></i>
          <span>Manage Shifts</span>
        </a>
        <a href="{{ route('employees.approvals') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-check2-circle"></i>
          <span>Approvals</span>
        </a>
      </div>
    </div>
  </div>
    <!-- Assignment Panel -->
    <div class="card mb-4">
        <div class="card-header">Assign Shifts</div>
        <div class="card-body">
            <form id="assignShiftForm">
                @csrf
                <div class="row align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Selected Employees</label>
                        <input type="text" class="form-control bg-light" id="selectedEmployeesText" readonly placeholder="No employees selected">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">New Shift <span class="text-danger">*</span></label>
                        <select id="new_shift_id" name="shift_id" class="form-select" required>
                            <option value="">Select Shift</option>
                            @foreach($shifts as $shift)
                                <option value="{{ $shift->id }}">{{ $shift->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Effective Date <span class="text-danger">*</span></label>
                        <input type="date" id="shift_effective_date" name="shift_effective_date" class="form-control" min="{{ \Carbon\Carbon::today()->format('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary shift-btn w-100" id="btnAssign">Apply Shift</button>
                    </div>
                </div>
                <small class="text-muted mt-2 d-block">Check the boxes in the table below to select employees for bulk assignment.</small>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card">
        <div class="card-header">Employee Roster</div>
        <div class="card-body">
            <table id="employeesTable" class="table table-striped table-bordered w-100 align-middle">
                <thead>
                    <tr>
                        <th style="width: 30px;"><input type="checkbox" id="selectAll"></th>
                        <th>Emp Code</th>
                        <th>Name</th>
                        <th>Current Shift</th>
                        <th style="width: 100px;" >Actions</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>


@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/select/1.3.4/js/dataTables.select.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Default to today
    $('#shift_effective_date').val(new Date().toISOString().split('T')[0]);

    // Initialize DataTable
    var table = $('#employeesTable').DataTable({
        ajax: {
            url: "{{ route('employee-shifts.list') }}",
            dataSrc: ""
        },
        columns: [
            { 
                data: null,
                defaultContent: '',
                orderable: false,
                className: 'select-checkbox',
                render: function() { return ''; }
            },
            { data: 'employee_code' },
            { data: 'name' },
            { data: 'current_shift', render: function(data) {
                return `<span class="badge bg-secondary">${data}</span>`;
            }},
            {
                data: 'id',
                orderable: false,
                render: function(data, type, row) {
                    return `<button class="btn btn-sm btn-info text-white view-history-btn shift-btn" data-id="${data}" data-name="${row.name}" title="View Shift History"><i class="fas fa-history"></i> History</button>`;
                }
            }
        ],
        select: {
            style: 'multi',
            selector: 'td:first-child'
        },
        order: [[2, 'asc']]
    });

    // Update selection text
    table.on('select deselect', function () {
        var count = table.rows({ selected: true }).count();
        if (count === 0) {
            $('#selectedEmployeesText').val('No employees selected');
        } else if (count === 1) {
            var rowData = table.rows({ selected: true }).data()[0];
            $('#selectedEmployeesText').val(rowData.name);
        } else {
            $('#selectedEmployeesText').val(count + ' employees selected');
        }
    });

    // Select All
    $('#selectAll').on('click', function() {
        if(this.checked){
            table.rows({search:'applied'}).select();
        } else {
            table.rows({search:'applied'}).deselect();
        }
    });

    // Assign Shifts Form Submit
    $('#assignShiftForm').on('submit', function(e) {
        e.preventDefault();
        var selectedRows = table.rows({ selected: true }).data();
        if (selectedRows.length === 0) {
            Swal.fire('Error', 'Please select at least one employee.', 'error');
            return;
        }

        var employeeIds = [];
        for (var i = 0; i < selectedRows.length; i++) {
            employeeIds.push(selectedRows[i].id);
        }

        var shiftId = $('#new_shift_id').val();
        var effectiveDate = $('#shift_effective_date').val();
        var btn = $('#btnAssign');

        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

        $.ajax({
            url: "{{ route('employee-shifts.assign') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                employee_ids: employeeIds,
                shift_id: shiftId,
                shift_effective_date: effectiveDate
            },
            success: function(res) {
                Swal.fire('Success', res.message, 'success');
                table.ajax.reload();
                table.rows().deselect();
                btn.prop('disabled', false).text('Apply Shift');
            },
            error: function(xhr) {
                Swal.fire('Error', 'Failed to assign shifts.', 'error');
                btn.prop('disabled', false).text('Apply Shift');
            }
        });
    });

    // View History
    $('#employeesTable tbody').on('click', '.view-history-btn', function(e) {
        e.stopPropagation(); // prevent row selection
        var empId = $(this).data('id');
        window.location.href = "/employee-shifts/" + empId + "/history";
    });
});
</script>
@endpush
