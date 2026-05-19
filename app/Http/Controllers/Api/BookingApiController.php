<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingApiController extends Controller
{
    // GET ALL
    public function index()
    {
        $bookings = Booking::latest()->get();

        return response()->json([
            'success' => true,
            'total_booking' => $bookings->count(),
            'data' => $bookings
        ]);
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required',
            'contact' => 'required',
            'package_name' => 'required',
            'departure_date' => 'required',
            'participants' => 'required',
            'price_per_person' => 'required',
        ]);

        $booking = Booking::create([
            'customer_name' => $request->customer_name,
            'contact' => $request->contact,
            'package_name' => $request->package_name,
            'departure_date' => $request->departure_date,
            'participants' => $request->participants,
            'price_per_person' => $request->price_per_person,
            'status' => 'Menunggu',
            'notes' => $request->notes,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil dibuat',
            'data' => $booking
        ]);
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $booking->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil diupdate',
            'data' => $booking
        ]);
    }

    // DELETE
    public function destroy($id)
    {
        Booking::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil dihapus'
        ]);
    }
}