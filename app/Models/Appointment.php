<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'haircut_id',
        'custom_image_url',
        'custom_description',
        'status',
        'appointment_date',
        'expires_at',
    ];

    protected $casts = [
        'status' => 'string',
        'appointment_date' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function haircut()
    {
        return $this->belongsTo(Haircut::class);
    }

    public function messages()
    {
        return $this->hasMany(AppointmentMessage::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<', now());
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function approve(): bool
    {
        return $this->update(['status' => 'approved']);
    }

    public function reject(): bool
    {
        return $this->update(['status' => 'rejected']);
    }

    public function markAsExpired(): bool
    {
        return $this->update(['expires_at' => now()]);
    }

    public function hasCustomRequest(): bool
    {
        return !empty($this->custom_description) || !empty($this->custom_image_url);
    }
}