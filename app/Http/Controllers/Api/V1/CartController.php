<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ProductKit;
use App\Models\ProductKitCoupon;
use App\Support\ShopKitTransformer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public static function userIdentity($user): array
    {
        return [(int) $user->consumer_id, 1];
    }

    public static function fetchCartRows(int $userId)
    {
        return DB::table('productKit_cart')
            ->join('productKit', 'productKit_cart.cartProductId', '=', 'productKit.productKit_id')
            ->where('productKit_cart.cartConsumerId', $userId)
            ->orderByDesc('productKit_cart.cartId')
            ->select(
                'productKit_cart.*',
                'productKit.productKit_Name',
                'productKit.productKit_Sku',
                'productKit.productKit_image',
                'productKit.productKit_mrp',
                'productKit.productKit_price',
                'productKit.productKit_stock_qty',
                'productKit.productKit_Stock_Status',
                'productKit.productKitShipping_amount'
            )
            ->get();
    }

    public static function evaluateCoupon(?string $rawCode, $cartRows): array
    {
        $code = strtoupper(trim((string) $rawCode));
        if ($code === '' || $cartRows->isEmpty()) {
            return ['coupon' => null, 'discount' => 0.0, 'error' => null];
        }

        $coupon = ProductKitCoupon::whereRaw('UPPER(TRIM(pk_coupon_name)) = ?', [$code])
            ->where('pk_coupon_status', ProductKitCoupon::STATUS_ACTIVE)
            ->whereIn('pk_coupon_type', [ProductKitCoupon::TYPE_GLOBAL, ProductKitCoupon::TYPE_KIT])
            ->first();

        if (! $coupon) {
            return ['coupon' => null, 'discount' => 0.0, 'error' => 'Invalid or inactive coupon code.'];
        }

        if (!empty($coupon->pk_coupon_expire_on)) {
            $expTs = is_numeric($coupon->pk_coupon_expire_on)
                ? (int) $coupon->pk_coupon_expire_on
                : strtotime((string) $coupon->pk_coupon_expire_on);
            if ($expTs && $expTs < time()) {
                return ['coupon' => null, 'discount' => 0.0, 'error' => 'This coupon has expired.'];
            }
        }

        $allowedIds = array_values(array_filter(array_map('intval', explode(',', (string) $coupon->pk_course_store_ids))));
        $applicableSubtotal = 0.0;

        foreach ($cartRows as $row) {
            $kitId = (int) $row->cartProductId;
            if ((int) $coupon->pk_coupon_type === ProductKitCoupon::TYPE_GLOBAL || empty($allowedIds) || in_array($kitId, $allowedIds, true)) {
                $applicableSubtotal += (float) $row->cartOfferPrice * (int) $row->cartProductQuantity;
            }
        }

        if ($applicableSubtotal <= 0) {
            return ['coupon' => null, 'discount' => 0.0, 'error' => 'This coupon is not applicable to items in your cart.'];
        }

        $flatAmt = (float) ($coupon->pk_coupon_discount_amt ?? 0);
        $pctAmt  = (float) ($coupon->pk_coupon_discount_percentage ?? 0);

        $discount = 0.0;
        if ($pctAmt > 0) {
            $discount = round(($applicableSubtotal * $pctAmt) / 100, 2);
        } elseif ($flatAmt > 0) {
            $discount = min($applicableSubtotal, $flatAmt);
        }

        $discount = round(min($discount, $applicableSubtotal), 2);

        return [
            'coupon' => [
                'id'                 => (int) $coupon->pk_coupon_id,
                'code'               => (string) $coupon->pk_coupon_name,
                'discountAmount'     => $flatAmt,
                'discountPercentage' => $pctAmt,
            ],
            'discount' => $discount,
            'error'    => null,
        ];
    }

    public static function buildCartPayload(int $userId, ?string $couponCode = null): array
    {
        $rows     = self::fetchCartRows($userId);
        $subtotal = 0.0;
        $shipping = 0.0;
        $items    = [];

        foreach ($rows as $row) {
            $imgs = ShopKitTransformer::decodeJsonArray($row->productKit_image);
            $rawImg = '';
            if (!empty($imgs[0])) {
                $rawImg = is_array($imgs[0]) ? ($imgs[0]['productKit_image'] ?? '') : (string) $imgs[0];
            }

            $qty       = max(1, (int) $row->cartProductQuantity);
            $offer     = (float) ($row->productKit_price ?? $row->cartOfferPrice);
            $mrp       = max($offer, (float) ($row->productKit_mrp ?? $row->cartOriginalPrice));
            $lineTotal = round($offer * $qty, 2);
            $subtotal += $lineTotal;
            $shipping += (float) ($row->productKitShipping_amount ?? 0);

            $items[] = [
                'cartId'         => (int) $row->cartId,
                'productId'      => (int) $row->cartProductId,
                'sku'            => (string) $row->productKit_Sku,
                'name'           => (string) $row->productKit_Name,
                'image'          => ShopKitTransformer::normalizeAssetUrl($rawImg),
                'originalPrice'  => $mrp,
                'offerPrice'     => $offer,
                'quantity'       => $qty,
                'lineTotal'      => $lineTotal,
                'maxStock'       => (int) $row->productKit_stock_qty,
                'inStock'        => ((int) $row->productKit_Stock_Status === 1 && (int) $row->productKit_stock_qty > 0),
                'shippingAmount' => (float) ($row->productKitShipping_amount ?? 0),
            ];
        }

        $couponEval = self::evaluateCoupon($couponCode, $rows);
        $discount   = (float) $couponEval['discount'];
        $total      = round(max(0, ($subtotal - $discount) + $shipping), 2);

        return [
            'items'          => $items,
            'cartCount'      => count($items),
            'totalQuantity'  => array_sum(array_column($items, 'quantity')),
            'subtotal'       => round($subtotal, 2),
            'shippingAmount' => round($shipping, 2),
            'discount'       => $discount,
            'total'          => $total,
            'coupon'         => $couponEval['coupon'],
            'couponError'    => $couponEval['error'],
        ];
    }

    public function index(Request $request)
    {
        [$userId] = self::userIdentity($request->user());
        return response()->json(self::buildCartPayload($userId, $request->query('coupon')));
    }

    public function addItem(Request $request)
    {
        $data = $request->validate([
            'productId' => 'required|integer|exists:productKit,productKit_id',
            'quantity'  => 'nullable|integer|min:1|max:50',
        ]);

        [$userId, $cartType] = self::userIdentity($request->user());
        $kit = ProductKit::active()->findOrFail((int) $data['productId']);
        $qty = max(1, (int) ($data['quantity'] ?? 1));

        if ((int) $kit->productKit_Stock_Status !== 1 || (int) $kit->productKit_stock_qty <= 0) {
            return response()->json(['message' => 'This product kit is currently out of stock.'], 422);
        }

        $existing = DB::table('productKit_cart')
            ->where('cartConsumerId', $userId)
            ->where('cartProductId', $kit->productKit_id)
            ->first();

        $newQty = $existing ? ((int) $existing->cartProductQuantity + $qty) : $qty;
        if ($newQty > (int) $kit->productKit_stock_qty) {
            return response()->json(['message' => 'Insufficient stock available for this quantity.'], 422);
        }

        if ($existing) {
            DB::table('productKit_cart')
                ->where('cartId', $existing->cartId)
                ->update([
                    'cartProductQuantity' => $newQty,
                    'cartOriginalPrice'   => (float) max($kit->productKit_mrp, $kit->productKit_price),
                    'cartOfferPrice'      => (float) $kit->productKit_price,
                ]);
        } else {
            DB::table('productKit_cart')->insert([
                'cartConsumerId'      => $userId,
                'cartConsumerType'    => $cartType,
                'cartProductId'       => $kit->productKit_id,
                'cartOriginalPrice'   => (float) max($kit->productKit_mrp, $kit->productKit_price),
                'cartOfferPrice'      => (float) $kit->productKit_price,
                'cartProductQuantity' => $newQty,
                'createdAt'           => time(),
            ]);
        }

        return response()->json(array_merge(
            ['message' => 'Added to cart successfully.'],
            self::buildCartPayload($userId, $request->input('couponCode'))
        ));
    }

    public function updateQuantity(Request $request, int $cartId)
    {
        [$userId] = self::userIdentity($request->user());

        $row = DB::table('productKit_cart')
            ->where('cartConsumerId', $userId)
            ->where('cartId', $cartId)
            ->first();

        if (! $row) {
            return response()->json(['message' => 'Cart item not found.'], 404);
        }

        $kit = ProductKit::findOrFail((int) $row->cartProductId);
        $newQty = $request->has('quantity')
            ? (int) $request->input('quantity')
            : ($request->input('action') === 'decrease' ? (int) $row->cartProductQuantity - 1 : (int) $row->cartProductQuantity + 1);

        if ($newQty < 1) {
            $newQty = 1;
        }
        if ($newQty > (int) $kit->productKit_stock_qty) {
            return response()->json(['message' => 'Only ' . (int) $kit->productKit_stock_qty . ' units available in stock.'], 422);
        }

        DB::table('productKit_cart')
            ->where('cartId', $cartId)
            ->update(['cartProductQuantity' => $newQty]);

        return response()->json(self::buildCartPayload($userId, $request->input('couponCode')));
    }

    public function removeItem(Request $request, int $cartId)
    {
        [$userId] = self::userIdentity($request->user());

        DB::table('productKit_cart')
            ->where('cartConsumerId', $userId)
            ->where('cartId', $cartId)
            ->delete();

        return response()->json(self::buildCartPayload($userId, $request->query('coupon')));
    }

    public function clearCart(Request $request)
    {
        [$userId] = self::userIdentity($request->user());
        DB::table('productKit_cart')->where('cartConsumerId', $userId)->delete();

        return response()->json(self::buildCartPayload($userId));
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['couponCode' => 'required|string|max:100']);
        [$userId] = self::userIdentity($request->user());

        $payload = self::buildCartPayload($userId, $request->input('couponCode'));
        if ($payload['couponError']) {
            return response()->json([
                'message' => $payload['couponError'],
                'cart'    => $payload,
            ], 422);
        }

        return response()->json([
            'message' => 'Coupon applied successfully!',
            'cart'    => $payload,
        ]);
    }
}
