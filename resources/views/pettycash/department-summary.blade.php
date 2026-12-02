@extends('layouts.app')

@section('title', 'Wallet Summary')
@section('page_title', 'Wallet Summary')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ time() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  .petty-workspace,
  .lms-top-bar {
    font-family: 'Plus Jakarta Sans', sans-serif !important;
  }

  .petty-workspace {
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

  /* ── Department Wallet Cards ── */
  .wallets-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 14px;
  }

  .dept-wallet-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 16px;
    transition: all 0.2s ease;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
  }
  .dept-wallet-card:hover {
    transform: translateY(-2px);
    border-color: #CBD5E1;
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
  }

  .dept-wallet-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-bottom: 10px;
    margin-bottom: 12px;
    border-bottom: 1px dashed #E2E8F0;
  }
  .dept-wallet-metrics {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
  }
  .dept-metric-box {
    background: #F8FAFD;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    padding: 9px 10px;
    text-decoration: none;
    display: block;
    transition: border-color 0.15s ease, background 0.15s ease;
  }
  a.dept-metric-box:hover {
    border-color: #93C5FD;
    background: #EFF6FF;
  }
  .dept-metric-label {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    color: #64748B;
    letter-spacing: 0.4px;
  }
  .dept-metric-val {
    font-size: 13.5px;
    font-weight: 800;
    margin-top: 3px;
  }
</style>
@endpush

@section('content')
@php
  $sumCollection = collect($summary ?? []);
  $grandOpening = $sumCollection->sum('opening_balance');
  $grandExpense = $sumCollection->sum('total_expense');
  $grandRemaining = $sumCollection->sum('remaining');
@endphp

