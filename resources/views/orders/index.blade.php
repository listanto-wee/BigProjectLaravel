@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6 text-slate-800">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">List Order</h1>
            <p class="text-sm text-slate-400">Kelola transaksi persewaan, status order, pembayaran, dan pengembalian.</p>
        </div>
        <a href="{{ route('orders.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">
            + Buat Order Baru
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm">
            {{ session('error') }}
        </div>
    @endif

    <form method="GET" action="{{ route('orders.index') }}" class="mb-4 flex flex-wrap gap-2">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari kode order atau nama pelanggan..."
               class="w-full sm:w-72 rounded-lg border-slate-300 bg-white px-3 py-2 text-sm">

        <select name="status" class="rounded-lg border-slate-300 bg-white px-3 py-2 text-sm">
            <option value="">Semua Status</option>
            @foreach (['draft', 'confirmed', 'ongoing', 'completed', 'cancelled'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ strtoupper($st) }}</option>
            @endforeach
        </select>

        <button type="submit" class="px-4 py-2 bg-slate-800 text-white text-sm rounded-lg hover:bg-slate-700">
            Filter
        </button>
        <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-slate-200 text-slate-800 text-sm rounded-lg hover:bg-slate-300">
            Reset
        </a>
    </form>

    <div class="bg-white border border-slate-200 rounded-xl overflow-x-auto shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Kode Order</th>
                    <th class="px-4 py-3 text-left">Pelanggan</th>
                    <th class="px-4 py-3 text-left">Periode Sewa</th>
                    <th class="px-4 py-3 text-right">Total Biaya</th>
                    <th class="px-4 py-3 text-right">Sisa Bayar</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-slate-700">
                @forelse ($orders as $order)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-900">
                            {{ $order->order_code }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-semibold text-slate-900">{{ $order->customer->name ?? '-' }}</div>
                            <div class="text-xs text-slate-500">{{ $order->customer->customer_code ?? '' }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            {{ optional($order->start_date)->format('d M Y') }} - {{ optional($order->end_date)->format('d M Y') }}
                        </td>
                        <td class="px-4 py-3 text-right font-medium">
                            Rp{{ number_format($order->total_price, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-right font-medium text-amber-700">
                            Rp{{ number_format($order->remainingPayment(), 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-slate-100 text-slate-800 uppercase">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('orders.show', $order) }}" class="text-blue-600 hover:underline font-medium">
                                Detail
                            </a>
                            @if (! in_array($order->status, ['ongoing', 'completed'], true))
                                <form action="{{ route('orders.destroy', $order) }}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Hapus order ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline font-medium">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-slate-500">
                            Belum ada data order.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
</div>
@endsection
