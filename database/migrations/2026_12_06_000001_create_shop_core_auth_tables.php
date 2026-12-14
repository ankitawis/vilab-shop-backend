<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('admin')) {
            Schema::create('admin', function (Blueprint $table) {
                $table->increments('admin_id');
                $table->string('admin_otp', 255)->nullable();
                $table->string('admin_name', 255);
                $table->string('admin_email', 255);
                $table->string('admin_phone', 255)->default('');
                $table->text('admin_password');
                $table->text('admin_created_at')->nullable();
                $table->integer('admin_status')->default(0);
            });
        }

        if (!Schema::hasTable('consumer')) {
            Schema::create('consumer', function (Blueprint $table) {
                $table->increments('consumer_id');
                $table->string('consumer_name', 100);
                $table->string('consumer_email', 125);
                $table->string('consumer_phone_no', 255)->default('');
                $table->string('consumer_address', 225)->default('');
                $table->string('consumer_shipping_address', 500)->default('');
                $table->string('consumer_zipcode', 50)->default('');
                $table->text('consumer_password');
                $table->integer('consumer_status')->default(1);
                $table->string('consumer_createdAt', 50)->default('');
                $table->string('consumer_updatedAt', 50)->default('');
            });
        }

        if (!Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->increments('category_id');
                $table->string('category_sku', 255);
                $table->string('category_name', 100)->unique();
                $table->text('category_image')->nullable();
                $table->text('category_description')->nullable();
                $table->string('category_tag', 50)->nullable();
                $table->string('category_meta_title', 255)->default('');
                $table->string('category_meta_desc', 500)->default('');
                $table->string('category_meta_keywords', 255)->default('');
                $table->integer('category_status')->default(0);
                $table->unsignedInteger('order')->nullable()->default(0);
                $table->text('category_created_at')->nullable();
                $table->text('category_updated_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('contactForm')) {
            Schema::create('contactForm', function (Blueprint $table) {
                $table->increments('contact_id');
                $table->string('contact_name', 150);
                $table->string('contact_email', 160);
                $table->string('contact_phone', 40)->nullable();
                $table->string('contact_subject', 255)->nullable();
                $table->text('contact_message');
                $table->string('contact_created_at', 50)->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('contactForm');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('consumer');
        Schema::dropIfExists('admin');
    }
};
