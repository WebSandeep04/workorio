@extends('layouts.app')

@section('title', 'Document Management')
@section('page_title', 'Document Management')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ time() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  .doc-workspace,
  .lms-top-bar,
  .modal {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
  }

  .doc-workspace {
    padding: 0 1.25rem 2rem;
  }

  /* ── KPI Summary Cards ── */
  .sm-kpi-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 12px;
    margin-bottom: 14px;
  }
  .sm-kpi-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 13px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .sm-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.05);
  }
  .sm-kpi-icon {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
  }

  /* ── Modern Folder Cards Grid ── */
  .doc-folders-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
    gap: 14px;
  }

  .doc-folder-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 16px;
    display: flex;
    flex-direction: column;
    cursor: pointer;
    position: relative;
    transition: all 0.22s ease;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
  }
  .doc-folder-card:hover {
    transform: translateY(-3px);
    border-color: #CBD5E1;
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.07);
  }

  .doc-folder-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 12px;
  }
  .doc-folder-icon {
    width: 44px;
    height: 44px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
  }

  .doc-folder-title {
    font-size: 15px;
    font-weight: 800;
    color: #0F172A;
    margin: 0 0 4px;
    line-height: 1.3;
  }
  .doc-folder-desc {
    font-size: 12px;
    color: #64748B;
    line-height: 1.45;
    margin: 0 0 14px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 35px;
  }

  .doc-folder-footer {
    margin-top: auto;
    padding-top: 10px;
    border-top: 1px dashed #E2E8F0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
  }

  .doc-stat-pill {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 11px;
    font-weight: 700;
    color: #475569;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 7px;
    padding: 3px 8px;
  }

  .doc-create-card {
    background: #F8FAFD;
    border: 2px dashed #CBD5E1;
    border-radius: 14px;
    padding: 20px 16px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    cursor: pointer;
    min-height: 175px;
    transition: all 0.2s ease;
  }
  .doc-create-card:hover {
    border-color: #1D74F9;
    background: #EFF6FF;
    transform: translateY(-2px);
  }

  /* ── Compact Action Buttons ── */
  .proj-act-btn {
    width: 28px;
    height: 28px;
    border-radius: 7px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    border: 1px solid transparent;
    transition: all 0.15s ease;
    cursor: pointer;
    background: #FFFFFF;
  }
  .proj-act-btn.is-access {
    color: #7C3AED;
    background: #FAF5FF;
    border-color: #EDE9FE;
  }
  .proj-act-btn.is-access:hover {
    background: #7C3AED;
    color: #FFFFFF;
  }
  .proj-act-btn.is-edit {
    color: #1D74F9;
    background: #EFF6FF;
    border-color: #DBEAFE;
  }
  .proj-act-btn.is-edit:hover {
    background: #1D74F9;
    color: #FFFFFF;
  }
  .proj-act-btn.is-delete {
    color: #DC2626;
    background: #FEF2F2;
    border-color: #FEE2E2;
  }
  .proj-act-btn.is-delete:hover {
    background: #DC2626;
    color: #FFFFFF;
  }

  /* ── Hostinger Modals ── */
  .proj-modal .modal-content {
    border-radius: 14px;
    border: 1px solid #E2E8F0;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.16);
  }
  .proj-modal .modal-header {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    color: #FFFFFF;
    padding: 14px 20px;
    border-bottom: none;
  }
  .proj-modal .modal-body {
    background: #F8FAFD;
    padding: 20px;
  }
  .proj-modal .modal-footer {
    background: #FFFFFF;
    border-top: 1px solid #E2E8F0;
    padding: 12px 20px;
  }
  .proj-modal .form-label {
    font-size: 12px;
    font-weight: 700;
    color: #475569;
    margin-bottom: 4px;
  }
  .proj-modal .form-control,
  .proj-modal .form-select {
    border-radius: 8px;
    border-color: #CBD5E1;
    font-size: 13px;
    padding: 7px 12px;
  }
  .proj-modal .form-control:focus,
  .proj-modal .form-select:focus {
    border-color: #1D74F9;
    box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.12);
  }
