<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductKit;
use App\Models\ProductKitCheckoutDetail;
use App\Models\ProductKitCoupon;
use App\Models\ProductKitEnquiry;
use App\Models\ProductKitFaq;
use App\Models\ProductKitReview;
use App\Services\ProductKitService;
use Illuminate\Http\Request;

class AdminShopDashboardController extends Controller
{
    public function __construct(protected ProductKitService $productKitService)
    {
    }

    public function index()
    {
        $kitStats   = $this->productKitService->getProductKitStats();
        $orderStats = $this->productKitService->getProductKitOrderStats();

        $dashboard = [
            'kits_total'      => $kitStats['total'],
            'kits_active'     => $kitStats['active'],
            'kits_out'        => $kitStats['out_of_stock'],
            'orders_total'    => $orderStats['total_orders'],
            'orders_paid'     => $orderStats['successful_orders'],
            'revenue_total'   => $orderStats['total_revenue'],
            'coupons_active'  => ProductKitCoupon::productKit()->where('pk_coupon_status', ProductKitCoupon::STATUS_ACTIVE)->count(),
            'faqs_total'      => ProductKitFaq::count(),
            'reviews_total'   => ProductKitReview::count(),
            'enquiries_total' => ProductKitEnquiry::count(),
        ];

        $recentOrders = $this->productKitService->getPaginatedProductKitOrders([], 8);

        return view('panels.adminPanel.panelPages.dashboard', compact('dashboard', 'recentOrders'));
    }

    public function reviews(Request $request)
    {
        $reviews = ProductKitReview::with('productKit')
            ->orderByDesc('pk_review_id')
            ->paginate(15);

        return view('panels.adminPanel.panelPages.productKitReviews.index', compact('reviews'));
    }

    public function toggleReviewStatus($id)
    {
        $review = ProductKitReview::findOrFail((int) $id);
        $review->pk_review_status = ((int) $review->pk_review_status === 0) ? 1 : 0;
        $review->save();

        return redirect()->back()->with('success', 'Review status updated.');
    }

    public function enquiries(Request $request)
    {
        $enquiries = ProductKitEnquiry::with('productKit')
            ->orderByDesc('pk_enquiry_id')
            ->paginate(15);

        return view('panels.adminPanel.panelPages.productKitEnquiries.index', compact('enquiries'));
    }

    public function answerEnquiry(Request $request, $id)
    {
        $request->validate(['pk_enquiry_answer' => 'required|string|min:2']);
        $enquiry = ProductKitEnquiry::findOrFail((int) $id);
        $enquiry->pk_enquiry_answer = trim($request->pk_enquiry_answer);
        $enquiry->pk_enquiry_status = 1;
        $enquiry->save();

        return redirect()->back()->with('success', 'Enquiry answer saved.');
    }
}
