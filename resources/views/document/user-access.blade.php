@extends('layouts.app')

@section('title', 'My Document Access')
@section('page_title', 'My Document Access')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ time() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  .doc-workspace,
  .lms-top-bar {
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

  /* ── Folder Cards Grid ── */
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
</style>
@endpush

@section('content')
@php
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

  $totalSubfolders = $categories->sum(function ($c) {
      return $c->subcategories_count ?? ($c->subcategories ? $c->subcategories->count() : 0);
  });
  $totalFiles = $categories->sum(function ($c) {
      return $c->documents_count ?? 0;
  });
@endphp

<div class="container-fluid doc-workspace">
  <div id="alertBox"></div>

  <!-- Workspace Breadcrumb & Header Bar -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / Workforce</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #64748B; font-size: 12px; font-weight: 600;">My Documents</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; flex-wrap: wrap; gap: 8px;">
        <span class="lms-grad-word">My</span>
        <span>Documents</span>
        @if(!empty($isAdmin))
          <span class="badge" style="background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0; font-size: 11px; font-weight: 700; padding: 4px 9px; border-radius: 999px;">
            <i class="bi bi-shield-check me-1"></i> Admin Full Access
          </span>
        @endif
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">
        Signed in as <strong class="text-dark">{{ $user->name }}</strong> ({{ $user->email }})
      </p>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <div class="lms-ws-tabs">
        @if($canManage ?? false)
          <a href="{{ route('document.index') }}" class="lms-ws-tab" style="text-decoration: none;">
            <i class="bi bi-folder2-open"></i>
            <span>Manage Documents</span>
          </a>
        @endif
        <a href="{{ route('document.user-access') }}" class="lms-ws-tab active" style="text-decoration: none;">
          <i class="bi bi-person-check"></i>
          <span>My Documents</span>
        </a>
      </div>
    </div>
  </div>

  <!-- Summary KPI Row -->
  <div class="sm-kpi-row">
    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #EFF6FF; color: #1D74F9;">
        <i class="bi bi-folder2-open"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Accessible Categories</div>
        <div style="font-size: 22px; font-weight: 800; color: #1D74F9; line-height: 1.2;">{{ $categories->count() }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Folders shared with you</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #FAF5FF; color: #7C3AED;">
        <i class="bi bi-diagram-3-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Accessible Subfolders</div>
        <div style="font-size: 22px; font-weight: 800; color: #7C3AED; line-height: 1.2;">{{ $totalSubfolders }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Permitted sections</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #ECFDF5; color: #059669;">
        <i class="bi bi-file-earmark-check-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Shared Files</div>
        <div style="font-size: 22px; font-weight: 800; color: #059669; line-height: 1.2;">{{ $totalFiles }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Available to view & download</div>
      </div>
    </div>
  </div>

  <!-- Search Toolbar -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="myDocCategorySearch" placeholder="Search accessible folders..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none; transition: border-color 0.15s ease;">
      </div>
    </div>

    <div class="d-flex align-items-center gap-2">
      <button type="button" id="resetMyDocSearch" class="btn btn-sm btn-light border" style="height: 38px; border-radius: 9px; font-size: 12px; font-weight: 600; color: #64748B; padding: 0 14px;">
        <i class="bi bi-arrow-counterclockwise"></i> Reset
      </button>
    </div>
  </div>

  @if($categories->isEmpty())
    <div class="text-center py-5 bg-white rounded-3 border">
      <div class="sm-kpi-icon mx-auto mb-2" style="background: #EFF6FF; color: #1D74F9; width: 52px; height: 52px;">
        <i class="bi bi-folder-lock fs-4"></i>
      </div>
      <h6 class="fw-bold text-dark mb-1">No accessible documents yet</h6>
      <p class="text-muted small mb-0">Once an administrator grants you access to categories or files, they will appear here.</p>
    </div>
  @else
    <div class="doc-folders-grid" id="myCategoriesGrid">
      @foreach($categories as $category)
        @php
          $tone = $colorMap[$category->color ?? 'primary'] ?? $colorMap['primary'];
          $subCount = $category->subcategories_count ?? ($category->subcategories ? $category->subcategories->count() : 0);
          $docCount = $category->documents_count ?? 0;
        @endphp
        <div class="doc-folder-card" onclick="openCategory('{{ $category->slug }}')" data-search="{{ strtolower(($category->name ?? '') . ' ' . ($category->description ?? '')) }}">
          <div class="doc-folder-top">
            <div class="doc-folder-icon" style="background: {{ $tone['bg'] }}; color: {{ $tone['text'] }};">
              <i class="bi {{ $category->icon ?: 'bi-folder-fill' }}"></i>
            </div>
            <span class="badge" style="background: #F8FAFC; color: #64748B; border: 1px solid #E2E8F0; font-size: 10.5px; font-weight: 700;">
              <i class="bi bi-arrow-up-right"></i> Open
            </span>
          </div>

          <h5 class="doc-folder-title text-truncate" title="{{ $category->name }}">{{ $category->name }}</h5>
          <p class="doc-folder-desc" title="{{ $category->description }}">{{ $category->description ?: 'Open category to view shared subfolders and files.' }}</p>

          <div class="doc-folder-footer">
            <div class="d-flex align-items-center gap-1 flex-wrap">
              <span class="doc-stat-pill">
                <i class="bi bi-folder2 text-primary"></i> {{ $subCount }} Subfolders
              </span>
              <span class="doc-stat-pill">
                <i class="bi bi-file-earmark text-success"></i> {{ $docCount }} Files
              </span>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <div id="emptyMyDocSearch" class="text-center py-5 bg-white rounded-3 border mt-3" style="display: none;">
      <i class="bi bi-search text-muted" style="font-size: 34px;"></i>
      <h6 class="mt-2 fw-bold text-dark">No matching categories</h6>
      <p class="text-muted small mb-0">Try a different keyword or click Reset.</p>
    </div>
  @endif
</div>
@endsection

@push('scripts')
<script>
function openCategory(categorySlug) {
    window.location.href = '{{ url("/document") }}/' + categorySlug;
}

$(function() {
    function filterMyDocs() {
        const q = ($('#myDocCategorySearch').val() || '').toLowerCase().trim();
        let visible = 0;
        $('#myCategoriesGrid .doc-folder-card').each(function() {
            const hay = $(this).data('search') || '';
            const match = !q || hay.includes(q);
            $(this).toggle(match);
            if (match) visible++;
        });
        $('#emptyMyDocSearch').toggle(visible === 0 && q.length > 0);
    }

    $('#myDocCategorySearch').on('keyup', filterMyDocs);
    $('#resetMyDocSearch').on('click', function() {
        $('#myDocCategorySearch').val('');
        filterMyDocs();
    });
});
</script>
@endpush
