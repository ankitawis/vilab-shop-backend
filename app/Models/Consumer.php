<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Consumer extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'consumer';
    protected $primaryKey = 'consumer_id';
    public $timestamps = false;

    protected $fillable = [
        'consumer_name',
        'consumer_email',
        'consumer_phone_no',
        'consumer_address',
        'consumer_shipping_address',
        'consumer_zipcode',
        'consumer_password',
        'consumer_status',
        'consumer_createdAt',
        'consumer_updatedAt',
    ];

    protected $hidden = [
        'consumer_password',
    ];

    public function getAuthPassword(): string
    {
        return (string) $this->consumer_password;
    }
}
