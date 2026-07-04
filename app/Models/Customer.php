<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Customer extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [

        'name',

        'email',

        'phone',

        'password',

        'address',

    ];

    protected $hidden = [

        'password',

        'remember_token',

    ];

    protected $casts = [

        'password' => 'hashed',

    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}