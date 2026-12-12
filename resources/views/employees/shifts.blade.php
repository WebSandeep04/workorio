@extends('layouts.app')

@section('title', 'Manage Employee Shifts')
@section('page_title', 'Manage Shifts')

@push('styles')
<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/select/1.3.4/css/select.bootstrap5.min.css" rel="stylesheet">
<style>
    .card { box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); border: none; margin-bottom: 1rem; }
    .card-header { background-color: #f8f9fa; border-bottom: 1px solid #eee; font-weight: 600; }
    .history-timeline { position: relative; padding: 20px 0; }
    .timeline-item { padding-left: 30px; position: relative; margin-bottom: 20px; }
    .timeline-item::before { content: ''; position: absolute; left: 0; top: 5px; width: 12px; height: 12px; border-radius: 50%; background: #0d6efd; z-index: 2; }
    .timeline-item::after { content: ''; position: absolute; left: 5px; top: 10px; width: 2px; height: calc(100% + 15px); background: #dee2e6; z-index: 1; }
    .timeline-item:last-child::after { display: none; }
    .timeline-date { font-weight: bold; color: #495057; font-size: 0.9rem; margin-bottom: 2px; }
    .timeline-content { background: #f8f9fa; padding: 10px; border-radius: 6px; border: 1px solid #e9ecef; }
    .shift-btn {
        background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important;
        border: none !important;
        color: #fff !important;
        border-radius: 8px;
        transition: opacity 0.2s ease, transform 0.15s ease;
    }
    .shift-btn:hover {
        opacity: 0.92;
        color: #fff !important;
    }
    table.dataTable thead th.sorting,
    table.dataTable thead th.sorting_asc,
    table.dataTable thead th.sorting_desc {
        padding-right: 26px !important;
        vertical-align: middle;
    }
    table.dataTable thead th.sorting::before,
    table.dataTable thead th.sorting::after,
    table.dataTable thead th.sorting_asc::before,
    table.dataTable thead th.sorting_asc::after,
    table.dataTable thead th.sorting_desc::before,
    table.dataTable thead th.sorting_desc::after {
        display: none !important;
        content: none !important;
    }
    table.dataTable thead th.sorting {
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='%2394a3b8' viewBox='0 0 16 16'%3E%3Cpath fill-rule='evenodd' d='M11.5 15a.5.5 0 0 0 .5-.5V2.707l3.146 3.147a.5.5 0 0 0 .708-.708l-4-4a.5.5 0 0 0-.708 0l-4 4a.5.5 0 1 0 .708.708L11 2.707V14.5a.5.5 0 0 0 .5.5zm-7-14a.5.5 0 0 1 .5.5v11.793l3.146-3.147a.5.5 0 0 1 .708.708l-4 4a.5.5 0 0 1-.708 0l-4-4a.5.5 0 0 1 .708-.708L4 13.293V1.5a.5.5 0 0 1 .5-.5z'/%3E%3C/svg%3E") no-repeat right 10px center !important;
    }
    table.dataTable thead th.sorting_asc {
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='%234f46e5' viewBox='0 0 16 16'%3E%3Cpath fill-rule='evenodd' d='M8 15a.5.5 0 0 0 .5-.5V2.707l3.146 3.147a.5.5 0 0 0 .708-.708l-4-4a.5.5 0 0 0-.708 0l-4 4a.5.5 0 1 0 .708.708L7.5 2.707V14.5a.5.5 0 0 0 .5.5z'/%3E%3C/svg%3E") no-repeat right 10px center !important;
    }
    table.dataTable thead th.sorting_desc {
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='%234f46e5' viewBox='0 0 16 16'%3E%3Cpath fill-rule='evenodd' d='M8 1a.5.5 0 0 1 .5.5v11.793l3.146-3.147a.5.5 0 0 1 .708.708l-4 4a.5.5 0 0 1-.708 0l-4-4a.5.5 0 0 1 .708-.708L7.5 13.293V1.5A.5.5 0 0 1 8 1z'/%3E%3C/svg%3E") no-repeat right 10px center !important;
    }
</style>
@endpush

@section('content')
<div class="container-fluid p-3">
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
