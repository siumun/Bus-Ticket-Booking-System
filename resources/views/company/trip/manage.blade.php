@extends('layouts.app')

@section('title', 'Manage Trips')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Trips</h2>
        <a href="{{ route('company.trip.create') }}" class="btn btn-primary">Add New Trip</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($trips->isEmpty())
        <div class="alert alert-info">No trips found. Click "Add New Trip" to create one.</div>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Bus</th>
                    <th>Route</th>
                    <th>Departure Time</th>
                    <th>Arrival Time</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
    @foreach($trips as $trip)
    <tr>
        <td>{{ $trip->id }}</td>
        <td>{{ $trip->bus->bus_name ?? 'N/A' }} ({{ $trip->bus->plate_number ?? 'N/A' }})</td>
        <td>{{ $trip->route->origin ?? 'N/A' }} → {{ $trip->route->destination ?? 'N/A' }}</td>
        <td>{{ $trip->departure_time }}</td>
        <td>{{ $trip->arrival_time }}</td>
        <td>RM {{ number_format($trip->price, 2) }}</td>
        <td>
            <a href="{{ route('company.trip.edit', $trip->id) }}" class="btn btn-sm btn-primary">Update</a>
            <form action="{{ route('company.trip.destroy', $trip->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Cancel</button>
            </form>
            <button type="button" class="btn btn-sm btn-info view-seat-btn" data-trip-id="{{ $trip->id }}" data-bus-name="{{ $trip->bus->bus_name ?? 'Bus' }}" data-bus-plate="{{ $trip->bus->plate_number ?? 'N/A' }}" data-route-origin="{{ $trip->route->origin ?? 'N/A' }}" data-route-destination="{{ $trip->route->destination ?? 'N/A' }}" data-price="{{ $trip->price }}">
                View Seat
            </button>
        </td>
    </tr>
    @endforeach
</tbody>
        </table>
    @endif
</div>

<div class="modal fade" id="seatModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Seat Layout</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="seatModalBody">
                <div class="text-center">Loading seats...</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
.seats-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
}
.seat-row {
    display: flex;
    gap: 30px;
    justify-content: center;
}
.seat {
    width: 70px;
    height: 70px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    font-weight: bold;
    font-size: 14px;
}
.seat-available {
    background-color: #28a745;
    color: white;
    border: 2px solid #1e7e34;
}
.seat-available:hover {
    background-color: #218838;
    transform: scale(1.05);
}
.seat-booked {
    background-color: #dc3545;
    color: white;
    border: 2px solid #bd2130;
    cursor: not-allowed;
    font-size: 24px;
}
.bus-layout {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 12px;
}
</style>

<script>
document.querySelectorAll('.view-seat-btn').forEach(button => {
    button.addEventListener('click', function() {
        const tripId = this.dataset.tripId;
        const busName = this.dataset.busName;
        const busPlate = this.dataset.busPlate;
        const routeOrigin = this.dataset.routeOrigin;
        const routeDestination = this.dataset.routeDestination;
        const price = this.dataset.price;
        
        fetch(/company/trip/${tripId}/seats)
            .then(response => response.json())
            .then(data => {
                let html = `
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <strong>Bus:</strong> ${busName}<br>
                                            <strong>Plate:</strong> ${busPlate}
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Route:</strong> ${routeOrigin} → ${routeDestination}<br>
                                            <strong>Price:</strong> RM ${parseFloat(price).toFixed(2)}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bus-layout">
                        <div class="text-center mb-3">
                            <strong>BUS FRONT</strong>
                            <hr>
                        </div>
                        <div class="seats-container">
                `;
                
                const seatPairs = [];
                for (let i = 0; i < data.seats.length; i += 2) {
                    seatPairs.push(data.seats.slice(i, i + 2));
                }
                
                seatPairs.forEach(pair => {
                    html += '<div class="seat-row">';
                    pair.forEach(seat => {
                        if (seat.is_booked) {
                            html += <div class="seat seat-booked">X</div>;
                        } else {
                            html += <div class="seat seat-available">${seat.seat_number}</div>;
                        }
                    });
                    if (pair.length === 1) {
                        html += '<div style="width: 70px;"></div>';
                    }
                    html += '</div>';
                });
                
                html += `
                            <hr class="mt-4">
                            <div class="d-flex justify-content-center gap-4 mt-3">
                                <div class="d-flex align-items-center">
                                    <div style="width: 25px; height: 25px; background-color: #28a745; border-radius: 5px; margin-right: 8px;"></div>
                                    <span>Available</span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <div style="width: 25px; height: 25px; background-color: #dc3545; border-radius: 5px; margin-right: 8px;"></div>
                                    <span>Booked</span>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                
                document.getElementById('seatModalBody').innerHTML = html;
                new bootstrap.Modal(document.getElementById('seatModal')).show();
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('seatModalBody').innerHTML = '<div class="alert alert-danger">Failed to load seats. Please try again.</div>';
            });
    });
});
</script>
@endsection