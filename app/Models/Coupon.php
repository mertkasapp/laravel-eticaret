<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable=[
        "code",
        "discount_amount",
        "valid_from",
        "valid_to",
        "is_active"
    ];

}

