<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trip;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;

class SeatController extends Controller
{
    //
    public function getSeats($id)
{
    $trip = Trip::with(['bus.seats'])->findOrFail($id);
    
    $bookedSeatIds = DB::table('booking_seats')
        ->whereIn('booking_id', DB::table('bookings')->where('trip_id', $id)->pluck('id'))
        ->pluck('seat_id')
        ->toArray();
    
    $seats = [];
    foreach ($trip->bus->seats as $seat) {
        $seats[] = [
            'seat_number' => $seat->seat_number,
            'is_booked' => in_array($seat->id, $bookedSeatIds),
        ];
    }
    
    return response()->json(['seats' => $seats]);
}
}