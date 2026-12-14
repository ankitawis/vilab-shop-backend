<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ProductKit;
use App\Models\ProductKitCheckoutDetail;
use App\Support\ShopKitTransformer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Razorpay\Api\Api;

class CheckoutController extends Controller
{
    public function summary(Request $request)
    {
        [$userId] = CartController::userIdentity($request->user());
        $cart     = CartController::buildCartPayload($userId, $request->query('coupon'));

        $latestOrder = ProductKitCheckoutDetail::where('pcd_user_id', $userId)
            ->orderByDesc('pk_checkout_id')
            ->first();

        $user     = $request->user();
        $fullName = $user->name ?? $user->consumer_name ?? '';
        $parts    = preg_split('/\s+/', trim((string) $fullName), 2);

        $defaultBilling = [
            'firstName'    => $latestOrder->pcd_first_name ?? ($parts[0] ?? ''),
            'lastName'     => $latestOrder->pcd_last_name ?? ($parts[1] ?? ''),
            'email'        => $latestOrder->pcd_email ?? ($user->email ?? $user->consumer_email ?? ''),
            'phone'        => $latestOrder->pcd_phone_no ?? ($user->phone ?? $user->consumer_phone_no ?? ''),
            'addressLine1' => $latestOrder->pcd_address_line1 ?? ($user->address ?? $user->consumer_shipping_address ?? ''),
            'addressLine2' => $latestOrder->pcd_address_line2 ?? '',
            'city'         => $latestOrder->pcd_city ?? '',
            'state'        => $latestOrder->pcd_state ?? '',
            'country'      => $latestOrder->pcd_country ?? 'India',
            'zipCode'      => $latestOrder->pcd_zip_code ?? ($user->consumer_zipcode ?? ''),
            'orderNotes'   => '',
        ];

        return response()->json([
            'cart'           => $cart,
            'defaultBilling' => $defaultBilling,
            'razorpayKey'    => config('services.razorpay.key'),
        ]);
    }

