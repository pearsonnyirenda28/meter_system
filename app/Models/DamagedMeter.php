<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DamagedMeter extends Model
{
    protected $fillable = [
        'house_id','reported_by','description','photo_path','status','reported_at'
    ];

    protected $casts = ['reported_at' => 'datetime'];

    public function house(): BelongsTo
    {
        return $this->belongsTo(House::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending'     => 'bg-yellow-100 text-yellow-800',
            'in_progress' => 'bg-blue-100 text-blue-800',
            'fixed'       => 'bg-green-100 text-green-800',
            default       => 'bg-gray-100 text-gray-800'
        };
    }
}