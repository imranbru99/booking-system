<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'bookings';

    protected $fillable = ['who', 'when_at', 'service', 'confirmed'];

    protected $casts = ['when_at' => 'datetime', 'confirmed' => 'boolean'];
}
