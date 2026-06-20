@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')

<div class="container text-center py-5">
    <h1 class="fw-bold">Contact Us</h1>
    <p class="text-muted">We're here to help 🚌</p>
</div>

<div class="container d-flex justify-content-center">

    <div class="card shadow-sm p-4 w-100" style="max-width: 650px; border-radius: 15px;">

        <h4 class="mb-3 text-center">Send Us a Message</h4>

        <form onsubmit="return false;">

            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" placeholder="Your name">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" placeholder="Your email">
            </div>

            <div class="mb-3">
                <label class="form-label">Message</label>
                <textarea class="form-control" rows="5" placeholder="Your message"></textarea>
            </div>

            <button type="button" class="btn btn-primary w-100" onclick="showMessage()">
                Send Message
            </button>

        </form>

        <div id="msg" class="alert alert-success mt-3 d-none text-center">
            This is a demo form. Message is not sent anywhere.
        </div>

    </div>

</div>

<script>
function showMessage() {
    document.getElementById("msg").classList.remove("d-none");
}
</script>

@endsection