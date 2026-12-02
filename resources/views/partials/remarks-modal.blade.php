<!-- Modern Remarks Modal (Frosted Glassmorphism) -->
<div class="modal fade lms-glass-modal" id="remarksModal" tabindex="-1" aria-labelledby="remarksModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 18px; border: 1px solid rgba(226, 232, 240, 0.9); box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.28); background: rgba(255, 255, 255, 0.97); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px); overflow: hidden; font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;">
            
            <!-- Header with soft brand accent -->
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, rgba(29, 116, 249, 0.05) 0%, rgba(168, 17, 247, 0.05) 100%); border-bottom: 1px solid #E2E8F0;">
                <div class="d-flex align-items-center gap-2">
                    <div style="width: 32px; height: 32px; border-radius: 9px; background: linear-gradient(135deg, #1D74F9, #A811F7); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 15px;">
                        <i class="bi bi-chat-left-text"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold m-0" id="remarksModalLabel" style="font-size: 16px; color: #0F172A;">Lead Details & Follow-up History</h5>
                        <p class="m-0 text-muted" style="font-size: 11.5px;">View detailed lead overview and chronology of interactions</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 12px;"></button>
            </div>

            <!-- Body -->
            <div class="modal-body p-4" style="background: #F8FAFC;">
                <!-- Lead Summary Card -->
                <div class="card mb-3 border-0 shadow-sm" style="border-radius: 12px; border: 1px solid #E2E8F0 !important; background: #FFFFFF; overflow: hidden;">
                    <div class="card-header py-2.5 px-3 bg-white d-flex align-items-center justify-content-between" style="border-bottom: 1px solid #EDF2F7;">
                        <span class="fw-bold" style="font-size: 13px; color: #1E293B;">
                            <i class="bi bi-info-circle me-1 text-primary"></i> Lead Overview
                        </span>
                        <div class="d-flex align-items-center gap-1.5" style="font-size: 11.5px; color: #64748B;">
                            <span>Next Follow-up:</span>
                            <span id="modalNextFollowUp" class="fw-bold text-dark px-2 py-0.5 rounded" style="background: #FEF3C7; color: #92400E !important;">-</span>
                        </div>
                    </div>
                    <div class="card-body p-3">
                        <div class="row g-3">
                            <!-- Left Info -->
                            <div class="col-md-7">
                                <h5 class="fw-bold mb-1 text-dark" id="modalLeadName" style="font-size: 16px;">-</h5>
                                <div class="text-muted small mb-2" id="modalBusiness">-</div>
                                
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                    <span class="badge" id="modalProduct" style="background: #EEF2FF; color: #4338CA; font-weight: 600; font-size: 11px; padding: 4px 8px; border-radius: 6px;">-</span>
                                    <span class="badge" id="modalStatus" style="background: #ECFDF5; color: #065F46; font-weight: 600; font-size: 11px; padding: 4px 8px; border-radius: 6px;">-</span>
                                </div>

                                <div class="small d-flex flex-wrap gap-3 text-secondary mt-2 pt-2 border-top">
                                    <div class="d-flex align-items-center gap-1">
                                        <i class="bi bi-telephone text-primary"></i>
                                        <span id="modalContactNumber" class="text-dark fw-medium">-</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-1">
                                        <i class="bi bi-envelope text-primary"></i>
                                        <span id="modalEmail" class="text-dark fw-medium">-</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Info -->
                            <div class="col-md-5 border-start-md ps-md-3">
                                <div class="d-flex flex-column gap-1.5 small text-secondary">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span><i class="bi bi-person me-1"></i> Contact:</span>
                                        <span id="modalContactPerson" class="text-dark fw-semibold">-</span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span><i class="bi bi-person-badge text-primary me-1"></i> Owner:</span>
                                        <span id="modalOwner" class="text-dark fw-semibold">-</span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span><i class="bi bi-person-check text-success me-1"></i> Assigned By:</span>
                                        <span id="modalCreatedBy" class="text-dark fw-semibold">-</span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span><i class="bi bi-geo-alt text-danger me-1"></i> Location:</span>
                                        <span class="text-dark fw-semibold"><span id="modalCity">-</span>, <span id="modalState">-</span></span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between pt-1 border-top">
                                        <span><i class="bi bi-currency-rupee text-success me-1"></i> Ticket Value:</span>
                                        <span id="modalTicketValue" class="text-dark fw-bold">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Remarks History Card -->
                <div class="card border-0 shadow-sm" style="border-radius: 12px; border: 1px solid #E2E8F0 !important; background: #FFFFFF;">
                    <div class="card-header py-2.5 px-3 bg-white d-flex align-items-center justify-content-between" style="border-bottom: 1px solid #EDF2F7;">
                        <span class="fw-bold" style="font-size: 13px; color: #1E293B;">
                            <i class="bi bi-clock-history me-1 text-primary"></i> Follow-up Remarks Timeline
                        </span>
                    </div>
                    <div class="card-body p-3">
                        <div id="remarksList" class="remarks-timeline-modern" style="max-height: 380px; overflow-y: auto; padding-right: 4px;">
                            <!-- Injected remarks -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="modal-footer py-2 px-4 bg-white" style="border-top: 1px solid #E2E8F0;">
                <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal" style="border-radius: 8px; font-size: 12px; font-weight: 600;">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
