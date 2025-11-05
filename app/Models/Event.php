<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'creator_id', // ✅ TAMBAHAN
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

    protected $casts = [
        'event_date' => 'datetime',
        'is_hidden' => 'boolean',
    ];

    // Relasi ke creator
    public function creator()
    {
        return $this->belongsTo(Creator::class);
    }

    // Relasi ke tiket
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    // Get image URL
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/default-event.jpg'); // Fallback image
    }

    // Get payment methods as array
    public function getPaymentMethodsArrayAttribute()
    {
        return json_decode($this->payment_methods, true) ?? [];
    }

    // Check if event is upcoming
    public function getIsUpcomingAttribute()
    {
        return $this->event_date >= now();
    }

    // Get formatted date
    public function getFormattedDateAttribute()
    {
        return $this->event_date->format('d M Y, H:i');
    }
}