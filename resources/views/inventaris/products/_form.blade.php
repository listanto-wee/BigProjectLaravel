{{-- Isian form produk, bisa dipakai bersama oleh halaman tambah dan edit --}}

{{-- Ubah array spesifikasi jadi teks (satu poin per baris), kosong jika belum ada --}}
@php
    $specText = isset($product) && is_array($product->specifications)
        ? implode("\n", $product->specifications)
        : '';
@endphp

{{-- old() menjaga isian saat validasi gagal, nilai kedua diambil dari data produk --}}
{{-- Susunan input, jadi 2 kolom di layar lebar --}}
<div class="grid gap-4 md:grid-cols-2">
    {{-- Input kategori --}}
    <div>
        <label class="mb-1 block text-sm font-medium">Kategori</label>
        <input type="text" name="category" value="{{ old('category', $product->category ?? '') }}"
               placeholder="Laptop, Kamera, Audio" class="w-full rounded-lg border border-slate-300 px-3 py-2">
    </div>
    {{-- Input nama produk --}}
    <div>
        <label class="mb-1 block text-sm font-medium">Nama Produk</label>
        <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2">
    </div>
    {{-- Input merek --}}
    <div>
        <label class="mb-1 block text-sm font-medium">Merek</label>
        <input type="text" name="brand" value="{{ old('brand', $product->brand ?? '') }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2">
    </div>
    {{-- Input model atau tipe --}}
    <div>
        <label class="mb-1 block text-sm font-medium">Model / Tipe</label>
        <input type="text" name="model" value="{{ old('model', $product->model ?? '') }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2">
    </div>
    {{-- Input harga sewa, (int) menghilangkan angka desimal --}}
    <div>
        <label class="mb-1 block text-sm font-medium">Harga Sewa per Hari (Rp)</label>
        <input type="number" name="price_per_day" min="0" step="1000"
               value="{{ old('price_per_day', isset($product) ? (int) $product->price_per_day : '') }}"
               class="w-full rounded-lg border border-slate-300 px-3 py-2">
    </div>
    {{-- Input foto, hanya menerima file gambar --}}
    <div>
        <label class="mb-1 block text-sm font-medium">Foto</label>
        <input type="file" name="image" accept="image/*" class="w-full text-sm">
        {{-- Tampilkan foto lama jika sudah ada --}}
        @if (!empty($product->image))
            <img src="{{ asset('storage/' . $product->image) }}" class="mt-2 h-16 rounded">
        @endif
    </div>
    {{-- Input deskripsi --}}
    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-medium">Deskripsi</label>
        <textarea name="description" rows="3"
                  class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('description', $product->description ?? '') }}</textarea>
    </div>
    {{-- Input spesifikasi, &#10; membuat baris baru pada contoh (placeholder) --}}
    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-medium">Spesifikasi (satu baris satu poin)</label>
        <textarea name="specifications" rows="4" placeholder="RAM 8GB&#10;SSD 512GB"
                  class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('specifications', $specText) }}</textarea>
    </div>
</div>

{{-- Tombol simpan dan batal (kembali ke daftar produk) --}}
<div class="mt-6 flex gap-3">
    <button type="submit" class="btn rounded-lg px-5 py-2 text-sm font-medium">Simpan</button>
    <a href="{{ route('inventaris.products.index') }}"
       class="rounded-lg border border-slate-300 px-5 py-2 text-sm">Batal</a>
</div>