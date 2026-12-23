<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'product_code',
        'product_name',
        'category',
        'unit',
        'purchase_price',
        'selling_price',
        'opening_stock',
        'minimum_stock',
    ];
}
