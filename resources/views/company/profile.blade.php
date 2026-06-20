@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">My Profile</h2>

    {{-- Success message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error message --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- Profile Display -->
    <div class="card mb-4">
        <div class="card-body">
            <h4>Information</h4>

            <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>

            <button class="btn btn-primary" onclick="toggleEditForm()">
                Edit Profile
            </button>
        </div>
    </div>

    <!-- Hidden Edit Form -->
    <div class="card" id="editForm" style="display:none;">
        <div class="card-body">

            <form action="{{ route('company.profile.update') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ auth()->user()->name }}">
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ auth()->user()->email }}">
                </div>

                <hr>

                <h5>Change Password (Optional)</h5>

                <div class="mb-3">
                    <label>Current Password</label>
                    <input type="password"
                           name="current_password"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label>New Password</label>
                    <input type="password"
                           name="new_password"
                           class="form-control">
                </div>

                <div class="mb-3">
                    <label>Confirm New Password</label>
                    <input type="password"
                           name="new_password_confirmation"
                           class="form-control">
                </div>

                <button type="submit" class="btn btn-success">
                    Save Changes
                </button>
            </form>

        </div>
    </div>
</div>

<script>
function toggleEditForm() {
    let form = document.getElementById('editForm');

    if(form.style.display === "none"){
        form.style.display = "block";
    } else {
        form.style.display = "none";
    }
}
</script>

@endsection