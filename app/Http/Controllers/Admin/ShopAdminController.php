<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ProductKitFaqService;
use App\Services\ProductKitService;
use App\Services\ShopCouponService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ShopAdminController extends Controller
{
    public function __construct(
        protected ProductKitService $productKitService,
        protected ProductKitFaqService $faqService,
        protected ShopCouponService $couponService,
    ) {
    }

    public function adminProductKits(Request $request)
    {
        $filters = [
            'search'       => $request->input('search', ''),
            'category'     => $request->input('category', ''),
            'stock_status' => $request->input('stock_status', ''),
            'status'       => $request->input('status', ''),
        ];
        $perPage = (int) $request->input('per_page', 10);

        $productKits = $this->productKitService->getPaginatedProductKits($filters, $perPage);
        $categories  = $this->productKitService->getProductKitCategories();
        $stats       = $this->productKitService->getProductKitStats();

        return view('panels.adminPanel.panelPages.productKits.index', compact('productKits', 'categories', 'filters', 'stats'));
    }

    public function create()
    {
        $categories = $this->productKitService->getProductKitCategories();
        return view('panels.adminPanel.panelPages.productKits.create', compact('categories'));
    }

    public function adminAddProductKit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'productKit_Name'           => 'required|string|max:225',
            'productKit_Sku'            => 'required|string|max:100',
            'productKit_category'       => 'required|array|min:1',
            'productKit_mrp'            => 'required|numeric|min:0',
            'productKit_price'          => 'required|numeric|min:0',
            'productKit_image_alt'      => 'required|string|max:50',
            'productKit_skill_level'    => 'nullable|string',
            'productKitShipping_amount' => 'nullable|numeric|min:0',
            'productKit_stock_qty'      => 'nullable|integer|min:0',
            'productKit_Stock_Status'   => 'nullable|in:1,2',
            'productKit_Discount_Desc'  => 'nullable|string|max:225',
            'productKit_image'          => 'required|array|min:1',
            'productKit_image.*'        => 'file|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $this->productKitService->storeProductKit($request);
            return redirect()->route('admin.productKitsPanel')->with('success', 'Product Kit created successfully');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['general' => $e->getMessage()])->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $productKit = $this->productKitService->findProductKit((int) $id);
        $categories = $this->productKitService->getProductKitCategories();

        return view('panels.adminPanel.panelPages.productKits.edit', compact('productKit', 'categories'));
    }

    public function adminFetchProductKit($id)
    {
        try {
            $fetchKit = $this->productKitService->findProductKit((int) $id);
            return response()->json(['status' => 'success', 'data' => $fetchKit]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 404);
        }
    }

    public function adminUpdateProductKit($kitId, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'productKit_Name'           => 'required|string|max:225',
            'productKit_Sku'            => 'required|string|max:100',
            'productKit_category'       => 'required|array|min:1',
            'productKit_mrp'            => 'required|numeric|min:0',
            'productKit_price'          => 'required|numeric|min:0',
            'productKit_image_alt'      => 'required|string|max:50',
            'productKit_skill_level'    => 'nullable|string',
            'productKitShipping_amount' => 'nullable|numeric|min:0',
            'productKit_stock_qty'      => 'nullable|integer|min:0',
            'productKit_Stock_Status'   => 'nullable|in:1,2',
            'productKit_Discount_Desc'  => 'nullable|string|max:225',
            'productKit_image.*'        => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $this->productKitService->updateProductKit((int) $kitId, $request);
            return redirect()->route('admin.productKitsPanel')->with('success', 'Product Kit updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['general' => $e->getMessage()])->with('error', $e->getMessage());
        }
    }

    public function adminUpdateProductKitStatus($id, Request $request)
    {
        $productStatus = (int) $request->input('productStatus', 0);

        try {
            $updated = $this->productKitService->updateStatus((int) $id, $productStatus);

            if ($updated) {
                $stats = $this->productKitService->getProductKitStats();
                return response()->json([
                    'status'       => 201,
                    'success'      => 'Status Updated Successfully',
                    'total'        => $stats['total'],
                    'active'       => $stats['active'],
                    'inactive'     => $stats['inactive'],
                    'in_stock'     => $stats['in_stock'],
                    'out_of_stock' => $stats['out_of_stock'],
                ]);
            }

            return response()->json(['status' => 401, 'error' => 'Status Not Updated']);
        } catch (\Exception $e) {
            return response()->json(['status' => 401, 'error' => 'Exception occurred: ' . $e->getMessage()]);
        }
    }

    public function removeProductKitImage($id, Request $request)
    {
        $index = (int) $request->input('index', $request->input('imageIndex', -1));

        try {
            $res = $this->productKitService->removeImage((int) $id, $index);
            return response()->json($res);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $this->productKitService->deleteProductKit((int) $id);
            return redirect()->route('admin.productKitsPanel')->with('success', 'Product Kit deleted successfully');
        } catch (\Exception $e) {
            return redirect()->route('admin.productKitsPanel')->with('error', 'Error deleting product kit: ' . $e->getMessage());
        }
    }

    public function adminProductKitFaqs(Request $request)
    {
        $filters = [
            'search'     => $request->input('search', ''),
            'product_id' => $request->input('product_id', $request->input('course_id', '')),
            'status'     => $request->input('status', ''),
        ];
        $perPage = (int) $request->input('per_page', 10);

        $faqs        = $this->faqService->getPaginatedFaqs($filters, $perPage);
        $productKits = $this->faqService->getProductKitsList();
        $stats       = $this->faqService->getFaqStats();

        return view('panels.adminPanel.panelPages.productKitFaqs.index', compact('faqs', 'productKits', 'filters', 'stats'));
    }

    public function createFaq()
    {
        $productKits = $this->faqService->getProductKitsList();
        return view('panels.adminPanel.panelPages.productKitFaqs.create', compact('productKits'));
    }

    public function adminAddProductKitFaq(Request $request)
    {
        $rules = [
            'prodKit_faq_productKit_id' => 'required|exists:productKit,productKit_id',
        ];

        if ($request->has('prodKit_faqs_ques') && is_array($request->prodKit_faqs_ques)) {
            $rules['prodKit_faqs_ques']     = 'required|array|min:1';
            $rules['prodKit_faqs_ques.*']   = 'required|string|min:3';
            $rules['prodKit_faqs_answer']   = 'required|array|min:1';
            $rules['prodKit_faqs_answer.*'] = 'required|string|min:3';
        } else {
            $rules['prodKit_faqs_ques']   = 'required|string|min:3';
            $rules['prodKit_faqs_answer'] = 'required|string|min:3';
        }

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $this->faqService->storeFaqs($request->all());
            return redirect()->route('admin.productKitFaqsPanel')->with('success', 'FAQ(s) created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error creating FAQ: ' . $e->getMessage())->withInput();
        }
    }

    public function editFaq($id)
    {
        try {
            $faq         = $this->faqService->findFaq((int) $id);
            $productKits = $this->faqService->getProductKitsList();
            return view('panels.adminPanel.panelPages.productKitFaqs.edit', compact('faq', 'productKits'));
        } catch (\Exception $e) {
            return redirect()->route('admin.productKitFaqsPanel')->with('error', 'FAQ not found.');
        }
    }

    public function adminFetchProductKitFaq($id)
    {
        try {
            $faq = $this->faqService->findFaq((int) $id);
            return response()->json(['status' => 201, 'data' => $faq]);
        } catch (\Exception $e) {
            return response()->json(['status' => 404, 'message' => 'FAQ not found']);
        }
    }

    public function adminUpdateProductKitFaq($id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'prodKit_faq_productKit_id' => 'required|exists:productKit,productKit_id',
            'prodKit_faqs_ques'         => 'required|string|min:3',
            'prodKit_faqs_answer'       => 'required|string|min:3',
            'prodKit_faqs_status'       => 'nullable|in:0,1',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $this->faqService->updateFaq((int) $id, $request->all());
            return redirect()->route('admin.productKitFaqsPanel')->with('success', 'FAQ updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error updating FAQ: ' . $e->getMessage())->withInput();
        }
    }

    public function adminUpdateProductKitFaqStatus(Request $request, $id)
    {
        $status = $request->has('eventsStatus')
            ? (int) $request->input('eventsStatus')
            : (int) $request->input('productStatus', 0);

        try {
            $updated = $this->faqService->updateStatus((int) $id, $status);
            if ($updated) {
                $stats = $this->faqService->getFaqStats();
                return response()->json([
                    'status'   => 201,
                    'success'  => 'Status Updated Successfully',
                    'total'    => $stats['total'],
                    'active'   => $stats['active'],
                    'inactive' => $stats['inactive'],
                ]);
            }
            return response()->json(['status' => 401, 'error' => 'Status not updated']);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'error' => $e->getMessage()]);
        }
    }

    public function adminDeleteProductKitFaq($id)
    {
        try {
            $this->faqService->deleteFaq((int) $id);
            if (request()->ajax() || request()->wantsJson()) {
                $stats = $this->faqService->getFaqStats();
                return response()->json(['status' => 200, 'success' => 'FAQ deleted successfully', 'stats' => $stats]);
            }
            return redirect()->route('admin.productKitFaqsPanel')->with('success', 'FAQ deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.productKitFaqsPanel')->with('error', 'Error deleting FAQ: ' . $e->getMessage());
        }
    }

    public function adminProductKitOrdersList(Request $request)
    {
        $filters = [
            'search'     => $request->input('search', ''),
            'status'     => $request->input('status', ''),
            'start_date' => $request->input('start_date', ''),
            'end_date'   => $request->input('end_date', ''),
        ];
        $perPage = (int) $request->input('per_page', 10);

        $orders = $this->productKitService->getPaginatedProductKitOrders($filters, $perPage);
        $stats  = $this->productKitService->getProductKitOrderStats();

        return view('panels.adminPanel.panelPages.productKitOrders.index', compact('orders', 'stats', 'filters'));
    }

    public function adminProductKitOrdersListDetails($id)
    {
        $order = $this->productKitService->getProductKitOrderById((int) $id);
        if (! $order) {
            return redirect()->route('admin.productKitOrdersListPanel')->with('error', 'Product Kit Order not found.');
        }

        $items = $this->productKitService->parseKitItems($order->pcd_product_details);

        return view('panels.adminPanel.panelPages.productKitOrders.details', compact('order', 'items'));
    }

    public function exportOrdersCsv(Request $request)
    {
        $filters = [
            'search'     => $request->input('search', ''),
            'status'     => $request->input('status', ''),
            'start_date' => $request->input('start_date', ''),
            'end_date'   => $request->input('end_date', ''),
        ];

        $orders  = $this->productKitService->getPaginatedProductKitOrders($filters, 10000);
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="product_kit_orders_' . date('Y-m-d_His') . '.csv"',
        ];

        return response()->stream(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Order ID', 'Razorpay Order ID', 'Transaction ID', 'Customer Name', 'Customer Email',
                'Customer Phone', 'Shipping Address', 'City', 'State', 'ZIP Code', 'Country',
                'Product Kits Purchased', 'Total Items Qty', 'Coupon Code', 'Coupon Discount (INR)',
                'Shipping Fee (INR)', 'Final Amount Paid (INR)', 'Payment Status', 'Payment Gateway', 'Order Date & Time',
            ]);

            $statusTextMap = ['0' => 'Success (Paid)', '1' => 'Failed', '2' => 'Pending/Unpaid'];

            foreach ($orders as $order) {
                $payStatus   = $order->prodKitPurchase_payment_status !== null ? (int) $order->prodKitPurchase_payment_status : ($order->pcd_order_status == 1 ? 1 : 2);
                $statusLabel = $statusTextMap[(string) $payStatus] ?? 'Unknown';
                $items       = json_decode((string) $order->pcd_product_details);
                $kitNames    = [];
                $totalQty    = 0;

                if (is_array($items)) {
                    foreach ($items as $it) {
                        $qty        = (int) ($it->cartProductQuantity ?? 1);
                        $totalQty  += $qty;
                        $kitNames[] = ($it->productKit_Name ?? 'Hardware Kit') . ' (Qty: ' . $qty . ')';
                    }
                }

                fputcsv($handle, [
                    '#' . $order->pk_checkout_id,
                    $order->prodKitPurchase_order_id ?: 'N/A',
                    $order->prodKitPurchase_transaction_id ?: 'Pending',
                    trim($order->pcd_first_name . ' ' . $order->pcd_last_name) ?: ($order->consumer_name ?: 'N/A'),
                    $order->pcd_email ?: ($order->consumer_email ?: 'N/A'),
                    $order->pcd_phone_no ?: ($order->consumer_phone_no ?: 'N/A'),
                    trim($order->pcd_address_line1 . ' ' . $order->pcd_address_line2),
                    $order->pcd_city,
                    $order->pcd_state,
                    $order->pcd_zip_code,
                    $order->pcd_country,
                    implode('; ', $kitNames),
                    $totalQty,
                    $order->pcd_coupon_name ?: 'None',
                    $order->pcd_coupon_discount_amt ?: 0,
                    $order->pcd_shipping_amount ?: 0,
                    $order->pcd_final_order_price,
                    $statusLabel,
                    $order->prodKitPurchase_payment_gateway ?: 'Razorpay',
                    !empty($order->pcd_createdAt) ? date('d-M-Y h:i A', (int) $order->pcd_createdAt) : 'N/A',
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    public function adminProductKitCoupons(Request $request)
    {
        $filters = [
            'search'     => $request->input('search', ''),
            'status'     => $request->input('status', ''),
            'product_id' => $request->input('product_id', $request->input('course_id', '')),
            'expiry'     => $request->input('expiry', ''),
        ];
        $perPage = (int) $request->input('per_page', 10);

        $coupons     = $this->couponService->getPaginatedProductKitCoupons($filters, $perPage);
        $productKits = $this->couponService->getProductKitOptions();
        $stats       = $this->couponService->getProductKitCouponStats();

        return view('panels.adminPanel.panelPages.productKitCoupons.index', compact('coupons', 'productKits', 'filters', 'stats'));
    }

    public function createCoupon()
    {
        $productKits = $this->couponService->getProductKitOptions();
        return view('panels.adminPanel.panelPages.productKitCoupons.create', compact('productKits'));
    }

    public function adminAddProductKitCoupon(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pk_coupon_name'                => 'required|string|max:100|unique:productKit_coupon,pk_coupon_name',
            'pk_course_store_ids'           => 'required|array|min:1',
            'pk_coupon_discount_amt'        => 'nullable|numeric|min:0',
            'pk_coupon_discount_percentage' => 'nullable|numeric|min:0|max:100',
            'pk_coupon_expire_on'           => 'nullable|date',
            'pk_coupon_status'              => 'nullable|in:0,1',
        ]);

        $validator->after(function ($v) use ($request) {
            if (floatval($request->input('pk_coupon_discount_amt', 0)) <= 0 && floatval($request->input('pk_coupon_discount_percentage', 0)) <= 0) {
                $v->errors()->add('pk_coupon_discount_amt', 'Please enter either a Discount Amount or a Discount Percentage.');
            }
        });

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $this->couponService->storeProductKitCoupon($validator->validated());
            return redirect()->route('admin.productKitCouponsPanel')->with('success', 'Product Kit Coupon created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error creating coupon: ' . $e->getMessage())->withInput();
        }
    }

    public function editCoupon($id)
    {
        try {
            $coupon         = $this->couponService->findCoupon((int) $id);
            $productKits    = $this->couponService->getProductKitOptions();
            $selectedKitIds = $this->couponService->parseProductKitIds($coupon);

            return view('panels.adminPanel.panelPages.productKitCoupons.edit', compact('coupon', 'productKits', 'selectedKitIds'));
        } catch (\Exception $e) {
            return redirect()->route('admin.productKitCouponsPanel')->with('error', 'Coupon not found.');
        }
    }

    public function adminUpdateProductKitCoupon($id, Request $request)
    {
        $coupon = $this->couponService->findCoupon((int) $id);

        $validator = Validator::make($request->all(), [
            'pk_coupon_name'                => 'required|string|max:100|unique:productKit_coupon,pk_coupon_name,' . $coupon->pk_coupon_id . ',pk_coupon_id',
            'pk_course_store_ids'           => 'required|array|min:1',
            'pk_coupon_discount_amt'        => 'nullable|numeric|min:0',
            'pk_coupon_discount_percentage' => 'nullable|numeric|min:0|max:100',
            'pk_coupon_expire_on'           => 'nullable|date',
            'pk_coupon_status'              => 'nullable|in:0,1',
        ]);

        $validator->after(function ($v) use ($request) {
            if (floatval($request->input('pk_coupon_discount_amt', 0)) <= 0 && floatval($request->input('pk_coupon_discount_percentage', 0)) <= 0) {
                $v->errors()->add('pk_coupon_discount_amt', 'Please enter either a Discount Amount or a Discount Percentage.');
            }
        });

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $this->couponService->updateProductKitCoupon($coupon, $validator->validated());
            return redirect()->route('admin.productKitCouponsPanel')->with('success', 'Product Kit Coupon updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error updating coupon: ' . $e->getMessage())->withInput();
        }
    }

    public function adminUpdateProductKitCouponStatus(Request $request, $id)
    {
        $status = $request->has('eventsStatus')
            ? (int) $request->input('eventsStatus')
            : (int) $request->input('productStatus', 0);

        try {
            $coupon  = $this->couponService->findCoupon((int) $id);
            $updated = $this->couponService->setStatus($coupon, $status);

            if ($updated) {
                $stats = $this->couponService->getProductKitCouponStats();
                return response()->json([
                    'status'   => 201,
                    'success'  => 'Status Updated Successfully',
                    'total'    => $stats['total'],
                    'active'   => $stats['active'],
                    'inactive' => $stats['inactive'],
                    'expired'  => $stats['expired'],
                ]);
            }
            return response()->json(['status' => 401, 'error' => 'Status not updated']);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'error' => $e->getMessage()]);
        }
    }

    public function adminDeleteProductKitCoupon($id)
    {
        try {
            $coupon = $this->couponService->findCoupon((int) $id);
            $this->couponService->deleteCoupon($coupon);

            if (request()->ajax() || request()->wantsJson()) {
                $stats = $this->couponService->getProductKitCouponStats();
                return response()->json(['status' => 200, 'success' => 'Coupon deleted successfully', 'stats' => $stats]);
            }
            return redirect()->route('admin.productKitCouponsPanel')->with('success', 'Coupon deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.productKitCouponsPanel')->with('error', 'Error deleting coupon: ' . $e->getMessage());
        }
    }

    public function adminFetchProductKitCoupon($id)
    {
        try {
            $coupon = DB::table('productKit_coupon')->where('pk_coupon_id', (int) $id)->first();
            return response()->json(['status' => 201, 'data' => $coupon]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => $e->getMessage()], 500);
        }
    }

    public function adminProductKitPurchaseTransactions()
    {
        $ProdKitTransLists = DB::table('productKit_transaction_details')
            ->leftJoin('consumer', 'productKit_transaction_details.prodKitPurchase_consumer_id', '=', 'consumer.consumer_id')
            ->leftJoin('productKit', 'productKit_transaction_details.prodKitPurchase_kit_id', '=', 'productKit.productKit_id')
            ->orderBy('prodKitPurchaseId', 'desc')
            ->get();

        return view('panels.adminPanel.panelPages.prodKitPaymentTrans', compact('ProdKitTransLists'));
    }
}
