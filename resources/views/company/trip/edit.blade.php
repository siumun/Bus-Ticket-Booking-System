
@extends('layouts.app') 
@section('title', 'Edit Trip')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h2>Edit Trip</h2>
                    <a href="{{ route('company.trip.index') }}" class="btn btn-secondary float-end">Back</a>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('company.trip.update', $trip->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label>Bus</label>
                            <select name="bus_id" class="form-control" required>
                                @foreach($buses as $bus)
                                    <option value="{{ $bus->id }}" {{ $trip->bus_id == $bus->id ? 'selected' : '' }}>
                                        {{ $bus->bus_name }} ({{ $bus->plate_number }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Route</label>
                            <select name="route_id" class="form-control" required>
                                @foreach($routes as $route)
                                    <option value="{{ $route->id }}" {{ $trip->route_id == $route->id ? 'selected' : '' }}>
                                        {{ $route->origin }} → {{ $route->destination }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Departure Time</label>
                            <input type="datetime-local" name="departure_time" class="form-control" value="{{ date('Y-m-d\TH:i', strtotime($trip->departure_time)) }}" required>
                        </div>

                        <div class="mb-3">
                            <label>Arrival Time</label>
                            <input type="datetime-local" name="arrival_time" class="form-control" value="{{ date('Y-m-d\TH:i', strtotime($trip->arrival_time)) }}" required>
                        </div>

                        <div class="mb-3">
                            <label>Price (RM)</label>
                            <input type="number" step="0.01" name="price" class="form-control" value="{{ $trip->price }}" required>
                        </div>

                        <div class="mb-3">
                            <label>Total Seats</label>
                            <input type="number" name="total_seats" class="form-control" value="{{ $trip->total_seats }}" required>
                        </div>

                        <div class="mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="upcoming" {{ $trip->status == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                                <option value="departed" {{ $trip->status == 'departed' ? 'selected' : '' }}>Departed</option>
                                <option value="cancelled" {{ $trip->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                <option value="completed" {{ $trip->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">Update Trip</button>
                        <a href="{{ route('company.trip.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection