@extends('panels.adminPanel.panelLayout.adminPanelLayout')
@section('panel')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/admin-details.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/panelFiles/common-data-table.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/panelFiles/admin-header-tab.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/panelFiles/enquiry-list.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/panelFiles/admin-home-design.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/panelFiles/admin-shop.css') }}?v={{ time() }}">

    <div class="app-main__inner">
        <div class="tab-content">
            <div class="tab-pane tabs-animation fade show active" role="tabpanel">
                <div class="row">
                    <div class="col-md-12">
                        <div class="main-card mb-3 card">

                            {{-- Premium Card Header --}}
                            <div class="premium-card-header">
                                <div class="premium-header-title-area">
                                    <div class="premium-header-icon-wrapper" style="background: linear-gradient(135deg, #4f46e5, #06b6d4);">
                                        <i class="fa-solid fa-boxes-packing"></i>
                                    </div>
                                    <div class="premium-header-text-group">
                                        <h4 class="premium-header-main-title">Product Kit Orders & Shipments</h4>
                                        <span class="premium-header-subtitle">Monitor customer hardware kit purchases, track delivery fulfillment, and inspect payment transactions</span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center" style="gap: 10px;">
                                    <a href="{{ route('admin.exportProductKitOrdersCsvPanel', request()->all()) }}" class="btn-cancel-action" style="background: #ffffff; border: 1px solid #cbd5e1; color: #1e293b; padding: 8px 16px; border-radius: 8px; font-weight: 600; font-size: 0.84rem; text-decoration: none; display: inline-flex; align-items: center;">
                                        <i class="fa-solid fa-file-csv mr-1 text-success"></i> Export CSV
                                    </a>
                                </div>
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

                                {{-- Top Executive KPI Cards (Clickable to Filter) --}}
                                <div class="kit-order-kpi-grid">
                                    {{-- Gross Revenue --}}
                                    <div class="kit-kpi-card {{ request('status') === '0' ? 'active-kpi-card' : '' }}" data-status-filter="0" title="Click to filter Paid (Success) orders">
                                        <div class="kit-kpi-icon revenue">
                                            <i class="fa-solid fa-indian-rupee-sign"></i>
                                        </div>
                                        <div class="kit-kpi-info">
                                            <div class="kit-kpi-value">₹{{ number_format($stats['total_revenue'] ?? 0, 2) }}</div>
                                            <div class="kit-kpi-label">Gross Revenue (Paid)</div>
                                        </div>
                                    </div>

                                    {{-- Total Orders Placed --}}
                                    <div class="kit-kpi-card {{ request('status') === '' || !request()->has('status') ? 'active-kpi-card' : '' }}" data-status-filter="" title="Click to view all orders">
                                        <div class="kit-kpi-icon orders">
                                            <i class="fa-solid fa-cart-shopping"></i>
                                        </div>
                                        <div class="kit-kpi-info">
                                            <div class="kit-kpi-value">{{ number_format($stats['total_orders'] ?? 0) }}</div>
                                            <div class="kit-kpi-label">Total Orders Placed</div>
                                        </div>
                                    </div>

                                    {{-- Paid / Successful Orders --}}
                                    <div class="kit-kpi-card {{ request('status') === '0' ? 'active-kpi-card' : '' }}" data-status-filter="0" title="Click to filter Paid (Success) orders">
                                        <div class="kit-kpi-icon success">
                                            <i class="fa-solid fa-circle-check"></i>
                                        </div>
                                        <div class="kit-kpi-info">
                                            <div class="kit-kpi-value">{{ number_format($stats['successful_orders'] ?? 0) }}</div>
                                            <div class="kit-kpi-label">Paid / Successful</div>
                                        </div>
                                    </div>

                                    {{-- Failed or Pending Orders --}}
                                    <div class="kit-kpi-card {{ in_array(request('status'), ['1', '2']) ? 'active-kpi-card' : '' }}" data-status-filter="1" title="Click to filter Failed / Pending orders">
                                        <div class="kit-kpi-icon pending">
                                            <i class="fa-solid fa-triangle-exclamation"></i>
                                        </div>
                                        <div class="kit-kpi-info">
                                            <div class="kit-kpi-value">{{ number_format(($stats['failed_orders'] ?? 0) + ($stats['pending_orders'] ?? 0)) }}</div>
                                            <div class="kit-kpi-label">Failed / Pending</div>
                                        </div>
                                    </div>
                                </div>

                                @php
                                    $filterStatusOptions = [
                                        ['value' => '0', 'label' => 'Success (Paid)'],
                                        ['value' => '1', 'label' => 'Failed'],
                                        ['value' => '2', 'label' => 'Pending / Unpaid'],
                                    ];

                                    $statusMap = [
                                        0 => ['text' => 'Success', 'class' => 'common-badge-success', 'icon' => 'fa-solid fa-circle-check'],
                                        1 => ['text' => 'Failed',  'class' => 'common-badge-danger',  'icon' => 'fa-regular fa-circle-xmark'],
                                        2 => ['text' => 'Pending', 'class' => 'common-badge-warning', 'icon' => 'fa-regular fa-clock'],
                                    ];

                                    $rawItems = is_object($orders) && method_exists($orders, 'items')
                                        ? $orders->items()
                                        : $orders;

                                    $formattedOrders = collect($rawItems)->map(function ($ord) {
                                        // Customer HTML with avatar and contact info
                                        $firstName = data_get($ord, 'pcd_first_name', '');
                                        $lastName  = data_get($ord, 'pcd_last_name', '');
                                        $conName   = data_get($ord, 'consumer_name', '');
                                        $custName  = trim($firstName . ' ' . $lastName) ?: ($conName ?: 'Guest User');

                                        $custEmail = data_get($ord, 'pcd_email') ?: (data_get($ord, 'consumer_email') ?: '');
                                        $custPhone = data_get($ord, 'pcd_phone_no') ?: (data_get($ord, 'consumer_phone_no') ?: '');
                                        $initial   = strtoupper(substr($custName, 0, 1) ?: 'C');

                                        $customerHtml = '<div class="review-user-cell">'
                                                      . '<div class="review-avatar" style="background: linear-gradient(135deg, #4f46e5, #06b6d4);">' . e($initial) . '</div>'
                                                      . '<div class="review-user-meta">'
                                                      . '<span class="review-user-name font-weight-700">' . e($custName) . '</span>';
                                        if (!empty($custEmail)) {
                                            $customerHtml .= '<span class="review-user-email">' . e($custEmail) . '</span>';
                                        }
                                        if (!empty($custPhone)) {
                                            $customerHtml .= '<span style="font-size: 0.74rem; color: #64748b;"><i class="fa-solid fa-phone mr-1" style="font-size: 0.68rem;"></i>' . e($custPhone) . '</span>';
                                        }
                                        $customerHtml .= '</div></div>';

                                        // Order & Transaction Identifiers
                                        $pkCheckoutId = data_get($ord, 'pk_checkout_id');
                                        $rzpOrderId   = data_get($ord, 'prodKitPurchase_order_id');
                                        $rzpTransId   = data_get($ord, 'prodKitPurchase_transaction_id');

                                        $orderRef = $rzpOrderId ?: ('#' . $pkCheckoutId);
                                        $transRef = $rzpTransId ?: 'Pending Gateway';

                                        $idsHtml = '<div class="order-id-group">'
                                                 . '<div class="order-code-badge order-id" title="Checkout Order ID">'
                                                 . '<i class="fa-solid fa-boxes-stacked text-muted" style="font-size: 0.7rem;"></i> ' . e($orderRef)
                                                 . '<button type="button" class="copy-id-btn ml-1 copyIdBtn" data-clipboard-text="' . e($orderRef) . '" title="Copy Order ID"><i class="fa-regular fa-copy"></i></button>'
                                                 . '</div>'
                                                 . '<div class="order-code-badge payment-id" title="Razorpay Payment ID">'
                                                 . '<i class="fa-solid fa-credit-card" style="font-size: 0.7rem;"></i> ' . e($transRef)
                                                 . ($rzpTransId ? '<button type="button" class="copy-id-btn ml-1 copyIdBtn" data-clipboard-text="' . e($transRef) . '" title="Copy Payment ID"><i class="fa-regular fa-copy"></i></button>' : '')
                                                 . '</div>'
                                                 . '</div>';

                                        // Kit Items Purchased
                                        $productDetailsRaw = data_get($ord, 'pcd_product_details');
                                        $items = is_string($productDetailsRaw) ? json_decode($productDetailsRaw) : (is_array($productDetailsRaw) ? $productDetailsRaw : []);
                                        $itemCount = is_array($items) ? count($items) : 0;
                                        $itemSummary = '';
                                        if (is_array($items) && !empty($items)) {
                                            $firstItem = $items[0];
                                            $firstTitle = data_get($firstItem, 'productKit_Name', 'Hardware Kit');
                                            $firstQty   = data_get($firstItem, 'cartProductQuantity', 1);
                                            $itemSummary = e(\Illuminate\Support\Str::limit($firstTitle, 28)) . ' (x' . $firstQty . ')';
                                            if ($itemCount > 1) {
                                                $itemSummary .= ' <span class="badge badge-secondary" style="font-size: 0.7rem;">+' . ($itemCount - 1) . ' more</span>';
                                            }
                                        } else {
                                            $itemSummary = 'Product Kit';
                                        }

                                        $kitsHtml = '<div class="order-course-group">'
                                                  . '<span class="order-type-pill" style="background: #eef2ff; color: #4338ca; border-color: #c7d2fe;"><i class="fa-solid fa-box-open mr-1"></i>' . $itemCount . ' ' . ($itemCount === 1 ? 'Kit' : 'Kits') . '</span>'
                                                  . '<span class="order-course-title mt-1" style="font-size: 0.84rem; color: #1e293b;">' . $itemSummary . '</span>'
                                                  . '</div>';

                                        // Shipping Location
                                        $city    = data_get($ord, 'pcd_city', '');
                                        $state   = data_get($ord, 'pcd_state', '');
                                        $country = data_get($ord, 'pcd_country', 'India');
                                        $zipCode = data_get($ord, 'pcd_zip_code', '');

                                        $location = trim(($city ?: '') . ($state ? ', ' . $state : ''));
                                        $zipStr = $zipCode ? ' (' . $zipCode . ')' : '';
                                        $shippingHtml = '<div style="font-size: 0.82rem; line-height: 1.4;">'
                                                      . '<span style="font-weight: 600; color: #1e293b;"><i class="fa-solid fa-location-dot text-danger mr-1" style="font-size: 0.74rem;"></i>' . e($location ?: 'India') . '</span>'
                                                      . '<div style="color: #64748b; font-size: 0.74rem;">' . e($country ?: 'India') . e($zipStr) . '</div>'
                                                      . '</div>';

                                        // Amount HTML
                                        $finalPrice = (float) data_get($ord, 'pcd_final_order_price', 0);
                                        $couponName = data_get($ord, 'pcd_coupon_name');
                                        $couponAmt  = data_get($ord, 'pcd_coupon_discount_amt');

                                        $amountHtml = '<div class="order-amount-group">'
                                                    . '<span class="order-amount-value" style="font-size: 0.96rem; font-weight: 800; color: #0f172a;">₹' . number_format($finalPrice, 2) . '</span>';
                                        if (!empty($couponName)) {
                                            $amountHtml .= '<span class="order-referral-badge" title="Coupon: ' . e($couponName) . ' (-₹' . $couponAmt . ')"><i class="fa-solid fa-ticket mr-1"></i>' . e($couponName) . '</span>';
                                        }
                                        $amountHtml .= '</div>';

                                        // Date & Time HTML
                                        $createdAt = data_get($ord, 'pcd_createdAt');
                                        $dateFormatted = !empty($createdAt)
                                            ? date('d-M-Y, h:i A', (int) $createdAt)
                                            : 'N/A';

                                        $dateHtml = '<div style="display: flex; flex-direction: column; font-size: 0.82rem; line-height: 1.35;">'
                                                  . '<span style="font-weight: 600; color: #1e293b;">' . substr($dateFormatted, 0, 11) . '</span>'
                                                  . '<span style="color: #64748b; font-size: 0.74rem;">' . substr($dateFormatted, 13) . '</span>'
                                                  . '</div>';

                                        // Determine Payment Status
                                        $paymentStatus = data_get($ord, 'prodKitPurchase_payment_status');
                                        $orderStatus   = data_get($ord, 'pcd_order_status');
                                        $calcStatus = $paymentStatus !== null
                                            ? (int) $paymentStatus
                                            : ($orderStatus == 1 ? 1 : 2);

                                        return [
                                            'pk_checkout_id' => $pkCheckoutId,
                                            'ids_html'       => $idsHtml,
                                            'customer_html'  => $customerHtml,
                                            'kits_html'      => $kitsHtml,
                                            'shipping_html'  => $shippingHtml,
                                            'amount_html'    => $amountHtml,
                                            'date_html'      => $dateHtml,
                                            'status'         => $calcStatus,
                                        ];
                                    })->all();

                                    $headers = ['#', 'Order & Trans ID', 'Customer', 'Kit Items', 'Shipping', 'Amount', 'Date & Time', 'Status', 'Action'];
                                    $columns = [
                                        ['type' => 'serial'],
                                        ['type' => 'html', 'field' => 'ids_html'],
                                        ['type' => 'html', 'field' => 'customer_html'],
                                        ['type' => 'html', 'field' => 'kits_html'],
                                        ['type' => 'html', 'field' => 'shipping_html'],
                                        ['type' => 'html', 'field' => 'amount_html'],
                                        ['type' => 'html', 'field' => 'date_html'],
                                        ['type' => 'status', 'field' => 'status', 'status_map' => $statusMap],
                                        ['type' => 'actions', 'buttons' => [
                                            [
                                                'btn_type' => 'link',
                                                'href'     => route('admin.productKitOrdersListDetailsPanel', ['id' => '___pk_checkout_id___']),
                                                'class'    => 'action-btn-edit',
                                                'icon'     => 'fa-solid fa-eye',
                                                'title'    => 'View Full Order Details & Invoice',
                                            ],
                                        ]],
                                    ];

                                    $paginatedOrders = is_object($orders) && method_exists($orders, 'setCollection')
                                        ? $orders->setCollection(collect($formattedOrders))
                                        : $formattedOrders;
                                @endphp

                                <x-admin-common-data-table
                                    id="productKitOrdersTable"
                                    :headers="$headers"
                                    :columns="$columns"
                                    :data="$paginatedOrders"
                                    :showFilters="true"
                                    :filterStatusOptions="$filterStatusOptions"
                                    tableId="productKitOrdersTable"
                                    tableClass="table table-hover table-striped table-bordered"
                                    emptyMessage="No product kit checkout orders found."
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
            // One-click copy ID buttons
            $(document).on('click', '.copyIdBtn', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var text = $(this).attr('data-clipboard-text') || $(this).data('clipboard-text');
                if (text) {
                    navigator.clipboard.writeText(text).then(function() {
                        var $btn = $(e.target).closest('.copyIdBtn');
                        $btn.find('i').removeClass('fa-regular fa-copy').addClass('fa-solid fa-check text-success');
                        setTimeout(function() {
                            $btn.find('i').removeClass('fa-solid fa-check text-success').addClass('fa-regular fa-copy');
                        }, 1800);
                    });
                }
            });

            // Clickable KPI state cards to filter table
            $('.kit-kpi-card').on('click', function() {
                var statusVal = $(this).data('status-filter');
                var url = new URL(window.location.href);

                if (statusVal !== undefined && statusVal !== '') {
                    url.searchParams.set('status', statusVal);
                } else {
                    url.searchParams.delete('status');
                }
                url.searchParams.delete('page');

                window.location.href = url.toString();
            });
        });
    </script>
@endsection
