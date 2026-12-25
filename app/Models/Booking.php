<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $fillable = [
        'motorcycle_id',
        'mechanic_id',
        'booking_date',
        'booking_time',
        'queue_number',
        'complaint',
        'status',
        'mechanic_notes',
        'odometer',
        'next_service_date',
        'next_service_km',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'next_service_date' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    public function motorcycle(): BelongsTo
    {
        return $this->belongsTo(Motorcycle::class);
    }

    public function mechanic(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mechanic_id');
    }

    public function bookingSpareparts(): HasMany
    {
        return $this->hasMany(BookingSparepart::class);
    }

    public function spareparts(): BelongsToMany
    {
        return $this->belongsToMany(Sparepart::class, 'booking_spareparts')
            ->withPivot(['quantity', 'price'])
            ->withTimestamps();
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(BookingStatusLog::class);
    }
}
