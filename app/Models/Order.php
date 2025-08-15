<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // The order items are stored in a serialized JSON format
    protected $casts = [
        'items' => 'array',
    ];

    protected $fillable = ['user_id', 'total_price', 'items'];
}