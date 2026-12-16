<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'name',
        'brand',
        'model',
        'description',
        'specifications',
        'price_per_day',
        'stock',
        'image',
    ];

    protected $casts = [
        'specifications' => 'array',
        'price_per_day' => 'decimal:2',
        'stock' => 'integer',
    ];
}