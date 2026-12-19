@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6 space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">{{ $customer->name }}</h1>
            <p class="text-sm text-slate-500">Kode: {{ $customer->customer_code }}</p>
        </div>
        <div class="space-x-2">
            <a href="{{ route('customers.edit', $customer) }}"
               class="px-4 py-2 bg-amber-500 text-white text-sm rounded-lg hover:bg-amber-600">Edit</a>
            <a href="{{ route('customers.index') }}"
               class="px-4 py-2 bg-slate-200 text-slate-700 text-sm rounded-lg hover:bg-slate-300">Kembali</a>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
        <div><span class="text-slate-500">No. Identitas:</span> <strong class="block">{{ $customer->identity_number }}</strong></div>
        <div><span class="text-slate-500">No. Telepon:</span> <strong class="block">{{ $customer->phone }}</strong></div>
        <div><span class="text-slate-500">Email:</span> <strong class="block">{{ $customer->email ?? '-' }}</strong></div>
        <div><span class="text-slate-500">Akun Terhubung:</span> <strong class="block">{{ $customer->user->email ?? 'Tidak ada' }}</strong></div>
        <div class="md:col-span-2"><span class="text-slate-500">Alamat:</span> <strong class="block">{{ $customer->address }}</strong></div>
    </div>

    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-800 mb-3">Riwayat Booking</h2>
        @if (\Illuminate\Support\Facades\Schema::hasTable('bookings'))
            @forelse ($customer->bookings as $booking)
                <div class="py-2 border-b last:border-b-0 flex justify-between text-sm">
                    <span>{{ $booking->booking_code ?? 'Booking #' . $booking->id }} ({{ $booking->start_date }} s/d {{ $booking->end_date }})</span>
                    <span class="font-medium uppercase text-xs px-2 py-1 rounded bg-slate-100">{{ $booking->status }}</span>
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada riwayat booking.</p>
            @endforelse
        @else
            <p class="text-sm text-slate-500">Fitur booking belum tersedia (tabel bookings belum dibuat).</p>
        @endif
    </div>

    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-800 mb-3">Riwayat Order / Transaksi</h2>
        @forelse ($customer->orders as $order)
            <div class="py-2 border-b last:border-b-0 flex justify-between text-sm">
                <span>{{ $order->order_code ?? 'Order #' . $order->id }} ({{ $order->start_date }} s/d {{ $order->end_date }})</span>
                <span class="font-medium uppercase text-xs px-2 py-1 rounded bg-slate-100">{{ $order->status }}</span>
            </div>
        @empty
            <p class="text-sm text-slate-500">Belum ada riwayat transaksi.</p>
        @endforelse
    </div>
</div>
@endsection