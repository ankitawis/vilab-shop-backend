@extends('panels.adminPanel.panelLayout.adminPanelLayout')
@section('panel')
    <link rel="stylesheet" href="{{ asset('assets/panelFiles/admin-shop.css') }}">

    <div class="app-main__inner">
        <div class="main-card mb-4 card">
            <div class="premium-card-header">
                <div class="premium-header-title-area">
                    <div class="premium-header-icon-wrapper" style="background: linear-gradient(135deg, #d62736, #ea580c);">
                        <i class="fa-solid fa-gauge-high"></i>
                    </div>
                    <div class="premium-header-text-group">
                        <h4 class="premium-header-main-title">ViLab Shop Dashboard</h4>
                        <span class="premium-header-subtitle">Hardware inventory, orders, coupons, reviews, and customer enquiries overview</span>
                    </div>
                </div>
                <div>
                    <a href="{{ route('admin.productKits.create') }}" class="btn btn-danger" style="border-radius: 8px; font-weight: 600;">
                        <i class="fa-solid fa-plus mr-1"></i> Add Product Kit
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="kit-order-kpi-grid mb-4">
                    <a href="{{ route('admin.productKitOrdersListPanel') }}" class="kit-kpi-card text-decoration-none">
                        <div class="kit-kpi-icon revenue"><i class="fa-solid fa-indian-rupee-sign"></i></div>
                        <div class="kit-kpi-info">
                            <div class="kit-kpi-value">₹{{ number_format($dashboard['revenue_total'] ?? 0, 2) }}</div>
                            <div class="kit-kpi-label">Gross Paid Revenue</div>
                        </div>
                    </a>
                    <a href="{{ route('admin.productKitOrdersListPanel') }}" class="kit-kpi-card text-decoration-none">
                        <div class="kit-kpi-icon orders"><i class="fa-solid fa-cart-shopping"></i></div>
                        <div class="kit-kpi-info">
                            <div class="kit-kpi-value">{{ number_format($dashboard['orders_total'] ?? 0) }}</div>
                            <div class="kit-kpi-label">Total Orders ({{ $dashboard['orders_paid'] ?? 0 }} Paid)</div>
                        </div>
                    </a>
                    <a href="{{ route('admin.productKitsPanel') }}" class="kit-kpi-card text-decoration-none">
                        <div class="kit-kpi-icon success"><i class="fa-solid fa-microchip"></i></div>
                        <div class="kit-kpi-info">
                            <div class="kit-kpi-value">{{ number_format($dashboard['kits_total'] ?? 0) }}</div>
                            <div class="kit-kpi-label">Product Kits ({{ $dashboard['kits_active'] ?? 0 }} Active)</div>
                        </div>
                    </a>
                    <a href="{{ route('admin.productKitCouponsPanel') }}" class="kit-kpi-card text-decoration-none">
                        <div class="kit-kpi-icon failed"><i class="fa-solid fa-ticket"></i></div>
                        <div class="kit-kpi-info">
                            <div class="kit-kpi-value">{{ number_format($dashboard['coupons_active'] ?? 0) }}</div>
                            <div class="kit-kpi-label">Active Coupons & {{ $dashboard['faqs_total'] ?? 0 }} FAQs</div>
                        </div>
                    </a>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="font-weight-bold text-dark mb-0">Recent Kit Orders</h5>
                    <a href="{{ route('admin.productKitOrdersListPanel') }}" class="btn btn-sm btn-outline-primary">View All Orders</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Coupon</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentOrders as $order)
                                @php
                                    $payStatus = $order->prodKitPurchase_payment_status !== null
                                        ? (int) $order->prodKitPurchase_payment_status
                                        : ($order->pcd_order_status == 1 ? 1 : 2);
                                @endphp
                                <tr>
                                    <td class="font-weight-bold">#{{ $order->pk_checkout_id }}</td>
                                    <td>
                                        <div class="font-weight-bold">{{ trim($order->pcd_first_name . ' ' . $order->pcd_last_name) }}</div>
                                        <small class="text-muted">{{ $order->pcd_email }}</small>
                                    </td>
                                    <td class="font-weight-bold">₹{{ number_format((float) $order->pcd_final_order_price, 2) }}</td>
                                    <td>{{ $order->pcd_coupon_name ?: '—' }}</td>
                                    <td>
                                        @if ($payStatus === 0)
                                            <span class="badge badge-success">Paid</span>
                                        @elseif ($payStatus === 1)
                                            <span class="badge badge-danger">Failed</span>
                                        @else
                                            <span class="badge badge-warning">Pending</span>
                                        @endif
                                    </td>
                                    <td>{{ !empty($order->pcd_createdAt) ? date('d M Y, h:i A', (int) $order->pcd_createdAt) : 'N/A' }}</td>
                                    <td>
                                        <a href="{{ route('admin.productKitOrdersListDetailsPanel', $order->pk_checkout_id) }}" class="btn btn-sm btn-outline-dark">
                                            Details
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">No orders found yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
