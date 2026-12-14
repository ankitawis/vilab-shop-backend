<?php

namespace App\Support;

use App\Models\ProductKit;
use Illuminate\Support\Facades\DB;

class ShopKitTransformer
{
    public static function normalizeAssetUrl(?string $raw): string
    {
        $url = trim((string) $raw);
        if ($url === '') {
            return '/assets/images/carousel-image-1.jpg';
        }

        if (str_starts_with($url, 'data:')) {
            return $url;
        }

        // Check if this URL maps to an /assets/... path
        $relativeAsset = null;
        if (preg_match('#^https?://[^/]+/(assets/.+)$#i', $url, $m)) {
            $relativeAsset = ltrim($m[1], '/');
        } elseif (str_starts_with($url, 'assets/') || str_starts_with($url, '/assets/')) {
            $relativeAsset = ltrim($url, '/');
        } elseif (!str_starts_with($url, 'http://') && !str_starts_with($url, 'https://')) {
            $relativeAsset = 'assets/panelImagesUpload/productkit/' . ltrim($url, '/');
        }

        // Prefer local public/assets file only if it actually exists on disk
        if ($relativeAsset !== null && file_exists(public_path($relativeAsset))) {
            return '/' . $relativeAsset;
        }

        // Keep original remote CDN URL intact when file isn't stored locally
        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return str_replace(' ', '%20', $url);
        }

        return '/assets/images/carousel-image-1.jpg';
    }

    public static function decodeJsonArray(?string $raw): array
    {
        if (empty($raw)) {
            return [];
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }

    public static function normalizeSectionItems(array $items, string $imageKey): array
    {
        return array_values(array_map(function ($item) use ($imageKey) {
            if (!is_array($item)) {
                return $item;
            }
            if (!empty($item[$imageKey])) {
                $item[$imageKey] = self::normalizeAssetUrl((string) $item[$imageKey]);
            }
            return $item;
        }, $items));
    }

    public static function extractYoutubeEmbed(?string $raw): ?string
    {
        $val = trim((string) $raw);
        if ($val === '') {
            return null;
        }

        if (preg_match('#src=["\']([^"\']+)["\']#i', $val, $m)) {
            $val = $m[1];
        }

        if (preg_match('#youtube\.com/embed/([a-zA-Z0-9_-]{6,})#i', $val, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }
        if (preg_match('#(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/shorts/)([a-zA-Z0-9_-]{6,})#i', $val, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }

        return null;
    }

    public static function transformCard(ProductKit $kit, ?object $ratingSummary = null): array
    {
        $rawImages = self::decodeJsonArray($kit->productKit_image);
        $images = [];
        foreach ($rawImages as $img) {
            $path = is_array($img) ? ($img['productKit_image'] ?? '') : (string) $img;
            if ($path !== '') {
                $images[] = self::normalizeAssetUrl($path);
            }
        }
        if (empty($images)) {
            $images[] = '/assets/images/carousel-image-1.jpg';
        }

        $mrp   = (float) $kit->productKit_mrp;
        $price = (float) $kit->productKit_price;

        $sellingPrice = $price;
        $comparePrice = $mrp > $price ? $mrp : $price;
        $discountPct  = ($comparePrice > $sellingPrice && $comparePrice > 0)
            ? (int) round((($comparePrice - $sellingPrice) / $comparePrice) * 100)
            : 0;

        $categories = self::decodeJsonArray($kit->productKit_category);
        $stockQty   = (int) $kit->productKit_stock_qty;
        $stockStat  = (int) $kit->productKit_Stock_Status;

        $plainShortDesc = trim(html_entity_decode(strip_tags((string) $kit->productKit_Short_Desc), ENT_QUOTES, 'UTF-8'));

        return [
            'id'              => (int) $kit->productKit_id,
            'sku'             => (string) $kit->productKit_Sku,
            'name'            => (string) $kit->productKit_Name,
            'imageAlt'        => (string) ($kit->productKit_image_alt ?: $kit->productKit_Name),
            'primaryImage'    => $images[0],
            'images'          => $images,
            'mrp'             => $mrp,
            'price'           => $sellingPrice,
            'compareAtPrice'  => $comparePrice,
            'discountPercent' => max(0, $discountPct),
            'discountDesc'    => trim((string) ($kit->productKit_Discount_Desc ?? ''), " \t\n\r\0\x0B\"'"),
            'categories'      => array_values(array_map('strval', $categories)),
            'skillLevel'      => (string) ($kit->productKit_skill_level ?: 'Beginner'),
            'stockQty'        => $stockQty,
            'stockStatus'     => $stockStat,
            'inStock'         => ($stockStat === 1 && $stockQty > 0),
            'shippingAmount'  => (float) ($kit->productKitShipping_amount ?? 0),
            'shortDescHtml'   => (string) ($kit->productKit_Short_Desc ?? ''),
            'shortDesc'       => $plainShortDesc,
            'avgRating'       => $ratingSummary ? round((float) $ratingSummary->avg_rating, 1) : 4.8,
            'reviewCount'     => $ratingSummary ? (int) $ratingSummary->total_reviews : 0,
        ];
    }

    public static function ratingMap(): array
    {
        $rows = DB::table('productKit_reviews')
            ->where('pk_review_status', 0)
            ->selectRaw('pk_review_productKit_id, AVG(pk_review_rating) as avg_rating, COUNT(*) as total_reviews')
            ->groupBy('pk_review_productKit_id')
            ->get();

        $map = [];
        foreach ($rows as $row) {
            $map[(int) $row->pk_review_productKit_id] = $row;
        }

        return $map;
    }
}
