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

    // Auto-generate slug saat create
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

    // Relasi ke events
    public function events()
    {
        return $this->hasMany(Event::class);
    }

    // Event yang akan datang (event_date >= now)
    public function upcomingEvents()
    {
        return $this->hasMany(Event::class)
            ->where('is_hidden', false)
            ->where('event_date', '>=', now())
            ->orderBy('event_date', 'asc');
    }

    // Event yang sudah lewat (event_date < now)
    public function pastEvents()
    {
        return $this->hasMany(Event::class)
            ->where('is_hidden', false)
            ->where('event_date', '<', now())
            ->orderBy('event_date', 'desc');
    }

    // Relasi followers (many to many)
    public function followers()
    {
        return $this->belongsToMany(User::class, 'creator_user')
            ->withTimestamps();
    }

    // Check apakah user sudah follow creator ini
    public function isFollowedBy($userId)
    {
        return $this->followers()->where('user_id', $userId)->exists();
    }

    // Toggle follow/unfollow
    public function toggleFollow($userId)
    {
        if ($this->isFollowedBy($userId)) {
            // Unfollow
            $this->followers()->detach($userId);
            $this->decrement('followers_count');
            return false; // Not following anymore
        } else {
            // Follow
            $this->followers()->attach($userId);
            $this->increment('followers_count');
            return true; // Now following
        }
    }

    // Get avatar URL
    public function getAvatarUrlAttribute()
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        
        // Default avatar dengan initial
        $initial = strtoupper(substr($this->name, 0, 1));
        return "https://ui-avatars.com/api/?name=" . urlencode($this->name) . "&size=200&background=random";
    }
}