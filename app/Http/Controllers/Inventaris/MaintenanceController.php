<?php

namespace App\Http\Controllers\Inventaris;

use App\Http\Controllers\Controller;
use App\Models\Maintenance;
use App\Models\ProductUnit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Controller untuk mengelola perawatan (maintenance) unit barang
class MaintenanceController extends Controller
{
    // Menampilkan daftar data maintenance
    public function index(Request $request)
    {
        $maintenances = Maintenance::query()
            // Ambil juga relasi unit dan pelapor (eager loading)
            ->with(['unit', 'reporter'])
            // Filter berdasarkan status, hanya jika status dipilih
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            // Urutkan dari data terbaru
            ->latest()
            // Tampilkan 10 data per halaman
            ->paginate(10)
            // Filter di URL tetap terbawa saat pindah halaman
            ->withQueryString();

        return view('inventaris.maintenance.index', compact('maintenances'));
    }

    // Menampilkan form lapor kerusakan untuk unit yang dipilih
    public function create(ProductUnit $unit)
    {
        return view('inventaris.maintenance.create', compact('unit'));
    }

    // Lapor kerusakan: unit otomatis menjadi "maintenance"
    public function store(Request $request, ProductUnit $unit)
    {
        // Validasi input dari form
        $data = $request->validate([
            'issue'      => 'required|string',
            'start_date' => 'required|date',
            'notes'      => 'nullable|string',
        ]);

        // Transaction: kalau salah satu proses gagal, semuanya dibatalkan
        DB::transaction(function () use ($data, $unit) {
            // Simpan laporan kerusakan, digabung dengan data tambahan
            Maintenance::create($data + [
                'product_unit_id'  => $unit->id,
                // ID user yang login, kalau tidak ada pakai ID user dari database
                'reported_by'      => auth()->id() ?? User::query()->value('id'),
                // Biaya awal 0 karena perawatan belum selesai
                'maintenance_cost' => 0,
                'status'           => 'reported',
            ]);

            // Ubah status unit jadi maintenance dan kondisinya rusak
            $unit->update(['status' => 'maintenance', 'condition' => 'damaged']);
        });

        // Kembali ke daftar maintenance dengan pesan sukses
        return redirect()->route('inventaris.maintenance.index')
            ->with('success', 'Kerusakan dilaporkan, unit masuk perawatan.');
    }

    // Tandai selesai: unit kembali "ready"
    public function complete(Request $request, Maintenance $maintenance)
    {
        // Validasi biaya, tanggal selesai, dan catatan
        $data = $request->validate([
            'maintenance_cost' => 'required|numeric|min:0',
            'end_date'         => 'required|date',
            'notes'            => 'nullable|string',
        ]);

        DB::transaction(function () use ($data, $maintenance) {
            // Perbarui data maintenance dan ubah statusnya jadi selesai
            $maintenance->update($data + ['status' => 'completed']);

            // Unit yang diperbaiki jadi siap disewa dan kondisinya baik lagi
            ProductUnit::whereKey($maintenance->product_unit_id)
                ->update(['status' => 'ready', 'condition' => 'good']);
        });

        // Kembali ke daftar maintenance dengan pesan sukses
        return redirect()->route('inventaris.maintenance.index')
            ->with('success', 'Perawatan selesai, unit kembali siap disewa.');
    }
}