<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ContactForm;
use App\Models\ProductKit;
use App\Models\ProductKitEnquiry;
use App\Models\ProductKitFaq;
use App\Models\ProductKitReview;
use App\Support\ShopKitTransformer;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function home()
    {
        $ratings    = ShopKitTransformer::ratingMap();
        $activeKits = ProductKit::active()->orderByDesc('productKit_id')->get();
        $cards      = $activeKits->map(fn (ProductKit $kit) => ShopKitTransformer::transformCard($kit, $ratings[$kit->productKit_id] ?? null));

        $categoryMeta = [
            ['slug' => 'all',         'label' => 'All Kits',    'subtitle' => 'Every STEM robotics & circuit kit',      'image' => '/assets/images/shop-categories/all.webp'],
            ['slug' => 'electronics', 'label' => 'Electronics', 'subtitle' => 'Microcontrollers, wiring & DIY modules', 'image' => '/assets/images/shop-categories/electronics.webp'],
            ['slug' => 'motors',      'label' => 'Motors',      'subtitle' => 'BO motors, servos & gear assemblies',    'image' => '/assets/images/shop-categories/motors.webp'],
            ['slug' => 'robotics',    'label' => 'Robotics',    'subtitle' => 'DIY smart cars, bots & mechanical kits', 'image' => '/assets/images/shop-categories/robotics.webp'],
            ['slug' => 'sensors',     'label' => 'Sensors',     'subtitle' => 'Ultrasonic, IR, LDR & IoT sensors',      'image' => '/assets/images/shop-categories/sensors.webp'],
            ['slug' => 'wheels',      'label' => 'Wheels',      'subtitle' => 'Caster wheels, chassis tires & rims',    'image' => '/assets/images/shop-categories/wheels.webp'],
        ];

        foreach ($categoryMeta as &$cat) {
            if ($cat['slug'] === 'all') {
                $matched = $cards;
            } else {
                $needle  = strtolower($cat['slug']);
                $matched = $cards->filter(function ($item) use ($needle) {
                    foreach ($item['categories'] as $c) {
                        if (strtolower($c) === $needle) {
                            return true;
                        }
                    }
                    return false;
                })->values();
            }

            $cat['count']       = $matched->count();
            $cat['previewKits'] = $matched->take(6)->values()->all();
        }
        unset($cat);

        $topRated = $cards->sortByDesc(fn ($c) => [$c['avgRating'], $c['reviewCount'], $c['inStock'] ? 1 : 0])
            ->take(10)
            ->values();

        $topDeals = $cards->sortByDesc(fn ($c) => [$c['discountPercent'], $c['inStock'] ? 1 : 0])
            ->take(10)
            ->values();

        $bestSellers = $cards->filter(fn ($c) => $c['inStock'])->take(10)->values();
        if ($bestSellers->count() < 4) {
            $bestSellers = $cards->take(10)->values();
        }

        $maxDealPct = max(47, (int) ($cards->max('discountPercent') ?? 47));

        $spotlightKits = $cards->take(6)->values();
        $kitAt = fn (int $offset) => $cards->isNotEmpty() ? $cards[$offset % $cards->count()] : null;

        return response()->json([
            'heroBanners' => [
                [
                    'id'             => 1,
                    'title'          => 'Build Smart Circuits.',
                    'highlight'      => 'Learn By Doing.',
                    'description'    => 'Hands-on Arduino, motor driver, and sensor project kits engineered for future-ready young creators and classrooms.',
                    'ctaLabel'       => 'Shop Electronics Kits',
                    'ctaLink'        => '/listing?category=electronics',
                    'startingPrice'  => $kitAt(0)['price'] ?? 1499,
                    'compareAtPrice' => $kitAt(0)['compareAtPrice'] ?? 2499,
                    'savePct'        => $kitAt(0)['discountPercent'] ?? 40,
                    'image'          => '/assets/images/shop-banners/banner1.webp',
                ],
                [
                    'id'             => 2,
                    'title'          => 'Drive Autonomous',
                    'highlight'      => 'Robotics Kits.',
                    'description'    => 'Complete obstacle-avoiding robot car bundles with chassis, motors, ultrasonic sensors, and step-by-step manuals.',
                    'ctaLabel'       => 'Shop Robotics Kits',
                    'ctaLink'        => '/listing?category=robotics',
                    'startingPrice'  => $kitAt(1)['price'] ?? 1499,
                    'compareAtPrice' => $kitAt(1)['compareAtPrice'] ?? 2499,
                    'savePct'        => $kitAt(1)['discountPercent'] ?? 35,
                    'image'          => '/assets/images/shop-banners/banner2.webp',
                ],
                [
                    'id'             => 3,
                    'title'          => 'Automate Real',
                    'highlight'      => 'Smart Systems.',
                    'description'    => 'Everything included in one box — smart house kits, gas & moisture sensors, LCDs, keypads, and circuit guides.',
                    'ctaLabel'       => 'Shop Top Deals',
                    'ctaLink'        => '/listing?sort=discount',
                    'startingPrice'  => $kitAt(2)['price'] ?? 1299,
                    'compareAtPrice' => $kitAt(2)['compareAtPrice'] ?? 1999,
                    'savePct'        => $kitAt(2)['discountPercent'] ?? 35,
                    'image'          => '/assets/images/shop-banners/banner3.webp',
                ],
            ],
            'categories'    => $categoryMeta,
            'topRated'      => $topRated,
            'bestSellers'   => $bestSellers,
            'topDeals'      => $topDeals,
            'spotlightKits' => $spotlightKits,
            'maxDealPct'    => $maxDealPct,
            'totalKits'     => $cards->count(),
            'ctaBgImage'    => '/assets/images/shop-banners/ctabg.webp',
            'bentoBlocks'   => [
                [
                    'title' => 'Robotics Kits',
                    'badge' => 'Hands-On Builds',
                    'desc'  => 'DIY robot cars, smart rovers, and programmable STEM robotics kits.',
                    'image' => '/assets/images/shop-bento/robotics.jpg',
                    'link'  => '/listing?category=robotics',
                ],
                [
                    'title' => 'Electronics',
                    'badge' => 'Boards & Modules',
                    'desc'  => 'Microcontrollers, motor drivers, breadboards, and circuit essentials.',
                    'image' => '/assets/images/shop-bento/electronics.jpg',
                    'link'  => '/listing?category=electronics',
                ],
                [
                    'title' => 'Motors',
                    'badge' => 'Actuators & Gear',
                    'desc'  => 'BO motors, DC geared motors, servos, and high-torque drives.',
                    'image' => '/assets/images/shop-bento/motors.jpg',
                    'link'  => '/listing?category=motors',
                ],
            ],
        ]);
    }

    public function kits(Request $request)
    {
        $ratings = ShopKitTransformer::ratingMap();
        $query   = ProductKit::active();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('productKit_Name', 'like', "%{$search}%")
                  ->orWhere('productKit_Sku', 'like', "%{$search}%")
                  ->orWhere('productKit_Short_Desc', 'like', "%{$search}%")
                  ->orWhere('productKit_category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category') && strtolower((string) $request->input('category')) !== 'all') {
            $categories = array_filter(array_map('trim', explode(',', (string) $request->input('category'))));
            if (!empty($categories)) {
                $query->where(function ($q) use ($categories) {
                    foreach ($categories as $cat) {
                        $q->orWhere('productKit_category', 'like', '%"' . $cat . '"%')
                          ->orWhere('productKit_category', 'like', '%' . $cat . '%');
                    }
                });
            }
        }

        if ($request->filled('skill_level') && strtolower((string) $request->input('skill_level')) !== 'all') {
            $levels = array_filter(array_map('trim', explode(',', (string) $request->input('skill_level'))));
            $query->whereIn('productKit_skill_level', $levels);
        }

        if ($request->filled('min_price')) {
            $query->where('productKit_price', '>=', (float) $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('productKit_price', '<=', (float) $request->input('max_price'));
        }

        if ($request->boolean('in_stock')) {
            $query->where('productKit_Stock_Status', 1)->where('productKit_stock_qty', '>', 0);
        }

        $sort = (string) $request->input('sort', 'popular');
        match ($sort) {
            'price_asc'  => $query->orderBy('productKit_price', 'asc'),
            'price_desc' => $query->orderBy('productKit_price', 'desc'),
            'newest'     => $query->orderByDesc('productKit_id'),
            'discount'   => $query->orderByRaw('(CASE WHEN productKit_mrp > 0 THEN ((productKit_mrp - productKit_price) * 1.0 / productKit_mrp) ELSE 0 END) DESC'),
            default      => $query->orderBy('productKit_Stock_Status', 'asc')->orderByDesc('productKit_id'),
        };

        $perPage   = max(1, min(48, (int) $request->input('per_page', 12)));
        $paginator = $query->paginate($perPage);

        $items = $paginator->getCollection()
            ->map(fn (ProductKit $kit) => ShopKitTransformer::transformCard($kit, $ratings[$kit->productKit_id] ?? null))
            ->values();

        return response()->json([
            'items' => $items,
            'meta'  => [
                'currentPage' => $paginator->currentPage(),
                'lastPage'    => $paginator->lastPage(),
                'perPage'     => $paginator->perPage(),
                'total'       => $paginator->total(),
                'hasMore'     => $paginator->hasMorePages(),
            ],
        ]);
    }

    public function show(string $sku)
    {
        $kit = ProductKit::active()->where('productKit_Sku', $sku)->first();
        if (! $kit) {
            return response()->json(['message' => 'Product kit not found.'], 404);
        }

        $ratings = ShopKitTransformer::ratingMap();
        $card    = ShopKitTransformer::transformCard($kit, $ratings[$kit->productKit_id] ?? null);

        $sec1Items = ShopKitTransformer::normalizeSectionItems($kit->section1_items, 'productKit_Sec1_Image');
        $sec2Items = ShopKitTransformer::normalizeSectionItems($kit->section2_items, 'productKit_Sec2_Image');
        $sec3Items = ShopKitTransformer::normalizeSectionItems($kit->section3_items, 'productKit_Sec3_Image');
        $sec4Items = ShopKitTransformer::normalizeSectionItems($kit->section4_items, 'productKit_Sec4_Image');

        $youtubeVideos = [];
        foreach ($kit->section5_items as $item) {
            $raw = is_array($item) ? ($item['productKit_Sec5__Youtube_links'] ?? '') : (string) $item;
            $embed = ShopKitTransformer::extractYoutubeEmbed($raw);
            if ($embed) {
                $youtubeVideos[] = $embed;
            }
        }

        $faqs = ProductKitFaq::where('prodKit_faq_productKit_id', $kit->productKit_id)
            ->where('prodKit_faqs_status', ProductKitFaq::STATUS_ACTIVE)
            ->orderBy('prodKit_faqs_id', 'asc')
            ->get()
            ->map(fn ($faq) => [
                'id'       => (int) $faq->prodKit_faqs_id,
                'question' => (string) $faq->prodKit_faqs_ques,
                'answer'   => (string) $faq->prodKit_faqs_answer,
            ])
            ->values();

        $reviews = ProductKitReview::where('pk_review_productKit_id', $kit->productKit_id)
            ->where('pk_review_status', 0)
            ->orderByDesc('pk_review_id')
            ->get()
            ->map(fn ($r) => [
                'id'        => (int) $r->pk_review_id,
                'rating'    => (int) $r->pk_review_rating,
                'name'      => (string) $r->pk_review_name,
                'title'     => (string) ($r->pk_review_title ?? ''),
                'text'      => (string) $r->pk_review_text,
                'verified'  => (bool) $r->pk_review_verified,
                'createdAt' => !empty($r->pk_review_createdAt) ? date('d M Y', (int) $r->pk_review_createdAt) : 'Recent',
            ])
            ->values();

        $enquiries = ProductKitEnquiry::where('pk_enquiry_productKit_id', $kit->productKit_id)
            ->orderByDesc('pk_enquiry_id')
            ->take(10)
            ->get()
            ->map(fn ($e) => [
                'id'        => (int) $e->pk_enquiry_id,
                'name'      => (string) $e->pk_enquiry_name,
                'question'  => (string) $e->pk_enquiry_question,
                'answer'    => $e->pk_enquiry_answer ? (string) $e->pk_enquiry_answer : null,
                'createdAt' => is_numeric($e->pk_enquiry_createdAt) ? date('M d, Y', (int) $e->pk_enquiry_createdAt) : '',
            ])
            ->values();

        $revCount = $reviews->count();
        $revAvg   = $revCount > 0 ? round($reviews->avg('rating'), 1) : 0.0;
        $breakdown = [];
        foreach ([5, 4, 3, 2, 1] as $star) {
            $c = $reviews->where('rating', $star)->count();
            $breakdown[$star] = [
                'count' => $c,
                'pct'   => $revCount > 0 ? (int) round(($c / $revCount) * 100) : 0,
            ];
        }

        $relatedQuery = ProductKit::active()->where('productKit_id', '!=', $kit->productKit_id);
        $cats = $card['categories'];
        if (!empty($cats)) {
            $relatedQuery->where(function ($q) use ($cats) {
                foreach ($cats as $c) {
                    $q->orWhere('productKit_category', 'like', '%"' . $c . '"%');
                }
            });
        }
        $related = $relatedQuery->orderByDesc('productKit_id')->take(8)->get()
            ->map(fn (ProductKit $rk) => ShopKitTransformer::transformCard($rk, $ratings[$rk->productKit_id] ?? null))
            ->values();

        return response()->json([
            'kit' => array_merge($card, [
                'sec1Heading'   => (string) ($kit->productKit_Sec1_Heading ?? ''),
                'sec1Items'     => $sec1Items,
                'sec2Heading'   => (string) ($kit->productKit_Sec2_Heading ?? ''),
                'sec2Items'     => $sec2Items,
                'sec3Heading'   => (string) ($kit->productKit_Sec3_Heading ?? ''),
                'sec3Desc'      => (string) ($kit->productKit_Sec3_Desc ?? ''),
                'sec3Items'     => $sec3Items,
                'sec4Heading'   => (string) ($kit->productKit_Sec4_Heading ?? ''),
                'sec4Desc'      => (string) ($kit->productKit_Sec4_Desc ?? ''),
                'sec4Items'     => $sec4Items,
                'sec5Heading'   => (string) ($kit->productKit_Sec5_Heading ?? ''),
                'youtubeVideos' => $youtubeVideos,
                'metaTitle'     => (string) ($kit->productKit_Meta_Title ?? ''),
                'metaDesc'      => (string) ($kit->productKit_Meta_Desc ?? ''),
                'metaKeywords'  => (string) ($kit->productKit_Meta_Keyword ?? ''),
            ]),
            'faqs'          => $faqs,
            'reviews'       => $reviews,
            'reviewSummary' => [
                'count'     => $revCount,
                'average'   => $revAvg,
                'breakdown' => $breakdown,
            ],
            'enquiries'     => $enquiries,
            'relatedKits'   => $related,
        ]);
    }

    public function submitReview(Request $request, string $sku)
    {
        $kit = ProductKit::active()->where('productKit_Sku', $sku)->firstOrFail();

        $validated = $request->validate([
            'name'   => 'required|string|max:120',
            'email'  => 'nullable|email|max:160',
            'rating' => 'required|integer|min:1|max:5',
            'title'  => 'nullable|string|max:160',
            'text'   => 'required|string|min:4|max:2000',
        ]);

        $review = ProductKitReview::create([
            'pk_review_productKit_id' => $kit->productKit_id,
            'pk_review_rating'        => (int) $validated['rating'],
            'pk_review_name'          => trim($validated['name']),
            'pk_review_email'         => $validated['email'] ?? null,
            'pk_review_title'         => $validated['title'] ?? null,
            'pk_review_text'          => trim($validated['text']),
            'pk_review_verified'      => 0,
            'pk_review_status'        => 0,
            'pk_review_createdAt'     => (string) time(),
        ]);

        return response()->json([
            'message' => 'Thank you! Your review has been published.',
            'review'  => [
                'id'        => (int) $review->pk_review_id,
                'rating'    => (int) $review->pk_review_rating,
                'name'      => (string) $review->pk_review_name,
                'title'     => (string) ($review->pk_review_title ?? ''),
                'text'      => (string) $review->pk_review_text,
                'verified'  => false,
                'createdAt' => date('d M Y'),
            ],
        ], 201);
    }

    public function submitEnquiry(Request $request, string $sku)
    {
        $kit = ProductKit::active()->where('productKit_Sku', $sku)->firstOrFail();

        $validated = $request->validate([
            'name'     => 'required|string|max:120',
            'email'    => 'required|email|max:160',
            'phone'    => 'nullable|string|max:30',
            'question' => 'required|string|min:5|max:2000',
        ]);

        ProductKitEnquiry::create([
            'pk_enquiry_productKit_id' => $kit->productKit_id,
            'pk_enquiry_name'          => trim($validated['name']),
            'pk_enquiry_email'         => trim($validated['email']),
            'pk_enquiry_phone'         => $validated['phone'] ?? null,
            'pk_enquiry_question'      => trim($validated['question']),
            'pk_enquiry_status'        => 0,
            'pk_enquiry_createdAt'     => (string) time(),
        ]);

        return response()->json([
            'message' => 'Your question has been submitted! Our technical team will get back to you shortly.',
        ], 201);
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:150',
            'email'   => 'required|email|max:160',
            'phone'   => 'nullable|string|max:40',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|min:5|max:3000',
        ]);

        ContactForm::create([
            'contact_name'       => trim($validated['name']),
            'contact_email'      => trim($validated['email']),
            'contact_phone'      => $validated['phone'] ?? null,
            'contact_subject'    => $validated['subject'] ?? 'Shop / Bulk Kit Enquiry',
            'contact_message'    => trim($validated['message']),
            'contact_created_at' => (string) time(),
        ]);

        return response()->json([
            'message' => 'Thank you for reaching out! Our ViLab Shop team will contact you soon.',
        ], 201);
    }
}
