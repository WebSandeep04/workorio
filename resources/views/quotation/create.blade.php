@extends('layouts.app')

@section('title', 'Create Quotation')
@section('page_title', 'Create Quotation')

@push('styles')
<style>
    .page-wrapper {
        max-width: 1460px;
        margin: 0 auto;
        padding: 0 4px 24px;
    }

    /* Compact Top Bar */
    .q-create-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 12px;
        padding: 2px 2px;
        flex-wrap: wrap;
    }

    .q-create-title-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .q-create-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
        box-shadow: 0 3px 10px rgba(29, 116, 249, 0.22);
    }

    .card-title-modern {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #1D1E20;
        letter-spacing: -0.015em;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .q-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 34px;
        padding: 0 13px;
        border-radius: 9px;
        border: 1px solid #DADCE5;
        background: #FFFFFF;
        color: #1D1E20;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.16s ease;
    }

    .q-back-btn:hover {
        background: #F4F5FA;
        border-color: #C7CBD8;
        color: #1D74F9;
    }

    /* Section Cards */
    .q-section-card {
        background: #FFFFFF;
        border: 1px solid #E6E8F0;
        border-radius: 14px;
        padding: 14px 16px;
        margin-bottom: 12px;
        box-shadow: 0 1px 2px rgba(29, 30, 32, 0.03);
    }

    .q-section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 10px;
        padding-bottom: 8px;
        border-bottom: 1px solid #EEF0F6;
        flex-wrap: wrap;
    }

    .section-title {
        font-size: 13.5px;
        font-weight: 700;
        color: #1D1E20;
        margin: 0;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        letter-spacing: -0.01em;
    }

    .section-title i {
        color: #1D74F9;
        font-size: 15px;
    }

    .q-count-pill {
        display: inline-flex;
        align-items: center;
        height: 24px;
        padding: 0 10px;
        border-radius: 999px;
        background: #EEF4FF;
        color: #1D74F9;
        font-size: 11.5px;
        font-weight: 700;
    }

    .q-inner-well {
        background: #F8FAFD;
        border: 1px solid #E6E8F0;
        border-radius: 12px;
        padding: 12px;
        transition: border-color 0.16s ease;
    }

    .q-inner-well.is-editing {
        background: #F5F8FF;
        border-color: #B6D0FE;
    }

    /* Compact Form Controls */
    .page-wrapper label,
    .form-label-modern {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 11.5px;
        font-weight: 700;
        color: #454856;
        margin-bottom: 4px;
    }

    .form-label-modern i,
    .page-wrapper label i {
        color: #6B7280;
        font-size: 11.5px;
    }

    .page-wrapper .form-control,
    .form-control-modern,
    .page-wrapper .nx-auto-trigger {
        border-radius: 9px;
        font-size: 13px;
        font-weight: 500;
        background: #FFFFFF;
        border: 1px solid #DADCE5;
        color: #1D1E20;
        min-height: 36px;
        height: 36px;
        padding: 5px 10px;
        transition: border-color 0.16s ease, box-shadow 0.16s ease;
    }

    .page-wrapper .nx-auto-trigger {
        height: 36px;
        min-height: 36px;
        padding: 4px 10px;
    }

    .page-wrapper textarea.form-control,
    textarea.form-control-modern {
        height: auto;
        min-height: 86px;
        padding: 8px 10px;
        line-height: 1.45;
        resize: vertical;
    }

    .page-wrapper .form-control:focus,
    .form-control-modern:focus {
        border-color: #1D74F9;
        box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.12);
        outline: none;
    }

    .page-wrapper .form-control::placeholder {
        color: #9CA3AF;
        font-weight: 400;
    }

    .q-field-error:not(.nx-auto-select) {
        border-color: #EF4444 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.12) !important;
    }

    .nx-auto-select.q-field-error .nx-auto-trigger {
        border-color: #EF4444 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.12) !important;
    }

    /* Alert Banner */
    #alertContainer:empty {
        display: none;
    }

    .alert-modern {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 14px;
        border-radius: 11px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 12px;
        border: 1px solid transparent;
    }

    .alert-success-modern {
        background: #ECFDF5;
        border-color: #A7F3D0;
        color: #065F46;
    }

    .alert-error-modern {
        background: #FEF2F2;
        border-color: #FECACA;
        color: #991B1B;
    }

    .q-entry-error {
        display: none;
        align-items: center;
        gap: 6px;
        margin-top: 8px;
        padding: 7px 11px;
        border-radius: 8px;
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #B91C1C;
        font-size: 12.5px;
        font-weight: 600;
    }

    .q-entry-error.show {
        display: flex;
    }

    /* Discount Input Group inside Entry Bar */
    .product-discount-group {
        display: flex;
        align-items: stretch;
        width: 100%;
    }

    .product-discount-group .row-discount {
        border-radius: 9px 0 0 9px !important;
        border-right: none !important;
        flex: 1 1 auto;
        min-width: 0;
    }

    .product-discount-group .nx-auto-select.nx-mini {
        width: 56px;
        min-width: 56px;
        flex-shrink: 0;
    }

    .product-discount-group .nx-auto-select.nx-mini .nx-auto-trigger {
        height: 36px;
        min-height: 36px;
        padding: 0 7px 0 9px;
        border-radius: 0 9px 9px 0 !important;
        border: 1px solid #DADCE5;
        background: #F1F2F8;
        color: #1D1E20;
        font-size: 13px;
        font-weight: 700;
        gap: 3px;
        box-shadow: none;
    }

    .product-discount-group .nx-auto-select.nx-mini.open .nx-auto-trigger {
        border-color: #1D74F9;
        background: #EEF4FF;
        box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.12);
    }

    .row-amount {
        background: #EEF4FF !important;
        border-color: #D5E3FF !important;
        font-weight: 700 !important;
        color: #1D74F9 !important;
        font-variant-numeric: tabular-nums;
    }

    .btn-add {
        background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
        color: #FFFFFF;
        border: none;
        font-size: 12.5px;
        font-weight: 600;
        height: 36px;
        padding: 0 15px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
        box-shadow: 0 2px 8px rgba(29, 116, 249, 0.22);
        transition: all 0.16s ease;
    }

    .btn-add:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(29, 116, 249, 0.3);
        color: #FFFFFF;
    }

    .btn-cancel-edit {
        height: 36px;
        padding: 0 12px;
        border-radius: 9px;
        border: 1px solid #DADCE5;
        background: #FFFFFF;
        color: #454856;
        font-size: 12.5px;
        font-weight: 600;
        display: none;
        align-items: center;
        gap: 4px;
    }

    .btn-cancel-edit.show {
        display: inline-flex;
    }

    /* Added Items Table (shows all rows without inner vertical scroll) */
    .q-items-table-wrap {
        margin-top: 12px;
        border: 1px solid #E6E8F0;
        border-radius: 12px;
        overflow-x: auto;
        background: #FFFFFF;
    }

    .q-items-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
        font-size: 13px;
    }

    .q-items-table thead th {
        background: #F4F5FA;
        color: #2B2D35;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 9px 12px;
        border-bottom: 1px solid #E6E8F0;
        white-space: nowrap;
    }

    .q-items-table tbody td {
        padding: 10px 12px;
        border-bottom: 1px solid #F1F2F6;
        color: #1D1E20;
        vertical-align: middle;
        font-weight: 500;
    }

    .q-items-table tbody tr:last-child td {
        border-bottom: none;
    }

    .q-items-table tbody tr:hover {
        background: #FAFBFD;
    }

    .q-items-table tbody tr.is-row-editing {
        background: #EEF4FF;
    }

    .q-item-name {
        font-weight: 700;
        color: #1D1E20;
        line-height: 1.3;
    }

    .q-item-remark {
        font-size: 11.5px;
        color: #6B7280;
        margin-top: 2px;
        line-height: 1.35;
    }

    .q-num-cell {
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .q-amt-cell {
        font-weight: 700;
        color: #1D74F9;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .q-disc-badge {
        display: inline-flex;
        align-items: center;
        padding: 2px 7px;
        border-radius: 6px;
        background: #FFFBEB;
        border: 1px solid #FDE68A;
        color: #B45309;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .q-row-actions {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .q-row-btn {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        border: 1px solid transparent;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        transition: all 0.15s ease;
    }

    .q-row-btn-edit {
        background: #EEF4FF;
        border-color: #D5E3FF;
        color: #1D74F9;
    }

    .q-row-btn-edit:hover {
        background: #DCE9FF;
    }

    .q-row-btn-del {
        background: #FEF2F2;
        border-color: #FECACA;
        color: #DC2626;
    }

    .q-row-btn-del:hover {
        background: #FEE2E2;
    }

    .q-empty-row td {
        text-align: center;
        padding: 24px 16px !important;
        color: #6B7280;
        font-size: 12.5px;
    }

    .q-empty-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #F4F5FA;
        color: #9CA3AF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        margin-bottom: 6px;
    }

    /* Summary Sidebar (moves cleanly with page scroll) */
    .q-summary-panel {
        position: sticky;
        top: 12px;
    }

    .discount-wrapper {
        display: flex;
        gap: 8px;
        align-items: center;
        width: 100%;
    }

    .discount-wrapper .form-control {
        flex: 1;
        min-width: 0;
    }

    .discount-toggle {
        display: inline-flex;
        border: 1px solid #DADCE5;
        border-radius: 9px;
        overflow: hidden;
        background: #FFFFFF;
        height: 36px;
        flex-shrink: 0;
    }

    .discount-toggle button {
        border: none;
        background: #FFFFFF;
        color: #454856;
        font-weight: 700;
        padding: 0 12px;
        font-size: 12.5px;
        min-width: 40px;
        transition: all 0.15s ease;
    }

    .discount-toggle button:first-child {
        border-right: 1px solid #E6E8F0;
    }

    .discount-toggle button.active {
        background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
        color: #FFFFFF;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
        font-size: 13px;
        font-weight: 500;
        color: #454856;
        font-variant-numeric: tabular-nums;
        border-bottom: 1px dashed #E6E8F0;
    }

    .q-inner-well .total-row:last-child {
        border-bottom: none;
    }

    .total-row span:last-child {
        font-weight: 600;
        color: #1D1E20;
    }

    .total-row.grand-total {
        margin-top: 10px;
        padding: 10px 12px;
        border: 1px solid #D5E3FF;
        background: #EEF4FF;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14.5px;
        color: #1D1E20;
    }

    .total-row.grand-total span:last-child {
        color: #1D74F9;
        font-size: 17px;
        font-weight: 800;
    }

    .q-sidebar-actions {
        margin-top: 12px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .q-action-split {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
    }

    .btn-preview-quote {
        flex: 0 0 58%;
        height: 40px;
        padding: 0 10px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
        transition: all 0.16s ease;
    }

    .btn-preview-quote:disabled {
        background: #F1F5F9;
        color: #94A3B8;
        border: 1px solid #E2E8F0;
        cursor: not-allowed;
        opacity: 0.78;
        box-shadow: none;
    }

    .btn-preview-quote:not(:disabled) {
        background: linear-gradient(135deg, #10B981 0%, #059669 100%);
        color: #FFFFFF;
        border: none;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.28);
        cursor: pointer;
    }

    .btn-preview-quote:not(:disabled):hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.36);
    }

    .btn-save {
        background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
        color: #FFFFFF;
        border: none;
        height: 40px;
        flex: 1;
        padding: 0 12px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
        box-shadow: 0 4px 12px rgba(29, 116, 249, 0.25);
        transition: all 0.16s ease;
    }

    .btn-save:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(29, 116, 249, 0.32);
    }

    .btn-save:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    .btn-cancel-quote {
        height: 36px;
        width: 100%;
        padding: 0 14px;
        border-radius: 9px;
        border: 1px solid #DADCE5;
        background: #FFFFFF;
        color: #454856;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.16s ease;
    }

    .btn-cancel-quote:hover {
        background: #F4F5FA;
        color: #1D1E20;
    }

    .q-sidebar-note {
        font-size: 11.5px;
        font-weight: 500;
        color: #6B7280;
        text-align: center;
        margin-top: 2px;
    }

    .spin {
        animation: spin 1s linear infinite;
        display: inline-block;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @media (max-width: 991px) {
        .q-summary-panel {
            position: static;
        }
    }

    @media (max-width: 768px) {
        .page-wrapper {
            padding: 2px 2px 16px;
        }

        .q-section-card {
            padding: 12px;
        }

        .q-inner-well {
            padding: 10px;
        }
    }
</style>
@endpush

@section('content')
<div class="page-wrapper">

    <!-- Compact Top Bar -->
    <div class="q-create-header">
        <div class="q-create-title-wrap">
            <div class="q-create-icon">
                <i class="bi bi-file-earmark-plus"></i>
            </div>
            <h2 class="card-title-modern">Create Quotation</h2>
        </div>
        <a href="{{ route('quotation') }}" class="q-back-btn">
            <i class="bi bi-arrow-left"></i>
            <span>Back to Quotations</span>
        </a>
    </div>

    <div id="alertContainer"></div>

    <form id="createQuotationForm" onsubmit="return false;">
        <div class="row g-3">

            {{-- Left Main Builder Column --}}
            <div class="col-xl-8 col-lg-8">

                {{-- 1. Recipient & Subject --}}
                <div class="q-section-card">
                    <div class="q-section-head">
                        <div class="section-title"><i class="bi bi-person-vcard"></i> Quotation Details</div>
                    </div>

                    <div class="q-inner-well">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label for="customer_type"><i class="bi bi-tag"></i> Customer Type</label>
                                <select class="form-control" id="customer_type" name="customer_type">
                                    <option value="">Select Customer Type</option>
                                    <option value="customer">Customer</option>
                                    <option value="prospect">Prospect</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="customer_id"><i class="bi bi-person-badge"></i> Customer / Prospect</label>
                                <select class="form-control" id="customer_id" name="customer_id">
                                    <option value="">Select Customer / Prospect</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="subject"><i class="bi bi-chat-left-text"></i> Subject</label>
                                <input type="text" placeholder="Enter quotation subject..." class="form-control" id="subject" name="subject">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. Single Product Entry Bar + Items Table --}}
                <div class="q-section-card">
                    <div class="q-section-head">
                        <div class="section-title"><i class="bi bi-box-seam"></i> Products &amp; Line Items</div>
                        <span class="q-count-pill" id="itemsCountBadge">0 Items</span>
                    </div>

                    {{-- Single Active Product Entry Form --}}
                    <div class="q-inner-well" id="productEntryBox">
                        <div class="row g-2 align-items-end">
                            <div class="col-lg-4 col-md-6">
                                <label class="form-label-modern" for="entry_product_id"><i class="bi bi-box"></i> Product</label>
                                <select class="form-control form-control-modern product-select" id="entry_product_id">
                                    <option value="">Select Product</option>
                                </select>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="row g-2">
                                    <div class="col-5">
                                        <label class="form-label-modern" for="entry_quantity">Qty</label>
                                        <input type="number" class="form-control form-control-modern text-center" id="entry_quantity" step="0.01" min="0" value="1">
                                    </div>
                                    <div class="col-7">
                                        <label class="form-label-modern" for="entry_unit">Unit</label>
                                        <input type="text" class="form-control form-control-modern text-center" id="entry_unit" value="Nos">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-4 col-6">
                                <label class="form-label-modern" for="entry_price"><i class="bi bi-currency-rupee"></i> Price</label>
                                <input type="number" class="form-control form-control-modern" id="entry_price" step="0.01" min="0" placeholder="0.00">
                            </div>
                            <div class="col-lg-3 col-md-4 col-6">
                                <label class="form-label-modern" for="entry_discount">Discount</label>
                                <div class="product-discount-group">
                                    <input type="number" class="form-control form-control-modern row-discount" id="entry_discount" step="0.01" min="0" value="0">
                                    <select class="row-discount-type nx-mini" id="entry_discount_type" data-nx-search="false" data-nx-mini="true">
                                        <option value="percentage">%</option>
                                        <option value="fixed">₹</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row g-2 align-items-end mt-1">
                            <div class="col-lg-7 col-md-12">
                                <input type="text" class="form-control form-control-modern" id="entry_remark" placeholder="Remark / detailed product description (optional)...">
                            </div>
                            <div class="col-lg-2 col-md-4 col-5">
                                <input type="text" class="form-control form-control-modern row-amount text-end" id="entry_amount" value="₹ 0.00" readonly title="Line Amount Preview">
                            </div>
                            <div class="col-lg-3 col-md-8 col-7 d-flex justify-content-end gap-2">
                                <button type="button" class="btn-cancel-edit" id="cancelEditItemBtn" onclick="cancelEditItem()">
                                    <i class="bi bi-x-lg"></i> Cancel
                                </button>
                                <button type="button" class="btn-add flex-grow-1" id="addItemBtn" onclick="addProductRow()">
                                    <i class="bi bi-plus-lg"></i> <span>Add Item</span>
                                </button>
                            </div>
                        </div>

                        <div class="q-entry-error" id="entryValidationError">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <span id="entryValidationText"></span>
                        </div>
                    </div>

                    {{-- Added Line Items Table --}}
                    <div class="q-items-table-wrap">
                        <table class="q-items-table">
                            <thead>
                                <tr>
                                    <th style="width: 44px;">#</th>
                                    <th>Product &amp; Remark</th>
                                    <th class="text-center" style="width: 96px;">Qty / Unit</th>
                                    <th class="text-end" style="width: 110px;">Price</th>
                                    <th class="text-center" style="width: 95px;">Discount</th>
                                    <th class="text-end" style="width: 120px;">Amount</th>
                                    <th class="text-center" style="width: 84px;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="quotationItemsBody"></tbody>
                        </table>
                    </div>
                </div>

                {{-- 3. Terms and Conditions --}}
                <div class="q-section-card mb-0" id="payment_terms_section">
                    <div class="q-section-head">
                        <div class="section-title"><i class="bi bi-file-text"></i> Terms and Conditions</div>
                        <small class="text-muted" style="font-size: 11.5px;">Applies only to this quotation</small>
                    </div>
                    <div class="q-inner-well">
                        <textarea class="form-control form-control-modern" id="payment_terms" name="payment_terms" rows="4" placeholder="Enter terms separated by new lines..."></textarea>
                    </div>
                </div>

            </div>

            {{-- Right Summary Sidebar --}}
            <div class="col-xl-4 col-lg-4">
                <div class="q-summary-panel">
                    <div class="q-section-card mb-0">
                        <div class="q-section-head">
                            <div class="section-title"><i class="bi bi-receipt"></i> Quotation Summary</div>
                        </div>

                        {{-- Overall Discount --}}
                        <div class="q-inner-well mb-2">
                            <label for="discount"><i class="bi bi-percent"></i> Overall Discount</label>
                            <div class="discount-wrapper">
                                <input type="number" id="discount" class="form-control" value="0" min="0" oninput="updateLiveTotals()">
                                <div class="discount-toggle">
                                    <button type="button" class="active" onclick="updateLiveTotals()">%</button>
                                    <button type="button" onclick="updateLiveTotals()">₹</button>
                                </div>
                            </div>
                        </div>

                        {{-- Live Breakdown --}}
                        <div class="q-inner-well">
                            <div class="total-row">
                                <span>Items Added</span>
                                <span id="summary-items-count">0</span>
                            </div>
                            <div class="total-row">
                                <span>Subtotal</span>
                                <span id="preview-subtotal">₹ 0.00</span>
                            </div>
                            <div class="total-row">
                                <span>Discount</span>
                                <span id="preview-discount">₹ 0.00</span>
                            </div>
                            <div class="total-row" style="font-weight: 600;">
                                <span>Taxable Amount (Basic)</span>
                                <span id="preview-taxable">₹ 0.00</span>
                            </div>
                            <div class="total-row">
                                <span>GST (18%)</span>
                                <span id="preview-gst">₹ 0.00</span>
                            </div>
                        </div>

                        <div class="total-row grand-total">
                            <span>Grand Total</span>
                            <span id="preview-total">₹ 0.00</span>
                        </div>

                        <div class="q-sidebar-actions">
                            <div class="q-action-split">
                                <button type="button" id="previewQuotationBtn" class="btn-preview-quote" onclick="previewQuotation()" disabled>
                                    <i class="bi bi-file-earmark-pdf"></i> Preview Quotation
                                </button>
                                <button type="button" id="saveQuotationBtn" class="btn-save" onclick="saveQuotation()">
                                    <i class="bi bi-check2-circle"></i> Save
                                </button>
                            </div>
                            <a href="{{ route('quotation') }}" class="btn-cancel-quote">Cancel</a>
                            <div class="q-sidebar-note">
                                <i class="bi bi-file-earmark-pdf text-primary me-1"></i>Preview opens PDF in popup; Save stores &amp; redirects to Quotations
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

