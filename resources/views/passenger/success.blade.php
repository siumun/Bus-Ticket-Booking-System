@extends('layouts.app')

@section('title', 'Success')

@section('content')
<div class="container text-center mt-5">

    <h2 class="text-success">Booking Successful 🎉</h2>

    <p>Your payment has been confirmed.</p>

    <a href="/home" class="btn btn-primary mt-3">
        Back to Home
    </a>

</div>
@endsection