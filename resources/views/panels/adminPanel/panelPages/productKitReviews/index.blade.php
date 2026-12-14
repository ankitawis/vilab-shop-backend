@extends('panels.adminPanel.panelLayout.adminPanelLayout')
@section('panel')
    <link rel="stylesheet" href="{{ asset('assets/panelFiles/admin-shop.css') }}">

    <div class="app-main__inner">
        <div class="main-card mb-3 card">
            <div class="premium-card-header">
                <div class="premium-header-title-area">
                    <div class="premium-header-icon-wrapper" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <div class="premium-header-text-group">
                        <h4 class="premium-header-main-title">Product Kit Customer Reviews</h4>
                        <span class="premium-header-subtitle">Approve or hide customer ratings submitted for STEM hardware kits</span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>ID</th>
                                <th>Product Kit</th>
                                <th>Customer</th>
                                <th>Rating</th>
                                <th>Review</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($reviews as $review)
                                <tr>
                                    <td>#{{ $review->pk_review_id }}</td>
                                    <td>{{ $review->productKit->productKit_Name ?? ('Kit #' . $review->pk_review_productKit_id) }}</td>
                                    <td>
                                        <div class="font-weight-bold">{{ $review->pk_review_name }}</div>
                                        <small class="text-muted">{{ $review->pk_review_email }}</small>
                                    </td>
                                    <td><span class="badge badge-warning">{{ $review->pk_review_rating }} ★</span></td>
                                    <td>
                                        <div class="font-weight-bold">{{ $review->pk_review_title }}</div>
                                        <small class="text-muted">{{ $review->pk_review_text }}</small>
                                    </td>
                                    <td>
                                        @if ((int) $review->pk_review_status === 0)
                                            <span class="badge badge-success">Visible</span>
                                        @else
                                            <span class="badge badge-secondary">Hidden</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.productKitReviews.toggle', $review->pk_review_id) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                                {{ (int) $review->pk_review_status === 0 ? 'Hide' : 'Publish' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted py-4">No reviews found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $reviews->links() }}</div>
            </div>
        </div>
    </div>
@endsection
