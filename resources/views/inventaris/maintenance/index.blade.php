@extends('layouts.app')
@section('title', 'Maintenance')

@section('content')
@include('inventaris._menu')
<div class="mb-6 flex items-center justify-between">
    <h1 class="judul text-2xl font-bold">Riwayat Maintenance</h1>
</div>

<form method="GET" class="mb-4 flex gap-3">
    <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <option value="">Semua status</option>
        <option value="reported" @selected(request('status') === 'reported')>Dilaporkan</option>
        <option value="repairing" @selected(request('status') === 'repairing')>Diperbaiki</option>
        <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
    </select>
    <button class="btn rounded-lg px-4 py-2 text-sm">Filter</button>
</form>

<div class="overflow-x-auto rounded-xl bg-white shadow-sm">
    <table class="w-full text-left text-sm">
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
            @forelse ($maintenances as $m)
                @php
                    $warna = ['reported' => 'bg-red-100 text-red-800', 'repairing' => 'bg-amber-100 text-amber-800', 'completed' => 'bg-green-100 text-green-800'][$m->status] ?? 'bg-slate-100';
                    $label = ['reported' => 'Dilaporkan', 'repairing' => 'Diperbaiki', 'completed' => 'Selesai'][$m->status] ?? $m->status;
                @endphp
                <tr class="border-t border-slate-100 align-top">
                    <td class="px-4 py-3">
                        <div class="font-mono font-medium">{{ $m->unit->serial_number ?? '-' }}</div>
                        <div class="text-xs text-slate-500">{{ $m->unit->product->name ?? '' }}</div>
                    </td>
                    <td class="px-4 py-3">{{ $m->issue }}</td>
                    <td class="px-4 py-3">{{ $m->start_date?->format('d M Y') }}</td>
                    <td class="px-4 py-3">Rp {{ number_format($m->maintenance_cost, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2 py-1 text-xs font-medium {{ $warna }}">{{ $label }}</span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        @if ($m->status !== 'completed')
                            <details>
                                <summary class="judul cursor-pointer font-medium">Tandai selesai</summary>
                                <form action="{{ route('inventaris.maintenance.complete', $m) }}" method="POST"
                                      class="mt-2 space-y-2 rounded-lg bg-slate-50 p-3 text-left">
                                    @csrf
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

<div class="mt-4">{{ $maintenances->links() }}</div>
@endsection