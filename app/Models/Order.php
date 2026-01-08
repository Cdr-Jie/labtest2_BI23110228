<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_email',
        'size',
        'toppings',
        'total',
    ];

    // Automatically cast toppings JSON to array
    protected $casts = [
        'toppings' => 'array',
    ];
}
