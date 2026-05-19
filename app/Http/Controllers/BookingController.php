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
        $validated = $request->validate([

            'customer_name' => [
                'required',
                'string',
                'min:3',
                'max:100'
            ],

            'contact' => [
                'required',
                'regex:/^[0-9+\-\s]+$/',
                'min:10',
                'max:20'
            ],

            'package_name' => [
                'required',
                'string',
                'min:3',
                'max:100'
            ],

            'departure_date' => [
                'required',
                'date',
                'after_or_equal:today'
            ],

            'participants' => [
                'required',
                'integer',
                'min:1',
                'max:1000'
            ],

            'price_per_person' => [
                'required',
                'numeric',
                'min:1000'
            ],

            'notes' => [
                'nullable',
                'string',
                'max:1000'
            ]

        ], [

            // CUSTOMER
            'customer_name.required' => 'Nama pemesan wajib diisi.',
            'customer_name.min' => 'Nama minimal 3 karakter.',
            'customer_name.max' => 'Nama maksimal 100 karakter.',

            // CONTACT
            'contact.required' => 'Kontak wajib diisi.',
            'contact.regex' => 'Kontak hanya boleh angka.',
            'contact.min' => 'Kontak minimal 10 digit.',
            'contact.max' => 'Kontak maksimal 20 digit.',

            // PACKAGE
            'package_name.required' => 'Paket wisata wajib diisi.',
            'package_name.min' => 'Nama paket minimal 3 karakter.',

            // DATE
            'departure_date.required' => 'Tanggal keberangkatan wajib diisi.',
            'departure_date.after_or_equal' => 'Tanggal tidak boleh kurang dari hari ini.',

            // PARTICIPANTS
            'participants.required' => 'Jumlah peserta wajib diisi.',
            'participants.min' => 'Minimal 1 peserta.',
            'participants.max' => 'Peserta terlalu banyak.',

            // PRICE
            'price_per_person.required' => 'Harga wajib diisi.',
            'price_per_person.min' => 'Harga minimal Rp 1.000.',

            // NOTES
            'notes.max' => 'Catatan maksimal 1000 karakter.'

        ]);

        Booking::create($validated);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $booking = Booking::findOrFail($id);

        return view('bookings.edit', compact('booking'));
    }

    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([

            'customer_name' => [
                'required',
                'string',
                'min:3',
                'max:100'
            ],

            'contact' => [
                'required',
                'regex:/^[0-9+\-\s]+$/',
                'min:10',
                'max:20'
            ],

            'package_name' => [
                'required',
                'string',
                'min:3',
                'max:100'
            ],

            'departure_date' => [
                'required',
                'date'
            ],

            'participants' => [
                'required',
                'integer',
                'min:1',
                'max:1000'
            ],

            'price_per_person' => [
                'required',
                'numeric',
                'min:1000'
            ],

            'status' => [
                'required',
                'in:Menunggu,Dikonfirmasi,Selesai,Dibatalkan'
            ],

            'notes' => [
                'nullable',
                'string',
                'max:1000'
            ]

        ]);

        $booking->update($validated);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking berhasil diperbarui.');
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