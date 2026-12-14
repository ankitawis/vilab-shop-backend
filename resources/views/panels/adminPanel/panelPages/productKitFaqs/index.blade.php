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
                                        <i class="fa-solid fa-circle-question"></i>
                                    </div>
                                    <div class="premium-header-text-group">
                                        <h4 class="premium-header-main-title">Product Kit FAQs</h4>
                                        <span class="premium-header-subtitle">Manage frequently asked questions, product guidelines, and answers for hardware kits</span>
                                    </div>
                                </div>
                                <ul class="nav premium-nav-tabs">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.productKitsPanel') }}" class="nav-link">
                                            <i class="fa-solid fa-boxes-stacked mr-1"></i> Products
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.productKitFaqsPanel') }}" class="active nav-link list">
                                            <i class="fa-solid fa-table-list mr-1"></i> FAQs List
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.productKitFaqs.create') }}" class="nav-link add">
                                            <i class="fa-solid fa-circle-plus mr-1"></i> Add FAQ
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

                                    $isTotalActive    = (!request()->has('status') || $currStatus === '' || $currStatus === 'all');
                                    $isActiveFaqs     = (request()->has('status') && $currStatus === '0');
                                    $isInactiveFaqs   = (request()->has('status') && $currStatus === '1');

                                    $urlAll      = route('admin.productKitFaqsPanel', request()->except(['page', 'status']));
                                    $urlActive   = route('admin.productKitFaqsPanel', array_merge(request()->except(['page']), ['status' => '0']));
                                    $urlInactive = route('admin.productKitFaqsPanel', array_merge(request()->except(['page']), ['status' => '1']));
                                @endphp

                                <!-- Top Executive Overview States / KPI Metrics (Clickable Filters) -->
                                <div class="review-kpi-grid mb-4">
                                    <!-- Total FAQs -->
                                    <a href="{{ $urlAll }}" 
                                       class="review-kpi-card state-filter-card kpi-variant-primary {{ $isTotalActive ? 'active' : '' }}" 
                                       data-filter-type="all" 
                                       data-filter-val="" 
                                       title="Click to view all FAQs">
                                        <div class="review-kpi-icon primary">
                                            <i class="fa-solid fa-circle-question"></i>
                                        </div>
                                        <div class="review-kpi-info">
                                            <div class="review-kpi-value" id="kpiTotalCount">{{ number_format($stats['total'] ?? 0) }}</div>
                                            <div class="review-kpi-label">Total FAQs</div>
                                        </div>
                                        <span class="kpi-active-pill"><i class="fa-solid fa-check"></i> All</span>
                                    </a>

                                    <!-- Active FAQs -->
                                    <a href="{{ $urlActive }}" 
                                       class="review-kpi-card state-filter-card kpi-variant-success {{ $isActiveFaqs ? 'active' : '' }}" 
                                       data-filter-type="status" 
                                       data-filter-val="0" 
                                       title="Click to filter active FAQs">
                                        <div class="review-kpi-icon success">
                                            <i class="fa-solid fa-circle-check"></i>
                                        </div>
                                        <div class="review-kpi-info">
                                            <div class="review-kpi-value" id="kpiActiveCount">{{ number_format($stats['active'] ?? 0) }}</div>
                                            <div class="review-kpi-label">Active FAQs</div>
                                        </div>
                                        <span class="kpi-active-pill"><i class="fa-solid fa-check"></i> Filtered</span>
                                    </a>

                                    <!-- Inactive FAQs -->
                                    <a href="{{ $urlInactive }}" 
                                       class="review-kpi-card state-filter-card kpi-variant-danger {{ $isInactiveFaqs ? 'active' : '' }}" 
                                       data-filter-type="status" 
                                       data-filter-val="1" 
                                       title="Click to filter inactive FAQs">
                                        <div class="review-kpi-icon danger">
                                            <i class="fa-regular fa-circle-xmark"></i>
                                        </div>
                                        <div class="review-kpi-info">
                                            <div class="review-kpi-value" id="kpiInactiveCount">{{ number_format($stats['inactive'] ?? 0) }}</div>
                                            <div class="review-kpi-label">Inactive FAQs</div>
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
                                            'value' => $k->productKit_id,
                                            'label' => $k->productKit_Name . ($k->productKit_Sku ? ' (' . $k->productKit_Sku . ')' : ''),
                                        ];
                                    })->all();

                                    $statusMap = [
                                        0 => ['text' => 'Active',   'class' => 'common-badge-success faq-status-badge', 'icon' => 'fa-solid fa-circle-check'],
                                        1 => ['text' => 'Inactive', 'class' => 'common-badge-danger faq-status-badge',  'icon' => 'fa-regular fa-circle-xmark'],
                                    ];

                                    $rawItems = is_object($faqs) && method_exists($faqs, 'items')
                                        ? $faqs->items()
                                        : $faqs;

                                    $formattedFaqs = collect($rawItems)->map(function ($faq) {
                                        $kitName = $faq->productKit ? e($faq->productKit->productKit_Name) : 'General Hardware';
                                        $kitSku  = $faq->productKit && !empty($faq->productKit->productKit_Sku) ? e($faq->productKit->productKit_Sku) : '';
                                        $editKitUrl = $faq->productKit ? route('admin.productKits.edit', $faq->productKit->productKit_id) : '#';

                                        // Product Kit Cell
                                        $kitHtml = '<div class="product-info-col" style="min-width: 170px;">'
                                            . '<a href="' . $editKitUrl . '" class="product-name-link font-weight-bold" title="' . $kitName . '">' . $kitName . '</a>';
                                        if ($kitSku) {
                                            $kitHtml .= '<span class="product-sku-badge mt-1" style="font-size: 0.72rem; padding: 2px 7px;"><i class="fa-solid fa-barcode"></i> ' . $kitSku . '</span>';
                                        }
                                        $kitHtml .= '</div>';

                                        // Question & Answer Cell
                                        $questionText = e($faq->prodKit_faqs_ques);
                                        $answerText   = e($faq->prodKit_faqs_answer);
                                        $qaHtml = '<div class="faq-cell" style="max-width: 480px; min-width: 250px;">'
                                            . '<div class="faq-question font-weight-bold text-dark mb-1" style="font-size: 0.88rem; line-height: 1.35;">'
                                                . '<i class="fa-solid fa-circle-question mr-1 text-primary" style="font-size: 0.82rem;"></i> ' . $questionText
                                            . '</div>'
                                            . '<div class="faq-answer text-muted" style="font-size: 0.82rem; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;" title="' . $answerText . '">'
                                                . $answerText
                                            . '</div>'
                                            . '</div>';

                                        return [
                                            'prodKit_faqs_id'        => $faq->prodKit_faqs_id,
                                            'kit_html'               => $kitHtml,
                                            'qa_html'                => $qaHtml,
                                            'prodKit_faqs_createdAt' => $faq->prodKit_faqs_createdAt,
                                            'prodKit_faqs_status'    => (int) $faq->prodKit_faqs_status,
                                        ];
                                    })->all();

                                    $paginatedFaqs = is_object($faqs) && method_exists($faqs, 'setCollection')
                                        ? $faqs->setCollection(collect($formattedFaqs))
                                        : $formattedFaqs;

                                    $headers = ['#', 'Product Kit', 'Question & Answer', 'Created Date', 'Status', 'Actions'];
                                    $columns = [
                                        ['type' => 'serial'],
                                        ['type' => 'html',   'field' => 'kit_html'],
                                        ['type' => 'html',   'field' => 'qa_html'],
                                        ['type' => 'date',   'field' => 'prodKit_faqs_createdAt', 'is_timestamp' => true, 'format' => 'd M Y'],
                                        ['type' => 'status', 'field' => 'prodKit_faqs_status', 'status_map' => $statusMap],
                                        ['type' => 'actions', 'buttons' => [
                                            [
                                                'btn_type' => 'link',
                                                'class'    => 'action-btn-edit',
                                                'icon'     => 'fa-regular fa-pen-to-square',
                                                'title'    => 'Edit FAQ',
                                                'href'     => str_replace('PLACEHOLDER', '{prodKit_faqs_id}', route('admin.productKitFaqs.edit', ['id' => 'PLACEHOLDER'])),
                                            ],
                                            [
                                                'btn_type'   => 'button',
                                                'class'      => 'action-btn-status-active faqUpdateStatusBtn',
                                                'icon'       => 'fa-regular fa-circle-xmark',
                                                'title'      => 'Deactivate',
                                                'show_if'    => ['field' => 'prodKit_faqs_status', 'value' => 0],
                                                'attributes' => [
                                                    'data-faq-id'     => '{prodKit_faqs_id}',
                                                    'data-faq-status' => '1',
                                                ],
                                            ],
                                            [
                                                'btn_type'   => 'button',
                                                'class'      => 'action-btn-status-inactive faqUpdateStatusBtn',
                                                'icon'       => 'fa-regular fa-circle-check',
                                                'title'      => 'Activate',
                                                'show_if'    => ['field' => 'prodKit_faqs_status', 'value' => 1],
                                                'attributes' => [
                                                    'data-faq-id'     => '{prodKit_faqs_id}',
                                                    'data-faq-status' => '0',
                                                ],
                                            ],
                                            [
                                                'btn_type' => 'delete',
                                                'class'    => 'action-btn-delete',
                                                'icon'     => 'fa-regular fa-trash-can',
                                                'title'    => 'Delete FAQ',
                                                'action'   => str_replace('PLACEHOLDER', '{prodKit_faqs_id}', route('admin.productKitFaqs.destroy', ['id' => 'PLACEHOLDER'])),
                                                'method'   => 'DELETE',
                                                'confirm'  => 'Are you sure you want to permanently delete this FAQ?',
                                            ],
                                        ]],
                                    ];
                                @endphp

                                <x-admin-common-data-table
                                    id="productKitFaqsTable"
                                    :headers="$headers"
                                    :columns="$columns"
                                    :data="$paginatedFaqs"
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

            // ── KPI / State Cards Click-to-Filter ──────────────────────────────
            function syncKpiCardsFromUrl() {
                var urlParams = new URLSearchParams(window.location.search);
                var status = urlParams.get('status');

                $('.state-filter-card').removeClass('active');

                if (status === '0') {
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
                } else if (filterType === 'status') {
                    url.searchParams.set('status', filterVal);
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
                $('#statusFilter-productKitFaqsTable').val(statusVal);

                history.pushState(null, '', targetUrl);
                window.dispatchEvent(new Event('popstate'));

                setTimeout(function() {
                    if (!$('#loadingOverlay-productKitFaqsTable').hasClass('active') && window.location.href !== targetUrl) {
                        window.location.href = targetUrl;
                    }
                }, 450);
            });

            window.addEventListener('popstate', function() {
                syncKpiCardsFromUrl();
            });

            $(document).ajaxComplete(function(event, xhr, settings) {
                if (settings && settings.url && (settings.url.indexOf('faqs') !== -1 || settings.url.indexOf(window.location.pathname) !== -1)) {
                    syncKpiCardsFromUrl();
                }
            });

            // ── Status Update Toggle (AJAX) ────────────────────────────────────
            $(document).on('click', '.faqUpdateStatusBtn', function(e) {
                e.preventDefault();
                var $btn = $(this);
                var $tr = $btn.closest('tr');
                var $row = $tr.hasClass('child') ? $tr.prev('tr.parent') : $tr;
                var $context = $row.add($row.next('tr.child'));
                var faqId = $btn.attr('data-faq-id');
                var newStatus = parseInt($btn.attr('data-faq-status'), 10);

                $btn.prop('disabled', true).addClass('loading');

                $.ajax({
                    url: "{{ route('admin.updateProductKitFaqStatusPanel', ':faqId') }}".replace(':faqId', faqId),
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

                            var $badge = $context.find('.faq-status-badge');
                            if (newStatus === 1) {
                                // FAQ became Inactive
                                $badge.removeClass('common-badge-success').addClass('common-badge-danger')
                                      .html('<i class="fa-regular fa-circle-xmark mr-1"></i> Inactive');
                                $context.find('.action-btn-status-active').addClass('d-none').attr('style', 'display: none !important;');
                                $context.find('.action-btn-status-inactive').removeClass('d-none').removeAttr('style');
                            } else {
                                // FAQ became Active
                                $badge.removeClass('common-badge-danger').addClass('common-badge-success')
                                      .html('<i class="fa-solid fa-circle-check mr-1"></i> Active');
                                $context.find('.action-btn-status-inactive').addClass('d-none').attr('style', 'display: none !important;');
                                $context.find('.action-btn-status-active').removeClass('d-none').removeAttr('style');
                            }

                            if (typeof window.showToast === 'function') {
                                window.showToast(response.success || 'FAQ status updated successfully', 'success');
                            }
                        } else {
                            alert(response.error || 'Failed to update FAQ status.');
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

