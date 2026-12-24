<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SanctuaryBooking extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'full_name',
        'email',
        'phone',
    ];
}
