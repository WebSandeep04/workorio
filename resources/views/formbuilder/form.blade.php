@extends('layouts.app')

@section('title', 'Form Builder')
@section('page_title', isset($form) ? 'Edit Form: ' . $form->name : 'Create New Form')

@push('styles')
<style>
    .fb-card {
        border-radius: 16px;
        border: 1px solid #E6E8F0;
        box-shadow: 0 1px 3px rgba(29, 30, 32, 0.04);
        background: #FFFFFF;
        overflow: hidden;
    }

    /* Panels */
    .panel {
        border: 1px solid #E6E8F0;
        border-radius: 14px;
        background: #FFFFFF;
        overflow: hidden;
    }
    .panel-header {
        background: #F8FAFD;
        border-bottom: 1px solid #E6E8F0;
        padding: 12px 16px;
        font-weight: 700;
        color: #1D1E20;
        font-size: 13.5px;
    }
    .panel-body { padding: 16px; }

    /* Forms */
    .fb-card .form-control {
        border-radius: 10px;
        border: 1px solid #DADCE5;
        background: #FFFFFF;
        color: #111827;
        padding: 7px 12px;
        font-size: 13px;
        transition: all 0.16s ease;
    }
    .fb-card .form-control:focus {
        border-color: #1D74F9;
        box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.12);
    }
    .fb-card .form-label {
        font-weight: 700;
        color: #1D1E20;
        font-size: 12.5px;
    }

    /* Field List */
    .fb-field-list {
        max-height: 430px;
        overflow-y: auto;
        border: 1px solid #E6E8F0 !important;
        border-radius: 12px !important;
        padding: 12px !important;
        background: #F8FAFD;
    }

    .fb-field-list .form-check {
        margin-bottom: 7px;
        padding-left: 1.75rem;
    }
    .fb-field-list .form-check-input {
        width: 1.1em;
        height: 1.1em;
        margin-left: -1.75rem;
        border-color: #CBD5E1;
        cursor: pointer;
    }
    .fb-field-list .form-check-input:checked {
        background-color: #1D74F9;
        border-color: #1D74F9;
    }
    .fb-field-list .form-check-label {
        cursor: pointer;
        font-size: 13px;
        font-weight: 500;
        color: #1D1E20;
    }

    /* Chips */
    .chip {
        display: inline-flex;
        align-items: center;
        background: #EEF4FF;
        color: #1D74F9;
        border: 1px solid #D5E3FF;
        border-radius: 8px;
        padding: 4px 10px;
        font-size: 12px;
        margin: 4px 4px 0 0;
        font-weight: 600;
        transition: all 0.16s ease;
    }
    .chip .x {
        cursor: pointer;
        opacity: 0.7;
        margin-left: 6px;
        font-size: 15px;
        line-height: 0.6;
    }
    .chip .x:hover { opacity: 1; color: #DC2626; }

    .badge-soft {
        background: #EEF4FF;
        color: #1D74F9;
        border: 1px solid #D5E3FF;
        font-weight: 700;
        border-radius: 999px;
        padding: 4px 10px;
        font-size: 11.5px;
    }

    .sticky-preview { position: sticky; top: 14px; }

    /* Preview */
    #fb-preview {
        background: #F8FAFD !important;
        border: 1px solid #E6E8F0 !important;
        border-radius: 12px !important;
    }
    #fb-preview .form-label {
        font-weight: 700;
        font-size: 12.5px;
        color: #1D1E20;
    }
    #fb-preview .btn-primary {
        background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
        border: none;
        padding: 8px 20px;
        border-radius: 10px;
        font-weight: 600;
        box-shadow: 0 3px 10px rgba(29, 116, 249, 0.25);
    }

    .btn-theme-sm {
        background: #EEF4FF;
        color: #1D74F9;
        border: 1px solid #D5E3FF;
        font-weight: 600;
        padding: 4px 10px;
        font-size: 12px;
        border-radius: 8px;
        transition: all 0.15s ease;
    }
    .btn-theme-sm:hover {
        background: #1D74F9;
        color: #FFFFFF;
        border-color: #1D74F9;
    }

    .btn-fb-save {
        background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
        color: #FFFFFF;
        border: none;
        height: 36px;
        padding: 0 18px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 3px 10px rgba(29, 116, 249, 0.25);
    }
    .btn-fb-save:hover { opacity: 0.94; color: #FFFFFF; transform: translateY(-1px); }

    .fb-card .row > [class*="col-"] {
        min-width: 0;
    }
    #fb-preview {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
    }
    #fb-preview form,
    #fb-preview .form-control,
    #fb-preview .form-select {
        max-width: 100%;
    }
    .btn-theme-sm:hover {
        background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
        border-color: transparent;
        color: #FFFFFF;
    }

    @media (max-width: 991.98px) {
        .sticky-preview {
            position: static !important;
        }
        #fb-preview {
            min-height: 240px !important;
        }
    }

    @media (max-width: 768px) {
        .fb-card .card-body {
            padding: 12px !important;
        }
        .panel-body {
            padding: 12px !important;
        }
        .fb-field-list {
            max-height: 280px;
        }
        .lms-toolbar-row > .d-flex {
            flex-wrap: wrap;
        }
        #fb-save-form {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-2" style="max-width: 1360px;">
    <div class="lms-toolbar-row mb-3">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('formbuilder.index') }}" class="lms-btn-outline text-decoration-none" style="height: 34px; padding: 0 12px; border-radius: 10px; font-size: 12.5px;">
                <i class="bi bi-arrow-left"></i> Back to Forms
            </a>
            <span class="fw-bold" style="font-size: 15px; color: #1D1E20;">
                {{ isset($form) ? 'Edit Form: ' . $form->name : 'Create New Form' }}
            </span>
        </div>
        <div class="lms-toolbar-actions">
            <button class="btn-fb-save" id="fb-save-form">
                <i class="bi bi-check2-circle"></i>{{ isset($form) ? 'Update Form' : 'Save Form' }}
            </button>
        </div>
    </div>

    <div class="card fb-card">
        <div class="card-body p-3">
            <div class="row g-3">
                <div class="col-12 col-lg-5">
                    <div class="panel mb-0">
                        <div class="panel-header d-flex justify-content-between align-items-center">
                            <span>Form Settings</span>
                            <span class="badge badge-soft" id="fb-selected-count">0 selected</span>
                        </div>
                        <div class="panel-body">
                            <div class="mb-3">
                                <label class="form-label mb-1">Form Name</label>
                                <input type="text" id="fb-form-name" class="form-control"
                                       placeholder="Enter form name" value="{{ isset($form) ? $form->name : '' }}">
                            </div>
                            <div class="mb-2 d-flex justify-content-between align-items-center">
                                <div class="fb-section-title m-0 fw-bold" style="font-size: 12.5px; color: #1D1E20;">Select Fields</div>
                                <div class="d-flex gap-1">
                                    <button class="btn-theme-sm" id="fb-select-all" title="Select All" data-bs-toggle="tooltip">
                                        <i class="bi bi-check-all"></i> All
                                    </button>
                                    <button class="btn-theme-sm" id="fb-clear-all" title="Clear All" data-bs-toggle="tooltip">
                                        <i class="bi bi-eraser"></i> Clear
                                    </button>
                                </div>
                            </div>
                            <div id="fb-field-list" class="fb-field-list border rounded p-2">
                                <!-- populated by JS -->
                            </div>
                            <div class="mt-2" id="fb-selected-chips"><!-- chips inserted here --></div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-7">
                    <div class="panel sticky-preview">
                        <div class="panel-header">Live Preview</div>
                        <div class="panel-body">
                            <div id="fb-preview" class="p-3 border rounded" style="min-height:420px"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const isEditMode = {{ isset($form) ? 'true' : 'false' }};
