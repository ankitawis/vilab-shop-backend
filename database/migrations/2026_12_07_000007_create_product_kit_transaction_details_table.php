<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('productKit_transaction_details')) {
            Schema::create('productKit_transaction_details', function (Blueprint $table) {
                $table->increments('prodKitPurchaseId');
                $table->integer('prodKitPurchase_kit_id');
                $table->integer('prodKitPurchase_consumer_id');
                $table->text('prodKitPurchase_order_id');
                $table->text('prodKitPurchase_transaction_id');
                $table->string('prodKitPurchase_payment_amount', 100);
                $table->string('prodKitPurchase_payment_gateway', 100);
                $table->string('prodKitPurchase_payment_status', 100);
                $table->string('prodKitPurchase_payment_createdAt', 50);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('productKit_transaction_details');
    }
};