    public function createOrder(Request $request)
    {
        $validated = $request->validate([
            'firstName'    => 'required|string|max:120',
            'lastName'     => 'required|string|max:120',
            'phone'        => 'required|string|max:30',
            'email'        => 'required|email|max:160',
            'addressLine1' => 'required|string|max:500',
            'addressLine2' => 'nullable|string|max:500',
            'city'         => 'required|string|max:120',
            'state'        => 'required|string|max:120',
            'country'      => 'nullable|string|max:120',
            'zipCode'      => 'required|string|max:40',
            'orderNotes'   => 'nullable|string|max:1000',
            'couponCode'   => 'nullable|string|max:100',
        ]);

        [$userId] = CartController::userIdentity($request->user());
        $cartRows = CartController::fetchCartRows($userId);

        if ($cartRows->isEmpty()) {
            return response()->json(['message' => 'Your cart is empty.'], 422);
        }

        $cartPayload = CartController::buildCartPayload($userId, $validated['couponCode'] ?? null);
        $totalAmount = (float) $cartPayload['total'];

        $snapshotItems = [];
        foreach ($cartRows as $row) {
            $snapshotItems[] = [
                'productKit_id'             => (int) $row->cartProductId,
                'productKit_Name'           => (string) $row->productKit_Name,
                'productKit_Sku'            => (string) $row->productKit_Sku,
                'productKit_image'          => (string) $row->productKit_image,
                'cartProductId'             => (int) $row->cartProductId,
                'cartOriginalPrice'         => (float) $row->cartOriginalPrice,
                'cartOfferPrice'            => (float) $row->cartOfferPrice,
                'cartProductQuantity'       => (int) $row->cartProductQuantity,
                'productKitShipping_amount' => (float) ($row->productKitShipping_amount ?? 0),
            ];
        }

        $now = (string) time();
        $isFreeOrder = ($totalAmount <= 0);

        $checkout = ProductKitCheckoutDetail::create([
            'pcd_product_details'     => json_encode($snapshotItems),
            'pcd_user_id'             => $userId,
            'pcd_first_name'          => trim($validated['firstName']),
            'pcd_last_name'           => trim($validated['lastName']),
            'pcd_phone_no'            => trim($validated['phone']),
            'pcd_email'               => trim($validated['email']),
            'pcd_address_line1'       => trim($validated['addressLine1']),
            'pcd_address_line2'       => trim((string) ($validated['addressLine2'] ?? '')),
            'pcd_city'                => trim($validated['city']),
            'pcd_state'               => trim($validated['state']),
            'pcd_country'             => trim((string) ($validated['country'] ?: 'India')),
            'pcd_zip_code'            => trim($validated['zipCode']),
            'pcd_order_notes'         => trim((string) ($validated['orderNotes'] ?? '')),
            'pcd_coupon_id'           => $cartPayload['coupon']['id'] ?? null,
            'pcd_coupon_name'         => $cartPayload['coupon']['code'] ?? null,
            'pcd_coupon_discount_amt' => (string) $cartPayload['discount'],
            'pcd_shipping_type'       => $cartPayload['shippingAmount'] > 0 ? '1' : '0',
            'pcd_shipping_amount'     => (string) $cartPayload['shippingAmount'],
            'pcd_final_order_price'   => (string) $totalAmount,
            'pcd_order_status'        => $isFreeOrder ? 0 : 1,
            'pcd_createdAt'           => $now,
        ]);

        if ($isFreeOrder) {
            DB::table('productKit_transaction_details')->insert([
                'prodKitPurchase_kit_id'            => $checkout->pk_checkout_id,
                'prodKitPurchase_consumer_id'       => $userId,
                'prodKitPurchase_order_id'          => 'FREE_' . $checkout->pk_checkout_id . '_' . $now,
                'prodKitPurchase_transaction_id'    => 'FREE_TXN_' . $now,
                'prodKitPurchase_payment_amount'    => '0',
                'prodKitPurchase_payment_gateway'   => 'Coupon / Free',
                'prodKitPurchase_payment_status'    => '0',
                'prodKitPurchase_payment_createdAt' => $now,
            ]);

            $this->finalizeOrderStockAndCart($userId, $cartRows);

            return response()->json([
                'freeOrder'       => true,
                'checkoutId'      => (int) $checkout->pk_checkout_id,
                'razorpayOrderId' => null,
                'razorpayKey'     => null,
                'amountPaise'     => 0,
                'total'           => 0,
            ]);
        }

        $rzpKey    = config('services.razorpay.key');
        $rzpSecret = config('services.razorpay.secret');
        if (empty($rzpKey) || empty($rzpSecret)) {
            return response()->json(['message' => 'Razorpay payment gateway is not configured on the server.'], 500);
        }

        $amountPaise = (int) round($totalAmount * 100);
        $api         = new Api($rzpKey, $rzpSecret);
        $rzpOrder    = $api->order->create([
            'receipt'  => 'vilab_kit_' . $checkout->pk_checkout_id,
            'amount'   => $amountPaise,
            'currency' => 'INR',
        ]);

        DB::table('productKit_transaction_details')->insert([
            'prodKitPurchase_kit_id'            => $checkout->pk_checkout_id,
            'prodKitPurchase_consumer_id'       => $userId,
            'prodKitPurchase_order_id'          => (string) $rzpOrder['id'],
            'prodKitPurchase_transaction_id'    => 'pending',
            'prodKitPurchase_payment_amount'    => (string) $totalAmount,
            'prodKitPurchase_payment_gateway'   => 'Razorpay',
            'prodKitPurchase_payment_status'    => '2',
            'prodKitPurchase_payment_createdAt' => $now,
        ]);

        return response()->json([
            'freeOrder'       => false,
            'checkoutId'      => (int) $checkout->pk_checkout_id,
            'razorpayOrderId' => (string) $rzpOrder['id'],
            'razorpayKey'     => $rzpKey,
            'amountPaise'     => $amountPaise,
            'currency'        => 'INR',
            'total'           => $totalAmount,
            'prefill'         => [
                'name'    => trim($validated['firstName'] . ' ' . $validated['lastName']),
                'email'   => trim($validated['email']),
                'contact' => trim($validated['phone']),
            ],
        ]);
    }

