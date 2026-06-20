@extends('layouts.app')

@section('title', 'Edit Bus')

@section('content')
<div class="d-flex flex-column">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Bus</h2>
        <a href="{{ route('company.bus.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Buses
        </a>
    </div>

    <div class="table-container">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('company.bus.update', $bus->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="bus_name" class="form-label">Bus Name</label>
                <input type="text" class="form-control @error('bus_name') is-invalid @enderror" 
                       id="bus_name" name="bus_name" value="{{ old('bus_name', $bus->bus_name) }}" required>
                @error('bus_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="plate_number" class="form-label">Plate Number</label>
                <input type="text" class="form-control @error('plate_number') is-invalid @enderror" 
                       id="plate_number" name="plate_number" value="{{ old('plate_number', $bus->plate_number) }}" required>
                @error('plate_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Update Bus
                </button>
                <a href="{{ route('company.bus.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection