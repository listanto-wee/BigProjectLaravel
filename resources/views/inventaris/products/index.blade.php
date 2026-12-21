{{-- Halaman daftar produk, memakai layout utama tim --}}
@extends('layouts.app')
@section('title', 'Produk')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
{{-- Judul halaman dan tombol tambah produk --}}
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold text-slate-800">Inventaris Produk</h1>
    <a href="{{ route('inventaris.products.create') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">
        + Tambah Produk
    </a>
</div>

{{-- Pesan berhasil atau gagal --}}
@if (session('success'))
    <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">{{ session('error') }}</div>
@endif

{{-- Form pencarian dan filter, pakai GET agar pilihannya muncul di URL --}}
<form method="GET" class="mb-4 flex flex-wrap gap-3">
    {{-- Kotak pencarian, kata kunci tetap tampil setelah dicari --}}
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, merek, atau model..."
           class="w-64 rounded-lg border border-slate-300 px-3 py-2 text-sm">
    {{-- Pilihan kategori diambil dari data produk --}}
    <select name="category" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <option value="">Semua kategori</option>
        @foreach ($categories as $c)
            <option value="{{ $c }}" @selected(request('category') === $c)>{{ $c }}</option>
        @endforeach
    </select>
    <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm text-white hover:bg-slate-700">Cari</button>
</form>

{{-- Tabel produk, bisa digeser ke samping di layar kecil --}}
<div class="overflow-x-auto rounded-xl bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        {{-- Judul kolom --}}
        <thead class="bg-slate-50 text-slate-700">
            <tr>
                <th class="px-4 py-3">Foto</th>
                <th class="px-4 py-3">Produk</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3">Harga / hari</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="text-slate-700">
            {{-- Tampilkan produk satu per satu, @empty dipakai jika data kosong --}}
            @forelse ($products as $p)
                <tr class="border-t border-slate-100">
                    <td class="px-4 py-3">
                        {{-- Tampilkan foto, kalau tidak ada tampilkan kotak abu-abu --}}
                        @if ($p->image)
                            <img src="{{ asset('storage/' . $p->image) }}" class="h-12 w-12 rounded object-cover">
                        @else
                            <div class="h-12 w-12 rounded bg-slate-200"></div>
                        @endif
                    </td>
                    {{-- Nama, merek, dan model --}}
                    <td class="px-4 py-3">
                        <div class="font-medium">{{ $p->name }}</div>
                        <div class="text-xs text-slate-500">{{ $p->brand }} {{ $p->model }}</div>
                    </td>
                    <td class="px-4 py-3">{{ $p->category }}</td>
                    {{-- Format harga dengan pemisah ribuan titik --}}
                    <td class="px-4 py-3">Rp {{ number_format($p->price_per_day, 0, ',', '.') }}</td>
                    {{-- Tombol aksi: detail, edit, hapus --}}
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="{{ route('inventaris.products.show', $p) }}" class="mr-3 font-medium text-sky-600">Detail</a>
                        <a href="{{ route('inventaris.products.edit', $p) }}" class="mr-3 text-amber-600">Edit</a>
                        {{-- Muncul konfirmasi dulu sebelum produk dihapus --}}
                        <form action="{{ route('inventaris.products.destroy', $p) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus produk ini?')">
                            @csrf
                            {{-- Meniru method DELETE karena form HTML tidak mendukungnya --}}
                            @method('DELETE')
                            <button class="text-red-600">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada produk.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Navigasi halaman (pagination) --}}
<div class="mt-4">{{ $products->links() }}</div>
</div>
@endsection
