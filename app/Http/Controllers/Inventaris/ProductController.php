<?php

namespace App\Http\Controllers\Inventaris;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductUnit;
use Illuminate\Http\Request;

// Controller untuk mengelola data produk di bagian inventaris
class ProductController extends Controller
{
    // Menampilkan daftar produk, bisa dicari dan difilter
    public function index(Request $request)
    {
        $products = Product::query()
            // Pencarian hanya dijalankan kalau kata kunci diisi
            ->when($request->q, function ($query, $q) {
                // Dikelompokkan agar "orWhere" tidak bentrok dengan filter kategori
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('brand', 'like', "%{$q}%")
                        ->orWhere('model', 'like', "%{$q}%");
                });
            })
            // Filter kategori kalau dipilih
            ->when($request->category, fn ($query, $c) => $query->where('category', $c))
            ->latest()              // urutkan dari yang terbaru
            ->paginate(10)          // 10 produk per halaman
            ->withQueryString();    // pencarian tetap terbawa saat pindah halaman

        // Daftar kategori unik untuk pilihan dropdown
        $categories = Product::query()->distinct()->orderBy('category')->pluck('category');

        return view('inventaris.products.index', compact('products', 'categories'));
    }

    // Menampilkan form tambah produk
    public function create()
    {
        return view('inventaris.products.create');
    }

    // Menyimpan produk baru ke database
    public function store(Request $request)
    {
        // Validasi input dulu
        $data = $this->validated($request);

        // Simpan foto kalau ada yang diunggah
        if ($request->hasFile('image')) {
            $data['image'] = $this->simpanFoto($request->file('image'));
        }

        Product::create($data);

        return redirect()->route('inventaris.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // Menampilkan detail produk beserta unit-unitnya
    public function show(Product $product)
    {
        $units = ProductUnit::where('product_id', $product->id)->orderBy('serial_number')->get();

        return view('inventaris.products.show', compact('product', 'units'));
    }

    // Menampilkan form edit produk
    public function edit(Product $product)
    {
        return view('inventaris.products.edit', compact('product'));
    }

    // Menyimpan perubahan produk
    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request);

        // Kalau ada foto baru, hapus yang lama lalu simpan yang baru
        if ($request->hasFile('image')) {
            $this->hapusFoto($product->image);
            $data['image'] = $this->simpanFoto($request->file('image'));
        }

        $product->update($data);

        return redirect()->route('inventaris.products.show', $product)
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // Menghapus produk
    public function destroy(Product $product)
    {
        // Produk yang masih punya unit tidak boleh dihapus
        if (ProductUnit::where('product_id', $product->id)->exists()) {
            return back()->with('error', 'Produk masih memiliki unit, hapus unitnya dulu.');
        }

        // Hapus foto dan datanya
        $this->hapusFoto($product->image);
        $product->delete();

        return redirect()->route('inventaris.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    // Menyimpan foto ke public/images/products dan mengembalikan alamatnya
    private function simpanFoto($file): string
    {
        // Nama file diberi waktu agar unik, karakter aneh dibuang
        $nama = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '', $file->getClientOriginalName());
        $file->move(public_path('images/products'), $nama);

        return '/images/products/' . $nama;
    }

    // Menghapus file foto kalau memang ada
    private function hapusFoto(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }

    // Aturan validasi, dipakai oleh store dan update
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
            'image'          => 'nullable|image|max:2048', // maksimal 2 MB
        ]);

        // Spesifikasi: satu baris jadi satu item, baris kosong dibuang
        $lines = preg_split('/\r\n|\r|\n/', $data['specifications'] ?? '');
        $data['specifications'] = array_values(array_filter(array_map('trim', $lines)));

        // Foto dibuang dari data karena diproses terpisah di store/update
        unset($data['image']);

        return $data;
    }
}
