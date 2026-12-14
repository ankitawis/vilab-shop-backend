<?php

namespace App\Services;

use App\Models\ProductKit;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\File;

class ProductKitService
{
    /**
     * Get paginated product kits with filters.
     *
     * @param array $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getPaginatedProductKits(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = ProductKit::query();

        // Search by Name or SKU
        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('productKit_Name', 'like', "%{$search}%")
                  ->orWhere('productKit_Sku', 'like', "%{$search}%")
                  ->orWhere('productKit_category', 'like', "%{$search}%");
            });
        }

        // Filter by Category
        if (!empty($filters['category']) && $filters['category'] !== 'all') {
            $cat = trim($filters['category']);
            $query->where('productKit_category', 'like', '%"' . $cat . '"%');
        }

        // Filter by Stock Status (1 = In Stock, 2 = Out of Stock)
        if (isset($filters['stock_status']) && $filters['stock_status'] !== '' && $filters['stock_status'] !== 'all') {
            $query->where('productKit_Stock_Status', (int) $filters['stock_status']);
        }

        // Filter by Status (0 = Active, 1 = InActive)
        if (isset($filters['status']) && $filters['status'] !== '' && $filters['status'] !== 'all') {
            $query->where('productKit_Status', (int) $filters['status']);
        }

        // Filter by Date Range (on productKit_CreatedAt timestamp)
        if (!empty($filters['start_date'])) {
            $startTimestamp = strtotime($filters['start_date'] . ' 00:00:00');
            if ($startTimestamp !== false) {
                $query->where('productKit_CreatedAt', '>=', $startTimestamp);
            }
        }

        if (!empty($filters['end_date'])) {
            $endTimestamp = strtotime($filters['end_date'] . ' 23:59:59');
            if ($endTimestamp !== false) {
                $query->where('productKit_CreatedAt', '<=', $endTimestamp);
            }
        }

        return $query->orderByDesc('productKit_id')
            ->paginate($perPage)
            ->appends($filters);
    }

    /**
     * Get unique categories with their product counts and representative image.
     *
     * @return array
     */
    public function getProductKitCategories(): array
    {
        $items = ProductKit::query()
            ->where('productKit_status', '0')
            ->orderBy('productKit_id', 'ASC')
            ->get(['productKit_category', 'productKit_image']);

        $categoryCounts = [];
        $categoryCandidates = [];

        foreach ($items as $item) {
            $json = $item->productKit_category;
            if (empty($json)) {
                continue;
            }
            $arr = json_decode($json, true);
            if (!is_array($arr)) {
                continue;
            }

            $imagesArr = json_decode($item->productKit_image ?? '[]', true);
            $itemImg = (is_array($imagesArr) && !empty($imagesArr[0]['productKit_image']))
                ? $imagesArr[0]['productKit_image']
                : null;

            foreach ($arr as $cat) {
                $cat = trim($cat);
                if ($cat === '') {
                    continue;
                }
                $categoryCounts[$cat] = ($categoryCounts[$cat] ?? 0) + 1;
                if ($itemImg !== null) {
                    $categoryCandidates[$cat][] = $itemImg;
                }
            }
        }

        ksort($categoryCounts);

        $usedImages = [];
        $result = [];
        foreach ($categoryCounts as $name => $count) {
            $candidates = $categoryCandidates[$name] ?? [];
            $pickedImg = null;
            foreach ($candidates as $imgUrl) {
                if (!in_array($imgUrl, $usedImages, true)) {
                    $pickedImg = $imgUrl;
                    $usedImages[] = $imgUrl;
                    break;
                }
            }
            if ($pickedImg === null && !empty($candidates)) {
                $pickedImg = $candidates[0];
            }

            $result[] = (object) [
                'category_name'  => $name,
                'category_count' => $count,
                'category_image' => $pickedImg,
            ];
        }

        return $result;
    }

    /**
     * Find a product kit by ID or fail.
     *
     * @param int $id
     * @return ProductKit
     */
    public function findProductKit(int $id): ProductKit
    {
        return ProductKit::findOrFail($id);
    }

    /**
     * Normalize SKU slug.
     *
     * @param string $raw
     * @return string
     */
    public function normalizeSku(string $raw): string
    {
        $slug = str_replace(' ', '-', $raw);
        $slug = strtolower($slug);
        $slug = preg_replace('/[\/|?%$,:;\'"\\\\]+/', '', $slug);
        $slug = strip_tags($slug);
        return trim($slug);
    }

