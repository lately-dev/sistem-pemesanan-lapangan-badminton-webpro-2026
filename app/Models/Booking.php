<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'customer_id',
        'court_id',
        'booking_date',
        'start_time',
        'end_time',
        'racket_quantity',
        'court_price',
        'racket_price',
        'total_price',
        'status',
        'payment_deadline',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'payment_deadline' => 'datetime',
        'court_price' => 'decimal:2',
        'racket_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function court()
    {
        return $this->belongsTo(Court::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
