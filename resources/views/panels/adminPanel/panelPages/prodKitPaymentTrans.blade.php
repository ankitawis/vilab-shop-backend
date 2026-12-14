@extends('panels.adminPanel.panelLayout.adminPanelLayout')
@section('panel')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="app-main__inner">

        <div class="">
            <div class="tab-content">
                <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="main-card mb-3 card">
                                <div class="card-header-tab card-header">
                                    <div class="card-header-title">
                                        <i class="header-icon fa-solid fa-bars-staggered icon-gradient bg-love-kiss"> </i>
                                        Product Kits Purchase Transaction Details
                                    </div>
                                    <ul class="nav">
                                        <li class="nav-item"><a data-toggle="tab" href="#listTabs"
                                                class="active nav-link list"></a></li>
                                    </ul>
                                </div>
                                <div class="card-body">
                                    <div class="tab-content">

                                        <div class="tab-pane active" id="listTabs" role="tabpanel">
                                            <div class="main-card mb-3">
                                                <div class="">
                                                    <table style="width: 100%;" id="myDataTable"
                                                        class="table table-hover table-striped table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>S.No</th>
                                                                <th>ID</th>
                                                                <th>Product Detail</th>
                                                                <th>Consumer Detail</th>
                                                                <th>Order ID</th>
                                                                <th>Trans ID</th>
                                                                <th>AMount</th>
                                                                <th>Status</th>
                                                                <th>Date</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php $count = 1; ?>
                                                            @foreach ($ProdKitTransLists as $transList)
                                                                <tr>
                                                                    <td>{{ $count++ }}</td>
                                                                    <td>{{ $transList->prodKitPurchaseId }}</td>
                                                                    <td>{{ $transList->productKit_Name }}</td>
                                                                    <td>{{ $transList->consumer_name }}</td>
                                                                    <td>{{ $transList->prodKitPurchase_order_id }}</td>
                                                                    <td>{{ $transList->prodKitPurchase_transaction_id }}
                                                                    </td>
                                                                    <td>{{ $transList->prodKitPurchase_payment_amount }}
                                                                    </td>
                                                                    <td>{{ $transList->prodKitPurchase_payment_status }}
                                                                    </td>
                                                                    <td>{{ date('d-m-Y', $transList->prodKitPurchase_payment_createdAt) }}
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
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
@endsection
