@extends('layouts.app')

@section('title', 'Subscription Customers')
@section('page_title', 'Subscription Customers')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}">
<style>
  .subscriptions-page-container {
    padding: 0 1.25rem 2rem 1.25rem;
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
  }
  .subs-scope-bar {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 6px 8px;
    margin-bottom: 20px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }
  .subs-scope-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 14px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    color: #475569;
    background: transparent;
    border: 1px solid transparent;
    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.16s ease;
  }
  .subs-scope-pill:hover {
    background: #F1F5F9;
    color: #0F172A;
  }
  .subs-scope-pill.active {
    background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
    color: #FFFFFF;
    box-shadow: 0 2px 8px rgba(29, 116, 249, 0.25);
  }
  .subs-scope-pill.active i {
    color: #FFFFFF !important;
  }

  /* Recurrence & Form Styles */
  .form-accent {
    background: linear-gradient(135deg, #EEF2FF 0%, #F0F9FF 100%);
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    padding: 10px 12px;
    margin-bottom: 10px;
  }
  .chip-toggle {
    display: inline-flex; align-items: center; gap: 8px; padding: 4px 10px; border-radius: 999px;
    background: #ffffff; border: 1px solid #dbeafe; color: #1d4ed8; font-weight: 600; font-size: 12px;
    box-shadow: 0 1px 2px rgba(0,0,0,0.04);
  }
  .chip-toggle .form-check-input { margin-left: 8px; width: 36px; height: 18px; }
  .chip-row { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
  .chip-row .title { font-weight: 700; letter-spacing: .2px; color: #0f172a; font-size: 0.9rem; }

  /* Custom Toast */
  .toast-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 1060;
    display: flex;
    flex-direction: column;
    gap: 10px;
  }
  .custom-toast {
    background: #fff;
    color: #1E293B;
    padding: 12px 20px;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12);
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 300px;
    transform: translateX(120%);
    transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    border-left: 4px solid #1D74F9;
    font-size: 13px;
    font-weight: 600;
  }
  .custom-toast.show { transform: translateX(0); }
  .custom-toast.success { border-left-color: #10B981; }
  .custom-toast.error { border-left-color: #EF4444; }
  .custom-toast i { font-size: 1.25rem; }
  .custom-toast.success i { color: #10B981; }
  .custom-toast.error i { color: #EF4444; }
</style>
@endpush

@section('content')
<div class="subscriptions-page-container">
  <!-- Top Breadcrumb / Workspace Header -->
  <div class="d-flex align-items-center justify-content-between mb-3 pt-2">
    <div>
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: #EFF6FF; color: #1D4ED8; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px;">
          <i class="bi bi-arrow-repeat me-1"></i> Subscriptions & Billing
        </span>
      </div>
      <h4 class="fw-bold mb-1" style="color: #0F172A; font-size: 22px; letter-spacing: -0.02em;">
        Subscription <span style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Workspace</span>
      </h4>
      <p class="text-muted small mb-0" style="font-size: 13px;">Manage recurring billing, track customer subscriptions, automate renewal reminders, and monitor overdue dues.</p>
    </div>
  </div>

  <!-- Unified Navigation & Scope Bar -->
  <div class="subs-scope-bar">
    <button type="button" class="subs-scope-pill active" data-view="individual">
      <i class="bi bi-grid-3x3-gap text-primary"></i> All Subscriptions
    </button>
    <button type="button" class="subs-scope-pill" data-view="group">
      <i class="bi bi-people text-primary"></i> Customer Accounts
    </button>
    <button type="button" class="subs-scope-pill" data-view="email">
      <i class="bi bi-envelope-exclamation text-primary"></i> Renewal & Overdue Queue
    </button>
    <a href="{{ route('subscription-status.index') }}" class="subs-scope-pill ms-auto">
      <i class="bi bi-tag text-muted"></i> Status Setup <i class="bi bi-arrow-up-right small"></i>
    </a>
  </div>

  <!-- Hidden legacy checkboxes for compatibility -->
  <input type="checkbox" id="view_group_checkbox" style="display: none;">
  <input type="checkbox" id="view_email_checkbox" style="display: none;">

  <!-- Modern KPI Cards -->
  <div class="lms-kpi-grid mb-3">
    <!-- Total Customers -->
    <div class="lms-kpi-card">
      <div class="lms-kpi-top">
        <span class="lms-kpi-label">TOTAL CUSTOMERS</span>
        <div class="sc-icon c-blue">
          <i class="bi bi-people-fill"></i>
        </div>
      </div>
      <div class="lms-kpi-val">{{ number_format($totalCustomers) }}</div>
      <div class="lms-kpi-foot">
        <span class="lms-kpi-badge sync">
          <i class="bi bi-person-check"></i> Subscribed Clients
        </span>
      </div>
    </div>

    <!-- Total Subscriptions -->
    <div class="lms-kpi-card">
      <div class="lms-kpi-top">
        <span class="lms-kpi-label">TOTAL SUBSCRIPTIONS</span>
        <div class="sc-icon c-purple">
          <i class="bi bi-layers-fill"></i>
        </div>
      </div>
      <div class="lms-kpi-val">{{ number_format($totalSubscriptions) }}</div>
      <div class="lms-kpi-foot">
        <span class="lms-kpi-badge done">
          <i class="bi bi-check2-circle"></i> Active Contracts
        </span>
      </div>
    </div>

    <!-- Coming Due (15 Days) -->
    <div class="lms-kpi-card">
      <div class="lms-kpi-top">
        <span class="lms-kpi-label">COMING DUE (15 DAYS)</span>
        <div class="sc-icon c-amber">
          <i class="bi bi-clock-history"></i>
        </div>
      </div>
      <div class="lms-kpi-val">{{ number_format($comingDueCount) }}</div>
      <div class="lms-kpi-foot">
        <span class="lms-kpi-badge" style="background: #FFFBEB; color: #D97706; font-weight: 600; font-size: 11px;">
          <i class="bi bi-bell"></i> Upcoming Renewals
        </span>
      </div>
    </div>

    <!-- Overdue Subscriptions -->
    <div class="lms-kpi-card">
      <div class="lms-kpi-top">
        <span class="lms-kpi-label">OVERDUE</span>
        <div class="sc-icon c-rose">
          <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
      </div>
      <div class="lms-kpi-val">{{ number_format($overDueCount) }}</div>
      <div class="lms-kpi-foot">
        <span class="lms-kpi-badge" style="background: #FEF2F2; color: #DC2626; font-weight: 600; font-size: 11px;">
          <i class="bi bi-shield-exclamation"></i> Immediate Attention
        </span>
      </div>
    </div>
  </div>

  <!-- Search & Filter Bar -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 550px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="search" placeholder="Search subscriptions, customers, plans..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none; transition: border-color 0.15s ease;">
      </div>
    </div>

    <div class="d-flex align-items-center gap-2">
      <button type="button" id="toggleFilterBtn" class="lms-btn-filter" style="display: inline-flex; align-items: center; gap: 6px; height: 38px; padding: 0 14px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.15s ease;">
        <i class="bi bi-sliders2"></i> Filters
        <span id="filterCountBadge" style="display: none; padding: 1px 6px; font-size: 10px; border-radius: 10px; background: #1D74F9; color: #fff; font-weight: 700;">0</span>
      </button>
      <button type="button" id="resetFiltersBtn" class="btn btn-sm btn-light border" style="height: 38px; border-radius: 9px; font-size: 12px; font-weight: 600; color: #64748B; padding: 0 12px;">
        <i class="bi bi-arrow-counterclockwise"></i> Reset
      </button>
      <button type="button" id="addBtn" data-bs-toggle="modal" data-bs-target="#addSubscriptionModal" class="btn btn-sm text-white fw-bold shadow-sm" style="height: 38px; border-radius: 9px; padding: 0 16px; font-size: 13px; background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; display: inline-flex; align-items: center; gap: 6px;">
        <i class="bi bi-plus-lg"></i> Add Subscription
      </button>
    </div>
  </div>

  <!-- Modern Collapsible Filter Drawer -->
  <div id="filterDrawer" class="lms-filter-drawer" style="display: none; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; margin-bottom: 14px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);">
    <div class="row g-3">
      <div class="col-md-3">
        <label for="filter_customer" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-person me-1 text-primary"></i> Customer</label>
        <select class="form-select form-select-sm" id="filter_customer" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Customers</option>
        </select>
      </div>
      <div class="col-md-3">
        <label for="filter_product" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-box-seam me-1 text-primary"></i> Product</label>
        <select class="form-select form-select-sm" id="filter_product" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Products</option>
        </select>
      </div>
      <div class="col-md-2">
        <label for="filter_status" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-tag me-1 text-primary"></i> Status</label>
        <select class="form-select form-select-sm" id="filter_status" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Statuses</option>
        </select>
      </div>
      <div class="col-md-2">
        <label for="filter_recurrence" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-arrow-repeat me-1 text-primary"></i> Recurrence</label>
        <select class="form-select form-select-sm" id="filter_recurrence" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All Types</option>
          <option value="daily">Daily</option>
          <option value="weekly">Weekly</option>
          <option value="monthly">Monthly</option>
          <option value="quarterly">Quarterly</option>
          <option value="half_yearly">Half Yearly</option>
          <option value="yearly">Yearly</option>
          <option value="one_time">One Time</option>
        </select>
      </div>
      <div class="col-md-2">
        <label for="filter_active" class="form-label text-muted small fw-semibold mb-1"><i class="bi bi-toggle-on me-1 text-primary"></i> Status Mode</label>
        <select class="form-select form-select-sm" id="filter_active" style="border-radius: 8px; border-color: #E2E8F0; font-size: 12.5px;">
          <option value="">All</option>
          <option value="1">Active</option>
          <option value="0">Inactive</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Modern Table Card Wrap -->
  <div class="lms-table-wrap">
    <div class="table-responsive" style="margin: 0; padding: 0; overflow-x: auto; -webkit-overflow-scrolling: touch;">
      <table class="table lms-table align-middle m-0" id="data_table">
        <thead id="table_head">
          <!-- Dynamic Headers -->
        </thead>
        <tbody id="table_body">
          <!-- Dynamic Body -->
        </tbody>
      </table>
    </div>
  </div>

  <!-- Table Meta & Pagination -->
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-3 px-1">
    <div class="text-muted small" id="rangeInfo" style="font-size: 12px; font-weight: 500;">
      Showing 0-0 from 0 data
    </div>
    <ul class="pagination pagination-sm m-0" id="paginationLinks" style="gap: 4px;"></ul>
  </div>
</div>

<!-- Add Subscription Modal -->
<div class="modal fade" id="addSubscriptionModal" tabindex="-1" aria-labelledby="addSubscriptionModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius: 14px; border: 1px solid #E2E8F0; overflow: hidden; box-shadow: 0 20px 40px rgba(15, 23, 42, 0.15);">
      <div class="modal-header text-white" style="border-radius: 14px 14px 0 0; background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); padding: 10px 18px;">
        <h5 class="modal-title fw-bold" id="addSubscriptionModalLabel" style="font-size: 15px;"><i class="bi bi-plus-circle me-2"></i>Add Subscription</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body px-3 py-2.5" style="padding: 14px 18px;">
        <form id="subscriptionForm">
          @csrf
          <div class="row g-2">
            <div class="col-md-6">
              <label for="subscription_name" class="form-label fw-semibold text-muted mb-1" style="font-size: 11.5px;">Subscription Name</label>
              <input type="text" class="form-control form-control-sm" id="subscription_name" name="subscription_name" placeholder="Custom plan / subscription name" style="border-radius: 7px; border-color: #E2E8F0; font-size: 12.5px;">
            </div>
            <div class="col-md-3">
              <label class="form-label fw-semibold text-muted mb-1" style="font-size: 11.5px;">Customer</label>
              <select class="form-select form-select-sm" id="customer_id" name="customer_id" style="border-radius: 7px; border-color: #E2E8F0; font-size: 12.5px;">
                  <option value="">Select Customer</option>
              </select>
            </div>
            <div class="col-md-3">
              <label for="product_id" class="form-label fw-semibold text-muted mb-1" style="font-size: 11.5px;">Product</label>
              <select class="form-select form-select-sm" id="product_id" name="product_id" style="border-radius: 7px; border-color: #E2E8F0; font-size: 12.5px;">
                <option value="">Select Product</option>
              </select>
            </div>

            <div class="col-md-2">
              <label for="amount" class="form-label fw-semibold text-muted mb-1" style="font-size: 11.5px;">Amount <span class="text-danger">*</span></label>
              <input type="number" step="0.01" class="form-control form-control-sm" id="amount" name="amount" required placeholder="0.00" style="border-radius: 7px; border-color: #E2E8F0; font-size: 12.5px;">
            </div>
            <div class="col-md-2">
              <label for="status_modal" class="form-label fw-semibold text-muted mb-1" style="font-size: 11.5px;">Status <span class="text-danger">*</span></label>
              <select class="form-select form-select-sm" id="status_modal" name="status" required style="border-radius: 7px; border-color: #E2E8F0; font-size: 12.5px;">
                <option value="">Select</option>
              </select>
            </div>
            <div class="col-md-3">
              <label for="start_date" class="form-label fw-semibold text-muted mb-1" style="font-size: 11.5px;">Start Date <span class="text-danger">*</span></label>
              <input type="date" class="form-control form-control-sm" id="start_date" name="start_date" required style="border-radius: 7px; border-color: #E2E8F0; font-size: 12.5px;">
            </div>
            <div class="col-md-5">
              <label class="form-label fw-semibold text-muted mb-1" style="font-size: 11.5px;">Billing &amp; Contract</label>
              <div class="d-flex align-items-center justify-content-between gap-2 px-2 py-1 rounded" style="background: #F8FAFD; border: 1px solid #E2E8F0; min-height: 31px; white-space: nowrap;">
                <div class="d-flex gap-2 align-items-center">
                  <div class="form-check m-0">
                    <input class="form-check-input" type="radio" name="billing_type" id="billing_type_prepaid" value="Prepaid">
                    <label class="form-check-label" style="font-size: 12px;" for="billing_type_prepaid">Prepaid</label>
                  </div>
                  <div class="form-check m-0">
                    <input class="form-check-input" type="radio" name="billing_type" id="billing_type_postpaid" value="Postpaid" checked>
                    <label class="form-check-label" style="font-size: 12px;" for="billing_type_postpaid">Postpaid</label>
                  </div>
                </div>
                <div class="form-check m-0 border-start ps-2">
                  <input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked>
                  <label class="form-check-label fw-semibold" style="font-size: 12px;" for="is_active">Active</label>
                </div>
              </div>
            </div>

            <!-- Recurring (Compact) -->
            <div class="col-12">
              <div class="form-accent mb-0" id="recurrenceSection" style="padding: 8px 12px !important;">
                <div class="chip-row" style="margin-bottom: 4px;">
                  <div class="title" style="font-size: 12.5px;"><i class="bi bi-arrow-repeat me-1 text-primary"></i>Recurring Cycle</div>
                  <label class="chip-toggle" style="font-size: 11.5px;">
                    Enable
                    <input class="form-check-input" type="checkbox" id="is_recurring" checked>
                  </label>
                </div>
                <div id="recurrencePanel" class="mt-1">
                  <div class="row g-2">
                    <div class="col-6 col-md-4">
                      <label class="form-label mb-1 fw-semibold text-muted" style="font-size: 11px;">Repeat</label>
                      <select id="recurrence_type" class="form-select form-select-sm" style="border-radius: 7px; border-color: #E2E8F0; font-size: 12px;">
                        <option value="daily">Daily</option>
                        <option value="weekly">Weekly</option>
                        <option value="monthly">Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="half_yearly">Half Yearly</option>
                        <option value="yearly">Yearly</option>
                      </select>
                    </div>
                    <div class="col-6 col-md-4">
                      <label class="form-label mb-1 fw-semibold text-muted" style="font-size: 11px;">Alert before (days)</label>
                      <input type="number" min="0" id="alert_before_days" class="form-control form-control-sm" placeholder="e.g. 3" style="border-radius: 7px; border-color: #E2E8F0; font-size: 12px;">
                    </div>
                    <div class="col-12 col-md-4" id="recurrence_interval_container">
                      <label class="form-label mb-1 fw-semibold text-muted" style="font-size: 11px;">Every</label>
                      <input type="number" min="1" value="1" id="recurrence_interval" class="form-control form-control-sm" placeholder="Interval" style="border-radius: 7px; border-color: #E2E8F0; font-size: 12px;">
                    </div>
                  </div>
                  <div id="recurrence_weekly" class="mt-2" style="display:none;">
                    <label class="form-label mb-1 fw-semibold text-muted" style="font-size: 11px;">On days</label>
                    <div class="d-flex flex-wrap gap-2">
                      <div class="form-check"><input class="form-check-input" type="checkbox" value="mon" id="dow_mon"><label class="form-check-label small" for="dow_mon">Mon</label></div>
                      <div class="form-check"><input class="form-check-input" type="checkbox" value="tue" id="dow_tue"><label class="form-check-label small" for="dow_tue">Tue</label></div>
                      <div class="form-check"><input class="form-check-input" type="checkbox" value="wed" id="dow_wed"><label class="form-check-label small" for="dow_wed">Wed</label></div>
                      <div class="form-check"><input class="form-check-input" type="checkbox" value="thu" id="dow_thu"><label class="form-check-label small" for="dow_thu">Thu</label></div>
                      <div class="form-check"><input class="form-check-input" type="checkbox" value="fri" id="dow_fri"><label class="form-check-label small" for="dow_fri">Fri</label></div>
                      <div class="form-check"><input class="form-check-input" type="checkbox" value="sat" id="dow_sat"><label class="form-check-label small" for="dow_sat">Sat</label></div>
                      <div class="form-check"><input class="form-check-input" type="checkbox" value="sun" id="dow_sun"><label class="form-check-label small" for="dow_sun">Sun</label></div>
                    </div>
                  </div>
                  <div id="recurrence_monthly" class="mt-2" style="display:none;">
                    <label class="form-label mb-1 fw-semibold text-muted" style="font-size: 11px;">On day of month</label>
                    <input type="number" id="recurrence_day_of_month" class="form-control form-control-sm" min="1" max="31" placeholder="1-31" style="border-radius: 7px; border-color: #E2E8F0; font-size: 12px;">
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12">
              <label for="notes" class="form-label fw-semibold text-muted mb-1" style="font-size: 11.5px;">Notes</label>
              <textarea class="form-control form-control-sm" id="notes" name="notes" rows="2" placeholder="Optional contract notes..." style="border-radius: 7px; border-color: #E2E8F0; font-size: 12.5px;"></textarea>
            </div>
          </div>
          <div class="modal-footer border-0 px-0 pb-0 pt-2 mt-1">
            <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal" style="border-radius: 7px; font-weight: 600; padding: 6px 14px;">Close</button>
            <button type="button" class="btn btn-sm text-white fw-bold shadow-sm" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 7px; padding: 6px 18px;" id="saveSubscriptionBtn">Save Subscription</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Edit Subscription Modal -->
<div class="modal fade" id="editSubscriptionModal" tabindex="-1" aria-labelledby="editSubscriptionModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius: 14px; border: 1px solid #E2E8F0; overflow: hidden; box-shadow: 0 20px 40px rgba(15, 23, 42, 0.15);">
      <div class="modal-header text-white" style="border-radius: 14px 14px 0 0; background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); padding: 10px 18px;">
        <h5 class="modal-title fw-bold" id="editSubscriptionModalLabel" style="font-size: 15px;"><i class="bi bi-pencil-square me-2"></i>Edit Subscription</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="padding: 14px 18px;">
        <form id="editSubscriptionForm">
          @csrf
          <input type="hidden" id="edit_subscription_id" name="subscription_id">
          <div class="row g-2">
            <div class="col-md-6">
              <label for="edit_subscription_name" class="form-label fw-semibold text-muted mb-1" style="font-size: 11.5px;">Subscription Name</label>
              <input type="text" class="form-control form-control-sm" id="edit_subscription_name" name="subscription_name" placeholder="Subscription name (manual entry)" style="border-radius: 7px; border-color: #E2E8F0; font-size: 12.5px;">
            </div>
            <div class="col-md-3">
              <label for="edit_customer_id" class="form-label fw-semibold text-muted mb-1" style="font-size: 11.5px;">Customer</label>
              <select class="form-select form-select-sm" id="edit_customer_id" name="customer_id" style="border-radius: 7px; border-color: #E2E8F0; font-size: 12.5px;">
                  <option value="">Select Customer</option>
              </select>
            </div>
            <div class="col-md-3">
              <label for="edit_product_id" class="form-label fw-semibold text-muted mb-1" style="font-size: 11.5px;">Product</label>
              <select class="form-select form-select-sm" id="edit_product_id" name="product_id" style="border-radius: 7px; border-color: #E2E8F0; font-size: 12.5px;">
                <option value="">Select Product</option>
              </select>
            </div>

            <div class="col-md-2">
              <label for="edit_amount" class="form-label fw-semibold text-muted mb-1" style="font-size: 11.5px;">Amount <span class="text-danger">*</span></label>
              <input type="number" step="0.01" class="form-control form-control-sm" id="edit_amount" name="amount" required style="border-radius: 7px; border-color: #E2E8F0; font-size: 12.5px;">
            </div>
            <div class="col-md-2">
              <label for="edit_status_modal" class="form-label fw-semibold text-muted mb-1" style="font-size: 11.5px;">Status <span class="text-danger">*</span></label>
              <select class="form-select form-select-sm" id="edit_status_modal" name="status" required style="border-radius: 7px; border-color: #E2E8F0; font-size: 12.5px;">
                <option value="">Select</option>
              </select>
            </div>
            <div class="col-md-3">
              <label for="edit_start_date" class="form-label fw-semibold text-muted mb-1" style="font-size: 11.5px;">Start Date <span class="text-danger">*</span></label>
              <input type="date" class="form-control form-control-sm" id="edit_start_date" name="start_date" required disabled style="border-radius: 7px; border-color: #E2E8F0; font-size: 12.5px;">
            </div>
            <div class="col-md-5">
              <label class="form-label fw-semibold text-muted mb-1" style="font-size: 11.5px;">Billing &amp; Contract</label>
              <div class="d-flex align-items-center justify-content-between gap-2 px-2 py-1 rounded" style="background: #F8FAFD; border: 1px solid #E2E8F0; min-height: 31px; white-space: nowrap;">
                <div class="d-flex gap-2 align-items-center">
                  <div class="form-check m-0">
                    <input class="form-check-input" type="radio" name="edit_billing_type" id="edit_billing_type_prepaid" value="Prepaid">
                    <label class="form-check-label" style="font-size: 11.5px;" for="edit_billing_type_prepaid">Pre</label>
                  </div>
                  <div class="form-check m-0">
                    <input class="form-check-input" type="radio" name="edit_billing_type" id="edit_billing_type_postpaid" value="Postpaid">
                    <label class="form-check-label" style="font-size: 11.5px;" for="edit_billing_type_postpaid">Post</label>
                  </div>
                  <div class="form-check m-0">
                    <input class="form-check-input" type="radio" name="edit_billing_type" id="edit_billing_type_none" value="">
                    <label class="form-check-label" style="font-size: 11.5px;" for="edit_billing_type_none">-</label>
                  </div>
                </div>
                <div class="form-check m-0 border-start ps-2">
                  <input class="form-check-input" type="checkbox" id="edit_is_active" name="is_active">
                  <label class="form-check-label fw-semibold" style="font-size: 11.5px;" for="edit_is_active">Active</label>
                </div>
              </div>
            </div>

            <!-- Recurring (Compact) -->
            <div class="col-12">
              <div class="form-accent mb-0" id="editRecurrenceSection" style="padding: 8px 12px !important;">
                <div class="chip-row" style="margin-bottom: 4px;">
                  <div class="title" style="font-size: 12.5px;"><i class="bi bi-arrow-repeat me-1 text-primary"></i>Recurring Cycle</div>
                  <label class="chip-toggle" style="font-size: 11.5px;">
                    Enable
                    <input class="form-check-input" type="checkbox" id="edit_is_recurring">
                  </label>
                </div>
                <div id="edit_recurrencePanel" class="mt-1" style="display:none;">
                  <div class="row g-2">
                    <div class="col-6 col-md-4">
                      <label class="form-label mb-1 fw-semibold text-muted" style="font-size: 11px;">Repeat</label>
                      <select id="edit_recurrence_type" class="form-select form-select-sm" style="border-radius: 7px; border-color: #E2E8F0; font-size: 12px;">
                        <option value="daily">Daily</option>
                        <option value="weekly">Weekly</option>
                        <option value="monthly">Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="half_yearly">Half Yearly</option>
                        <option value="yearly">Yearly</option>
                      </select>
                    </div>
                    <div class="col-6 col-md-4">
                      <label class="form-label mb-1 fw-semibold text-muted" style="font-size: 11px;">Alert before (days)</label>
                      <input type="number" min="0" id="edit_alert_before_days" class="form-control form-control-sm" style="border-radius: 7px; border-color: #E2E8F0; font-size: 12px;">
                    </div>
                    <div class="col-12 col-md-4" id="edit_recurrence_interval_container">
                      <label class="form-label mb-1 fw-semibold text-muted" style="font-size: 11px;">Every</label>
                      <input type="number" min="1" value="1" id="edit_recurrence_interval" class="form-control form-control-sm" style="border-radius: 7px; border-color: #E2E8F0; font-size: 12px;">
                    </div>
                  </div>
                  <div id="edit_recurrence_weekly" class="mt-2" style="display:none;">
                    <label class="form-label mb-1 fw-semibold text-muted" style="font-size: 11px;">On days</label>
                    <div class="d-flex flex-wrap gap-2">
                      <div class="form-check"><input class="form-check-input" type="checkbox" value="mon" id="edit_dow_mon"><label class="form-check-label small" for="edit_dow_mon">Mon</label></div>
                      <div class="form-check"><input class="form-check-input" type="checkbox" value="tue" id="edit_dow_tue"><label class="form-check-label small" for="edit_dow_tue">Tue</label></div>
                      <div class="form-check"><input class="form-check-input" type="checkbox" value="wed" id="edit_dow_wed"><label class="form-check-label small" for="edit_dow_wed">Wed</label></div>
                      <div class="form-check"><input class="form-check-input" type="checkbox" value="thu" id="edit_dow_thu"><label class="form-check-label small" for="edit_dow_thu">Thu</label></div>
                      <div class="form-check"><input class="form-check-input" type="checkbox" value="fri" id="edit_dow_fri"><label class="form-check-label small" for="edit_dow_fri">Fri</label></div>
                      <div class="form-check"><input class="form-check-input" type="checkbox" value="sat" id="edit_dow_sat"><label class="form-check-label small" for="edit_dow_sat">Sat</label></div>
                      <div class="form-check"><input class="form-check-input" type="checkbox" value="sun" id="edit_dow_sun"><label class="form-check-label small" for="edit_dow_sun">Sun</label></div>
                    </div>
                  </div>
                  <div id="edit_recurrence_monthly" class="mt-2" style="display:none;">
                    <label class="form-label mb-1 fw-semibold text-muted" style="font-size: 11px;">On day of month</label>
                    <input type="number" id="edit_recurrence_day_of_month" class="form-control form-control-sm" min="1" max="31" placeholder="1-31" style="border-radius: 7px; border-color: #E2E8F0; font-size: 12px;">
                  </div>
                  <input type="hidden" id="edit_recurrence_end_date" name="recurrence_end_date">
                </div>
              </div>
            </div>

            <div class="col-12">
              <label for="edit_notes" class="form-label fw-semibold text-muted mb-1" style="font-size: 11.5px;">Notes</label>
              <textarea class="form-control form-control-sm" id="edit_notes" name="notes" rows="2" style="border-radius: 7px; border-color: #E2E8F0; font-size: 12.5px;"></textarea>
            </div>
          </div>
          <div class="modal-footer border-0 px-0 pb-0 pt-2 mt-1">
            <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal" style="border-radius: 7px; font-weight: 600; padding: 6px 14px;">Close</button>
            <button type="button" class="btn btn-sm text-white fw-bold shadow-sm" style="background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 7px; padding: 6px 18px;" id="updateSubscriptionBtn">Update Subscription</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- View Subscription Modal -->
<div class="modal fade" id="viewSubscriptionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 16px; border: 1px solid #E2E8F0; overflow: hidden; box-shadow: 0 20px 40px rgba(15, 23, 42, 0.15);">
      <div class="modal-header text-white" style="border-radius: 16px 16px 0 0; background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); padding: 14px 20px;">
        <h5 class="modal-title fw-bold" style="font-size: 16px;"><i class="bi bi-info-circle me-2"></i>Subscription Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="mb-3">
            <label class="fw-bold text-muted small" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">Customer</label>
            <div id="view_customer_name" class="fw-bold text-dark" style="font-size: 15px;"></div>
        </div>
        <div class="mb-3">
            <label class="fw-bold text-muted small" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">Product / Plan</label>
            <div id="view_product_name" class="fw-bold text-primary" style="font-size: 14px;"></div>
        </div>
        <div class="mb-3">
            <label class="fw-bold text-muted small" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">Notes</label>
            <div id="view_notes" class="p-3 bg-light rounded text-break" style="min-height: 60px; font-size: 13px; border: 1px solid #E2E8F0;"></div>
        </div>
        <hr style="border-color: #E2E8F0;">
        <div class="row g-3">
           <div class="col-6">
                <label class="fw-bold text-muted small" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">Amount</label>
                <div id="view_amount" class="fw-bold" style="font-size: 15px; font-family: monospace;"></div>
           </div>
           <div class="col-6">
                <label class="fw-bold text-muted small" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">Status</label>
                <div id="view_status" class="fw-bold"></div>
           </div>
           <div class="col-6">
                <label class="fw-bold text-muted small" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">Next Due</label>
                <div id="view_next_due" class="fw-bold text-dark"></div>
           </div>
           <div class="col-6">
                <label class="fw-bold text-muted small" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">Recurrence</label>
                <div id="view_recurrence" class="fw-bold text-dark"></div>
           </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div id="toastContainer" class="toast-container"></div>

@push('scripts')
<script>
$(document).ready(function() {
    let currentPage = 1;
    let currentView = 'individual'; // Default is Individual
    let subscriptionStatuses = [];

    // Helper: Show Toast
    function showToast(message, type = 'success') {
        const icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
        const toastHtml = `
            <div class="custom-toast ${type}">
                <i class="bi ${icon}"></i>
                <span>${message}</span>
            </div>
        `;
        const $toast = $(toastHtml);
        $('#toastContainer').append($toast);
        setTimeout(() => $toast.addClass('show'), 100);
        setTimeout(() => {
            $toast.removeClass('show');
            setTimeout(() => $toast.remove(), 400);
        }, 4000);
    }
    
    // Segmented Scope Pill Click Handler
    $('.subs-scope-pill[data-view]').on('click', function(e) {
        e.preventDefault();
        $('.subs-scope-pill[data-view]').removeClass('active');
        $(this).addClass('active');
        currentView = $(this).data('view');
        
        // Sync legacy checkboxes
        $('#view_group_checkbox').prop('checked', currentView === 'group');
        $('#view_email_checkbox').prop('checked', currentView === 'email');
        
        currentPage = 1;
        $('#search').attr('placeholder', currentView === 'group' ? 'Search customers by name, company, email...' : 'Search subscriptions, customers, plans...');
        loadData(currentPage);
    });

    // Filter Drawer Toggle & Reset
    $('#toggleFilterBtn').on('click', function() {
        $('#filterDrawer').slideToggle(200);
        $(this).toggleClass('active');
    });

    $('#resetFiltersBtn').on('click', function() {
        $('#filter_customer').val('');
        $('#filter_product').val('');
        $('#filter_status').val('');
        $('#filter_recurrence').val('');
        $('#filter_active').val('');
        $('#search').val('');
        updateFilterBadge();
        currentPage = 1;
        loadData(1);
    });

    function updateFilterBadge() {
        const count = [
            $('#filter_customer').val(),
            $('#filter_product').val(),
            $('#filter_status').val(),
            $('#filter_recurrence').val(),
            $('#filter_active').val()
        ].filter(Boolean).length;
        if (count > 0) {
            $('#filterCountBadge').text(count).show();
            $('#toggleFilterBtn').css({'border-color': '#1D74F9', 'color': '#1D74F9'});
        } else {
            $('#filterCountBadge').hide();
            $('#toggleFilterBtn').css({'border-color': '#E2E8F0', 'color': '#475569'});
        }
    }

    // Legacy Checkbox triggers (kept for safety)
    $('#view_group_checkbox').on('change', function() {
        if ($(this).is(':checked')) {
            $('.subs-scope-pill[data-view="group"]').trigger('click');
        } else {
            $('.subs-scope-pill[data-view="individual"]').trigger('click');
        }
    });

    $('#view_email_checkbox').on('change', function() {
        if ($(this).is(':checked')) {
            $('.subs-scope-pill[data-view="email"]').trigger('click');
        } else {
            $('.subs-scope-pill[data-view="individual"]').trigger('click');
        }
    });

    // Load Data based on current View
    function loadData(page = 1) {
        const search = $('#search').val();
         
        // Gather filter values
        const customer_id = $('#filter_customer').val();
        const product_id = $('#filter_product').val();
        const status = $('#filter_status').val();
        const recurrence_type = $('#filter_recurrence').val();
        const is_active = $('#filter_active').val();

        let is_recurring = '';
        let rec_type = '';
        if (recurrence_type === 'one_time') {
             is_recurring = '0';
        } else if (recurrence_type) {
             is_recurring = '1';
             rec_type = recurrence_type;
        }

        const params = {
             page: page,
             search: search,
             customer_id: customer_id,
             products_id: product_id,
             status: status,
             is_recurring: is_recurring,
             recurrence_type: rec_type,
             is_active: is_active
        };
        
        if (currentView === 'group') {
             loadCustomers(page, params);
        } else if (currentView === 'email') {
             loadEmailView();
        } else {
             loadSubscriptions(page, params);
        }
    }

    // Load customers (Group View)
    function loadCustomers(page, params) {
         $('#table_head').html(`
            <tr>
              <th style="padding: 12px 16px; background: #F8FAFD; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #E2E8F0; white-space: nowrap;">Customer</th>
              <th style="padding: 12px 16px; background: #F8FAFD; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #E2E8F0; white-space: nowrap;">Email</th>
              <th style="padding: 12px 16px; background: #F8FAFD; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #E2E8F0; white-space: nowrap;">Total Contracts</th>
              <th style="padding: 12px 16px; background: #F8FAFD; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #E2E8F0; white-space: nowrap;">Company</th>
              <th style="padding: 12px 16px; background: #F8FAFD; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #E2E8F0; white-space: nowrap; text-align: right;">Action</th>
            </tr>
         `);
         $('#table_body').html('<tr><td colspan="5" class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div> Indexing customer accounts...</td></tr>');

        $.ajax({
            url: '{{ route("subscriptions.index") }}',
            type: 'GET',
            data: params,
            success: function(response) {
                renderCustomersTable(response);
            },
            error: function(xhr) {
                console.error("Error loading customers:", xhr);
                $('#table_body').html('<tr><td colspan="5" class="text-center py-4 text-danger">Error loading customer accounts</td></tr>');
            }
        });
    }

    // Load email view data
    function loadEmailView() {
         $('#table_head').html(`
            <tr>
              <th style="padding: 12px 16px; background: #F8FAFD; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #E2E8F0; white-space: nowrap;">Customer</th>
              <th style="padding: 12px 16px; background: #F8FAFD; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #E2E8F0; white-space: nowrap;">Product / Plan</th>
              <th style="padding: 12px 16px; background: #F8FAFD; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #E2E8F0; white-space: nowrap;">Amount</th>
              <th style="padding: 12px 16px; background: #F8FAFD; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #E2E8F0; white-space: nowrap;">Due Date</th>
              <th style="padding: 12px 16px; background: #F8FAFD; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #E2E8F0; white-space: nowrap; text-align: center;">Payment Status</th>
            </tr>
         `);
         $('#table_body').html('<tr><td colspan="5" class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div> Loading renewal & overdue stream...</td></tr>');

        $.ajax({
            url: '{{ route("subscriptions.email-view-data") }}',
            type: 'GET',
            success: function(response) {
                renderEmailTable(response);
            },
            error: function(xhr) {
                console.error("Error loading email view:", xhr);
                $('#table_body').html('<tr><td colspan="5" class="text-center py-4 text-danger">Error loading renewal stream</td></tr>');
            }
        });
    }

    // Load subscriptions (Individual View)
    function loadSubscriptions(page, params) {
         $('#table_head').html(`
            <tr>
              <th style="padding: 12px 16px; background: #F8FAFD; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #E2E8F0; white-space: nowrap;">Customer</th>
              <th style="padding: 12px 16px; background: #F8FAFD; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #E2E8F0; white-space: nowrap;">Product / Plan</th>
              <th style="padding: 12px 16px; background: #F8FAFD; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #E2E8F0; white-space: nowrap;">Amount</th>
              <th style="padding: 12px 16px; background: #F8FAFD; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #E2E8F0; white-space: nowrap;">Recurrence</th>
              <th style="padding: 12px 16px; background: #F8FAFD; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #E2E8F0; white-space: nowrap;">Next Due</th>
              <th style="padding: 12px 16px; background: #F8FAFD; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #E2E8F0; white-space: nowrap;">Billing Cycles</th>
              <th style="padding: 12px 16px; background: #F8FAFD; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #E2E8F0; white-space: nowrap;">Alert</th>
              <th style="padding: 12px 16px; background: #F8FAFD; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #E2E8F0; white-space: nowrap;">Status</th>
              <th style="padding: 12px 16px; background: #F8FAFD; color: #475569; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 2px solid #E2E8F0; white-space: nowrap; text-align: right;">Action</th>
            </tr>
         `);
         $('#table_body').html('<tr><td colspan="9" class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div> Loading subscriptions...</td></tr>');

        let url = '{{ route("subscriptions.filter") }}'; 

        $.ajax({
            url: url,
            type: 'GET',
            data: params,
            success: function(response) {
                renderSubscriptionsTable(response);
            },
            error: function(xhr) {
                console.error("Error loading subscriptions:", xhr);
                $('#table_body').html('<tr><td colspan="9" class="text-center py-4 text-danger">Error loading subscriptions</td></tr>');
            }
        });
    }

    // Trigger loads on Filter Change
    $('#filter_customer, #filter_product, #filter_status, #filter_recurrence, #filter_active').on('change', function() {
        updateFilterBadge();
        currentPage = 1;
        loadData(currentPage);
    });

    // Render Group Table
    function renderCustomersTable(data) {
        let html = '';
        if (!data.data || data.data.length === 0) {
            html = `<tr>
                      <td colspan="5" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox d-block mb-2 fs-3 text-secondary"></i>
                        No customers found matching filter criteria.
                      </td>
                    </tr>`;
        } else {
            $.each(data.data, function(index, customer) {
                const subCount = customer.subscriptions_count || 0;
                const viewUrl = `/subscriptions/customer/${customer.id}`;
                
                html += `<tr id="customer-${customer.id}">
                          <td>
                            <a href="${viewUrl}" class="fw-bold" style="color: #0F172A; font-size: 13.5px; text-decoration: none;">
                                <i class="bi bi-person-circle me-1 text-primary"></i> ${customer.name || '—'}
                            </a>
                          </td>
                          <td>
                            <span style="color: #64748B; font-size: 12.5px;"><i class="bi bi-envelope text-muted me-1"></i>${customer.email || '—'}</span>
                          </td>
                          <td>
                              <span class="badge" style="background: #EFF6FF; color: #1D4ED8; border: 1px solid #DBEAFE; font-weight: 700; font-size: 11.5px; padding: 4px 10px; border-radius: 12px;">
                                <i class="bi bi-layers me-1 text-primary"></i>${subCount} Contracts
                              </span>
                          </td>
                          <td><span style="color: #334155; font-weight: 500;">${customer.company_name || '—'}</span></td>
                          <td class="text-end">
                              <a href="${viewUrl}" class="btn btn-sm btn-light border text-primary" style="border-radius: 7px; font-size: 12px; font-weight: 600; padding: 4px 12px;" title="View Subscriptions">
                                <i class="bi bi-eye me-1"></i> View Subs
                              </a>
                          </td>
                        </tr>`;
            });
        }
        $('#table_body').html(html);
        $('#paginationLinks').show();
        buildPagination($('#paginationLinks'), data.links);
        updateRangeInfo(data.from, data.to, data.total);
    }
    
    // Render Email Table
    function renderEmailTable(data) {
        let html = '';
        
        function getStatusStyle(s) {
            s = (s || '').toLowerCase();
            if (s.includes('paid') || s.includes('received')) return "background:#ECFDF5;color:#065F46;border:1px solid #A7F3D0;";
            if (s.includes('pending')) return "background:#FFFBEB;color:#92400E;border:1px solid #FDE68A;";
            if (s.includes('invoice') || s.includes('sent')) return "background:#EFF6FF;color:#1D4ED8;border:1px solid #DBEAFE;";
            if (s.includes('overdue')) return "background:#FEF2F2;color:#991B1B;border:1px solid #FECACA;";
            return "background:#F8FAFC;color:#475569;border:1px solid #E2E8F0;";
        }
        
        function renderItems(items, title, titleColor) {
            if (!items || items.length === 0) return '';
            let block = `<tr style="background: #F8FAFD; border-bottom: 1px solid #E2E8F0;">
                <td colspan="5" style="padding: 10px 16px; font-weight: 700; font-size: 12px; color: ${titleColor};">
                    ${title} <span class="badge bg-white border text-muted ms-2" style="font-size: 11px; padding: 2px 7px; border-radius: 10px;">${items.length} records</span>
                </td>
            </tr>`;
            
            items.forEach(item => {
                let amount = parseFloat(item.amount || 0).toLocaleString('en-IN');
                let dateDisplay = item.due_date ? new Date(item.due_date).toLocaleDateString('en-GB') : '—';
                
                let dateBadge = `<span style="font-size: 12px; color: #475569;"><i class="bi bi-calendar3 me-1 text-muted"></i>${dateDisplay}</span>`;
                if (title.includes('Overdue')) {
                    dateBadge = `<span class="badge" style="background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; font-weight: 600; font-size: 11px; padding: 4px 8px; border-radius: 6px;"><i class="bi bi-calendar-x me-1"></i>${dateDisplay}</span>`;
                } else if (item.notes && item.notes.includes('Due in')) {
                    dateBadge = `<span class="badge" style="background: #FFFBEB; color: #D97706; border: 1px solid #FDE68A; font-weight: 600; font-size: 11px; padding: 4px 8px; border-radius: 6px;"><i class="bi bi-clock me-1"></i>${dateDisplay}</span><div style="font-size: 10px; color: #D97706;" class="mt-1">${item.notes}</div>`;
                }
                
                let stStyle = getStatusStyle(item.status);
                
                let statusOptions = '';
                if (subscriptionStatuses && subscriptionStatuses.length > 0) {
                    subscriptionStatuses.forEach(s => {
                        if(s.status_name) {
                            let selected = s.status_name.toLowerCase() === (item.status || '').toLowerCase() ? 'selected' : '';
                            statusOptions += `<option value="${s.status_name}" ${selected} style="color:#0F172A;background:#fff;">${s.status_name}</option>`;
                        }
                    });
                } else {
                    statusOptions = `<option value="${item.status}" selected>${item.status}</option>`;
                }
                
                let selectHtml = `<select class="email-status-update form-select form-select-sm" data-id="${item.id}" data-history-id="${item.history_id}" style="font-size: 11px; padding: 3px 20px 3px 10px; border-radius: 20px; font-weight: 600; cursor: pointer; display: inline-block; width: auto; ${stStyle}">${statusOptions}</select>`;
                
                block += `<tr style="border-bottom: 1px solid #F1F5F9;">
                    <td><span class="fw-bold text-dark" style="color: #0F172A; font-size: 13.5px;">${item.customer}</span></td>
                    <td><span class="badge" style="background: #EFF6FF; color: #1D4ED8; border: 1px solid #DBEAFE; font-weight: 600; font-size: 11px; padding: 4px 8px; border-radius: 6px;"><i class="bi bi-box-seam me-1 text-primary"></i>${item.product}</span></td>
                    <td><span style="font-family: monospace; font-weight: 700; color: #0F172A; font-size: 13px;">₹${amount}</span></td>
                    <td>${dateBadge}</td>
                    <td class="text-center">${selectHtml}</td>
                </tr>`;
            });
            return block;
        }

        if (data.overdueItems && data.overdueItems.length > 0) {
            html += renderItems(data.overdueItems, "⚠️ Overdue Subscriptions", "#DC2626");
        }

        if (data.statusGroups) {
            for (const [statusName, items] of Object.entries(data.statusGroups)) {
                if (items && items.length > 0) {
                    html += renderItems(items, "➤ Status: " + statusName, "#0F172A");
                }
            }
        }

        if (!html) {
            html = `<tr><td colspan="5" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-3 d-block mb-2 text-secondary"></i>No active renewal or overdue records.</td></tr>`;
        }

        $('#table_body').html(html);
        $('#paginationLinks').hide();
        $('#rangeInfo').text('Showing all data for Renewal & Overdue Queue');
    }
    
    // Render Individual Table
    function renderSubscriptionsTable(data) {
        let html = '';
        if (!data.data || data.data.length === 0) {
            html = `<tr>
                      <td colspan="9" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox d-block mb-2 fs-3 text-secondary"></i>
                        No subscriptions found.
                      </td>
                    </tr>`;
        } else {
             const trunc = (str, len = 25) => (str && str.length > len) ? str.substring(0, len) + '...' : (str || '—');
             const escape = (str) => str ? String(str).replace(/"/g, '&quot;') : '';

            $.each(data.data, function(index, sub) {
                const customerName = sub.customer ? sub.customer.name : '—';
                const fullProductName = sub.product?.product_name || sub.subscription_name || '—';
                const displayProductName = trunc(fullProductName);
                const fullNotes = sub.notes || '—';

                const amount = parseFloat(sub.amount || 0).toLocaleString('en-IN');
                const displayAmount = `₹${amount}`;

                const recurrenceType = sub.is_recurring 
                    ? (sub.recurrence_type ? sub.recurrence_type.charAt(0).toUpperCase() + sub.recurrence_type.slice(1).replace('_', ' ') : 'Recurring') 
                    : 'One Time';
                
                const alertBefore = (sub.alert_before_days !== null && sub.alert_before_days !== undefined) ? sub.alert_before_days : '—';

                const isActive = sub.is_active !== false && sub.is_active !== 0; 
                const activeBadge = isActive
                    ? `<span class="badge" style="background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0; font-weight: 600; font-size: 11px; padding: 4px 8px; border-radius: 20px;"><i class="bi bi-check-circle-fill me-1 text-success"></i>Active</span>`
                    : `<span class="badge" style="background: #F1F5F9; color: #64748B; border: 1px solid #E2E8F0; font-weight: 600; font-size: 11px; padding: 4px 8px; border-radius: 20px;"><i class="bi bi-dash-circle me-1 text-muted"></i>Inactive</span>`;

                let nextDueDate = (sub.latest_history && sub.latest_history.due_date) ? new Date(sub.latest_history.due_date) : null;
                let nextDueStr = nextDueDate ? nextDueDate.toLocaleDateString('en-GB') : '—';
                
                let isOverdue = nextDueDate && (nextDueDate < new Date());
                let dueBadge = '—';
                if (nextDueDate) {
                    if (isOverdue) {
                        dueBadge = `<span class="badge" style="background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; font-weight: 600; font-size: 11px; padding: 4px 8px; border-radius: 6px;"><i class="bi bi-calendar-x me-1"></i>${nextDueStr}</span>`;
                    } else {
                        dueBadge = `<span style="font-size: 12px; color: #475569;"><i class="bi bi-calendar3 me-1 text-muted"></i>${nextDueStr}</span>`;
                    }
                }
                
                const totalDues = sub.histories_count || 0;
                const statusName = sub.status || '—';
                const displayStatus = (statusName && statusName !== '—') ? statusName.charAt(0).toUpperCase() + statusName.slice(1) : '—';

                const dataAttrs = `
                    data-customer="${escape(customerName)}" 
                    data-product="${escape(fullProductName)}"
                    data-notes="${escape(fullNotes)}"
                    data-amount="${displayAmount}"
                    data-status="${displayStatus}"
                    data-recurrence="${recurrenceType}"
                    data-next-due="${nextDueStr}"
                `;

                const historyUrl = `/subscriptions/${sub.id}/history`;

                html += `<tr id="sub-${sub.id}">
                          <td>
                            <div class="fw-bold" style="color: #0F172A; font-size: 13.5px;">${escape(customerName)}</div>
                            ${sub.customer?.company_name ? `<div class="text-muted small" style="font-size: 11.5px;">${escape(sub.customer.company_name)}</div>` : ''}
                          </td>
                          <td>
                            <span class="badge view-details-trigger" style="background: #EFF6FF; color: #1D4ED8; border: 1px solid #DBEAFE; font-weight: 600; font-size: 11px; padding: 4px 8px; border-radius: 6px; cursor: pointer;" ${dataAttrs} title="View Details">
                              <i class="bi bi-box-seam me-1 text-primary"></i>${displayProductName}
                            </span>
                          </td>
                          <td><span style="font-family: monospace; font-weight: 700; color: #0F172A; font-size: 13.5px;">${displayAmount}</span></td>
                          <td>
                            <span class="badge" style="background: #F8FAFC; color: #475569; border: 1px solid #E2E8F0; font-weight: 600; font-size: 11px; padding: 4px 8px; border-radius: 6px;">
                              <i class="bi bi-arrow-repeat me-1 text-primary"></i>${recurrenceType}
                            </span>
                          </td>
                          <td>${dueBadge}</td>
                          <td>
                            <span class="badge" style="background: #F1F5F9; color: #475569; font-weight: 600; font-size: 11px; padding: 3px 8px; border-radius: 12px;">
                              ${totalDues} cycles
                            </span>
                          </td>
                          <td><span style="font-size: 12px; color: #64748B;">${alertBefore !== '—' ? `${alertBefore}d` : '—'}</span></td>
                          <td>${activeBadge}</td>
                          <td class="text-end">
                            <div class="d-inline-flex align-items-center gap-1">
                              <a href="${historyUrl}" class="btn btn-sm btn-light border text-primary" style="width: 30px; height: 30px; border-radius: 7px; padding: 0; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s ease;" title="Payment History">
                                <i class="bi bi-clock-history"></i>
                              </a>
                              <button class="btn btn-sm btn-light border text-secondary edit-subscription" data-id="${sub.id}" style="width: 30px; height: 30px; border-radius: 7px; padding: 0; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s ease;" title="Edit Subscription">
                                <i class="bi bi-pencil"></i>
                              </button>
                              <button class="btn btn-sm btn-light border text-danger delete-subscription" data-id="${sub.id}" style="width: 30px; height: 30px; border-radius: 7px; padding: 0; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s ease;" title="Delete Subscription">
                                <i class="bi bi-trash3"></i>
                              </button>
                            </div>
                          </td>
                        </tr>`;
            });
        }
        $('#table_body').html(html);
        $('#paginationLinks').show();
        buildPagination($('#paginationLinks'), data.links);
        updateRangeInfo(data.from, data.to, data.total);
    }
    
    function updateRangeInfo(from, to, total) {
         $('#rangeInfo').text(`Showing ${from || 0}-${to || 0} from ${total || 0} data`);
    }

    // Pagination Builder
    function buildPagination($container, links) {
        $container.empty();
        if (!links || links.length === 0) return;

        let html = '';
        links.forEach(link => {
            if (link.url !== null) {
                let pageParam = '1';
                try {
                     let parts = link.url.split('page=');
                     if(parts.length > 1) pageParam = parts[1].split('&')[0];
                } catch(e) { }

                const isActive = link.active;
                html += `<li class="page-item ${isActive ? 'active' : ''}">
                    <a href="#" class="page-link" data-page="${pageParam}" style="border-radius: 7px; ${isActive ? 'background: #1D74F9; border-color: #1D74F9; color: #fff; font-weight: 700;' : 'border: 1px solid #E2E8F0; color: #475569; font-weight: 500;'} padding: 4px 10px;">${link.label}</a>
                </li>`;
            } else {
                html += `<li class="page-item disabled"><span class="page-link" style="border-radius: 7px; border: 1px solid #E2E8F0; color: #94A3B8; padding: 4px 10px;">${link.label}</span></li>`;
            }
        });
        $container.html(html);
    }

    // Pagination Click
    $(document).on('click', '.page-link', function(e) {
        e.preventDefault();
        const page = $(this).data('page');
        if (page) {
            currentPage = page;
            loadData(page);
        }
    });

    // Search Debounce
    let searchTimer;
    $('#search').on('keyup', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            currentPage = 1; // Reset to page 1 on search
            loadData(currentPage);
        }, 300);
    });

    // Initial Load based on view
    loadData();

    // --- Modal & Form Logic ---

    // Load subscription statuses from master
    $.ajax({
        url: '{{ route("subscription-status.list") }}',
        type: 'GET',
        success: function(data) {
            subscriptionStatuses = data || [];
            
            // Populate Dropdowns in Add/Edit Modals AND Filters
            const dropdowns = ['#status_modal', '#edit_status_modal', '#filter_status'];
            dropdowns.forEach(sel => {
                const isFilter = sel === '#filter_status';
                const defaultText = isFilter ? 'All Statuses' : 'Select';
                $(sel).empty().append(`<option value="">${defaultText}</option>`);
                
                $.each(subscriptionStatuses, function(index, status) {
                    const name = status.status_name || '';
                    if (!name) return;
                    // Default Pending for Add Modal
                    const isSelected = (sel === '#status_modal' && name.toLowerCase() === 'pending') ? 'selected' : '';
                    $(sel).append(`<option value="${name}" ${isSelected}>${name}</option>`);
                });
            });
        },
        error: function() {
            console.error('Failed to load subscription statuses.');
        }
    });

    // Load customers for modal AND filter
    $.ajax({
        url: '{{ route("subscriptions.customers") }}',
        type: 'GET',
        success: function(data) {
            const dropdowns = ['#customer_id', '#edit_customer_id', '#filter_customer'];
            dropdowns.forEach(sel => {
                const isFilter = sel === '#filter_customer';
                const defaultText = isFilter ? 'All Customers' : 'Select Customer';
                $(sel).empty().append(`<option value="">${defaultText}</option>`);
                
                $.each(data, function(index, customer) {
                     $(sel).append(`<option value="${customer.id}">${customer.name || 'N/A'}</option>`);
                });
            });
        }
    });

    // Load Products for Dropdown AND Filter
    $.ajax({
        url: '{{ route("subscriptions.products") }}',
        type: 'GET',
        success: function(data) {
            // Modal Options
            const modalOptions = '<option value="">Select Product</option>' + 
                data.map(product => `<option value="${product.id}">${product.product_name}</option>`).join('');
            $('#product_id').html(modalOptions);
            $('#edit_product_id').html(modalOptions);
            
            // Filter Options
            const filterOptions = '<option value="">All Products</option>' + 
                data.map(product => `<option value="${product.id}">${product.product_name}</option>`).join('');
            $('#filter_product').html(filterOptions);
        },
        error: function(xhr) {
            console.error("Error loading products:", xhr.responseText);
        }
    });

    // Recurrence UI logic (Add Modal)
    $('#is_recurring').on('change', function(){ $('#recurrencePanel').toggle(this.checked); });
    $('#recurrence_type').on('change', function(){
        const t = $(this).val();
        $('#recurrence_weekly, #recurrence_monthly').hide();
        if (t === 'quarterly' || t === 'half_yearly') {
            $('#recurrence_interval_container').hide(); $('#recurrence_interval').val(1);
        } else { $('#recurrence_interval_container').show(); }
        if (t === 'weekly') $('#recurrence_weekly').show();
        if (t === 'monthly') $('#recurrence_monthly').show();
    }).trigger('change');

    // Recurrence UI logic (Edit Modal)
    $('#edit_is_recurring').on('change', function(){ $('#edit_recurrencePanel').toggle(this.checked); });
    $('#edit_recurrence_type').on('change', function(){
        const t = $(this).val();
        $('#edit_recurrence_weekly, #edit_recurrence_monthly').hide();
        if (t === 'quarterly' || t === 'half_yearly') {
            $('#edit_recurrence_interval_container').hide(); $('#edit_recurrence_interval').val(1);
        } else { $('#edit_recurrence_interval_container').show(); }
        if (t === 'weekly') $('#edit_recurrence_weekly').show();
        if (t === 'monthly') $('#edit_recurrence_monthly').show();
    }).trigger('change');

    // Save subscription (Add)
    $('#saveSubscriptionBtn').on('click', function() {
        // ... (Same data collection logic as before)
        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('subscription_name', $('#subscription_name').val());
        formData.append('customer_id', $('#customer_id').val());
        formData.append('product_id', $('#product_id').val());
        formData.append('amount', $('#amount').val());
        formData.append('billing_type', $('input[name="billing_type"]:checked').val());
        formData.append('status', $('#status_modal').val());
        formData.append('start_date', $('#start_date').val());
        formData.append('notes', $('#notes').val());
        formData.append('is_active', $('#is_active').is(':checked') ? 1 : 0);
        
        const isRecurring = $('#is_recurring').is(':checked');
        formData.append('is_recurring', isRecurring ? 1 : 0);
        if (isRecurring) {
            formData.append('recurrence_type', $('#recurrence_type').val());
            formData.append('recurrence_interval', $('#recurrence_interval').val() || 1);
            const alertDays = $('#alert_before_days').val();
            if (alertDays !== '') formData.append('alert_before_days', alertDays);
            const dows = [];
            $('input[id^="dow_"]:checked').each(function() { dows.push($(this).val()); });
            if (dows.length) { dows.forEach(v => formData.append('recurrence_days_of_week[]', v)); }
            const dom = $('#recurrence_day_of_month').val();
            if (dom) formData.append('recurrence_day_of_month', dom);
        }
        
        $.ajax({
            url: '{{ route("subscriptions.store") }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    $('#addSubscriptionModal').modal('hide');
                    $('#subscriptionForm')[0].reset();
                    showToast('Subscription created successfully!', 'success');
                    loadData(currentPage); 
                    // Update stats if needed, or simple reload
                    // window.location.reload(); // Reload might be better for stats
                    setTimeout(() => window.location.reload(), 1000); 
                }
            },
            error: function(xhr) {
                console.error("Error:", xhr.responseText);
                showToast('Error creating subscription.', 'error');
            }
        });
    });

    // Edit Subscription Click Handler
    $(document).on('click', '.edit-subscription', function() {
        const subscriptionId = $(this).data('id');
        $.ajax({
            url: `{{ route("subscriptions.show", ":id") }}`.replace(':id', subscriptionId),
            type: 'GET',
            success: function(response) {
                const sub = response.subscription || response;
                $('#edit_subscription_id').val(sub.id);
                $('#edit_subscription_name').val(sub.subscription_name || '');
                $('#edit_customer_id').val(sub.customer_id);
                $('#edit_product_id').val(sub.product_id);
                $('#edit_amount').val(sub.amount);

                if (sub.billing_type === 'Postpaid') { $('#edit_billing_type_postpaid').prop('checked', true); }
                else if (sub.billing_type === 'Prepaid') { $('#edit_billing_type_prepaid').prop('checked', true); }
                else { $('#edit_billing_type_none').prop('checked', true); }

                $('#edit_status_modal').val(sub.status);
                const startDate = sub.start_date ? sub.start_date.toString().substring(0, 10) : '';
                $('#edit_start_date').val(startDate);
                $('#edit_notes').val(sub.notes);
                $('#edit_alert_before_days').val(sub.alert_before_days || '');
                $('#edit_is_active').prop('checked', sub.is_active !== false);

                const isRec = !!sub.is_recurring;
                $('#edit_is_recurring').prop('checked', isRec);
                $('#edit_recurrencePanel').toggle(isRec);
                $('#edit_recurrence_type').val(sub.recurrence_type || 'daily');
                $('#edit_recurrence_interval').val(sub.recurrence_interval || 1);
                
                $('input[id^="edit_dow_"]').prop('checked', false);
                if (Array.isArray(sub.recurrence_days_of_week)) {
                    sub.recurrence_days_of_week.forEach(k => $('#edit_dow_'+k).prop('checked', true));
                }
                $('#edit_recurrence_day_of_month').val(sub.recurrence_day_of_month || '');
                
                $('#edit_recurrence_type').trigger('change');
                $('#editSubscriptionModal').modal('show');
            },
            error: function(xhr) {
                showToast('Error loading subscription data.', 'error');
            }
        });
    });

    // Update Subscription (Edit)
    $('#updateSubscriptionBtn').on('click', function() {
        const subscriptionId = $('#edit_subscription_id').val();
        const formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('_method', 'PUT');
        formData.append('subscription_name', $('#edit_subscription_name').val());
        formData.append('customer_id', $('#edit_customer_id').val());
        formData.append('product_id', $('#edit_product_id').val());
        formData.append('amount', $('#edit_amount').val());
        formData.append('billing_type', $('input[name="edit_billing_type"]:checked').val());
        formData.append('status', $('#edit_status_modal').val());
        formData.append('start_date', $('#edit_start_date').val());
        formData.append('notes', $('#edit_notes').val());
        formData.append('is_active', $('#edit_is_active').is(':checked') ? 1 : 0);
        
        const isRecurring = $('#edit_is_recurring').is(':checked');
        formData.append('is_recurring', isRecurring ? 1 : 0);
        if (isRecurring) {
            formData.append('recurrence_type', $('#edit_recurrence_type').val());
            formData.append('recurrence_interval', $('#edit_recurrence_interval').val() || 1);
            const alertDays = $('#edit_alert_before_days').val();
            if (alertDays) formData.append('alert_before_days', alertDays);
            
            const dows = [];
            $('input[id^="edit_dow_"]:checked').each(function() { dows.push($(this).val()); });
            if (dows.length) { dows.forEach(v => formData.append('recurrence_days_of_week[]', v)); }
            
            const dom = $('#edit_recurrence_day_of_month').val();
            if (dom) formData.append('recurrence_day_of_month', dom);
        }
        
        $.ajax({
            url: `{{ route("subscriptions.update", ":id") }}`.replace(':id', subscriptionId),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success || response.message) {
                    $('#editSubscriptionModal').modal('hide');
                    showToast('Subscription updated successfully!', 'success');
                    loadData(currentPage);
                }
            },
            error: function(xhr) {
                showToast('Error updating subscription.', 'error');
            }
        });
    });

    // Delete subscription
    $(document).on('click', '.delete-subscription', function() {
        if (!confirm('Are you sure you want to delete this subscription?')) return;
        const subscriptionId = $(this).data('id');
        $.ajax({
            url: `{{ route("subscriptions.destroy", ":id") }}`.replace(':id', subscriptionId),
            type: 'DELETE',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                if (response.success || response.message) {
                    showToast('Subscription deleted successfully!', 'success');
                    loadData(currentPage);
                }
            },
            error: function(xhr) {
                showToast('Error deleting subscription.', 'error');
            }
        });
    });

    // View Details Modal Trigger
    $(document).on('click', '.view-details-trigger', function() {
        const $el = $(this);
        $('#view_customer_name').text($el.data('customer'));
        $('#view_product_name').text($el.data('product'));
        const notes = $el.data('notes');
        $('#view_notes').text((notes && notes !== 'N/A') ? notes : 'No notes available.');
        $('#view_amount').text($el.data('amount'));
        
        // Style status
        const status = String($el.data('status'));
        let statusColor = 'text-secondary';
        if(status.toLowerCase() === 'active') statusColor = 'text-success';
        if(status.toLowerCase() === 'pending') statusColor = 'text-warning';
        $('#view_status').text(status).removeClass().addClass(statusColor).addClass('fw-bold');

        $('#view_next_due').text($el.data('next-due'));
        $('#view_recurrence').text($el.data('recurrence'));
        
        $('#viewSubscriptionModal').modal('show');
    });

    // Email View Status Update
    $(document).on('change', '.email-status-update', function() {
        const subId = $(this).data('id');
        const historyId = $(this).data('history-id');
        const newStatus = $(this).val();
        
        const $select = $(this);
        $select.prop('disabled', true);
        
        $.ajax({
            url: `{{ route("subscriptions.update-status", ":id") }}`.replace(':id', subId),
            type: 'PATCH',
            data: {
                _token: '{{ csrf_token() }}',
                status: newStatus,
                history_id: historyId
            },
            success: function(response) {
                $select.prop('disabled', false);
                if (response.success || response.message) {
                    showToast('Status updated successfully!', 'success');
                    // Reload Email View to re-group based on the new status
                    loadEmailView(); 
                }
            },
            error: function(xhr) {
                $select.prop('disabled', false);
                showToast('Error updating status.', 'error');
            }
        });
    });

});
</script>
@endpush
@endsection
