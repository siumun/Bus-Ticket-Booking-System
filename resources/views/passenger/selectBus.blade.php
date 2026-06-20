@extends('layouts.app')

@section('title', 'Select Bus')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
@endpush

@section('content')

<!-- Search Card -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="/selectBus">
            <div class="row g-3 align-items-end">

                <!-- From -->
                <div class="col-md-3 position-relative">
                    <label class="form-label fw-bold">From</label>
                    <input type="text" id="from" name="from"
                           class="form-control"
                           value="{{ request('from') }}"
                           readonly style="cursor: pointer;">
                    <div class="position-absolute w-100 d-none bg-white shadow-sm border rounded"
                         id="from-menu"
                         style="z-index:999; max-height: 300px; overflow-y: auto;"></div>
                </div>

                <!-- To -->
                <div class="col-md-3 position-relative">
                    <label class="form-label fw-bold">To</label>
                    <input type="text" id="to" name="to"
                           class="form-control"
                           value="{{ request('to') }}"
                           readonly style="cursor: pointer;">
                    <div class="position-absolute w-100 d-none bg-white shadow-sm border rounded"
                         id="to-menu"
                         style="z-index:999; max-height: 300px; overflow-y: auto;"></div>
                </div>

                <!-- Date -->
                <div class="col-md-3">
                    <label class="form-label fw-bold">Date</label>
                    <input type="text" id="date" name="date"
                           class="form-control"
                           value="{{ request('date') }}">
                </div>

                <!-- Button -->
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">Search</button>
                </div>

            </div>
        </form>
    </div>
</div>

<!-- Results -->
@if($trips->isEmpty())

    <div class="alert alert-info text-center">
        <p class="mb-0">
            No buses found from {{ request('from') }} to {{ request('to') }} on {{ request('date') }}.
        </p>
    </div>

@else

    @foreach($trips as $trip)
        @php
            $totalSeats = $trip->bus->seats->count();
            $bookedSeats = $trip->bookings->count();
            $availableSeats = $totalSeats - $bookedSeats;

            $depart = \Carbon\Carbon::parse($trip->departure_time);
            $arrive = \Carbon\Carbon::parse($trip->arrival_time);
            $duration = $depart->diff($arrive);
            $durationText = $duration->format('%h') . 'h ' . $duration->format('%i') . 'm';
        @endphp

        <div class="card mb-3">
            <div class="card-body">
                <div class="row align-items-center">

                    <!-- Company -->
                    <div class="col-md-3">
                        <h4 class="mb-0">{{ $trip->bus->user->name }}</h4>
                        <small class="text-muted">{{ $trip->bus->bus_name }}</small>

                        <div class="mt-2">
                            <span class="fw-bold">{{ $availableSeats }}</span>
                            <span class="text-muted">seats available</span>
                        </div>
                    </div>

                    <!-- Time -->
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between align-items-center">

                            <div class="text-center" style="min-width: 100px;">
                                <div class="fs-2 fw-bold">{{ $depart->format('H:i') }}</div>
                                <div class="text-muted">{{ $trip->route->origin }}</div>
                            </div>

                            <div class="text-center flex-grow-1 mx-3">
                                <div class="text-muted mb-1">{{ $durationText }}</div>
                                <div style="height:2px;background:#ccc;width:100%;"></div>
                            </div>

                            <div class="text-center" style="min-width: 100px;">
                                <div class="fs-2 fw-bold">{{ $arrive->format('H:i') }}</div>
                                <div class="text-muted">{{ $trip->route->destination }}</div>
                            </div>

                        </div>
                    </div>

                    <!-- Price -->
                    <div class="col-md-3 text-end">
                        <div class="fs-2 fw-bold">
                            RM {{ number_format($trip->price, 2) }}
                        </div>
                        <div class="mt-2">
                            <a href="/showSeat/{{ $trip->id }}" class="btn btn-primary">
                                View Seats
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    @endforeach

@endif

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="{{ asset('js/search.js') }}"></script>

<script>
    flatpickr("#date", {
        minDate: "today",
        dateFormat: "Y-m-d"
    });
</script>
@endpush