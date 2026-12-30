@extends('layouts.app')

@section('title', 'Title / Agenda')
@section('page_title', 'Title / Agenda')

@section('content')
<div class="container-fluid px-2">
    <div class="table-search mb-3">
        <div class="table-search-field">
            <i class="bi bi-search"></i>
            <input type="text" id="agendaSearch" placeholder="Search title or description...">
        </div>
        <button type="button" class="table-search-btn" id="btnAddAgenda">
            <i class="bi bi-plus-lg me-1"></i> Add
        </button>
    </div>

    <div class="modern-card data-table-card">
        <div class="modern-card-body">
            <div class="table-responsive">
                <table class="table custom-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width:60px;">#</th>
                            <th>Title / Agenda</th>
                            <th>Description</th>
                            <th>WhatsApp Template</th>
                            <th style="width:120px;">Status</th>
                            <th class="text-end" style="width:120px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="agendaTableBody">
                        <tr><td colspan="5" class="text-center py-4 text-muted">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="table-range-meta mt-2" id="agendaCountInfo"></div>
</div>

<!-- Add / Edit Modal -->
<div class="modal fade" id="agendaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white">
                <h5 class="modal-title" id="agendaModalTitle" style="font-size:15px;font-weight:700;">Add Title / Agenda</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="agendaForm">
                @csrf
                <input type="hidden" id="agenda_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:12.5px;">Title / Agenda <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" name="title" id="agenda_title" required placeholder="e.g. Product Demo">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:12.5px;">Description</label>
                        <textarea class="form-control form-control-sm" name="description" id="agenda_description" rows="2" placeholder="Optional description..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:12.5px;">WhatsApp Template</label>
                        <div id="agenda_whatsapp_template_wrap">
                            <select class="form-control form-control-sm" name="whatsapp_template_name" id="agenda_whatsapp_template">
                                <option value="">Don't send WhatsApp</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="agenda_is_active" checked>
                        <label class="form-check-label fw-semibold" for="agenda_is_active" style="font-size:12.5px;">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="btnSaveAgenda" class="btn btn-sm btn-primary fw-semibold px-3">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function() {
    let agendasCache = [];

    function loadAgendas() {
        $.get("{{ route('demo-agendas.list') }}", { search: $('#agendaSearch').val() }, function(res) {
            agendasCache = res.data || [];
            let html = '';
            if (!agendasCache.length) {
                html = '<tr><td colspan="5" class="text-center py-4 text-muted">No records found.</td></tr>';
                $('#agendaCountInfo').text('Showing 0 from 0 data');
            } else {
                agendasCache.forEach((item, idx) => {
                    const badge = item.is_active
                        ? '<span class="badge" style="background:#ecfdf5;color:#059669;border:1px solid #a7f3d0;border-radius:999px;font-size:11px;font-weight:600;padding:4px 10px;">Active</span>'
                        : '<span class="badge" style="background:#f1f5f9;color:#64748b;border:1px solid #e2e8f0;border-radius:999px;font-size:11px;font-weight:600;padding:4px 10px;">Inactive</span>';
                    html += `
                        <tr>
                            <td>${idx + 1}</td>
                            <td class="fw-semibold">${item.title}</td>
                            <td class="text-muted">${item.description || '-'}</td>
                            <td>${item.whatsapp_template_name ? `<span class="badge bg-light text-dark border">${item.whatsapp_template_name}</span>` : '<span class="text-muted">Don\'t send</span>'}</td>
                            <td>${badge}</td>
                            <td class="text-end">
                                <button type="button" class="btn-action btn-action-edit me-1" title="Edit" onclick="editAgenda(${item.id})"><i class="bi bi-pencil"></i></button>
                                <button type="button" class="btn-action btn-action-delete" title="Delete" onclick="deleteAgenda(${item.id}, this)"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    `;
                });
                $('#agendaCountInfo').text(`Showing 1-${agendasCache.length} from ${agendasCache.length} data`);
            }
            $('#agendaTableBody').html(html);
        });
    }

    $('#btnAddAgenda').on('click', function() {
        $('#agenda_id').val('');
        $('#agendaForm')[0].reset();
        $('#agenda_is_active').prop('checked', true);
        $('#agendaModalTitle').text('Add Title / Agenda');
        $('#agendaModal').modal('show');
    });

    window.editAgenda = function(id) {
        const item = agendasCache.find(x => Number(x.id) === Number(id));
        if (!item) return;
        $('#agenda_id').val(item.id);
        $('#agenda_title').val(item.title);
        $('#agenda_description').val(item.description || '');
        $('#agenda_whatsapp_template').val(item.whatsapp_template_name || '');
        $('#agenda_is_active').prop('checked', !!item.is_active);
        $('#agendaModalTitle').text('Edit Title / Agenda');
        $('#agendaModal').modal('show');
    };

    let isSavingAgenda = false;
    $('#agendaForm').on('submit', function(e) {
        e.preventDefault();
        if (isSavingAgenda) return;
        isSavingAgenda = true;
        const $btn = $('#btnSaveAgenda');
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');

        const id = $('#agenda_id').val();
        const url = id ? `/demo-agendas/${id}` : "{{ route('demo-agendas.store') }}";
        const method = id ? 'PUT' : 'POST';

        $.ajax({
            url,
            method,
            data: {
                _token: '{{ csrf_token() }}',
                title: $('#agenda_title').val(),
                description: $('#agenda_description').val(),
                whatsapp_template_name: $('#agenda_whatsapp_template').val(),
                is_active: $('#agenda_is_active').is(':checked') ? 1 : 0
            },
            success: function() {
                $('#agendaModal').modal('hide');
                loadAgendas();
            },
            error: function(xhr) {
                alert(xhr.responseJSON?.message || 'Failed to save Title / Agenda.');
            },
            complete: function() {
                isSavingAgenda = false;
                $btn.prop('disabled', false).html('Save');
            }
        });
    });

    window.deleteAgenda = function(id, btnEl) {
        if (!confirm('Are you sure you want to delete this Title / Agenda?')) return;
        const $btn = btnEl ? $(btnEl) : null;
        if ($btn) $btn.prop('disabled', true);
        $.ajax({
            url: `/demo-agendas/${id}`,
            method: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function() {
                loadAgendas();
            },
            error: function(xhr) {
                if ($btn) $btn.prop('disabled', false);
                alert(xhr.responseJSON?.message || 'Failed to delete Title / Agenda.');
            }
        });
    };

    let searchTimer;
    $('#agendaSearch').on('input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(loadAgendas, 300);
    });

    loadAgendas();

    $.post("{{ route('whatsapp-templates.fetch') }}", { _token: '{{ csrf_token() }}' }, function(res) {
        const items = (res.templates && Array.isArray(res.templates.data)) ? res.templates.data : (Array.isArray(res.templates) ? res.templates : []);
        let opts = '<option value="">Don\'t send WhatsApp</option>';
        items.forEach(t => {
            const name = typeof t === 'string' ? t : (t.name || t.template_name);
            if (name) {
                opts += `<option value="${name}">${name}</option>`;
            }
        });
        $('#agenda_whatsapp_template_wrap').html(`<select class="form-control form-control-sm" name="whatsapp_template_name" id="agenda_whatsapp_template">${opts}</select>`);
    });
});
</script>
@endpush
