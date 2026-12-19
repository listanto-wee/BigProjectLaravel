<?php

namespace App\Http\Controllers\Inventaris;

use App\Http\Controllers\Controller;
use App\Models\Maintenance;
use App\Models\Product;
use App\Models\ProductUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class ProductUnitController extends Controller
{
    public function create(Product $product)
    {
        return view('inventaris.units.create', compact('product'));
    }

    public function store(Request $request, Product $product)
    {
        $data = $this->validated($request);
        $data['product_id'] = $product->id;

        ProductUnit::create($data);

        return redirect()->route('inventaris.products.show', $product)
            ->with('success', 'Unit berhasil ditambahkan.');
    }

    public function edit(ProductUnit $unit)
    {
        $product = Product::findOrFail($unit->product_id);

        return view('inventaris.units.edit', compact('unit', 'product'));
    }

    public function update(Request $request, ProductUnit $unit)
    {
        $unit->update($this->validated($request, $unit));

        return redirect()->route('inventaris.products.show', $unit->product_id)
            ->with('success', 'Unit berhasil diperbarui.');
    }

    public function destroy(ProductUnit $unit)
    {
        $productId = $unit->product_id;

        if (Maintenance::where('product_unit_id', $unit->id)->exists() || $this->hasRentalHistory($unit)) {
            return back()->with('error', 'Unit sudah punya riwayat, tidak bisa dihapus. Ubah statusnya menjadi retired.');
        }

        $unit->delete();

        return redirect()->route('inventaris.products.show', $productId)
            ->with('success', 'Unit berhasil dihapus.');
    }

    private function hasRentalHistory(ProductUnit $unit): bool
    {
        foreach (['order_details', 'booking_details'] as $table) {
            if (Schema::hasTable($table)
                && Schema::hasColumn($table, 'product_unit_id')
                && DB::table($table)->where('product_unit_id', $unit->id)->exists()) {
                return true;
            }
        }

        return false;
    }

    private function validated(Request $request, ?ProductUnit $unit = null): array
    {
        return $request->validate([
            'serial_number' => [
                'required', 'string', 'max:50',
                Rule::unique('product_units', 'serial_number')->ignore($unit?->id),
            ],
            'condition' => 'required|in:good,damaged,repair',
            'status'    => 'required|in:ready,maintenance,retired',
            'notes'     => 'nullable|string',
        ]);
    }
}