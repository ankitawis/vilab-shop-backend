<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductKitTransactionDetail extends Model
{
    protected $table = 'productKit_transaction_details';
    protected $primaryKey = 'prodKitPurchaseId';
    public $timestamps = false;

    protected $fillable = [
        'prodKitPurchase_kit_id',
        'prodKitPurchase_consumer_id',
        'prodKitPurchase_order_id',
        'prodKitPurchase_transaction_id',
        'prodKitPurchase_payment_amount',
        'prodKitPurchase_payment_gateway',
        'prodKitPurchase_payment_status',
        'prodKitPurchase_payment_createdAt',
    ];
}

