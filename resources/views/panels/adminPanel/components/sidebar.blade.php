<style>
    .leftIconStyle {
        font-size: 20px !important;
    }
    .rightIconStyle {
        font-size: 12px !important;
    }
    .mm-active > a {
        background-color: #f8f9fa;
        font-weight: bold;
    }
    .mm-active > ul {
        display: block;
    }
    .app-sidebar__inner {
        overflow-y: auto !important;
        max-height: 90vh !important;
    }
    .vertical-nav-menu svg.metismenu-icon {
        width: 19px !important;
        height: 19px !important;
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        margin-top: 0 !important;
        opacity: .75;
        stroke: currentColor;
        stroke-width: 1.85px;
    }
</style>

<div class="app-sidebar__inner">
    <ul class="vertical-nav-menu">
        <li class="app-sidebar__heading">Overview</li>
        <li>
            <a href="{{ route('admin.dashboardPanel') }}"
               class="{{ request()->routeIs('admin.dashboardPanel') ? 'mm-active' : '' }}">
                <i data-lucide="layout-dashboard" class="metismenu-icon leftIconStyle"></i>Dashboard
            </a>
        </li>

        <li class="app-sidebar__heading">ViLab Shop Catalog</li>
        <li>
            <a href="{{ route('admin.productKitsPanel') }}"
               class="{{ request()->routeIs(['admin.productKitsPanel', 'admin.productKits.create', 'admin.productKits.edit']) ? 'mm-active' : '' }}">
                <i data-lucide="cpu" class="metismenu-icon leftIconStyle"></i>Product Kits
            </a>
        </li>
        <li>
            <a href="{{ route('admin.productKitFaqsPanel') }}"
               class="{{ request()->routeIs(['admin.productKitFaqsPanel', 'admin.productKitFaqs.create', 'admin.productKitFaqs.edit']) ? 'mm-active' : '' }}">
                <i data-lucide="help-circle" class="metismenu-icon leftIconStyle"></i>Kit FAQs
            </a>
        </li>
        <li>
            <a href="{{ route('admin.productKitCouponsPanel') }}"
               class="{{ request()->routeIs(['admin.productKitCouponsPanel', 'admin.productKitCoupons.create', 'admin.productKitCoupons.edit']) ? 'mm-active' : '' }}">
                <i data-lucide="ticket-percent" class="metismenu-icon leftIconStyle"></i>Shop Coupons
            </a>
        </li>

        <li class="app-sidebar__heading">Orders & Engagement</li>
        <li>
            <a href="{{ route('admin.productKitOrdersListPanel') }}"
               class="{{ request()->routeIs(['admin.productKitOrdersListPanel', 'admin.productKitOrdersListDetailsPanel']) ? 'mm-active' : '' }}">
                <i data-lucide="package-check" class="metismenu-icon leftIconStyle"></i>Kit Orders
            </a>
        </li>
        <li>
            <a href="{{ route('admin.productKitPurchaseTransactionsPanel') }}"
               class="{{ request()->routeIs('admin.productKitPurchaseTransactionsPanel') ? 'mm-active' : '' }}">
                <i data-lucide="credit-card" class="metismenu-icon leftIconStyle"></i>Transactions
            </a>
        </li>
        <li>
            <a href="{{ route('admin.productKitReviewsPanel') }}"
               class="{{ request()->routeIs('admin.productKitReviewsPanel') ? 'mm-active' : '' }}">
                <i data-lucide="star" class="metismenu-icon leftIconStyle"></i>Kit Reviews
            </a>
        </li>
        <li>
            <a href="{{ route('admin.productKitEnquiriesPanel') }}"
               class="{{ request()->routeIs('admin.productKitEnquiriesPanel') ? 'mm-active' : '' }}">
                <i data-lucide="message-square" class="metismenu-icon leftIconStyle"></i>Kit Enquiries
            </a>
        </li>
    </ul>
</div>
