<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function store(Request $request, Order $order)
    {
        if (! in_array($order->status, ['confirmed', 'ongoing', 'completed'], true)) {
            return back()->with('error', 'Pembayaran hanya bisa dicatat untuk order yang sudah dikonfirmasi.');
        }

        $data = $request->validate([
            'amount'         => ['required', 'numeric', 'min:1'],
            'payment_method' => ['required', Rule::in(['tunai', 'transfer'])],
            'payment_date'   => ['required', 'date'],
            'status'         => ['required', Rule::in(['pending', 'paid', 'failed'])],
            'proof'          => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [], [
            'amount'         => 'nominal',
            'payment_method' => 'metode pembayaran',
            'payment_date'   => 'tanggal pembayaran',
            'proof'          => 'bukti pembayaran',
        ]);

        if ($data['status'] === 'paid' && $data['amount'] > $order->remainingPayment()) {
            return back()->withInput()->with('error', 'Nominal melebihi sisa tagihan order.');
        }

        $order->payments()->create([
            'payment_code'   => $this->nextPaymentCode(),
            'amount'         => $data['amount'],
            'payment_method' => $data['payment_method'],
            'payment_date'   => Carbon::parse($data['payment_date']),
            'status'         => $data['status'],
            'proof'          => $request->hasFile('proof')
                ? $request->file('proof')->store('payments', 'public')
                : null,
        ]);

        return back()->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function update(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['pending', 'paid', 'failed'])],
        ]);

        $order = $payment->order;

        if ($data['status'] === 'paid'
            && $payment->status !== 'paid'
            && $payment->amount > $order->remainingPayment()) {
            return back()->with('error', 'Nominal melebihi sisa tagihan order.');
        }

        $payment->update(['status' => $data['status']]);

        return back()->with('success', 'Status pembayaran diperbarui.');
    }

    public function destroy(Payment $payment)
    {
        if ($payment->status === 'paid') {
            return back()->with('error', 'Pembayaran yang sudah lunas tidak bisa dihapus. Ubah statusnya dulu jika memang salah catat.');
        }

        if ($payment->proof) {
            Storage::disk('public')->delete($payment->proof);
        }

        $payment->delete();

        return back()->with('success', 'Catatan pembayaran dihapus.');
    }

    private function nextPaymentCode(): string
    {
        $next = (Payment::max('id') ?? 0) + 1;

        return 'PAY-' . str_pad($next, 4, '0', STR_PAD_LEFT) . '-' . strtoupper(Str::random(2));
    }
}
