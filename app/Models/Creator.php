<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Creator extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'avatar',
        'bio',
        'is_featured',
        'followers_count',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($creator) {
            if (empty($creator->slug)) {
                $creator->slug = Str::slug($creator->name);
            }
        });

        static::updating(function ($creator) {
            if ($creator->isDirty('name')) {
                $creator->slug = Str::slug($creator->name);
            }
        });
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function upcomingEvents()
    {
        return $this->hasMany(Event::class)
            ->where('is_hidden', false)
            ->where('event_date', '>=', now())
            ->orderBy('event_date', 'asc');
    }

    public function pastEvents()
    {
        return $this->hasMany(Event::class)
            ->where('is_hidden', false)
            ->where('event_date', '<', now())
            ->orderBy('event_date', 'desc');
    }

    public function followers()
    {
        return $this->belongsToMany(User::class, 'creator_user')
            ->withTimestamps();
    }

    public function isFollowedBy($userId)
    {
        return $this->followers()->where('user_id', $userId)->exists();
    }

    public function toggleFollow($userId)
    {
        if ($this->isFollowedBy($userId)) {
        
            $this->followers()->detach($userId);
            $this->decrement('followers_count');
            return false; 
        } else {
         
            $this->followers()->attach($userId);
            $this->increment('followers_count');
            return true; 
        }
    }

    public function getAvatarUrlAttribute()
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        
        $initial = strtoupper(substr($this->name, 0, 1));
        return "https://ui-avatars.com/api/?name=" . urlencode($this->name) . "&size=200&background=random";
    }
}