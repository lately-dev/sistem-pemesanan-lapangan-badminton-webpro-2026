<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Court extends Model
{
    protected $fillable = [
        'name',
        'description',
        'image',
        'price_per_hour',
        'is_available',
    ];

    protected $casts = [
        'price_per_hour' => 'decimal:2',
        'is_available' => 'boolean',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
