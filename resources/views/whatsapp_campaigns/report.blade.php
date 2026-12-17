@extends('layouts.app')

@section('title', 'Campaign Report: ' . $campaign->name)
@section('page_title', 'Campaign Report')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/whatsapp.css') }}">
@endpush

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0 fw-bold">{{ $campaign->name }} <span class="badge bg-secondary ms-2" style="font-size: 0.5em;">{{ $campaign->status }}</span></h4>
        <a href="{{ route('whatsapp-campaigns.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Campaigns
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Total Members</span>
                <span class="sc-icon c-indigo"><i class="bi bi-people"></i></span>
            </div>
            <div class="sc-val">{{ $totalMembers }}</div>
            <div class="sc-foot">
                <span class="sc-pill p-indigo">Audience</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>
        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Successfully Sent</span>
                <span class="sc-icon c-emerald"><i class="bi bi-check-circle"></i></span>
            </div>
            <div class="sc-val">{{ $sentCount }}</div>
            <div class="sc-foot">
                <span class="sc-pill p-emerald">Delivered</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>
        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Failed</span>
                <span class="sc-icon c-rose"><i class="bi bi-x-circle"></i></span>
            </div>
            <div class="sc-val">{{ $failedCount }}</div>
            <div class="sc-foot">
                <span class="sc-pill p-rose">Failed</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>
        <div class="sc">
            <div class="sc-top">
                <span class="sc-label">Pending</span>
                <span class="sc-icon c-amber"><i class="bi bi-hourglass"></i></span>
            </div>
            <div class="sc-val">{{ $pendingCount }}</div>
            <div class="sc-foot">
                <span class="sc-pill p-amber">Queued</span>
                <span class="sc-arrow">&rarr;</span>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="modern-card data-table-card mt-3">
        <div class="modern-card-body">
            <div class="table-responsive">
                <table class="table custom-table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="text-transform: none !important;">Name</th>
                            <th style="text-transform: none !important;">Phone Number</th>
                            <th style="text-transform: none !important;">Status</th>
                            <th style="text-transform: none !important;">Error / Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($campaign->members as $member)
                            @php
                                $badgeClass = 'bg-secondary';
                                $statusLower = strtolower($member->status ?? '');
                                if (in_array($statusLower, ['delivered', 'read', 'completed'])) $badgeClass = 'bg-success';
                                elseif ($statusLower === 'sent') $badgeClass = 'bg-info';
                                elseif ($statusLower === 'failed') $badgeClass = 'bg-danger';
                                elseif ($statusLower === 'pending') $badgeClass = 'bg-warning text-dark';
                            @endphp
                            <tr>
                                <td>{{ $member->name ?? '-' }}</td>
                                <td>{{ $member->phone_number ?? '-' }}</td>
                                <td><span class="badge {{ $badgeClass }}">{{ $member->status ?? 'Unknown' }}</span></td>
                                <td class="text-danger small">{{ $member->error_message ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">No members found in this campaign.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
