@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Register') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}" id="registerForm" novalidate>
                        @csrf

                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Name') }}</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                                <span id="name-error" class="text-danger"></span>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
                                <span id="email-error" class="text-danger"></span>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                                <span id="password-error" class="text-danger"></span>

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirm Password') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                                <span id="password-confirm-error" class="text-danger"></span>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="role" class="col-md-4 col-form-label text-md-end">{{ __('Role') }}</label>

                            <div class="col-md-6">
                                <select name="role" id="role" class="form-control @error('role') is-invalid @enderror">
                                    <option value="passenger">Passenger</option>
                                    <option value="company">Bus Company</option>
                                </select>

                                @error('role')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Register') }}
                                </button>

                                <div class="text-center mt-3">
                                    <p class="mb-0 text-muted">
                                        Already have an account?
                                        <a href="{{ route('login') }}" class="fw-bold text-primary text-decoration-none">Login</a>
                                    </p>
                                 </div>
                
                            </div>
                            
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById("registerForm").addEventListener("submit", function (e) {
    let name = document.getElementById("name");
    let email = document.getElementById("email");
    let password = document.getElementById("password");
    let passwordConfirm = document.getElementById("password-confirm");

    let nameError = document.getElementById("name-error");
    let emailError = document.getElementById("email-error");
    let passwordError = document.getElementById("password-error");
    let passwordConfirmError = document.getElementById("password-confirm-error");

    let valid = true;

    // reset errors
    nameError.innerText = "";
    emailError.innerText = "";
    passwordError.innerText = "";
    passwordConfirmError.innerText = "";

    name.classList.remove("is-invalid");
    email.classList.remove("is-invalid");
    password.classList.remove("is-invalid");
    passwordConfirm.classList.remove("is-invalid");

    // name validation
    if (name.value.trim() === "") {
        nameError.innerText = "Name is required";
        name.classList.add("is-invalid");
        valid = false;
    }

    // email validation
    if (email.value.trim() === "") {
        emailError.innerText = "Email is required";
        email.classList.add("is-invalid");
        valid = false;
    } else if (!email.checkValidity()) {
        emailError.innerText = "Please enter a valid email address";
        email.classList.add("is-invalid");
        valid = false;
    }

    // password validation
    if (password.value.trim() === "") {
        passwordError.innerText = "Password is required";
        password.classList.add("is-invalid");
        valid = false;
    } else if (password.value.length < 8) {
        passwordError.innerText = "Password must be at least 8 characters";
        password.classList.add("is-invalid");
        valid = false;
    }

    // password confirmation validation
    if (passwordConfirm.value.trim() === "") {
        passwordConfirmError.innerText = "Please confirm your password";
        passwordConfirm.classList.add("is-invalid");
        valid = false;
    } else if (passwordConfirm.value !== password.value) {
        passwordConfirmError.innerText = "Passwords do not match";
        passwordConfirm.classList.add("is-invalid");
        valid = false;
    }

    if (!valid) {
        e.preventDefault(); // stop form submit
    }
});
</script>
@endpush
@endsection