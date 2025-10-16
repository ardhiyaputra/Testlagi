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
        'location',
        'quota',
        'regular_quota',
        'regular_price',
        'vip_quota',
        'vip_price',
        'payment_methods',
        'category',
    ];

    // Relasi ke tiket
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}