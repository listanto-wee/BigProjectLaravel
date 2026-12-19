<?php

namespace App\Http\Controllers\Inventaris;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductUnit;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query()
            ->when($request->q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('brand', 'like', "%{$q}%")
                        ->orWhere('model', 'like', "%{$q}%");
                });
            })
            ->when($request->category, fn ($query, $c) => $query->where('category', $c))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Product::query()->distinct()->orderBy('category')->pluck('category');

        return view('inventaris.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        return view('inventaris.products.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->simpanFoto($request->file('image'));
        }

        Product::create($data);

        return redirect()->route('inventaris.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product)
    {
        $units = ProductUnit::where('product_id', $product->id)->orderBy('serial_number')->get();

        return view('inventaris.products.show', compact('product', 'units'));
    }

    public function edit(Product $product)
    {
        return view('inventaris.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $this->hapusFoto($product->image);
            $data['image'] = $this->simpanFoto($request->file('image'));
        }

        $product->update($data);

        return redirect()->route('inventaris.products.show', $product)
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if (ProductUnit::where('product_id', $product->id)->exists()) {
            return back()->with('error', 'Produk masih memiliki unit, hapus unitnya dulu.');
        }

        $this->hapusFoto($product->image);
        $product->delete();

        return redirect()->route('inventaris.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    private function simpanFoto($file): string
    {
        $nama = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '', $file->getClientOriginalName());
        $file->move(public_path('images/products'), $nama);

        return '/images/products/' . $nama;
    }

    private function hapusFoto(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }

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
            'image'          => 'nullable|image|max:2048',
        ]);

        $lines = preg_split('/\r\n|\r|\n/', $data['specifications'] ?? '');
        $data['specifications'] = array_values(array_filter(array_map('trim', $lines)));

        unset($data['image']);

        return $data;
    }
}