<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Customer;
use App\Models\ProductUnit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CalendarController extends Controller
{
    // READ: Kalender bulanan + daftar booking
    public function index(Request $request)
    {
        $month = (int) $request->get('month', now()->month);
        $year = (int) $request->get('year', now()->year);

        $currentDate = Carbon::createFromDate($year, $month, 1);
        $startOfMonth = $currentDate->copy()->startOfMonth();
        $endOfMonth = $currentDate->copy()->endOfMonth();

        $bookings = Booking::with(['customer', 'details.unit.product'])
            ->where('start_date', '<=', $endOfMonth->toDateString())
            ->where('end_date', '>=', $startOfMonth->toDateString())
            ->orderBy('start_date')
            ->get();

        // Booking yang dipilih untuk diedit (opsional via ?edit=ID)
        $editingBooking = null;
        if ($request->filled('edit')) {
            $editingBooking = Booking::with('details')->find($request->get('edit'));
        }

        $customers = Customer::orderBy('name')->get();
        $units = ProductUnit::with('product')->where('status', 'ready')->get();

        return view('calendar.index', compact(
            'currentDate', 'bookings', 'editingBooking', 'customers', 'units'
        ));
    }

    // CREATE: Buat booking baru + cek bentrokan jadwal
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'product_unit_id' => 'required|exists:product_units,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'notes' => 'nullable|string',
        ]);

        if ($this->hasDateConflict($request->product_unit_id, $request->start_date, $request->end_date)) {
            return back()->withErrors(['conflict' => 'Unit sudah dibooking pada rentang tanggal tersebut!'])->withInput();
        }

        $unit = ProductUnit::with('product')->findOrFail($request->product_unit_id);

        DB::transaction(function () use ($request, $unit) {
            $booking = Booking::create([
                'customer_id' => $request->customer_id,
                'created_by' => auth()->id(),
                'booking_code' => 'BK-' . strtoupper(uniqid()),
                'source' => 'admin',
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'status' => 'pending',
                'notes' => $request->notes,
            ]);

            BookingDetail::create([
                'booking_id' => $booking->id,
                'product_unit_id' => $unit->id,
                'price_per_day' => $unit->product->price_per_day,
            ]);
        });

        return redirect()->route('calendar.index')->with('success', 'Booking berhasil dibuat.');
    }

    // UPDATE: Ubah pelanggan, unit, tanggal, atau catatan (hanya jika belum converted)
    public function update(Request $request, Booking $booking)
    {
        if ($booking->status === 'converted') {
            return redirect()->route('calendar.index')
                ->withErrors(['status' => 'Booking yang sudah menjadi Order tidak boleh diubah dari kalender.']);
        }

        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'product_unit_id' => 'required|exists:product_units,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'notes' => 'nullable|string',
        ]);

        // Cek bentrokan dengan mengabaikan booking yang sedang diedit
        if ($this->hasDateConflict($request->product_unit_id, $request->start_date, $request->end_date, $booking->id)) {
            return back()->withErrors(['conflict' => 'Tanggal atau unit bentrok dengan booking lain!'])->withInput();
        }

        $unit = ProductUnit::with('product')->findOrFail($request->product_unit_id);

        DB::transaction(function () use ($request, $booking, $unit) {
            $booking->update([
                'customer_id' => $request->customer_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'notes' => $request->notes,
            ]);

            $detail = $booking->details()->first();
            if ($detail) {
                $detail->update([
                    'product_unit_id' => $unit->id,
                    'price_per_day' => $unit->product->price_per_day,
                ]);
            } else {
                BookingDetail::create([
                    'booking_id' => $booking->id,
                    'product_unit_id' => $unit->id,
                    'price_per_day' => $unit->product->price_per_day,
                ]);
            }
        });

        return redirect()->route('calendar.index')->with('success', 'Data booking berhasil diperbarui.');
    }

    // UPDATE STATUS: Setujui (confirmed) atau tolak (rejected)
    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:confirmed,rejected',
        ]);

        if ($booking->status === 'converted') {
            return back()->withErrors(['status' => 'Booking sudah menjadi Order dan tidak bisa diubah.']);
        }

        $booking->update(['status' => $request->status]);

        return back()->with('success', 'Status booking diperbarui menjadi ' . $booking->status . '.');
    }

    // DELETE: Hapus/batalkan booking (blokir jika sudah converted)
    public function destroy(Booking $booking)
    {
        if ($booking->status === 'converted') {
            return back()->withErrors(['delete' => 'Booking yang sudah dikonversi menjadi Order tidak bisa dihapus.']);
        }

        $booking->delete();

        return redirect()->route('calendar.index')->with('success', 'Booking berhasil dihapus.');
    }

    // Helper cek bentrokan tanggal unit
    private function hasDateConflict(int $unitId, string $startDate, string $endDate, ?int $ignoreBookingId = null): bool
    {
        return BookingDetail::where('product_unit_id', $unitId)
            ->whereHas('booking', function ($q) use ($startDate, $endDate, $ignoreBookingId) {
                $q->whereIn('status', ['pending', 'confirmed', 'converted'])
                  ->where('start_date', '<=', $endDate)
                  ->where('end_date', '>=', $startDate);

                if ($ignoreBookingId) {
                    $q->where('id', '!=', $ignoreBookingId);
                }
            })
            ->exists();
    }
}