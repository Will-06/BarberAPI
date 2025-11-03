<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Haircut extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'name',
        'description',
        'featured_image_url',
        'is_published',
        'like_count',
        'favorite_count',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'like_count' => 'integer',
        'favorite_count' => 'integer',
    ];

    // RELACIONES
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function images()
    {
        return $this->hasMany(HaircutImage::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'haircut_tag');
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function favoriteListItems()
    {
        return $this->hasMany(FavoriteListItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    // MÉTODOS
    public function getAverageRatingAttribute(): float
    {
        return (float) $this->reviews()->avg('rating') ?: 0;
    }

    public function getReviewCountAttribute(): int
    {
        return $this->reviews()->count();
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('like_count', '>', 10)
                    ->orWhere('favorite_count', '>', 5);
    }

    public function incrementLikeCount(): void
    {
        $this->increment('like_count');
    }

    public function decrementLikeCount(): void
    {
        $this->decrement('like_count');
    }

    public function incrementFavoriteCount(): void
    {
        $this->increment('favorite_count');
    }

    public function decrementFavoriteCount(): void
    {
        $this->decrement('favorite_count');
    }

    public function isLikedBy(User $user): bool
    {
        return $this->likes()->where('user_id', $user->id)->exists();
    }

    public function getLikeTypeForUser(User $user): ?string
    {
        $like = $this->likes()->where('user_id', $user->id)->first();
        return $like ? $like->type : null;
    }
}