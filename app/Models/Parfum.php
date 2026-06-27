<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parfum extends Model
{
    protected $table = 'parfum';

    protected $fillable = [
        'nama_parfum',
        'deskripsi',
        'price',
        'stok',
        'volume',
        'kategori',
        'aroma_utama',
        'gambar'
    ];

    public function reviews()
    {
        return $this->hasMany(Review::class, 'parfum_id');
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class, 'parfum_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'parfum_id');
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class, 'parfum_id');
    }
}