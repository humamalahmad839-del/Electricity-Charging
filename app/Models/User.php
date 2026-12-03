<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes;

    // protected $guard_name = 'api';
    /**
     * الحقول المسموح بتعبئتها بالجملة (Mass Assignment)
     */
    protected $fillable = [
        'full_name',
        'email',
        'fcm_token',
        'phone',
        'phone_verified_at',
        'email_verified_at',
        'status',
        'password',
    ];

    /**
     * الحقول المخفية من الاستجابات البرمجية (API Responses)
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * تحويل أنواع البيانات
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'phone_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    public function devices()
    {
        return $this->hasMany(UserDevice::class);
    }
}
