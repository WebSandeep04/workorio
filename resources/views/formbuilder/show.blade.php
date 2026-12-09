@extends('layouts.app')

@section('title', $form->name . ' - Form')

@php
    $fields = is_array($form->fields) ? $form->fields : (json_decode($form->fields, true) ?: []);

    $normalizeLabel = function (array $field) {
        $source = $field['label'] ?? $field['name'] ?? '';
        $label = str_replace(['_', '-'], ' ', $source);
        $label = preg_replace('/([a-z])([A-Z])/', '$1 $2', $label ?? '');
        $label = ucwords(strtolower(trim($label ?? '')));
        // Remove leading "Sender" word if present
        $label = preg_replace('/^\s*sender\s+/i', '', $label);
        return trim($label);
    };

    $resolveType = function (array $field) {
        $name = strtolower($field['name'] ?? '');
        $type = strtolower($field['type'] ?? ($field['data_type'] ?? 'text'));

        if (str_contains($name, 'email')) { return 'email'; }
        if (str_contains($name, 'phone') || str_contains($name, 'mobile')) { return 'tel'; }
        if (in_array($type, ['int','bigint','integer','smallint','mediumint','tinyint','decimal','double','float'], true)) { return 'number'; }
        if (in_array($type, ['timestamp','datetime'], true)) { return 'datetime-local'; }
        if ($type === 'date') { return 'date'; }
        if (str_contains($type, 'text')) { return 'textarea'; }
        return 'text';
    };

    $shortcodeSnippet = '<x-form-builder id="' . $form->id . '" />';
    $iframeSnippet = '<iframe src="' . route('formbuilder.view', ['form' => $form->id, 'embed' => 1]) . '" style="border:0;width:100%;min-height:560px;" title="' . e($form->name) . '" loading="lazy"></iframe>';
    
    // Public Embed Logic
    $currentTenantId = session('tenant_id', 1);
    $publicUrl = route('public.form.view', ['tenant' => $currentTenantId, 'form' => $form->id]);
    $publicSubmitUrl = route('public.form.submit', ['tenant' => $currentTenantId, 'form' => $form->id]);
    $publicIframeSnippet = '<iframe src="' . $publicUrl . '" style="border:0;width:100%;min-height:560px;" title="' . e($form->name) . '" loading="lazy"></iframe>';

    $htmlLines = [];
    $htmlLines[] = '<!-- FormBuilder HTML Embed Code -->';
    

    // The Form
    $htmlLines[] = '<form id="fb-embedded-form-' . $form->id . '" method="POST" action="' . $publicSubmitUrl . '" style="font-family: sans-serif;">';
    $htmlLines[] = '    <input type="hidden" name="_fb_embed" value="1">';
    foreach ($fields as $field) {
        $name = $field['name'] ?? null;
        if (!$name) { continue; }
        $label = $normalizeLabel($field);
        $type = $resolveType($field);
        $requiredAttr = !empty($field['required']) ? ' required' : '';
        $labelText = $label . (!empty($field['required']) ? ' *' : '');
        $safeLabel = htmlspecialchars($labelText, ENT_QUOTES, 'UTF-8');
        $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        $htmlLines[] = '    <div class="col-12" style="margin-bottom: 1rem;">';
        $htmlLines[] = '        <label class="form-label" style="display: block; margin-bottom: 0.5rem; font-weight: 500;">' . $safeLabel . '</label>';
        if ($type === 'textarea') {
            $htmlLines[] = '        <textarea class="form-control" name="' . $safeName . '" rows="3" placeholder="Enter ' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '" style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;"' . $requiredAttr . '></textarea>';
        } else {
            $htmlLines[] = '        <input class="form-control" type="' . $type . '" name="' . $safeName . '" placeholder="Enter ' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '" style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;"' . $requiredAttr . ' />';
        }
        $htmlLines[] = '    </div>';
    }
    $htmlLines[] = '    <div class="col-12 text-end" style="margin-top: 1rem; text-align: right;">';
    $htmlLines[] = '        <button id="fb-submit-btn-' . $form->id . '" type="submit" class="btn btn-primary" style="padding: 0.5rem 1.5rem; background: #434afa; color: #fff; border: none; border-radius: 4px; cursor: pointer;">Submit</button>';
    $htmlLines[] = '    </div>';
    $htmlLines[] = '</form>';
    
    // AJAX Submission Script
    $htmlLines[] = '<script>';
    $htmlLines[] = 'document.addEventListener("DOMContentLoaded", function() {';
    $htmlLines[] = '    var form = document.getElementById("fb-embedded-form-' . $form->id . '");';
    $htmlLines[] = '    var submitBtn = document.getElementById("fb-submit-btn-' . $form->id . '");';
    $htmlLines[] = '    if(form) {';
    $htmlLines[] = '        form.addEventListener("submit", function(e) {';
    $htmlLines[] = '            e.preventDefault();';
    $htmlLines[] = '            var originalText = submitBtn.innerHTML;';
    $htmlLines[] = '            submitBtn.innerHTML = "Submitting...";';
    $htmlLines[] = '            submitBtn.disabled = true;';
    $htmlLines[] = '            var formData = new FormData(form);';
    $htmlLines[] = '            fetch(form.action, { method: "POST", body: formData, headers: { "Accept": "application/json" } })';
    $htmlLines[] = '            .then(function(res) { return res.json(); })';
    $htmlLines[] = '            .then(function(data) {';
    $htmlLines[] = '                if(data.success) {';
    $htmlLines[] = '                    form.reset();';
    $htmlLines[] = '                    submitBtn.innerHTML = originalText;';
    $htmlLines[] = '                    submitBtn.disabled = false;';
    $htmlLines[] = '                } else {';
    $htmlLines[] = '                    alert(data.message || "There was an error.");';
    $htmlLines[] = '                    submitBtn.innerHTML = originalText;';
    $htmlLines[] = '                    submitBtn.disabled = false;';
    $htmlLines[] = '                }';
    $htmlLines[] = '            }).catch(function(err) {';
    $htmlLines[] = '                alert("Network error occurred.");';
    $htmlLines[] = '                submitBtn.innerHTML = originalText;';
    $htmlLines[] = '                submitBtn.disabled = false;';
    $htmlLines[] = '            });';
    $htmlLines[] = '        });';
    $htmlLines[] = '    }';
    $htmlLines[] = '});';
    $htmlLines[] = '</script>';

    $htmlSnippet = implode("\n", $htmlLines);
