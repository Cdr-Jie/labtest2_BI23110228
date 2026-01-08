<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'valid_until',
    ];

    // Cast valid_until to a date
    protected $casts = [
        'valid_until' => 'date',
    ];
}
