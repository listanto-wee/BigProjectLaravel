{{-- Halaman daftar riwayat maintenance, memakai layout inventaris --}}
@extends('inventaris.layout')
@section('title', 'Maintenance')

@section('content')
{{-- Judul halaman --}}
<div class="mb-6 flex items-center justify-between">
    <h1 class="judul text-2xl font-bold">Riwayat Maintenance</h1>
</div>

{{-- Form filter status, pakai GET agar pilihan filter muncul di URL --}}
<form method="GET" class="mb-4 flex gap-3">
    {{-- @selected menjaga pilihan tetap terpilih setelah difilter --}}
    <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <option value="">Semua status</option>
        <option value="reported" @selected(request('status') === 'reported')>Dilaporkan</option>
        <option value="repairing" @selected(request('status') === 'repairing')>Diperbaiki</option>
        <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
    </select>
    <button class="btn rounded-lg px-4 py-2 text-sm">Filter</button>
</form>

{{-- Tabel riwayat, bisa digeser ke samping di layar kecil --}}
<div class="overflow-x-auto rounded-xl bg-white shadow-sm">
    <table class="w-full text-left text-sm">
        {{-- Judul kolom --}}
        <thead style="background: var(--biru-muda)" class="text-slate-700">
            <tr>
                <th class="px-4 py-3">Unit</th>
                <th class="px-4 py-3">Kerusakan</th>
                <th class="px-4 py-3">Mulai</th>
                <th class="px-4 py-3">Biaya</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            {{-- Tampilkan data satu per satu, @empty dipakai jika data kosong --}}
            @forelse ($maintenances as $m)
                {{-- Tentukan warna dan label berdasarkan status --}}
                @php
                    $warna = ['reported' => 'bg-red-100 text-red-800', 'repairing' => 'bg-amber-100 text-amber-800', 'completed' => 'bg-green-100 text-green-800'][$m->status] ?? 'bg-slate-100';
                    $label = ['reported' => 'Dilaporkan', 'repairing' => 'Diperbaiki', 'completed' => 'Selesai'][$m->status] ?? $m->status;
                @endphp
                <tr class="border-t border-slate-100 align-top">
                    {{-- Nomor seri dan nama produk --}}
                    <td class="px-4 py-3">
                        <div class="font-mono font-medium">{{ $m->unit->serial_number ?? '-' }}</div>
                        <div class="text-xs text-slate-500">{{ $m->unit->product->name ?? '' }}</div>
                    </td>
                    <td class="px-4 py-3">{{ $m->issue }}</td>
                    {{-- Format tanggal, contoh: 22 Dec 2026 --}}
                    <td class="px-4 py-3">{{ $m->start_date?->format('d M Y') }}</td>
                    {{-- Format biaya dengan pemisah ribuan titik --}}
                    <td class="px-4 py-3">Rp {{ number_format($m->maintenance_cost, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2 py-1 text-xs font-medium {{ $warna }}">{{ $label }}</span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        {{-- Jika belum selesai, tampilkan form penyelesaian --}}
                        @if ($m->status !== 'completed')
                            {{-- Form tersembunyi, terbuka saat "Tandai selesai" diklik --}}
                            <details>
                                <summary class="judul cursor-pointer font-medium">Tandai selesai</summary>
                                {{-- Dikirim ke method complete() di MaintenanceController --}}
                                <form action="{{ route('inventaris.maintenance.complete', $m) }}" method="POST"
                                      class="mt-2 space-y-2 rounded-lg bg-slate-50 p-3 text-left">
                                    @csrf
                                    {{-- Form HTML tidak mendukung PATCH, jadi ditiru dengan @method --}}
                                    @method('PATCH')
                                    <input type="number" name="maintenance_cost" min="0" placeholder="Biaya perbaikan (Rp)"
                                           class="w-full rounded border border-slate-300 px-2 py-1 text-sm">
                                    <input type="date" name="end_date" value="{{ now()->toDateString() }}"
                                           class="w-full rounded border border-slate-300 px-2 py-1 text-sm">
                                    <input type="text" name="notes" placeholder="Catatan (opsional)"
                                           class="w-full rounded border border-slate-300 px-2 py-1 text-sm">
                                    <button class="btn rounded px-3 py-1 text-sm">Simpan</button>
                                </form>
                            </details>
                        {{-- Jika sudah selesai, tampilkan tanggal selesainya --}}
                        @else
                            <span class="text-xs text-slate-400">{{ $m->end_date?->format('d M Y') }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada riwayat maintenance.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Navigasi halaman (pagination) --}}
<div class="mt-4">{{ $maintenances->links() }}</div>
@endsection