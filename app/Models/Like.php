<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'haircut_id',
        'type',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function haircut()
    {
        return $this->belongsTo(Haircut::class);
    }

    public function isLike(): bool
    {
        return $this->type === 'like';
    }

    public function isLove(): bool
    {
        return $this->type === 'love';
    }
}