const formId = {{ isset($form) ? $form->id : 'null' }};
const savedFields = @json(isset($form) ? $form->fields : []);

async function fetchFields(){
    const res = await fetch(`{{ route('formbuilder.fields') }}`);
    return await res.json();
}

function toggleAll(state){
    document.querySelectorAll('#fb-field-list input[type="checkbox"]').forEach(cb => { cb.checked = state; });
    renderPreview();
}

function inferInputType(field){
    const name = (field.name || '').toLowerCase();
    const t = (field.data_type || '').toLowerCase();
    if (name.includes('email')) return 'email';
    if (name.includes('phone') || name.includes('mobile')) return 'tel';
    if (["int","bigint","integer","smallint","mediumint","tinyint","decimal","double","float"].includes(t)) return 'number';
    if (t === 'timestamp' || t === 'datetime') return 'datetime-local';
    if (t === 'date') return 'date';
    if (t.includes('text')) return 'textarea';
    return 'text';
}

function toTitle(str){
    let s = (str||'').replaceAll('_',' ').replaceAll('-', ' ');
    // remove leading 'sender ' prefix (case-insensitive)
    s = s.replace(/^\s*sender\s+/i, '');
    // split CamelCase boundaries before title-casing
    s = s.replace(/([a-z])([A-Z])/g, '$1 $2');
    s = s.toLowerCase().replace(/\b\w/g, c => c.toUpperCase());
    return s.trim();
}