    /**
     * Check if SKU is unique.
     *
     * @param string $sku
     * @param int|null $ignoreId
     * @return bool
     */
    public function isSkuUnique(string $sku, ?int $ignoreId = null): bool
    {
        $query = ProductKit::where('productKit_Sku', $sku);
        if ($ignoreId) {
            $query->where('productKit_id', '!=', $ignoreId);
        }
        return !$query->exists();
    }

    /**
     * Store a newly created product kit in storage.
     *
     * @param Request $request
     * @return ProductKit
     * @throws \Exception
     */
    public function storeProductKit(Request $request): ProductKit
    {
        $sku = $this->normalizeSku($request->productKit_Sku ?? '');

        if (!$this->isSkuUnique($sku)) {
            throw new \Exception('The SKU "' . $sku . '" already exists. Product SKU must be unique.');
        }

        $uploadDir = public_path('assets/panelImagesUpload/productkit');
        if (!File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true, true);
        }

        $data = [
            'productKit_Sku'             => $sku,
            'productKit_image'           => json_encode([]),
            'productKit_image_alt'       => $request->input('productKit_image_alt') ?? '',
            'productKit_Name'            => $request->input('productKit_Name') ?? '',
            'productKit_mrp'             => $request->input('productKit_mrp') ?? 0,
            'productKit_price'           => $request->input('productKit_price') ?? 0,
            'productKit_skill_level'     => $request->input('productKit_skill_level') ?? 'Beginner',
            'productKit_category'        => json_encode(array_values((array) $request->input('productKit_category', []))),
            'productKitShipping_amount'  => $request->input('productKitShipping_amount') ?? 0,
            'productKit_stock_qty'       => $request->input('productKit_stock_qty') ?? 0,
            'productKit_Short_Desc'      => $request->input('productKit_Short_Desc') ?? '',
            'productKit_Stock_Status'    => $request->input('productKit_Stock_Status') ?? ProductKit::STOCK_IN_STOCK,
            'productKit_Discount_Desc'   => $request->input('productKit_Discount_Desc') ?? '',
            'productKit_Sec1_Heading'    => $request->input('productKit_Sec1_Heading') ?? '',
            'productKit_Sec2_Heading'    => $request->input('productKit_Sec2_Heading') ?? '',
            'productKit_Sec3_Heading'    => $request->input('productKit_Sec3_Heading') ?? '',
            'productKit_Sec3_Desc'       => $request->input('productKit_Sec3_Desc') ?? '',
            'productKit_Sec4_Heading'    => $request->input('productKit_Sec4_Heading') ?? '',
            'productKit_Sec4_Desc'       => $request->input('productKit_Sec4_Desc') ?? '',
            'productKit_Sec5_Heading'    => $request->input('productKit_Sec5_Heading') ?? '',
            'productKit_Meta_Title'      => $request->input('productKit_Meta_Title') ?? '',
            'productKit_Meta_Desc'       => $request->input('productKit_Meta_Desc') ?? '',
            'productKit_Meta_Keyword'    => $request->input('productKit_Meta_Keyword') ?? '',
            'productKit_Schema'          => $request->input('productKit_Schema') ?? '',
            'productKit_Status'          => ProductKit::STATUS_ACTIVE,
            'productKit_CreatedAt'       => time(),
            'productKit_UpdatedAt'       => time(),
        ];

