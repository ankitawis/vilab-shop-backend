<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductKitCart extends Model
{
    protected $table = 'productKit_cart';
    protected $primaryKey = 'cartId';
    public $timestamps = false;

    protected $fillable = [
        'cartConsumerId',
        'cartConsumerType',
        'cartProductId',
        'cartOriginalPrice',
        'cartOfferPrice',
        'cartProductQuantity',
        'createdAt',
    ];

    public function productKit()
    {
        return $this->belongsTo(ProductKit::class, 'cartProductId', 'productKit_id');
    }
}

