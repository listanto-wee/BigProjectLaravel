@extends('layouts.app')
@section('title', 'Produk')

@section('content')
@include('inventaris._menu')
<div class="mb-6 flex items-center justify-between">
    <h1 class="judul text-2xl font-bold">Inventaris Produk</h1>
    <a href="{{ route('inventaris.products.create') }}" class="btn rounded-lg px-4 py-2 text-sm font-medium">
        + Tambah Produk
    </a>
</div>

<form method="GET" class="mb-4 flex flex-wrap gap-3">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, merek, atau model..."
           class="w-64 rounded-lg border border-slate-300 px-3 py-2 text-sm">
    <select name="category" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <option value="">Semua kategori</option>
        @foreach ($categories as $c)
            <option value="{{ $c }}" @selected(request('category') === $c)>{{ $c }}</option>
        @endforeach
    </select>
    <button class="btn rounded-lg px-4 py-2 text-sm">Cari</button>
</form>

<div class="overflow-x-auto rounded-xl bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        <thead style="background: var(--biru-muda)" class="text-slate-700">
            <tr>
                <th class="px-4 py-3">Foto</th>
                <th class="px-4 py-3">Produk</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3">Harga / hari</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $p)
                <tr class="border-t border-slate-100">
                    <td class="px-4 py-3">
                        @if ($p->image)
                            <img src="{{ asset('storage/' . $p->image) }}" class="h-12 w-12 rounded object-cover">
                        @else
                            <div class="h-12 w-12 rounded bg-slate-200"></div>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-medium">{{ $p->name }}</div>
                        <div class="text-xs text-slate-500">{{ $p->brand }} {{ $p->model }}</div>
                    </td>
                    <td class="px-4 py-3">{{ $p->category }}</td>
                    <td class="px-4 py-3">Rp {{ number_format($p->price_per_day, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('inventaris.products.show', $p) }}" class="judul mr-3 font-medium">Detail</a>
                        <a href="{{ route('inventaris.products.edit', $p) }}" class="mr-3 text-slate-600">Edit</a>
                        <form action="{{ route('inventaris.products.destroy', $p) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus produk ini?')">
                            @csrf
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

<div class="mt-4">{{ $products->links() }}</div>
@endsection