@endphp

@push('styles')
<style>
    .fb-view-wrapper {
        padding: 4px 4px 28px;
    }
    .container-narrow { max-width: 1120px; }

    /* Left Card: Embed Option */
    .embed-card,
    .card-form {
        border: 1px solid #E6E8F0;
        border-radius: 16px;
        background: #FFFFFF;
        color: #1D1E20;
        box-shadow: 0 1px 3px rgba(29, 30, 32, 0.04);
        overflow: hidden;
    }

    .embed-header {
        background: #F8FAFD;
        border-bottom: 1px solid #E6E8F0;
        padding: 13px 18px;
        font-weight: 700;
        font-size: 14px;
        color: #1D1E20;
    }

    .embed-header .badge {
        background: #EEF4FF;
        color: #1D74F9;
        border: 1px solid #D5E3FF;
        font-weight: 700;
    }

    .embed-card .card-body {
        padding: 18px;
    }

    .snippet-block + .snippet-block { margin-top: 16px; }

    .snippet-block label {
        color: #1D1E20;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.05em;
    }

    .snippet { position: relative; }

    .code-area {
        font-family: 'SFMono-Regular', Consolas, Menlo, Monaco, ui-monospace;
        font-size: 12.5px;
        background: #F8FAFD;
        color: #1D1E20;
        border: 1px solid #DADCE5;
        border-radius: 10px;
        min-height: 100px;
        padding: 10px 12px;
        resize: vertical;
    }

    .copy-snippet {
        position: absolute;
        bottom: 8px;
        right: 8px;
        border-radius: 8px;
        border: 1px solid #D5E3FF;
        background: #EEF4FF;
        color: #1D74F9;
        font-weight: 600;
        font-size: 12px;
        padding: 4px 10px;
        line-height: 1.2;
        transition: all 0.16s ease;
        top: auto;
    }

    .copy-snippet:hover {
        background: #1D74F9;
        color: #FFFFFF;
        border-color: #1D74F9;
    }

    /* Right Card: Preview Form */
    .form-header {
        background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
        color: #FFFFFF;
        padding: 14px 18px;
    }

    .form-header .badge {
        background: rgba(255, 255, 255, 0.22);
        color: #FFFFFF;
        font-size: 11.5px;
        font-weight: 600;
    }

    .form-card-body {
        padding: 20px;
        background: #FFFFFF;
    }

    .card-form .form-label {
        font-weight: 700;
        color: #1D1E20;
        font-size: 12.5px;
        margin-bottom: 5px;
    }

    .card-form .form-control {
        border-radius: 10px;
        border: 1px solid #DADCE5;
        background: #F8FAFD;
        color: #111827;
        padding: 8px 12px;
        font-size: 13px;
        transition: border-color 0.16s ease, box-shadow 0.16s ease;
    }

    .card-form .form-control:focus {
        border-color: #1D74F9;
        background: #FFFFFF;
        box-shadow: 0 0 0 3px rgba(29, 116, 249, 0.12);
    }

    .submit-btn {
        background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%);
        border: none;
        padding: 8px 22px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 13.5px;
        color: #FFFFFF;
        box-shadow: 0 3px 10px rgba(29, 116, 249, 0.25);
    }

    .submit-btn:hover { opacity: 0.94; color: #FFFFFF; }
    .footer-note { color: #6B7280; font-size: 12px; font-weight: 500; }

    @media (max-width: 991.98px) {
        .form-card-body { padding: 15px; }
    }
</style>
@endpush

@section('content')
<div class="fb-view-wrapper">
    <div class="container container-narrow">
        <div class="lms-toolbar-row mb-3">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('formbuilder.index') }}" class="lms-btn-outline text-decoration-none" style="height: 34px; padding: 0 12px; border-radius: 10px; font-size: 12.5px;">
                    <i class="bi bi-arrow-left"></i> Back to Forms
                </a>
                <span class="fw-bold" style="font-size: 15px; color: #1D1E20;">{{ $form->name }}</span>
            </div>
            <div class="lms-toolbar-actions">
                <a href="{{ route('formbuilder.config', $form->id) }}" class="lms-btn-outline text-decoration-none" style="height: 34px; font-size: 12.5px;">
                    <i class="bi bi-database-gear"></i> DB Config
                </a>
                <a href="{{ route('formbuilder.edit', $form->id) }}" class="lms-btn-outline text-decoration-none" style="height: 34px; font-size: 12.5px;">
                    <i class="bi bi-pencil"></i> Edit Form
                </a>
            </div>
        </div>

        <div class="row g-3 align-items-stretch">
                <div class="col-12 col-lg-5">
                    <div class="card embed-card h-100">
                        <div class="embed-header d-flex justify-content-between align-items-center">
                            <div><i class="bi bi-box-arrow-up-right text-primary me-2"></i>Embed Options</div>
                            <span class="badge rounded-pill">{{ count($fields) }} fields</span>
                        </div>
                        <div class="card-body">
                            <p class="mb-3 text-muted" style="font-size: 13px;">Copy the code below to embed this form on any website.</p>

                            <div class="snippet-block">
                                <label class="mb-2">Iframe Embed Code</label>
                                <div class="snippet">
                                    <textarea class="form-control code-area" id="snippet-public-{{ $form->id }}" rows="3" readonly>{{ $publicIframeSnippet }}</textarea>
                                    <button type="button" class="btn copy-snippet" data-target="snippet-public-{{ $form->id }}">Copy</button>
                                </div>
                                <div class="form-text text-muted" style="font-size: 11.5px;">Place this code on your website to display the form.</div>
                            </div>

                            <div class="snippet-block mt-3">
                                <label class="mb-2">HTML Source Code</label>
                                <div class="snippet">
                                    <textarea class="form-control code-area" id="snippet-html-{{ $form->id }}" rows="6" readonly>{{ $htmlSnippet }}</textarea>
                                    <button type="button" class="btn copy-snippet" data-target="snippet-html-{{ $form->id }}">Copy</button>
                                </div>
                                <div class="form-text text-muted" style="font-size: 11.5px;">Use this raw HTML if you want to merge it with your website theme.</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-7">
                    <div class="card card-form h-100">
                        <div class="form-header d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">{{ $form->name }}</div>
                                <div class="small opacity-75">Live form preview</div>
                            </div>
                            <span class="badge rounded-pill">Preview</span>
                        </div>
                        <div class="form-card-body">
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form class="row g-3" method="POST" action="{{ route('formbuilder.submit', $form->id) }}">
                        @csrf
                        @foreach($fields as $f)
                            @php
                                $name = $f['name'] ?? '';
                                $type = strtolower($f['type'] ?? ($f['data_type'] ?? 'text'));
                                // Make label more readable: handle underscores, camelCase, and capitalize properly
                                $label = $f['label'] ?? $name;
                                $label = str_replace(['_', '-'], ' ', $label);
                                // Convert camelCase to Title Case
                                $label = preg_replace('/([a-z])([A-Z])/', '$1 $2', $label);
                                $label = ucwords(strtolower($label));
                                $isRequired = (bool)($f['required'] ?? false);
                                $inputType = 'text';
                                if (str_contains($name, 'email')) $inputType = 'email';
                                elseif (str_contains($name, 'phone') || str_contains($name, 'mobile')) $inputType = 'tel';
                                elseif (in_array($type, ['int','bigint','integer','smallint','mediumint','tinyint','decimal','double','float'])) $inputType = 'number';
                                elseif ($type === 'timestamp' || $type === 'datetime') $inputType = 'datetime-local';
                                elseif ($type === 'date') $inputType = 'date';
                                elseif (str_contains($type, 'text')) $inputType = 'textarea';
                            @endphp
                            <div class="col-12">
                                <label class="form-label">{{ $label }} @if($isRequired)<span class="text-danger">*</span>@endif</label>
                                @if($inputType === 'textarea')
                                    <textarea class="form-control" rows="3" name="{{ $name }}" placeholder="Enter {{ $label }}" @if($isRequired) required @endif></textarea>
                                @else
                                    <input class="form-control" type="{{ $inputType }}" name="{{ $name }}" placeholder="Enter {{ $label }}" @if($isRequired) required @endif />
                                @endif
                            </div>
                        @endforeach
                        @if(empty($fields))
                            <div class="col-12 text-muted">No fields to show.</div>
                        @endif
                        <div class="col-12 text-center">
                            <button type="submit" class="btn btn-primary submit-btn">Submit</button>
                        </div>
                    </form>
                        </div>
                    </div>
                </div>
        </div>
        <div class="mt-3 text-center footer-note">Powered by Workorio</div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.copy-snippet').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const targetId = this.getAttribute('data-target');
                const el = document.getElementById(targetId);
                if (!el) { return; }
                el.select();
                el.setSelectionRange(0, 99999);
                try {
                    const text = el.value;
                    navigator.clipboard.writeText(text).then(() => {
                        this.innerText = 'Copied!';
                        this.classList.add('btn-success');
                        setTimeout(() => {
                            this.innerText = 'Copy';
                            this.classList.remove('btn-success');
                        }, 1600);
                    }).catch(() => {
                        document.execCommand('copy');
                    });
                } catch (err) {
                    document.execCommand('copy');
                }
            });
        });
    });
</script>
@endpush


