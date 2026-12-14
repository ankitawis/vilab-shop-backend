<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductKitCoupon extends Model
{
    protected $table      = 'productKit_coupon';
    protected $primaryKey = 'pk_coupon_id';
    public    $timestamps = false;

    // pk_coupon_type values
    const TYPE_COURSE  = 1; // course-specific coupon
    const TYPE_KIT     = 2; // product-kit coupon
    const TYPE_GLOBAL  = 3; // global: applies to ALL courses

    // pk_coupon_status values
    const STATUS_ACTIVE   = 0;
    const STATUS_INACTIVE = 1;

    protected $fillable = [
        'pk_coupon_name',
        'pk_coupon_type',
        'pk_course_store_ids',
        'pk_coupon_discount_amt',
        'pk_coupon_discount_percentage',
        'pk_coupon_expire_on',
        'pk_coupon_status',
        'pk_coupon_createdAt',
        'pk_coupon_updatedAt',
    ];

    // â”€â”€ Scopes â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    public function scopeActive($query)
    {
        return $query->where('pk_coupon_status', self::STATUS_ACTIVE);
    }

    public function scopeGlobal($query)
    {
        return $query->where('pk_coupon_type', self::TYPE_GLOBAL);
    }

    public function scopeCourseSpecific($query)
    {
        return $query->where('pk_coupon_type', self::TYPE_COURSE);
    }

    public function scopeProductKit($query)
    {
        return $query->where('pk_coupon_type', self::TYPE_KIT);
    }

    // â”€â”€ Helpers â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

    /**
     * Returns true if this coupon is currently expired.
     */
    public function isExpired(): bool
    {
        if (!$this->pk_coupon_expire_on) {
            return false;
        }
        $raw = trim((string) $this->pk_coupon_expire_on);
        $ts  = ctype_digit($raw) ? intval($raw) : strtotime($raw);
        return ($ts !== false && time() > $ts);
    }

    /**
     * Returns true if this coupon applies to the given course ID.
     * Global coupons always return true.
     */
    public function appliesToCourse(int|string $courseId): bool
    {
        if ($this->pk_coupon_type === self::TYPE_GLOBAL) {
            return true;
        }
        $ids = array_map('trim', explode(',', $this->pk_course_store_ids ?? ''));
        return in_array((string) $courseId, $ids, true);
    }

    /**
     * Returns the resolved flat discount amount for a given price.
     * If the coupon is percentage-based, it calculates from $price.
     * Flat amount takes priority if both are set.
     */
    public function resolveDiscountAmount(float $price): float
    {
        $amt = floatval($this->pk_coupon_discount_amt ?? 0);
        $pct = floatval($this->pk_coupon_discount_percentage ?? 0);

        if ($amt > 0) {
            return min($amt, $price);
        }
        if ($pct > 0) {
            return min(round($price * ($pct / 100), 2), $price);
        }
        return 0;
    }
}

