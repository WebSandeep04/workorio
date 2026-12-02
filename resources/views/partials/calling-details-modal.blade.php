<!-- Modern Calling Details and Remarks Modal (Frosted Glassmorphism) -->
<div class="modal fade lms-glass-modal" id="callingDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 18px; border: 1px solid rgba(226, 232, 240, 0.9); box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.28); background: rgba(255, 255, 255, 0.97); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px); overflow: hidden; font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;">
            
            <!-- Header -->
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, rgba(29, 116, 249, 0.05) 0%, rgba(168, 17, 247, 0.05) 100%); border-bottom: 1px solid #E2E8F0;">
                <div class="d-flex align-items-center gap-2">
                    <div style="width: 32px; height: 32px; border-radius: 9px; background: linear-gradient(135deg, #1D74F9, #A811F7); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 15px;">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold m-0" style="font-size: 16px; color: #0F172A;">Lead Profile & Interaction Dossier</h5>
                        <p class="m-0 text-muted" style="font-size: 11.5px;">Comprehensive contact profile and agent history</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 12px;"></button>
            </div>
            
            <div class="modal-body p-4" style="background: #F8FAFC;">
                <!-- Lead Summary Card -->
                <div class="card mb-3 border-0 shadow-sm" style="border-radius: 12px; border: 1px solid #E2E8F0 !important; background: #FFFFFF;">
                    <div class="card-header py-2.5 px-3 bg-white d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #EDF2F7;">
                        <span class="fw-bold" style="font-size: 13px; color: #1E293B;">
                            <i class="bi bi-info-circle me-1 text-primary"></i> Lead Overview
                        </span>
                        <span class="badge" id="cdModalStatus" style="background: #ECFDF5; color: #065F46; font-size: 11.5px; font-weight: 600; padding: 4px 10px; border-radius: 20px;">-</span>
                    </div>
                    <div class="card-body p-3">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <h5 class="fw-bold mb-1 text-dark" id="cdModalName" style="font-size: 16px;">-</h5>
                                <div class="text-muted small mb-2">
                                    <i class="bi bi-megaphone me-1 text-primary"></i> Campaign: <span id="cdModalCampaign" class="fw-bold text-dark">-</span>
                                </div>
                                <div class="d-flex flex-column gap-1.5 small text-secondary mt-2 pt-2 border-top">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-telephone text-primary"></i>
                                        <span id="cdModalPhone" class="text-dark fw-medium">-</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-envelope text-primary"></i>
                                        <span id="cdModalEmail" class="text-dark fw-medium">-</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 border-start-md ps-md-3">
                                <div class="d-flex flex-column gap-2 small text-secondary">
                                    <div class="d-flex align-items-start gap-2">
                                        <i class="bi bi-geo-alt text-danger mt-1"></i>
                                        <div>
                                            <div id="cdModalCityState" class="fw-semibold text-dark">-</div>
                                            <div id="cdModalAddress" class="text-muted" style="font-size: 11px;">-</div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 mt-auto pt-2 border-top">
                                        <i class="bi bi-calendar-check text-success"></i>
                                        <div>Created On: <span class="fw-semibold text-dark" id="cdModalCreated">-</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Remarks History Timeline -->
                <div class="card border-0 shadow-sm" style="border-radius: 12px; border: 1px solid #E2E8F0 !important; background: #FFFFFF;">
                    <div class="card-header py-2.5 px-3 bg-white" style="border-bottom: 1px solid #EDF2F7;">
                        <span class="fw-bold" style="font-size: 13px; color: #1E293B;">
                            <i class="bi bi-clock-history me-1 text-primary"></i> Interaction History Timeline
                        </span>
                    </div>
                    <div class="card-body p-3">
                        <div id="cdRemarksList" class="remarks-timeline-modern" style="max-height: 350px; overflow-y: auto; padding-right: 4px;">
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

<script>
window.showCallingDetails = function(id) {
    const list = $('#cdRemarksList');
    list.html('<div class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm me-2 text-primary"></div> Fetching lead dossier...</div>');
    $('#callingDetailsModal').modal('show');

    $.get('{{ route("calling.assigned.lead-details", ["id" => ":id"]) }}'.replace(':id', id))
    .done(function(resp) {
        const lead = resp.lead || {};
        $('#cdModalName').text(lead.name || '-');
        $('#cdModalCampaign').text(lead.campaign_name || 'Individual Upload');
        $('#cdModalStatus').text(lead.status_name || 'Fresh');
        $('#cdModalPhone').text(lead.phone || '-');
        $('#cdModalEmail').text(lead.email || '-');
        $('#cdModalCityState').text(`${lead.city || '-'}, ${lead.state || '-'}`);
        $('#cdModalAddress').text(lead.address || '-');
        $('#cdModalCreated').text(lead.created_at ? new Date(lead.created_at).toLocaleDateString() : '-');

        let html = '';
        if (resp.remarks && resp.remarks.length) {
            resp.remarks.forEach(r => {
                html += `
                    <div class="timeline-item">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="timeline-date-badge"><i class="bi bi-calendar3"></i> ${r.date}</span>
                            <span class="badge" style="background: #F1F5F9; color: #475569; font-size: 11px; font-weight: 600;"><i class="bi bi-person me-1"></i> ${r.user}</span>
                        </div>
                        <div class="timeline-content-bubble">${r.remark}</div>
                    </div>
                `;
            });
        } else {
            html = '<div class="text-center py-5 text-muted small"><i class="bi bi-chat-square-dots d-block fs-3 mb-2 opacity-50"></i> No interaction history recorded yet.</div>';
        }
        list.html(html);
    })
    .fail(function() {
        list.html('<div class="text-center py-4 text-danger small"><i class="bi bi-exclamation-triangle-fill me-1"></i> Unable to retrieve remarks history.</div>');
    });
};
</script>
