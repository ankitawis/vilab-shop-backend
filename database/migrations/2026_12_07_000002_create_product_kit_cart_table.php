<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('productKit_cart')) {
            Schema::create('productKit_cart', function (Blueprint $table) {
                $table->increments('cartId');
                $table->integer('cartConsumerId');
                $table->integer('cartConsumerType');
                $table->integer('cartProductId');
                $table->double('cartOriginalPrice');
                $table->double('cartOfferPrice');
                $table->integer('cartProductQuantity')->default(1);
                $table->integer('createdAt');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('productKit_cart');
    }
};
