@extends('layouts.app')

@section('title', 'Title / Agenda')
@section('page_title', 'Title / Agenda')

@section('content')
<div class="container-fluid px-2">
    <div class="d-flex align-items-center gap-2 mb-3">
        <div class="input-group input-group-sm flex-grow-1 bg-white shadow-sm" style="border-radius:8px;overflow:hidden;">
            <span class="input-group-text bg-white border-0 text-muted"><i class="bi bi-search"></i></span>
            <input type="text" id="agendaSearch" class="form-control border-0 shadow-none" placeholder="Search title or description...">
        </div>
        <button type="button" class="btn btn-sm text-white fw-semibold px-3" id="btnAddAgenda" style="background:#434AFA;border-color:#434AFA;border-radius:6px;white-space:nowrap;">
            <i class="bi bi-plus-lg me-1"></i> Add
        </button>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius:10px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size:13px;">
                    <thead class="bg-white border-bottom">
                        <tr class="text-uppercase text-muted" style="font-size:11px;letter-spacing:0.5px;">
                            <th class="py-3 ps-3" style="width:60px;">#</th>
                            <th class="py-3">Title / Agenda</th>
                            <th class="py-3">Description</th>
                            <th class="py-3" style="width:110px;">Status</th>
                            <th class="py-3 pe-3 text-end" style="width:120px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="agendaTableBody">
                        <tr><td colspan="5" class="text-center py-4 text-muted">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="text-muted mt-2" id="agendaCountInfo" style="font-size:12px;"></div>
</div>

<!-- Add / Edit Modal -->
<div class="modal fade" id="agendaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background:#434AFA;">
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
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="agenda_is_active" checked>
                        <label class="form-check-label fw-semibold" for="agenda_is_active" style="font-size:12.5px;">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="btnSaveAgenda" class="btn btn-sm text-white fw-semibold" style="background:#434AFA;border-color:#434AFA;">Save</button>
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
                        ? '<span class="badge bg-success" style="font-size:11px;">active</span>'
                        : '<span class="badge bg-secondary" style="font-size:11px;">inactive</span>';
                    html += `
                        <tr>
                            <td class="ps-3">${idx + 1}</td>
                            <td class="fw-semibold">${item.title}</td>
                            <td class="text-muted">${item.description || '-'}</td>
                            <td>${badge}</td>
                            <td class="pe-3 text-end">
                                <button type="button" class="btn btn-sm text-white me-1" style="background:#434AFA;border-color:#434AFA;border-radius:6px;" onclick="editAgenda(${item.id})"><i class="bi bi-pencil"></i></button>
                                <button type="button" class="btn btn-sm text-white" style="background:#434AFA;border-color:#434AFA;border-radius:6px;" onclick="deleteAgenda(${item.id}, this)"><i class="bi bi-trash"></i></button>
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
});
</script>
@endpush
