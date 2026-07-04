<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'condition',
        'price',
        'promo_price',

        // FLASH SALE
        'is_flash_sale',
        'flash_price',
        'flash_start_at',
        'flash_end_at',

        'stock',
        'image',
        'description',
        'is_promo',
        'is_favorite',
        'is_new',
    ];

    protected $casts = [
        'price' => 'integer',
        'promo_price' => 'integer',

        'is_flash_sale' => 'boolean',
        'flash_price' => 'integer',
        'flash_start_at' => 'datetime',
        'flash_end_at' => 'datetime',

        'stock' => 'integer',
        'is_promo' => 'boolean',
        'is_favorite' => 'boolean',
        'is_new' => 'boolean',
    ];

    protected $appends = [
        'image_url',
    ];

    /**
     * URL gambar
     */
    public function getImageUrlAttribute()
{
    if (!$this->image) {
        return null;
    }

    return request()->getSchemeAndHttpHost() .
        '/storage/' . $this->image;
}

    /**
     * Status Flash Sale otomatis
     */
    public function getIsFlashSaleAttribute($value)
    {
        // Switch admin mati
        if (!$value) {
            return false;
        }

        $now = now();

        // Belum mulai
        if ($this->flash_start_at && $now->lt($this->flash_start_at)) {
            return false;
        }

        // Sudah selesai
        if ($this->flash_end_at && $now->gt($this->flash_end_at)) {
            return false;
        }

        return true;
    }

    /**
     * Relasi Order Item
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}