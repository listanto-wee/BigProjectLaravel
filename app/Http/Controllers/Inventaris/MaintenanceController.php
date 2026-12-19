<?php

namespace App\Http\Controllers\Inventaris;

use App\Http\Controllers\Controller;
use App\Models\Maintenance;
use App\Models\ProductUnit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaintenanceController extends Controller
{
    public function index(Request $request)
    {
        $maintenances = Maintenance::query()
            ->with(['unit', 'reporter'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('inventaris.maintenance.index', compact('maintenances'));
    }

    public function create(ProductUnit $unit)
    {
        return view('inventaris.maintenance.create', compact('unit'));
    }

    // Lapor kerusakan: unit otomatis menjadi "maintenance"
    public function store(Request $request, ProductUnit $unit)
    {
        $data = $request->validate([
            'issue'      => 'required|string',
            'start_date' => 'required|date',
            'notes'      => 'nullable|string',
        ]);

        DB::transaction(function () use ($data, $unit) {
            Maintenance::create($data + [
                'product_unit_id'  => $unit->id,
                'reported_by'      => auth()->id() ?? User::query()->value('id'),
                'maintenance_cost' => 0,
                'status'           => 'reported',
            ]);

            $unit->update(['status' => 'maintenance', 'condition' => 'damaged']);
        });

        return redirect()->route('inventaris.maintenance.index')
            ->with('success', 'Kerusakan dilaporkan, unit masuk perawatan.');
    }

    // Tandai selesai: unit kembali "ready"
    public function complete(Request $request, Maintenance $maintenance)
    {
        $data = $request->validate([
            'maintenance_cost' => 'required|numeric|min:0',
            'end_date'         => 'required|date',
            'notes'            => 'nullable|string',
        ]);

        DB::transaction(function () use ($data, $maintenance) {
            $maintenance->update($data + ['status' => 'completed']);

            ProductUnit::whereKey($maintenance->product_unit_id)
                ->update(['status' => 'ready', 'condition' => 'good']);
        });

        return redirect()->route('inventaris.maintenance.index')
            ->with('success', 'Perawatan selesai, unit kembali siap disewa.');
    }
}