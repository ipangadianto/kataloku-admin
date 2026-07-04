<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'invoice',
        'subtotal',
        'shipping_cost',
        'total',
        'payment_method',
        'status',
        'notes',
    ];

    protected $casts = [
        'subtotal' => 'integer',
        'shipping_cost' => 'integer',
        'total' => 'integer',
        'status' => 'integer',
    ];

    protected $with = [
        'customer',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIP
    |--------------------------------------------------------------------------
    */

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSOR
    |--------------------------------------------------------------------------
    */

    public function getStatusTextAttribute()
    {
        return match ($this->status) {

            0 => 'Menunggu Konfirmasi',

            1 => 'Diproses',

            2 => 'Dikirim',

            3 => 'Selesai',

            4 => 'Dibatalkan',

            default => 'Unknown',
        };
    }
}