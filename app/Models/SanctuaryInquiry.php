<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SanctuaryInquiry extends Model
{
    protected $fillable = [
        'kind',
        'subject',
        'name',
        'email',
        'message',
    ];
}
