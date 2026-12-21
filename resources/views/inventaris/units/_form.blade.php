{{-- Isian form unit, bisa dipakai bersama oleh halaman tambah dan edit --}}

{{-- old() menjaga isian saat validasi gagal, nilai kedua diambil dari data unit --}}
{{-- Susunan input, jadi 2 kolom di layar lebar --}}
<div class="grid gap-4 md:grid-cols-2">
    {{-- Input nomor seri --}}
    <div>
        <label class="mb-1 block text-sm font-medium">Serial Number</label>
        <input type="text" name="serial_number" value="{{ old('serial_number', $unit->serial_number ?? '') }}"
               placeholder="CAM-001" class="w-full rounded-lg border border-slate-300 px-3 py-2 font-mono">
    </div>
    {{-- Pilihan kondisi fisik unit --}}
    <div>
        <label class="mb-1 block text-sm font-medium">Kondisi</label>
        {{-- Kondisi yang terpilih, bawaannya "good" --}}
        @php $kondisi = old('condition', $unit->condition ?? 'good'); @endphp
        <select name="condition" class="w-full rounded-lg border border-slate-300 px-3 py-2">
            <option value="good" @selected($kondisi === 'good')>Baik</option>
            <option value="damaged" @selected($kondisi === 'damaged')>Rusak</option>
            <option value="repair" @selected($kondisi === 'repair')>Perbaikan</option>
        </select>
    </div>
    {{-- Pilihan status unit --}}
    <div>
        <label class="mb-1 block text-sm font-medium">Status</label>
        {{-- Status yang terpilih, bawaannya "ready" --}}
        @php $status = old('status', $unit->status ?? 'ready'); @endphp
        <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2">
            <option value="ready" @selected($status === 'ready')>Siap disewa</option>
            <option value="maintenance" @selected($status === 'maintenance')>Perawatan</option>
            <option value="retired" @selected($status === 'retired')>Pensiun</option>
        </select>
    </div>
    {{-- Input catatan tambahan --}}
    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-medium">Catatan</label>
        <textarea name="notes" rows="3"
                  class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('notes', $unit->notes ?? '') }}</textarea>
    </div>
</div>

{{-- Tombol simpan dan batal (kembali ke detail produk) --}}
<div class="mt-6 flex gap-3">
    <button type="submit" class="btn rounded-lg px-5 py-2 text-sm font-medium">Simpan</button>
    <a href="{{ route('inventaris.products.show', $product) }}"
       class="rounded-lg border border-slate-300 px-5 py-2 text-sm">Batal</a>
</div>