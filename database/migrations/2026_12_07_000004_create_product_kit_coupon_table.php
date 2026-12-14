<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('productKit_coupon')) {
            Schema::create('productKit_coupon', function (Blueprint $table) {
                $table->increments('pk_coupon_id');
                $table->string('pk_coupon_name', 125);
                $table->integer('pk_coupon_type');
                $table->text('pk_course_store_ids');
                $table->string('pk_coupon_discount_amt', 100);
                $table->string('pk_coupon_discount_percentage', 255);
                $table->integer('pk_coupon_status')->default(0);
                $table->string('pk_coupon_expire_on', 50)->nullable();
                $table->string('pk_coupon_createdAt', 50)->nullable();
                $table->string('pk_coupon_updatedAt', 50)->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('productKit_coupon');
    }
};
