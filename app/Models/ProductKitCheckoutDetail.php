<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductKitCheckoutDetail extends Model
{
    protected $table = 'productKit_checkout_details';
    protected $primaryKey = 'pk_checkout_id';
    public $timestamps = false;

    protected $fillable = [
        'pcd_product_details',
        'pcd_user_id',
        'pcd_first_name',
        'pcd_last_name',
        'pcd_phone_no',
        'pcd_email',
        'pcd_address_line1',
        'pcd_address_line2',
        'pcd_city',
        'pcd_state',
        'pcd_country',
        'pcd_zip_code',
        'pcd_order_notes',
        'pcd_coupon_id',
        'pcd_coupon_name',
        'pcd_coupon_discount_amt',
        'pcd_shipping_type',
        'pcd_shipping_amount',
        'pcd_final_order_price',
        'pcd_order_status',
        'pcd_createdAt',
    ];
}

