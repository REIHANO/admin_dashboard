<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
    'name',
    'product',
    'quantity',
    'total_price',
    'status',
    ];
}
