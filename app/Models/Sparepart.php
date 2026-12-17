<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sparepart extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
    ];

    public function bookingSpareparts(): HasMany
    {
        return $this->hasMany(BookingSparepart::class);
    }

    public function bookings(): BelongsToMany
    {
        return $this->belongsToMany(Booking::class, 'booking_spareparts')
            ->withPivot(['quantity', 'price'])
            ->withTimestamps();
    }
}
