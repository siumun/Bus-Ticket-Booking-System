@extends('layouts.app')

@section('title', 'Add New Route')

@section('content')
<div class="d-flex flex-column">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Add New Route</h2>
        <a href="{{ route('company.route.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Routes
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

        <form method="POST" action="{{ route('company.route.store') }}">
            @csrf

            <div class="mb-3">
                <label for="origin" class="form-label">Origin</label>
                <input type="text" class="form-control @error('origin') is-invalid @enderror" 
                       id="origin" name="origin" value="{{ old('origin') }}" 
                       placeholder="e.g., Kuala Lumpur" required>
                @error('origin')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="destination" class="form-label">Destination</label>
                <input type="text" class="form-control @error('destination') is-invalid @enderror" 
                       id="destination" name="destination" value="{{ old('destination') }}" 
                       placeholder="e.g., Penang" required>
                @error('destination')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="distance" class="form-label">Distance (km)</label>
                <input type="number" step="0.01" class="form-control @error('distance') is-invalid @enderror" 
                       id="distance" name="distance" value="{{ old('distance') }}" 
                       placeholder="350" required>
                @error('distance')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Create Route
                </button>
                <a href="{{ route('company.route.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection