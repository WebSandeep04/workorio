@extends('layouts.app')

@section('title', 'Email Alerts & Recipient Mapping')
@section('page_title', 'Email Alerts & Recipient Mapping')

@push('styles')
<style>
    .email-alerts-container {
        padding: 0.75rem;
        background: transparent;
    }
    .alerts-count-badge {
        background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
        color: #fff;
        font-size: 0.82rem;
        font-weight: 600;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 3px 10px rgba(29, 116, 249, 0.24);
        white-space: nowrap;
    }
    .metric-card {
        background: #fff;
        border-radius: 12px;
        padding: 0.9rem 1rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }
    .matrix-table-card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
    }
    .matrix-table-card .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .matrix-table {
        margin-bottom: 0;
        font-size: 0.85rem;
    }
    .matrix-table th {
        background: #f8fafc;
        color: #1e293b;
        font-weight: 600;
        vertical-align: middle;
        padding: 0.8rem 0.9rem;
        border-bottom: 1px solid #e2e8f0;
    }
    .matrix-table td {
        vertical-align: middle;
        padding: 0.65rem 0.9rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .matrix-table tbody tr:hover {
        background-color: #f8faff;
    }
    .user-sticky-col {
        position: sticky;
        left: 0;
        background: #fff;
        z-index: 2;
        min-width: 245px;
        max-width: 245px;
        box-shadow: 2px 0 8px rgba(15, 23, 42, 0.04);
    }
    .matrix-table th.user-sticky-col {
        z-index: 3;
        background: #f8fafc;
    }
    .user-info-text {
        line-height: 1.3;
    }
    .user-name {
        font-weight: 600;
        color: #0f172a;
        font-size: 0.85rem;
    }
    .user-email {
        font-size: 0.75rem;
        color: #64748b;
    }
    .user-meta {
        font-size: 0.7rem;
        color: #94a3b8;
    }
    .column-header-box {
        min-width: 195px;
        max-width: 195px;
        white-space: normal;
    }
    .badge-category {
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #1D74F9;
        background: rgba(29, 116, 249, 0.1);
        padding: 2px 8px;
        border-radius: 999px;
        display: inline-block;
    }
    .badge-time {
        font-size: 0.7rem;
        color: #7c3aed;
        background: #f5f3ff;
        padding: 2px 7px;
        border-radius: 6px;
        font-weight: 600;
    }
    .checkbox-cell {
        vertical-align: middle;
    }
    .recipient-toggle {
        cursor: pointer;
        width: 1.15rem;
        height: 1.15rem;
        border-radius: 5px;
        border-color: #cbd5e1;
    }
    .recipient-toggle:checked,
    .matrix-table .form-check-input:checked {
        background-color: #1D74F9 !important;
        border-color: #1D74F9 !important;
    }
    .recipient-toggle:focus,
    .matrix-table .form-check-input:focus {
        box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.18) !important;
    }
    .nav-tabs-modern {
        border: 1px solid #e2e8f0;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 12px;
        gap: 4px;
        display: flex;
        flex-wrap: nowrap;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }
    .nav-tabs-modern::-webkit-scrollbar {
        display: none;
    }
    .nav-tabs-modern .nav-item {
        flex-shrink: 0;
    }
    .nav-tabs-modern .nav-link {
        border: none !important;
        color: #475569;
        font-weight: 600;
        font-size: 0.83rem;
        padding: 0.5rem 0.95rem;
        border-radius: 9px !important;
        background: transparent;
        transition: all 0.18s ease;
        white-space: nowrap;
    }
    .nav-tabs-modern .nav-link:hover {
        color: #0f172a;
        background: rgba(255, 255, 255, 0.7);
    }
    .nav-tabs-modern .nav-link.active {
        color: #ffffff !important;
        background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%) !important;
        box-shadow: 0 3px 10px rgba(29, 116, 249, 0.24);
    }
    .loading-overlay {
        position: relative;
    }
    .loading-overlay::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(255, 255, 255, 0.65);
        z-index: 10;
        border-radius: 12px;
    }
    @media (max-width: 768px) {
        .email-alerts-container {
            padding: 0.45rem;
        }
        .user-sticky-col {
            min-width: 185px;
            max-width: 185px;
        }
        .column-header-box {
            min-width: 175px;
            max-width: 175px;
        }
    }
</style>
@endpush

@section('content')
<div class="email-alerts-container">
    <!-- Header Page Row -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-envelope-check-fill me-2" style="color: #1D74F9;"></i>Email Alerts & Recipient Mapping
            </h5>
            <small class="text-muted">Manage company-wide automated daily reports and select which users receive each email.</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="alerts-count-badge">
                <i class="bi bi-clock"></i> {{ count($alerts) }} Automated Reports Configured
            </span>
        </div>
    </div>

    <!-- Filters & Search Bar (AJAX Enabled) -->
    <div class="metric-card mb-3">
        <form id="filterMatrixForm" class="row g-2 align-items-center">
            <div class="col-12 col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" id="searchFilter" name="search" class="form-control" placeholder="Search employee name, code, or email..." value="{{ request('search') }}" autocomplete="off">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select id="branchFilter" name="branch_id" class="form-select form-select-sm">
                    <option value="">All Branches</option>
                    @foreach($branches as $b)
                        <option value="{{ $b->id }}" {{ request('branch_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <select id="deptFilter" name="department_id" class="form-select form-select-sm">
                    <option value="">All Departments</option>
                    @foreach($departments as $d)
                        <option value="{{ $d->id }}" {{ request('department_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex justify-content-end">
                <button type="button" id="btnResetFilters" class="btn btn-sm btn-outline-secondary w-100" title="Reset Filters" style="border-radius: 8px; min-height: 32px; font-weight: 600;">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                </button>
            </div>
        </form>
    </div>

    <!-- Category Tabs Navigation -->
    <ul class="nav nav-tabs nav-tabs-modern mb-3" id="emailCategoryTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active category-filter-tab" data-category="all" href="#tab-all" role="tab">
                <i class="bi bi-grid-3x3-gap-fill me-1"></i> All Reports ({{ count($alerts) }})
            </a>
        </li>
        @foreach($categories as $categoryName => $catAlerts)
            <li class="nav-item">
                <a class="nav-link category-filter-tab" data-category="{{ Str::slug($categoryName) }}" href="#tab-{{ Str::slug($categoryName) }}" role="tab">
                    {{ $categoryName }} ({{ count($catAlerts) }})
                </a>
            </li>
        @endforeach
    </ul>

    <!-- Matrix Table Container (Refreshed via AJAX) -->
    <div id="matrixTableWrapper">
        @include('software-setup.email-alerts.matrix-table', ['tableAlerts' => $alerts, 'users' => $users, 'recipientMap' => $recipientMap])
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let activeCategory = 'all';
    let filterDebounceTimer = null;

    // Apply category column visibility
    function applyCategoryFilter() {
        if (activeCategory === 'all') {
            $('#matrixTableWrapper th[data-category], #matrixTableWrapper td[data-category]').show();
        } else {
            $('#matrixTableWrapper th[data-category], #matrixTableWrapper td[data-category]').hide();
            $(`#matrixTableWrapper th[data-category="${activeCategory}"], #matrixTableWrapper td[data-category="${activeCategory}"]`).show();
        }
    }

    // Category Tabs click
    $(document).on('click', '.category-filter-tab', function(e) {
        e.preventDefault();
        $('.category-filter-tab').removeClass('active');
        $(this).addClass('active');
        activeCategory = $(this).data('category');
        applyCategoryFilter();
    });

    // AJAX Filter Function
    function fetchMatrixData() {
        const $wrapper = $('#matrixTableWrapper');
        $wrapper.addClass('loading-overlay');

        const params = {
            search: $('#searchFilter').val(),
            branch_id: $('#branchFilter').val(),
            department_id: $('#deptFilter').val()
        };

        $.ajax({
            url: "{{ route('software-setup.email-alerts.index') }}",
            type: "GET",
            data: params,
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function(resp) {
                $wrapper.html(resp.html);
                applyCategoryFilter();
            },
            error: function(xhr) {
                console.error("Failed to fetch matrix data:", xhr);
                showToast('Error', 'Failed to filter matrix table', 'danger');
            },
            complete: function() {
                $wrapper.removeClass('loading-overlay');
            }
        });
    }

    // Form submit prevention (pure AJAX)
    $('#filterMatrixForm').on('submit', function(e) {
        e.preventDefault();
        fetchMatrixData();
    });

    // Instant filter on select change
    $('#branchFilter, #deptFilter').on('change', function() {
        fetchMatrixData();
    });

    // Debounced search on typing
    $('#searchFilter').on('input', function() {
        clearTimeout(filterDebounceTimer);
        filterDebounceTimer = setTimeout(function() {
            fetchMatrixData();
        }, 350);
    });

    // Reset filters
    $('#btnResetFilters').on('click', function() {
        $('#searchFilter').val('');
        $('#branchFilter').val('');
        $('#deptFilter').val('');
        fetchMatrixData();
    });

    // 1. Checkbox toggle event with AJAX
    $(document).on('change', '.recipient-toggle', function() {
        let $checkbox = $(this);
        let mailCode = $checkbox.data('mail-code');
        let userId = $checkbox.data('user-id');
        let isChecked = $checkbox.is(':checked') ? 1 : 0;

        $.ajax({
            url: "{{ route('software-setup.email-alerts.toggle-recipient') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                mail_code: mailCode,
                user_id: userId,
                assigned: isChecked
            },
            success: function(resp) {
                if (resp.success) {
                    showToast('Saved', 'Recipient updated successfully', 'success');
                    $(`.badge-count-${mailCode}`).text(resp.new_count);
                    $(`.recipient-toggle[data-mail-code="${mailCode}"][data-user-id="${userId}"]`).prop('checked', isChecked == 1);
                }
            },
            error: function(xhr) {
                $checkbox.prop('checked', !isChecked);
                showToast('Error', 'Failed to update recipient', 'danger');
            }
        });
    });

    // 2. Master On/Off Switch for an alert
    $(document).on('change', '.master-alert-toggle', function() {
        let $switch = $(this);
        let mailCode = $switch.data('mail-code');
        let isActive = $switch.is(':checked') ? 1 : 0;

        $.ajax({
            url: "{{ route('software-setup.email-alerts.toggle-status') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                mail_code: mailCode,
                is_active: isActive
            },
            success: function(resp) {
                if (resp.success) {
                    let statusText = isActive ? 'enabled' : 'paused';
                    showToast('Report Status', `Email alert is now ${statusText}`, 'info');
                    $(`.master-alert-toggle[data-mail-code="${mailCode}"]`).prop('checked', isActive == 1);
                }
            },
            error: function(xhr) {
                $switch.prop('checked', !isActive);
                showToast('Error', 'Failed to toggle alert status', 'danger');
            }
        });
    });

    // 3. Bulk actions dropdown (All Admins, All Active, Clear All)
    $(document).on('click', '.btn-bulk-assign', function(e) {
        e.preventDefault();
        let mailCode = $(this).data('mail-code');
        let action = $(this).data('action');

        let confirmMsg = action === 'clear_all' 
            ? 'Are you sure you want to clear all recipients for this alert?' 
            : 'Apply bulk assignment for this alert?';

        if (!confirm(confirmMsg)) return;

        $.ajax({
            url: "{{ route('software-setup.email-alerts.bulk-assign') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                mail_code: mailCode,
                action: action
            },
            success: function(resp) {
                if (resp.success) {
                    showToast('Bulk Update', resp.message, 'success');
                    $(`.badge-count-${mailCode}`).text(resp.new_count);
                    // Refresh table without reloading page
                    fetchMatrixData();
                }
            },
            error: function(xhr) {
                showToast('Error', 'Bulk assignment failed', 'danger');
            }
        });
    });

    // Simple toast helper
    function showToast(title, message, type) {
        if (typeof Swal !== 'undefined') {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
            Toast.fire({
                icon: type === 'danger' ? 'error' : (type === 'info' ? 'info' : 'success'),
                title: message
            });
        }
    }
});
</script>
@endpush
