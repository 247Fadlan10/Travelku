<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'bookings';

    public $timestamps = false;

    protected $fillable = [
        'customer_name',
        'contact',
        'package_name',
        'departure_date',
        'participants',
        'price_per_person',
        'status',
        'notes',
    ];
}