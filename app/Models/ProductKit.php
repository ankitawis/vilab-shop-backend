<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductKit extends Model
{
    use HasFactory;

    protected $table = 'productKit';
    protected $primaryKey = 'productKit_id';
    public $timestamps = false;

    // Status Constants
    const STATUS_ACTIVE   = 0;
    const STATUS_INACTIVE = 1;

    // Stock Status Constants
    const STOCK_IN_STOCK     = 1;
    const STOCK_OUT_OF_STOCK = 2;

    protected $fillable = [
        'productKit_Sku',
        'productKit_image',
        'productKit_image_alt',
        'productKit_Name',
        'productKit_mrp',
        'productKit_price',
        'productKit_skill_level',
        'productKit_category',
        'productKitShipping_amount',
        'productKit_stock_qty',
        'productKit_Short_Desc',
        'productKit_Stock_Status',
        'productKit_Discount_Desc',
        'productKit_Sec1_Heading',
        'productKit_Sec1_Body',
        'productKit_Sec2_Heading',
        'productKit_Sec2_Body',
        'productKit_Sec3_Heading',
        'productKit_Sec3_Body',
        'productKit_Sec3_Desc',
        'productKit_Sec4_Heading',
        'productKit_Sec4_Body',
        'productKit_Sec4_Desc',
        'productKit_Sec5_Heading',
        'productKit_Sec5__Youtube_links',
        'productKit_Meta_Title',
        'productKit_Meta_Desc',
        'productKit_Meta_Keyword',
        'productKit_Status',
        'productKit_Schema',
        'productKit_CreatedAt',
        'productKit_UpdatedAt',
    ];

    protected $casts = [
        'productKit_id'             => 'integer',
        'productKit_mrp'            => 'float',
        'productKit_price'          => 'float',
        'productKitShipping_amount' => 'float',
        'productKit_stock_qty'      => 'integer',
        'productKit_Stock_Status'   => 'integer',
        'productKit_Status'         => 'integer',
    ];

    // â”€â”€ Scopes â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    public function scopeActive($query)
    {
        return $query->where('productKit_Status', self::STATUS_ACTIVE);
    }

    public function scopeInStock($query)
    {
        return $query->where('productKit_Stock_Status', self::STOCK_IN_STOCK);
    }

    // â”€â”€ Accessors & Helpers â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    /**
     * Get decoded category list as an array.
     */
    public function getCategoriesListAttribute(): array
    {
        if (empty($this->productKit_category)) {
            return [];
        }
        $decoded = json_decode($this->productKit_category, true);
        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Get decoded images array.
     */
    public function getImagesListAttribute(): array
    {
        if (empty($this->productKit_image)) {
            return [];
        }
        $decoded = json_decode($this->productKit_image, true);
        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Get primary first image url or fallback placeholder.
     */
    public function getPrimaryImageAttribute(): string
    {
        $images = $this->images_list;
        if (!empty($images) && isset($images[0]['productKit_image'])) {
            return $images[0]['productKit_image'];
        }
        return asset('assets/images/carousel-image-1.jpg');
    }

    /**
     * Check if product kit is currently active.
     */
    public function getIsActiveAttribute(): bool
    {
        return (int) $this->productKit_Status === self::STATUS_ACTIVE;
    }

    /**
     * Check if product kit is currently in stock.
     */
    public function getIsInStockAttribute(): bool
    {
        return (int) $this->productKit_Stock_Status === self::STOCK_IN_STOCK;
    }

    /**
     * Decode section bodies safely.
     */
    public function getSection1ItemsAttribute(): array
    {
        return !empty($this->productKit_Sec1_Body) ? (json_decode($this->productKit_Sec1_Body, true) ?: []) : [];
    }

    public function getSection2ItemsAttribute(): array
    {
        return !empty($this->productKit_Sec2_Body) ? (json_decode($this->productKit_Sec2_Body, true) ?: []) : [];
    }

    public function getSection3ItemsAttribute(): array
    {
        return !empty($this->productKit_Sec3_Body) ? (json_decode($this->productKit_Sec3_Body, true) ?: []) : [];
    }

    public function getSection4ItemsAttribute(): array
    {
        return !empty($this->productKit_Sec4_Body) ? (json_decode($this->productKit_Sec4_Body, true) ?: []) : [];
    }

    public function getSection5ItemsAttribute(): array
    {
        return !empty($this->productKit_Sec5__Youtube_links) ? (json_decode($this->productKit_Sec5__Youtube_links, true) ?: []) : [];
    }
}

