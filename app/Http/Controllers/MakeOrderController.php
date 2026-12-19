<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\MakeOrder;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MakeOrderController extends Controller
{
    public function store(Request $request)
    {
        // 1. Ambil pelanggan dari session login


        $customer = Customer::where(
            'id',
            session('id')
        )->firstOrFail();

        // 2. Validasi input dari halaman detail produk
        $validated = $request->validate([
            'start_date' => [
                'required',
                'date',
                'after_or_equal:today'
            ],

            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date'
            ],

            'items' => [
                'required',
                'array',
                'min:1'
            ],

            'items.*.product_id' => [
                'required',
                'exists:products,id'
            ],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:1'
            ],
        ]);

        // 3. Hitung durasi sewa
        $days = Carbon::parse($validated['start_date'])
            ->diffInDays(Carbon::parse($validated['end_date'])) + 1;

        // 4. Simpan transaksi
        $order = DB::transaction(function () use (
            $validated,
            $days,
            $customer
        ) {

            $totalPrice = 0;
            $detailsPayload = [];

            foreach ($validated['items'] as $item) {

                $product = Product::lockForUpdate()
                    ->findOrFail($item['product_id']);

                $quantity = (int) $item['quantity'];
                $pricePerDay = (float) $product->price_per_day;

                // Hitung subtotal
                $subtotal = $pricePerDay * $days * $quantity;

                $totalPrice += $subtotal;

                $detailsPayload[] = [
                    'product_id'    => $product->id,
                    'quantity'      => $quantity,
                    'price_per_day' => $pricePerDay,
                    'subtotal'      => $subtotal,
                ];
            }

            // Buat order utama
            $order = MakeOrder::create([
                'customer_id' => $customer->id,

                'created_by' => Auth::id()
                    ?? session('user_id'),

                'order_code' => 'ORD-' . strtoupper(Str::random(6)),

                'start_date' => $validated['start_date'],
                'end_date'   => $validated['end_date'],

                'total_price' => $totalPrice,

                'deposit' => 0,

                // Sesuaikan status awal transaksi pelanggan
                'status' => 'draft',

                'notes' => null,
            ]);

            // Simpan detail barang
            $order->details()->createMany($detailsPayload);

            return $order;
        });


        // 5. Kembali dengan informasi transaksi
        return redirect()
            ->back()
            ->with('success', 'Order berhasil dibuat. Kode order: ' . $order->order_code);
    }

    public function cancel($id)
{
    // Cari customer berdasarkan akun yang sedang login
    $customer = Customer::where('id', session('id'))->firstOrFail();

    // Cari order milik customer tersebut
    $order = MakeOrder::where('id', $id)
        ->where('customer_id', $customer->id)
        ->firstOrFail();

    // Batalkan hanya order yang belum berlangsung
    if (!in_array($order->status, ['draft', 'confirmed'])) {
        return back()->with('error', 'Pesanan tidak dapat dibatalkan.');
    }

    // Ubah status menjadi cancelled
    $order->update([
        'status' => 'cancelled'
    ]);

    return back()->with('success', 'Pesanan berhasil dibatalkan.');
}
}
