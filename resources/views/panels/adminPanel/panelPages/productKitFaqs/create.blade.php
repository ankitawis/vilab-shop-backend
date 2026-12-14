@extends('panels.adminPanel.panelLayout.adminPanelLayout')
@section('panel')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('assets/panelFiles/admin-header-tab.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/panelFiles/admin-home-design.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/panelFiles/admin-shop.css') }}?v={{ time() }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <div class="app-main__inner">
        <div class="tab-content">
            <div class="tab-pane tabs-animation fade show active" role="tabpanel">
                <div class="row">
                    <div class="col-md-12">
                        <div class="main-card mb-3 card">

                            {{-- Premium Header --}}
                            <div class="premium-card-header">
                                <div class="premium-header-title-area">
                                    <div class="premium-header-icon-wrapper">
                                        <i class="fa-solid fa-circle-question"></i>
                                    </div>
                                    <div class="premium-header-text-group">
                                        <h4 class="premium-header-main-title">Add Product Kit FAQ</h4>
                                        <span class="premium-header-subtitle">Create frequently asked questions and troubleshooting guides for hardware kits</span>
                                    </div>
                                </div>
                                <ul class="nav premium-nav-tabs">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.productKitFaqsPanel') }}" class="nav-link list">
                                            <i class="fa-solid fa-table-list mr-1"></i> FAQs List
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.productKitFaqs.create') }}" class="active nav-link add">
                                            <i class="fa-solid fa-circle-plus mr-1"></i> Add FAQ
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            <div class="card-body">

                                @if(session('error'))
                                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="border-radius: 8px;">
                                        <i class="fa-solid fa-circle-exclamation mr-2"></i> {{ session('error') }}
                                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                                    </div>
                                @endif

                                @if (isset($errors) && $errors->any())
                                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="border-radius: 8px;">
                                        <strong><i class="fa-solid fa-triangle-exclamation mr-2"></i> Please fix the errors below:</strong>
                                        <ul class="mb-0 mt-2 pl-3">
                                            @foreach ($errors->all() as $err)
                                                <li>{{ $err }}</li>
                                            @endforeach
                                        </ul>
                                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                                    </div>
                                @endif

                                <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                                    <div>
                                        <h5 class="mb-1 font-weight-bold text-dark">Create New FAQ</h5>
                                        <p class="text-muted mb-0" style="font-size: 0.88rem;">Select a hardware product kit and specify common questions and verified answers.</p>
                                    </div>
                                    <a href="{{ route('admin.productKitFaqsPanel') }}" class="btn btn-outline-secondary btn-sm" style="border-radius: 6px;">
                                        <i class="fa-solid fa-arrow-left mr-1"></i> Back to List
                                    </a>
                                </div>

                                <form method="POST" action="{{ route('admin.productKitFaqs.store') }}" id="createFaqForm" novalidate>
                                    @csrf

                                    {{-- Section: Product Kit Selection --}}
                                    <div class="card mb-4 border" style="border-radius: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                                        <div class="card-body p-4">
                                            <h6 class="font-weight-bold text-dark mb-3" style="font-size: 0.95rem;">
                                                <i class="fa-solid fa-boxes-stacked mr-2 text-primary"></i> Target Hardware Kit
                                            </h6>

                                            <div class="form-group mb-0">
                                                <label for="prodKit_faq_productKit_id" class="font-weight-600 mb-1" style="font-size: 0.88rem;">
                                                    Select Product Kit <span class="text-danger">*</span>
                                                </label>
                                                <select name="prodKit_faq_productKit_id" 
                                                        id="prodKit_faq_productKit_id" 
                                                        class="form-control select2 @error('prodKit_faq_productKit_id') is-invalid @enderror" 
                                                        style="height: 42px; border-radius: 8px;">
                                                    <option value="">-- Choose a Product Kit --</option>
                                                    @foreach($productKits as $kit)
                                                        <option value="{{ $kit->productKit_id }}" {{ old('prodKit_faq_productKit_id') == $kit->productKit_id ? 'selected' : '' }}>
                                                            {{ $kit->productKit_Name }} {{ $kit->productKit_Sku ? '(' . $kit->productKit_Sku . ')' : '' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('prodKit_faq_productKit_id')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                                <small class="form-text text-muted">Select the hardware kit this question applies to.</small>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Section: FAQ Questions and Answers Container --}}
                                    <div class="card mb-4 border" style="border-radius: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                                        <div class="card-body p-4">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h6 class="font-weight-bold text-dark mb-0" style="font-size: 0.95rem;">
                                                    <i class="fa-solid fa-comments mr-2 text-primary"></i> Questions & Answers
                                                </h6>
                                                <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddMoreFaq" style="border-radius: 6px;">
                                                    <i class="fa-solid fa-plus mr-1"></i> Add Another FAQ
                                                </button>
                                            </div>

                                            <div id="faqItemsContainer">
                                                {{-- Primary FAQ Item #1 --}}
                                                <div class="faq-entry-card p-3 mb-3 border rounded bg-light" style="position: relative;">
                                                    <div class="form-group mb-3">
                                                        <label class="font-weight-600 mb-1" style="font-size: 0.88rem;">
                                                            Question <span class="text-danger">*</span>
                                                        </label>
                                                        <input type="text" 
                                                               name="prodKit_faqs_ques[]" 
                                                               class="form-control @error('prodKit_faqs_ques.0') is-invalid @enderror @error('prodKit_faqs_ques') is-invalid @enderror" 
                                                               value="{{ is_array(old('prodKit_faqs_ques')) ? old('prodKit_faqs_ques.0') : old('prodKit_faqs_ques') }}" 
                                                               placeholder="e.g. Which programming software is this kit compatible with?" 
                                                               style="height: 42px; border-radius: 8px;">
                                                        @error('prodKit_faqs_ques.0')
                                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                                        @enderror
                                                        @error('prodKit_faqs_ques')
                                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <div class="form-group mb-0">
                                                        <label class="font-weight-600 mb-1" style="font-size: 0.88rem;">
                                                            Answer <span class="text-danger">*</span>
                                                        </label>
                                                        <textarea name="prodKit_faqs_answer[]" 
                                                                  rows="4" 
                                                                  class="form-control @error('prodKit_faqs_answer.0') is-invalid @enderror @error('prodKit_faqs_answer') is-invalid @enderror" 
                                                                  placeholder="Provide a comprehensive and helpful answer..." 
                                                                  style="border-radius: 8px;">{{ is_array(old('prodKit_faqs_answer')) ? old('prodKit_faqs_answer.0') : old('prodKit_faqs_answer') }}</textarea>
                                                        @error('prodKit_faqs_answer.0')
                                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                                        @enderror
                                                        @error('prodKit_faqs_answer')
                                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>

                                                {{-- Repopulate any extra items from old input on validation failure --}}
                                                @if(is_array(old('prodKit_faqs_ques')) && count(old('prodKit_faqs_ques')) > 1)
                                                    @foreach(old('prodKit_faqs_ques') as $extraIdx => $extraQ)
                                                        @if($extraIdx > 0)
                                                            <div class="faq-entry-card p-3 mb-3 border rounded bg-light" style="position: relative;">
                                                                <button type="button" class="btn btn-sm btn-outline-danger btn-remove-faq" style="position: absolute; top: 12px; right: 12px; border-radius: 4px; padding: 2px 7px;">
                                                                    <i class="fa-solid fa-trash-can"></i> Remove
                                                                </button>
                                                                <div class="form-group mb-3">
                                                                    <label class="font-weight-600 mb-1" style="font-size: 0.88rem;">
                                                                        Question #{{ $extraIdx + 1 }} <span class="text-danger">*</span>
                                                                    </label>
                                                                    <input type="text" 
                                                                           name="prodKit_faqs_ques[]" 
                                                                           class="form-control @error('prodKit_faqs_ques.' . $extraIdx) is-invalid @enderror" 
                                                                           value="{{ $extraQ }}" 
                                                                           style="height: 42px; border-radius: 8px;">
                                                                    @error('prodKit_faqs_ques.' . $extraIdx)
                                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                                    @enderror
                                                                </div>
                                                                <div class="form-group mb-0">
                                                                    <label class="font-weight-600 mb-1" style="font-size: 0.88rem;">
                                                                        Answer #{{ $extraIdx + 1 }} <span class="text-danger">*</span>
                                                                    </label>
                                                                    <textarea name="prodKit_faqs_answer[]" 
                                                                              rows="4" 
                                                                              class="form-control @error('prodKit_faqs_answer.' . $extraIdx) is-invalid @enderror" 
                                                                              style="border-radius: 8px;">{{ old('prodKit_faqs_answer.' . $extraIdx) }}</textarea>
                                                                    @error('prodKit_faqs_answer.' . $extraIdx)
                                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                                    @enderror
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Section: Publishing Status --}}
                                    <div class="card mb-4 border" style="border-radius: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                                        <div class="card-body p-4">
                                            <h6 class="font-weight-bold text-dark mb-3" style="font-size: 0.95rem;">
                                                <i class="fa-solid fa-toggle-on mr-2 text-primary"></i> Publishing Status
                                            </h6>

                                            <div class="form-group mb-0" style="max-width: 320px;">
                                                <label for="prodKit_faqs_status" class="font-weight-600 mb-1" style="font-size: 0.88rem;">
                                                    Initial Status
                                                </label>
                                                <select name="prodKit_faqs_status" id="prodKit_faqs_status" class="form-control" style="height: 42px; border-radius: 8px;">
                                                    <option value="0" {{ old('prodKit_faqs_status', '0') == '0' ? 'selected' : '' }}>Active (Visible on product page)</option>
                                                    <option value="1" {{ old('prodKit_faqs_status') == '1' ? 'selected' : '' }}>Inactive (Draft / Hidden)</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Form Footer Actions --}}
                                    <div class="d-flex align-items-center justify-content-end pb-3" style="gap: 12px;">
                                        <a href="{{ route('admin.productKitFaqsPanel') }}" class="btn btn-outline-secondary px-4" style="border-radius: 8px; height: 42px; display: inline-flex; align-items: center;">
                                            Cancel
                                        </a>
                                        <button type="submit" class="btn btn-primary px-4" style="border-radius: 8px; height: 42px; display: inline-flex; align-items: center; font-weight: 600;">
                                            <i class="fa-solid fa-check mr-2"></i> Save FAQ
                                        </button>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            var faqCount = {{ is_array(old('prodKit_faqs_ques')) ? count(old('prodKit_faqs_ques')) : 1 }};

            // Initialize Searchable Select2 for Product Kit
            $('#prodKit_faq_productKit_id').select2({
                placeholder: "-- Choose a Product Kit --",
                allowClear: true,
                width: '100%'
            });

            // Clear invalid state on Select2 change
            $('#prodKit_faq_productKit_id').on('change select2:select select2:clear', function() {
                if ($(this).val()) {
                    $(this).removeClass('is-invalid');
                    $(this).next('.select2-container').removeClass('is-invalid');
                    $(this).closest('.form-group').find('.client-error-msg').remove();
                }
            });

            // Add more FAQ items dynamically
            $('#btnAddMoreFaq').on('click', function() {
                faqCount++;
                var html = `
                    <div class="faq-entry-card p-3 mb-3 border rounded bg-light" style="position: relative;">
                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove-faq" style="position: absolute; top: 12px; right: 12px; border-radius: 4px; padding: 2px 7px;">
                            <i class="fa-solid fa-trash-can"></i> Remove
                        </button>
                        <div class="form-group mb-3">
                            <label class="font-weight-600 mb-1" style="font-size: 0.88rem;">
                                Question #${faqCount} <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="prodKit_faqs_ques[]" class="form-control" placeholder="Enter question..." style="height: 42px; border-radius: 8px;">
                        </div>
                        <div class="form-group mb-0">
                            <label class="font-weight-600 mb-1" style="font-size: 0.88rem;">
                                Answer #${faqCount} <span class="text-danger">*</span>
                            </label>
                            <textarea name="prodKit_faqs_answer[]" rows="4" class="form-control" placeholder="Enter detailed answer..." style="border-radius: 8px;"></textarea>
                        </div>
                    </div>
                `;
                $('#faqItemsContainer').append(html);
            });

            // Remove dynamic FAQ item
            $(document).on('click', '.btn-remove-faq', function() {
                $(this).closest('.faq-entry-card').slideUp(200, function() {
                    $(this).remove();
                });
            });

            // Client-side Validation on Submit: Show error under input
            $('#createFaqForm').on('submit', function(e) {
                var form = this;
                var isValid = true;
                var $firstInvalid = null;

                // Clear previous client errors
                $(form).find('.client-error-msg').remove();
                $(form).find('.is-invalid').removeClass('is-invalid');

                // Check Product Kit Selection
                var $productSelect = $('#prodKit_faq_productKit_id');
                if (!$productSelect.val()) {
                    isValid = false;
                    $productSelect.addClass('is-invalid');
                    $productSelect.next('.select2-container').addClass('is-invalid');
                    $productSelect.next('.select2-container').after('<div class="invalid-feedback d-block client-error-msg">Please select a hardware product kit.</div>');
                    if (!$firstInvalid) $firstInvalid = $productSelect.next('.select2-container');
                }

                // Check all Question inputs
                $('input[name="prodKit_faqs_ques[]"]').each(function() {
                    var $input = $(this);
                    if (!$.trim($input.val())) {
                        isValid = false;
                        $input.addClass('is-invalid');
                        $input.after('<div class="invalid-feedback d-block client-error-msg">Please enter the question.</div>');
                        if (!$firstInvalid) $firstInvalid = $input;
                    }
                });

                // Check all Answer textareas
                $('textarea[name="prodKit_faqs_answer[]"]').each(function() {
                    var $textarea = $(this);
                    if (!$.trim($textarea.val())) {
                        isValid = false;
                        $textarea.addClass('is-invalid');
                        $textarea.after('<div class="invalid-feedback d-block client-error-msg">Please enter the answer.</div>');
                        if (!$firstInvalid) $firstInvalid = $textarea;
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                    if ($firstInvalid) {
                        $('html, body').animate({
                            scrollTop: $firstInvalid.offset().top - 120
                        }, 300);
                        $firstInvalid.focus();
                    }
                }
            });

            // Clear invalid on input change
            $(document).on('input change', '.is-invalid', function() {
                $(this).removeClass('is-invalid');
                $(this).next('.client-error-msg').remove();
            });
        });
    </script>
@endsection
