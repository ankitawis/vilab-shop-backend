<?php

namespace App\Services;

use App\Models\ProductKit;
use App\Models\ProductKitCoupon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ShopCouponService
{
    public function getProductKitOptions(): Collection
    {
        return ProductKit::orderBy('productKit_Name', 'asc')
            ->get(['productKit_id', 'productKit_Name', 'productKit_Sku', 'productKit_price']);
    }

    public function findCoupon(int $id): ProductKitCoupon
    {
        return ProductKitCoupon::findOrFail($id);
    }

    public function parseProductKitIds(ProductKitCoupon $coupon): array
    {
        return $coupon->pk_course_store_ids
            ? array_values(array_filter(array_map('trim', explode(',', (string) $coupon->pk_course_store_ids))))
            : [];
    }

    public function getPaginatedProductKitCoupons(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = ProductKitCoupon::productKit();

        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where('pk_coupon_name', 'like', "%{$search}%");
        }

        if (isset($filters['status']) && $filters['status'] !== '' && $filters['status'] !== 'all') {
            $query->where('pk_coupon_status', (int) $filters['status']);
        }

        if (!empty($filters['product_id']) && $filters['product_id'] !== 'all') {
            $productId = trim((string) $filters['product_id']);
            if (DB::getDriverName() === 'mysql') {
                $query->whereRaw('FIND_IN_SET(?, pk_course_store_ids)', [$productId]);
            } else {
                $query->where(function ($q) use ($productId) {
                    $q->where('pk_course_store_ids', $productId)
                      ->orWhere('pk_course_store_ids', 'like', "{$productId},%")
                      ->orWhere('pk_course_store_ids', 'like', "%,{$productId}")
                      ->orWhere('pk_course_store_ids', 'like', "%,{$productId},%");
                });
            }
        }

        if (!empty($filters['expiry'])) {
            $now = time();
            if ($filters['expiry'] === 'expired') {
                $query->whereNotNull('pk_coupon_expire_on')
                      ->where('pk_coupon_expire_on', '<', $now);
            } elseif ($filters['expiry'] === 'valid') {
                $query->where(function ($q) use ($now) {
                    $q->whereNull('pk_coupon_expire_on')
                      ->orWhere('pk_coupon_expire_on', '>=', $now);
                });
            }
        }

        return $query
            ->orderBy('pk_coupon_id', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getProductKitCouponStats(): array
    {
        $now = time();

        return [
            'total'    => ProductKitCoupon::productKit()->count(),
            'active'   => ProductKitCoupon::productKit()->where('pk_coupon_status', ProductKitCoupon::STATUS_ACTIVE)->count(),
            'inactive' => ProductKitCoupon::productKit()->where('pk_coupon_status', ProductKitCoupon::STATUS_INACTIVE)->count(),
            'expired'  => ProductKitCoupon::productKit()
                ->whereNotNull('pk_coupon_expire_on')
                ->where('pk_coupon_expire_on', '<', $now)
                ->count(),
        ];
    }

    public function storeProductKitCoupon(array $validated): ProductKitCoupon
    {
        $kitIds = is_array($validated['pk_course_store_ids'] ?? null)
            ? implode(',', $validated['pk_course_store_ids'])
            : (string) ($validated['pk_course_store_ids'] ?? '');

        return ProductKitCoupon::create([
            'pk_coupon_name'                => strtoupper(trim($validated['pk_coupon_name'])),
            'pk_coupon_type'                => ProductKitCoupon::TYPE_KIT,
            'pk_course_store_ids'           => $kitIds,
            'pk_coupon_discount_amt'        => !empty($validated['pk_coupon_discount_amt']) ? floatval($validated['pk_coupon_discount_amt']) : 0,
            'pk_coupon_discount_percentage' => !empty($validated['pk_coupon_discount_percentage']) ? floatval($validated['pk_coupon_discount_percentage']) : 0,
            'pk_coupon_expire_on'           => !empty($validated['pk_coupon_expire_on'])
                ? strtotime($validated['pk_coupon_expire_on'])
                : null,
            'pk_coupon_status'              => isset($validated['pk_coupon_status']) ? (int) $validated['pk_coupon_status'] : ProductKitCoupon::STATUS_ACTIVE,
            'pk_coupon_createdAt'           => (string) time(),
        ]);
    }

    public function updateProductKitCoupon(ProductKitCoupon $coupon, array $validated): bool
    {
        $kitIds = is_array($validated['pk_course_store_ids'] ?? null)
            ? implode(',', $validated['pk_course_store_ids'])
            : (string) ($validated['pk_course_store_ids'] ?? $coupon->pk_course_store_ids);

        $data = [
            'pk_coupon_name'                => strtoupper(trim($validated['pk_coupon_name'])),
            'pk_course_store_ids'           => $kitIds,
            'pk_coupon_discount_amt'        => !empty($validated['pk_coupon_discount_amt']) ? floatval($validated['pk_coupon_discount_amt']) : 0,
            'pk_coupon_discount_percentage' => !empty($validated['pk_coupon_discount_percentage']) ? floatval($validated['pk_coupon_discount_percentage']) : 0,
            'pk_coupon_expire_on'           => !empty($validated['pk_coupon_expire_on'])
                ? strtotime($validated['pk_coupon_expire_on'])
                : null,
            'pk_coupon_updatedAt'           => (string) time(),
        ];

        if (isset($validated['pk_coupon_status'])) {
            $data['pk_coupon_status'] = (int) $validated['pk_coupon_status'];
        }

        return (bool) $coupon->update($data);
    }

    public function deleteCoupon(ProductKitCoupon $coupon): bool
    {
        return (bool) $coupon->delete();
    }

    public function setStatus(ProductKitCoupon $coupon, int $status): bool
    {
        return (bool) $coupon->update([
            'pk_coupon_status'    => $status,
            'pk_coupon_updatedAt' => (string) time(),
        ]);
    }
}
