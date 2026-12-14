<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductKitEnquiry extends Model
{
    protected $table = 'productKit_enquiries';
    protected $primaryKey = 'pk_enquiry_id';
    public $timestamps = false;

    protected $fillable = [
        'pk_enquiry_productKit_id',
        'pk_enquiry_name',
        'pk_enquiry_email',
        'pk_enquiry_phone',
        'pk_enquiry_question',
        'pk_enquiry_answer',
        'pk_enquiry_status',
        'pk_enquiry_createdAt',
    ];

    public function productKit()
    {
        return $this->belongsTo(ProductKit::class, 'pk_enquiry_productKit_id', 'productKit_id');
    }
}

