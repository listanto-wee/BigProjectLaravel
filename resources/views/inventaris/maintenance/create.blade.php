@extends('layouts.app')
@section('title', 'Lapor Kerusakan')

@section('content')
@include('inventaris._menu')
<h1 class="judul mb-1 text-2xl font-bold">Lapor Kerusakan</h1>
<p class="mb-6 text-sm text-slate-500">
    Unit: <span class="font-mono font-medium">{{ $unit->serial_number }}</span>
    ({{ $unit->product->name ?? '-' }})
</p>

<form action="{{ route('inventaris.maintenance.store', $unit) }}" method="POST"
      class="rounded-xl bg-white p-6 shadow-sm">
    @csrf
    <div class="grid gap-4 md:grid-cols-2">
        <div class="md:col-span-2">
            <label class="mb-1 block text-sm font-medium">Deskripsi Kerusakan</label>
            <textarea name="issue" rows="3"
                      class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('issue') }}</textarea>
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Tanggal Mulai Perbaikan</label>
            <input type="date" name="start_date" value="{{ old('start_date', now()->toDateString()) }}"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <div class="md:col-span-2">
            <label class="mb-1 block text-sm font-medium">Catatan</label>
            <textarea name="notes" rows="2"
                      class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('notes') }}</textarea>
        </div>
    </div>

    <p class="mt-4 text-sm text-amber-700">Setelah disimpan, unit ini otomatis berstatus "Perawatan".</p>

    <div class="mt-6 flex gap-3">
        <button type="submit" class="btn rounded-lg px-5 py-2 text-sm font-medium">Laporkan</button>
        <a href="{{ route('inventaris.products.show', $unit->product_id) }}"
           class="rounded-lg border border-slate-300 px-5 py-2 text-sm">Batal</a>
    </div>
</form>
@endsection