<!-- Quotation Preview Modal -->
<div class="modal fade" id="quotationPreviewModal" tabindex="-1" aria-labelledby="quotationPreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width: 1120px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quotationPreviewModalLabel">
                    <i class="bi bi-file-earmark-pdf me-2"></i>Quotation Preview
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0" style="background: #F8FAFD; min-height: 76vh; position: relative;">
                <div id="previewLoadingBox" class="d-flex flex-column align-items-center justify-content-center" style="height: 76vh;">
                    <div class="spinner-border text-primary mb-2" role="status"></div>
                    <div class="fw-semibold" style="color: #1D1E20; font-size: 14px;">Generating Quotation Preview...</div>
                    <div class="text-muted" style="font-size: 12.5px;">Please wait a moment</div>
                </div>
                <iframe id="quotationPreviewFrame" style="width: 100%; height: 76vh; border: none; display: none;"></iframe>
            </div>
            <div class="modal-footer justify-content-between">
                <a id="previewOpenNewTabBtn" href="#" target="_blank" class="lms-btn-outline d-none">
                    <i class="bi bi-box-arrow-up-right"></i> Open in New Tab
                </a>
                <button type="button" class="lms-btn-outline ms-auto" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- jsPDF for client-side PDF generation -->
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@3.8.2/dist/jspdf.plugin.autotable.min.js"></script>
<script>
// Global state
let productsData = [];
let quotationItems = [];
let editingItemIndex = -1;
let quotationSettings = null;

