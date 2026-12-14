<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Consumer;
use App\Models\ProductKit;
use App\Models\ProductKitCoupon;
use App\Models\ProductKitFaq;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ShopApiAndAdminTest extends TestCase
{
    use RefreshDatabase;

    private function seedSampleKit(array $overrides = []): ProductKit
    {
        return ProductKit::create(array_merge([
            'productKit_Sku'             => 'robo-starter-kit',
            'productKit_image'           => json_encode([['productKit_image' => 'https://vilab.co.in/assets/panelImagesUpload/productkit/77.png']]),
            'productKit_image_alt'       => 'Robotics Starter Kit',
            'productKit_Name'            => 'Robotics Starter Kit Pro',
            'productKit_mrp'             => 1999,
            'productKit_price'           => 1299,
            'productKit_skill_level'     => 'Beginner',
            'productKit_category'        => json_encode(['robotics', 'sensors']),
            'productKitShipping_amount'  => '0',
            'productKit_stock_qty'       => 15,
            'productKit_Short_Desc'      => '<p>Hands-on DIY robotics starter kit.</p>',
            'productKit_Stock_Status'    => 1,
            'productKit_Discount_Desc'   => 'Save 35%',
            'productKit_Sec1_Heading'    => 'Overview',
            'productKit_Sec1_Body'       => json_encode([['productKit_Sec1_Image_Title' => 'Arduino Brain', 'productKit_Sec1_Image_Alt' => 'Board', 'productKit_Sec1_Image' => 'assets/panelImagesUpload/productkit/77.png']]),
            'productKit_Sec2_Heading'    => 'Applications',
            'productKit_Sec2_Body'       => json_encode([]),
            'productKit_Sec3_Heading'    => 'Course Projects',
            'productKit_Sec3_Body'       => json_encode([]),
            'productKit_Sec3_Desc'       => 'Includes guided project manuals',
            'productKit_Sec4_Heading'    => 'Why Choose',
            'productKit_Sec4_Body'       => json_encode([]),
            'productKit_Sec4_Desc'       => 'Tested hardware',
            'productKit_Sec5_Heading'    => 'Video Walkthrough',
            'productKit_Sec5__Youtube_links' => json_encode([['productKit_Sec5__Youtube_links' => 'https://www.youtube.com/watch?v=30uB8OVbRM8']]),
            'productKit_Meta_Title'      => 'Robotics Starter Kit',
            'productKit_Meta_Desc'       => 'Shop Robotics Starter Kit',
            'productKit_Meta_Keyword'    => 'robotics,kit',
            'productKit_Status'          => 0,
            'productKit_CreatedAt'       => (string) time(),
            'productKit_UpdatedAt'       => (string) time(),
        ], $overrides));
    }

    public function test_admin_login_and_admin_shop_pages_load(): void
    {
        $admin = Admin::create([
            'admin_name'       => 'Shop Admin',
            'admin_email'      => 'shopadmin@vilab.co.in',
            'admin_phone'      => '9999999999',
            'admin_password'   => Hash::make('secret123'),
            'admin_created_at' => (string) time(),
            'admin_status'     => 0,
        ]);

        $this->get('/admin/login')->assertStatus(200)->assertSee('Admin Panel Login');

        $this->post('/admin/login', [
            'adminCredentials' => 'shopadmin@vilab.co.in',
            'adminPassword'    => 'secret123',
        ])->assertRedirect('/admin/dashboard');

        $this->actingAs($admin, 'admin');
        $this->seedSampleKit();

        $this->get('/admin/dashboard')->assertStatus(200)->assertSee('ViLab Shop Dashboard');
        $this->get('/admin/product-kits')->assertStatus(200)->assertSee('Robotics Starter Kit Pro');
        $this->get('/admin/product-kits/faqs')->assertStatus(200);
        $this->get('/admin/product-kits/coupons')->assertStatus(200);
        $this->get('/admin/product-kits/orders-list')->assertStatus(200);
        $this->get('/admin/product-kits/purchase-transactions')->assertStatus(200);
        $this->get('/admin/product-kits/reviews')->assertStatus(200);
        $this->get('/admin/product-kits/enquiries')->assertStatus(200);
    }

    public function test_public_catalog_reviews_and_enquiries_apis(): void
    {
        $kit = $this->seedSampleKit();

        ProductKitFaq::create([
            'prodKit_faq_productKit_id' => $kit->productKit_id,
            'prodKit_faqs_ques'         => 'Is battery included?',
            'prodKit_faqs_answer'       => 'Yes, 9V holder included.',
            'prodKit_faqs_status'       => 0,
            'prodKit_faqs_createdAt'    => (string) time(),
            'prodKit_faqs_updatedAt'    => (string) time(),
        ]);

        $this->getJson('/api/v1/shop/home')
            ->assertStatus(200)
            ->assertJsonPath('totalKits', 1)
            ->assertJsonPath('categories.1.slug', 'electronics')
            ->assertJsonPath('categories.3.slug', 'robotics')
            ->assertJsonPath('heroBanners.0.image', '/assets/images/shop-banners/banner1.webp');

        $this->getJson('/api/v1/shop/kits?category=robotics&sort=discount')
            ->assertStatus(200)
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('items.0.sku', 'robo-starter-kit');

        $this->getJson('/api/v1/shop/kits/robo-starter-kit')
            ->assertStatus(200)
            ->assertJsonPath('kit.name', 'Robotics Starter Kit Pro')
            ->assertJsonPath('faqs.0.question', 'Is battery included?')
            ->assertJsonPath('kit.youtubeVideos.0', 'https://www.youtube.com/embed/30uB8OVbRM8');

        $this->postJson('/api/v1/shop/kits/robo-starter-kit/reviews', [
            'name'   => 'Aarav',
            'rating' => 5,
            'title'  => 'Awesome kit',
            'text'   => 'Worked cleanly out of the box!',
        ])->assertStatus(201)->assertJsonPath('review.rating', 5);

        $this->postJson('/api/v1/shop/kits/robo-starter-kit/enquiries', [
            'name'     => 'Priya',
            'email'    => 'priya@example.com',
            'question' => 'Do you support bulk school orders?',
        ])->assertStatus(201);

        $this->postJson('/api/v1/shop/contact', [
            'name'    => 'School Coordinator',
            'email'   => 'school@example.com',
            'message' => 'Need 50 robotics kits quote.',
        ])->assertStatus(201);
    }

    public function test_auth_cart_coupon_and_free_checkout_order_flow(): void
    {
        $this->assertFalse(Schema::hasTable('students'));

        $kit = $this->seedSampleKit([
            'productKit_mrp'   => 1000,
            'productKit_price' => 500,
        ]);

        ProductKitCoupon::create([
            'pk_coupon_name'                => 'FREE100',
            'pk_coupon_type'                => ProductKitCoupon::TYPE_KIT,
            'pk_course_store_ids'           => (string) $kit->productKit_id,
            'pk_coupon_discount_amt'        => 0,
            'pk_coupon_discount_percentage' => 100,
            'pk_coupon_status'              => ProductKitCoupon::STATUS_ACTIVE,
            'pk_coupon_createdAt'           => (string) time(),
        ]);

        // Legacy plaintext consumer login works cleanly through ConsumerAuthService
        Consumer::create([
            'consumer_name'             => 'Legacy Buyer',
            'consumer_email'            => 'legacy@example.com',
            'consumer_phone_no'         => '9800000000',
            'consumer_address'          => '',
            'consumer_shipping_address' => '',
            'consumer_zipcode'          => '',
            'consumer_password'         => 'legacy123',
            'consumer_status'           => 0,
            'consumer_createdAt'        => (string) time(),
            'consumer_updatedAt'        => (string) time(),
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email'    => 'legacy@example.com',
            'password' => 'legacy123',
        ])->assertStatus(200)->assertJsonPath('user.userType', 'consumer');

        $register = $this->postJson('/api/v1/auth/register', [
            'name'     => 'Rohan Verma',
            'email'    => 'rohan@example.com',
            'phone'    => '9876543210',
            'password' => 'secret123',
        ])->assertStatus(201);

        $token = $register->json('token');
        $headers = ['Authorization' => 'Bearer ' . $token];

        $this->getJson('/api/v1/auth/me', $headers)
            ->assertStatus(200)
            ->assertJsonPath('user.email', 'rohan@example.com')
            ->assertJsonPath('user.userType', 'consumer');

        $this->putJson('/api/v1/auth/profile', [
            'name'    => 'Rohan Verma Updated',
            'phone'   => '9876543211',
            'address' => 'Salt Lake',
            'zipcode' => '700091',
        ], $headers)->assertStatus(200)->assertJsonPath('user.name', 'Rohan Verma Updated');

        $addRes = $this->postJson('/api/v1/cart/items', [
            'productId' => $kit->productKit_id,
            'quantity'  => 2,
        ], $headers)->assertStatus(200)->assertJsonPath('subtotal', 1000);

        $cartId = $addRes->json('items.0.cartId');

        $this->postJson('/api/v1/cart/apply-coupon', [
            'couponCode' => 'FREE100',
        ], $headers)->assertStatus(200)->assertJsonPath('cart.total', 0);

        $orderRes = $this->postJson('/api/v1/checkout/razorpay-order', [
            'firstName'    => 'Rohan',
            'lastName'     => 'Verma',
            'phone'        => '9876543210',
            'email'        => 'rohan@example.com',
            'addressLine1' => '22B Baker Street',
            'city'         => 'Kolkata',
            'state'        => 'West Bengal',
            'country'      => 'India',
            'zipCode'      => '700001',
            'couponCode'   => 'FREE100',
        ], $headers)->assertStatus(200)->assertJsonPath('freeOrder', true);

        $checkoutId = $orderRes->json('checkoutId');

        $this->getJson('/api/v1/orders', $headers)
            ->assertStatus(200)
            ->assertJsonPath('orders.0.id', $checkoutId)
            ->assertJsonPath('orders.0.paymentStatus', 'Paid');

        $this->getJson("/api/v1/orders/{$checkoutId}", $headers)
            ->assertStatus(200)
            ->assertJsonPath('order.items.0.quantity', 2);

        // Cart should now be empty & stock reduced by 2
        $this->getJson('/api/v1/cart', $headers)->assertStatus(200)->assertJsonPath('cartCount', 0);
        $this->assertEquals(13, $kit->fresh()->productKit_stock_qty);
    }

    public function test_token_exchange_creates_consumer_from_verified_vilab_auth(): void
    {
        Http::fake([
            'http://127.0.0.1:8000/api/v1/auth/me' => Http::sequence()
                ->push([
                    'success' => true,
                    'user'    => [
                        'id'    => 254,
                        'name'  => 'SSO ViLab User',
                        'email' => 'sso_user@vilab.co.in',
                        'phone' => '9876500001',
                    ],
                ], 200)
                ->push(['message' => 'Unauthenticated.'], 401),
        ]);

        $res = $this->postJson('/api/v1/auth/exchange', [], [
            'Authorization' => 'Bearer mock-vilab-token',
        ])->assertStatus(200)
            ->assertJsonPath('user.email', 'sso_user@vilab.co.in');

        $shopToken = $res->json('token');
        $this->getJson('/api/v1/cart', ['Authorization' => 'Bearer ' . $shopToken])->assertStatus(200);

        $this->postJson('/api/v1/auth/exchange', [], [
            'Authorization' => 'Bearer bad-token',
        ])->assertStatus(422);
    }
}
