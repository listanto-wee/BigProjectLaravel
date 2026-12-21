{{-- Halaman detail produk beserta daftar unitnya, memakai layout inventaris --}}
@extends('inventaris.layout')
@section('title', $product->name)

@section('content')
{{-- Link kembali ke daftar produk --}}
<a href="{{ route('inventaris.products.index') }}" class="text-sm text-slate-500">← Kembali ke daftar</a>

{{-- Kartu informasi produk --}}
<div class="mt-3 mb-8 flex gap-6 rounded-xl bg-white p-6 shadow-sm">
    {{-- Tampilkan foto jika produk punya gambar --}}
    @if ($product->image)
        <img src="{{ asset('storage/' . $product->image) }}" class="h-40 w-40 rounded-lg object-cover">
    @endif
    <div class="flex-1">
        {{-- Kategori, nama, merek, model, dan harga --}}
        <div class="text-xs font-medium uppercase" style="color: var(--biru)">{{ $product->category }}</div>
        <h1 class="text-2xl font-bold">{{ $product->name }}</h1>
        <div class="text-sm text-slate-500">{{ $product->brand }} {{ $product->model }}</div>
        <div class="mt-2 text-lg font-semibold">Rp {{ number_format($product->price_per_day, 0, ',', '.') }} / hari</div>
        {{-- Deskripsi hanya tampil jika diisi --}}
        @if ($product->description)
            <p class="mt-3 text-sm">{{ $product->description }}</p>
        @endif
        {{-- Tampilkan spesifikasi sebagai daftar poin --}}
        @if (!empty($product->specifications))
            <ul class="mt-3 list-disc pl-5 text-sm">
                @foreach ($product->specifications as $s)
                    <li>{{ $s }}</li>
                @endforeach
            </ul>
        @endif
        <a href="{{ route('inventaris.products.edit', $product) }}"
           class="btn mt-4 inline-block rounded-lg px-4 py-2 text-sm">Edit Produk</a>
    </div>
</div>

{{-- Judul daftar unit beserta jumlahnya, dan tombol tambah unit --}}
<div class="mb-4 flex items-center justify-between">
    <h2 class="judul text-xl font-bold">Unit Fisik ({{ $units->count() }})</h2>
    <a href="{{ route('inventaris.units.create', $product) }}"
       class="btn rounded-lg px-4 py-2 text-sm font-medium">+ Tambah Unit</a>
</div>

{{-- Tabel unit, bisa digeser ke samping di layar kecil --}}
<div class="overflow-x-auto rounded-xl bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        {{-- Judul kolom --}}
        <thead style="background: var(--biru-muda)" class="text-slate-700">
            <tr>
                <th class="px-4 py-3">Serial Number</th>
                <th class="px-4 py-3">Kondisi</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Catatan</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            {{-- Tampilkan unit satu per satu, @empty dipakai jika belum ada unit --}}
            @forelse ($units as $u)
                <tr class="border-t border-slate-100">
                    <td class="px-4 py-3 font-mono font-medium">{{ $u->serial_number }}</td>
                    {{-- Terjemahkan nilai kondisi ke bahasa Indonesia --}}
                    <td class="px-4 py-3">{{ ['good' => 'Baik', 'damaged' => 'Rusak', 'repair' => 'Perbaikan'][$u->condition] ?? $u->condition }}</td>
                    <td class="px-4 py-3">
                        {{-- Tentukan warna dan label berdasarkan status unit --}}
                        @php
                            $warna = ['ready' => 'bg-green-100 text-green-800', 'maintenance' => 'bg-amber-100 text-amber-800', 'retired' => 'bg-slate-200 text-slate-700'][$u->status] ?? 'bg-slate-100';
                            $label = ['ready' => 'Siap disewa', 'maintenance' => 'Perawatan', 'retired' => 'Pensiun'][$u->status] ?? $u->status;
                        @endphp
                        <span class="rounded-full px-2 py-1 text-xs font-medium {{ $warna }}">{{ $label }}</span>
                    </td>
                    <td class="px-4 py-3 text-slate-500">{{ $u->notes }}</td>
                    {{-- Tombol aksi: lapor rusak, edit, hapus --}}
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('inventaris.maintenance.create', $u) }}" class="mr-3 text-amber-600">Lapor Rusak</a>
                        <a href="{{ route('inventaris.units.edit', $u) }}" class="mr-3 text-slate-600">Edit</a>
                        {{-- Muncul konfirmasi dulu sebelum unit dihapus --}}
                        <form action="{{ route('inventaris.units.destroy', $u) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus unit ini?')">
                            @csrf
                            {{-- Meniru method DELETE karena form HTML tidak mendukungnya --}}
                            @method('DELETE')
                            <button class="text-red-600">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada unit untuk produk ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection