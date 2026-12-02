@extends('layouts.app')

@section('title', $subcategoryData->name . ' Documents')
@section('page_title', $subcategoryData->name . ' Documents')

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
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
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

  /* ── File Type Icon Badge ── */
  .doc-file-icon {
    width: 36px;
    height: 36px;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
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
    text-decoration: none;
  }
  .proj-act-btn.is-download {
    color: #059669;
    background: #ECFDF5;
    border-color: #A7F3D0;
  }
  .proj-act-btn.is-download:hover {
    background: #059669;
    color: #FFFFFF;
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

  /* ── File Dropzone ── */
  .doc-dropzone {
    border: 1.5px dashed #93C5FD;
    border-radius: 10px;
    background: #FFFFFF;
    padding: 16px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .doc-dropzone:hover {
    border-color: #1D74F9;
    background: #EFF6FF;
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
<div class="container-fluid doc-workspace">
  <div id="alertBox"></div>

  <!-- Workspace Breadcrumb & Header Bar -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / Workforce</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <a href="{{ route('document.index') }}" style="color: #64748B; text-decoration: none; font-weight: 600; font-size: 12px;">Documents</a>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <a href="{{ route('document.show', $categoryData->slug) }}" style="color: #64748B; text-decoration: none; font-weight: 600; font-size: 12px;">{{ $categoryData->name }}</a>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #0F172A; font-size: 12px; font-weight: 700;">{{ $subcategoryData->name }}</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">{{ $subcategoryData->name }}</span>
        <span>Documents</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">{{ $subcategoryData->description ?: 'Upload, download, and manage document permissions.' }}</p>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <a href="{{ route('document.show', $categoryData->slug) }}" class="btn btn-sm btn-light border d-inline-flex align-items-center gap-1" style="height: 36px; border-radius: 9px; font-weight: 600; font-size: 12.5px; color: #475569; padding: 0 12px;">
        <i class="bi bi-arrow-left"></i> Back
      </a>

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
        <button type="button" data-bs-toggle="modal" data-bs-target="#uploadDocumentModal" class="btn btn-sm text-white fw-bold d-inline-flex align-items-center gap-1" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px; height: 36px; padding: 0 15px; font-size: 12.5px; box-shadow: 0 4px 12px rgba(29, 116, 249, 0.28); white-space: nowrap;">
          <i class="bi bi-cloud-upload"></i> Upload Document
        </button>
      @endif
    </div>
  </div>

  <!-- Summary KPI Row -->
  <div class="sm-kpi-row">
    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #EFF6FF; color: #1D74F9;">
        <i class="bi bi-file-earmark-text-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Files</div>
        <div style="font-size: 22px; font-weight: 800; color: #1D74F9; line-height: 1.2;" id="kpiSubDocCount">{{ $documents->count() }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Available in this folder</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #ECFDF5; color: #059669;">
        <i class="bi bi-hdd-stack-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Folder Size</div>
        <div style="font-size: 22px; font-weight: 800; color: #059669; line-height: 1.2;" id="kpiSubDocSize">0 B</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Combined file size</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #FAF5FF; color: #7C3AED;">
        <i class="bi bi-diagram-3-fill"></i>
      </div>
      <div class="min-w-0">
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Directory Path</div>
        <div class="text-truncate" style="font-size: 15px; font-weight: 800; color: #7C3AED; line-height: 1.35;" title="{{ $categoryData->name }} / {{ $subcategoryData->name }}">{{ $categoryData->name }} / {{ $subcategoryData->name }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Category & subfolder</div>
      </div>
    </div>
  </div>

  <!-- Search & Control Bar -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="docSearch" placeholder="Search documents by title, filename, description, uploader..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none; transition: border-color 0.15s ease;">
      </div>
    </div>

    <div class="d-flex align-items-center gap-2">
      <button type="button" id="toggleDocFilterBtn" class="lms-btn-filter" style="display: inline-flex; align-items: center; gap: 6px; height: 38px; padding: 0 14px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.15s ease;">
        <i class="bi bi-sliders2"></i> Filters
        <span id="docFilterCountBadge" style="display: none; padding: 1px 6px; font-size: 10px; border-radius: 10px; background: #1D74F9; color: #fff; font-weight: 700;">0</span>
      </button>
      <button type="button" id="resetDocFiltersBtn" class="btn btn-sm btn-light border" style="height: 38px; border-radius: 9px; font-size: 12px; font-weight: 600; color: #64748B; padding: 0 12px;">
        <i class="bi bi-arrow-counterclockwise"></i> Reset
      </button>
      <button type="button" id="btnRefreshDocs" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" style="height: 38px; border-radius: 9px; font-weight: 600; font-size: 12px; padding: 0 12px;">
        <i class="bi bi-arrow-clockwise"></i> Refresh
      </button>
    </div>
  </div>

  <!-- Collapsible Filter Drawer -->
  <div id="docFilterDrawer" class="lms-filter-drawer" style="display: none; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 14px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);">
    <div class="row g-3">
      <div class="col-md-6">
        <label for="filterDocType" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-file-earmark me-1 text-primary"></i> File Type</label>
        <select id="filterDocType" class="form-select form-select-sm no-nx-select" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All File Types</option>
          <option value="pdf">PDF Documents</option>
          <option value="word">Word Documents (.doc, .docx)</option>
          <option value="sheet">Spreadsheets (.xls, .xlsx, .csv)</option>
          <option value="ppt">Presentations (.ppt, .pptx)</option>
          <option value="image">Images (.jpg, .jpeg, .png, .webp)</option>
          <option value="other">Other Files</option>
        </select>
      </div>
      <div class="col-md-6">
        <label for="filterDocUploader" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-person me-1 text-primary"></i> Uploaded By</label>
        <select id="filterDocUploader" class="form-select form-select-sm no-nx-select" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Uploaders</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Modern Documents Table -->
  <div class="lms-table-wrap">
    <div class="table-responsive" style="max-height: calc(100vh - 280px); overflow-y: auto;">
      <table class="table lms-table align-middle m-0" id="documentTable">
        <thead>
          <tr>
            <th class="ps-3" style="min-width: 240px;">Document</th>
            <th style="min-width: 210px;">Description</th>
            <th style="width: 110px;">File Size</th>
            <th style="min-width: 150px;">Uploaded By</th>
            <th style="width: 130px;">Upload Date</th>
            <th class="text-end pe-3" style="min-width: 155px;">Actions</th>
          </tr>
        </thead>
        <tbody id="documentTableBody">
          <tr>
            <td colspan="6" class="text-center py-5 text-muted">
              <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading documents...
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- ── Upload Document Modal ── -->
<div class="modal fade proj-modal" id="uploadDocumentModal" tabindex="-1" aria-labelledby="uploadDocumentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="uploadDocumentModalLabel" style="font-size: 15.5px;"><i class="bi bi-cloud-upload me-1"></i> Upload {{ $subcategoryData->name }} Document</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="uploadDocumentForm" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label for="title" class="form-label">Document Title <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="title" name="title" placeholder="Enter document title..." required>
          </div>
          <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="2" placeholder="Optional notes about this file..."></textarea>
          </div>
          <div class="mb-2">
            <label for="file" class="form-label">Select File <span class="text-danger">*</span></label>
            <div class="doc-dropzone" onclick="document.getElementById('file').click()">
              <i class="bi bi-cloud-arrow-up text-primary fs-3 d-block mb-1"></i>
              <div class="fw-bold text-dark" style="font-size: 12.5px;" id="uploadFileLabel">Click to browse file</div>
              <div class="text-muted" style="font-size: 11px;">PDF, Word, Excel, PowerPoint, Text or Images (Max 10MB)</div>
              <input type="file" class="d-none" id="file" name="file" required accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.jpg,.jpeg,.png,.csv,.webp">
            </div>
          </div>
          <input type="hidden" name="category" value="{{ $categoryData->id }}">
          <input type="hidden" name="subcategory" value="{{ $subcategoryData->id }}">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-sm text-white fw-bold px-4" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">Upload Document</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ── Edit Document Modal ── -->
<div class="modal fade proj-modal" id="editDocumentModal" tabindex="-1" aria-labelledby="editDocumentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="editDocumentModalLabel" style="font-size: 15.5px;"><i class="bi bi-pencil-square me-1"></i> Edit Document</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editDocumentForm">
        @csrf
        <input type="hidden" id="edit_document_id" name="id">
        <div class="modal-body">
          <div class="mb-3">
            <label for="edit_title" class="form-label">Document Title <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="edit_title" name="title" required>
          </div>
          <div>
            <label for="edit_description" class="form-label">Description</label>
            <textarea class="form-control" id="edit_description" name="description" rows="3"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-sm text-white fw-bold px-4" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">Update Document</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ── Delete Confirmation Modal ── -->
<div class="modal fade proj-modal" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="deleteModalLabel" style="font-size: 15px;"><i class="bi bi-trash me-1"></i> Delete Document</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="mb-2" style="font-size: 13px;">Are you sure you want to delete "<strong id="deleteDocumentTitle"></strong>"?</p>
        <div class="text-danger d-flex align-items-center gap-1" style="font-size: 12px; font-weight: 600;">
          <i class="bi bi-exclamation-triangle-fill"></i>
          <span>This action cannot be undone.</span>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-light border px-3" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-sm btn-danger fw-bold px-3" id="confirmDeleteBtn" style="border-radius: 8px;">Delete</button>
      </div>
    </div>
  </div>
</div>

<!-- ── Document Access Settings Modal ── -->
<div class="modal fade proj-modal" id="documentSettingsModal" tabindex="-1" aria-labelledby="documentSettingsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title fw-bold mb-0" id="documentSettingsModalLabel" style="font-size: 15.5px;">
            <i class="bi bi-shield-lock me-1"></i> Access Control: <span id="settingsDocumentName"></span>
          </h5>
          <p class="mb-0 opacity-75" style="font-size: 11.5px;">Select team members permitted to view and download this document</p>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
          <div class="position-relative flex-grow-1" style="max-width: 340px;">
            <i class="bi bi-search" style="position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 13px;"></i>
            <input type="text" id="searchDocumentUsers" class="form-control form-control-sm" placeholder="Filter users by name or email..." style="padding-left: 32px;">
          </div>
          <div class="form-check m-0">
            <input class="form-check-input" type="checkbox" id="selectAllDocumentUsers">
            <label class="form-check-label small fw-bold text-dark" for="selectAllDocumentUsers">Select All</label>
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
              <tbody id="documentUsersList">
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
        <button type="button" class="btn btn-sm text-white fw-bold px-4" id="saveDocumentSettingsBtn" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px;">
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

function esc(str) {
    return String(str == null ? '' : str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function formatFileSize(bytes) {
    if (!bytes || bytes === 0) return '0 B';
    const k = 1024;
    const sizes = ['B', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function getFileTypeMeta(ext) {
    ext = (ext || '').toLowerCase();
    if (ext === 'pdf') return { cat: 'pdf', icon: 'bi-file-earmark-pdf-fill', bg: '#FEF2F2', color: '#DC2626' };
    if (['doc', 'docx'].includes(ext)) return { cat: 'word', icon: 'bi-file-earmark-word-fill', bg: '#EFF6FF', color: '#1D74F9' };
    if (['xls', 'xlsx', 'csv'].includes(ext)) return { cat: 'sheet', icon: 'bi-file-earmark-spreadsheet-fill', bg: '#ECFDF5', color: '#059669' };
    if (['ppt', 'pptx'].includes(ext)) return { cat: 'ppt', icon: 'bi-file-earmark-slides-fill', bg: '#FFFBEB', color: '#D97706' };
    if (['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'].includes(ext)) return { cat: 'image', icon: 'bi-file-earmark-image-fill', bg: '#FAF5FF', color: '#7C3AED' };
    return { cat: 'other', icon: 'bi-file-earmark-text-fill', bg: '#F1F5F9', color: '#475569' };
}

let allDocuments = [];
let currentDocumentId = null;
let deleteDocumentId = null;

$(document).ready(function() {
    loadDocuments();

    // File picker label update
    $('#file').on('change', function() {
        const fName = (this.files && this.files[0]) ? this.files[0].name : 'Click to browse file';
        $('#uploadFileLabel').text(fName);
    });

    // Filter Drawer Toggle & Reset
    $('#toggleDocFilterBtn').on('click', function() {
        $('#docFilterDrawer').slideToggle(200);
        $(this).toggleClass('active');
    });

    function updateDocFilterBadge() {
        const count = [$('#filterDocType').val(), $('#filterDocUploader').val()].filter(Boolean).length;
        if (count > 0) {
            $('#docFilterCountBadge').text(count).show();
            $('#toggleDocFilterBtn').css({'border-color': '#1D74F9', 'color': '#1D74F9'});
        } else {
            $('#docFilterCountBadge').hide();
            $('#toggleDocFilterBtn').css({'border-color': '#E2E8F0', 'color': '#475569'});
        }
    }

    $('#resetDocFiltersBtn').on('click', function() {
        $('#docSearch, #filterDocType, #filterDocUploader').val('');
        updateDocFilterBadge();
        filterAndDisplayDocuments();
    });

    $('#filterDocType, #filterDocUploader').on('change', function() {
        updateDocFilterBadge();
        filterAndDisplayDocuments();
    });

    $('#docSearch').on('keyup', filterAndDisplayDocuments);
    $('#btnRefreshDocs').on('click', loadDocuments);

    // Forms & Modals
    $('#uploadDocumentForm').on('submit', function(e) {
        e.preventDefault();
        uploadDocument();
    });

    $('#editDocumentForm').on('submit', function(e) {
        e.preventDefault();
        updateDocument();
    });

    $('#confirmDeleteBtn').on('click', deleteDocument);

    $(document).on('click', '.edit-btn', function() {
        openEditModal($(this).data('id'), $(this).data('title'), $(this).data('description'));
    });

    $(document).on('click', '.delete-btn', function() {
        openDeleteModal($(this).data('id'), $(this).data('title'));
    });

    $(document).on('click', '.btn-doc-settings', function() {
        openDocumentSettingsModal($(this).data('id'), $(this).data('title'));
    });

    // User Search & Select All inside Access Modal
    $('#searchDocumentUsers').on('keyup', function() {
        const q = $(this).val().toLowerCase().trim();
        $('.doc-user-row').each(function() {
            const hay = $(this).data('search') || '';
            $(this).toggle(!q || hay.includes(q));
        });
    });

    $('#selectAllDocumentUsers').on('change', function() {
        const checked = $(this).is(':checked');
        $('.doc-user-row:visible .document-user-select-checkbox').prop('checked', checked);
    });

    $('#saveDocumentSettingsBtn').on('click', function() {
        const selectedUsers = [];
        $('.document-user-select-checkbox:checked').each(function() {
            selectedUsers.push($(this).val());
        });

        const $btn = $(this);
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');

        $.ajax({
            url: '/document/document-access',
            type: 'POST',
            data: {
                document_id: currentDocumentId,
                user_ids: selectedUsers
            },
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                $btn.prop('disabled', false).html('<i class="bi bi-check2-circle me-1"></i> Save Access');
                if (response.success) {
                    showAlert('success', `Access updated (${selectedUsers.length} user(s) selected).`);
                    $('#documentSettingsModal').modal('hide');
                } else {
                    showAlert('error', response.message || 'Failed to save document access');
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html('<i class="bi bi-check2-circle me-1"></i> Save Access');
                const res = xhr.responseJSON || {};
                showAlert('error', res.message || 'Failed to save document access');
            }
        });
    });
});

function loadDocuments() {
    $('#documentTableBody').html('<tr><td colspan="6" class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Loading documents...</td></tr>');
    $.ajax({
        url: '{{ route("document.fetch") }}',
        method: 'GET',
        data: {
            category: '{{ $categoryData->slug }}',
            subcategory: '{{ $subcategoryData->slug }}'
        },
        success: function(response) {
            if (response.success && response.data) {
                allDocuments = response.data;
                populateUploaderFilter(allDocuments);
                updateKPIs(allDocuments);
                filterAndDisplayDocuments();
            } else {
                showAlert('error', 'Failed to load documents');
            }
        },
        error: function() {
            $('#documentTableBody').html('<tr><td colspan="6" class="text-center py-4 text-danger">Failed to load documents.</td></tr>');
            showAlert('error', 'Failed to load documents. Please try again.');
        }
    });
}

function updateKPIs(docs) {
    $('#kpiSubDocCount').text(docs.length);
    let totalBytes = docs.reduce((acc, d) => acc + (parseInt(d.file_size, 10) || 0), 0);
    $('#kpiSubDocSize').text(formatFileSize(totalBytes));
}

function populateUploaderFilter(docs) {
    const prev = $('#filterDocUploader').val();
    const uploaders = [...new Set(docs.map(d => d.uploader_name).filter(Boolean))].sort();
    let html = '<option value="">All Uploaders</option>';
    uploaders.forEach(name => {
        html += `<option value="${esc(name)}">${esc(name)}</option>`;
    });
    $('#filterDocUploader').html(html);
    if (prev && uploaders.includes(prev)) $('#filterDocUploader').val(prev);
}

function filterAndDisplayDocuments() {
    const q = ($('#docSearch').val() || '').toLowerCase().trim();
    const typeFilter = $('#filterDocType').val();
    const uploaderFilter = $('#filterDocUploader').val();

    const filtered = allDocuments.filter(doc => {
        if (q) {
            const hay = `${doc.title || ''} ${doc.original_filename || ''} ${doc.description || ''} ${doc.uploader_name || ''}`.toLowerCase();
            if (!hay.includes(q)) return false;
        }
        if (typeFilter) {
            const meta = getFileTypeMeta(doc.file_extension);
            if (meta.cat !== typeFilter) return false;
        }
        if (uploaderFilter && doc.uploader_name !== uploaderFilter) {
            return false;
        }
        return true;
    });

    displayDocuments(filtered);
}

function displayDocuments(documents) {
    const tbody = $('#documentTableBody');
    if (!documents.length) {
        tbody.html(`
          <tr>
            <td colspan="6" class="text-center py-5 text-muted">
              <i class="bi bi-file-earmark-x fs-3 d-block mb-2"></i>
              No documents found.@if($canManage) Upload your first document!@endif
            </td>
          </tr>
        `);
        return;
    }

    let html = '';
    documents.forEach(function(doc) {
        const uploadDate = new Date(doc.created_at).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
        const meta = getFileTypeMeta(doc.file_extension);
        const extBadge = doc.file_extension ? `<span class="badge ms-1" style="background:${meta.bg}; color:${meta.color}; font-size:9.5px; font-weight:800;">.${esc(doc.file_extension.toUpperCase())}</span>` : '';
        const uploaderInitial = (doc.uploader_name || 'U').trim().charAt(0).toUpperCase();

        html += `
          <tr>
            <td class="ps-3">
              <div class="d-flex align-items-center gap-2">
                <div class="doc-file-icon" style="background:${meta.bg}; color:${meta.color};">
                  <i class="bi ${meta.icon}"></i>
                </div>
                <div class="min-w-0">
                  <div class="fw-bold text-dark d-flex align-items-center" style="font-size: 13px;">
                    <span class="text-truncate" style="max-width: 220px;" title="${esc(doc.title)}">${esc(doc.title)}</span>${extBadge}
                  </div>
                  ${doc.original_filename ? `<div class="text-muted text-truncate" style="max-width: 240px; font-size: 11px;">${esc(doc.original_filename)}</div>` : ''}
                </div>
              </div>
            </td>
            <td><span class="text-secondary d-inline-block text-truncate" style="max-width: 240px; font-size: 12.5px;" title="${esc(doc.description || '')}">${esc(doc.description || '—')}</span></td>
            <td><span class="badge" style="background:#F8FAFC; color:#334155; border:1px solid #E2E8F0; font-weight:700; font-size:11.5px;">${esc(doc.formatted_file_size || formatFileSize(doc.file_size))}</span></td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold" style="width:24px;height:24px;font-size:10.5px;background:#EFF6FF;color:#1D74F9;">${esc(uploaderInitial)}</span>
                <span class="text-dark fw-semibold" style="font-size:12.5px;">${esc(doc.uploader_name || 'Unknown')}</span>
              </div>
            </td>
            <td><span class="text-muted fw-semibold" style="font-size:12px;">${uploadDate}</span></td>
            <td class="text-end pe-3">
              <div class="d-inline-flex align-items-center gap-1">
                <a href="/document/${doc.id}/download" class="proj-act-btn is-download" target="_blank" title="Download File">
                  <i class="bi bi-download"></i>
                </a>
                @if($canManage)
                <button type="button" class="proj-act-btn is-access btn-doc-settings" data-id="${doc.id}" data-title="${esc(doc.title)}" title="Manage User Access">
                  <i class="bi bi-shield-lock"></i>
                </button>
                <button type="button" class="proj-act-btn is-edit edit-btn" data-id="${doc.id}" data-title="${esc(doc.title)}" data-description="${esc(doc.description || '')}" title="Edit Document">
                  <i class="bi bi-pencil"></i>
                </button>
                <button type="button" class="proj-act-btn is-delete delete-btn" data-id="${doc.id}" data-title="${esc(doc.title)}" title="Delete Document">
                  <i class="bi bi-trash"></i>
                </button>
                @endif
              </div>
            </td>
          </tr>
        `;
    });
    tbody.html(html);
}

function uploadDocument() {
    const formData = new FormData($('#uploadDocumentForm')[0]);
    const $btn = $('#uploadDocumentForm button[type="submit"]');
    $btn.prop('disabled', true).text('Uploading...');

    $.ajax({
        url: '{{ route("document.store") }}',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        success: function(response) {
            $btn.prop('disabled', false).text('Upload Document');
            if (response.success) {
                showAlert('success', response.message);
                $('#uploadDocumentModal').modal('hide');
                $('#uploadDocumentForm')[0].reset();
                $('#uploadFileLabel').text('Click to browse file');
                loadDocuments();
            }
        },
        error: function(xhr) {
            $btn.prop('disabled', false).text('Upload Document');
            const res = xhr.responseJSON || {};
            showAlert('error', res.message || 'Failed to upload document');
        }
    });
}

function openEditModal(id, title, description) {
    currentDocumentId = id;
    $('#edit_document_id').val(id);
    $('#edit_title').val(title);
    $('#edit_description').val(description || '');
    $('#editDocumentModal').modal('show');
}

function openDeleteModal(id, title) {
    deleteDocumentId = id;
    $('#deleteDocumentTitle').text(title);
    $('#deleteModal').modal('show');
}

function updateDocument() {
    const $btn = $('#editDocumentForm button[type="submit"]');
    $btn.prop('disabled', true).text('Updating...');

    $.ajax({
        url: `/document/${currentDocumentId}`,
        method: 'PUT',
        data: {
            title: $('#edit_title').val(),
            description: $('#edit_description').val(),
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            $btn.prop('disabled', false).text('Update Document');
            if (response.success) {
                showAlert('success', response.message);
                $('#editDocumentModal').modal('hide');
                loadDocuments();
            }
        },
        error: function(xhr) {
            $btn.prop('disabled', false).text('Update Document');
            const res = xhr.responseJSON || {};
            showAlert('error', res.message || 'Failed to update document');
        }
    });
}

function deleteDocument() {
    const $btn = $('#confirmDeleteBtn');
    $btn.prop('disabled', true).text('Deleting...');

    $.ajax({
        url: `/document/${deleteDocumentId}`,
        method: 'DELETE',
        data: { _token: '{{ csrf_token() }}', _method: 'DELETE' },
        success: function(response) {
            $btn.prop('disabled', false).text('Delete');
            if (response.success) {
                showAlert('success', response.message);
                $('#deleteModal').modal('hide');
                loadDocuments();
            }
        },
        error: function(xhr) {
            $btn.prop('disabled', false).text('Delete');
            const res = xhr.responseJSON || {};
            showAlert('error', res.message || 'Failed to delete document');
        }
    });
}

function openDocumentSettingsModal(documentId, documentName) {
    currentDocumentId = documentId;
    $('#settingsDocumentName').text(documentName);
    $('#searchDocumentUsers').val('');
    $('#selectAllDocumentUsers').prop('checked', false);
    $('#documentSettingsModal').modal('show');
    loadUsersForDocument(documentId);
}

function loadUsersForDocument(documentId) {
    $('#documentUsersList').html('<tr><td colspan="2" class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-primary me-1"></div> Loading users...</td></tr>');
    $.ajax({
        url: '/document/document-users',
        type: 'GET',
        data: { document_id: documentId },
        success: function(response) {
            if (response.success) {
                renderDocumentUsersList(response.data || []);
            } else {
                $('#documentUsersList').html('<tr><td colspan="2" class="text-center text-danger py-4">Failed to load users</td></tr>');
            }
        },
        error: function() {
            $('#documentUsersList').html('<tr><td colspan="2" class="text-center text-danger py-4">Error loading users</td></tr>');
        }
    });
}

function renderDocumentUsersList(users) {
    if (!users.length) {
        $('#documentUsersList').html('<tr><td colspan="2" class="text-center text-muted py-4">No users found</td></tr>');
        return;
    }

    let html = '';
    users.forEach(user => {
        const checkedAttr = user.is_selected ? 'checked' : '';
        const initial = (user.name || 'U').trim().charAt(0).toUpperCase();
        const searchKey = ((user.name || '') + ' ' + (user.email || '')).toLowerCase().replace(/"/g, '&quot;');
        html += `
          <tr class="doc-user-row" data-search="${searchKey}">
            <td class="text-center">
              <input class="form-check-input document-user-select-checkbox" type="checkbox" value="${user.id}" id="document_user_${user.id}" ${checkedAttr}>
            </td>
            <td>
              <label for="document_user_${user.id}" class="d-flex align-items-center gap-2 m-0 cursor-pointer">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold" style="width:28px;height:28px;font-size:11px;background:#EFF6FF;color:#1D74F9;">${esc(initial)}</span>
                <div>
                  <div class="fw-bold text-dark" style="font-size:12.5px;">${esc(user.name)}</div>
                  <div class="text-muted" style="font-size:11px;">${esc(user.email || '')}</div>
                </div>
              </label>
            </td>
          </tr>
        `;
    });
    $('#documentUsersList').html(html);
}
</script>
@endpush
