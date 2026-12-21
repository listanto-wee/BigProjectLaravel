{{-- Halaman form lapor kerusakan unit, memakai layout inventaris --}}
@extends('inventaris.layout')
@section('title', 'Lapor Kerusakan')

@section('content')
{{-- Judul halaman --}}
<h1 class="judul mb-1 text-2xl font-bold">Lapor Kerusakan</h1>
{{-- Info unit yang dilaporkan, tampil "-" jika nama produk tidak ada --}}
<p class="mb-6 text-sm text-slate-500">
    Unit: <span class="font-mono font-medium">{{ $unit->serial_number }}</span>
    ({{ $unit->product->name ?? '-' }})
</p>

{{-- Form dikirim ke method store() di MaintenanceController --}}
<form action="{{ route('inventaris.maintenance.store', $unit) }}" method="POST"
      class="rounded-xl bg-white p-6 shadow-sm">
    {{-- Token keamanan Laravel untuk mencegah serangan CSRF --}}
    @csrf
    {{-- Susunan input, jadi 2 kolom di layar lebar --}}
    <div class="grid gap-4 md:grid-cols-2">
        {{-- Input deskripsi kerusakan, old() agar isian tidak hilang jika validasi gagal --}}
        <div class="md:col-span-2">
            <label class="mb-1 block text-sm font-medium">Deskripsi Kerusakan</label>
            <textarea name="issue" rows="3"
                      class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('issue') }}</textarea>
        </div>
        {{-- Input tanggal mulai, bawaannya tanggal hari ini --}}
        <div>
            <label class="mb-1 block text-sm font-medium">Tanggal Mulai Perbaikan</label>
            <input type="date" name="start_date" value="{{ old('start_date', now()->toDateString()) }}"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        {{-- Input catatan tambahan --}}
        <div class="md:col-span-2">
            <label class="mb-1 block text-sm font-medium">Catatan</label>
            <textarea name="notes" rows="2"
                      class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('notes') }}</textarea>
        </div>
    </div>

    {{-- Pemberitahuan perubahan status unit --}}
    <p class="mt-4 text-sm text-amber-700">Setelah disimpan, unit ini otomatis berstatus "Perawatan".</p>

    {{-- Tombol kirim laporan dan tombol batal (kembali ke detail produk) --}}
    <div class="mt-6 flex gap-3">
        <button type="submit" class="btn rounded-lg px-5 py-2 text-sm font-medium">Laporkan</button>
        <a href="{{ route('inventaris.products.show', $unit->product_id) }}"
           class="rounded-lg border border-slate-300 px-5 py-2 text-sm">Batal</a>
    </div>
</form>
@endsection