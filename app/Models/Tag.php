<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function haircuts()
    {
        return $this->belongsToMany(Haircut::class, 'haircut_tag');
    }

    public function scopePopular($query, $limit = 10)
    {
        return $query->withCount('haircuts')
                    ->orderBy('haircuts_count', 'desc')
                    ->limit($limit);
    }

    public function getHaircutsCountAttribute(): int
    {
        return $this->haircuts()->count();
    }
}