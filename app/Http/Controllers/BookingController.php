<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::query();

        if ($request->filled('search')) {

            $query->where(function ($q) use ($request) {

                $q->where('customer_name', 'like', '%' . $request->search . '%')
                ->orWhere('contact', 'like', '%' . $request->search . '%');

            });
        }

        // FILTER STATUS
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // FILTER PAKET
        if ($request->filled('package_name')) {
            $query->where('package_name', 'like', '%' . $request->package_name . '%');
        }

        // FILTER TANGGAL
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('departure_date', [
                $request->start_date,
                $request->end_date
            ]);
        }

        // DATA FILTER
        $bookings = $query->latest()->paginate(7);

        // TOTAL SEMUA BOOKING
        $totalBookings = Booking::count();

        // TOTAL SEMUA PENDAPATAN
        $totalRevenue = Booking::whereIn('status', [
            'Dikonfirmasi',
            'Selesai'
        ])
        ->get()
        ->sum(function ($booking) {

            return $booking->participants
                * $booking->price_per_person;
        });

        return view('bookings.index', [
            'bookings' => $bookings,
            'totalBookings' => $totalBookings,
            'totalRevenue' => $totalRevenue,
        ]);
    }

    public function create()
    {
        return view('bookings.create');
    }

    public function store(Request $request)
    {
        // VALIDASI
        $request->validate([
            'customer_name' => 'required',
            'contact' => 'required',
            'package_name' => 'required',
            'departure_date' => 'required|date|after_or_equal:today',
            'participants' => 'required|integer|min:1',
            'price_per_person' => 'required|numeric|min:0',
        ]);

        Booking::create([
            'customer_name' => $request->customer_name,
            'contact' => $request->contact,
            'package_name' => $request->package_name,
            'departure_date' => $request->departure_date,
            'participants' => $request->participants,
            'price_per_person' => $request->price_per_person,
            'status' => 'Menunggu',
            'notes' => $request->notes,
        ]);

        return redirect('/bookings')
            ->with('success', 'Booking berhasil ditambahkan');
    }

    public function edit($id)
    {
        $booking = Booking::findOrFail($id);

        return view('bookings.edit', compact('booking'));
    }

    public function update(Request $request, $id)
{
    $booking = Booking::findOrFail($id);

    // VALIDASI INPUT
    $request->validate([
        'customer_name' => 'required',
        'contact' => 'required',
        'package_name' => 'required',
        'departure_date' => 'required|date',
        'participants' => 'required|integer|min:1',
        'price_per_person' => 'required|numeric|min:0',
        'status' => 'required',
    ]);

    // STATUS LAMA
    $currentStatus = $booking->status;

    // STATUS BARU
    $newStatus = $request->status;

    // VALIDASI ALUR STATUS
    if (!$this->canChangeStatus($currentStatus, $newStatus)) {

        return back()
            ->with('error', 'Perubahan status tidak valid')
            ->withInput();
    }

    // UPDATE DATA
    $booking->update([
        'customer_name' => $request->customer_name,
        'contact' => $request->contact,
        'package_name' => $request->package_name,
        'departure_date' => $request->departure_date,
        'participants' => $request->participants,
        'price_per_person' => $request->price_per_person,
        'status' => $newStatus,
        'notes' => $request->notes,
    ]);

    return redirect('/bookings')
        ->with('success', 'Booking berhasil diupdate');
}

    public function destroy($id)
    {
        Booking::findOrFail($id)->delete();

        return redirect('/bookings')
            ->with('success', 'Booking berhasil dihapus');
    }

    // VALIDASI ALUR STATUS
    private function canChangeStatus($current, $new)
{
    // Bersihkan spasi
    $current = trim($current);
    $new = trim($new);

    // Jika status tidak berubah
    if ($current == $new) {
        return true;
    }

    // RULE WORKFLOW
    $rules = [

        'Menunggu' => [
            'Dikonfirmasi',
            'Dibatalkan'
        ],

        'Dikonfirmasi' => [
            'Selesai',
            'Dibatalkan'
        ],

        // FINAL STATE
        'Selesai' => [],

        'Dibatalkan' => [],
    ];

    return in_array($new, $rules[$current] ?? []);
}

public function exportCsv()
{
    $fileName = 'bookings.csv';

    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => 'attachment; filename="'.$fileName.'"',
    ];

    $callback = function () {

        $handle = fopen('php://output', 'w');

        fputcsv($handle, [
            'Nama',
            'Kontak',
            'Paket',
            'Tanggal',
            'Peserta',
            'Harga',
            'Status'
        ]);

        foreach (Booking::all() as $booking) {

            fputcsv($handle, [
                $booking->customer_name,
                $booking->contact,
                $booking->package_name,
                $booking->departure_date,
                $booking->participants,
                $booking->price_per_person,
                $booking->status,
            ]);
        }

        fclose($handle);
    };

    return response()->stream($callback, 200, $headers);
}
}