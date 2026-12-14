<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductKitFaq extends Model
{
    use HasFactory;

    protected $table      = 'productKit_faqs';
    protected $primaryKey = 'prodKit_faqs_id';
    public $timestamps    = false;

    const STATUS_ACTIVE   = 0;
    const STATUS_INACTIVE = 1;

    protected $fillable = [
        'prodKit_faq_productKit_id',
        'prodKit_faqs_title',
        'prodKit_faqs_ques',
        'prodKit_faqs_answer',
        'prodKit_faqs_status',
        'prodKit_faqs_createdAt',
    ];

    /**
     * Relationship to parent ProductKit.
     */
    public function productKit()
    {
        return $this->belongsTo(ProductKit::class, 'prodKit_faq_productKit_id', 'productKit_id');
    }

    /**
     * Helper to get status text.
     */
    public function getStatusTextAttribute(): string
    {
        return $this->prodKit_faqs_status === self::STATUS_ACTIVE ? 'Active' : 'Inactive';
    }

    /**
     * Helper to check if active.
     */
    public function isActive(): bool
    {
        return (int) $this->prodKit_faqs_status === self::STATUS_ACTIVE;
    }
}


