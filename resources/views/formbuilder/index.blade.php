@extends('layouts.app')

@section('title', 'Form Builder')
@section('page_title', 'Form Builder - Lead Forms')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<style>
  .fb-workspace-wrap {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    color: #0F172A;
  }

  .fb-kpi-row {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 1rem;
    margin-bottom: 1.25rem;
  }

  .fb-kpi-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 1rem 1.2rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }

  .fb-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
  }

  .fb-kpi-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    background: #FAF5FF;
    color: #9333EA;
    flex-shrink: 0;
  }

  .fb-control-bar {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 0.75rem 1rem;
    margin-bottom: 1rem;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02);
  }

  .fb-search-box {
    position: relative;
    flex: 1;
    min-width: 240px;
    max-width: 480px;
  }

  .fb-search-box i.bi-search {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #94A3B8;
    font-size: 14px;
    pointer-events: none;
  }

  .fb-search-input {
    width: 100%;
    padding: 7px 12px 7px 34px;
    background: #F8FAFD;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    font-size: 13px;
    color: #0F172A;
    outline: none;
    transition: all 0.2s ease;
  }

  .fb-search-input:focus {
    background: #FFFFFF;
    border-color: #1D74F9;
    box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.12);
  }

  .fb-action-btn {
    width: 32px;
    height: 32px;
    border-radius: 7px;
    border: 1px solid #E2E8F0;
    background: #FFFFFF;
    color: #475569;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    transition: all 0.18s ease;
    text-decoration: none;
    cursor: pointer;
  }

  .fb-action-btn:hover {
    transform: translateY(-1px);
  }

  .fb-action-btn.embed  { background: #EFF6FF; color: #1D74F9; border-color: #BFDBFE; }
  .fb-action-btn.config { background: #ECFDF5; color: #059669; border-color: #A7F3D0; }
  .fb-action-btn.edit   { background: #F5F3FF; color: #7C3AED; border-color: #DDD6FE; }
  .fb-action-btn.del    { background: #FEF2F2; color: #DC2626; border-color: #FECACA; }

  .fb-action-btn.embed:hover  { background: #1D74F9; color: #FFFFFF; border-color: #1D74F9; }
  .fb-action-btn.config:hover { background: #059669; color: #FFFFFF; border-color: #059669; }
  .fb-action-btn.edit:hover   { background: #7C3AED; color: #FFFFFF; border-color: #7C3AED; }
  .fb-action-btn.del:hover    { background: #DC2626; color: #FFFFFF; border-color: #DC2626; }

  .fb-pagination-wrap {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    background: #FFFFFF;
    border-top: 1px solid #E2E8F0;
    flex-wrap: wrap;
    gap: 8px;
  }

  .fb-page-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 5px 11px;
    font-size: 12.5px;
    font-weight: 600;
    color: #475569;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    text-decoration: none;
    transition: all 0.2s ease;
    min-width: 32px;
    height: 32px;
  }

  .fb-page-link:hover {
    color: #1D74F9;
    border-color: #93C5FD;
    background: #EFF6FF;
  }

  .page-item.active .fb-page-link {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    border-color: transparent;
    color: #FFFFFF;
    box-shadow: 0 2px 6px rgba(29, 116, 249, 0.3);
  }

  .page-item.disabled .fb-page-link {
    color: #94A3B8;
    background: #F8FAFD;
    border-color: #E2E8F0;
    pointer-events: none;
  }
</style>
@endpush

@section('content')
<div class="container-fluid fb-workspace-wrap p-0">

  @if(!empty($needs_migration))
  <div class="alert alert-warning d-flex align-items-center mb-3" role="alert" style="border-radius: 10px;">
      <i class="bi bi-exclamation-triangle-fill me-2"></i>
      <div>
          Form Builder table is not created yet. Please run <code>php artisan migrate</code> and reload this page.
      </div>
  </div>
  @endif

  <!-- Workspace Breadcrumb & Header -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / LMS</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #64748B; font-size: 12px; font-weight: 600;">Lead Forms</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Form Builder</span>
        <span>Workspace</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Design custom lead capture forms, configure database mappings, and generate embed codes.</p>
    </div>

    <div class="d-flex align-items-center gap-2">
      <a href="{{ route('formbuilder.create') }}" class="btn btn-sm d-inline-flex align-items-center gap-2 text-white" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 9px; padding: 8px 18px; font-weight: 700; font-size: 13px; box-shadow: 0 4px 14px rgba(29, 116, 249, 0.28); text-decoration: none;">
        <i class="bi bi-plus-lg"></i>
        <span>Create Form</span>
      </a>
    </div>
  </div>

  <!-- Summary KPI Row -->
  <div class="fb-kpi-row">
    <div class="fb-kpi-card">
      <div class="fb-kpi-icon">
        <i class="bi bi-ui-checks-grid"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Forms</div>
        <div style="font-size: 22px; font-weight: 800; color: #0F172A; line-height: 1.2;">{{ $forms->total() }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Active Lead Pipelines</div>
      </div>
    </div>
  </div>

  <!-- Search & Control Bar -->
  <div class="fb-control-bar">
    <div class="fb-search-box">
      <i class="bi bi-search"></i>
      <input type="text" class="fb-search-input" id="search" placeholder="Search forms by name..." onkeyup="filterForms()" autocomplete="off">
    </div>
    <div class="d-flex align-items-center gap-2 text-muted" style="font-size: 12.5px;">
      <i class="bi bi-info-circle text-primary"></i>
      <span>Click embed icon to get iframe / public form URL</span>
    </div>
  </div>

  <!-- Data Table Card -->
  <div class="lms-table-wrap">
    @if($forms->count() > 0)
    <div class="table-responsive">
      <table class="table lms-table align-middle m-0" id="formsTable">
        <thead>
          <tr>
            <th class="ps-4">Form Name</th>
            <th>Fields Count</th>
            <th>Created At</th>
            <th>Last Updated</th>
            <th class="text-center">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($forms as $form)
          <tr>
            <td class="ps-4">
              <div class="d-flex align-items-center gap-2">
                <div style="width: 32px; height: 32px; border-radius: 8px; background: #EFF6FF; color: #1D74F9; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; border: 1px solid #DBEAFE;">
                  <i class="bi bi-file-earmark-text"></i>
                </div>
                <span class="fw-bold text-dark" style="font-size: 13.5px;">{{ $form->name }}</span>
              </div>
            </td>
            <td>
              <span class="badge" style="background: #EFF6FF; color: #1D4ED8; border: 1px solid #DBEAFE; font-weight: 600; font-size: 11.5px; padding: 4px 10px; border-radius: 6px;">
                {{ count($form->fields ?? []) }} fields
              </span>
            </td>
            <td style="color: #475569; font-size: 13px;">{{ $form->created_at->format('d M Y') }}</td>
            <td style="color: #475569; font-size: 13px;">
              {{ $form->updated_at->format('d M Y') }}
              <span class="text-muted ms-1" style="font-size: 11.5px;">{{ $form->updated_at->format('h:i A') }}</span>
            </td>
            <td class="text-center">
              <div class="d-inline-flex align-items-center gap-1">
                <a href="{{ route('formbuilder.view', $form->id) }}" class="fb-action-btn embed" title="View & Embed Code" data-bs-toggle="tooltip">
                  <i class="bi bi-code-slash"></i>
                </a>
                <a href="{{ route('formbuilder.config', $form->id) }}" class="fb-action-btn config" title="Database Config" data-bs-toggle="tooltip">
                  <i class="bi bi-database-gear"></i>
                </a>
                <a href="{{ route('formbuilder.edit', $form->id) }}" class="fb-action-btn edit" title="Edit Form" data-bs-toggle="tooltip">
                  <i class="bi bi-pencil"></i>
                </a>
                <button type="button" class="fb-action-btn del" onclick="deleteForm({{ $form->id }}, '{{ $form->name }}')" title="Delete Form" data-bs-toggle="tooltip">
                  <i class="bi bi-trash"></i>
                </button>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <!-- Pagination & Info -->
    <div class="fb-pagination-wrap">
      <div class="text-muted" style="font-size: 12.5px;">
        Showing <strong>{{ $forms->firstItem() }}–{{ $forms->lastItem() }}</strong> of <strong>{{ $forms->total() }}</strong> forms (Page {{ $forms->currentPage() }} of {{ $forms->lastPage() }})
      </div>
      <nav>
        <ul class="pagination pagination-sm m-0" style="gap: 4px;">
          <li class="page-item {{ $forms->onFirstPage() ? 'disabled' : '' }}">
            <a class="fb-page-link" href="{{ $forms->previousPageUrl() }}">
              <i class="bi bi-chevron-left me-1"></i> Previous
            </a>
          </li>
          <li class="page-item active">
            <span class="fb-page-link">{{ $forms->currentPage() }} / {{ $forms->lastPage() }}</span>
          </li>
          <li class="page-item {{ $forms->hasMorePages() ? '' : 'disabled' }}">
            <a class="fb-page-link" href="{{ $forms->nextPageUrl() }}">
              Next <i class="bi bi-chevron-right ms-1"></i>
            </a>
          </li>
        </ul>
      </nav>
    </div>

    @else
    <div class="text-center py-5">
      <div style="width: 56px; height: 56px; border-radius: 50%; background: #F1F5F9; color: #94A3B8; display: inline-flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 12px;">
        <i class="bi bi-clipboard-plus"></i>
      </div>
      <h6 class="fw-bold text-dark mb-1">No forms created yet</h6>
      <p class="text-muted mb-3" style="font-size: 12.5px;">Create your first lead capture form to get started.</p>
      <a href="{{ route('formbuilder.create') }}" class="btn btn-sm text-white" style="border-radius: 8px; font-weight: 600; font-size: 12.5px; background: linear-gradient(135deg, #1D74F9, #A811F7); border: none; padding: 7px 16px;">
        <i class="bi bi-plus-lg me-1"></i> Create Form
      </a>
    </div>
    @endif
  </div>
</div>
@endsection

@push('scripts')
<script>
function filterForms() {
    var input, filter, table, tr, td, i, txtValue;
    input = document.getElementById("search");
    filter = input.value.toUpperCase();
    table = document.getElementById("formsTable");
    if (!table) return;
    tr = table.getElementsByTagName("tr");
    for (i = 0; i < tr.length; i++) {
        td = tr[i].getElementsByTagName("td")[0];
        if (td) {
            txtValue = td.textContent || td.innerText;
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}

async function deleteForm(id, name) {
    if (!confirm(`Are you sure you want to delete "${name}"?`)) {
        return;
    }

    try {
        const res = await fetch(`{{ url('/form-builder') }}/${id}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': `{{ csrf_token() }}`
            }
        });

        const data = await res.json();
        if (res.ok && data.success) {
            location.reload();
        } else {
            throw new Error(data.message || 'Failed to delete form');
        }
    } catch(e) {
        alert('Error: ' + e.message);
    }
}
</script>
@endpush
