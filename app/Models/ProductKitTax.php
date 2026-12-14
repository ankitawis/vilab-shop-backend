<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductKitTax extends Model
{
    protected $table = 'productkit_tax';
    protected $primaryKey = 'productkit_tax_id';
    public $timestamps = false;

    protected $fillable = [
        'productkit_tax_name',
        'productkit_tax_percentage',
        'productkit_tax_status',
    ];
}

