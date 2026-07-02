<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class MeterReading extends Model
{
    protected $fillable = [
        'house_id',
        'user_id',
        'reading_value',
        'previous_reading',
        'reading_date',
        'billing_period',
        'billing_year',
        'latitude',
        'longitude',
        'unique_hash',
        'notes',
        'is_synced_from_offline',
        'sync_batch_id',
    ];

    protected $casts = [
        'reading_date'    => 'date',
        'reading_value'   => 'decimal:2',
        'previous_reading'=> 'decimal:2',
        'latitude'        => 'decimal:7',
        'longitude'       => 'decimal:7',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($reading) {
            if (empty($reading->unique_hash)) {
                $reading->unique_hash = Str::uuid();
            }
        });
    }

    public function house(): BelongsTo
    {
        return $this->belongsTo(House::class);
    }

    public function reader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getUnitsConsumedAttribute(): float
    {
        return max(0, $this->reading_value - ($this->previous_reading ?? $this->reading_value));
    }
}