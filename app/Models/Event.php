<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'creator_id', 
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

    public function creator()
    {
        return $this->belongsTo(Creator::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/default-event.jpg'); 
    }

    public function getPaymentMethodsArrayAttribute()
    {
        return json_decode($this->payment_methods, true) ?? [];
    }

    public function getIsUpcomingAttribute()
    {
        return $this->event_date >= now();
    }

    public function getFormattedDateAttribute()
    {
        return $this->event_date->format('d M Y, H:i');
    }
}