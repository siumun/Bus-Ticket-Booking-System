@extends('layouts.app') 
@section('title', 'Create New Trip')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h2>Create New Trip</h2>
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

                    <form method="POST" action="{{ route('company.trip.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="bus_id" class="form-label">Bus</label>
                            <select name="bus_id" id="bus_id" class="form-control" required>
                                <option value="">Select Bus</option>
                                @foreach($buses as $bus)
                                    <option value="{{ $bus->id }}">{{ $bus->bus_name }} ({{ $bus->plate_number }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="route_id" class="form-label">Route</label>
                            <select name="route_id" id="route_id" class="form-control" required>
                                <option value="">Select Route</option>
                                @foreach($routes as $route)
                                    <option value="{{ $route->id }}">{{ $route->origin }} → {{ $route->destination }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="departure_time" class="form-label">Departure Time</label>
                            <input type="datetime-local" name="departure_time" id="departure_time" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="arrival_time" class="form-label">Arrival Time</label>
                            <input type="datetime-local" name="arrival_time" id="arrival_time" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label">Price (RM)</label>
                            <input type="number" step="0.01" name="price" id="price" class="form-control" placeholder="Enter value" required>
                        </div>

                        <div class="mb-3">
                            <label for="total_seats" class="form-label">Seats Value</label>
                            <input type="number" name="total_seats" id="total_seats" class="form-control" placeholder="Total Seat" required>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Create Trip</button>
                            <a href="{{ route('company.trip.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection