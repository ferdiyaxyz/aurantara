<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'parfum_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parfum()
    {
        return $this->belongsTo(Parfum::class, 'parfum_id');
    }
}