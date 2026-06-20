@extends('layouts.app')

@section('title', 'Manage Buses')

@section('content')
<div class="d-flex flex-column">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Buses</h2>
        <a href="{{ route('company.bus.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Add New Bus
        </a>
    </div>

    <div class="table-container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($buses->isEmpty())
            <p class="text-muted">No buses found. Click "Add New Bus" to create one.</p>
        @else
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Bus Name</th>
                        <th>Plate Number</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($buses as $bus)
                    <tr>
                        <td>{{ $bus->id }}</td>
                        <td>{{ $bus->bus_name }}</td>
                        <td>{{ $bus->plate_number }}</td>
                        <td>{{ $bus->created_at->format('Y-m-d') }}</td>
                        <td>
                            <a href="{{ route('company.bus.edit', $bus->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('company.bus.destroy', $bus->id) }}" method="POST" style="display:inline;">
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
        </div>
        @endif
    </div>
</div>
@endsection