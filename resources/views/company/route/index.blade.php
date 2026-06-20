@extends('layouts.app')

@section('title', 'Manage Routes')

@section('content')
<div class="d-flex flex-column">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Routes</h2>
        <a href="{{ route('company.route.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Add New Route
        </a>
    </div>

    <div class="table-container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($routes->isEmpty())
            <p class="text-muted">No routes found. Click "Add New Route" to create one.</p>
        @else
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Origin</th>
                        <th>Destination</th>
                        <th>Distance (km)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($routes as $route)
                    <tr>
                        <td>{{ $route->id }}</td>
                        <td>{{ $route->origin }}</td>
                        <td>{{ $route->destination }}</td>
                        <td>{{ number_format($route->distance, 2) }}</td>
                        <td>
                            <a href="{{ route('company.route.edit', $route->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('company.route.destroy', $route->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection