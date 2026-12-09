<!-- Modern Remarks Modal (Nexora / Hostinger UI) -->
<div class="modal fade remarks-glass-modal" id="remarksModal" tabindex="-1" aria-labelledby="remarksModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header remarks-modal-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="remarks-header-icon">
                        <i class="bi bi-chat-left-text"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold m-0" id="remarksModalLabel">Lead Details &amp; Follow-up History</h5>
                        <p class="remarks-header-subtitle m-0">View detailed lead overview and chronology of interactions</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Body -->
            <div class="modal-body remarks-modal-body">
                <!-- Lead Summary Card -->
                <div class="card remarks-card mb-3">
                    <div class="card-header remarks-card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <span class="remarks-card-title">
                            <i class="bi bi-info-circle text-primary"></i> Lead Overview
                        </span>
                        <div class="d-flex align-items-center gap-2 remarks-followup-meta">
                            <span>Next Follow-up:</span>
                            <span id="modalNextFollowUp" class="remarks-followup-pill">-</span>
                        </div>
                    </div>
                    <div class="card-body remarks-card-body">
                        <div class="row g-3 align-items-start">
                            <!-- Left Info -->
                            <div class="col-md-7">
                                <h5 class="fw-bold mb-1 text-dark" id="modalLeadName" style="font-size: 16px;">-</h5>
                                <div class="text-muted small mb-2" id="modalBusiness">-</div>

                                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                    <span class="badge remarks-pill-product" id="modalProduct">-</span>
                                    <span class="badge remarks-pill-status" id="modalStatus">-</span>
                                </div>

                                <div class="remarks-contact-strip">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-telephone text-primary"></i>
                                        <span id="modalContactNumber" class="text-dark fw-semibold">-</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-envelope text-primary"></i>
                                        <span id="modalEmail" class="text-dark fw-medium text-break">-</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Info -->
                            <div class="col-md-5 remarks-divider-col">
                                <div class="remarks-meta-list">
                                    <div class="remarks-meta-row">
                                        <span><i class="bi bi-person me-1"></i> Contact:</span>
                                        <span id="modalContactPerson" class="text-dark fw-semibold">-</span>
                                    </div>
                                    <div class="remarks-meta-row">
                                        <span><i class="bi bi-person-badge text-primary me-1"></i> Owner:</span>
                                        <span id="modalOwner" class="text-dark fw-semibold">-</span>
                                    </div>
                                    <div class="remarks-meta-row">
                                        <span><i class="bi bi-person-check text-success me-1"></i> Assigned By:</span>
                                        <span id="modalCreatedBy" class="text-dark fw-semibold">-</span>
                                    </div>
                                    <div class="remarks-meta-row">
                                        <span><i class="bi bi-geo-alt text-danger me-1"></i> Location:</span>
                                        <span class="text-dark fw-semibold"><span id="modalCity">-</span>, <span id="modalState">-</span></span>
                                    </div>
                                    <div class="remarks-meta-row remarks-meta-ticket">
                                        <span><i class="bi bi-currency-rupee text-success me-1"></i> Ticket Value:</span>
                                        <span id="modalTicketValue" class="text-dark fw-bold">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Remarks History Card -->
                <div class="card remarks-card">
                    <div class="card-header remarks-card-header d-flex align-items-center justify-content-between">
                        <span class="remarks-card-title">
                            <i class="bi bi-clock-history text-primary"></i> Follow-up Remarks Timeline
                        </span>
                    </div>
                    <div class="card-body remarks-card-body">
                        <div id="remarksList" class="remarks-timeline-modern">
                            <!-- Injected remarks -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="modal-footer remarks-modal-footer">
                <button type="button" class="btn btn-sm remarks-close-btn" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
#remarksModal .modal-content {
    border-radius: 18px !important;
    border: 1px solid #DCE3F2 !important;
    box-shadow: 0 24px 60px -15px rgba(15, 23, 42, 0.28) !important;
    background: #FFFFFF !important;
    overflow: hidden;
    font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;
}
#remarksModal .remarks-modal-header {
    padding: 14px 20px !important;
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important;
    border-bottom: none !important;
}
#remarksModal .remarks-header-icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.2);
    color: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}
