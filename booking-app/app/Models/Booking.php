<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_email',
        'booking_date',
        'booking_type',
        'booking_slot',
        'start_time',
        'end_time',
        'start_datetime',
        'end_datetime',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
    ];
}
