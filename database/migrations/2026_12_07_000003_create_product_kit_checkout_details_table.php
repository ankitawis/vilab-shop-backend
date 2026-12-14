<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('productKit_checkout_details')) {
            Schema::create('productKit_checkout_details', function (Blueprint $table) {
                $table->increments('pk_checkout_id');
                $table->longText('pcd_product_details');
                $table->integer('pcd_user_id');
                $table->string('pcd_first_name', 250);
                $table->string('pcd_last_name', 250);
                $table->string('pcd_phone_no', 250);
                $table->string('pcd_email', 250);
                $table->text('pcd_address_line1');
                $table->text('pcd_address_line2')->nullable();
                $table->string('pcd_city', 250);
                $table->string('pcd_state', 250);
                $table->string('pcd_country', 250);
                $table->string('pcd_zip_code', 250);
                $table->text('pcd_order_notes')->nullable();
                $table->integer('pcd_coupon_id')->nullable();
                $table->string('pcd_coupon_name', 100)->nullable();
                $table->string('pcd_coupon_discount_amt', 100)->nullable();
                $table->string('pcd_shipping_type', 250);
                $table->string('pcd_shipping_amount', 600);
                $table->string('pcd_final_order_price', 100);
                $table->integer('pcd_order_status');
                $table->string('pcd_createdAt', 50);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('productKit_checkout_details');
    }
};
