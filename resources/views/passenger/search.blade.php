@extends('layouts.app')

@section('title', 'Search Bus')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
@endpush

@section('content')

<div class="mt-4">

    <div class="card mb-4">
        <div class="card-body">

            <form method="GET" action="/selectBus">
                <div class="row g-3 align-items-end">

                    <div class="col-md-3 position-relative">
    <label class="form-label fw-bold">From</label>
    <input type="text" id="from" name="from" class="form-control" placeholder="From" readonly>

    <div id="from-menu"
         class="position-absolute w-100 bg-white shadow border rounded d-none"
         style="z-index:999; max-height:200px; overflow-y:auto;">
        @foreach($states as $state)
            <div class="p-2 from-item" style="cursor:pointer;">
                {{ $state }}
            </div>
        @endforeach
    </div>
</div>

<div class="col-md-3 position-relative">
    <label class="form-label fw-bold">To</label>
    <input type="text" id="to" name="to" class="form-control" placeholder="To" readonly>

    <div id="to-menu"
         class="position-absolute w-100 bg-white shadow border rounded d-none"
         style="z-index:999; max-height:200px; overflow-y:auto;">
        @foreach($states as $state)
            <div class="p-2 to-item" style="cursor:pointer;">
                {{ $state }}
            </div>
        @endforeach
    </div>
</div>

                    <div class="col-md-3">
    <label class="form-label fw-bold">Date</label>

    <div class="input-group">
        <input type="text" id="date" name="date" class="form-control" placeholder="Select Date" readonly>
        <span class="input-group-text">
            <i class="bi bi-calendar"></i>
        </span>
    </div>
</div>

                    

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">Search</button>
                    </div>

                </div>
            </form>

        </div>
    </div>

    <h3 class="mb-3">Popular Routes</h3>

    @if($recommendedTrips->isEmpty())
        <div class="alert alert-info text-center">
            No trips available. Please check back later.
        </div>
    @else

        @foreach($recommendedTrips as $trip)
            @php
                $totalSeats = $trip->bus->seats->count();
                $bookedSeats = $trip->bookings->count();
                $availableSeats = $totalSeats - $bookedSeats;

                $depart = \Carbon\Carbon::parse($trip->departure_time);
                $arrive = \Carbon\Carbon::parse($trip->arrival_time);
                $durationText = $depart->diff($arrive)->format('%h h %i m');
            @endphp

            <div class="card mb-3">
                <div class="card-body">
                    <div class="row align-items-center">

                        <div class="col-md-3">
                            <h4>{{ $trip->bus->user->name ?? 'Bus Company' }}</h4>
                            <small class="text-muted">{{ $trip->bus->bus_name }}</small>
                            <div class="mt-2">
                                <strong>{{ $availableSeats }}</strong> seats available
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center">

                                <div class="text-center">
                                    <div class="fs-3 fw-bold">{{ $depart->format('H:i') }}</div>
                                    <div class="text-muted">{{ $trip->route->origin }}</div>
                                </div>

                                <div class="text-center flex-grow-1 mx-3">
                                    <div class="text-muted">{{ $durationText }}</div>
                                    <hr>
                                </div>

                                <div class="text-center">
                                    <div class="fs-3 fw-bold">{{ $arrive->format('H:i') }}</div>
                                    <div class="text-muted">{{ $trip->route->destination }}</div>
                                </div>

                            </div>
                        </div>

                        <div class="col-md-3 text-end">
                            <div class="fs-3 fw-bold">RM {{ number_format($trip->price, 2) }}</div>
                            <a href="/showSeat/{{ $trip->id }}" class="btn btn-primary mt-2">
                                View Seats
                            </a>
                        </div>

                    </div>
                </div>
            </div>

        @endforeach
    @endif

</div>

@endsection


@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const fromInput = document.getElementById("from");
    const toInput = document.getElementById("to");

    const fromMenu = document.getElementById("from-menu");
    const toMenu = document.getElementById("to-menu");

    // Toggle dropdown
    fromInput.addEventListener("click", () => {
        fromMenu.classList.toggle("d-none");
        toMenu.classList.add("d-none");
    });

    toInput.addEventListener("click", () => {
        toMenu.classList.toggle("d-none");
        fromMenu.classList.add("d-none");
    });

    // Select FROM
    document.querySelectorAll(".from-item").forEach(item => {
        item.addEventListener("click", function () {
            fromInput.value = this.innerText;
            fromMenu.classList.add("d-none");
        });
    });

    // Select TO
    document.querySelectorAll(".to-item").forEach(item => {
        item.addEventListener("click", function () {
            toInput.value = this.innerText;
            toMenu.classList.add("d-none");
        });
    });

    // Close dropdown when click outside
    document.addEventListener("click", function (e) {
        if (!fromInput.contains(e.target) && !fromMenu.contains(e.target)) {
            fromMenu.classList.add("d-none");
        }

        if (!toInput.contains(e.target) && !toMenu.contains(e.target)) {
            toMenu.classList.add("d-none");
        }
    });

    flatpickr("#date", {
        dateFormat: "Y-m-d",
        minDate: "today",
        allowInput: false
    });

});
</script>

@endpush