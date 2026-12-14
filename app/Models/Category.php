<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'category_id';

    protected $fillable = [
        'category_sku',
        'category_name',
        'category_image',
        'category_description',
        'category_tag',
        'category_meta_title',
        'category_meta_desc',
        'category_meta_keywords',
        'category_status',
        'order',
        'category_created_at',
        'category_updated_at',
    ];
}
