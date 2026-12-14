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
                                        <i class="fa-solid fa-ticket"></i>
                                    </div>
                                    <div class="premium-header-text-group">
                                        <h4 class="premium-header-main-title">Product Kit Coupons</h4>
                                        <span class="premium-header-subtitle">Manage promotional vouchers, flat savings, and discount percentages for hardware kits</span>
                                    </div>
                                </div>
                                <ul class="nav premium-nav-tabs">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.productKitsPanel') }}" class="nav-link">
                                            <i class="fa-solid fa-boxes-stacked mr-1"></i> Products
                                        </a>
                                    </li>
                                    
                                    <li class="nav-item">
                                        <a href="{{ route('admin.productKitCouponsPanel') }}" class="active nav-link list">
                                            <i class="fa-solid fa-table-list mr-1"></i> Coupons List
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.productKitCoupons.create') }}" class="nav-link add">
                                            <i class="fa-solid fa-circle-plus mr-1"></i> Add Coupon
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
                                    $currExpiry = (string) request('expiry');

                                    $isTotalActive   = (!request()->has('status') || $currStatus === '' || $currStatus === 'all') && (!request()->has('expiry') || $currExpiry === '');
                                    $isActiveCoupons = (request()->has('status') && $currStatus === '0');
                                    $isInactiveCoupons = (request()->has('status') && $currStatus === '1');
                                    $isExpiredCoupons = (request()->has('expiry') && $currExpiry === 'expired');

                                    $urlAll      = route('admin.productKitCouponsPanel', request()->except(['page', 'status', 'expiry']));
                                    $urlActive   = route('admin.productKitCouponsPanel', array_merge(request()->except(['page', 'expiry']), ['status' => '0']));
                                    $urlInactive = route('admin.productKitCouponsPanel', array_merge(request()->except(['page', 'expiry']), ['status' => '1']));
                                    $urlExpired  = route('admin.productKitCouponsPanel', array_merge(request()->except(['page', 'status']), ['expiry' => 'expired']));
                                @endphp

                                <!-- Top Executive Overview States / KPI Metrics (Clickable Filters) -->
                                <div class="review-kpi-grid mb-4">
                                    <!-- Total Coupons -->
                                    <a href="{{ $urlAll }}" 
                                       class="review-kpi-card state-filter-card kpi-variant-primary {{ $isTotalActive ? 'active' : '' }}" 
                                       data-filter-type="all" 
                                       data-filter-val="" 
                                       title="Click to view all coupons">
                                        <div class="review-kpi-icon primary">
                                            <i class="fa-solid fa-ticket"></i>
                                        </div>
                                        <div class="review-kpi-info">
                                            <div class="review-kpi-value" id="kpiTotalCount">{{ number_format($stats['total'] ?? 0) }}</div>
                                            <div class="review-kpi-label">Total Coupons</div>
                                        </div>
                                        <span class="kpi-active-pill"><i class="fa-solid fa-check"></i> All</span>
                                    </a>

                                    <!-- Active Coupons -->
                                    <a href="{{ $urlActive }}" 
                                       class="review-kpi-card state-filter-card kpi-variant-success {{ $isActiveCoupons ? 'active' : '' }}" 
                                       data-filter-type="status" 
                                       data-filter-val="0" 
                                       title="Click to filter active coupons">
                                        <div class="review-kpi-icon success">
                                            <i class="fa-solid fa-circle-check"></i>
                                        </div>
                                        <div class="review-kpi-info">
                                            <div class="review-kpi-value" id="kpiActiveCount">{{ number_format($stats['active'] ?? 0) }}</div>
                                            <div class="review-kpi-label">Active Coupons</div>
                                        </div>
                                        <span class="kpi-active-pill"><i class="fa-solid fa-check"></i> Filtered</span>
                                    </a>

                                    <!-- Inactive Coupons -->
                                    <a href="{{ $urlInactive }}" 
                                       class="review-kpi-card state-filter-card kpi-variant-danger {{ $isInactiveCoupons ? 'active' : '' }}" 
                                       data-filter-type="status" 
                                       data-filter-val="1" 
                                       title="Click to filter inactive coupons">
                                        <div class="review-kpi-icon danger">
                                            <i class="fa-regular fa-circle-xmark"></i>
                                        </div>
                                        <div class="review-kpi-info">
                                            <div class="review-kpi-value" id="kpiInactiveCount">{{ number_format($stats['inactive'] ?? 0) }}</div>
                                            <div class="review-kpi-label">Inactive Coupons</div>
                                        </div>
                                        <span class="kpi-active-pill"><i class="fa-solid fa-check"></i> Filtered</span>
                                    </a>

                                    <!-- Expired Coupons -->
                                    <a href="{{ $urlExpired }}" 
                                       class="review-kpi-card state-filter-card kpi-variant-warning {{ $isExpiredCoupons ? 'active' : '' }}" 
                                       data-filter-type="expiry" 
                                       data-filter-val="expired" 
                                       title="Click to filter expired coupons">
                                        <div class="review-kpi-icon warning">
                                            <i class="fa-solid fa-triangle-exclamation"></i>
                                        </div>
                                        <div class="review-kpi-info">
                                            <div class="review-kpi-value" id="kpiExpiredCount">{{ number_format($stats['expired'] ?? 0) }}</div>
                                            <div class="review-kpi-label">Expired Coupons</div>
                                        </div>
                                        <span class="kpi-active-pill"><i class="fa-solid fa-check"></i> Filtered</span>
                                    </a>
                                </div>

                                @php
                                    $filterStatusOptions = [
                                        ['value' => '0', 'label' => 'Active'],
                                        ['value' => '1', 'label' => 'Inactive'],
                                    ];

                                    $filterProductOptions = collect($productKits)->map(function ($k) {
                                        return [
                                            'value' => (string) $k->productKit_id,
                                            'label' => \Illuminate\Support\Str::limit($k->productKit_Name, 45) . ($k->productKit_Sku ? ' (' . $k->productKit_Sku . ')' : ''),
                                        ];
                                    })->all();

                                    $kitsMap = collect($productKits)->keyBy('productKit_id');

                                    $statusMap = [
                                        0 => ['text' => 'Active',   'class' => 'common-badge-success coupon-status-badge', 'icon' => 'fa-solid fa-circle-check'],
                                        1 => ['text' => 'Inactive', 'class' => 'common-badge-danger coupon-status-badge',  'icon' => 'fa-regular fa-circle-xmark'],
                                    ];

                                    $rawItems = is_object($coupons) && method_exists($coupons, 'items')
                                        ? $coupons->items()
                                        : $coupons;

                                    $formattedCoupons = collect($rawItems)->map(function ($coupon) use ($kitsMap) {
                                        // Coupon code with click-to-copy
                                        $cleanCode = e($coupon->pk_coupon_name);
                                        $codeHtml = '<span class="product-sku-badge copy-coupon-trigger" data-code="' . $cleanCode . '" role="button" title="Click to copy coupon code" style="cursor: pointer; font-size: 0.85rem; padding: 4px 10px; font-weight: 700;">'
                                            . '<i class="fa-solid fa-ticket mr-1 text-primary" style="font-size:0.75rem;"></i>'
                                            . '<span>' . $cleanCode . '</span>'
                                            . '<i class="fa-regular fa-copy ml-1 copy-coupon-icon" style="opacity:0.6; font-size:0.72rem;"></i>'
                                            . '</span>';

                                        // Discount Amount
                                        $amtHtml = floatval($coupon->pk_coupon_discount_amt) > 0
                                            ? '<span class="font-weight-bold text-success" style="font-size:0.9rem;">₹' . number_format($coupon->pk_coupon_discount_amt, 2) . '</span>'
                                            : '<span class="text-muted">—</span>';

                                        // Discount Percentage
                                        $pctHtml = floatval($coupon->pk_coupon_discount_percentage) > 0
                                            ? '<span class="font-weight-bold text-primary" style="font-size:0.86rem;"><i class="fa-solid fa-percent mr-1" style="font-size:0.72rem;"></i>' . floatval($coupon->pk_coupon_discount_percentage) . '% OFF</span>'
                                            : '<span class="text-muted">—</span>';

                                        // Target Product Kits
                                        $kitIds = array_filter(array_map('trim', explode(',', $coupon->pk_course_store_ids ?? '')));
                                        $kitNames = collect($kitIds)->map(fn($id) => $kitsMap->get($id)->productKit_Name ?? null)->filter()->values();
                                        $countKits = $kitNames->count();

                                        if ($countKits === 0) {
                                            $kitsHtml = '<span class="badge" style="background:#f1f5f9; color:#64748b; font-weight:500;">All Kits</span>';
                                        } elseif ($countKits === 1) {
                                            $kitsHtml = '<span class="text-truncate d-inline-block font-weight-500 text-dark" style="max-width: 190px; vertical-align: middle;" title="' . e($kitNames->first()) . '">'
                                                . '<i class="fa-solid fa-boxes-stacked mr-1 text-primary"></i>' . e($kitNames->first())
                                                . '</span>';
                                        } else {
                                            $tooltip = e($kitNames->implode(', '));
                                            $kitsHtml = '<span class="badge" style="background:#eef2ff; color:#4f46e5; font-weight:600; padding: 4px 8px; border-radius: 6px; cursor: help;" title="' . $tooltip . '">'
                                                . '<i class="fa-solid fa-boxes-stacked mr-1"></i>' . $countKits . ' Kits'
                                                . '</span>';
                                        }

                                        // Expiry date
                                        $expireHtml = '<span class="badge badge-light text-muted" style="font-weight:500;">No Expiry</span>';
                                        if ($coupon->pk_coupon_expire_on) {
                                            $ts = (int) $coupon->pk_coupon_expire_on;
                                            $formattedExp = date('d M Y H:i', $ts);
                                            if (time() > $ts) {
                                                $expireHtml = '<span class="badge badge-danger text-nowrap" title="Expired"><i class="fa-solid fa-triangle-exclamation mr-1"></i>' . $formattedExp . '</span>';
                                            } else {
                                                $expireHtml = '<span class="text-nowrap" style="font-size:0.83rem; color:#475569;"><i class="fa-regular fa-clock mr-1 text-muted"></i>' . $formattedExp . '</span>';
                                            }
                                        }

                                        return [
                                            'pk_coupon_id'        => $coupon->pk_coupon_id,
                                            'code_html'           => $codeHtml,
                                            'discount_amt_html'   => $amtHtml,
                                            'discount_pct_html'   => $pctHtml,
                                            'kits_html'           => $kitsHtml,
                                            'expire_on_html'      => $expireHtml,
                                            'pk_coupon_createdAt' => $coupon->pk_coupon_createdAt,
                                            'pk_coupon_status'    => (int) $coupon->pk_coupon_status,
                                        ];
                                    })->all();

                                    $paginatedCoupons = is_object($coupons) && method_exists($coupons, 'setCollection')
                                        ? $coupons->setCollection(collect($formattedCoupons))
                                        : $formattedCoupons;

                                    $headers = ['#', 'Coupon Code', 'Flat Discount', 'Percentage', 'Target Kits', 'Expires On', 'Created', 'Status', 'Actions'];
                                    $columns = [
                                        ['type' => 'serial'],
                                        ['type' => 'html',   'field' => 'code_html'],
                                        ['type' => 'html',   'field' => 'discount_amt_html'],
                                        ['type' => 'html',   'field' => 'discount_pct_html'],
                                        ['type' => 'html',   'field' => 'kits_html'],
                                        ['type' => 'html',   'field' => 'expire_on_html'],
                                        ['type' => 'date',   'field' => 'pk_coupon_createdAt', 'is_timestamp' => true, 'format' => 'd M Y'],
                                        ['type' => 'status', 'field' => 'pk_coupon_status', 'status_map' => $statusMap],
                                        ['type' => 'actions', 'buttons' => [
                                            [
                                                'btn_type' => 'link',
                                                'class'    => 'action-btn-edit',
                                                'icon'     => 'fa-regular fa-pen-to-square',
                                                'title'    => 'Edit Coupon',
                                                'href'     => str_replace('PLACEHOLDER', '{pk_coupon_id}', route('admin.productKitCoupons.edit', ['id' => 'PLACEHOLDER'])),
                                            ],
                                            [
                                                'btn_type'   => 'button',
                                                'class'      => 'action-btn-status-active couponUpdateStatusBtn',
                                                'icon'       => 'fa-regular fa-circle-xmark',
                                                'title'      => 'Deactivate',
                                                'show_if'    => ['field' => 'pk_coupon_status', 'value' => 0],
                                                'attributes' => [
                                                    'data-coupon-id'     => '{pk_coupon_id}',
                                                    'data-coupon-status' => '1',
                                                ],
                                            ],
                                            [
                                                'btn_type'   => 'button',
                                                'class'      => 'action-btn-status-inactive couponUpdateStatusBtn',
                                                'icon'       => 'fa-regular fa-circle-check',
                                                'title'      => 'Activate',
                                                'show_if'    => ['field' => 'pk_coupon_status', 'value' => 1],
                                                'attributes' => [
                                                    'data-coupon-id'     => '{pk_coupon_id}',
                                                    'data-coupon-status' => '0',
                                                ],
                                            ],
                                            [
                                                'btn_type' => 'delete',
                                                'class'    => 'action-btn-delete',
                                                'icon'     => 'fa-regular fa-trash-can',
                                                'title'    => 'Delete Coupon',
                                                'action'   => str_replace('PLACEHOLDER', '{pk_coupon_id}', route('admin.productKitCoupons.destroy', ['id' => 'PLACEHOLDER'])),
                                                'method'   => 'DELETE',
                                                'confirm'  => 'Are you sure you want to permanently delete this coupon?',
                                            ],
                                        ]],
                                    ];
                                @endphp

                                <x-admin-common-data-table
                                    id="productKitCouponsTable"
                                    :headers="$headers"
                                    :columns="$columns"
                                    :data="$paginatedCoupons"
                                    :showFilters="true"
                                    :filterCourseOptions="$filterProductOptions"
                                    :filterCourseLabel="'Product Kit'"
                                    :filterCourseIcon="'fa-boxes-stacked'"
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

            // ── Copy Coupon Code Trigger ───────────────────────────────────────
            $(document).on('click', '.copy-coupon-trigger', function (e) {
                e.preventDefault();
                var $badge = $(this);
                var code = $badge.data('code') || $badge.text().trim();
                var $icon = $badge.find('.copy-coupon-icon');

                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(code).then(showCopied).catch(fallbackCopy);
                } else {
                    fallbackCopy();
                }

                function showCopied() {
                    $icon.removeClass('fa-regular fa-copy').addClass('fa-solid fa-check text-success');
                    if (typeof window.showToast === 'function') {
                        window.showToast('Coupon code copied to clipboard!', 'success');
                    }
                    setTimeout(function () {
                        $icon.removeClass('fa-solid fa-check text-success').addClass('fa-regular fa-copy');
                    }, 1500);
                }

                function fallbackCopy() {
                    var $temp = $('<input>');
                    $('body').append($temp);
                    $temp.val(code).select();
                    document.execCommand('copy');
                    $temp.remove();
                    showCopied();
                }
            });

            // ── KPI / State Cards Click-to-Filter ──────────────────────────────
            function syncKpiCardsFromUrl() {
                var urlParams = new URLSearchParams(window.location.search);
                var status = urlParams.get('status');
                var expiry = urlParams.get('expiry');

                $('.state-filter-card').removeClass('active');

                if (expiry === 'expired') {
                    $('.state-filter-card[data-filter-type="expiry"][data-filter-val="expired"]').addClass('active');
                } else if (status === '0') {
                    $('.state-filter-card[data-filter-type="status"][data-filter-val="0"]').addClass('active');
                } else if (status === '1') {
                    $('.state-filter-card[data-filter-type="status"][data-filter-val="1"]').addClass('active');
                } else {
                    $('.state-filter-card[data-filter-type="all"]').addClass('active');
                }
            }

            $(document).on('click', '.state-filter-card', function(e) {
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
                    url.searchParams.delete('expiry');
                } else if (filterType === 'status') {
                    url.searchParams.set('status', filterVal);
                    url.searchParams.delete('expiry');
                } else if (filterType === 'expiry') {
                    url.searchParams.set('expiry', filterVal);
                    url.searchParams.delete('status');
                }

                url.searchParams.delete('page');

                var targetUrl = url.toString();

                $('.state-filter-card').removeClass('active');
                if (filterType === 'all') {
                    $('.state-filter-card[data-filter-type="all"]').addClass('active');
                } else {
                    $('.state-filter-card[data-filter-type="' + filterType + '"][data-filter-val="' + filterVal + '"]').addClass('active');
                }

                var statusVal = url.searchParams.get('status') || 'all';
                $('#statusFilter-productKitCouponsTable').val(statusVal);

                history.pushState(null, '', targetUrl);
                window.dispatchEvent(new Event('popstate'));

                setTimeout(function() {
                    if (!$('#loadingOverlay-productKitCouponsTable').hasClass('active') && window.location.href !== targetUrl) {
                        window.location.href = targetUrl;
                    }
                }, 450);
            });

            window.addEventListener('popstate', function() {
                syncKpiCardsFromUrl();
            });

            $(document).ajaxComplete(function(event, xhr, settings) {
                if (settings && settings.url && (settings.url.indexOf('coupons') !== -1 || settings.url.indexOf(window.location.pathname) !== -1)) {
                    syncKpiCardsFromUrl();
                }
            });

            // ── Status Update Toggle (AJAX) ────────────────────────────────────
            $(document).on('click', '.couponUpdateStatusBtn', function(e) {
                e.preventDefault();
                var $btn = $(this);
                var $tr = $btn.closest('tr');
                var $row = $tr.hasClass('child') ? $tr.prev('tr.parent') : $tr;
                var $context = $row.add($row.next('tr.child'));
                var couponId = $btn.attr('data-coupon-id');
                var newStatus = parseInt($btn.attr('data-coupon-status'), 10);

                $btn.prop('disabled', true).addClass('loading');

                $.ajax({
                    url: "{{ route('admin.updateProductKitCouponStatusPanel', ':couponId') }}".replace(':couponId', couponId),
                    type: 'POST',
                    data: {
                        _token: csrfToken,
                        productStatus: newStatus
                    },
                    success: function(response) {
                        $btn.prop('disabled', false).removeClass('loading');
                        if (response.status == 201 || response.status == 200 || response.success) {
                            if (response.active !== undefined && $('#kpiActiveCount').length) {
                                $('#kpiActiveCount').text(response.active);
                            }
                            if (response.inactive !== undefined && $('#kpiInactiveCount').length) {
                                $('#kpiInactiveCount').text(response.inactive);
                            }
                            if (response.total !== undefined && $('#kpiTotalCount').length) {
                                $('#kpiTotalCount').text(response.total);
                            }
                            if (response.expired !== undefined && $('#kpiExpiredCount').length) {
                                $('#kpiExpiredCount').text(response.expired);
                            }

                            var $badge = $context.find('.coupon-status-badge');
                            if (newStatus === 1) {
                                // Coupon became Inactive
                                $badge.removeClass('common-badge-success').addClass('common-badge-danger')
                                      .html('<i class="fa-regular fa-circle-xmark mr-1"></i> Inactive');
                                $context.find('.action-btn-status-active').addClass('d-none').attr('style', 'display: none !important;');
                                $context.find('.action-btn-status-inactive').removeClass('d-none').removeAttr('style');
                            } else {
                                // Coupon became Active
                                $badge.removeClass('common-badge-danger').addClass('common-badge-success')
                                      .html('<i class="fa-solid fa-circle-check mr-1"></i> Active');
                                $context.find('.action-btn-status-inactive').addClass('d-none').attr('style', 'display: none !important;');
                                $context.find('.action-btn-status-active').removeClass('d-none').removeAttr('style');
                            }

                            if (typeof window.showToast === 'function') {
                                window.showToast(response.success || 'Coupon status updated successfully', 'success');
                            }
                        } else {
                            alert(response.error || 'Failed to update coupon status.');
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

