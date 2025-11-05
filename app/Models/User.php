<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'is_admin'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'is_admin' => 'boolean',
    ];

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    // ✅ TAMBAHAN: Relasi following creators
    public function followingCreators()
    {
        return $this->belongsToMany(Creator::class, 'creator_user')
            ->withTimestamps();
    }

    // Check if user is following a creator
    public function isFollowing($creatorId)
    {
        return $this->followingCreators()->where('creator_id', $creatorId)->exists();
    }
}