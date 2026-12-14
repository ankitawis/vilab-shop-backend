@extends('panels.adminPanel.panelLayout.adminPanelLayout')
@section('panel')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/panelFiles/common-data-table.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/panelFiles/admin-header-tab.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/panelFiles/enquiry-list.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/panelFiles/admin-home-design.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/panelFiles/admin-shop.css') }}?v={{ time() }}">

    @php
        $kitService = app(\App\Services\ProductKitService::class);
        $totalItemsCount = 0;
        $itemsSubtotal = 0;
        foreach ($items as $it) {
            $qty = (int) ($it->cartProductQuantity ?? 1);
            $offerPrice = (float) ($it->cartOfferPrice ?? 0);
            $totalItemsCount += $qty;
            $itemsSubtotal += ($offerPrice * $qty);
        }

        $shippingAmt = (float) ($order->pcd_shipping_amount ?? 0);
        $couponAmt = (float) ($order->pcd_coupon_discount_amt ?? 0);
        $finalPrice = (float) ($order->pcd_final_order_price ?? 0);

        // Status Map
        $payStatus = $order->prodKitPurchase_payment_status !== null
            ? (int) $order->prodKitPurchase_payment_status
            : ($order->pcd_order_status == 1 ? 1 : 2);

        $fullName = trim($order->pcd_first_name . ' ' . $order->pcd_last_name) ?: ($order->consumer_name ?: 'Guest User');
        $initial = strtoupper(substr($fullName, 0, 1) ?: 'C');
    @endphp

    <div class="app-main__inner">
        <div class="tab-content">
            <div class="tab-pane tabs-animation fade show active" role="tabpanel">
                <div class="row">
                    <div class="col-md-12">
                        <div class="main-card mb-3 card">

                            {{-- Premium Header --}}
                            <div class="premium-card-header">
                                <div class="premium-header-title-area">
                                    <div class="premium-header-icon-wrapper" style="background: linear-gradient(135deg, #4f46e5, #06b6d4);">
                                        <i class="fa-solid fa-receipt"></i>
                                    </div>
                                    <div class="premium-header-text-group">
                                        <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                                            <h4 class="premium-header-main-title mb-0">Order #{{ $order->pk_checkout_id }}</h4>
                                            @if($payStatus === 0)
                                                <span class="common-badge-success px-2 py-1" style="font-size: 0.76rem; border-radius: 9999px;">
                                                    <i class="fa-solid fa-circle-check mr-1"></i> Paid (Success)
                                                </span>
                                            @elseif($payStatus === 1)
                                                <span class="common-badge-danger px-2 py-1" style="font-size: 0.76rem; border-radius: 9999px;">
                                                    <i class="fa-solid fa-circle-xmark mr-1"></i> Payment Failed
                                                </span>
                                            @else
                                                <span class="common-badge-warning px-2 py-1" style="font-size: 0.76rem; border-radius: 9999px;">
                                                    <i class="fa-regular fa-clock mr-1"></i> Pending / Unpaid
                                                </span>
                                            @endif
                                        </div>
                                        <span class="premium-header-subtitle">
                                            Placed on {{ !empty($order->pcd_createdAt) ? date('d M, Y \a\t h:i A', (int) $order->pcd_createdAt) : 'N/A' }} &bull; Customer: {{ $fullName }} &bull; Amount: ₹{{ number_format($finalPrice, 2) }}
                                        </span>
                                    </div>
                                </div>
                                <ul class="nav premium-nav-tabs">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.productKitOrdersListPanel') }}" class="nav-link">
                                            <i class="fa-solid fa-table-list mr-1"></i> Orders List
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#" class="active nav-link">
                                            <i class="fa-solid fa-receipt mr-1"></i> Order #{{ $order->pk_checkout_id }} Details
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            <div class="card-body p-4">

                                {{-- Sub-Header Actions Bar --}}
                                <div class="d-flex justify-content-between align-items-center mb-4 pb-3" style="border-bottom: 1px solid #f1f5f9;">
                                    <a href="{{ route('admin.productKitOrdersListPanel') }}" class="btn btn-outline-secondary btn-sm btn-back-action" style="border-radius: 8px; font-weight: 600; padding: 6px 14px;">
                                        <i class="fa-solid fa-arrow-left mr-1"></i> Back to Orders List
                                    </a>
                                    <div class="d-flex align-items-center" style="gap: 10px;">
                                        <button type="button" onclick="window.print()" class="btn btn-outline-primary btn-sm btn-print-action" style="border-radius: 8px; font-weight: 600; padding: 6px 14px;">
                                            <i class="fa-solid fa-print mr-1"></i> Print Invoice
                                        </button>
                                    </div>
                                </div>

                                {{-- 4 Metric Highlight Cards --}}
                                <div class="order-kpi-bar">
                                    <div class="order-kpi-box">
                                        <div class="order-kpi-box-icon {{ $payStatus === 0 ? 'success' : ($payStatus === 1 ? 'warning' : 'indigo') }}">
                                            <i class="fa-solid {{ $payStatus === 0 ? 'fa-circle-check' : 'fa-credit-card' }}"></i>
                                        </div>
                                        <div>
                                            <div style="font-size: 1.15rem; font-weight: 800; color: #0f172a;">
                                                {{ $payStatus === 0 ? 'Payment Settled' : ($payStatus === 1 ? 'Payment Failed' : 'Pending Payment') }}
                                            </div>
                                            <div style="font-size: 0.78rem; font-weight: 600; color: #64748b; text-transform: uppercase;">
                                                {{ $order->prodKitPurchase_payment_gateway ? strtoupper($order->prodKitPurchase_payment_gateway) : 'RAZORPAY' }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="order-kpi-box">
                                        <div class="order-kpi-box-icon success">
                                            <i class="fa-solid fa-indian-rupee-sign"></i>
                                        </div>
                                        <div>
                                            <div style="font-size: 1.25rem; font-weight: 800; color: #0f172a;">
                                                ₹{{ number_format($finalPrice, 2) }}
                                            </div>
                                            <div style="font-size: 0.78rem; font-weight: 600; color: #64748b; text-transform: uppercase;">
                                                Net Total Paid
                                            </div>
                                        </div>
                                    </div>

                                    <div class="order-kpi-box">
                                        <div class="order-kpi-box-icon indigo">
                                            <i class="fa-solid fa-boxes-stacked"></i>
                                        </div>
                                        <div>
                                            <div style="font-size: 1.25rem; font-weight: 800; color: #0f172a;">
                                                {{ $totalItemsCount }} {{ $totalItemsCount === 1 ? 'Unit' : 'Units' }}
                                            </div>
                                            <div style="font-size: 0.78rem; font-weight: 600; color: #64748b; text-transform: uppercase;">
                                                {{ count($items) }} Product Kit(s)
                                            </div>
                                        </div>
                                    </div>

                                    <div class="order-kpi-box">
                                        <div class="order-kpi-box-icon primary">
                                            <i class="fa-solid fa-truck-fast"></i>
                                        </div>
                                        <div>
                                            <div style="font-size: 1.1rem; font-weight: 800; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 170px;">
                                                {{ $order->pcd_city ?: 'India' }}
                                            </div>
                                            <div style="font-size: 0.78rem; font-weight: 600; color: #64748b; text-transform: uppercase;">
                                                {{ $order->pcd_state ?: 'Destination' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- 2-Column Responsive Layout --}}
                                <div class="row">

                                    {{-- Left Column (8 cols): Purchased Items Table, Financial Breakdown, Notes --}}
                                    <div class="col-lg-8">

                                        {{-- Purchased Hardware Kits Card --}}
                                        <div class="order-card-panel">
                                            <div class="order-card-panel-header">
                                                <h5 class="order-card-panel-title">
                                                    <i class="fa-solid fa-box-open text-primary"></i>
                                                    Purchased Hardware Kits ({{ count($items) }})
                                                </h5>
                                                <span class="badge badge-light border text-muted" style="font-size: 0.8rem;">
                                                    {{ $totalItemsCount }} Total Quantity
                                                </span>
                                            </div>
                                            <div class="order-card-panel-body p-0">
                                                @if(count($items) > 0)
                                                    <div class="table-responsive">
                                                        <table class="table order-items-table">
                                                            <thead>
                                                                <tr>
                                                                    <th style="min-width: 240px;">Product Kit Details</th>
                                                                    <th class="text-right">Unit MRP</th>
                                                                    <th class="text-right">Offer Price</th>
                                                                    <th class="text-center">Qty</th>
                                                                    <th class="text-right">Line Total</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($items as $idx => $kit)
                                                                    @php
                                                                        $thumb = $kitService->extractKitThumbnail($kit->productKit_image ?? null);
                                                                        $kitName = $kit->productKit_Name ?? 'Hardware Product Kit';
                                                                        $sku = $kit->productKit_Sku ?? null;
                                                                        $qty = (int) ($kit->cartProductQuantity ?? 1);
                                                                        $mrp = (float) ($kit->cartOriginalPrice ?? 0);
                                                                        $price = (float) ($kit->cartOfferPrice ?? 0);
                                                                        $lineTotal = $price * $qty;
                                                                    @endphp
                                                                    <tr>
                                                                        <td>
                                                                            <div class="d-flex align-items-center" style="gap: 12px;">
                                                                                @if($thumb)
                                                                                    <img src="{{ $thumb }}" alt="{{ $kitName }}" class="kit-item-thumb" onerror="this.src='https://via.placeholder.com/60?text=Kit';">
                                                                                @else
                                                                                    <div class="kit-item-thumb d-flex align-items-center justify-content-center text-muted" style="font-size: 1.3rem;">
                                                                                        <i class="fa-solid fa-microchip"></i>
                                                                                    </div>
                                                                                @endif

                                                                                <div>
                                                                                    @if(!empty($kit->productKit_id))
                                                                                        <a href="{{ route('admin.productKits.edit', $kit->productKit_id) }}" class="kit-item-title" target="_blank" title="View/Edit Hardware Kit">
                                                                                            {{ $kitName }} <i class="fa-solid fa-arrow-up-right-from-square ml-1" style="font-size: 0.7rem; color: #94a3b8;"></i>
                                                                                        </a>
                                                                                    @else
                                                                                        <div class="kit-item-title">{{ $kitName }}</div>
                                                                                    @endif

                                                                                    @if($sku)
                                                                                        <div><span class="kit-item-sku">SKU: {{ $sku }}</span></div>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="text-right text-muted">
                                                                            @if($mrp > $price)
                                                                                <del>₹{{ number_format($mrp, 2) }}</del>
                                                                            @else
                                                                                ₹{{ number_format($mrp, 2) }}
                                                                            @endif
                                                                        </td>
                                                                        <td class="text-right font-weight-600 text-dark">
                                                                            ₹{{ number_format($price, 2) }}
                                                                        </td>
                                                                        <td class="text-center font-weight-700">
                                                                            <span class="badge badge-light border px-2 py-1">x{{ $qty }}</span>
                                                                        </td>
                                                                        <td class="text-right font-weight-800 text-dark" style="font-size: 0.98rem;">
                                                                            ₹{{ number_format($lineTotal, 2) }}
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @else
                                                    <div class="text-center py-4 text-muted">
                                                        <i class="fa-solid fa-box-open fa-2x mb-2 text-muted"></i>
                                                        <p class="mb-0">No item details stored for this order record.</p>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        {{-- Invoice & Financial Summary Card --}}
                                        <div class="order-card-panel">
                                            <div class="order-card-panel-header">
                                                <h5 class="order-card-panel-title">
                                                    <i class="fa-solid fa-file-invoice-dollar text-primary"></i>
                                                    Financial Invoice Summary
                                                </h5>
                                                <span class="badge badge-light border text-muted">INR (₹)</span>
                                            </div>
                                            <div class="order-card-panel-body">
                                                <div class="invoice-line-row">
                                                    <span>Items Subtotal ({{ $totalItemsCount }} {{ $totalItemsCount === 1 ? 'unit' : 'units' }})</span>
                                                    <span class="font-weight-600 text-dark">₹{{ number_format($itemsSubtotal, 2) }}</span>
                                                </div>

                                                <div class="invoice-line-row">
                                                    <span>
                                                        Shipping & Fulfillment Fee
                                                        @if(!empty($order->pcd_shipping_type))
                                                            <small class="text-muted ml-1">({{ $order->pcd_shipping_type }})</small>
                                                        @endif
                                                    </span>
                                                    <span class="font-weight-600 {{ $shippingAmt > 0 ? 'text-dark' : 'text-success' }}">
                                                        {{ $shippingAmt > 0 ? '₹' . number_format($shippingAmt, 2) : 'FREE' }}
                                                    </span>
                                                </div>

                                                @if(!empty($order->pcd_coupon_name) || $couponAmt > 0)
                                                    <div class="invoice-line-row text-success">
                                                        <span>
                                                            <i class="fa-solid fa-ticket mr-1"></i>
                                                            Discount Coupon (<strong class="font-mono">{{ $order->pcd_coupon_name ?: 'Promo' }}</strong>)
                                                        </span>
                                                        <span class="font-weight-700">-₹{{ number_format($couponAmt, 2) }}</span>
                                                    </div>
                                                @endif

                                                <div class="invoice-line-row total-line">
                                                    <span>Total Amount Paid</span>
                                                    <span style="color: #2563eb;">₹{{ number_format($finalPrice, 2) }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Customer Order Notes Card --}}
                                        <div class="order-card-panel">
                                            <div class="order-card-panel-header">
                                                <h5 class="order-card-panel-title">
                                                    <i class="fa-solid fa-comment-dots text-primary"></i>
                                                    Customer Order Notes
                                                </h5>
                                            </div>
                                            <div class="order-card-panel-body">
                                                @if(!empty($order->pcd_order_notes))
                                                    <div class="p-3 bg-light rounded border text-dark" style="font-size: 0.9rem; line-height: 1.5;">
                                                        {{ $order->pcd_order_notes }}
                                                    </div>
                                                @else
                                                    <p class="text-muted mb-0" style="font-size: 0.88rem; font-style: italic;">
                                                        <i class="fa-solid fa-circle-info mr-1 text-muted"></i> No specific delivery instructions or notes provided by the customer at checkout.
                                                    </p>
                                                @endif
                                            </div>
                                        </div>

                                    </div>

                                    {{-- Right Column (4 cols): Customer Profile, Shipping Address, Razorpay Audit --}}
                                    <div class="col-lg-4">

                                        {{-- Customer Profile Card --}}
                                        <div class="order-card-panel">
                                            <div class="order-card-panel-header">
                                                <h5 class="order-card-panel-title">
                                                    <i class="fa-solid fa-user text-primary"></i>
                                                    Customer Profile
                                                </h5>
                                            </div>
                                            <div class="order-card-panel-body">
                                                <div class="d-flex align-items-center mb-3" style="gap: 12px;">
                                                    <div class="review-avatar" style="background: linear-gradient(135deg, #4f46e5, #06b6d4); width: 48px; height: 48px; font-size: 1.2rem;">
                                                        {{ $initial }}
                                                    </div>
                                                    <div style="min-width: 0;">
                                                        <h6 class="font-weight-bold mb-0 text-dark" style="font-size: 0.98rem;">{{ $fullName }}</h6>
                                                        @if(!empty($order->pcd_user_id))
                                                            <small class="badge badge-light border text-muted">Customer ID: #{{ $order->pcd_user_id }}</small>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="audit-info-group">
                                                    <div class="audit-info-label">Email Address</div>
                                                    <div class="audit-info-val">
                                                        <i class="fa-regular fa-envelope text-muted"></i>
                                                        <a href="mailto:{{ $order->pcd_email }}" class="text-dark">{{ $order->pcd_email ?: 'N/A' }}</a>
                                                    </div>
                                                </div>

                                                <div class="audit-info-group mb-0">
                                                    <div class="audit-info-label">Phone Number</div>
                                                    <div class="audit-info-val">
                                                        <i class="fa-solid fa-phone text-muted"></i>
                                                        <a href="tel:{{ $order->pcd_phone_no }}" class="text-dark">{{ $order->pcd_phone_no ?: 'N/A' }}</a>
                                                        @if($order->pcd_phone_no)
                                                            <button type="button" class="copy-pill-btn ml-1 copyIdBtn" data-clipboard-text="{{ $order->pcd_phone_no }}" title="Copy Phone">
                                                                <i class="fa-regular fa-copy"></i>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Shipping Address Card --}}
                                        <div class="order-card-panel">
                                            <div class="order-card-panel-header">
                                                <h5 class="order-card-panel-title">
                                                    <i class="fa-solid fa-location-dot text-danger"></i>
                                                    Delivery & Shipping Address
                                                </h5>
                                            </div>
                                            <div class="order-card-panel-body">
                                                <div class="font-weight-bold text-dark mb-1" style="font-size: 0.92rem;">
                                                    {{ $fullName }}
                                                </div>

                                                <div class="text-muted" style="font-size: 0.88rem; line-height: 1.5;">
                                                    @if(!empty($order->pcd_address_line1))
                                                        <div>{{ $order->pcd_address_line1 }}</div>
                                                    @endif
                                                    @if(!empty($order->pcd_address_line2))
                                                        <div>{{ $order->pcd_address_line2 }}</div>
                                                    @endif
                                                    <div>
                                                        {{ $order->pcd_city ?: '' }}{{ $order->pcd_state ? ', ' . $order->pcd_state : '' }}
                                                        @if(!empty($order->pcd_zip_code))
                                                            - <strong>{{ $order->pcd_zip_code }}</strong>
                                                        @endif
                                                    </div>
                                                    <div class="font-weight-600 text-dark mt-1">
                                                        {{ $order->pcd_country ?: 'India' }}
                                                    </div>
                                                </div>

                                                @if(!empty($order->pcd_phone_no))
                                                    <div class="mt-3 pt-2 border-top text-muted" style="font-size: 0.84rem;">
                                                        <i class="fa-solid fa-phone mr-1"></i> Contact: <strong class="text-dark">{{ $order->pcd_phone_no }}</strong>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        {{-- Razorpay Gateway & Transaction Audit Card --}}
                                        <div class="order-card-panel">
                                            <div class="order-card-panel-header">
                                                <h5 class="order-card-panel-title">
                                                    <i class="fa-solid fa-shield-halved text-primary"></i>
                                                    Payment Gateway Audit
                                                </h5>
                                                <span class="badge badge-light border text-primary font-weight-700" style="text-transform: uppercase;">
                                                    {{ $order->prodKitPurchase_payment_gateway ?: 'Razorpay' }}
                                                </span>
                                            </div>
                                            <div class="order-card-panel-body">
                                                {{-- Razorpay Order ID --}}
                                                <div class="audit-info-group">
                                                    <div class="audit-info-label">Razorpay Order ID</div>
                                                    <div class="audit-info-val">
                                                        <span class="text-dark font-mono">{{ $order->prodKitPurchase_order_id ?: 'N/A' }}</span>
                                                        @if(!empty($order->prodKitPurchase_order_id))
                                                            <button type="button" class="copy-pill-btn copyIdBtn" data-clipboard-text="{{ $order->prodKitPurchase_order_id }}" title="Copy Razorpay Order ID">
                                                                <i class="fa-regular fa-copy"></i>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </div>

                                                {{-- Razorpay Transaction / Payment ID --}}
                                                <div class="audit-info-group">
                                                    <div class="audit-info-label">Payment Transaction ID</div>
                                                    <div class="audit-info-val">
                                                        <span class="text-dark font-mono">{{ $order->prodKitPurchase_transaction_id ?: 'Pending Gateway' }}</span>
                                                        @if(!empty($order->prodKitPurchase_transaction_id))
                                                            <button type="button" class="copy-pill-btn copyIdBtn" data-clipboard-text="{{ $order->prodKitPurchase_transaction_id }}" title="Copy Transaction ID">
                                                                <i class="fa-regular fa-copy"></i>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </div>

                                                {{-- Gateway Status --}}
                                                <div class="audit-info-group">
                                                    <div class="audit-info-label">Payment Status</div>
                                                    <div>
                                                        @if($payStatus === 0)
                                                            <span class="common-badge-success" style="font-size: 0.78rem;">
                                                                <i class="fa-solid fa-circle-check mr-1"></i> Success (Capture Verified)
                                                            </span>
                                                        @elseif($payStatus === 1)
                                                            <span class="common-badge-danger" style="font-size: 0.78rem;">
                                                                <i class="fa-solid fa-circle-xmark mr-1"></i> Failed
                                                            </span>
                                                        @else
                                                            <span class="common-badge-warning" style="font-size: 0.78rem;">
                                                                <i class="fa-regular fa-clock mr-1"></i> Pending Payment
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>

                                                {{-- Payment Created At --}}
                                                <div class="audit-info-group mb-0">
                                                    <div class="audit-info-label">Transaction Timestamp</div>
                                                    <div class="audit-info-val text-muted" style="font-size: 0.82rem;">
                                                        <i class="fa-regular fa-clock"></i>
                                                        {{ !empty($order->prodKitPurchase_payment_createdAt) ? date('d-M-Y, h:i:s A', (int) $order->prodKitPurchase_payment_createdAt) : 'N/A' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // One-click copy helper
            $(document).on('click', '.copyIdBtn', function(e) {
                e.preventDefault();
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
        });
    </script>
@endsection
