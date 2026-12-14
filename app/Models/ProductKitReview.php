<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductKitReview extends Model
{
    protected $table = 'productKit_reviews';
    protected $primaryKey = 'pk_review_id';
    public $timestamps = false;

    protected $fillable = [
        'pk_review_productKit_id',
        'pk_review_rating',
        'pk_review_name',
        'pk_review_email',
        'pk_review_title',
        'pk_review_text',
        'pk_review_verified',
        'pk_review_status',
        'pk_review_createdAt',
    ];

    public function productKit()
    {
        return $this->belongsTo(ProductKit::class, 'pk_review_productKit_id', 'productKit_id');
    }
}

