<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar_url',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // RELACIONES
    public function haircuts()
    {
        return $this->hasMany(Haircut::class, 'admin_id');
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function favoriteLists()
    {
        return $this->hasMany(FavoriteList::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function appointmentMessages()
    {
        return $this->hasMany(AppointmentMessage::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'admin_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    // MÉTODOS
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isClient(): bool
    {
        return $this->role === 'client';
    }

    public function hasLiked(Haircut $haircut): bool
    {
        return $this->likes()->where('haircut_id', $haircut->id)->exists();
    }

    public function hasReviewed(Haircut $haircut): bool
    {
        return $this->reviews()->where('haircut_id', $haircut->id)->exists();
    }

    public function getDefaultFavoriteList()
    {
        return $this->favoriteLists()->firstOrCreate([
            'name' => 'Mis Favoritos',
            'is_private' => true,
        ]);
    }
}