$(document).ready(function() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    loadProducts().then(function() {
        const url = new URL(window.location.href);
        const quoteNo = url.searchParams.get('quote');
        if (quoteNo) {
            prefillFromQuotation(quoteNo);
        } else {
            renderItemsTable();
            updateLiveTotals();
        }
    });

    $('#customer_type').on('change', function() {
        loadCustomerData();
    });

    $('.discount-toggle button').on('click', function() {
        $('.discount-toggle button').removeClass('active');
        $(this).addClass('active');
        updateLiveTotals();
    });

    // Live entry bar calculation
    $('#entry_product_id, #entry_discount_type').on('change', function() {
        clearEntryError();
        updateEntryPreview();
    });
    $('#entry_quantity, #entry_price, #entry_discount').on('input', function() {
        clearEntryError();
        updateEntryPreview();
    });

    renderItemsTable();
    updateLiveTotals();

    loadQuotationSettings().done(function() {
        if (quotationSettings && quotationSettings.payment_terms) {
            $('#payment_terms').val(quotationSettings.payment_terms);
        }
    });
});

function escapeHtml(str) {
    return String(str == null ? '' : str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function loadProducts() {
    return $.get('/quotation/products')
        .done(function(response) {
            productsData = response || [];
            populateAllProductSelects();
        })
        .fail(function() {
            console.error('Failed to load products');
            showAlert('error', 'Failed to load products');
        });
}

function populateAllProductSelects() {
    $('.product-select').each(function() {
        const selectEl = $(this);
        const currentVal = selectEl.val();
        selectEl.empty().append('<option value="">Select Product</option>');
        productsData.forEach(function(product) {
            selectEl.append(`<option value="${product.id}">${escapeHtml(product.product_name)}</option>`);
        });
        if (currentVal) {
            selectEl.val(currentVal);
        }
    });
}

function computeLineAmount(price, quantity, discount, discountType) {
    const base = round2((parseFloat(price) || 0) * (parseFloat(quantity) || 0));
    const disc = parseFloat(discount) || 0;
    const finalAmt = discountType === 'percentage'
        ? base - (base * (disc / 100))
        : base - disc;
    return Math.max(0, round2(finalAmt));
}

function updateEntryPreview() {
    const qty = parseFloat($('#entry_quantity').val() || 0);
    const price = parseFloat($('#entry_price').val() || 0);
    const disc = parseFloat($('#entry_discount').val() || 0);
    const discType = $('#entry_discount_type').val() || 'percentage';
    const amt = computeLineAmount(price, qty, disc, discType);
    $('#entry_amount').val('₹ ' + amt.toFixed(2));
}

function showEntryError(message, fieldIds) {
    $('#entryValidationText').text(message);
    $('#entryValidationError').addClass('show');
    $('#productEntryBox .q-field-error').removeClass('q-field-error');
    (fieldIds || []).forEach(function(id) {
        const $el = $('#' + id);
        $el.addClass('q-field-error');
        const wrap = $el.closest('.nx-auto-select');
        if (wrap.length) wrap.addClass('q-field-error');
    });
}

function clearEntryError() {
    $('#entryValidationError').removeClass('show');
    $('#productEntryBox .q-field-error').removeClass('q-field-error');
}

function resetEntryBar() {
    $('#entry_product_id').val('').trigger('change');
    $('#entry_quantity').val('1');
    $('#entry_unit').val('Nos');
    $('#entry_price').val('');
    $('#entry_discount').val('0');
    $('#entry_discount_type').val('percentage').trigger('change');
    $('#entry_remark').val('');
    editingItemIndex = -1;
    $('#productEntryBox').removeClass('is-editing');
    $('#addItemBtn').html('<i class="bi bi-plus-lg"></i> <span>Add Item</span>');
    $('#cancelEditItemBtn').removeClass('show');
    clearEntryError();
    updateEntryPreview();
}

function validateAndBuildEntryItem() {
    const productId = $('#entry_product_id').val();
    const qtyRaw = $('#entry_quantity').val();
    const unitRaw = ($('#entry_unit').val() || '').trim();
    const priceRaw = $('#entry_price').val();
    const discRaw = $('#entry_discount').val();
    const discType = $('#entry_discount_type').val() || 'percentage';
    const remark = ($('#entry_remark').val() || '').trim();

    if (!productId) {
        showEntryError('Please select a product before adding.', ['entry_product_id']);
        return null;
    }

    if (qtyRaw === '' || qtyRaw === null || isNaN(parseFloat(qtyRaw)) || parseFloat(qtyRaw) <= 0) {
        showEntryError('Please enter a valid quantity greater than 0.', ['entry_quantity']);
        return null;
    }

    if (priceRaw === '' || priceRaw === null || isNaN(parseFloat(priceRaw)) || parseFloat(priceRaw) < 0) {
        showEntryError('Please enter a valid product price before adding.', ['entry_price']);
        return null;
    }

    return {
        product_id: String(productId),
        product_name: $('#entry_product_id option:selected').text().trim() || getProductName(productId),
        quantity: parseFloat(qtyRaw),
        unit: unitRaw || 'Nos',
        price: parseFloat(priceRaw),
        discount: (discRaw !== '' && discRaw !== null && !isNaN(parseFloat(discRaw))) ? parseFloat(discRaw) : 0,
        discount_type: discType,
        remark: remark
    };
}

// Add (or update) product row into the quotation table
function addProductRow() {
    const item = validateAndBuildEntryItem();
    if (!item) return;

    if (editingItemIndex >= 0 && editingItemIndex < quotationItems.length) {
        quotationItems[editingItemIndex] = item;
    } else {
        quotationItems.push(item);
    }

    resetEntryBar();
    renderItemsTable();
    updateLiveTotals();
}

function editProductRow(index) {
    const item = quotationItems[index];
    if (!item) return;

    editingItemIndex = index;
    $('#entry_product_id').val(String(item.product_id)).trigger('change');
    $('#entry_quantity').val(item.quantity);
    $('#entry_unit').val(item.unit || 'Nos');
    $('#entry_price').val(item.price);
    $('#entry_discount').val(item.discount || 0);
    $('#entry_discount_type').val(item.discount_type || 'percentage').trigger('change');
    $('#entry_remark').val(item.remark || '');

    $('#productEntryBox').addClass('is-editing');
    $('#addItemBtn').html('<i class="bi bi-check2"></i> <span>Update Item</span>');
    $('#cancelEditItemBtn').addClass('show');
    clearEntryError();
    updateEntryPreview();
    renderItemsTable();
}

function cancelEditItem() {
    resetEntryBar();
    renderItemsTable();
}

function removeProductRow(index) {
    quotationItems.splice(index, 1);
    if (editingItemIndex === index) {
        resetEntryBar();
    } else if (editingItemIndex > index) {
        editingItemIndex--;
    }
    renderItemsTable();
    updateLiveTotals();
}

function updatePreviewBtnState() {
    const hasItems = quotationItems.length > 0;
    $('#previewQuotationBtn').prop('disabled', !hasItems);
}

function renderItemsTable() {
    const tbody = $('#quotationItemsBody');
    const count = quotationItems.length;
    $('#itemsCountBadge').text(count + (count === 1 ? ' Item' : ' Items'));
    $('#summary-items-count').text(count);
    updatePreviewBtnState();

    if (!count) {
        tbody.html(`
            <tr class="q-empty-row">
                <td colspan="7">
                    <div class="q-empty-icon"><i class="bi bi-box-seam"></i></div>
                    <div class="fw-semibold text-dark">No products added yet</div>
                    <div>Fill the single product form above and click <strong>Add Item</strong> to add it here.</div>
                </td>
            </tr>
        `);
        return;
    }

    let html = '';
    quotationItems.forEach(function(item, idx) {
        const lineAmt = computeLineAmount(item.price, item.quantity, item.discount, item.discount_type);
        const name = item.product_name || getProductName(item.product_id);
        const discText = Number(item.discount || 0) > 0
            ? (item.discount_type === 'percentage' ? `${item.discount}%` : `₹ ${Number(item.discount).toFixed(2)}`)
            : '<span class="text-muted">—</span>';
        const isEditingRow = idx === editingItemIndex ? 'is-row-editing' : '';

        html += `
            <tr class="${isEditingRow}">
                <td class="text-muted fw-semibold">${idx + 1}</td>
                <td>
                    <div class="q-item-name">${escapeHtml(name)}</div>
                    ${item.remark ? `<div class="q-item-remark">${escapeHtml(item.remark)}</div>` : ''}
                </td>
                <td class="text-center q-num-cell">${item.quantity} <span class="text-muted">${escapeHtml(item.unit || 'Nos')}</span></td>
                <td class="text-end q-num-cell">₹ ${Number(item.price || 0).toFixed(2)}</td>
                <td class="text-center">${Number(item.discount || 0) > 0 ? `<span class="q-disc-badge">${discText}</span>` : discText}</td>
                <td class="text-end q-amt-cell">₹ ${lineAmt.toFixed(2)}</td>
                <td class="text-center">
                    <div class="q-row-actions">
                        <button type="button" class="q-row-btn q-row-btn-edit" onclick="editProductRow(${idx})" title="Edit item">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button type="button" class="q-row-btn q-row-btn-del" onclick="removeProductRow(${idx})" title="Remove item">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    });

    tbody.html(html);
}

// Load customer data based on type
function loadCustomerData(selectedId) {
    const customerType = $('#customer_type').val();
    const customerSelect = $('#customer_id');

    customerSelect.empty().append('<option value="">Select Customer/Prospect</option>');

    if (customerType === 'customer') {
        return $.get('/quotation/customers')
            .done(function(response) {
                response.forEach(function(customer) {
                    const displayName = customer.company_name ?
                        `${customer.name} (${customer.company_name})` : customer.name;
                    customerSelect.append(`<option value="${customer.id}">${escapeHtml(displayName)}</option>`);
                });
                if (selectedId) { customerSelect.val(String(selectedId)); }
            })
            .fail(function() {
                console.error('Failed to load customers');
                showAlert('error', 'Failed to load customers');
            });
    } else if (customerType === 'prospect') {
        return $.get('/quotation/prospects')
            .done(function(response) {
                response.forEach(function(prospect) {
                    const displayName = prospect.contact_person ?
                        `${prospect.prospectus_name} (${prospect.contact_person})` : prospect.prospectus_name;
                    customerSelect.append(`<option value="${prospect.id}">${escapeHtml(displayName)}</option>`);
                });
                if (selectedId) { customerSelect.val(String(selectedId)); }
            })
            .fail(function() {
                console.error('Failed to load prospects');
                showAlert('error', 'Failed to load prospects');
            });
    }
    return $.Deferred().resolve().promise();
}

// Prefill form from an existing quotation for revision flow
function prefillFromQuotation(quotationNumber) {
    try { $('.card-title-modern').append('<span class="badge bg-warning ms-2" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important; border: none;">Revision</span>'); } catch(e){}
    return $.get(`{{ url('/quotation/show') }}/${encodeURIComponent(quotationNumber)}`)
        .done(function(resp) {
            if (!resp || !resp.quotation) { return; }
            const q = resp.quotation;

            if (q.customer_type) $('#customer_type').val(q.customer_type);
            const targetId = (q.customer_type === 'prospect') ? q.prospect_id : q.customer_id;
            loadCustomerData(targetId);
            if (q.data && q.data.subject) $('#subject').val(q.data.subject);

            // Load products into table
            let products = [];
            try { products = (q.data && q.data.products) ? q.data.products : []; } catch(e){}
            quotationItems = (products || []).map(function(p) {
                return {
                    product_id: String(p.product_id),
                    product_name: getProductName(p.product_id),
                    quantity: (p.quantity !== undefined && p.quantity !== null) ? parseFloat(p.quantity) : 0,
                    unit: p.unit || 'Nos',
                    price: parseFloat(p.price || 0),
                    discount: parseFloat(p.discount || 0),
                    discount_type: p.discount_type || 'percentage',
                    remark: p.remark || ''
                };
            });

            // Global discount
            try {
                const discount = (q.data && q.data.discount) ? q.data.discount : 0;
                const discType = (q.data && q.data.global_discount_type) ? q.data.global_discount_type : (discount > 100 ? 'fixed' : 'percentage');
                $('#discount').val(discount || 0);

                $('.discount-toggle button').removeClass('active');
                if (discType === 'percentage') {
                    $('.discount-toggle button:first-child').addClass('active');
                } else {
                    $('.discount-toggle button:last-child').addClass('active');
                }
            } catch(e){}

            if (q.data && q.data.payment_terms) {
                $('#payment_terms').val(q.data.payment_terms);
            }
            $('#payment_terms_section').show();

            renderItemsTable();
            updateLiveTotals();
        });
}

function resetForm() {
    $('#createQuotationForm')[0].reset();
    $('#customer_id').empty().append('<option value="">Select Customer/Prospect</option>');
    quotationItems = [];
    $('#discount').val(0);
    resetEntryBar();
    renderItemsTable();
    updateLiveTotals();
}

// Collect & validate quotation data for Save and Preview
function collectQuotationFormData() {
    const pendingProductId = $('#entry_product_id').val();
    const pendingPrice = $('#entry_price').val();
    if (pendingProductId || (pendingPrice !== '' && parseFloat(pendingPrice) > 0)) {
        const pendingItem = validateAndBuildEntryItem();
        if (!pendingItem) {
            showAlert('error', 'Please complete the product entry or clear it before continuing.');
            return null;
        }
        if (editingItemIndex >= 0 && editingItemIndex < quotationItems.length) {
            quotationItems[editingItemIndex] = pendingItem;
        } else {
            quotationItems.push(pendingItem);
        }
        resetEntryBar();
        renderItemsTable();
        updateLiveTotals();
    }

    const products = quotationItems.map(function(item) {
        return {
            product_id: item.product_id,
            price: parseFloat(item.price || 0),
            quantity: parseFloat(item.quantity || 0),
            unit: item.unit || 'Nos',
            remark: item.remark || '',
            discount: parseFloat(item.discount || 0),
            discount_type: item.discount_type || 'percentage'
        };
    });

    const formData = {
        customer_type: $('#customer_type').val(),
        customer_id: $('#customer_id').val(),
        subject: $('#subject').val(),
        products: products,
        discount: parseFloat($('#discount').val() || 0),
        global_discount_type: $('.discount-toggle button:first-child').hasClass('active') ? 'percentage' : 'fixed',
        payment_terms: $('#payment_terms').val(),
        show_payment_terms: true
    };

    if (!formData.customer_type || !formData.customer_id) {
        showAlert('error', 'Please select customer type and customer/prospect.');
        return null;
    }

    if (products.length === 0) {
        showEntryError('Please select a product, quantity, and price, then click Add Item.', ['entry_product_id']);
        showAlert('error', 'Please add at least one product before continuing.');
        return null;
    }

    const invalidProducts = products.filter(p => p.product_id === "" || p.product_id === null || p.price === "" || p.price === null || isNaN(p.price));
    if (invalidProducts.length > 0) {
        showAlert('error', 'Please fill in all product details (product and price are required).');
        return null;
    }

    const totals = calculateTotalAmount(products, formData.discount);
    formData.total_amount = totals.total;

    const url = new URL(window.location.href);
    const existingQuote = url.searchParams.get('quote');
    if (existingQuote) {
        formData.quotation_number = existingQuote;
    }

    return formData;
}

let currentPreviewBlobUrl = null;

// Preview quotation PDF inside popup modal before saving
async function previewQuotation() {
    const formData = collectQuotationFormData();
    if (!formData) return;

    const $btn = $('#previewQuotationBtn');
    const originalHtml = $btn.html();
    $btn.prop('disabled', true).html('<i class="bi bi-arrow-repeat spin"></i> Loading...');

    $('#previewLoadingBox').removeClass('d-none').addClass('d-flex');
    $('#quotationPreviewFrame').hide().attr('src', 'about:blank');
    $('#previewOpenNewTabBtn').addClass('d-none').attr('href', '#');
    $('#quotationPreviewModal').modal('show');

    try {
        const resp = await fetch("{{ route('quotation.preview') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/pdf, application/json',
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            body: JSON.stringify(formData)
        });

        if (!resp.ok) {
            const errJson = await resp.json().catch(() => ({}));
            throw new Error(errJson.message || 'Failed to generate preview');
        }

        const blob = await resp.blob();
        if (currentPreviewBlobUrl) URL.revokeObjectURL(currentPreviewBlobUrl);
        currentPreviewBlobUrl = URL.createObjectURL(blob);

        $('#previewLoadingBox').removeClass('d-flex').addClass('d-none');
        $('#quotationPreviewFrame').attr('src', currentPreviewBlobUrl).show();
        $('#previewOpenNewTabBtn').removeClass('d-none').attr('href', currentPreviewBlobUrl);
    } catch (err) {
        $('#quotationPreviewModal').modal('hide');
        console.error('Preview quotation failed', err);
        showAlert('error', err.message || 'Failed to preview quotation');
    } finally {
        $btn.html(originalHtml);
        updatePreviewBtnState();
    }
}

// Save quotation function
function saveQuotation() {
    const formData = collectQuotationFormData();
    if (!formData) return;

    const $btn = $('#saveQuotationBtn');
    const originalText = $btn.html();
    $btn.prop('disabled', true).html('<i class="bi bi-arrow-repeat spin"></i> Saving...');

    const restoreBtn = () => {
        $btn.prop('disabled', false).html(originalText);
    };

    if (formData.quotation_number) {
        generateQuotationPdfAndUpload(formData);
        return;
    }

    $.get("{{ route('quotation.generate-number') }}", {
        customer_type: $('#customer_type').val(),
        customer_id: $('#customer_id').val()
    })
        .done(function(resp) {
            const qno = (resp && resp.quotation_number) ? resp.quotation_number : null;
            if (!qno) {
                showAlert('error', 'Failed to get quotation number');
                restoreBtn();
                return;
            }
            formData.quotation_number = qno;
            generateQuotationPdfAndUpload(formData);
        })
        .fail(function() {
            showAlert('error', 'Failed to generate quotation number');
            restoreBtn();
        });
}

function showAlert(type, message) {
    const alertClass = type === 'success' ? 'alert-success-modern' : 'alert-error-modern';
    const icon = type === 'success' ? '<i class="bi bi-check-circle me-2"></i>' : '<i class="bi bi-exclamation-circle me-2"></i>';
    const alertHtml = `
        <div class="alert-modern ${alertClass} alert-dismissible fade show" role="alert">
            <div>${icon}${message}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;

    $('#alertContainer').html(alertHtml);
    const alertEl = document.getElementById('alertContainer');
    if (alertEl) {
        alertEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    if (type === 'success') {
        setTimeout(function() {
            $('#alertContainer .alert-modern').fadeOut(function() {
                $(this).remove();
            });
        }, 3000);
    }
}

function loadQuotationSettings() {
    return $.get("{{ route('quotation.setup.get') }}")
        .done(function(response) {
            if (response.data) {
                quotationSettings = response.data;
            }
        })
        .fail(function() {
            console.warn('Failed to load quotation settings, using defaults');
        });
}

function generateQuotationPdfAndUpload(data) {
    loadQuotationSettings().always(function() {
        generatePDF(data);
    });
}

function generatePDF(data) {
    const totals = calculateTotalAmount(data.products || [], data.discount || 0);
    const payload = {
        quotation_number: data.quotation_number,
        customer_type: data.customer_type,
        customer_id: data.customer_id,
        subject: data.subject,
        products: data.products,
        discount: parseFloat($('#discount').val() || 0),
        global_discount_type: $('.discount-toggle button:first-child').hasClass('active') ? 'percentage' : 'fixed',
        total_amount: totals.total,
        payment_terms: data.payment_terms,
        show_payment_terms: true,
        status: 'Draft'
    };

    const $btn = $('#saveQuotationBtn');
    const originalText = $btn.data('original-text') || $btn.html();
    if (!$btn.data('original-text')) $btn.data('original-text', originalText);

    $btn.prop('disabled', true).html('<i class="bi bi-arrow-repeat spin"></i> Saving...');

    $.ajax({
        url: "{{ route('quotation.store') }}",
        type: 'POST',
        data: JSON.stringify(payload),
        contentType: 'application/json',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(r) {
            showAlert('success', 'Quotation saved successfully');
            setTimeout(() => {
                window.location.href = "{{ route('quotation') }}";
            }, 700);
        },
        error: function(xhr) {
            console.error('Save quotation failed', xhr.responseText);
            showAlert('error', 'Failed to save quotation');
            $btn.prop('disabled', false).html($btn.data('original-text') || 'Save Quotation');
        }
    });
}

function calculateTotalAmount(products, discountInput = 0) {
    let subtotal = 0;
    products.forEach(p => {
        const price = Number(p.price || 0);
        const qty = Number(p.quantity !== undefined && p.quantity !== null ? p.quantity : 0);
        const disc = Number(p.discount || 0);
        const discType = p.discount_type || 'percentage';

        let rowBase = round2(price * qty);
        let rowLineAmount = rowBase;

        if (discType === 'percentage') {
            rowLineAmount = rowBase - (rowBase * (disc / 100));
        } else {
            rowLineAmount = rowBase - disc;
        }

        subtotal += round2(rowLineAmount);
    });

    const isPercentage = $('.discount-toggle button:first-child').hasClass('active');
    let discountAmount = isPercentage ? round2(subtotal * (Number(discountInput) / 100)) : Number(discountInput || 0);

    const taxable = Math.max(0, round2(subtotal - discountAmount));
    const gst = round2(taxable * 0.18);
    const total = round2(taxable + gst);

    return {
        subtotal,
        discountAmount,
        taxable,
        gst,
        total
    };
}

function updateLiveTotals() {
    const discountVal = parseFloat($('#discount').val() || 0);
    const totals = calculateTotalAmount(quotationItems, discountVal);

    $('#preview-subtotal').text('₹ ' + formatAmount(totals.subtotal, 2));
    $('#preview-discount').text('₹ ' + formatAmount(totals.discountAmount, 2));
    $('#preview-taxable').text('₹ ' + formatAmount(totals.taxable, 2));
    $('#preview-gst').text('₹ ' + formatAmount(totals.gst, 2));
    $('#preview-total').text('₹ ' + formatAmount(totals.total, 2));
}

function formatCurrency(value) {
    const num = Math.round(Number(value || 0));
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}

function round2(n) { return Math.round((n + Number.EPSILON) * 100) / 100; }

function formatAmount(value, fixedDecimals) {
    const num = Number(value || 0);
    if (typeof fixedDecimals === 'number') {
        return num.toFixed(fixedDecimals);
    }
    const rounded = Math.round(num);
    return rounded.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}

function numberToWordsIndian(num) {
    num = Math.floor(Math.abs(Number(num)));
    if (num === 0) return 'Zero Only';
    const ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
    const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

    function twoDigits(n) {
        if (n < 20) return ones[n];
        const t = Math.floor(n / 10);
        const o = n % 10;
        return tens[t] + (o ? ' ' + ones[o] : '');
    }

    function threeDigits(n) {
        const h = Math.floor(n / 100);
        const rest = n % 100;
        let s = '';
        if (h) s += ones[h] + ' Hundred';
        if (rest) s += (s ? ' ' : '') + twoDigits(rest);
        return s;
    }

    const parts = [];
    const crore = Math.floor(num / 10000000);
    num %= 10000000;
    const lakh = Math.floor(num / 100000);
    num %= 100000;
    const thousand = Math.floor(num / 1000);
    num %= 1000;
    const hundred = num;

    if (crore) parts.push(twoDigits(crore) + ' Crore');
    if (lakh) parts.push(twoDigits(lakh) + ' Lakh');
    if (thousand) parts.push(twoDigits(thousand) + ' Thousand');
    if (hundred) parts.push(threeDigits(hundred));

    return 'Rupees ' + parts.join(' ') + ' Only';
}

function capitalize(s) { return (s || '').charAt(0).toUpperCase() + (s || '').slice(1); }

function generateQuoteId() {
    const d = new Date();
    const ymd = d.toISOString().slice(0, 10).replace(/-/g, '');
    const hms = String(d.getHours()).padStart(2, '0') + String(d.getMinutes()).padStart(2, '0') + String(d.getSeconds()).padStart(2, '0');
    return `QUOTE-${ymd}-${hms}`;
}

function getProductName(productId) {
    const p = (productsData || []).find(x => String(x.id) === String(productId));
    return p ? p.product_name : String(productId);
}
</script>
@endpush