async function loadAndRender(){
    const list = document.getElementById('fb-field-list');
    list.innerHTML = '<div class="text-muted">Loading fields…</div>';
    try{
        const data = await fetchFields();
        if (data.error){
            list.innerHTML = `<div class=\"text-danger\">${data.error}</div>`;
            return;
        }
        const cols = data.columns || [];
        const skip = ['id','created_at','updated_at','deleted_at'];
        list.innerHTML = '';
        
        // Create a map of saved field names for edit mode
        const savedFieldNames = new Set();
        if (isEditMode && savedFields.length > 0) {
            savedFields.forEach(f => savedFieldNames.add(f.name));
        }
        
        cols.forEach(col => {
            if (skip.includes(col.name)) return;
            const id = `col_${col.name}`;
            const wrap = document.createElement('div');
            wrap.className = 'form-check';
            const cb = document.createElement('input');
            cb.type = 'checkbox';
            cb.className = 'form-check-input';
            cb.id = id;
            cb.dataset.name = col.name;
            cb.dataset.type = col.data_type;
            // In edit mode, check if field was previously selected; otherwise check required fields
            cb.checked = isEditMode ? savedFieldNames.has(col.name) : !!col.required;
            cb.addEventListener('change', () => { renderPreview(); updateSelectedMeta(); });
            cb.dataset.required = col.required ? '1' : '0';
            const label = document.createElement('label');
            label.className = 'form-check-label';
            const req = col.required ? ' <span class="text-danger">*</span>' : '';
            label.setAttribute('for', id);
            label.innerHTML = `${col.name}${req} <small class=\"text-muted\">(${col.data_type})</small>`;
            wrap.appendChild(cb);
            wrap.appendChild(label);
            list.appendChild(wrap);
        });
        renderPreview();
        updateSelectedMeta();
    }catch(e){
        list.innerHTML = `<div class=\"text-danger\">${e.message}</div>`;
    }
}

