<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FavoriteList extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'is_private',
    ];

    protected $casts = [
        'is_private' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(FavoriteListItem::class);
    }

    public function haircuts()
    {
        return $this->belongsToMany(Haircut::class, 'favorite_list_items');
    }

    public function scopePublic($query)
    {
        return $query->where('is_private', false);
    }

    public function scopePrivate($query)
    {
        return $query->where('is_private', true);
    }

    public function addHaircut(Haircut $haircut): FavoriteListItem
    {
        return $this->items()->create(['haircut_id' => $haircut->id]);
    }

    public function removeHaircut(Haircut $haircut): bool
    {
        return $this->items()->where('haircut_id', $haircut->id)->delete() > 0;
    }

    public function containsHaircut(Haircut $haircut): bool
    {
        return $this->items()->where('haircut_id', $haircut->id)->exists();
    }

    public function getHaircutsCountAttribute(): int
    {
        return $this->items()->count();
    }
}