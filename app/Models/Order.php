<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'customer_id', 'created_by', 'order_code',
        'start_date', 'end_date', 'total_price', 'deposit',
        'status', 'returned_at', 'notes',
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

    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function totalPaid()
    {
        return $this->payments()->where('status', 'paid')->sum('amount');
    }

    public function remainingPayment()
    {
        return max(0, $this->total_price - $this->totalPaid());
    }
}
