<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListModel extends Model
{
    protected $table = 'orders';

    public function order() { return $this->belongsTo(Order::class); }
    public function detailorder() { return $this->belongsTo(OrderDetail::class); }
    public function products() { return $this->belongsTo(Product::class); }
}
