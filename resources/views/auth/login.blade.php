@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Login') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
                        @csrf

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                                <span id="email-error" class="text-danger"></span>

                                @error('email')
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                                <span id="password-error" class="text-danger"></span>

                                @error('password')
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Login') }}
                                </button>

                                @if (Route::has('password.request'))
                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif

                                <div class="mt-2">
                                    <span>Don’t have an account?</span>
                                    <a href="{{ route('register') }}">Sign up</a>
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
document.getElementById("loginForm").addEventListener("submit", function (e) {
    let email = document.getElementById("email");
    let password = document.getElementById("password");

    let emailError = document.getElementById("email-error");
    let passwordError = document.getElementById("password-error");

    let valid = true;

    // reset errors
    emailError.innerText = "";
    passwordError.innerText = "";

    email.classList.remove("is-invalid");
    password.classList.remove("is-invalid");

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
    }

    if (!valid) {
        e.preventDefault(); // stop form submit
    }
});
</script>
@endpush
@endsection