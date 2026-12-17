<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Motorcycle extends Model
{
    protected $fillable = [
        'user_id',
        'plate_number',
        'brand',
        'model',
        'year',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function latestCompletedBooking(): HasOne
    {
        return $this->hasOne(Booking::class)->ofMany(
            ['booking_date' => 'max', 'id' => 'max'],
            function ($query) {
                $query->where('status', 'completed');
            }
        );
    }
}
