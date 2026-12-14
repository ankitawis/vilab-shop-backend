@extends('panels.adminPanel.panelLayout.adminPanelLayout')
@section('panel')
    <meta name="csrf-token" content="{{ csrf_token() }}">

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
                                        <i class="fa-solid fa-boxes-stacked"></i>
                                    </div>
                                    <div class="premium-header-text-group">
                                        <h4 class="premium-header-main-title">Product Kits</h4>
                                        <span class="premium-header-subtitle">Manage hardware kits, inventory, pricing, and showcase details</span>
                                    </div>
                                </div>
                                <ul class="nav premium-nav-tabs">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.productKitsPanel') }}" class="active nav-link list">
                                            <i class="fa-solid fa-table-list mr-1"></i> Products List
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.productKits.create') }}" class="nav-link add">
                                            <i class="fa-solid fa-circle-plus mr-1"></i> Add Product Kit
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            <div class="card-body">

                                @if(session('success'))
                                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 8px;">
                                        <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
                                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                                    </div>
                                @endif
                                @if(session('error'))
                                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="border-radius: 8px;">
                                        <i class="fa-solid fa-circle-exclamation mr-2"></i> {{ session('error') }}
                                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                                    </div>
                                @endif

                                @php
                                    $currStatus = (string) request('status');
                                    $currStock  = (string) request('stock_status');

                                    $isTotalActive    = (!request()->has('status') || $currStatus === '' || $currStatus === 'all') && (!request()->has('stock_status') || $currStock === '' || $currStock === 'all');
                                    $isActiveKits     = (request()->has('status') && $currStatus === '0');
                                    $isInactiveKits   = (request()->has('status') && $currStatus === '1');
                                    $isInStockKits    = (request()->has('stock_status') && $currStock === '1');
                                    $isOutOfStockKits = (request()->has('stock_status') && $currStock === '2');

                                    $urlAll        = route('admin.productKitsPanel', request()->except(['page', 'status', 'stock_status']));
                                    $urlActive     = route('admin.productKitsPanel', array_merge(request()->except(['page', 'stock_status']), ['status' => '0']));
                                    $urlInactive   = route('admin.productKitsPanel', array_merge(request()->except(['page', 'stock_status']), ['status' => '1']));
                                    $urlInStock    = route('admin.productKitsPanel', array_merge(request()->except(['page', 'status']), ['stock_status' => '1']));
                                    $urlOutOfStock = route('admin.productKitsPanel', array_merge(request()->except(['page', 'status']), ['stock_status' => '2']));
                                @endphp

                                <!-- Top Executive Overview States / KPI Metrics (Clickable Filters) -->
                                <div class="review-kpi-grid mb-4">
                                    <!-- Total Product Kits -->
                                    <a href="{{ $urlAll }}" 
                                       class="review-kpi-card state-filter-card kpi-variant-primary {{ $isTotalActive ? 'active' : '' }}" 
                                       data-filter-type="all" 
                                       data-filter-val="" 
                                       title="Click to view all product kits">
                                        <div class="review-kpi-icon primary">
                                            <i class="fa-solid fa-boxes-stacked"></i>
                                        </div>
                                        <div class="review-kpi-info">
                                            <div class="review-kpi-value" id="kpiTotalCount">{{ number_format($stats['total'] ?? 0) }}</div>
                                            <div class="review-kpi-label">Total Product Kits</div>
                                        </div>
                                        <span class="kpi-active-pill"><i class="fa-solid fa-check"></i> All</span>
                                    </a>

                                    <!-- Active Product Kits -->
                                    <a href="{{ $urlActive }}" 
                                       class="review-kpi-card state-filter-card kpi-variant-success {{ $isActiveKits ? 'active' : '' }}" 
                                       data-filter-type="status" 
                                       data-filter-val="0" 
                                       title="Click to filter active kits">
                                        <div class="review-kpi-icon success">
                                            <i class="fa-solid fa-circle-check"></i>
                                        </div>
                                        <div class="review-kpi-info">
                                            <div class="review-kpi-value" id="kpiActiveCount">{{ number_format($stats['active'] ?? 0) }}</div>
                                            <div class="review-kpi-label">Active Kits</div>
                                        </div>
                                        <span class="kpi-active-pill"><i class="fa-solid fa-check"></i> Filtered</span>
                                    </a>

                                    <!-- Inactive Product Kits -->
                                    <a href="{{ $urlInactive }}" 
                                       class="review-kpi-card state-filter-card kpi-variant-danger {{ $isInactiveKits ? 'active' : '' }}" 
                                       data-filter-type="status" 
                                       data-filter-val="1" 
                                       title="Click to filter inactive kits">
                                        <div class="review-kpi-icon danger">
                                            <i class="fa-regular fa-circle-xmark"></i>
                                        </div>
                                        <div class="review-kpi-info">
                                            <div class="review-kpi-value" id="kpiInactiveCount">{{ number_format($stats['inactive'] ?? 0) }}</div>
                                            <div class="review-kpi-label">Inactive Kits</div>
                                        </div>
                                        <span class="kpi-active-pill"><i class="fa-solid fa-check"></i> Filtered</span>
                                    </a>

                                    <!-- In Stock Kits -->
                                    <a href="{{ $urlInStock }}" 
                                       class="review-kpi-card state-filter-card kpi-variant-warning {{ $isInStockKits ? 'active' : '' }}" 
                                       data-filter-type="stock_status" 
                                       data-filter-val="1" 
                                       title="Click to filter in-stock kits">
                                        <div class="review-kpi-icon warning">
                                            <i class="fa-solid fa-warehouse"></i>
                                        </div>
                                        <div class="review-kpi-info">
                                            <div class="review-kpi-value" id="kpiInStockCount">{{ number_format($stats['in_stock'] ?? 0) }}</div>
                                            <div class="review-kpi-label">In Stock Kits</div>
                                        </div>
                                        <span class="kpi-active-pill"><i class="fa-solid fa-check"></i> Filtered</span>
                                    </a>

                                    <!-- Out of Stock Kits -->
                                    <a href="{{ $urlOutOfStock }}" 
                                       class="review-kpi-card state-filter-card kpi-variant-danger {{ $isOutOfStockKits ? 'active' : '' }}" 
                                       data-filter-type="stock_status" 
                                       data-filter-val="2" 
                                       title="Click to filter out-of-stock kits">
                                        <div class="review-kpi-icon danger">
                                            <i class="fa-solid fa-triangle-exclamation"></i>
                                        </div>
                                        <div class="review-kpi-info">
                                            <div class="review-kpi-value" id="kpiOutOfStockCount">{{ number_format($stats['out_of_stock'] ?? 0) }}</div>
                                            <div class="review-kpi-label">Out of Stock Kits</div>
                                        </div>
                                        <span class="kpi-active-pill"><i class="fa-solid fa-check"></i> Filtered</span>
                                    </a>
                                </div>

                                @php
                                    $filterStatusOptions = [
                                        ['value' => '0', 'label' => 'Active'],
                                        ['value' => '1', 'label' => 'Inactive'],
                                    ];

                                    $filterCategoryOptions = collect($categories)->map(function ($c) {
                                        return [
                                            'value' => $c->category_name,
                                            'label' => ucfirst($c->category_name) . ' (' . $c->category_count . ')',
                                        ];
                                    })->all();

                                    $statusMap = [
                                        0 => ['text' => 'Active',   'class' => 'common-badge-success product-kit-status-badge', 'icon' => 'fa-solid fa-circle-check'],
                                        1 => ['text' => 'Inactive', 'class' => 'common-badge-danger product-kit-status-badge',  'icon' => 'fa-regular fa-circle-xmark'],
                                    ];

                                    $rawItems = is_object($productKits) && method_exists($productKits, 'items')
                                        ? $productKits->items()
                                        : $productKits;

                                    $formattedKits = collect($rawItems)->map(function ($kit) {
                                        // Image thumbnail
                                        $imgUrl = method_exists($kit, 'getPrimaryImageAttribute')
                                            ? $kit->primary_image
                                            : asset('assets/images/carousel-image-1.jpg');

                                        if (empty($imgUrl) || $imgUrl === asset('assets/images/carousel-image-1.jpg')) {
                                            $imgArray = json_decode($kit->productKit_image ?? '[]', true);
                                            if (!empty($imgArray) && isset($imgArray[0]['productKit_image'])) {
                                                $imgUrl = $imgArray[0]['productKit_image'];
                                            }
                                        }

                                        // SKU badge with copy trigger
                                        $cleanSku = e($kit->productKit_Sku);
                                        $skuHtml = '<span class="product-sku-badge copy-sku-trigger" data-sku="' . $cleanSku . '" title="Click to copy SKU">'
                                            . '<i class="fa-solid fa-barcode" style="font-size:0.72rem;"></i> '
                                            . '<span>' . $cleanSku . '</span>'
                                            . '<i class="fa-regular fa-copy ml-1 copy-sku-icon" style="opacity:0.6; font-size:0.7rem;"></i>'
                                            . '</span>';

                                        // Skill badge
                                        $skillBadge = !empty($kit->productKit_skill_level)
                                            ? '<span class="skill-level-badge" title="Skill Level"><i class="fa-solid fa-signal mr-1" style="font-size:0.65rem;"></i>' . e($kit->productKit_skill_level) . '</span>'
                                            : '';

                                        // Combined Product Kit & SKU HTML
                                        $editUrl = route('admin.productKits.edit', $kit->productKit_id);
                                        $kitHtml = '<div class="product-thumbnail-cell">'
                                            . '<img src="' . e($imgUrl) . '" class="product-thumb-img" alt="' . e($kit->productKit_image_alt ?: $kit->productKit_Name) . '">'
                                            . '<div class="product-info-col">'
                                                . '<a href="' . $editUrl . '" class="product-name-link text-truncate" title="' . e($kit->productKit_Name) . '">' . e($kit->productKit_Name) . '</a>'
                                                . '<div class="product-meta-row">'
                                                    . $skuHtml
                                                    . $skillBadge
                                                . '</div>'
                                            . '</div>'
                                            . '</div>';

                                        // Categories badges
                                        $catList = [];
                                        if (!empty($kit->productKit_category)) {
                                            $decodedCat = json_decode($kit->productKit_category, true);
                                            if (is_array($decodedCat)) {
                                                $catList = $decodedCat;
                                            }
                                        }
                                        if (empty($catList)) {
                                            $catHtml = '<span class="text-muted" style="font-size:0.8rem;">—</span>';
                                        } else {
                                            $catHtml = '';
                                            foreach (array_slice($catList, 0, 3) as $catItem) {
                                                $catHtml .= '<span class="product-cat-tag">' . e($catItem) . '</span>';
                                            }
                                            if (count($catList) > 3) {
                                                $catHtml .= '<span class="product-cat-tag" title="' . e(implode(', ', $catList)) . '">+' . (count($catList) - 3) . '</span>';
                                            }
                                        }

                                        // Combined Price & Stock HTML
                                        $sellingPrice = (float) $kit->productKit_price;
                                        $mrp = (float) $kit->productKit_mrp;
                                        $priceHtml = '<span class="product-price-selling">₹' . number_format($sellingPrice, 2) . '</span>';
                                        if ($mrp > $sellingPrice) {
                                            $priceHtml .= '<span class="product-price-mrp">₹' . number_format($mrp, 2) . '</span>';
                                        }

                                        $stockStatus = (int) $kit->productKit_Stock_Status;
                                        $stockQty = (int) $kit->productKit_stock_qty;
                                        if ($stockStatus === 1) {
                                            $stockBadge = '<span class="stock-pill-in"><i class="fa-solid fa-circle-check"></i> In Stock</span>';
                                            $qtyText = $stockQty > 0 ? '<small class="text-muted font-weight-bold" style="font-size:0.72rem;">Qty: ' . $stockQty . '</small>' : '';
                                        } else {
                                            $stockBadge = '<span class="stock-pill-out"><i class="fa-solid fa-circle-xmark"></i> Out of Stock</span>';
                                            $qtyText = '';
                                        }

                                        $priceStockHtml = '<div class="product-price-stock-box">'
                                            . '<div class="price-stock-primary">' . $priceHtml . '</div>'
                                            . '<div class="price-stock-secondary">' . $stockBadge . ($qtyText ? ' ' . $qtyText : '') . '</div>'
                                            . '</div>';

                                        return [
                                            'productKit_id'       => $kit->productKit_id,
                                            'kit_html'            => $kitHtml,
                                            'categories_html'     => $catHtml,
                                            'price_stock_html'    => $priceStockHtml,
                                            'productKit_CreatedAt'=> $kit->productKit_CreatedAt,
                                            'productKit_Status'   => (int) $kit->productKit_Status,
                                        ];
                                    })->all();

                                    $paginatedKits = is_object($productKits) && method_exists($productKits, 'setCollection')
                                        ? $productKits->setCollection(collect($formattedKits))
                                        : $formattedKits;

                                    $headers = ['#', 'Product Kit', 'Categories', 'Price & Stock', 'Created Date', 'Status', 'Actions'];
                                    $columns = [
                                        ['type' => 'serial'],
                                        ['type' => 'html',   'field' => 'kit_html'],
                                        ['type' => 'html',   'field' => 'categories_html'],
                                        ['type' => 'html',   'field' => 'price_stock_html'],
                                        ['type' => 'date',   'field' => 'productKit_CreatedAt', 'is_timestamp' => true, 'format' => 'd M Y'],
                                        ['type' => 'status', 'field' => 'productKit_Status', 'status_map' => $statusMap],
                                        ['type' => 'actions', 'buttons' => [
                                            [
                                                'btn_type' => 'link',
                                                'class'    => 'action-btn-edit',
                                                'icon'     => 'fa-regular fa-pen-to-square',
                                                'title'    => 'Edit Product Kit',
                                                'href'     => str_replace('PLACEHOLDER', '{productKit_id}', route('admin.productKits.edit', ['id' => 'PLACEHOLDER'])),
                                            ],
                                            [
                                                'btn_type'   => 'button',
                                                'class'      => 'action-btn-status-active productKitUpdateStatusBtn',
                                                'icon'       => 'fa-regular fa-circle-xmark',
                                                'title'      => 'Deactivate',
                                                'show_if'    => ['field' => 'productKit_Status', 'value' => 0],
                                                'attributes' => [
                                                    'data-product-id'     => '{productKit_id}',
                                                    'data-product-status' => '1',
                                                ],
                                            ],
                                            [
                                                'btn_type'   => 'button',
                                                'class'      => 'action-btn-status-inactive productKitUpdateStatusBtn',
                                                'icon'       => 'fa-regular fa-circle-check',
                                                'title'      => 'Activate',
                                                'show_if'    => ['field' => 'productKit_Status', 'value' => 1],
                                                'attributes' => [
                                                    'data-product-id'     => '{productKit_id}',
                                                    'data-product-status' => '0',
                                                ],
                                            ],
                                            [
                                                'btn_type' => 'delete',
                                                'class'    => 'action-btn-delete',
                                                'icon'     => 'fa-regular fa-trash-can',
                                                'title'    => 'Delete Product Kit',
                                                'action'   => str_replace('PLACEHOLDER', '{productKit_id}', route('admin.productKits.destroy', ['id' => 'PLACEHOLDER'])),
                                                'method'   => 'DELETE',
                                                'confirm'  => 'Are you sure you want to permanently delete this product kit?',
                                            ],
                                        ]],
                                    ];
                                @endphp

                                <x-admin-common-data-table
                                    id="productKitsTable"
                                    :headers="$headers"
                                    :columns="$columns"
                                    :data="$paginatedKits"
                                    :showFilters="true"
                                    :filterCategoryOptions="$filterCategoryOptions"
                                    :filterStatusOptions="$filterStatusOptions"
                                    order="[[0, 'asc']]"
                                />

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');

            // ── KPI / State Cards Click-to-Filter ──────────────────────────────
            function syncKpiCardsFromUrl() {
                var urlParams = new URLSearchParams(window.location.search);
                var status = urlParams.get('status');
                var stock = urlParams.get('stock_status');

                $('.state-filter-card').removeClass('active');

                if (stock === '1') {
                    $('.state-filter-card[data-filter-type="stock_status"][data-filter-val="1"]').addClass('active');
                } else if (stock === '2') {
                    $('.state-filter-card[data-filter-type="stock_status"][data-filter-val="2"]').addClass('active');
                } else if (status === '0') {
                    $('.state-filter-card[data-filter-type="status"][data-filter-val="0"]').addClass('active');
                } else if (status === '1') {
                    $('.state-filter-card[data-filter-type="status"][data-filter-val="1"]').addClass('active');
                } else {
                    $('.state-filter-card[data-filter-type="all"]').addClass('active');
                }
            }

            $(document).on('click', '.state-filter-card', function(e) {
                // Allow middle-click or Cmd/Ctrl/Shift click to open normally in new tab
                if (e.which !== 1 || e.ctrlKey || e.metaKey || e.shiftKey) {
                    return;
                }
                e.preventDefault();

                var $card = $(this);
                var filterType = $card.attr('data-filter-type');
                var filterVal  = $card.attr('data-filter-val');
                var isCurrentlyActive = $card.hasClass('active');

                var url = new URL(window.location.href);

                // If clicking an already active filter card (except "all"), toggle it off back to all
                if (isCurrentlyActive && filterType !== 'all') {
                    filterType = 'all';
                }

                if (filterType === 'all') {
                    url.searchParams.delete('status');
                    url.searchParams.delete('stock_status');
                } else if (filterType === 'status') {
                    url.searchParams.set('status', filterVal);
                    url.searchParams.delete('stock_status');
                } else if (filterType === 'stock_status') {
                    url.searchParams.set('stock_status', filterVal);
                    url.searchParams.delete('status');
                }

                url.searchParams.delete('page'); // Reset to page 1

                var targetUrl = url.toString();

                // Immediate visual active state update
                $('.state-filter-card').removeClass('active');
                if (filterType === 'all') {
                    $('.state-filter-card[data-filter-type="all"]').addClass('active');
                } else {
                    $('.state-filter-card[data-filter-type="' + filterType + '"][data-filter-val="' + filterVal + '"]').addClass('active');
                }

                // Sync status dropdown inside sidebar filter drawer if present
                var statusVal = url.searchParams.get('status') || 'all';
                $('#statusFilter-productKitsTable').val(statusVal);

                // Push new URL state and notify popstate listeners to reload data table via AJAX
                history.pushState(null, '', targetUrl);
                window.dispatchEvent(new Event('popstate'));

                // Fallback safeguard: if popstate was not intercepted within 450ms, navigate directly
                setTimeout(function() {
                    if (!$('#loadingOverlay-productKitsTable').hasClass('active') && window.location.href !== targetUrl) {
                        window.location.href = targetUrl;
                    }
                }, 450);
            });

            // Keep KPI cards active states synchronized on browser navigation
            window.addEventListener('popstate', function() {
                syncKpiCardsFromUrl();
            });

            // Keep KPI cards synchronized when sidebar filters are applied or reset via AJAX
            $(document).ajaxComplete(function(event, xhr, settings) {
                if (settings && settings.url && (settings.url.indexOf('product-kits') !== -1 || settings.url.indexOf(window.location.pathname) !== -1)) {
                    syncKpiCardsFromUrl();
                }
            });

            // Copy SKU to clipboard
            $(document).on('click', '.copy-sku-trigger', function (e) {
                e.preventDefault();
                var $badge = $(this);
                var sku = $badge.data('sku') || $badge.text().trim();
                var $icon = $badge.find('.copy-sku-icon');

                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(sku).then(showCopied).catch(fallbackCopy);
                } else {
                    fallbackCopy();
                }

                function showCopied() {
                    $icon.removeClass('fa-regular fa-copy').addClass('fa-solid fa-check text-success');
                    setTimeout(function () {
                        $icon.removeClass('fa-solid fa-check text-success').addClass('fa-regular fa-copy');
                    }, 1500);
                }

                function fallbackCopy() {
                    var $temp = $('<input>');
                    $('body').append($temp);
                    $temp.val(sku).select();
                    document.execCommand('copy');
                    $temp.remove();
                    showCopied();
                }
            });

            // Toggle Product Kit Status (Active / Inactive)
            $(document).on('click', '.productKitUpdateStatusBtn', function(e) {
                e.preventDefault();
                var $btn = $(this);
                var $tr = $btn.closest('tr');
                var $row = $tr.hasClass('child') ? $tr.prev('tr.parent') : $tr;
                var $context = $row.add($row.next('tr.child'));
                var productId = $btn.attr('data-product-id');
                var newStatus = parseInt($btn.attr('data-product-status'), 10);

                $btn.prop('disabled', true).addClass('loading');

                $.ajax({
                    url: "{{ route('admin.updateProductKitStatusPanel', ':productId') }}".replace(':productId', productId),
                    type: 'POST',
                    data: {
                        _token: csrfToken,
                        productStatus: newStatus
                    },
                    success: function(response) {
                        $btn.prop('disabled', false).removeClass('loading');
                        if (response.status == 201 || response.status == 200 || response.success) {
                            // Dynamically update KPI card counters
                            if (response.active !== undefined && $('#kpiActiveCount').length) {
                                $('#kpiActiveCount').text(response.active);
                            }
                            if (response.inactive !== undefined && $('#kpiInactiveCount').length) {
                                $('#kpiInactiveCount').text(response.inactive);
                            }
                            if (response.total !== undefined && $('#kpiTotalCount').length) {
                                $('#kpiTotalCount').text(response.total);
                            }
                            if (response.in_stock !== undefined && $('#kpiInStockCount').length) {
                                $('#kpiInStockCount').text(response.in_stock);
                            }
                            if (response.out_of_stock !== undefined && $('#kpiOutOfStockCount').length) {
                                $('#kpiOutOfStockCount').text(response.out_of_stock);
                            }

                            var $badge = $context.find('.product-kit-status-badge');
                            if (newStatus === 1) {
                                // Product Kit became Inactive
                                $badge.removeClass('common-badge-success').addClass('common-badge-danger')
                                      .html('<i class="fa-regular fa-circle-xmark mr-1"></i> Inactive');
                                $context.find('.action-btn-status-active').addClass('d-none').attr('style', 'display: none !important;');
                                $context.find('.action-btn-status-inactive').removeClass('d-none').removeAttr('style');
                            } else {
                                // Product Kit became Active
                                $badge.removeClass('common-badge-danger').addClass('common-badge-success')
                                      .html('<i class="fa-solid fa-circle-check mr-1"></i> Active');
                                $context.find('.action-btn-status-inactive').addClass('d-none').attr('style', 'display: none !important;');
                                $context.find('.action-btn-status-active').removeClass('d-none').removeAttr('style');
                            }

                            if (typeof window.showToast === 'function') {
                                window.showToast(response.success || 'Status updated successfully', 'success');
                            }
                        } else {
                            alert(response.error || 'Failed to update status.');
                        }
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false).removeClass('loading');
                        alert('Server error: ' + (xhr.responseJSON?.error || xhr.responseJSON?.message || 'Failed to update status'));
                    }
                });
            });
        });
    </script>
@endsection
