@extends('panels.adminPanel.panelLayout.adminPanelLayout')
@section('panel')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>

    <link rel="stylesheet" href="{{ asset('assets/panelFiles/common-data-table.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/panelFiles/admin-header-tab.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/panelFiles/admin-home-design.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/panelFiles/admin-shop.css') }}?v={{ time() }}">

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
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </div>
                                    <div class="premium-header-text-group">
                                        <h4 class="premium-header-main-title">Edit Product Kit</h4>
                                        <span class="premium-header-subtitle">Update product details, pricing, gallery images, and showcase content</span>
                                    </div>
                                </div>
                                <ul class="nav premium-nav-tabs">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.productKitsPanel') }}" class="nav-link list">
                                            <i class="fa-solid fa-table-list mr-1"></i> Products List
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.productKits.create') }}" class="nav-link add">
                                            <i class="fa-solid fa-circle-plus mr-1"></i> Add Product Kit
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#" class="active nav-link edit">
                                            <i class="fa-solid fa-pen-fancy mr-1"></i> Edit Kit #{{ $productKit->productKit_id }}
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            <div class="card-body">
                                <div class="form-card-container">

                                    <div class="d-flex justify-content-between align-items-center mb-4 pb-3" style="border-bottom: 1px solid #f1f5f9;">
                                        <div>
                                            <h5 style="font-weight: 700; color: #0f172a; margin: 0; font-size: 1.15rem;">Edit: {{ $productKit->productKit_Name }}</h5>
                                            <p class="text-muted mb-0" style="font-size: 0.85rem;">Modify product specifications, gallery images, and sections</p>
                                        </div>
                                        <a href="{{ route('admin.productKitsPanel') }}" class="btn-cancel-action">
                                            <i class="fa-solid fa-arrow-left mr-1"></i> Back to List
                                        </a>
                                    </div>

                                    @if(session('error'))
                                        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="border-radius: 8px;">
                                            <i class="fa-solid fa-circle-exclamation mr-2"></i> {{ session('error') }}
                                            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                                        </div>
                                    @endif

                                    @if(isset($errors) && $errors->any())
                                        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="border-radius: 8px;">
                                            <div class="d-flex align-items-center">
                                                <i class="fa-solid fa-triangle-exclamation mr-2"></i>
                                                <strong>Please correct the errors indicated below.</strong>
                                            </div>
                                            <ul class="mb-0 mt-2 pl-3" style="font-size: 0.85rem;">
                                                @foreach($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                                        </div>
                                    @endif

                                    <form id="editProductKitForm" method="POST"
                                        action="{{ route('admin.updateProductKitPanel', $productKit->productKit_id) }}"
                                        enctype="multipart/form-data" novalidate>
                                        @csrf

                                        {{-- ── Card 1: Basic Information ── --}}
                                        <div class="coupon-form-card mb-4">
                                            <div class="coupon-section-title">
                                                <i class="fa-solid fa-circle-info"></i>
                                                <span>Basic Information</span>
                                                <span class="label_astrisk">*</span>
                                            </div>
                                            <p class="coupon-section-desc">Primary identification, stock status, categories, and retail pricing.</p>

                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label for="productKit_Name" class="form-label font-weight-bold">Kit Name <span class="label_astrisk">*</span></label>
                                                    <input type="text" name="productKit_Name" id="productKit_Name"
                                                        class="form-control @error('productKit_Name') is-invalid @enderror"
                                                        value="{{ old('productKit_Name', $productKit->productKit_Name) }}">
                                                    @error('productKit_Name')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                                        <label for="productKit_Sku" class="form-label font-weight-bold mb-0">SKU / Slug <span class="label_astrisk">*</span></label>
                                                        <button type="button" id="btnGenerateSku" class="quick-select-pill">
                                                            <i class="fa-solid fa-wand-magic-sparkles"></i> Generate SKU
                                                        </button>
                                                    </div>
                                                    <input type="text" name="productKit_Sku" id="productKit_Sku"
                                                        class="form-control @error('productKit_Sku') is-invalid @enderror"
                                                        value="{{ old('productKit_Sku', $productKit->productKit_Sku) }}">
                                                    @error('productKit_Sku')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                                        <label for="productKit_category" class="form-label font-weight-bold mb-0">
                                                            <i class="fa-solid fa-tags text-primary mr-1"></i> Categories <span class="label_astrisk">*</span>
                                                        </label>
                                                        <button type="button" id="btnClearAllCats" class="btn-clear-categories" title="Clear all selected categories">
                                                            <i class="fa-solid fa-xmark"></i> Clear All
                                                        </button>
                                                    </div>
                                                    <select name="productKit_category[]" id="productKit_category" class="form-control select2-tags @error('productKit_category') is-invalid @enderror" multiple="multiple">
                                                        @php
                                                            $currentCats = (array) old('productKit_category', $productKit->categories_list);
                                                        @endphp
                                                        @foreach($categories as $cat)
                                                            <option value="{{ $cat->category_name }}" {{ in_array(strtolower($cat->category_name), array_map('strtolower', $currentCats)) ? 'selected' : '' }}>
                                                                {{ ucfirst($cat->category_name) }}
                                                            </option>
                                                        @endforeach
                                                        {{-- Also include any current categories that might not be in the unique list --}}
                                                        @foreach($currentCats as $cc)
                                                            @if(!collect($categories)->contains(function($c) use ($cc) { return strtolower($c->category_name) === strtolower($cc); }))
                                                                <option value="{{ $cc }}" selected>{{ ucfirst($cc) }}</option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                    @error('productKit_category')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                    @if(count($categories) > 0)
                                                        <div class="category-quick-bar">
                                                            <span class="category-quick-label"><i class="fa-solid fa-bolt text-warning mr-1"></i> Quick Add:</span>
                                                            <div class="category-quick-chips">
                                                                @foreach($categories as $cat)
                                                                    <button type="button" class="quick-cat-chip" data-category="{{ $cat->category_name }}">
                                                                        {{ ucfirst($cat->category_name) }}
                                                                    </button>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <small class="form-text text-muted mt-1">Select from suggestions or type a custom category and press Enter</small>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label for="productKit_skill_level" class="form-label font-weight-bold">Skill Level</label>
                                                    <select name="productKit_skill_level" id="productKit_skill_level" class="form-control @error('productKit_skill_level') is-invalid @enderror">
                                                        @php $skill = old('productKit_skill_level', $productKit->productKit_skill_level); @endphp
                                                        <option value="Beginner" {{ $skill === 'Beginner' ? 'selected' : '' }}>Beginner</option>
                                                        <option value="Intermediate" {{ $skill === 'Intermediate' ? 'selected' : '' }}>Intermediate</option>
                                                        <option value="Advanced" {{ $skill === 'Advanced' ? 'selected' : '' }}>Advanced</option>
                                                        <option value="All Levels" {{ $skill === 'All Levels' ? 'selected' : '' }}>All Levels</option>
                                                    </select>
                                                    @error('productKit_skill_level')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-4 mb-3">
                                                    <label for="productKit_mrp" class="form-label font-weight-bold">MRP (₹) <span class="label_astrisk">*</span></label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text">₹</span></div>
                                                        <input type="number" step="0.01" name="productKit_mrp" id="productKit_mrp"
                                                            class="form-control @error('productKit_mrp') is-invalid @enderror" value="{{ old('productKit_mrp', $productKit->productKit_mrp) }}">
                                                    </div>
                                                    @error('productKit_mrp')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-4 mb-3">
                                                    <label for="productKit_price" class="form-label font-weight-bold">Selling Price (₹) <span class="label_astrisk">*</span></label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text">₹</span></div>
                                                        <input type="number" step="0.01" name="productKit_price" id="productKit_price"
                                                            class="form-control @error('productKit_price') is-invalid @enderror" value="{{ old('productKit_price', $productKit->productKit_price) }}">
                                                    </div>
                                                    @error('productKit_price')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-4 mb-3">
                                                    <label for="productKitShipping_amount" class="form-label font-weight-bold">Shipping (₹)</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend"><span class="input-group-text">₹</span></div>
                                                        <input type="number" step="0.01" name="productKitShipping_amount" id="productKitShipping_amount"
                                                            class="form-control @error('productKitShipping_amount') is-invalid @enderror" value="{{ old('productKitShipping_amount', $productKit->productKitShipping_amount) }}">
                                                    </div>
                                                    @error('productKitShipping_amount')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-4 mb-3">
                                                    <label for="productKit_Stock_Status" class="form-label font-weight-bold">Stock Status</label>
                                                    <select name="productKit_Stock_Status" id="productKit_Stock_Status" class="form-control @error('productKit_Stock_Status') is-invalid @enderror">
                                                        @php $stockSt = old('productKit_Stock_Status', $productKit->productKit_Stock_Status); @endphp
                                                        <option value="1" {{ $stockSt == 1 ? 'selected' : '' }}>In Stock</option>
                                                        <option value="2" {{ $stockSt == 2 ? 'selected' : '' }}>Out of Stock</option>
                                                    </select>
                                                    @error('productKit_Stock_Status')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-4 mb-3">
                                                    <label for="productKit_stock_qty" class="form-label font-weight-bold">Available Quantity</label>
                                                    <input type="number" name="productKit_stock_qty" id="productKit_stock_qty"
                                                        class="form-control @error('productKit_stock_qty') is-invalid @enderror" value="{{ old('productKit_stock_qty', $productKit->productKit_stock_qty) }}">
                                                    @error('productKit_stock_qty')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-4 mb-3">
                                                    <label for="productKit_Discount_Desc" class="form-label font-weight-bold">Discount Text / Badge</label>
                                                    <input type="text" name="productKit_Discount_Desc" id="productKit_Discount_Desc"
                                                        class="form-control @error('productKit_Discount_Desc') is-invalid @enderror" value="{{ old('productKit_Discount_Desc', $productKit->productKit_Discount_Desc) }}">
                                                    @error('productKit_Discount_Desc')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        {{-- ── Card 2: Kit Images & Media ── --}}
                                        <div class="coupon-form-card mb-4">
                                            <div class="coupon-section-title">
                                                <i class="fa-solid fa-images"></i>
                                                <span>Product Images & Media Gallery</span>
                                                <span class="label_astrisk">*</span>
                                            </div>
                                            <p class="coupon-section-desc">Manage existing images and add new photos. Drag cards to reorder images in display sequence.</p>

                                            <div class="form-group">
                                                <label class="form-label font-weight-bold">Upload New Images</label>
                                                <input name="productKit_image[]" id="edit_productKit_image" type="file" multiple class="form-control-file mb-3 @error('productKit_image') is-invalid @enderror">
                                                @error('productKit_image')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror

                                                <div id="edit_preview_productKit_image" class="image-preview-grid">
                                                    @foreach($productKit->images_list as $imgIdx => $imgData)
                                                        @if(!empty($imgData['productKit_image']))
                                                            <div class="position-relative sortable-image-item" data-index="{{ $imgIdx }}">
                                                                <img src="{{ $imgData['productKit_image'] }}" alt="Kit Image">
                                                                <input type="hidden" name="image_layout_order[]" value="existing:{{ $imgData['productKit_image'] }}">
                                                                <span class="remove-btn remove-existing-img" data-index="{{ $imgIdx }}" title="Delete image">&times;</span>
                                                                <span class="drag-handle">Saved</span>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                                <small class="form-text text-muted mt-2">Drag and drop to sort images. The first image will be used as the primary thumbnail.</small>
                                            </div>

                                            <div class="form-group mb-0">
                                                <label for="productKit_image_alt" class="form-label font-weight-bold">Primary Image Alt Text <span class="label_astrisk">*</span></label>
                                                <input type="text" name="productKit_image_alt" id="productKit_image_alt"
                                                    class="form-control @error('productKit_image_alt') is-invalid @enderror" value="{{ old('productKit_image_alt', $productKit->productKit_image_alt) }}">
                                                @error('productKit_image_alt')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- ── Card 3: Short Description ── --}}
                                        <div class="coupon-form-card mb-4">
                                            <div class="coupon-section-title">
                                                <i class="fa-solid fa-align-left"></i>
                                                <span>Product Overview & Description</span>
                                            </div>
                                            <p class="coupon-section-desc">Detailed overview shown on the kit product page.</p>

                                            <div class="form-group mb-0">
                                                <textarea name="productKit_Short_Desc" id="productKit_Short_Desc" class="form-control ck_editor @error('productKit_Short_Desc') is-invalid @enderror" rows="5">{!! old('productKit_Short_Desc', $productKit->productKit_Short_Desc) !!}</textarea>
                                                @error('productKit_Short_Desc')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- ── Card 4: Dynamic Section 1 ── --}}
                                        <div class="coupon-form-card mb-4">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <div class="coupon-section-title mb-0">
                                                    <i class="fa-solid fa-layer-group"></i>
                                                    <span>Section 1: Key Highlights</span>
                                                </div>
                                                <button type="button" id="add-section1" class="btn-add-section-item">
                                                    <i class="fa-solid fa-plus"></i> Add Highlight Item
                                                </button>
                                            </div>
                                            <p class="coupon-section-desc">Feature cards with icon/image, title, and alt tags.</p>

                                            <div class="form-group">
                                                <label for="productKit_Sec1_Heading" class="form-label font-weight-bold">Section 1 Heading</label>
                                                <input type="text" name="productKit_Sec1_Heading" id="productKit_Sec1_Heading" class="form-control"
                                                    value="{{ old('productKit_Sec1_Heading', $productKit->productKit_Sec1_Heading) }}">
                                            </div>

                                            <div id="section1-wrapper">
                                                @forelse($productKit->section1_items as $k1 => $s1)
                                                    <div class="dynamic-section-item">
                                                        <button type="button" class="btn-remove-dynamic-item" onclick="$(this).closest('.dynamic-section-item').remove()"><i class="fa-solid fa-xmark"></i></button>
                                                        <div class="row align-items-center">
                                                            <div class="col-md-4 mb-2">
                                                                <label class="form-label font-weight-bold">Item Image</label>
                                                                @if(!empty($s1['productKit_Sec1_Image']))
                                                                    <div class="d-flex align-items-center mb-1">
                                                                        <img src="{{ $s1['productKit_Sec1_Image'] }}" class="section-item-thumbnail" alt="">
                                                                        <input type="hidden" name="existing_productKit_Sec1_Image[{{ $k1 }}]" value="{{ $s1['productKit_Sec1_Image'] }}">
                                                                        <small class="text-muted">Current image</small>
                                                                    </div>
                                                                @endif
                                                                <input name="productKit_Sec1_Image[{{ $k1 }}]" type="file" class="form-control-file">
                                                            </div>
                                                            <div class="col-md-4 mb-2">
                                                                <label class="form-label font-weight-bold">Image Title</label>
                                                                <input name="productKit_Sec1_Image_Title[{{ $k1 }}]" type="text" class="form-control"
                                                                    value="{{ $s1['productKit_Sec1_Image_Title'] ?? '' }}">
                                                            </div>
                                                            <div class="col-md-4 mb-2">
                                                                <label class="form-label font-weight-bold">Image Alt</label>
                                                                <input name="productKit_Sec1_Image_Alt[{{ $k1 }}]" type="text" class="form-control"
                                                                    value="{{ $s1['productKit_Sec1_Image_Alt'] ?? '' }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                @empty
                                                    <div class="dynamic-section-item">
                                                        <button type="button" class="btn-remove-dynamic-item" onclick="$(this).closest('.dynamic-section-item').remove()"><i class="fa-solid fa-xmark"></i></button>
                                                        <div class="row">
                                                            <div class="col-md-4 mb-2">
                                                                <label class="form-label font-weight-bold">Item Image</label>
                                                                <input name="productKit_Sec1_Image[]" type="file" class="form-control-file">
                                                            </div>
                                                            <div class="col-md-4 mb-2">
                                                                <label class="form-label font-weight-bold">Image Title</label>
                                                                <input name="productKit_Sec1_Image_Title[]" type="text" class="form-control" placeholder="e.g. Microcontroller Board">
                                                            </div>
                                                            <div class="col-md-4 mb-2">
                                                                <label class="form-label font-weight-bold">Image Alt</label>
                                                                <input name="productKit_Sec1_Image_Alt[]" type="text" class="form-control" placeholder="e.g. Arduino UNO board">
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforelse
                                            </div>
                                        </div>

                                        {{-- ── Card 5: Dynamic Section 2 ── --}}
                                        <div class="coupon-form-card mb-4">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <div class="coupon-section-title mb-0">
                                                    <i class="fa-solid fa-cubes"></i>
                                                    <span>Section 2: Components List</span>
                                                </div>
                                                <button type="button" id="add-section2" class="btn-add-section-item">
                                                    <i class="fa-solid fa-plus"></i> Add Component Item
                                                </button>
                                            </div>
                                            <p class="coupon-section-desc">Hardware components, module cards, or sensors included in the box.</p>

                                            <div class="form-group">
                                                <label for="productKit_Sec2_Heading" class="form-label font-weight-bold">Section 2 Heading</label>
                                                <input type="text" name="productKit_Sec2_Heading" id="productKit_Sec2_Heading" class="form-control"
                                                    value="{{ old('productKit_Sec2_Heading', $productKit->productKit_Sec2_Heading) }}">
                                            </div>

                                            <div id="section2-wrapper">
                                                @forelse($productKit->section2_items as $k2 => $s2)
                                                    <div class="dynamic-section-item">
                                                        <button type="button" class="btn-remove-dynamic-item" onclick="$(this).closest('.dynamic-section-item').remove()"><i class="fa-solid fa-xmark"></i></button>
                                                        <div class="row align-items-center">
                                                            <div class="col-md-4 mb-2">
                                                                <label class="form-label font-weight-bold">Component Image</label>
                                                                @if(!empty($s2['productKit_Sec2_Image']))
                                                                    <div class="d-flex align-items-center mb-1">
                                                                        <img src="{{ $s2['productKit_Sec2_Image'] }}" class="section-item-thumbnail" alt="">
                                                                        <input type="hidden" name="existing_productKit_Sec2_Image[{{ $k2 }}]" value="{{ $s2['productKit_Sec2_Image'] }}">
                                                                        <small class="text-muted">Current image</small>
                                                                    </div>
                                                                @endif
                                                                <input name="productKit_Sec2_Image[{{ $k2 }}]" type="file" class="form-control-file">
                                                            </div>
                                                            <div class="col-md-4 mb-2">
                                                                <label class="form-label font-weight-bold">Component Title</label>
                                                                <input name="productKit_Sec2_Image_Title[{{ $k2 }}]" type="text" class="form-control"
                                                                    value="{{ $s2['productKit_Sec2_Image_Title'] ?? '' }}">
                                                            </div>
                                                            <div class="col-md-4 mb-2">
                                                                <label class="form-label font-weight-bold">Component Alt</label>
                                                                <input name="productKit_Sec2_Image_Alt[{{ $k2 }}]" type="text" class="form-control"
                                                                    value="{{ $s2['productKit_Sec2_Image_Alt'] ?? '' }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                @empty
                                                    <div class="dynamic-section-item">
                                                        <button type="button" class="btn-remove-dynamic-item" onclick="$(this).closest('.dynamic-section-item').remove()"><i class="fa-solid fa-xmark"></i></button>
                                                        <div class="row">
                                                            <div class="col-md-4 mb-2">
                                                                <label class="form-label font-weight-bold">Component Image</label>
                                                                <input name="productKit_Sec2_Image[]" type="file" class="form-control-file">
                                                            </div>
                                                            <div class="col-md-4 mb-2">
                                                                <label class="form-label font-weight-bold">Component Title</label>
                                                                <input name="productKit_Sec2_Image_Title[]" type="text" class="form-control" placeholder="e.g. Ultrasonic Sensor">
                                                            </div>
                                                            <div class="col-md-4 mb-2">
                                                                <label class="form-label font-weight-bold">Component Alt</label>
                                                                <input name="productKit_Sec2_Image_Alt[]" type="text" class="form-control" placeholder="e.g. HC-SR04 sensor">
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforelse
                                            </div>
                                        </div>

                                        {{-- ── Card 6: Dynamic Section 3 ── --}}
                                        <div class="coupon-form-card mb-4">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <div class="coupon-section-title mb-0">
                                                    <i class="fa-solid fa-graduation-cap"></i>
                                                    <span>Section 3: Learning Curriculum</span>
                                                </div>
                                                <button type="button" id="add-section3" class="btn-add-section-item">
                                                    <i class="fa-solid fa-plus"></i> Add Curriculum Item
                                                </button>
                                            </div>
                                            <p class="coupon-section-desc">Projects and concepts taught through this hardware kit.</p>

                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label for="productKit_Sec3_Heading" class="form-label font-weight-bold">Section 3 Heading</label>
                                                    <input type="text" name="productKit_Sec3_Heading" id="productKit_Sec3_Heading" class="form-control"
                                                        value="{{ old('productKit_Sec3_Heading', $productKit->productKit_Sec3_Heading) }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="productKit_Sec3_Desc" class="form-label font-weight-bold">Section 3 Subtitle</label>
                                                    <input type="text" name="productKit_Sec3_Desc" id="productKit_Sec3_Desc" class="form-control"
                                                        value="{{ old('productKit_Sec3_Desc', $productKit->productKit_Sec3_Desc) }}">
                                                </div>
                                            </div>

                                            <div id="section3-wrapper">
                                                @forelse($productKit->section3_items as $k3 => $s3)
                                                    <div class="dynamic-section-item">
                                                        <button type="button" class="btn-remove-dynamic-item" onclick="$(this).closest('.dynamic-section-item').remove()"><i class="fa-solid fa-xmark"></i></button>
                                                        <div class="row align-items-center">
                                                            <div class="col-md-3 mb-2">
                                                                <label class="form-label font-weight-bold">Image</label>
                                                                @if(!empty($s3['productKit_Sec3_Image']))
                                                                    <div class="d-flex align-items-center mb-1">
                                                                        <img src="{{ $s3['productKit_Sec3_Image'] }}" class="section-item-thumbnail" alt="">
                                                                        <input type="hidden" name="existing_productKit_Sec3_Image[{{ $k3 }}]" value="{{ $s3['productKit_Sec3_Image'] }}">
                                                                        <small class="text-muted">Current</small>
                                                                    </div>
                                                                @endif
                                                                <input name="productKit_Sec3_Image[{{ $k3 }}]" type="file" class="form-control-file">
                                                            </div>
                                                            <div class="col-md-3 mb-2">
                                                                <label class="form-label font-weight-bold">Title</label>
                                                                <input name="productKit_Sec3_Image_Title[{{ $k3 }}]" type="text" class="form-control"
                                                                    value="{{ $s3['productKit_Sec3_Image_Title'] ?? '' }}">
                                                            </div>
                                                            <div class="col-md-3 mb-2">
                                                                <label class="form-label font-weight-bold">Alt Text</label>
                                                                <input name="productKit_Sec3_Image_Alt[{{ $k3 }}]" type="text" class="form-control"
                                                                    value="{{ $s3['productKit_Sec3_Image_Alt'] ?? '' }}">
                                                            </div>
                                                            <div class="col-md-3 mb-2">
                                                                <label class="form-label font-weight-bold">Description</label>
                                                                <input name="productKit_Sec3_Image_Desc[{{ $k3 }}]" type="text" class="form-control"
                                                                    value="{{ $s3['productKit_Sec3_Image_Desc'] ?? '' }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                @empty
                                                    <div class="dynamic-section-item">
                                                        <button type="button" class="btn-remove-dynamic-item" onclick="$(this).closest('.dynamic-section-item').remove()"><i class="fa-solid fa-xmark"></i></button>
                                                        <div class="row">
                                                            <div class="col-md-3 mb-2">
                                                                <label class="form-label font-weight-bold">Image</label>
                                                                <input name="productKit_Sec3_Image[]" type="file" class="form-control-file">
                                                            </div>
                                                            <div class="col-md-3 mb-2">
                                                                <label class="form-label font-weight-bold">Title</label>
                                                                <input name="productKit_Sec3_Image_Title[]" type="text" class="form-control" placeholder="e.g. Project 1">
                                                            </div>
                                                            <div class="col-md-3 mb-2">
                                                                <label class="form-label font-weight-bold">Alt Text</label>
                                                                <input name="productKit_Sec3_Image_Alt[]" type="text" class="form-control" placeholder="e.g. Project alt">
                                                            </div>
                                                            <div class="col-md-3 mb-2">
                                                                <label class="form-label font-weight-bold">Description</label>
                                                                <input name="productKit_Sec3_Image_Desc[]" type="text" class="form-control" placeholder="e.g. Project desc">
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforelse
                                            </div>
                                        </div>

                                        {{-- ── Card 7: Dynamic Section 4 ── --}}
                                        <div class="coupon-form-card mb-4">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <div class="coupon-section-title mb-0">
                                                    <i class="fa-solid fa-screwdriver-wrench"></i>
                                                    <span>Section 4: Technical Specifications</span>
                                                </div>
                                                <button type="button" id="add-section4" class="btn-add-section-item">
                                                    <i class="fa-solid fa-plus"></i> Add Spec Item
                                                </button>
                                            </div>
                                            <p class="coupon-section-desc">Technical parameters, voltage ratings, compatibility, and pinouts.</p>

                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label for="productKit_Sec4_Heading" class="form-label font-weight-bold">Section 4 Heading</label>
                                                    <input type="text" name="productKit_Sec4_Heading" id="productKit_Sec4_Heading" class="form-control"
                                                        value="{{ old('productKit_Sec4_Heading', $productKit->productKit_Sec4_Heading) }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="productKit_Sec4_Desc" class="form-label font-weight-bold">Section 4 Subtitle</label>
                                                    <input type="text" name="productKit_Sec4_Desc" id="productKit_Sec4_Desc" class="form-control"
                                                        value="{{ old('productKit_Sec4_Desc', $productKit->productKit_Sec4_Desc) }}">
                                                </div>
                                            </div>

                                            <div id="section4-wrapper">
                                                @forelse($productKit->section4_items as $k4 => $s4)
                                                    <div class="dynamic-section-item">
                                                        <button type="button" class="btn-remove-dynamic-item" onclick="$(this).closest('.dynamic-section-item').remove()"><i class="fa-solid fa-xmark"></i></button>
                                                        <div class="row align-items-center">
                                                            <div class="col-md-3 mb-2">
                                                                <label class="form-label font-weight-bold">Spec Image</label>
                                                                @if(!empty($s4['productKit_Sec4_Image']))
                                                                    <div class="d-flex align-items-center mb-1">
                                                                        <img src="{{ $s4['productKit_Sec4_Image'] }}" class="section-item-thumbnail" alt="">
                                                                        <input type="hidden" name="existing_productKit_Sec4_Image[{{ $k4 }}]" value="{{ $s4['productKit_Sec4_Image'] }}">
                                                                        <small class="text-muted">Current</small>
                                                                    </div>
                                                                @endif
                                                                <input name="productKit_Sec4_Image[{{ $k4 }}]" type="file" class="form-control-file">
                                                            </div>
                                                            <div class="col-md-3 mb-2">
                                                                <label class="form-label font-weight-bold">Spec Title</label>
                                                                <input name="productKit_Sec4_Image_Title[{{ $k4 }}]" type="text" class="form-control"
                                                                    value="{{ $s4['productKit_Sec4_Image_Title'] ?? '' }}">
                                                            </div>
                                                            <div class="col-md-3 mb-2">
                                                                <label class="form-label font-weight-bold">Alt Text</label>
                                                                <input name="productKit_Sec4_Image_Alt[{{ $k4 }}]" type="text" class="form-control"
                                                                    value="{{ $s4['productKit_Sec4_Image_Alt'] ?? '' }}">
                                                            </div>
                                                            <div class="col-md-3 mb-2">
                                                                <label class="form-label font-weight-bold">Description</label>
                                                                <input name="productKit_Sec4_Image_Desc[{{ $k4 }}]" type="text" class="form-control"
                                                                    value="{{ $s4['productKit_Sec4_Image_Desc'] ?? '' }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                @empty
                                                    <div class="dynamic-section-item">
                                                        <button type="button" class="btn-remove-dynamic-item" onclick="$(this).closest('.dynamic-section-item').remove()"><i class="fa-solid fa-xmark"></i></button>
                                                        <div class="row">
                                                            <div class="col-md-3 mb-2">
                                                                <label class="form-label font-weight-bold">Spec Image</label>
                                                                <input name="productKit_Sec4_Image[]" type="file" class="form-control-file">
                                                            </div>
                                                            <div class="col-md-3 mb-2">
                                                                <label class="form-label font-weight-bold">Spec Title</label>
                                                                <input name="productKit_Sec4_Image_Title[]" type="text" class="form-control" placeholder="e.g. Power Supply">
                                                            </div>
                                                            <div class="col-md-3 mb-2">
                                                                <label class="form-label font-weight-bold">Alt Text</label>
                                                                <input name="productKit_Sec4_Image_Alt[]" type="text" class="form-control" placeholder="e.g. 5V input">
                                                            </div>
                                                            <div class="col-md-3 mb-2">
                                                                <label class="form-label font-weight-bold">Description</label>
                                                                <input name="productKit_Sec4_Image_Desc[]" type="text" class="form-control" placeholder="e.g. Description">
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforelse
                                            </div>
                                        </div>

                                        {{-- ── Card 8: Dynamic Section 5 (Video Tutorials) ── --}}
                                        <div class="coupon-form-card mb-4">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <div class="coupon-section-title mb-0">
                                                    <i class="fa-brands fa-youtube" style="color: #ef4444;"></i>
                                                    <span>Section 5: Video Tutorials & Demos</span>
                                                </div>
                                                <button type="button" id="add-section5" class="btn-add-section-item">
                                                    <i class="fa-solid fa-plus"></i> Add Video Link
                                                </button>
                                            </div>
                                            <p class="coupon-section-desc">Add YouTube demo and walkthrough video URLs.</p>

                                            <div class="form-group">
                                                <label for="productKit_Sec5_Heading" class="form-label font-weight-bold">Section 5 Heading</label>
                                                <input type="text" name="productKit_Sec5_Heading" id="productKit_Sec5_Heading" class="form-control"
                                                    value="{{ old('productKit_Sec5_Heading', $productKit->productKit_Sec5_Heading) }}">
                                            </div>

                                            <div id="section5-wrapper">
                                                @forelse($productKit->section5_items as $k5 => $s5)
                                                    <div class="dynamic-section-item">
                                                        <button type="button" class="btn-remove-dynamic-item" onclick="$(this).closest('.dynamic-section-item').remove()"><i class="fa-solid fa-xmark"></i></button>
                                                        <div class="row align-items-center">
                                                            <div class="col-sm-12">
                                                                <label class="form-label font-weight-bold">YouTube URL</label>
                                                                <div class="input-group">
                                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fa-brands fa-youtube text-danger"></i></span></div>
                                                                    <input name="productKit_Sec5__Youtube_links[]" type="text" class="form-control"
                                                                        value="{{ $s5['productKit_Sec5__Youtube_links'] ?? '' }}">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @empty
                                                    <div class="dynamic-section-item">
                                                        <button type="button" class="btn-remove-dynamic-item" onclick="$(this).closest('.dynamic-section-item').remove()"><i class="fa-solid fa-xmark"></i></button>
                                                        <div class="row align-items-center">
                                                            <div class="col-sm-12">
                                                                <label class="form-label font-weight-bold">YouTube URL</label>
                                                                <div class="input-group">
                                                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fa-brands fa-youtube text-danger"></i></span></div>
                                                                    <input name="productKit_Sec5__Youtube_links[]" type="text" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforelse
                                            </div>
                                        </div>

                                        {{-- ── Card 9: SEO & Meta Data ── --}}
                                        <div class="coupon-form-card mb-4">
                                            <div class="coupon-section-title">
                                                <i class="fa-solid fa-globe"></i>
                                                <span>SEO & Meta Data (Optional)</span>
                                            </div>
                                            <p class="coupon-section-desc">Search engine title, meta description, and keywords for ranking.</p>

                                            <div class="form-group">
                                                <label for="productKit_Meta_Title" class="form-label font-weight-bold">Meta Title</label>
                                                <input type="text" name="productKit_Meta_Title" id="productKit_Meta_Title" class="form-control"
                                                    value="{{ old('productKit_Meta_Title', $productKit->productKit_Meta_Title) }}">
                                            </div>

                                            <div class="form-group">
                                                <label for="productKit_Meta_Desc" class="form-label font-weight-bold">Meta Description</label>
                                                <textarea name="productKit_Meta_Desc" id="productKit_Meta_Desc" class="form-control" rows="2">{{ old('productKit_Meta_Desc', $productKit->productKit_Meta_Desc) }}</textarea>
                                            </div>

                                            <div class="form-group">
                                                <label for="productKit_Meta_Keyword" class="form-label font-weight-bold">Meta Keywords</label>
                                                <input type="text" name="productKit_Meta_Keyword" id="productKit_Meta_Keyword" class="form-control"
                                                    value="{{ old('productKit_Meta_Keyword', $productKit->productKit_Meta_Keyword) }}">
                                            </div>

                                            <div class="form-group mb-0">
                                                <label for="productKit_Schema" class="form-label font-weight-bold">Schema JSON-LD</label>
                                                <textarea name="productKit_Schema" id="productKit_Schema" class="form-control" rows="3">{{ old('productKit_Schema', $productKit->productKit_Schema) }}</textarea>
                                            </div>
                                        </div>

                                        {{-- ── Form Action Buttons ── --}}
                                        <div class="d-flex justify-content-between align-items-center pt-3 pb-4" style="border-top: 1px solid #f1f5f9;">
                                            <a href="{{ route('admin.productKitsPanel') }}" class="btn-cancel-action">
                                                <i class="fa-solid fa-arrow-left mr-1"></i> Cancel
                                            </a>
                                            <button type="submit" class="btn-save-action">
                                                <i class="fa-solid fa-check mr-1"></i> Update Product Kit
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
    </div>

    {{-- CKEditor 5 Imports --}}
    <script type="importmap">
        {
            "imports": {
                "ckeditor5": "https://cdn.ckeditor.com/ckeditor5/42.0.1/ckeditor5.js",
                "ckeditor5/": "https://cdn.ckeditor.com/ckeditor5/42.0.1/"
            }
        }
    </script>
    <script type="module">
        import {
            ClassicEditor,
            Essentials,
            Bold,
            Italic,
            Font,
            Paragraph,
            List,
            Link,
            BlockQuote
        } from 'ckeditor5';

        document.querySelectorAll('.ck_editor').forEach(element => {
            ClassicEditor.create(element, {
                plugins: [Essentials, Bold, Italic, Font, Paragraph, List, Link, BlockQuote],
                toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'undo', 'redo']
            }).catch(error => {
                console.error(error);
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            var kitId = {{ $productKit->productKit_id }};

            // Initialize Select2 with tags for categories
            var $catSelect = $('#productKit_category');
            $catSelect.select2({
                placeholder: 'Select or type categories…',
                tags: true,
                tokenSeparators: [','],
                closeOnSelect: false,
                width: '100%'
            });

            // Quick Category Chips synchronization
            function syncQuickCatChips() {
                var selected = ($catSelect.val() || []).map(function(c) {
                    return String(c).toLowerCase().trim();
                });
                $('.quick-cat-chip').each(function() {
                    var catVal = String($(this).data('category')).toLowerCase().trim();
                    if (selected.indexOf(catVal) !== -1) {
                        $(this).addClass('is-active');
                    } else {
                        $(this).removeClass('is-active');
                    }
                });
            }

            // Click on quick chip to toggle
            $(document).on('click', '.quick-cat-chip', function(e) {
                e.preventDefault();
                var cat = String($(this).data('category')).trim();
                var catLower = cat.toLowerCase();
                var currentVals = $catSelect.val() || [];
                var currentLower = currentVals.map(function(c) { return String(c).toLowerCase().trim(); });
                var existsIdx = currentLower.indexOf(catLower);

                if (existsIdx !== -1) {
                    // Remove
                    currentVals.splice(existsIdx, 1);
                } else {
                    // Check if option exists in select, if not add it
                    if ($catSelect.find("option").filter(function() { return $(this).val().toLowerCase() === catLower; }).length === 0) {
                        var newOption = new Option(cat.charAt(0).toUpperCase() + cat.slice(1), cat, true, true);
                        $catSelect.append(newOption);
                    }
                    currentVals.push(cat);
                }
                $catSelect.val(currentVals).trigger('change');
            });

            // Clear all categories button
            $('#btnClearAllCats').on('click', function(e) {
                e.preventDefault();
                $catSelect.val([]).trigger('change');
            });

            $catSelect.on('change', syncQuickCatChips);
            syncQuickCatChips();

            // Auto-generate SKU from name
            $('#btnGenerateSku').on('click', function() {
                var name = $('#productKit_Name').val().trim();
                if (!name) return;
                var slug = name.toLowerCase()
                    .replace(/[^a-z0-9 -]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
                $('#productKit_Sku').val(slug);
            });

            // Initialize Sortable on existing preview
            var sortableEl = document.getElementById('edit_preview_productKit_image');
            if (sortableEl) {
                new Sortable(sortableEl, {
                    animation: 150,
                    ghostClass: 'bg-light'
                });
            }

            // Append new images to sortable grid
            $('#edit_productKit_image').on('change', function() {
                var files = this.files;
                if (files.length > 0) {
                    for (let i = 0; i < files.length; i++) {
                        let reader = new FileReader();
                        let fileName = files[i].name;
                        reader.onload = function(e) {
                            let $wrapper = $(
                                `<div class="position-relative sortable-image-item">
                                    <img src="${e.target.result}" alt="New Image">
                                    <input type="hidden" name="image_layout_order[]" value="new:${fileName}">
                                    <span class="remove-btn remove-new-preview-img">&times;</span>
                                    <span class="drag-handle" style="background: rgba(40,167,69,0.85);">New</span>
                                </div>`
                            );
                            $wrapper.find('.remove-new-preview-img').on('click', function() {
                                $wrapper.remove();
                            });
                            $('#edit_preview_productKit_image').append($wrapper);
                        };
                        reader.readAsDataURL(files[i]);
                    }
                }
            });

            // Delete existing image via AJAX
            $(document).on('click', '.remove-existing-img', function() {
                var $btn = $(this);
                var $item = $btn.closest('.sortable-image-item');
                var imageIndex = $btn.data('index');

                if (!confirm('Are you sure you want to delete this image?')) {
                    return;
                }

                $btn.prop('disabled', true);

                $.ajax({
                    url: "{{ route('admin.removeProductKitImage', ':kitId') }}".replace(':kitId', kitId),
                    type: 'POST',
                    data: {
                        _token: csrfToken,
                        imageIndex: imageIndex
                    },
                    success: function(res) {
                        if (res.success || res.status == 200) {
                            $item.fadeOut(200, function() {
                                $(this).remove();
                            });
                        } else {
                            alert(res.message || 'Failed to remove image.');
                            $btn.prop('disabled', false);
                        }
                    },
                    error: function(xhr) {
                        alert('Error: ' + (xhr.responseJSON?.message || 'Failed to remove image'));
                        $btn.prop('disabled', false);
                    }
                });
            });

            // Dynamic Section 1 item
            $('#add-section1').on('click', function() {
                var idx = $('#section1-wrapper .dynamic-section-item').length;
                var html = `
                    <div class="dynamic-section-item">
                        <button type="button" class="btn-remove-dynamic-item" onclick="$(this).closest('.dynamic-section-item').remove()"><i class="fa-solid fa-xmark"></i></button>
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <label class="form-label font-weight-bold">Item Image</label>
                                <input name="productKit_Sec1_Image[${idx}]" type="file" class="form-control-file">
                            </div>
                            <div class="col-md-4 mb-2">
                                <label class="form-label font-weight-bold">Image Title</label>
                                <input name="productKit_Sec1_Image_Title[${idx}]" type="text" class="form-control" placeholder="e.g. Microcontroller Board">
                            </div>
                            <div class="col-md-4 mb-2">
                                <label class="form-label font-weight-bold">Image Alt</label>
                                <input name="productKit_Sec1_Image_Alt[${idx}]" type="text" class="form-control" placeholder="e.g. Arduino UNO compatible board">
                            </div>
                        </div>
                    </div>`;
                $('#section1-wrapper').append(html);
            });

            // Dynamic Section 2 item
            $('#add-section2').on('click', function() {
                var idx = $('#section2-wrapper .dynamic-section-item').length;
                var html = `
                    <div class="dynamic-section-item">
                        <button type="button" class="btn-remove-dynamic-item" onclick="$(this).closest('.dynamic-section-item').remove()"><i class="fa-solid fa-xmark"></i></button>
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <label class="form-label font-weight-bold">Component Image</label>
                                <input name="productKit_Sec2_Image[${idx}]" type="file" class="form-control-file">
                            </div>
                            <div class="col-md-4 mb-2">
                                <label class="form-label font-weight-bold">Component Title</label>
                                <input name="productKit_Sec2_Image_Title[${idx}]" type="text" class="form-control" placeholder="e.g. Ultrasonic Sensor">
                            </div>
                            <div class="col-md-4 mb-2">
                                <label class="form-label font-weight-bold">Component Alt</label>
                                <input name="productKit_Sec2_Image_Alt[${idx}]" type="text" class="form-control" placeholder="e.g. Distance sensor HC-SR04">
                            </div>
                        </div>
                    </div>`;
                $('#section2-wrapper').append(html);
            });

            // Dynamic Section 3 item
            $('#add-section3').on('click', function() {
                var idx = $('#section3-wrapper .dynamic-section-item').length;
                var html = `
                    <div class="dynamic-section-item">
                        <button type="button" class="btn-remove-dynamic-item" onclick="$(this).closest('.dynamic-section-item').remove()"><i class="fa-solid fa-xmark"></i></button>
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <label class="form-label font-weight-bold">Image</label>
                                <input name="productKit_Sec3_Image[${idx}]" type="file" class="form-control-file">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="form-label font-weight-bold">Title</label>
                                <input name="productKit_Sec3_Image_Title[${idx}]" type="text" class="form-control" placeholder="e.g. Line Following Robot">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="form-label font-weight-bold">Alt Text</label>
                                <input name="productKit_Sec3_Image_Alt[${idx}]" type="text" class="form-control" placeholder="e.g. Line follower setup">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="form-label font-weight-bold">Description</label>
                                <input name="productKit_Sec3_Image_Desc[${idx}]" type="text" class="form-control" placeholder="e.g. Learn IR sensor calibration">
                            </div>
                        </div>
                    </div>`;
                $('#section3-wrapper').append(html);
            });

            // Dynamic Section 4 item
            $('#add-section4').on('click', function() {
                var idx = $('#section4-wrapper .dynamic-section-item').length;
                var html = `
                    <div class="dynamic-section-item">
                        <button type="button" class="btn-remove-dynamic-item" onclick="$(this).closest('.dynamic-section-item').remove()"><i class="fa-solid fa-xmark"></i></button>
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <label class="form-label font-weight-bold">Spec Image</label>
                                <input name="productKit_Sec4_Image[${idx}]" type="file" class="form-control-file">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="form-label font-weight-bold">Spec Title</label>
                                <input name="productKit_Sec4_Image_Title[${idx}]" type="text" class="form-control" placeholder="e.g. Power Supply">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="form-label font-weight-bold">Alt Text</label>
                                <input name="productKit_Sec4_Image_Alt[${idx}]" type="text" class="form-control" placeholder="e.g. 9V battery connector">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="form-label font-weight-bold">Description</label>
                                <input name="productKit_Sec4_Image_Desc[${idx}]" type="text" class="form-control" placeholder="e.g. 5V - 9V DC input support">
                            </div>
                        </div>
                    </div>`;
                $('#section4-wrapper').append(html);
            });

            // Dynamic Section 5 item
            $('#add-section5').on('click', function() {
                var html = `
                    <div class="dynamic-section-item">
                        <button type="button" class="btn-remove-dynamic-item" onclick="$(this).closest('.dynamic-section-item').remove()"><i class="fa-solid fa-xmark"></i></button>
                        <div class="row align-items-center">
                            <div class="col-sm-12">
                                <label class="form-label font-weight-bold">YouTube URL</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text"><i class="fa-brands fa-youtube text-danger"></i></span></div>
                                    <input name="productKit_Sec5__Youtube_links[]" type="text" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
                                </div>
                            </div>
                        </div>
                    </div>`;
                $('#section5-wrapper').append(html);
            });

            // Clear validation errors on typing / interaction
            $('input, select, textarea').on('input change', function() {
                $(this).removeClass('is-invalid');
                $(this).closest('.form-group, .mb-3, .col-md-6, .col-md-4').find('.client-error-feedback').remove();
            });

            $('#productKit_category').on('change', function() {
                var vals = $(this).val() || [];
                if (vals.length > 0) {
                    $('#productKit_category').removeClass('is-invalid');
                    $(this).closest('.col-md-6').find('.client-error-feedback').remove();
                }
            });

            // Form Submit Client Validation
            $('#editProductKitForm').on('submit', function(e) {
                var form = this;
                var isValid = true;

                // Remove existing client errors
                $(form).find('.client-error-feedback').remove();

                // 1. Kit Name
                var $name = $('#productKit_Name');
                if (!$name.val() || !$name.val().trim()) {
                    isValid = false;
                    $name.addClass('is-invalid');
                    if (!$name.siblings('.client-error-feedback').length) {
                        $name.after('<div class="invalid-feedback client-error-feedback d-block">Please enter the kit name.</div>');
                    }
                }

                // 2. SKU / Slug
                var $sku = $('#productKit_Sku');
                if (!$sku.val() || !$sku.val().trim()) {
                    isValid = false;
                    $sku.addClass('is-invalid');
                    if (!$sku.siblings('.client-error-feedback').length) {
                        $sku.after('<div class="invalid-feedback client-error-feedback d-block">Please enter or generate a SKU / slug.</div>');
                    }
                }

                // 3. Categories
                var $cat = $('#productKit_category');
                var catVals = $cat.val() || [];
                if (catVals.length === 0) {
                    isValid = false;
                    $cat.addClass('is-invalid');
                    var $catCol = $cat.closest('.col-md-6');
                    if (!$catCol.find('.client-error-feedback').length) {
                        $catCol.find('.category-quick-bar').before('<div class="invalid-feedback client-error-feedback d-block">Please select or add at least one category.</div>');
                    }
                }

                // 4. MRP
                var $mrp = $('#productKit_mrp');
                if (!$mrp.val() || !String($mrp.val()).trim() || parseFloat($mrp.val()) < 0) {
                    isValid = false;
                    $mrp.addClass('is-invalid');
                    var $mrpGroup = $mrp.closest('.input-group');
                    if (!$mrpGroup.siblings('.client-error-feedback').length) {
                        $mrpGroup.after('<div class="invalid-feedback client-error-feedback d-block">Please enter a valid MRP amount.</div>');
                    }
                }

                // 5. Selling Price
                var $price = $('#productKit_price');
                if (!$price.val() || !String($price.val()).trim() || parseFloat($price.val()) < 0) {
                    isValid = false;
                    $price.addClass('is-invalid');
                    var $priceGroup = $price.closest('.input-group');
                    if (!$priceGroup.siblings('.client-error-feedback').length) {
                        $priceGroup.after('<div class="invalid-feedback client-error-feedback d-block">Please enter a valid selling price.</div>');
                    }
                }

                // 6. Image Alt Text
                var $alt = $('#productKit_image_alt');
                if (!$alt.val() || !$alt.val().trim()) {
                    isValid = false;
                    $alt.addClass('is-invalid');
                    if (!$alt.siblings('.client-error-feedback').length) {
                        $alt.after('<div class="invalid-feedback client-error-feedback d-block">Please enter primary image alt text.</div>');
                    }
                }

                if (!isValid) {
                    e.preventDefault();
                    var $firstError = $(form).find('.is-invalid').first();
                    if ($firstError.length) {
                        $('html, body').animate({
                            scrollTop: $firstError.offset().top - 120
                        }, 250);
                        $firstError.focus();
                    }
                    return false;
                }
            });
        });
    </script>
@endsection
