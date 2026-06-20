@extends('layouts.app')

@section('title', 'Confirm Info - Bus Ticket System')

@push('styles')
<style>
    /* optional: keep page-specific styling here if needed */
</style>
@endpush

@section('content')
<div class="container">
    <div class="row">
        <!-- Left side: Contact & Passenger Details -->
        <div class="col-md-7">
            <div class="card mb-3">
                <div class="card-body">
                    <h4 class="mb-3">Contact details</h4>
                    <p class="text-muted small">Ticket details will be sent to</p>

                    <form method="POST" action="/confirmInfo" id="infoForm">
                        @csrf
                        <input type="hidden" name="booking_id" value="{{ $booking->id }}">

                        <div class="mb-3">
                            <label class="form-label">Email ID</label>
                            <input type="email" name="email" id="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}"
                                   placeholder="Please enter valid email">
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <div class="row">
                                <div class="col-3">
                                    <select name="country_code" class="form-select">
                                        <option value="+60">+60 (MYS)</option>
                                    </select>
                                </div>
                                <div class="col-9">
                                    <input type="text" name="phone" id="phone"
                                           class="form-control @error('phone') is-invalid @enderror"
                                           value="{{ old('phone') }}"
                                           placeholder="Please enter valid phone number">
                                    @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr>

                        <h4 class="mb-3">Passenger details</h4>

                        <div class="mb-3">
                            <label class="form-label">Passenger 1</label>
                            <input type="text" name="passenger_name" id="passenger_name"
                                   class="form-control @error('passenger_name') is-invalid @enderror"
                                   value="{{ old('passenger_name') }}"
                                   placeholder="Please enter a valid name">
                            @error('passenger_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Age</label>
                            <input type="number" name="age" id="age"
                                   class="form-control @error('age') is-invalid @enderror"
                                   value="{{ old('age') }}"
                                   placeholder="Enter Age">
                            @error('age')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </form>
                </div>
            </div>
        </div>

        <!-- Right side: Booking Summary -->
        <div class="col-md-5">
            <div class="card mb-3">
                <div class="card-body">

                    <h5 class="mb-3">
                        {{ $booking->trip->bus->user->name ?? 'Bus Company' }}
                    </h5>

                    <div class="text-muted small mb-3">
                        <div>{{ $booking->trip->bus->bus_name ?? '' }}</div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <div>
                            <strong>
                                {{ \Carbon\Carbon::parse($booking->trip->departure_time)->format('d M · H:i') }}
                            </strong><br>
                            <span class="text-muted">
                                {{ $booking->trip->route->origin }}
                            </span>
                        </div>

                        <div class="my-1" style="margin-left: 20px;">
                            <span class="text-muted">↓</span>
                        </div>

                        <div>
                            <strong>
                                {{ \Carbon\Carbon::parse($booking->trip->arrival_time)->format('d M · H:i') }}
                            </strong><br>
                            <span class="text-muted">
                                {{ $booking->trip->route->destination }}
                            </span>
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <h6>Seat details</h6>
                        <p class="fw-bold fs-4">
                            @foreach($booking->seats as $seat)
                                {{ $seat->seat_number }}
                            @endforeach
                        </p>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Amount</span>
                        <strong>RM {{ number_format($booking->trip->price, 2) }}</strong>
                    </div>

                    <hr>

                    <button type="submit" form="infoForm"
                            class="btn btn-primary w-100 py-2">
                        Pay Now
                    </button>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection