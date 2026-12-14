<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Admin extends Authenticatable
{
    use HasFactory, HasApiTokens, Notifiable;

    protected $table = 'admin';
    protected $primaryKey = 'admin_id';
    public $timestamps = false;

    protected $fillable = [
        'admin_otp',
        'admin_name',
        'admin_email',
        'admin_phone',
        'admin_password',
        'admin_created_at',
        'admin_status',
    ];

    protected $hidden = [
        'admin_password',
        'admin_otp',
    ];

    protected function casts(): array
    {
        return [
            'admin_status' => 'integer',
        ];
    }

    public function getAuthPassword(): string
    {
        return (string) $this->admin_password;
    }
}
