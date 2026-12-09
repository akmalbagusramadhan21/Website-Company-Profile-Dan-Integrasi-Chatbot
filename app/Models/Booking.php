<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
    'user_id',
    'name',
    'phone',
    'email',
    'address',
    'service',
    'price',
    'payment_method',
    'notes',
    'payment_proof',
    'status'
];
}
