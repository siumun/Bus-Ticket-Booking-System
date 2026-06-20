@extends('layouts.app')

@section('title', 'Select Seat')

@push('styles')
<link href="{{ asset('css/passengerSeat.css') }}" rel="stylesheet">
@endpush

@section('content')

<div class="container mt-4 mb-5">
    <div class="row">

        <!-- LEFT: Seat Selection -->
        <div class="col-md-8">
            <div class="card">

                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Select Your Seat</h4>
                </div>

                <div class="card-body">

                    <div class="bus-layout text-center mb-3">
                        <strong>BUS FRONT</strong>
                        <hr>
                    </div>

                    <div class="seats-container">

                        @php
                        $sortedSeats = $allSeats->sort(function($a, $b) {
                            preg_match('/([A-Z]+)(\d+)/', $a->seat_number, $aParts);
                            preg_match('/([A-Z]+)(\d+)/', $b->seat_number, $bParts);

                            if ($aParts[1] != $bParts[1]) {
                                return strcmp($aParts[1], $bParts[1]);
                            }

                            return intval($aParts[2]) - intval($bParts[2]);
                        });

                        $seatPairs = [];
                        $temp = [];

                        foreach ($sortedSeats as $seat) {
                            $temp[] = $seat;

                            if (count($temp) == 2) {
                                $seatPairs[] = $temp;
                                $temp = [];
                            }
                        }

                        if (count($temp) > 0) {
                            $seatPairs[] = $temp;
                        }
                        @endphp

                        @foreach($seatPairs as $pair)
                        <div class="seat-row">

                            @foreach($pair as $seat)
                                @php
                                    $isBooked = in_array($seat->id, $bookedSeatIds);
                                @endphp

                                @if($isBooked)
                                    <div class="seat seat-booked">❌</div>
                                @else
                                    <div class="seat seat-available"
                                         onclick="selectSeat(this, {{ $trip->id }}, {{ $seat->id }}, '{{ $seat->seat_number }}', {{ $trip->price }})">
                                        {{ $seat->seat_number }}
                                    </div>
                                @endif
                            @endforeach

                            @if(count($pair) == 1)
                                <div style="width:70px;"></div>
                            @endif

                        </div>
                        @endforeach

                    </div>

                    <hr class="mt-4">

                    <!-- Legend -->
                    <div class="d-flex justify-content-center gap-4 mt-3">

                        <div class="d-flex align-items-center">
                            <div class="seat seat-available me-2" style="width:20px;height:20px;"></div>
                            Available
                        </div>

                        <div class="d-flex align-items-center">
                            <div class="seat seat-selected me-2" style="width:20px;height:20px;"></div>
                            Selected
                        </div>

                        <div class="d-flex align-items-center">
                            <div class="seat seat-booked me-2" style="width:20px;height:20px;"></div>
                            Booked
                        </div>

                    </div>

                </div>
            </div>
        </div>

        <!-- RIGHT: Bus Info -->
        <div class="col-md-4">

            <div class="card">
                <div class="card-body">

                    <h3>{{ $trip->bus->user->name }}</h3>
                    <small class="text-muted">{{ $trip->bus->bus_name }}</small>

                    <hr>

                    <p><strong>From:</strong> {{ $trip->route->origin }}</p>
                    <p><strong>To:</strong> {{ $trip->route->destination }}</p>
                    <p><strong>Date:</strong> {{ $depart->format('d M Y') }}</p>

                    <hr>

                    <p><strong>Departure:</strong> {{ $depart->format('H:i') }}</p>
                    <p><strong>Arrival:</strong> {{ $arrive->format('H:i') }}</p>
                    <p><strong>Duration:</strong> {{ $durationText }}</p>

                </div>
            </div>

        </div>

    </div>
</div>

<!-- Bottom Confirm Bar -->
<div id="selectedSeatBar" class="selected-seat-bar">
    <div class="container d-flex justify-content-between align-items-center">

        <div id="selectedSeatText" class="fw-bold fs-5">
            0 seat | RM 0
        </div>

        <form method="POST" action="/confirmSeat">
            @csrf

            <input type="hidden" name="trip_id" id="trip_id">
            <input type="hidden" name="seat_id" id="seat_id">
            <input type="hidden" name="seat_number" id="seat_number">
            <input type="hidden" name="price" id="price">

            <button type="submit" id="confirmBtn" class="btn btn-primary" disabled>
                Confirm
            </button>
        </form>

    </div>
</div>

@endsection


@push('scripts')
<script>
let selectedSeat = null;

function selectSeat(el, tripId, seatId, seatNumber, price) {

    const bar = document.getElementById('selectedSeatBar');
    const btn = document.getElementById('confirmBtn');

    if (selectedSeat && selectedSeat.seatId === seatId) {
        el.classList.remove('seat-selected');
        el.classList.add('seat-available');

        selectedSeat = null;

        bar.classList.remove('show');
        btn.disabled = true;

        resetForm();
        return;
    }

    document.querySelectorAll('.seat-selected').forEach(s => {
        s.classList.remove('seat-selected');
        s.classList.add('seat-available');
    });

    el.classList.remove('seat-available');
    el.classList.add('seat-selected');

    selectedSeat = { tripId, seatId, seatNumber, price };

    document.getElementById('selectedSeatText').innerHTML =
        `1 seat | ${seatNumber} | RM ${price}`;

    document.getElementById('trip_id').value = tripId;
    document.getElementById('seat_id').value = seatId;
    document.getElementById('seat_number').value = seatNumber;
    document.getElementById('price').value = price;

    bar.classList.add('show');
    btn.disabled = false;
}

function resetForm() {
    document.getElementById('trip_id').value = '';
    document.getElementById('seat_id').value = '';
    document.getElementById('seat_number').value = '';
    document.getElementById('price').value = '';
}
</script>
@endpush