        // â”€â”€ Main Images Upload & Ordering â”€â”€
        $uploadedImages = [];
        if ($request->hasFile('productKit_image')) {
            $images = $request->file('productKit_image');
            if (is_array($images)) {
                foreach ($images as $image) {
                    if ($image->isValid()) {
                        $originalName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $image->getClientOriginalName());
                        $image->move($uploadDir, $originalName);
                        $imageName = asset('assets/panelImagesUpload/productkit/' . $originalName);
                        $uploadedImages[$image->getClientOriginalName()] = ['productKit_image' => $imageName];
                    }
                }

                $imagePaths = [];
                if ($request->has('image_order')) {
                    foreach ($request->input('image_order', []) as $fileName) {
                        if (isset($uploadedImages[$fileName])) {
                            $imagePaths[] = $uploadedImages[$fileName];
                            unset($uploadedImages[$fileName]);
                        }
                    }
                }
                foreach ($uploadedImages as $imgData) {
                    $imagePaths[] = $imgData;
                }
                $data['productKit_image'] = json_encode($imagePaths);
            } else {
                if ($images->isValid()) {
                    $originalName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $images->getClientOriginalName());
                    $images->move($uploadDir, $originalName);
                    $imageName = asset('assets/panelImagesUpload/productkit/' . $originalName);
                    $data['productKit_image'] = json_encode([['productKit_image' => $imageName]]);
                }
            }
        }

        // â”€â”€ Section 1 Body â”€â”€
        $sec1Bucket = [];
        if (is_array($request->productKit_Sec1_Image_Title)) {
            for ($k = 0; $k < count($request->productKit_Sec1_Image_Title); $k++) {
                if (empty($request->productKit_Sec1_Image_Title[$k]) && empty($request->productKit_Sec1_Image_Alt[$k])) {
                    continue;
                }
                $secData = [
                    'productKit_Sec1_Image_Alt'   => $request->productKit_Sec1_Image_Alt[$k] ?? '',
                    'productKit_Sec1_Image_Title' => $request->productKit_Sec1_Image_Title[$k] ?? '',
                    'productKit_Sec1_Image'       => null,
                ];
                if ($request->hasFile("productKit_Sec1_Image.$k")) {
                    $img = $request->file("productKit_Sec1_Image.$k");
                    $imgName = time() . '_sec1_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $img->getClientOriginalName());
                    $img->move($uploadDir, $imgName);
                    $secData['productKit_Sec1_Image'] = asset('assets/panelImagesUpload/productkit/' . $imgName);
                }
                $sec1Bucket[] = (object) $secData;
            }
        }
        $data['productKit_Sec1_Body'] = json_encode($sec1Bucket);

        // â”€â”€ Section 2 Body â”€â”€
        $sec2Bucket = [];
        if (is_array($request->productKit_Sec2_Image_Title)) {
            for ($k = 0; $k < count($request->productKit_Sec2_Image_Title); $k++) {
                if (empty($request->productKit_Sec2_Image_Title[$k]) && empty($request->productKit_Sec2_Image_Alt[$k])) {
                    continue;
                }
                $secData = [
                    'productKit_Sec2_Image_Alt'   => $request->productKit_Sec2_Image_Alt[$k] ?? '',
                    'productKit_Sec2_Image_Title' => $request->productKit_Sec2_Image_Title[$k] ?? '',
                    'productKit_Sec2_Image'       => null,
                ];
                if ($request->hasFile("productKit_Sec2_Image.$k")) {
                    $img = $request->file("productKit_Sec2_Image.$k");
                    $imgName = time() . '_sec2_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $img->getClientOriginalName());
                    $img->move($uploadDir, $imgName);
                    $secData['productKit_Sec2_Image'] = asset('assets/panelImagesUpload/productkit/' . $imgName);
                }
                $sec2Bucket[] = (object) $secData;
            }
        }
        $data['productKit_Sec2_Body'] = json_encode($sec2Bucket);

        // â”€â”€ Section 3 Body â”€â”€
        $sec3Bucket = [];
        if (is_array($request->productKit_Sec3_Image_Title)) {
            for ($k = 0; $k < count($request->productKit_Sec3_Image_Title); $k++) {
                if (empty($request->productKit_Sec3_Image_Title[$k]) && empty($request->productKit_Sec3_Image_Alt[$k])) {
                    continue;
                }
                $secData = [
                    'productKit_Sec3_Image_Desc'  => $request->productKit_Sec3_Image_Desc[$k] ?? '',
                    'productKit_Sec3_Image_Alt'   => $request->productKit_Sec3_Image_Alt[$k] ?? '',
                    'productKit_Sec3_Image_Title' => $request->productKit_Sec3_Image_Title[$k] ?? '',
                    'productKit_Sec3_Image'       => null,
                ];
                if ($request->hasFile("productKit_Sec3_Image.$k")) {
                    $img = $request->file("productKit_Sec3_Image.$k");
                    $imgName = time() . '_sec3_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $img->getClientOriginalName());
                    $img->move($uploadDir, $imgName);
                    $secData['productKit_Sec3_Image'] = asset('assets/panelImagesUpload/productkit/' . $imgName);
                }
                $sec3Bucket[] = (object) $secData;
            }
        }
        $data['productKit_Sec3_Body'] = json_encode($sec3Bucket);

        // â”€â”€ Section 4 Body â”€â”€
        $sec4Bucket = [];
        if (is_array($request->productKit_Sec4_Image_Title)) {
            for ($k = 0; $k < count($request->productKit_Sec4_Image_Title); $k++) {
                if (empty($request->productKit_Sec4_Image_Title[$k]) && empty($request->productKit_Sec4_Image_Alt[$k])) {
                    continue;
                }
                $secData = [
                    'productKit_Sec4_Image_Desc'  => $request->productKit_Sec4_Image_Desc[$k] ?? '',
                    'productKit_Sec4_Image_Alt'   => $request->productKit_Sec4_Image_Alt[$k] ?? '',
                    'productKit_Sec4_Image_Title' => $request->productKit_Sec4_Image_Title[$k] ?? '',
                    'productKit_Sec4_Image'       => null,
                ];
                if ($request->hasFile("productKit_Sec4_Image.$k")) {
                    $img = $request->file("productKit_Sec4_Image.$k");
                    $imgName = time() . '_sec4_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $img->getClientOriginalName());
                    $img->move($uploadDir, $imgName);
                    $secData['productKit_Sec4_Image'] = asset('assets/panelImagesUpload/productkit/' . $imgName);
                }
                $sec4Bucket[] = (object) $secData;
            }
        }
        $data['productKit_Sec4_Body'] = json_encode($sec4Bucket);

        // â”€â”€ Section 5 Body â”€â”€
        $sec5Bucket = [];
        if (is_array($request->productKit_Sec5__Youtube_links)) {
            foreach ($request->productKit_Sec5__Youtube_links as $ytLink) {
                if (!empty($ytLink)) {
                    $sec5Bucket[] = (object) [
                        'productKit_Sec5__Youtube_links' => trim($ytLink),
                    ];
                }
            }
        }
        $data['productKit_Sec5__Youtube_links'] = json_encode($sec5Bucket);

        return ProductKit::create($data);
    }

    /**
     * Update an existing product kit in storage.
     *
     * @param int $kitId
     * @param Request $request
     * @return bool
     * @throws \Exception
     */
    public function updateProductKit(int $kitId, Request $request): bool
    {
        $existing = $this->findProductKit($kitId);

        $sku = $this->normalizeSku($request->productKit_Sku ?? $existing->productKit_Sku);

        if (!$this->isSkuUnique($sku, $kitId)) {
            throw new \Exception('The SKU "' . $sku . '" is already in use by another product.');
        }

        $uploadDir = public_path('assets/panelImagesUpload/productkit');
        if (!File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true, true);
        }

        $data = [
            'productKit_Sku'             => $sku,
            'productKit_image_alt'       => $request->input('productKit_image_alt') ?? ($existing->productKit_image_alt ?? ''),
            'productKit_Name'            => $request->input('productKit_Name') ?? $existing->productKit_Name,
            'productKit_mrp'             => $request->input('productKit_mrp') ?? $existing->productKit_mrp,
            'productKit_price'           => $request->input('productKit_price') ?? $existing->productKit_price,
            'productKit_skill_level'     => $request->input('productKit_skill_level') ?? ($existing->productKit_skill_level ?? 'Beginner'),
            'productKit_category'        => json_encode(array_values((array) $request->input('productKit_category', $existing->categories_list))),
            'productKitShipping_amount'  => $request->input('productKitShipping_amount') ?? ($existing->productKitShipping_amount ?? 0),
            'productKit_stock_qty'       => $request->input('productKit_stock_qty') ?? ($existing->productKit_stock_qty ?? 0),
            'productKit_Short_Desc'      => $request->input('productKit_Short_Desc') ?? ($existing->productKit_Short_Desc ?? ''),
            'productKit_Stock_Status'    => $request->input('productKit_Stock_Status') ?? ($existing->productKit_Stock_Status ?? ProductKit::STOCK_IN_STOCK),
            'productKit_Discount_Desc'   => $request->input('productKit_Discount_Desc') ?? '',
            'productKit_Sec1_Heading'    => $request->input('productKit_Sec1_Heading') ?? '',
            'productKit_Sec2_Heading'    => $request->input('productKit_Sec2_Heading') ?? '',
            'productKit_Sec3_Heading'    => $request->input('productKit_Sec3_Heading') ?? '',
            'productKit_Sec3_Desc'       => $request->input('productKit_Sec3_Desc') ?? '',
            'productKit_Sec4_Heading'    => $request->input('productKit_Sec4_Heading') ?? '',
            'productKit_Sec4_Desc'       => $request->input('productKit_Sec4_Desc') ?? '',
            'productKit_Sec5_Heading'    => $request->input('productKit_Sec5_Heading') ?? '',
            'productKit_Meta_Title'      => $request->input('productKit_Meta_Title') ?? '',
            'productKit_Meta_Desc'       => $request->input('productKit_Meta_Desc') ?? '',
            'productKit_Meta_Keyword'    => $request->input('productKit_Meta_Keyword') ?? '',
            'productKit_Schema'          => $request->input('productKit_Schema') ?? '',
            'productKit_UpdatedAt'       => time(),
        ];

        // â”€â”€ Main Images Management with Layout Order â”€â”€
        $uploadedImages = [];
        if ($request->hasFile('productKit_image')) {
            $images = $request->file('productKit_image');
            if (is_array($images)) {
                foreach ($images as $img) {
                    if ($img->isValid()) {
                        $originalName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $img->getClientOriginalName());
                        $img->move($uploadDir, $originalName);
                        $uploadedImages[$img->getClientOriginalName()] = asset('assets/panelImagesUpload/productkit/' . $originalName);
                    }
                }
            } else {
                if ($images->isValid()) {
                    $originalName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $images->getClientOriginalName());
                    $images->move($uploadDir, $originalName);
                    $uploadedImages[$images->getClientOriginalName()] = asset('assets/panelImagesUpload/productkit/' . $originalName);
                }
            }
        }

        if ($request->has('image_layout_order')) {
            $imagePaths = [];
            foreach ($request->input('image_layout_order', []) as $item) {
                if (str_starts_with($item, 'existing:')) {
                    $url = substr($item, 9);
                    $imagePaths[] = ['productKit_image' => $url];
                } elseif (str_starts_with($item, 'new:')) {
                    $fileName = substr($item, 4);
                    if (isset($uploadedImages[$fileName])) {
                        $imagePaths[] = ['productKit_image' => $uploadedImages[$fileName]];
                        unset($uploadedImages[$fileName]);
                    }
                }
            }
            // Append remaining uploaded images if any
            foreach ($uploadedImages as $url) {
                $imagePaths[] = ['productKit_image' => $url];
            }
            $data['productKit_image'] = json_encode($imagePaths);
        } elseif (!empty($uploadedImages)) {
            // Append new images to existing ones
            $existingImages = $existing->images_list;
            foreach ($uploadedImages as $url) {
                $existingImages[] = ['productKit_image' => $url];
            }
            $data['productKit_image'] = json_encode($existingImages);
        }

        // â”€â”€ Section 1 Body â”€â”€
        $sec1Bucket = [];
        if (is_array($request->productKit_Sec1_Image_Title)) {
            for ($k = 0; $k < count($request->productKit_Sec1_Image_Title); $k++) {
                if (empty($request->productKit_Sec1_Image_Title[$k]) && empty($request->productKit_Sec1_Image_Alt[$k])) {
                    continue;
                }
                $secData = [
                    'productKit_Sec1_Image_Alt'   => $request->productKit_Sec1_Image_Alt[$k] ?? '',
                    'productKit_Sec1_Image_Title' => $request->productKit_Sec1_Image_Title[$k] ?? '',
                    'productKit_Sec1_Image'       => $request->existing_productKit_Sec1_Image[$k] ?? null,
                ];
                if ($request->hasFile("productKit_Sec1_Image.$k")) {
                    $img = $request->file("productKit_Sec1_Image.$k");
                    $imgName = time() . '_sec1_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $img->getClientOriginalName());
                    $img->move($uploadDir, $imgName);
                    $secData['productKit_Sec1_Image'] = asset('assets/panelImagesUpload/productkit/' . $imgName);
                }
                $sec1Bucket[] = (object) $secData;
            }
        }
        $data['productKit_Sec1_Body'] = json_encode($sec1Bucket);

        // â”€â”€ Section 2 Body â”€â”€
        $sec2Bucket = [];
        if (is_array($request->productKit_Sec2_Image_Title)) {
            for ($k = 0; $k < count($request->productKit_Sec2_Image_Title); $k++) {
                if (empty($request->productKit_Sec2_Image_Title[$k]) && empty($request->productKit_Sec2_Image_Alt[$k])) {
                    continue;
                }
                $secData = [
                    'productKit_Sec2_Image_Alt'   => $request->productKit_Sec2_Image_Alt[$k] ?? '',
                    'productKit_Sec2_Image_Title' => $request->productKit_Sec2_Image_Title[$k] ?? '',
                    'productKit_Sec2_Image'       => $request->existing_productKit_Sec2_Image[$k] ?? null,
                ];
                if ($request->hasFile("productKit_Sec2_Image.$k")) {
                    $img = $request->file("productKit_Sec2_Image.$k");
                    $imgName = time() . '_sec2_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $img->getClientOriginalName());
                    $img->move($uploadDir, $imgName);
                    $secData['productKit_Sec2_Image'] = asset('assets/panelImagesUpload/productkit/' . $imgName);
                }
                $sec2Bucket[] = (object) $secData;
            }
        }
        $data['productKit_Sec2_Body'] = json_encode($sec2Bucket);

        // â”€â”€ Section 3 Body â”€â”€
        $sec3Bucket = [];
        if (is_array($request->productKit_Sec3_Image_Title)) {
            for ($k = 0; $k < count($request->productKit_Sec3_Image_Title); $k++) {
                if (empty($request->productKit_Sec3_Image_Title[$k]) && empty($request->productKit_Sec3_Image_Alt[$k])) {
                    continue;
                }
                $secData = [
                    'productKit_Sec3_Image_Desc'  => $request->productKit_Sec3_Image_Desc[$k] ?? '',
                    'productKit_Sec3_Image_Alt'   => $request->productKit_Sec3_Image_Alt[$k] ?? '',
                    'productKit_Sec3_Image_Title' => $request->productKit_Sec3_Image_Title[$k] ?? '',
                    'productKit_Sec3_Image'       => $request->existing_productKit_Sec3_Image[$k] ?? null,
                ];
                if ($request->hasFile("productKit_Sec3_Image.$k")) {
                    $img = $request->file("productKit_Sec3_Image.$k");
                    $imgName = time() . '_sec3_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $img->getClientOriginalName());
                    $img->move($uploadDir, $imgName);
                    $secData['productKit_Sec3_Image'] = asset('assets/panelImagesUpload/productkit/' . $imgName);
                }
                $sec3Bucket[] = (object) $secData;
            }
        }
        $data['productKit_Sec3_Body'] = json_encode($sec3Bucket);

        // â”€â”€ Section 4 Body â”€â”€
        $sec4Bucket = [];
        if (is_array($request->productKit_Sec4_Image_Title)) {
            for ($k = 0; $k < count($request->productKit_Sec4_Image_Title); $k++) {
                if (empty($request->productKit_Sec4_Image_Title[$k]) && empty($request->productKit_Sec4_Image_Alt[$k])) {
                    continue;
                }
                $secData = [
                    'productKit_Sec4_Image_Desc'  => $request->productKit_Sec4_Image_Desc[$k] ?? '',
                    'productKit_Sec4_Image_Alt'   => $request->productKit_Sec4_Image_Alt[$k] ?? '',
                    'productKit_Sec4_Image_Title' => $request->productKit_Sec4_Image_Title[$k] ?? '',
                    'productKit_Sec4_Image'       => $request->existing_productKit_Sec4_Image[$k] ?? null,
                ];
                if ($request->hasFile("productKit_Sec4_Image.$k")) {
                    $img = $request->file("productKit_Sec4_Image.$k");
                    $imgName = time() . '_sec4_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $img->getClientOriginalName());
                    $img->move($uploadDir, $imgName);
                    $secData['productKit_Sec4_Image'] = asset('assets/panelImagesUpload/productkit/' . $imgName);
                }
                $sec4Bucket[] = (object) $secData;
            }
        }
        $data['productKit_Sec4_Body'] = json_encode($sec4Bucket);

        // â”€â”€ Section 5 Body â”€â”€
        $sec5Bucket = [];
        if (is_array($request->productKit_Sec5__Youtube_links)) {
            foreach ($request->productKit_Sec5__Youtube_links as $ytLink) {
                if (!empty($ytLink)) {
                    $sec5Bucket[] = (object) [
                        'productKit_Sec5__Youtube_links' => trim($ytLink),
                    ];
                }
            }
        }
        $data['productKit_Sec5__Youtube_links'] = json_encode($sec5Bucket);

        return (bool) $existing->update($data);
    }

    /**
     * Update product kit active/inactive status.
     *
     * @param int $id
     * @param int $status
     * @return bool
     */
    public function updateStatus(int $id, int $status): bool
    {
        $kit = $this->findProductKit($id);
        return (bool) $kit->update([
            'productKit_Status'    => $status,
            'productKit_UpdatedAt' => time(),
        ]);
    }

    /**
     * Remove single image from product kit images array.
     *
     * @param int $kitId
     * @param int $imageIndex
     * @return array
     */
    public function removeImage(int $kitId, int $imageIndex): array
    {
        $kit = $this->findProductKit($kitId);

        $imagesArray = $kit->images_list;
        if (!isset($imagesArray[$imageIndex])) {
            return ['status' => 404, 'message' => 'Image index not found'];
        }

        unset($imagesArray[$imageIndex]);
        $imagesArray = array_values($imagesArray);

        $kit->update(['productKit_image' => json_encode($imagesArray)]);

        return ['status' => 200, 'message' => 'Image deleted successfully', 'remaining' => count($imagesArray)];
    }

    /**
     * Delete a product kit by ID.
     *
     * @param int $id
     * @return bool
     */
    public function deleteProductKit(int $id): bool
    {
        $kit = $this->findProductKit($id);
        return (bool) $kit->delete();
    }

    /**
     * Get aggregate statistics for product kits.
     *
     * @return array
     */
    public function getProductKitStats(): array
    {
        return [
            'total'        => ProductKit::count(),
            'active'       => ProductKit::where('productKit_Status', ProductKit::STATUS_ACTIVE)->count(),
            'inactive'     => ProductKit::where('productKit_Status', ProductKit::STATUS_INACTIVE)->count(),
            'in_stock'     => ProductKit::where('productKit_Stock_Status', ProductKit::STOCK_IN_STOCK)->count(),
            'out_of_stock' => ProductKit::where('productKit_Stock_Status', ProductKit::STOCK_OUT_OF_STOCK)->count(),
        ];
    }

    /**
     * Get paginated product kit checkout orders with joined consumers and transactions.
     *
     * @param array $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getPaginatedProductKitOrders(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = \Illuminate\Support\Facades\DB::table('productKit_checkout_details')
            ->leftJoin('consumer', 'productKit_checkout_details.pcd_user_id', '=', 'consumer.consumer_id')
            ->leftJoin('productKit_transaction_details', 'productKit_checkout_details.pk_checkout_id', '=', 'productKit_transaction_details.prodKitPurchase_kit_id')
            ->select(
                'productKit_checkout_details.*',
                'consumer.consumer_name',
                'consumer.consumer_email',
                'consumer.consumer_phone_no',
                'productKit_transaction_details.prodKitPurchaseId',
                'productKit_transaction_details.prodKitPurchase_order_id',
                'productKit_transaction_details.prodKitPurchase_transaction_id',
                'productKit_transaction_details.prodKitPurchase_payment_amount',
                'productKit_transaction_details.prodKitPurchase_payment_gateway',
                'productKit_transaction_details.prodKitPurchase_payment_status',
                'productKit_transaction_details.prodKitPurchase_payment_createdAt'
            );

        // Search by ID, Customer Name, Email, Phone, City, Coupon, or Razorpay IDs
        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('productKit_checkout_details.pk_checkout_id', 'like', "%{$search}%")
                  ->orWhere('productKit_checkout_details.pcd_first_name', 'like', "%{$search}%")
                  ->orWhere('productKit_checkout_details.pcd_last_name', 'like', "%{$search}%")
                  ->orWhere('productKit_checkout_details.pcd_email', 'like', "%{$search}%")
                  ->orWhere('productKit_checkout_details.pcd_phone_no', 'like', "%{$search}%")
                  ->orWhere('productKit_checkout_details.pcd_city', 'like', "%{$search}%")
                  ->orWhere('productKit_checkout_details.pcd_state', 'like', "%{$search}%")
                  ->orWhere('productKit_checkout_details.pcd_coupon_name', 'like', "%{$search}%")
                  ->orWhere('productKit_transaction_details.prodKitPurchase_order_id', 'like', "%{$search}%")
                  ->orWhere('productKit_transaction_details.prodKitPurchase_transaction_id', 'like', "%{$search}%");
            });
        }

        // Status Filter: 0 = Success (Paid), 1 = Failed, 2 = Pending / Unpaid
        if (isset($filters['status']) && $filters['status'] !== '' && $filters['status'] !== 'all') {
            $status = (int) $filters['status'];
            if ($status === 0) {
                $query->where('productKit_transaction_details.prodKitPurchase_payment_status', 0);
            } elseif ($status === 1) {
                $query->where(function ($q) {
                    $q->where('productKit_transaction_details.prodKitPurchase_payment_status', 1)
                      ->orWhere('productKit_checkout_details.pcd_order_status', 1);
                });
            } elseif ($status === 2) {
                $query->where(function ($q) {
                    $q->whereNull('productKit_transaction_details.prodKitPurchase_payment_status')
                      ->orWhere('productKit_transaction_details.prodKitPurchase_payment_status', 2);
                })->where('productKit_checkout_details.pcd_order_status', '!=', 1);
            }
        }

        // Date Range (on pcd_createdAt unix timestamp)
        if (!empty($filters['start_date'])) {
            $startTimestamp = strtotime($filters['start_date'] . ' 00:00:00');
            if ($startTimestamp !== false) {
                $query->where('productKit_checkout_details.pcd_createdAt', '>=', $startTimestamp);
            }
        }
        if (!empty($filters['end_date'])) {
            $endTimestamp = strtotime($filters['end_date'] . ' 23:59:59');
            if ($endTimestamp !== false) {
                $query->where('productKit_checkout_details.pcd_createdAt', '<=', $endTimestamp);
            }
        }

        return $query->orderBy('productKit_checkout_details.pk_checkout_id', 'desc')
                     ->paginate($perPage)
                     ->withQueryString();
    }

    /**
     * Get aggregate statistics for product kit orders.
     *
     * @return array
     */
    public function getProductKitOrderStats(): array
    {
        $orders = \Illuminate\Support\Facades\DB::table('productKit_checkout_details')
            ->leftJoin('productKit_transaction_details', 'productKit_checkout_details.pk_checkout_id', '=', 'productKit_transaction_details.prodKitPurchase_kit_id')
            ->select('productKit_checkout_details.pcd_final_order_price', 'productKit_checkout_details.pcd_order_status', 'productKit_transaction_details.prodKitPurchase_payment_status')
            ->get();

        $totalRevenue = 0;
        $successful   = 0;
        $failed       = 0;
        $pending      = 0;

        foreach ($orders as $o) {
            $payStatus = $o->prodKitPurchase_payment_status !== null ? (int)$o->prodKitPurchase_payment_status : ($o->pcd_order_status == 1 ? 1 : 2);
            if ($payStatus === 0) {
                $successful++;
                $totalRevenue += (float)$o->pcd_final_order_price;
            } elseif ($payStatus === 1) {
                $failed++;
            } else {
                $pending++;
            }
        }

        return [
            'total_orders'      => count($orders),
            'total_revenue'     => $totalRevenue,
            'successful_orders' => $successful,
            'failed_orders'     => $failed,
            'pending_orders'    => $pending,
        ];
    }

    /**
     * Get a single product kit order by checkout ID with joined customer and transaction info.
     *
     * @param int $id
     * @return object|null
     */
    public function getProductKitOrderById(int $id): ?object
    {
        return \Illuminate\Support\Facades\DB::table('productKit_checkout_details')
            ->leftJoin('consumer', 'productKit_checkout_details.pcd_user_id', '=', 'consumer.consumer_id')
            ->leftJoin('productKit_transaction_details', 'productKit_checkout_details.pk_checkout_id', '=', 'productKit_transaction_details.prodKitPurchase_kit_id')
            ->select(
                'productKit_checkout_details.*',
                'consumer.consumer_name',
                'consumer.consumer_email',
                'consumer.consumer_phone_no',
                'consumer.consumer_address',
                'consumer.consumer_shipping_address',
                'consumer.consumer_zipcode',
                'productKit_transaction_details.prodKitPurchaseId',
                'productKit_transaction_details.prodKitPurchase_order_id',
                'productKit_transaction_details.prodKitPurchase_transaction_id',
                'productKit_transaction_details.prodKitPurchase_payment_amount',
                'productKit_transaction_details.prodKitPurchase_payment_gateway',
                'productKit_transaction_details.prodKitPurchase_payment_status',
                'productKit_transaction_details.prodKitPurchase_payment_createdAt'
            )
            ->where('productKit_checkout_details.pk_checkout_id', $id)
            ->first();
    }

    /**
     * Parse items from the pcd_product_details JSON string.
     *
     * @param mixed $json
     * @return array
     */
    public function parseKitItems($json): array
    {
        if (empty($json)) return [];
        if (is_array($json)) return $json;
        $decoded = json_decode($json);
        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Extract the first valid thumbnail image URL from raw product kit image data.
     *
     * @param mixed $imgRaw
     * @return string|null
     */
    public function extractKitThumbnail($imgRaw): ?string
    {
        if (empty($imgRaw)) return null;
        if (is_array($imgRaw)) {
            $first = $imgRaw[0] ?? null;
            if (is_array($first)) return $first['productKit_image'] ?? null;
            if (is_object($first)) return $first->productKit_image ?? null;
            if (is_string($first)) return $first;
        }
        if (is_string($imgRaw)) {
            $decoded = json_decode($imgRaw);
            if (is_array($decoded) && !empty($decoded)) {
                $first = $decoded[0];
                if (is_object($first) && !empty($first->productKit_image)) {
                    return str_replace('\\/', '/', $first->productKit_image);
                }
                if (is_string($first)) {
                    return str_replace('\\/', '/', $first);
                }
            }
            return str_replace('\\/', '/', $imgRaw);
        }
        return null;
    }
}

