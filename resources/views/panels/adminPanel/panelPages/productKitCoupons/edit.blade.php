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
                                        <i class="fa-solid fa-ticket"></i>
                                    </div>
                                    <div class="premium-header-text-group">
                                        <h4 class="premium-header-main-title">Edit Product Kit Coupon</h4>
                                        <span class="premium-header-subtitle">Update discount voucher code, hardware kits eligibility, and expiry schedule</span>
                                    </div>
                                </div>
                                <ul class="nav premium-nav-tabs">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.productKitCouponsPanel') }}" class="nav-link list">
                                            <i class="fa-solid fa-table-list mr-1"></i> Coupons List
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.productKitCoupons.create') }}" class="nav-link add">
                                            <i class="fa-solid fa-circle-plus mr-1"></i> Add Coupon
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#" class="active nav-link edit">
                                            <i class="fa-solid fa-pen-to-square mr-1"></i> Edit Coupon #{{ $coupon->pk_coupon_id }}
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

                                @if(session('success'))
                                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 8px;">
                                        <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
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
                                        <h5 class="mb-1 font-weight-bold text-dark">Edit Coupon Details: <span class="text-primary font-mono">{{ $coupon->pk_coupon_name }}</span></h5>
                                        <p class="text-muted mb-0" style="font-size: 0.88rem;">Modify eligible hardware product kits, discount value, and validity schedule.</p>
                                    </div>
                                    <a href="{{ route('admin.productKitCouponsPanel') }}" class="btn btn-outline-secondary btn-sm" style="border-radius: 6px;">
                                        <i class="fa-solid fa-arrow-left mr-1"></i> Back to List
                                    </a>
                                </div>

                                <form method="POST" action="{{ route('admin.updateProductKitCouponPanel', $coupon->pk_coupon_id) }}" id="editCouponForm" novalidate>
                                    @csrf

                                    {{-- Section 1: Coupon Code & Status --}}
                                    <div class="card mb-4 border" style="border-radius: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                                        <div class="card-body p-4">
                                            <h6 class="font-weight-bold text-dark mb-3" style="font-size: 0.95rem;">
                                                <i class="fa-solid fa-ticket mr-2 text-primary"></i> Coupon Code & Identification
                                            </h6>

                                            <div class="row">
                                                <div class="col-md-7">
                                                    <div class="form-group mb-0">
                                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                                            <label for="pk_coupon_name" class="font-weight-600 mb-0" style="font-size: 0.88rem;">
                                                                Coupon Code <span class="text-danger">*</span>
                                                            </label>
                                                            <button type="button" class="btn btn-link btn-sm p-0 text-primary font-weight-600" id="btnGenCoupon" style="font-size: 0.8rem; text-decoration: none;">
                                                                <i class="fa-solid fa-wand-magic-sparkles mr-1"></i> Regenerate Code
                                                            </button>
                                                        </div>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text bg-white" style="border-radius: 8px 0 0 8px; border-right: none;">
                                                                    <i class="fa-solid fa-barcode text-muted"></i>
                                                                </span>
                                                            </div>
                                                            <input type="text" 
                                                                   name="pk_coupon_name" 
                                                                   id="pk_coupon_name" 
                                                                   class="form-control @error('pk_coupon_name') is-invalid @enderror" 
                                                                   value="{{ old('pk_coupon_name', $coupon->pk_coupon_name) }}" 
                                                                   placeholder="e.g. ROBOTICS50 or SUMMER25" 
                                                                   style="height: 42px; border-radius: 0 8px 8px 0; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase;">
                                                        </div>
                                                        @error('pk_coupon_name')
                                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                                        @enderror
                                                        <small class="form-text text-muted">Uppercase alphanumeric coupon code required at checkout.</small>
                                                    </div>
                                                </div>

                                                <div class="col-md-5">
                                                    <div class="form-group mb-0">
                                                        <label for="pk_coupon_status" class="font-weight-600 mb-1" style="font-size: 0.88rem;">
                                                            Status
                                                        </label>
                                                        <select name="pk_coupon_status" id="pk_coupon_status" class="form-control" style="height: 42px; border-radius: 8px;">
                                                            <option value="0" {{ old('pk_coupon_status', (string)$coupon->pk_coupon_status) === '0' ? 'selected' : '' }}>Active (Usable)</option>
                                                            <option value="1" {{ old('pk_coupon_status', (string)$coupon->pk_coupon_status) === '1' ? 'selected' : '' }}>Inactive (Disabled)</option>
                                                        </select>
                                                        <small class="form-text text-muted">Only active coupons can be redeemed by users.</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Section 2: Target Product Kits with Search Options --}}
                                    <div class="card mb-4 border" style="border-radius: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                                        <div class="card-body p-4">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <h6 class="font-weight-bold text-dark mb-0" style="font-size: 0.95rem;">
                                                    <i class="fa-solid fa-boxes-stacked mr-2 text-primary"></i> Target Hardware Product Kits <span class="text-danger">*</span>
                                                </h6>
                                                <div style="gap: 8px;" class="d-flex">
                                                    <button type="button" class="btn btn-xs btn-outline-primary" id="btnSelectAllKits" style="font-size: 0.76rem; padding: 3px 8px; border-radius: 4px;">
                                                        <i class="fa-solid fa-check-double mr-1"></i> Select All
                                                    </button>
                                                    <button type="button" class="btn btn-xs btn-outline-secondary" id="btnClearAllKits" style="font-size: 0.76rem; padding: 3px 8px; border-radius: 4px;">
                                                        <i class="fa-solid fa-xmark mr-1"></i> Clear
                                                    </button>
                                                </div>
                                            </div>
                                            <p class="text-muted mb-3" style="font-size: 0.84rem;">Search and select which hardware kits this coupon can be applied to.</p>

                                            <!-- Dedicated Search Bar -->
                                            <div class="kit-search-bar-wrapper mb-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text bg-white" style="border-radius: 8px 0 0 8px; border-right: none; border-color: #cbd5e1;">
                                                            <i class="fa-solid fa-magnifying-glass text-primary"></i>
                                                        </span>
                                                    </div>
                                                    <input type="text" id="kitSearchBar" class="form-control" 
                                                           placeholder="Type here to search product kits by name or SKU..." 
                                                           style="height: 42px; border-left: none; border-radius: 0 8px 8px 0; border-color: #cbd5e1; font-size: 0.9rem;">
                                                    <div class="input-group-append" id="kitSearchClearWrapper" style="display: none;">
                                                        <button class="btn btn-outline-secondary" type="button" id="btnKitSearchClear" title="Clear search" style="border-radius: 0 8px 8px 0; border-color: #cbd5e1;">
                                                            <i class="fa-solid fa-xmark"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center mt-1 px-1">
                                                    <small class="text-muted" id="kitSearchHint">
                                                        <i class="fa-solid fa-lightbulb text-warning mr-1"></i> Type above to search kits or select directly from the tags below.
                                                    </small>
                                                    <span class="badge badge-light border text-dark font-weight-600" id="kitSelectionCount" style="font-size: 0.78rem; padding: 4px 8px; border-radius: 6px;">
                                                        0 selected
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="form-group mb-0">
                                                @php
                                                    $chosenKits = (array) old('pk_course_store_ids', $selectedKitIds ?? []);
                                                @endphp
                                                <select name="pk_course_store_ids[]" 
                                                        id="pk_course_store_ids" 
                                                        class="form-control select2 @error('pk_course_store_ids') is-invalid @enderror" 
                                                        multiple="multiple" 
                                                        style="width: 100%;">
                                                    @foreach($productKits as $kit)
                                                        <option value="{{ $kit->productKit_id }}" {{ in_array($kit->productKit_id, $chosenKits) ? 'selected' : '' }}>
                                                            {{ $kit->productKit_Name }} {{ $kit->productKit_Sku ? '(' . $kit->productKit_Sku . ')' : '' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('pk_course_store_ids')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                                <small class="form-text text-muted mt-2">You can select single or multiple kits. Use the search bar above or click the tags box.</small>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Section 3: Discount Value --}}
                                    <div class="card mb-4 border" style="border-radius: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                                        <div class="card-body p-4">
                                            <h6 class="font-weight-bold text-dark mb-2" style="font-size: 0.95rem;">
                                                <i class="fa-solid fa-percent mr-2 text-primary"></i> Discount Settings <span class="text-danger">*</span>
                                            </h6>
                                            <p class="text-muted mb-3" style="font-size: 0.84rem;">Enter a flat rupee deduction, a percentage discount, or both (at least one is required).</p>

                                            <div class="row">
                                                <div class="col-md-6 mb-3 mb-md-0">
                                                    <div class="form-group mb-0">
                                                        <label for="pk_coupon_discount_amt" class="font-weight-600 mb-1" style="font-size: 0.88rem;">
                                                            Flat Discount Amount (₹)
                                                        </label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text bg-white" style="border-radius: 8px 0 0 8px; border-right: none; font-weight: 600;">₹</span>
                                                            </div>
                                                            <input type="number" 
                                                                   step="0.01" 
                                                                   min="0" 
                                                                   name="pk_coupon_discount_amt" 
                                                                   id="pk_coupon_discount_amt" 
                                                                   class="form-control @error('pk_coupon_discount_amt') is-invalid @enderror" 
                                                                   value="{{ old('pk_coupon_discount_amt', $coupon->pk_coupon_discount_amt ?? '0') }}" 
                                                                   placeholder="e.g. 200" 
                                                                   style="height: 42px; border-radius: 0 8px 8px 0;">
                                                        </div>
                                                        @error('pk_coupon_discount_amt')
                                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                                        @enderror
                                                        <small class="form-text text-muted">Fixed amount subtracted from order total.</small>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group mb-0">
                                                        <label for="pk_coupon_discount_percentage" class="font-weight-600 mb-1" style="font-size: 0.88rem;">
                                                            Discount Percentage (%)
                                                        </label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text bg-white" style="border-radius: 8px 0 0 8px; border-right: none;"><i class="fa-solid fa-percent text-muted"></i></span>
                                                            </div>
                                                            <input type="number" 
                                                                   step="0.01" 
                                                                   min="0" 
                                                                   max="100" 
                                                                   name="pk_coupon_discount_percentage" 
                                                                   id="pk_coupon_discount_percentage" 
                                                                   class="form-control @error('pk_coupon_discount_percentage') is-invalid @enderror" 
                                                                   value="{{ old('pk_coupon_discount_percentage', $coupon->pk_coupon_discount_percentage ?? '0') }}" 
                                                                   placeholder="e.g. 15" 
                                                                   style="height: 42px; border-radius: 0 8px 8px 0;">
                                                        </div>
                                                        @error('pk_coupon_discount_percentage')
                                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                                        @enderror
                                                        <small class="form-text text-muted">Percent discount calculated from kit price (0 to 100).</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Section 4: Expiration Date & Time --}}
                                    <div class="card mb-4 border" style="border-radius: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                                        <div class="card-body p-4">
                                            <h6 class="font-weight-bold text-dark mb-3" style="font-size: 0.95rem;">
                                                <i class="fa-regular fa-calendar-check mr-2 text-primary"></i> Validity & Expiry Schedule
                                            </h6>

                                            @php
                                                $formattedExpiry = old('pk_coupon_expire_on');
                                                if ($formattedExpiry === null && !empty($coupon->pk_coupon_expire_on)) {
                                                    $formattedExpiry = is_numeric($coupon->pk_coupon_expire_on)
                                                        ? date('Y-m-d\TH:i', (int) $coupon->pk_coupon_expire_on)
                                                        : date('Y-m-d\TH:i', strtotime($coupon->pk_coupon_expire_on));
                                                }
                                            @endphp

                                            <div class="form-group mb-0" style="max-width: 380px;">
                                                <label for="pk_coupon_expire_on" class="font-weight-600 mb-1" style="font-size: 0.88rem;">
                                                    Expires On (Optional)
                                                </label>
                                                <input type="datetime-local" 
                                                       name="pk_coupon_expire_on" 
                                                       id="pk_coupon_expire_on" 
                                                       class="form-control @error('pk_coupon_expire_on') is-invalid @enderror" 
                                                       value="{{ $formattedExpiry }}" 
                                                       style="height: 42px; border-radius: 8px;">
                                                @error('pk_coupon_expire_on')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                                <small class="form-text text-muted">Leave blank if this coupon should never expire.</small>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Form Footer Actions --}}
                                    <div class="d-flex align-items-center justify-content-end pb-3" style="gap: 12px;">
                                        <a href="{{ route('admin.productKitCouponsPanel') }}" class="btn btn-outline-secondary px-4" style="border-radius: 8px; height: 42px; display: inline-flex; align-items: center;">
                                            Cancel
                                        </a>
                                        <button type="submit" class="btn btn-primary px-4" style="border-radius: 8px; height: 42px; display: inline-flex; align-items: center; font-weight: 600;">
                                            <i class="fa-solid fa-check mr-2"></i> Update Coupon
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
            // Auto uppercase on coupon code input
            $('#pk_coupon_name').on('input', function() {
                var pos = this.selectionStart;
                this.value = this.value.toUpperCase().replace(/\s+/g, '');
                this.setSelectionRange(pos, pos);
                $(this).removeClass('is-invalid');
                $(this).closest('.form-group').find('.client-error-msg').remove();
            });

            // Generate Random Code
            $('#btnGenCoupon').on('click', function() {
                var prefix = 'KIT';
                var chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
                var randomStr = '';
                for (var i = 0; i < 6; i++) {
                    randomStr += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                $('#pk_coupon_name').val(prefix + randomStr).trigger('input');
            });

            // Initialize Searchable Multi-select for Product Kits
            var $kitsSelect = $('#pk_course_store_ids');
            $kitsSelect.select2({
                placeholder: "-- Search and Select Product Kits --",
                allowClear: true,
                width: '100%',
                closeOnSelect: false
            });

            // Update kit selection counter badge
            function updateKitCount() {
                var total = $kitsSelect.find('option').length;
                var selected = ($kitsSelect.val() || []).length;
                var text = selected === 0 ? '0 of ' + total + ' selected' : (selected === total ? 'All ' + total + ' selected' : selected + ' of ' + total + ' selected');
                $('#kitSelectionCount').text(text);
            }
            updateKitCount();

            // Connect Dedicated Search Bar with Select2
            $('#kitSearchBar').on('input focus', function() {
                var query = $.trim($(this).val());
                if (query.length > 0) {
                    $('#kitSearchClearWrapper').show();
                    $kitsSelect.select2('open');
                    var $searchField = $('.select2-container--open .select2-search__field');
                    if ($searchField.length) {
                        $searchField.val(query).trigger('input');
                    }
                } else {
                    $('#kitSearchClearWrapper').hide();
                }
            });

            $('#btnKitSearchClear').on('click', function() {
                $('#kitSearchBar').val('').trigger('input');
                var $searchField = $('.select2-container--open .select2-search__field');
                if ($searchField.length) {
                    $searchField.val('').trigger('input');
                }
                $('#kitSearchBar').focus();
            });

            // Select All / Clear All
            $('#btnSelectAllKits').on('click', function() {
                $kitsSelect.find('option').prop('selected', true);
                $kitsSelect.trigger('change');
            });

            $('#btnClearAllKits').on('click', function() {
                $kitsSelect.val(null).trigger('change');
            });

            // Clear errors and update count on change
            $kitsSelect.on('change select2:select select2:unselect select2:clear', function() {
                updateKitCount();
                if ($(this).val() && $(this).val().length > 0) {
                    $(this).removeClass('is-invalid');
                    $(this).next('.select2-container').removeClass('is-invalid');
                    $(this).closest('.form-group').find('.client-error-msg').remove();
                }
            });

            $('#pk_coupon_discount_amt, #pk_coupon_discount_percentage').on('input', function() {
                $('#pk_coupon_discount_amt, #pk_coupon_discount_percentage').removeClass('is-invalid');
                $('.discount-err-msg').remove();
            });

            // Client-side Validation on Submit: Show error under input
            $('#editCouponForm').on('submit', function(e) {
                var form = this;
                var isValid = true;
                var $firstInvalid = null;

                // Clear previous client errors
                $(form).find('.client-error-msg').remove();
                $(form).find('.is-invalid').removeClass('is-invalid');

                // 1. Coupon Code
                var $code = $('#pk_coupon_name');
                if (!$.trim($code.val())) {
                    isValid = false;
                    $code.addClass('is-invalid');
                    $code.closest('.form-group').append('<div class="invalid-feedback d-block client-error-msg">Please enter a coupon code.</div>');
                    if (!$firstInvalid) $firstInvalid = $code;
                }

                // 2. Target Product Kits
                var kitsVal = $kitsSelect.val();
                if (!kitsVal || kitsVal.length === 0) {
                    isValid = false;
                    $kitsSelect.addClass('is-invalid');
                    $kitsSelect.next('.select2-container').addClass('is-invalid');
                    $kitsSelect.next('.select2-container').after('<div class="invalid-feedback d-block client-error-msg">Please select at least one hardware product kit.</div>');
                    if (!$firstInvalid) $firstInvalid = $kitsSelect.next('.select2-container');
                }

                // 3. Discount Amount or Percentage
                var amt = parseFloat($('#pk_coupon_discount_amt').val()) || 0;
                var pct = parseFloat($('#pk_coupon_discount_percentage').val()) || 0;
                if (amt <= 0 && pct <= 0) {
                    isValid = false;
                    $('#pk_coupon_discount_amt').addClass('is-invalid');
                    $('#pk_coupon_discount_percentage').addClass('is-invalid');
                    $('#pk_coupon_discount_amt').closest('.form-group').append('<div class="invalid-feedback d-block client-error-msg discount-err-msg">Please enter either a flat discount amount or a discount percentage.</div>');
                    if (!$firstInvalid) $firstInvalid = $('#pk_coupon_discount_amt');
                }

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
        });
    </script>
@endsection
