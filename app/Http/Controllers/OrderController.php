<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['customer', 'details.product', 'payments'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($cq) use ($search) {
                        $cq->where('name', 'like', "%{$search}%")
                            ->orWhere('customer_code', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('orders.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id'         => ['required', 'exists:customers,id'],
            'start_date'          => ['required', 'date'],
            'end_date'            => ['required', 'date', 'after_or_equal:start_date'],
            'deposit'             => ['nullable', 'numeric', 'min:0'],
            'status'              => ['nullable', 'in:draft,confirmed,ongoing,completed,cancelled'],
            'items'               => ['required', 'array', 'min:1'],
            'items.*.product_id'  => ['required', 'exists:products,id'],
            'items.*.quantity'    => ['required', 'integer', 'min:1'],
            'notes'               => ['nullable', 'string'],
        ]);

        $days = Carbon::parse($validated['start_date'])
            ->diffInDays(Carbon::parse($validated['end_date'])) + 1;

        $order = DB::transaction(function () use ($validated, $days) {
            $totalPrice = 0;
            $detailsPayload = [];

            foreach ($validated['items'] as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                $pricePerDay = (float) $product->price_per_day;
                $quantity = (int) $item['quantity'];
                $subtotal = $pricePerDay * $days * $quantity;
                $totalPrice += $subtotal;

                $detailsPayload[] = [
                    'product_id'    => $product->id,
                    'quantity'      => $quantity,
                    'price_per_day' => $pricePerDay,
                    'subtotal'      => $subtotal,
                ];
            }

            $order = Order::create([
                'customer_id' => $validated['customer_id'],
                'created_by'  => Auth::id() ?? session('id'),
                'order_code'  => 'ORD-' . strtoupper(Str::random(6)),
                'start_date'  => $validated['start_date'],
                'end_date'    => $validated['end_date'],
                'total_price' => $totalPrice,
                'deposit'     => $validated['deposit'] ?? 0,
                'status'      => $validated['status'] ?? 'confirmed',
                'notes'       => $validated['notes'] ?? null,
            ]);

            $order->details()->createMany($detailsPayload);

            return $order;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Transaksi order berhasil dibuat.');
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'details.product', 'payments']);

        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $customers = Customer::orderBy('name')->get();
        $products = Product::orderBy('name')->get();
        $order->load('details.product');

        return view('orders.edit', compact('order', 'customers', 'products'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:draft,confirmed,ongoing,completed,cancelled'],
            'notes'  => ['nullable', 'string'],
        ]);

        $order->update($validated);

        return back()->with('success', 'Status order berhasil diperbarui.');
    }

    public function processReturn(Request $request, Order $order)
    {
        $validated = $request->validate([
            'return_condition' => ['required', 'in:good,damaged,incomplete'],
            'return_notes'     => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($order, $validated) {
            foreach ($order->details as $detail) {
                $detail->update([
                    'return_condition' => $validated['return_condition'],
                    'return_notes'     => $validated['return_notes'] ?? null,
                ]);
            }

            $order->update([
                'returned_at' => now(),
                'status'      => 'completed',
            ]);
        });

        return back()->with('success', 'Pengembalian barang berhasil diproses.');
    }

    public function destroy(Order $order)
    {
        if (in_array($order->status, ['ongoing', 'completed'], true)) {
            return back()->with('error', 'Order yang sedang berjalan atau sudah selesai tidak boleh dihapus.');
        }

        $order->delete();

        return redirect()
            ->route('orders.index')
            ->with('success', 'Order berhasil dihapus.');
    }
}
