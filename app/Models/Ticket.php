<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'event_id',
        'class',
        'quantity',
        'payment_method',
        'status',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Generate QR Code data per ticket quantity
    public function getQrDataAttribute()
    {
        $qrCodes = [];
        for ($i = 1; $i <= $this->quantity; $i++) {
            $qrCodes[] = json_encode([
                'ticket_id' => $this->id,
                'ticket_number' => $i,
                'user_id' => $this->user_id,
                'user_name' => $this->user->name,
                'event_id' => $this->event_id,
                'event_title' => $this->event->title,
                'class' => $this->class,
                'status' => $this->status,
            ]);
        }
        return $qrCodes;
    }
}
