<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactForm extends Model
{
    protected $table = 'contactForm';
    protected $primaryKey = 'contact_id';
    public $timestamps = false;

    protected $fillable = [
        'contact_name',
        'contact_email',
        'contact_phone',
        'contact_subject',
        'contact_message',
        'contact_created_at',
    ];
}
