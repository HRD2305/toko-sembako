<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_name',
        'quantity',
        'purchase_price',
        'selling_price',
        'total_price',
        'profit',
        'customer_name',
        'customer_phone',
        'delivery_method',
        'customer_address',
        'status', // Kolom status harus ada di sini
    ];
}