<div class="container-fluid petty-workspace">

  <!-- Workspace Breadcrumb & Header Bar -->
  <div class="lms-top-bar mb-3">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / Workforce</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <a href="{{ route('petty-cash.index') }}" style="color: #64748B; text-decoration: none; font-weight: 600; font-size: 12px;">Petty Cash</a>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #0F172A; font-size: 12px; font-weight: 700;">Wallets</span>
      </div>
      <h2 style="font-size: 22px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">Wallet</span>
        <span>Summary</span>
      </h2>
      <p style="font-size: 13px; color: #64748B; margin: 3px 0 0;">Department-wise petty cash opening allocations, expenses, and remaining balances.</p>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <a href="{{ route('petty-cash.index') }}" class="btn btn-sm btn-light border d-inline-flex align-items-center gap-1" style="height: 36px; border-radius: 9px; font-weight: 600; font-size: 12.5px; color: #475569; padding: 0 12px;">
        <i class="bi bi-arrow-left"></i> Back
      </a>

      <div class="lms-ws-tabs">
        <a href="{{ route('petty-cash.index') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-journal-text"></i>
          <span>Ledger</span>
        </a>
        <a href="{{ route('petty-cash.department-summary') }}" class="lms-ws-tab active" style="text-decoration: none;">
          <i class="bi bi-wallet2"></i>
          <span>Wallets</span>
        </a>
        <a href="{{ route('petty-cash.department.opening-balances') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-bank"></i>
          <span>Opening Balances</span>
        </a>
        <a href="{{ route('approvals.petty') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-check2-circle"></i>
          <span>Approvals</span>
        </a>
      </div>
    </div>
  </div>

  <!-- Overall Summary KPI Row -->
  <div class="sm-kpi-row">
    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #FAF5FF; color: #7C3AED;">
        <i class="bi bi-wallet2"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Allocated</div>
        <div style="font-size: 20px; font-weight: 800; color: #7C3AED; line-height: 1.2;">₹{{ number_format($grandOpening, 2) }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Across {{ $sumCollection->count() }} departments</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #FEF2F2; color: #DC2626;">
        <i class="bi bi-cash-stack"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Total Expenses</div>
        <div style="font-size: 20px; font-weight: 800; color: #DC2626; line-height: 1.2;">₹{{ number_format($grandExpense, 2) }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Cumulative spend</div>
      </div>
    </div>

    <div class="sm-kpi-card">
      <div class="sm-kpi-icon" style="background: #ECFDF5; color: #059669;">
        <i class="bi bi-piggy-bank-fill"></i>
      </div>
      <div>
        <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;">Net Remaining</div>
        <div style="font-size: 20px; font-weight: 800; color: #059669; line-height: 1.2;">₹{{ number_format($grandRemaining, 2) }}</div>
        <div style="font-size: 11.5px; color: #94A3B8; margin-top: 2px;">Available across wallets</div>
      </div>
    </div>
  </div>

  <!-- Search Toolbar -->
  <div class="lms-sub-bar">
    <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
      <div class="lms-table-search flex-grow-1" style="position: relative;">
        <i class="bi bi-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px;"></i>
        <input type="text" id="walletSearch" placeholder="Search department wallets..." autocomplete="off" style="width: 100%; height: 38px; padding-left: 38px; padding-right: 12px; border-radius: 9px; border: 1px solid #E2E8F0; background: #FFFFFF; font-size: 13px; color: #1E293B; outline: none; transition: border-color 0.15s ease;">
      </div>
    </div>
  </div>

  <!-- Department Wallets Grid -->
  @if($sumCollection->isEmpty())
    <div class="text-center py-5 bg-white rounded-3 border">
      <i class="bi bi-wallet2 text-muted" style="font-size: 38px;"></i>
      <h6 class="mt-2 fw-bold text-dark">No department wallets found</h6>
      <p class="text-muted small mb-0">Departments configured in your workspace will appear here.</p>
    </div>
  @else
    <div class="wallets-grid" id="walletsGrid">
      @foreach($sumCollection as $dept)
        <div class="dept-wallet-card" data-search="{{ strtolower($dept['department_name']) }}">
          <div class="dept-wallet-head">
            <div class="d-flex align-items-center gap-2">
              <div class="sm-kpi-icon" style="width: 36px; height: 36px; font-size: 15px; background: #EFF6FF; color: #1D74F9;">
                <i class="bi bi-building"></i>
              </div>
              <div>
                <h6 class="m-0 fw-bold text-dark" style="font-size: 14.5px;">{{ $dept['department_name'] }}</h6>
                <span class="text-muted" style="font-size: 11px;">Department Wallet</span>
              </div>
            </div>
            <span class="badge" style="background: {{ $dept['remaining'] >= 0 ? '#ECFDF5' : '#FEF2F2' }}; color: {{ $dept['remaining'] >= 0 ? '#059669' : '#DC2626' }}; font-size: 10.5px; font-weight: 700; border-radius: 999px;">
              {{ $dept['remaining'] >= 0 ? 'Healthy' : 'Deficit' }}
            </span>
          </div>

          <div class="dept-wallet-metrics">
            <a href="{{ route('petty-cash.department.opening-balances', $dept['department_id']) }}" class="dept-metric-box" title="View Opening Balance History">
              <div class="dept-metric-label d-flex justify-content-between align-items-center">
                <span>Opening</span>
                <i class="bi bi-arrow-up-right text-primary"></i>
              </div>
              <div class="dept-metric-val" style="color: #7C3AED;">₹{{ number_format($dept['opening_balance'], 2) }}</div>
            </a>

            <a href="{{ route('petty-cash.department.expenses', $dept['department_id']) }}" class="dept-metric-box" title="View Expense History">
              <div class="dept-metric-label d-flex justify-content-between align-items-center">
                <span>Expenses</span>
                <i class="bi bi-arrow-up-right text-primary"></i>
              </div>
              <div class="dept-metric-val" style="color: #DC2626;">₹{{ number_format($dept['total_expense'], 2) }}</div>
            </a>

            <div class="dept-metric-box">
              <div class="dept-metric-label">Remaining</div>
              <div class="dept-metric-val" style="color: {{ $dept['remaining'] >= 0 ? '#059669' : '#DC2626' }};">₹{{ number_format($dept['remaining'], 2) }}</div>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @endif
</div>
@endsection

@push('scripts')
<script>
$(function() {
    $('#walletSearch').on('keyup', function() {
        const q = ($(this).val() || '').toLowerCase().trim();
        $('.dept-wallet-card').each(function() {
            const hay = $(this).data('search') || '';
            $(this).toggle(!q || hay.includes(q));
        });
    });
});
</script>
@endpush
