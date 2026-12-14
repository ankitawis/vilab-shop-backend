<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('productKit')) {
            Schema::create('productKit', function (Blueprint $table) {
                $table->increments('productKit_id');
                $table->text('productKit_image');
                $table->string('productKit_image_alt', 50);
                $table->string('productKit_Name', 225);
                $table->integer('productKit_mrp');
                $table->integer('productKit_price');
                $table->enum('productKit_skill_level', ['Beginner', 'Intermediate', 'Advanced', 'Expert'])->nullable();
                $table->string('productKit_category', 255)->nullable();
                $table->string('productKitShipping_amount', 50)->default('0');
                $table->integer('productKit_stock_qty');
                $table->text('productKit_Short_Desc')->nullable();
                $table->integer('productKit_Stock_Status');
                $table->string('productKit_Discount_Desc', 225);
                $table->text('productKit_Sec1_Heading')->nullable();
                $table->longText('productKit_Sec1_Body')->nullable();
                $table->text('productKit_Sec2_Heading')->nullable();
                $table->longText('productKit_Sec2_Body')->nullable();
                $table->text('productKit_Sec3_Heading')->nullable();
                $table->longText('productKit_Sec3_Body')->nullable();
                $table->text('productKit_Sec3_Desc')->nullable();
                $table->text('productKit_Sec4_Heading')->nullable();
                $table->longText('productKit_Sec4_Body')->nullable();
                $table->text('productKit_Sec4_Desc')->nullable();
                $table->text('productKit_Sec5_Heading');
                $table->text('productKit_Sec5__Youtube_links')->nullable();
                $table->text('productKit_Meta_Title');
                $table->text('productKit_Meta_Desc');
                $table->text('productKit_Meta_Keyword');
                $table->integer('productKit_Status')->default(1);
                $table->text('productKit_Sku');
                $table->text('productKit_Schema')->nullable();
                $table->string('productKit_CreatedAt', 50);
                $table->string('productKit_UpdatedAt', 50);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('productKit');
    }
};
