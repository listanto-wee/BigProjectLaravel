@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-6 space-y-6 text-slate-800">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Order {{ $order->order_code }}</h1>
            <p class="text-sm text-slate-400">Pelanggan: {{ $order->customer->name ?? '-' }} | Status: <strong class="uppercase text-white">{{ $order->status }}</strong></p>
        </div>
        <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-slate-200 text-slate-800 text-sm rounded-lg hover:bg-slate-300">
            Kembali ke List Order
        </a>
    </div>

    @if (session('success'))
        <div class="p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-lg font-semibold text-slate-800">Rincian Barang Disewa</h2>
            <p class="text-xs text-slate-500">
                Periode: {{ optional($order->start_date)->format('d M Y') }} s/d {{ optional($order->end_date)->format('d M Y') }}
                @if ($order->returned_at)
                    | Dikembalikan: {{ $order->returned_at->format('d M Y H:i') }}
                @endif
            </p>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-600">
                        <tr>
                            <th class="px-3 py-2 text-left">Produk</th>
                            <th class="px-3 py-2 text-center">Qty</th>
                            <th class="px-3 py-2 text-right">Harga/Hari</th>
                            <th class="px-3 py-2 text-right">Subtotal</th>
                            <th class="px-3 py-2 text-left">Kondisi Kembali</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($order->details as $detail)
                            <tr>
                                <td class="px-3 py-2 font-medium">{{ $detail->product->name ?? 'Produk #' . $detail->product_id }}</td>
                                <td class="px-3 py-2 text-center">{{ $detail->quantity }}</td>
                                <td class="px-3 py-2 text-right">Rp{{ number_format($detail->price_per_day, 0, ',', '.') }}</td>
                                <td class="px-3 py-2 text-right font-semibold">Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                <td class="px-3 py-2 text-xs">{{ $detail->return_condition ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t pt-4 flex flex-wrap justify-between gap-4 text-sm">
                <div>Total Biaya: <strong>Rp{{ number_format($order->total_price, 0, ',', '.') }}</strong></div>
                <div>Terbayar: <strong class="text-emerald-700">Rp{{ number_format($order->totalPaid(), 0, ',', '.') }}</strong></div>
                <div>Sisa Tagihan: <strong class="text-amber-700">Rp{{ number_format($order->remainingPayment(), 0, ',', '.') }}</strong></div>
            </div>
        </div>

        <div class="space-y-6">
            {{-- Update Status Order --}}
            <form action="{{ route('orders.update', $order) }}" method="POST" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-3">
                @csrf
                @method('PUT')
                <h2 class="font-semibold text-slate-800">Ubah Status Order</h2>
                <select name="status" class="w-full rounded-lg border-slate-300 text-sm">
                    @foreach (['draft', 'confirmed', 'ongoing', 'completed', 'cancelled'] as $st)
                        <option value="{{ $st }}" @selected($order->status === $st)>{{ strtoupper($st) }}</option>
                    @endforeach
                </select>
                <textarea name="notes" rows="2" placeholder="Catatan..." class="w-full rounded-lg border-slate-300 text-sm">{{ old('notes', $order->notes) }}</textarea>
                <button type="submit" class="w-full py-2 bg-slate-800 text-white text-sm rounded-lg hover:bg-slate-700">
                    Simpan Status
                </button>
            </form>

            {{-- Catat Pembayaran --}}
            <form action="{{ route('orders.payments.store', $order) }}" method="POST" enctype="multipart/form-data" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-3">
                @csrf
                <h2 class="font-semibold text-slate-800">Catat Pembayaran</h2>
                <input type="number" name="amount" min="1" step="1000" placeholder="Nominal (Rp)" required class="w-full rounded-lg border-slate-300 text-sm">
                <select name="payment_method" required class="w-full rounded-lg border-slate-300 text-sm">
                    <option value="tunai">Tunai</option>
                    <option value="transfer">Transfer</option>
                </select>
                <input type="datetime-local" name="payment_date" value="{{ now()->format('Y-m-d\TH:i') }}" required class="w-full rounded-lg border-slate-300 text-sm">
                <select name="status" required class="w-full rounded-lg border-slate-300 text-sm">
                    <option value="paid">Paid (Lunas/Diterima)</option>
                    <option value="pending">Pending</option>
                    <option value="failed">Failed</option>
                </select>
                <input type="file" name="proof" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs text-slate-600">
                <button type="submit" class="w-full py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
                    Simpan Pembayaran
                </button>
            </form>

            {{-- Proses Pengembalian --}}
            <form action="{{ route('orders.return', $order) }}" method="POST" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-3">
                @csrf
                <h2 class="font-semibold text-slate-800">Proses Pengembalian</h2>
                <select name="return_condition" required class="w-full rounded-lg border-slate-300 text-sm">
                    <option value="good">Baik (Good)</option>
                    <option value="damaged">Rusak (Damaged)</option>
                    <option value="incomplete">Tidak Lengkap (Incomplete)</option>
                </select>
                <textarea name="return_notes" rows="2" placeholder="Catatan kondisi barang..." class="w-full rounded-lg border-slate-300 text-sm"></textarea>
                <button type="submit" class="w-full py-2 bg-emerald-600 text-white text-sm rounded-lg hover:bg-emerald-700">
                    Konfirmasi Pengembalian
                </button>
            </form>
        </div>
    </div>

    {{-- Riwayat Pembayaran --}}
    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-800 mb-3">Riwayat Pembayaran</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-600">
                    <tr>
                        <th class="px-3 py-2 text-left">Kode</th>
                        <th class="px-3 py-2 text-left">Tanggal</th>
                        <th class="px-3 py-2 text-left">Metode</th>
                        <th class="px-3 py-2 text-right">Nominal</th>
                        <th class="px-3 py-2 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($order->payments as $payment)
                        <tr>
                            <td class="px-3 py-2 font-mono text-xs">{{ $payment->payment_code }}</td>
                            <td class="px-3 py-2 text-xs">{{ optional($payment->payment_date)->format('d M Y H:i') }}</td>
                            <td class="px-3 py-2 uppercase text-xs">{{ $payment->payment_method }}</td>
                            <td class="px-3 py-2 text-right font-medium">Rp{{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td class="px-3 py-2 text-center uppercase text-xs font-semibold">{{ $payment->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 py-4 text-center text-slate-500">Belum ada pembayaran tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
