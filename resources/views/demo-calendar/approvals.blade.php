@extends('layouts.app')

@section('title', 'Demo Reschedule Approvals')
@section('page_title', 'Demo Reschedule Approvals')

@section('content')
<div class="container-fluid px-2">
    <div class="card border-0 shadow-sm" style="border-radius:12px;">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid #f1f5f9;">
            <strong style="font-size:15px;">Demo Reschedule Requests</strong>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size:13px;">
                    <thead class="table-light">
                        <tr>
                            <th>Demo Resource</th>
                            <th>Title</th>
                            <th>Old Date / Slot</th>
                            <th>New Date / Slot</th>
                            <th>Reason</th>
                            <th>Requested By</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="reschedulesTableBody">
                        <tr><td colspan="8" class="text-center py-4 text-muted">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Reject Reschedule Modal -->
<div class="modal fade" id="rejectRescheduleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" style="font-size:15px;font-weight:700;">Reject Reschedule Request</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="rejectRescheduleForm">
                <input type="hidden" id="reject_resched_id">
                <div class="modal-body">
                    <label class="form-label fw-semibold" style="font-size:13px;">Rejection Reason <span class="text-danger">*</span></label>
                    <textarea class="form-control form-control-sm" id="reject_resched_reason" rows="3" required placeholder="Enter reason for rejecting this reschedule request..."></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-sm btn-danger">Confirm Reject</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function() {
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
        $('#reject_resched_id').val(id);
        $('#reject_resched_reason').val('');
        $('#rejectRescheduleModal').modal('show');
    };

    $('#rejectRescheduleForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#reject_resched_id').val();
        const reason = $('#reject_resched_reason').val().trim();
        if (!reason) {
            alert('Rejection reason is required.');
            return;
        }
        $.post(`/demo-calendar/reschedule-requests/${id}/reject`, {
            _token: '{{ csrf_token() }}',
            rejection_reason: reason
        }, function(res) {
            $('#rejectRescheduleModal').modal('hide');
            alert(res.message);
            loadRescheduleRequests();
        });
    });

    loadRescheduleRequests();
});
</script>
@endpush
