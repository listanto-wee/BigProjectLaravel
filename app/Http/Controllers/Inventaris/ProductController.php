<?php

namespace App\Http\Controllers\Inventaris;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// Controller untuk mengelola data produk (tambah, lihat, ubah, hapus)
class ProductController extends Controller
{
    // Menampilkan daftar produk, bisa dicari dan difilter
    public function index(Request $request)
    {
        $products = Product::query()
            // Jalankan pencarian hanya jika kata kunci diisi
            ->when($request->q, function ($query, $q) {
                // Kondisi dikelompokkan agar "orWhere" tidak mengganggu filter lain
                $query->where(function ($sub) use ($q) {
                    // Cari berdasarkan nama, merek, atau model
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('brand', 'like', "%{$q}%")
                        ->orWhere('model', 'like', "%{$q}%");
                });
            })
            // Filter berdasarkan kategori, jika dipilih
            ->when($request->category, fn ($query, $c) => $query->where('category', $c))
            // Urutkan dari data terbaru
            ->latest()
            // Tampilkan 10 data per halaman
            ->paginate(10)
            // Pencarian dan filter tetap terbawa saat pindah halaman
            ->withQueryString();

        // Ambil daftar kategori tanpa duplikat untuk pilihan filter
        $categories = Product::query()->distinct()->orderBy('category')->pluck('category');

        return view('inventaris.products.index', compact('products', 'categories'));
    }

    // Menampilkan form tambah produk
    public function create()
    {
        return view('inventaris.products.create');
    }

    // Menyimpan produk baru
    public function store(Request $request)
    {
        // Validasi input lewat method validated() di bawah
        $data = $this->validated($request);

        // Jika ada gambar, simpan ke folder "products" di disk public
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('inventaris.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // Menampilkan detail produk beserta unit-unitnya
    public function show(Product $product)
    {
        // Ambil unit milik produk ini, diurutkan berdasarkan nomor seri
        $units = ProductUnit::where('product_id', $product->id)->orderBy('serial_number')->get();

        return view('inventaris.products.show', compact('product', 'units'));
    }

    // Menampilkan form edit produk
    public function edit(Product $product)
    {
        return view('inventaris.products.edit', compact('product'));
    }

    // Menyimpan perubahan data produk
    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request);

        // Jika ada gambar baru yang diunggah
        if ($request->hasFile('image')) {
            // Hapus gambar lama agar penyimpanan tidak menumpuk
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            // Simpan gambar baru
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('inventaris.products.show', $product)
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // Menghapus produk
    public function destroy(Product $product)
    {
        // Produk tidak boleh dihapus jika masih punya unit
        if (ProductUnit::where('product_id', $product->id)->exists()) {
            return back()->with('error', 'Produk masih memiliki unit, hapus unitnya dulu.');
        }

        // Hapus file gambar produk jika ada
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('inventaris.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    // Aturan validasi yang dipakai bersama oleh store() dan update()
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category'       => 'required|string|max:100',
            'name'           => 'required|string|max:255',
            'brand'          => 'nullable|string|max:100',
            'model'          => 'nullable|string|max:100',
            'description'    => 'nullable|string',
            'specifications' => 'nullable|string',
            'price_per_day'  => 'required|numeric|min:0',
            // Harus berupa gambar, maksimal 2 MB
            'image'          => 'nullable|image|max:2048',
        ]);

        // Spesifikasi diketik satu baris satu poin, disimpan sebagai array (kolom JSON)
        $lines = preg_split('/\r\n|\r|\n/', $data['specifications'] ?? '');
        // Rapikan spasi, buang baris kosong, lalu susun ulang index array
        $data['specifications'] = array_values(array_filter(array_map('trim', $lines)));

        // Gambar dikeluarkan dari data, karena diproses terpisah di store() dan update()
        unset($data['image']);

        return $data;
    }
}