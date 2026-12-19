<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ListModel;

class ListController extends Controller
{
    public function myorder($id)
    {

        $dataorder = ListModel::where('orders.customer_id', $id)
        ->join(
            'order_details',
            'orders.id',
            '=',
            'order_details.order_id'
        )
        ->join(
            'products',
            'order_details.product_id',
            '=',
            'products.id'
        )
        ->select(
            'orders.id as order_id',
            'orders.created_at',
            'orders.status',
            'orders.order_code',
            'orders.id',
            'products.category',
            'products.image',
            'products.name',
            'products.brand',
            'products.model',
            'order_details.quantity',
            'orders.start_date',
            'orders.end_date',
        )
        ->get();

    return view('home.order', compact('dataorder'));
    }
}

