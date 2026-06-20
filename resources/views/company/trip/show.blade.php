@extends('layouts.app')

@section('title', 'Trip Details')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h2>Trip Details</h2>
            <a href="{{ route('company.trip.index') }}" class="btn btn-secondary float-end">Back</a>
        </div>
        <div class="card-body">
            <p><strong>Bus:</strong> {{ $trip->bus->bus_name ?? 'N/A' }}</p>
            <p><strong>Route:</strong> {{ $trip->route->origin ?? 'N/A' }} → {{ $trip->route->destination ?? 'N/A' }}</p>
            <p><strong>Departure:</strong> {{ $trip->departure_time }}</p>
            <p><strong>Arrival:</strong> {{ $trip->arrival_time }}</p>
            <p><strong>Price:</strong> RM {{ number_format($trip->price, 2) }}</p>
        </div>
    </div>
</div>
@endsection