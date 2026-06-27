<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kontak extends Model
{
    protected $table = 'kontak';

    protected $primaryKey = 'id_kontak';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'subjek',
        'pesan'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}