    public function verifyPayment(Request $request)
    {
        $validated = $request->validate([
            'checkoutId'          => 'required|integer',
            'razorpay_order_id'   => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature'  => 'required|string',
        ]);

        [$userId] = CartController::userIdentity($request->user());

        $checkout = ProductKitCheckoutDetail::where('pk_checkout_id', (int) $validated['checkoutId'])
            ->where('pcd_user_id', $userId)
            ->firstOrFail();

        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        try {
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id'   => $validated['razorpay_order_id'],
                'razorpay_payment_id' => $validated['razorpay_payment_id'],
                'razorpay_signature'  => $validated['razorpay_signature'],
            ]);
        } catch (\Throwable $e) {
            DB::table('productKit_transaction_details')
                ->where('prodKitPurchase_kit_id', $checkout->pk_checkout_id)
                ->update([
                    'prodKitPurchase_payment_status' => '1',
                ]);

            return response()->json(['message' => 'Payment signature verification failed.'], 422);
        }

        $checkout->update(['pcd_order_status' => 0]);

        DB::table('productKit_transaction_details')
            ->where('prodKitPurchase_kit_id', $checkout->pk_checkout_id)
            ->update([
                'prodKitPurchase_transaction_id' => $validated['razorpay_payment_id'],
                'prodKitPurchase_payment_status' => '0',
            ]);

        $cartRows = CartController::fetchCartRows($userId);
        $this->finalizeOrderStockAndCart($userId, $cartRows);

        return response()->json([
            'success'    => true,
            'checkoutId' => (int) $checkout->pk_checkout_id,
            'message'    => 'Payment verified and order confirmed!',
        ]);
    }

    public function orders(Request $request)
    {
        [$userId] = CartController::userIdentity($request->user());

        $orders = DB::table('productKit_checkout_details')
            ->leftJoin(
                'productKit_transaction_details',
                'productKit_checkout_details.pk_checkout_id',
                '=',
                'productKit_transaction_details.prodKitPurchase_kit_id'
            )
            ->where('productKit_checkout_details.pcd_user_id', $userId)
            ->orderByDesc('productKit_checkout_details.pk_checkout_id')
            ->select(
                'productKit_checkout_details.*',
                'productKit_transaction_details.prodKitPurchase_order_id',
                'productKit_transaction_details.prodKitPurchase_transaction_id',
                'productKit_transaction_details.prodKitPurchase_payment_gateway',
                'productKit_transaction_details.prodKitPurchase_payment_status'
            )
            ->get()
            ->map(fn ($o) => $this->formatOrder($o))
            ->values();

        return response()->json([
            'orders' => $orders,
        ]);
    }

    public function orderDetail(Request $request, int $checkoutId)
    {
        [$userId] = CartController::userIdentity($request->user());

        $order = DB::table('productKit_checkout_details')
            ->leftJoin(
                'productKit_transaction_details',
                'productKit_checkout_details.pk_checkout_id',
                '=',
                'productKit_transaction_details.prodKitPurchase_kit_id'
            )
            ->where('productKit_checkout_details.pk_checkout_id', $checkoutId)
            ->where('productKit_checkout_details.pcd_user_id', $userId)
            ->select(
                'productKit_checkout_details.*',
                'productKit_transaction_details.prodKitPurchase_order_id',
                'productKit_transaction_details.prodKitPurchase_transaction_id',
                'productKit_transaction_details.prodKitPurchase_payment_gateway',
                'productKit_transaction_details.prodKitPurchase_payment_status'
            )
            ->first();

        if (! $order) {
            return response()->json(['message' => 'Order not found.'], 404);
        }

        return response()->json([
            'order' => $this->formatOrder($order),
        ]);
    }

    protected function formatOrder(object $order): array
    {
        $rawItems = ShopKitTransformer::decodeJsonArray($order->pcd_product_details);
        $items    = [];
        $subtotal = 0.0;

        foreach ($rawItems as $it) {
            if (!is_array($it)) {
                continue;
            }
            $imgs   = ShopKitTransformer::decodeJsonArray($it['productKit_image'] ?? '');
            $rawImg = !empty($imgs[0]) ? (is_array($imgs[0]) ? ($imgs[0]['productKit_image'] ?? '') : (string) $imgs[0]) : '';
            $qty    = max(1, (int) ($it['cartProductQuantity'] ?? 1));
            $price  = (float) ($it['cartOfferPrice'] ?? 0);
            $subtotal += ($price * $qty);

            $items[] = [
                'productId' => (int) ($it['cartProductId'] ?? $it['productKit_id'] ?? 0),
                'sku'       => (string) ($it['productKit_Sku'] ?? ''),
                'name'      => (string) ($it['productKit_Name'] ?? 'Hardware Kit'),
                'image'     => ShopKitTransformer::normalizeAssetUrl($rawImg),
                'price'     => $price,
                'mrp'       => (float) ($it['cartOriginalPrice'] ?? $price),
                'quantity'  => $qty,
                'lineTotal' => round($price * $qty, 2),
            ];
        }

        $payStatus = $order->prodKitPurchase_payment_status !== null
            ? (int) $order->prodKitPurchase_payment_status
            : ((int) $order->pcd_order_status === 0 ? 0 : 2);

        $statusLabel = match ($payStatus) {
            0       => 'Paid',
            1       => 'Failed',
            default => 'Pending',
        };

        return [
            'id'            => (int) $order->pk_checkout_id,
            'customerName'  => trim($order->pcd_first_name . ' ' . $order->pcd_last_name),
            'email'         => (string) $order->pcd_email,
            'phone'         => (string) $order->pcd_phone_no,
            'addressLine1'  => (string) $order->pcd_address_line1,
            'addressLine2'  => (string) ($order->pcd_address_line2 ?? ''),
            'city'          => (string) $order->pcd_city,
            'state'         => (string) $order->pcd_state,
            'country'       => (string) $order->pcd_country,
            'zipCode'       => (string) $order->pcd_zip_code,
            'orderNotes'    => (string) ($order->pcd_order_notes ?? ''),
            'couponCode'    => $order->pcd_coupon_name,
            'discount'      => (float) ($order->pcd_coupon_discount_amt ?? 0),
            'shipping'      => (float) ($order->pcd_shipping_amount ?? 0),
            'subtotal'      => round($subtotal, 2),
            'total'         => (float) $order->pcd_final_order_price,
            'paymentStatus' => $statusLabel,
            'razorpayRef'   => $order->prodKitPurchase_transaction_id ?: $order->prodKitPurchase_order_id,
            'gateway'       => $order->prodKitPurchase_payment_gateway ?: 'Razorpay',
            'createdAt'     => !empty($order->pcd_createdAt) ? date('d M Y, h:i A', (int) $order->pcd_createdAt) : 'N/A',
            'items'         => $items,
        ];
    }

    protected function finalizeOrderStockAndCart(int $userId, $cartRows): void
    {
        foreach ($cartRows as $row) {
            $qty = max(1, (int) $row->cartProductQuantity);
            $kit = ProductKit::find((int) $row->cartProductId);
            if ($kit) {
                $newStock = max(0, (int) $kit->productKit_stock_qty - $qty);
                $kit->update([
                    'productKit_stock_qty'    => $newStock,
                    'productKit_Stock_Status' => $newStock > 0 ? 1 : 2,
                ]);
            }
        }

        DB::table('productKit_cart')->where('cartConsumerId', $userId)->delete();
    }
}
