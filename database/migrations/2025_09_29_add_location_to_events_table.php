<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
        'is_hidden',
        'event_date',
        'location',          // ✅ TAMBAHKAN INI
        'quota',
        'regular_quota',
        'regular_price',
        'vip_quota',
        'vip_price',
        'payment_methods',   // ✅ FIX: harusnya payment_methods (jamak), bukan payment_method
    ];

    // 🔥 Relasi ke tiket
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}