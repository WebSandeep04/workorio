@extends('layouts.app')

@section('title', 'Import New List')
@section('page_title', 'Lead Ingestion')

@push('styles')
<style>
    .import-wizard {
        max-width: 680px;
        margin: 12px auto 28px;
        background: #FFFFFF;
        border: 1px solid #E6E8F0;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(29, 30, 32, 0.05);
        overflow: hidden;
    }

    .wizard-header {
        background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
        padding: 18px 22px;
        color: #FFFFFF;
        text-align: center;
    }

    .wizard-steps {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 12px;
        padding: 16px;
        background: #F8FAFD;
        border-bottom: 1px solid #E6E8F0;
    }

    .step-circle {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #E2E8F0;
        color: #454856;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 13px;
    }
    .step-circle.active { background: #1D74F9; color: #FFFFFF; box-shadow: 0 3px 10px rgba(29, 116, 249, 0.25); }
    .step-circle.completed { background: #10B981; color: #FFFFFF; }

    .wizard-body { padding: 24px; }
    .step-content { display: none; }
    .step-content.active { display: block; animation: fadeIn 0.25s ease; }

    @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }

    .form-group-modern { margin-bottom: 16px; }
    .form-label-modern { display: block; font-size: 12.5px; font-weight: 700; color: #1D1E20; margin-bottom: 6px; }
    .form-control-modern { width: 100%; border: 1px solid #DADCE5; border-radius: 10px; padding: 9px 12px; font-size: 13.5px; color: #111827; background: #FFFFFF; transition: all 0.16s ease; }
    .form-control-modern:focus { border-color: #1D74F9; outline: none; box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.12); }

    .file-drop-zone {
        border: 2px dashed #CBD5E1;
        border-radius: 14px;
        padding: 36px 24px;
        text-align: center;
        cursor: pointer;
        transition: all 0.18s ease;
        background: #F8FAFD;
    }
    .file-drop-zone:hover { border-color: #1D74F9; background: #EEF4FF; }
    .file-drop-zone i { font-size: 36px; color: #1D74F9; display: block; margin-bottom: 10px; }
    .file-name-display { margin-top: 10px; font-weight: 600; color: #1D74F9; font-size: 13px; display: none; }

    .wizard-footer { padding: 14px 24px; background: #F8FAFD; border-top: 1px solid #E6E8F0; display: flex; justify-content: space-between; align-items: center; }
    .btn-wizard { padding: 8px 18px; border-radius: 10px; font-weight: 600; font-size: 13px; display: inline-flex; align-items: center; gap: 6px; transition: all 0.16s ease; border: none; }
    .btn-next { background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); color: #FFFFFF; box-shadow: 0 3px 10px rgba(29, 116, 249, 0.25); }
    .btn-next:hover { opacity: 0.94; transform: translateY(-1px); }
    .btn-prev { background: #FFFFFF; border: 1px solid #DADCE5; color: #454856; }

    .template-card {
        background: #FFFBEB;
        border: 1px solid #FDE68A;
        border-radius: 12px;
        padding: 12px 14px;
        margin-top: 16px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }
    .template-card i { color: #D97706; font-size: 18px; flex-shrink: 0; }
    .template-card p { font-size: 12px; color: #78350F; margin: 0; line-height: 1.5; }
    .template-card-inner {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        width: 100%;
    }
    .template-download-btn {
        height: 32px;
        font-size: 11.5px;
        padding: 0 12px;
        white-space: nowrap;
        flex-shrink: 0;
        border-radius: 8px;
    }
    @media (max-width: 576px) {
        .import-wizard {
            margin: 8px auto 20px;
            border-radius: 14px;
        }
        .wizard-body {
            padding: 16px;
        }
        .wizard-footer {
            padding: 12px 16px;
            gap: 8px;
        }
        .file-drop-zone {
            padding: 24px 16px;
        }
        .template-card {
            padding: 12px;
        }
        .template-card-inner {
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
        }
        .template-download-btn {
            width: 100%;
            justify-content: center;
            height: 36px;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-2">
    <div class="lms-toolbar-row mb-2" style="max-width: 680px; margin: 0 auto;">
        <a href="{{ route('calling.list.index') }}" class="lms-btn-outline text-decoration-none" style="height: 34px; padding: 0 12px; border-radius: 10px; font-size: 12.5px;">
            <i class="bi bi-arrow-left"></i> Back to Lists
        </a>
    </div>

    <div class="import-wizard">
        <div class="wizard-header">
            <h4 class="mb-1 fw-bold" style="font-size: 17px;"><i class="bi bi-file-earmark-arrow-up me-2"></i>New Lead List</h4>
            <p class="mb-0 small opacity-90">Follow the steps to ingest your contacts</p>
        </div>

        <div class="wizard-steps">
            <div class="step-circle active" id="dot1">1</div>
            <div style="width: 48px; height: 2px; background: #E2E8F0;"></div>
            <div class="step-circle" id="dot2">2</div>
        </div>

        <form action="{{ route('calling.list.store') }}" method="POST" enctype="multipart/form-data" id="importForm">
            @csrf
            <div class="wizard-body">
                <!-- Step 1: List Identity -->
                <div class="step-content active" id="step1">
                    <div class="form-group-modern">
                        <label for="listName" class="form-label-modern">Give your list a name</label>
                        <input type="text" name="name" id="listName" class="form-control-modern" placeholder="e.g. Real Estate HNI - Mumbai" required>
                    </div>
                    <div class="mt-3 p-3 rounded-3" style="background: #F8FAFD; border: 1px solid #E6E8F0;">
                        <small class="fw-bold d-block mb-1" style="color: #1D74F9; font-size: 11px;">PRO TIP</small>
                        <p class="small mb-0 text-dark">A descriptive name helps you identify the lead source when creating future campaigns.</p>
                    </div>
                </div>

                <!-- Step 2: Data Upload -->
                <div class="step-content" id="step2">
                    <div class="alert alert-warning py-2 mb-3 border-0" style="background: #FFFBEB; border: 1px solid #FDE68A !important; border-radius: 10px;">
                        <p class="small mb-0 text-dark"><i class="bi bi-exclamation-triangle-fill me-2 text-warning"></i> <strong>Important:</strong> Please save your Excel file as <strong>CSV (Comma Delimited)</strong> before uploading.</p>
                    </div>

                    <label class="form-label-modern">Upload Data Source (CSV Only)</label>
                    <div class="file-drop-zone" id="dropZone">
                        <i class="bi bi-file-earmark-spreadsheet"></i>
                        <span class="fw-bold d-block text-dark">Select your CSV File</span>
                        <span class="text-muted small">Only .csv and .txt files are supported</span>
                        <div class="file-name-display" id="fileName"></div>
                        <input type="file" name="excel_file" id="fileInput" class="d-none" accept=".csv, .txt">
                    </div>

                    <div class="template-card">
                        <i class="bi bi-info-circle-fill"></i>
                        <div class="w-100">
                            <div class="template-card-inner">
                                <div>
                                    <p><strong>Recommended Headers:</strong> Name, Email, Phone, Address, City, State, Company Name, Contact Person, Legal Status, GST Number, Turnover.</p>
                                    <p class="mt-1">While only Name and Phone are mandatory, including these headers ensures all data is successfully mapped.</p>
                                </div>
                                <a href="{{ route('calling.list.download-template') }}" class="lms-btn-outline template-download-btn text-decoration-none">
                                    <i class="bi bi-download"></i> Dummy Template
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="wizard-footer">
                <button type="button" class="btn-wizard btn-prev d-none" id="prevBtn">
                    <i class="bi bi-chevron-left"></i> Back
                </button>
                <div class="ms-auto">
                    <button type="button" class="btn-wizard btn-next" id="nextBtn">
                        Next <i class="bi bi-chevron-right"></i>
                    </button>
                    <button type="submit" class="btn-wizard btn-next d-none" id="submitBtn">
                        <i class="bi bi-check-circle-fill"></i> Ingest Data
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        let currentStep = 1;

        $('#nextBtn').on('click', function() {
            if (currentStep === 1) {
                if (!$('#listName').val().trim()) {
                    Swal.fire('Error', 'Please enter a list name to continue.', 'error');
                    return;
                }
                
                $('#step1').removeClass('active');
                $('#step2').addClass('active');
                $('#dot1').removeClass('active').addClass('completed');
                $('#dot2').addClass('active');
                
                $(this).addClass('d-none');
                $('#submitBtn').removeClass('d-none');
                $('#prevBtn').removeClass('d-none');
                currentStep = 2;
            }
        });

        $('#prevBtn').on('click', function() {
            if (currentStep === 2) {
                $('#step2').removeClass('active');
                $('#step1').addClass('active');
                $('#dot1').addClass('active').removeClass('completed');
                $('#dot2').removeClass('active');
                
                $('#nextBtn').removeClass('d-none');
                $('#submitBtn').addClass('d-none');
                $(this).addClass('d-none');
                currentStep = 1;
            }
        });

        $('#dropZone').on('click', () => $('#fileInput').click());
        
        $('#fileInput').on('click', (e) => e.stopPropagation());

        $('#fileInput').on('change', function() {
            if (this.files && this.files[0]) {
                $('#fileName').text(this.files[0].name).show();
                $('.file-drop-zone').css('border-color', '#10b981').css('background', '#f0fdf4');
            }
        });

        $('#importForm').on('submit', function() {
            if (!$('#fileInput').val()) {
                Swal.fire('Error', 'Please select a file to import.', 'error');
                return false;
            }
            $('#submitBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Processing...');
        });
    });
</script>
@endpush
