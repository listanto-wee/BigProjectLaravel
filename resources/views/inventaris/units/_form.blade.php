<div class="grid gap-4 md:grid-cols-2">
    <div>
        <label class="mb-1 block text-sm font-medium">Serial Number</label>
        <input type="text" name="serial_number" value="{{ old('serial_number', $unit->serial_number ?? '') }}"
               placeholder="CAM-001" class="w-full rounded-lg border border-slate-300 px-3 py-2 font-mono">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Kondisi</label>
        @php $kondisi = old('condition', $unit->condition ?? 'good'); @endphp
        <select name="condition" class="w-full rounded-lg border border-slate-300 px-3 py-2">
            <option value="good" @selected($kondisi === 'good')>Baik</option>
            <option value="damaged" @selected($kondisi === 'damaged')>Rusak</option>
            <option value="repair" @selected($kondisi === 'repair')>Perbaikan</option>
        </select>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Status</label>
        @php $status = old('status', $unit->status ?? 'ready'); @endphp
        <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2">
            <option value="ready" @selected($status === 'ready')>Siap disewa</option>
            <option value="maintenance" @selected($status === 'maintenance')>Perawatan</option>
            <option value="retired" @selected($status === 'retired')>Pensiun</option>
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-medium">Catatan</label>
        <textarea name="notes" rows="3"
                  class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('notes', $unit->notes ?? '') }}</textarea>
    </div>
</div>

<div class="mt-6 flex gap-3">
    <button type="submit" class="btn rounded-lg px-5 py-2 text-sm font-medium">Simpan</button>
    <a href="{{ route('inventaris.products.show', $product) }}"
       class="rounded-lg border border-slate-300 px-5 py-2 text-sm">Batal</a>
</div>