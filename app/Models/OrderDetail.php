<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderDetail extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'quantity',
        'price_per_day', 'subtotal',
        'return_condition', 'return_notes',
    ];

    protected $casts = [
        'price_per_day' => 'decimal:2',
        'subtotal'      => 'decimal:2',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class); // sesuaikan kalau class-nya product (huruf kecil)
    }
}