</style>
@endpush

@section('content')
@php
  $bytes = (int) ($totalStorageBytes ?? 0);
  if ($bytes >= 1073741824) {
      $formattedStorage = number_format($bytes / 1073741824, 2) . ' GB';
  } elseif ($bytes >= 1048576) {
      $formattedStorage = number_format($bytes / 1048576, 2) . ' MB';
  } elseif ($bytes >= 1024) {
      $formattedStorage = number_format($bytes / 1024, 1) . ' KB';
  } else {
      $formattedStorage = $bytes . ' B';
  }

  $colorMap = [
      'primary'   => ['bg' => '#EFF6FF', 'text' => '#1D74F9'],
      'secondary' => ['bg' => '#F1F5F9', 'text' => '#475569'],
      'success'   => ['bg' => '#ECFDF5', 'text' => '#059669'],
      'danger'    => ['bg' => '#FEF2F2', 'text' => '#DC2626'],
      'warning'   => ['bg' => '#FFFBEB', 'text' => '#D97706'],
      'info'      => ['bg' => '#ECFEFF', 'text' => '#0891B2'],
      'light'     => ['bg' => '#F8FAFC', 'text' => '#64748B'],
      'dark'      => ['bg' => '#F1F5F9', 'text' => '#0F172A'],
  ];
@endphp

