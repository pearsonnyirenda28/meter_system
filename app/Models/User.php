<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'is_active',
        'ward_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_active'         => 'boolean',
    ];

    public function readings(): HasMany
    {
        return $this->hasMany(MeterReading::class);
    }

    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // add to the class
public function devices()
{
    return $this->hasMany(Device::class);
}

public function getDeviceLimitAttribute(): int
{
    return match ($this->role) {
        'admin'      => 10,   // virtually unlimited
        'supervisor' => 2,
        'reader'     => 1,
        default      => 1,
    };
}
}