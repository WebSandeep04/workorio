@extends('layouts.app')

@section('title', 'Form Builder')
@section('page_title', 'Form Builder - Lead Forms')

@push('styles')
<style>
  .fb-action-btn {
    width: 32px;
    height: 32px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    border: none;
    font-size: 13.5px;
    transition: opacity 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
    text-decoration: none;
    cursor: pointer;
  }

  .fb-action-view,
  .fb-action-config,
  .fb-action-edit {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    color: #FFFFFF !important;
    box-shadow: 0 2px 8px rgba(29, 116, 249, 0.24);
  }
  .fb-action-view:hover,
  .fb-action-config:hover,
  .fb-action-edit:hover {
    opacity: 0.92;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(168, 17, 247, 0.32);
    color: #FFFFFF !important;
  }

  .fb-action-del {
    background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
    color: #FFFFFF !important;
    box-shadow: 0 2px 8px rgba(239, 68, 68, 0.24);
  }
  .fb-action-del:hover {
    opacity: 0.92;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.32);
    color: #FFFFFF !important;
  }

  .data-table-card .custom-table tbody td:last-child {
    max-width: none !important;
    overflow: visible !important;
    white-space: nowrap !important;
  }

  @media (max-width: 768px) {
    .summary-cards .sc {
      max-width: 100% !important;
      width: 100% !important;
    }
  }

  .badge-field-count {
    display: inline-flex;
    align-items: center;
    padding: 4px 10px;
    border-radius: 999px;
    background: #EEF4FF;
    border: 1px solid #D5E3FF;
    color: #1D74F9;
    font-weight: 600;
    font-size: 11.5px;
  }
</style>
@endpush

@section('content')
<div class="container-fluid px-2">

  @if(!empty($needs_migration))
  <div class="alert alert-warning d-flex align-items-center mb-3" style="border-radius: 12px;" role="alert">
    <i class="bi bi-exclamation-triangle me-2"></i>
    <div>
      Form Builder table is not created yet. Please run <code>php artisan migrate</code> and reload this page.
    </div>
  </div>
  @endif

  <!-- Summary Card -->
  <div class="summary-cards mb-3">
    <div class="sc" style="max-width: 260px;">
      <div class="sc-top">
        <span class="sc-label">Total Forms</span>
        <span class="sc-icon c-violet">
          <i class="bi bi-ui-checks-grid"></i>
        </span>
      </div>
      <div class="sc-val">{{ $forms->total() }}</div>
      <div class="sc-foot">
        <span class="sc-pill p-violet">Active</span>
        <span class="sc-arrow">&rarr;</span>
      </div>
    </div>
  </div>

  <!-- Inline Toolbar: Title + Search + Create Button -->
  <div class="lms-toolbar-row">
    <div class="d-flex align-items-center gap-2" style="white-space: nowrap;">
      <span class="fw-bold" style="font-size: 14px; color: #1D1E20;">Lead Forms</span>
    </div>
    <div class="table-search-field" style="min-width: 220px;">
      <i class="bi bi-search"></i>
      <input type="text" id="search" placeholder="Search forms..." onkeyup="filterForms()" />
    </div>
    <div class="lms-toolbar-actions">
      <a href="{{ route('formbuilder.create') }}" class="table-search-btn text-decoration-none">
        <i class="bi bi-plus-lg me-1"></i> Create Form
      </a>
    </div>
  </div>

  <!-- Data Table -->
  <div class="modern-card data-table-card">
    <div class="modern-card-body">
      @if($forms->count() > 0)
      <div class="table-responsive">
        <table class="table custom-table" id="formsTable">
          <thead>
            <tr>
              <th class="text-start ps-3">Form Name</th>
              <th>Fields Count</th>
              <th>Created At</th>
              <th>Last Updated</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($forms as $form)
            <tr>
              <td class="text-start ps-3">
                <div class="fw-semibold text-dark">{{ $form->name }}</div>
              </td>
              <td>
                <span class="badge-field-count">{{ count($form->fields ?? []) }} fields</span>
              </td>
              <td>{{ $form->created_at->format('d M Y') }}</td>
              <td>
                {{ $form->updated_at->format('d M Y') }} <small class="text-muted">{{ $form->updated_at->format('h:i A') }}</small>
              </td>
              <td>
                <div class="d-inline-flex align-items-center gap-1">
                  <a href="{{ route('formbuilder.view', $form->id) }}" class="fb-action-btn fb-action-view" title="View & Embed" data-bs-toggle="tooltip">
                    <i class="bi bi-code-slash"></i>
                  </a>
                  <a href="{{ route('formbuilder.config', $form->id) }}" class="fb-action-btn fb-action-config" title="Database Config" data-bs-toggle="tooltip">
                    <i class="bi bi-database-gear"></i>
                  </a>
                  <a href="{{ route('formbuilder.edit', $form->id) }}" class="fb-action-btn fb-action-edit" title="Edit Form" data-bs-toggle="tooltip">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <button type="button" class="fb-action-btn fb-action-del web-ripple" onclick="deleteForm({{ $form->id }}, '{{ addslashes($form->name) }}')" title="Delete" data-bs-toggle="tooltip">
                    <i class="bi bi-trash"></i>
                  </button>
                </div>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="lms-table-foot">
        <div class="table-range-meta">
          Page {{ $forms->currentPage() }} of {{ $forms->lastPage() }} • Showing {{ $forms->firstItem() }}-{{ $forms->lastItem() }} of {{ $forms->total() }}
        </div>
        <nav>
          <ul class="pagination mb-0">
            <li class="page-item {{ $forms->onFirstPage() ? 'disabled' : '' }}">
              <a class="page-link" href="{{ $forms->previousPageUrl() }}"><i class="bi bi-chevron-left"></i> Previous</a>
            </li>
            <li class="page-item active">
              <span class="page-link">{{ $forms->currentPage() }} / {{ $forms->lastPage() }}</span>
            </li>
            <li class="page-item {{ $forms->hasMorePages() ? '' : 'disabled' }}">
              <a class="page-link" href="{{ $forms->nextPageUrl() }}">Next <i class="bi bi-chevron-right"></i></a>
            </li>
          </ul>
        </nav>
      </div>
      @else
      <div class="text-center py-5">
        <div class="mb-3">
          <i class="bi bi-clipboard-plus text-primary opacity-25" style="font-size: 4rem;"></i>
        </div>
        <h5 class="text-secondary fw-semibold">No forms created yet</h5>
        <p class="text-muted small mb-4">Create your first lead form to get started.</p>
        <a href="{{ route('formbuilder.create') }}" class="table-search-btn text-decoration-none">
          <i class="bi bi-plus-lg me-1"></i> Create Form
        </a>
      </div>
      @endif
    </div>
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
