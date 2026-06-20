<footer class="text-white mt-5" style="background-color:#7B3F00;">

    <div class="container py-4">

        <!-- Logo -->
        <div class="d-flex justify-content-center align-items-center mb-3">
            <a href="/home" class="d-flex align-items-center text-white text-decoration-none">
                <img src="{{ asset('images/logoFooter.png') }}" alt="BusTicket System" height="45">
            </a>
        </div>

        <!-- Divider -->
        <hr style="border-color: rgba(255,255,255,0.2);">

        <!-- Links -->
        <div class="text-center mb-3 footer-links">
            <a href="/home"class="text-white text-decoration-none mx-2">Home</a>
            <a href="/about" class="text-white text-decoration-none mx-2">About</a>
            <a href="/contact" class="text-white text-decoration-none mx-2">Contact</a>
            <a href="{{ route('company.bus.index') }}"class="text-white text-decoration-none mx-2">Manage Buses</a>
            <a href="{{ route('company.route.index') }}"class="text-white text-decoration-none mx-2">Manage Routes</a>
            <a href="{{ route('company.trip.index') }}"class="text-white text-decoration-none mx-2">Manage Trips</a>
        </div>

        <!-- Copyright -->
        <div class="text-center">
            <small class="text-light">
                © {{ date('Y') }} Bus Ticket Booking System. All Rights Reserved.
            </small>
        </div>

    </div>

</footer>