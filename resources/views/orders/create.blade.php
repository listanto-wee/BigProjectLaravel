@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-6 text-slate-800">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-white">Buat Transaksi Order</h1>
        <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-slate-200 text-slate-800 text-sm rounded-lg hover:bg-slate-300">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-4 p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('orders.store') }}" method="POST" class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-5">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Pelanggan *</label>
                <select name="customer_id" required class="w-full rounded-lg border-slate-300 text-sm">
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                            {{ $customer->customer_code }} - {{ $customer->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Status Awal</label>
                <select name="status" class="w-full rounded-lg border-slate-300 text-sm">
                    @foreach (['confirmed', 'draft', 'ongoing'] as $st)
                        <option value="{{ $st }}" @selected(old('status', 'confirmed') === $st)>{{ strtoupper($st) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Mulai *</label>
                <input type="date" name="start_date" value="{{ old('start_date', date('Y-m-d')) }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Selesai *</label>
                <input type="date" name="end_date" value="{{ old('end_date', date('Y-m-d')) }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Deposit / Uang Jaminan</label>
                <input type="number" name="deposit" min="0" step="1000" value="{{ old('deposit', 0) }}" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
        </div>

        <div class="border-t pt-4">
            <h2 class="text-base font-semibold text-slate-800 mb-3">Item Barang Disewa</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Produk *</label>
                    <select name="items[0][product_id]" required class="w-full rounded-lg border-slate-300 text-sm">
                        <option value="">-- Pilih Produk --</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" @selected(old('items.0.product_id') == $product->id)>
                                {{ $product->name }} (Rp{{ number_format($product->price_per_day, 0, ',', '.') }}/hari, Stok: {{ $product->stock }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah *</label>
                    <input type="number" name="items[0][quantity]" min="1" value="{{ old('items.0.quantity', 1) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Catatan</label>
            <textarea name="notes" rows="3" class="w-full rounded-lg border-slate-300 text-sm">{{ old('notes') }}</textarea>
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-slate-200 text-slate-800 text-sm rounded-lg">Batal</a>
            <button type="submit" class="px-5 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">
                Simpan Order
            </button>
        </div>
    </form>
</div>
@endsection
