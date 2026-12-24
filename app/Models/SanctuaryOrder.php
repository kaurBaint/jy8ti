<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SanctuaryOrder extends Model
{
    protected $fillable = [
        'items',
        'promo_code',
        'subtotal',
        'discount',
        'total',
    ];

    protected $casts = [
        'items' => 'array',
    ];
}
