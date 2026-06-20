@extends('layouts.app')

@section('title', 'My Bookings')

@section('content')

<h2 class="mb-4">My Bookings</h2>

@if(!isset($bookings) || $bookings->isEmpty())
    <div class="alert alert-info text-center">
        <p class="mb-0">You have no active bookings.</p>
        <a href="/search" class="btn btn-primary mt-3">Search Buses</a>
    </div>
@else
    @foreach($bookings as $booking)
        @php
            $trip = $booking->trip;
            $depart = \Carbon\Carbon::parse($trip->departure_time);

            $seatNumbers = [];
            foreach ($booking->seats as $seat) {
                $seatNumbers[] = $seat->seat_number;
            }

            $seatText = implode(' - ', $seatNumbers);
        @endphp

        <div class="card mb-3 shadow-sm" id="booking-{{ $booking->id }}">
            <div class="card-body">
                <div class="row align-items-center">

                    <!-- Booking Info -->
                    <div class="col-md-9">
                        <h4 class="mb-1">
                            {{ $trip->bus->user->name ?? 'Bus Company' }}
                        </h4>

                        <p class="text-muted mb-2">
                            Journey Start: {{ $depart->format('d M, h:i A') }}
                        </p>

                        <p class="mb-1">
                            <strong>From - To:</strong>
                            {{ $trip->route->origin }} - {{ $trip->route->destination }}
                        </p>

                        <p class="mb-1">
                            <strong>Pickup Point:</strong>
                            {{ $trip->route->origin }} Terminal ({{ $depart->format('H:i') }})
                        </p>

                        <p class="mb-0">
                            <strong>Seat No:</strong> {{ $seatText }}
                        </p>
                    </div>

                    <!-- Action -->
                    <div class="col-md-3 text-end">
                        <div class="h4 text-success">
                            RM {{ number_format($trip->price, 2) }}
                        </div>

                        <div class="d-flex gap-2 justify-content-end mt-2">
                            <button onclick="showCancelModal({{ $booking->id }})"
                                    class="btn btn-outline-danger btn-sm">
                                Cancel
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    @endforeach
@endif

<!-- Cancel Modal -->
<div id="cancelModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Cancel Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p>Are you sure you want to cancel this booking?</p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    No
                </button>
                <button type="button" id="confirmCancelBtn" class="btn btn-danger">
                    Yes, Cancel
                </button>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    let currentBookingId = null;
    let cancelModal = null;

    function showCancelModal(bookingId) {
        currentBookingId = bookingId;

        if (!cancelModal) {
            cancelModal = new bootstrap.Modal(document.getElementById('cancelModal'));
        }

        cancelModal.show();
    }

    document.getElementById('confirmCancelBtn').addEventListener('click', function () {
        if (!currentBookingId) return;

        fetch('/cancelBooking/' + currentBookingId, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Cancel successful');

                document.getElementById('booking-' + currentBookingId).remove();
                cancelModal.hide();

                if (document.querySelectorAll('[id^="booking-"]').length === 0) {
                    location.reload();
                }
            } else {
                alert('Cancel failed: ' + data.message);
            }
        })
        .catch(() => {
            alert('Something went wrong.');
        });
    });
</script>
@endpush