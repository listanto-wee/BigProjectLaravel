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

// Controller untuk mengelola unit (barang fisik) dari setiap produk
class ProductUnitController extends Controller
{
    // Menampilkan form tambah unit untuk produk yang dipilih
    public function create(Product $product)
    {
        return view('inventaris.units.create', compact('product'));
    }

    // Menyimpan unit baru
    public function store(Request $request, Product $product)
    {
        // Validasi input lewat method validated() di bawah
        $data = $this->validated($request);
        // Hubungkan unit dengan produknya
        $data['product_id'] = $product->id;

        ProductUnit::create($data);

        return redirect()->route('inventaris.products.show', $product)
            ->with('success', 'Unit berhasil ditambahkan.');
    }

    // Menampilkan form edit unit
    public function edit(ProductUnit $unit)
    {
        // Cari produk pemilik unit, tampilkan error 404 jika tidak ada
        $product = Product::findOrFail($unit->product_id);

        return view('inventaris.units.edit', compact('unit', 'product'));
    }

    // Menyimpan perubahan data unit
    public function update(Request $request, ProductUnit $unit)
    {
        // $unit dikirim agar nomor serinya sendiri tidak dianggap duplikat
        $unit->update($this->validated($request, $unit));

        return redirect()->route('inventaris.products.show', $unit->product_id)
            ->with('success', 'Unit berhasil diperbarui.');
    }

    // Menghapus unit
    public function destroy(ProductUnit $unit)
    {
        // Simpan ID produk dulu untuk tujuan redirect setelah unit dihapus
        $productId = $unit->product_id;

        // Unit yang punya riwayat maintenance atau sewa tidak boleh dihapus
        if (Maintenance::where('product_unit_id', $unit->id)->exists() || $this->hasRentalHistory($unit)) {
            return back()->with('error', 'Unit sudah punya riwayat, tidak bisa dihapus. Ubah statusnya menjadi retired.');
        }

        $unit->delete();

        return redirect()->route('inventaris.products.show', $productId)
            ->with('success', 'Unit berhasil dihapus.');
    }

    // Mengecek apakah unit pernah tercatat di data pesanan atau booking
    private function hasRentalHistory(ProductUnit $unit): bool
    {
        foreach (['order_details', 'booking_details'] as $table) {
            // Cek tabel dan kolomnya ada dulu (agar tidak error), lalu cari datanya
            if (Schema::hasTable($table)
                && Schema::hasColumn($table, 'product_unit_id')
                && DB::table($table)->where('product_unit_id', $unit->id)->exists()) {
                return true;
            }
        }

        // Tidak ditemukan riwayat sewa
        return false;
    }

    // Aturan validasi untuk tambah dan edit unit
    private function validated(Request $request, ?ProductUnit $unit = null): array
    {
        return $request->validate([
            'serial_number' => [
                'required', 'string', 'max:50',
                // Nomor seri harus unik, kecuali milik unit yang sedang diedit
                Rule::unique('product_units', 'serial_number')->ignore($unit?->id),
            ],
            // Kondisi dan status hanya boleh diisi pilihan yang tersedia
            'condition' => 'required|in:good,damaged,repair',
            'status'    => 'required|in:ready,maintenance,retired',
            'notes'     => 'nullable|string',
        ]);
    }
}