function renderPreview(){
    const preview = document.getElementById('fb-preview');
    preview.innerHTML = '';

    const form = document.createElement('form');
    form.className = 'row g-3';

    const selected = Array.from(document.querySelectorAll('#fb-field-list input[type="checkbox"]'))
        .filter(cb => cb.checked)
        .map(cb => ({ name: cb.dataset.name, data_type: cb.dataset.type, required: cb.dataset.required === '1' }));

    selected.forEach(field => {
        const group = document.createElement('div');
        group.className = 'col-12';
        const label = document.createElement('label');
        label.className = 'form-label fw-semibold';
        label.textContent = toTitle(field.name);
        let control;
        const type = inferInputType(field);
        if (type === 'textarea'){
            control = document.createElement('textarea');
            control.className = 'form-control';
            control.rows = 3;
        } else {
            control = document.createElement('input');
            control.type = type;
            control.className = 'form-control';
        }
        control.name = field.name;
        control.placeholder = `Enter ${toTitle(field.name)}`;
        group.appendChild(label);
        group.appendChild(control);
        form.appendChild(group);
    });

    const actions = document.createElement('div');
    actions.className = 'col-12 text-center';
    const btn = document.createElement('button');
    btn.type = 'submit';
    btn.className = 'btn btn-primary btn-sm';
    btn.textContent = 'Submit';
    actions.appendChild(btn);
    form.appendChild(actions);

    preview.appendChild(form);
}

// init
window.addEventListener('DOMContentLoaded', () => {
    loadAndRender();
    document.getElementById('fb-select-all').addEventListener('click', () => {
        document.querySelectorAll('#fb-field-list input[type="checkbox"]').forEach(cb=> cb.checked=true);
        renderPreview();
        updateSelectedMeta();
    });
    document.getElementById('fb-clear-all').addEventListener('click', () => {
        document.querySelectorAll('#fb-field-list input[type="checkbox"]').forEach(cb=> cb.checked=false);
        renderPreview();
        updateSelectedMeta();
    });
    document.getElementById('fb-save-form').addEventListener('click', saveForm);
});

async function saveForm(){
    const name = (document.getElementById('fb-form-name').value || '').trim();
    const selected = Array.from(document.querySelectorAll('#fb-field-list input[type="checkbox"]'))
        .filter(cb => cb.checked)
        .map(cb => ({ name: cb.dataset.name, type: cb.dataset.type, label: cb.dataset.name, required: cb.dataset.required === '1' }));

    if (!name){
        alert('Please enter a form name.');
        return;
    }
    if (selected.length === 0){
        alert('Please select at least one field.');
        return;
    }

    try{
        const url = isEditMode 
            ? `{{ url('/form-builder') }}/${formId}`
            : `{{ route('formbuilder.store') }}`;
        const method = isEditMode ? 'PUT' : 'POST';
        
        const res = await fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': `{{ csrf_token() }}`
            },
            body: JSON.stringify({ name, fields: selected })
        });
        const data = await res.json();
        if (!res.ok || !data.success){
            throw new Error(data.message || `Failed to ${isEditMode ? 'update' : 'save'} form`);
        }
        alert(`Form ${isEditMode ? 'updated' : 'saved'} successfully`);
        window.location.href = `{{ route('formbuilder.index') }}`;
    }catch(e){
        alert(e.message);
    }
}

function updateSelectedMeta(){
    const chipsWrap = document.getElementById('fb-selected-chips');
    const countBadge = document.getElementById('fb-selected-count');
    const selected = Array.from(document.querySelectorAll('#fb-field-list input[type="checkbox"]')).filter(cb=>cb.checked);
    countBadge.textContent = `${selected.length} selected`;
    chipsWrap.innerHTML = '';
    selected.slice(0, 12).forEach(cb => {
        const chip = document.createElement('span');
        chip.className = 'chip';
        chip.innerHTML = `${cb.dataset.name} <span class="x" title="Remove">×</span>`;
        chip.querySelector('.x').addEventListener('click', ()=>{
            cb.checked = false;
            renderPreview();
            updateSelectedMeta();
        });
        chipsWrap.appendChild(chip);
    });
    if (selected.length > 12){
        const more = document.createElement('span');
        more.className = 'chip';
        more.textContent = `+${selected.length - 12} more`;
        chipsWrap.appendChild(more);
    }
}
</script>
@endpush

