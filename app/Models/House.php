<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class House extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'account_number',
        'customer_name',
        'address',
        'suburb',
        'city',
        'phone',
        'email',
        'meter_serial',
        'status',
        'rate_per_unit',
        'standing_charge',
        'ward_id',
        'submitted_by',
    ];

    protected $casts = [
        'rate_per_unit'   => 'decimal:4',
        'standing_charge' => 'decimal:2',
    ];

    // Relationships
    public function readings(): HasMany
    {
        return $this->hasMany(MeterReading::class);
    }

    public function latestReading()
    {
        return $this->readings()->latest('reading_date')->first();
    }

    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class);
    }

    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    // Helpers
    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'active'    => 'bg-green-100 text-green-800',
            'inactive'  => 'bg-gray-100 text-gray-800',
            'suspended' => 'bg-red-100 text-red-800',
            'pending'   => 'bg-yellow-100 text-yellow-800',
            default     => 'bg-gray-100 text-gray-800',
        };
    }

    public function getTotalAmountDueAttribute(): float
    {
        return $this->readings()->where('status', 'billed')->sum('amount_due');
    }
}