#remarksModal .modal-title {
    font-size: 15.5px;
    color: #FFFFFF !important;
    line-height: 1.25;
}
#remarksModal .remarks-header-subtitle {
    font-size: 11.5px;
    color: rgba(255, 255, 255, 0.85) !important;
}
#remarksModal .remarks-modal-header .btn-close {
    filter: brightness(0) invert(1) !important;
    opacity: 0.9;
    font-size: 12px;
}
#remarksModal .remarks-modal-body {
    background: #F8FAFD !important;
    padding: 18px 20px !important;
}
#remarksModal .remarks-card {
    padding: 0 !important;
    border-radius: 14px !important;
    border: 1px solid #DCE3F2 !important;
    background: #FFFFFF !important;
    box-shadow: 0 2px 8px rgba(29, 30, 32, 0.04) !important;
    overflow: hidden;
}
#remarksModal .remarks-card-header {
    padding: 11px 16px !important;
    background: #FFFFFF !important;
    border-bottom: 1px solid #EBF1FA !important;
}
#remarksModal .remarks-card-title {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 700;
    color: #1D1E20;
}
#remarksModal .remarks-followup-meta {
    font-size: 11.5px;
    color: #6D7081;
}
#remarksModal .remarks-followup-pill {
    display: inline-flex;
    align-items: center;
    padding: 2px 9px;
    border-radius: 999px;
    background: #FEF3C7;
    color: #B45309 !important;
    font-weight: 700;
    font-size: 11.5px;
}
#remarksModal .remarks-card-body {
    padding: 15px 16px !important;
}
#remarksModal .remarks-pill-product {
    background: #EEF2FF;
    color: #4338CA;
    font-weight: 600;
    font-size: 11px;
    padding: 4px 9px;
    border-radius: 999px;
}
#remarksModal .remarks-pill-status {
    background: #ECFDF5;
    color: #065F46;
    font-weight: 600;
    font-size: 11px;
    padding: 4px 9px;
    border-radius: 999px;
}
#remarksModal .remarks-contact-strip {
    display: flex;
    flex-wrap: wrap;
    gap: 8px 18px;
    font-size: 12.5px;
    color: #525563;
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid #EBF1FA;
}
@media (min-width: 768px) {
    #remarksModal .remarks-divider-col {
        border-left: 1px solid #EBF1FA;
        padding-left: 16px;
    }
}
#remarksModal .remarks-meta-list {
    display: flex;
    flex-direction: column;
    gap: 7px;
    font-size: 12.5px;
    color: #6D7081;
}
#remarksModal .remarks-meta-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}
#remarksModal .remarks-meta-ticket {
    padding-top: 7px;
    margin-top: 2px;
    border-top: 1px solid #EBF1FA;
}
#remarksModal .remarks-modal-footer {
    padding: 12px 20px !important;
    background: #FFFFFF !important;
    border-top: 1px solid #EBF1FA !important;
}
#remarksModal .remarks-close-btn {
    border: 1px solid #DCE3F2 !important;
    background: #FFFFFF !important;
    color: #1D1E20 !important;
    border-radius: 10px;
    font-size: 12.5px;
    font-weight: 600;
    padding: 6px 16px;
}
#remarksModal .remarks-close-btn:hover {
    background: #F1F5FC !important;
    border-color: #CAD7F2 !important;
}
.remarks-timeline-modern {
    max-height: 360px;
    overflow-y: auto;
    padding: 4px 6px 4px 14px;
}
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
    padding-left: 22px;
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
    box-shadow: 0 0 0 2px rgba(29, 116, 249, 0.22);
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
    margin-bottom: 5px;
}
.remarks-timeline-modern .timeline-content-bubble {
    background: #F8FAFD;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    padding: 9px 12px;
    font-size: 12.5px;
    color: #1E293B;
    line-height: 1.5;
}
</style>

<script>
window.showRemarksModal = function (salesRecordId) {

    $('#remarksList').html('<div class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div> Loading details...</div>');
    $('#remarksModal').modal('show');

    $.ajax({
        url: '{{ route("team-analytics.remarks") }}',
        type: 'GET',
        data: { sales_record_id: salesRecordId },

        success: function (response) {

            $('#modalLeadName').text(response.sales_record.leads_name || '-');
            $('#modalContactPerson').text(response.sales_record.contact_person || '-');
            $('#modalContactNumber').text(response.sales_record.contact_number || '-');
            $('#modalEmail').text(response.sales_record.email || '-');
            $('#modalState').text(response.sales_record.state_name || '-');
            $('#modalCity').text(response.sales_record.city_name || '-');
            $('#modalProduct').text(response.sales_record.product_name || '-');
            $('#modalBusiness').text(response.sales_record.business_name || '-');
            $('#modalStatus').text(response.sales_record.status_name || '-');
            $('#modalTicketValue').text(response.sales_record.ticket_value || '-');
            $('#modalNextFollowUp').text(response.sales_record.next_follow_up_date || '-');
            $('#modalOwner').text(response.sales_record.owner_name || '-');
            $('#modalCreatedBy').text(response.sales_record.created_by_name || '-');

            let remarksHtml = '';

            if (response.remarks && response.remarks.length > 0) {
                response.remarks.forEach(function (remark) {
                    remarksHtml += `
                        <div class="timeline-item">
                            <div class="timeline-date-badge">
                                <i class="bi bi-calendar3"></i> ${remark.date || '-'}
                            </div>
                            <div class="timeline-content-bubble">${remark.remark || '-'}</div>
                        </div>
                    `;
                });
            } else {
                remarksHtml = '<div class="text-center py-4 text-muted small"><i class="bi bi-chat-square-dots me-1"></i> No follow-up remarks recorded yet.</div>';
            }

            $('#remarksList').html(remarksHtml);
        },

        error: function () {
            $('#remarksList').html('<div class="text-danger text-center py-3 small">Failed to load remarks details.</div>');
        }
    });
};
</script>