.remarks-timeline-modern::-webkit-scrollbar {
    width: 6px;
}
.remarks-timeline-modern::-webkit-scrollbar-track {
    background: #F1F5F9;
    border-radius: 4px;
}
.remarks-timeline-modern::-webkit-scrollbar-thumb {
    background: #CBD5E1;
    border-radius: 4px;
}
.remarks-timeline-modern .timeline-item {
    position: relative;
    padding-left: 24px;
    padding-bottom: 16px;
    border-left: 2px solid #E2E8F0;
}
.remarks-timeline-modern .timeline-item:last-child {
    border-left-color: transparent;
    padding-bottom: 0;
}
.remarks-timeline-modern .timeline-item::before {
    content: '';
    position: absolute;
    left: -6px;
    top: 4px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #1D74F9;
    border: 2px solid #FFFFFF;
    box-shadow: 0 0 0 2px rgba(29, 116, 249, 0.2);
}
.remarks-timeline-modern .timeline-date-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 11px;
    font-weight: 600;
    color: #1D74F9;
    background: #EFF6FF;
    padding: 2px 8px;
    border-radius: 6px;
    margin-bottom: 4px;
}
.remarks-timeline-modern .timeline-content-bubble {
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    padding: 8px 12px;
    font-size: 12.5px;
    color: #1E293B;
    line-height: 1.5;
}
</style>

<script>
window.showRemarksModal = function (salesRecordId) {
    if (!salesRecordId) return;

    $('#remarksList').html('<div class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div> Loading details...</div>');
    $('#remarksModal').modal('show');

    // Prefer team-analytics route or fallback to calling.remarks
    const url = '{{ route("team-analytics.remarks") }}';

    $.ajax({
        url: url,
        type: 'GET',
        data: { sales_record_id: salesRecordId },
        success: function (response) {
            const r = response.sales_record || {};
            $('#modalLeadName').text(r.leads_name || '-');
            $('#modalContactPerson').text(r.contact_person || '-');
            $('#modalContactNumber').text(r.contact_number || '-');
            $('#modalEmail').text(r.email || '-');
            $('#modalState').text(r.state_name || '-');
            $('#modalCity').text(r.city_name || '-');
            $('#modalProduct').text(r.product_name || '-');
            $('#modalBusiness').text(r.business_name || '-');
            $('#modalStatus').text(r.status_name || '-');
            $('#modalTicketValue').text(r.ticket_value || '-');
            $('#modalNextFollowUp').text(r.next_follow_up_date || '-');
            $('#modalOwner').text(r.owner_name || '-');
            $('#modalCreatedBy').text(r.created_by_name || '-');

            let remarksHtml = '';
            const remarks = response.remarks || [];
            if (remarks.length > 0) {
                remarksHtml = '<div class="remarks-timeline-wrap">';
                remarks.forEach(function (remark) {
                    remarksHtml += `
                        <div class="timeline-item">
                            <div class="timeline-date-badge">
                                <i class="bi bi-calendar3"></i> ${remark.created_at || remark.date || 'Recent'}
                            </div>
                            <div class="timeline-content-bubble">
                                ${remark.remark || '-'}
                            </div>
                        </div>
                    `;
                });
                remarksHtml += '</div>';
            } else {
                remarksHtml = '<div class="text-center py-4 text-muted small"><i class="bi bi-chat-square-dots me-1"></i> No follow-up remarks recorded yet.</div>';
            }

            $('#remarksList').html(remarksHtml);
        },
        error: function () {
            // Try fallback route calling.remarks
            $.ajax({
                url: '{{ route("calling.remarks") }}',
                type: 'GET',
                data: { sales_record_id: salesRecordId },
                success: function (response) {
                    const r = response.sales_record || {};
                    $('#modalLeadName').text(r.leads_name || '-');
                    $('#modalContactPerson').text(r.contact_person || '-');
                    $('#modalContactNumber').text(r.contact_number || '-');
                    $('#modalEmail').text(r.email || '-');
                    $('#modalState').text(r.state_name || '-');
                    $('#modalCity').text(r.city_name || '-');
                    $('#modalProduct').text(r.product_name || '-');
                    $('#modalBusiness').text(r.business_name || '-');
                    $('#modalStatus').text(r.status_name || '-');
                    $('#modalTicketValue').text(r.ticket_value || '-');
                    $('#modalNextFollowUp').text(r.next_follow_up_date || '-');
                    $('#modalOwner').text(r.owner_name || '-');
                    $('#modalCreatedBy').text(r.created_by_name || '-');

                    let remarksHtml = '';
                    const remarks = response.remarks || [];
                    if (remarks.length > 0) {
                        remarksHtml = '<div class="remarks-timeline-wrap">';
                        remarks.forEach(function (remark) {
                            remarksHtml += `
                                <div class="timeline-item">
                                    <div class="timeline-date-badge">
                                        <i class="bi bi-calendar3"></i> ${remark.created_at || remark.date || 'Recent'}
                                    </div>
                                    <div class="timeline-content-bubble">
                                        ${remark.remark || '-'}
                                    </div>
                                </div>
                            `;
                        });
                        remarksHtml += '</div>';
                    } else {
                        remarksHtml = '<div class="text-center py-4 text-muted small"><i class="bi bi-chat-square-dots me-1"></i> No follow-up remarks recorded yet.</div>';
                    }
                    $('#remarksList').html(remarksHtml);
                },
                error: function () {
                    $('#remarksList').html('<div class="text-danger text-center py-3 small">Failed to load remarks details.</div>');
                }
            });
        }
    });
};
</script>
