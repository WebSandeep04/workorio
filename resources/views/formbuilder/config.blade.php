@extends('layouts.app')

@section('title', 'Form Database Config')
@section('page_title', 'Database Configuration: ' . $form->name)

@push('styles')
<style>
    .config-card {
        border-radius: 16px;
        border: 1px solid #E6E8F0;
        background: #FFFFFF;
        box-shadow: 0 1px 3px rgba(29, 30, 32, 0.04);
        overflow: hidden;
    }

    .config-header {
        background: #F8FAFD;
        border-bottom: 1px solid #E6E8F0;
        padding: 14px 20px;
        color: #1D1E20;
    }

    .config-well {
        background: #F8FAFD;
        border: 1px solid #E6E8F0;
        border-radius: 12px;
        padding: 16px;
    }

    .config-card .form-label {
        font-weight: 700;
        font-size: 12.5px;
        color: #1D1E20;
        margin-bottom: 5px;
    }

    .config-card .form-control {
        border-radius: 10px;
        border: 1px solid #DADCE5;
        background: #FFFFFF;
        color: #111827;
        padding: 8px 12px;
        font-size: 13px;
        min-height: 38px;
    }

    .config-card .form-control:focus {
        border-color: #1D74F9;
        box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.12);
    }

    .btn-config-save {
        background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
        color: #FFFFFF;
        border: none;
        border-radius: 10px;
        height: 38px;
        padding: 0 18px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 3px 10px rgba(29, 116, 249, 0.25);
    }

    .btn-config-save:hover {
        opacity: 0.94;
        color: #FFFFFF;
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-2" style="max-width: 1040px;">
    <div class="lms-toolbar-row mb-3">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('formbuilder.index') }}" class="lms-btn-outline text-decoration-none" style="height: 34px; padding: 0 12px; border-radius: 10px; font-size: 12.5px;">
                <i class="bi bi-arrow-left"></i> Back to Forms
            </a>
            <span class="fw-bold" style="font-size: 15px; color: #1D1E20;">{{ $form->name }}</span>
        </div>
        <div class="lms-toolbar-actions">
            <a href="{{ route('formbuilder.view', $form->id) }}" class="lms-btn-outline text-decoration-none" style="height: 34px; font-size: 12.5px;">
                <i class="bi bi-code-slash"></i> View &amp; Embed
            </a>
            <a href="{{ route('formbuilder.edit', $form->id) }}" class="lms-btn-outline text-decoration-none" style="height: 34px; font-size: 12.5px;">
                <i class="bi bi-pencil"></i> Edit Form
            </a>
        </div>
    </div>

    <div class="card config-card">
        <div class="config-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold" style="font-size: 14.5px;">
                <i class="bi bi-database-gear text-primary me-2"></i>Database Configuration
            </h5>
        </div>
        <div class="card-body p-3">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" style="border-radius: 10px;" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" style="border-radius: 10px;" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('formbuilder.config.save', $form->id) }}">
                @csrf
                <div class="config-well">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Database Host <span class="text-danger">*</span></label>
                            <input type="text" name="db_host" class="form-control" value="{{ old('db_host', $form->db_host ?? '127.0.0.1') }}" required>
                            @error('db_host') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Port</label>
                            <input type="text" name="db_port" class="form-control" value="{{ old('db_port', $form->db_port ?? '3306') }}" placeholder="3306">
                            @error('db_port') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Database Username <span class="text-danger">*</span></label>
                            <input type="text" name="db_username" class="form-control" value="{{ old('db_username', $form->db_username ?? '') }}" required>
                            @error('db_username') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Database Password</label>
                            <input type="password" name="db_password" class="form-control" value="{{ old('db_password', $form->db_password ?? '') }}" placeholder="Leave blank if no password">
                            @error('db_password') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Database Name <span class="text-danger">*</span></label>
                            <input type="text" name="db_database" class="form-control" value="{{ old('db_database', $form->db_database ?? '') }}" required placeholder="e.g., workorio, tenant_1">
                            @error('db_database') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
                <div class="mt-3 d-flex align-items-center gap-2 flex-wrap">
                    <button type="submit" class="btn-config-save">
                        <i class="bi bi-check2-circle"></i> Save Configuration
                    </button>
                    <button type="button" class="lms-btn-outline" style="height: 38px;" onclick="testConnection()" title="Test Connection" data-bs-toggle="tooltip">
                        <i class="bi bi-lightning-charge text-primary"></i> Test Connection
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
async function testConnection() {
    const host = document.querySelector('input[name="db_host"]').value;
    const port = document.querySelector('input[name="db_port"]').value || '3306';
    const username = document.querySelector('input[name="db_username"]').value;
    const password = document.querySelector('input[name="db_password"]').value;
    const database = document.querySelector('input[name="db_database"]').value;

    if (!host || !username || !database) {
        alert('Please fill in all required fields (Host, Username, Database Name)');
        return;
    }

    try {
        const res = await fetch(`{{ route('formbuilder.config.test', $form->id) }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': `{{ csrf_token() }}`
            },
            body: JSON.stringify({ host, port, username, password, database })
        });
        const data = await res.json();
        if (res.ok && data.success) {
            alert('Connection successful! Database and table found.');
        } else {
            alert('Connection failed: ' + (data.message || 'Unknown error'));
        }
    } catch(e) {
        alert('Error testing connection: ' + e.message);
    }
}
</script>
@endpush

