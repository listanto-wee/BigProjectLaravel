<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MakeOrder extends Model
{
    use SoftDeletes;

    // Menggunakan tabel orders yang sama
    protected $table = 'orders';

    protected $fillable = [
        'customer_id',
        'created_by',
        'order_code',
        'start_date',
        'end_date',
        'total_price',
        'deposit',
        'status',
        'returned_at',
        'notes',
    ];

    protected $casts = [
        'start_date'  => 'date',
        'end_date'    => 'date',
        'returned_at' => 'datetime',
        'total_price' => 'decimal:2',
        'deposit'     => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function details()
    {
        return $this->hasMany(OrderDetail::class, 'order_id', 'id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
