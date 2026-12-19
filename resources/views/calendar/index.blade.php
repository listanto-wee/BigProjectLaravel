<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>U-SEWA - Kalender Rental</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-[#152842] text-white p-6 space-y-4">
        <h1 class="text-2xl font-bold tracking-wide mb-8">U-SEWA</h1>
        <nav class="space-y-2 text-sm">
            <a href="/dashboard" class="block px-3 py-2 rounded hover:bg-slate-700">Dashboard / Katalog</a>
            <a href="/orders" class="block px-3 py-2 rounded hover:bg-slate-700">List Order</a>
            <a href="/calendar" class="block px-3 py-2 rounded bg-slate-700 font-semibold">Kalender Rental</a>
            <a href="/products" class="block px-3 py-2 rounded hover:bg-slate-700">Inventaris</a>
            <a href="/customers" class="block px-3 py-2 rounded hover:bg-slate-700">Pelanggan</a>
        </nav>
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 p-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">Kalender Rental — {{ $currentDate->translatedFormat('F Y') }}</h2>
            <div class="space-x-2">
                @php
                    $prev = $currentDate->copy()->subMonth();
                    $next = $currentDate->copy()->addMonth();
                @endphp
                <a href="?month={{ $prev->month }}&year={{ $prev->year }}" class="px-3 py-1.5 bg-white border rounded shadow-sm text-sm hover:bg-slate-50">&larr; Bulan Lalu</a>
                <a href="?month={{ now()->month }}&year={{ now()->year }}" class="px-3 py-1.5 bg-white border rounded shadow-sm text-sm hover:bg-slate-50">Hari Ini</a>
                <a href="?month={{ $next->month }}&year={{ $next->year }}" class="px-3 py-1.5 bg-white border rounded shadow-sm text-sm hover:bg-slate-50">Bulan Depan &rarr;</a>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 bg-emerald-100 text-emerald-800 rounded text-sm">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded text-sm">{{ $errors->first() }}</div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Kalender & Daftar Jadwal -->
            <div class="lg:col-span-2 bg-white p-5 rounded-xl shadow-sm space-y-6">
                <div>
                    <div class="grid grid-cols-7 text-center text-xs font-semibold text-slate-500 border-b pb-2 mb-2">
                        <div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div>
                    </div>

                    @php
                        $startDay = $currentDate->copy()->startOfMonth()->dayOfWeek;
                        $daysInMonth = $currentDate->daysInMonth;
                    @endphp

                    <div class="grid grid-cols-7 gap-1.5">
                        @for($i = 0; $i < $startDay; $i++)
                            <div class="h-24 bg-slate-50 rounded"></div>
                        @endfor

                        @for($day = 1; $day <= $daysInMonth; $day++)
                            @php
                                $dateStr = $currentDate->copy()->day($day)->toDateString();
                                $dayBookings = $bookings->filter(fn($b) =>
                                    in_array($b->status, ['pending', 'confirmed', 'converted'])
                                    && $b->start_date <= $dateStr
                                    && $b->end_date >= $dateStr
                                );
                            @endphp
                            <div class="h-24 border rounded p-1.5 overflow-y-auto {{ $dateStr === now()->toDateString() ? 'border-blue-500 bg-blue-50/40' : 'border-slate-200' }}">
                                <div class="text-xs font-bold text-slate-600 mb-1">{{ $day }}</div>
                                @foreach($dayBookings as $b)
                                    @php
                                        $badge = match($b->status) {
                                            'pending' => 'bg-amber-100 text-amber-800',
                                            'confirmed' => 'bg-blue-100 text-blue-800',
                                            'converted' => 'bg-emerald-100 text-emerald-800',
                                            default => 'bg-slate-100 text-slate-700',
                                        };
                                    @endphp
                                    <div class="text-[10px] px-1.5 py-0.5 rounded mb-1 truncate {{ $badge }}"
                                         title="{{ $b->booking_code }} - {{ $b->customer->name ?? '' }}">
                                        {{ $b->details->first()?->unit?->serial_number }} ({{ $b->customer->name ?? '-' }})
                                    </div>
                                @endforeach
                            </div>
                        @endfor
                    </div>
                </div>

                <!-- Tabel CRUD Booking -->
                <div>
                    <h3 class="font-semibold text-sm mb-2">Daftar Jadwal Bulan Ini</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left border-collapse">
                            <thead>
                                <tr class="border-b text-slate-500">
                                    <th class="py-2 pr-2">Kode</th>
                                    <th class="pr-2">Pelanggan</th>
                                    <th class="pr-2">Unit</th>
                                    <th class="pr-2">Tanggal</th>
                                    <th class="pr-2">Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bookings as $b)
                                    <tr class="border-b">
                                        <td class="py-2 pr-2 font-medium">{{ $b->booking_code }}</td>
                                        <td class="pr-2">{{ $b->customer->name ?? '-' }}</td>
                                        <td class="pr-2">{{ $b->details->first()?->unit?->serial_number ?? '-' }}</td>
                                        <td class="pr-2">{{ $b->start_date }} s/d {{ $b->end_date }}</td>
                                        <td class="pr-2 capitalize">{{ $b->status }}</td>
                                        <td class="space-x-2 whitespace-nowrap">
                                            @if($b->status !== 'converted')
                                                <a href="{{ route('calendar.index', ['month' => $currentDate->month, 'year' => $currentDate->year, 'edit' => $b->id]) }}"
                                                   class="text-blue-600 hover:underline">Edit</a>

                                                @if($b->status === 'pending')
                                                    <form action="{{ route('bookings.updateStatus', $b) }}" method="POST" class="inline">
                                                        @csrf @method('PATCH')
                                                        <input type="hidden" name="status" value="confirmed">
                                                        <button class="text-emerald-600 hover:underline">Setujui</button>
                                                    </form>
                                                    <form action="{{ route('bookings.updateStatus', $b) }}" method="POST" class="inline">
                                                        @csrf @method('PATCH')
                                                        <input type="hidden" name="status" value="rejected">
                                                        <button class="text-amber-700 hover:underline">Tolak</button>
                                                    </form>
                                                @endif

                                                <form action="{{ route('bookings.destroy', $b) }}" method="POST" class="inline"
                                                      onsubmit="return confirm('Hapus booking {{ $b->booking_code }}?')">
                                                    @csrf @method('DELETE')
                                                    <button class="text-red-600 hover:underline">Hapus</button>
                                                </form>
                                            @else
                                                <span class="text-slate-400">Terkonversi</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="py-4 text-center text-slate-400">Belum ada jadwal booking bulan ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Form Create / Update Booking -->
            <div class="bg-white p-5 rounded-xl shadow-sm h-fit">
                @php
                    $isEdit = isset($editingBooking) && $editingBooking;
                    $selectedUnitId = $isEdit ? ($editingBooking->details->first()?->product_unit_id ?? '') : '';
                @endphp

                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-base">
                        {{ $isEdit ? 'Edit Booking (' . $editingBooking->booking_code . ')' : 'Buat Booking Baru' }}
                    </h3>
                    @if($isEdit)
                        <a href="{{ route('calendar.index') }}" class="text-xs text-slate-500 hover:underline">Batal Edit</a>
                    @endif
                </div>

                <form action="{{ $isEdit ? route('bookings.update', $editingBooking) : route('bookings.store') }}"
                      method="POST" class="space-y-3 text-sm">
                    @csrf
                    @if($isEdit)
                        @method('PATCH')
                    @endif

                    <div>
                        <label class="block text-xs font-medium mb-1">Pelanggan</label>
                        <select name="customer_id" required class="w-full border rounded px-3 py-2">
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}"
                                    @selected(old('customer_id', $editingBooking->customer_id ?? '') == $c->id)>
                                    {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium mb-1">Unit Barang (Serial Number)</label>
                        <select name="product_unit_id" required class="w-full border rounded px-3 py-2">
                            <option value="">-- Pilih Unit --</option>
                            @foreach($units as $u)
                                <option value="{{ $u->id }}"
                                    @selected(old('product_unit_id', $selectedUnitId) == $u->id)>
                                    {{ $u->serial_number }} - {{ $u->product->name ?? '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-medium mb-1">Tanggal Mulai</label>
                            <input type="date" name="start_date" required
                                   value="{{ old('start_date', $editingBooking->start_date ?? '') }}"
                                   class="w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Tanggal Selesai</label>
                            <input type="date" name="end_date" required
                                   value="{{ old('end_date', $editingBooking->end_date ?? '') }}"
                                   class="w-full border rounded px-3 py-2">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium mb-1">Catatan</label>
                        <textarea name="notes" rows="2" class="w-full border rounded px-3 py-2">{{ old('notes', $editingBooking->notes ?? '') }}</textarea>
                    </div>

                    <button type="submit" class="w-full bg-[#152842] text-white py-2 rounded font-medium hover:bg-slate-800">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Booking' }}
                    </button>
                </form>
            </div>
        </div>
    </main>
</div>
</body>
</html>