<div class="container-fluid doc-workspace">
  <div id="alertBox"></div>

  <!-- Workspace Breadcrumb & Header Bar -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / Workforce</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #64748B; font-size: 12px; font-weight: 600;">Documents</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Documents</span>
        <span>Hub</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Organize company folders, policies, client deliverables, and granular team access.</p>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <!-- Segmented Scope Switcher -->
      <div class="lms-ws-tabs">
        <a href="{{ route('document.index') }}" class="lms-ws-tab active" style="text-decoration: none;">
          <i class="bi bi-folder2-open"></i>
          <span>Manage Documents</span>
        </a>
        <a href="{{ route('document.user-access') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-person-check"></i>
          <span>My Documents</span>
        </a>
      </div>

      @if($canManage)
        <button type="button" onclick="openAddCategoryModal()" class="btn btn-sm text-white fw-bold d-inline-flex align-items-center gap-1" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px; height: 36px; padding: 0 15px; font-size: 12.5px; box-shadow: 0 4px 12px rgba(29, 116, 249, 0.28); white-space: nowrap;">
          <i class="bi bi-plus-lg"></i> New Category
        </button>
      @endif
    </div>
  </div>

  <!-- Summary KPI Row -->
  <div class="sm-kpi-row">
    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #EFF6FF; color: #1D74F9;">
        <i class="bi bi-folder2-open"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Categories</div>
        <div style="font-size: 22px; font-weight: 800; color: #1D74F9; line-height: 1.2;">{{ $categories->count() }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Active top-level folders</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #FAF5FF; color: #7C3AED;">
        <i class="bi bi-diagram-3-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Subfolders</div>
        <div style="font-size: 22px; font-weight: 800; color: #7C3AED; line-height: 1.2;">{{ $categories->sum('subcategories_count') }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Organized sections</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #ECFDF5; color: #059669;">
        <i class="bi bi-file-earmark-check-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Active Files</div>
        <div style="font-size: 22px; font-weight: 800; color: #059669; line-height: 1.2;">{{ $categories->sum('documents_count') }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Uploaded documents</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #FFFBEB; color: #D97706;">
        <i class="bi bi-hdd-stack-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Storage Used</div>
        <div style="font-size: 22px; font-weight: 800; color: #D97706; line-height: 1.2;">{{ $formattedStorage }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Total active document size</div>
      </div>
    </div>
  </div>

  <!-- Search Toolbar -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="categorySearch" placeholder="Search categories by name or description..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none; transition: border-color 0.15s ease;">
      </div>
    </div>

    <div class="d-flex align-items-center gap-2">
      <button type="button" id="resetCategorySearch" class="btn btn-sm btn-light border" style="height: 38px; border-radius: 9px; font-size: 12px; font-weight: 600; color: #64748B; padding: 0 14px;">
        <i class="bi bi-arrow-counterclockwise"></i> Reset
      </button>
    </div>
  </div>

  <!-- Categories Folder Grid -->
  <div class="doc-folders-grid" id="categoriesGrid">
    @foreach($categories as $category)
      @php
        $tone = $colorMap[$category->color ?? 'primary'] ?? $colorMap['primary'];
      @endphp
      <div class="doc-folder-card" data-slug="{{ $category->slug }}" data-search="{{ strtolower(($category->name ?? '') . ' ' . ($category->description ?? '')) }}">
        <div class="doc-folder-top">
          <div class="doc-folder-icon" style="background: {{ $tone['bg'] }}; color: {{ $tone['text'] }};">
            <i class="bi {{ $category->icon ?: 'bi-folder-fill' }}"></i>
          </div>
          <span class="badge" style="background: #F8FAFC; color: #64748B; border: 1px solid #E2E8F0; font-size: 10.5px; font-weight: 700;">
            <i class="bi bi-arrow-up-right"></i> Open
          </span>
        </div>

        <h5 class="doc-folder-title text-truncate" title="{{ $category->name }}">{{ $category->name }}</h5>
        <p class="doc-folder-desc" title="{{ $category->description }}">{{ $category->description ?: 'Browse subfolders and shared files inside this category.' }}</p>

        <div class="doc-folder-footer">
          <div class="d-flex align-items-center gap-1 flex-wrap">
            <span class="doc-stat-pill" title="Subfolders">
              <i class="bi bi-folder2 text-primary"></i> {{ $category->subcategories_count ?? 0 }}
            </span>
            <span class="doc-stat-pill" title="Files">
              <i class="bi bi-file-earmark text-success"></i> {{ $category->documents_count ?? 0 }}
            </span>
          </div>

          @if($canManage)
            <div class="d-flex align-items-center gap-1">
              <button type="button"
                      class="proj-act-btn is-access btn-cat-access"
                      data-id="{{ $category->id }}"
                      data-name="{{ $category->name }}"
                      title="Manage User Access">
                <i class="bi bi-shield-lock"></i>
              </button>
              <button type="button"
                      class="proj-act-btn is-edit btn-cat-edit"
                      data-id="{{ $category->id }}"
                      data-name="{{ $category->name }}"
                      data-description="{{ $category->description }}"
                      data-icon="{{ $category->icon ?: 'bi-folder' }}"
                      data-color="{{ $category->color ?: 'primary' }}"
                      data-sort="{{ $category->sort_order ?? 0 }}"
                      title="Edit Category">
                <i class="bi bi-pencil"></i>
              </button>
              <button type="button"
                      class="proj-act-btn is-delete btn-cat-delete"
                      data-id="{{ $category->id }}"
                      data-name="{{ $category->name }}"
                      title="Delete Category">
                <i class="bi bi-trash"></i>
              </button>
            </div>
          @endif
        </div>
      </div>
    @endforeach

    @if($canManage)
      <div class="doc-create-card" onclick="openAddCategoryModal()">
        <div class="sm-kpi-icon mb-2" style="background: #EFF6FF; color: #1D74F9; width: 46px; height: 46px;">
          <i class="bi bi-folder-plus fs-5"></i>
        </div>
        <h6 class="fw-bold text-dark mb-1" style="font-size: 14px;">Create Category</h6>
        <p class="text-muted small mb-0">Add a new top-level document folder</p>
      </div>
    @endif
  </div>

  @if($categories->isEmpty() && !$canManage)
    <div class="text-center py-5 bg-white rounded-3 border mt-2">
      <i class="bi bi-folder2-open text-muted" style="font-size: 40px;"></i>
      <h6 class="mt-2 fw-bold text-dark">No document categories available</h6>
      <p class="text-muted small mb-0">Categories created by your workspace administrator will appear here.</p>
    </div>
  @endif

  <div id="emptyCategorySearch" class="text-center py-5 bg-white rounded-3 border mt-3" style="display: none;">
    <i class="bi bi-search text-muted" style="font-size: 34px;"></i>
    <h6 class="mt-2 fw-bold text-dark">No matching categories</h6>
    <p class="text-muted small mb-0">Try a different keyword or click Reset.</p>
  </div>
</div>

<!-- ── Add Category Modal ── -->
<div class="modal fade proj-modal" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form id="addCategoryForm" class="w-100">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="addCategoryModalLabel" style="font-size: 15.5px;"><i class="bi bi-folder-plus me-1"></i> Create Category</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          @csrf
          <div class="mb-3">
            <label for="category_name" class="form-label">Category Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="category_name" name="name" placeholder="e.g. HR Policies, Client Contracts" required>
          </div>
          <div class="mb-3">
            <label for="category_description" class="form-label">Description</label>
            <textarea class="form-control" id="category_description" name="description" rows="2" placeholder="Optional description..."></textarea>
          </div>
          <div class="row g-2">
            <div class="col-md-5">
              <label for="category_icon" class="form-label">Icon</label>
              <select class="form-select no-nx-select" id="category_icon" name="icon">
                <option value="bi-folder">Folder</option>
                <option value="bi-file-text">Document</option>
                <option value="bi-file-earmark-text">Text Document</option>
                <option value="bi-file-pdf">PDF</option>
                <option value="bi-file-image">Image</option>
                <option value="bi-file-slides">Presentation</option>
                <option value="bi-file-spreadsheet">Spreadsheet</option>
                <option value="bi-file-zip">Archive</option>
                <option value="bi-file-music">Audio</option>
                <option value="bi-file-play">Video</option>
                <option value="bi-file-code">Code</option>
                <option value="bi-file-binary">Binary</option>
              </select>
            </div>
            <div class="col-md-4">
              <label for="category_color" class="form-label">Accent Color</label>
              <select class="form-select no-nx-select" id="category_color" name="color">
                <option value="primary">Blue</option>
                <option value="secondary">Slate</option>
                <option value="success">Emerald</option>
                <option value="danger">Red</option>
                <option value="warning">Amber</option>
                <option value="info">Cyan</option>
                <option value="dark">Dark</option>
              </select>
            </div>
            <div class="col-md-3">
              <label for="category_sort_order" class="form-label">Sort Order</label>
              <input type="number" class="form-control" id="category_sort_order" name="sort_order" min="0" value="0">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-sm text-white fw-bold px-4" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">Create Category</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- ── Edit Category Modal ── -->
<div class="modal fade proj-modal" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form id="editCategoryForm" class="w-100">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="editCategoryModalLabel" style="font-size: 15.5px;"><i class="bi bi-pencil-square me-1"></i> Edit Category</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          @csrf
          <input type="hidden" id="edit_category_id">
          <div class="mb-3">
            <label for="edit_category_name" class="form-label">Category Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="edit_category_name" name="name" required>
          </div>
          <div class="mb-3">
            <label for="edit_category_description" class="form-label">Description</label>
            <textarea class="form-control" id="edit_category_description" name="description" rows="2"></textarea>
          </div>
          <div class="row g-2">
            <div class="col-md-5">
              <label for="edit_category_icon" class="form-label">Icon</label>
              <select class="form-select no-nx-select" id="edit_category_icon" name="icon">
                <option value="bi-folder">Folder</option>
                <option value="bi-file-text">Document</option>
                <option value="bi-file-earmark-text">Text Document</option>
                <option value="bi-file-pdf">PDF</option>
                <option value="bi-file-image">Image</option>
                <option value="bi-file-slides">Presentation</option>
                <option value="bi-file-spreadsheet">Spreadsheet</option>
                <option value="bi-file-zip">Archive</option>
                <option value="bi-file-music">Audio</option>
                <option value="bi-file-play">Video</option>
                <option value="bi-file-code">Code</option>
                <option value="bi-file-binary">Binary</option>
              </select>
            </div>
            <div class="col-md-4">
              <label for="edit_category_color" class="form-label">Accent Color</label>
              <select class="form-select no-nx-select" id="edit_category_color" name="color">
                <option value="primary">Blue</option>
                <option value="secondary">Slate</option>
                <option value="success">Emerald</option>
                <option value="danger">Red</option>
                <option value="warning">Amber</option>
                <option value="info">Cyan</option>
                <option value="dark">Dark</option>
              </select>
            </div>
            <div class="col-md-3">
              <label for="edit_category_sort_order" class="form-label">Sort Order</label>
              <input type="number" class="form-control" id="edit_category_sort_order" name="sort_order" min="0" value="0">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-sm text-white fw-bold px-4" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">Save Changes</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- ── Category Access Settings Modal ── -->
<div class="modal fade proj-modal" id="categorySettingsModal" tabindex="-1" aria-labelledby="categorySettingsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title fw-bold mb-0" id="categorySettingsModalLabel" style="font-size: 15.5px;">
            <i class="bi bi-shield-lock me-1"></i> Access Control: <span id="settingsCategoryName"></span>
          </h5>
          <p class="mb-0 opacity-75" style="font-size: 11.5px;">Select team members permitted to access this category</p>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
          <div class="position-relative flex-grow-1" style="max-width: 340px;">
            <i class="bi bi-search" style="position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 13px;"></i>
            <input type="text" id="searchCategoryUsers" class="form-control form-control-sm" placeholder="Filter users by name or email..." style="padding-left: 32px;">
          </div>
          <div class="form-check m-0">
            <input class="form-check-input" type="checkbox" id="selectAllCategoryUsers">
            <label class="form-check-label small fw-bold text-dark" for="selectAllCategoryUsers">Select All</label>
          </div>
        </div>

        <div class="bg-white border rounded-3 overflow-hidden">
          <div class="table-responsive" style="max-height: 330px; overflow-y: auto;">
            <table class="table table-sm table-hover align-middle m-0">
              <thead class="table-light sticky-top">
                <tr>
                  <th class="text-center" style="width: 50px;">Allow</th>
                  <th>Team Member</th>
                </tr>
              </thead>
              <tbody id="usersList">
                <tr>
                  <td colspan="2" class="text-center py-4 text-muted">
                    <div class="spinner-border spinner-border-sm text-primary me-1" role="status"></div> Loading users...
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-sm text-white fw-bold px-4" id="saveCategorySettingsBtn" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">
          <i class="bi bi-check2-circle me-1"></i> Save Access
        </button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function showAlert(type, message) {
    let isSuccess = (type === 'success');
    let bg = isSuccess ? '#ECFDF5' : '#FEF2F2';
    let border = isSuccess ? '#A7F3D0' : '#FECACA';
    let text = isSuccess ? '#047857' : '#B91C1C';
    let icon = isSuccess ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';

    $('#alertBox').html(`
      <div class="alert d-flex align-items-center justify-content-between mb-3" style="background:${bg}; border:1px solid ${border}; color:${text}; border-radius:10px; font-size:13px; font-weight:600; padding:10px 14px;">
        <div><i class="bi ${icon} me-2"></i>${message}</div>
        <button type="button" class="btn-close btn-sm" onclick="this.parentElement.remove()"></button>
      </div>
    `);
    setTimeout(() => $('#alertBox .alert').fadeOut(400, function() { $(this).remove(); }), 3500);
}

function openDocumentCategory(categorySlug) {
    window.location.href = `/document/${categorySlug}`;
}

function openAddCategoryModal() {
    $('#addCategoryForm')[0].reset();
    $('#addCategoryModal').modal('show');
}

let currentCategoryId = null;

function openCategorySettingsModal(categoryId, categoryName) {
    currentCategoryId = categoryId;
    $('#settingsCategoryName').text(categoryName);
    $('#searchCategoryUsers').val('');
    $('#selectAllCategoryUsers').prop('checked', false);
    $('#categorySettingsModal').modal('show');
    loadUsersForCategory(categoryId);
}

function loadUsersForCategory(categoryId) {
    $('#usersList').html('<tr><td colspan="2" class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-primary me-1"></div> Loading users...</td></tr>');
    $.ajax({
        url: '/document/users',
        type: 'GET',
        data: { category_id: categoryId },
        success: function(response) {
            if (response.success) {
                renderUsersList(response.data || []);
            } else {
                $('#usersList').html('<tr><td colspan="2" class="text-center text-danger py-4">Failed to load users</td></tr>');
            }
        },
        error: function() {
            $('#usersList').html('<tr><td colspan="2" class="text-center text-danger py-4">Error loading users</td></tr>');
        }
    });
}

function renderUsersList(users) {
    if (!users.length) {
        $('#usersList').html('<tr><td colspan="2" class="text-center text-muted py-4">No users found</td></tr>');
        return;
    }

    let html = '';
    users.forEach(user => {
        const checkedAttr = user.is_selected ? 'checked' : '';
        const initial = (user.name || 'U').trim().charAt(0).toUpperCase();
        const searchKey = ((user.name || '') + ' ' + (user.email || '')).toLowerCase().replace(/"/g, '&quot;');
        html += `
          <tr class="cat-user-row" data-search="${searchKey}">
            <td class="text-center">
              <input class="form-check-input user-select-checkbox" type="checkbox" value="${user.id}" id="user_${user.id}" ${checkedAttr}>
            </td>
            <td>
              <label for="user_${user.id}" class="d-flex align-items-center gap-2 m-0 cursor-pointer">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold" style="width:28px;height:28px;font-size:11px;background:#EFF6FF;color:#1D74F9;">${initial}</span>
                <div>
                  <div class="fw-bold text-dark" style="font-size:12.5px;">${user.name}</div>
                  <div class="text-muted" style="font-size:11px;">${user.email || ''}</div>
                </div>
              </label>
            </td>
          </tr>
        `;
    });
    $('#usersList').html(html);
}

$(function () {
    // Card click navigation
    $(document).on('click', '.doc-folder-card', function(e) {
        if ($(e.target).closest('button').length) return;
        const slug = $(this).data('slug');
        if (slug) openDocumentCategory(slug);
    });

    // Search Categories
    function filterCategories() {
        const q = ($('#categorySearch').val() || '').toLowerCase().trim();
        let visible = 0;
        $('.doc-folder-card').each(function() {
            const hay = $(this).data('search') || '';
            const match = !q || hay.includes(q);
            $(this).toggle(match);
            if (match) visible++;
        });
        $('#emptyCategorySearch').toggle(visible === 0 && q.length > 0);
    }

    $('#categorySearch').on('keyup', filterCategories);
    $('#resetCategorySearch').on('click', function() {
        $('#categorySearch').val('');
        filterCategories();
    });

    // Access Settings button
    $(document).on('click', '.btn-cat-access', function(e) {
        e.stopPropagation();
        openCategorySettingsModal($(this).data('id'), $(this).data('name'));
    });

    // Edit Category button
    $(document).on('click', '.btn-cat-edit', function(e) {
        e.stopPropagation();
        $('#edit_category_id').val($(this).data('id'));
        $('#edit_category_name').val($(this).data('name'));
        $('#edit_category_description').val($(this).data('description') || '');
        $('#edit_category_icon').val($(this).data('icon') || 'bi-folder');
        $('#edit_category_color').val($(this).data('color') || 'primary');
        $('#edit_category_sort_order').val($(this).data('sort') ?? 0);
        $('#editCategoryModal').modal('show');
    });

    // Delete Category button
    $(document).on('click', '.btn-cat-delete', function(e) {
        e.stopPropagation();
        const id = $(this).data('id');
        const name = $(this).data('name');
        if (!confirm(`Delete category "${name}"? Categories with subfolders or files cannot be deleted.`)) return;

        $.ajax({
            url: `/document/categories/${id}`,
            type: 'DELETE',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message || 'Category deleted.');
                    setTimeout(() => location.reload(), 600);
                } else {
                    showAlert('error', response.message || 'Failed to delete category.');
                }
            },
            error: function(xhr) {
                const res = xhr.responseJSON || {};
                showAlert('error', res.message || 'Failed to delete category.');
            }
        });
    });

    // Filter Users in Access Modal & Select All
    $('#searchCategoryUsers').on('keyup', function() {
        const q = $(this).val().toLowerCase().trim();
        $('.cat-user-row').each(function() {
            const hay = $(this).data('search') || '';
            $(this).toggle(!q || hay.includes(q));
        });
    });

    $('#selectAllCategoryUsers').on('change', function() {
        const checked = $(this).is(':checked');
        $('.cat-user-row:visible .user-select-checkbox').prop('checked', checked);
    });

    // Save Category User Access
    $('#saveCategorySettingsBtn').on('click', function() {
        const selectedUsers = [];
        $('.user-select-checkbox:checked').each(function() {
            selectedUsers.push($(this).val());
        });

        const $btn = $(this);
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');

        $.ajax({
            url: '/document/category-access',
            type: 'POST',
            data: {
                category_id: currentCategoryId,
                user_ids: selectedUsers
            },
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                $btn.prop('disabled', false).html('<i class="bi bi-check2-circle me-1"></i> Save Access');
                if (response.success) {
                    showAlert('success', `Access updated (${selectedUsers.length} user(s) selected).`);
                    $('#categorySettingsModal').modal('hide');
                } else {
                    showAlert('error', response.message || 'Failed to save category access.');
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html('<i class="bi bi-check2-circle me-1"></i> Save Access');
                const res = xhr.responseJSON || {};
                showAlert('error', res.message || 'Failed to save category access.');
            }
        });
    });

    // Create Category Submit
    $('#addCategoryForm').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const $btn = $(this).find('button[type="submit"]');
        $btn.prop('disabled', true).text('Creating...');

        $.ajax({
            url: '/document/categories',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                $btn.prop('disabled', false).text('Create Category');
                if (response.success) {
                    showAlert('success', response.message);
                    $('#addCategoryModal').modal('hide');
                    setTimeout(() => location.reload(), 700);
                } else {
                    showAlert('error', response.message);
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false).text('Create Category');
                const res = xhr.responseJSON || {};
                showAlert('error', res.message || 'Failed to create category');
            }
        });
    });

    // Edit Category Submit
    $('#editCategoryForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#edit_category_id').val();
        const $btn = $(this).find('button[type="submit"]');
        $btn.prop('disabled', true).text('Saving...');

        $.ajax({
            url: `/document/categories/${id}`,
            type: 'PUT',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                name: $('#edit_category_name').val(),
                description: $('#edit_category_description').val(),
                icon: $('#edit_category_icon').val(),
                color: $('#edit_category_color').val(),
                sort_order: $('#edit_category_sort_order').val()
            },
            success: function(response) {
                $btn.prop('disabled', false).text('Save Changes');
                if (response.success) {
                    showAlert('success', response.message);
                    $('#editCategoryModal').modal('hide');
                    setTimeout(() => location.reload(), 700);
                } else {
                    showAlert('error', response.message);
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false).text('Save Changes');
                const res = xhr.responseJSON || {};
                showAlert('error', res.message || 'Failed to update category');
            }
        });
    });
});
</script>
@endpush
