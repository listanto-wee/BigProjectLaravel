@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Data Pelanggan</h1>
            <p class="text-sm text-slate-500">Kelola identitas penyewa, akun terhubung, dan riwayat sewa.</p>
        </div>
        <a href="{{ route('customers.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-slate-900 text-white text-sm font-medium rounded-lg hover:bg-slate-800">
            + Tambah Pelanggan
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

    <form method="GET" action="{{ route('customers.index') }}" class="mb-4 flex gap-2">
        <input type="text"
               name="search"
               value="{{ $search }}"
               placeholder="Cari kode, nama, no. HP, email, atau no. identitas..."
               class="w-full sm:w-96 rounded-lg border-slate-300 shadow-sm text-sm focus:border-slate-500 focus:ring-slate-500">
        <button type="submit"
                class="px-4 py-2 bg-slate-800 text-white text-sm rounded-lg hover:bg-slate-700">
            Cari
        </button>
        @if ($search)
            <a href="{{ route('customers.index') }}"
               class="px-4 py-2 bg-slate-200 text-slate-700 text-sm rounded-lg hover:bg-slate-300">
                Reset
            </a>
        @endif
    </form>

    <div class="bg-white border border-slate-200 rounded-xl overflow-x-auto shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3 text-left">Kode</th>
                    <th class="px-4 py-3 text-left">Nama & Identitas</th>
                    <th class="px-4 py-3 text-left">Kontak</th>
                    <th class="px-4 py-3 text-left">Akun Login</th>
                    <th class="px-4 py-3 text-center">Riwayat</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-slate-700">
                @forelse ($customers as $customer)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-900">
                            {{ $customer->customer_code }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-semibold text-slate-900">{{ $customer->name }}</div>
                            <div class="text-xs text-slate-500">NIK/ID: {{ $customer->identity_number }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div>{{ $customer->phone }}</div>
                            <div class="text-xs text-slate-500">{{ $customer->email ?? '-' }}</div>
                        </td>
                        <td class="px-4 py-3">
                            @if ($customer->user)
                                <span class="px-2 py-1 text-xs rounded-full bg-blue-50 text-blue-700 font-medium">
                                    {{ $customer->user->email }}
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-slate-100 text-slate-600">
                                    Walk-in (Tanpa Akun)
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center text-xs">
                            <span class="block">Booking: <strong>{{ $customer->bookings_count }}</strong></span>
                            <span class="block">Order: <strong>{{ $customer->orders_count }}</strong></span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('customers.show', $customer) }}"
                               class="text-sky-600 hover:underline font-medium">Detail</a>
                            <a href="{{ route('customers.edit', $customer) }}"
                               class="text-amber-600 hover:underline font-medium">Edit</a>
                            <form action="{{ route('customers.destroy', $customer) }}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline font-medium">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                            Belum ada data pelanggan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $customers->links() }}
    </div>
</div>
@endsection