<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trip;
use App\Models\Booking;

class BookingController extends Controller
{
    public function searchBus(Request $req)
{
    $states = [
        "Johor","Kedah","Kelantan","Melaka","Negeri Sembilan",
        "Pahang","Perak","Perlis","Penang","Sabah","Sarawak",
        "Selangor","Terengganu","Kuala Lumpur"
    ];

    $recommendedTrips = Trip::with('bus.user', 'route')
        ->whereDate('departure_time', '>=', now())
        ->orderBy('departure_time', 'asc')
        ->limit(6)
        ->get();

    $bookings = collect();

    return view('passenger.search', compact('states', 'recommendedTrips', 'bookings'));
}

    public function selectBus(Request $req)
    {
        $from = $req->from;
        $to = $req->to;
        $date = $req->date;
        $trips = Trip::with('bus', 'route')
            ->whereHas('route', function ($q) use ($from, $to) {
                $q->where('origin', $from)
                    ->where('destination', $to);
            })
            ->whereDate('departure_time', $date)
            ->get();

        return view('passenger.selectBus', ['trips' => $trips]);
    }

    public function showSeat($tripId)
    {
        $trip = Trip::with('bus', 'route', 'bus.user', 'bookings.seats')->findOrFail($tripId);
        $allSeats = $trip->bus->seats;
        $bookedSeatIds = [];
        foreach ($trip->bookings as $booking) {
            foreach ($booking->seats as $seat) {
                $bookedSeatIds[] = $seat->id;
            }
        }

        // Calculate available seats count
        $totalSeats = $allSeats->count();
        $bookedCount = count($bookedSeatIds);
        $availableCount = $totalSeats - $bookedCount;

        // Calculate duration
        $depart = \Carbon\Carbon::parse($trip->departure_time);
        $arrive = \Carbon\Carbon::parse($trip->arrival_time);
        $duration = $depart->diff($arrive);
        $durationText = $duration->format('%h') . 'h ' . $duration->format('%i') . 'm';

        return view('passenger.showSeat', compact('trip', 'allSeats', 'bookedSeatIds', 'availableCount', 'depart', 'arrive', 'durationText'));
    }

    public function confirmSeat(Request $req)
    {
        $req->validate([
            'trip_id' => 'required|exists:trips,id',
            'seat_id' => 'required|exists:seats,id',
            'price' => 'required|numeric'
        ]);
        $user = auth()->user();

        if (!$user) {
            return redirect()->to('/login')->with('error', 'Please login to book a seat');
        }

        $existingBooking = Booking::whereHas('seats', function ($q) use ($req) {
            $q->where('seat_id', $req->seat_id);
        })->where('trip_id', $req->trip_id)
            ->where('status', 'booked')
            ->first();

        if ($existingBooking) {
            return redirect()->back()->with('error', 'This seat is already booked!');
        }

        $booking = Booking::create([
            'user_id' => $user->id,
            'trip_id' => $req->trip_id,
            'status' => 'booked',
            'payment_status' => 'unpaid'
        ]);

        $booking->seats()->attach($req->seat_id);
        return redirect()->to('/confirmInfo?booking_id=' . $booking->id);
    }

    public function confirmPassengerInfo(Request $req)
    {
        $bookingId = $req->booking_id;

        if (!$bookingId) {
            return redirect()->to('/search')->with('error', 'Invalid booking');
        }

        $booking = Booking::with('trip.bus.user', 'trip.route', 'seats')->find($bookingId);

        if (!$booking) {
            return redirect()->to('/search')->with('error', 'Booking not found');
        }
        return view('passenger.confirmInfo', compact('booking'));
    }

    public function storePassengerInfo(Request $req)
{
    $req->validate([
        'email' => 'required|email',
        'phone' => 'required|string',
        'passenger_name' => 'required|string',
        'age' => 'required|integer|min:1|max:120',
        'booking_id' => 'required|exists:bookings,id'
    ]);

    $booking = Booking::findOrFail($req->booking_id);

    $booking->update([
        'email' => $req->email,
        'phone' => $req->phone,
        'passenger_name' => $req->passenger_name,
        'passenger_age' => $req->age,

        'payment_status' => 'paid',
        'status' => 'confirmed'
    ]);

    return view('passenger.success');
}

    public function viewBooking(Request $req)
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->to('/search')->with('error', 'Please login to view bookings');
        }

        $bookings = Booking::with('trip.bus.user', 'trip.route', 'seats')
    ->where('user_id', $user->id)
    ->orderBy('created_at', 'desc')
    ->get();

        return view('passenger.viewBooking', compact('bookings'));
    }

    public function cancelBooking($bookingId)
    {
        $user = auth()->user();

        $booking = Booking::where('id', $bookingId)
            ->where('user_id', $user->id)
            ->first();

        if (!$booking) {
            return response()->json(['success' => false, 'message' => 'Booking not found'], 404);
        }

        $booking->update([
            'status' => 'cancelled',
            'payment_status' => 'cancelled'
        ]);

        return response()->json(['success' => true, 'message' => 'Cancel successful']);
    }
}
